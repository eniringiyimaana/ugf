<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];
$is_admin = hasRole('super_admin');

// Get courses
if ($is_admin) {
    $courses = $db->fetchAll("
        SELECT c.*, cat.name as category_name,
               COUNT(DISTINCT e.user_id) as enrolled_count
        FROM courses c
        LEFT JOIN categories cat ON c.category_id = cat.id
        LEFT JOIN enrollments e ON c.id = e.course_id
        GROUP BY c.id
        ORDER BY c.created_at DESC
    ");
} else {
    $courses = $db->fetchAll("
        SELECT c.*, cat.name as category_name,
               COUNT(DISTINCT e.user_id) as enrolled_count
        FROM courses c
        LEFT JOIN categories cat ON c.category_id = cat.id
        LEFT JOIN enrollments e ON c.id = e.course_id
        WHERE c.instructor_id = ?
        GROUP BY c.id
        ORDER BY c.created_at DESC
    ", [$user_id]);
}

$page_title = 'Manage Courses';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manage Courses</h1>
                <p class="text-gray-600 mt-1">Create and manage your training courses</p>
            </div>
            <a href="courses-create.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i> Create Course
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enrolled</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($courses as $course): ?>
                    <?php
                    // Get counts for badges
                    $lesson_count = $db->fetch("SELECT COUNT(*) as count FROM modules WHERE course_id = ?", [$course['id']])['count'] ?? 0;
                    $quiz_count = $db->fetch("SELECT COUNT(*) as count FROM assessments WHERE course_id = ?", [$course['id']])['count'] ?? 0;
                    $mat_count = $db->fetch("SELECT COUNT(*) as count FROM modules WHERE course_id = ?", [$course['id']])['count'] ?? 0;
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-gray-800"><?php echo escape($course['title']); ?></p>
                                <?php if ($course['is_featured']): ?>
                                <span class="text-xs text-red-600">Mandatory</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?php echo $course['code'] ?? ''; ?></td>
                        <td class="px-6 py-4"><?php echo escape($course['category_name']); ?></td>
                        <td class="px-6 py-4"><?php echo getStatusBadge($course['status']); ?></td>
                        <td class="px-6 py-4"><?php echo $course['enrolled_count']; ?></td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-3">
                                <a href="courses-edit.php?id=<?php echo $course['id']; ?>" title="Edit Course" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo BASE_URL; ?>staff/course-view.php?id=<?php echo $course['id']; ?>" title="Preview" class="text-green-600 hover:text-green-800">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- LESSONS LINK -->
                                <a href="lessons.php?course_id=<?php echo $course['id']; ?>" title="Manage Lessons" class="text-pink-600 hover:text-pink-800">
                                    <i class="fas fa-book-open"></i>
                                    <?php if ($lesson_count > 0): ?>
                                    <span class="text-xs ml-0.5">(<?php echo $lesson_count; ?>)</span>
                                    <?php endif; ?>
                                </a>
                                <a href="quizzes-create.php?course_id=<?php echo $course['id']; ?>" title="Add Quiz" class="text-purple-600 hover:text-purple-800">
                                    <i class="fas fa-plus-circle"></i>
                                    <?php if ($quiz_count > 0): ?>
                                    <span class="text-xs ml-0.5">(<?php echo $quiz_count; ?>)</span>
                                    <?php endif; ?>
                                </a>
                                <a href="materials.php?course_id=<?php echo $course['id']; ?>" title="Manage Materials" class="text-orange-600 hover:text-orange-800">
                                    <i class="fas fa-file-alt"></i>
                                    <?php if ($mat_count > 0): ?>
                                    <span class="text-xs ml-0.5">(<?php echo $mat_count; ?>)</span>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>