<?php
//session_start();
include("dashboard.php");

?>
<script language="javascript" src="function.js" type="text/javascript"></script>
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
        </div>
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
                              $STH =$conn -> prepare( "SELECT * FROM tab_mcq where Q_ID=".$id." and v_lock='v'" );
                              $exe=$STH -> execute();
                              if($result = $STH ->fetch(PDO::FETCH_ASSOC)){
                                //echo "this id ". $result['Question'];
                                $_SESSION['Q_id']=$result['Q_ID'];
                                if (!empty($result['Q_ID'])){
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
                            }     
                                                       
                                     ?> 
                       
                        <form class="forms-sample" action="edit_code.php" method="post" id="myform" enctype="multipart/form-data">
                           <label name="Q_id1">Question Id: <?php echo $_SESSION['Q_id']; ?></label>
                           <input type="hidden" name="Q_id" value="<?php echo  $_SESSION['Q_id']; ?>">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Question</label>
                            <input type="text" class="form-control" name="question" value="<?php echo  $_SESSION['Question'];?>">
                            </div>
                            <div class="form-group">
                            <label for="exampleInputEmail2">Code(Optional) </label>
                            <textarea cols="50" rows="8" class="form-control" name="code" ><?php echo  $_SESSION['code'];?></textarea>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword1">Options </label>
                            <ul>
                              <li>A<input type="text" class="form-control" name="ans1" value="<?php echo  $_SESSION['ANS1'];?>"></li>
                              <li>B<input type="text" class="form-control" name="ans2" value="<?php echo  $_SESSION['ANS2'];?>"></li>
                              <li>C<input type="text" class="form-control" name="ans3" value="<?php echo  $_SESSION['ANS3'];?>"></li>
                              <li>D<input type="text" class="form-control" name="ans4" value="<?php echo  $_SESSION['ANS4'];?>"></li></ul>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword1">Answer </label>
                            <input type="text" class="form-control" name="correct" value="<?php echo $_SESSION['CORRECT'];?>">
                          </div>
                           
                          <!-- <a  href="quiz_edit.php?qid=<?php echo $_SESSION['Q_id']; ?>" class="btn btn-success">Save</a>-->
                           <button class="btn btn-light" type="submit" value="submit" >Save</button>
                           
                          <input type="button" name="cancel" class="btn btn-light" value="Cancel" onClick="cleartext();"/><br>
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
                       <table class="table table-striped table-hover">
                            <thead>
                              <tr>
                                <!--<th>Select</th>-->
                                <th>Modify</th>
                                <th></th><th></th><th></th>
                                <th>Q ID</th>
                                <th>Question</th>
                                <th>Code</th>
                                <!--<th>Answer</th>-->
                                <th>Date</th>
                                <th>Time</th>
                              </tr>
                             
                            </thead>
                            <tbody>
                            <?php
                              include_once "connection.php";
                              $sql="SELECT * FROM tab_mcq where v_lock='v' and U_ID= $_SESSION[user_id]";
                              //$index = mysqli_query($conn,$sql);
                              //echo $sql;
                              //$index=$conn->prepare($sql);
                              //$exe=$index->execute();
                              //if($exe > 0)
                               //{
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if($data > 0)
                               {
                                //while ($row = $index->fetchAll(PDO::FETCH_ASSOC)) {
                                  foreach($data as $row){
                            ?>   
                             <tr>
                                <!--<td><input type="checkbox" name="users[]"
						                    value="<?php echo $row['Q_ID']; ?>"></td>-->
                                <td colspan="4"><input type="button" name="update" value="Update" class="btn btn-success"
                                onClick="setUpdateAction(<?php echo $row["Q_ID"]; ?>);" />
                                <!--<a  href="edit_code.php?qid=<?php echo $row['Q_ID']; ?>" class="btn btn-success"/>Update</a>-->

                                <input type="button" class="btn btn-danger" name="delete" onClick="setDeleteAction(<?php echo $row["Q_ID"]; ?>);"
                                value="Delete" /></td>
                               <!-- <a href="edit_code.php?id=<?php echo $row["Q_ID"]; ?>">Delete</a>-->                                
                                <td><?php echo $row['Q_ID'];?></td>
                                <td><?php echo $row['Question'];?></td>
                                <!--<td><?php //echo $row['code'];?></td>-->
                                <td><?php echo $row['CORRECT'];?></td>
                                <td><?php echo $row['put_date'];?></td>
                                <td><?php echo $row['put_time'];?></td>
                              </tr>

                              <?php }} 
                              $_SESSION['Q_id']=NULL ?>
                               <!--<tr>
                              <td colspan="4"><input type="button" name="update" value="Update"
                                onClick="setUpdateAction();" /> <input type="button" name="delete"
                                value="Delete" onClick="setDeleteAction();" /></td>
                              </tr>-->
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


<?php include("footer.php")?>
