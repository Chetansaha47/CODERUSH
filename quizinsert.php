<?php
session_start();
include "connection.php";

// --- START: UNCHANGED PHP LOGIC (SESSION & ROUTING) ---
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  include "dashboard.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "editprofile.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
  header("location:" . $_SESSION['base_url'] . "student/index.php");
  exit();
}

$email = $_SESSION['email'];
// --- END: UNCHANGED PHP LOGIC ---
?>

<title>MCQ Insert</title>
<style>
  /* General Form Styling */
  .card-header h4 {
    margin-bottom: 0;
  }

  .form-group label {
    font-weight: 600;
  }

  /* Difficulty Level Radio Buttons as a Button Group */
  .difficulty-selector .btn-check:checked+.btn-outline-primary {
    background-color: #0d6efd;
    color: white;
  }

  .difficulty-selector .btn-check:checked+.btn-outline-warning {
    background-color: #ffc107;
    color: black;
  }

  .difficulty-selector .btn-check:checked+.btn-outline-danger {
    background-color: #dc3545;
    color: white;
  }

  /* Code Textarea Styling */
  #Q_Code {
    font-family: 'Courier New', Courier, monospace;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
  }

  /* Image Preview Styling */
  #preview {
    width: 100%;
    max-width: 400px;
    height: auto;
    object-fit: cover;
    margin-top: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  /* Image Thumbnail in Table */
  .thumb {
    width: 80px;
    height: 80px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid #ccc;
    border-radius: 8px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .thumb:hover {
    border-color: #007bff;
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }

  /* Image Modal Styling */
  .modal {
    display: none;
    position: fixed;
    z-index: 9999;
    padding-top: 60px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.9);
  }

  .modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 85%;
    border-radius: 10px;
  }

  .close {
    position: absolute;
    top: 20px;
    right: 40px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
  }

  .close:hover,
  .close:focus {
    color: #bbb;
    text-decoration: none;
  }
</style>

