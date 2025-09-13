<?php
session_start();
// include("connection.php");
session_unset();
    unset($_SESSION['client']);
	unset($_SESSION['user_id']);
	unset($_SESSION['email']);
	unset($_SESSION['photo']);
header("location:index.php");
?>