<?php
include("connection.php");
session_start();
if( !isset($_SESSION['u_type']) ) {
    header($_SESSION['base_url'] . 'student/index.php');
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else {
  include("dashboard.php");
  //echo $_SESSION['user_id'];
?>

  <title>Student Management</title>
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Page Title Header Starts-->
      <div class="row page-title-header">
        <div class="col-12">
          <div class="page-header">
            <h4 class="page-title">List of Questions</h4>
          </div>
        </div>
        <div class="container">
          <div class="row">
            <div class="col-xs-2">
              <form action="" method="post">
                <label style="font-size:20px; color:blue;">Select Category</label>
                <span class="input-group-append" allign="right">
                  <select class="form-control" name="category" onchange="document.getElementById('text_content').value=this.options[this.selectedIndex].text">
                    <option>Select One</option>
                    <?php
                    $sql = "SELECT * FROM tab_category where v_type='v'";
                    $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                    if ($data > 0) {
                      foreach ($data as $row) {
                        //$_SESSION['category']= $row['C_NAME'];
                        $category = $row['C_NAME'];
                        $id = $row['C_ID'];
                    ?>
                        <option value="<?php echo $id; ?>"><?php echo $category; ?> </option>
                    <?php }
                    } ?>
                  </select>
                  <input type="submit" class="btn btn-success" name="button"></span>

                <input type="hidden" name="test_text" id="text_content" value="" />
              </form>
            </div>
          </div>
        </div>

        <div class="col-lg-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <!-- <div class="col-md-6 grid-margin stretch-card">-->
              <div class="form-group">
                <div class="table-responsive">

                  <table class="table">
                    <thead>
                      <tr>
                        <th scope="col">Question No</th>
                        <th scope="col">Category</th>
                        <th scope="col">Name of the Question</th>
                        <th scope="col">Opt 1</th>
                        <th scope="col">Opt 2</th>
                        <th scope="col">Opt 3</th>
                        <th scope="col">Opt 4</th>
                        <th scope="col">Answer</th>
                        <th scope="col">Delete </th>
                        <th scope="col">Edit</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if (isset($_POST['category']) && isset($_POST['button'])) {
                        //echo "<p>inside- </p><br>";
                        $cat = $_POST['category'];
                        //echo $_POST['test_text'];
                        $sel = "SELECT * FROM tab_mcq where c_id='$cat' and v_lock='v'";
                        //echo $sel;
                        $data = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
                        if ($data > 0) {
                          //echo "<script>alert('Yes....');</script>";                         
                          foreach ($data as $row) {

                      ?>
                            <tr>
                              <td><?php echo $row['Q_ID']; ?></td>
                              <td><?php echo $_POST['test_text']; ?></td>
                              <td><?php echo $row['Question']; ?></td>
                              <td><?php echo $row['ANS1']; ?></td>
                              <td><?php echo $row['ANS2']; ?></td>
                              <td><?php echo $row['ANS3']; ?></td>
                              <td><?php echo $row['ANS4']; ?></td>
                              <td><?php echo $row['CORRECT']; ?></td>
                              <td><a onclick="return confirm('Are You Sure');" href="del.php?U_ID=<?php echo $row['Q_ID']; ?>" class="btn btn-danger">Delete</a></td>
                              <td><a href="editq.php?Q_ID=<?php echo $row['Q_ID']; ?>" class="btn btn-success">Update</a></td>
                            </tr>
                      <?php }
                        }
                        $qry1 = "select count(*) as 'count' from tab_mcq as a inner join tab_category as b on a.C_ID=b.C_ID where a.C_id=' $cat'";
                        //echo $qry1;
                        $res = $conn->query($qry1);
                        $count = $res->rowCount();
                        if ($data > 0) {
                          while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
                            $count = $row['count'];
                            //$row['examid']
                            echo "<h4 class='page-title'>Total No of Questions.$count.</h4>";
                          }
                        }
                      } ?>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>
      let table = new DataTable('.table', {
        // options
      });
    </script>
  <?php include("footer.php");
} ?>