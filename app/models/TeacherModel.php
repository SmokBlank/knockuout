<?php
class TeacherModel extends Model {
    
    public function getAllWithUserInfo() {
        $sql = "SELECT t.*, u.first_name, u.last_name, u.email, u.phone, u.status 
                FROM teachers t 
                JOIN users u ON t.user_id = u.id 
                ORDER BY u.first_name, u.last_name";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getByUserId($user_id) {
        $sql = "SELECT t.*, u.first_name, u.last_name, u.email, u.phone, u.status 
                FROM teachers t 
                JOIN users u ON t.user_id = u.id 
                WHERE u.id = :user_id AND u.status = 'active'";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $sql = "SELECT t.*, u.first_name, u.last_name, u.email, u.phone, u.status, u.ci
                FROM teachers t 
                JOIN users u ON t.user_id = u.id 
                WHERE t.id = :id";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($teacherData) {
        $sql = "INSERT INTO teachers (user_id, degree, club_school, achievements, bio) 
                VALUES (:user_id, :degree, :club_school, :achievements, :bio)";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            'user_id' => $teacherData['user_id'],
            'degree' => $teacherData['degree'] ?? '',
            'club_school' => $teacherData['club_school'] ?? '',
            'achievements' => $teacherData['achievements'] ?? '',
            'bio' => $teacherData['bio'] ?? ''
        ]);
    }
    
    public function update($id, $teacherData) {
        // Primero obtener el user_id del maestro
        $teacher = $this->getById($id);
        if (!$teacher) {
            return false;
        }
        
        // Actualizar tabla users
        $userSql = "UPDATE users SET 
                    first_name = :first_name, 
                    last_name = :last_name, 
                    email = :email, 
                    phone = :phone,
                    ci = :ci,
                    status = :status 
                    WHERE id = :user_id";
        
        $userStmt = $this->db->getConnection()->prepare($userSql);
        $userResult = $userStmt->execute([
            'first_name' => $teacherData['first_name'],
            'last_name' => $teacherData['last_name'],
            'email' => $teacherData['email'],
            'phone' => $teacherData['phone'],
            'ci' => $teacherData['ci'] ?? '',
            'status' => $teacherData['status'],
            'user_id' => $teacher['user_id']
        ]);
        
        // Actualizar tabla teachers
        $teacherSql = "UPDATE teachers SET 
                       degree = :degree, 
                       club_school = :club_school, 
                       achievements = :achievements, 
                       bio = :bio
                       WHERE id = :id";
        
        $teacherStmt = $this->db->getConnection()->prepare($teacherSql);
        $teacherResult = $teacherStmt->execute([
            'degree' => $teacherData['degree'],
            'club_school' => $teacherData['club_school'],
            'achievements' => $teacherData['achievements'],
            'bio' => $teacherData['bio'],
            'id' => $id
        ]);
        
        return $userResult && $teacherResult;
    }
    
    public function delete($id) {
        // Primero obtener el user_id del maestro
        $teacher = $this->getById($id);
        if (!$teacher) {
            return false;
        }
        
        // Cambiar estado a inactive en users
        $sql = "UPDATE users SET status = 'inactive' WHERE id = :user_id";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':user_id', $teacher['user_id']);
        return $stmt->execute();
    }
    
    public function getTotalCount() {
        $sql = "SELECT COUNT(*) as count FROM teachers t 
                JOIN users u ON t.user_id = u.id 
                WHERE u.status = 'active'";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
    public function getAllActive() {
    $sql = "SELECT t.*, u.first_name, u.last_name, u.email, u.phone 
            FROM teachers t 
            JOIN users u ON t.user_id = u.id 
            WHERE u.status = 'active' 
            ORDER BY u.first_name, u.last_name";
    
    $stmt = $this->db->getConnection()->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
?>