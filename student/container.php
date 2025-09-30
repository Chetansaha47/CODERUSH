<?php
session_start();
// print_r($_SESSION); die;
//$msg=$_SESSION['user_id'];
//echo "<script type='text/javascript'>alert('Container Page');</script>";
if (isset($_SESSION["examid"]) && !empty($_SESSION["examid"])) {
  header("location: question_each.php?Qno=" . base64_encode(0));
}

if (isset($_SESSION['user_id'])) {
  //include_once("index.html");
  include "dashboard.php";
  //echo "<script type='text/javascript'>alert($_SESSION[user_id]);</script>";
  //exit;
} else {
  header('location:index.php');
  //$username = $_SESSION['role'];
}
?>
<title>Student Dashboard</title>

<script>
  localStorage.clear();
</script>
<!-- partial -->

<div class="main-panel">
  <div class="content-wrapper"></div>

  <?php
  include "footer.php";
  ?>

</div>

<?php
//////////////////////////////////
$_SESSION['student'] = "on";
$_SESSION['editprofile'] = "on";
$_SESSION['marks'] = "on";
$_SESSION['question'] = "off";
$_SESSION['exittest'] = "off";
//////////////////////////////////