<?php
session_start();
if (!isset($_SESSION['u_type'])) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  include("connection.php");
  include("./Controller/AdminController.php");

  $ac = new AdminController();

  // print_r($_REQUEST); die;
  if ($_REQUEST['category'] != "Select One" && $_REQUEST['category'] != '') {
    try {
      //window.location.href = "exam_set.php?category="+c_name+"&exam_id="+exam_id+"&E_ID="+eid+"&TC_NAME="+test_type+"&NOQ="+ques+"&Duration="+time_due+"&Buffer="+buffer+"&Descript="+desc+"&E_Date="+E_Date+"&St_Time="+St_Time+"&En_Time="+En_Time;

      $category = $ac->getCatName($_REQUEST['category'], $conn);
      $exam_id = $_REQUEST['exam_id'];
      $v_lock = 'v';
      $E_ID = $_REQUEST['E_ID'];
      $TC_NAME = $_REQUEST['TC_NAME'];
      $NOQ = $_REQUEST["NOQ"];
      $Duration = $_REQUEST["Duration"];
      $Buffer = $_REQUEST["Buffer"];
      $Descript = $_REQUEST["Descript"];
      $E_Date = $_REQUEST["E_Date"];
      $St_Time = $_REQUEST['St_Time'];
      $En_Time = $_REQUEST["En_Time"];

      if ($St_Time >= $En_Time) {
        echo "<script>if(window.confirm('The Start time of the exam must be before End time!')){history.back();};</script>";
        exit();
      }

      if ($Duration <= $Buffer) {
        echo "<script>if(window.confirm('The buffer time must be less than total duration of the exam!')){history.back();};</script>";
        exit();
      }

      // echo $et - $st . "<br/>"; echo $Duration + $Buffer; die;

      // if ((int)$tf > $Duration + $Buffer || (int)$tf < $Duration + $Buffer) {
      //   echo "<script>if(window.confirm('The duration doesn\'t matches with the selected time span!')){history.back();};</script>";
      //   exit();
      // }

      //$your_date = date("yyyy-mm-ddd", strtotime($E_Date));
      $sql1 = "SELECT * FROM exam_link where examid='$exam_id' and TC_NAME='$TC_NAME' and v_lock='v'";
      // echo $sql1; die;
      // exit();
      $STH = $conn->prepare($sql1);
      $exe = $STH->execute();
      $result = $STH->fetch(PDO::FETCH_ASSOC);
      //echo "id-<br>".$E_ID, "examid-<br>".$exam_id,"type-<br>".$TC_NAME,"noq-<br>".$NOQ,"desc-<br>".$Descript,"date-<br>".$E_Date,"stime-<br>".$St_Time, "etime-<br>".$En_Time,"buffer-<br>".$Buffer,"durati-<br>".$Duration;
      if ($result) {
        echo "<script>if(window.confirm('Test already exists....')){history.back();};</script>";
        exit();
      } else {

        $sql = "INSERT INTO exam_link (id,	examid,	TC_NAME,	noquestions,	description,	examdate,	starttime,	endtime,	buffertime,	duration,	v_lock)
                         VALUES($E_ID, '$exam_id','$TC_NAME',$NOQ,'$Descript','$E_Date','$St_Time', '$En_Time',$Buffer,$Duration,'v')";
        // echo $sql;die; exit();
        $conn->query($sql);
        //       echo "<script>alert('Insert data successfully...')</script>";

        //       $sql="";
        echo "<script>if(window.confirm('Your data save Successfully... Thank You.')){window.location.href='adminsetexam.php';}</script>";
      }
    } catch (Exception $e) {
      echo 'Message: ' . $e->getMessage();
    }
  } else {
    echo "<script>alert('Hey missing category of test, please check....');history.back();</script>";
  }
}
