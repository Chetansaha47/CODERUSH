<?php
session_start();
include_once "connection.php";
$mail = $_REQUEST['mail'];
$pass = md5(base64_encode($_REQUEST['pass']));

$sql = "SELECT * FROM `tab_userprof` WHERE email=:mail and pass=:pass and user_type='student' and v_lock='v'";
$data = $conn->prepare($sql);
$data->bindparam(':mail', $mail);
$data->bindparam(':pass', $pass);
try {
	$exe = $data->execute();
	if ($exe) {
		$res = $data->fetch(PDO::FETCH_ASSOC);
		if (!empty($res)) {

			// print_r($res); die;	

			if (!empty($res['user_id'])) {
				foreach ($res as $key => $value) {
					$_SESSION[$key] = $value;
					// print_r($key . " -> " . $value);
					// echo "<br>";
				}

				// print_r($_SESSION); die;
				echo "<script>window.location.href='" . $_SESSION['base_url'] . "student/container.php'</script>";
			}
		} else {
			echo "<script>alert('User Does Not Exists... Instead of Log-In. Please do Sign-In. Press Ok to Continue...')</script>";
			echo "<script>window.location.href='index.php'</script>";
		}

	} else {
		echo "<script>window.location.href='" . $_SESSION['base_url'] . "ERROR/500.php'</script>";
	}
} catch (Exception $e) {
	// echo $e->getMessage(); die;
	echo "<script> alert('Server has got an issue while validating your data. Try again!'); history.back(); </script>";
}