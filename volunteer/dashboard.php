<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'student']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get volunteer statistics
$stats = [
    'total_courses' => $db->count('enrollments', 'user_id = ?', [$user_id]),
    'completed_courses' => $db->count('enrollments', 'user_id = ? AND status = ?', [$user_id, 'completed']),
    'certificates' => $db->count('certificates', 'user_id = ?', [$user_id]),
    'total_hours' => $db->fetch("SELECT SUM(c.duration_hours) as hours FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE e.user_id = ? AND e.status = 'completed'", [$user_id])['hours'] ?? 0
];

// Get recent courses
$recent_courses = $db->fetchAll("
    SELECT c.*, e.progress_percent, e.status as enrollment_status
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ?
    ORDER BY e.enrolled_at DESC LIMIT 4
", [$user_id]);

// Get achievements (completed courses)
$achievements = $db->fetchAll("
    SELECT c.title, c.image, c.difficulty, c.duration_hours, e.completed_at
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ? AND e.status = 'completed'
    ORDER BY e.completed_at DESC LIMIT 5
", [$user_id]);

$page_title = 'Volunteer Dashboard';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-lg shadow-lg p-6 mb-8 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold mb-2">Welcome, <?php echo ucfirst(str_replace('_', ' ', $_SESSION['user_role'] ?? 'learner')) . ' ' . $_SESSION['user_name']; ?>! 🙌</h1>
                    <p class="opacity-90">Thank you for your dedication to making a difference.</p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold"><?php echo $stats['total_hours']; ?></div>
                    <div class="text-sm opacity-90">Hours Completed</div>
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
                        <p class="text-gray-500 text-sm">Learning Hours</p>
                        <p class="text-2xl font-bold"><?php echo $stats['total_hours']; ?></p>
                    </div>
                    <i class="fas fa-clock text-3xl text-purple-500"></i>
                </div>
            </div>
        </div>
        
        <!-- Recent Courses -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Continue Learning</h2>
                <a href="my-courses.php" class="text-green-600 hover:text-green-700">View All →</a>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php if (empty($recent_courses)): ?>
                <div class="col-span-full bg-white rounded-lg shadow p-12 text-center text-gray-500">
                    <i class="fas fa-book-open text-5xl mb-3 block"></i>
                    <p>You haven't enrolled in any courses yet.</p>
                    <a href="browse-courses.php" class="inline-block mt-3 bg-green-600 text-white px-4 py-2 rounded-lg text-sm">Browse Courses</a>
                </div>
                <?php else: ?>
                <?php foreach ($recent_courses as $course): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                    <div class="relative">
                        <?php if (!empty($course['image'])): ?>
                        <img src="<?php echo ASSETS_URL . '/uploads/courses/' . escape($course['image']); ?>" class="w-full h-32 object-cover">
                        <?php else: ?>
                        <div class="w-full h-32 bg-gradient-to-r from-green-400 to-teal-500 flex items-center justify-center">
                            <i class="fas fa-hands-helping text-white text-3xl"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-1"><?php echo escape($course['title']); ?></h3>
                        <div class="mb-2">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Progress</span>
                                <span><?php echo $course['progress_percent'] ?? 0; ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo $course['progress_percent'] ?? 0; ?>%"></div>
                            </div>
                        </div>
                        <?php if (($course['enrollment_status'] ?? '') === 'completed'): ?>
                        <a href="certificates.php" class="block text-center bg-green-600 text-white py-1 rounded text-sm hover:bg-green-700">
                            View Certificate
                        </a>
                        <?php else: ?>
                        <a href="course-view.php?id=<?php echo $course['id']; ?>" class="block text-center bg-green-600 text-white py-1 rounded text-sm hover:bg-green-700">
                            Continue
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Achievements -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">Recent Achievements 🏆</h2>
            </div>
            <div class="divide-y">
                <?php foreach ($achievements as $achievement): ?>
                <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-trophy text-yellow-500 text-2xl"></i>
                        <div>
                            <p class="font-medium">Completed: <?php echo escape($achievement['title']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo date('F d, Y', strtotime($achievement['completed_at'])); ?></p>
                        </div>
                    </div>
                    <a href="certificates.php" class="text-green-600 hover:text-green-700 text-sm">
                        View Certificate <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($achievements)): ?>
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-trophy text-4xl mb-2"></i>
                    <p>Complete your first course to earn achievements!</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>