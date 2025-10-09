<?php
include_once "connection.php";
session_start();

if (isset($_REQUEST['Q_id']) && isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 'teacher' || $_SESSION['user_type'] == 'admin')) {

    $Q_ID = trim($_REQUEST['Q_id']);

    $sql = "SELECT * FROM `tab_mcq` WHERE `Q_ID` = $Q_ID;";

    $result = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($result)) {

        $prev_img = $result[0]["img"];

        $C_ID = trim(preg_replace('/\s\s+/', '', $_REQUEST['CQ_id']));
        $U_ID = trim($_SESSION['email']);
        $Question = trim(preg_replace('/\'/', "\'", $_REQUEST['question']));

        $CODE = preg_replace('/\'/', "\'", $_REQUEST['code']) == " " ? '' : preg_replace('/\'/', "\'", $_REQUEST['code']);
        $ANS1 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans1']));
        $ANS2 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans2']));
        $ANS3 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans3']));
        $ANS4 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans4']));
        $CORRECT = trim(preg_replace('/\'/', "\'", $_REQUEST['correct']));
        $D_Level = trim(preg_replace('/\'/', "\'", $_REQUEST['dlevel']));
        $v_lock = 'v';
        $put_date = date("d/m/Y");
        $nameF = "";
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $uploadDir = "/opt/lampp/htdocs/CODERUSH/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $originalName = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $_FILES['photo']['name']);

            $nameF = "uploads_mcq/" . $_SESSION['user_id'] . "_" . time() . "_" . $originalName;

            $fileName = "$uploadDir$nameF";

            if ($prev_img != "" || !empty($prev_img) || $prev_img != null) {
                unlink("$uploadDir$prev_img");
            }

            $prev_img = $nameF;

            move_uploaded_file($_FILES['photo']['tmp_name'], $fileName);
        }

        $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
        $put_time = $put_time->format("H:i:s A");

        $sql = "UPDATE tab_mcq SET C_ID = $C_ID, D_Level = '$D_Level', Question = '$Question', code = '$CODE', ANS1 = '$ANS1', ANS2 = '$ANS2', ANS3 = '$ANS3', ANS4 = '$ANS4', CORRECT = '$CORRECT', img = '$prev_img'  WHERE `Q_ID` = $Q_ID;";

        if ($conn->query($sql)) {
            echo 1;
            die;
        }

        echo -1;
        die;

    }

    echo -2;
    die;

} else {
    echo "You are not allowed to access this file.";
    die;
}