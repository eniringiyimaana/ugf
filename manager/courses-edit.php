<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$course_id = (int)($_GET['id'] ?? 0);
$course = $db->fetch("SELECT * FROM courses WHERE id = ?", [$course_id]);

if (!$course) {
    redirect('/manager/courses.php');
}

$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => sanitizeInput($_POST['title']),
        'code' => sanitizeInput($_POST['code']),
        'category_id' => (int)$_POST['category_id'],
        'description' => sanitizeInput($_POST['description']),
        'duration' => (int)$_POST['duration'],
        'difficulty' => $_POST['difficulty'],
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'passing_score' => (int)$_POST['passing_score'],
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'status' => $_POST['status']
    ];
    
    $db->update('courses', $data, 'id = ?', [$course_id]);
    setAlert('Course updated successfully!', 'success');
    redirect('/manager/courses.php');
}

$page_title = 'Edit Course';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center mb-6">
                <a href="courses.php" class="text-gray-600 hover:text-gray-800 mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-800">Edit Course</h1>
            </div>
            
            <form method="POST" action="" class="bg-white rounded-lg shadow p-6">
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Course Title *</label>
                        <input type="text" name="title" value="<?php echo escape($course['title']); ?>" required class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Course Code *</label>
                        <input type="text" name="short_description" value="<?php echo escape($course['short_description'] ?? ''); ?>" required class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Category</label>
                        <select name="category_id" class="w-full px-4 py-2 border rounded-lg">
                            <option value="">Select Category</option>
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
                        <label class="block text-gray-700 font-medium mb-2">Duration (minutes)</label>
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
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-lg"><?php echo escape($course['description']); ?></textarea>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" <?php echo $course['is_featured'] ? 'checked' : ''; ?> class="mr-2">
                            <span>Mandatory Training</span>
                        </label>
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" <?php echo $course['is_featured'] ? 'checked' : ''; ?> class="mr-2">
                            <span>Certificate Available</span>
                        </label>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Passing Score (%)</label>
                        <input type="number" name="passing_score" value="<?php echo $course['passing_score']; ?>" min="0" max="100" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <a href="courses.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>