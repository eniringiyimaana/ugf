<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance();
$token = $_GET['token'] ?? '';
$error = '';
$success = '';

// Verify token
$user = $db->fetch("SELECT id, email FROM users WHERE reset_token = ? AND reset_expires > NOW()", [$token]);

if (!$user) {
    $error = 'Invalid or expired reset token. Please request a new password reset.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        $error = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $db->update('users', [
            'password_hash' => $hashed,
            'reset_token' => null,
            'reset_expires' => null
        ], 'id = ?', [$user['id']]);
        
        redirect(BASE_URL . 'auth/login.php?reset=1');
    }
}

$page_title = 'Reset Password';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full">
            <div class="text-center mb-8">
                <img src="/assets/images/logo.png" alt="UGF Logo" class="h-16 w-auto mx-auto">
                <h2 class="text-2xl font-bold text-gray-800 mt-4">Reset Password</h2>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <?php if ($error): ?>
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?php echo $success; ?></div>
                <div class="text-center">
                    <a href="login.php" class="text-pink-600 hover:text-pink-700">Login Now</a>
                </div>
                <?php elseif ($user): ?>
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">New Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <p class="text-xs text-gray-500 mt-1">Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                        <input type="password" name="confirm_password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <button type="submit" class="w-full bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700 transition">
                        Reset Password
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>