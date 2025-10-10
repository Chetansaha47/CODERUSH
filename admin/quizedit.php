<?php session_start();
include_once "connection.php";
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include("dashboard.php");
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }
  $email = $_SESSION['email'];

?>
  <script src="function1.js" type="text/javascript"></script>
  <title>MCQ Update</title>
  <!-- partial -->
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Edit/Update Code</h4>
            <!-- <div class="quick-link-wrapper w-100 d-md-flex flex-md-wrap">
                    <ul class="quick-links">
                      <li><a href="#">ICE Market data</a></li>
                      <li><a href="#">Own analysis</a></li>
                      <li><a href="#">Historic market data</a></li>
                    </ul>
                    <ul class="quick-links ml-auto">
                      <li><a href="#">Settings</a></li>
                      <li><a href="#">Analytics</a></li>
                      <li><a href="#">Watchlist</a></li>
                    </ul>
                  </div> -->
          </div>
        </div>

      </div>


      <div class="row">
        <div class="col-md-4 d-flex align-items-stretch grid-margin">
          <form class="forms-sample" id="edit_quiz_form" onsubmit="return false;" method="post">

            <div class="row flex-grow">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Quiz Edit form</h4>

                    <label name="Q_id1" id="Q_id1"></label>
                    <input style="display:none" type="text" id="Q_id" name="Q_id">
                    <div class="form-group">
                      Difficulty Level:
                      <div>

                        <div class="d-flex">
                          <input type="radio" id="easy" name="dlevel" value="E" class="mr-2">
                          Easy (E)
                        </div>

                        <div class="d-flex">
                          <input type="radio" id="medium" name="dlevel" value="M" class="mr-2">
                          Medium (M)
                        </div>

                        <div class="d-flex">
                          <input type="radio" id="hard" name="dlevel" value="H" class="mr-2">
                          Hard (H)
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Question</label>
                      <input type="text" class="form-control" id="question" name="question">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail2">Code(Optional) </label>
                      <textarea cols="50" rows="8" class="form-control" id="code" name="code"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword1">Options </label>
                      <ul>
                        <li>A<input type="text" class="form-control" id="QA1" name="ans1"></li>
                        <li>B<input type="text" class="form-control" id="QA2" name="ans2"></li>
                        <li>C<input type="text" class="form-control" id="QA3" name="ans3"></li>
                        <li>D<input type="text" class="form-control" id="QA4" name="ans4"></li>
                      </ul>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword1">Answer </label>
                      <input type="text" class="form-control" name="correct" id="QC_Ans">
                    </div>

                    <input class="btn btn-success" type="button" id="recordUpdate" value="Save">

                    <input type="button" name="cancel" class="btn btn-info" value="Cancel" id="resetdata" /><br>
                  </div>
                </div>
              </div>

            </div>
          </form>
        </div>

        <div class="col-md-8 grid-margin stretch-card">

          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Quiz view form</h4>
              <form class="forms-sample">
                <div class="form-group">
                  <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tableqwe">
                      <thead>
                        <tr class="text-center">
                          <!--<th>Select</th>-->
                          <th>Modify</th>
                          <th>Q ID</th>
                          <th>Level</th>
                          <th>Question</th>
                          <th>Code</th>
                          <th style="display: none;">A1</th>
                          <th style="display: none;">A2</th>
                          <th style="display: none;">A3</th>
                          <th style="display: none;">A4</th>
                          <th>Answer</th>
                          <th style="display: none;">C_ID</th>
                          <th style="display: none;">U_ID</th>
                          <th>Date</th>

                        </tr>

                      </thead>
                      <tbody>
                        <?php
                        include_once "connection.php";

                        $uid = $_SESSION['user_id'];

                        $sql = "SELECT DISTINCT * FROM tab_mcq where v_lock='v';";
                        $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                        if ($data > 0) {
                          $rowID = 1;
                          //while ($row = $index->fetchAll(PDO::FETCH_ASSOC)) { 
                          foreach ($data as $row) {
                            $id = $row['Q_ID'];
                        ?>
                            <tr class="delete_mem<?php echo $id ?>">
                              <!--<td><input type="checkbox" name="users[]"
						                    value="<?php echo $row['Q_ID']; ?>"></td>-->
                              <td>
                                <input type="button" name="update" value="Update" class="btn btn-success" id="updateBtn"
                                  onClick="setUpdateAction(<?php echo $row["Q_ID"]; ?>)" />

                                <input type="button" class="btn btn-danger" name="delete" onClick="del_mcq(<?= $row['Q_ID']; ?>);" value="Delete" />
                              </td>
                              <td><?php echo $row['Q_ID']; ?></td>
                              <td id='level'><?php echo $row['D_Level']; ?></td>
                              <td id='Question'><?php echo $row['Question']; ?></td>
                              <td id="Code"> <?= isset($row['code']) && $row['code'] != '' ? $row['code'] : ''; ?> </td>
                              <th style="display: none;"><?= isset($row['ANS1']) && $row['ANS1'] != '' ? $row['ANS1'] : ''; ?></th>
                              <th style="display: none;"><?= isset($row['ANS2']) && $row['ANS2'] != '' ? $row['ANS2'] : ''; ?></th>
                              <th style="display: none;"><?= isset($row['ANS3']) && $row['ANS3'] != '' ? $row['ANS3'] : ''; ?></th>
                              <th style="display: none;"><?= isset($row['ANS4']) && $row['ANS4'] != '' ? $row['ANS4'] : ''; ?></th>
                              <td><?php echo $row['CORRECT']; ?></td>

                              <th style="display: none;"><?= $row['C_ID'] ?? ''; ?></th>
                              <th style="display: none;"><?= $row['U_ID'] ?? ''; ?></th>

                              <td><?php echo $row['put_date']; ?></td>

                            </tr>

                        <?php $rowID++;
                          }
                        }
                        $_SESSION['Q_id'] = NULL ?>
                        <!--<tr>
                              <td colspan="4"><input type="button" name="update" value="Update"
                                onClick="setUpdateAction();" /> <input type="button" name="delete"
                                value="Delete" onClick="setDeleteAction();" /></td>     style="display:none"
                              </tr>-->
                      </tbody>
                    </table>
                  </div>
                  <input type="text" style="display:none" id="c_id">
                  <input type="text" style="display:none" id="u_id">
                  <input type="text" style="display:none" id="D_level">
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

  <script>
    function setUpdateAction(id) {
      var Qid = id;
      var table1 = document.getElementById('tableqwe');
      document.getElementById("Q_id1").textContent = "Question Id: " + Qid;
      for (var i = 1; i < table1.rows.length; i++) {
        table1.rows[i].onclick = function() {
          rIndex = this.rowIndex;
          // console.log(this.cells[0].innerHTML);

          document.getElementById("Q_id").value = this.cells[1].innerHTML;
          document.getElementById("D_level").value = this.cells[2].innerHTML;
          document.getElementById("question").value = this.cells[3].innerHTML;
          document.getElementById("code").value = (this.cells[4].innerHTML == 'none' ? '' : this.cells[4].innerHTML);
          document.getElementById("QA1").value = this.cells[5].innerHTML;
          document.getElementById("QA2").value = this.cells[6].innerHTML;
          document.getElementById("QA3").value = this.cells[7].innerHTML;
          document.getElementById("QA4").value = this.cells[8].innerHTML;
          document.getElementById("QC_Ans").value = this.cells[9].innerHTML;

          document.getElementById("c_id").value = this.cells[10].innerHTML;
          document.getElementById("u_id").value = this.cells[11].innerHTML;
          if (document.getElementById("D_level").value == "E") {
            document.getElementById("easy").checked = true;
          } else if (document.getElementById("D_level").value == "M") {
            document.getElementById("medium").checked = true;
          } else if (document.getElementById("D_level").value == "H") {
            document.getElementById("hard").checked = true;
          }
        }
      }
    }

    $(document).ready(function() {
      $("#resetdata").click(function() {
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
      $("#recordUpdate").click(function() {
        var dlevel_check = $('input:radio[name=dlevel]:checked').val();
        if (!dlevel_check) {
          alert("Please select your question difficulty level first...");
          return false;
        } else {
          var Qid = $("#Q_id").val();
          var c_id = $("#c_id").val();
          var u_id = $("u_id").val();
          var ques = $("#question").val();
          var code = 'none';
          if ($("#code").val() != 'undefined' || $("#code").val() != null || $("#code").val() != '') {
            code = $("#code").val();
          }
          var ans1 = $("#QA1").val();
          var ans2 = $("#QA2").val();
          var ans3 = $("#QA3").val();
          var ans4 = $("#QA4").val();
          var correct = $("#QC_Ans").val();
          //var uid=$("#email").val();
          if (confirm("Are you sure want to update this rows?")) {
            if (Qid == '' || c_id == '' || u_id == '') {
              alert("Please fill all fields...!!!!!!\nCode(Optional)");
            } else {
              //alert(document.getElementById("u_id").value);
              //  $.ajax({
              //     type: "POST",
              //     url: "edit_code.php",
              //     data:({
              //       Q_id: Qid,
              //       CQ_id: c_id,
              //       uid: u_id,
              //       question: ques,
              //       code: code,
              //       ans1: ans1,
              //       ans2: ans2,
              //       ans3: ans3,
              //       ans4: ans4,
              //       correct: correct
              //     }),

              //     cache: false,
              //     success:function(response){
              //       $("#responds").append(response);
              //       $('#contentText').val("")
              //       },
              //       error:function (xhr, ajaxOptions, thrownError){
              //         alert(thrownError);
              //       }
              //if(data=="Insert Update successfully...")
              //console.log(result);
              //$(".delete_mem" + data).fadeOut('slow');
              // $("#code").html(data)
              //alert(data);}
              //else{
              //alert("Faill....");
              // }

              // document.getElementById("code").innerHTML += data.Question;
              //document.getElementById("question").value = document.getElementById('Question'+rowID+'').innerHTML;


              //}
              //);
              window.location.href = "edit_code.php?c_id=" + c_id + "&Q_id=" + Qid + "&question=" + ques + "&correct=" + correct + "&code=" + code + "&ans1=" + ans1 + "&ans2=" + ans2 + "&ans3=" + ans3 + "&ans4=" + ans4 + "&uid=" + document.getElementById("u_id").value + "&level=" + dlevel_check;
            }
          } else {
            return false;
          }
        }
      });
    });

    $('#tableqwe').DataTable();
  </script>
<?php }
include("footer.php") ?>