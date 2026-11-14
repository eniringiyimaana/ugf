<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'student']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

$courses = $db->fetchAll("
    SELECT c.*, e.progress_percent, e.status
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ?
    ORDER BY e.enrolled_at DESC
", [$user_id]);

$page_title = 'My Courses';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">My Learning Journey</h1>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($courses as $course): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="relative">
                    <?php if ($course['image']): ?>
                    <img src="<?php echo ASSETS_URL . '/uploads/courses/' . $course['image']; ?>" class="w-full h-40 object-cover">
                    <?php else: ?>
                    <div class="w-full h-40 bg-gradient-to-r from-green-400 to-teal-500 flex items-center justify-center">
                        <i class="fas fa-hands-helping text-white text-4xl"></i>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (($course['status'] ?? '') === 'completed'): ?>
                    <div class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 rounded-full text-xs">
                        <i class="fas fa-check"></i> Completed
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2"><?php echo escape($course['title']); ?></h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2"><?php echo substr(escape($course['description']), 0, 100); ?>...</p>
                    
                    <div class="mb-3">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Progress</span>
                            <span><?php echo $course['progress_percent']; ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo $course['progress_percent']; ?>%"></div>
                        </div>
                    </div>
                    
                    <?php if (($course['status'] ?? '') === 'completed'): ?>
                    <a href="certificates.php" class="block w-full text-center bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
                        <i class="fas fa-certificate mr-2"></i> View Certificate
                    </a>
                    <?php else: ?>
                    <a href="course-view.php?id=<?php echo $course['id']; ?>" class="block w-full text-center bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
                        <i class="fas fa-play mr-2"></i> Continue Learning
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($courses)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600">No courses yet</h3>
            <p class="text-gray-500 mt-2">You haven't been enrolled in any courses. Please contact your coordinator.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>