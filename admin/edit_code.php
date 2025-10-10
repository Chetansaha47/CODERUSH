<?php
session_start();
include_once "connection.php";
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  //echo $_REQUEST['Q_id'];
  if (isset($_REQUEST['Q_id'])) {
    /*  
                //$Q_ID =$_SESSION['Q_id'];
                //echo   $_SESSION['Q_id'];
               /* $C_ID=1;
                $U_ID=$_SESSION['user_id'];
                $Question=$_POST['question'];	
                $CODE='<pre>'.$_POST['code'].'</pre>';
                $ANS1=$_POST['ans1'];	
                $ANS2=$_POST['ans2'];
                $ANS3=$_POST['ans3'];	
                $ANS4=$_POST['ans4'];	
                $CORRECT=$_POST['correct'];	
                $v_lock='v';	
                $put_date=$_SESSION['date'];	
                $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata')); 
                //echo $dateTime->format("d/m/y  H:i A");
                $put_time=$put_time->format("H:i:s A");
                try {
                    $sql1="update tab_mcq set v_lock='e' WHERE Q_ID=".$Q_ID."";
                    //echo "<br>".$sql1;//"<script>alert($sql1)</script>";
                    $conn->query($sql1);
                    $sql="INSERT INTO tab_mcq (Q_ID,	C_ID,	U_ID,	Question,	code, ANS1,	ANS2,	ANS3,	ANS4,	CORRECT,	v_lock,	put_date,	put_time)
                    VALUES($Q_ID, $C_ID,	$U_ID, '$Question',' $CODE',	'$ANS1',	'$ANS2',	'$ANS3',	'$ANS4',	'$CORRECT',	'$v_lock',	'$put_date',	'$put_time')";
                    //echo '<br>value '.$Q_ID.'<br>';
                    //echo $sql;
                    $conn->query($sql);
                    $Message = "Update data successfully...";
                    //echo $Message;
                    header("location:quizedit.php?Message={$Message}");
                 }
                 catch(Exception $e) {
                    $Message = 'Message: ' .$e->getMessage();
                    //echo $Message;
                    header("location:quizedit.php?Message={$Message}");
                  }
            }
        else
              {
                
                $Message= "Error occure ...";
                header("location:quizedit.php?Message={$Message}");
              }  //echo "Insert data successfully...";

                //header("Location:quizedit.php");
                //exit();*/

    $Q_ID = trim($_REQUEST['Q_id']);
    $C_ID = trim($_REQUEST['c_id']);
    $U_ID = trim($_REQUEST['uid']);
    $Question = trim($_REQUEST['question']);
    $CODE = $_REQUEST['code'] ?? 'none';
    $ANS1 = trim($_REQUEST['ans1']);
    $ANS2 = trim($_REQUEST['ans2']);
    $ANS3 = trim($_REQUEST['ans3']);
    $ANS4 = trim($_REQUEST['ans4']);
    $CORRECT = trim($_REQUEST['correct']);
    $D_Level = $_REQUEST['level'];
    $v_lock = 'v';
    $put_date = date("d/m/Y");
    //echo "<script>alert( $put_date)</script>";
    $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    //echo $dateTime->format("d/m/y  H:i A");
    $put_time = $put_time->format("H:i:s A");

    // echo "<br>".$C_ID;
    // echo "<br>".$U_ID;
    // echo "<br>".$Question;
    // echo "<br>".$CODE;
    // echo "<br>".$ANS1;
    // echo "<br>".$ANS2;
    // echo "<br>".$ANS3;
    // echo "<br>". $ANS4;	
    // echo  "<br>".$CORRECT;	
    // echo "<br>".$v_lock;;	
    // echo "<br>".$put_date;
    // echo  "<br>".$put_time;

    $sql1 = "update tab_mcq set v_lock='e' WHERE Q_ID=" . $Q_ID . "";
    //echo "<br>".$sql1;
    // echo "<script>alert($sql1)</script>";
    $conn->query($sql1);
    $sql = "UPDATE  tab_mcq  SET C_ID=$C_ID,U_ID=$U_ID ,D_Level='$D_Level', Question='$Question',CODE='$CODE',	ANS1='$ANS1',	ANS2='$ANS2',	ANS3='$ANS3',	ANS4='$ANS4',	CORRECT='$CORRECT',	v_lock='$v_lock',	put_date='$put_date',	put_time='$put_time' WHERE Q_ID=$Q_ID;";
    //echo "<br>".$sql;
    //mysqli_query($conn, $sql)
    if ($conn->query($sql)) {
      echo "<script>if(confirm('MCQ Updated Successfully!')){window.location.href='quizedit.php';}</script>";
    } else {
      echo "<script>if(confirm('MCQ Cannot be Updated!')){history.back();}</script>";
    }
    // $message = 'ok';


    die;
    // header("Location:quizedit.php");
    //exit();
  }
}
