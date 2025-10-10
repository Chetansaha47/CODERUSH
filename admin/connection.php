<?php
// $_SESSION['base_url'] = 'http://172.16.3.101/CODERUSH/';
$_SESSION['base_url'] = 'http://localhost/CODERUSH/';
$uploadDir = "/opt/lampp/htdocs/CODERUSH/";
date_default_timezone_set("Asia/Kolkata");
$servername = "localhost";
$user = "root";
$password = '';
$db = "coderush";
$conn = new PDO("mysql:host={$servername};dbname={$db};", $user, $password);
if ($conn) {
    // echo "Success";
} else {
    echo "I am a winner!!! I never give up...";
}
