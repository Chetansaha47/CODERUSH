<?php
session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
    header("location:../student/index.php");
} else {
    include("db.php");
    $sid = $_POST['stuid'];
    $sname = $_POST['stuname'];
    $subn = $_POST['subname'];
    $t = $_POST['time'];


    $ins = "INSERT INTO exam1 SET studentid='$sid',stuname='$sname', subjectname='$subn',time='$t'";
    $con->query($ins);
    header("location:adminsetexam.php");
}
