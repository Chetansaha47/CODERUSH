<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
    include("db.php");
    $c = $_POST['question'];
    $p = $_POST['aques'];
    $buf = $_FILES['aphoto']['tmp_name'];
    $fm = time() . $_FILES['aphoto']['name'];
    move_uploaded_file($buf, "upload/" . $fm);
    $pp = $_POST['opt1'];
    $d = $_POST['opt2'];
    $e = $_POST['opt3'];
    $f = $_POST['opt4'];
    $g = $_POST['Ans'];
    $ins = "INSERT INTO question SET category='$c',qname='$p',aphoto='$fm', op1='$pp',op2='$d',op3='$e',op4='$f',answer='$g'";
    $con->query($ins);
    header("location:addquestion.php");
}
