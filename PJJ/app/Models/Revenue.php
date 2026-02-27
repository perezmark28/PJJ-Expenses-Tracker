<?php
class Revenue {
    private $conn;
    private $table = "revenues";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY check_in DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table}
                (guest_name,amount,check_in,check_out,platform,nights,notes)
                VALUES (:guest_name,:amount,:check_in,:check_out,:platform,:nights,:notes)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id,$data){
        $sql="UPDATE {$this->table}
              SET guest_name=:guest_name, amount=:amount,
              check_in=:check_in, check_out=:check_out,
              platform=:platform, nights=:nights, notes=:notes
              WHERE id=:id";
        $data['id']=$id;
        $stmt=$this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id){
        $stmt=$this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function getTotal(){
        $stmt=$this->conn->query("SELECT SUM(amount) as total FROM {$this->table}");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getMonthlyTotal() {
        $stmt=$this->conn->query("SELECT SUM(amount) as total FROM {$this->table} WHERE MONTH(check_in) = MONTH(CURDATE()) AND YEAR(check_in) = YEAR(CURDATE())");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getMonthlyCount() {
        $stmt=$this->conn->query("SELECT COUNT(*) as count FROM {$this->table} WHERE MONTH(check_in) = MONTH(CURDATE()) AND YEAR(check_in) = YEAR(CURDATE())");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    }

    public function getMonthlyNights() {
        $stmt=$this->conn->query("SELECT SUM(nights) as total_nights FROM {$this->table} WHERE MONTH(check_in) = MONTH(CURDATE()) AND YEAR(check_in) = YEAR(CURDATE())");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_nights'] ?? 0;
    }

    public function getYearlyTotal($year) {
        $stmt = $this->conn->prepare("SELECT SUM(amount) as total FROM {$this->table} WHERE YEAR(check_in) = ?");
        $stmt->execute([$year]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }
    
    public function getYearlyCount($year) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as count FROM {$this->table} WHERE YEAR(check_in) = ?");
        $stmt->execute([$year]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    }
    
    public function getMonthlyBreakdown($year) {
        $stmt = $this->conn->prepare("SELECT MONTH(check_in) as m, SUM(amount) as total, COUNT(*) as count FROM {$this->table} WHERE YEAR(check_in) = ? GROUP BY MONTH(check_in)");
        $stmt->execute([$year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getDailyBreakdownMonth($month, $year) {
        $stmt = $this->conn->prepare("SELECT DATE(check_in) as day, SUM(amount) as total, COUNT(*) as count FROM {$this->table} WHERE MONTH(check_in) = ? AND YEAR(check_in) = ? GROUP BY DATE(check_in)");
        $stmt->execute([$month, $year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}