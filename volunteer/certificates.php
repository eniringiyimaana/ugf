<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['volunteer', 'student']);
$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

// Get user's certificates with course details
$certificates = $db->fetchAll("
    SELECT c.*, co.title as course_title, co.image
    FROM certificates c
    JOIN courses co ON c.course_id = co.id
    WHERE c.user_id = ? 
    ORDER BY c.issue_date DESC
", [$user_id]);

$page_title = 'My Certificates';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <div class="p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">My Certificates</h1>
                <p class="text-gray-600 mt-1">View and download your earned certificates</p>
            </div>
            
            <?php if (empty($certificates)): ?>
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-certificate text-4xl text-gray-300"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No Certificates Yet</h3>
                <p class="text-gray-500 mb-6">Complete courses and pass quizzes to earn certificates.</p>
                <a href="<?php echo BASE_URL; ?>volunteer/my-courses.php" class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition">
                    <i class="fas fa-book-open mr-2"></i> Browse Courses
                </a>
            </div>
            
            <?php else: ?>
            <!-- Certificates Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($certificates as $cert): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-xl transition">
                    <!-- Certificate Header -->
                    <div class="bg-gradient-to-r from-yellow-400 via-pink-500 to-purple-600 p-6 text-white text-center relative">
                        <i class="fas fa-award text-5xl mb-3 opacity-90"></i>
                        <h3 class="font-bold text-lg">Certificate of Completion</h3>
                        <p class="text-sm opacity-90 mt-1">United Girls Foundation</p>
                    </div>
                    
                    <!-- Certificate Body -->
                    <div class="p-6">
                        <h4 class="text-xl font-semibold text-gray-800 mb-1 text-center"><?php echo escape($cert['course_title']); ?></h4>
                        <p class="text-center text-gray-500 text-sm mb-4">Course Code: <?php echo escape($cert['course_code']); ?></p>
                        
                        <!-- Certificate Number -->
                        <div class="bg-gray-50 rounded-lg p-3 mb-4 text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Certificate Number</p>
                            <p class="text-xs font-mono text-gray-700 break-all"><?php echo escape($cert['certificate_number']); ?></p>
                        </div>
                        
                        <!-- Dates -->
                        <div class="grid grid-cols-2 gap-4 mb-4 text-center">
                            <div>
                                <p class="text-xs text-gray-500 uppercase">Issued</p>
                                <p class="text-sm font-medium text-gray-800"><?php echo date('M d, Y', strtotime($cert['issue_date'])); ?></p>
                            </div>
                            <?php if ($cert['expiry_date']): ?>
                            <div>
                                <p class="text-xs text-gray-500 uppercase">Expires</p>
                                <p class="text-sm font-medium <?php echo strtotime($cert['expiry_date']) < time() ? 'text-red-600' : 'text-green-600'; ?>">
                                    <?php echo date('M d, Y', strtotime($cert['expiry_date'])); ?>
                                </p>
                            </div>
                            <?php else: ?>
                            <div>
                                <p class="text-xs text-gray-500 uppercase">Status</p>
                                <p class="text-sm font-medium text-green-600">Valid</p>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Verification Count -->
                        <p class="text-xs text-gray-400 text-center mb-4">
                            <i class="fas fa-check-double mr-1"></i> Verified <?php echo $cert['verification_count']; ?> time(s)
                        </p>
                        
                        <!-- Actions -->
                        <div class="flex space-x-2">
                                     <a href="<?php echo BASE_URL; ?>staff/certificate-download.php?id=<?php echo $cert['id']; ?>" 
                               class="flex-1 bg-green-600 text-white px-3 py-2 rounded-lg hover:bg-green-700 transition text-center text-sm">
                                <i class="fas fa-download mr-1"></i> Download
                            </a>
                            <button onclick="shareCertificate('<?php echo escape($cert['certificate_number']); ?>')" 
                                    class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                                <i class="fas fa-share-alt mr-1"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function shareCertificate(certNumber) {
    const url = '<?php echo SITE_URL; ?>certificate-verify.php?code=' + encodeURIComponent(certNumber);
    
    if (navigator.share) {
        navigator.share({
            title: 'My UGF Certificate',
            text: 'Check out my certificate from United Girls Foundation!',
            url: url
        });
    } else {
        navigator.clipboard.writeText(url).then(() => {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Link Copied!',
                    text: 'Certificate verification link copied to clipboard',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert('Certificate link copied to clipboard!');
            }
        });
    }
}
</script>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>