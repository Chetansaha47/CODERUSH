<?php
include_once "connection.php";
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include("dashboard.php");
  //echo $_SESSION['user_id'];
?>
  <script language="javascript" src="function.js" type="text/javascript"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <title>Teacher Management</title>
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Teacher Management</h4>
          </div>
        </div>
      </div>
      <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Select Department</label>
          <div class="col-sm-6">
            <select class="form-control" id="dept" onchange="run()">
              <option>Select One</option>
              <?php
              $sql = "SELECT * FROM `tab_userprof` where user_type='teacher' and v_lock='v'  GROUP BY `dept` ASC";
              $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
              if ($data > 0) {
                foreach ($data as $row) {
                  $dept = $row['dept'];
                  //$id =$row['C_ID'];
              ?>
                  <option value="<?php echo $dept; ?>"><?php echo $dept; ?> </option>
              <?php }
              } ?>
              <option>All</option>
            </select>
          </div>
        </div>
        <input type="hidden" id="seldept" name="dep">
        <input type="hidden" id="selyear" name="yr">
        <input type="hidden" id="type" name="type" value="teacher">

        <input type="hidden" id="seldept" />
        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Select Year</label>
          <div class="col-sm-6">
            <select class="form-control" id="year" name="year[]" onchange="run2()">
              <option>Select One</option>
              <?php
              //include_once "connection.php";
              $sql = "SELECT * FROM tab_userprof where user_type='teacher' and v_lock='v' group BY `admission_year` ";
              $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
              if ($data > 0) {
                foreach ($data as $row) {
                  $adm_yr = $row['admission_year'];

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
          <label class="col-sm-3 col-form-label"> No of Teachers:</label>
          <div class="col-sm-6">
            <input type="text" list="value">
            <!-- <input type="button" id="submitFormData"  onclick="GetDataTeacher();" value="Set" class="btn btn-success" />-->
            <input type="button" onclick="GetPersonDetails()" class="btn btn-success" value="Get Record">
          </div>
        </div>
      </form>
      <div id="results">
        <!-- All data will display here  -->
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
  </script>

<?php include("footer.php");
} ?>