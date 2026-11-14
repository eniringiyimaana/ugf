<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();
$user_id = (int)($_GET['id'] ?? 0);
$user = $db->fetch("SELECT * FROM users WHERE id = ?", [$user_id]);

if (!$user) {
    redirect(BASE_URL . 'admin/users.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $name_parts = explode(' ', $full_name, 2);
    
    $data = [
        'first_name' => $name_parts[0] ?? '',
        'last_name' => $name_parts[1] ?? '',
        'role' => $_POST['role'] ?? 'volunteer',
        'phone' => sanitizeInput($_POST['phone'] ?? ''),
        'department' => sanitizeInput($_POST['department'] ?? ''),
        'bio' => sanitizeInput($_POST['bio'] ?? ''),
        'status' => $_POST['status'] ?? 'active'
    ];
    
    if (!empty($_POST['password'])) {
        $data['password_hash'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }
    
    $db->update('users', $data, 'id = ?', [$user_id]);
    logActivity($_SESSION['user_id'], 'edit_user', "Edited user: $full_name");
    setAlert('User updated successfully', 'success');
    redirect(BASE_URL . 'admin/users.php');
}

$page_title = 'Edit User';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center mb-6">
                <a href="users.php" class="text-gray-600 hover:text-gray-800 mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-800">Edit User</h1>
            </div>
            
            <form method="POST" action="" class="bg-white rounded-lg shadow p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Full Name *</label>
                        <input type="text" name="full_name" value="<?php echo escape(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))); ?>" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" value="<?php echo $user['email']; ?>" disabled class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                        <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">New Password (leave empty to keep current)</label>
                        <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Role *</label>
                        <select name="role" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            <option value="student" <?php echo $user['role'] == 'student' ? 'selected' : ''; ?>>Student</option>
                        <option value="staff" <?php echo $user['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                            <option value="volunteer" <?php echo $user['role'] == 'volunteer' ? 'selected' : ''; ?>>Volunteer</option>
                            <option value="training_manager" <?php echo $user['role'] == 'training_manager' ? 'selected' : ''; ?>>Training Manager</option>
                            <option value="super_admin" <?php echo $user['role'] == 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-2 border rounded-lg">
                            <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="suspended" <?php echo $user['status'] == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                        </select>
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
                        <textarea name="bio" class="w-full px-4 py-2 border rounded-lg" rows="3"><?php echo escape($user['bio'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="users.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                            Update User
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>