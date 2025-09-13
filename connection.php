<?php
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