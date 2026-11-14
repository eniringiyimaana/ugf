<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$assessment_id = (int)($_GET['assessment_id'] ?? 0);
$error = '';
$success = '';

// Verify quiz exists
$quiz = $db->fetch("
    SELECT q.*, c.title as course_title, c.code as course_code 
    FROM assessments q 
    JOIN courses c ON q.course_id = c.id 
    WHERE q.id = ?
", [$assessment_id]);

if (!$quiz) {
    setAlert('Quiz not found.', 'error');
    redirect('/manager/quizzes.php');
}

// Handle Add Question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_question') {
    $question_type = $_POST['question_type'] ?? 'multiple_choice';
    $question_text = sanitizeInput($_POST['question_text'] ?? '');
    $points = (int)($_POST['points'] ?? 1);
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    
    if (empty($question_text)) {
        $error = 'Question text is required.';
    } else {
        $options_json = null;
        $correct_answer = null;
        
        if ($question_type === 'multiple_choice') {
            $options = $_POST['options'] ?? [];
            $correct_index = (int)($_POST['correct_option'] ?? 0);
            $clean_options = [];
            foreach ($options as $opt_text) {
                if (!empty(trim($opt_text))) {
                    $clean_options[] = sanitizeInput($opt_text);
                }
            }
            if (count($clean_options) < 2) {
                $error = 'At least 2 options are required for multiple choice questions.';
            } else {
                $options_json = json_encode(array_values($clean_options));
                $correct_answer = (string)$correct_index;
            }
        } elseif ($question_type === 'true_false') {
            $correct_answer = $_POST['correct_answer'] ?? 'true';
            $options_json = '["True","False"]';
            $correct_answer = ($correct_answer === 'true') ? '0' : '1';
        } elseif ($question_type === 'short_answer') {
            // Store expected answer for auto-grading (optional)
            $correct_answer = sanitizeInput($_POST['short_answer'] ?? '');
            if ($correct_answer === '') {
                $correct_answer = null;
            }
        }
        
        if (!$error) {
            $question_id = $db->insert('questions', [
                'assessment_id' => $assessment_id,
                'question_text' => $question_text,
                'question_type' => $question_type,
                'options' => $options_json,
                'correct_answer' => $correct_answer,
                'points' => $points,
                'sort_order' => $sort_order
            ]);
            
            if ($question_id) {
                logActivity($_SESSION['user_id'], 'add_question', "Added question to quiz #{$assessment_id}");
                $success = 'Question added successfully!';
            } else {
                $error = 'Failed to add question.';
            }
        }
    }
}

// Handle Delete Question
if (isset($_GET['delete_question'])) {
    $question_id = (int)$_GET['delete_question'];
    $db->query("DELETE FROM questions WHERE id = ? AND assessment_id = ?", [$question_id, $assessment_id]);
    setAlert('Question deleted.', 'success');
    redirect("/manager/questions.php?assessment_id={$assessment_id}");
}

