<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['staff', 'volunteer', 'student']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get all enrolled courses with progress
$courses = $db->fetchAll("
    SELECT c.*,
           e.progress_percent,
           e.status,
           e.completed_at,
           e.enrolled_at,
           e.quiz_passed,
           e.last_accessed,
           q.id as assessment_id,
           q.passing_score as quiz_passing_score,
           (SELECT COUNT(*) FROM submissions WHERE user_id = ? AND assessment_id = q.id) as submissions,
           (SELECT COUNT(*) FROM module_progress mp 
            JOIN modules m ON mp.module_id = m.id 
            WHERE m.course_id = c.id 
              AND mp.enrollment_id = e.id 
              AND mp.is_completed = 1) as lessons_completed,
           (SELECT COUNT(*) FROM modules m WHERE m.course_id = c.id) as total_lessons
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    LEFT JOIN assessments q ON c.id = q.course_id AND q.is_published = 1
    WHERE e.user_id = ?
    ORDER BY e.enrolled_at DESC
", [$user_id, $user_id, $user_id]);

// Get overall statistics
$total_enrolled = count($courses);
$total_completed = count(array_filter($courses, fn($c) => $c['status']));
$total_in_progress = count(array_filter($courses, fn($c) => !$c['status'] && $c['progress_percent'] > 0));
$avg_progress = $total_enrolled > 0 ? round(array_sum(array_column($courses, 'progress_percent')) / $total_enrolled) : 0;

// Get recent activity (lesson completions)
$recent_activity = $db->fetchAll("
    SELECT lp.*, l.title as lesson_title, c.title as course_title, c.id as course_id
    FROM module_progress lp
    JOIN modules l ON lp.module_id = l.id
    JOIN courses c ON l.course_id = c.id
    JOIN enrollments en ON lp.enrollment_id = en.id
    WHERE en.user_id = ? AND lp.is_completed = 1
    ORDER BY lp.completed_at DESC
    LIMIT 10
", [$user_id]);

// Get quiz attempt history
$quiz_history = $db->fetchAll("
    SELECT s.*, q.title as quiz_title, c.title as course_title, c.id as course_id
    FROM submissions s
    JOIN assessments q ON s.assessment_id = q.id
    JOIN courses c ON q.course_id = c.id
    WHERE s.user_id = ? AND s.score IS NOT NULL
    ORDER BY s.submitted_at DESC
    LIMIT 10
", [$user_id]);

$page_title = 'My Progress';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">My Learning Progress</h1>
                <p class="text-gray-600 mt-1">Track your course completion and achievements</p>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-1"><?php echo $total_enrolled; ?></div>
                    <div class="text-sm text-gray-500">Enrolled</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-green-600 mb-1"><?php echo $total_completed; ?></div>
                    <div class="text-sm text-gray-500">Completed</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-yellow-600 mb-1"><?php echo $total_in_progress; ?></div>
                    <div class="text-sm text-gray-500">In Progress</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-pink-600 mb-1"><?php echo $avg_progress; ?>%</div>
                    <div class="text-sm text-gray-500">Avg Progress</div>
                </div>
            </div>
            
            <!-- Course Progress List -->
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-semibold text-lg">Course Progress</h3>
                    <a href="my-courses.php" class="text-sm text-pink-600 hover:text-pink-700">View All Courses →</a>
                </div>
                
                <?php if (empty($courses)): ?>
                <div class="p-12 text-center text-gray-500">
                    <i class="fas fa-book-open text-5xl mb-3 block text-gray-300"></i>
                    <p>You haven't enrolled in any courses yet.</p>
                    <a href="my-courses.php" class="inline-block mt-3 bg-pink-600 text-white px-4 py-2 rounded-lg text-sm">Browse Courses</a>
                </div>
                <?php else: ?>
                <div class="divide-y">
                    <?php foreach ($courses as $course): ?>
                    <div class="p-5 hover:bg-gray-50 transition">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <!-- Course Info -->
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-semibold text-gray-800"><?php echo escape($course['title']); ?></h4>
                                    <?php if ($course['is_featured']): ?>
                                    <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded">Mandatory</span>
                                    <?php endif; ?>
                                    <?php if ($course['status']): ?>
                                    <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded"><i class="fas fa-check mr-1"></i>Completed</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-sm text-gray-500 mb-2">Code: <?php echo escape($course['short_description'] ?? ''); ?></p>
                                
                                <!-- Progress Bar -->
                                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-1">
                                    <div class="bg-pink-600 h-2.5 rounded-full transition-all" style="width: <?php echo $course['progress_percent']; ?>%"></div>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500">
                                    <span><?php echo $course['progress_percent']; ?>% complete</span>
                                    <span><?php echo $course['lessons_completed']; ?>/<?php echo $course['total_lessons']; ?> lessons</span>
                                </div>
                            </div>
                            
                            <!-- Status & Action -->
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <?php if ($course['quiz_passed']): ?>
                                    <div class="text-green-600 text-sm font-medium"><i class="fas fa-check-circle mr-1"></i>Quiz Passed</div>
                                    <?php elseif ($course['submissions'] > 0): ?>
                                    <div class="text-yellow-600 text-sm"><i class="fas fa-redo mr-1"></i><?php echo $course['submissions']; ?> attempt(s)</div>
                                    <?php endif; ?>
                                    <?php if ($course['last_accessed']): ?>
                                    <div class="text-xs text-gray-400 mt-1">Last: <?php echo date('M d, Y', strtotime($course['last_accessed'])); ?></div>
                                    <?php endif; ?>
                                </div>
                                <a href="course-learn.php?id=<?php echo $course['id']; ?>" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition text-sm whitespace-nowrap">
                                    <?php echo $course['status'] ? 'Review' : 'Continue'; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Two Column Layout -->
            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-4 border-b bg-gray-50">
                        <h3 class="font-semibold text-lg"><i class="fas fa-history text-blue-500 mr-2"></i>Recent Activity</h3>
                    </div>
                    <div class="divide-y max-h-96 overflow-y-auto">
                        <?php if (empty($recent_activity)): ?>
                        <div class="p-8 text-center text-gray-500">
                            <p>No recent activity</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($recent_activity as $activity): ?>
                        <div class="p-4 flex items-start hover:bg-gray-50">
                            <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-800">Completed <span class="font-medium">"<?php echo escape($activity['lesson_title']); ?>"</span></p>
                                <p class="text-xs text-gray-500"><?php echo escape($activity['course_title']); ?></p>
                                <p class="text-xs text-gray-400 mt-1"><?php echo date('M d, Y \a\t H:i', strtotime($activity['completed_at'])); ?></p>
                            </div>
                            <a href="course-learn.php?id=<?php echo $activity['course_id']; ?>" class="text-pink-600 hover:text-pink-700 text-sm">View</a>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quiz History -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-4 border-b bg-gray-50">
                        <h3 class="font-semibold text-lg"><i class="fas fa-clipboard-list text-purple-500 mr-2"></i>Quiz History</h3>
                    </div>
                    <div class="divide-y max-h-96 overflow-y-auto">
                        <?php if (empty($quiz_history)): ?>
                        <div class="p-8 text-center text-gray-500">
                            <p>No quiz attempts yet</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($quiz_history as $quiz): ?>
                        <div class="p-4 flex items-start hover:bg-gray-50">
                            <div class="w-8 h-8 <?php echo $quiz['result'] === 'pass' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'; ?> rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas <?php echo $quiz['result'] === 'pass' ? 'fa-check' : 'fa-times'; ?> text-sm"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-800">
                                    <span class="font-medium"><?php echo escape($quiz['quiz_title']); ?></span>
                                    <span class="text-xs px-2 py-0.5 rounded <?php echo $quiz['result'] === 'pass' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> ml-2"><?php echo ucfirst($quiz['result']); ?></span>
                                </p>
                                <p class="text-xs text-gray-500"><?php echo escape($quiz['course_title']); ?></p>
                                <div class="flex items-center gap-3 mt-1 text-xs text-gray-400">
                                    <span>Score: <?php echo $quiz['percentage']; ?>%</span>
                                    <?php if ($quiz['time_taken']): ?>
                                    <span>Time: <?php echo gmdate('H:i:s', $quiz['time_taken']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <a href="quiz-results.php?attempt_id=<?php echo $quiz['id']; ?>" class="text-pink-600 hover:text-pink-700 text-sm">Details</a>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>