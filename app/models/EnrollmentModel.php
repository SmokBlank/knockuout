<?php
class EnrollmentModel extends Model {
    
    public function getByStudentId($student_id) {
        $sql = "SELECT e.*, d.name as discipline_name, d.schedule, 
                       CONCAT(u.first_name, ' ', u.last_name) as teacher_name,
                       t.degree as teacher_degree
                FROM enrollments e
                JOIN disciplines d ON e.discipline_id = d.id
                LEFT JOIN teachers t ON e.teacher_id = t.id
                LEFT JOIN users u ON t.user_id = u.id
                WHERE e.student_id = :student_id AND e.status = 'active'
                ORDER BY d.name";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getByTeacherId($teacher_id) {
        $sql = "SELECT e.*, d.name as discipline_name, d.schedule,
                       CONCAT(u.first_name, ' ', u.last_name) as student_name,
                       s.experience, s.enrollment_date as student_enrollment_date
                FROM enrollments e
                JOIN disciplines d ON e.discipline_id = d.id
                JOIN students s ON e.student_id = s.id
                JOIN users u ON s.user_id = u.id
                WHERE e.teacher_id = :teacher_id AND e.status = 'active'
                ORDER BY u.first_name";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':teacher_id', $teacher_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getStudentCountByDiscipline($discipline_id) {
        $sql = "SELECT COUNT(*) as student_count 
                FROM enrollments 
                WHERE discipline_id = :discipline_id AND status = 'active'";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':discipline_id', $discipline_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['student_count'];
    }
    
    public function create($enrollmentData) {
        $sql = "INSERT INTO enrollments (student_id, discipline_id, teacher_id, schedule, enrollment_date, status) 
                VALUES (:student_id, :discipline_id, :teacher_id, :schedule, :enrollment_date, :status)";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute($enrollmentData);
    }
    
    public function update($id, $enrollmentData) {
        $sql = "UPDATE enrollments 
                SET student_id = :student_id, discipline_id = :discipline_id, 
                    teacher_id = :teacher_id, schedule = :schedule, 
                    enrollment_date = :enrollment_date, status = :status
                WHERE id = :id";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $enrollmentData['id'] = $id;
        return $stmt->execute($enrollmentData);
    }
    
    public function delete($id) {
        $sql = "UPDATE enrollments SET status = 'cancelled' WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function getById($id) {
        $sql = "SELECT e.*, d.name as discipline_name, d.price,
                       CONCAT(us.first_name, ' ', us.last_name) as student_name,
                       CONCAT(ut.first_name, ' ', ut.last_name) as teacher_name
                FROM enrollments e
                JOIN disciplines d ON e.discipline_id = d.id
                JOIN students s ON e.student_id = s.id
                JOIN users us ON s.user_id = us.id
                LEFT JOIN teachers t ON e.teacher_id = t.id
                LEFT JOIN users ut ON t.user_id = ut.id
                WHERE e.id = :id";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getAllActive() {
        $sql = "SELECT e.*, d.name as discipline_name, 
                       CONCAT(u.first_name, ' ', u.last_name) as student_name,
                       CONCAT(ut.first_name, ' ', ut.last_name) as teacher_name
                FROM enrollments e
                JOIN disciplines d ON e.discipline_id = d.id
                JOIN students s ON e.student_id = s.id
                JOIN users u ON s.user_id = u.id
                LEFT JOIN teachers t ON e.teacher_id = t.id
                LEFT JOIN users ut ON t.user_id = ut.id
                WHERE e.status = 'active'
                ORDER BY u.first_name, d.name";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function checkExistingEnrollment($student_id, $discipline_id) {
        $sql = "SELECT COUNT(*) as count 
                FROM enrollments 
                WHERE student_id = :student_id 
                AND discipline_id = :discipline_id 
                AND status = 'active'";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':discipline_id', $discipline_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
    
    public function getEnrollmentStats() {
        $sql = "SELECT 
                COUNT(*) as total_enrollments,
                COUNT(DISTINCT student_id) as unique_students,
                COUNT(DISTINCT discipline_id) as active_disciplines,
                AVG(d.price) as average_monthly_fee
                FROM enrollments e
                JOIN disciplines d ON e.discipline_id = d.id
                WHERE e.status = 'active'";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>