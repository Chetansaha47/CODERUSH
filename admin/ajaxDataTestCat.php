<option>Select One</option>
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
    if ($_REQUEST['exam_id'] != "Select Subject") {
        try {
            //window.location.href = "exam_set.php?category="+c_name+"&exam_id="+exam_id+"&E_ID="+eid+"&TC_NAME="+test_type+"&NOQ="+ques+"&Duration="+time_due+"&Buffer="+buffer+"&Descript="+desc+"&E_Date="+E_Date+"&St_Time="+St_Time+"&En_Time="+En_Time;

            $exam = $_REQUEST['exam_id'];

            $sql = "SELECT tc.* FROM tab_category as tc INNER JOIN exam_link as el ON el.category = tc.C_ID WHERE el.examid = '$exam';";

            $result = $conn->query($sql)->fetch(PDO::FETCH_ASSOC)['C_NAME'];

            ?>
                <option value="<?php echo $result; ?>"><?php echo $result; ?></option>
            <?php

        } catch (Exception $e) {
            echo 'Message: ' . $e->getMessage();
        }
    } else {
        echo -1;
        die;
    }
}

?>