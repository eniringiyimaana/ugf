<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$error = '';
$success = '';

$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => sanitizeInput($_POST['title'] ?? ''),
        'short_description' => sanitizeInput($_POST['short_description'] ?? ''),
        'description' => sanitizeInput($_POST['description'] ?? ''),
        'category_id' => (int)($_POST['category_id'] ?? 0),
        'difficulty' => $_POST['difficulty'] ?? 'beginner',
        'duration_hours' => (int)($_POST['duration_hours'] ?? 0),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'passing_score' => (int)($_POST['passing_score'] ?? 70),
        'status' => $_POST['status'] ?? 'draft',
        'instructor_id' => $_SESSION['user_id'],
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    if (empty($data['title'])) {
        $error = 'Course title is required';
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadFile($_FILES['image'], COURSE_UPLOADS, ['jpg', 'jpeg', 'png', 'webp'], 2097152);
            if (isset($upload['success'])) {
                $data['image'] = $upload['filename'];
            } else {
                $error = $upload['error'];
            }
        }
        
        if (empty($error)) {
            $course_id = $db->insert('courses', $data);
            if ($course_id) {
                logActivity($_SESSION['user_id'], 'create_course', "Created course: {$data['title']}");
                setAlert('Course created successfully!', 'success');
                redirect(BASE_URL . 'admin/courses.php');
            } else {
                $error = 'Failed to create course';
            }
        }
    }
}

$page_title = 'Create Course';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center mb-6">
                <a href="courses.php" class="text-gray-600 hover:text-gray-800 mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-800">Create New Course</h1>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <h2 class="text-xl font-semibold mb-4 pb-2 border-b">Basic Information</h2>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Course Title *</label>
                        <input type="text" name="title" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Category</label>
                        <select name="category_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo escape($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Difficulty Level</label>
                        <select name="difficulty" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Duration (hours)</label>
                        <input type="number" name="duration_hours" value="1" min="0" step="0.5" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Course Status</label>
                        <select name="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Passing Score (%)</label>
                        <input type="number" name="passing_score" value="70" min="0" max="100" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Short Description</label>
                    <input type="text" name="short_description" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500" placeholder="Brief summary for course cards">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Description *</label>
                    <textarea name="description" rows="4" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500"></textarea>
                </div>
                
                <h2 class="text-xl font-semibold mb-4 pb-2 border-b mt-8">Course Settings</h2>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" class="mr-2">
                            <span class="text-gray-700 font-medium">Featured Course</span>
                        </label>
                        <p class="text-xs text-gray-500 mt-1">Display this course in featured section</p>
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Course Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">Recommended size: 800x400px. Max 2MB</p>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <a href="courses.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                        <i class="fas fa-save mr-2"></i> Create Course
                    </button>
                </div>
            </form>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>