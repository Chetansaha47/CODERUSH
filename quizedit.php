<?php
session_start();
include "connection.php";
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  include "dashboard.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "editprofile.php");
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
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
$email = $_SESSION['email'];

?>
<script src="function1.js" type="text/javascript"></script>
<title>Code Update</title>
<style>
  /* --- General Style Enhancements --- */
  .card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    border: none;
    transition: all 0.3s ease-in-out;
  }

  .card:hover {
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
  }

  .card-title {
    font-weight: 600;
  }

  .page-title-header .page-title {
    font-weight: 700;
    color: #333;
  }

  /* --- Form Styling --- */
  .form-group label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #495057;
  }

  .form-control {
    border-radius: 8px;
    border: 1px solid #ced4da;
    transition: border-color 0.2s, box-shadow 0.2s;
  }

  .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
  }

  /* Custom Radio Buttons */
  .difficulty-selector {
    display: flex;
    gap: 15px;
    margin-bottom: 1.5rem;
  }

  .difficulty-selector label {
    cursor: pointer;
    padding: 10px 20px;
    border-radius: 50px;
    border: 1px solid #ddd;
    transition: all 0.3s;
    font-weight: 500;
  }

  .difficulty-selector input[type="radio"] {
    display: none;
  }

  .difficulty-selector input[type="radio"]:checked+label {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
  }

  .options-list {
    list-style: none;
    padding-left: 0;
  }

  .options-list li {
    display: flex;
    align-items: center;
    margin-bottom: 0.75rem;
  }

  .options-list li span {
    margin-right: 10px;
    font-weight: 600;
    background-color: #f1f1f1;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  /* Image Preview */
  #preview {
    width: 100%;
    max-width: 400px;
    height: auto;
    object-fit: cover;
    margin-top: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 5px;
  }

  .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
  }

  .thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid #ccc;
    border-radius: 8px;
    margin: 5px;
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .thumb:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  /* --- Modal Styling --- */
  .modal {
    display: none;
    position: fixed;
    z-index: 1050;
    padding-top: 100px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.9);
    animation: fadeIn 0.3s;
  }

  .modal-content {
    margin: auto;
    display: block;
    max-width: 80%;
    max-height: 80vh;
    border-radius: 10px;
  }

  .close {
    position: absolute;
    top: 25px;
    right: 45px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
  }

  .close:hover,
  .close:focus {
    color: #bbb;
    text-decoration: none;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
    }

    to {
      opacity: 1;
    }
  }
</style>

