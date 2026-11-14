<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Please enter your email address';
    } else {
        $db = Database::getInstance();
        $user = $db->fetch("SELECT id FROM users WHERE email = ?", [$email]);
        
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $db->update('users', [
                'reset_token' => $token,
                'reset_expires' => date('Y-m-d H:i:s', strtotime('+1 hour'))
            ], 'id = ?', [$user['id']]);
            
            $reset_link = SITE_URL . "/auth/reset-password.php?token=" . $token;
            // In production, send actual email
            $message = "Password reset link has been sent to your email. (Demo: $reset_link)";
        } else {
            $message = "If your email exists in our system, you will receive a reset link.";
        }
    }
}

$page_title = 'Forgot Password';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-pink-50 to-purple-50">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="text-center mb-6">
                    <i class="fas fa-key text-5xl text-pink-600 mb-4"></i>
                    <h2 class="text-2xl font-bold">Forgot Password?</h2>
                    <p class="text-gray-600 mt-2">Enter your email to reset your password</p>
                </div>
                
                <?php if ($message): ?>
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-4">
                        <input type="email" name="email" required placeholder="Your email address"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    <button type="submit" class="w-full bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700 transition">
                        Send Reset Link
                    </button>
                </form>
                
                <div class="mt-4 text-center">
                    <a href="login.php" class="text-pink-600 hover:text-pink-700">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>