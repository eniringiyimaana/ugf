<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'staff', 'student']);

$db = Database::getInstance();
$course_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get course details
$course = $db->fetch("SELECT * FROM courses WHERE id = ? AND status = 'published'", [$course_id]);
if (!$course) {
    redirect('/volunteer/my-courses.php');
}

// Get or create progress
$progress = $db->fetch("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?", [$user_id, $course_id]);
if (!$progress) {
    $db->insert('enrollments', [
        'user_id' => $user_id,
        'course_id' => $course_id,
        'progress_percent' => 0,
        'enrolled_at' => date('Y-m-d H:i:s')
    ]);
    $progress = $db->fetch("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?", [$user_id, $course_id]);
}

// Get lessons
$lessons = $db->fetchAll("SELECT * FROM modules WHERE course_id = ? ORDER BY sort_order", [$course_id]);

// Get completed lessons
$completed_lessons = $db->fetchAll("
    SELECT module_id FROM module_progress 
    WHERE enrollment_id = ? AND is_completed = 1
", [$progress['id']]);
$completed_ids = array_column($completed_lessons, 'module_id');

// Get quiz
$quiz = $db->fetch("SELECT * FROM assessments WHERE course_id = ? AND is_published = 1", [$course_id]);

// Get course materials
$materials = $db->fetchAll("SELECT * FROM modules WHERE course_id = ? ORDER BY sort_order", [$course_id]);

$page_title = $course['title'];
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <div class="p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Course Header -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <a href="my-courses.php" class="text-pink-600 hover:text-pink-700 mb-2 inline-block">
                            <i class="fas fa-arrow-left"></i> Back to Courses
                        </a>
                        <h1 class="text-2xl font-bold text-gray-800 mt-2"><?php echo escape($course['title']); ?></h1>
                        <p class="text-gray-600 mt-1"><?php echo escape($course['short_description'] ?? ''); ?></p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Overall Progress</div>
                        <div class="text-3xl font-bold text-pink-600"><?php echo $progress['progress_percent']; ?>%</div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-pink-600 h-3 rounded-full transition-all" style="width: <?php echo $progress['progress_percent']; ?>%"></div>
                    </div>
                </div>
            </div>
            
            <?php if (empty($lessons) && empty($materials)): ?>
            <!-- NO CONTENT STATE -->
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No Content Available Yet</h3>
                <p class="text-gray-500 mb-4">This course doesn't have any lessons or materials yet.</p>
                <p class="text-sm text-gray-400 mb-6">Please check back later or contact your training manager.</p>
                <a href="my-courses.php" class="inline-block bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Back to My Courses
                </a>
            </div>
            <?php else: ?>
            
            <div class="grid lg:grid-cols-3 gap-6">
                <!-- Lessons Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow sticky top-6">
                        <div class="p-4 border-b bg-gray-50">
                            <h3 class="font-semibold">Course Content</h3>
                        </div>
                        <div class="divide-y">
                            <?php foreach ($lessons as $index => $lesson): ?>
                            <div class="p-4 hover:bg-gray-50 <?php echo isset($_GET['lesson']) && $_GET['lesson'] == $lesson['id'] ? 'bg-pink-50' : ''; ?>">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 mr-3">
                                        <?php if (in_array($lesson['id'], $completed_ids)): ?>
                                        <i class="fas fa-check-circle text-green-500"></i>
                                        <?php else: ?>
                                        <i class="far fa-circle text-gray-400"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1">
                                        <a href="?id=<?php echo $course_id; ?>&lesson=<?php echo $lesson['id']; ?>" class="block">
                                            <h4 class="font-medium text-gray-800"><?php echo escape($lesson['title']); ?></h4>
                                            <?php if ($lesson['duration']): ?>
                                            <p class="text-xs text-gray-500 mt-1"><?php echo $lesson['duration']; ?> hours</p>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <!-- Materials Section in Sidebar -->
                            <?php if (!empty($materials)): ?>
                            <div class="p-4 bg-blue-50">
                                <h4 class="font-medium text-gray-800 mb-2"><i class="fas fa-folder-open mr-2 text-blue-500"></i>Materials</h4>
                                <?php foreach ($materials as $m): ?>
                                <div class="flex items-center py-2">
                                    <i class="fas <?php echo match($m['file_type']) {
                                        'pdf' => 'fa-file-pdf text-red-500',
                                        'docx' => 'fa-file-word text-blue-500',
                                        'ppt' => 'fa-file-powerpoint text-orange-500',
                                        'video' => 'fa-file-video text-purple-500',
                                        'image' => 'fa-file-image text-green-500',
                                        default => 'fa-file text-gray-500'
                                    }; ?> mr-2"></i>
                                    <a href="<?php echo escape($m['file_path']); ?>" target="_blank" class="text-sm text-gray-700 hover:text-pink-600 truncate">
                                        <?php echo escape($m['title']); ?>
                                    </a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            
                           <?php if ($quiz): ?>
