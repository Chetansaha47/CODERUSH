<?php
include("dashboard.php"); 
include_once "connection.php";
if(!isset($_SESSION['email'])){
  header("location:index.php"); 
}
if (session_status() == PHP_SESSION_NONE) {
  session_start();
  }
$email=$_SESSION['email'];

?>
<script  src="function1.js" type="text/javascript"></script>
   <title>Code Update</title>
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
              
            <!-- Page Title Header Ends-->
            <?php
              if(isset($_REQUEST['Message'])){
                    if ($_REQUEST['Message']=="Data Update successfully..."){
                      echo "<label valign='center' class='btn btn-success'>".$_REQUEST['Message'] ."</label>";
                    }
                    else{
                      echo "<label valign='center' class='btn btn-danger'>".$_REQUEST['Message'] ."</label>";
                    }
                    $_REQUEST['Message']=null;
                    $_POST['Message']=null;
              }else{
                      echo "<label></label>";
                }    
            
              ?>
              </div>
               <form class="forms-sample">
                  <h5>Please select difficulty level:</h5>
                  <div>
                      <input type="radio" id="easy" name="dlevel" value="E" >
                      <label for="contactChoice1">Easy</label>

                      <input type="radio" id="medium" name="dlevel" value="M" >
                      <label for="contactChoice2">Medium</label>

                      <input type="radio" id="hard" name="dlevel" value="H" >
                      <label for="contactChoice3">Hard</label>
                  </div>
              </form>
        
          <div class="row">
              <div class="col-md-6 d-flex align-items-stretch grid-margin">
                <div class="row flex-grow">
                  <div class="col-12">
                  <div class="card">
                      <div class="card-body">
                        <h4 class="card-title">Quiz Edit form</h4>
                        <p class="card-description"> Update your quize question </p>
                        <?php
                             include_once "connection.php";
                             //session_start();
                              if(isset($_REQUEST['id']))
                              {
                                
                              $id=$_REQUEST['id'];
                              $STH =$conn -> prepare( "SELECT * FROM tab_mcq where Q_ID=".$id." and v_lock='v' and U_ID= $_SESSION[user_id]" );
                              }
                              else{
                                $STH =$conn -> prepare( "SELECT * FROM tab_mcq where v_lock='v' and U_ID= $_SESSION[user_id] order by put_time DESC" );
                              }
                              $exe=$STH -> execute();
                              if($result = $STH ->fetch(PDO::FETCH_ASSOC)){
                                //echo "this id ". $result['Question'];
                                $_SESSION['Q_id']=$result['Q_ID'];
                                if (!empty($result['Q_ID'])){
                                  $QID=$result['Q_ID'];
                                  $_SESSION['Q_id']=$result['Q_ID'];
                                  $_SESSION['Question']=$result['Question'];
                                  $len=strlen($result['code']);
                                  $_SESSION['code']=substr($result['code'],6,-6);
                                  //echo $_SESSION['code'];
                                  $_SESSION['ANS1']=$result['ANS1'];
                                  $_SESSION['ANS2']=$result['ANS2'];
                                  $_SESSION['ANS3']=$result['ANS3'];
                                  $_SESSION['ANS4']=$result['ANS4'];
                                  $_SESSION['CORRECT']=$result['CORRECT'];
                                  
                                }
                                else{
                                  echo "None";
                                }
                              }
                                
                                                       
                                     ?> 
                       
                        <form class="forms-sample" action="#" method="post" id="myform" >
                           <label name="Q_id1"  id="Q_id1"><?php echo "Question Id: ".'Question Id: '. $QID; ?></label>
                           <input style="display:none" type="text" id="Q_id" name="Q_id" value="<?php echo  $_SESSION['Q_id']; ?>">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Question</label>
                            <input type="text" class="form-control" id="question" name="question" value="<?php echo  $_SESSION['Question'];?>">
                            </div>
                            <div class="form-group">
                            <label for="exampleInputEmail2">Code(Optional) </label>
                            <textarea cols="50" rows="8" class="form-control" id="code" name="code" ><?php echo  $_SESSION['code'];?></textarea>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword1">Options </label>
                            <ul>
                              <li>A<input type="text" class="form-control" id="QA1" name="ans1" value="<?php echo  $_SESSION['ANS1'];?>"></li>
                              <li>B<input type="text" class="form-control" id="QA2" name="ans2" value="<?php echo  $_SESSION['ANS2'];?>"></li>
                              <li>C<input type="text" class="form-control" id="QA3" name="ans3" value="<?php echo  $_SESSION['ANS3'];?>"></li>
                              <li>D<input type="text" class="form-control" id="QA4" name="ans4" value="<?php echo  $_SESSION['ANS4'];?>"></li></ul>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword1">Answer </label>
                            <input type="text" class="form-control" name="correct" id="QC_Ans" value="<?php echo $_SESSION['CORRECT'];?>">
                          </div>
                           
                          <!-- <a  href="quiz_edit.php?qid=<?php echo $_SESSION['Q_id']; ?>" class="btn btn-success">Save</a>-->
                           <input class="btn btn-success" type="button" id="recordUpdate" value="Save" >
                           
                          <input type="button" name="cancel" class="btn btn-info" value="Cancel" id="resetdata"/><br>
                         <!-- <label name="message"  </label>-->
                          <?php
                          //echo "<br>";
                          if(isset($_GET['Message'])){
                              //echo $_GET['Message'];
                              $msg=$_GET["Message"];
                              //echo  " class='btn-success'";
                              echo "<script>alert( $msg);</script>";
                              //session_destroy();
                          }
                          else{
                            //echo " class='btn-danger'";
                            $msg="None";
                            echo "<script>alert( $msg);</script>";
                          }?><?php echo "<script>alert( $msg);</script>";?>
                        </form>
                      </div>
                    </div>
                  </div>
                  
                </div>
              </div>

          <div class="col-md-6 grid-margin stretch-card">

              <div class="card">
                <div class="card-body">
                        <h4 class="card-title">Quiz view form</h4>
                        <p class="card-description"> Select your option here </p>
                  <form class="forms-sample">
                    <div class="form-group">
                      <div class="table-responsive">
                       <table class="table table-striped table-hover" id="tableqwe">
                            <thead>
                              <tr>
                                <!--<th>Select</th>-->
                                <th>Modify</th>
                                <th></th><th></th><th></th>
                                <th>Q ID</th>
                                <th>Level</th>
                                <th>Question</th>
                                <th>Code</th>
                                <!--<th>Answer</th>-->
                                <th>Date</th>
                                
                              </tr>
                             
                            </thead>
                            <tbody>
                            <?php
                              include_once "connection.php";
                              $sql="SELECT * FROM tab_mcq where v_lock='v' and U_ID= $_SESSION[user_id]";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if($data > 0)
                                  {
                                    $rowID=1;
                                //while ($row = $index->fetchAll(PDO::FETCH_ASSOC)) { 
                                    foreach($data as $row){
                                      $id = $row['Q_ID'];
                            ?>   
                             <tr class="delete_mem<?php echo $id ?>">
                                <!--<td><input type="checkbox" name="users[]"
						                    value="<?php echo $row['Q_ID']; ?>"></td>-->
                                <td colspan="4">
                                <input type="button" name="update" value="Update" class="btn btn-success" id="updateBtn" 
                                onClick="setUpdateAction(<?php echo $row["Q_ID"]; ?>)" />
                                <!--<a  href="edit_code.php?qid=<?php echo $row['Q_ID']; ?>" class="btn btn-success"/>Update</a>-->

                                <input type="button" class="btn btn-danger" name="delete" onClick="setDeleteAction(<?php echo $row["Q_ID"]; ?>)"
                                value="Delete" /></td>
                               <!-- <a href="edit_code.php?id=<?php echo $row["Q_ID"]; ?>">Delete</a>-->                                
                                <td><?php echo $row['Q_ID'];?></td>
                                <td id='level'><?php echo $row['D_Level'];?></td>
                                <td id='Question'><?php echo $row['Question'];?></td>
                                <td style="display:none" valign="middle "><?php echo $row['code'];?></td>
                                <td style="display:none" valign="middle "><?php echo $row['ANS1'];?></td>
                                <td style="display:none" valign="middle "><?php echo $row['ANS2'];?></td>
                                <td style="display:none" valign="middle "><?php echo $row['ANS3'];?></td>
                                <td style="display:none" valign="middle "><?php echo $row['ANS4'];?></td>
                                <td><?php echo $row['CORRECT'];?></td>
                                <td style="display:none" valign="middle "><?php echo $row['C_ID'];?></td>
                                <td style="display:none" valign="middle "><?php echo $row['U_ID'];?></td>
                                <td><?php echo $row['put_date'];?></td>
                               
                              </tr>

                              <?php $rowID++;}} 
                              $_SESSION['Q_id']=NULL ?>
                               <!--<tr>
                              <td colspan="4"><input type="button" name="update" value="Update"
                                onClick="setUpdateAction();" /> <input type="button" name="delete"
                                value="Delete" onClick="setDeleteAction();" /></td>     style="display:none"
                              </tr>-->
                            </tbody>
                          </table>
                        </div>     
                        <input  type="text" style="display:none" id="c_id"  >
                        <input  type="text" style="display:none" id="u_id" >
                        <input  type="text" style="display:none" id="D_level" >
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
    var Qid=id;
    var table1 = document.getElementById('tableqwe');
    document.getElementById("Q_id1").textContent ="Question Id: "+ Qid;
    for(var i = 1; i < table1.rows.length; i++)
    {
      table1.rows[i].onclick = function()
        {
            rIndex = this.rowIndex;
            //console.log(this.cells[0].innerHTML);
          
            document.getElementById("Q_id").value = this.cells[1].innerHTML;
            document.getElementById("D_level").value = this.cells[2].innerHTML;
             document.getElementById("question").value = this.cells[3].innerHTML;
             document.getElementById("code").value= this.cells[4].innerHTML;
             document.getElementById("QA1").value = this.cells[5].innerHTML;
             document.getElementById("QA2").value=this.cells[6].innerHTML;
            document.getElementById("QA3").value=this.cells[7].innerHTML;
            document.getElementById("QA4").value=this.cells[8].innerHTML;
            document.getElementById("QC_Ans").value=this.cells[9].innerHTML; 

            document.getElementById("c_id").value=this.cells[10].innerHTML;
            document.getElementById("u_id").value=this.cells[11].innerHTML; 
            if( document.getElementById("D_level").value=="E"){
                document.getElementById("easy").checked=true;
            }
            else if( document.getElementById("D_level").value=="M"){
                document.getElementById("medium").checked=true;
            }
            else{
              document.getElementById("hard").checked=true;
            }
        }
    }
 // });
    
}

