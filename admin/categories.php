<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $data = [
            'name' => sanitizeInput($_POST['name']),
            'description' => sanitizeInput($_POST['description']),
            'icon' => sanitizeInput($_POST['icon'])
        ];
        $db->insert('categories', $data);
        setAlert('Category added successfully', 'success');
    } elseif (isset($_POST['edit'])) {
        $data = [
            'name' => sanitizeInput($_POST['name']),
            'description' => sanitizeInput($_POST['description']),
            'icon' => sanitizeInput($_POST['icon'])
        ];
        $db->update('categories', $data, 'id = ?', [$_POST['id']]);
        setAlert('Category updated successfully', 'success');
    }
    // FIXED: Use BASE_URL instead of hardcoded /admin/
    redirect(BASE_URL . 'admin/categories.php');
}

if (isset($_GET['delete'])) {
    $db->delete('categories', 'id = ?', [$_GET['delete']]);
    setAlert('Category deleted successfully', 'success');
    redirect(BASE_URL . 'admin/categories.php');
}

$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");

$page_title = 'Course Categories';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Add New Category</h2>
                <form method="POST" action="">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Category Name</label>
                            <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Icon (Emoji)</label>
                            <input type="text" name="icon" placeholder="📚" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-2 border rounded-lg"></textarea>
                        </div>
                        <button type="submit" name="add" class="w-full bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700">
                            Add Category
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="lg:col-span-2 bg-white rounded-lg shadow">
                <div class="p-4 border-b bg-gray-50">
                    <h2 class="text-xl font-bold">Categories</h2>
                </div>
                <div class="divide-y">
                    <?php foreach ($categories as $cat): ?>
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-2xl"><?php echo $cat['icon']; ?></span>
                                    <h3 class="font-semibold text-gray-800"><?php echo escape($cat['name']); ?></h3>
                                </div>
                                <p class="text-sm text-gray-600 mt-1"><?php echo escape($cat['description']); ?></p>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editCategory(<?php echo $cat['id']; ?>, '<?php echo addslashes($cat['name']); ?>', '<?php echo addslashes($cat['description']); ?>', '<?php echo $cat['icon']; ?>')" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?delete=<?php echo $cat['id']; ?>" onclick="return confirm('Delete this category?')" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-xl font-bold mb-4">Edit Category</h3>
        <form method="POST" action="">
            <input type="hidden" name="id" id="edit_id">
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Category Name</label>
                    <input type="text" name="name" id="edit_name" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Icon</label>
                    <input type="text" name="icon" id="edit_icon" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea name="description" id="edit_description" rows="3" class="w-full px-4 py-2 border rounded-lg"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-lg">Cancel</button>
                    <button type="submit" name="edit" class="px-4 py-2 bg-pink-600 text-white rounded-lg">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(id, name, description, icon) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_icon').value = icon;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>