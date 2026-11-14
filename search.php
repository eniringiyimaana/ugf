<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$query = $_GET['q'] ?? '';
$type = $_GET['type'] ?? 'courses';

$results = [];
if ($query) {
    if ($type == 'courses') {
        $results = $db->fetchAll("
            SELECT *, 'course' as result_type
            FROM courses 
            WHERE (title LIKE ? OR code LIKE ? OR description LIKE ?)
            AND status = 'published'
            LIMIT 20
        ", ["%$query%", "%$query%", "%$query%"]);
    } elseif ($type == 'users' && hasRole('super_admin')) {
        $results = $db->fetchAll("
            SELECT id, first_name, last_name, email, role, 'user' as result_type
            FROM users 
            WHERE full_name LIKE ? OR email LIKE ?
            LIMIT 20
        ", ["%$query%", "%$query%"]);
    }
}

$page_title = 'Search Results';
?>
<?php require_once __DIR__ . '/shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Search Results</h1>
            
            <form method="GET" action="" class="mb-6">
                <div class="flex gap-2">
                    <input type="text" name="q" value="<?php echo escape($query); ?>" 
                           placeholder="Search courses, users..." 
                           class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
                
                <?php if (hasRole('super_admin')): ?>
                <div class="mt-3 flex gap-2">
                    <a href="?q=<?php echo urlencode($query); ?>&type=courses" class="px-3 py-1 rounded-full text-sm <?php echo $type == 'courses' ? 'bg-pink-600 text-white' : 'bg-gray-200 text-gray-700'; ?>">
                        Courses
                    </a>
                    <a href="?q=<?php echo urlencode($query); ?>&type=users" class="px-3 py-1 rounded-full text-sm <?php echo $type == 'users' ? 'bg-pink-600 text-white' : 'bg-gray-200 text-gray-700'; ?>">
                        Users
                    </a>
                </div>
                <?php endif; ?>
            </form>
            
            <?php if ($query): ?>
                <?php if (empty($results)): ?>
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600">No results found</h3>
                    <p class="text-gray-500 mt-2">Try different keywords</p>
                </div>
                <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($results as $result): ?>
                    <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition">
                        <?php if ($result['result_type'] == 'course'): ?>
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-book text-pink-600"></i>
                                    <h3 class="font-semibold text-gray-800"><?php echo escape($result['title']); ?></h3>
                                    <?php if ($result['is_featured']): ?>
                                    <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded">Mandatory</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-sm text-gray-600 mt-1"><?php echo escape($result['code']); ?></p>
                                <p class="text-gray-600 text-sm mt-2"><?php echo substr(escape($result['description']), 0, 150); ?>...</p>
                            </div>
                            <a href="<?php echo BASE_URL; ?>staff/course-view.php?id=<?php echo $result['id']; ?>" class="bg-pink-600 text-white px-4 py-1 rounded hover:bg-pink-700 text-sm">
                                View Course
                            </a>
                        </div>
                        <?php elseif ($result['result_type'] == 'user'): ?>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-user-circle text-3xl text-gray-400"></i>
                                <div>
                                    <h3 class="font-semibold text-gray-800"><?php echo escape($result['full_name']); ?></h3>
                                    <p class="text-sm text-gray-600"><?php echo $result['email']; ?></p>
                                    <p class="text-xs text-gray-500"><?php echo $result['role']; ?></p>
                                </div>
                            </div>
                            <a href="<?php echo BASE_URL; ?>admin/users-edit.php?id=<?php echo $result['id']; ?>" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/shared/layouts/footer.php'; ?>