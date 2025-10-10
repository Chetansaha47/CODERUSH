<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
	include_once "connection.php";
	if (isset($_GET['examid'])) {
		$examid = $_GET['examid'];
		$qry1 = "SELECT * from exam_link where examid='$examid'";
		//echo $qry1;
		$res = $conn->query($qry1);
		$count = $res->rowCount();
		//$row=$rs->fetch_assoc();
		//$rowcount = mysqli_num_rows($res);		
		if ($count > 0) {
			$row = $res->fetch(PDO::FETCH_ASSOC);
			echo $row['description'];
		}
	}
	//<Undefined variable: description in <b>C:\xampp\htdocs\CODERUSH\admin\viewMapStudents.php</b> on line <b>77</b><br />
}
