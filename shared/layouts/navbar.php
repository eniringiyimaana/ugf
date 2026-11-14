<?php
$unread_count = count(getUnreadNotifications($_SESSION['user_id'] ?? 0));
?>

<nav class="bg-white shadow-sm">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <h1 class="text-xl font-semibold text-gray-800"><?php echo $page_title; ?></h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="hidden md:block">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Search courses..." class="w-64 px-4 py-2 pl-10 pr-4 rounded-lg border border-gray-300 focus:outline-none focus:border-pink-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <div class="relative">
                    <button id="notifBtn" class="relative p-2 text-gray-600 hover:text-pink-600 transition">
                        <i class="fas fa-bell text-xl"></i>
                        <?php if ($unread_count > 0): ?>
                        <span class="absolute top-0 right-0 h-4 w-4 bg-red-500 rounded-full text-white text-xs flex items-center justify-center" style="font-size: 10px;">
                            <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                        </span>
                        <?php endif; ?>
                    </button>
                    
                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl z-50">
                        <div class="p-4 border-b">
                            <h3 class="font-semibold">Notifications</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto" id="notificationsList">
                            <div class="p-4 text-center text-gray-500">Loading...</div>
                        </div>
                        <div class="p-3 border-t">
                            <a href="<?php echo BASE_URL; ?>notifications.php" class="text-sm text-pink-600 hover:text-pink-700">View all notifications</a>
                        </div>
                    </div>
                </div>
                
                <div class="relative">
                    <button id="userMenuBtn" class="flex items-center space-x-2 focus:outline-none">
                        <img src="<?php echo !empty($_SESSION['user_photo']) ? ASSETS_URL . '/uploads/profiles/' . $_SESSION['user_photo'] : ASSETS_URL . '/images/default-avatar.png'; ?>" alt="Avatar" class="h-8 w-8 rounded-full object-cover" onerror="this.src='<?php echo ASSETS_URL; ?>/images/default-avatar.png'">
                        <span class="hidden md:inline text-sm font-medium text-gray-700"><?php echo $_SESSION['user_name'] ?? 'User'; ?></span>
                        <i class="fas fa-chevron-down text-gray-500 text-sm"></i>
                    </button>
                    
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">
                        <a href="<?php echo BASE_URL; ?>profile.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i> My Profile
                        </a>
                        <a href="<?php echo BASE_URL; ?>settings.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-cog mr-2"></i> Settings
                        </a>
                        <hr class="my-1">
                        <a href="<?php echo BASE_URL; ?>auth/logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
document.getElementById('notifBtn')?.addEventListener('click', function(e) {
    e.stopPropagation();
    document.getElementById('notifDropdown').classList.toggle('hidden');
    document.getElementById('userDropdown')?.classList.add('hidden');
    
    if (!document.getElementById('notifDropdown').classList.contains('hidden')) {
        fetch('<?php echo BASE_URL; ?>api/get-notifications.php')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('notificationsList');
                if (data.length === 0) {
                    container.innerHTML = '<div class="p-4 text-center text-gray-500">No new notifications</div>';
                } else {
                    container.innerHTML = data.map(notif => `
                        <div class="p-3 hover:bg-gray-50 border-b cursor-pointer" onclick="markNotificationRead(${notif.id})">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-${notif.type === 'success' ? 'check-circle text-green-500' : notif.type === 'warning' ? 'exclamation-triangle text-yellow-500' : 'info-circle text-blue-500'}"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">${notif.title}</p>
                                    <p class="text-xs text-gray-500">${notif.message}</p>
                                    <p class="text-xs text-gray-400 mt-1">${timeAgo(notif.created_at)}</p>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
            });
    }
});

document.getElementById('userMenuBtn')?.addEventListener('click', function(e) {
    e.stopPropagation();
    document.getElementById('userDropdown').classList.toggle('hidden');
    document.getElementById('notifDropdown')?.classList.add('hidden');
});

document.addEventListener('click', function() {
    document.getElementById('userDropdown')?.classList.add('hidden');
    document.getElementById('notifDropdown')?.classList.add('hidden');
});

function markNotificationRead(id) {
    fetch(`<?php echo BASE_URL; ?>api/mark-notification-read.php?id=${id}`)
        .then(() => location.reload());
}

function timeAgo(date) {
    const seconds = Math.floor((new Date() - new Date(date)) / 1000);
    const intervals = { year: 31536000, month: 2592000, day: 86400, hour: 3600, minute: 60 };
    for (let [unit, secondsInUnit] of Object.entries(intervals)) {
        const interval = Math.floor(seconds / secondsInUnit);
        if (interval >= 1) return `${interval} ${unit}${interval === 1 ? '' : 's'} ago`;
    }
    return 'Just now';
}
</script>