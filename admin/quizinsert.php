<?php
session_start();
include("dashboard.php");
include("connection.php");
if( !isset($_SESSION['u_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  $email = $_SESSION['email'];
?>
  <script>
  </script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src=""></script>
  <script language="javascript" src="function1.js" type="text/javascript"></script>
  <script language="javascript" src="SaveData1.js" type="text/javascript"></script>
  <title>MCQ Insert</title>
  <!-- partial -->
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Insert MCQ</h4>
          </div>
        </div>
      </div>
      <!-- Page Title Header Ends-->

      <div class="row">
        <div class="col-md-4 d-flex align-items-stretch grid-margin">
          <div class="row flex-grow">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Quiz entry form</h4>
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

                  $STH = $conn->prepare("SELECT count(*)+1 as 'sl' FROM tab_mcq where v_lock='v'");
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

                    <input type="hidden" name="Q_id" id="Q_id" value="<?php echo  $_SESSION['Q_id']; ?>">
                    <input type="hidden" name="uid" id="u_id" value="<?php echo  $_SESSION['email']; ?>">

                    <div class="form-group">
                      <h4 class="card-title" id="cname">Category :</h4>
                      <select class="form-control" id="C_ID">
                        <option>Select One</option>

                        <?php
                        include("connection.php");
                        $sql = "SELECT * FROM tab_category";
                        $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                        if ($data > 0) {
                          foreach ($data as $row) {
                            $category = $row['C_NAME'];
                        ?>
                            <option value="<?php echo $category; ?>"><?php echo $category; ?> </option>
                        <?php
                          }
                        }
                        ?>
                      </select>
                    </div>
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
                      <input type="text" class="form-control" name="question" id="question" placeholder="Enter your question">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail2">Code(Optional)</label>
                      <textarea cols="50" rows="8" class="form-control" id="Q_Code" name="code" placeholder="Enter your sample code"></textarea>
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

        <div class="col-md-8 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Quiz view form</h4>
              <form class="forms-sample">
                <div class="form-group table-responsive">
                  <table class="table table-striped table-hover" id="question_data">
                    <thead>
                      <tr>
                        <th>Q ID</th>
                        <th>Level</th>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Date</th>

                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      include("connection.php");

                      $uid = $_SESSION['user_id'];

                      $sql = "SELECT DISTINCT * FROM tab_mcq where v_lock='v' and U_ID= $uid; ";
                      //$index = mysqli_query($conn,$sql);
                      //echo $sql;
                      //$index=$conn->prepare($sql);
                      //$exe=$index->execute();
                      //if($exe > 0)
                      //{
                      $data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                      // print_r($data); die;
                      if ($data > 0) {
                        //while ($row = $index->fetchAll(PDO::FETCH_ASSOC)) {
                        foreach ($data as $row) {
                      ?>
                          <tr>
                            <td><?php echo $row['Q_ID']; ?></td>
                            <td><?php echo $row['D_Level']; ?></td>
                            <td><?php echo $row['Question']; ?></td>
                            <td><?php echo $row['CORRECT']; ?></td>
                            <td><?php echo $row['put_date']; ?></td>

                          </tr>
                      <?php }
                      }
                      $_SESSION['Q_id'] = NULL ?>
                    </tbody>
                  </table>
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
    let table = new DataTable('#question_data', {
      // options
    });
    $(document).ready(function() {
      $("#savedata").click(function() {
        //alert('hi..');
        //alert(document.getElementById("QA4").value);
        var dlevel_check = $('input:radio[name=dlevel]:checked').val();
        if (!dlevel_check) {
          alert("Please select your question difficulty level first...");
          return false;
        } else {
          //var dlevel=dlevel_check;
          //alert (dlevel_check);
          var qid = $("#Q_id").val();
          var cname = $("#C_ID").val();
          var ques = $("#question").val();
          var code = $("#Q_Code").val();
          var ans1 = $("#QA1").val();
          var ans2 = $("#QA2").val();
          var ans3 = $("#QA3").val();
          var ans4 = $("#QA4").val();
          var correct = $("#QC_Ans").val();
          var uid = $("#email").val();
          //var formData = $('#myForm').serialize();
          if (qid == '' || cname == '' || ques == '' || ans1 == '' || ans2 == '' || ans3 == '' || ans4 == '' || correct == '' || dlevel_check == '') {
            alert("Please fill all fields...!!!!!!\nCode(Optional)");
          } else {
            //alert(qid);
            //alert(ques);
            //data : "CQ_id="+cname+"&Q_id="+qid+"&question="+ques+"&correct="+correct+"&code="+code+"&ans1="+ans1+"&ans2="+ans2+"&ans3="+ans3+"&ans4="+ans4+"&uid="+u_id;
            window.location.href = "mcqinsert.php?CQ_id=" + cname + "&Q_id=" + qid + "&question=" + ques + "&correct=" + correct + "&code=" + code + "&ans1=" + ans1 + "&ans2=" + ans2 + "&ans3=" + ans3 + "&ans4=" + ans4 + "&uid=" + u_id + "&level=" + dlevel_check;
            //              $.post("mcqinsert.php", 
            //                 { 
            //                     Q_id: qid,
            //                     CQ_id: cname,
            //                     question: ques, 
            //                     code:code, 
            //                     ans1: ans1, 
            //                     ans2: ans2, 
            //                     ans3: ans3, 
            //                     ans4: ans4, 
            //                     correct: correct,
            //                     uid: u_id
            //                      // alert(u_id)
            //                 },
          }
        }
        //          function(data, status){
        //                         alert("Data: " + data + "\nStatus: " + status);
        //                       });
        //                     }
        //             // //    
        //             // );

        //             //formData="cname="+cname+"&qid="+qid+"&ques="+ques+"&correct="+correct;
        //            /* $.ajax({

        //                 type :'POST',
        //                 data : "cname="+cname+"&qid="+qid+"&ques="+ques+"&correct="+correct+"&code="+code+"&ans1="+ans1+"&ans2="+ans2+"&ans3="+ans3+"&ans4="+ans4+"&correct="+correct,
        //                 url  : 'qinsert.php', 
        //                 //dataType : 'json',
        //                 //encode : true,
        //                 success : function(){
        //                     alert("It worked!");
        //                 }});*/

      });
      $("#resetdata").click(function() {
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
  </script>
<?php }
include("footer.php") ?>