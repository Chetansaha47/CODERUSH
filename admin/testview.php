<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include("dashboard.php");
?>
  <title>Test View</title>
  <!-- partial -->
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Test View</h4>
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
      <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Test view form</h4>
            <p class="card-description"> Select your option here </p>
            <form class="forms-sample">
              <div class="form-group">
                <div class="table-responsive">
                  <table class="table table-striped table-hover" id="test_view_frm">
                    <thead>
                      <tr>
                        <th>Test ID</th>
                        <th>Pass Key</th>
                        <th>Type</th>
                        <th>No. Q</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Duration</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      include_once "connection.php";
                      $sql = "select a.*,b.* FROM exam_link as a CROSS join `test_link` as b on a.examid=b.examid where a.TC_NAME in(b.e_type)";
                      //$index = mysqli_query($conn,$sql);
                      //echo $sql;
                      //$index=$conn->prepare($sql);
                      //$exe=$index->execute();
                      //if($exe > 0)
                      //{
                      $data = $conn->query($sql);
                      $count = $data->rowCount();
                      //echo $data;
                      if ($count > 0) {
                        while ($row = $data->fetch(PDO::FETCH_ASSOC)) {
                          //foreach($data as $row){
                      ?>
                          <tr>
                            <td><?php echo $row['examid']; ?></td>
                            <td><?php echo $row['testcode']; ?></td>
                            <td><?php echo $row['TC_NAME']; ?></td>
                            <td><?php echo $row['noquestions']; ?></td>
                            <td><?php echo $row['examdate']; ?></td>
                            <td><?php echo $row['starttime']; ?></td>
                            <td><?php echo $row['duration']; ?></td>
                          </tr>
                      <?php }
                      }
                      $_SESSION['examid'] = NULL ?>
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
    let table = new DataTable('#test_view_frm', {
      
    });

    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        // Page loaded from bfcache, force a server-side check
        window.location.reload();
      }
    });
  </script>
<?php include("footer.php");
} ?>