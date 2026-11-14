<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();

$learners = $db->fetchAll("
    SELECT u.id, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, u.role, u.last_login,
           COUNT(DISTINCT e.course_id) as enrolled_courses,
           SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed_courses,
           ROUND(AVG(e.progress_percent), 2) as avg_progress
    FROM users u
    LEFT JOIN enrollments e ON u.id = e.user_id
    WHERE u.role IN ('staff', 'volunteer', 'student')
    GROUP BY u.id
    ORDER BY u.created_at DESC
");

$page_title = 'Learners';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Learners</h1>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Learner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enrolled</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Login</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($learners as $learner): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-gray-800"><?php echo escape($learner['full_name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo $learner['email']; ?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?php echo getRoleBadge($learner['role']); ?></td>
                        <td class="px-6 py-4"><?php echo $learner['enrolled_courses']; ?></td>
                        <td class="px-6 py-4"><?php echo $learner['completed_courses']; ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="mr-2"><?php echo $learner['avg_progress']; ?>%</span>
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: <?php echo $learner['avg_progress']; ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500"><?php echo $learner['last_login'] ? date('M d, Y', strtotime($learner['last_login'])) : 'Never'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>