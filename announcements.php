<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'] ?? '';

// Recreate announcements table with correct schema
try {
    $table_exists = $db->fetch("SHOW TABLES LIKE 'announcements'");
    if ($table_exists) {
        try {
            $db->fetch("SELECT category FROM announcements LIMIT 1");
        } catch (Exception $e) {
            $db->query("DROP TABLE announcements");
        }
    }
    $db->query("CREATE TABLE IF NOT EXISTS announcements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        author_id INT NOT NULL,
        category VARCHAR(50) DEFAULT 'general',
        priority VARCHAR(20) DEFAULT 'normal',
        status VARCHAR(20) DEFAULT 'published',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_status (status),
        INDEX idx_category (category)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Exception $e) {
    // Silently fail
}

// Create announcement_reads table to track read status
try {
    $db->query("CREATE TABLE IF NOT EXISTS announcement_reads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        announcement_id INT NOT NULL,
        user_id INT NOT NULL,
        read_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_read (announcement_id, user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Exception $e) {
    // Silently fail
}

$error = '';
$success = '';

// Handle create/edit announcement (admin/manager only)
if (in_array($user_role, ['super_admin', 'training_manager']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_announcement'])) {
        $title = sanitizeInput($_POST['title'] ?? '');
        $content = sanitizeInput($_POST['content'] ?? '');
        $category = sanitizeInput($_POST['category'] ?? 'general');
        $priority = sanitizeInput($_POST['priority'] ?? 'normal');
        
        if ($title && $content) {
            try {
                $db->insert('announcements', [
                    'title' => $title,
                    'content' => $content,
                    'author_id' => $user_id,
                    'category' => $category,
                    'priority' => $priority,
                    'status' => 'published',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                // Notify all users
                $users = $db->fetchAll("SELECT id FROM users WHERE status = 'active' AND id != ?", [$user_id]);
                foreach ($users as $u) {
                    addNotification($u['id'], 'New Announcement', $title, 'announcement', BASE_URL . 'announcements.php');
                }
                $success = 'Announcement published successfully!';
            } catch (Exception $e) {
                $error = 'Failed to create announcement: ' . $e->getMessage();
            }
        } else {
            $error = 'Please fill in title and content.';
        }
    } elseif (isset($_POST['delete_announcement'])) {
        $ann_id = (int)$_POST['announcement_id'];
        try {
            $db->delete('announcements', 'id = ?', [$ann_id]);
            $success = 'Announcement deleted successfully!';
        } catch (Exception $e) {
            $error = 'Failed to delete announcement.';
        }
    }
}

// Handle mark as read
if (isset($_GET['read'])) {
    $ann_id = (int)$_GET['read'];
    try {
        $db->query("INSERT IGNORE INTO announcement_reads (announcement_id, user_id, read_at) VALUES (?, ?, NOW())", [$ann_id, $user_id]);
    } catch (Exception $e) {
        // Ignore
    }
}

// Get announcements
try {
    $announcements = $db->fetchAll("
        SELECT a.*, u.first_name, u.last_name, u.role as author_role,
               (SELECT COUNT(*) FROM announcement_reads ar WHERE ar.announcement_id = a.id AND ar.user_id = ?) as is_read
        FROM announcements a
        JOIN users u ON a.author_id = u.id
        WHERE a.status = 'published'
        ORDER BY 
            CASE WHEN a.priority = 'high' THEN 0 ELSE 1 END,
            a.created_at DESC
    ", [$user_id]);
} catch (Exception $e) {
    $announcements = [];
}

$unread_count = 0;
foreach ($announcements as $ann) {
    if (!$ann['is_read']) $unread_count++;
}

$page_title = 'Announcements';
$can_manage = in_array($user_role, ['super_admin', 'training_manager']);
?>

<?php require_once __DIR__ . '/shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-5xl mx-auto">
            <!-- Page Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Announcements</h1>
                    <p class="text-gray-600 text-sm mt-1">Stay updated with the latest news and announcements</p>
                </div>
                <?php if ($can_manage): ?>
                <button onclick="openCreateModal()" class="px-5 py-2.5 bg-gradient-to-r from-pink-600 to-pink-700 text-white rounded-lg font-medium hover:from-pink-700 hover:to-pink-800 transition flex items-center shadow-sm">
                    <i class="fas fa-plus mr-2"></i> New Announcement
                </button>
                <?php endif; ?>
            </div>
            
            <?php if ($success): ?>
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg flex items-center">
                <i class="fas fa-check-circle mr-3"></i><span><?php echo escape($success); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i><span><?php echo escape($error); ?></span>
            </div>
            <?php endif; ?>
            
            <!-- Stats -->
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-bullhorn text-blue-600 text-xl"></i>
                        </div>
                        <div><p class="text-sm text-gray-500">Total Announcements</p><p class="text-2xl font-bold text-gray-800"><?php echo count($announcements); ?></p></div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-bell text-red-600 text-xl"></i>
                        </div>
                        <div><p class="text-sm text-gray-500">Unread</p><p class="text-2xl font-bold text-gray-800"><?php echo $unread_count; ?></p></div>
                    </div>
                </div>
            </div>
            
            <!-- Announcements List -->
            <?php if (empty($announcements)): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                <i class="fas fa-bullhorn text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No announcements yet</p>
                <p class="text-gray-400 text-sm mt-1">Check back later for updates</p>
            </div>
            <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($announcements as $ann): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden <?php echo !$ann['is_read'] ? 'ring-2 ring-pink-200' : ''; ?>">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <?php
                                $priority_colors = [
                                    'high' => 'bg-red-100 text-red-700',
                                    'normal' => 'bg-blue-100 text-blue-700',
                                    'low' => 'bg-gray-100 text-gray-700'
                                ];
                                $category_icons = [
                                    'general' => 'fa-info-circle',
                                    'course' => 'fa-book',
                                    'event' => 'fa-calendar',
                                    'maintenance' => 'fa-tools',
                                    'urgent' => 'fa-exclamation-triangle'
                                ];
                                $color = $priority_colors[$ann['priority']] ?? $priority_colors['normal'];
                                $icon = $category_icons[$ann['category']] ?? 'fa-info-circle';
                                ?>
                                <span class="px-3 py-1 text-xs font-medium rounded-full <?php echo $color; ?>">
                                    <i class="fas <?php echo $icon; ?> mr-1"></i> <?php echo ucfirst($ann['category']); ?>
                                </span>
                                <?php if ($ann['priority'] == 'high'): ?>
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-500 text-white">
                                    <i class="fas fa-exclamation mr-1"></i> High Priority
                                </span>
                                <?php endif; ?>
                                <?php if (!$ann['is_read']): ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-pink-500 text-white">New</span>
                                <?php endif; ?>
                            </div>
                            <span class="text-xs text-gray-400"><?php echo timeAgo($ann['created_at']); ?></span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo escape($ann['title']); ?></h3>
                        <p class="text-gray-600 text-sm mb-4 whitespace-pre-wrap"><?php echo escape($ann['content']); ?></p>
                        
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 flex items-center justify-center text-white text-xs font-semibold">
                                    <?php echo strtoupper(substr($ann['first_name'] ?? 'A', 0, 1)); ?>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-700"><?php echo escape($ann['first_name'] . ' ' . $ann['last_name']); ?></p>
                                    <p class="text-xs text-gray-400"><?php echo ucfirst(str_replace('_', ' ', $ann['author_role'])); ?></p>
                                </div>
                            </div>
                            <?php if ($can_manage): ?>
                            <form method="POST" action="" onsubmit="return confirm('Delete this announcement?')">
                                <input type="hidden" name="announcement_id" value="<?php echo $ann['id']; ?>">
                                <button type="submit" name="delete_announcement" class="text-red-500 hover:text-red-700 text-sm">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Create Announcement Modal -->
<?php if ($can_manage): ?>
<div id="createModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black bg-opacity-50" onclick="closeCreateModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800"><i class="fas fa-bullhorn text-pink-600 mr-2"></i> New Announcement</h2>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form method="POST" action="" class="p-6 space-y-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-sm">Title *</label>
                <input type="text" name="title" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition" placeholder="Enter announcement title...">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2 text-sm">Category</label>
                    <select name="category" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition">
                        <option value="general">General</option>
                        <option value="course">Course</option>
                        <option value="event">Event</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2 text-sm">Priority</label>
                    <select name="priority" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition">
                        <option value="normal">Normal</option>
                        <option value="high">High</option>
                        <option value="low">Low</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-sm">Content *</label>
                <textarea name="content" rows="6" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition" placeholder="Write your announcement here..."></textarea>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="closeCreateModal()" class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                <button type="submit" name="create_announcement" class="px-5 py-2.5 bg-gradient-to-r from-pink-600 to-pink-700 text-white rounded-lg font-medium hover:from-pink-700 hover:to-pink-800 transition flex items-center shadow-sm"><i class="fas fa-paper-plane mr-2"></i> Publish</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function openCreateModal() { document.getElementById('createModal').classList.remove('hidden'); }
function closeCreateModal() { document.getElementById('createModal').classList.add('hidden'); }

// Mark announcements as read on page load
document.addEventListener('DOMContentLoaded', function() {
    <?php foreach ($announcements as $ann): ?>
    <?php if (!$ann['is_read']): ?>
    fetch('<?php echo BASE_URL; ?>announcements.php?read=<?php echo $ann['id']; ?>');
    <?php endif; ?>
    <?php endforeach; ?>
});
</script>

<?php require_once __DIR__ . '/shared/layouts/footer.php'; ?>