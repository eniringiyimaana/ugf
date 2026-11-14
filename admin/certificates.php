<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();

if (isset($_GET['revoke'])) {
    $cert_id = (int)$_GET['revoke'];
    $db->update('certificates', ['status' => 'revoked'], 'id = ?', [$cert_id]);
    setAlert('Certificate revoked successfully', 'success');
    redirect(BASE_URL . 'admin/certificates.php');
}

$certificates = $db->fetchAll("
    SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, co.title as course_title
    FROM certificates c
    JOIN users u ON c.user_id = u.id
    JOIN courses co ON c.course_id = co.id
    ORDER BY c.issue_date DESC
");

$page_title = 'Certificate Management';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Certificate Management</h1>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Certificate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Issue Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Verifications</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($certificates as $cert): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-mono text-sm"><?php echo $cert['certificate_number']; ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium"><?php echo escape($cert['full_name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo $cert['email']; ?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?php echo escape($cert['course_title']); ?></td>
                        <td class="px-6 py-4"><?php echo date('M d, Y', strtotime($cert['issue_date'])); ?></td>
                        <td class="px-6 py-4"><?php echo getStatusBadge($cert['status'] ?? 'active'); ?></td>
                        <td class="px-6 py-4"><?php echo $cert['verification_count'] ?? 0; ?></td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <!-- FIXED: Use BASE_URL -->
                                <a href="<?php echo BASE_URL; ?>staff/certificate-view.php?id=<?php echo $cert['id']; ?>" target="_blank" class="text-blue-600 hover:text-blue-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo BASE_URL; ?>staff/certificate-download.php?id=<?php echo $cert['id']; ?>" class="text-green-600 hover:text-green-800" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <?php if (($cert['status'] ?? 'active') == 'active'): ?>
                                <a href="?revoke=<?php echo $cert['id']; ?>" onclick="return confirm('Revoke this certificate?')" class="text-red-600 hover:text-red-800" title="Revoke">
                                    <i class="fas fa-ban"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>