<div class="main-panel">
  <div class="content-wrapper">

    <div class="card mb-4">
      <div class="card-body">
        <div class="row align-items-center page-title-header">
          <div class="col-md-4">
            <h4 class="page-title">Build New MCQ</h4>
            <p class="text-muted">Create and manage your multiple-choice questions.</p>
          </div>
          <div class="col-md-8">
            <div class="form-group row align-items-center justify-content-end mb-0">
              <label class="col-sm-3 col-form-label text-right">Select Category:</label>
              <div class="col-sm-6">
                <select class="form-control" id="C_ID" onchange="run1()">
                  <option value="" disabled selected>Choose a category...</option>
                  <?php
                  // --- UNCHANGED PHP LOGIC ---
                  $sql = "SELECT * FROM category_student where sid='$email'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if ($data > 0) {
                    foreach ($data as $row) {
                      $category = $row['cname'];
                      ?>
                      <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                      <?php
                    }
                  }
                  // --- END UNCHANGED PHP LOGIC ---
                  ?>
                </select>
                <input id="selcat" type="hidden">
              </div>
              <div class="col-sm-3">
                <div class="btn-group">
                  <button type="button" name="update" class="btn btn-primary" onClick="setCategory();">Set</button>
                  <a href="" class="btn btn-outline-secondary" name="delete">Reset</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <?php
        // --- UNCHANGED PHP LOGIC ---
        if (isset($_REQUEST['Message']) && !empty($_REQUEST['Message'])) {
          $message = $_REQUEST['Message'];
          $alertClass = ($message == "Insert data successfully...") ? 'alert-success' : 'alert-danger';
          echo "<div class='alert {$alertClass}' role='alert'>{$message}</div>";
          $_REQUEST['Message'] = null;
        }
        // --- END UNCHANGED PHP LOGIC ---
        ?>
      </div>
    </div>


    <div class="row">
      <div class="col-lg-6 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Question Details</h4>
            <p class="card-description" id="cname">Category: Not Set</p>

            <?php
            // --- UNCHANGED PHP LOGIC ---
            $STH = $conn->prepare("SELECT MAX(Q_ID) + 1 as 'ID' FROM tab_mcq where v_lock='v'");
            $exe = $STH->execute();
            if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {
              if (!empty($result['ID'])) {
                $_SESSION['Q_id'] = $result['ID'];
              }
            }

            $STH = $conn->prepare("SELECT MAX(Q_ID)+1 as 'sl' FROM tab_mcq;");
            $exe = $STH->execute();
            if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {
              if (!empty($result['sl'])) {
                $_SESSION['sl'] = $result['sl'];
              }
            }
            // --- END UNCHANGED PHP LOGIC ---
            ?>

            <form class="forms-sample" id="myForm" method="post" action="#">
              <input type="hidden" name="CQ_id" id="CQ_id" value="<?php echo $category; ?>">
              <input type="hidden" name="Q_id" id="Q_id" value="<?php echo $_SESSION['Q_id']; ?>">
              <input type="hidden" name="uid" id="u_id" value="<?php echo $_SESSION['email']; ?>">

              <div class="form-group">
                <label>Difficulty Level</label>
                <div class="d-flex difficulty-selector" id="frm">
                  <input type="radio" class="btn-check" name="dlevel" id="easy" value="E" autocomplete="off">
                  <label class="btn btn-outline-primary me-2" for="easy">Easy</label>

                  <input type="radio" class="btn-check" name="dlevel" id="medium" value="M" autocomplete="off">
                  <label class="btn btn-outline-warning me-2" for="medium">Medium</label>

                  <input type="radio" class="btn-check" name="dlevel" id="hard" value="H" autocomplete="off">
                  <label class="btn btn-outline-danger" for="hard">Hard</label>
                </div>
              </div>

              <div class="form-group">
                <label for="question">Question <span class="text-danger">*</span></label>
                <small class="text-muted d-block mb-1">Question Serial: <?php echo $_SESSION['sl']; ?></small>
                <textarea class="form-control" name="question" id="question" rows="3"
                  placeholder="Enter the full question text here..."></textarea>
              </div>

              <div class="form-group">
                <label for="Q_Code">Code Snippet (Optional)</label>
                <textarea class="form-control" id="Q_Code" name="code" rows="8"
                  placeholder="Enter any relevant code..."></textarea>
              </div>

              <div class="form-group">
                <label for="photo">Reference Image (Optional)</label>
                <input type="file" name="photo" id="photo" accept="image/*" class="form-control">
                <img id="preview" src="#" alt="Image Preview" style="display:none;">
              </div>

              <hr>
              <h5 class="mt-4">Options & Answer</h5>

              <div class="form-group">
                <div class="input-group mb-2">
                  <span class="input-group-text">A</span>
                  <input type="text" class="form-control" name="ans1" id="QA1" placeholder="Option A">
                </div>
                <div class="input-group mb-2">
                  <span class="input-group-text">B</span>
                  <input type="text" class="form-control" name="ans2" id="QA2" placeholder="Option B">
                </div>
                <div class="input-group mb-2">
                  <span class="input-group-text">C</span>
                  <input type="text" class="form-control" name="ans3" id="QA3" placeholder="Option C">
                </div>
                <div class="input-group">
                  <span class="input-group-text">D</span>
                  <input type="text" class="form-control" name="ans4" id="QA4" placeholder="Option D">
                </div>
              </div>

              <div class="form-group">
                <label for="QC_Ans">Correct Answer <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="correct" id="QC_Ans"
                  placeholder="Enter the exact text of the correct option (e.g., Option A text)">
              </div>

              <div class="mt-4">
                <input type="button" class="btn btn-success mr-2" id="savedata" value="Save Question">
                <button type="button" class="btn btn-light" name="reset" id="resetdata">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-6 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">My Created Questions</h4>
            <p class="card-description">A list of all MCQs you have created.</p>
            <div class="table-responsive">
              <table class="table table-striped table-hover" id="quiz-insert-view">
                <thead class="thead-light">
                  <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Level</th>
                    <th>Question</th>
                    <th>Image</th>
                    <th>Answer</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  // --- UNCHANGED PHP LOGIC ---
                  include("connection.php");
                  $sql = "SELECT * FROM tab_mcq where U_ID=(SELECT user_id FROM `tab_userprof` where email='$email' and v_lock='v' and user_type!='student') and v_lock='v'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if ($data > 0) {
                    $i = 0;
                    foreach ($data as $row) {
                      $i++;
                      ?>
                      <tr>
                        <td><?php echo $row['Q_ID']; ?></td>
                        <td>
                          <?php
                          $cat_sql = "SELECT C_NAME FROM `tab_category` WHERE `C_ID` = " . $row['C_ID'] . ";";
                          $cat_data = $conn->query($cat_sql)->fetch(PDO::FETCH_ASSOC);
                          echo $cat_data ? $cat_data['C_NAME'] : '-?-';
                          ?>
                        </td>
                        <td><?php echo $row['D_Level']; ?></td>
                        <td><?php echo htmlspecialchars(substr($row['Question'], 0, 50)) . '...'; ?></td>
                        <td>
                          <?php if (isset($row['img']) && $row['img'] != "") { ?>
                            <img src="<?= $_SESSION['base_url'].$row['img']; ?>" alt="<?= "Q-" . $row['Q_ID']; ?>" class="thumb" onclick="openModal(this)">
                          <?php } else {
                            echo "N/A";
                          } ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['CORRECT']); ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row['put_date'])); ?></td>
                      </tr>
                    <?php }
                  }
                  $_SESSION['Q_id'] = NULL;
                  // --- END UNCHANGED PHP LOGIC ---
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include "footer.php"; ?>
  </div>
