<?php
session_start();
include("connection.php");
if (!isset($_SESSION['u_type'])) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  include("dashboard.php");
  ?>
      <script language="javascript" src="function.js" type="text/javascript"></script>
      <title>Examination Creation</title>

      <div class="main-panel">
        <div class="content-wrapper">

          <!-- Page Header -->
          <div class="row page-title-header">
            <div class="col-12">
              <div class="page-header">
                <h3 class="page-title">Set New Examination</h3>
              </div>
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
        ?>

          <!-- Exam Form Section -->
          <div class="card" style="margin-bottom:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
            <div class="card-body">
              <form onsubmit="return false;" method="post" enctype="multipart/form-data" class="row g-3">

                <!-- Exam ID -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Exam Id</label>
                  <input type="text" class="form-control" id="exam_id"
                    value="<?php echo "CA/" . $_Session['put_date'] . "/" . $_SESSION['E_id']; ?>"
                    placeholder="Auto-generated" disabled>
                </div>

                <!-- Test Type -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Select Test Type</label>
                  <select class="form-control" id="cat" name="cate[]">
                    <option disabled selected>-- Select Test Type --</option>
                  <?php
                  $sql = "SELECT * FROM `tab_testcat` where v_type='v' ORDER BY `TC_NAME` ASC";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  foreach ($data as $row) { ?>
                      <option value="<?php echo $row['TC_NAME']; ?>"><?php echo $row['TC_NAME']; ?></option>
                <?php } ?>
                  </select>
                </div>

                <!-- Hidden Fields -->
                <input type="hidden" id="selcat" name="cat">
                <input type="hidden" name="e_name" id="tempeid"
                  value="<?php echo "CA/" . $_Session['put_date'] . "/" . $_SESSION['E_id']; ?>" />

                <!-- Number of Questions -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Number of Questions</label>
                  <select class="form-control" id="nq">
                    <option disabled selected>-- Select Number of Questions --</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="30">30</option>
                    <option value="40">40</option>
                    <option value="50">50</option>
                    <option value="custom">Custom</option>
                  </select>
                  <input type="number" class="form-control mt-2" id="nqc" name="nqc"
                    placeholder="Enter custom number" style="display:none;" min="1">
                </div>

                <!-- Category -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Category</label>
                  <select class="form-control" name="category" id="cat_id" onchange="updateExamID(this.value)">
                    <option disabled selected>-- Select Category --</option>
                  <?php
                  $sql = "SELECT * FROM tab_category where v_type='v'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  foreach ($data as $row) { ?>
                      <option value="<?php echo $row['C_ID']; ?>"><?php echo $row['C_NAME']; ?></option>
                <?php } ?>
                    <option value="0">All</option>
                  </select>
                </div>

                <!-- Buffer & Date/Time -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Buffer Time (Minutes)</label>
                  <input type="text" class="form-control mb-2" id="buffer" name="buff" placeholder="Enter Buffer Time"
                    required>

                  <label class="form-label fw-bold">Exam Date</label>
                  <input name="datedepart" id="E_Date" class="form-control mb-2" type="date"
                    value="<?php echo date('Y-m-d'); ?>" />

                  <div class="row">
                    <div class="col-md-6">
                      <label class="form-label fw-bold">Start Time</label>
                      <input type="time" id="stt" name="appt" class="form-control">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-bold">End Time</label>
                      <input type="time" id="ett" name="appt" class="form-control">
                    </div>
                  </div>
                </div>

                <!-- Description -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Description</label>
                  <textarea cols="50" id="desc" rows="10" class="form-control" name="desc"
                    placeholder="Enter Exam Description"></textarea>
                </div>

                <!-- Buttons -->
                <div class="col-md-12 text-end mt-3">
                  <input type="button" id="submitFormData" name="insert" class="btn btn-success px-4" value="Save Record">
                  <button class="btn btn-secondary px-4" type="reset">Cancel</button>
                </div>
              </form>
            </div>
          </div>

          <!-- Exam Records Table -->
          <div class="card" style="border-radius:10px; box-shadow:0 2px 8px rgba(255, 251, 251, 0.1);">
            <div class="card-body">
              <h5 class="mb-3">Existing Examinations</h5>
              <div class="table-responsive">
                <table id="tab_record" class="table table-bordered table-striped align-middle">
                  <thead class="table-info">
                    <tr>
                      <th>Select</th>
                      <th>Exam Code</th>
                      <th>Test Type</th>
                      <th>Questions</th>
                      <th>Exam Date</th>
                      <th>Start Time</th>
                      <th>End Time</th>
                      <th>Buffer</th>
                      <th>Duration</th>
                      <th>Description</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                  $sql = "select * from exam_link ORDER BY examdate DESC, starttime DESC;";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  foreach ($data as $row) { ?>
                      <tr>
                        <td><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['id']; ?>"></td>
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
                </table>
              </div>
            </div>
          </div>

        </div>
        <input type="hidden" id="Ex_id" value="<?php echo $_SESSION['E_id']; ?>">
        <?php include "footer.php"; ?>
      </div>

      <!-- JS Section (original scripts preserved) -->
      <script>
        function updateExamID(catId) {
          $('#tempeid').val("CA/" + <?= $_Session['put_date']; ?> + "/<?= $_SESSION['E_id']; ?>/" + catId);
          $('#exam_id').val("CA/" + <?= $_Session['put_date']; ?> + "/<?= $_SESSION['E_id']; ?>/" + catId);
        }

        function calculateDuration(startTime, endTime, date) {
          const parseTime = (timeStr) => {
            const [hours, minutes, seconds] = timeStr.split(':').map(Number);
            return new Date(`${date}T${timeStr}Z`).getTime();
          };
          const startMs = parseTime(startTime);
          const endMs = parseTime(endTime);
          return Math.abs(endMs - startMs);
        }

        $(document).ready(function () {
          $("#submitFormData").click(function () {
            let eid = $("#Ex_id").val();
            let exam_id = $("#exam_id").val();
            let test_type = $("#cat").val();
            let c_name = $("#cat_id").val();
            let ques = $("#nqc").val() ? $("#nqc").val() : $("#nq").val();
            let buffer = $("#buffer").val();
            let desc = $("#desc").val();
            let E_Date = $("#E_Date").val();

            let form_data = new FormData();

            form_data.append("exam_id", exam_id);
            form_data.append("test_type", test_type);
            form_data.append("c_name", c_name);
            form_data.append("ques", ques);
            form_data.append("buffer", buffer);
            form_data.append("desc", desc);
            form_data.append("E_Date", E_Date);
            form_data.append("eid", eid);

            const timeInput1 = document.getElementById('stt');
            const timeInput2 = document.getElementById('ett');

            let St_Time = timeInput1.value;
            let En_Time = timeInput2.value;

            const durationMs = calculateDuration(St_Time, En_Time, E_Date) / 60000;

            form_data.append("St_Time", St_Time);
            form_data.append("En_Time", En_Time);
            form_data.append("Duration", durationMs);

            $.ajax({
              url: 'exam_set.php',
              type: 'POST',
              data: form_data,
              contentType: false,
              processData: false,
              success: function (response) {
                if(response == 1) {
                  alert('Exam created successfully.');
                  location.reload();
                } else if(response == -1) {
                  alert('Error: Start Time must be before End Time.');
                } else if(response == -2) {
                  alert('Error: Buffer Time must be less than Duration.');
                } else if(response == -3) {
                  alert('Error: An active exam with the same Test Type already exists.');
                } else if (response == -5) {
                  alert('Error: Number of Questions must be a valid number.');
                } else {
                  alert('Error: Could not create exam. Please try again.');
                }
              },
              error: function (xhr, status, error) {
                console.error(xhr);
                alert('An error occurred while submitting the form.' + "  " + error + "  " + status + "  " + xhr);
              }
            });
          });
        });

        $(document).ready(function () {
          $('#nq').change(function () {
            if ($(this).val() === 'custom') {
              $('#nqc').show().val(''); // show custom input
            } else {
              $('#nqc').hide().val($(this).val()); // hide and set value
            }
          });
        });


        $(function () {
          let dtToday = new Date();
          let month = dtToday.getMonth() + 1;
          let day = dtToday.getDate();
          let year = dtToday.getFullYear();
          if (month < 10) month = '0' + month.toString();
          if (day < 10) day = '0' + day.toString();
          let maxDate = year + '-' + month + '-' + day;
          $('#E_Date').attr('min', maxDate);
        });

        let table = new DataTable('#tab_record', {
          // options
        });
      </script>

<?php } ?>