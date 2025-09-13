<?php
session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
	header("location:../student/index.php");
} else {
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
