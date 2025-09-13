<?php
session_start();
// include("connection.php");
//$_SESSION['user_id']=null;
session_unset();
header("location:index.php");
