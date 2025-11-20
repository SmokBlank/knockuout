<?php
class UserModel extends Model {
    
    public function authenticate($email, $password) {
        $sql = "SELECT * FROM users WHERE email = :email AND status = 'active'";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    public function create($userData) {
        // Verificar si el email ya existe
        if ($this->emailExists($userData['email'])) {
            throw new Exception("El email {$userData['email']} ya está registrado");
        }
        
        // Solo incluir campos que existen en la tabla users
        $sql = "INSERT INTO users (first_name, last_name, email, password, role, status, ci, phone) 
                VALUES (:first_name, :last_name, :email, :password, :role, :status, :ci, :phone)";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        
        // Preparar datos para la inserción (solo campos existentes)
        $insertData = [
            ':first_name' => $userData['first_name'],
            ':last_name' => $userData['last_name'],
            ':email' => $userData['email'],
            ':password' => $userData['password'],
            ':role' => $userData['role'],
            ':status' => $userData['status'],
            ':ci' => $userData['ci'],
            ':phone' => $userData['phone']
        ];
        
        return $stmt->execute($insertData);
    }
    
    public function createAndGetId($userData) {
        // Verificar si el email ya existe antes de insertar
        if ($this->emailExists($userData['email'])) {
            throw new Exception("El email {$userData['email']} ya está registrado. Por favor usa otro email.");
        }
        
        // Solo incluir campos que existen en la tabla users
        $sql = "INSERT INTO users (first_name, last_name, email, password, role, status, ci, phone) 
                VALUES (:first_name, :last_name, :email, :password, :role, :status, :ci, :phone)";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        
        // Preparar datos para la inserción (solo campos existentes)
        $insertData = [
            ':first_name' => $userData['first_name'],
            ':last_name' => $userData['last_name'],
            ':email' => $userData['email'],
            ':password' => $userData['password'],
            ':role' => $userData['role'],
            ':status' => $userData['status'],
            ':ci' => $userData['ci'],
            ':phone' => $userData['phone']
        ];
        
        if ($stmt->execute($insertData)) {
            return $this->db->getConnection()->lastInsertId();
        }
        return false;
    }
    
    public function getPendingRequestsCount() {
        $sql = "SELECT COUNT(*) as count FROM users WHERE status = 'pending'";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
    
    /**
     * Obtener todas las solicitudes pendientes
     */
    public function getPendingRequests() {
        $sql = "SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Actualizar estado de usuario
     */
    public function updateStatus($userId, $status) {
        $sql = "UPDATE users SET status = :status WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id' => $userId
        ]);
    }
    
    /**
     * Eliminar usuario
     */
    public function delete($userId) {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    /**
     * Verifica si un email ya existe en la base de datos
     */
    public function emailExists($email) {
        $sql = "SELECT id FROM users WHERE email = :email";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }
    
    /**
     * Método adicional: Obtener usuario por email
     */
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtener usuario por ID
     */
    public function getById($userId) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatusAndRole($userId, $userData) {
        $sql = "UPDATE users SET status = :status, role = :role WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            ':status' => $userData['status'],
            ':role' => $userData['role'],
            ':id' => $userId
        ]);
    }

    /**
     * Verificar si una cédula ya existe
     */
    public function findUserByCi($ci) {
        $sql = "SELECT id FROM users WHERE ci = :ci";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':ci', $ci);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    /**
     * MÉTODOS NUEVOS PARA "RECORDAR SESIÓN"
     */
    
    /**
     * Guardar token de "Recordar sesión"
     */
    public function saveRememberToken($user_id, $token, $expiry) {
        $sql = "UPDATE users SET remember_token = :token, token_expiry = :expiry WHERE id = :user_id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            ':token' => $token,
            ':expiry' => $expiry,
            ':user_id' => $user_id
        ]);
    }
    
    /**
     * Buscar usuario por token de "Recordar sesión"
     */
    public function findByRememberToken($token) {
        $sql = "SELECT * FROM users WHERE remember_token = :token AND token_expiry > NOW() AND status = 'active'";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Eliminar token de "Recordar sesión"
     */
    public function deleteRememberToken($token) {
        $sql = "UPDATE users SET remember_token = NULL, token_expiry = NULL WHERE remember_token = :token";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':token', $token);
        return $stmt->execute();
    }
    
    /**
     * Limpiar tokens expirados
     */
    public function clearExpiredTokens() {
        $sql = "UPDATE users SET remember_token = NULL, token_expiry = NULL WHERE token_expiry < NOW()";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute();
    }
}
?>