<?php
class ExpenseController {

    public function index() {
        $model = new Expense();
        $expenses = $model->getAll();
        
        $totalAmount = 0;
        foreach ($expenses as $e) {
            $totalAmount += $e['amount'];
        }
        $totalCount = count($expenses);
        
        require '../app/Views/expenses/index.php';
    }

    public function create() {
        if ($_POST) {
            $model = new Expense();
            $model->create($_POST);
            header("Location: ?url=expenses");
        }
        require '../app/views/expenses/form.php';
    }

    public function edit($id) {
        $model = new Expense();
        if ($_POST) {
            $model->update($id, $_POST);
            header("Location: ?url=expenses");
        }
        $expense = $model->getById($id);
        require '../app/views/expenses/form.php';
    }

    public function delete($id) {
        $model = new Expense();
        $model->delete($id);
        header("Location: ?url=expenses");
    }
}