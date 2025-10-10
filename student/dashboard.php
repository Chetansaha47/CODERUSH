<?php
$session = session_id();
if (empty($session)) {
  session_start();
}

if (isset($_SESSION["examid"]) && !empty($_SESSION["examid"]) && isset($_SESSION['user_type']) && $_SESSION['user_type'] == "student") {
  header("location: question_each.php?Qno=" . base64_encode(0));
}

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  include_once "connection.php";

  $sess = $_SESSION['email'];

  $image = ($_SESSION['photo'] != null) ? $_SESSION['base_url'] . "student/" . $_SESSION['photo'] : $_SESSION['base_url'] . "student/images/Default_Profile_Image.jpg";
  ?>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

        <!-- Required meta tags -->

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- plugins:css -->
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/ionicons/dist/css/ionicons.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/css/vendor.bundle.base.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/css/vendor.bundle.addons.css">
        <!-- endinject -->
        <!-- plugin css for this page -->
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/css/shared/style.css">
        <!-- endinject -->
        <!-- Layout styles -->
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/css/demo_1/style.css">
        <!-- End Layout styles -->
        <link rel="shortcut icon" href="<?= $_SESSION['base_url']; ?>assets/images/favicon.ico" />

        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

        <div class="container-scroller">
          <!-- partial:partials/_navbar.html -->
          <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
              <a class="brand-logo" href="<?= $_SESSION['base_url']; ?>faq.php">
                <img class="rounded-circle" src="<?= $_SESSION['base_url']; ?>assets/images/ca-main.png" alt="logo"
                  height="100%" width="100%" /> </a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center">
              <ul class="navbar-nav">
                <li class="nav-item font-weight-semibold d-none d-lg-block">Help : +91 9433555690</li>
                <li class="nav-item dropdown language-dropdown">
                  <a class="nav-link dropdown-toggle px-2 d-flex align-items-center" id="LanguageDropdown" href="#"
                    data-toggle="dropdown" aria-expanded="false">
                    <div class="d-inline-flex mr-0 mr-md-3">
                      <div class="flag-icon-holder">
                        <i class="flag-icon flag-icon-in"></i>
                      </div>
                    </div>
                    <span class="profile-text font-weight-medium d-none d-md-block">English</span>
                  </a>
                  <div class="dropdown-menu dropdown-menu-left navbar-dropdown py-2" aria-labelledby="LanguageDropdown">
                    <a class="dropdown-item">
                      <div class="flag-icon-holder">
                        <i class="flag-icon flag-icon-us"></i>
                      </div>English
                    </a>
                    <a class="dropdown-item">
                      <div class="flag-icon-holder">
                        <i class="flag-icon flag-icon-fr"></i>
                      </div>French
                    </a>
                    <a class="dropdown-item">
                      <div class="flag-icon-holder">
                        <i class="flag-icon flag-icon-ae"></i>
                      </div>Arabic
                    </a>
                    <a class="dropdown-item">
                      <div class="flag-icon-holder">
                        <i class="flag-icon flag-icon-ru"></i>
                      </div>Russian
                    </a>
                    <a class="dropdown-item">
                      <div class="flag-icon-holder">
                        <i class="flag-icon flag-icon-in"></i>
                      </div>বাংলা
                    </a>
                  </div>
                </li>
              </ul>
              <form class="ml-auto search-form d-none d-md-block" action="#">
                <div class="form-group">
                  <input type="search" class="form-control" placeholder="Search Here">
                </div>
              </form>
              <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
                  <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <img class="img-xs rounded-circle" src=<?php echo $image ?> alt="Profile image"> </a>
                  <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                    <div class="dropdown-header text-center">
                      <img class="img-md rounded-circle" src=<?php echo $image ?> alt="Profile image">
                      <p class="mb-1 mt-3 font-weight-semibold"><?php echo $_SESSION['client'] ?? $_SESSION['name']; ?></p>
                      <p class="font-weight-light text-muted mb-0"><?php echo $_SESSION['email'] ?></p>
                    </div>
                    <a class="dropdown-item" href="<?= $_SESSION['base_url']; ?>student/editprofile_dash.php">My Profile<i
                        class="dropdown-item-icon ti-dashboard"></i></a>
                    <a class="dropdown-item">Activity<i class="dropdown-item-icon ti-location-arrow"></i></a>
                    <a class="dropdown-item" href="<?= $_SESSION['base_url']; ?>faq.php">FAQ<i
                        class="dropdown-item-icon ti-help-alt"></i></a>
                    <a class="dropdown-item" href="logout.php">Sign Out<i class="dropdown-item-icon ti-power-off"></i></a>
                  </div>
                </li>
              </ul>
              <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                data-toggle="offcanvas">
                <span class="mdi mdi-menu"></span>
              </button>
            </div>
          </nav>
          <!-- partial -->
          <div class="container-fluid page-body-wrapper">
            <nav class="sidebar sidebar-offcanvas" id="sidebar">
              <ul class="nav">
                <li class="nav-item nav-profile">
                  <a href="#" class="nav-link">
                    <div class="profile-image">
                      <img class="img-xs rounded-circle" src=<?php echo $image ?> alt="profile image">
                      <div class="dot-indicator bg-success"></div>
                    </div>
                    <div class="text-wrapper">
                      <p class="profile-name"><?php echo $_SESSION['name']; ?></p>
                      <p class="designation">User Id :<?php echo $_SESSION['user_id'] ?></p>

                    </div>
                  </a>
                </li>
                <li class="nav-item nav-category">Main Menu</li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $_SESSION['base_url']; ?>student/container.php">
                    <i class="menu-icon typcn typcn-document-text"></i>
                    <span class="menu-title">Dashboard</span>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="collapse" href="#ui-typetest" aria-expanded="false" aria-controls="ui-test">
                    <i class="menu-icon typcn typcn-coffee"></i>
                    <span class="menu-title">Test Management</span>
                    <i class="menu-arrow"></i>
                  </a>
                  <div class="collapse" id="ui-typetest">
                    <ul class="nav flex-column sub-menu">
                      <li class="nav-item">
                        <a class="nav-link" href="<?= $_SESSION['base_url']; ?>student/student_test.php">Test Management</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?= $_SESSION['base_url']; ?>student/res.php">View Test Result</a>
                      </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <p class="nav-link" data-toggle="collapse" href="#auth0" aria-expanded="false" aria-controls="auth0">
                    <i class="menu-icon typcn typcn-document-add"></i>
                    <span class="menu-title">Today is : <?php echo date("d/m/Y");
                    $_SESSION['date'] = date("d/m/Y") ?></span>
                  </p>
                </li>
                <li class="nav-item">
                  <p class="nav-link" data-toggle="collapse" href="#auth1" aria-expanded="false" aria-controls="auth1">
                    <i class="menu-icon typcn typcn-document-add"></i>
                    <span class="menu-title" id="ct5"></span>
                  </p>

                  <script type="text/javascript">
                    function display_ct5() {
                      var x = new Date()
                      var ampm = x.getHours() >= 12 ? ' PM' : ' AM';

                      var x1 = x.getMonth() + 1 + "/" + x.getDate() + "/" + x.getFullYear();
                      x1 = (x.getHours() < 10 ? "0" + x.getHours() : x.getHours()) + ":" + (x.getMinutes() < 10 ? '0' + x.getMinutes() : x.getMinutes()) + ":" + (x.getSeconds() < 10 ? "0" + x.getSeconds() : x.getSeconds()) + " " + ampm;
                      document.getElementById('ct5').innerHTML = x1;

                      display_c5();
                    }
                    function display_c5() {
                      var refresh = 1000; // Refresh rate in milli seconds
                      mytime = setTimeout('display_ct5()', refresh)

                    }
                    display_c5()
                  </script>

                </li>
              </ul>
            </nav>
            <style>
              #protection-alert {
                display: none;
                position: fixed;
                bottom: 100px;
                /* Position it above the footer */
                left: 50%;
                transform: translateX(-50%);
                background-color: #d9534f;
                /* Bootstrap's 'danger' red */
                color: white;
                padding: 15px;
                border-radius: 5px;
                z-index: 10002;
                /* High z-index to appear on top */
                font-size: 16px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                text-align: center;
              }
            </style>
            <div id="protection-alert">Right click is prohibited.</div>
            <script>
              const alertBox = document.getElementById('protection-alert');

              function showProtectionAlert(message = "Right click is prohibited.") {
                alertBox.textContent = message;
                if (alertBox.style.display !== 'block') {
                  alertBox.style.display = 'block';
                  setTimeout(() => {
                    alertBox.style.display = 'none';
                  }, 3000); // Hide the alert after 3 seconds
                }
              }

              // 1. Disable Right-Click Context Menu
              // document.addEventListener('contextmenu', function (e) {
              //   e.preventDefault();
              //   showProtectionAlert();
              // });

              // 2. Disable Text Selection
              document.addEventListener('selectstart', function (e) {
                e.preventDefault();
                showProtectionAlert("Text selection is disabled.");
              });


              const updateBufferSession = () => {
                $.ajax({
                  url: '<?= $_SESSION['base_url']; ?>student/update_buffer_session.php',
                  type: 'GET',
                  success: function (response) {
                    // This function is called if the request succeeds
                    if (response === 'success') {
                      location.reload();
                    } else {
                      // alert(response);
                      console.log('Session update failed.');
                    }
                  },
                  error: function (xhr, status, error) {
                    // This function is called if the request fails
                    console.log('Error updating session:', error);
                  }
                });
              };

              // Set the interval to call updateSession every 5000 milliseconds (5 seconds)
              updateBufferSession();

              window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                  // Page loaded from bfcache, force a server-side check
                  window.location.reload();
                }
              });
            </script>
    <?php } else {
  header("location:" . $_SESSION["base_url"] . "student/index.php");
} ?>