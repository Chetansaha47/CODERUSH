<?php
session_start();
// print_r($_SESSION); die;
//$msg=$_SESSION['user_id'];
//echo "<script type='text/javascript'>alert('Container Page');</script>";

if (isset($_SESSION['user_id'])) {
  //include_once("index.html");
  include("dashboard.php");
  //echo "<script type='text/javascript'>alert($_SESSION[user_id]);</script>";
  //exit;
} else {
  header('location:index.php');
  //$username = $_SESSION['role'];
}
?>
<title>Student Dashboard</title>
<!-- partial -->
<div class="has-bg-img bg-purple bg-blend-multiply">

  <img class="bg-img" src="images/coderush1.jpg" width="130%" hight="50%" alt="...">
</div>
</div>
</div>
</div>
</div>

<?php
//////////////////////////////////
$_SESSION['student'] = "on";
$_SESSION['editprofile'] = "on";
$_SESSION['marks'] = "on";
$_SESSION['question'] = "off";
$_SESSION['exittest'] = "off";
//////////////////////////////////

?>
<?php include("footer.php") ?>