<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);
$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

$course_id = (int)($_GET['course_id'] ?? 0);
$course = $db->fetch("SELECT * FROM courses WHERE id = ?", [$course_id]);

// Training managers can manage materials for any published course
if (!$course || !in_array($_SESSION['user_role'], ['super_admin', 'training_manager'])) {
    redirect(BASE_URL . 'manager/courses.php');
}

// Handle material upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['material'])) {
    $file = $_FILES['material'];
    $allowed_types = ['pdf', 'docx', 'ppt', 'pptx', 'mp4', 'mp3', 'jpg', 'jpeg', 'png', 'zip'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed_types)) {
        $error = 'Invalid file type. Allowed: ' . implode(', ', $allowed_types);
    } elseif ($file['size'] > 50 * 1024 * 1024) {
        $error = 'File too large. Maximum size is 50MB.';
    } else {
        // Create course-specific folder - absolute filesystem path
        $course_folder = dirname(__DIR__) . '/assets/uploads/materials/course_' . $course_id . '/';
        if (!file_exists($course_folder)) {
            mkdir($course_folder, 0777, true);
        }
        
        $safe_name = preg_replace('/[^a-zA-Z0-9.-]/', '_', $file['name']);
        $filename = uniqid() . '_' . $safe_name;
        $upload_path = $course_folder . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            // Determine file_type enum value
            $file_type = match($ext) {
                'pdf' => 'pdf',
                'docx' => 'docx',
                'ppt', 'pptx' => 'ppt',
                'mp4' => 'video',
                'mp3' => 'video',
                'jpg', 'jpeg', 'png' => 'image',
                default => 'url'
            };
            
            // Store path with BASE_URL for correct resolution from any folder
            $web_path = rtrim(BASE_URL, '/') . '/assets/uploads/materials/course_' . $course_id . '/' . $filename;
            
            $db->insert('modules', [
                'course_id' => $course_id,
                'title' => sanitizeInput($_POST['title'] ?? pathinfo($file['name'], PATHINFO_FILENAME)),
                'file_name' => $file['name'],
                'file_type' => $file_type,
                'file_path' => $web_path,
                'file_size' => $file['size'],
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
                'is_required' => isset($_POST['is_required']) ? 1 : 0
            ]);
            
            setAlert('Material uploaded successfully!', 'success');
            redirect(BASE_URL . 'manager/materials.php?course_id=' . $course_id);
        } else {
            $error = 'Upload failed. Check folder permissions.';
        }
    }
}

// Handle material deletion
if (isset($_GET['delete'])) {
    $material_id = (int)$_GET['delete'];
    $material = $db->fetch("SELECT * FROM modules WHERE id = ? AND course_id = ?", [$material_id, $course_id]);
    
    if ($material) {
        // Convert web path back to filesystem path for deletion
        $file_path = $material['file_path'];
        // Remove BASE_URL prefix to get relative path
        $relative_path = str_replace(rtrim(BASE_URL, '/'), '', $file_path);
        // Remove leading slash
        $relative_path = ltrim($relative_path, '/');
        $full_path = dirname(__DIR__) . '/' . $relative_path;
        
        if (file_exists($full_path)) {
            unlink($full_path);
        }
        $db->delete('modules', 'id = ?', [$material_id]);
        setAlert('Material deleted.', 'success');
    }
    redirect(BASE_URL . 'manager/materials.php?course_id=' . $course_id);
}

