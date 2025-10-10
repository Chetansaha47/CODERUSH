<?php
session_start();
// include_once "connection.php";
session_unset();


header("location:index.php");


// $_SESSION["base_url"] = 'http://172.16.3.101/CODERUSH/';
$_SESSION['base_url'] = 'http://localhost/CODERUSH/';

header("location:".$_SESSION['base_url']."index.php");
