<?php  
include_once "connection.php";
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:index.php");
}
else{
  include("dashboard.php");
  //echo $_SESSION['user_id'];
}
?>
<script language="javascript" src="function.js" type="text/javascript"></script>
<title>Student Management</title>
<div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Student Management</h4>
                </div>
              </div>
              </div> 
              <form action="" method="post">
                  <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Select Department</label>
                          <div class="col-sm-6">
                              <select class="form-control" id="dept" onchange="run()" name="dept[]">
                              <option>Select One</option>
                                
                              <?php
                                    $sql="SELECT * FROM `tab_userprof` where user_type='student' and v_lock='v'  GROUP BY `dept` ASC";
                                    $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                    if($data > 0)
                                      {                                         
                                      foreach($data as $row){
                                          $dept= $row['dept'];
                                          //$id =$row['C_ID'];
                                        

                                          ?>
                                <option value="<?php echo $dept; ?>"><?php echo $dept; ?> </option>
                              <?php }}?>
                              </select>
                          </div>
                   </div>
                <input type="hidden" id="seldept" name="dep">
                <input type="hidden" id="selyear" name="yr">
                <input type="hidden" id="type" name="type" value="student">

                  <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Select Year</label>
                            <div class="col-sm-6">
                              <select class="form-control" id="year" name="year[]" onchange="run2()">
                              <option>Select One</option>
                              <?php
                                    //include_once "connection.php";
                                    $sql="SELECT * FROM tab_userprof where user_type='student' and v_lock='v' group BY `admission_year` ";
                                      $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                      if($data > 0)
                                        {                                         
                                        foreach($data as $row){
                                            $adm_yr= $row['admission_year'];
                                          
                                          ?>
                                <option value="<?php echo $adm_yr; ?>"><?php echo $adm_yr; ?> </option>
                                <?php
                                    }
                                      }    ?>

                              </select>
                          </div> 
                  </div> 

                  <script>
                        function run() {
                            document.getElementById("seldept").value = document.getElementById("dept").value;
                            //alert(document.getElementById("dept").value);
                            }
                        function run2() {
                            document.getElementById("selyear").value = document.getElementById("year").value;
                            //alert(document.getElementById("year").value);
                            }
                  </script>
             <div class="form-group row">
                <label class="col-sm-3 col-form-label"> No of Student:</label>
                  <div class="col-sm-6">
                      <input type="text" list="value">
              <!--<input type="submit" name="submit" value="Set" class="btn btn-success" />-->
              <input type="button" id="studata"  onclick="GetPersonDetails();" class="btn btn-success" value="Get Record">
              </div>
          </div>
       </form>
              <div id="results">
            <!-- All data will display here  -->
           
              </div>

             <!-- <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
              <div class="card-body">
             
                <table class="table">
                      <div class="form-group">
                  <div class="table-responsive">
              <thead>
              <tr>
              <th scope="col">Sl No.</th>
              <th scope="col">Student Name</th>
              <th scope="col">Email</th>
              <th scope="col">Password</th>
              <th scope="col">Stream</th>
              <th scope="col">Admission</th>
              <th scope="col">select <input type="checkbox" name="sample" id="select_all"></th>
              </tr>
              </thead>

              <tbody>
              <?php
                      /*   
                            //if($d=='Select One' and $s=='Select One' ){
                              $sql="SELECT * FROM tab_userprof WHERE user_type='student'";
                       
                          if(isset($_POST['submit'])){ 
                              $d=$_POST['dep'];
                              $s=$_POST['yr'];
                              //echo "True";
                              
                                $sql="SELECT * FROM tab_userprof WHERE dept= '$d' AND admission_year= '$s' and user_type='student'";
                            }
                            // else{
                            //   echo "none";
                            // }
                          //echo $d,$s;
                          try {                            
                            $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                            if($data)
                              {            
                                //echo "<script>alert('Yes....');</script>";   
                                $i=1;                          
                              foreach($data as $row){
                                  //echo $row['studentname']."<br>";
                            // }
                          // }
                        ?>   
                        <tr>
                        <td><?php echo $i;?></td>
                        <td><?php echo $row['name'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td><?php echo $row['pass'];?></td>
                        <td><?php echo $row['dept'];?></td>
                        <td><?php echo $row['admission_year'];?></td>
                        <td><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['user_id'];?>" <?php if ($row['v_lock'] == 'L') echo "checked='checked'"; ?>></td>
                        </tr>
                        <?php $i=$i+1;}}//}
                        }
                        catch(PDOException $err) {
                        die($err->getMessage());
                        }
                        */?>
                   </tbody>
            </table>  

            <script>
              $(document).ready(function(){
              $('#select_all').on('click',function(){
              if(this.checked){
              $('.checkbox').each(function(){
              this.checked = true;
              });
              }else{
              $('.checkbox').each(function(){
              this.checked = false;
              });
              }
              });

              $('.checkbox').on('click',function(){
              if($('.checkbox:checked').length == $('.checkbox').length){
              $('#select_all').prop('checked',true);
              }else{
              $('#select_all').prop('checked',false);
              }
              });
              });
              </script>
             

          <div class="row">
              <div class="col-xs-2">
                <button type="submit" name="update" class="btn btn-success">Save</button>
              </div>
              <div class="col-xs-4">
                <button type="submit" name="refresh_data" class="btn btn-danger">Refresh</button>
              </div>
          </div>
          </form>
          <?php 
            /* if(isset($_POST['update'])){
            //$no_stu = sizeof($_POST['sample']);
            $ins="UPDATE `user_details` SET `v_type`='v' WHERE v_type='L' and status='student'";
            $conn->query($ins);
            if(!empty($_POST['sample'])) {
                  foreach($_POST["sample"] as $value){
                  $ins="UPDATE `user_details` SET `v_type`='L' WHERE sid='$value' and status='student'";
                  //echo "<p>Inside- " .$value."</p><br>";
                  $conn->query($ins);
                  //}
                //}
                
            }
            }
            }  */
            ?>-->
    </div>
  </div>
  </div>
  </div>
  <style>
    #container {
      display: -webkit-box;
    display: -moz-box;
    display: -ms-flexbox;
    display: -webkit-flex;
    display: flex;
}
  </style>
  <?php include("footer.php");?>