<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($auth->isLoggedIn()) {
    redirect(BASE_URL . 'index.php');
}

$error = '';
$success = '';

if (isset($_GET['registered']) && $_GET['registered'] == 1) {
    $success = 'Registration successful! You can now sign in with your credentials.';
}
if (isset($_GET['reset']) && $_GET['reset'] == 1) {
    $success = 'Password reset successfully! You can now login with your new password.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address';
    } else {
        $result = $auth->login($email, $password, $remember);
        if ($result['success']) {
            switch ($result['role']) {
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
                    redirect(BASE_URL . 'index.php');
            }
        } else {
            $error = $result['error'];
        }
    }
}

$page_title = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        body { background: linear-gradient(135deg, #831843 0%, #500722 50%, #1a0a1a 100%); }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); }
        .input-focus:focus { border-color: #ec4899; box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1); }
        .btn-primary { background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); }
        .btn-primary:hover { background: linear-gradient(135deg, #db2777 0%, #be185d 100%); transform: translateY(-1px); box-shadow: 0 10px 25px rgba(236, 72, 153, 0.3); }
        .float-animation { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-8">
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-pink-500 rounded-full opacity-10 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-96 h-96 bg-purple-500 rounded-full opacity-10 blur-3xl"></div>
    </div>

    <div class="max-w-md w-full relative z-10 fade-in">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-2xl shadow-2xl mb-4 float-animation">
                <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="UGF Logo" class="h-16 w-auto" onerror="this.style.display='none'">
            </div>
            <h2 class="text-3xl font-bold text-white">Welcome Back!</h2>
            <p class="text-pink-200 mt-2 text-sm">Sign in to continue your learning journey</p>
        </div>
        
        <div class="glass-card rounded-2xl shadow-2xl p-8">
            <?php if ($error): ?>
            <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg flex items-start fade-in">
                <i class="fas fa-exclamation-circle mr-3 mt-0.5"></i>
                <span><?php echo escape($error); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="mb-5 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg flex items-start fade-in">
                <i class="fas fa-check-circle mr-3 mt-0.5"></i>
                <span><?php echo escape($success); ?></span>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm" onsubmit="handleSubmit()">
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2 text-sm">Email Address</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-3.5 text-gray-400"></i>
                        <input type="email" name="email" id="email" required 
                               value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>"
                               class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none transition"
                               placeholder="your@email.com">
                    </div>
                </div>
                
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2 text-sm">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-3.5 text-gray-400"></i>
                        <input type="password" name="password" id="password" required 
                               class="w-full pl-11 pr-12 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none transition"
                               placeholder="••••••••">
                        <button type="button" onclick="togglePassword()" class="absolute right-4 top-3.5 text-gray-400 hover:text-gray-600 transition">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="text-sm text-pink-600 hover:text-pink-700 font-medium transition">Forgot password?</a>
                </div>
                
                <button type="submit" id="submitBtn" class="w-full btn-primary text-white py-3 rounded-lg font-semibold transition transform hover:scale-[1.02] flex items-center justify-center">
                    <span id="btnText"><i class="fas fa-sign-in-alt mr-2"></i> Sign In</span>
                    <span id="btnLoading" class="hidden">
                        <i class="fas fa-circle-notch fa-spin mr-2"></i> Signing in...
                    </span>
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm">Don't have an account? 
                    <a href="register.php" class="text-pink-600 hover:text-pink-700 font-semibold transition">Register here</a>
                </p>
            </div>
            
            <div class="mt-4 p-3 bg-blue-50 rounded-lg text-center">
                <p class="text-xs text-blue-700 font-medium"><i class="fas fa-info-circle mr-1"></i> Demo Credentials</p>
                <p class="text-xs text-blue-600 mt-1">Admin: admin@edungo.org / Admin@123</p>
            </div>
        </div>
        
        <div class="text-center mt-6">
            <p class="text-pink-200 text-xs opacity-75">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </div>

    <script>
    function togglePassword() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            pwd.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function handleSubmit() {
        const btnText = document.getElementById('btnText');
        const btnLoading = document.getElementById('btnLoading');
        btnText.classList.add('hidden');
        btnLoading.classList.remove('hidden');
    }
    </script>
</body>
</html>
