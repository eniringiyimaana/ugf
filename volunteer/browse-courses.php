<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'student']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get search and filter parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$difficulty = $_GET['difficulty'] ?? '';

// Build query for available courses (not yet enrolled)
$sql = "
    SELECT c.*, cat.name as category_name,
           COUNT(DISTINCT e.user_id) as enrolled_count
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id AND e.user_id = ?
    LEFT JOIN categories cat ON c.category_id = cat.id
    WHERE c.status = 'published' AND e.id IS NULL
";

$params = [$user_id];

// Apply filters
if ($search) {
    $sql .= " AND (c.title LIKE ? OR c.code LIKE ? OR c.description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if ($category) {
    $sql .= " AND c.category_id = ?";
    $params[] = (int)$category;
}

if ($difficulty) {
    $sql .= " AND c.difficulty = ?";
    $params[] = $difficulty;
}

$sql .= " GROUP BY c.id ORDER BY c.is_featured DESC, c.title ASC";

$available_courses = $db->fetchAll($sql, $params);

// Get categories for filter dropdown
$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");

// Handle enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    $course_id = (int)$_POST['course_id'];
    
    // Verify course exists and is published
    $course = $db->fetch("SELECT id FROM courses WHERE id = ? AND status = 'published'", [$course_id]);
    
    // Check if not already enrolled
    $exists = $db->fetch("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?", [$user_id, $course_id]);
    
    if ($course && !$exists) {
        $db->insert('enrollments', [
            'user_id' => $user_id,
            'course_id' => $course_id,
            'progress_percent' => 0,
            'enrolled_at' => date('Y-m-d H:i:s')
        ]);
        setAlert('Successfully enrolled! You can now start learning.', 'success');
    } else {
        setAlert('Could not enroll in this course.', 'error');
    }
    redirect(BASE_URL . 'volunteer/browse-courses.php');
}

$page_title = 'Browse Courses';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Browse Courses</h1>
                <p class="text-gray-600 mt-1">Discover and enroll in new learning opportunities</p>
            </div>
            
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form method="GET" action="" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" placeholder="Course title, code..." 
                                   value="<?php echo escape($search); ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-green-500">
                        </div>
                        
                        <!-- Category Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select name="category" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-green-500">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $category == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo escape($cat['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Difficulty Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Difficulty</label>
                            <select name="difficulty" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-green-500">
                                <option value="">All Levels</option>
                                <option value="beginner" <?php echo $difficulty == 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                                <option value="intermediate" <?php echo $difficulty == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                <option value="advanced" <?php echo $difficulty == 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                            </select>
                        </div>
                        
                        <!-- Submit -->
                        <div class="flex items-end gap-2">
                            <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-search mr-1"></i> Filter
                            </button>
                            <a href="<?php echo BASE_URL; ?>volunteer/browse-courses.php" class="px-4 py-2 border rounded-lg hover:bg-gray-50 transition">
                                <i class="fas fa-times mr-1"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Courses Grid -->
            <?php if (empty($available_courses)): ?>
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-check-circle text-6xl text-green-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600">You're enrolled in all available courses!</h3>
                <p class="text-gray-500 mt-2">Great work! Continue your learning journey in My Courses.</p>
                <a href="<?php echo BASE_URL; ?>volunteer/my-courses.php" class="inline-block mt-4 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-book-open mr-1"></i> My Courses
                </a>
            </div>
            <?php else: ?>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($available_courses as $course): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition flex flex-col">
                    <!-- Thumbnail -->
                    <?php if ($course['image']): ?>
                    <img src="<?php echo BASE_URL . 'assets/uploads/courses/' . escape($course['image']); ?>" 
                         class="w-full h-40 object-cover" alt="<?php echo escape($course['title']); ?>">
                    <?php else: ?>
                    <div class="w-full h-40 bg-gradient-to-r from-green-400 to-teal-500 flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-4xl"></i>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Content -->
                    <div class="p-4 flex flex-col flex-1">
                        <!-- Title & Badge -->
                        <div class="flex justify-between items-start mb-2 gap-2">
                            <h3 class="font-semibold text-gray-800 flex-1"><?php echo escape($course['title']); ?></h3>
                            <?php if ($course['is_featured']): ?>
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded whitespace-nowrap">Mandatory</span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Course Code & Category -->
                        <p class="text-sm text-gray-500 mb-1">
                            <i class="fas fa-code mr-1"></i> <?php echo escape($course['short_description'] ?? ''); ?>
                        </p>
                        <?php if ($course['category_name']): ?>
                        <p class="text-xs text-gray-400 mb-2">
                            <i class="fas fa-tag mr-1"></i> <?php echo escape($course['category_name']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <!-- Description -->
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2 flex-1">
                            <?php echo substr(escape($course['description']), 0, 120); ?>...
                        </p>
                        
                        <!-- Meta Info -->
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4 py-2 border-t border-b">
                            <span><i class="fas fa-clock mr-1"></i> <?php echo $course['duration_hours']; ?> hours</span>
                            <span><i class="fas fa-chart-line mr-1"></i> <?php echo ucfirst($course['difficulty']); ?></span>
                            <span><i class="fas fa-users mr-1"></i> <?php echo $course['enrolled_count']; ?></span>
                        </div>
                        
                        <!-- Enroll Button -->
                        <form method="POST" action="" class="mt-auto">
                            <input type="hidden" name="enroll" value="1">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition font-medium">
                                <i class="fas fa-plus-circle mr-1"></i> Enroll Now
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
