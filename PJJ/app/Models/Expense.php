<?php
class Expense {
    private $conn;
    private $table = "expenses";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY date DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table}
                (title, amount, category, expense_type, date, payment_method, notes)
                VALUES (:title,:amount,:category,:expense_type,:date,:payment_method,:notes)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table}
                SET title=:title, amount=:amount, category=:category,
                expense_type=:expense_type, date=:date,
                payment_method=:payment_method, notes=:notes
                WHERE id=:id";
        $data['id'] = $id;
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function getTotal() {
        $stmt = $this->conn->query("SELECT SUM(amount) as total FROM {$this->table}");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getTodaysTotal() {
        $stmt = $this->conn->prepare("SELECT SUM(amount) as total FROM {$this->table} WHERE DATE(date) = CURDATE()");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getTodaysCount() {
        $stmt = $this->conn->query("SELECT COUNT(*) as count FROM {$this->table} WHERE DATE(date) = CURDATE()");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    }

    public function getMonthlyTotal() {
        $stmt = $this->conn->query("SELECT SUM(amount) as total FROM {$this->table} WHERE MONTH(date) = MONTH(CURDATE()) AND YEAR(date) = YEAR(CURDATE())");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getMonthlyCount() {
        $stmt = $this->conn->query("SELECT COUNT(*) as count FROM {$this->table} WHERE MONTH(date) = MONTH(CURDATE()) AND YEAR(date) = YEAR(CURDATE())");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    }

    public function getRecent($limit = 5) {
        // Cast limit to integer to avoid quoting in SQL
        $limit = (int)$limit;
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY date DESC LIMIT $limit");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryBreakdownYear($year) {
        $stmt = $this->conn->prepare("SELECT category, SUM(amount) as total, COUNT(*) as count FROM {$this->table} WHERE YEAR(date) = ? GROUP BY category ORDER BY total DESC");
        $stmt->execute([$year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getYearlyTotal($year) {
        $stmt = $this->conn->prepare("SELECT SUM(amount) as total FROM {$this->table} WHERE YEAR(date) = ?");
        $stmt->execute([$year]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }
    
    public function getYearlyCount($year) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as count FROM {$this->table} WHERE YEAR(date) = ?");
        $stmt->execute([$year]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    }
    
    public function getMonthlyBreakdown($year) {
        $stmt = $this->conn->prepare("SELECT MONTH(date) as m, SUM(amount) as total, COUNT(*) as count FROM {$this->table} WHERE YEAR(date) = ? GROUP BY MONTH(date)");
        $stmt->execute([$year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getDailyBreakdownMonth($month, $year) {
        $stmt = $this->conn->prepare("SELECT DATE(date) as day, SUM(amount) as total, COUNT(*) as count FROM {$this->table} WHERE MONTH(date) = ? AND YEAR(date) = ? GROUP BY DATE(date)");
        $stmt->execute([$month, $year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDailyExpenses($days = 30) {
        $stmt = $this->conn->prepare("
            SELECT DATE(date) as day, SUM(amount) as total
            FROM {$this->table}
            WHERE date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
            GROUP BY DATE(date)
            ORDER BY date ASC
        ");
        $stmt->execute([$days]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMonthlyTrend($months = 5) {
        $stmt = $this->conn->prepare("
            SELECT DATE_FORMAT(date, '%b %Y') as month_str, YEAR(date) as yr, MONTH(date) as mn, SUM(amount) as total
            FROM {$this->table}
            WHERE date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL ? MONTH), '%Y-%m-01')
            GROUP BY yr, mn, month_str
            ORDER BY yr ASC, mn ASC
        ");
        $stmt->execute([$months]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategory() {
        $stmt = $this->conn->query("
            SELECT category, SUM(amount) as total
            FROM {$this->table}
            GROUP BY category
            ORDER BY total DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}