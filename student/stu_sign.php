<?php
session_start();
include "connection.php";

if (isset($_POST['submit'])) {
	$studentname = trim($_POST['studentname']);
	$dept = trim($_POST['dept']);
	$year = trim($_POST['year']);
	$classroll = trim($_POST['classroll']);
	$uniroll = trim($_POST['uniroll']);
	$studentmail = trim($_POST['Emailid']);
	$pass = trim($_POST['Password']);

	$numlength = strlen((string) $pass);

	if ($numlength < 5) {
		echo "<script>alert('Password must have atleast 5 charecters in it.'); history.back();</script>";
	} else if($studentmail == "" || $dept == ""|| $year == "" || $classroll == "" || $uniroll == ""	|| $studentname == "") {
		echo "<script>alert('Please fill out all the mandatory filds!'); history.back();</script>";
	} else {

		$pass = md5(base64_encode($pass));

		$qry1 = "SELECT * FROM tab_userprof WHERE email='$studentmail' or classroll='$classroll' or uniroll='$uniroll'";
		$res = $conn->query($qry1);
		$count = $res->rowCount();

		if ($count > 0) {
			echo "<script>window.location.href = 'http://localhost/CODERUSH/student/index.php'; alert('Email or College Id Already Exist');</script>";
		} else {
			$STH = $conn->prepare("SELECT count(*)+1 as 'ID' FROM tab_userprof where v_lock='v'");
			$exe = $STH->execute();
			if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {

				if (!empty($result['ID'])) {
					$_SESSION['S_id'] = $result['ID'];
				}
				$S_ID = $_SESSION['S_id'];
			}

			$qry1 = "INSERT INTO tab_userprof SET user_id='$S_ID', name='$studentname', dept='$dept', admission_year='$year', classroll='$classroll', 
					uniroll='$uniroll',email='$studentmail',pass='$pass', user_type='student', v_lock='v'";

			try {
				$conn->query($qry1);
			} catch (Exception $e) {
				// echo $e->getMessage();
				echo "<script> alert('Server has got an issue while validating your data. Try again!'); history.back(); </script>";
			}




			$qry1 = "INSERT INTO user_login SET id='$S_ID', uname='$studentmail', upass='$pass' , v_lock='v', user_type='student' ";

			try {
				$conn->query($qry1);
			} catch (Exception $e) {
				// echo $e->getMessage(); die;
				echo "<script> alert('Server has got an issue while validating your data. Try again!'); history.back(); </script>";
			}

			if (!empty($_POST['category'])) {
				foreach ($_POST['category'] as $value) {
					$qry2 = "INSERT INTO category_student SET sid='$studentmail', cname='$value' ,cid=(SELECT C_ID FROM `tab_category` where `C_NAME`='$value')";

					try {
						$conn->query($qry2);
					} catch (Exception $e) {
						// echo $e->getMessage();
						echo "<script> alert('Server has got an issue while validating your data. Try again!'); history.back(); </script>";
					}
				}
			}


			$qry2 = "SELECT * FROM `tab_userprof` WHERE `email`='$studentmail' and `uniroll` = '$uniroll' and `classroll` = '$classroll';";

			$res = [

			];

			try {
				$res = $conn->query($qry2)->fetchAll(PDO::FETCH_ASSOC)[0];
			} catch (Exception $e) {
				// echo $e->getMessage();
				echo "<script> alert('Server has got an issue while validating your data. Try again!'); history.back(); </script>";
			}

			foreach ($res as $key => $value) {
				$_SESSION[$key] = $value;
			}

			echo "<script>alert('Registration Completed Successfully'); window.location.href = 'http://localhost/CODERUSH/student/container.php'; </script>";
		}

	}
}
?>