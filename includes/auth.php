<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function login($email, $password, $remember = false) {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE email = ? AND status = 'active'",
            [$email]
        );
        
        // Use password_hash column (the primary hash column in the DB)
        $hash = $user['password_hash'] ?? $user['password'] ?? '';
        
        if ($user && $hash && password_verify($password, $hash)) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_photo'] = $user['avatar'] ?? null;
            $_SESSION['login_time'] = time();
            
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            $this->db->update('users', [
                'last_login' => date('Y-m-d H:i:s'),
                'last_ip' => $_SERVER['REMOTE_ADDR'] ?? ''
            ], 'id = ?', [$user['id']]);
            
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $this->db->update('users', ['remember_token' => $token], 'id = ?', [$user['id']]);
                setcookie('remember_token', $token, time() + 86400 * 30, '/', '', false, true);
            }
            
            $this->logActivity($user['id'], 'login', 'User logged in successfully');
            
            return ['success' => true, 'role' => $user['role']];
        }
        
        return ['success' => false, 'error' => 'Invalid email or password'];
    }
    
    public function register($data) {
        $exists = $this->db->fetch("SELECT id FROM users WHERE email = ?", [$data['email']]);
        if ($exists) {
            return ['success' => false, 'error' => 'Email already registered'];
        }
        
        // Map form fields to actual DB columns
        $insertData = [
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'first_name' => $data['first_name'] ?? '',
            'last_name' => $data['last_name'] ?? '',
            'phone' => $data['phone'] ?? '',
            'role' => $data['role'] ?? 'volunteer',
            'status' => $data['status'] ?? 'active',
            'department' => $data['department'] ?? null,
            'bio' => $data['bio'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $user_id = $this->db->insert('users', $insertData);
        
        if ($user_id) {
            $this->logActivity($user_id, 'register', 'New user registered');
            return ['success' => true, 'user_id' => $user_id];
        }
        
        return ['success' => false, 'error' => 'Registration failed'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logActivity($_SESSION['user_id'], 'logout', 'User logged out');
        }
        
        $_SESSION = [];
        session_destroy();
        
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        return true;
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            // FIXED: Use BASE_URL
            redirect(BASE_URL . 'auth/login.php');
            exit();
        }
    }
    
    public function requireRole($roles) {
        $this->requireLogin();
        if (!hasRole($roles)) {
            $role = $_SESSION['user_role'] ?? 'volunteer';
            switch ($role) {
                case 'super_admin':
                    redirect(BASE_URL . 'admin/dashboard.php');
                    break;
                case 'training_manager':
                    redirect(BASE_URL . 'manager/dashboard.php');
                    break;
                case 'staff':
                    redirect(BASE_URL . 'staff/dashboard.php');
                    break;
                case 'volunteer':
                case 'student':
                default:
                    redirect(BASE_URL . 'volunteer/dashboard.php');
            }
            exit();
        }
    }
    
    private function logActivity($user_id, $action, $description = null) {
        try {
            $data = [
                'user_id' => $user_id,
                'action' => $action,
                'details' => $description,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('activity_log', $data);
        } catch(Exception $e) {
            // Silently fail if activity_log table doesn't exist yet
        }
    }
}

$auth = new Auth();
?>