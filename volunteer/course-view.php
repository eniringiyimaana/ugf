<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'staff', 'student']);

$db = Database::getInstance();
$course_id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if (!$course_id) {
    redirect('/volunteer/my-courses.php');
}

// Get course details
$course = $db->fetch("
    SELECT c.*, cat.name as category_name, CONCAT(u.first_name, ' ', u.last_name) as creator_name
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.id
    LEFT JOIN users u ON c.instructor_id = u.id
    WHERE c.id = ? AND c.status = 'published'
", [$course_id]);

if (!$course) {
    redirect('/volunteer/my-courses.php');
}

// Get user's progress for this course
$progress = $db->fetch("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?", [$user_id, $course_id]);

// Get all lessons
$lessons = $db->fetchAll("
    SELECT l.*, lp.is_completed, lp.completed_at,
           COALESCE(lp.is_completed, 0) as status
    FROM modules l
    LEFT JOIN enrollments en ON en.course_id = l.course_id AND en.user_id = ?
    LEFT JOIN module_progress lp ON lp.module_id = l.id AND lp.enrollment_id = en.id
    WHERE l.course_id = ?
    ORDER BY l.sort_order
", [$user_id, $course_id]);

// Get quiz info
$quiz = $db->fetch("SELECT * FROM assessments WHERE course_id = ? AND is_published = 1", [$course_id]);

// Get total enrolled count
$enrolled_count = $db->fetch("SELECT COUNT(*) as count FROM enrollments WHERE course_id = ?", [$course_id])['count'] ?? 0;

// Get course materials
$materials = $db->fetchAll("SELECT * FROM modules WHERE course_id = ? ORDER BY sort_order", [$course_id]);

$page_title = $course['title'];
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-5xl mx-auto">
            <!-- Back Button -->
            <a href="my-courses.php" class="text-pink-600 hover:text-pink-700 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-1"></i> Back to My Courses
            </a>
            
            <!-- Course Header -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                <?php if ($course['image']): ?>
                <img src="<?php echo ASSETS_URL . '/uploads/courses/' . $course['image']; ?>" class="w-full h-64 object-cover">
                <?php else: ?>
                <div class="w-full h-64 bg-gradient-to-r from-pink-400 to-purple-600 flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white text-6xl"></i>
                </div>
                <?php endif; ?>
                
                <div class="p-6">
                    <div class="flex flex-wrap gap-2 mb-3">
                        <?php if ($course['is_featured']): ?>
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-exclamation-circle mr-1"></i> Mandatory
                        </span>
                        <?php endif; ?>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm"><?php echo ucfirst($course['difficulty']); ?></span>
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm"><?php echo $course['duration_hours'] ? $course['duration_hours'] . ' hours' : 'Self-paced'; ?></span>
                        <?php if ($course['category_name']): ?>
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm"><?php echo escape($course['category_name']); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-800 mb-2"><?php echo escape($course['title']); ?></h1>
                    <p class="text-gray-500 mb-4">Code: <?php echo escape($course['short_description'] ?? ''); ?> | Created by <?php echo escape($course['creator_name'] ?? 'System'); ?></p>
                    
                    <p class="text-gray-600 text-lg mb-6"><?php echo nl2br(escape($course['description'])); ?></p>
                    
                    <?php if ($course['learning_objectives']): ?>
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2"><i class="fas fa-bullseye text-pink-600 mr-2"></i>Learning Objectives</h3>
                        <p class="text-gray-600"><?php echo nl2br(escape($course['learning_objectives'])); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Progress & Action -->
                    <div class="flex flex-wrap items-center gap-4">
                        <?php if ($progress): ?>
                        <div class="flex-1 min-w-[200px]">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Your Progress</span>
                                <span class="font-medium"><?php echo $progress['progress_percent']; ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-pink-600 h-3 rounded-full transition-all" style="width: <?php echo $progress['progress_percent']; ?>%"></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (empty($lessons) && empty($materials)): ?>
                        <!-- No content yet -->
                        <div class="px-6 py-3 bg-gray-100 text-gray-600 rounded-lg font-medium">
                            <i class="fas fa-clock mr-2"></i>Content Coming Soon
                        </div>
                        <?php else: ?>
                        <a href="course-learn.php?id=<?php echo $course_id; ?>" class="bg-pink-600 text-white px-8 py-3 rounded-lg hover:bg-pink-700 transition font-medium">
                            <?php 
                            if (!$progress) echo '<i class="fas fa-play mr-2"></i>Start Course';
                            elseif ($progress['status']) echo '<i class="fas fa-redo mr-2"></i>Review Course';
                            else echo '<i class="fas fa-play mr-2"></i>Continue Learning';
                            ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Course Content -->
            <div class="grid lg:grid-cols-3 gap-6">
                <!-- Lessons List -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-4 border-b bg-gray-50">
                            <h3 class="font-semibold text-lg">Course Content</h3>
                            <p class="text-sm text-gray-500"><?php echo count($lessons); ?> lessons</p>
                        </div>
                        <div class="divide-y">
                            <?php foreach ($lessons as $index => $lesson): ?>
                            <div class="p-4 flex items-center hover:bg-gray-50">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center mr-4 
                                    <?php echo $lesson['status'] ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500'; ?>">
                                    <?php if ($lesson['status']): ?>
                                    <i class="fas fa-check"></i>
                                    <?php else: ?>
                                    <span class="text-sm font-medium"><?php echo $index + 1; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-800"><?php echo escape($lesson['title']); ?></h4>
                                    <?php if ($lesson['duration']): ?>
                                    <p class="text-sm text-gray-500"><?php echo $lesson['duration']; ?> hours</p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($lesson['video_url']): ?>
                                <i class="fas fa-video text-gray-400 mr-3"></i>
                                <?php endif; ?>
                                <?php if ($lesson['status']): ?>
                                <span class="text-xs text-green-600 font-medium">Completed</span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                            
                            <?php if (empty($lessons)): ?>
                            <div class="p-8 text-center text-gray-500">
                                <i class="fas fa-book-open text-4xl mb-3 block"></i>
                                <p>No lessons available yet.</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Materials Section -->
                    <?php if (!empty($materials)): ?>
                    <div class="bg-white rounded-lg shadow mt-6">
                        <div class="p-4 border-b bg-gray-50">
                            <h3 class="font-semibold text-lg"><i class="fas fa-folder-open text-pink-600 mr-2"></i>Course Materials</h3>
                        </div>
                        <div class="divide-y">
                            <?php foreach ($materials as $m): ?>
                            <div class="p-4 flex items-center hover:bg-gray-50">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                    <i class="fas <?php echo match($m['file_type']) {
                                        'pdf' => 'fa-file-pdf',
                                        'docx' => 'fa-file-word',
                                        'ppt' => 'fa-file-powerpoint',
                                        'video' => 'fa-file-video',
                                        'image' => 'fa-file-image',
                                        default => 'fa-file'
                                    }; ?>"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-800"><?php echo escape($m['title']); ?></h4>
                                    <p class="text-sm text-gray-500"><?php echo escape($m['file_name']); ?></p>
                                </div>
                                <a href="<?php echo escape($m['file_path']); ?>" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800 px-4 py-2 border border-blue-200 rounded-lg hover:bg-blue-50 text-sm">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Sidebar Info -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Quiz Info -->
                    <?php if ($quiz): ?>
                    <div class="bg-white rounded-lg shadow p-4">
                        <h3 class="font-semibold mb-3"><i class="fas fa-question-circle text-purple-600 mr-2"></i>Final Quiz</h3>
                        <div class="space-y-2 text-sm">
                            <p class="flex justify-between">
                                <span class="text-gray-500">Passing Score:</span>
                                <span class="font-medium"><?php echo $quiz['passing_score']; ?>%</span>
                            </p>
                            <p class="flex justify-between">
                                <span class="text-gray-500">Time Limit:</span>
                                <span class="font-medium"><?php echo $quiz['time_limit_minutes'] ? $quiz['time_limit_minutes'] . ' min' : 'No limit'; ?></span>
                            </p>
                            <p class="flex justify-between">
                                <span class="text-gray-500">Max Attempts:</span>
                                <span class="font-medium"><?php echo $quiz['max_attempts']; ?></span>
                            </p>
                        </div>
                        <?php if ($progress && $progress['progress_percent'] >= 100 && !$progress['quiz_passed']): ?>
                        <a href="quiz-take.php?id=<?php echo $quiz['id']; ?>" class="block mt-4 text-center bg-purple-600 text-white py-2 rounded hover:bg-purple-700 text-sm">
    <i class="fas fa-play mr-1"></i> Take Quiz
</a>
                        <?php elseif ($progress && $progress['quiz_passed']): ?>
                        <div class="mt-4 text-center text-green-600 text-sm">
                            <i class="fas fa-check-circle mr-1"></i> Quiz Passed!
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Stats -->
                    <div class="bg-white rounded-lg shadow p-4">
                        <h3 class="font-semibold mb-3">Course Stats</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-users text-blue-500 w-6"></i>
                                <span class="text-gray-600"><?php echo $enrolled_count; ?> enrolled</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-certificate text-yellow-500 w-6"></i>
                                <span class="text-gray-600"><?php echo $course['is_featured'] ? 'Certificate awarded' : 'No certificate'; ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-redo text-green-500 w-6"></i>
                                <span class="text-gray-600"><?php echo $course['retake_allowed'] ? 'Retakes allowed' : 'No retakes'; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>