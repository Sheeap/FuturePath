<?php
/**
 * ============================================================
 * FuturePath - Database Configuration
 * Bulacan Polytechnic College
 * AI-Powered Academic and Career Decision Support System
 * 
 * Database: futurepath_db
 * Tables: 40
 * Version: 1.0.0
 * ============================================================
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'futurepath_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('DB_PORT', 3306);

/**
 * Database Class - Singleton Pattern
 * Ensures only ONE database connection exists throughout the system
 */
class Database {
    private static $instance = null;
    private $conn;
    
    /**
     * Private constructor - prevents direct instantiation
     * Establishes PDO connection to MySQL
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST 
                 . ";port=" . DB_PORT
                 . ";dbname=" . DB_NAME 
                 . ";charset=" . DB_CHARSET;
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
            ];
            
            $this->conn = new PDO($dsn, DB_USER, DB_PASS, $options);
            
            // Set MySQL session variables
            $this->conn->exec("SET time_zone = '+08:00'");
            
        } catch (PDOException $e) {
            $this->showError($e->getMessage());
        }
    }
    
    /**
     * Show connection error with troubleshooting steps
     */
    private function showError($error) {
        die("
        <!DOCTYPE html>
        <html>
        <head>
            <title>Database Connection Error | FuturePath</title>
            <style>
                body { 
                    font-family: 'Segoe UI', Arial, sans-serif; 
                    background: #f5f5f5; 
                    padding: 40px; 
                    margin: 0;
                }
                .error-box { 
                    max-width: 700px; 
                    margin: 30px auto; 
                    background: white; 
                    border-left: 5px solid #c00; 
                    border-radius: 8px; 
                    box-shadow: 0 2px 15px rgba(0,0,0,0.1); 
                    padding: 30px; 
                }
                h1 { color: #c00; margin-top: 0; font-size: 24px; }
                h3 { color: #2E7D32; font-size: 18px; }
                code { 
                    background: #f0f0f0; 
                    padding: 3px 8px; 
                    border-radius: 4px; 
                    font-family: Consolas, monospace; 
                    color: #2E7D32;
                }
                ol { line-height: 1.9; color: #555; padding-left: 20px; }
                li { margin-bottom: 8px; }
                .error-msg { 
                    background: #fee; 
                    padding: 15px; 
                    border-radius: 5px; 
                    margin: 15px 0;
                    color: #721c24;
                    border: 1px solid #fcc;
                }
                .btn {
                    display: inline-block;
                    background: #2E7D32;
                    color: white;
                    padding: 12px 24px;
                    text-decoration: none;
                    border-radius: 5px;
                    margin-top: 20px;
                    font-weight: 600;
                }
                .btn:hover { background: #1B5E20; }
                .logo {
                    text-align: center;
                    margin-bottom: 20px;
                    color: #2E7D32;
                    font-weight: 700;
                    font-size: 20px;
                }
            </style>
        </head>
        <body>
            <div class='error-box'>
                <div class='logo'>🎓 FuturePath</div>
                <h1>⚠️ Database Connection Failed</h1>
                <div class='error-msg'>
                    <strong>Error:</strong> " . htmlspecialchars($error) . "
                </div>
                <h3>Please check the following:</h3>
                <ol>
                    <li>XAMPP/WAMP/MAMP is running (Apache + MySQL both started)</li>
                    <li>Database <code>futurepath_db</code> exists in phpMyAdmin</li>
                    <li>All <strong>40 tables</strong> have been imported successfully</li>
                    <li>Username: <code>root</code> | Password: <code>(empty)</code></li>
                    <li>Port: <code>3306</code> (default MySQL port)</li>
                    <li>Character set: <code>utf8mb4_unicode_ci</code></li>
                </ol>
                <a href='test_connection.php' class='btn'>→ Run System Test</a>
            </div>
        </body>
        </html>
        ");
    }
    
    /**
     * Get singleton instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    /**
     * Get the PDO connection
     */
    public function getConnection() {
        return $this->conn;
    }
    
    /**
     * Get server version
     */
    public function getVersion() {
        return $this->conn->getAttribute(PDO::ATTR_SERVER_VERSION);
    }
    
    /**
     * Get database name
     */
    public function getDatabaseName() {
        return DB_NAME;
    }
    
    /**
     * Prevent cloning
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new Exception('Cannot unserialize singleton');
    }
}

/**
 * Create global connection variable
 * Usage anywhere: global $conn; or $conn
 */
$conn = Database::getInstance()->getConnection();
