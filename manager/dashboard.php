<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Require training manager access
$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get statistics
$stats = [
    'total_courses' => $db->count('courses', "status = 'published'"),
    'my_courses' => $db->count('courses', "instructor_id = ? AND status != 'archived'", [$user_id]),
    'total_quizzes' => $db->count('assessments'),
    'total_students' => $db->fetch("SELECT COUNT(DISTINCT user_id) as count FROM enrollments")['count'] ?? 0,
    'completion_rate' => $db->fetch("
        SELECT ROUND(AVG(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) * 100, 2) as rate 
        FROM enrollments
    ")['rate'] ?? 0,
    'pending_reviews' => 0
];

// Build recent courses query based on role
if ($_SESSION['user_role'] === 'super_admin') {
    $recent_courses = $db->fetchAll("
        SELECT c.*, 
               COUNT(DISTINCT e.user_id) as enrolled_count,
               COALESCE(SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END), 0) as completed_count
        FROM courses c
        LEFT JOIN enrollments e ON c.id = e.course_id
        GROUP BY c.id
        ORDER BY c.created_at DESC LIMIT 5
    ");
} else {
    $recent_courses = $db->fetchAll("
        SELECT c.*, 
               COUNT(DISTINCT e.user_id) as enrolled_count,
               COALESCE(SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END), 0) as completed_count
        FROM courses c
        LEFT JOIN enrollments e ON c.id = e.course_id
        WHERE c.instructor_id = ?
        GROUP BY c.id
        ORDER BY c.created_at DESC LIMIT 5
    ", [$user_id]);
}

// Get recent assessments (quizzes)
$recent_quizzes = $db->fetchAll("
    SELECT a.*, c.title as course_title,
           COUNT(DISTINCT s.id) as attempts_count
    FROM assessments a
    JOIN courses c ON a.course_id = c.id
    LEFT JOIN submissions s ON a.id = s.assessment_id
    GROUP BY a.id
    ORDER BY a.created_at DESC LIMIT 5
");

$page_title = 'Training Manager Dashboard';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-lg p-6 mb-8 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold mb-2">Welcome, <?php echo $_SESSION['user_name']; ?>! 📚</h1>
                    <p class="opacity-90">Manage your courses, create quizzes, and track learner progress.</p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold"><?php echo $stats['my_courses']; ?></div>
                    <div class="text-sm opacity-90">Your Courses</div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Courses</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $stats['total_courses']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-book text-blue-500 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">My Courses</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $stats['my_courses']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-chalkboard text-green-500 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Quizzes</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $stats['total_quizzes']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-question-circle text-purple-500 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Students</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $stats['total_students']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-yellow-500 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Completion Rate</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $stats['completion_rate']; ?>%</p>
                    </div>
                    <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-line text-teal-500 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <a href="courses-create.php" class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-plus-circle text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Create Course</span>
            </a>
            <a href="quizzes-create.php" class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-plus-square text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Create Quiz</span>
            </a>
            <a href="learners.php" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-users text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">View Learners</span>
            </a>
            <a href="reports.php" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-chart-bar text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Reports</span>
            </a>
        </div>
        
        <!-- Recent Courses -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Recent Courses</h3>
                <a href="courses.php" class="text-blue-600 hover:text-blue-700 text-sm">View All →</a>
            </div>
            <div class="divide-y">
                <?php if (empty($recent_courses)): ?>
                <div class="p-12 text-center text-gray-500">
                    <i class="fas fa-book-open text-5xl mb-3 block"></i>
                    <p>No courses created yet</p>
                    <a href="courses-create.php" class="inline-block mt-3 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">Create Your First Course</a>
                </div>
                <?php else: ?>
                <?php foreach ($recent_courses as $course): ?>
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2">
                                <h4 class="font-medium text-gray-800"><?php echo escape($course['title']); ?></h4>
                                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded"><?php echo escape($course['status']); ?></span>
                                <?php if (!empty($course['is_featured'])): ?>
                                <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded">Featured</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Difficulty: <?php echo escape($course['difficulty'] ?? 'beginner'); ?> | Duration: <?php echo $course['duration_hours'] ?? 0; ?> hrs</p>
                            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                <span><i class="fas fa-users mr-1"></i> <?php echo $course['enrolled_count']; ?> enrolled</span>
                                <span><i class="fas fa-check-circle mr-1"></i> <?php echo $course['completed_count']; ?> completed</span>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="courses-edit.php?id=<?php echo $course['id']; ?>" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?php echo BASE_URL; ?>staff/course-view.php?id=<?php echo $course['id']; ?>" class="text-green-600 hover:text-green-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Quizzes -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Recent Quizzes</h3>
                <a href="quizzes.php" class="text-blue-600 hover:text-blue-700 text-sm">View All →</a>
            </div>
            <div class="divide-y">
                <?php if (empty($recent_quizzes)): ?>
                <div class="p-12 text-center text-gray-500">
                    <i class="fas fa-question-circle text-5xl mb-3 block"></i>
                    <p>No quizzes created yet</p>
                    <a href="quizzes-create.php" class="inline-block mt-3 bg-purple-600 text-white px-4 py-2 rounded-lg text-sm">Create Your First Quiz</a>
                </div>
                <?php else: ?>
                <?php foreach ($recent_quizzes as $quiz): ?>
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-800"><?php echo escape($quiz['title']); ?></h4>
                            <p class="text-sm text-gray-500">Course: <?php echo escape($quiz['course_title']); ?></p>
                            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                <span><i class="fas fa-percent mr-1"></i> Passing: <?php echo $quiz['passing_score']; ?>%</span>
                                <span><i class="fas fa-clock mr-1"></i> Time: <?php echo !empty($quiz['time_limit_minutes']) ? $quiz['time_limit_minutes'] . ' hours' : 'No limit'; ?></span>
                                <span><i class="fas fa-users mr-1"></i> <?php echo $quiz['attempts_count']; ?> attempts</span>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="questions.php?assessment_id=<?php echo $quiz['id']; ?>" class="text-purple-600 hover:text-purple-800" title="Add Questions">
                                <i class="fas fa-question-circle"></i>
                            </a>
                            <a href="quizzes-edit.php?id=<?php echo $quiz['id']; ?>" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>