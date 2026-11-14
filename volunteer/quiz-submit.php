<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'staff', 'student']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'volunteer/my-courses.php');
}

$db = Database::getInstance();
$attempt_id = (int)$_POST['attempt_id'];
$assessment_id = (int)$_POST['assessment_id'];
$user_id = $_SESSION['user_id'];

// Verify attempt belongs to user
$attempt = $db->fetch("SELECT * FROM submissions WHERE id = ? AND user_id = ?", [$attempt_id, $user_id]);
if (!$attempt || $attempt['submitted_at']) {
    setAlert('Invalid quiz attempt.', 'error');
    redirect(BASE_URL . 'volunteer/my-courses.php');
}

// Get quiz info
$quiz = $db->fetch("SELECT * FROM assessments WHERE id = ?", [$assessment_id]);
if (!$quiz) {
    redirect(BASE_URL . 'volunteer/my-courses.php');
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
    ], 'user_id = ? AND course_id = ?', [$user_id, $quiz['course_id']]);
    
    // Generate certificate if course has certificate
    $course = $db->fetch("SELECT * FROM courses WHERE id = ?", [$quiz['course_id']]);
    if ($course && $course['is_featured']) {
        // Check if certificate already exists
        $existing_cert = $db->fetch("SELECT * FROM certificates WHERE user_id = ? AND course_id = ?", [$user_id, $quiz['course_id']]);
        if (!$existing_cert) {
            $cert_number = 'UGF-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . date('Y');
            $db->insert('certificates', [
                'user_id' => $user_id,
                'course_id' => $quiz['course_id'],
                'certificate_number' => $cert_number,
                'issue_date' => date('Y-m-d H:i:s'),
                'status' => 'active'
            ]);
        }
    }
    
    addNotification($user_id, 'Quiz Passed!', "You passed the quiz with {$percentage}%! Certificate earned.", 'assessment_graded');
    setAlert('Congratulations! You passed the quiz!', 'success');
} else {
    addNotification($user_id, 'Quiz Result', "You scored {$percentage}%. Passing score is {$quiz['passing_score']}%.", 'assessment_graded');
    setAlert("You scored {$percentage}%. Passing score is {$quiz['passing_score']}%.", 'warning');
}

redirect(BASE_URL . "volunteer/quiz-results.php?attempt_id={$attempt_id}");