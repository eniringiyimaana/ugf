<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$certificate = null;
$error = '';

if (isset($_GET['code'])) {
    $db = Database::getInstance();
    $certificate = $db->fetch("
        SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, co.title as course_title, co.code as course_code
        FROM certificates c
        JOIN users u ON c.user_id = u.id
        JOIN courses co ON c.course_id = co.id
        WHERE c.certificate_number = ? AND c.status = 'active'
    ", [$_GET['code']]);
    
    if ($certificate) {
        // Update verification count
        $db->update('certificates', [
            'verification_count' => $certificate['verification_count'] + 1,
            'last_verified' => date('Y-m-d H:i:s')
        ], 'id = ?', [$certificate['id']]);
    } else {
        $error = 'Certificate not found or has been revoked';
    }
}

$page_title = 'Verify Certificate';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Verify Certificate</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-2xl w-full">
            <div class="text-center mb-8">
                <img src="/assets/images/logo.png" alt="UGF Logo" class="h-16 w-auto mx-auto">
                <h1 class="text-2xl font-bold text-gray-800 mt-4">Certificate Verification</h1>
                <p class="text-gray-600">Verify the authenticity of a certificate</p>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <form method="GET" action="" class="mb-6">
                    <div class="flex gap-2">
                        <input type="text" name="short_description" placeholder="Enter certificate number" 
                               class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                            Verify
                        </button>
                    </div>
                </form>
                
                <?php if ($certificate): ?>
                <div class="border-t pt-6">
                    <div class="text-center mb-4">
                        <i class="fas fa-check-circle text-green-500 text-5xl"></i>
                        <h2 class="text-xl font-bold text-green-600 mt-2">VALID CERTIFICATE</h2>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Certificate Number:</span>
                            <span class="font-mono"><?php echo $certificate['certificate_number']; ?></span>
                        </div>
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Issued To:</span>
                            <span><?php echo escape($certificate['full_name']); ?></span>
                        </div>
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Course:</span>
                            <span><?php echo escape($certificate['course_title']); ?> (<?php echo $certificate['course_code']; ?>)</span>
                        </div>
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Issue Date:</span>
                            <span><?php echo date('F d, Y', strtotime($certificate['issue_date'])); ?></span>
                        </div>
                        <?php if ($certificate['expiry_date']): ?>
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Valid Until:</span>
                            <span><?php echo date('F d, Y', strtotime($certificate['expiry_date'])); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between py-2">
                            <span class="font-medium">Verification Count:</span>
                            <span><?php echo $certificate['verification_count']; ?> times</span>
                        </div>
                    </div>
                </div>
                <?php elseif ($error): ?>
                <div class="text-center py-6">
                    <i class="fas fa-times-circle text-red-500 text-5xl"></i>
                    <h2 class="text-xl font-bold text-red-600 mt-2">INVALID CERTIFICATE</h2>
                    <p class="text-gray-600 mt-2"><?php echo $error; ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>