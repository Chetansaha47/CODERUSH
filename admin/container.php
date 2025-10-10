<?php
session_start();
include_once "connection.php";
//$msg=$_SESSION['user_id'];
//echo "<script type='text/javascript'>alert('Container Page');</script>";
if (!isset($_SESSION['user_type'])) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  include 'dashboard.php';
  //$username = $_SESSION['role'];
  ?>
      <title>Admin Dashboard</title>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <!-- Page Title Header Starts-->
          <div class="row page-title-header">
            <div class="col-12">
              <div class="page-header">
                <h4 class="page-title">Admin Dashboard</h4>
              </div>
            </div>


          </div>
        </div>
      </div>
      </div>

      <script>
        window.addEventListener('pageshow', function (event) {
          if (event.persisted) {
            // Page loaded from bfcache, force a server-side check
            window.location.reload();
          }
        });
      </script>


  <?php include "footer.php";
} ?>