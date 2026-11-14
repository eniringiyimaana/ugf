<?php
class Database {
    private static $instance = null;
    private $pdo;
    private $stmt;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function query($sql, $params = []) {
        $this->stmt = $this->pdo->prepare($sql);
        $this->stmt->execute($params);
        return $this->stmt;
    }

    /**
     * Fetch a single row. Returns an empty array (not false) if no row is found,
     * so $result['column'] ?? 'default' works safely everywhere.
     */
    public function fetch($sql, $params = []) {
        $this->query($sql, $params);
        $result = $this->stmt->fetch();
        return $result ?: [];
    }

    public function fetchAll($sql, $params = []) {
        $this->query($sql, $params);
        return $this->stmt->fetchAll();
    }

    public function count($table, $where = '', $params = []) {
        $sql = "SELECT COUNT(*) as count FROM `$table`";
        if ($where) {
            $sql .= " WHERE $where";
        }
        $result = $this->fetch($sql, $params);  // ✅ Pass $params
        return $result['count'] ?? 0;
    }

    public function insert($table, $data) {
        $columns = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO `$table` (`$columns`) VALUES ($placeholders)";
        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update($table, $data, $where, $params = []) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "`$key` = ?";
        }
        $sql = "UPDATE `$table` SET " . implode(', ', $set) . " WHERE $where";
        $this->query($sql, array_merge(array_values($data), $params));
        return $this->stmt->rowCount();
    }

    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM `$table` WHERE $where";
        $this->query($sql, $params);
        return $this->stmt->rowCount();
    }
}
?>