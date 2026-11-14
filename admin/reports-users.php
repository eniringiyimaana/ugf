<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();

$users = $db->fetchAll("
    SELECT u.id, u.email, u.first_name, u.last_name, u.role, u.status, u.department, u.bio, u.avatar, u.created_at, u.last_login,
           CONCAT(u.first_name, ' ', u.last_name) as full_name,
           COUNT(DISTINCT e.course_id) as enrolled_courses,
           SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed_courses,
           ROUND(AVG(CASE WHEN e.status = 'completed' THEN e.progress_percent ELSE NULL END), 0) as avg_score,
           COUNT(DISTINCT c.id) as certificates_count
    FROM users u
    LEFT JOIN enrollments e ON u.id = e.user_id
    LEFT JOIN certificates c ON u.id = c.user_id
    WHERE u.role IN ('staff', 'volunteer')
    GROUP BY u.id, u.email, u.first_name, u.last_name, u.role, u.status, u.department, u.bio, u.avatar, u.created_at, u.last_login
    ORDER BY u.created_at DESC
");

$page_title = 'User Reports';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">User Training Report</h1>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enrolled</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completion Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Certificates</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium"><?php echo escape($user['full_name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo $user['email']; ?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?php echo getRoleBadge($user['role']); ?></td>
                        <td class="px-6 py-4"><?php echo $user['enrolled_courses']; ?></td>
                        <td class="px-6 py-4"><?php echo $user['completed_courses']; ?></td>
                        <td class="px-6 py-4">
                            <?php $rate = $user['enrolled_courses'] > 0 ? round(($user['completed_courses'] / $user['enrolled_courses']) * 100) : 0; ?>
                            <div class="flex items-center">
                                <span class="mr-2"><?php echo $rate; ?>%</span>
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo $rate; ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?php echo $user['certificates_count']; ?></td>
                        <td class="px-6 py-4 text-sm text-gray-500"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>