const fs = require('fs');
let c = fs.readFileSync('c:/xampp_lite_8_5/www/ugf/includes/functions.php', 'utf8');

// Add student role badge
const oldBadge = "'volunteer' => '<span class=\"px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800\">Volunteer</span>'";
const newBadge = "'volunteer' => '<span class=\"px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800\">Volunteer</span>',\n        'student' => '<span class=\"px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800\">Student</span>'";

if (c.includes(oldBadge)) {
    c = c.replace(oldBadge, newBadge);
    fs.writeFileSync('c:/xampp_lite_8_5/www/ugf/includes/functions.php', c, 'utf8');
    console.log('Fixed functions.php - added student badge');
} else {
    console.log('Badge not found - checking current state');
    const idx = c.indexOf('volunteer');
    if (idx !== -1) {
        console.log(c.substring(idx - 20, idx + 120));
    }
}