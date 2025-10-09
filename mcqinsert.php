<?php
include_once "connection.php";
session_start();

// print_r($_REQUEST); die;

if (isset($_REQUEST['Q_id']) && isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 'teacher' || $_SESSION['user_type'] == 'admin')) {
  $C_ID = trim(preg_replace('/\s\s+/', '', $_REQUEST['CQ_id']));
  $U_ID = trim($_SESSION['email']);
  $Question = trim(preg_replace('/\'/', "\'", $_REQUEST['question']));

  $C_IDI = $conn->query("SELECT C_ID FROM tab_category WHERE C_NAME = '$C_ID';")->fetch(PDO::FETCH_ASSOC)['C_ID'];


  $CODE = preg_replace('/\'/', "\'", $_REQUEST['code']) == " " ? '' : preg_replace('/\'/', "\'", $_REQUEST['code']);


  $ANS1 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans1']));
  $ANS2 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans2']));
  $ANS3 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans3']));
  $ANS4 = trim(preg_replace('/\'/', "\'", $_REQUEST['ans4']));
  $CORRECT = trim(preg_replace('/\'/', "\'", $_REQUEST['correct']));
  $D_Level = trim(preg_replace('/\'/', "\'", $_REQUEST['level']));
  $v_lock = 'v';
  $put_date = date("d/m/Y");
  $nameF = "";
  if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $uploadDir = "/opt/lampp/htdocs/CODERUSH/";

    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }

    $originalName = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $_FILES['image']['name']);

    $nameF = "uploads_mcq/" . $_SESSION['user_id'] . "_" . time() . "_" . $originalName;

    $fileName = "$uploadDir$nameF";

    move_uploaded_file($_FILES['image']['tmp_name'], $fileName);
  }

  $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
  $put_time = $put_time->format("H:i:s A");
  $_SESSION['CODE'] = $CODE;

  $STH = $conn->prepare("select c_id from tab_category where c_name='$C_ID' and v_type='v'");
  $exe = $STH->execute();
  $result = $STH->fetch(PDO::FETCH_ASSOC);
  if ($result) {
    $c_id = $result['c_id'];
  } else {
    $Message = "Category is not selected....";
  }
  $STH = $conn->prepare("select user_id from tab_userprof where email='$U_ID' and user_type!='student' and v_lock='v'");
  $exe = $STH->execute();
  if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {
    if (!empty($result['user_id'])) {
      $U_ID = $result['user_id'];
    }
  }

  $sql = "SELECT * FROM tab_mcq WHERE Question = '$Question' AND C_ID = $C_IDI";

  // 2. Conditionally add the 'code' filter
  if (!empty($CODE)) {
    $sql .= " AND code = '$CODE'";
  }

  // 3. Add the answer checks to the query
  $sql .= " AND CORRECT IN ('$ANS1', '$ANS2', '$ANS3', '$ANS4')
          AND ANS1 IN ('$ANS1', '$ANS2', '$ANS3', '$ANS4')
          AND ANS2 IN ('$ANS1', '$ANS2', '$ANS3', '$ANS4')
          AND ANS3 IN ('$ANS1', '$ANS2', '$ANS3', '$ANS4')
          AND ANS4 IN ('$ANS1', '$ANS2', '$ANS3', '$ANS4');";

  $duplicate = $conn->query($sql)->rowCount();

  if ($duplicate > 0) {
    echo -2;
    die;
  } else {
    $sql = "INSERT INTO tab_mcq (C_ID,	U_ID, D_Level,	Question,	code, ANS1,	ANS2,	ANS3,	ANS4,	CORRECT,	v_lock,	put_date,	put_time, img) VALUES($c_id,$U_ID ,'$D_Level', '$Question','$CODE',	'$ANS1',	'$ANS2',	'$ANS3',	'$ANS4',	'$CORRECT',	'$v_lock',	'$put_date',	'$put_time', '$nameF')";
    // echo $sql; die;
    try {
      if ($conn->query($sql)) {
        echo 1;
        die;
      }
    } catch (PDOException $e) {
      echo $e->getMessage();
    }
    echo -1;
    die;
  }

} else {
  echo "You are not allowed to access this file.";
  die;
}