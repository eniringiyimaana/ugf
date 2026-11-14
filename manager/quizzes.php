<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();

// Get all quizzes with course info
$quizzes = $db->fetchAll("
    SELECT q.id, q.course_id, q.title, q.description, q.type,
           q.time_limit_minutes, q.passing_score, q.max_attempts,
           q.is_published, q.due_date, q.created_at,
           c.title as course_title, c.code as course_code,
           COUNT(DISTINCT qq.id) as question_count,
           COUNT(DISTINCT s.id) as attempt_count
    FROM assessments q
    JOIN courses c ON q.course_id = c.id
    LEFT JOIN questions qq ON q.id = qq.assessment_id
    LEFT JOIN submissions s ON q.id = s.assessment_id
    GROUP BY q.id, q.course_id, q.title, q.description, q.type,
             q.time_limit_minutes, q.passing_score, q.max_attempts,
             q.is_published, q.due_date, q.created_at,
             c.title, c.code
    ORDER BY q.created_at DESC
");

$page_title = 'Quiz Management';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Quiz Management</h1>
                <p class="text-gray-600 mt-1">Create and manage assessments</p>
            </div>
            <a href="quizzes-create.php" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                <i class="fas fa-plus mr-2"></i> Create Quiz
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quiz Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Questions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Passing Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attempts</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($quizzes as $quiz): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><?php echo escape($quiz['title']); ?></td>
                        <td class="px-6 py-4">
                            <span class="text-sm"><?php echo escape($quiz['course_title']); ?></span>
                            <br><small class="text-gray-500"><?php echo $quiz['course_code']; ?></small>
                        </td>
                        <td class="px-6 py-4"><?php echo $quiz['question_count']; ?></td>
                        <td class="px-6 py-4"><?php echo $quiz['passing_score']; ?>%</td>
                        <td class="px-6 py-4"><?php echo $quiz['attempt_count']; ?></td>
                        <td class="px-6 py-4"><?php echo getStatusBadge($quiz['is_published'] ? 'published' : 'draft'); ?></td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="questions.php?assessment_id=<?php echo $quiz['id']; ?>" class="text-blue-600 hover:text-blue-800" title="Add Questions">
                                    <i class="fas fa-question-circle"></i>
                                </a>
                                <a href="quizzes-edit.php?id=<?php echo $quiz['id']; ?>" class="text-green-600 hover:text-green-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteQuiz(<?php echo $quiz['id']; ?>)" class="text-red-600 hover:text-red-800" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function deleteQuiz(id) {
    Swal.fire({
        title: 'Delete Quiz?',
        text: "This will also delete all questions and attempts!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `?delete=${id}`;
        }
    });
}
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>