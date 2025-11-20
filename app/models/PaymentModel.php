<?php
class PaymentModel extends Model {
    
    public function getMonthlyRevenue() {
        $sql = "SELECT COALESCE(SUM(amount), 0) as revenue 
                FROM payments 
                WHERE status = 'paid' 
                AND MONTH(payment_date) = MONTH(CURRENT_DATE()) 
                AND YEAR(payment_date) = YEAR(CURRENT_DATE())";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['revenue'];
    }
    
    public function getYearlyRevenue() {
        $sql = "SELECT COALESCE(SUM(amount), 0) as revenue 
                FROM payments 
                WHERE status = 'paid' 
                AND YEAR(payment_date) = YEAR(CURRENT_DATE())";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['revenue'];
    }
}
?>