<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php'; // FIXED: was missing

$auth->requireRole(['super_admin']);

$db = Database::getInstance();

if (isset($_GET['download'])) {
    $tables = [];
    $result = $db->query("SHOW TABLES");
    while ($row = $result->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }
    
    $backup = "-- NGO eLearning Database Backup\n";
    $backup .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $backup .= "-- Host: " . DB_HOST . "\n";
    $backup .= "-- Database: " . DB_NAME . "\n\n";
    
    foreach ($tables as $table) {
        $backup .= "-- Table: $table\n";
        $backup .= "DROP TABLE IF EXISTS `$table`;\n";
        
        $create = $db->fetch("SHOW CREATE TABLE $table");
        $backup .= $create['Create Table'] . ";\n\n";
        
        $rows = $db->fetchAll("SELECT * FROM $table");
        foreach ($rows as $row) {
            $values = array_map(function($value) use ($db) {
                return $value === null ? 'NULL' : $db->getConnection()->quote($value);
            }, array_values($row));
            $backup .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
        }
        $backup .= "\n";
    }
    
    $filename = 'backup_' . DB_NAME . '_' . date('Y-m-d_H-i-s') . '.sql';
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $backup;
    exit;
}

// FIXED: Use dirname instead of undefined ROOT_PATH
$backup_dir = dirname(__DIR__) . '/assets/uploads/backups/';
if (!file_exists($backup_dir)) {
    @mkdir($backup_dir, 0777, true);
}
$backup_files = glob($backup_dir . '*.sql');
$backup_files = array_reverse($backup_files);

$page_title = 'Database Backup';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<!-- FIXED: Added flex flex-col -->
<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Database Backup</h1>
            
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Create New Backup</h2>
                <p class="text-gray-600 mb-4">Download a complete backup of your database including all tables.</p>
                <a href="?download=1" class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                    <i class="fas fa-download mr-2"></i> Download Backup Now
                </a>
            </div>
            
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b">
                    <h2 class="text-xl font-semibold">Previous Backups</h2>
                </div>
                <div class="divide-y">
                    <?php if (empty($backup_files)): ?>
                    <div class="p-6 text-center text-gray-500">No backup files found</div>
                    <?php else: ?>
                    <?php foreach ($backup_files as $file): ?>
                    <div class="p-4 flex justify-between items-center hover:bg-gray-50">
                        <div>
                            <i class="fas fa-database text-gray-400 mr-2"></i>
                            <span class="font-mono text-sm"><?php echo basename($file); ?></span>
                            <p class="text-xs text-gray-500 mt-1"><?php echo round(filesize($file) / 1024, 2); ?> KB</p>
                        </div>
                        <div class="flex space-x-2">
                            <!-- FIXED: Use BASE_URL for download link -->
                            <a href="<?php echo BASE_URL; ?>assets/uploads/backups/<?php echo basename($file); ?>" download class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-download"></i>
                            </a>
                            <button onclick="deleteBackup('<?php echo basename($file); ?>')" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <strong>Warning:</strong> Restoring a backup will overwrite current data. 
                            This action cannot be undone.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>

<script>
function deleteBackup(filename) {
    if (confirm('Delete this backup file?')) {
        window.location.href = `?delete=${filename}`;
    }
}
</script>