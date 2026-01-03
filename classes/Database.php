<?php
/**
 * Database Class - OOP-based MySQL database operations
 * Uses PDO for secure database connections and prepared statements
 * 
 * Usage:
 *   $db = new Database();
 *   $products = $db->fetchAll('SELECT * FROM products');
 *   $user = $db->fetchOne('SELECT * FROM users WHERE email = ?', [$email]);
 *   $db->query('INSERT INTO cart (user_id, product_id) VALUES (?, ?)', [$userId, $productId]);
 */

class Database {
    private $host = 'localhost';
    private $dbname = 'octagon_db';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    private $pdo;
    private $error;
    
    /**
     * Constructor - Establishes database connection
     */
    public function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        try {
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            throw new Exception("Database connection failed: " . $this->error);
        }
    }
    
    /**
     * Execute a query with optional parameters
     * 
     * @param string $sql The SQL query
     * @param array $params Optional parameters for prepared statement
     * @return PDOStatement
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new Exception("Query failed: " . $e->getMessage());
        }
    }
    
    /**
     * Fetch all rows from a query
     * 
     * @param string $sql The SQL query
     * @param array $params Optional parameters
     * @return array
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Fetch a single row from a query
     * 
     * @param string $sql The SQL query
     * @param array $params Optional parameters
     * @return array|null
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    /**
     * Fetch a single column value from a query
     * 
     * @param string $sql The SQL query
     * @param array $params Optional parameters
     * @return mixed
     */
    public function fetchColumn($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchColumn();
    }
    
    /**
     * Get the last inserted ID
     * 
     * @return string
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Get the number of affected rows from the last statement
     * 
     * @param PDOStatement $stmt
     * @return int
     */
    public function rowCount($stmt) {
        return $stmt->rowCount();
    }
    
    /**
     * Begin a transaction
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    /**
     * Commit a transaction
     */
    public function commit() {
        return $this->pdo->commit();
    }
    
    /**
     * Rollback a transaction
     */
    public function rollback() {
        return $this->pdo->rollBack();
    }
    
    /**
     * Check if connection is active
     * 
     * @return bool
     */
    public function isConnected() {
        return $this->pdo !== null;
    }
    
    /**
     * Get the last error message
     * 
     * @return string
     */
    public function getError() {
        return $this->error;
    }
    
    /**
     * Close the database connection
     */
    public function close() {
        $this->pdo = null;
    }
    
    /**
     * Escape HTML special characters for XSS prevention
     * 
     * @param string $string
     * @return string
     */
    public static function sanitize($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}
?>
