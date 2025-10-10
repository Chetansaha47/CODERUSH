<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
	if (!isset($_SESSION['admin_name'])) {
		header("location:index.php");
	}
	include("db.php");
	require_once 'SimpleXLSXGen.php';

	if (isset($_POST['excel'])) {
		$lineData = $_SESSION['lineData'];
		print_r($lineData);
		//$fileName = "Student-Exam-Data_" . date('Y-m-d') . ".xlsx"; 
		//$xlsx = Shuchkin\SimpleXLSXGen::fromArray($lineData);
		//$xlsx = CodexWorld\PhpXlsxGenerator::fromArray($lineData); 
		//$xlsx->downloadAs('data.xlsx');
	}
}
