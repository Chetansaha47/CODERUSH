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
    $sid = $_POST['stuid'];
    $sname = $_POST['stuname'];
    $subn = $_POST['subname'];
    $t = $_POST['time'];


    $ins = "INSERT INTO exam1 SET studentid='$sid',stuname='$sname', subjectname='$subn',time='$t'";
    $con->query($ins);
    header("location:adminsetexam.php");
}
