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
    $id = $_GET['sid'];
    $sel = "SELECT * FROM question WHERE qid='$id'";
    $rs = $con->query($sel);
    $row = $rs->fetch_assoc();

    $del = "DELETE FROM question WHERE qid='$id'";
    $con->query($del);
    header("location:select-question.php");
}
