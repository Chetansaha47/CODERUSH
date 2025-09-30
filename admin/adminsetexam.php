<?php
session_start();
include("connection.php");
if (!isset($_SESSION['u_type'])) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  include("dashboard.php");
  //echo $_SESSION['user_id'];
  ?>
      <script language="javascript" src="function.js" type="text/javascript"></script>
      <title>Examination Management</title>
      <div class="main-panel">
        <div class="content-wrapper">
          <!-- Page Title Header Starts-->
          <div class="row page-title-header">
            <div class="col-12">
              <div class="page-header">
                <h4 class="page-title">Set New Examination</h4>
              </div>
            </div>
          <?php
          $STH = $conn->prepare("SELECT count(*)+1 as ID FROM exam_link;");
          $exe = $STH->execute();
          if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {

            if (!empty($result['ID'])) {
              $_SESSION['E_id'] = $eid = $result['ID'];
            } else {
              echo "<script>alert('Error in Exam ID');</script>";
            }
          }
          $_Session['put_date'] = date("ymd");
          // echo $put_date;               
          ?>




            <form action="" method="post" enctype="multipart/form-data" class="row g-3" style="text-align: left;">
              <div class="col-md-6">
                <label for="ename" class="form-label">Exam Id</label>
                <input type="text" class="form-control" id="exam_id" placeholder="Enter Exam Code" required
                  value="<?php echo "CA/" . $_Session['put_date'] . "/" . $_SESSION['E_id']; ?>" disabled>
              </div>
              <div class="col-md-6">
                <label for="category" class="form-label">Select Test Type</label>
                <select class="form-control" id="cat" name="cate[]">
                  <option>Select One</option>

                <?php
                $sql = "SELECT * FROM `tab_testcat` where  v_type='v'  ORDER BY `TC_NAME` ASC";
                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                if ($data > 0) {
                  foreach ($data as $row) {
                    $category = $row['TC_NAME'];
                    ?>
                      <option value="<?php echo $category; ?>"><?php echo $category; ?> </option>
                <?php }
                } ?>
                </select>
              </div>

              <input type="hidden" id="selcat" name="cat">

              <input type="hidden" name="e_name" id="tempeid" class="form-label"
                value="<?php echo "CA/" . $_Session['put_date'] . "/" . $_SESSION['E_id']; ?>" />
              <p>
                <!--<label for="ename">Exam Id:</label><input type="text" name="ename" value="" required><br>-->

                <script>
                  function updateExamID(catId) {
                    $('#tempeid').val("CA/" + <?= $_Session['put_date']; ?> + "/<?= $_SESSION['E_id']; ?>/" + catId);
                    $('#exam_id').val("CA/" + <?= $_Session['put_date']; ?> + "/<?= $_SESSION['E_id']; ?>/" + catId);
                  }
                </script>

              <div class="col-md-6">
                <label for="no_ques" class="form-label">Number of Questions</label>
                <input type="text" class="form-control" id="nq" name="no_ques" placeholder="Enter Ammount of Questions"
                  required>
              </div>
              <div class="col-md-6">
                <label for="category" class="form-label">Category</label><br>
                <select class="form-control" name="category" id="cat_id" onchange="updateExamID(this.value)">
                  <option>Select One</option>
                <?php
                $sql = "SELECT * FROM tab_category where v_type='v'";
                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                if ($data > 0) {
                  foreach ($data as $row) {
                    //$_SESSION['category']= $row['C_NAME'];
                    $category = $row['C_NAME'];
                    $id = $row['C_ID'];
                    //$_SESSION['c_id']
                    ?>
                      <option value="<?php echo $id; ?>"><?php echo $category; ?> </option>
                <?php }
                } ?>
                  <option>All</option>
                </select><br>
              </div>
              <!-- <div class="col-md-6">
                <label for="time" class="form-label">Time Duration (In Minutes)</label>
                <input type="text" class="form-control" id="qt" name="time" placeholder="Enter Time Duration" required>
              </div> -->
              <div class="col-md-6"><label for="time" class="form-label">Buffer Time(In Minutes)</label>
                <input type="text" class="form-control" id="buffer" name="buff" placeholder="Enter Time Duration" required>

                
                <label for="description" class="form-label">Exam Date : </label>
                <input name="datedepart" id="E_Date" class="form-control" type="date" value="<?php echo date('Y-m-d'); ?>" />

                <label for="appt">Start time:</label>
                <input type="time" id="stt" name="appt" class="form-control">
                <label for="appt">End time:</label>
                <input type="time" id="ett" name="appt" class="form-control">

              </div>
              <!--<label for="no_ques">No. of Questions:</label><input type="text" name="no_ques" value="" required><br>-->
              <!--<label for="time">Time Duration:</label><input type="text" name="time" value="" required><br>-->

              <div class="col-md-6">
                <label for="description" class="form-label">Description</label>
                <textarea cols="50" id="desc" rows="14" class="form-control" name="desc"
                  placeholder="Enter Exam Description"></textarea>
              </div>
          </div>
          <!--<button type="submit" class="btn btn-success mr-2" name="insert" value="submit">Submit</button>-->
          <br>
          <div class="form-group row">
            <div class="col-md-6">
              <input type="button" id="submitFormData" name="insert" class="btn btn-success" value="Save Record">
              <button class="btn btn-primary btn-fw" name="reset" value="Reset">Cancel</button>
            </div>
          </div>
          </form>
          <script>
            $("input[type=date]").datepicker(
              "setDate", "<?php echo date('YYYY-mm-dd') ?>"
            );
          </script>

          <input type="hidden" id="Ex_id" value="<?php echo $_SESSION['E_id']; ?>">



          <script>
            function calculateDuration(startTime, endTime, date) {
              const parseTime = (timeStr) => {
                const [hours, minutes, seconds] = timeStr.split(':').map(Number);
                // We add a dummy date to create valid Date objects
                return new Date(`${date}T${timeStr}Z`).getTime();
              };

              const startMs = parseTime(startTime);
              const endMs = parseTime(endTime);

              // Ensure positive duration by subtracting the smaller value from the larger one
              return Math.abs(endMs - startMs);
            }
            $(document).ready(function () {
              $("#submitFormData").click(function () {
                var eid = $("#Ex_id").val();
                var exam_id = $("#exam_id").val();
                var test_type = $("#cat").val();
                var c_name = $("#cat_id").val();
                var ques = $("#nq").val();
                // var time_due = $("#qt").val();
                var buffer = $("#buffer").val();
                var desc = $("#desc").val();
                var E_Date = $("#E_Date").val();
                // var St_Time = $("#stt").val();
                const timeInput1 = document.getElementById('stt');
                const timeInput2 = document.getElementById('ett');

                let St_Time = timeInput1.value;
                let En_Time = timeInput2.value;

                const durationMs = calculateDuration(St_Time, En_Time, E_Date) / 60000;

                //alert(eid);alert(En_Time);
                //alert(exam_id);alert(test_type);alert(c_name);alert(ques);alert(time_due);alert(buffer);alert(desc);alert(E_Date);alert(St_Time);
                window.location.href = "exam_set.php?category=" + c_name + "&exam_id=" + exam_id + "&E_ID=" + eid + "&TC_NAME=" + test_type + "&NOQ=" + ques + "&Duration=" + durationMs + "&Buffer=" + buffer + "&Descript=" + desc + "&E_Date=" + E_Date + "&St_Time=" + St_Time + "&En_Time=" + En_Time;
                // function(data) {
                //     //alert(type);
                //     $('#results').html(data);
                //     //alert(data);
                // //$('#myForm')[0].reset();
                //   }

              });
            });
          </script>


          <div id="results">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">

                  <div class="form-group">
                    <div class="table-responsive">
                      <form action="" method="post" enctype="multipart/form-data">

                        <table id="tab_record" class="table">
                          <thead class="thead-dark">
                            <tr>
                              <th scope="col">Select</th>
                              <th scope="col">Exam Code</th>
                              <th scope="col">Test Type</th>
                              <th scope="col">Question</th>
                              <th scope="col">Exam Date</th>
                              <th scope="col">Start Time</th>
                              <th scope="col">End Time</th>
                              <th scope="col">Buffer</th>
                              <th scope="col">Duration</th>
                              <th scope="col">Description</th>
                            </tr>
                          </thead>
                          <!--