<div class="main-panel">
  <div class="content-wrapper">
    <div class="row page-title-header mb-4">
      <div class="col-12">
        <div class="page-header">
          <h4 class="page-title">Edit/Update Code</h4>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6 grid-margin stretch-card">
        <form class="forms-sample w-100" id="quiz-edit" onsubmit="return false;" enctype="multipart/form-data">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Quiz Edit Form</h4>
              <p class="card-description">Update your quiz question details below.</p>

              <div class="form-group">
                <label>Difficulty Level</label>
                <div class="difficulty-selector">
                  <input type="radio" id="easy" name="dlevel" value="E">
                  <label for="easy">Easy</label>

                  <input type="radio" id="medium" name="dlevel" value="M">
                  <label for="medium">Medium</label>

                  <input type="radio" id="hard" name="dlevel" value="H">
                  <label for="hard">Hard</label>
                </div>
              </div>

              <div class="form-group">
                <label for="CQ_id">Question Category</label>
                <select class="form-control" id="CQ_id" name="CQ_id">
                  <option disabled selected>Select a Category</option>
                  <?php
                  $sql = "SELECT * FROM category_student where sid='$email'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if ($data > 0) {
                    foreach ($data as $row) {
                      $category = $row['cname'];
                      ?>
                      <option value="<?php echo $row['cid']; ?>"><?php echo htmlspecialchars($category); ?></option>
                      <?php
                    }
                  } ?>
                </select>
              </div>

              <hr class="my-4">

              <label class="font-weight-bold" name="Q_id1" id="Q_id1"><?php echo "Question Id: $QID"; ?></label>
              <input style="display:none" type="text" id="Q_id" name="Q_id" value="<?php echo $_SESSION['Q_id']; ?>">

              <div class="form-group">
                <label for="question">Question</label>
                <input type="text" class="form-control" id="question" name="question" placeholder="Enter the question"
                  value="<?php echo htmlspecialchars($_SESSION['Question']); ?>">
              </div>

              <div class="form-group">
                <label for="code">Code (Optional)</label>
                <textarea cols="50" rows="8" class="form-control" id="code" name="code"
                  placeholder="Enter code snippet here..."><?php echo htmlspecialchars($_SESSION['code']); ?></textarea>
              </div>

              <div class="form-group">
                <label for="photo">Reference Image (Optional)</label>
                <input type="file" name="photo" id="photo" accept="image/*" class="form-control">
                <img id="preview" src="#" alt="Image Preview" style="display:none;">
              </div>

              <div class="form-group">
                <label>Options</label>
                <ul class="options-list">
                  <li><span>A</span><input type="text" class="form-control" id="QA1" name="ans1"
                      value="<?php echo htmlspecialchars($_SESSION['ANS1']); ?>"></li>
                  <li><span>B</span><input type="text" class="form-control" id="QA2" name="ans2"
                      value="<?php echo htmlspecialchars($_SESSION['ANS2']); ?>"></li>
                  <li><span>C</span><input type="text" class="form-control" id="QA3" name="ans3"
                      value="<?php echo htmlspecialchars($_SESSION['ANS3']); ?>"></li>
                  <li><span>D</span><input type="text" class="form-control" id="QA4" name="ans4"
                      value="<?php echo htmlspecialchars($_SESSION['ANS4']); ?>"></li>
                </ul>
              </div>

              <div class="form-group">
                <label for="QC_Ans">Correct Answer</label>
                <input type="text" class="form-control" name="correct" id="QC_Ans" placeholder="e.g., A"
                  value="<?php echo htmlspecialchars($_SESSION['CORRECT']); ?>">
              </div>

              <input class="btn btn-success mr-2" type="button" id="recordUpdate" value="Save Changes">
              <input type="button" name="cancel" class="btn btn-light" value="Cancel" id="resetdata" />
            </div>
          </div>
          <input type="hidden" id="D_level" name="D_level">
        </form>
      </div>

      <div class="col-lg-6 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Quiz Question List</h4>
            <p class="card-description">Select a question to modify or delete.</p>
            <div class="table-responsive">
              <table class="table table-striped table-hover" id="tableqwe">
                <thead>
                  <tr>
                    <th>Actions</th>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Level</th>
                    <th>Question</th>
                    <th>Code</th>
                    <th>Image</th>
                    <th>Opt A</th>
                    <th>Opt B</th>
                    <th>Opt C</th>
                    <th>Opt D</th>
                    <th>Answer</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = "SELECT * FROM tab_mcq where U_ID=(SELECT user_id FROM `tab_userprof` where email='$email' and v_lock='v' and user_type!='student') and v_lock='v'";
                  $stmt = $conn->query($sql);
                  if ($stmt) {
                    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    if (!empty($data)) {
                      $rowID = 0;
                      foreach ($data as $row) {
                        $rowID++;
                        $id = $row['Q_ID'];
                        ?>
                        <tr class="delete_mem<?php echo $id ?>">
                          <td data-label="Actions">
                            <button type="button" name="update" class="btn btn-success btn-sm" id="updateBtn"
                              onClick="setUpdateAction(<?php echo $row['Q_ID']; ?>, <?= $rowID ?>)">Update</button>
                            <button type="button" class="btn btn-danger btn-sm mt-1" name="delete"
                              onClick="setDeleteAction(<?php echo $row['Q_ID']; ?>)">Delete</button>
                          </td>
                          <td data-label="ID"><?php echo $row['Q_ID']; ?></td>
                          <td data-label="Category">
                            <?php
                            $cat_sql = "SELECT C_NAME, C_ID FROM `tab_category` WHERE `C_ID` = " . $row['C_ID'];
                            $cat_stmt = $conn->query($cat_sql);
                            $cat_data = $cat_stmt->fetch(PDO::FETCH_ASSOC);
                            $cat_name = "";
                            $cat_id = "";
                            if ($cat_data) {
                              $cat_name = $cat_data['C_NAME'];
                              $cat_id = $cat_data['C_ID'];
                              echo htmlspecialchars($cat_name);
                            } else {
                              echo '-?-';
                            }
                            ?>
                            <input type="hidden" name="cat_mcq_<?= $rowID; ?>" id="cat_mcq_<?= $rowID; ?>"
                              value="<?= htmlspecialchars($cat_id); ?>">
                          </td>
                          <td data-label="Level"><?php echo htmlspecialchars($row['D_Level']); ?></td>
                          <td data-label="Question"><?php echo htmlspecialchars($row['Question']); ?></td>
                          <td data-label="Code"><?php echo htmlspecialchars($row['code']); ?></td>
                          <td data-label="Image">
                            <?php if (!empty($row['img'])) { ?>
                              <img src="<?= $_SESSION['base_url'] . htmlspecialchars($row['img']); ?>"
                                alt="<?= "Q-" . $row['Q_ID']; ?>" class="thumb">
                            <?php } ?>
                          </td>
                          <td data-label="Opt A"><?php echo htmlspecialchars($row['ANS1']); ?></td>
                          <td data-label="Opt B"><?php echo htmlspecialchars($row['ANS2']); ?></td>
                          <td data-label="Opt C"><?php echo htmlspecialchars($row['ANS3']); ?></td>
                          <td data-label="Opt D"><?php echo htmlspecialchars($row['ANS4']); ?></td>
                          <td data-label="Answer"><?php echo htmlspecialchars($row['CORRECT']); ?></td>
                          <td data-label="Date"><?php echo htmlspecialchars($row['put_date']); ?></td>
                        </tr>
                      <?php }
                    }
                  }
                  $_SESSION['Q_id'] = NULL;
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include "footer.php"; ?>
</div>

