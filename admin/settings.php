<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();
$error = '';
$success = '';

$settings = [];
$result = $db->fetchAll("SELECT * FROM settings");
foreach ($result as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $setting_key = str_replace('setting_', '', $key);
            $exists = $db->fetch("SELECT id FROM settings WHERE setting_key = ?", [$setting_key]);
            
            if ($exists) {
                $db->update('settings', ['setting_value' => sanitizeInput($value)], 'setting_key = ?', [$setting_key]);
            } else {
                $db->insert('settings', [
                    'setting_key' => $setting_key,
                    'setting_value' => sanitizeInput($value),
                ]);
            }
        }
    }
    
    if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['site_logo'], ASSETS_PATH . 'images/', ['jpg', 'jpeg', 'png', 'webp'], 2097152);
        if (isset($upload['success'])) {
            $settings['site_logo'] = $upload['filename'];
        }
    }
    
    setAlert('Settings saved successfully', 'success');
    redirect(BASE_URL . 'admin/settings.php');
}

$page_title = 'System Settings';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">System Settings</h1>
            
            <form method="POST" action="" enctype="multipart/form-data" class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4 pb-2 border-b">General Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Site Name</label>
                            <input type="text" name="setting_site_name" value="<?php echo $settings['site_name'] ?? SITE_NAME; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Site Logo</label>
                            <?php if (!empty($settings['site_logo'])): ?>
                            <div class="mb-2">
                                <!-- FIXED: ASSETS_URL for web display -->
                                <img src="<?php echo ASSETS_URL; ?>/images/<?php echo $settings['site_logo']; ?>" class="h-16 w-auto">
                            </div>
                            <?php endif; ?>
                            <input type="file" name="site_logo" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Default Language</label>
                            <select name="setting_default_language" class="w-full px-4 py-2 border rounded-lg">
                                <option value="en" <?php echo ($settings['default_language'] ?? 'en') == 'en' ? 'selected' : ''; ?>>English</option>
                                <option value="fr" <?php echo ($settings['default_language'] ?? 'en') == 'fr' ? 'selected' : ''; ?>>French</option>
                                <option value="es" <?php echo ($settings['default_language'] ?? 'en') == 'es' ? 'selected' : ''; ?>>Spanish</option>
                                <option value="ar" <?php echo ($settings['default_language'] ?? 'en') == 'ar' ? 'selected' : ''; ?>>Arabic</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4 pb-2 border-b">Email Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">SMTP Host</label>
                            <input type="text" name="setting_smtp_host" value="<?php echo $settings['smtp_host'] ?? ''; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">SMTP Port</label>
                            <input type="text" name="setting_smtp_port" value="<?php echo $settings['smtp_port'] ?? '587'; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">SMTP User</label>
                            <input type="text" name="setting_smtp_user" value="<?php echo $settings['smtp_user'] ?? ''; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">SMTP Password</label>
                            <input type="password" name="setting_smtp_pass" value="<?php echo $settings['smtp_pass'] ?? ''; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">From Email</label>
                            <input type="email" name="setting_mail_from" value="<?php echo $settings['mail_from'] ?? 'noreply@unitedgirlsfoundation.org'; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4 pb-2 border-b">Training Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Certificate Expiry (days)</label>
                            <input type="number" name="setting_certificate_expiry_days" value="<?php echo $settings['certificate_expiry_days'] ?? '365'; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Max Quiz Retakes</label>
                            <input type="number" name="setting_max_quiz_retakes" value="<?php echo $settings['max_quiz_retakes'] ?? '3'; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Mandatory Training Reminder (days before)</label>
                            <input type="number" name="setting_mandatory_training_reminder_days" value="<?php echo $settings['mandatory_training_reminder_days'] ?? '7'; ?>" class="w-full px-4 py-2 border rounded-lg">
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>