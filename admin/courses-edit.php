<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$course_id = (int)($_GET['id'] ?? 0);
$course = $db->fetch("SELECT * FROM courses WHERE id = ?", [$course_id]);

if (!$course) {
    redirect(BASE_URL . 'admin/courses.php');
}

$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => sanitizeInput($_POST['title']),
        'short_description' => sanitizeInput($_POST['short_description'] ?? ''),
        'category_id' => (int)$_POST['category_id'],
        'description' => sanitizeInput($_POST['description']),
        
        'duration_hours' => (int)($_POST['duration_hours'] ?? 0),
        'difficulty' => $_POST['difficulty'],
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'passing_score' => (int)$_POST['passing_score'],
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        
        
        'status' => $_POST['status'] ?? 'draft','updated_at' => date('Y-m-d H:i:s')
    ];
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['image'], COURSE_UPLOADS, ['jpg', 'jpeg', 'png', 'webp'], 2097152);
        if (isset($upload['success'])) {
            $data['image'] = $upload['filename'];
            if (!empty($course['image']) && file_exists(COURSE_UPLOADS . $course['image'])) {
                unlink(COURSE_UPLOADS . $course['image']);
            }
        }
    }
    
    $db->update('courses', $data, 'id = ?', [$course_id]);
    logActivity($_SESSION['user_id'], 'edit_course', "Edited course: {$data['title']}");
    setAlert('Course updated successfully', 'success');
    redirect(BASE_URL . 'admin/courses.php');
}

$modules = $db->fetchAll("SELECT * FROM modules WHERE course_id = ? ORDER BY sort_order", [$course_id]);

$page_title = 'Edit Course';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <a href="courses.php" class="text-gray-600 hover:text-gray-800 mr-4">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Course</h1>
                </div>
                <div class="flex space-x-2">
                    <a href="courses.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                    <button type="submit" form="courseForm" class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">Save Changes</button>
                </div>
            </div>
            
            <form id="courseForm" method="POST" action="" enctype="multipart/form-data" class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4 pb-2 border-b">Basic Information</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Course Title *</label>
                            <input type="text" name="title" value="<?php echo escape($course['title']); ?>" required class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Category *</label>
                            <input type="text" name="category_id" value="<?php echo escape($course['category_id']); ?>" required class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Category</label>
                            <select name="category_id" class="w-full px-4 py-2 border rounded-lg">
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $course['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo escape($cat['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Difficulty</label>
                            <select name="difficulty" class="w-full px-4 py-2 border rounded-lg">
                                <option value="beginner" <?php echo $course['difficulty'] == 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                                <option value="intermediate" <?php echo $course['difficulty'] == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                <option value="advanced" <?php echo $course['difficulty'] == 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Duration (hours)</label>
                            <input type="number" name="duration_hours" value="<?php echo $course['duration_hours']; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-2 border rounded-lg">
                                <option value="draft" <?php echo $course['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo $course['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="archived" <?php echo $course['status'] == 'archived' ? 'selected' : ''; ?>>Archived</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4 pb-2 border-b">Content</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-lg"><?php echo escape($course['description']); ?></textarea>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Short Description</label>
                            <textarea name="short_description" rows="3" class="w-full px-4 py-2 border rounded-lg"><?php echo escape($course['short_description'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4 pb-2 border-b">Course Settings</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_featured" value="1" <?php echo $course['is_featured'] ? 'checked' : ''; ?> class="mr-2">
                                <span>Featured Course</span>
                            </label>
                        </div>
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_featured" value="1" <?php echo $course['is_featured'] ? 'checked' : ''; ?> class="mr-2">
                                <span></span>
                            </label>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Passing Score (%)</label>
                            <input type="number" name="passing_score" value="<?php echo $course['passing_score']; ?>" min="0" max="100" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="retake_allowed" value="1" <?php echo $course['retake_allowed'] ? 'checked' : ''; ?> class="mr-2">
                                <span></span>
                            </label>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2"></label>
                            <input type="number" name="max_retakes" value="<?php echo $course['max_retakes']; ?>" min="1" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4 pb-2 border-b">Course Image</h2>
                    <?php if ($course['image']): ?>
                    <div class="mb-4">
                        <!-- FIXED: ASSETS_URL for display -->
                        <img src="<?php echo ASSETS_URL; ?>/uploads/courses/<?php echo $course['image']; ?>" class="h-32 w-auto rounded">
                        <p class="text-sm text-gray-500 mt-1">Current image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">Max 2MB. JPG, PNG, WebP</p>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4 pb-2 border-b">
                        <h2 class="text-xl font-semibold">Course Modules</h2>
                        <button type="button" onclick="addModule()" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                            <i class="fas fa-plus"></i> Add Module
                        </button>
                    </div>
                    
                    <div id="modulesList" class="space-y-3">
                        <?php foreach ($modules as $index => $module): ?>
                        <div class="border rounded-lg p-4 module-item">
                            <div class="flex justify-between items-start mb-3">
                                <input type="text" name="modules[<?php echo $index; ?>][title]" value="<?php echo escape($module['title']); ?>" 
                                       placeholder="Module Title" class="flex-1 px-3 py-2 border rounded-lg mr-2">
                                <button type="button" onclick="removeModule(this)" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <textarea name="modules[<?php echo $index; ?>][content]" rows="3" placeholder="Module Content" 
                                      class="w-full px-3 py-2 border rounded-lg mb-2"><?php echo escape($module['content']); ?></textarea>
                            <div class="grid md:grid-cols-2 gap-2">
                                <input type="text" name="modules[<?php echo $index; ?>][video_url]" value="<?php echo escape($module['video_url']); ?>" 
                                       placeholder="Video URL (optional)" class="px-3 py-2 border rounded-lg">
                                <input type="number" name="modules[<?php echo $index; ?>][duration_minutes]" value="<?php echo $module['duration_minutes']; ?>" 
                                       placeholder="Duration (hours)" class="px-3 py-2 border rounded-lg">
                            </div>
                            <input type="hidden" name="modules[<?php echo $index; ?>][id]" value="<?php echo $module['id']; ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </form>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>

<script>
let moduleCount = <?php echo count($modules); ?>;

function addModule() {
    const container = document.getElementById('modulesList');
    const newModule = document.createElement('div');
    newModule.className = 'border rounded-lg p-4 module-item';
    newModule.innerHTML = `
        <div class="flex justify-between items-start mb-3">
            <input type="text" name="modules[${moduleCount}][title]" placeholder="Module Title" class="flex-1 px-3 py-2 border rounded-lg mr-2">
            <button type="button" onclick="removeModule(this)" class="text-red-600 hover:text-red-800">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <textarea name="modules[${moduleCount}][content]" rows="3" placeholder="Module Content" class="w-full px-3 py-2 border rounded-lg mb-2"></textarea>
        <div class="grid md:grid-cols-2 gap-2">
            <input type="text" name="modules[${moduleCount}][video_url]" placeholder="Video URL (optional)" class="px-3 py-2 border rounded-lg">
            <input type="number" name="modules[${moduleCount}][duration_minutes]" placeholder="Duration (hours)" class="px-3 py-2 border rounded-lg">
        </div>
        <input type="hidden" name="modules[${moduleCount}][id]" value="0">
    `;
    container.appendChild(newModule);
    moduleCount++;
}

function removeModule(button) {
    button.closest('.module-item').remove();
}
</script>