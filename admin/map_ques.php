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
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <title>Question Management</title>
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Question Management</h4>
          </div>
        </div>

        <form action="" method="post" class="row g-3" style="text-align: left;">
          <div class="col-md-3">
            <label for="examid" class="form-label">Select Exam Id</label>
            <select class="form-control" name="exam" id="exam_id" onchange="run()">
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

            </select><br>
          </div>
          <div class="col-md-3">
            <label for="examid" class="form-label">Exam Type</label>
            <select class="form-control" name="type" id="exam_Type" disabled onchange="run3()">
              <option>Select One</option>
              <?php
              /* if(isset( $_GET['Temp_exam_id'])){
                      $exam= $_GET['Temp_exam_id'];
                        $sql= "SELECT * FROM exam_link where v_lock='v' and examid='$exam' group by examid" ;
                        echo $sql;
                        $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                        if($data > 0)
                          {                                         
                          foreach($data as $row){
                              //$_SESSION['examid']= $row['examid'];
                              $examtype= $row['TC_NAME'];
                              //$id =$row['C_ID'];
                              //$_SESSION['c_id']*/
              ?>
              <!--<option value="<?php // echo $examtype; 
                                  ?>"><?php //echo $examtype; 
                                      ?> </option>-->
              <?php //}}}
              ?>

            </select><br>
          </div>
          <div class="col-md-3">
            <label for="category" class="form-label">Select Subject</label><br>
            <select class="form-control" name="category" id="cat_id" onchange="run1()">
              <option>Select One</option>
              <?php
              $sql = "SELECT * FROM tab_category where v_type='v' GROUP BY C_NAME";
              $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
              if ($data > 0) {
                foreach ($data as $row) {
                  //$_SESSION['category']= $row['C_NAME'];
                  $category = $row['C_NAME'];
                  $id = $row['C_ID'];
                  //$_SESSION['c_id']
              ?>
                  <option value="<?php echo $category; ?>"><?php echo $category; ?> </option>
              <?php }
              } ?>
              <option>All</option>
            </select><br>
          </div>
          <input type="hidden" id="selcat" name="cat" />
          <input type="hidden" id="Temp_exam_id" />
          <input type="hidden" id="ex_type" />
          <script>
            function run1() {
              document.getElementById("selcat").value = document.getElementById("cat_id").value;
            }

            function run2() {
              document.getElementById("dlevelx").value = document.getElementById("dlevel").value;
            }

            function run() {
              //var exam=document.getElementById("exam_id").value;
              document.getElementById("Temp_exam_id").value = document.getElementById("exam_id").value;
              document.getElementById("exam_Type").disabled = false;
              $(document).ready(function() {
                // $('#exam_id').on('change', function(){
                var Temp_exam_id = $('#Temp_exam_id').val();
                // alert(Temp_exam_id);
                if (Temp_exam_id != '') {
                  $.ajax({
                    type: 'POST',
                    url: 'ajaxDataTestType.php',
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
          <div class="col-sm-3">
            <label for="level" class="form-label">Select Difficulty Level</label>

            <select class="form-control" id="dlevel" name="year[]" onchange="run2()">
              <option>Select One</option>
              <?php
              //include_once "connection.php";
              $sql = "SELECT D_Level, CASE WHEN D_Level='E' THEN 'Easy' WHEN D_Level='M' THEN 'Medium' WHEN D_Level='H' then 'Hard' else 'All' END AS level from tab_mcq where v_lock='v' group BY `D_Level` ";
              $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
              if ($data > 0) {
                foreach ($data as $row) {
                  $d_level = $row['level'];

              ?>
                  <option value="<?php echo $d_level; ?>"><?php echo $d_level; ?> </option>
              <?php
                }
              }    ?>

            </select>
          </div>
      </div>
      <input type="hidden" name="level" id="dlevelx" />


      <!--<button type="submit" class="btn btn-success mr-2" name="insert" value="submit">Submit</button>-->


      <div class="form-group row">

        <div class="col-sm-3">
          <!-- <input type="button" id="submitFormData"  onclick="GetDataTeacher();" value="Set" class="btn btn-success" />-->
          <input type="button" onclick="GetQuestionDetails()" class="btn btn-success" value="Get Record">
          <button class="btn btn-primary btn-fw" name="reset" value="Reset">Cancel</button>
        </div>
      </div>
      </form>

      <div id="results">
        <!-- All data will display here  -->
      </div>

    </div>
  </div>
  </div>
  </div>
  </div>
  </div>
  </div>
  <script>
    function GetQuestionDetails() {
      function addslashes(str) {
        return (str + '').replace(/[\\"!'{&}#~`/(^+)@$*,-]/g, '\\$&').replace(/\u0000/g, '\\0');
      }
      var cat = $("#cat_id").val();
      var level = $("#dlevel").val();
      var eid; //=$("#Temp_exam_id").val();
      var type = ($("#exam_Type").val());
      eid = addslashes($("#Temp_exam_id").val());
      var type = $("#ex_type").val();
      //  alert(cat);
      //  alert(level);
      //alert(type);
      if (cat != 'Select One' || level != 'Select One') {
        $.post("get_question.php", {
            cate: cat,
            dlevel: level,
            exam: eid,
            etype: type
          },
          function(data) {
            //alert(type);
            $('#results').html(data);
            //alert(data);
            //$('#myForm')[0].reset();
            //window.location.href = "mcqinsert.php"
          });
      } else {
        alert('Some error occured, Please check input...');
      }
    }
  </script>
<?php }
include("footer.php"); ?>