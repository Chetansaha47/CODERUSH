<?php
session_start();
include_once "connection.php";
if (!isset($_SESSION['user_type'])) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  include "dashboard.php";
  //echo $_SESSION['user_id'];
  ?>

      <title>Test Category </title>
      <div class="main-panel">
        <div class="content-wrapper">
          <!-- Page Title Header Starts-->
          <div class="row page-title-header">
            <div class="col-12">
              <div class="page-header">
                <h4 class="page-title">Set Test Category</h4>
              </div>
            </div>
          </div>





          <!--<label for="ename">Exam Id:</label><input type="text" name="ename" value="" required><br>-->

          <div class="col-md-6">
            <label for="ename" class="form-label">Exam Id</label>
            <input type="text" class="form-control" id="" name="ename" placeholder="Enter Exam Code" required>
          </div>
          <div class="col-md-6">
            <label for="no_ques" class="form-label">Number of Questions</label>
            <input type="text" class="form-control" id="" name="no_ques" placeholder="Enter Ammount of Questions" required>
          </div>
          <div class="col-md-6">
            <label for="time" class="form-label">Time Duration (In Minutes)</label>
            <input type="text" class="form-control" id="" name="time" placeholder="Enter Time Duration" required>
          </div>

          <!--<label for="no_ques">No. of Questions:</label><input type="text" name="no_ques" value="" required><br>-->
          <!--<label for="time">Time Duration:</label><input type="text" name="time" value="" required><br>-->


          <div class="col-md-6">
            <label for="category" class="form-label">Category</label><br>
            <select id="category" class="form-select form-control" name="category">
              <option selected>--SELECT HERE--</option>


              <!--<label for="sub_category">Subject Category:</label>
          <select name="category" id="category">
          <option>--SELECT HERE--</option>-->
            <?php
            $sel = "SELECT distinct category from question";
            $rs = $con->query($sel);
            while ($row = $rs->fetch_assoc()) {
              echo "<option value='" . $row['category'] . "'>" . $row['category'] . "</option>";
            } ?>
              <option value="all">All</option>
            </select><br>
          </div>
          <div class="col-md-12">
            <input type="submit" name="submit" value="Get Record" class="btn btn-primary">
          </div>

          <!--<input type="submit" name="submit" value="Get Record">-->
          </form>

        <?php
        if (isset($_POST['submit'])) {

          $exam_name = $_POST['ename'];
          $no_question = $_POST['no_ques'];
          $category = $_POST['category'];
          $time = $_POST['time'];

          $_SESSION['exam_name'] = $exam_name;
          $_SESSION['no_question'] = $no_question;
          $_SESSION['time'] = $time;
          $_SESSION['category'] = $category;
          echo "<h2> STUDENT RECORD</h2>";
          ?>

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
              if ($category == "all") {
                $sel = "SELECT * FROM user_details where status='student' order by admission_year DESC";
              } else {
                //$sel="SELECT * FROM user_details where status='student' and proglang='$category' order by admission_year DESC";
          
                $sel = "SELECT * FROM user_details INNER JOIN category_student ON user_details.studentmail=category_student.sid where status='student' and cname='$category' order by admission_year DESC";
              }
              $rs = $con->query($sel);
              while ($row = $rs->fetch_assoc()) {
                ?>
                  <tbody>
                    <div id="checkboxlist">
                      <tr>
                        <td><label><input type="checkbox" class="checkbox" name="sample[]"
                              value="<?php echo $row['studentmail']; ?>"></label></td>
                        <td><?php echo $row['classroll']; ?></td>
                        <td><?php echo $row['uniroll']; ?></td>
                        <td><?php echo $row['studentname']; ?></td>
                        <td><?php echo $row['dept']; ?></td>
                        <td><?php echo $row['admission_year']; ?></td>
                        <td><?php echo $row['studentmail']; ?></td>
                        <td><?php echo $row['phoneno']; ?></td>
                      </tr>
                  </tbody>
            <?php } ?>
              </table><br>
          </div>
          <input type="submit" name="submitrec" value="Submit">

          </form>
      <?php
        }
        if (isset($_POST['submitrec'])) {
          $e_name = $_SESSION['exam_name'];
          $no_ques = $_SESSION['no_question'];
          $cat = $_SESSION['category'];
          $duration = $_SESSION['time'];
          $no_stu = sizeof($_POST['sample']);
          $unlock = 0;
          if (!empty($_POST['sample'])) {
            // $ins="INSERT INTO exam_link (examid,noquestions,duration,un_loc) values ('$e_name',$no_ques,$duration,0)";
            $ins = "insert into exam_link set examid='$e_name',noquestions=$no_ques,duration=$duration, un_lock=$unlock";
            echo $ins . "<br>";
            $con->query($ins);

            foreach ($_POST['sample'] as $value) {
              $ins = "INSERT INTO test_link (examid,studentid,login_status,completed) values ('$e_name','$value',0,0)";
              echo $ins . "<br>";
              //$ins = "insert into test_link examid='$e_name',studentid='$value'";
              $con->query($ins);
            }
          }
        }


        ?>
      </div>
      </div>
      </div>

      </div><!-- /#wrapper -->

      <script>
        $(document).ready(function () {
          $('#select_all').on('click', function () {
            if (this.checked) {
              $('.checkbox').each(function () {
                this.checked = true;
              });
            } else {
              $('.checkbox').each(function () {
                this.checked = false;
              });
            }
          });

          $('.checkbox').on('click', function () {
            if ($('.checkbox:checked').length == $('.checkbox').length) {
              $('#select_all').prop('checked', true);
            } else {
              $('#select_all').prop('checked', false);
            }
          });
        });
      </script>
      </div>
      </div>
      </div>
      </div>
      </div>
  <?php include("footer.php");
} ?>