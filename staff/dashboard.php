<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['staff', 'volunteer', 'student']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get user statistics
$stats = [
    'total_courses' => $db->count('enrollments', 'user_id = ?', [$user_id]),
    'completed_courses' => $db->count('enrollments', 'user_id = ? AND status = ?', [$user_id, 'completed']),
    'certificates' => $db->count('certificates', 'user_id = ?', [$user_id]),
    'avg_score' => $db->fetch("SELECT AVG(score) as avg FROM submissions WHERE user_id = ? AND is_passed = 1", [$user_id])['avg'] ?? 0
];

// Get pending courses
$mandatory_pending = getMandatoryPendingCourses($user_id);

// Get recent courses (enrolled courses)
$recent_courses = $db->fetchAll("
    SELECT c.*, e.progress_percent, e.status as enrollment_status, e.enrolled_at
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ?
    ORDER BY e.enrolled_at DESC LIMIT 6
", [$user_id]);

// No training_deadlines table exists; use empty array
$deadlines = [];

$page_title = 'My Dashboard';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-pink-500 to-purple-600 rounded-lg shadow-lg p-6 mb-8 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold mb-2">Welcome back, <?php echo $_SESSION['user_name']; ?>! 👋</h1>
                    <p class="opacity-90">Continue your learning journey and make a difference.</p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold"><?php echo $stats['completed_courses']; ?>/<?php echo $stats['total_courses']; ?></div>
                    <div class="text-sm opacity-90">Courses Completed</div>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Enrolled Courses</p>
                        <p class="text-2xl font-bold"><?php echo $stats['total_courses']; ?></p>
                    </div>
                    <i class="fas fa-book-open text-3xl text-blue-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Completed</p>
                        <p class="text-2xl font-bold"><?php echo $stats['completed_courses']; ?></p>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Certificates</p>
                        <p class="text-2xl font-bold"><?php echo $stats['certificates']; ?></p>
                    </div>
                    <i class="fas fa-certificate text-3xl text-yellow-500"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Average Score</p>
                        <p class="text-2xl font-bold"><?php echo round($stats['avg_score']); ?>%</p>
                    </div>
                    <i class="fas fa-chart-line text-3xl text-purple-500"></i>
                </div>
            </div>
        </div>
        
        <!-- Mandatory Training Alert -->
        <?php if (!empty($mandatory_pending)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-8 rounded">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-red-700 font-medium">Mandatory Training Required!</p>
                    <p class="text-red-600 text-sm">You have <?php echo count($mandatory_pending); ?> mandatory course(s) that need your attention.</p>
                </div>
                <div class="ml-auto">
                    <a href="my-courses.php?filter=mandatory" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm">
                        View Required Courses
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Upcoming Deadlines -->
        <?php if (!empty($deadlines)): ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-8 rounded">
            <h3 class="font-semibold text-yellow-800 mb-2">📅 Upcoming Deadlines</h3>
            <div class="space-y-2">
                <?php foreach ($deadlines as $deadline): ?>
                <div class="flex justify-between items-center">
                    <div>
                        <span class="font-medium"><?php echo escape($deadline['title']); ?></span>
                        <span class="text-sm text-gray-600 ml-2">(<?php echo $deadline['code']; ?>)</span>
                    </div>
                    <div class="text-sm <?php echo $deadline['days_left'] <= 3 ? 'text-red-600 font-bold' : 'text-orange-600'; ?>">
                        <?php echo $deadline['days_left']; ?> days left
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Recent Courses -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Continue Learning</h2>
                <a href="my-courses.php" class="text-pink-600 hover:text-pink-700">View All →</a>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (empty($recent_courses)): ?>
                <div class="col-span-full bg-white rounded-lg shadow p-12 text-center text-gray-500">
                    <i class="fas fa-book-open text-5xl mb-3 block"></i>
                    <p>You haven't enrolled in any courses yet.</p>
                    <a href="browse-courses.php" class="inline-block mt-3 bg-pink-600 text-white px-4 py-2 rounded-lg text-sm">Browse Courses</a>
                </div>
                <?php else: ?>
                <?php foreach ($recent_courses as $course): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                    <?php if (!empty($course['image'])): ?>
                    <img src="<?php echo ASSETS_URL . '/uploads/courses/' . escape($course['image']); ?>" class="w-full h-40 object-cover">
                    <?php else: ?>
                    <div class="w-full h-40 bg-gradient-to-r from-pink-400 to-purple-500 flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-4xl"></i>
                    </div>
                    <?php endif; ?>
                    
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-semibold text-gray-800"><?php echo escape($course['title']); ?></h3>
                            <?php if (!empty($course['is_featured'])): ?>
                            <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded">Featured</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Progress</span>
                                <span><?php echo $course['progress_percent'] ?? 0; ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-pink-600 h-2 rounded-full" style="width: <?php echo $course['progress_percent'] ?? 0; ?>%"></div>
                            </div>
                        </div>
                        
                        <?php if (($course['enrollment_status'] ?? '') === 'completed'): ?>
                        <div class="text-center text-green-600 text-sm mb-2">
                            <i class="fas fa-check-circle"></i> Completed!
                        </div>
                        <a href="certificates.php?course_id=<?php echo $course['id']; ?>" class="block w-full text-center bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
                            View Certificate
                        </a>
                        <?php else: ?>
                        <a href="course-learn.php?id=<?php echo $course['id']; ?>" class="block w-full text-center bg-pink-600 text-white py-2 rounded hover:bg-pink-700 transition">
                            Continue Learning
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Activity Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Learning Activity</h3>
            <canvas id="activityChart" height="100"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('activityChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Hours Spent',
            data: [5, 8, 12, 15],
            borderColor: '#ec4899',
            backgroundColor: 'rgba(236, 72, 153, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>