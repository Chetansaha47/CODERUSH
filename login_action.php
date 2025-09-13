<?php
session_start();
include("connection.php");
if (isset($_REQUEST['mail']) && !empty($_REQUEST['mail'])) {
	$mail = $_REQUEST['mail'];
	$cpass = md5(base64_encode($_REQUEST['pass']));
	$sql = "SELECT * FROM `user_login` WHERE `uname`='$mail';";
	$row = $conn->query($sql)->fetchALL(PDO::FETCH_ASSOC)[0];
	if (!empty($row)) {
		$pass = $row["upass"];
		$v_lock = $row["v_lock"];
		$u_type = $row["user_type"];
		switch ($u_type) {
			case 'teacher':
				switch ($v_lock) {
					case 'v':
						switch ($cpass) {
							case $pass:
								$sql = "SELECT * FROM `tab_userprof` WHERE email='$mail' and pass='$pass' and user_type='teacher' and  v_lock='v';";
								$data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
								if ($data) {
									foreach ($data as $res) {
										$_SESSION['client'] = $res['name'];
										$_SESSION['user_id'] = $res['user_id'];
										$_SESSION['email'] = $res['email'];
										$_SESSION['photo'] = $res['photo'];
										$_SESSION['user_type'] = $res['user_type'];
									}
									$image = "images\\" . $_SESSION['photo'];
									echo "<script>window.location.href='container.php'</script>";
								} else {
									echo "<script>alert('Your Credential is not available in main database! Contact DBA for furthur process.');window.location.reload();</script>";
								}
								break;
							default:
								echo "<script>alert('Invalid password!!! Enter correct password to proceed.'); history.back();</script>";
						}
						break;
					default:
						echo "<script>alert('Your account is blocked by admin! Contact admin for unblocking your account.'); window.location.reload();</script>";
				}
				break;

			default:
				echo "<script>alert('Your are not a valid user for this login interface! Please select your own login interface to continue.'); window.location.reload();</script>";
		}
	} else {
		echo "<script>alert('User not found!'); history.back();</script>";
	}
} else {
	session_unset();
	echo "<script>window.location.href='error.php'</script>";
	die;
}