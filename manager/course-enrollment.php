<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();
$user_id = $_SESSION['user_id'];
$is_admin = hasRole('super_admin');

// Get all published courses
$courses = $db->fetchAll("
    SELECT c.*, cat.name as category_name
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.id
    WHERE c.status = 'published'
    ORDER BY c.title
");

// Get learners (staff and volunteers)
$learners = $db->fetchAll("
    SELECT id, first_name, last_name, email, role
    FROM users
    WHERE role IN ('staff', 'volunteer', 'student')
    ORDER BY first_name, last_name
");

// Handle bulk enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'enroll_users') {
        $course_id = (int)$_POST['course_id'];
        $user_ids = $_POST['user_ids'] ?? [];
        
        if (empty($user_ids)) {
            setAlert('Please select at least one user.', 'error');
        } else {
            $enrolled_count = 0;
            $already_enrolled = 0;
            
            foreach ($user_ids as $user_id_to_enroll) {
                $user_id_to_enroll = (int)$user_id_to_enroll;
                
                // Check if already enrolled
                $exists = $db->fetch("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?", [$user_id_to_enroll, $course_id]);
                
                if (!$exists) {
                    $db->insert('enrollments', [
                        'user_id' => $user_id_to_enroll,
                        'course_id' => $course_id,
                        'progress_percent' => 0,
                        'enrolled_at' => date('Y-m-d H:i:s')
                    ]);
                    
                    // Add notification
                    $course_title = $db->fetch("SELECT title FROM courses WHERE id = ?", [$course_id])['title'];
                    addNotification($user_id_to_enroll, 'Course Assigned', 'You have been enrolled in course: ' . $course_title, 'info');
                    
                    $enrolled_count++;
                } else {
                    $already_enrolled++;
                }
            }
            
            if ($enrolled_count > 0) {
                setAlert("Successfully enrolled $enrolled_count user(s) in the course." . ($already_enrolled > 0 ? " ($already_enrolled already enrolled)" : ''), 'success');
            } else {
                setAlert('All selected users are already enrolled in this course.', 'info');
            }
        }
        redirect(BASE_URL . 'manager/course-enrollment.php');
    }
    
    elseif ($action === 'enroll_courses') {
        $user_id_to_enroll = (int)$_POST['user_id'];
        $course_ids = $_POST['course_ids'] ?? [];
        
        if (empty($course_ids)) {
            setAlert('Please select at least one course.', 'error');
        } else {
            $enrolled_count = 0;
            $already_enrolled = 0;
            
            foreach ($course_ids as $course_id) {
                $course_id = (int)$course_id;
                
                // Check if already enrolled
                $exists = $db->fetch("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?", [$user_id_to_enroll, $course_id]);
                
                if (!$exists) {
                    $db->insert('enrollments', [
                        'user_id' => $user_id_to_enroll,
                        'course_id' => $course_id,
                        'progress_percent' => 0,
                        'enrolled_at' => date('Y-m-d H:i:s')
                    ]);
                    
                    // Add notification
                    $course_title = $db->fetch("SELECT title FROM courses WHERE id = ?", [$course_id])['title'];
                    addNotification($user_id_to_enroll, 'Course Assigned', 'You have been enrolled in course: ' . $course_title, 'info');
                    
                    $enrolled_count++;
                } else {
                    $already_enrolled++;
                }
            }
            
            if ($enrolled_count > 0) {
                setAlert("Successfully enrolled user in $enrolled_count course(s)." . ($already_enrolled > 0 ? " ($already_enrolled already enrolled)" : ''), 'success');
            } else {
                setAlert('User is already enrolled in all selected courses.', 'info');
            }
        }
        redirect(BASE_URL . 'manager/course-enrollment.php');
    }
    
    elseif ($action === 'unenroll') {
        $user_id_to_unenroll = (int)$_POST['user_id'];
        $course_id = (int)$_POST['course_id'];
        
        // Verify permission
        if (!$is_admin) {
            $course = $db->fetch("SELECT instructor_id FROM courses WHERE id = ?", [$course_id]);
            if ($course['instructor_id'] != $user_id) {
                setAlert('You do not have permission to unenroll from this course.', 'error');
                redirect(BASE_URL . 'manager/course-enrollment.php');
            }
        }
        
        $db->delete('enrollments', 'user_id = ? AND course_id = ?', [$user_id_to_unenroll, $course_id]);
        
        // Add notification
        $course_title = $db->fetch("SELECT title FROM courses WHERE id = ?", [$course_id])['title'];
        addNotification($user_id_to_unenroll, 'Course Unenrolled', 'You have been unenrolled from course: ' . $course_title, 'warning');
        
        setAlert('User unenrolled from course successfully.', 'success');
        redirect(BASE_URL . 'manager/course-enrollment.php');
    }
}

