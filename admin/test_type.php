<?php
session_start();
include_once "connection.php";
//echo $_SESSION['user_id'];
//echo "<script>alert($_SESSION[user_id])</script>";
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include "dashboard.php";
?>

  <title>Test Type Management</title>

  <div class="main-panel">
    <div class="content-wrapper">

      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Add New Test Category</h4>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 d-flex align-items-stretch grid-margin">
            <div class="row flex-grow">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Test Category entry form</h4>
                    <p class="card-description"> Enter your Test Category </p>
                    <?php

                    $STH = $conn->prepare("SELECT count(*)+1 as 'ID' FROM tab_testcat where v_type='v'");
                    $exe = $STH->execute();
                    if ($result = $STH->fetch(PDO::FETCH_ASSOC)) {

                      if (!empty($result['ID'])) {
                        $_SESSION['TC_ID'] = $result['ID'];
                        //echo $_SESSION['Q_id']; 
                      } else {
                        echo "None";
                      }
                    }
                    ?>

                    <form class="forms-sample" id="testCatForm" method="post" onsubmit="return false;" enctype="multipart/form-data">
                      <label>Category Id: <?php echo $_SESSION['TC_ID']; ?></label>
                      <input type="hidden" name="C_ID" id="C_ID" value="<?php echo $_SESSION['TC_ID']; ?>" required>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Test Category</label>
                        <input type="text" class="form-control" name="TC_NAME" id="TC_NAME" placeholder="Enter your Category" required>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail2">Description</label>
                        <textarea cols="50" rows="3" class="form-control" name="Description" id="Description" placeholder="Enter Category Description"></textarea>
                      </div>

                      <input type="submit" class="btn btn-success mr-2" name="insert" onclick="addTestCat();" value="Submit">
                      <button class="btn btn-light" name="reset" value="Reset">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <div class="col-md-8 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title">Category view form</h4>

                <form class="forms-sample">
                  <div class="form-group">
                    <div class="table-responsive">
                      <table class="table table-striped table-hover" id="cat_view_frm">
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
                          $sql = "SELECT DISTINCT * FROM tab_testcat where v_type='v'";
                          //$index = mysqli_query($conn,$sql);
                          //echo $sql;
                          //$index=$conn->prepare($sql);
                          //$exe=$index->execute();
                          //if($exe > 0)
                          //{
                          $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                          if ($data > 0) {
                            //while ($row = $index->fetchAll(PDO::FETCH_ASSOC)) {

                            foreach ($data as $row) {
                          ?>
                              <tr>
                                <td><?php echo $row['TC_ID']; ?></td>
                                <td><?php echo $row['TC_NAME']; ?></td>
                                <td><?php echo $row['Description']; ?></td>
                                <td><?php echo $row['put_date']; ?></td>
                                <td><?php echo $row['put_time']; ?></td>
                              </tr>
                          <?php }
                          }
                          $_SESSION['TC_ID'] = NULL ?>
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
    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        // Page loaded from bfcache, force a server-side check
        window.location.reload();
      }
    });
    
    let table = new DataTable('#cat_view_frm', {
      // options
    });
  </script>
<?php include("footer.php");
} ?>