<option>Select One</option>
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
  if ($_REQUEST['exam_id'] != "Select Subject") {
    try {
      //window.location.href = "exam_set.php?category="+c_name+"&exam_id="+exam_id+"&E_ID="+eid+"&TC_NAME="+test_type+"&NOQ="+ques+"&Duration="+time_due+"&Buffer="+buffer+"&Descript="+desc+"&E_Date="+E_Date+"&St_Time="+St_Time+"&En_Time="+En_Time;

      $exam = $_REQUEST['exam_id'];

      $sql = "SELECT * FROM exam_link where v_lock='v' and examid='$exam'";
      $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
      if ($data > 0) {
        foreach ($data as $row) {
          //$_SESSION['category']= $row['C_NAME'];
          $category = $row['TC_NAME'];
          //$_SESSION['c_id']
          ?>
              <option value="<?php echo $category; ?>"><?php echo $category; ?> </option>
        <?php }
      } ?>


      <?php if (isset($result) && $result) {
        echo "<script>alert('Hey duplicate data....')</script>";
        exit();
      }
    } catch (Exception $e) {
      echo 'Message: ' . $e->getMessage();
    }
  } else {
    echo "<script>alert('Hey missing data please check....')</script>";
  }
}

?>