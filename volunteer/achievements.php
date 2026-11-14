<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'student']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get all completed courses
$achievements = $db->fetchAll("
    SELECT c.*, e.completed_at, cert.certificate_number, cert.issue_date
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    LEFT JOIN certificates cert ON c.id = cert.course_id AND cert.user_id = ?
    WHERE e.user_id = ? AND e.status = 'completed'
    ORDER BY e.completed_at DESC
", [$user_id, $user_id]);

// Calculate badges
$total_hours = array_sum(array_column($achievements, 'duration'));
$total_courses = count($achievements);

$badges = [
    'first_step' => $total_courses >= 1,
    'dedicated' => $total_courses >= 5,
    'expert' => $total_courses >= 10,
    'time_master' => $total_hours >= 50,
    'certified' => count(array_filter($achievements, function($a) { return $a['certificate_number']; })) >= 3
];

$page_title = 'My Achievements';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">My Achievements 🏆</h1>
            
            <!-- Badges Section -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h2 class="text-xl font-semibold mb-4">Badges Earned</h2>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <div class="text-center <?php echo $badges['first_step'] ? 'opacity-100' : 'opacity-30'; ?>">
                        <div class="w-20 h-20 mx-auto bg-yellow-100 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-star text-3xl text-yellow-600"></i>
                        </div>
                        <p class="text-sm font-medium">First Step</p>
                        <p class="text-xs text-gray-500">Complete 1 course</p>
                    </div>
                    
                    <div class="text-center <?php echo $badges['dedicated'] ? 'opacity-100' : 'opacity-30'; ?>">
                        <div class="w-20 h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-heart text-3xl text-blue-600"></i>
                        </div>
                        <p class="text-sm font-medium">Dedicated</p>
                        <p class="text-xs text-gray-500">Complete 5 courses</p>
                    </div>
                    
                    <div class="text-center <?php echo $badges['expert'] ? 'opacity-100' : 'opacity-30'; ?>">
                        <div class="w-20 h-20 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-crown text-3xl text-purple-600"></i>
                        </div>
                        <p class="text-sm font-medium">Expert</p>
                        <p class="text-xs text-gray-500">Complete 10 courses</p>
                    </div>
                    
                    <div class="text-center <?php echo $badges['time_master'] ? 'opacity-100' : 'opacity-30'; ?>">
                        <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-clock text-3xl text-green-600"></i>
                        </div>
                        <p class="text-sm font-medium">Time Master</p>
                        <p class="text-xs text-gray-500">50+ learning hours</p>
                    </div>
                    
                    <div class="text-center <?php echo $badges['certified'] ? 'opacity-100' : 'opacity-30'; ?>">
                        <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-certificate text-3xl text-red-600"></i>
                        </div>
                        <p class="text-sm font-medium">Certified</p>
                        <p class="text-xs text-gray-500">3+ certificates</p>
                    </div>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg shadow p-6 text-white text-center">
                    <i class="fas fa-trophy text-3xl mb-2"></i>
                    <p class="text-2xl font-bold"><?php echo $total_courses; ?></p>
                    <p class="text-sm">Courses Completed</p>
                </div>
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white text-center">
                    <i class="fas fa-clock text-3xl mb-2"></i>
                    <p class="text-2xl font-bold"><?php echo $total_hours; ?></p>
                    <p class="text-sm">Learning Hours</p>
                </div>
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white text-center">
                    <i class="fas fa-certificate text-3xl mb-2"></i>
                    <p class="text-2xl font-bold"><?php echo count(array_filter($achievements, function($a) { return $a['certificate_number']; })); ?></p>
                    <p class="text-sm">Certificates Earned</p>
                </div>
            </div>
            
            <!-- Completed Courses List -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b">
                    <h2 class="text-xl font-semibold">Completed Courses</h2>
                </div>
                <div class="divide-y">
                    <?php foreach ($achievements as $achievement): ?>
                    <div class="p-4 flex justify-between items-center hover:bg-gray-50">
                        <div>
                            <h3 class="font-medium text-gray-800"><?php echo escape($achievement['title']); ?></h3>
                            <p class="text-sm text-gray-500">Completed: <?php echo date('F d, Y', strtotime($achievement['completed_at'])); ?></p>
                            <?php if ($achievement['duration']): ?>
                            <p class="text-xs text-gray-400"><?php echo $achievement['duration']; ?> hoursutes</p>
                            <?php endif; ?>
                        </div>
                        <?php if ($achievement['certificate_number']): ?>
                        <a href="certificates.php" class="text-green-600 hover:text-green-700">
                            <i class="fas fa-download"></i> Certificate
                        </a>
                        <?php else: ?>
                        <span class="text-gray-400 text-sm">No certificate</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>