<?php
session_start();
include_once "connection.php";

// print_r($_POST); die;

if (!empty($_POST)) {
	$studentname = trim($_POST['studentname']); 
	$dept = trim($_POST['dept'] ?? $_POST['depto']); 
	$year = trim($_POST['year']); 
	$classroll = trim($_POST['classroll']); 
	$uniroll = trim($_POST['uniroll']);
	$studentmail = trim($_POST['Emailid']); 
	$opass = $pass = trim($_POST['Password']);

	$numlength = strlen((string) $pass);

	if ($numlength < 5) 
	{
		echo -3;
		die;
	} 
	else if($studentmail == "" || $dept == ""|| $year == "" || $classroll == "" || $studentname == "") 
	{
		echo -2;
		die;
	} 
	else 
	{

		$pass = md5(base64_encode($pass));

		$qry1 = "SELECT * FROM tab_userprof WHERE email='$studentmail' or classroll='$classroll';";
		$res = $conn->query($qry1);
		$count = $res->rowCount();

		if ($count > 0) {
			echo -1;
			die;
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
					uniroll='$uniroll',email='$studentmail',pass='$pass',o_pass='$opass', user_type='student', v_lock='v'";

			try {
				$conn->query($qry1);
			} catch (Exception $e) {
				// echo $e->getMessage();
				echo "Error";
				die;
			}


			$qry1 = "INSERT INTO user_login SET id='$S_ID', uname='$studentmail', upass='$pass' , v_lock='v', user_type='student' ";

			try {
				$conn->query($qry1);
			} catch (Exception $e) {
				// echo $e->getMessage(); die;
				echo "Error";
				die;
			}

			if (!empty($_POST['category'])) {
				foreach ($_POST['category'] as $value) {
					$qry2 = "INSERT INTO category_student SET sid='$studentmail', cname='$value' ,cid=(SELECT C_ID FROM `tab_category` where `C_NAME`='$value')";

					try {
						$conn->query($qry2);
					} catch (Exception $e) {
						// echo $e->getMessage();
						echo "Error";
						die;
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
				echo "Error";
				die;
			}

			foreach ($res as $key => $value) {
				$_SESSION[$key] = $value;
			}

			echo 1;
			die;
		}

	}
}