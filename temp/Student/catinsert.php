<?php
session_start();
//echo $_SESSION['user_id'];
//echo "<script>alert($_SESSION[user_id])</script>";
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Hey Some error....\\nSome error occured, Record exists...')</script>";
    //header("location:index.php");
  
}
else{
    include("dashboard.php"); 
}
?>

   <title>MCQ Insert</title>

  <div class="main-panel">
          <div class="content-wrapper">
       
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Add New Category</h4>
                  

              </div>
          </div>
      
      



            <div class="row">
           

              <div class="col-md-6 d-flex align-items-stretch grid-margin">
                <div class="row flex-grow">
                  <div class="col-12">
                  <div class="card">
                      <div class="card-body">
                        <h4 class="card-title">Category entry form</h4>
                        <p class="card-description"> Enter your Category </p>
                        <?php
                          include_once "connection.php";
                              $STH =$conn -> prepare( "SELECT count(*)+1 as 'ID' FROM tab_category where v_type='v'" );
                              $exe=$STH -> execute();
                              if($result = $STH ->fetch(PDO::FETCH_ASSOC)){

                                if (!empty($result['ID'])){
                                  $_SESSION['C_ID']=$result['ID'];
                                  //echo $_SESSION['Q_id']; 
                                }
                                else{
                                  echo "None";
                                }
                              }                                  
                                     ?> 
                       
                        <form class="forms-sample"   method="post" enctype="multipart/form-data">
                           <label name="Q_id1">Category Id:  <?php echo $_SESSION['C_ID']; ?></label>
                           <input type="hidden" name="Q_id" value="<?php echo  $_SESSION['C_ID']; ?>">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Category</label>
                            <input type="text" class="form-control" name="category" placeholder="Enter your Category">
                            </div>
                            <div class="form-group">
                            <label for="exampleInputEmail2">Description</label>
                            <textarea cols="50" rows="3" class="form-control" name="desc" placeholder="Enter Category Description"></textarea>
                          </div>
                          
                          <button type="submit" class="btn btn-success mr-2" name="insert" value="submit">Submit</button>
                          <button class="btn btn-light" name="reset" value="Reset">Cancel</button>
                          <?php
                          if(isset($_GET['Message'])){
                              echo $_GET['Message'];
                              echo "<script>alert('Hey Some error....\\nSome error occured, Record exists...')</script>";
                          }?>
                        </form>
                      </div>
                    </div>
                  </div>
                  
                </div>
              </div>
              <?php
               include_once "connection.php";
              if(isset($_POST['insert']) && $_POST['category']!="" ){
                try{
                    $category=$_POST['category'];
                    $v_lock='v';
                    $C_ID=$_SESSION['C_ID'];
                   $stmt = $conn->prepare("SELECT * FROM tab_category  where C_NAME= :C_NAME and v_type=:v_lock" );
                  $stmt->bindParam(':C_NAME', $category);
                  //$stmt->bindParam(':cid', $C_ID);
                  $stmt->bindParam(':v_lock', $v_lock);
                  $stmt->execute();
                  //echo $Question,$CODE, $v_lock;
                  if($stmt->rowCount() > 0){
                    
                        echo "<script>alert('Hey duplicate data....')</script>";
                        //exit();
                        }
                    //echo "<script>alert('Your data save Successfully... Thank You.')</script>";
                    else{
                        
                        $put_date=$_SESSION['date'];	
                        $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata')); 
                        //echo $dateTime->format("d/m/y  H:i A");
                        $put_time=$put_time->format("H:i:s A");
                        $des=$_POST['desc'];
                        $sql="INSERT INTO tab_category (C_ID,	C_NAME,	Description,	put_date,	put_time,v_type)
                        VALUES($C_ID, '$category','$des',	'$put_date','$put_time', '$v_lock')";
                        //echo $sql;
                        $conn->query($sql);
                        echo "<script>alert('Insert data successfully...')</script>";
                        //header("location:quizinsert.php?Message={$Message}");
                        $sql="";
                }    
            }
            
            catch(Exception $e) {
              echo 'Message: ' .$e->getMessage();
            }
          }         ?>
 
              
              <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Category view form</h4>

                        <form class="forms-sample">
                          <div class="form-group">
                       <div class="table-responsive">
                          <table class="table table-striped table-hover">
                            <thead>
                              <tr>
                                <th>C ID</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Time</th>
                              </tr>
                            </thead>
                            <tbody>
                            <?php
                              include_once "connection.php";
                              $sql="SELECT * FROM tab_category where v_type='v'";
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
                                <td><?php echo $row['C_ID'];?></td>
                                <td><?php echo $row['C_NAME'];?></td>
                                <td><?php echo $row['Description'];?></td>
                                <td><?php echo $row['put_date'];?></td>
                                <td><?php echo $row['put_time'];?></td>
                              </tr>
                              <?php }} 
                              $_SESSION['C_ID']=NULL?>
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