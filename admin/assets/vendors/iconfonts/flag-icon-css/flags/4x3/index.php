<?php
session_start();

include "../../../../../../connection.php";

if( !isset($_SESSION['u_type']) ) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] == 'admin') {
  header("location:". $_SESSION['base_url'] ."admin/container.php");
} else {
    include "../../../../../../../ERROR/404.php";
    die;
}