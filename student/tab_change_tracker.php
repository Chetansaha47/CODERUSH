<?php 

session_start();


if (isset( $_SESSION["examid"]) && !empty($_SESSION["examid"])) {
    if (isset($_POST["action"]) && $_SESSION["action"] == "increment") {
        $_SESSION["ct"]++;
    } else {
        echo "Action is not valid";
        die;
    }
} else {
    echo "Exam is not started";
    die;
}