<?php

session_start();
include_once "connection.php";

if ((isset($_SESSION["examid"]) || isset($_SESSION["testcode"]) || isset($_SESSION["noquestions"]) || isset($_SESSION["examdate"])) && isset($_SESSION['user_type']) && $_SESSION['user_type'] == "student") {
  // Missing required session data
  header("Location: " . $_SESSION['base_url'] . "student/question_each.php?Qid=" . base64_encode(0));
  exit();
}
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  header("location:" . $_SESSION['base_url'] . "teacher/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "teacher/editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'student') {
  header("Location: " . $_SESSION['base_url'] . "student/container.php");
  exit();
} else {
// print_r($_SESSION); die;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Student Login</title>
  <!-- plugins:css -->
  <link rel="stylesheet"
    href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/ionicons/dist/css/ionicons.css">
  <link rel="stylesheet"
    href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/css/vendor.bundle.addons.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/css/shared/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="<?= $_SESSION['base_url']; ?>assets/images/favicon.ico" />
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth auth-bg-1 theme-one">
        <div class="row w-100">
          <div class="col-lg-4 mx-auto">
            <div class="auto-form-wrapper">
              <form action="login_action.php" method="post">
                <div class="form-group">
                  <label class="label">Username</label>
                  <div class="input-group">
                    <input type="text" name="mail" class="form-control" placeholder="Email Address">
                    <div class="input-group-append">
                      <span class="input-group-text">
                        <i class="mdi mdi-check-circle-outline"></i>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="label">Password</label>
                  <div class="input-group">
                    <input type="password" name="pass" class="form-control" placeholder="*********">
                    <div class="input-group-append">
                      <span class="input-group-text">
                        <i class="mdi mdi-check-circle-outline"></i>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <button class="btn btn-primary submit-btn btn-block">Login</button>
                  <?php
                  if (isset($_SESION['message'])) {
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                  }
                  ?>
                </div>
                <div class="form-group d-flex justify-content-between">
                  <div class="form-check form-check-flat mt-0">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" checked> Keep me signed in </label>
                  </div>
                  <a href="register.php" class="text-small forgot-password text-black">Register Here</a>
                </div>

              </form>
            </div>
            <ul class="auth-footer">
              <li>
                <a href="#">Conditions</a>
              </li>
              <li>
                <a href="#">Help</a>
              </li>
              <li>
                <a href="#">Terms</a>
              </li>
            </ul>
            <p class="footer-text text-center">copyright © Indrajit Pal. All rights reserved.</p>

          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?= $_SESSION['base_url']; ?>assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="<?= $_SESSION['base_url']; ?>assets/vendors/js/vendor.bundle.addons.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="<?= $_SESSION['base_url']; ?>assets/js/shared/off-canvas.js"></script>
  <script src="<?= $_SESSION['base_url']; ?>assets/js/shared/misc.js"></script>
  <!-- endinject -->
  <script src="<?= $_SESSION['base_url']; ?>assets/js/shared/jquery.cookie.js" type="text/javascript"></script>

  <script>
    window.history.forward();
  </script>
</body>

</html>

<?php }?>