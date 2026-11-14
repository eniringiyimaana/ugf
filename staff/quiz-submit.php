<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/staff/my-courses.php');
}

$db = Database::getInstance();
$attempt_id = (int)$_POST['attempt_id'];
$assessment_id = (int)$_POST['assessment_id'];

// Verify attempt belongs to user
$attempt = $db->fetch("SELECT * FROM submissions WHERE id = ? AND user_id = ?", [$attempt_id, $_SESSION['user_id']]);
if (!$attempt || $attempt['submitted_at']) {
    redirect('/staff/my-courses.php');
}

// Get quiz info (for passing score)
$quiz = $db->fetch("SELECT * FROM assessments WHERE id = ?", [$assessment_id]);
if (!$quiz) {
    redirect('/staff/my-courses.php');
}

// Get all questions
$questions = $db->fetchAll("SELECT * FROM questions WHERE assessment_id = ?", [$assessment_id]);
$total_points = 0;
$earned_points = 0;
$answers = [];

foreach ($questions as $question) {
    $total_points += $question['points'];
    $user_answer = $_POST["question_{$question['id']}"] ?? null;
    
    if ($user_answer !== null && $user_answer !== '') {
        $answers[$question['id']] = $user_answer;
        
        // Check if answer is correct
        if ($question['question_type'] == 'multiple_choice' || $question['question_type'] == 'true_false') {
            // For multiple_choice/true_false, correct_answer stores the index of the correct option
            $correct_index = $question['correct_answer'];
            if ((string)$user_answer === (string)$correct_index) {
                $earned_points += $question['points'];
            }
        } elseif ($question['question_type'] == 'short_answer') {
            // Compare short answer case-insensitively
            $correct_answer = $question['correct_answer'] ?? '';
            if ($correct_answer !== '' && strtolower(trim($user_answer)) === strtolower(trim($correct_answer))) {
                $earned_points += $question['points'];
            }
        }
        // essay type is manually graded - no auto-scoring
    }
}

$percentage = $total_points > 0 ? round(($earned_points / $total_points) * 100) : 0;
$passed = $percentage >= $quiz['passing_score'];

// Update attempt
$update_data = [
    'score' => $earned_points,
    'percentage' => $percentage,
    'result' => $passed ? 'pass' : 'fail',
    'answers' => json_encode($answers),
    'time_taken' => time() - strtotime($attempt['submitted_at'])
];
$db->update('submissions', $update_data, 'id = ?', [$attempt_id]);

// Update course progress if passed
if ($passed) {
    $db->update('enrollments', [
        'quiz_passed' => 1,
        'status' => 'completed',
        'completed_at' => date('Y-m-d H:i:s'),
        'progress_percent' => 100
    ], 'user_id = ? AND course_id = ?', [$_SESSION['user_id'], $quiz['course_id']]);
    
    // Check if course is completed
    updateCourseProgress($_SESSION['user_id'], $quiz['course_id']);
    
    addNotification($_SESSION['user_id'], 'Quiz Passed!', "You passed the quiz with {$percentage}%", 'assessment_graded');
}

redirect("/staff/quiz-results.php?attempt_id={$attempt_id}");
?>