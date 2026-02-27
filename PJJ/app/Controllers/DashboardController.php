<?php
class DashboardController {

    public function index() {
        $expense = new Expense();
        $revenue = new Revenue();

        // Monthly Data
        $monthlyRevenue = $revenue->getMonthlyTotal();
        $monthlyRevenueCount = $revenue->getMonthlyCount();
        $monthlyExpenses = $expense->getMonthlyTotal();
        $monthlyExpensesCount = $expense->getMonthlyCount();
        
        // Today Data
        $todaysExpenses = $expense->getTodaysTotal();
        $todaysExpensesCount = $expense->getTodaysCount();

        // Net Profit (Monthly)
        $netProfit = $monthlyRevenue - $monthlyExpenses;
        $isProfitable = $netProfit >= 0;

        // Data for graphs & lists
        $dailyExpenses = $expense->getDailyExpenses(30);
        $monthlyTrend = $expense->getMonthlyTrend(5); // 6 months (0 to 5)
        $expensesByCategory = $expense->getByCategory();
        $recentExpenses = $expense->getRecent(5);

        require '../app/Views/dashboard/index.php';
    }
}