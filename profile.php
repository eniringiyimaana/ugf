<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];
$user = $db->fetch("SELECT * FROM users WHERE id = ?", [$user_id]);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $first_name = sanitizeInput($_POST['first_name'] ?? '');
        $last_name = sanitizeInput($_POST['last_name'] ?? '');
        $data = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'phone' => sanitizeInput($_POST['phone'] ?? ''),
            'department' => sanitizeInput($_POST['department'] ?? ''),
            'bio' => sanitizeInput($_POST['bio'] ?? '')
        ];
        
        // Handle photo upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadFile($_FILES['photo'], UPLOADS_PATH . 'profiles/', ['jpg', 'jpeg', 'png', 'webp'], 2097152);
            if (isset($upload['success'])) {
                $data['avatar'] = $upload['filename'];
                $_SESSION['user_photo'] = $upload['filename'];
            }
        }
        
        $db->update('users', $data, 'id = ?', [$user_id]);
        $_SESSION['user_name'] = trim($first_name . ' ' . $last_name);
        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
        $success = 'Profile updated successfully';
        
    } elseif (isset($_POST['change_password'])) {
        $result = $auth->changePassword($user_id, $_POST['current_password'], $_POST['new_password']);
        if ($result['success']) {
            $success = 'Password changed successfully';
        } else {
            $error = $result['error'];
        }
    }
}

// Get user statistics
$stats = $db->fetch("
    SELECT 
        COUNT(DISTINCT e.course_id) as total_courses,
        SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed_courses,
        COUNT(DISTINCT c.id) as certificates_count,
        0 as avg_quiz_score
    FROM users u
    LEFT JOIN enrollments e ON u.id = e.user_id
    LEFT JOIN certificates c ON u.id = c.user_id
    
    WHERE u.id = ?
", [$user_id]);

$page_title = 'My Profile';
?>
<?php require_once __DIR__ . '/shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">My Profile</h1>
            
            <?php if ($success): ?>
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Profile Info -->
                <div class="md:col-span-2">
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h2 class="text-xl font-semibold mb-4">Personal Information</h2>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">First Name</label>
                                    <input type="text" name="first_name" value="<?php echo escape($user['first_name'] ?? ''); ?>" required class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                                    <input type="email" value="<?php echo $user['email']; ?>" disabled class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Phone</label>
                                    <input type="tel" name="phone" value="<?php echo escape($user['phone']); ?>" class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Department</label>
                                    <input type="text" name="department" value="<?php echo escape($user['department']); ?>" class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Bio</label>
                                    <input type="text" name="bio" value="<?php echo escape($user['bio']); ?>" class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Profile Photo</label>
                                    <input type="file" name="photo" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <button type="submit" name="update_profile" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                                    Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Change Password -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-semibold mb-4">Change Password</h2>
                        <form method="POST" action="">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Current Password</label>
                                    <input type="password" name="current_password" required class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">New Password</label>
                                    <input type="password" name="new_password" required class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <button type="submit" name="change_password" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                                    Change Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Stats Sidebar -->
                <div>
                    <div class="bg-white rounded-lg shadow p-6 text-center mb-6">
                        <img src="<?php echo !empty($user['avatar']) ? ASSETS_URL . '/uploads/profiles/' . $user['avatar'] : ASSETS_URL . '/images/default-avatar.png'; ?>" class="h-32 w-32 rounded-full mx-auto object-cover mb-4" onerror="this.src='<?php echo ASSETS_URL; ?>/images/default-avatar.png'">
                        <h3 class="text-lg font-semibold"><?php echo escape($user['first_name'] ?? ''); ?></h3>
                        <p class="text-gray-600"><?php echo getRoleBadge($user['role']); ?></p>
                        <p class="text-sm text-gray-500 mt-2">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="font-semibold mb-3">Learning Statistics</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">Total Courses</p>
                                <p class="text-xl font-bold"><?php echo $stats['total_courses'] ?? 0; ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Completed</p>
                                <p class="text-xl font-bold text-green-600"><?php echo $stats['completed_courses'] ?? 0; ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Certificates</p>
                                <p class="text-xl font-bold text-yellow-600"><?php echo $stats['certificates_count'] ?? 0; ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Avg Quiz Score</p>
                                <p class="text-xl font-bold text-blue-600"><?php echo round($stats['avg_quiz_score'] ?? 0); ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/shared/layouts/footer.php'; ?>