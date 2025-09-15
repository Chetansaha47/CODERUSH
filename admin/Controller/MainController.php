<?php
include '../connection.php';
include 'AdminController.php';

$data = $_REQUEST;

$adminController = new AdminController();

if(isset($data['functionName']) && $data['functionName'] == '1'){
    $result = $adminController->insertTestType($data, $conn);
    
    echo $result;

} else if(isset($data['functionName']) && $data['functionName'] == '2'){
    // $result = $adminController->admin_teacher_action($data, $conn);
    $result = 1;
    echo $result;
}