</div>

<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg" src="">
</div>


<script>
  // --- START: UNCHANGED JAVASCRIPT LOGIC ---

  window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      // Page loaded from bfcache, force a server-side check
      window.location.reload(); 
    }
  });

  // Function to set the selected category
  function setCategory() {
    var ID = document.getElementById("C_ID").value;
    document.getElementById("CQ_id").value = ID;
    document.getElementById("cname").innerHTML = "Category: " + ID;
  }

  function run1() {
    document.getElementById("selcat").value = document.getElementById("C_ID").value;
  }

  $(document).ready(function () {
    // AJAX call to save data
    $("#savedata").click(function () {
      var dlevel_check = $('input:radio[name=dlevel]:checked').val();
      var cate = $("#selcat").val();
      if (!dlevel_check) {
        alert("Please select your question difficulty level first...");
        return false;
      }
      if (cate == '') {
        alert("Please select your question category above and click the Set Button...");
        return false;
      }
      else {
        var qid = $("#Q_id").val();
        var cname = $("#CQ_id").val();
        var ques = $("#question").val();
        var code = $("#Q_Code").val();
        var ans1 = $("#QA1").val();
        var ans2 = $("#QA2").val();
        var ans3 = $("#QA3").val();
        var ans4 = $("#QA4").val();
        var correct = $("#QC_Ans").val();
        var uid = $("#u_id").val();
        ans1 = addslashes(ans1);
        ans2 = addslashes(ans2);
        ans3 = addslashes(ans3);
        ans4 = addslashes(ans4);
        correct = addslashes(correct);
        ques = addslashes(ques);
        function addslashes(str) {
          return (str + '').replace(/[\\"!'{&}#~`/(^+)@$*,-]/g, '\\$&').replace(/\u0000/g, '\\0');
        }

        const fileInput = document.getElementById("photo").files[0];
        if (!fileInput) {
          if (qid == '' || cname == '' || ques == '' || ans1 == '' || ans2 == '' || ans3 == '' || ans4 == '' || correct == '') {
            alert("Please fill all required fields...!!!!!!\nCode and Reference Image are optional.");
          }
          else {
            $.ajax({
              url: '<?= $_SESSION['base_url']; ?>mcqinsert.php',
              type: 'post',
              data: { 'CQ_id': cname, 'Q_id': qid, 'question': ques, 'correct': correct, 'ans1': ans1, 'ans2': ans2, 'ans3': ans3, 'ans4': ans4, 'level': dlevel_check, 'code': code },
              success: function (res) {
                if (res == 1) {
                  swal({ title: 'Submitted!', text: "MCQ has been submitted successfully.", type: 'success' }, function () { window.location.reload(); });
                } else if (res == -2) {
                  swal({ title: 'MCQ Exists!', text: "MCQ already exists!", type: 'warning' });
                } else {
                  swal({ title: 'Oops!', text: res, type: 'error' }, function () { window.location.reload(); });
                }
              },
              error: function () {
                swal({ title: 'Oops!', text: "The server is cracked or cannot be reached at this moment!", type: 'error' });
              }
            });
          }
        } else {
          if (qid == '' || cname == '' || ques == '' || ans1 == '' || ans2 == '' || ans3 == '' || ans4 == '' || correct == '') {
            alert("Please fill all required fields...!!!!!!\nCode and Reference Image are optional.");
          }
          else {
            let datas = new FormData();
            datas.append('CQ_id', cname);
            datas.append('Q_id', qid);
            datas.append('question', ques);
            datas.append('code', code);
            datas.append('correct', correct);
            datas.append('ans1', ans1);
            datas.append('ans2', ans2);
            datas.append('ans3', ans3);
            datas.append('ans4', ans4);
            datas.append('level', dlevel_check);
            datas.append('image', fileInput);
            $.ajax({
              url: '<?= $_SESSION['base_url']; ?>mcqinsert.php',
              type: 'post',
              data: datas,
              processData: false,
              contentType: false,
              success: function (res) {
                if (res == 1) {
                  swal({ title: 'Submitted!', text: "MCQ has been submitted successfully.", type: 'success' }, function () { window.location.reload(); });
                } else if (res == -2) {
                  swal({ title: 'MCQ Exists!', text: "MCQ already exists!", type: 'warning' });
                } else if (res == -3) {
                  swal({ title: 'File Error!', text: "There was an error with the uploaded file!", type: 'warning' });
                } else {
                  swal({ title: 'Oops!', text: res, type: 'error' }, function () { window.location.reload(); });
                }
              },
              error: function (xhr, status, msg) {
                swal({ title: 'Oops!', text: msg + " " + xhr + " " + status, type: 'error' });
              }
            });
          }
        }
      }
    });

    // Reset form data
    $("#resetdata").click(function () {
      document.getElementById("question").value = "";
      document.getElementById("QA1").value = "";
      document.getElementById("QA2").value = "";
      document.getElementById("QA3").value = "";
      document.getElementById("QA4").value = "";
      document.getElementById("QC_Ans").value = "";
      document.getElementById("Q_Code").value = "";
      document.getElementById("photo").value = ""; // Clear file input
      document.getElementById("preview").style.display = 'none'; // Hide preview

      var elements = document.getElementsByName("dlevel");
      for (var i = 0; i < elements.length; i++) {
        if (elements[i].type == "radio") {
          elements[i].checked = false;
        }
      }
    });
  });

  // Initialize DataTable for the view table
  const table = new DataTable("#quiz-insert-view");

  // Image preview for file input
  document.getElementById("photo").addEventListener("change", function (event) {
    const [file] = event.target.files;
    if (file) {
      const preview = document.getElementById("preview");
      preview.src = URL.createObjectURL(file);
      preview.style.display = "block";
    }
  });

  // Modal logic for viewing images from the table

  // Get the modal elements
  const imgModal = document.getElementById("imgModal");
  const modalImg = document.getElementById("modalImg");
  const closeModalSpan = document.getElementsByClassName("close")[0];

  // Function to open the modal, triggered by onclick="openModal(this)"
  function openModal(imgElement) {
    if (imgModal && modalImg) {
      imgModal.style.display = "block";
      modalImg.src = imgElement.src;
    }
  }

  // When the user clicks on <span> (x), close the modal
  if (closeModalSpan) {
    closeModalSpan.onclick = function () {
      imgModal.style.display = "none";
    }
  }

  // When the user clicks anywhere outside of the modal image, close it
  window.onclick = function (event) {
    if (event.target == imgModal) {
      imgModal.style.display = "none";
    }
  }
  // --- END: UNCHANGED JAVASCRIPT LOGIC ---
</script>