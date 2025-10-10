<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
	include("db.php");

	if (isset($_SESSION['examcode'])) {
		$examcode = $_SESSION['examcode'];
	}
	if (isset($_SESSION['category'])) {
		$category = $_SESSION['category'];
	}
	if (isset($_POST['select_student'])) {
		if (empty($_POST['sample'])) {
			$_SESSION['status'] = "<span style='color:red'>Atleast One Student Should Select</span>";
			header("location:mapStudents.php");
		} else {
			$sample = $_POST['sample'];
			//print_r ($sample);
			//echo "<br>";
			//echo $sample[0]."<br>";
			//echo $examcode."<br>";
			//echo $category."<br>";
			$qry1 = "select * from user_details where studentmail in(";
			$length = count($sample);
			//echo $length;
			for ($i = 0; $i < $length; $i++) {
				$qry1 = $qry1 . "'$sample[$i]',";
			}
			$qry1 = substr($qry1, 0, -1);
			$qry1 = $qry1 . ")";
			//echo $qry1;

			$result = array();
			$testcode = array();
			$temp_testcode = '';
			$res = $con->query($qry1);
			$i = 0;
			while ($row = $res->fetch_assoc()) {
				$result[] = $row;
				//print_r($result)."<br>";
				$temp_testcode = $examcode;
				$temp_testcode = $temp_testcode . substr($result[$i]['uniroll'], -5);
				$testcode[] = $temp_testcode;
				$i++;
			}
			//echo "<br>";
			//echo $result[0]['studentmail'];
			//echo "<br>";
			//print_r($testcode);

			$len = count($testcode);
			//echo $len;
			//echo "<br>";

			$qry1 = "delete from test_link where examid='$examcode'";
			$con->query($qry1);
			for ($i = 0; $i < $len; $i++) {
				$studentid = $result[$i]['studentmail'];
				$qry1 =  "insert into test_link set examid ='$examcode', testcode='$testcode[$i]', studentid='$studentid', login_status=0, lock_status=0, completed=0";
				//echo $qry1."<br>";
				$res = $con->query($qry1);
			}
			header("location:mapStudents.php");
		}
	}
}
