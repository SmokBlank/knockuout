<?php
class StudentModel {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database;
        $this->conn = $this->db->getConnection();
    }

    public function getAllWithUserInfo() {
        $sql = '
            SELECT u.*, s.* 
            FROM users u 
            INNER JOIN students s ON u.id = s.user_id 
            WHERE u.role = "student" 
            ORDER BY u.first_name, u.last_name
        ';
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = '
            SELECT u.*, s.* 
            FROM users u 
            INNER JOIN students s ON u.id = s.user_id 
            WHERE u.id = :id AND u.role = "student"
        ';
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        // CORREGIDO: Usando los campos reales de tu tabla students
        $sql = 'INSERT INTO students (user_id, experience, enrollment_date, emergency_contact, medical_conditions, status) 
                VALUES (:user_id, :experience, :enrollment_date, :emergency_contact, :medical_conditions, :status)';
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':experience', $data['experience']);
        $stmt->bindParam(':enrollment_date', $data['enrollment_date']);
        $stmt->bindParam(':emergency_contact', $data['emergency_contact']);
        $stmt->bindParam(':medical_conditions', $data['medical_conditions']);
        $stmt->bindParam(':status', $data['status']);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        // Actualizar datos en users table
        $userSql = 'UPDATE users SET 
                   first_name = :first_name, 
                   last_name = :last_name, 
                   email = :email, 
                   ci = :ci, 
                   phone = :phone, 
                   status = :status 
                   WHERE id = :id';
        
        $userStmt = $this->conn->prepare($userSql);
        $userStmt->bindParam(':id', $id);
        $userStmt->bindParam(':first_name', $data['first_name']);
        $userStmt->bindParam(':last_name', $data['last_name']);
        $userStmt->bindParam(':email', $data['email']);
        $userStmt->bindParam(':ci', $data['ci']);
        $userStmt->bindParam(':phone', $data['phone']);
        $userStmt->bindParam(':status', $data['status']);
        $userResult = $userStmt->execute();

        // Actualizar datos en students table (usando campos reales)
        $studentSql = 'UPDATE students SET 
                      experience = :experience, 
                      enrollment_date = :enrollment_date,
                      emergency_contact = :emergency_contact, 
                      medical_conditions = :medical_conditions,
                      status = :student_status
                      WHERE user_id = :user_id';
        
        $studentStmt = $this->conn->prepare($studentSql);
        $studentStmt->bindParam(':user_id', $id);
        $studentStmt->bindParam(':experience', $data['experience']);
        $studentStmt->bindParam(':enrollment_date', $data['enrollment_date']);
        $studentStmt->bindParam(':emergency_contact', $data['emergency_contact']);
        $studentStmt->bindParam(':medical_conditions', $data['medical_conditions']);
        $studentStmt->bindParam(':student_status', $data['student_status']);
        $studentResult = $studentStmt->execute();

        return $userResult && $studentResult;
    }

    public function delete($id) {
        // Primero eliminar de students
        $studentSql = 'DELETE FROM students WHERE user_id = :id';
        $studentStmt = $this->conn->prepare($studentSql);
        $studentStmt->bindParam(':id', $id);
        $studentStmt->execute();

        // Luego eliminar de users
        $userSql = 'DELETE FROM users WHERE id = :id';
        $userStmt = $this->conn->prepare($userSql);
        $userStmt->bindParam(':id', $id);
        return $userStmt->execute();
    }

    public function getTotalCount() {
        $sql = 'SELECT COUNT(*) as total FROM users WHERE role = "student" AND status = "active"';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // MÉTODOS PARA DISCIPLINAS

    public function getStudentDisciplines($studentId) {
        try {
            // Verificar si la tabla existe
            $checkTableSql = 'SHOW TABLES LIKE "student_disciplines"';
            $checkStmt = $this->conn->prepare($checkTableSql);
            $checkStmt->execute();
            $tableExists = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$tableExists) {
                return []; // Si la tabla no existe, retornar array vacío
            }

            $sql = 'SELECT discipline_id FROM student_disciplines WHERE student_id = :student_id';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':student_id', $studentId);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $disciplines = [];
            foreach ($results as $result) {
                $disciplines[] = $result['discipline_id'];
            }
            return $disciplines;
        } catch (Exception $e) {
            return [];
        }
    }

    public function updateStudentDisciplines($studentId, $disciplineIds) {
        try {
            // Verificar si la tabla existe
            $checkTableSql = 'SHOW TABLES LIKE "student_disciplines"';
            $checkStmt = $this->conn->prepare($checkTableSql);
            $checkStmt->execute();
            $tableExists = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$tableExists) {
                // Crear la tabla si no existe
                $this->createStudentDisciplinesTable();
            }

            // Eliminar disciplinas actuales
            $deleteSql = 'DELETE FROM student_disciplines WHERE student_id = :student_id';
            $deleteStmt = $this->conn->prepare($deleteSql);
            $deleteStmt->bindParam(':student_id', $studentId);
            $deleteStmt->execute();
            
            // Insertar nuevas disciplinas
            foreach ($disciplineIds as $disciplineId) {
                $insertSql = 'INSERT INTO student_disciplines (student_id, discipline_id) VALUES (:student_id, :discipline_id)';
                $insertStmt = $this->conn->prepare($insertSql);
                $insertStmt->bindParam(':student_id', $studentId);
                $insertStmt->bindParam(':discipline_id', $disciplineId);
                $insertStmt->execute();
            }
            
            return true;
        } catch (Exception $e) {
            error_log("Error updating student disciplines: " . $e->getMessage());
            return false;
        }
    }

    private function createStudentDisciplinesTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS student_disciplines (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                discipline_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (discipline_id) REFERENCES disciplines(id) ON DELETE CASCADE,
                UNIQUE KEY unique_student_discipline (student_id, discipline_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute();
    }

    public function getStudentsByDiscipline($disciplineId) {
        try {
            $sql = '
                SELECT u.*, s.* 
                FROM users u 
                INNER JOIN students s ON u.id = s.user_id 
                INNER JOIN student_disciplines sd ON u.id = sd.student_id 
                WHERE u.role = "student" AND u.status = "active" AND sd.discipline_id = :discipline_id 
                ORDER BY u.first_name, u.last_name
            ';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':discipline_id', $disciplineId);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public function getStudentCountByDiscipline($disciplineId) {
        try {
            $sql = 'SELECT COUNT(*) as total FROM student_disciplines WHERE discipline_id = :discipline_id';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':discipline_id', $disciplineId);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'];
        } catch (Exception $e) {
            return 0;
        }
    }
}
?>