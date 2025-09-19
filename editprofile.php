<?php
session_start();
// print_r($_SESSION); die;
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  include "connection.php";
  $email_id = $_SESSION['email'];
  //echo $student_id;
  $sel = "SELECT * FROM tab_userprof WHERE email='$email_id' and v_lock='v' and user_type='teacher';";
  $data = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
  if (!empty($data) && count($data) == 1) {
    foreach ($data as $row) {
      $image = ($row['photo'] != null) ? $_SESSION['base_url']. $row['photo'] : "images\Default_Profile_Image.jpg";
      ?>
      <!DOCTYPE html>
      <html lang="en">

      <head>
        <meta charset="utf-8">
        <title><?= $row['name']; ?> | Profile - Setup</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap & Dependencies -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
          integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
          integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
          crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
          integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
          crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
          integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
          crossorigin="anonymous"></script>

        <!-- Vendor / Theme CSS -->
        <link rel="stylesheet"
          href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/ionicons/dist/css/ionicons.css">
        <link rel="stylesheet"
          href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/css/vendor.bundle.base.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/vendors/css/vendor.bundle.addons.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/css/shared/style.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url']; ?>assets/css/demo_1/style.css">
        <link rel="shortcut icon" href="<?= $_SESSION['base_url']; ?>assets/images/favicon.ico" />
      </head>

      <body style="background-color:#BDBDBD;">

        <div class="page-header">
          <h4 class="page-title">Profile Edit</h4>
        </div>

        <!-- Navbar -->
        <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
          <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
            <div class="navbar-brand brand-logo">
              <h5 class="text-italic mt-2" style="font-family: 'Times New Roman', Times, serif;">User Profile of <?= $row['name']; ?></h5>
            </div>
            <a class="navbar-brand brand-logo-mini" href="#">
              <img src="assets/images/logo-mini.svg" alt="logo" />
            </a>
          </div>

          <div class="navbar-menu-wrapper d-flex align-items-center">
            <ul class="navbar-nav">
              <li class="nav-item font-weight-semibold d-none d-lg-block">Help : +91 9433555690</li>
              <li class="nav-item dropdown language-dropdown">
                <a class="nav-link dropdown-toggle px-2 d-flex align-items-center" id="LanguageDropdown" href="#"
                  data-toggle="dropdown" aria-expanded="false">
                  <div class="d-inline-flex mr-0 mr-md-3">
                    <div class="flag-icon-holder"><i class="flag-icon flag-icon-in"></i></div>
                  </div>
                  <span class="profile-text font-weight-medium d-none d-md-block">English</span>
                </a>
                <div class="dropdown-menu dropdown-menu-left navbar-dropdown py-2" aria-labelledby="LanguageDropdown">
                  <a class="dropdown-item">
                    <div class="flag-icon-holder"><i class="flag-icon flag-icon-us"></i></div>English
                  </a>
                  <a class="dropdown-item">
                    <div class="flag-icon-holder"><i class="flag-icon flag-icon-fr"></i></div>French
                  </a>
                  <a class="dropdown-item">
                    <div class="flag-icon-holder"><i class="flag-icon flag-icon-ae"></i></div>Arabic
                  </a>
                  <a class="dropdown-item">
                    <div class="flag-icon-holder"><i class="flag-icon flag-icon-ru"></i></div>Russian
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
              <!-- Notifications -->
              <li class="nav-item dropdown">
                <a class="nav-link count-indicator" id="messageDropdown" href="#" data-toggle="dropdown"
                  aria-expanded="false">
                  <i class="mdi mdi-bell-outline"></i><span class="count">0</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                  aria-labelledby="messageDropdown">
                  <a class="dropdown-item py-3">
                    <p class="mb-0 font-weight-medium float-left">You have 0 unread mails</p>
                    <span class="badge badge-pill badge-primary float-right">View all</span>
                  </a>
                  <div class="dropdown-divider"></div>
                </div>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-toggle="dropdown">
                  <i class="mdi mdi-email-outline"></i><span class="count bg-success">0</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                  aria-labelledby="notificationDropdown">
                  <a class="dropdown-item py-3 border-bottom">
                    <p class="mb-0 font-weight-medium float-left">You have 0 new notifications</p>
                    <span class="badge badge-pill badge-primary float-right">View all</span>
                  </a>
                </div>
              </li>

              <!-- User Dropdown -->
              <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
                <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                  <img class="img-xs rounded-circle" src="<?= $image; ?>" alt="Profile image">
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                  <div class="dropdown-header text-center">
                    <img class="img-md rounded-circle" src="<?= $image; ?>" alt="Profile image">
                    <p class="mb-1 mt-3 font-weight-semibold"><?= $_SESSION['client'] ?></p>
                    <p class="font-weight-light text-muted mb-0"><?= $_SESSION['email'] ?></p>
                  </div>
                  <a class="dropdown-item">My Profile <span class="badge badge-pill badge-danger">0</span></a>
                  <a class="dropdown-item">Messages</a>
                  <a class="dropdown-item">Activity</a>
                  <a class="dropdown-item">FAQ</a>
                  <a class="dropdown-item" href="logout.php">Sign Out</a>
                </div>
              </li>
            </ul>

            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
              data-toggle="offcanvas">
              <span class="mdi mdi-menu"></span>
            </button>
          </div>
        </nav>

        <div class="content-wrapper mt-5 pt-4">
          <div class="row">
            <div class="col-md-12 d-flex align-items-stretch grid-margin">
              <div class="row flex-grow w-100">
                <div class="col-md-12">
                  <div class="card-group">
                    <!-- User Details -->
                    <div class="card ml-auto mr-5">
                      <div class="card-body">
                        <h2 class="card-title">User Details</h2>
                        <div class="form-group">
                          <label>Mail id</label>
                          <input type="text" class="form-control" value="<?= $row['email']; ?>" readonly>
                        </div>
                        <div class="form-group">
                          <label>College - ID</label>
                          <input type="text" class="form-control" value="<?= $row['classroll']; ?>" readonly>
                        </div>
                        <div class="form-group">
                          <label>Department</label>
                          <input type="text" class="form-control" value="<?= $row['dept']; ?>" readonly>
                        </div>
                        <div class="form-group">
                          <label>Joining Year</label>
                          <input type="text" class="form-control" value="<?= $row['admission_year']; ?>" readonly>
                        </div>
                      </div>
                    </div>

                    <!-- Profile Update Form -->
                    <form onsubmit="return false;" id="update-form" enctype="multipart/form-data" class="d-flex flex-wrap">

                      <!-- Change Password + Contact -->
                      <div class="card ml-auto mr-5">
                        <div class="card-body">
                          <h4 class="card-title">Change Password</h4>
                          <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" maxlength="10" class="form-control" name="new_password"
                              placeholder="Enter New Password" required>
                          </div>
                          <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" maxlength="10" class="form-control" name="confirm_password"
                              placeholder="Confirm New Password" required>
                          </div>

                          <br><br>
                          <h4 class="card-title">Change Contact Number</h4>
                          <div class="form-group">
                            <label for="new_contact">Alternative Contact Number</label>
                            <input type="text" name="contact" class="form-control" value="<?= $row['alt_phone']; ?>"
                              placeholder="Enter Alternative Phone Number">
                          </div>
                        </div>
                      </div>

                      <!-- Change Profile Picture -->
                      <div class="card ml-auto mr-5">
                        <div class="card-body">
                          <h4 class="card-title">Change Profile Picture</h4><br>
                          <div class="form-group">
                            <label for="formFile" class="form-label">Upload Your Profile Picture</label>
                          </div>
                          <div class="form-group">
                            <img src="<?= $image; ?>" class="img-thumbnail float-right" alt="Profile Picture" id="preview"
                              style="width:200px; height:200px;">
                          </div>
                          <div class="form-group">
                            <input class="form-control" type="file" id="formFile" name="studentphoto">
                          </div>
                        </div>
                      </div>

                      <!-- Area of Interest -->
                      <div class="card ml-auto mr-5">
                        <div class="card-body">
                          <h4 class="card-title">Area of Interest</h4><br>
                          <?php
                          $checked_arr = [];
                          $qry1 = "SELECT * FROM category_student WHERE sid='$email_id'";
                          $rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
                          foreach ($rs as $r) {
                            $checked_arr[] = $r['cname'];
                          }

                          $sel = "SELECT * FROM tab_category WHERE v_type='v'";
                          $rs2 = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
                          foreach ($rs2 as $cat) {
                            $checked = in_array($cat['C_NAME'], $checked_arr) ? "checked" : "";
                            echo "<div>
                                <input type='checkbox' name='category[]' value='{$cat['C_NAME']}' {$checked}>
                                <label>{$cat['C_NAME']}</label>
                              </div>";
                          }
                          ?>
                        </div>
                      </div>

                    </form>
                  </div><!-- card-group -->
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-center">
          <button onclick="update_profile();" class="btn btn-success mr-1">Submit</button>
          <button class="btn btn-danger" type="reset">Reset</button>
        </div>

        <script>
          document.getElementById("formFile").addEventListener("change", function (event) {
            const [file] = event.target.files;
            if (file) {
              const preview = document.getElementById("preview");
              preview.src = URL.createObjectURL(file);
              preview.style.display = "block";
            }
          });

          function update_profile() {
            let form_data = new FormData(document.getElementById('update-form'));
            form_data.append('valid', 'v');

            $.ajax({
              url: "<?= $_SESSION['base_url']; ?>editprofileaction.php",
              type: "post",
              data: form_data,
              processData: false,
              contentType: false,
              success: function (response) {
                if (response == 1) {
                  alert("Welcome to CODERUSH!");
                  window.location.href = "<?= $_SESSION['base_url']; ?>container.php";
                }  else if (response == -1) { 
                  alert("Something went wrong! Please try again later.");
                  return false;
                }  else if (response == -2) { 
                  alert("Password length cannot be less than 5.");
                  return false;
                }  else if (response == -3) { 
                  alert("Password Miss-match! Check the confirm password again!.");
                  return false;
                }  else if (response == -4) { 
                  alert("Please give either a correct contact or skip it..");
                  return false;
                }  else if (response == -5) { 
                  alert("The photo you uploaded is having some problem to get uploaded in the SERVER! Please try again later.");
                  return false;
                }  else if (response == -6) { 
                  alert("Please select your field / subject category before submitting the page.");
                  return false;
                } else {
                  alert(response);
                  return false;
                }
              },
              error: function () {
                alert("Server is not responding. Please try again later.");
                return false;
              }
            });
          }
        </script>

        <?php include "footer.php"; ?>
      </body>

      </html>


      <?php
    }
  } else {
    echo 'Too many data present with the same email id. Contact DBA / Admin [ ID - 1 ].';
    die;
  }
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  //echo 'My session..';
  header("location:" . $_SESSION['base_url'] . "student/container.php");
  exit();
  //echo $_SESSION['user_id'];
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
  header("location:" . $_SESSION['base_url'] . "student/index.php");
  exit();
}

?>