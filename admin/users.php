<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();

if (isset($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    if ($user_id != $_SESSION['user_id']) {
        $db->delete('users', 'id = ?', [$user_id]);
        setAlert('User deleted successfully', 'success');
    } else {
        setAlert('You cannot delete your own account', 'error');
    }
    redirect(BASE_URL . 'admin/users.php');
}

$users = $db->fetchAll("
    SELECT u.*, 
           COUNT(DISTINCT e.course_id) as enrolled_courses,
           SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed_courses
    FROM users u
    LEFT JOIN enrollments e ON u.id = e.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
");

$page_title = 'User Management';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">User Management</h1>
                <p class="text-gray-600 mt-1">Manage all system users</p>
            </div>
            <a href="users-create.php" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                <i class="fas fa-plus mr-2"></i> Add New User
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Courses</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Login</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <!-- FIXED: ASSETS_URL for web display -->
                                <img src="<?php echo !empty($user['avatar']) ? ASSETS_URL . '/uploads/profiles/' . $user['avatar'] : ASSETS_URL . '/images/default-avatar.png'; ?>" class="h-10 w-10 rounded-full object-cover">
                                <div class="ml-3">
                                    <p class="font-medium text-gray-800"><?php echo escape(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo $user['email']; ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?php echo getRoleBadge($user['role']); ?></td>
                        <td class="px-6 py-4"><?php echo getStatusBadge($user['status']); ?></td>
                        <td class="px-6 py-4">
                            <div class="text-sm">
                                <span class="font-medium"><?php echo $user['completed_courses']; ?>/<?php echo $user['enrolled_courses']; ?></span>
                                <div class="w-24 bg-gray-200 rounded-full h-1.5 mt-1">
                                    <div class="bg-green-500 h-1.5 rounded-full" style="width: <?php echo $user['enrolled_courses'] > 0 ? ($user['completed_courses'] / $user['enrolled_courses']) * 100 : 0; ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500"><?php echo $user['last_login'] ? date('M d, Y', strtotime($user['last_login'])) : 'Never'; ?></td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="users-edit.php?id=<?php echo $user['id']; ?>" class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="resetPassword(<?php echo $user['id']; ?>)" class="text-yellow-600 hover:text-yellow-800" title="Reset Password">
                                    <i class="fas fa-key"></i>
                                </button>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <button onclick="deleteUser(<?php echo $user['id']; ?>)" class="text-red-600 hover:text-red-800" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>

<script>
function deleteUser(id) {
    Swal.fire({
        title: 'Delete User?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `?delete=${id}`;
        }
    });
}

function resetPassword(id) {
    Swal.fire({
        title: 'Reset Password',
        text: "Send password reset link to user?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, send link'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`<?php echo BASE_URL; ?>api/reset-user-password.php?id=${id}`)
                .then(() => {
                    Swal.fire('Success!', 'Reset link sent to user email', 'success');
                });
        }
    });
}
</script>