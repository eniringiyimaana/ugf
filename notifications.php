<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Mark all as read
if (isset($_GET['mark_all'])) {
    $db->update('notifications', ['is_read' => 1], 'user_id = ?', [$user_id]);
    redirect('/notifications.php');
}

// Mark single notification as read
if (isset($_GET['read'])) {
    $db->update('notifications', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')], 'id = ? AND user_id = ?', [$_GET['read'], $user_id]);
    redirect('/notifications.php');
}

// Delete notification
if (isset($_GET['delete'])) {
    $db->delete('notifications', 'id = ? AND user_id = ?', [$_GET['delete'], $user_id]);
    redirect('/notifications.php');
}

// Get all notifications
$notifications = $db->fetchAll("
    SELECT * FROM notifications 
    WHERE user_id = ? 
    ORDER BY created_at DESC
", [$user_id]);

$page_title = 'Notifications';
?>
<?php require_once __DIR__ . '/shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-3xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Notifications</h1>
                <?php if (!empty($notifications)): ?>
                <a href="?mark_all=1" class="text-sm text-pink-600 hover:text-pink-700">
                    <i class="fas fa-check-double mr-1"></i> Mark all as read
                </a>
                <?php endif; ?>
            </div>
            
            <?php if (empty($notifications)): ?>
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-bell-slash text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600">No notifications</h3>
                <p class="text-gray-500 mt-2">You're all caught up!</p>
            </div>
            <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($notifications as $notif): ?>
                <div class="bg-white rounded-lg shadow p-4 <?php echo !$notif['is_read'] ? 'border-l-4 border-pink-500' : 'opacity-75'; ?>">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center mb-1">
                                <?php if ($notif['type'] == 'success'): ?>
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <?php elseif ($notif['type'] == 'warning'): ?>
                                <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                                <?php elseif ($notif['type'] == 'danger'): ?>
                                <i class="fas fa-times-circle text-red-500 mr-2"></i>
                                <?php else: ?>
                                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                <?php endif; ?>
                                <h3 class="font-semibold text-gray-800"><?php echo escape($notif['title']); ?></h3>
                                <?php if (!$notif['is_read']): ?>
                                <span class="ml-2 bg-pink-100 text-pink-700 text-xs px-2 py-1 rounded-full">New</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-gray-600 text-sm"><?php echo escape($notif['message']); ?></p>
                            <p class="text-xs text-gray-400 mt-2"><?php echo timeAgo($notif['created_at']); ?></p>
                        </div>
                        <div class="flex space-x-2 ml-4">
                            <?php if (!$notif['is_read']): ?>
                            <a href="?read=<?php echo $notif['id']; ?>" class="text-gray-400 hover:text-gray-600" title="Mark as read">
                                <i class="fas fa-check"></i>
                            </a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $notif['id']; ?>" onclick="return confirm('Delete this notification?')" class="text-gray-400 hover:text-red-600" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php if ($notif['link']): ?>
                    <div class="mt-3">
                        <a href="<?php echo $notif['link']; ?>" class="text-sm text-pink-600 hover:text-pink-700">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/shared/layouts/footer.php'; ?>