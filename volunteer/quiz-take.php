<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'staff', 'student']);

$db = Database::getInstance();
$assessment_id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Get quiz with course info
$quiz = $db->fetch("
    SELECT q.*, c.title as course_title, c.id as course_id 
    FROM assessments q 
    JOIN courses c ON q.course_id = c.id 
    WHERE q.id = ? AND q.is_published = 1
", [$assessment_id]);

if (!$quiz) {
    setAlert('Quiz not found or not available.', 'error');
    redirect(BASE_URL . 'volunteer/my-courses.php');
}

// Check if user has completed all lessons
$total_lessons = $db->fetch("SELECT COUNT(*) as count FROM modules WHERE course_id = ?", [$quiz['course_id']])['count'] ?? 0;
$completed_lessons = $db->fetch("
    SELECT COUNT(*) as count FROM module_progress lp
    JOIN modules l ON lp.module_id = l.id
    JOIN enrollments e ON lp.enrollment_id = e.id
    WHERE e.user_id = ? AND l.course_id = ? AND lp.is_completed = 1
", [$user_id, $quiz['course_id']])['count'] ?? 0;

if ($total_lessons > 0 && $completed_lessons < $total_lessons) {
    setAlert("Quiz locked: You have completed {$completed_lessons} of {$total_lessons} lessons. Please finish all lessons first.", 'warning');
    redirect(BASE_URL . 'volunteer/course-learn.php?id=' . $quiz['course_id']);
}

// Check attempt count
$attempts = $db->count('submissions', 'user_id = ? AND assessment_id = ?', [$user_id, $assessment_id]);

if ($attempts >= $quiz['max_attempts']) {
    setAlert('You have reached the maximum number of attempts for this quiz.', 'error');
    redirect(BASE_URL . 'volunteer/my-courses.php');
}

// Get questions
$questions = $db->fetchAll("SELECT * FROM questions WHERE assessment_id = ? ORDER BY sort_order", [$assessment_id]);

if (empty($questions)) {
    setAlert('This quiz has no questions yet.', 'error');
    redirect(BASE_URL . 'volunteer/my-courses.php');
}

// Create quiz attempt
$attempt_data = [
    'user_id' => $user_id,
    'assessment_id' => $assessment_id,
    'attempt_number' => $attempts + 1,
    'submitted_at' => date('Y-m-d H:i:s')
];
$attempt_id = $db->insert('submissions', $attempt_data);

$page_title = 'Quiz: ' . $quiz['title'];
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <div class="p-6">
        <div class="max-w-4xl mx-auto">
            <!-- Quiz Header -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800"><?php echo escape($quiz['title']); ?></h1>
                        <p class="text-gray-600 mt-1"><?php echo escape($quiz['course_title']); ?></p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Time Remaining</div>
                        <div class="quiz-timer text-2xl font-bold text-pink-600" id="timer">
                            <?php echo $quiz['time_limit_minutes'] ? gmdate("i:s", $quiz['time_limit_minutes'] * 60) : 'No limit'; ?>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-4 text-sm text-gray-600">
                    <span><i class="fas fa-redo mr-1"></i> Attempt <?php echo $attempts + 1; ?> of <?php echo $quiz['max_attempts']; ?></span>
                    <span><i class="fas fa-check-circle mr-1"></i> Passing: <?php echo $quiz['passing_score']; ?>%</span>
                    <span><i class="fas fa-list mr-1"></i> <?php echo count($questions); ?> questions</span>
                </div>
            </div>
            
            <!-- Quiz Form -->
            <form method="POST" action="quiz-submit.php" id="quizForm">
                <input type="hidden" name="attempt_id" value="<?php echo $attempt_id; ?>">
                <input type="hidden" name="assessment_id" value="<?php echo $assessment_id; ?>">
                
                <?php foreach ($questions as $index => $question): ?>
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold">Question <?php echo $index + 1; ?></h3>
                        <span class="text-sm text-gray-500"><?php echo $question['points']; ?> point(s)</span>
                    </div>
                    
                    <p class="text-gray-800 mb-4"><?php echo nl2br(escape($question['question_text'])); ?></p>
                    
                    <?php if ($question['question_type'] == 'multiple_choice'): ?>
                        <?php $options = json_decode($question['options'] ?? '[]', true) ?: []; ?>
                        <div class="space-y-3">
                            <?php foreach ($options as $opt_index => $opt_text): ?>
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition">
                                <input type="radio" name="question_<?php echo $question['id']; ?>" value="<?php echo $opt_index; ?>" class="mr-3 w-4 h-4 text-pink-600" required>
                                <span class="text-gray-700"><?php echo escape($opt_text); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($question['question_type'] == 'true_false'): ?>
                        <div class="space-y-3">
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition">
                                <input type="radio" name="question_<?php echo $question['id']; ?>" value="true" class="mr-3 w-4 h-4 text-pink-600" required>
                                <span class="text-gray-700">True</span>
                            </label>
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition">
                                <input type="radio" name="question_<?php echo $question['id']; ?>" value="false" class="mr-3 w-4 h-4 text-pink-600" required>
                                <span class="text-gray-700">False</span>
                            </label>
                        </div>
                    <?php elseif ($question['question_type'] == 'short_answer'): ?>
                        <textarea name="question_<?php echo $question['id']; ?>" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500" required placeholder="Type your answer here..."></textarea>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                
                <div class="flex justify-between items-center">
                    <a href="course-learn.php?id=<?php echo $quiz['course_id']; ?>" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Course
                    </a>
                    <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition font-medium">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Quiz
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Timer functionality
<?php if ($quiz['time_limit_minutes']): ?>
let timeLeft = <?php echo $quiz['time_limit_minutes'] * 60; ?>;
const timerElement = document.getElementById('timer');

const timerInterval = setInterval(() => {
    if (timeLeft <= 0) {
        clearInterval(timerInterval);
        document.getElementById('quizForm').submit();
    } else {
        timeLeft--;
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeLeft <= 60) {
            timerElement.classList.add('text-red-600');
            timerElement.classList.remove('text-pink-600');
        }
    }
}, 1000);
<?php endif; ?>

// Warn before leaving
window.addEventListener('beforeunload', function (e) {
    e.preventDefault();
    e.returnValue = '';
});
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>