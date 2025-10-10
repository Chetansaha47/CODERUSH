<?php
session_start();
include_once "connection.php";
if (!isset($_SESSION['user_type'])) {
  header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
  include("dashboard.php");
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
            <div class="col-md-4 d-flex align-items-stretch grid-margin">
              <div class="row flex-grow">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <h4 class="card-title">Test Category Edit form</h4>
                      <p class="card-description"> Modify your Test Category </p>

                      <form class="forms-sample" method="post" id="test_cat_update" onsubmit="return false;"
                        enctype="multipart/form-data">
                        <label id="Q_id1">Test Category Id: </label>
                        <input type="hidden" id="id" name="id">
                        <div class="form-group">
                          <label for="exampleInputEmail1">Test Category</label>
                          <input type="text" class="form-control" name="tname" id="tname" placeholder="Enter your Category">
                        </div>
                        <div class="form-group">
                          <label for="exampleInputEmail2">Description</label>
                          <textarea cols="50" rows="3" class="form-control" name="tdesc" id="tdesc"
                            placeholder="Enter Category Description"></textarea>
                        </div>
                        <input type="text" id="tag" name="tag" value="update" hidden>

                        <input type="submit" class="btn btn-success mr-2" name="insert" id="update" value="submit" onclick="updateCategory();">
                        <input type="reset" class="btn btn-light" name="reset" value="Cancel" />
                      <?php
                      if (isset($_GET['Message'])) {
                        echo $_GET['Message'];
                        echo "<script>alert('Hey Some error....\\nSome error occured, Record exists...')</script>";
                      } ?>
                      </form>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <div class="col-md-8 grid-margin stretch-card">

              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Quiz view form</h4>
                  <p class="card-description"> Select your option here </p>
                  <form class="forms-sample">
                    <div class="form-group">
                      <div class="table-responsive">
                        <table class="table table-striped table-hover" id="testCat_view_frm">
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
                          $sql = "SELECT DISTINCT * FROM tab_testcat where v_type='v'";
                          $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                          if ($data > 0) {
                            foreach ($data as $row) {
                              $id = $row['TC_ID'];
                              ?>
                                <tr class="delete_mem<?php echo $id ?>">
                                  <td><input type="button" name="update" value="Update" class="btn btn-success"
                                      onClick="setUpdateAction(<?php echo $row["TC_ID"]; ?>)" />
                                    <input type="button" class="btn btn-danger" name="delete"
                                      onClick="setDeleteAction(<?php echo $row["TC_ID"]; ?>)" value="Delete" />
                                  </td>
                                  <td id="tc"><?php echo $row['TC_ID']; ?></td>
                                  <td id="name"><?php echo $row['TC_NAME']; ?></td>
                                  <td id="desc"><?php echo $row['Description']; ?></td>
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
        
        let table = new DataTable('#testCat_view_frm', {
          // options
        });

        function setUpdateAction(id) {
          document.getElementById("Q_id1").textContent = "Test Category Id: " + id;
          document.getElementById("id").value = id;
          var table1 = document.getElementById('testCat_view_frm');
          for (var i = 1; i < table1.rows.length; i++) {
            table1.rows[i].onclick = function () {
              rIndex = this.rowIndex;
              //console.log(this.cells[0].innerHTML);
              //document.getElementById("Q_id1").value = this.cells[1].innerHTML;
              document.getElementById("tname").value = this.cells[2].innerHTML;
              document.getElementById("tdesc").value = this.cells[3].innerHTML;
            }
          }
        }

        function setDeleteAction(id) {
          // alert(id);
          // return;
          var Qid = id;
          var tag1 = 'delete';
          if (confirm("Are you sure want to delete these rows?")) {
            $.ajax({
              type: "POST",
              url: "delete_code.php",
              data: ({
                id: Qid,
                tag: tag1
              }),
              success: function (html) {
                if (html == 1) {
                  alert("Record deleted successfully...");
                  $(".delete_mem" + Qid).fadeOut('slow');
                } else {
                  alert("Unable to delete the record. Please try again...");
                  return false;
                }
              }
            });
          } else {
            return false;
          }
        }

        function updateCategory() {
          const form_data = new FormData(document.getElementById('test_cat_update'));

          $.ajax({
            type: "POST",
            url: "delete_code.php",
            data: form_data,
            processData: false,
            contentType: false,
            success: function (response) {
              if (response == 1) {
                alert("Record updated successfully...");
                location.reload();
              } else {
                alert("Unable to update the record. Please try again...");
                return false;
              }
            }
          });
        }
      </script>
  <?php include("footer.php");
} ?>