// Get existing questions
$questions = $db->fetchAll("
    SELECT * FROM questions 
    WHERE assessment_id = ? 
    ORDER BY sort_order, id
", [$assessment_id]);

// Get total points
$total_points = $db->fetch("SELECT SUM(points) as total FROM questions WHERE assessment_id = ?", [$assessment_id])['total'] ?? 0;

$page_title = 'Manage Questions: ' . $quiz['title'];
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <a href="quizzes.php" class="text-gray-600 hover:text-gray-800 mr-4">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Manage Questions</h1>
                        <p class="text-gray-600 text-sm">
                            Quiz: <span class="font-medium"><?php echo escape($quiz['title']); ?></span> 
                            (<?php echo escape($quiz['course_code']); ?>)
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-sm text-gray-500">Total Points: <strong class="text-pink-600"><?php echo $total_points; ?></strong></span>
                </div>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <!-- Existing Questions -->
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="p-4 border-b flex justify-between items-center">
                    <h3 class="font-semibold text-gray-800">Existing Questions (<?php echo count($questions); ?>)</h3>
                    <a href="#addQuestion" class="text-pink-600 hover:text-pink-700 text-sm font-medium">
                        <i class="fas fa-plus"></i> Jump to Add New
                    </a>
                </div>
                
                <?php if (empty($questions)): ?>
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-question-circle text-4xl text-gray-300 mb-3"></i>
                    <p>No questions added yet.</p>
                </div>
                <?php else: ?>
                <div class="divide-y">
                    <?php foreach ($questions as $index => $q): ?>
                    <?php 
                        $options = json_decode($q['options'] ?? '[]', true) ?: [];
                        $correct_index = $q['correct_answer'] ?? null;
                    ?>
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded">#<?php echo $index + 1; ?></span>
                                    <span class="text-xs text-gray-500 uppercase"><?php echo str_replace('_', ' ', $q['question_type']); ?></span>
                                    <span class="text-xs text-pink-600 font-medium"><?php echo $q['points']; ?> pt<?php echo $q['points'] > 1 ? 's' : ''; ?></span>
                                </div>
                                <p class="text-gray-800 font-medium mb-2"><?php echo nl2br(escape($q['question_text'])); ?></p>
                                
                                <?php if (!empty($options)): ?>
                                <div class="ml-4 space-y-1">
                                    <?php foreach ($options as $opt_index => $opt_text): ?>
                                    <div class="flex items-center text-sm <?php echo (string)$opt_index === (string)$correct_index ? 'text-green-700 font-medium' : 'text-gray-600'; ?>">
                                        <i class="fas <?php echo (string)$opt_index === (string)$correct_index ? 'fa-check-circle text-green-500' : 'fa-circle text-gray-300'; ?> mr-2"></i>
                                        <?php echo escape($opt_text); ?>
                                        <?php if ((string)$opt_index === (string)$correct_index): ?>
                                            <span class="ml-2 text-xs bg-green-100 text-green-700 px-1.5 py-0.5 rounded">Correct</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php elseif ($q['question_type'] === 'short_answer'): ?>
                                <p class="text-sm text-gray-500 italic ml-4">Short answer: <?php echo escape($q['correct_answer'] ?? 'Manual grading'); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="ml-4">
                                <a href="?assessment_id=<?php echo $assessment_id; ?>&delete_question=<?php echo $q['id']; ?>" 
                                   onclick="return confirm('Delete this question?')"
                                   class="text-red-500 hover:text-red-700 p-2">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Add New Question Form -->
            <div id="addQuestion" class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Add New Question</h3>
                
                <form method="POST" action="" class="space-y-6">
                    <input type="hidden" name="action" value="add_question">
                    
                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Question Type *</label>
                            <select name="question_type" id="questionType" onchange="toggleQuestionType()" 
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                                <option value="multiple_choice">Multiple Choice</option>
                                <option value="true_false">True / False</option>
                                <option value="short_answer">Short Answer</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Points *</label>
                            <input type="number" name="points" value="1" min="1" max="100" required
                                   class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Sort Order</label>
                            <input type="number" name="sort_order" value="<?php echo count($questions) + 1; ?>" min="0"
                                   class="w-full px-4 py-2 border rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Question Text *</label>
                        <textarea name="question_text" rows="3" required
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500"
                                  placeholder="Enter your question here..."></textarea>
                    </div>
                    
                    <!-- Multiple Choice Options -->
                    <div id="mcOptions" class="space-y-3">
                        <label class="block text-gray-700 font-medium">Answer Options</label>
                        <p class="text-sm text-gray-500 mb-2">Select the radio button next to the correct answer.</p>
                        
                        <?php for ($i = 0; $i < 4; $i++): ?>
                        <div class="flex items-center gap-3">
                            <input type="radio" name="correct_option" value="<?php echo $i; ?>" <?php echo $i === 0 ? 'checked' : ''; ?> 
                                   class="w-4 h-4 text-pink-600">
                            <input type="text" name="options[<?php echo $i; ?>]" placeholder="Option <?php echo $i + 1; ?>" 
                                   class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500" required>
                        </div>
                        <?php endfor; ?>
                    </div>
                    
                    <!-- True/False Options -->
                    <div id="tfOptions" class="hidden space-y-3">
                        <label class="block text-gray-700 font-medium">Correct Answer</label>
                        <div class="flex gap-4">
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="correct_answer" value="true" checked class="mr-2">
                                <span>True</span>
                            </label>
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="correct_answer" value="false" class="mr-2">
                                <span>False</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Short Answer - Correct Answer -->
                    <div id="saOptions" class="hidden">
                        <label class="block text-gray-700 font-medium mb-2">Expected Answer (optional)</label>
                        <input type="text" name="short_answer" class="w-full px-4 py-2 border rounded-lg" 
                               placeholder="Enter the expected answer for auto-grading (optional, leave empty for manual grading)">
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <a href="quizzes.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Done</a>
                        <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                            <i class="fas fa-plus mr-2"></i> Add Question
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleQuestionType() {
    const type = document.getElementById('questionType').value;
    document.getElementById('mcOptions').classList.toggle('hidden', type !== 'multiple_choice');
    document.getElementById('tfOptions').classList.toggle('hidden', type !== 'true_false');
    document.getElementById('saOptions').classList.toggle('hidden', type !== 'short_answer');
    
    // Toggle required attributes on option inputs
    const mcInputs = document.querySelectorAll('#mcOptions input[type="text"]');
    mcInputs.forEach(input => {
        input.required = (type === 'multiple_choice');
    });
    
    // Toggle required on correct_answer for true_false
    const tfInputs = document.querySelectorAll('#tfOptions input[type="radio"]');
    tfInputs.forEach(input => {
        input.required = (type === 'true_false');
    });
}

// Initialize on load
toggleQuestionType();
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>