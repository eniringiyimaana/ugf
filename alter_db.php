<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
$db = Database::getInstance();

/**
 * Check if a column exists in a table
 */
function columnExists($db, $table, $column) {
    $result = $db->fetch("SELECT COUNT(*) as count FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [DB_NAME, $table, $column]);
    return ($result['count'] ?? 0) > 0;
}

/**
 * Add a column if it doesn't exist
 */
function addColumnIfNotExists($db, $table, $column, $definition) {
    if (!columnExists($db, $table, $column)) {
        $sql = "ALTER TABLE `$table` ADD COLUMN `$column` $definition";
        $db->query($sql, []);
        echo "Added column `$column` to `$table`<br>";
    }
}

try {
    // Fix 1: Add 'student' role to users table (was missing, causing 'Data truncated for column role')
    $db->query("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin','staff','training_manager','volunteer','student') NOT NULL DEFAULT 'volunteer'", []);

    // Fix 2: Add 'code' column to courses table (was missing, causing 500 on manager/reports.php and courses-create/edit)
    addColumnIfNotExists($db, 'courses', 'code', "VARCHAR(20) NULL AFTER title");

    // Fix 3: Add 'last_accessed' column to enrollments table (was referenced but missing)
    addColumnIfNotExists($db, 'enrollments', 'last_accessed', "DATETIME NULL AFTER enrolled_at");

    // Fix 4: Add 'quiz_passed' column to enrollments table (was referenced but missing)
    addColumnIfNotExists($db, 'enrollments', 'quiz_passed', "TINYINT(1) DEFAULT 0 AFTER progress_percent");

    // Fix 5: Add 'result' column to submissions table
    addColumnIfNotExists($db, 'submissions', 'result', "VARCHAR(10) DEFAULT NULL AFTER is_passed");

    // Fix 5b: Add 'percentage' column to submissions table
    addColumnIfNotExists($db, 'submissions', 'percentage', "INT DEFAULT NULL AFTER score");

    // Fix 5c: Add 'time_taken' column to submissions table
    addColumnIfNotExists($db, 'submissions', 'time_taken', "INT DEFAULT NULL AFTER attempt_number");

    // Fix 6: Add 'status' column to certificates table
    addColumnIfNotExists($db, 'certificates', 'status', "ENUM('active','inactive','revoked') DEFAULT 'active' AFTER issue_date");

    // Fix 7: Add 'learning_objectives' column to courses table
    addColumnIfNotExists($db, 'courses', 'learning_objectives', "TEXT NULL AFTER description");

    // Fix 8: Add 'retake_allowed' column to courses table
    addColumnIfNotExists($db, 'courses', 'retake_allowed', "TINYINT(1) DEFAULT 1 AFTER is_featured");

    // Fix 9: Add material management columns to modules table
    addColumnIfNotExists($db, 'modules', 'file_name', "VARCHAR(255) NULL AFTER title");
    addColumnIfNotExists($db, 'modules', 'file_type', "VARCHAR(20) NULL AFTER file_name");
    addColumnIfNotExists($db, 'modules', 'file_path', "VARCHAR(500) NULL AFTER file_type");
    addColumnIfNotExists($db, 'modules', 'file_size', "BIGINT DEFAULT 0 AFTER file_path");
    addColumnIfNotExists($db, 'modules', 'is_required', "TINYINT(1) DEFAULT 0 AFTER is_published");
    addColumnIfNotExists($db, 'modules', 'is_free_preview', "TINYINT(1) DEFAULT 0 AFTER is_required");

    // Fix 10: Set proper session sql_mode to avoid ONLY_FULL_GROUP_BY issues
    try {
        $db->query("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'", []);
    } catch (Exception $e) {
        // Some MySQL/MariaDB versions have different sql_mode options
        try {
            $db->query("SET SESSION sql_mode = ''", []);
        } catch (Exception $e2) {
            // Ignore - GROUP BY queries already fixed in code
        }
    }

    echo "All database fixes applied successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>