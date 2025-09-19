<?php
session_start();
include "connection.php";
try {
	if (isset($_POST['submit'])) {
		$studentname = trim($_POST['studentname']);
		$dept = 'CA';
		$year = trim($_POST['year']);
		$classroll = trim($_POST['collegeid']);
		$uniroll = trim($_POST['collegeid']);
		$studentmail = trim($_POST['Emailid']);
		$pass = trim($_POST['Password']);

		$numlength = strlen((string) $pass);
		//echo 'Length '.$numlength;
		if ($numlength < 5) {
			//echo 'Length '.$numlength;
			echo "<script>alert('Password must have atleast 5 charecters in it.'); history.back();</script>";
		} else if ($studentname == "" || $dept == "" || $classroll == "" || $studentmail == "") {
			echo "<script>alert('Please fill out all the mandatory filds!'); history.back(); </script>";
			die;
		} else {
			$qry1 = "SELECT * FROM tab_userprof WHERE (email='$studentmail' or classroll='$classroll' or uniroll='$uniroll');";

			$rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
			$count1 = count($rs);
			//echo 'count - '.$count;
			//echo 'mail ID- '.$studentmail;

			$qry2 = "SELECT * FROM `teacher_profile_req` WHERE (email='$studentmail' or classroll='$classroll' or uniroll='$uniroll') and user_type='teacher' and v_lock = 't';";

			$rs2 = $conn->query($qry2)->fetchAll(PDO::FETCH_BOTH);
			$count = count($rs2);

			$qry2 = "SELECT * FROM `user_login` WHERE uname='$studentmail';";

			$rs2 = $conn->query($qry2)->fetchAll(PDO::FETCH_BOTH);

			$count2 = count($rs2);

			if ($count >= 1) {
				echo "<script>alert('Your request is already pending for approval. You will be notified physically once it is approved. Please do not submit multiple requests.'); history.back();</script>";
				die;
			} else if ($count1 >= 1 || $count2 >= 1) {
				echo "<script>alert('Email or Employee I\'d already exist!'); history.back();</script>";
				die;
				//echo 'mail ID- '.$studentmail;
			} else {

				$cpass = md5(base64_encode($pass));

				$qry1 = "INSERT INTO `teacher_profile_req` (`name`, `dept`, `admission_year`, `classroll`, `uniroll`, `email`, `pass`, `user_type`, `v_lock`, `requested_time`, `o_pass`) VALUES ('$studentname', '$dept', '$year', '$classroll', '$uniroll', '$studentmail', '$cpass', 'teacher', 't', '" . date("Y-m-d H:i:s") . "', '$pass');";

				// echo $qry1; die;
				try {
					if ($conn->query($qry1)) {
						?>
								<html>

								<head>
									<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css"
										integrity="sha512-f8gN/IhfI+0E9Fc/LKtjVq4ywfhYAVeMGKsECzDUHcFJ5teVwvKTqizm+5a84FINhfrgdvjX8hEJbem2io1iTA=="
										crossorigin="anonymous" referrerpolicy="no-referrer" />

									<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.js"
										integrity="sha512-XVz1P4Cymt04puwm5OITPm5gylyyj5vkahvf64T8xlt/ybeTpz4oHqJVIeDtDoF5kSrXMOUmdYewE4JS/4RWAA=="
										crossorigin="anonymous" referrerpolicy="no-referrer"></script>
								</head>

								<body>

									<script>
										swal({ 'title': 'Request Sent!', 'text': "Your request [ ID - <?= $conn->lastInsertId(); ?> ]  for having a teacher's account in CODERUSH (by CA Department FIEM) has been sent to the organizational head successfully. You will be able to access your account once your request is verified and accepted by the head of the department. Thank You!", 'type': 'success' }, function () {
											window.location.href = "<?php echo $_SESSION['base_url']; ?>index.php";
										});
									</script>

								</body>

								</html>
						<?php
					} else {
						?>
								<html>

								<head>
									<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css"
										integrity="sha512-f8gN/IhfI+0E9Fc/LKtjVq4ywfhYAVeMGKsECzDUHcFJ5teVwvKTqizm+5a84FINhfrgdvjX8hEJbem2io1iTA=="
										crossorigin="anonymous" referrerpolicy="no-referrer" />

									<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.js"
										integrity="sha512-XVz1P4Cymt04puwm5OITPm5gylyyj5vkahvf64T8xlt/ybeTpz4oHqJVIeDtDoF5kSrXMOUmdYewE4JS/4RWAA=="
										crossorigin="anonymous" referrerpolicy="no-referrer"></script>
								</head>

								<body>

									<script>
										swal({ 'title': 'Technical Exception (2025A) Occured!', 'text': "We are sorry, due to some technical break through we cannot make you registered in our portal! Kindly try after some time...", 'type': 'error' }, () => {
											window.location.href = $_SESSION['base_url']."register.php";
										});
									</script>

								</body>

								</html>
						<?php
					}
				} catch (Exception $e) {
					// echo "" . $e->getMessage() . "";die;
					?>
							<html>

							<head>
								<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css"
									integrity="sha512-f8gN/IhfI+0E9Fc/LKtjVq4ywfhYAVeMGKsECzDUHcFJ5teVwvKTqizm+5a84FINhfrgdvjX8hEJbem2io1iTA=="
									crossorigin="anonymous" referrerpolicy="no-referrer" />

								<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.js"
									integrity="sha512-XVz1P4Cymt04puwm5OITPm5gylyyj5vkahvf64T8xlt/ybeTpz4oHqJVIeDtDoF5kSrXMOUmdYewE4JS/4RWAA=="
									crossorigin="anonymous" referrerpolicy="no-referrer"></script>
							</head>

							<body>

								<script>
									swal({ 'title': 'Technical Exception (2025B) Occured!', 'text': "We are sorry, due to some technical break through we cannot make you registered in our portal! Kindly try after some time...", 'type': 'error' }, () => {
										window.location.href = $_SESSION['base_url']."register.php";
									});
								</script>

							</body>

							</html>
					<?php
				}

			}

		}
	} else {
		echo "You are not allowed to interact with this page directly.";
		die;
	}
} catch (Exception $e) {
	echo "" . $e->getMessage() . "";
}