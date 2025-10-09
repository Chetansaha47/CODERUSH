<?php
//session_start(['cookie_lifetime'=>10]);
session_start();
include("dashboard.php");
if( !isset($_SESSION['u_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
?>
  <title>Quiz View</title>
  <!-- partial -->
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">Dashboard</h4>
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
            <h4 class="card-title">Quiz view form</h4>
            <p class="card-description"> Select your option here </p>
            <form class="forms-sample">
              <div class="form-group">
                <div class="table-responsive">
                  <table class="table table-striped table-hover">
                    <thead>
                      <tr>
                        <th>Q ID</th>
                        <th>Question</th>
                        <th>Code</th>
                        <th>Answer</th>
                        <th>Date</th>
                        <th>Time</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      include_once "connection.php";
                      $sql = "SELECT * FROM tab_mcq where v_lock='v'";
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
                            <td><?php echo $row['Q_ID']; ?></td>
                            <td><?php echo $row['Question']; ?></td>
                            <td><?php echo $row['code']; ?></td>
                            <td><?php echo $row['CORRECT']; ?></td>
                            <td><?php echo $row['put_date']; ?></td>
                            <td><?php echo $row['put_time']; ?></td>
                          </tr>
                      <?php }
                      }
                      $_SESSION['Q_id'] = NULL ?>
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

<?php }
include("footer.php") ?>