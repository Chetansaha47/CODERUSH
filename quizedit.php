<?php
session_start();
include "connection.php";
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  include "dashboard.php";
} else if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) { 
  header("location:".$_SESSION['base_url']."editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  header("location:".$_SESSION['base_url']."student/container.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
  header("location:".$_SESSION['base_url']."student/index.php");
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
  #preview {
    width: 500px;
    height: 500px;
    object-fit: cover;
    margin-top: 10px;
    border: 1px solid #ccc;
  }

  .thumb {
    width: 150px;
    cursor: pointer;
    border: 2px solid #ccc;
    border-radius: 8px;
    margin: 10px;
    transition: 0.3s;
  }

  .thumb:hover {
    border-color: #333;
  }

  /* Modal background */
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
    background-color: rgba(0, 0, 0, 0.8);
  }

  /* Modal image */
  .modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 80%;
    border-radius: 10px;
    box-shadow: 0 0 15px #000;
  }

  /* Close button */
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

  .close:hover {
    color: #ff5555;
  }
</style>
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row page-title-header">
      <div class="col-12">
        <div class="page-header">
          <h4 class="page-title">Edit/Update Code</h4>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 align-items-stretch grid-margin">
        <form class="forms-sample" id="quiz-edit" onsubmit="return false;" enctype="multipart/form-data">
          <div class="card">
            <div class="card-body">
              <h5>Please select difficulty level:</h5>
              <div>
                <input type="radio" id="easy" name="dlevel" value="E">
                <label for="contactChoice1">Easy</label>

                <input type="radio" id="medium" name="dlevel" value="M">
                <label for="contactChoice2">Medium</label>

                <input type="radio" id="hard" name="dlevel" value="H">
                <label for="contactChoice3">Hard</label>
              </div>
              <div class="mb-2">
                <h5>Question Category:</h5>
                <select class="form-control" id="CQ_id" name="CQ_id">
                  <option disabled selected>Select One</option>

                  <?php
                  $sql = "SELECT * FROM category_student where sid='$email'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if ($data > 0) {
                    foreach ($data as $row) {
                      $category = $row['cname'];
                      //$id =$row['C_ID'];
                  
                      ?>
                      <option value="<?php echo $row['cid']; ?>"><?php echo $category; ?> </option>
                      <?php
                    }

                  } ?>
                </select>
              </div>
              <h4 class="card-title">Quiz Edit form</h4>
              <p class="card-description"> Update your quiz question </p>

              <label name="Q_id1" id="Q_id1"><?php echo "Question Id: $QID"; ?></label>
              <input style="display:none" type="text" id="Q_id" name="Q_id"
                value="<?php echo $_SESSION['Q_id']; ?>">
              <div class="form-group">
                <label for="exampleInputEmail1">Question</label>
                <input type="text" class="form-control" id="question" name="question"
                  value="<?php echo $_SESSION['Question']; ?>">
              </div>
              <div class="form-group">
                <label for="exampleInputEmail2">Code(Optional) </label>
                <textarea cols="50" rows="8" class="form-control" id="code"
                  name="code"><?php echo $_SESSION['code']; ?></textarea>
              </div>
              <div class="form-group">
                <label for="exampleInputEmail2">Reference Image(Optional)</label>
                <input type="file" name="photo" id="photo" accept="image/*" class="form-control">
                <img id="preview" src="#" alt="Preview" style="display:none;">
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">Options </label>
                <ul>
                  <li>A<input type="text" class="form-control" id="QA1" name="ans1"
                      value="<?php echo $_SESSION['ANS1']; ?>"></li>
                  <li>B<input type="text" class="form-control" id="QA2" name="ans2"
                      value="<?php echo $_SESSION['ANS2']; ?>"></li>
                  <li>C<input type="text" class="form-control" id="QA3" name="ans3"
                      value="<?php echo $_SESSION['ANS3']; ?>"></li>
                  <li>D<input type="text" class="form-control" id="QA4" name="ans4"
                      value="<?php echo $_SESSION['ANS4']; ?>"></li>
                </ul>
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">Answer </label>
                <input type="text" class="form-control" name="correct" id="QC_Ans"
                  value="<?php echo $_SESSION['CORRECT']; ?>">
              </div>
              <input class="btn btn-success" type="button" id="recordUpdate" value="Save">

              <input type="button" name="cancel" class="btn btn-info" value="Cancel" id="resetdata" />
            </div>
          </div>
          <input type="text" id="D_level" name="D_level" hidden>
        </form>
      </div>
      <div class="col-md-6 align-items-stretch grid-margin">

        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Quiz view form</h4>
            <p class="card-description"> Select your option here </p>
            <div class="table-responsive">
              <table class="table table-striped table-hover" id="tableqwe">
                <thead>
                  <tr>

                    <th>Modify</th>
                    <th>Q ID</th>
                    <th>Question Category</th>
                    <th>Level</th>
                    <th>Question</th>
                    <th>Code</th>
                    <th>IMG</th>
                    <th>Option A</th>
                    <th>Option B</th>
                    <th>Option C</th>
                    <th>Option D</th>
                    <th>Answer</th>
                    <th>Date</th>

                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = "SELECT * FROM tab_mcq where U_ID=(SELECT user_id FROM `tab_userprof` where email='$email' and v_lock='v' and user_type!='student') and v_lock='v'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if (!empty($data)) {
                    $rowID = 0;
                    foreach ($data as $row) {
                      $rowID++;
                      $id = $row['Q_ID'];
                      ?>
                      <tr class="delete_mem<?php echo $id ?>">
                        <td>
                          <input type="button" name="update" value="Update" class="btn btn-success" id="updateBtn"
                            onClick="setUpdateAction(<?php echo $row["Q_ID"]; ?>, <?= $rowID ?>)" />

                          <input type="button" class="btn btn-danger" name="delete"
                            onClick="setDeleteAction(<?php echo $row["Q_ID"]; ?>)" value="Delete" />
                        </td>
                        <td><?php echo $row['Q_ID']; ?></td>
                        <td>
                          <?php
                          $sql = "SELECT * FROM `tab_category` WHERE `C_ID` = " . $row['C_ID'] . ";";
                          $data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                          $cat = "";
                          if (!empty($data) && isset($data[0]['C_NAME'])) {
                            echo $data[0]['C_NAME'];
                            $cat = $data[0]['C_ID'];
                          } else {
                            echo '-?-';
                          }
                          ?>
                          <input type="text" name="cat_mcq_<?=$rowID;?>" id="cat_mcq_<?=$rowID;?>" value="<?= $cat; ?>" hidden>
                        </td>
                        <td><?php echo $row['D_Level']; ?></td>
                        <td><?php echo $row['Question']; ?></td>
                        <td><?php echo $row['code']; ?></td>
                        <td><?php if (isset($row['img']) && $row['img'] != "") { ?><img
                              src="<?= $_SESSION['base_url'] . $row['img']; ?>" alt="<?= "Question - " . $row['Q_ID']; ?>"
                              class="thumb" id="myImg_<?= $i; ?>" onload="myFunc(this.id);"><?php } else { ?>
                            ---
                          <?php } ?>
                        </td>
                        <td><?php echo $row['ANS1']; ?></td>
                        <td><?php echo $row['ANS2']; ?></td>
                        <td><?php echo $row['ANS3']; ?></td>
                        <td><?php echo $row['ANS4']; ?></td>
                        <td><?php echo $row['CORRECT']; ?></td>
                        <td><?php echo $row['put_date']; ?></td>

                      </tr>
                    <?php }
                  }
                  $_SESSION['Q_id'] = NULL ?>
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

