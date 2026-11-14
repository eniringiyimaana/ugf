<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();

$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$summary = [
    'total_users' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) BETWEEN ? AND ?", [$start_date, $end_date])['count'],
    'new_enrollments' => $db->fetch("SELECT COUNT(*) as count FROM enrollments WHERE DATE(enrolled_at) BETWEEN ? AND ?", [$start_date, $end_date])['count'],
    'courses_completed' => $db->fetch("SELECT COUNT(*) as count FROM enrollments WHERE status = 'completed' AND DATE(completed_at) BETWEEN ? AND ?", [$start_date, $end_date])['count'],
    'certificates_issued' => $db->fetch("SELECT COUNT(*) as count FROM certificates WHERE DATE(issue_date) BETWEEN ? AND ?", [$start_date, $end_date])['count']
];

$top_courses = $db->fetchAll("
    SELECT c.title, COUNT(DISTINCT e.user_id) as enrollments, 
           SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completions
    FROM courses c
    JOIN enrollments e ON c.id = e.course_id
    WHERE DATE(e.enrolled_at) BETWEEN ? AND ?
    GROUP BY c.id
    ORDER BY enrollments DESC LIMIT 5
", [$start_date, $end_date]);

$activity_by_role = $db->fetchAll("
    SELECT u.role, COUNT(DISTINCT u.id) as total_users,
           COUNT(DISTINCT CASE WHEN e.status = 'completed' THEN e.user_id END) as active_learners
    FROM users u
    LEFT JOIN enrollments e ON u.id = e.user_id
    WHERE u.status = 'active'
    GROUP BY u.role
");

$page_title = 'Reports Dashboard';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Analytics & Reports</h1>
        
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium mb-1">Start Date</label>
                    <input type="date" name="start_date" value="<?php echo $start_date; ?>" class="px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">End Date</label>
                    <input type="date" name="end_date" value="<?php echo $end_date; ?>" class="px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                        Apply Filter
                    </button>
                </div>
                <div class="ml-auto flex gap-2">
                    <a href="reports-export.php?type=pdf&start=<?php echo $start_date; ?>&end=<?php echo $end_date; ?>" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <a href="reports-export.php?type=csv&start=<?php echo $start_date; ?>&end=<?php echo $end_date; ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-file-excel"></i> Export CSV
                    </a>
                </div>
            </form>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">New Users</p>
                        <p class="text-2xl font-bold"><?php echo $summary['total_users']; ?></p>
                    </div>
                    <i class="fas fa-users text-3xl text-blue-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Enrollments</p>
                        <p class="text-2xl font-bold"><?php echo $summary['new_enrollments']; ?></p>
                    </div>
                    <i class="fas fa-book-open text-3xl text-green-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Completions</p>
                        <p class="text-2xl font-bold"><?php echo $summary['courses_completed']; ?></p>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-purple-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Certificates</p>
                        <p class="text-2xl font-bold"><?php echo $summary['certificates_issued']; ?></p>
                    </div>
                    <i class="fas fa-certificate text-3xl text-yellow-500"></i>
                </div>
            </div>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-semibold">Top Performing Courses</h3>
                </div>
                <div class="p-4">
                    <?php foreach ($top_courses as $course): ?>
                    <div class="mb-4">
                        <div class="flex justify-between mb-1">
                            <span class="font-medium"><?php echo escape($course['title']); ?></span>
                            <span><?php echo $course['enrollments']; ?> enrolled</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo $course['enrollments'] > 0 ? ($course['completions'] / $course['enrollments']) * 100 : 0; ?>%"></div>
                        </div>
                        <div class="text-sm text-gray-500 mt-1">Completion rate: <?php echo $course['enrollments'] > 0 ? round(($course['completions'] / $course['enrollments']) * 100) : 0; ?>%</div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-semibold">User Activity by Role</h3>
                </div>
                <div class="p-4">
                    <canvas id="roleChart" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <div class="grid md:grid-cols-3 gap-6 mt-6">
            <a href="reports-users.php" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
                <i class="fas fa-users text-3xl text-blue-500 mb-2"></i>
                <h3 class="font-semibold">User Reports</h3>
                <p class="text-sm text-gray-500">View detailed user statistics</p>
            </a>
            <a href="reports-courses.php" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
                <i class="fas fa-book text-3xl text-green-500 mb-2"></i>
                <h3 class="font-semibold">Course Reports</h3>
                <p class="text-sm text-gray-500">Course completion analytics</p>
            </a>
            <a href="reports-quiz.php" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
                <i class="fas fa-question-circle text-3xl text-purple-500 mb-2"></i>
                <h3 class="font-semibold">Quiz Reports</h3>
                <p class="text-sm text-gray-500">Quiz performance metrics</p>
            </a>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('roleChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($activity_by_role, 'role')); ?>,
        datasets: [{
            label: 'Total Users',
            data: <?php echo json_encode(array_column($activity_by_role, 'total_users')); ?>,
            backgroundColor: '#ec4899',
            borderRadius: 5
        }, {
            label: 'Active Learners',
            data: <?php echo json_encode(array_column($activity_by_role, 'active_learners')); ?>,
            backgroundColor: '#10b981',
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>