<?php
session_start();
include_once "connection.php";
if (!isset($_SESSION['user_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
    $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {

    // print_r($_REQUEST); die;

    if ($_REQUEST['c_name'] != "Select One" && $_REQUEST['c_name'] != '') {
        try {

            $category = (int) $_REQUEST['c_name'];

            $exam_id = $_REQUEST['exam_id'];

            $v_lock = 'v';

            $TC_NAME = preg_replace('/\'/', "\'", $_REQUEST['test_type']);
            $NOQ = $_REQUEST["ques"];
            if (preg_match('/\D/', $NOQ)) {
                echo -5;
                exit();
            }
            $Duration = $_REQUEST["Duration"];
            $Buffer = $_REQUEST["buffer"];
            $E_Date = $_REQUEST["E_Date"];
            $St_Time = $_REQUEST['St_Time'];
            $En_Time = $_REQUEST["En_Time"];

            if ($St_Time >= $En_Time) {
                echo -1;
                exit();
            }

            if ($Duration <= $Buffer) {
                echo -2;
                exit();
            }

            date_default_timezone_set("Asia/Kolkata");

            if ($St_Time <= date("H:i") && $E_Date <= date("Y-m-d")) {
                echo -6;
                exit();
            }

            if ($exam_id == '' || $TC_NAME == '' || $NOQ == '' || $E_Date == '' || $St_Time == '' || $En_Time == '' || $Buffer == '' || $Duration == '') {
                echo -4;
                exit();
            }

            $sql1 = "SELECT * FROM exam_link where examid='$exam_id' and v_lock='v'";

            $STH = $conn->prepare($sql1);
            $exe = $STH->execute();
            $result = $STH->fetchAll(PDO::FETCH_ASSOC);

            if (count($result) == 1) {

                $Descript = preg_replace('/\'/', "\'", $_REQUEST["desc"]) ?? $result[0]['desc'];

                $sql = "UPDATE `exam_link` SET `TC_NAME` = '$TC_NAME', `noquestions` = $NOQ, `description` = '$Descript', `examdate` = '$E_Date', `starttime` = '$St_Time', `endtime` = '$En_Time', `buffertime` = $Buffer, `duration` = $Duration, `v_lock` = 'v', `category` = $category WHERE `examid` = '$exam_id';";

                if ($conn->query($sql)) {
                    echo 1;
                    die;
                } else {
                    echo 0;
                    die;
                }
            } else {
                echo -4;
            }
        } catch (Exception $e) {
            echo 'Message: ' . $e->getMessage();
            die;
        }
    } else {
        echo -4;
        exit();
    }
}
