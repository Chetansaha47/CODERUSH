<?php
//session_start();
include("connection.php");
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  include "dashboard.php";
} else if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) { 
  header("location:".$_SESSION['base_url']."editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  //echo 'My session..';
  header("location:".$_SESSION['base_url']."student/container.php");
  exit();
  //echo $_SESSION['user_id'];
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
  header("location:".$_SESSION['base_url']."student/index.php");
  exit();
}
$email = $_SESSION['email'];
?>
<title>Quiz View</title>

<style>
  .thumb {
    width: 150px;
    cursor: pointer;
    border: 2px solid #ccc;
    border-radius: 8px;
    margin: 10px;
    transition: 0.3s;
  }

  .thumb:hover {
    border-color: #333;
  }

  /* Modal background */
  .modal {
    display: none;
    position: fixed;
    z-index: 9999;
    padding-top: 60px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.8);
  }

  /* Modal image */
  .modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 80%;
    border-radius: 10px;
    box-shadow: 0 0 15px #000;
  }

  /* Close button */
  .close {
    position: absolute;
    top: 20px;
    right: 40px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
  }

  .close:hover {
    color: #ff5555;
  }
</style>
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
          <p class="card-description"> Select your option here </p>
          <form class="forms-sample">
            <div class="form-group">
              <div class="table-responsive">
                <table class="table table-striped table-hover" id="quiz-view-view">
                  <thead>
                    <tr>
                      <th>Q ID</th>
                      <th>MCQ-Category</th>
                      <th>Level</th>
                      <th>Question</th>
                      <th>Code</th>
                      <th>IMG</th>
                      <th>Option A</th>
                      <th>Option B</th>
                      <th>Option C</th>
                      <th>Option D</th>
                      <th>Answer</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    include("connection.php");
                    $sql = "SELECT * FROM tab_mcq where U_ID=(SELECT user_id FROM `tab_userprof` where email='$email' and v_lock='v' and user_type!='student') and v_lock='v'";
                    $slash = array("\\");

                    $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                    if ($data > 0) {
                      $i = 0;
                      foreach ($data as $row) {
                        $i++;
                        ?>
                        <tr>
                          <td><?php echo $row['Q_ID']; ?></td>
                          <td>
                            <?php
                              $sql = "SELECT * FROM `tab_category` WHERE `C_ID` = " . $row['C_ID'] . ";";
                              $data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                              $cat = "";
                              if (!empty($data) && isset($data[0]['C_NAME'])) {
                                echo $data[0]['C_NAME'];
                              } else {
                                echo '-?-';
                              }
                            ?>
                          </td>
                          <td><?php echo $row['D_Level']; ?></td>
                          <td><?php echo $row['Question']; ?></td>
                          <td><?php echo $row['code']; ?></td>
                          <td><?php if (isset($row['img']) && $row['img'] != "") { ?><img
                                src="<?= $_SESSION['base_url'].$row['img']; ?>" alt="<?= "Question - " . $row['Q_ID']; ?>" class="thumb" id="myImg_<?= $i; ?>" onload="myFunc(this.id);"><?php } else {
                            echo "---";
                          } ?></td>
                          <td><?php echo $row['ANS1']; ?></td>
                          <td><?php echo $row['ANS2']; ?></td>
                          <td><?php echo $row['ANS3']; ?></td>
                          <td><?php echo $row['ANS4']; ?></td>
                          <td><?php echo $row['CORRECT']; ?></td>
                          <td><?php echo $row['put_date']; ?></td>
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
<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg" src="">
</div>
<script>
  const table = new DataTable("#quiz-view-view");

  var modal = document.getElementById("imgModal");
  var modalImg = document.getElementById("modalImg");
  var span = document.getElementsByClassName("close")[0];

  // When thumbnail is clicked
  function myFunc(id) {
    document.getElementById(id).onclick = function () {
      modal.style.display = "block";
      modalImg.src = this.src; // set clicked image src
    };
  }

  // Close modal when X clicked
  span.onclick = function () {
    modal.style.display = "none";
  }

  // Close modal when clicking outside image
  modal.onclick = function (e) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  }
</script>

<?php include("footer.php") ?>