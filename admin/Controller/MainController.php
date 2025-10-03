<?php
include '../connection.php';
include './AdminController.php';

$data = $_REQUEST;
// print_r($data); die;

$adminController = new AdminController();
// echo 1; die;

if(isset($data['functionName']) && $data['functionName'] == '1'){
    $result = $adminController->insertTestType($data, $conn);
    
    echo $result;

} else if(isset($data['functionName']) && $data['functionName'] == '2'){
    try{

        $result = 0;

        if(isset($data['type']) && $data['type'] == 1){
            if(!isset($data['req_id']) || $data['req_id'] == ''){
                echo -3; die;
            }
            $result = $adminController->admin_teacher_action($data, $conn);
        } else if(isset($data['type']) && $data['type'] == 2){
            if(!isset($data['req_id']) || $data['req_id'] == ''){
                echo -3; die;
            }
            $result = $adminController->admin_teacher_action($data, $conn);
        } else {
            echo -6; die;
        }
        
        // $result = 1;

        echo $result;

        die;

    } catch (Exception $e) {
        // echo $e->getMessage();
        echo -1;
        die;
    }
} else if(isset($data['functionName']) && $data['functionName'] == '3'){
    try{

        $result = 0;

        if(!isset($data['req_id']) || $data['req_id'] == ''){
            echo -3; die;
        }
        $result = $adminController->get_teacher_request_details($data, $conn);
        
        // $result = 1;

        $_SESSION['req_id'] = $data['req_id'];

        echo json_encode($result);

        die;

    } catch (Exception $e) {
        // echo $e->getMessage();
        echo -1;
        die;
    }
} else if(isset($data['functionName']) && $data['functionName'] == '4'){
    try{

        $result = 0;

        if(!isset($data['testId']) || $data['testId'] == ''){
            echo -3; die;
        }

        $result = $adminController->deleteTest($data, $conn);
        
        // $result = 1;

        echo $result;

        die;

    } catch (Exception $e) {
        // echo $e->getMessage();
        echo -1;
        die;
    }
} else {
    echo -2; die;
}