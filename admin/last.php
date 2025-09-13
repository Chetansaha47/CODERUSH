<?php
session_start();
include("db.php");
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
    header("location:../student/index.php");
} else {
    $stream = $_SESSION['dept'];
    $semester = $_SESSION['sem'];
    $category = $_POST['category'];
    $time = $_POST['time'];
    $count = $_SESSION['count'];
    echo "course: ", $stream, "<br>";
    echo "semester: ", $semester, "<br>";
    echo "category: ", $category, "<br>";
    echo "count: ", $count, "<br>";

    $c = 0;
    while ($c <= $count) {
        $id = $_POST[$c];
        echo $c, " has value of : ", $id, ",<br>";
        if (isset($id)) {
            echo "Another id: ", $id, "<br>";
            $query = "insert into exam1 set studentid='$id', subjectname='$category', time='$time',dept='$stream', sem='$semester'";
            $con->query($query);
        }
        $c++;
    }
    header("location:first.php");
}