<div class="p-4 <?php echo $progress['quiz_passed'] ? 'bg-green-50' : ($progress['progress_percent'] >= 100 ? 'bg-yellow-50' : 'opacity-50'); ?>">
    <div class="flex items-start">
        <div class="flex-shrink-0 mr-3">
            <?php if ($progress['quiz_passed']): ?>
                <i class="fas fa-check-circle text-green-500"></i>
            <?php elseif ($progress['progress_percent'] >= 100): ?>
                <i class="fas fa-question-circle text-yellow-500"></i>
            <?php else: ?>
                <i class="fas fa-lock text-gray-400"></i>
            <?php endif; ?>
        </div>
        <div class="flex-1">
            <h4 class="font-medium text-gray-800">Final Quiz</h4>
            <p class="text-xs text-gray-500 mt-1">Passing score: <?php echo $quiz['passing_score']; ?>%</p>
            
            <?php if ($progress['progress_percent'] >= 100 && !$progress['quiz_passed']): ?>
                <a href="quiz-take.php?id=<?php echo $quiz['id']; ?>" 
                   class="inline-block mt-2 text-sm bg-pink-600 text-white px-3 py-1 rounded hover:bg-pink-700">
                    <i class="fas fa-play mr-1"></i> Take Quiz Now
                </a>
            <?php elseif ($progress['quiz_passed']): ?>
                <span class="text-xs text-green-600 font-medium mt-1 block">Quiz passed!</span>
            <?php else: ?>
                <span class="text-xs text-gray-400 mt-1 block">Complete all lessons to unlock</span>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Lesson Content -->
                <div class="lg:col-span-2">
                    <?php
                    $module_id = isset($_GET['lesson']) ? (int)$_GET['lesson'] : ($lessons[0]['id'] ?? 0);
                    $current_lesson = $db->fetch("SELECT * FROM modules WHERE id = ? AND course_id = ?", [$module_id, $course_id]);
                    
                    if ($current_lesson):
                    ?>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4"><?php echo escape($current_lesson['title']); ?></h2>
                        
                        <?php if ($current_lesson['video_url']): ?>
                        <div class="mb-6">
                            <div class="aspect-w-16 aspect-h-9 bg-black rounded-lg overflow-hidden">
                                <video controls class="w-full">
                                    <source src="<?php echo $current_lesson['video_url']; ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="prose max-w-none mb-6">
                            <?php echo nl2br(escape($current_lesson['content'])); ?>
                        </div>
                        
                        <!-- Mark Complete Button -->
                        <?php if (!in_array($current_lesson['id'], $completed_ids)): ?>
                        <!-- NEW (absolute path - always works) -->
<form method="POST" action="<?php echo BASE_URL; ?>staff/lesson-complete.php" class="mt-6">
                            <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                            <input type="hidden" name="module_id" value="<?php echo $current_lesson['id']; ?>">
                            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-check mr-2"></i> Mark as Complete
                            </button>
                        </form>
                        <?php else: ?>
                        <div class="mt-6 p-4 bg-green-50 rounded-lg text-green-700">
                            <i class="fas fa-check-circle mr-2"></i> Lesson completed!
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="bg-white rounded-lg shadow p-12 text-center">
                        <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600">Select a lesson to begin</h3>
                        <p class="text-gray-500 mt-2">Choose a lesson from the sidebar to start learning.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>