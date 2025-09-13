<?php session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
    header("location:../student/index.php");
} else {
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
