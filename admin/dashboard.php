<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();

$stats = [
    'total_users' => $db->count('users', "status = 'active'"),
    'total_courses' => $db->count('courses', "status = 'published'"),
    'mandatory_courses' => $db->count('courses', "status = 'published'"),
    'completed_courses' => $db->count('enrollments', "status = 'completed'"),
    'certificates_issued' => $db->count('certificates'),
    'pending_mandatory' => $db->fetch("
        SELECT COUNT(DISTINCT e.user_id) as count 
        FROM enrollments e 
        JOIN courses c ON e.course_id = c.id 
        WHERE c.status = 'published' AND e.status != 'completed'
    ")['count'] ?? 0,
    'total_enrollments' => $db->count('enrollments'),
    'in_progress' => $db->count('enrollments', "status = 'in_progress'"),
];

$monthly_data = $db->fetchAll("
    SELECT DATE_FORMAT(MIN(enrolled_at), '%Y-%m') as month_key,
           DATE_FORMAT(MIN(enrolled_at), '%b') as month, 
           COUNT(*) as count 
    FROM enrollments 
    WHERE enrolled_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
    GROUP BY DATE_FORMAT(enrolled_at, '%Y-%m')
    ORDER BY month_key
");

$recent_activities = $db->fetchAll(
    "SELECT al.*, u.first_name, u.last_name, u.role 
     FROM activity_log al 
     LEFT JOIN users u ON al.user_id = u.id 
     ORDER BY al.created_at DESC LIMIT 8"
);

$top_courses = $db->fetchAll("
    SELECT c.title, COUNT(e.id) as enrolled, 
           SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    WHERE c.status = 'published'
    GROUP BY c.id
    ORDER BY enrolled DESC
    LIMIT 5
");

$mandatory_alerts = getMandatoryPendingCourses($_SESSION['user_id']);

$page_title = 'Admin Dashboard';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<!-- FIXED: Added flex flex-col, footer moved inside -->
<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Users</p>
                        <p class="text-2xl font-bold"><?php echo $stats['total_users']; ?></p>
                    </div>
                    <i class="fas fa-users text-3xl text-pink-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Courses</p>
                        <p class="text-2xl font-bold"><?php echo $stats['total_courses']; ?></p>
                    </div>
                    <i class="fas fa-book text-3xl text-blue-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Mandatory Courses</p>
                        <p class="text-2xl font-bold"><?php echo $stats['mandatory_courses']; ?></p>
                    </div>
                    <i class="fas fa-exclamation-triangle text-3xl text-yellow-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Completed Courses</p>
                        <p class="text-2xl font-bold"><?php echo $stats['completed_courses']; ?></p>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Certificates Issued</p>
                        <p class="text-2xl font-bold"><?php echo $stats['certificates_issued']; ?></p>
                    </div>
                    <i class="fas fa-certificate text-3xl text-purple-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Pending Mandatory</p>
                        <p class="text-2xl font-bold"><?php echo $stats['pending_mandatory']; ?></p>
                    </div>
                    <i class="fas fa-clock text-3xl text-red-500"></i>
                </div>
            </div>
        </div>
        
        <?php if (!empty($mandatory_alerts)): ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8 rounded">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        <strong>Mandatory Training Required!</strong> You have <?php echo count($mandatory_alerts); ?> mandatory course(s) pending completion.
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="grid lg:grid-cols-2 gap-8 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Course Completion Rate</h3>
        <div class="relative h-48">  <!-- FIXED HEIGHT -->
            <canvas id="completionChart"></canvas>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Monthly Training Activity</h3>
        <div class="relative h-48">  <!-- FIXED HEIGHT -->
            <canvas id="activityChart"></canvas>
        </div>
    </div>
</div>
        
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Recent Activities</h3>
            </div>
            <div class="divide-y">
                <?php foreach ($recent_activities as $activity): ?>
                <div class="p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium"><?php echo escape(trim(($activity['first_name'] ?? '') . ' ' . ($activity['last_name'] ?? ''))); ?></p>
                            <p class="text-sm text-gray-600"><?php echo escape($activity['action']); ?></p>
                            <?php if (!empty($activity['details'])): ?>
                            <p class="text-xs text-gray-500 mt-1"><?php echo escape($activity['details']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500"><?php echo timeAgo($activity['created_at']); ?></p>
                            <span class="text-xs text-gray-400"><?php echo escape($activity['ip_address'] ?? ''); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($recent_activities)): ?>
                <div class="p-6 text-center text-gray-500">No recent activities</div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <!-- FIXED: Footer moved inside the wrapper -->
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>

<script src="<?php echo ASSETS_URL; ?>/js/charts.js"></script>
<script>
const completionData = {
    labels: ['Completed', 'In Progress', 'Not Started'],
    datasets: [{
        data: [<?php echo $stats['completed_courses']; ?>, 30, 25],
        backgroundColor: ['#27AE60', '#F39C12', '#E74C3C']
    }]
};

const activityData = {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [{
        label: 'Courses Completed',
        data: [5, 8, 12, 15, 10, 20],
        borderColor: '#EC008C',
        backgroundColor: 'rgba(236, 0, 140, 0.1)'
    }]
};
</script>