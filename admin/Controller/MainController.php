<?php
include '../connection.php';
include 'AdminController.php';

$data = $_REQUEST;

$adminController = new AdminController();

if(isset($data['functionName']) && $data['functionName'] == '1'){
    $result = $adminController->insertTestType($data, $conn);
    
    echo $result;

}