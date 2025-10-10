<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include_once "connection.php";
  if ($category == "All") {
    $sel = "SELECT * FROM user_details where status='student' and v_type='v' order by admission_year DESC";
  } else {
    $sel = "SELECT * FROM user_details where status='student' and proglang='$category' and  v_type='v' order by admission_year DESC";
  }

  $query_run = mysqli_query($conn, $sel);
  $result_array = [];

  if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $row) {
      array_push($result_array, $row);
    }
    header('Content-type: application/json');
    echo json_encode($result_array);
  } else {
    echo $return = "<h4>No Record Found</h4>";
  }
}
