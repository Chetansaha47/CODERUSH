<?php
session_start();
include_once "connection.php";
if (!isset($_SESSION['user_type'])) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  $id = $_REQUEST['id'] ?? "";
  $tag = $_REQUEST['tag'] ?? "";

  $put_date = date("d/m/Y");
  $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
  $put_time = $put_time->format("H:i:s A");
  switch ($tag) {
    case 'delete':
      if ($id == "") {
        echo -1;
        exit();
      }
      $query = "update tab_testcat set v_type='d' WHERE TC_ID=$id";
      //echo $query;
      if ($conn->query($query)) {
        echo 1;
        exit();
      } else {
        echo -1;
        die;
      }
    case 'update':
      if ($id == "") {
        echo -1;
        die;
      }
      $name = preg_replace('/\'/', "\'", $_REQUEST['tname']);
      $desc = preg_replace('/\'/', "\'", $_REQUEST['tdesc']);

      if($name == ""){
        echo -1;
        die;
      }

      $query = "UPDATE `tab_testcat` SET `TC_NAME`='$name',`Description`='$desc',`put_date`='$put_date',`put_time`='$put_time' WHERE  TC_ID=$id";
      if($conn->query($query)){
        echo 1;
        die;
      } else {
        echo -1;
        die;
      }
    default:
      echo -1;
      break;
  }
  exit();
}