function setDeleteAction(id) {
    //alert(id);
    var Qid=id;
	if (confirm("Are you sure want to delete these rows?")) {
        $.ajax({
                    type: "POST",
                    url: "delete_code.php",
                    data: ({
                        id: Qid
                    }),
                    cache: false,
                    success: function(html) {
                        $(".delete_mem" + id).fadeOut('slow');
                    }
                });
            } else {
                return false;
            }      
}

$(document).ready(function() {
$("#resetdata").click(function() {       
          document.getElementById("question").value="";
          document.getElementById("QA1").value="";
          document.getElementById("QA2").value="";
          document.getElementById("QA3").value="";
          document.getElementById("QA4").value="";
          document.getElementById("QC_Ans").value="";  
          document.getElementById("code").value=""; 
          var elements = document.getElementsByTagName("input");
          for (var i = 0; i < elements.length; i++) {
                  if (elements[i].type == "radio") {
                      elements[i].checked = false;
                  }
              } 
    });
$("#recordUpdate").click(function() { 
  var dlevel_check = $('input:radio[name=dlevel]:checked').val();
      if ( !dlevel_check ) {
          alert("Please select your question difficulty level first...");
          return false;
      }
      else
      { 
        var Qid = $("#Q_id").val();
        var c_id = $("#c_id").val();
        var u_id = $("u_id").val();
        var ques = $("#question").val();
        var code=$("#Q_Code").val();
        var ans1=$("#QA1").val();
        var ans2=$("#QA2").val();
        var ans3=$("#QA3").val();
        var ans4=$("#QA4").val();
        var correct=$("#QC_Ans").val();
        //var uid=$("#email").val();
    if (confirm("Are you sure want to update this rows?")) {
     if (Qid == '' || c_id == '' || u_id == '') {
         alert("Please fill all fields...!!!!!!\nCode(Optional)");
         }
         else{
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
              window.location.href = "edit_code.php?c_id="+c_id+"&Q_id="+Qid+"&question="+ques+"&correct="+correct+"&code="+code+"&ans1="+ans1+"&ans2="+ans2+"&ans3="+ans3+"&ans4="+ans4+"&uid="+document.getElementById("u_id").value+"&level="+dlevel_check;
              }
            }
            else {
                          return false;
                      } 
                    }
          });
    });
</script>
<?php include("footer.php")?>
