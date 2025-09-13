<?php
session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
	header("location:" .
		$_SESSION['base_url']
		. "student/index.php");
} else {
	include("db.php");

	if (isset($_GET['examid'])) {
		$examid = $_GET['examid'];
		$qry1 = "delete from exam_link where examid='$examid'";
		$rs = $con->query($qry1);
		header("location:viewTest.php");
	}
}