<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg">
</div>

<script>
  window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      // Page loaded from bfcache, force a server-side check
      window.location.reload(); 
    }
  });
  function setUpdateAction(id, rowID) {
    const table1 = document.getElementById('tableqwe');
    const row = document.querySelector(`#cat_mcq_${rowID}`).closest('tr');
    if (!row) return;

    document.getElementById("Q_id1").textContent = "Question Id: " + id;
    document.getElementById("Q_id").value = row.cells[1].innerHTML;
    document.getElementById("CQ_id").value = document.getElementById('cat_mcq_' + rowID).value;
    document.getElementById("D_level").value = row.cells[3].innerHTML;
    document.getElementById("question").value = row.cells[4].innerHTML;
    document.getElementById("code").value = row.cells[5].innerHTML;
    document.getElementById("QA1").value = row.cells[7].innerHTML;
    document.getElementById("QA2").value = row.cells[8].innerHTML;
    document.getElementById("QA3").value = row.cells[9].innerHTML;
    document.getElementById("QA4").value = row.cells[10].innerHTML;
    document.getElementById("QC_Ans").value = row.cells[11].innerHTML;

    // Set radio button for difficulty
    const difficulty = document.getElementById("D_level").value;
    if (difficulty === "E") {
      document.getElementById("easy").checked = true;
    } else if (difficulty === "M") {
      document.getElementById("medium").checked = true;
    } else {
      document.getElementById("hard").checked = true;
    }

    // Handle image preview
    const preview = document.getElementById("preview");
    const imgInCell = row.cells[6].querySelector('img');
    if (imgInCell) {
      preview.src = imgInCell.src;
      preview.style.display = "block";
    } else {
      preview.src = "#";
      preview.style.display = "none";
    }
    document.getElementById('photo').value = ""; // Reset file input

    // Scroll to the form for better UX
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function setDeleteAction(id) {
    if (confirm("Are you sure want to delete this record?")) {
      $.ajax({
        type: "POST",
        url: "delete_code.php",
        data: { id: id },
        cache: false,
        success: function (html) {
          // You might want to check the response from delete_code.php
          // For now, just fading out.
          $(".delete_mem".concat(id)).fadeOut('slow');
        },
        error: function () {
          alert("Could not connect to the server to delete the record.");
        }
      });
    }
  }

  // Wait for the DOM to be fully loaded
  document.addEventListener("DOMContentLoaded", function () {

    // Reset form data
    $("#resetdata").click(function () {
      $('#quiz-edit').trigger("reset");
      const preview = document.getElementById("preview");
      preview.style.display = 'none';
      preview.src = '#';
    });

    // Handle form submission for update
    $("#recordUpdate").click(function () {
      const form = document.getElementById('quiz-edit');
      const formData = new FormData(form);

      $.ajax({
        url: "<?= $_SESSION['base_url'] ?>mcq_edit_backend.php",
        data: formData,
        type: 'POST',
        processData: false,
        contentType: false,
        success: function (response) {
          if (response == 1) {
            alert("The MCQ has been modified successfully. MCQ ID: " + formData.get('Q_id'));
            window.location.reload();
          } else if (response == -1) {
            alert("A connection error occurred. Please try again later.");
            window.location.reload();
          } else {
            alert("An error occurred: " + response);
          }
        },
        error: function () {
          alert("The server could not be reached. Please check your connection.");
        }
      });
    });

    // Handle file input change for image preview
    document.getElementById("photo").addEventListener("change", function (event) {
      const [file] = event.target.files;
      if (file) {
        const preview = document.getElementById("preview");
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
      }
    });

    // Initialize DataTable for the questions table
    if (typeof DataTable !== 'undefined') {
      const table = new DataTable("#tableqwe");
    }

    // --- Modern Image Modal Logic ---
    const modal = document.getElementById("imgModal");
    const modalImg = document.getElementById("modalImg");
    const closeModal = document.querySelector("#imgModal .close");
    const tableBody = document.querySelector("#tableqwe tbody");

    // Event delegation for opening the modal
    if (tableBody) {
      tableBody.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('thumb')) {
          modal.style.display = "block";
          modalImg.src = e.target.src;
        }
      });
    }

    // Close the modal
    const closeTheModal = () => {
      modal.style.display = "none";
    }

    closeModal.onclick = closeTheModal;

    // Close modal when clicking outside the image
    window.onclick = function (event) {
      if (event.target == modal) {
        closeTheModal();
      }
    }
  });

</script>