</div>
</div>
<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg" src="">
</div>
<script>

  function setUpdateAction(id, rowID) {
    var Qid = id;
    var table1 = document.getElementById('tableqwe');
    document.getElementById("Q_id1").textContent = "Question Id: " + Qid;
    for (var i = 1; i < table1.rows.length; i++) {
      table1.rows[i].onclick = function () {
        rIndex = this.rowIndex;

        document.getElementById("Q_id").value = this.cells[1].innerHTML;
        document.getElementById("CQ_id").value = document.getElementById('cat_mcq_'+rowID).value;
        document.getElementById("D_level").value = this.cells[3].innerHTML;
        document.getElementById("question").value = this.cells[4].innerHTML;
        document.getElementById("code").value = this.cells[5].innerHTML;
        document.getElementById("QA1").value = this.cells[7].innerHTML;
        document.getElementById("QA2").value = this.cells[8].innerHTML;
        document.getElementById("QA3").value = this.cells[9].innerHTML;
        document.getElementById("QA4").value = this.cells[10].innerHTML;
        document.getElementById("QC_Ans").value = this.cells[11].innerHTML;

        if (document.getElementById("D_level").value == "E") {
          document.getElementById("easy").checked = true;
        }
        else if (document.getElementById("D_level").value == "M") {
          document.getElementById("medium").checked = true;
        }
        else {
          document.getElementById("hard").checked = true;
        }
        const preview = document.getElementById("preview");
        if (this.cells[6].querySelector('img')) {
          let img_src = this.cells[6].querySelector('img').src;
          if (img_src != "") {
            document.getElementById('photo').value = "";
            preview.src = img_src;
            preview.style.display = "block";
          } else {
            if (preview.style.display == "block") {
              preview.style.display = "none";
            }
          }
        } else {
          if (preview.style.display == "block") {
            preview.style.display = "none";
          }
        }
      }
    }

  }

  function setDeleteAction(id) {
    var Qid = id;
    if (confirm("Are you sure want to delete these rows?")) {
      $.ajax({
        type: "POST",
        url: "delete_code.php",
        data: ({
          id: Qid
        }),
        cache: false,
        success: function (html) {
          $(".delete_mem" + id).fadeOut('slow');
        }
      });
    } else {
      return false;
    }
  }

  $(document).ready(function () {
    $("#resetdata").click(function () {
      document.getElementById("question").value = "";
      document.getElementById("QA1").value = "";
      document.getElementById("QA2").value = "";
      document.getElementById("QA3").value = "";
      document.getElementById("QA4").value = "";
      document.getElementById("QC_Ans").value = "";
      document.getElementById("code").value = "";
      var elements = document.getElementsByTagName("input");
      for (var i = 0; i < elements.length; i++) {
        if (elements[i].type == "radio") {
          elements[i].checked = false;
        }
      }
    });
    $("#recordUpdate").click(function () {
      const form_data = new FormData(document.getElementById('quiz-edit'));

      $.ajax({
        url: "<?= $_SESSION['base_url'] ?>mcq_edit_backend.php",
        data: form_data,
        type: 'post',
        processData: false,
        contentType: false,
        success: function (response) {
          if (response == -1) {
            alert("The connection cannot be established with the server at this moment try again later.");

            window.location.reload();
          } else if (response == 1) {
            alert("The mcq has been modified. MCQ ID : " + form_data.get('Q_id'));

            window.location.reload();
          } else {
            alert(response);
            // alert("The question (Q - " + form_data.get('Q_id') + ") is not available in the server.");
            // window.location.reload();
          }
        },
        error: function () {
          alert("Server cannot be reached at this moment.");
        }
      });
    });
  });
  document.getElementById("photo").addEventListener("change", function (event) {
    const [file] = event.target.files;
    if (file) {
      const preview = document.getElementById("preview");
      preview.src = URL.createObjectURL(file);
      preview.style.display = "block";
    }
  });
  const table = new DataTable("#tableqwe");
  
  document.getElementById("photo").addEventListener("change", function (event) {
    const [file] = event.target.files;
    if (file) {
      const preview = document.getElementById("preview");
      preview.src = URL.createObjectURL(file);
      preview.style.display = "block";
    }
  });

  var modal = document.getElementById("imgModal");
  var modalImg = document.getElementById("modalImg");
  var span = document.getElementsByClassName("close")[0];

  // When thumbnail is clicked
  function myFunc(id) {
    document.getElementById(id).onclick = function () {
      modal.style.display = "block";
      modalImg.src = this.src; // set clicked image src
    };
  }

  // Close modal when X clicked
  span.onclick = function () {
    modal.style.display = "none";
  }

  // Close modal when clicking outside image
  modal.onclick = function (e) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  }
</script>