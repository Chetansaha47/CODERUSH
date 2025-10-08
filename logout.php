<?php
session_start();
// include("connection.php");
session_unset();


header("location:index.php");


$_SESSION["base_url"] = "http://localhost/CODERUSH/";

header("location:".$_SESSION['base_url']."index.php");
