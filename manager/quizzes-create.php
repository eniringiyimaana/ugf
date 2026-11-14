<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$error = '';

// Get courses for dropdown
$courses = $db->fetchAll("SELECT id, title, code FROM courses WHERE status = 'published' ORDER BY title");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'course_id' => (int)$_POST['course_id'],
        'title' => sanitizeInput($_POST['title']),
        'description' => sanitizeInput($_POST['description']),
        'passing_score' => (int)$_POST['passing_score'],
        'time_limit' => $_POST['time_limit'] ? (int)$_POST['time_limit'] : null,
        'randomize_questions' => isset($_POST['randomize_questions']) ? 1 : 0,
        'max_attempts' => (int)$_POST['max_attempts'],
        'show_answers' => isset($_POST['show_answers']) ? 1 : 0,
        'status' => $_POST['status']
    ];
    
    $assessment_id = $db->insert('assessments', $data);
    
    if ($assessment_id) {
        logActivity($_SESSION['user_id'], 'create_quiz', "Created quiz: {$data['title']}");
        setAlert('Quiz created successfully! Now add questions.', 'success');
        redirect("/manager/questions.php?assessment_id={$assessment_id}");
    } else {
        $error = 'Failed to create quiz';
    }
}

$page_title = 'Create Quiz';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center mb-6">
                <a href="quizzes.php" class="text-gray-600 hover:text-gray-800 mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-800">Create New Quiz</h1>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="bg-white rounded-lg shadow p-6">
                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Select Course *</label>
                        <select name="course_id" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            <option value="">Choose a course</option>
                            <?php foreach ($courses as $course): ?>
                            <option value="<?php echo $course['id']; ?>">
                                <?php echo escape($course['title']); ?> (<?php echo $course['short_description'] ?? ''; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Quiz Title *</label>
                        <input type="text" name="title" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500"></textarea>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Passing Score (%) *</label>
                            <input type="number" name="passing_score" value="70" min="0" max="100" required class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Time Limit (minutes)</label>
                            <input type="number" name="time_limit" placeholder="No limit if empty" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Max Attempts</label>
                            <input type="number" name="max_attempts" value="3" min="1" max="10" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-2 border rounded-lg">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="randomize_questions" value="1" class="mr-2">
                            <span class="text-gray-700">Randomize question order</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="show_answers" value="1" checked class="mr-2">
                            <span class="text-gray-700">Show correct answers after completion</span>
                        </label>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="quizzes.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                            Create Quiz & Add Questions
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>