// Get all materials for this course
$materials = $db->fetchAll("
    SELECT * FROM modules 
    WHERE course_id = ? 
    ORDER BY sort_order, created_at
", [$course_id]);

$page_title = 'Course Materials - ' . $course['title'];
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="flex items-center mb-6">
                <a href="courses.php" class="text-gray-600 hover:text-gray-800 mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Course Materials</h1>
                    <p class="text-gray-600"><?php echo escape($course['title']); ?> (<?php echo escape($course['short_description'] ?? ''); ?>)</p>
                </div>
            </div>
            
            <?php if (isset($error)): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <!-- Upload Form -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4"><i class="fas fa-cloud-upload-alt text-pink-600 mr-2"></i>Upload New Material</h3>
                <form method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Title *</label>
                            <input type="text" name="title" required 
                                   placeholder="e.g., Week 1 Handout, Training Manual"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Sort Order</label>
                            <input type="number" name="sort_order" value="0" min="0" 
                                   class="w-full px-4 py-2 border rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">File *</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-pink-400 transition" 
                             id="dropZone" onclick="document.getElementById('fileInput').click()">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600">Click to upload or drag and drop</p>
                            <p class="text-sm text-gray-400 mt-1">PDF, DOCX, PPT, MP4, JPG, PNG, ZIP (Max 50MB)</p>
                            <input type="file" name="material" id="fileInput" required 
                                   class="hidden" onchange="showFileName(this)">
                            <p id="fileName" class="text-pink-600 font-medium mt-2 hidden"></p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_required" value="1" checked class="mr-2 w-4 h-4">
                            <span class="text-gray-700">Required material</span>
                        </label>
                        <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition">
                            <i class="fas fa-upload mr-2"></i>Upload Material
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Materials List -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-semibold">Uploaded Materials (<?php echo count($materials); ?>)</h3>
                    <a href="courses-edit.php?id=<?php echo $course_id; ?>" class="text-sm text-blue-600 hover:text-blue-700">
                        Edit Course <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <?php if (empty($materials)): ?>
                <div class="p-12 text-center text-gray-500">
                    <i class="fas fa-folder-open text-5xl mb-3 block text-gray-300"></i>
                    <p>No materials uploaded yet.</p>
                    <p class="text-sm mt-1">Upload PDFs, videos, images, or documents for learners.</p>
                </div>
                <?php else: ?>
                <div class="divide-y">
                    <?php foreach ($materials as $m): ?>
                    <div class="p-4 flex items-center hover:bg-gray-50 transition">
                        <!-- File Icon -->
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center mr-4 flex-shrink-0
                            <?php echo match($m['file_type']) {
                                'pdf' => 'bg-red-100 text-red-600',
                                'docx' => 'bg-blue-100 text-blue-600',
                                'ppt' => 'bg-orange-100 text-orange-600',
                                'video' => 'bg-purple-100 text-purple-600',
                                'image' => 'bg-green-100 text-green-600',
                                default => 'bg-gray-100 text-gray-600'
                            }; ?>">
                            <i class="fas <?php echo match($m['file_type']) {
                                'pdf' => 'fa-file-pdf',
                                'docx' => 'fa-file-word',
                                'ppt' => 'fa-file-powerpoint',
                                'video' => 'fa-file-video',
                                'image' => 'fa-file-image',
                                default => 'fa-file'
                            }; ?> text-xl"></i>
                        </div>
                        
                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-gray-800 truncate"><?php echo escape($m['title']); ?></h4>
                            <div class="flex items-center gap-3 text-sm text-gray-500 mt-1">
                                <span><?php echo escape($m['file_name']); ?></span>
                                <span>•</span>
                                <span><?php echo number_format($m['file_size'] / 1024, 1); ?> KB</span>
                                <?php if ($m['is_required']): ?>
                                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs">Required</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Actions - path already includes BASE_URL -->
                        <div class="flex items-center gap-2 ml-4">
                            <a href="<?php echo escape($m['file_path']); ?>" target="_blank" 
                               class="text-blue-600 hover:text-blue-800 p-2" title="View/Download">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="?course_id=<?php echo $course_id; ?>&delete=<?php echo $m['id']; ?>" 
                               onclick="return confirm('Delete this material?')"
                               class="text-red-600 hover:text-red-800 p-2" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function showFileName(input) {
    const nameDisplay = document.getElementById('fileName');
    if (input.files && input.files[0]) {
        nameDisplay.textContent = 'Selected: ' + input.files[0].name;
        nameDisplay.classList.remove('hidden');
    }
}

// Drag and drop visual feedback
const dropZone = document.getElementById('dropZone');
['dragenter', 'dragover'].forEach(event => {
    dropZone.addEventListener(event, (e) => {
        e.preventDefault();
        dropZone.classList.add('border-pink-400', 'bg-pink-50');
    });
});
['dragleave', 'drop'].forEach(event => {
    dropZone.addEventListener(event, (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-pink-400', 'bg-pink-50');
    });
});
dropZone.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    if (files.length) {
        document.getElementById('fileInput').files = files;
        showFileName(document.getElementById('fileInput'));
    }
});
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>