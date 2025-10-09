<?php
session_start();
include_once "connection.php";
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Hey Some error....\\nSome error occured, Record exists...')</script>";
    //header("location:index.php");
  
}
else{
    include("dashboard.php"); 
}
?>
<script language="javascript" src="function1.js" type="text/javascript"></script>
   <title>Test Category Update</title>
<!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Edit/Update Test Category</h4>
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
                        <h4 class="card-title">Test Category Edit form</h4>
                        <p class="card-description"> Modify your Test Category </p>

                        <form class="forms-sample"   method="post" enctype="multipart/form-data">
                           <label id="Q_id1" >Test Category Id: </label>
                           <input type="hidden" id="Q_id" name="Q_id">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Test Category</label>
                            <input type="text" class="form-control" name="category" id="category" placeholder="Enter your Category">
                            </div>
                            <div class="form-group">
                            <label for="exampleInputEmail2">Description</label>
                            <textarea cols="50" rows="3" class="form-control" name="desc" id="desc" placeholder="Enter Category Description"></textarea>
                          </div>
                          
                          <input type="button" class="btn btn-success mr-2" name="insert" id="update" value="submit">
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
                              <th>Modify(Edit/Delete)</th>
                                <th>ID</th>
                                <th>Test Type</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Time</th>
                              </tr>
                            </thead>
                            <tbody>
                            <?php
                              $sql="SELECT * FROM tab_testcat where v_type='v'";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if($data > 0)
                                {
                                  foreach($data as $row){
                                    $id = $row['TC_ID'];
                            ?>            
                              <tr class="delete_mem<?php echo $id ?>">
                            <td ><input type="button" name="update" value="Update" class="btn btn-success" onClick="setUpdateAction(<?php echo $row["TC_ID"]; ?>)" />
                                <input type="button" class="btn btn-danger" name="delete" onClick="setDeleteAction(<?php echo $row["TC_ID"]; ?>)"
                                value="Delete" /></td>
                                <td id="tc"><?php echo $row['TC_ID'];?></td>
                                <td id="name"><?php echo $row['TC_NAME'];?></td>
                                <td id="desc"><?php echo $row['Description'];?></td>
                                <td><?php echo $row['put_date'];?></td>
                                <td><?php echo $row['put_time'];?></td>
                              </tr>
                              <?php }} 
                              $_SESSION['TC_ID']=NULL?>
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
 <script>
        function setUpdateAction(id) {
         document.getElementById("Q_id1").textContent ="Test Category Id: "+ id;
         document.getElementById("Q_id").value =id;
         var table1 = document.getElementById('tableqwe');
        for(var i = 1; i < table1.rows.length; i++)
            {
            table1.rows[i].onclick = function()
                {
                    rIndex = this.rowIndex;
                    //console.log(this.cells[0].innerHTML);
                    //document.getElementById("Q_id1").value = this.cells[1].innerHTML;
                    document.getElementById("category").value = this.cells[2].innerHTML;
                    document.getElementById("desc").value = this.cells[3].innerHTML;
                }
            }
    }

$("#update").click(function() {    
        var TCid=$("#Q_id").val();
        var name = $("#category").val();
        var desc = $("#desc").val();
       // alert(TCid);
        //alert(name);
        //alert(desc);
        if (confirm("Are you sure want to update this rows?")) {
            if (TCid == '' || name == '' ) {
                alert("Please fill all fields...!!!!!!\n Description(Optional)");
                }             
        else {
                         window.location.href = "delete_code.php?id="+TCid+"&tname="+name+"&tdesc="+desc+"&tag="+'update';
            } 
        }
    });
    function setDeleteAction(id) {
    //alert(id);
    var Qid=id;
    var tag1='delete';
	if (confirm("Are you sure want to delete these rows?")) {
        $.ajax({
                    type: "POST",
                    url: "delete_code.php",
                    data: ({
                        id: Qid,
                        tag: tag1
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
    </script>
<?php include("footer.php")?>
