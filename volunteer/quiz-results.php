<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'staff', 'student']);

$db = Database::getInstance();
$attempt_id = (int)($_GET['attempt_id'] ?? 0);

// Get attempt details
$attempt = $db->fetch("
    SELECT s.*, q.title as quiz_title, q.passing_score, q.course_id, c.title as course_title, c.is_featured
    FROM submissions s
    JOIN assessments q ON s.assessment_id = q.id
    JOIN courses c ON q.course_id = c.id
    WHERE s.id = ? AND s.user_id = ?
", [$attempt_id, $_SESSION['user_id']]);

if (!$attempt) {
    setAlert('Quiz result not found.', 'error');
    redirect(BASE_URL . 'volunteer/my-courses.php');
}

$passed = $attempt['result'] == 'pass';
$score_percentage = $attempt['percentage'];

// Get total points
$total_points = $db->fetch("SELECT SUM(points) as total FROM questions WHERE assessment_id = ?", [$attempt['assessment_id']])['total'] ?? 0;

// Get certificate if passed
$certificate = null;
if ($passed) {
    $certificate = $db->fetch("SELECT * FROM certificates WHERE user_id = ? AND course_id = ?", [$_SESSION['user_id'], $attempt['course_id']]);
}

// Check remaining attempts
$attempt_count = $db->count('submissions', 'user_id = ? AND assessment_id = ?', [$_SESSION['user_id'], $attempt['assessment_id']]);
$max_attempts = $db->fetch("SELECT max_attempts FROM assessments WHERE id = ?", [$attempt['assessment_id']])['max_attempts'] ?? 3;
$remaining_attempts = $max_attempts - $attempt_count;

$page_title = 'Quiz Results';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <div class="p-6">
        <div class="max-w-3xl mx-auto">
            <!-- Results Card -->
            <div class="bg-white rounded-lg shadow p-8 text-center mb-6">
                <?php if ($passed): ?>
                <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
                    <i class="fas fa-check text-4xl text-green-600"></i>
                </div>
                <h1 class="text-3xl font-bold text-green-600 mb-2">Congratulations! 🎉</h1>
                <p class="text-gray-600 mb-4">You passed the quiz and earned your certificate!</p>
                <?php else: ?>
                <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 rounded-full mb-4">
                    <i class="fas fa-times text-4xl text-red-600"></i>
                </div>
                <h1 class="text-3xl font-bold text-red-600 mb-2">Not Passed</h1>
                <p class="text-gray-600 mb-4">You didn't meet the passing score this time.</p>
                <?php endif; ?>
                
                <!-- Score Display -->
                <div class="mb-6">
                    <div class="text-5xl font-bold text-gray-800 mb-2"><?php echo $score_percentage; ?>%</div>
                    <div class="w-full bg-gray-200 rounded-full h-4 max-w-md mx-auto">
                        <div class="bg-pink-600 h-4 rounded-full transition-all" style="width: <?php echo min($score_percentage, 100); ?>%"></div>
                    </div>
                    <p class="text-gray-600 mt-3">
                        Score: <?php echo $attempt['score']; ?> / <?php echo $total_points; ?> points
                    </p>
                    <p class="text-gray-500 text-sm">Passing Score: <?php echo $attempt['passing_score']; ?>%</p>
                </div>
                
                <!-- Certificate Info -->
                <?php if ($passed && $certificate): ?>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-center gap-2 mb-2">
                        <i class="fas fa-certificate text-yellow-600 text-2xl"></i>
                        <span class="font-semibold text-yellow-800">Certificate Earned!</span>
                    </div>
                    <p class="text-sm text-yellow-700 mb-2">Certificate #: <?php echo escape($certificate['certificate_number']); ?></p>
                    <p class="text-xs text-yellow-600">Issued: <?php echo date('F d, Y', strtotime($certificate['issue_date'])); ?></p>
                </div>
                <?php endif; ?>
                
                <!-- Action Buttons -->
                <div class="flex justify-center gap-4 flex-wrap">
                    <?php if ($passed): ?>
                    <a href="<?php echo BASE_URL; ?>volunteer/certificates.php" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-certificate mr-2"></i> View Certificate
                    </a>
                    <?php else: ?>
                    <?php if ($remaining_attempts > 0): ?>
                    <a href="<?php echo BASE_URL; ?>volunteer/quiz-take.php?id=<?php echo $attempt['assessment_id']; ?>" class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition">
                        <i class="fas fa-redo mr-2"></i> Retake Quiz (<?php echo $remaining_attempts; ?> left)
                    </a>
                    <?php else: ?>
                    <p class="text-gray-500 text-sm">No more attempts remaining.</p>
                    <?php endif; ?>
                    <?php endif; ?>
                    
                    <a href="<?php echo BASE_URL; ?>volunteer/course-learn.php?id=<?php echo $attempt['course_id']; ?>" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-book mr-2"></i> Review Course
                    </a>
                    
                    <a href="<?php echo BASE_URL; ?>volunteer/my-courses.php" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition">
                        <i class="fas fa-home mr-2"></i> My Courses
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>