$page_title = 'Manage Enrollments';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Manage Enrollments</h1>
                <p class="text-gray-600 mt-1">Assign courses to staff and volunteers</p>
            </div>
            
            <!-- Two Column Layout -->
            <div class="grid lg:grid-cols-2 gap-6">
                
                <!-- Enroll Users to Course -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">
                        <i class="fas fa-users text-blue-600 mr-2"></i>Enroll Multiple Users
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">Select a course and assign it to multiple staff/volunteers</p>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="enroll_users">
                        
                        <!-- Course Selection -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Course *</label>
                            <select name="course_id" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                                <option value="">-- Choose a course --</option>
                                <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['id']; ?>">
                                    <?php echo escape($course['title']); ?> (<?php echo $course['short_description'] ?? ''; ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- User Selection -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Users *</label>
                            <div class="border rounded-lg max-h-60 overflow-y-auto">
                                <?php foreach ($learners as $learner): ?>
                                <label class="flex items-center p-3 hover:bg-gray-50 border-b last:border-b-0 cursor-pointer">
                                    <input type="checkbox" name="user_ids[]" value="<?php echo $learner['id']; ?>" class="mr-3">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-800"><?php echo escape($learner['full_name']); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo $learner['email']; ?></p>
                                    </div>
                                    <span class="text-xs bg-<?php echo $learner['role'] == 'staff' ? 'blue' : 'green'; ?>-100 text-<?php echo $learner['role'] == 'staff' ? 'blue' : 'green'; ?>-700 px-2 py-1 rounded">
                                        <?php echo ucfirst($learner['role']); ?>
                                    </span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                            <i class="fas fa-plus-circle mr-1"></i> Enroll Selected Users
                        </button>
                    </form>
                </div>
                
                <!-- Enroll User to Multiple Courses -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">
                        <i class="fas fa-book text-green-600 mr-2"></i>Enroll User to Courses
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">Select a user and assign multiple courses to them</p>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="enroll_courses">
                        
                        <!-- User Selection -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select User *</label>
                            <select name="user_id" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-green-500">
                                <option value="">-- Choose a user --</option>
                                <?php foreach ($learners as $learner): ?>
                                <option value="<?php echo $learner['id']; ?>">
                                    <?php echo escape($learner['full_name']); ?> (<?php echo ucfirst($learner['role']); ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Course Selection -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Courses *</label>
                            <div class="border rounded-lg max-h-60 overflow-y-auto">
                                <?php foreach ($courses as $course): ?>
                                <label class="flex items-center p-3 hover:bg-gray-50 border-b last:border-b-0 cursor-pointer">
                                    <input type="checkbox" name="course_ids[]" value="<?php echo $course['id']; ?>" class="mr-3">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-800"><?php echo escape($course['title']); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo $course['short_description'] ?? ''; ?></p>
                                    </div>
                                    <?php if ($course['is_featured']): ?>
                                    <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">Mandatory</span>
                                    <?php endif; ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition font-medium">
                            <i class="fas fa-plus-circle mr-1"></i> Enroll User in Courses
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Current Enrollments View -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">
                    <i class="fas fa-list text-gray-600 mr-2"></i>Current Enrollments
                </h2>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">User</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Role</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Course</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Progress</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Enrolled Since</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php
                            $enrollments = $db->fetchAll("
                                SELECT e.id, e.progress_percent, e.enrolled_at,
                                       u.id as user_id, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, u.role,
                                       c.id as course_id, c.title
                                FROM enrollments e
                                JOIN users u ON e.user_id = u.id
                                JOIN courses c ON e.course_id = c.id
                                WHERE u.role IN ('staff', 'volunteer', 'student')
                                ORDER BY CONCAT(u.first_name, ' ', u.last_name), c.title
                                LIMIT 50
                            ");
                            
                            if (empty($enrollments)):
                            ?>
                            <tr>
                                <td colspan="6" class="px-4 py-4 text-center text-gray-500">No enrollments found</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($enrollments as $enroll): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div>
                                            <p class="font-medium text-gray-800"><?php echo escape($enroll['full_name']); ?></p>
                                            <p class="text-xs text-gray-500"><?php echo $enroll['email']; ?></p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs bg-<?php echo $enroll['role'] == 'staff' ? 'blue' : 'green'; ?>-100 text-<?php echo $enroll['role'] == 'staff' ? 'blue' : 'green'; ?>-700 px-2 py-1 rounded">
                                            <?php echo ucfirst($enroll['role']); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-gray-800"><?php echo escape($enroll['title']); ?></p>
                                        
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-medium"><?php echo $enroll['progress_percent']; ?>%</span>
                                            <div class="w-16 bg-gray-200 rounded-full h-2">
                                                <div class="bg-blue-500 h-2 rounded-full" style="width: <?php echo $enroll['progress_percent']; ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-500">
                                        <?php echo date('M d, Y', strtotime($enroll['enrolled_at'])); ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="action" value="unenroll">
                                            <input type="hidden" name="user_id" value="<?php echo $enroll['user_id']; ?>">
                                            <input type="hidden" name="course_id" value="<?php echo $enroll['course_id']; ?>">
                                            <button type="submit" onclick="return confirm('Remove this enrollment?')" class="text-red-600 hover:text-red-800 text-xs font-medium">
                                                <i class="fas fa-trash-alt mr-1"></i> Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
