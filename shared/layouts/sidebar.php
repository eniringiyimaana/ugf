<?php
$user_role = $_SESSION['user_role'] ?? '';
$current_page = basename($_SERVER['PHP_SELF']);
// Map student role to volunteer panel (same learning experience)
$nav_role = ($user_role === 'student') ? 'volunteer' : $user_role;
?>

<!-- Mobile hamburger -->
<button id="mobileMenuBtn" class="lg:hidden fixed top-4 left-4 z-50 bg-pink-600 text-white p-2 rounded-lg shadow-lg">
    <i class="fas fa-bars"></i>
</button>

<!-- Overlay -->
<div id="overlay" class="overlay"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar bg-gradient-to-b from-pink-700 to-pink-800 text-white shadow-xl">
    <div class="p-6">
        <!-- Logo -->
        <div class="flex items-center space-x-3 mb-8 pb-4 border-b border-pink-600">
            <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="UGF" class="h-12 w-12 rounded-full">
            <div>
                <h2 class="text-xl font-bold">UNITED GIRLS</h2>
                <p class="text-xs text-pink-200">eLearning System</p>
            </div>
        </div>
        
        <!-- User Info -->
        <div class="mb-8 p-3 bg-pink-800 rounded-lg">
            <div class="flex items-center space-x-3">
                <img src="<?php echo !empty($_SESSION['user_photo']) ? ASSETS_URL . '/uploads/profiles/' . $_SESSION['user_photo'] : ASSETS_URL . '/images/default-avatar.png'; ?>" alt="Avatar" class="h-10 w-10 rounded-full border-2 border-pink-400">
                <div>
                    <p class="font-semibold text-sm"><?php echo $_SESSION['user_name'] ?? 'Guest'; ?></p>
                    <p class="text-xs text-pink-200"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['user_role'] ?? 'user')); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="space-y-1">
            <?php if ($user_role == 'super_admin'): ?>
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'dashboard.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-chart-line w-5"></i><span>Dashboard</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/users.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'users.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-users w-5"></i><span>Users Management</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/courses.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'courses.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-book w-5"></i><span>Courses</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/course-enrollment.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'course-enrollment.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-users-cog w-5"></i><span>Manage Enrollments</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/categories.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'categories.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-tags w-5"></i><span>Categories</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/reports.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'reports.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-chart-bar w-5"></i><span>Reports</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/certificates.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'certificates.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-certificate w-5"></i><span>Certificates</span>
                </a>
                <a href="<?php echo BASE_URL; ?>admin/settings.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'settings.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-cog w-5"></i><span>Settings</span>
                </a>
            <?php elseif ($user_role == 'training_manager'): ?>
                <a href="<?php echo BASE_URL; ?>manager/dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'dashboard.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-chart-line w-5"></i><span>Dashboard</span>
                </a>
                <a href="<?php echo BASE_URL; ?>manager/courses.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'courses.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-book w-5"></i><span>Manage Courses</span>
                </a>
                <a href="<?php echo BASE_URL; ?>manager/course-enrollment.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'course-enrollment.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-users-cog w-5"></i><span>Manage Enrollments</span>
                </a>
                <a href="<?php echo BASE_URL; ?>manager/quizzes.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'quizzes.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-question-circle w-5"></i><span>Quizzes</span>
                </a>
                <a href="<?php echo BASE_URL; ?>manager/learners.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'learners.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-users w-5"></i><span>Learners</span>
                </a>
                <a href="<?php echo BASE_URL; ?>manager/reports.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'reports.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-chart-bar w-5"></i><span>Reports</span>
                </a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?><?php echo $nav_role; ?>/dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'dashboard.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-chart-line w-5"></i><span>Dashboard</span>
                </a>
                <a href="<?php echo BASE_URL; ?><?php echo $nav_role; ?>/my-courses.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'my-courses.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-graduation-cap w-5"></i><span>My Courses</span>
                </a>
                <a href="<?php echo BASE_URL; ?><?php echo $nav_role; ?>/browse-courses.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'browse-courses.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-compass w-5"></i><span>Browse Courses</span>
                </a>
                <a href="<?php echo BASE_URL; ?><?php echo $nav_role; ?>/certificates.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'certificates.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-certificate w-5"></i><span>Certificates</span>
                </a>
                <a href="<?php echo BASE_URL; ?><?php echo $nav_role; ?>/progress.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'progress.php' ? 'bg-pink-600' : ''; ?>">
                    <i class="fas fa-chart-line w-5"></i><span>My Progress</span>
                </a>
            <?php endif; ?>
            
            <hr class="my-4 border-pink-600">
            
            <a href="<?php echo BASE_URL; ?>announcements.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'announcements.php' ? 'bg-pink-600' : ''; ?>">
                <i class="fas fa-bullhorn w-5"></i><span>Announcements</span>
            </a>
            <a href="<?php echo BASE_URL; ?>messages.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'messages.php' ? 'bg-pink-600' : ''; ?>">
                <i class="fas fa-envelope w-5"></i><span>Messages</span>
            </a>
            <a href="<?php echo BASE_URL; ?>profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'profile.php' ? 'bg-pink-600' : ''; ?>">
                <i class="fas fa-user w-5"></i><span>Profile</span>
            </a>
            <a href="<?php echo BASE_URL; ?>notifications.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition <?php echo $current_page == 'notifications.php' ? 'bg-pink-600' : ''; ?>">
                <i class="fas fa-bell w-5"></i><span>Notifications</span>
                <?php
                $unread_count = count(getUnreadNotifications($_SESSION['user_id'] ?? 0));
                if ($unread_count > 0):
                ?>
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo BASE_URL; ?>auth/logout.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-pink-600 transition text-red-200">
                <i class="fas fa-sign-out-alt w-5"></i><span>Logout</span>
            </a>
        </nav>
    </div>
</aside>

<script>
document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('overlay').classList.toggle('active');
});

document.getElementById('overlay')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.remove('active');
    this.classList.remove('active');
});
</script>