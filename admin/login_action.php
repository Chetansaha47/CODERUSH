<?php
session_start();
include_once "connection.php";

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:". $_SESSION['base_url'] ."admin/container.php");
} else {

	$mail = $_REQUEST['mail'];
	$pass = md5(base64_encode($_REQUEST['pass']));

	$sql = "SELECT * FROM `tab_userprof` WHERE email=:mail and pass=:pass and user_type='admin' and v_lock='v'";
	$data = $conn->prepare($sql);
	$data->bindparam(':mail', $mail);
	$data->bindparam(':pass', $pass);
	$exe = $data->execute();
	if ($exe) {
		if ($res = $data->fetch(PDO::FETCH_ASSOC)) {

			if (!empty($res['user_id'])) {
				foreach ($res as $r) {
					$_SESSION['client'] = $res['name'];
					$_SESSION['user_id'] = $res['user_id'];
					$_SESSION['email'] = $res['email'];
					$_SESSION['photo'] = $res['photo'];
					$_SESSION['user_type'] = $_SESSION['user_type'] = $res['user_type'];
				}
				//echo $_SESSION['user_id'];
				// echo $_SESSION['client'] ?? $_SESSION['name'];
				//echo "<script type='text/javascript'>alert($_SESSION[user_id]);</script>";
				echo "<script>window.location.href='container.php'</script>";
			}
		} else {
			echo "<script>alert('User Does Not Exists... Instead of Log-In. Please do Sign-In. Press Ok to Continue...')</script>";
			echo "<script>window.location.href='index.php'</script>";
		}
	} else {
		echo "<script>window.location.href='error.php'</script>";
	}
}