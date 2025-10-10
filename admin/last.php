<?php
session_start();
include("db.php");
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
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
