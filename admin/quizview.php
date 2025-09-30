<?php
session_start();
include("dashboard.php");
include("connection.php");
if( !isset($_SESSION['u_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }
  $email = $_SESSION['email'];
?>
  <title>Quiz View</title>
  <!-- partial -->
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">View MCQ</h4>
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
            <form class="forms-sample">
              <div class="form-group">
                <div class="table-responsive">
                  <table class="table table-striped table-hover" id="quiz_view">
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
                      include("connection.php");
                      // $sql="SELECT * FROM tab_mcq where v_lock='v'";
                      $sql = "SELECT * FROM tab_mcq as tm where (tm.U_ID=(SELECT user_id FROM `tab_userprof` where email='$email' and v_lock='v' and user_type!='student') and tm.v_lock='v') OR (SELECT user_type FROM `tab_userprof` WHERE email='$email' and v_lock='v') LIKE 'admin';";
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

  <script>
    $('#quiz_view').DataTable();
  </script>
<?php include("footer.php");
} ?>