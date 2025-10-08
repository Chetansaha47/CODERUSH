<?php
$session = session_id();
if (empty($session)) {
  session_start();
  //echo 'session..';
}
// print_r($_SESSION); die;
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1){
  include "dashboard.php";
}
else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:".$_SESSION['base_url']."editprofile.php");
}
else if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  //echo 'My session..';
  header("location:".$_SESSION['base_url']."student/container.php") ;
  exit();
  //echo $_SESSION['user_id'];
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:".$_SESSION['base_url']."admin/container.php");
  exit();
}
else {
  header("location:".$_SESSION['base_url']."student/index.php");
  exit();
} 
//include("dashboard.php");

?>

<title>Teacher Dashboard</title>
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

  <script>
    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        // Page loaded from bfcache, force a server-side check
        window.location.reload();
      }
    });
  </script>

  <?php include "footer.php"; ?>
</div>
</div>