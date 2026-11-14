<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect to dashboard if logged in
if ($auth->isLoggedIn()) {
    $role = $_SESSION['user_role'];
    switch ($role) {
        case 'super_admin':
            redirect(BASE_URL . 'admin/dashboard.php');
            break;
        case 'training_manager':
            redirect(BASE_URL . 'manager/dashboard.php');
            break;
        case 'staff':
            redirect(BASE_URL . 'staff/dashboard.php');
            break;
        case 'volunteer':
        case 'student':
            redirect(BASE_URL . 'volunteer/dashboard.php');
            break;
        default:
            redirect(BASE_URL . 'auth/login.php');
    }
}

// Get some stats for the landing page
$db = Database::getInstance();
$stats = [
    'courses' => $db->fetch("SELECT COUNT(*) as count FROM courses WHERE status = 'published'")['count'] ?? 0,
    'users' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE status = 'active'")['count'] ?? 0,
    'certificates' => $db->fetch("SELECT COUNT(*) as count FROM certificates")['count'] ?? 0
];

$page_title = 'Welcome to UNITED GIRLS FOUNDATION eLearning';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #831843 0%, #500722 50%, #1a0a1a 100%); }
        .float-animation { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        .fade-in-up { animation: fadeInUp 0.8s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .btn-glow { box-shadow: 0 0 20px rgba(236, 72, 153, 0.5); }
        .btn-glow:hover { box-shadow: 0 0 30px rgba(236, 72, 153, 0.7); }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="UGF Logo" class="h-12 w-auto" onerror="this.style.display='none'">
                    <h1 class="ml-3 text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">UNITED GIRLS FOUNDATION</h1>
                </div>
                <div class="space-x-4">
                    <a href="<?php echo BASE_URL; ?>auth/login.php" class="px-6 py-2.5 bg-gradient-to-r from-pink-600 to-pink-700 text-white rounded-lg hover:from-pink-700 hover:to-pink-800 transition font-semibold btn-glow">Login</a>
                    <a href="<?php echo BASE_URL; ?>auth/register.php" class="px-6 py-2.5 border-2 border-pink-600 text-pink-600 rounded-lg hover:bg-pink-50 transition font-semibold">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-24 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-pink-500 rounded-full opacity-10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-500 rounded-full opacity-10 blur-3xl"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center fade-in-up">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-white rounded-2xl shadow-2xl mb-6 float-animation">
                    <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="UGF Logo" class="h-20 w-auto" onerror="this.style.display='none'">
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6">Empower Through Learning</h1>
                <p class="text-xl md:text-2xl text-pink-200 mb-10 max-w-3xl mx-auto">Comprehensive training management system for UNITED GIRLS FOUNDATION. Build skills, earn certificates, and drive positive change in communities.</p>
                <a href="<?php echo BASE_URL; ?>auth/register.php" class="px-10 py-4 bg-white text-pink-700 rounded-xl hover:bg-pink-50 transition inline-flex items-center font-bold text-lg btn-glow transform hover:scale-105">
                    Get Started <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="container mx-auto px-6 -mt-12 relative z-20">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-xl p-8 text-center card-hover">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-pink-100 rounded-full mb-4">
                    <i class="fas fa-book-open text-3xl text-pink-600"></i>
                </div>
                <h3 class="text-4xl font-bold text-gray-800"><?php echo $stats['courses']; ?>+</h3>
                <p class="text-gray-600 mt-2">Published Courses</p>
            </div>
            <div class="bg-white rounded-xl shadow-xl p-8 text-center card-hover">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-full mb-4">
                    <i class="fas fa-users text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-4xl font-bold text-gray-800"><?php echo $stats['users']; ?>+</h3>
                <p class="text-gray-600 mt-2">Active Learners</p>
            </div>
            <div class="bg-white rounded-xl shadow-xl p-8 text-center card-hover">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                    <i class="fas fa-certificate text-3xl text-green-600"></i>
                </div>
                <h3 class="text-4xl font-bold text-gray-800"><?php echo $stats['certificates']; ?>+</h3>
                <p class="text-gray-600 mt-2">Certificates Issued</p>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="container mx-auto px-6 py-20">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose Our Platform?</h2>
            <p class="text-xl text-gray-600">Everything you need to succeed in your learning journey</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-8 card-hover">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-pink-500 to-pink-700 rounded-xl mb-6">
                    <i class="fas fa-graduation-cap text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Online Courses</h3>
                <p class="text-gray-600">Access comprehensive training materials anytime, anywhere. Learn at your own pace with interactive modules.</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-8 card-hover">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl mb-6">
                    <i class="fas fa-certificate text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Get Certified</h3>
                <p class="text-gray-600">Earn recognized certificates upon course completion. Showcase your achievements and build your credentials.</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-8 card-hover">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-xl mb-6">
                    <i class="fas fa-chart-line text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Track Progress</h3>
                <p class="text-gray-600">Monitor your learning journey with detailed analytics. Stay motivated with progress tracking and achievements.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="hero-gradient text-white py-20">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Start Learning?</h2>
            <p class="text-xl text-pink-200 mb-8">Join our community of learners today</p>
            <a href="<?php echo BASE_URL; ?>auth/register.php" class="px-10 py-4 bg-white text-pink-700 rounded-xl hover:bg-pink-50 transition inline-flex items-center font-bold text-lg btn-glow transform hover:scale-105">
                Create Your Account <i class="fas fa-user-plus ml-3"></i>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>