<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
    include "db.php";
    $n = $_POST['cname'];
    $d = $_POST['cdes'];
    $t = $_POST['ctime'];
    $buf = $_FILES['catimg']['tmp_name'];
    $fm = time() . $_FILES['catimg']['name'];
    move_uploaded_file($buf, "upload/" . $fm);
    $ins = "INSERT INTO category SET cname='$n',cdescription='$d', ctime='$t',catimg='$fm'";
    $con->query($ins);
    header("location:addc.php");
}
