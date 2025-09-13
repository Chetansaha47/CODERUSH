<?php
session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
  header("location:" . $_SESSION['base_url'] . "student/index.php");
} else {
  include("dashboard.php");
?>
  <title>Admin Dashboard</title>
  <!-- partial -->
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Dashboard</h4>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  <?php include("footer.php") ?>

<?php } ?>