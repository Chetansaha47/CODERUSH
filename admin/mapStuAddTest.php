<?php session_start();
include_once "connection.php";
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
	try{
		if (isset($_POST['save_student'])) {
			$exam_id = preg_replace('/\'/', "\'", $_SESSION['examid']);
			$email = $_SESSION['user_id'];
			$e_type = preg_replace('/\'/', "\'", $_SESSION["E_Type"]);
		}

		if (empty($_POST['sample'])) {
			echo -1;
			die;
		} else {
			$sample = explode(',', $_POST['sample']);

			$qry1 = "select * from tab_userprof where email in(";
			$length = count($sample);
			for ($i = 0; $i < $length; $i++) {
				$qry1 .= "'$sample[$i]',";
			}
			$qry1 = substr($qry1, 0, -1);
			$qry1 .= ")";

			$result = [];
			$testcode = [];
			$temp_testcode = '';
			$res = $conn->query($qry1);
			$res = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
			$i = 0;
			foreach ($res as $row) {
				$result[] = $row;
				$temp_testcode = $result[$i]['classroll'];
				$testcode[] = $temp_testcode;
				$i++;
			}
			$len = count($testcode);
			for ($i = 0; $i < $len; $i++) {
				$semail = $result[$i]['email'];
				$qry1 =  "insert into test_link set examid ='$exam_id', E_Type='$e_type', testcode='$testcode[$i]', studentid='$semail', login_status=0, lock_status=0, completed=0";
				$res = $conn->query($qry1);
			}
			echo 1;
			die;
		}
	}catch(Exception $e){
		echo $e->getMessage();
		die;
	}
}
