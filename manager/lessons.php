<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);
$db = Database::getInstance();
$course_id = (int)($_GET['course_id'] ?? 0);
$course = $db->fetch("SELECT * FROM courses WHERE id = ?", [$course_id]);

if (!$course) {
    redirect('/manager/courses.php');
}

// Handle Add/Edit Lesson
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $module_id = (int)($_POST['module_id'] ?? 0);
    $data = [
        'course_id' => $course_id,
        'title' => sanitizeInput($_POST['title']),
        'content' => sanitizeInput($_POST['content']),
        'video_url' => sanitizeInput($_POST['video_url'] ?? ''),
        'duration_minutes' => (int)($_POST['duration_minutes'] ?? 0),
        'sort_order' => (int)($_POST['sort_order'] ?? 0),
        'is_free_preview' => isset($_POST['is_free_preview']) ? 1 : 0,
        'description' => ''
    ];
    
    if ($module_id) {
        $db->update('modules', $data, 'id = ? AND course_id = ?', [$module_id, $course_id]);
        setAlert('Lesson updated!', 'success');
    } else {
        $db->insert('modules', $data);
        setAlert('Lesson added!', 'success');
    }
    redirect("/manager/lessons.php?course_id={$course_id}");
}

// Handle Delete
if (isset($_GET['delete'])) {
    $db->query("DELETE FROM modules WHERE id = ? AND course_id = ?", [(int)$_GET['delete'], $course_id]);
    setAlert('Lesson deleted.', 'success');
    redirect("/manager/lessons.php?course_id={$course_id}");
}

// Get all lessons
$lessons = $db->fetchAll("SELECT * FROM modules WHERE course_id = ? ORDER BY sort_order, id", [$course_id]);

// Get lesson to edit
$edit_lesson = null;
if (isset($_GET['edit'])) {
    $edit_lesson = $db->fetch("SELECT * FROM modules WHERE id = ? AND course_id = ?", [(int)$_GET['edit'], $course_id]);
}

$page_title = 'Manage Lessons - ' . $course['title'];
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="flex items-center mb-6">
                <a href="courses.php" class="text-gray-600 hover:text-gray-800 mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Manage Lessons</h1>
                    <p class="text-gray-600"><?php echo escape($course['title']); ?> (<?php echo escape($course['short_description'] ?? ''); ?>)</p>
                </div>
            </div>
            
            <!-- Add/Edit Form -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4"><?php echo $edit_lesson ? 'Edit Lesson' : 'Add New Lesson'; ?></h3>
                <form method="POST" action="" class="space-y-4">
                    <input type="hidden" name="module_id" value="<?php echo $edit_lesson['id'] ?? ''; ?>">
                    
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Lesson Title *</label>
                            <input type="text" name="title" required 
                                   value="<?php echo escape($edit_lesson['title'] ?? ''); ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Duration (minutes)</label>
                            <input type="number" name="duration_minutes" 
                                   value="<?php echo $edit_lesson['duration_minutes'] ?? ''; ?>"
                                   class="w-full px-4 py-2 border rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Video URL (optional)</label>
                        <input type="url" name="video_url" 
                               value="<?php echo escape($edit_lesson['video_url'] ?? ''); ?>"
                               placeholder="https://youtube.com/watch?v=... or direct MP4 link"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Lesson Content *</label>
                        <textarea name="content" rows="8" required
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500"
                                  placeholder="Enter the lesson text content here..."><?php echo escape($edit_lesson['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Sort Order</label>
                            <input type="number" name="sort_order" 
                                   value="<?php echo $edit_lesson['sort_order'] ?? count($lessons); ?>"
                                   class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div class="flex items-center">
                            <label class="flex items-center mt-6">
                                <input type="checkbox" name="is_free_preview" value="1" 
                                       <?php echo ($edit_lesson['is_free_preview'] ?? 0) ? 'checked' : ''; ?> class="mr-2">
                                <span class="text-gray-700">Free Preview (allow without enrollment)</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <?php if ($edit_lesson): ?>
                        <a href="lessons.php?course_id=<?php echo $course_id; ?>" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                        <?php endif; ?>
                        <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700">
                            <?php echo $edit_lesson ? 'Update Lesson' : 'Add Lesson'; ?>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Lessons List -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-semibold">Course Lessons (<?php echo count($lessons); ?>)</h3>
                    <div class="space-x-2">
                        <a href="materials.php?course_id=<?php echo $course_id; ?>" class="text-sm text-blue-600 hover:text-blue-700">
                            <i class="fas fa-file"></i> Materials
                        </a>
                        <a href="quizzes.php?course_id=<?php echo $course_id; ?>" class="text-sm text-purple-600 hover:text-purple-700">
                            <i class="fas fa-question-circle"></i> Quizzes
                        </a>
                    </div>
                </div>
                
                <?php if (empty($lessons)): ?>
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-book-open text-5xl mb-3 block text-gray-300"></i>
                    <p>No lessons added yet.</p>
                    <p class="text-sm mt-1">Add lessons above to build your course content.</p>
                </div>
                <?php else: ?>
                <div class="divide-y">
                    <?php foreach ($lessons as $index => $lesson): ?>
                    <div class="p-4 flex items-center hover:bg-gray-50">
                        <div class="w-10 h-10 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center mr-4 font-bold">
                            <?php echo $index + 1; ?>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-800"><?php echo escape($lesson['title']); ?></h4>
                            <div class="flex items-center gap-3 text-sm text-gray-500 mt-1">
                                <?php if ($lesson['duration_minutes']): ?>
                                <span><i class="fas fa-clock mr-1"></i><?php echo $lesson['duration_minutes']; ?> min</span>
                                <?php endif; ?>
                                <?php if ($lesson['video_url']): ?>
                                <span><i class="fas fa-video mr-1"></i>Video</span>
                                <?php endif; ?>
                                <?php if ($lesson['is_free_preview']): ?>
                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">Free Preview</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="?course_id=<?php echo $course_id; ?>&edit=<?php echo $lesson['id']; ?>" 
                               class="text-blue-600 hover:text-blue-800 p-2" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?course_id=<?php echo $course_id; ?>&delete=<?php echo $lesson['id']; ?>" 
                               onclick="return confirm('Delete this lesson?')"
                               class="text-red-600 hover:text-red-800 p-2" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>