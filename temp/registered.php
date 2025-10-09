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
<title>Student Management</title>
<div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Registered Student</h4>
                  </div>
                  </div>
                  <form action="" method="post">
                  <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Select Department</label>
                            <div class="col-sm-6">
                              <select class="form-control" id="dept" onchange="run()" name="dept[]">
                              <option>Select One</option>
                                
                              <?php
                                    $sql="SELECT * FROM `user_details` GROUP BY `dept` ASC";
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
                      <input type="hidden" id="seldept"></label>
                  <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Select Year</label>
                            <div class="col-sm-6">
                              <select class="form-control" name="year[]">
                              <option>Select One</option>
                              <?php
                                    //include_once "connection.php";
                                    $sql="SELECT * FROM user_details group BY `admission_year` ";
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

                      <script>function run() {
                              document.getElementById("seldept").innerHTML = document.getElementById("dept").value;
                        }</script>
      <p>
        No of Students:<input type="text" list="value">
        <datalist>
          <option>10</option>
          <option>20</option>
          <option>50</option>
          <option>100</option>
          <option>200</option>
        </datalist>
     
    
 <input type="submit" name="submit" value="Set" class="btn btn-success" /></p>
      <table class="table">
        <thead>
            <tr>
              <th scope="col">Sl No.</th>
              <th scope="col">Student Name</th>
              <th scope="col">Email</th>
              <th scope="col">Password</th>
              <th scope="col">Department</th>
              <th scope="col">Admission Year</th>
              <th scope="col">select <input type="checkbox" name="chk" id="select_all"></th>
            </tr>
        </thead>
        
        <tbody>
            <?php
                              if(isset($_POST['submit'])){
                                foreach ($_POST['dept'] as $select)
                                {
                                  $d=$select;
                                }
                                
                                foreach ($_POST['year'] as $select)
                                {
                                  $s=$select;
                                }
                               
                                if($d=='Select One' and $s=='Select One' ){
                                  $sql="SELECT * FROM user_details WHERE status='student'";
                                }
                                else{  
                                    $sql="SELECT * FROM user_details WHERE dept= '$d' AND admission_year= '$s' and status='student'";
                                }
                              //echo $d,$s;
                              try {                            
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if($data > 0)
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
                  <td><?php echo $row['studentname'];?></td>
                  <td><?php echo $row['studentmail'];?></td>
                  <td><?php echo $row['phoneno'];?></td>
                  <td><?php echo $row['dept'];?></td>
                  <td><?php echo $row['admission_year'];?></td>
                  <td><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['sid'];?>"></td>
                </tr>
                <?php $i=$i+1;}}//}
                }
                 catch(PDOException $err) {
                  die($err->getMessage());
                }}?>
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
      </form>
      
    </div>
    <input type="button" name="update" value="Save" class="btn btn-success"
                                onClick="setUpdateAction(<?php echo $row["Q_ID"]; ?>);" />
                                <!--<a  href="edit_code.php?qid=<?php echo $row['Q_ID']; ?>" class="btn btn-success"/>Update</a>-->

                                <input type="button" class="btn btn-danger" name="delete" onClick="setDeleteAction(<?php echo $row["Q_ID"]; ?>);"
                                value="Cancel" />
    </div>
  </div>
  </div>
  </div>
  <?php include("footer.php");?>