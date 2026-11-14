<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();

// Get user's certificates
$certificates = $db->fetchAll("
    SELECT c.*, co.title as course_title,
           co.image, e.completed_at
    FROM certificates c
    JOIN courses co ON c.course_id = co.id
    JOIN enrollments e ON c.user_id = e.user_id AND c.course_id = e.course_id
    WHERE c.user_id = ? 
    ORDER BY c.issue_date DESC
", [$_SESSION['user_id']]);

$page_title = 'My Certificates';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">My Certificates</h1>
            <p class="text-gray-600 mt-1">View and download your course certificates</p>
        </div>
        
        <?php if (empty($certificates)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-certificate text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No Certificates Yet</h3>
            <p class="text-gray-500">Complete courses and pass quizzes to earn certificates.</p>
            <a href="my-courses.php" class="inline-block mt-4 bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition">
                Browse Courses
            </a>
        </div>
        <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($certificates as $cert): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-xl transition">
                <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-4 text-white text-center">
                    <i class="fas fa-certificate text-4xl mb-2"></i>
                    <h3 class="font-bold text-lg">Certificate of Completion</h3>
                </div>
                
                <div class="p-6 text-center">
                    <h4 class="text-xl font-semibold text-gray-800 mb-2"><?php echo escape($cert['course_title']); ?></h4>
                    <p class="text-gray-600 text-sm mb-4">Course Code: <?php echo $cert['course_code']; ?></p>
                    
                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Certificate Number</p>
                        <p class="text-xs font-mono bg-gray-100 p-2 rounded"><?php echo $cert['certificate_number']; ?></p>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Issued Date</p>
                        <p class="font-medium"><?php echo date('F d, Y', strtotime($cert['issue_date'])); ?></p>
                    </div>
                    
                    <?php if ($cert['expiry_date']): ?>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Valid Until</p>
                        <p class="font-medium <?php echo strtotime($cert['expiry_date']) < time() ? 'text-red-600' : 'text-green-600'; ?>">
                            <?php echo date('F d, Y', strtotime($cert['expiry_date'])); ?>
                        </p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex space-x-2 mt-4">
                        <a href="certificate-view.php?id=<?php echo $cert['id']; ?>" target="_blank" class="flex-1 bg-pink-600 text-white px-3 py-2 rounded hover:bg-pink-700 transition">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="certificate-download.php?id=<?php echo $cert['id']; ?>" class="flex-1 bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700 transition">
                            <i class="fas fa-download"></i> PDF
                        </a>
                        <button onclick="shareCertificate('<?php echo $cert['certificate_number']; ?>')" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 transition">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function shareCertificate(certNumber) {
    const url = '<?php echo SITE_URL; ?>certificate-verify.php?code=' + certNumber;
    
    if (navigator.share) {
        navigator.share({
            title: 'My Certificate',
            text: 'Check out my course certificate!',
            url: url
        });
    } else {
        // Fallback
        navigator.clipboard.writeText(url);
        Swal.fire({
            icon: 'success',
            title: 'Link Copied!',
            text: 'Certificate verification link copied to clipboard',
            timer: 2000,
            showConfirmButton: false
        });
    }
}
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>