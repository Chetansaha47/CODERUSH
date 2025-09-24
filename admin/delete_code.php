<?php
session_start();
if (!isset($_SESSION['u_type'])) {
  header($_SESSION['base_url'] . 'student/index.php');
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  include "connection.php";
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
        echo "
        <script>
          if(window.confirm('Test Category ID Unavailable!')){
            window.location.href='test_catedit.php';
          }
        </script>";
        exit();
      }
      $name = $_REQUEST['tname'];
      $desc = $_REQUEST['tdesc'];
      $query = "UPDATE `tab_testcat` SET `TC_NAME`='$name',`Description`='$desc',`put_date`='$put_date',`put_time`='$put_time' WHERE  TC_ID=$id";
      $conn->query($query);
      //echo $query;
      echo "<script>if(window.confirm('Test Category Updated Successfully!')){
        window.location.href='test_catedit.php';
      }</script>";
      break;
    default:
      echo "<script>if(window.confirm('The request you are trying to make is unavailable! Try again later...')){
        window.location.href='test_catedit.php';
      }</script>";
      break;
  }
  exit();
}