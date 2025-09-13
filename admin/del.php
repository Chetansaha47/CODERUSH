<?php
session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
    header("location:../student/index.php");
} else {
    include("db.php");
    $id = $_GET['sid'];
    $sel = "SELECT * FROM question WHERE qid='$id'";
    $rs = $con->query($sel);
    $row = $rs->fetch_assoc();

    $del = "DELETE FROM question WHERE qid='$id'";
    $con->query($del);
    header("location:select-question.php");
}
