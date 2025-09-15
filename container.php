<?php
$session = session_id();
if (empty($session)) {
  session_start();
  //echo 'session..';
}
// print_r($_SESSION); die;
if (isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 'teacher' || $_SESSION['user_type'] == 'admin')){
  include "dashboard.php";
}
else if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  //echo 'My session..';
  header("location:http://localhost/CODERUSH/student/container.php") ;
  exit();
  //echo $_SESSION['user_id'];
} 
else {
  header("location:http://localhost/CODERUSH/student/index.php");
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
</div>
</div>
<?php include("footer.php") ?>