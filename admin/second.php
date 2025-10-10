<?php session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
    include("db.php");
    $stream = $_POST['dept'];
    $semester = $_POST['sem'];
    echo "The course is: ", $stream, "<br>";
    echo "The semester is: ", $semester;
    session_start();
    $_SESSION['dept'] = $stream;
    $_SESSION['sem'] = $semester;
    header("location:third.php");
}
