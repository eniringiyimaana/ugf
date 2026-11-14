<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $name_parts = explode(' ', $full_name, 2);
    $first_name = $name_parts[0] ?? '';
    $last_name = $name_parts[1] ?? '';
    
    // Validate role against allowed values (must match DB enum)
    $allowed_roles = ['super_admin', 'staff', 'training_manager', 'volunteer'];
    $role = $_POST['role'] ?? 'volunteer';
    if (!in_array($role, $allowed_roles)) {
        $role = 'volunteer';
    }
    
    $data = [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => sanitizeInput($_POST['email'] ?? ''),
        'password_hash' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
        'role' => $role,
        'phone' => sanitizeInput($_POST['phone'] ?? ''),
        'department' => sanitizeInput($_POST['department'] ?? ''),
        'bio' => sanitizeInput($_POST['bio'] ?? ''),
        'status' => 'active'
    ];
    
    $exists = $db->fetch("SELECT id FROM users WHERE email = ?", [$data['email']]);
    if ($exists) {
        $error = 'Email already exists';
    } else {
        $user_id = $db->insert('users', $data);
        if ($user_id) {
            logActivity($_SESSION['user_id'], 'create_user', "Created user: $full_name");
            setAlert('User created successfully', 'success');
            redirect(BASE_URL . 'admin/users.php');
        } else {
            $error = 'Failed to create user';
        }
    }
}

$page_title = 'Create User';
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
                <h1 class="text-2xl font-bold text-gray-800">Create New User</h1>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="bg-white rounded-lg shadow p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Full Name *</label>
                        <input type="text" name="full_name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Email *</label>
                        <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Password *</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <p class="text-xs text-gray-500 mt-1">Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters</p>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Role *</label>
                        <select name="role" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            <option value="volunteer">Volunteer</option>
                            <option value="staff">Staff</option>
                            <option value="training_manager">Training Manager</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Phone</label>
                        <input type="tel" name="phone" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Department</label>
                        <input type="text" name="department" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Bio</label>
                        <textarea name="bio" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500" rows="3"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="users.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                            Create User
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>