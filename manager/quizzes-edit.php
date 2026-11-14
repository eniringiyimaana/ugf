<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['training_manager']);

$db = Database::getInstance();
$assessment_id = (int)($_GET['id'] ?? 0);

if (!$assessment_id) {
    setAlert('Invalid assessment ID.', 'error');
    redirect(BASE_URL . 'manager/quizzes.php');
}

// Fetch the assessment
$assessment = $db->fetch("SELECT * FROM assessments WHERE id = ?", [$assessment_id]);
if (!$assessment) {
    setAlert('Assessment not found.', 'error');
    redirect(BASE_URL . 'manager/quizzes.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $type = sanitizeInput($_POST['type'] ?? 'quiz');
    $time_limit_minutes = (int)($_POST['time_limit_minutes'] ?? 0);
    $passing_score = (int)($_POST['passing_score'] ?? 60);
    $max_attempts = (int)($_POST['max_attempts'] ?? 3);
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    $due_date = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
    
    if (empty($title)) {
        setAlert('Assessment title is required.', 'error');
    } else {
        $update_data = [
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'time_limit_minutes' => $time_limit_minutes,
            'passing_score' => $passing_score,
            'max_attempts' => $max_attempts,
            'is_published' => $is_published,
            'due_date' => $due_date
        ];
        
        if ($db->update('assessments', $update_data, 'id = ?', [$assessment_id])) {
            setAlert('Assessment updated successfully!', 'success');
            redirect(BASE_URL . 'manager/questions.php?assessment_id=' . $assessment_id);
        } else {
            setAlert('Failed to update assessment.', 'error');
        }
    }
}

$page_title = 'Edit Assessment';
include SHARED_PATH . '/layouts/header.php';
include SHARED_PATH . '/layouts/sidebar.php';
include SHARED_PATH . '/layouts/navbar.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="quizzes.php" class="text-gray-600 hover:text-gray-800 mr-4">
                <i class="fas fa-arrow-left"></i> Back to Assessments
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-4">Edit Assessment</h1>
            <p class="text-gray-600 mt-1">Update assessment details and settings</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Assessment Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required value="<?php echo escape($assessment['title']); ?>" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea name="description" rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500"><?php echo escape($assessment['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Type</label>
                        <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                            <option value="quiz" <?php echo ($assessment['type'] ?? '') === 'quiz' ? 'selected' : ''; ?>>Quiz</option>
                            <option value="assignment" <?php echo ($assessment['type'] ?? '') === 'assignment' ? 'selected' : ''; ?>>Assignment</option>
                            <option value="exam" <?php echo ($assessment['type'] ?? '') === 'exam' ? 'selected' : ''; ?>>Exam</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Time Limit (minutes)</label>
                        <input type="number" name="time_limit_minutes" value="<?php echo $assessment['time_limit_minutes'] ?? 0; ?>" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                        <p class="text-xs text-gray-500 mt-1">0 = No time limit</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Passing Score (%)</label>
                        <input type="number" name="passing_score" value="<?php echo $assessment['passing_score'] ?? 60; ?>" min="0" max="100"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Max Attempts</label>
                        <input type="number" name="max_attempts" value="<?php echo $assessment['max_attempts'] ?? 3; ?>" min="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Due Date</label>
                    <input type="datetime-local" name="due_date" value="<?php echo !empty($assessment['due_date']) ? date('Y-m-d\TH:i', strtotime($assessment['due_date'])) : ''; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                </div>
                
                <div>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_published" <?php echo ($assessment['is_published'] ?? 0) ? 'checked' : ''; ?> 
                               class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
                        <span class="ml-2 text-gray-700">Published (visible to learners)</span>
                    </label>
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700 transition font-medium">
                        <i class="fas fa-save mr-2"></i> Update Assessment
                    </button>
                    <a href="quizzes.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                </div>
            </form>
        </div>
        
        <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 mr-3 mt-1"></i>
                <div>
                    <p class="text-blue-800 font-medium">Need to manage questions?</p>
                    <a href="questions.php?assessment_id=<?php echo $assessment_id; ?>" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Click here to add or edit questions →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include SHARED_PATH . '/layouts/footer.php'; ?>