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
  $category = $_POST["cid"];
  if ($_POST["cid"] == "All") {
    $sel = "SELECT * FROM tab_userprof where user_type='student' and v_lock='v' ";
  } else {
    $sel = "select a.*,b.cname from tab_userprof as a  inner join category_student as b on a.email=b.sid where b.cname='$category' and a.v_lock='v' and a.user_type='student' group by a.classroll";
  }
  //echo $sel;
?>
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <!-- <div class="col-md-6 grid-margin stretch-card">-->
        <div class="form-group">
          <div class="table-responsive">
            <form action="" method="post" enctype="multipart/form-data">

              <table id="tab_record" class="table">
                <thead class="thead-dark">
                  <tr>
                    <th scope="col">All<br><label><input type="checkbox" name="sample" id="select_all"></label></th>
                    <th scope="col">Class Roll</th>
                    <th scope="col">University Roll</th>
                    <th scope="col">Name</th>
                    <th scope="col">Department</th>
                    <th scope="col">Admission Year</th>
                    <th scope="col">Mail Id</th>
                    <th scope="col">Phone No.</th>
                  </tr>
                </thead>

                <?php
                //if(isset($_GET['data'])){
                //echo 
                // $sel=$_GET['data'];
                //echo $sel;
                $data = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
                if ($data > 0) {
                  //echo "<script>alert('Yes....');</script>";                         
                  foreach ($data as $row) {
                ?>
                    <tbody>
                      <div id="checkboxlist">
                        <tr>
                          <td><label><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['email']; ?>"></label></td>
                          <td><?php echo $row['classroll']; ?></td>
                          <td><?php echo $row['uniroll']; ?></td>
                          <td><?php echo $row['name']; ?></td>
                          <td><?php echo $row['dept']; ?></td>
                          <td><?php echo $row['admission_year']; ?></td>
                          <td><?php echo $row['email']; ?></td>
                          <td><?php echo $row['pass']; ?></td>
                        </tr>
                    </tbody>
                  <?php } ?>
              </table><br>
          </div>
          <input type="submit" name="submitrec" value="Submit">
        <?php     }
        ?>
        <script>
          $(document).ready(function() {
            $('#select_all').on('click', function() {
              if (this.checked) {
                $('.checkbox').each(function() {
                  this.checked = true;
                });
              } else {
                $('.checkbox').each(function() {
                  this.checked = false;
                });
              }
            });

            $('.checkbox').on('click', function() {
              if ($('.checkbox:checked').length == $('.checkbox').length) {
                $('#select_all').prop('checked', true);
              } else {
                $('#select_all').prop('checked', false);
              }
            });
          });
        </script>
        <!-- not done -->
      <?php }
    /*
    if(isset($_POST['submitrec'])){
            $e_name =  $_SESSION['exam_name'];
            $no_ques = $_SESSION['no_question'];
            $cat = $_SESSION['category'];
            $duration = $_SESSION['time'];
            $no_stu = sizeof($_POST['sample']);
            if(!empty($_POST['sample'])) {
              $ins="INSERT INTO exam_link (examname,category,noquestions,nostudents,duration,st) values ('$e_name','$cat',$no_ques,$no_stu,$duration,0)";
              $con->query($ins);


                foreach($_POST['sample'] as $value){
                  $ins="INSERT INTO test (stdid,testid) values ('$value','$e_name')";
                  $conn->query($ins);
                }
        
            }
        
        }*/
      ?>