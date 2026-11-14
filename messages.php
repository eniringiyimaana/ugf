<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'] ?? '';

// Recreate messages table with correct schema
try {
    // Check if table exists and has receiver_id column
    $table_exists = $db->fetch("SHOW TABLES LIKE 'messages'");
    if ($table_exists) {
        // Check if receiver_id column exists
        try {
            $db->fetch("SELECT receiver_id FROM messages LIMIT 1");
        } catch (Exception $e) {
            // Column doesn't exist - drop and recreate
            $db->query("DROP TABLE messages");
        }
    }
    $db->query("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_id INT NOT NULL,
        receiver_id INT NOT NULL,
        subject VARCHAR(255) DEFAULT NULL,
        message TEXT NOT NULL,
        is_read TINYINT DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_sender (sender_id),
        INDEX idx_receiver (receiver_id),
        INDEX idx_read (is_read)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Exception $e) {
    // Silently fail
}

$error = '';
$success = '';

// Handle send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $receiver_id = (int)($_POST['receiver_id'] ?? 0);
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    if ($receiver_id && $message) {
        try {
            $db->insert('messages', [
                'sender_id' => $user_id,
                'receiver_id' => $receiver_id,
                'subject' => $subject ?: null,
                'message' => $message,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            addNotification($receiver_id, 'New Message', 'You have received a new message', 'new_message', BASE_URL . 'messages.php');
            $success = 'Message sent successfully!';
        } catch (Exception $e) {
            $error = 'Failed to send message. Please try again.';
        }
    } else {
        $error = 'Please select a recipient and write a message.';
    }
}

// Handle mark as read
if (isset($_GET['read'])) {
    $msg_id = (int)$_GET['read'];
    try {
        $db->update('messages', ['is_read' => 1], 'id = ? AND receiver_id = ?', [$msg_id, $user_id]);
    } catch (Exception $e) {
        // Ignore errors
    }
}

// Get inbox messages
try {
    $inbox = $db->fetchAll("
        SELECT m.*, u.first_name, u.last_name, u.role, u.avatar
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE m.receiver_id = ?
        ORDER BY m.created_at DESC
    ", [$user_id]);
} catch (Exception $e) {
    $inbox = [];
}

// Get sent messages
try {
    $sent = $db->fetchAll("
        SELECT m.*, u.first_name, u.last_name, u.role, u.avatar
        FROM messages m
        JOIN users u ON m.receiver_id = u.id
        WHERE m.sender_id = ?
        ORDER BY m.created_at DESC
    ", [$user_id]);
} catch (Exception $e) {
    $sent = [];
}

// Get users for new message dropdown
try {
    if ($user_role == 'super_admin') {
        $users = $db->fetchAll("SELECT id, first_name, last_name, role FROM users WHERE id != ? AND status = 'active' ORDER BY first_name, last_name", [$user_id]);
    } else {
        $users = $db->fetchAll("SELECT id, first_name, last_name, role FROM users WHERE id != ? AND status = 'active' AND role IN ('super_admin', 'training_manager') ORDER BY first_name, last_name", [$user_id]);
    }
} catch (Exception $e) {
    $users = [];
}

$unread_count = 0;
foreach ($inbox as $msg) {
    if (!$msg['is_read']) $unread_count++;
}

$page_title = 'Messages';
?>

<?php require_once __DIR__ . '/shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Messages</h1>
                    <p class="text-gray-600 text-sm mt-1">Communicate with your team and administration</p>
                </div>
                <button onclick="openComposeModal()" class="px-5 py-2.5 bg-gradient-to-r from-pink-600 to-pink-700 text-white rounded-lg font-medium hover:from-pink-700 hover:to-pink-800 transition flex items-center shadow-sm">
                    <i class="fas fa-pen mr-2"></i> Compose
                </button>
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
            
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-inbox text-blue-600 text-xl"></i>
                        </div>
                        <div><p class="text-sm text-gray-500">Inbox</p><p class="text-2xl font-bold text-gray-800"><?php echo count($inbox); ?></p></div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-paper-plane text-green-600 text-xl"></i>
                        </div>
                        <div><p class="text-sm text-gray-500">Sent</p><p class="text-2xl font-bold text-gray-800"><?php echo count($sent); ?></p></div>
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
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="flex border-b border-gray-200">
                    <button onclick="switchTab('inbox')" id="tab-inbox" class="px-6 py-4 font-medium text-pink-600 border-b-2 border-pink-600 transition">
                        <i class="fas fa-inbox mr-2"></i> Inbox
                        <?php if ($unread_count > 0): ?><span class="ml-1 bg-red-500 text-white text-xs rounded-full px-2 py-0.5"><?php echo $unread_count; ?></span><?php endif; ?>
                    </button>
                    <button onclick="switchTab('sent')" id="tab-sent" class="px-6 py-4 font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition">
                        <i class="fas fa-paper-plane mr-2"></i> Sent
                    </button>
                </div>
                
                <div id="inbox-tab" class="divide-y divide-gray-100">
                    <?php if (empty($inbox)): ?>
                    <div class="p-12 text-center"><i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i><p class="text-gray-500">No messages in your inbox</p></div>
                    <?php else: ?>
                        <?php foreach ($inbox as $msg): ?>
                        <div class="p-4 hover:bg-gray-50 transition cursor-pointer <?php echo !$msg['is_read'] ? 'bg-pink-50' : ''; ?>" onclick="viewMessage(<?php echo $msg['id']; ?>, '<?php echo escape($msg['first_name'] . ' ' . $msg['last_name']); ?>', '<?php echo escape($msg['subject'] ?? '(No subject)'); ?>', '<?php echo escape($msg['message']); ?>', '<?php echo timeAgo($msg['created_at']); ?>', '<?php echo escape($msg['role']); ?>')">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0"><div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 flex items-center justify-center text-white font-semibold"><?php echo strtoupper(substr($msg['first_name'] ?? 'U', 0, 1)); ?></div></div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="font-medium text-gray-800 <?php echo !$msg['is_read'] ? 'font-bold' : ''; ?>"><?php echo escape($msg['first_name'] . ' ' . $msg['last_name']); ?><span class="ml-2 text-xs font-normal text-gray-400"><?php echo ucfirst(str_replace('_', ' ', $msg['role'])); ?></span></p>
                                        <span class="text-xs text-gray-400 flex-shrink-0"><?php echo timeAgo($msg['created_at']); ?></span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1 <?php echo !$msg['is_read'] ? 'font-semibold' : ''; ?>"><?php echo escape($msg['subject'] ?? '(No subject)'); ?></p>
                                    <p class="text-sm text-gray-500 mt-1 truncate"><?php echo escape($msg['message']); ?></p>
                                </div>
                                <?php if (!$msg['is_read']): ?><div class="flex-shrink-0"><span class="w-3 h-3 bg-pink-500 rounded-full block"></span></div><?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div id="sent-tab" class="divide-y divide-gray-100 hidden">
                    <?php if (empty($sent)): ?>
                    <div class="p-12 text-center"><i class="fas fa-paper-plane text-5xl text-gray-300 mb-4"></i><p class="text-gray-500">No sent messages</p></div>
                    <?php else: ?>
                        <?php foreach ($sent as $msg): ?>
                        <div class="p-4 hover:bg-gray-50 transition cursor-pointer" onclick="viewMessage(<?php echo $msg['id']; ?>, 'To: <?php echo escape($msg['first_name'] . ' ' . $msg['last_name']); ?>', '<?php echo escape($msg['subject'] ?? '(No subject)'); ?>', '<?php echo escape($msg['message']); ?>', '<?php echo timeAgo($msg['created_at']); ?>', '<?php echo escape($msg['role']); ?>')">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0"><div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white font-semibold"><i class="fas fa-paper-plane text-sm"></i></div></div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="font-medium text-gray-800">To: <?php echo escape($msg['first_name'] . ' ' . $msg['last_name']); ?></p>
                                        <span class="text-xs text-gray-400 flex-shrink-0"><?php echo timeAgo($msg['created_at']); ?></span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1"><?php echo escape($msg['subject'] ?? '(No subject)'); ?></p>
                                    <p class="text-sm text-gray-500 mt-1 truncate"><?php echo escape($msg['message']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="composeModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black bg-opacity-50" onclick="closeComposeModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800"><i class="fas fa-pen text-pink-600 mr-2"></i> New Message</h2>
            <button onclick="closeComposeModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form method="POST" action="" class="p-6 space-y-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-sm">To *</label>
                <select name="receiver_id" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition">
                    <option value="">Select recipient...</option>
                    <?php foreach ($users as $u): ?>
                    <option value="<?php echo $u['id']; ?>"><?php echo escape($u['first_name'] . ' ' . $u['last_name']); ?> (<?php echo ucfirst(str_replace('_', ' ', $u['role'])); ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-sm">Subject</label>
                <input type="text" name="subject" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition" placeholder="Enter subject...">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2 text-sm">Message *</label>
                <textarea name="message" rows="5" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition" placeholder="Type your message here..."></textarea>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="closeComposeModal()" class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                <button type="submit" name="send_message" class="px-5 py-2.5 bg-gradient-to-r from-pink-600 to-pink-700 text-white rounded-lg font-medium hover:from-pink-700 hover:to-pink-800 transition flex items-center shadow-sm"><i class="fas fa-paper-plane mr-2"></i> Send Message</button>
            </div>
        </form>
    </div>
</div>

<div id="viewModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black bg-opacity-50" onclick="closeViewModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800"><i class="fas fa-envelope-open text-pink-600 mr-2"></i> Message</h2>
            <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 flex items-center justify-center text-white font-semibold text-lg" id="viewAvatar">U</div>
                <div><p class="font-semibold text-gray-800" id="viewSender">User</p><p class="text-xs text-gray-500" id="viewRole">Role</p></div>
                <span class="ml-auto text-xs text-gray-400" id="viewTime">Time</span>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3" id="viewSubject">Subject</h3>
            <div class="bg-gray-50 rounded-lg p-4 text-gray-700 whitespace-pre-wrap" id="viewMessage">Message content</div>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    document.getElementById('inbox-tab').classList.add('hidden');
    document.getElementById('sent-tab').classList.add('hidden');
    document.getElementById('tab-inbox').classList.remove('text-pink-600', 'border-pink-600');
    document.getElementById('tab-inbox').classList.add('text-gray-500', 'border-transparent');
    document.getElementById('tab-sent').classList.remove('text-pink-600', 'border-pink-600');
    document.getElementById('tab-sent').classList.add('text-gray-500', 'border-transparent');
    document.getElementById(tab + '-tab').classList.remove('hidden');
    document.getElementById('tab-' + tab).classList.remove('text-gray-500', 'border-transparent');
    document.getElementById('tab-' + tab).classList.add('text-pink-600', 'border-pink-600');
}
function openComposeModal() { document.getElementById('composeModal').classList.remove('hidden'); }
function closeComposeModal() { document.getElementById('composeModal').classList.add('hidden'); }
function viewMessage(id, sender, subject, message, time, role) {
    document.getElementById('viewSender').textContent = sender;
    document.getElementById('viewSubject').textContent = subject;
    document.getElementById('viewMessage').textContent = message;
    document.getElementById('viewTime').textContent = time;
    document.getElementById('viewRole').textContent = role.charAt(0).toUpperCase() + role.slice(1).replace('_', ' ');
    document.getElementById('viewAvatar').textContent = sender.charAt(0).toUpperCase();
    document.getElementById('viewModal').classList.remove('hidden');
    fetch('<?php echo BASE_URL; ?>messages.php?read=' + id);
}
function closeViewModal() { document.getElementById('viewModal').classList.add('hidden'); }
</script>

<?php require_once __DIR__ . '/shared/layouts/footer.php'; ?>