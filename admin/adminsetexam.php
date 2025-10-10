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
        $STH = $conn->prepare("SELECT MAX(id) + 1 as ID FROM exam_link;");
        $exe = $STH->execute();
        if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {
          if (!empty($result['ID'])) {
            $_SESSION['E_id'] = $eid = $result['ID'];
          } else {
            $_SESSION['E_id'] = $eid = 1;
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
                  <select class="form-control" id="cat" name="cate">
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
                  <input type="number" class="form-control mt-2" id="nqc" name="nqc" placeholder="Enter custom number"
                    style="display:none;" min="1">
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
                      <th>Actions</th>
                      <th>Exam Code</th>
                      <th>Test Type</th>
                      <th>Test Domain</th>
                      <th>Hidden</th>
                      <th>Questions</th>
                      <th>Exam Date</th>
                      <th>Start Time</th>
                      <th>End Time</th>
                      <th>Buffer</th>
                      <th>Duration</th>
                      <th>Description</th>
                    </tr>
                  </thead>
                  <tbody id="exam-table-body">
                  <?php
                  $sql = "select * from exam_link ORDER BY examdate DESC, starttime DESC;";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  $index = 0;
                  foreach ($data as $row) {
                    $index++;
                    ?>
                      <tr>
                        <td><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['id']; ?>"></td>
                        <td>
                          <button class="btn btn-success mr-2 open-modal-btn edit-btn" id="modal_<?= $index; ?>">Edit</button>
                          <button class="btn btn-danger mr-2 open-modal-btn" onclick="deleteTest('<?= $row['examid']; ?>');">Delete</button>
                        </td>
                        <td><?php echo $row['examid']; ?></td>
                        <td><?php echo $row['TC_NAME']; ?></td>
                        <td>
                        <?php
                          $cid = $row['category'];
                          $sql = "SELECT C_NAME FROM tab_category WHERE C_ID = $cid;";

                          $data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC)[0];

                          echo $data['C_NAME'];
                        ?>
                        </td>
                        <td><?= $cid; ?></td>
                        <td><?php echo $row['noquestions']; ?></td>
                        <td><?php echo $row['examdate']; ?></td>
                        <td><?php echo $row['starttime']; ?></td>
                        <td><?php echo $row['endtime']; ?></td>
                        <td><?php echo $row['buffertime']; ?></td>
                        <td><?php echo $row['duration']; ?></td>
                        <td><?php echo $row['description']; ?></td>
                      </tr>
                  <?php
                  } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <input type="hidden" id="Ex_id" value="<?php echo $_SESSION['E_id']; ?>">

        <style>
          /* --- Modal Styles --- */
          .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease, visibility 0.3s ease;
          }

          .modal-overlay.visible {
            visibility: visible;
            opacity: 1;
          }

          .modal-container {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 850px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            transform: scale(0.95);
            transition: transform 0.3s ease;
          }

          .modal-overlay.visible .modal-container {
            transform: scale(1);
          }

          .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
          }

          .modal-header h2 {
            margin: 0;
            font-size: 1.25rem;
            color: #333;
          }

          .modal-close-btn {
            background: none;
            border: none;
            font-size: 1.75rem;
            cursor: pointer;
            color: #888;
            padding: 0;
            line-height: 1;
          }

          .modal-close-btn:hover {
            color: #333;
          }

          .modal-body {
            padding: 25px;
            overflow-y: auto;
          }

          .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            /* Pushes delete button to the left */
            align-items: center;
            background-color: #f9fafb;
            border-radius: 0 0 8px 8px;
          }

          .footer-actions {
            display: flex;
            gap: 12px;
          }

          /* --- Form Styles --- */
          .exam-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
          }

          .form-group {
            display: flex;
            flex-direction: column;
          }

          .full-width {
            grid-column: 1 / -1;
          }

          .time-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            grid-column: 1 / -1;
          }

          .form-group label {
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #555;
          }

          .form-group input,
          .form-group select,
          .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            background-color: #fdfdfd;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
          }

          .form-group input:focus,
          .form-group select:focus,
          .form-group textarea:focus {
            outline: none;
            border-color: #4A90E2;
            box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.2);
          }

          .form-group input[readonly] {
            background-color: #e9ecef;
            cursor: not-allowed;
          }

          .form-group textarea {
            resize: vertical;
            min-height: 100px;
          }

          /* --- Button Styles --- */
          .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: background-color 0.2s, transform 0.1s;
          }

          .btn:active {
            transform: scale(0.98);
          }

          .btn-primary {
            background-color: #007bff;
            color: white;
          }

          .btn-primary:hover {
            background-color: #0069d9;
          }

          .btn-secondary {
            background-color: #f0f0f0;
            color: #333;
            border: 1px solid #ccc;
          }

          .btn-secondary:hover {
            background-color: #e0e0e0;
          }

          .btn-danger {
            background-color: #dc3545;
            color: white;
          }

          .btn-danger:hover {
            background-color: #c82333;
          }

          /* --- Responsiveness --- */
          @media (max-width: 768px) {

            .exam-form,
            .time-group {
              grid-template-columns: 1fr;
            }

            .modal-footer {
              flex-direction: column-reverse;
              gap: 15px;
              align-items: stretch;
            }

            .footer-actions {
              justify-content: space-between;
            }
          }

          /* Style for the trigger button on the page */
          #open-modal-btn {
            padding: 15px 30px;
            font-size: 1.2rem;
            background-color: #ffc107;
            color: #212529;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
          }
        </style>

        <div class="modal-overlay" id="exam-modal">
          <div class="modal-container">
            <header class="modal-header">
              <h2>Update Exam Details</h2>
              <button class="modal-close-btn" id="close-modal-btn">&times;</button>
            </header>

            <div class="modal-body">
              <form class="exam-form" id="update-form" onsubmit="return false;">
                <div class="form-group">
                  <label for="exam-id">Exam Id</label>
                  <input type="text" id="exam_id_up" name="exam_id_up" readonly>
                </div>
                <div class="form-group">
                  <label for="test-type">Select Test Type</label>
                  <select id="test_type" name="test_type">
                  <?php
                  $sql = "SELECT * FROM tab_testcat WHERE v_type = 'v';";

                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                  $index = 0;

                  foreach ($data as $row) {
                    $index++;
                    ?>

                      <option value="<?= trim($row['TC_NAME']); ?>" id="opt_tc_<?= $index; ?>">
                    <?= $row['TC_NAME']; ?>
                      </option>

                  <?php

                  }

                  ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="num-questions">Number of Questions</label>
                  <select id="nq_up" name="nq_up">
                    <option disabled selected>-- Select Number of Questions --</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="30">30</option>
                    <option value="40">40</option>
                    <option value="50">50</option>
                    <option value="custom_up">Custom</option>
                  </select>
                  <input type="number" class="form-control mt-2" id="nqc_up" name="nqc_up" placeholder="Enter custom number"
                    style="display:none;" min="1">
                </div>
                <div class="form-group">
                  <label for="category">Category</label>
                  <select id="cat_up" name="cat_up" onchange="editUpdateExamID(this.value);" disabled>
                  <?php
                  $sql = "SELECT * FROM tab_category WHERE v_type = 'v' ORDER BY C_NAME ASC;";

                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

                  foreach ($data as $row) {

                    ?>
                      <option value="<?= $row['C_ID']; ?>"><?= $row['C_NAME']; ?></option>
                  <?php

                  }
                  ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="buffer-time">Buffer Time (Minutes)</label>
                  <input type="number" id="buffer_time" name="buffer_time" placeholder="Enter Buffer Time">
                </div>
                <div class="form-group">
                  <label for="exam-date">Exam Date</label>
                  <input type="date" id="exam_date" name="exam_date">
                </div>
                <div class="time-group">
                  <div class="form-group">
                    <label for="start-time">Start Time</label>
                    <input type="time" name="starttime" id="starttime">
                  </div>
                  <div class="form-group">
                    <label for="end-time">End Time</label>
                    <input type="time" id="endtime" name="endtime">
                  </div>
                </div>
                <div class="form-group full-width">
                  <label for="description">Description</label>
                  <textarea id="desc_up" name="desc_up" placeholder="Enter Exam Description"></textarea>
                </div>
              </form>
            </div>

            <footer class="modal-footer">
              <button class="btn btn-danger" id="delete-btn">Delete</button>
              <div class="footer-actions">
                <button class="btn btn-secondary" id="cancel-btn">Cancel</button>
                <button class="btn btn-primary" id="update-btn">Save Changes</button>
              </div>
            </footer>
          </div>
        </div>

    <?php include "footer.php"; ?>
      </div>

      <!-- JS Section (original scripts preserved) -->
      <script>

        const closeModalBtn = document.getElementById('close-modal-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        const modalOverlay = document.getElementById('exam-modal');
        const updateBtn = document.getElementById('update-btn');
        const deleteBtn = document.getElementById('delete-btn');

        // Function to populate the form with existing data

        const selectBox = $('#nq_up');
        const customInput = $('#nqc_up');

        // --- PART 1: Handles user manually changing the dropdown ---
        selectBox.on('change', function () {
          if ($(this).val() === 'custom_up') {
            // If user selects "Custom", show the input field and focus on it.
            customInput.slideDown();
            customInput.focus();
          } else {
            // If user selects any other number, hide the input field.
            customInput.slideUp();
          }
        });


        // --- PART 2: Function to intelligently populate these fields ---
        // You would call this from your existing form population logic.
        function setNumberOfQuestions(questionCount) {

          // Check if an <option> with the given number already exists.
          const optionExists = selectBox.find('option[value="' + questionCount + '"]').length > 0;

          if (optionExists) {
            // The number is in the list, so select it.
            selectBox.val(questionCount);
            customInput.hide(); // Ensure custom input is hidden
          } else {
            // The number is NOT in the list.
            // 1. Select the "Custom" option in the dropdown.
            selectBox.val('custom_up');
            // 2. Put the number into the text input.
            customInput.val(questionCount);
            // 3. Show the text input.
            customInput.show();
          }
        }


        const populateForm = (data) => {
          document.getElementById('exam_id_up').value = data.examId;
          deleteBtn.setAttribute("onclick", "deleteTest('"+data.examId+"');");
          document.getElementById('test_type').value = data.testType;
          setNumberOfQuestions(data.numQuestions);
          document.getElementById('cat_up').value = data.category;
          document.getElementById('buffer_time').value = data.bufferTime;
          document.getElementById('exam_date').value = data.examDate;
          document.getElementById('starttime').value = data.startTime;
          document.getElementById('endtime').value = data.endTime;
          document.getElementById('desc_up').value = data.description;
        };

        const openModal = () => { // Pre-fill the form
          modalOverlay.classList.add('visible');
        };

        const closeModal = () => {
          modalOverlay.classList.remove('visible');
        };

        const tableBody = document.getElementById('exam-table-body');

        if (tableBody) {

          $('#exam-table-body').on('click', '.edit-btn', function () {

            // Use the DataTables API to get the data for the clicked row
            // This is the correct way and works with hidden columns, sorting, and pagination.
            const rowDataArray = table.row($(this).closest('tr')).data();

            // Create an object from the row data array
            const rowData = {
              examId: rowDataArray[2],
              testType: rowDataArray[3],
              category: rowDataArray[5], // <-- This now correctly gets the hidden category ID
              numQuestions: rowDataArray[6],
              examDate: rowDataArray[7],
              startTime: rowDataArray[8],
              endTime: rowDataArray[9],
              bufferTime: rowDataArray[10],
              description: rowDataArray[12]
            };

            // Your existing functions to populate the form and open the modal
            populateForm(rowData);
            openModal();
          });

        }

        closeModalBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        modalOverlay.addEventListener('click', (event) => {
          if (event.target === modalOverlay) {
            closeModal();
          }
        });

        document.addEventListener('keydown', (event) => {
          if (event.key === 'Escape' && modalOverlay.classList.contains('visible')) {
            closeModal();
          }
        });

        function deleteTest(testId){
          if(testId == ""){
            alert("The test details is missing.");
            return false;
          }
          if (confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
            $.ajax({
              url: '<?= $_SESSION['base_url']; ?>admin/Controller/MainController.php',
              type: 'POST',
              data: {'functionName': '4', 'testId': testId},
              success: function(response){
                if(response == 1){
                  alert("The test with test ID [ "+ testId +" ] has been deleted.");
                } else {
                  // alert(response);
                  alert("Server returned with false reponse.");
                }
              },
              error: function(xhr, status, error){
                console.log(xhr+" "+status+" "+error);
                alert("Server is cracked try again later.");
              }
            });
            window.location.reload();
          }
        }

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
          const dateInput = document.getElementById('exam_date');

          // Get today's date
          const today = new Date();

          // Format the date into YYYY-MM-DD format
          // (toISOString returns UTC, so we slice it to get the date part)
          const todayFormatted = today.toISOString().split('T')[0];

          // Set the 'min' attribute of the date input to today's date
          dateInput.min = todayFormatted;


          $("#submitFormData").click(function () {
            let exam_id = $("#exam_id").val();
            let test_type = $("#cat").val();
            let c_name = $("#cat_id").val();
            let ques = $("#nqc").val() ? $("#nqc").val() : $("#nq").val();
            let buffer = $("#buffer").val();
            let desc = $("#desc").val();
            let E_Date = $("#E_Date").val();

            if (test_type == null) {
              test_type = '';
            }

            if (c_name == null) {
              c_name = '';
            }

            let form_data = new FormData();

            form_data.append("exam_id", exam_id);
            form_data.append("test_type", test_type);
            form_data.append("c_name", c_name);
            form_data.append("ques", ques);
            form_data.append("buffer", buffer);
            form_data.append("desc", desc);
            form_data.append("E_Date", E_Date);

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
                if (response == 1) {
                  alert('Exam created successfully.');
                  location.reload();
                } else if (response == -1) {
                  alert('Error: Start Time must be before End Time.');
                } else if (response == -2) {
                  alert('Error: Buffer Time must be less than Duration.');
                } else if (response == -3) {
                  alert('Error: An active exam with the same Test Type already exists.');
                } else if (response == -5) {
                  alert('Error: Number of Questions must be a valid number.');
                } else if (response == -6) {
                  alert("Error: Start Time or Date must be in future order.");
                } else if (response == -4) {
                  alert("Warning: Please fill all the fields. Only Description is an optional field.");
                } else {
                  // alert(response);
                  alert("Error: Sever responsed in wrong way.");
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
          $("#update-btn").click(function () {
            let exam_id = $("#exam_id_up").val();
            let test_type = $("#test_type").val();
            let c_name = $("#cat_up").val();
            let ques = $("#nqc_up").val() ? $("#nqc_up").val() : $("#nq_up").val();
            let buffer = $("#buffer_time").val();
            let desc = $("#desc_up").val();
            let E_Date = $("#exam_date").val();

            if (test_type == null) {
              test_type = '';
            }

            if (c_name == null) {
              c_name = '';
            }

            let form_data = new FormData();

            form_data.append("exam_id", exam_id);
            form_data.append("test_type", test_type);
            form_data.append("c_name", c_name);
            form_data.append("ques", ques);
            form_data.append("buffer", buffer);
            form_data.append("desc", desc);
            form_data.append("E_Date", E_Date);

            const timeInput1 = document.getElementById('starttime');
            const timeInput2 = document.getElementById('endtime');

            let St_Time = timeInput1.value;
            let En_Time = timeInput2.value;

            const durationMs = calculateDuration(St_Time, En_Time, E_Date) / 60000;

            form_data.append("St_Time", St_Time);
            form_data.append("En_Time", En_Time);
            form_data.append("Duration", durationMs);

            $.ajax({
              url: 'exam_edit.php',
              type: 'POST',
              data: form_data,
              contentType: false,
              processData: false,
              success: function (response) {
                if (response == 1) {
                  alert('Exam Updated successfully.');
                  location.reload();
                } else if (response == -1) {
                  alert('Error: Start Time must be before End Time.');
                } else if (response == -2) {
                  alert('Error: Buffer Time must be less than Duration.');
                } else if (response == -3) {
                  alert('Error: An active exam with the same Test Type already exists.');
                } else if (response == -5) {
                  alert('Error: Number of Questions must be a valid number.');
                } else if (response == -6) {
                  alert("Error: Start Time or Date must be in future order.");
                } else if (response == -4) {
                  alert("Warning: Please fill all the fields. Only Description is an optional field.");
                } else {
                  // alert(response);
                  alert("Error: Sever responsed in wrong way.");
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
          "columnDefs": [{
            "targets": [5], // Target the column with the hidden category ID
            "visible": false,
            "searchable": false
          }]
        });
        
        window.addEventListener('pageshow', function(event) {
          if (event.persisted) {
            // Page loaded from bfcache, force a server-side check
            window.location.reload(); 
          }
        });
      </script>

<?php } ?>