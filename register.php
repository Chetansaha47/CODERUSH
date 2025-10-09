<?php
session_start();
include_once "connection.php";

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
  ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
          <title>Teacher Registration Form</title>
          <!-- Plugins / Vendor CSS -->
          <link rel="stylesheet" href="assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">
          <link rel="stylesheet" href="assets/vendors/iconfonts/ionicons/dist/css/ionicons.css">
          <link rel="stylesheet" href="assets/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css">
          <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
          <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.addons.css">
          <!-- Shared styles -->
          <link rel="stylesheet" href="assets/css/shared/style.css">
          <link rel="stylesheet" href="assets/css/demo_1/style.css">
          <link rel="shortcut icon" href="assets/images/favicon.ico" />
          <!-- Optional Bootstrap 3.3.0 -->
          <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css">
        </head>

        <body class="d-flex flex-column" style="min-height:100vh;">
          <!-- Header Banner -->
          <div class="flex-fill">
            <div class="text-center" style="padding:20px; background:#f8f9fa;">
              <table border="0" align="center">
                <tr>
                  <td rowspan="2">
                    <img src="assets/images/ca-main.png" alt="FIEM" height="90px" width="90px">
                  </td>
                  <td style="padding:0 20px; font-size:18px; font-weight:bold;">
                    FUTURE INSTITUTE OF ENGINEERING AND MANAGEMENT (CA DEPARTMENT)
                  </td>
                  <td rowspan="2">
                    <img src="<?= $_SESSION['base_url']; ?>assets/fiem-logo.png" alt="FIEM" height="90px" width="90px">
                  </td>
                </tr>
                <tr>
                  <td>
                    <h5><em>Hope to have some awesome sharing of knowledge!</em></h5>
                  </td>
                </tr>
              </table>
            </div>

            <div class="container" style="margin-top:40px;">
              <div class="row">
                <div class="col-md-6 col-md-offset-3">
                  <div class="panel panel-primary">
                    <div class="panel-heading text-center">
                      <h3 class="panel-title">Teacher Registration Form</h3>
                    </div>
                    <div class="panel-body">
                      <form action="stu_sign.php" method="post" id="form1" name="form1">

                        <div class="form-group">
                          <label>Full Name</label>
                          <div class="input-group">
                            <input type="text" class="form-control" name="studentname" placeholder="Full Name">
                            <span class="input-group-addon"><i class="mdi mdi-account"></i></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label>College ID</label>
                          <div class="input-group">
                            <input type="text" class="form-control" name="collegeid" placeholder="College ID">
                            <span class="input-group-addon"><i class="mdi mdi-school"></i></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label>Institute Joining Year</label>
                          <div class="input-group">
                            <input type="text" class="form-control" name="year" placeholder="Joining Year">
                            <span class="input-group-addon"><i class="mdi mdi-calendar"></i></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label>Email (User ID)</label>
                          <div class="input-group">
                            <input type="email" class="form-control" name="Emailid" placeholder="Email Address">
                            <span class="input-group-addon"><i class="mdi mdi-email"></i></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label>Password</label>
                          <div class="input-group">
                            <input type="password" class="form-control" id="pass" name="Password"
                              placeholder="Password (min 5 characters)" onfocusout="lenCheck()">
                            <span class="input-group-addon"><i class="mdi mdi-lock"></i></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label>Confirm Password</label>
                          <div class="input-group">
                            <input type="password" class="form-control" name="RePassword" placeholder="Re-enter Password">
                            <span class="input-group-addon"><i class="mdi mdi-lock-check"></i></span>
                          </div>
                        </div>

                        <!-- Messages -->
                    <?php
                    if (isset($_SESSION['message_pass'])) {
                      echo '<div class="alert alert-danger">' . $_SESSION['message_pass'] . '</div>';
                      unset($_SESSION['message_pass']);
                    }
                    if (isset($_SESSION['message_unique'])) {
                      echo '<div class="alert alert-warning">' . $_SESSION['message_unique'] . '</div>';
                      unset($_SESSION['message_unique']);
                    }
                    if (isset($_SESSION['success'])) {
                      echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                      unset($_SESSION['success']);
                    }
                    ?>

                        <div class="form-group">
                          <input type="submit" class="btn btn-success btn-block" name="submit" value="Register">
                        </div>

                        <div class="text-center">
                          <span>Already have an account? </span>
                          <a href="index.php">Login</a>
                        </div>

                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer Banner -->
          <footer class="footer text-center py-3" style="background:#f8f9fa; border-top:1px solid #ddd;">
            <p class="mb-0">© 2024 FUTURE INSTITUTE OF ENGINEERING AND MANAGEMENT (CA DEPARTMENT)</p>
          </footer>

          <!-- Vendor Scripts -->
          <script src="assets/vendors/js/vendor.bundle.base.js"></script>
          <script src="assets/vendors/js/vendor.bundle.addons.js"></script>
          <script src="assets/js/shared/off-canvas.js"></script>
          <script src="assets/js/shared/misc.js"></script>
          <script src="assets/js/shared/jquery.cookie.js" type="text/javascript"></script>

          <!-- Bootstrap JS -->
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>

          <!-- Validation -->
          <script type="text/javascript">
            function validateForm() {
              var pass = document.forms["form1"]["Password"].value;
              var repass = document.forms["form1"]["RePassword"].value;
              if (!pass || !repass) {
                alert("Password and Confirm Password must be filled out.");
                return false;
              } else if (pass !== repass) {
                alert("Password and Confirm Password must match.");
                return false;
              }
              return true;
            }

            document.getElementById('form1').addEventListener('submit', function (event) {
              if (!validateForm()) event.preventDefault();
            });

            function lenCheck() {
              var pass = document.forms["form1"]["Password"].value;
              if (pass.length < 5) {
                alert("Password must be at least 5 characters long.");
                document.getElementById("pass").style.backgroundColor = "yellow";
              }
            }
          </script>
        </body>

        </html>
<?php } ?>