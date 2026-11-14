<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin', 'training_manager']);

$db = Database::getInstance();

if (isset($_GET['delete'])) {
    $course_id = (int)$_GET['delete'];
    $db->delete('courses', 'id = ?', [$course_id]);
    setAlert('Course deleted successfully', 'success');
    redirect(BASE_URL . 'admin/courses.php');
}

$courses = $db->fetchAll("
    SELECT c.*, 
           COUNT(DISTINCT e.user_id) as enrolled_count,
           SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed_count,
           cat.name as category_name
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    LEFT JOIN categories cat ON c.category_id = cat.id
    GROUP BY c.id
    ORDER BY c.created_at DESC
");

$page_title = 'Course Management';
?>
<?php require_once __DIR__ . '/../shared/layouts/header.php'; ?>
<?php require_once __DIR__ . '/../shared/layouts/sidebar.php'; ?>

<div class="lg:ml-72 min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../shared/layouts/navbar.php'; ?>
    
    <main class="p-6 flex-1">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Course Management</h1>
                <p class="text-gray-600 mt-1">Manage all training courses</p>
            </div>
            <a href="courses-create.php" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition flex items-center">
                <i class="fas fa-plus mr-2"></i> Create New Course
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <div class="grid md:grid-cols-4 gap-4">
                <input type="text" id="searchCourse" placeholder="Search courses..." class="px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                <select id="filterStatus" class="px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    <option value="">All Status</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                    <option value="archived">Archived</option>
                </select>
                <select id="filterMandatory" class="px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    <option value="">All Courses</option>
                    <option value="1">Mandatory Only</option>
                    <option value="0">Optional Only</option>
                </select>
                <button onclick="filterCourses()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-search mr-2"></i> Filter
                </button>
            </div>
        </div>
        
        <div class="grid lg:grid-cols-2 xl:grid-cols-3 gap-6" id="coursesGrid">
            <?php foreach ($courses as $course): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition course-card" 
                 data-status="<?php echo $course['status']; ?>"
                 data-mandatory="<?php echo $course['is_featured']; ?>"
                 data-title="<?php echo strtolower($course['title']); ?>">
                <?php if ($course['image']): ?>
                <!-- FIXED: ASSETS_URL for web display, not ASSETS_PATH -->
                <img src="<?php echo ASSETS_URL; ?>/uploads/courses/<?php echo $course['image']; ?>" alt="<?php echo $course['title']; ?>" class="w-full h-48 object-cover">
                <?php else: ?>
                <div class="w-full h-48 bg-gradient-to-r from-pink-400 to-purple-500 flex items-center justify-center">
                    <i class="fas fa-book-open text-white text-5xl"></i>
                </div>
                <?php endif; ?>
                
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo escape($course['title']); ?></h3>
                        <?php if ($course['is_featured']): ?>
                        <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">
                            <i class="fas fa-exclamation-circle mr-1"></i> Mandatory
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <p class="text-gray-600 text-sm mb-3"><?php echo escape($course['short_description'] ?? ''); ?></p>
                    <p class="text-gray-600 mb-4 line-clamp-2"><?php echo substr(escape($course['description']), 0, 100); ?>...</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-clock mr-1"></i> <?php echo $course['duration_hours']; ?> hours
                        </div>
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i> <?php echo $course['enrolled_count']; ?> enrolled
                        </div>
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-check-circle mr-1"></i> <?php echo $course['completed_count']; ?> completed
                        </div>
                    </div>
                    
                    <div class="progress-bar bg-gray-200 rounded-full h-2 mb-4">
                        <?php 
                        $completion_rate = $course['enrolled_count'] > 0 
                            ? round(($course['completed_count'] / $course['enrolled_count']) * 100) 
                            : 0;
                        ?>
                        <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo $completion_rate; ?>%"></div>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="courses-edit.php?id=<?php echo $course['id']; ?>" class="flex-1 text-center bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <!-- FIXED: Use BASE_URL -->
                        <a href="<?php echo BASE_URL; ?>staff/course-view.php?id=<?php echo $course['id']; ?>" class="flex-1 text-center bg-green-500 text-white px-3 py-2 rounded hover:bg-green-600 transition">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <button onclick="confirmDelete(<?php echo $course['id']; ?>)" class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 transition">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
    
    <?php require_once __DIR__ . '/../shared/layouts/footer.php'; ?>
</div>

<script>
function filterCourses() {
    const search = document.getElementById('searchCourse').value.toLowerCase();
    const status = document.getElementById('filterStatus').value;
    const mandatory = document.getElementById('filterMandatory').value;
    
    document.querySelectorAll('.course-card').forEach(card => {
        let show = true;
        
        if (search && !card.dataset.title.includes(search)) show = false;
        if (status && card.dataset.status !== status) show = false;
        if (mandatory !== '' && card.dataset.mandatory !== mandatory) show = false;
        
        card.style.display = show ? 'block' : 'none';
    });
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `?delete=${id}`;
        }
    });
}
</script>