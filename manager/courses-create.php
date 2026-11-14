<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$error = '';

$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = sanitizeInput($_POST['code']);
    
    // Check for duplicate code
    $existing = $db->fetch("SELECT id FROM courses WHERE code = ?", [$code]);
    if ($existing) {
        $error = 'Course code "' . escape($code) . '" already exists. Please use a unique code.';
    } else {
        $data = [
            'title' => sanitizeInput($_POST['title']),
            'code' => $code,
            'category_id' => (int)$_POST['category_id'] ?: null,
            'description' => sanitizeInput($_POST['description']),
            'duration_hours' => $_POST['duration_hours'] ? (int)$_POST['duration_hours'] : null,
            'difficulty' => $_POST['difficulty'],
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'passing_score' => (int)$_POST['passing_score'],
            'status' => $_POST['status'],
            'instructor_id' => $_SESSION['user_id'],
            'learning_objectives' => '',
            'retake_allowed' => 1
        ];
        
        $course_id = $db->insert('courses', $data);
        if ($course_id) {
            setAlert('Course created successfully!', 'success');
            redirect('/manager/courses.php');
        } else {
            $error = 'Failed to create course. Please try again.';
        }
    }
}

$page_title = 'Create Course';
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
                <h1 class="text-2xl font-bold text-gray-800">Create New Course</h1>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="bg-white rounded-lg shadow p-6">
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Course Title *</label>
                        <input type="text" name="title" required 
                               value="<?php echo escape($_POST['title'] ?? ''); ?>"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Course Code *</label>
                        <input type="text" name="code" required 
                               value="<?php echo escape($_POST['code'] ?? ''); ?>"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500 <?php echo $error && strpos($error, 'code') !== false ? 'border-red-500' : ''; ?>"
                               placeholder="e.g., CP101, FA202">
                        <p class="text-xs text-gray-500 mt-1">Must be unique (e.g., CP101, FA202)</p>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Category</label>
                        <select name="category_id" class="w-full px-4 py-2 border rounded-lg">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo escape($cat['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Difficulty</label>
                        <select name="difficulty" class="w-full px-4 py-2 border rounded-lg">
                            <option value="beginner" <?php echo ($_POST['difficulty'] ?? '') === 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                            <option value="intermediate" <?php echo ($_POST['difficulty'] ?? 'beginner') === 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                            <option value="advanced" <?php echo ($_POST['difficulty'] ?? '') === 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Duration (hours)</label>
                        <input type="number" name="duration_hours" 
                               value="<?php echo escape($_POST['duration_hours'] ?? ''); ?>"
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-2 border rounded-lg">
                            <option value="draft" <?php echo ($_POST['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo ($_POST['status'] ?? 'draft') === 'published' ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-lg"><?php echo escape($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="grid md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" 
                                   <?php echo isset($_POST['is_featured']) ? 'checked' : ''; ?> class="mr-2">
                            <span class="text-gray-700">Mandatory Training</span>
                        </label>
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="certificate_enabled" value="1" 
                                   checked class="mr-2">
                            <span class="text-gray-700">Certificate Available</span>
                        </label>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Passing Score (%)</label>
                        <input type="number" name="passing_score" 
                               value="<?php echo escape($_POST['passing_score'] ?? '70'); ?>" 
                               min="0" max="100" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <a href="courses.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Create Course</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>