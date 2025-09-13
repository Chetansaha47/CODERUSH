<?php
include("db.php");
session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
    header("location:../student/index.php");
} else {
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
