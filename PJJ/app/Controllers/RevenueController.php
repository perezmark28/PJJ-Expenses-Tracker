<?php
class RevenueController {

    public function index(){
        $model=new Revenue();
        $revenues=$model->getAll();
        
        $totalBookings = count($revenues);
        $monthlyRevenue = $model->getMonthlyTotal();
        $monthlyBookings = $model->getMonthlyCount();
        $monthlyNights = $model->getMonthlyNights();
        
        require '../app/Views/revenue/index.php';
    }

    public function create(){
        if($_POST){
            $model=new Revenue();
            $model->create($_POST);
            header("Location:?url=revenue");
        }
        require '../app/views/revenue/form.php';
    }

    public function edit($id){
        $model=new Revenue();
        if($_POST){
            $model->update($id,$_POST);
            header("Location:?url=revenue");
        }
        $revenue=$model->getById($id);
        require '../app/views/revenue/form.php';
    }

    public function delete($id){
        $model=new Revenue();
        $model->delete($id);
        header("Location:?url=revenue");
    }
}