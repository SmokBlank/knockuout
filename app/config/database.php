<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $this->conn = null;
        
        // Configuración para Render
        if (getenv('DATABASE_URL')) {
            // Render PostgreSQL
            $dbUrl = parse_url(getenv('DATABASE_URL'));
            $this->host = $dbUrl['host'];
            $this->db_name = ltrim($dbUrl['path'], '/');
            $this->username = $dbUrl['user'];
            $this->password = $dbUrl['pass'];
            $this->port = $dbUrl['port'] ?? 5432;
        } else {
            // Configuración local MySQL
            $this->host = getenv('DB_HOST') ?: 'localhost';
            $this->db_name = getenv('DB_NAME') ?: 'martial_arts_academy';
            $this->username = getenv('DB_USER') ?: 'root';
            $this->password = getenv('DB_PASS') ?: '';
            $this->port = getenv('DB_PORT') ?: 3306;
        }
        
        $this->connect();
    }
    
    private function connect() {
        try {
            // Determinar si es PostgreSQL (Render) o MySQL (local)
            if (getenv('DATABASE_URL')) {
                // PostgreSQL para Render
                $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            } else {
                // MySQL para desarrollo local
                $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8";
            }
            
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
        } catch(PDOException $exception) {
            error_log("Database connection error: " . $exception->getMessage());
            die("Error de conexión a la base de datos. Por favor, intenta más tarde.");
        }
    }
    
    public function getConnection() {
        // Reconectar si la conexión se perdió
        if ($this->conn === null) {
            $this->connect();
        }
        return $this->conn;
    }
    
    public function closeConnection() {
        $this->conn = null;
    }
    
    // Método helper para ejecutar consultas
    public function query($sql, $params = []) {
        try {
            $stmt = $this->getConnection()->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage() . " - SQL: " . $sql);
            throw $e;
        }
    }
    
    // Método para obtener un solo registro
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    // Método para obtener múltiples registros
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    // Método para insertar y retornar el ID
    public function insert($sql, $params = []) {
        $this->query($sql, $params);
        return $this->getConnection()->lastInsertId();
    }
    
    // Método para verificar si la tabla existe (útil para migraciones)
    public function tableExists($tableName) {
        try {
            if (getenv('DATABASE_URL')) {
                // PostgreSQL
                $sql = "SELECT EXISTS (SELECT FROM information_schema.tables WHERE table_name = ?)";
            } else {
                // MySQL
                $sql = "SHOW TABLES LIKE ?";
            }
            $result = $this->fetch($sql, [$tableName]);
            return !empty($result);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>