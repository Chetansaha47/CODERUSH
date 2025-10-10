<?php
session_start();
include_once "connection.php";
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include "dashboard.php";
?>
  <title>Test Category View</title>
  <!-- partial -->
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Test Category View</h4>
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
            <h4 class="card-title">Test Category View form</h4>
            <!--<p class="card-description"> Select your option here </p>-->
            <form class="forms-sample">
              <div class="form-group">
                <div class="table-responsive">
                  <table class="table table-striped table-hover" id="test_Cat_View">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Test Type</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Time</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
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
    
    let table = new DataTable('#test_Cat_View', {
      // options
    });
  </script>

<?php include "footer.php";
} ?>