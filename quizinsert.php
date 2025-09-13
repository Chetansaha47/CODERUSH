<?php
session_start();
include "connection.php";
if (isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 'teacher' || $_SESSION['user_type'] == 'admin')) {
  include "dashboard.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  //echo 'My session..';
  header("location:http://localhost/CODERUSH/student/container.php");
  exit();
  //echo $_SESSION['user_id'];
} else {
  header("location:http://localhost/CODERUSH/login.php");
  exit();
}

$email = $_SESSION['email'];
?>
<script>
  function setCategory() {
    var ID = document.getElementById("C_ID").value;

    document.getElementById("CQ_id").value = ID;
    document.getElementById("cname").innerHTML = "Category : " + ID;
  } 
</script>
<script src=""></script>
<!--<script language="javascript" src="function1.js" type="text/javascript"></script>
<script language="javascript" src="SaveData1.js" type="text/javascript"></script>-->
<title>MCQ Insert</title>
<!-- partial -->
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
    <!-- Page Title Header Starts-->
    <div class="row page-title-header">
      <div class="col-12">
        <div class="page-header">
          <h4 class="page-title">Build MCQ</h4>
          <div class="col-md-2"></div>
          <div class="col-md-6">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Select Category</label>
              <div class="col-sm-6">
                <select class="form-control" id="C_ID" onchange="run1()">
                  <option value="" disabled selected>Select One</option>

                  <?php
                  include("connection.php");
                  $sql = "SELECT * FROM category_student where sid='$email'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if ($data > 0) {
                    foreach ($data as $row) {
                      $category = $row['cname'];
                      //$id =$row['C_ID'];
                  
                      ?>
                      <option value="<?php echo $category; ?>"><?php echo $category; ?> </option>
                      <?php
                    }

                  } ?>
                </select>
              </div>
              <input id="selcat" type="hidden">
              <span class="input-group-append" allign="right">
                <input type="button" name="update" value="Set" class="btn btn-success mr-1" onClick="setCategory();" />
                <a href="" class="btn btn-danger" name="delete" value="Reset">Reset</a>
                <!-- <input type="button" class="btn btn-danger" name="delete" value="Reset" />-->
              </span>

            </div>
          </div>
          <script>
            function run1() {
              document.getElementById("selcat").value = document.getElementById("C_ID").value;
            }
          </script>
        </div>
      </div>
      <p id='result'></p>
      <?php
      if (isset($_REQUEST['Message'])) {
        if ($_REQUEST['Message'] == "Insert data successfully...") {
          echo "<label valign='center' class='btn btn-success'>" . $_REQUEST['Message'] . "</label>";
        } else {
          echo "<label valign='center' class='btn btn-danger'>" . $_REQUEST['Message'] . "</label>";
        }
        $_REQUEST['Message'] = null;
        $_POST['Message'] = null;
      } else {
        echo "<label></label>";
      }

      ?>
    </div>
    <form class="forms-sample" id="frm">
      <h5>Please select difficulty level:</h5>
      <div>
        <input type="radio" id="easy" name="dlevel" value="E">
        <label for="contactChoice1">Easy</label>

        <input type="radio" id="medium" name="dlevel" value="M">
        <label for="contactChoice2">Medium</label>

        <input type="radio" id="hard" name="dlevel" value="H">
        <label for="contactChoice3">Hard</label>
      </div>
    </form>
  </div>
  <!-- Page Title Header Ends-->

  <div class="row">
    <div class="col-md-6 d-flex align-items-stretch grid-margin">
      <div class="row flex-grow">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Quiz entry form</h4>
              <label for="exampleInputEmail2" id="cname">Category : <?php $Category ?></label>
              <?php

              $STH = $conn->prepare("SELECT count(*)+1 as 'ID' FROM tab_mcq where v_lock='v'");
              $exe = $STH->execute();
              if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {

                if (!empty($result['ID'])) {
                  $_SESSION['Q_id'] = $result['ID'];
                  //echo $_SESSION['Q_id']; 
                } else {
                  echo "None";
                }
              }
              ?>
              <?php

              $STH = $conn->prepare("SELECT count(*)+1 as 'sl' FROM tab_mcq where u_id=(select id from user_login where uname='$email' and v_lock='v' and user_type!='student') and v_lock='v'");
              $exe = $STH->execute();
              if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {

                if (!empty($result['sl'])) {
                  $_SESSION['sl'] = $result['sl'];
                  //echo $_SESSION['Q_id']; 
                } else {
                  echo "None";
                }
              }
              ?>

              <form class="forms-sample" id="myForm" method="post" action="#">
                <label name="Q_id1">Question Serial: <?php echo $_SESSION['sl']; ?></label>
                <input type="hidden" name="CQ_id" id="CQ_id" value="<?php echo $category; ?>">

                <input type="hidden" name="Q_id" id="Q_id" value="<?php echo $_SESSION['Q_id']; ?>">
                <input type="hidden" name="uid" id="u_id" value="<?php echo $_SESSION['email']; ?>">
                <div class="form-group">
                  <label for="exampleInputEmail1">Question</label>
                  <input type="text" class="form-control" name="question" id="question"
                    placeholder="Enter your question">
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail2">Code(Optional)</label>
                  <textarea cols="100" rows="10" class="form-control" id="Q_Code" name="code"
                    placeholder="Enter your sample code"></textarea>
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail2">Reference Image(Optional)</label>
                  <input type="file" name="photo" id="photo" accept="image/*" class="form-control">
                  <img id="preview" src="#" alt="Preview" style="display:none;">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Options </label>
                  <ul>
                    <li>A<input type="text" class="form-control" name="ans1" id="QA1" placeholder="Enter answer 1"></li>
                    <li>B<input type="text" class="form-control" name="ans2" id="QA2" placeholder="Enter answer 2"></li>
                    <li>C<input type="text" class="form-control" name="ans3" id="QA3" placeholder="Enter answer 3"></li>
                    <li>D<input type="text" class="form-control" name="ans4" id="QA4" placeholder="Enter answer 4"></li>
                  </ul>
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Answer </label>
                  <input type="text" class="form-control" name="correct" id="QC_Ans" placeholder="Enter corect answer">
                </div>
                <input type="button" class="btn btn-success" id="savedata" value="Save Record">
                <!-- <button type="submit" class="btn btn-success mr-2"  id="submitFormData"  onclick="SubmitFormData();" name="insert" value="submit">Submit</button>
                         <button type="button" id="submitFormData"  onClick="SubmitFormData();" class="btn btn-success">Save Record</button>-->
                <button type="button" class="btn btn-danger" name="reset" id="resetdata">Cancel</button>

              </form>

            </div>
          </div>
        </div>

      </div>
    </div>



    <!-- code for table show -->

    <div class="col-md-6 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Quiz view form</h4>
          <p class="card-description"> Select your option here </p>
          <form class="forms-sample">
            <div class="form-group">
              <div class="table-responsive">
                <table class="table table-striped table-hover" id="quiz-insert-view">
                  <thead>
                    <tr>
                      <th>Q ID</th>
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
                    include("connection.php");
                    $sql = "SELECT * FROM tab_mcq where U_ID=(SELECT user_id FROM `tab_userprof` where email='$email' and v_lock='v' and user_type!='student') and v_lock='v'";
                    //$index = mysqli_query($conn,$sql);
                    //echo $sql;
                    //$index=$conn->prepare($sql);
                    //$exe=$index->execute();
                    //if($exe > 0)
                    //{
                    $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                    if ($data > 0) {
                      $i = 0;
                      //while ($row = $index->fetchAll(PDO::FETCH_ASSOC)) {
                      foreach ($data as $row) { 
                        $i++;
                        ?>
                        <tr>
                          <td><?php echo $row['Q_ID']; ?></td>
                          <td><?php echo $row['D_Level']; ?></td>
                          <td><?php echo $row['Question']; ?></td>
                          <td><?php echo $row['code']; ?></td>
                          <td><?php if (isset($row['img']) && $row['img'] != "") { ?><img
                                src="http://localhost/CODERUSH/<?= $row['img']; ?>" alt="<?= "Question - " . $row['Q_ID']; ?>"
                                class="thumb" id="myImg_<?= $i; ?>" onload="myFunc(this.id);"><?php } else {
                            echo "---";
                          } ?>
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
          </form>
        </div>
      </div>
    </div>

  </div>
</div>
</div>
</div>
</div>
<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg" src="">
</div>
<script>
  $(document).ready(function () {
    $("#savedata").click(function () {
      var dlevel_check = $('input:radio[name=dlevel]:checked').val();
      var cate = $("#selcat").val();
      if (!dlevel_check) {
        alert("Please select your question difficulty level first...");
        return false;
      }
      if (cate == '') {
        alert("Please select your question category as bove and click Set Button...");
        return false;
      }
      else {
        //var dlevel=dlevel_check;
        //alert (dlevel_check);
        var qid = $("#Q_id").val();
        var cname = $("#CQ_id").val();
        //var c_name=$("#cname").id();
        var ques = $("#question").val();
        var code = $("#Q_Code").val();
        var ans1 = $("#QA1").val();
        var ans2 = $("#QA2").val();
        var ans3 = $("#QA3").val();
        var ans4 = $("#QA4").val();
        var correct = $("#QC_Ans").val();
        var uid = $("#u_id").val();
        //var formData = $('#myForm').serialize();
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
            alert("Please fill all fields...!!!!!!\nCode(Optional), Refference Image(Opyional)");
          }
          else {
            $.ajax({
              url: 'http://localhost/CODERUSH/mcqinsert.php',
              type: 'post',
              data: { 'CQ_id': cname, 'Q_id': qid, 'question': ques, 'correct': correct, 'ans1': ans1, 'ans2': ans2, 'ans3': ans3, 'ans4': ans4, 'level': dlevel_check, 'code': code },
              success: function (res) {
                if (res == 1) {
                  swal({ title: 'Submitted!', text: "MCQ has been submitted successfully.", type: 'success' }, function () {
                    window.location.reload();
                  });
                } else if (res == -2) {
                  swal({ title: 'MCQ Exits!', text: "MCQ already exists!", type: 'warning' });
                } else {
                  swal({ title: 'Oops!', text: res, type: 'error' }, function () {
                    window.location.reload();
                  });
                }
              },
              error: function () {
                swal({ title: 'Oops!', text: "The server is cracked or cannot be reached at this moment!", type: 'error' });
              }
            });
          }
        } else {
          if (qid == '' || cname == '' || ques == '' || ans1 == '' || ans2 == '' || ans3 == '' || ans4 == '' || correct == '') {
            alert("Please fill all fields...!!!!!!\nCode(Optional), Refference Image(Opyional)");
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
              url: 'http://localhost/CODERUSH/mcqinsert.php',
              type: 'post',
              data: datas,
              processData: false,
              contentType: false,
              success: function (res) {
                if (res == 1) {
                  swal({ title: 'Submitted!', text: "MCQ has been submitted successfully.", type: 'success' }, function () {
                    window.location.reload();
                  });
                } else if (res == -2) {
                  swal({ title: 'MCQ Exits!', text: "MCQ already exists!", type: 'warning' });
                } else if (res == -3) {
                  swal({ title: 'File Error!', text: "The uploaded file is occuring error!", type: 'warning' });
                } else {
                  swal({ title: 'Oops!', text: res, type: 'error' }, function () {
                    window.location.reload();
                  });
                }
              },
              error: function (xhr, status, msg) {
                swal({ title: 'Oops!', text: msg + "  " + xhr + "  " + status, type: 'error' });
              }
            });
          }
        }
      }
    });
    $("#resetdata").click(function () {

      document.getElementById("question").value = "";
      document.getElementById("QA1").value = "";
      document.getElementById("QA2").value = "";
      document.getElementById("QA3").value = "";
      document.getElementById("QA4").value = "";
      document.getElementById("QC_Ans").value = "";
      document.getElementById("Q_Code").value = "";
      var elements = document.getElementsByTagName("input");
      for (var i = 0; i < elements.length; i++) {
        if (elements[i].type == "radio") {
          elements[i].checked = false;
        }
      }
    });
  });

  const table = new DataTable("#quiz-insert-view", {const table = new DataTable("#quiz-insert-view", {
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'pdfHtml5',
        title: 'My Table Export',
        text: 'Download PDF'
      }
    ]
  });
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
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'pdfHtml5',
        title: 'My Table Export',
        text: 'Download PDF'
      }
    ]
  });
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
<?php include("footer.php") ?>