<?php
session_start();
if( !isset($_SESSION['u_type']) ) {
    header($_SESSION['base_url'] . 'student/index.php');
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else {
    include("connection.php");
    $id = $_REQUEST['id'];
    $tag = $_REQUEST['tag'];

    $put_date = date("d/m/Y");
    $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    $put_time = $put_time->format("H:i:s A");
    if ($tag == 'delete') {
        $query = "update tab_testCat set v_type='d' WHERE TC_ID=" . $id . "";
        //echo $query;
        $conn->query($query);
        echo "<script>alert('Delete data successfully...');</script>";
    } else {
        $name = $_REQUEST['tname'];
        $desc = $_REQUEST['tdesc'];
        $query = "UPDATE `tab_testCat` SET `TC_NAME`='$name',`Description`='$desc',`put_date`='$put_date',`put_time`='$put_time' WHERE  TC_ID=$id";
        $conn->query($query);
        //echo $query;
        echo "<script>if(window.confirm('Test Category Updated Successfully!')){
                        window.location.href='test_catedit.php';
                    }</script>";
    }

    exit();
}