id
examid
TC_NAME
noquestions
description
examdate
starttime
endtime
buffertime
duration
            -->
                          <tbody>
                          <?php
                          $sql = "select * from exam_link where v_lock='v' ORDER BY starttime DESC , examdate DESC;";
                          $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                          foreach ($data as $row) {
                            ?>
                              <div id="checkboxlist">
                                <tr>
                                  <td><label><input type="checkbox" class="checkbox" id="chk" name="sample[]"
                                        value="<?php echo $row['id']; ?>"></label></td>
                                  <td><?php echo $row['examid']; ?></td>
                                  <td><?php echo $row['TC_NAME']; ?></td>
                                  <td><?php echo $row['noquestions']; ?></td>
                                  <td><?php echo $row['examdate']; ?></td>
                                  <td><?php echo $row['starttime']; ?></td>
                                  <td><?php echo $row['endtime']; ?></td>
                                  <td><?php echo $row['buffertime']; ?></td>
                                  <td><?php echo $row['duration']; ?></td>
                                  <td><?php echo $row['description']; ?></td>

                                </tr>
                          <?php } ?>
                          </tbody>
                        </table><br>
                    </div>

                    </form>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
      </div>

      <script>
        let table = new DataTable('#tab_record', {
          // options
        });
        $(function () {
          var dtToday = new Date();

          var month = dtToday.getMonth() + 1;
          var day = dtToday.getDate();
          var year = dtToday.getFullYear();
          if (month < 10)
            month = '0' + month.toString();
          if (day < 10)
            day = '0' + day.toString();

          var maxDate = year + '-' + month + '-' + day;

          // or instead:
          // var maxDate = dtToday.toISOString().substr(0, 10);

          $('#E_Date').attr('min', maxDate);
        });
      </script>

  <?php include("footer.php");
} ?>