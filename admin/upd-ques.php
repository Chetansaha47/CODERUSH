<?php
include("db.php");
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
    $id = $_POST['id'];
    $c = $_POST['question'];
    $p = $_POST['aques'];
    $pp = $_POST['opt1'];
    $d = $_POST['opt2'];
    $e = $_POST['opt3'];
    $f = $_POST['opt4'];
    $g = $_POST['Ans'];
    $ins = "UPDATE question SET category='$c',qname='$p', op1='$pp',op2='$d',op3='$e',op4='$f',answer='$g' WHERE qid='$id'";
    $con->query($ins);
    header("location:select-question.php");
}
