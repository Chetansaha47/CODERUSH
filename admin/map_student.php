<?php
include_once "connection.php";
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include("dashboard.php");
  //echo $_SESSION['user_id'];
?>
  <script language="javascript" src="function.js" type="text/javascript"></script>
  <title>MAP Student </title>
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">MAP Student</h4>
          </div>
        </div>



        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <form action="" method="post" style="text-align: left;">
                <div class="col-md-6">
                  <div class="form-group row">

                    <label for="examid" class="form-label">Select Exam Id</label>
                    <select class="form-control" name="exam" id="exam_id" onchange="getexamdetails()">
                      <option>Select One</option>
                      <?php
                      $sql = "SELECT * FROM exam_link where v_lock='v' group by examid";
                      $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                      if ($data > 0) {
                        foreach ($data as $row) {
                          $_SESSION['examid'] = $row['examid'];
                          $examid = $row['examid'];
                          //$id =$row['C_ID'];
                          //$_SESSION['c_id']
                      ?>
                          <option value="<?php echo $examid; ?>"><?php echo $examid; ?> </option>
                      <?php }
                      } ?>
                    </select>
                  </div>
                </div>


                <div class="col-md-6">
                  <div class="form-group row">
                    <label for="category" class="form-label">Select Stream</label><br>
                    <select class="form-control" name="category" id="stream" onchange="run1()">
                      <option>Select One</option>
                      <?php
                      $sql = "SELECT * FROM `tab_userprof` where v_lock='v' and user_type='student'  GROUP BY `dept`";
                      $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                      if ($data > 0) {
                        foreach ($data as $row) {
                          //$_SESSION['category']= $row['C_NAME'];
                          $dept = $row['dept'];
                          //$id =$row['C_ID'];
                          $_SESSION['year'] = $row['admission_year'];
                      ?>
                          <option value="<?php echo $dept; ?>"><?php echo $dept; ?> </option>
                      <?php }
                      } ?>
                      <option>All</option>
                    </select><br>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label for="category" class="form-label">Select Year</label><br>
                    <select class="form-control" name="category" id="Admyear" onchange="run2()">
                      <option>Select One</option>
                      <?php
                      $sql = "SELECT * FROM `tab_userprof` where v_lock='v' and user_type='student'  GROUP BY `admission_year`";
                      $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                      if ($data > 0) {
                        foreach ($data as $row) {
                          //$_SESSION['category']= $row['C_NAME'];
                          $year = $row['admission_year'];
                          //$id =$row['C_ID'];
                          //$_SESSION['c_id']
                      ?>
                          <option value="<?php echo $year; ?>"><?php echo $year; ?> </option>
                      <?php }
                      } ?>
                      <option>All</option>
                    </select><br>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <div id="results">
              <!-- All data will display here  -->
            </div>
          </div>
        </div>

      </div>
      <input type="hidden" name="level" id="exname" />
      <input type="hidden" name="level" id="dept" />
      <input type="hidden" name="level" id="admyr" />
      <div class="col-sm-6">
        <!-- <input type="button" id="submitFormData"  onclick="GetDataTeacher();" value="Set" class="btn btn-success" />-->
        <input type="button" onclick="GetStudentDetails()" class="btn btn-success" value="Get Record">
        <input type="button" class="btn btn-warning btn-fw" value="Save">
        <input class="btn btn-primary btn-fw" type='submit' name='submitAdd' value='Cancel' onclick='window.location.reload();'>
      </div>


      <div class="form-group">
        <div id="student">
          <!-- All data will display here  -->
        </div>
      </div>

    </div>
  </div>
  </div>
  </div>
  <script>
    function run1() {
      document.getElementById("dept").value = document.getElementById("stream").value;
      //var exam=document.getElementById("exam_id").value;
    }

    function run2() {
      document.getElementById("admyr").value = document.getElementById("Admyear").value;
      //var exam=document.getElementById("exam_id").value;
    }

    function GetStudentDetails() {
      function addslashes(str) {
        return (str + '').replace(/[\\"!'{&}#~`/(^+)@$*,-]/g, '\\$&').replace(/\u0000/g, '\\0');
      }
      // var cat = $("#cat_id").val();
      // var level = $("#dlevel").val();
      var syear = $("#admyr").val();
      var sdept = ($("#dept").val());
      eid = addslashes($("#exname").val());
      //var type = $("#ex_type").val();
      //  alert(syear);
      //  alert(sdept);
      //  alert(eid);
      if (eid != 'Select One') {
        $.post("get_stu_test.php", {
            syear: syear,
            sdept: sdept,
            sexam: eid
          },
          function(data) {
            //alert(type);
            $('#student').html(data);
            //alert(data);
            //$('#myForm')[0].reset();
            //window.location.href = "mcqinsert.php"
          });
      } else {
        alert('Some error occured, Please check input...');
      }
    }
  </script>
  <script>
    function getexamdetails() {
      document.getElementById("exname").value = document.getElementById("exam_id").value;
      var exam = document.getElementById("exam_id").value;
      exam = addslashes(exam);

      function addslashes(str) {
        return (str + '').replace(/[\\"!'{&}#~`/(^+)@$*,-]/g, '\\$&').replace(/\u0000/g, '\\0');
      }
      // var cat = $("#cat_id").val();
      // var level = $("#dlevel").val();
      // var eid;//=$("#Temp_exam_id").val();
      // var type=($("#exam_Type").val());
      // eid=addslashes($("#Temp_exam_id").val());
      // var type = $("#ex_type").val();
      //  alert(cat);
      //  alert(level);
      //alert(exam);

      $.post("pass_key.php", {
          exam_id: exam
          // dlevel: level
          // exam: eid,
          // etype: type
        },
        function(data) {
          //alert(type);
          $('#results').html(data);
          //alert(data);
          //$('#myForm')[0].reset();
          //window.location.href = "mcqinsert.php"
        });
    }

    function run() {
      //var exam=document.getElementById("exam_id").value;
      document.getElementById("Temp_exam_id").value = document.getElementById("exam_id").value;
      document.getElementById("exam_Type").disabled = false;
      $(document).ready(function() {
        // $('#exam_id').on('change', function(){
        var Temp_exam_id = $('#Temp_exam_id').val();
        // alert(Temp_exam_id);
        if (Temp_exam_id) {
          $.ajax({
            type: 'POST',
            url: 'pass_key.php',
            data: 'exam_id=' + Temp_exam_id,
            success: function(html) {
              $('#exam_Type').html(html);
              //$('#city').html('<option value="">Select state first</option>'); 
            }
          });
        } else {
          $('#exam_Type').html('<option value="">Select None</option>');
          //$('#city').html('<option value="">Select state first</option>'); 
        }
      });
      //})
    }
    //alert (exam);
    function run3() {
      //var exam=document.getElementById("exam_id").value;
      document.getElementById("ex_type").value = document.getElementById("exam_Type").value;
      //alert (exam);
    }
  </script>
<?php }
include("footer.php"); ?>