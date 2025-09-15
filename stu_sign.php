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
			$qry1 = "SELECT * FROM tab_userprof WHERE (email='$studentmail' or classroll='$classroll' or uniroll='$uniroll') and user_type='teacher' and v_lock='v'";

			$rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
			$count = count($rs);
			//echo 'count - '.$count;
			//echo 'mail ID- '.$studentmail;

			$qry2 = "SELECT * FROM `teacher_profile_req` WHERE (email='$studentmail' or classroll='$classroll' or uniroll='$uniroll') and user_type='teacher' and v_lock = 't';";

			$rs2 = $conn->query($qry2)->fetchAll(PDO::FETCH_BOTH);
			$count2 = count($rs2);

			if($count2 >= 1){
				echo "<script>alert('Your request is already pending for approval. You will be notified physically once it is approved. Please do not submit multiple requests.'); history.back();</script>";
				die;
			} else if ($count >= 1) {
				echo "<script>alert('Email or Employee I\'d already exist!'); history.back();</script>";
				die;
				//echo 'mail ID- '.$studentmail;
			} else {
				// $STH = $conn->prepare("SELECT count(*)+1 as 'ID' FROM tab_userprof where v_lock='v' ");
				// $exe = $STH->execute();
				// if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {

				// 	if (!empty($result['ID'])) {
				// 		$_SESSION['S_id'] = $result['ID'];
				// 		//$_SESSION['Q_id']; 

				// 	}
				// 	$S_ID = $_SESSION['S_id'];
				// }
				//echo 'ID- '.$S_ID;
				// $S_ID = $_SESSION['S_id'];
				$cpass = md5(base64_encode($pass));

				// $qry1 = "INSERT INTO `tab_userprof` (`user_id`, `name`, `dept`, `admission_year`, `classroll`, `uniroll`, `email`, `pass`, `user_type`, `v_lock`) VALUES ('$S_ID', '$studentname', '$dept', '$year', '$classroll', '$uniroll', '$studentmail', '$cpass', 'teacher', 'v');";

				$qry1 = "INSERT INTO `teacher_profile_req` (`name`, `dept`, `admission_year`, `classroll`, `uniroll`, `email`, `pass`, `user_type`, `v_lock`, `requested_time`, `o_pass`) VALUES ('$studentname', '$dept', '$year', '$classroll', '$uniroll', '$studentmail', '$cpass', 'teacher', 't', '" . date("Y-m-d H:i:s") . "', '$pass');";
				
				// echo $qry1; die;
				try{
					if ($conn->query($qry1)) {
						//echo "<script>alert('step 1');</script>";
						// $qry1 = "INSERT INTO user_login SET id='$S_ID', uname='$studentmail', upass='$cpass' , v_lock='v', user_type='teacher'";

						// if ($conn->query($qry1)) {
							//echo "<script>alert('step 2');</script>";

							// $sql = "SELECT * FROM tab_userprof WHERE user_id='$S_ID';";

							// $data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

							// // print_r($data);die;
							// foreach ($data as $res) {
							// 	$_SESSION['client'] = $res['name'];
							// 	$_SESSION['user_id'] = $res['user_id'];
							// 	$_SESSION['email'] = $res['email'];
							// 	$_SESSION['photo'] = $res['photo'];
							// 	$_SESSION['user_type'] = $res['user_type'];
							// }

							// foreach ($_POST['category'] as $value) {
							// 	$qry2 = "INSERT INTO category_student SET sid='$studentmail', cname='$value' ,cid=(SELECT C_ID FROM `tab_category` where `C_NAME`='$value' and v_type='v')";
							// 	$conn->query($qry2);
							// 	// echo "<br>".$qry2;
							// }

							// $_SESSION['email'] = $studentmail;

							?>
							<!-- <html>

							<head>
								<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css"
									integrity="sha512-f8gN/IhfI+0E9Fc/LKtjVq4ywfhYAVeMGKsECzDUHcFJ5teVwvKTqizm+5a84FINhfrgdvjX8hEJbem2io1iTA=="
									crossorigin="anonymous" referrerpolicy="no-referrer" />

								<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.js"
									integrity="sha512-XVz1P4Cymt04puwm5OITPm5gylyyj5vkahvf64T8xlt/ybeTpz4oHqJVIeDtDoF5kSrXMOUmdYewE4JS/4RWAA=="
									crossorigin="anonymous" referrerpolicy="no-referrer"></script>
							</head>

							<body>
								<script>swal({ 'title': 'You are Registered!', 'text': 'Registration Completed Successfully!', 'type': 'success' }, function () {
										window.location.href = "http://localhost/CODERUSH/container.php"
									}); </script>
							</body>

							</html> -->
							<?php
						// } else {
							// $qry = "DELETE FROM tab_userprof WHERE user_id='$S_ID';";
							// echo $qry;die();
							// $conn->prepare($qry)->execute();

							?>
							<!-- <html>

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
									swal({ 'title': 'Technical Exception Occured!', 'text': "We are sorry, due to some technical break through we cannot make you registered in our portal! Kindly try after some time...", 'type': 'error' }, () => {
										window.location.href = "http://localhost/CODERUSH/register.php";
									});
								</script>

							</body>

							</html> -->
							<?php
						// }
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
									swal({ 'title': 'Request Sent!', 'text': "Your request [ ID - <?= $conn->lastInsertId(); ?> ]  for having a teacher's account in CODERUSH (by CA Department FIEM) has been sent to the organizational head successfully. You will be able to access your account once your request is verified and accepted by the head of the department. Thank You!", 'type': 'success' }, () => {
										window.location.href = "http://localhost/CODERUSH/index.php";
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
										window.location.href = "http://localhost/CODERUSH/register.php";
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
									window.location.href = "http://localhost/CODERUSH/register.php";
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