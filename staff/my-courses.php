<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get filter
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

// Build query
$sql = "
    SELECT c.*, 
           e.progress_percent, 
           e.status as enrollment_status,
           e.completed_at,
           e.last_accessed,
           e.quiz_passed,
           CASE WHEN e.status = 'completed' THEN 'completed'
                WHEN e.progress_percent > 0 THEN 'in_progress'
                ELSE 'not_started'
           END as status
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id AND e.user_id = ?
    WHERE c.status = 'published'
";

$params = [$user_id];

if ($filter == 'mandatory') {
    $sql .= " AND c.is_featured = 1";
} elseif ($filter == 'completed') {
    $sql .= " AND e.status = 'completed'";
} elseif ($filter == 'in_progress') {
    $sql .= " AND e.progress_percent > 0 AND e.progress_percent < 100";
} elseif ($filter == 'not_started') {
    $sql .= " AND e.id IS NULL";
}

if ($search) {
    $sql .= " AND (c.title LIKE ? OR c.code LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY c.is_featured DESC, e.last_accessed DESC";

$courses = $db->fetchAll($sql, $params);

$page_title = 'My Courses';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">My Courses</h1>
            <p class="text-gray-600 mt-1">Track your learning progress</p>
        </div>
        
        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1">
                    <input type="text" id="searchInput" placeholder="Search courses..." 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                </div>
                <div class="flex gap-2">
                    <a href="?filter=all" class="px-4 py-2 rounded-lg <?php echo $filter == 'all' ? 'bg-pink-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                        All
                    </a>
                    <a href="?filter=mandatory" class="px-4 py-2 rounded-lg <?php echo $filter == 'mandatory' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                        Mandatory
                    </a>
                    <a href="?filter=in_progress" class="px-4 py-2 rounded-lg <?php echo $filter == 'in_progress' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                        In Progress
                    </a>
                    <a href="?filter=completed" class="px-4 py-2 rounded-lg <?php echo $filter == 'completed' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                        Completed
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Courses Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="coursesGrid">
            <?php foreach ($courses as $course): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-xl transition">
                <!-- Course Thumbnail -->
                <div class="relative">
                    <?php if ($course['image']): ?>
                    <img src="<?php echo ASSETS_PATH . '/uploads/courses/' . $course['image']; ?>" class="w-full h-48 object-cover">
                    <?php else: ?>
                    <div class="w-full h-48 bg-gradient-to-r from-pink-400 to-purple-500 flex items-center justify-center">
                        <i class="fas fa-book-open text-white text-5xl"></i>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Status Badge -->
                    <?php if ($course['status']): ?>
                    <div class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 rounded-full text-xs">
                        <i class="fas fa-check"></i> Completed
                    </div>
                    <?php elseif ($course['status'] == 'in_progress'): ?>
                    <div class="absolute top-2 right-2 bg-blue-500 text-white px-2 py-1 rounded-full text-xs">
                        <i class="fas fa-play"></i> In Progress
                    </div>
                    <?php else: ?>
                    <div class="absolute top-2 right-2 bg-gray-500 text-white px-2 py-1 rounded-full text-xs">
                        <i class="fas fa-clock"></i> Not Started
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($course['is_featured']): ?>
                    <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded-full text-xs">
                        <i class="fas fa-exclamation-circle"></i> Mandatory
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Course Info -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-1"><?php echo escape($course['title']); ?></h3>
                    <p class="text-sm text-gray-500 mb-2">Code: <?php echo $course['short_description'] ?? ''; ?></p>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2"><?php echo substr(escape($course['description']), 0, 100); ?>...</p>
                    
                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Progress</span>
                            <span><?php echo $course['progress_percent'] ?? 0; ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-pink-600 h-2 rounded-full transition-all" style="width: <?php echo $course['progress_percent'] ?? 0; ?>%"></div>
                        </div>
                    </div>
                    
                    <!-- Course Details -->
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <span><i class="fas fa-clock mr-1"></i> <?php echo $course['duration_hours']; ?> hours</span>
                        <span><i class="fas fa-chart-line mr-1"></i> <?php echo ucfirst($course['difficulty']); ?></span>
                    </div>
                    
                    <!-- Action Button -->
                    <?php if ($course['status']): ?>
                    <div class="flex space-x-2">
                        <a href="course-view.php?id=<?php echo $course['id']; ?>" class="flex-1 text-center bg-gray-600 text-white py-2 rounded hover:bg-gray-700 transition">
                            <i class="fas fa-eye"></i> Review
                        </a>
                        <a href="certificates.php?course_id=<?php echo $course['id']; ?>" class="flex-1 text-center bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
                            <i class="fas fa-certificate"></i> Certificate
                        </a>
                    </div>
                    <?php else: ?>
                    <a href="course-learn.php?id=<?php echo $course['id']; ?>" class="block w-full text-center bg-pink-600 text-white py-2 rounded hover:bg-pink-700 transition">
                        <?php echo $course['status'] == 'not_started' ? 'Start Course' : 'Continue Learning'; ?>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($courses)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No courses found</h3>
            <p class="text-gray-500">You haven't been enrolled in any courses yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Live search
document.getElementById('searchInput').addEventListener('keyup', function() {
    const search = this.value;
    const url = new URL(window.location.href);
    url.searchParams.set('search', search);
    window.location.href = url.toString();
});
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>