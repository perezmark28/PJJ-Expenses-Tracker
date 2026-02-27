<?php
class ReportController {

    public function index(){
        $expense = new Expense();
        $revenue = new Revenue();

        $year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
        $month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');

        // Year Totals
        $yearlyExpenses = $expense->getYearlyTotal($year);
        $yearlyRevenue = $revenue->getYearlyTotal($year);
        $yearlyNet = $yearlyRevenue - $yearlyExpenses;
        $yearlyProfitMargin = $yearlyRevenue > 0 ? ($yearlyNet / $yearlyRevenue) * 100 : 0;
        
        $yearlyExpenseCount = $expense->getYearlyCount($year);
        $yearlyRevenueCount = $revenue->getYearlyCount($year);

        // Monthly Breakdown Raw
        $rawMonthlyExp = $expense->getMonthlyBreakdown($year);
        $rawMonthlyRev = $revenue->getMonthlyBreakdown($year);
        
        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyData[$i] = [
                'revenue' => 0, 'expenses' => 0, 'bookings' => 0
            ];
        }
        
        foreach ($rawMonthlyExp as $e) { $monthlyData[(int)$e['m']]['expenses'] = $e['total']; }
        foreach ($rawMonthlyRev as $r) { 
            $monthlyData[(int)$r['m']]['revenue'] = $r['total']; 
            $monthlyData[(int)$r['m']]['bookings'] = $r['count'];
        }

        // Daily Breakdown Raw
        $rawDailyExp = $expense->getDailyBreakdownMonth($month, $year);
        $rawDailyRev = $revenue->getDailyBreakdownMonth($month, $year);

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $dailyData = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dateStr = sprintf("%04d-%02d-%02d", $year, $month, $i);
            $dailyData[$dateStr] = [
                'revenue' => 0, 'expenses' => 0, 'bookings' => 0, 'exp_count' => 0
            ];
        }

        foreach ($rawDailyExp as $e) { 
            if(isset($dailyData[$e['day']])) {
                $dailyData[$e['day']]['expenses'] = $e['total']; 
                $dailyData[$e['day']]['exp_count'] = $e['count']; 
            }
        }
        foreach ($rawDailyRev as $r) { 
            if(isset($dailyData[$r['day']])) {
                $dailyData[$r['day']]['revenue'] = $r['total']; 
                $dailyData[$r['day']]['bookings'] = $r['count']; 
            }
        }

        $categoryData = $expense->getCategoryBreakdownYear($year);

        require '../app/Views/reports/index.php';
    }
}