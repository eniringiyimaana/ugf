<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();

// Course completion stats
$course_stats = $db->fetchAll("
    SELECT c.title, c.code, 
           COUNT(DISTINCT e.user_id) as enrolled,
           SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed,
           ROUND(AVG(CASE WHEN e.status = 'completed' THEN e.progress_percent ELSE NULL END), 2) as avg_score
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    GROUP BY c.id, c.title, c.code
    ORDER BY enrolled DESC
");

$page_title = 'Reports';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Course Reports</h1>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enrolled</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completion Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avg Score</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($course_stats as $course): ?>
                    <?php $rate = $course['enrolled'] > 0 ? round(($course['completed'] / $course['enrolled']) * 100) : 0; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><?php echo escape($course['title']); ?></td>
                        <td class="px-6 py-4"><?php echo $course['code'] ?? ''; ?></td>
                        <td class="px-6 py-4"><?php echo $course['enrolled']; ?></td>
                        <td class="px-6 py-4"><?php echo $course['completed']; ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="mr-2"><?php echo $rate; ?>%</span>
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo $rate; ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?php echo $course['avg_score']; ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>