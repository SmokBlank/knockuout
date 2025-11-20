<?php
class DisciplineModel extends Model {
    
    public function getAllActive() {
        $sql = "SELECT * FROM disciplines WHERE status = 'active' ORDER BY name";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAll() {
        $sql = "SELECT * FROM disciplines ORDER BY name";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM disciplines WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($disciplineData) {
        $sql = "INSERT INTO disciplines (name, description, schedule, price, status) 
                VALUES (:name, :description, :schedule, :price, :status)";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            'name' => $disciplineData['name'],
            'description' => $disciplineData['description'] ?? '',
            'schedule' => $disciplineData['schedule'] ?? '',
            'price' => $disciplineData['price'],
            'status' => $disciplineData['status']
        ]);
    }
    
    public function update($id, $disciplineData) {
        $sql = "UPDATE disciplines SET 
                name = :name, 
                description = :description, 
                schedule = :schedule, 
                price = :price, 
                status = :status 
                WHERE id = :id";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            'name' => $disciplineData['name'],
            'description' => $disciplineData['description'] ?? '',
            'schedule' => $disciplineData['schedule'] ?? '',
            'price' => $disciplineData['price'],
            'status' => $disciplineData['status'],
            'id' => $id
        ]);
    }
    
    public function delete($id) {
        $sql = "UPDATE disciplines SET status = 'inactive' WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function getTotalActiveCount() {
        $sql = "SELECT COUNT(*) as count FROM disciplines WHERE status = 'active'";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
    
    public function getTotalCount() {
        $sql = "SELECT COUNT(*) as count FROM disciplines";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
}
?>