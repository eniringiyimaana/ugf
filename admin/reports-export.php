<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth->requireRole(['super_admin']);

$db = Database::getInstance();
$type = $_GET['type'] ?? 'csv';
$start_date = $_GET['start'] ?? date('Y-m-01');
$end_date = $_GET['end'] ?? date('Y-m-d');

$users = $db->fetchAll("
    SELECT u.id, u.first_name, u.last_name, u.email, u.role, u.status,
           COUNT(DISTINCT e.course_id) as enrolled_courses,
           COUNT(DISTINCT CASE WHEN e.status = 'completed' THEN e.course_id END) as completed_courses
    FROM users u
    LEFT JOIN enrollments e ON u.id = e.user_id
    WHERE u.created_at BETWEEN ? AND ?
    GROUP BY u.id
    ORDER BY u.created_at DESC
", [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);

$courses = $db->fetchAll("
    SELECT c.id, c.title, c.status,
           COUNT(DISTINCT e.user_id) as enrolled,
           COUNT(DISTINCT CASE WHEN e.status = 'completed' THEN e.user_id END) as completed
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    GROUP BY c.id
    ORDER BY c.title
");

if ($type === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="ugf_report_' . $start_date . '_to_' . $end_date . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['UNITED GIRLS FOUNDATION - eLEARNING REPORT']);
    fputcsv($output, ['Period:', $start_date . ' to ' . $end_date]);
    fputcsv($output, ['Generated:', date('Y-m-d H:i:s')]);
    fputcsv($output, []);
    fputcsv($output, ['=== USERS REPORT ===']);
    fputcsv($output, ['Name', 'Email', 'Role', 'Status', 'Enrolled Courses', 'Completed Courses']);
    foreach ($users as $u) {
        fputcsv($output, [$u['first_name'] . ' ' . $u['last_name'], $u['email'], $u['role'], $u['status'], $u['enrolled_courses'], $u['completed_courses']]);
    }
    fputcsv($output, []);
    fputcsv($output, ['=== COURSES REPORT ===']);
    fputcsv($output, ['Course Title', 'Status', 'Enrolled', 'Completed']);
    foreach ($courses as $c) {
        fputcsv($output, [$c['title'], $c['status'], $c['enrolled'], $c['completed']]);
    }
    fclose($output);
    exit;
} else {
    $page_title = 'Report Export';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UGF Report</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@media print { .no-print { display: none; } body { font-size: 12px; } }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
th { background: #831843; color: white; }
</style>
</head>
<body class="p-8">
<div class="no-print mb-6 flex justify-between">
<h1 class="text-2xl font-bold">UGF eLearning Report</h1>
<button onclick="window.print()" class="px-6 py-2 bg-pink-600 text-white rounded">Print / Save as PDF</button>
</div>
<div class="mb-8">
<h2 class="text-xl font-bold mb-2">UNITED GIRLS FOUNDATION</h2>
<p>Period: <?php echo $start_date; ?> to <?php echo $end_date; ?></p>
<p>Generated: <?php echo date('Y-m-d H:i:s'); ?></p>
</div>
<h3 class="font-bold mb-2">Users Report</h3>
<table class="mb-8">
<thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Enrolled</th><th>Completed</th></tr></thead>
<tbody>
<?php foreach ($users as $u): ?>
<tr><td><?php echo escape($u['first_name'] . ' ' . $u['last_name']); ?></td><td><?php echo escape($u['email']); ?></td><td><?php echo escape($u['role']); ?></td><td><?php echo escape($u['status']); ?></td><td><?php echo $u['enrolled_courses']; ?></td><td><?php echo $u['completed_courses']; ?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
<h3 class="font-bold mb-2">Courses Report</h3>
<table>
<thead><tr><th>Course</th><th>Status</th><th>Enrolled</th><th>Completed</th></tr></thead>
<tbody>
<?php foreach ($courses as $c): ?>
<tr><td><?php echo escape($c['title']); ?></td><td><?php echo escape($c['status']); ?></td><td><?php echo $c['enrolled']; ?></td><td><?php echo $c['completed']; ?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
<?php } ?>