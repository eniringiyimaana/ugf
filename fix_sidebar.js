const fs = require('fs');
let c = fs.readFileSync('c:/xampp_lite_8_5/www/ugf/shared/layouts/sidebar.php', 'utf8');

// For students, map to volunteer pages (same learning experience)
// The sidebar uses $user_role in URLs like BASE_URL . $user_role . '/dashboard.php'
// We need to add a mapping variable for student -> volunteer
const oldCode = "<?php $user_role = $_SESSION['user_role'] ?? '';\n$current_page = basename($_SERVER['PHP_SELF']);\n?>";
const newCode = "<?php\n$user_role = $_SESSION['user_role'] ?? '';\n$current_page = basename($_SERVER['PHP_SELF']);\n// Map student role to volunteer pages (same learning experience)\n$nav_role = ($user_role === 'student') ? 'volunteer' : $user_role;\n?>";

if (c.includes(oldCode)) {
    c = c.replace(oldCode, newCode);
    // Replace all $user_role with $nav_role in the else block URLs
    c = c.replace("<?php echo $user_role; ?>/dashboard.php", "<?php echo $nav_role; ?>/dashboard.php");
    c = c.replace("<?php echo $user_role; ?>/my-courses.php", "<?php echo $nav_role; ?>/my-courses.php");
    c = c.replace("<?php echo $user_role; ?>/browse-courses.php", "<?php echo $nav_role; ?>/browse-courses.php");
    c = c.replace("<?php echo $user_role; ?>/certificates.php", "<?php echo $nav_role; ?>/certificates.php");
    c = c.replace("<?php echo $user_role; ?>/progress.php", "<?php echo $nav_role; ?>/progress.php");
    fs.writeFileSync('c:/xampp_lite_8_5/www/ugf/shared/layouts/sidebar.php', c, 'utf8');
    console.log('Fixed sidebar.php - added student role mapping');
} else {
    console.log('Pattern not found');
    console.log(c.substring(0, 200));
}