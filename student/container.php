<?php
session_start();

if (isset($_SESSION['examid']) && !empty($_SESSION['examid']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] == "student") {
	header("location: " . $_SESSION['base_url'] . "student/question_each.php?Qno=" . base64_encode(0));
	die;
}

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
	include 'dashboard.php';
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  header("location:" . $_SESSION['base_url'] . "teacher/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "teacher/editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
  header("location:index.php");
  exit();
}
?>
<title>Student Dashboard</title>

<script>
	localStorage.clear();
</script>
<!-- partial -->

<div class="main-panel">
  <div class="content-wrapper"></div>

  <script>
    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        // Page loaded from bfcache, force a server-side check
        window.location.reload();
      }
    });
  </script>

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