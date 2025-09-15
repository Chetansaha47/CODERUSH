<?php

// session_start(['cookie_lifetime'=>10]);
//echo $_SESSION['photo'];
if (!isset($_SESSION['u_type'])) {
  header($_SESSION['base_url'] . 'student/index.php');
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else {
  if (isset($_SESSION['email'])) {
    $sess = $_SESSION['email'];

    $image = ($_SESSION['photo'] != null) ? "profile-images\\" . $_SESSION['photo'] : "images\Default_Profile_Image.jpg";
    //$image ="images\\".$_SESSION['photo'];
    //echo "<script>alert($sess);</script>";
    ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

        <!-- Required meta tags -->

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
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
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
          integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

        <!-- Data Table By Smarak using Jquery -->

        <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css" />
        <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>

        <!-- End Data table -->

        <!-- Sweet Alert CDN By Smarak -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
          integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
          crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <!-- End Sweet Alert -->

        <!-- Smarak JS Start -->
        <script src="./JS/admin.js"></script>
        <!-- Smarak JS End -->

        <div class="container-scroller">
          <!-- <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
          <a class="navbar-brand brand-logo" href="index.html">
            <img src="assets/images/logo.svg" alt="logo" /> </a>
          <a class="navbar-brand brand-logo-mini" href="index.html">
            <img src="assets/images/logo-mini.svg" alt="logo" /> </a>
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
              </div>
            </li>
          </ul>
          <form class="ml-auto search-form d-none d-md-block" action="#">
            <div class="form-group">
              <input type="search" class="form-control" placeholder="Search Here">
            </div>
          </form>
          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator" id="messageDropdown" href="#" data-toggle="dropdown"
                aria-expanded="false">
                <i class="mdi mdi-bell-outline"></i>
                <span class="count">0</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                aria-labelledby="messageDropdown">
                <a class="dropdown-item py-3">
                  <p class="mb-0 font-weight-medium float-left">You have 0 unread mails </p>
                  <span class="badge badge-pill badge-primary float-right">View all</span>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face10.jpg" alt="image" class="img-sm profile-pic">
                  </div>
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis font-weight-medium text-dark">Marian Garner </p>
                    <p class="font-weight-light small-text"> The meeting is cancelled </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face12.jpg" alt="image" class="img-sm profile-pic">
                  </div>
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis font-weight-medium text-dark">David Grey </p>
                    <p class="font-weight-light small-text"> The meeting is cancelled </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face1.jpg" alt="image" class="img-sm profile-pic">
                  </div>
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis font-weight-medium text-dark">Travis Jenkins </p>
                    <p class="font-weight-light small-text"> The meeting is cancelled </p>
                  </div>
                </a>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-toggle="dropdown">
                <i class="mdi mdi-email-outline"></i>
                <span class="count bg-success">0</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                aria-labelledby="notificationDropdown">
                <a class="dropdown-item py-3 border-bottom">
                  <p class="mb-0 font-weight-medium float-left">You have 0 new notifications </p>
                  <span class="badge badge-pill badge-primary float-right">View all</span>
                </a>
                <a class="dropdown-item preview-item py-3">
                  <div class="preview-thumbnail">
                    <i class="mdi mdi-alert m-auto text-primary"></i>
                  </div>
                  <div class="preview-item-content">
                    <h6 class="preview-subject font-weight-normal text-dark mb-1">Application Error</h6>
                    <p class="font-weight-light small-text mb-0"> Just now </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item py-3">
                  <div class="preview-thumbnail">
                    <i class="mdi mdi-settings m-auto text-primary"></i>
                  </div>
                  <div class="preview-item-content">
                    <h6 class="preview-subject font-weight-normal text-dark mb-1">Settings</h6>
                    <p class="font-weight-light small-text mb-0"> Private message </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item py-3">
                  <div class="preview-thumbnail">
                    <i class="mdi mdi-airballoon m-auto text-primary"></i>
                  </div>
                  <div class="preview-item-content">
                    <h6 class="preview-subject font-weight-normal text-dark mb-1">New user registration</h6>
                    <p class="font-weight-light small-text mb-0"> 2 days ago </p>
                  </div>
                </a>
              </div>
            </li>
            <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
              <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <img class="img-xs rounded-circle" src=<?php echo $image ?> alt="Profile image"> </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src=<?php echo $image ?> alt="Profile image">
                  <p class="mb-1 mt-3 font-weight-semibold"><?php echo $_SESSION['client'] ?></p>
                  <p class="font-weight-light text-muted mb-0"><?php echo $_SESSION['email'] ?></p>
                </div>
                <a class="dropdown-item">My Profile <span class="badge badge-pill badge-danger">0</span><i
                    class="dropdown-item-icon ti-dashboard"></i></a>
                <a class="dropdown-item">Messages<i class="dropdown-item-icon ti-comment-alt"></i></a>
                <a class="dropdown-item">Activity<i class="dropdown-item-icon ti-location-arrow"></i></a>
                <a class="dropdown-item">FAQ<i class="dropdown-item-icon ti-help-alt"></i></a>
                <a class="dropdown-item" href="logout.php">Sign Out<i class="dropdown-item-icon ti-power-off"></i></a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav> -->
          <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
              <a class="navbar-brand brand-logo" href="container.php">
                <img class="rounded-circle" src="<?= $_SESSION['base_url']; ?>assets/images/ca-dept-fiem.svg" alt="logo" height="110%" width="110%"> </a>
              <a class="navbar-brand brand-logo-mini" href="container.php">
                <img src="assets/images/logo-mini.svg" alt="logo"> </a>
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
                  </div>
                </li>
              </ul>
              <form class="ml-auto search-form d-none d-md-block" action="#">
                <div class="form-group">
                  <input type="search" class="form-control" placeholder="Search Here">
                </div>
              </form>
              <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                  <a class="nav-link count-indicator" id="messageDropdown" href="#" data-toggle="dropdown"
                    aria-expanded="false">
                    <i class="mdi mdi-bell-outline"></i>
                    <span class="count">0</span>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                    aria-labelledby="messageDropdown">
                    <a class="dropdown-item py-3">
                      <p class="mb-0 font-weight-medium float-left">You have 0 unread mails </p>
                      <span class="badge badge-pill badge-primary float-right">View all</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item preview-item">
                      <div class="preview-thumbnail">
                        <img src="assets/images/faces/face10.jpg" alt="image" class="img-sm profile-pic">
                      </div>
                      <div class="preview-item-content flex-grow py-2">
                        <p class="preview-subject ellipsis font-weight-medium text-dark">Marian Garner </p>
                        <p class="font-weight-light small-text"> The meeting is cancelled </p>
                      </div>
                    </a>
                    <a class="dropdown-item preview-item">
                      <div class="preview-thumbnail">
                        <img src="assets/images/faces/face12.jpg" alt="image" class="img-sm profile-pic">
                      </div>
                      <div class="preview-item-content flex-grow py-2">
                        <p class="preview-subject ellipsis font-weight-medium text-dark">David Grey </p>
                        <p class="font-weight-light small-text"> The meeting is cancelled </p>
                      </div>
                    </a>
                    <a class="dropdown-item preview-item">
                      <div class="preview-thumbnail">
                        <img src="assets/images/faces/face1.jpg" alt="image" class="img-sm profile-pic">
                      </div>
                      <div class="preview-item-content flex-grow py-2">
                        <p class="preview-subject ellipsis font-weight-medium text-dark">Travis Jenkins </p>
                        <p class="font-weight-light small-text"> The meeting is cancelled </p>
                      </div>
                    </a>
                  </div>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-toggle="dropdown">
                    <i class="mdi mdi-email-outline"></i>
                    <span class="count bg-success">0</span>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0"
                    aria-labelledby="notificationDropdown">
                    <a class="dropdown-item py-3 border-bottom">
                      <p class="mb-0 font-weight-medium float-left">You have 0 new notifications </p>
                      <span class="badge badge-pill badge-primary float-right">View all</span>
                    </a>
                    <a class="dropdown-item preview-item py-3">
                      <div class="preview-thumbnail">
                        <i class="mdi mdi-alert m-auto text-primary"></i>
                      </div>
                      <div class="preview-item-content">
                        <h6 class="preview-subject font-weight-normal text-dark mb-1">Application Error</h6>
                        <p class="font-weight-light small-text mb-0"> Just now </p>
                      </div>
                    </a>
                    <a class="dropdown-item preview-item py-3">
                      <div class="preview-thumbnail">
                        <i class="mdi mdi-settings m-auto text-primary"></i>
                      </div>
                      <div class="preview-item-content">
                        <h6 class="preview-subject font-weight-normal text-dark mb-1">Settings</h6>
                        <p class="font-weight-light small-text mb-0"> Private message </p>
                      </div>
                    </a>
                    <a class="dropdown-item preview-item py-3">
                      <div class="preview-thumbnail">
                        <i class="mdi mdi-airballoon m-auto text-primary"></i>
                      </div>
                      <div class="preview-item-content">
                        <h6 class="preview-subject font-weight-normal text-dark mb-1">New user registration</h6>
                        <p class="font-weight-light small-text mb-0"> 2 days ago </p>
                      </div>
                    </a>
                  </div>
                </li>
                <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
                  <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <img class="img-xs rounded-circle" src="images\Default_Profile_Image.jpg" alt="Profile image"></a>
                  <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                    <div class="dropdown-header text-center">
                      <img class="img-md rounded-circle" src="images\Default_Profile_Image.jpg" alt="Profile image">
                      <p class="mb-1 mt-3 font-weight-semibold">JK</p>
                      <p class="font-weight-light text-muted mb-0">jk@flip.flop</p>
                    </div>
                    <a class="dropdown-item">My Profile <span class="badge badge-pill badge-danger">0</span><i
                        class="dropdown-item-icon ti-dashboard"></i></a>
                    <a class="dropdown-item">Messages<i class="dropdown-item-icon ti-comment-alt"></i></a>
                    <a class="dropdown-item">Activity<i class="dropdown-item-icon ti-location-arrow"></i></a>
                    <a class="dropdown-item">FAQ<i class="dropdown-item-icon ti-help-alt"></i></a>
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
          <div class="container-fluid page-body-wrapper p-0 pt-5">
            <nav class="sidebar sidebar-offcanvas" id="sidebar">
              <ul class="nav">
                <li class="nav-item nav-profile">
                  <a href="#" class="nav-link">
                    <div class="profile-image">
                      <img class="img-xs rounded-circle" src=<?php echo $image; ?> alt="profile image">
                      <div class="dot-indicator bg-success"></div>
                    </div>
                    <div class="text-wrapper">
                      <p class="profile-name"><?php echo $_SESSION['client']; ?></p>
                      <p class="designation">User Id :<?php echo $_SESSION['user_id']; ?></p>

                    </div>
                  </a>
                </li>
                <li class="nav-item nav-category">Main Menu</li>
                <li class="nav-item">
                  <a class="nav-link" href="container.php">
                    <i class="menu-icon typcn typcn-document-text"></i>
                    <span class="menu-title">Dashboard</span>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="collapse" href="#ui-typetest" aria-expanded="false" aria-controls="ui-test">
                    <i class="menu-icon typcn typcn-coffee"></i>
                    <span class="menu-title">Test Type Management</span>
                    <i class="menu-arrow"></i>
                  </a>
                  <div class="collapse" id="ui-typetest">
                    <ul class="nav flex-column sub-menu">
                      <li class="nav-item">
                        <a class="nav-link" href="test_type.php">Add Test Category</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="test_catedit.php">Edit Test Category</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="test_catview.php">View Test Category</a>
                      </li>
                    </ul>
                  </div>
                </li>

                <li class="nav-item">
                  <a class="nav-link" data-toggle="collapse" href="#ui-createtest" aria-expanded="false"
                    aria-controls="ui-test">
                    <i class="menu-icon typcn typcn-coffee"></i>
                    <span class="menu-title">Test Setup</span>
                    <i class="menu-arrow"></i>
                  </a>
                  <div class="collapse" id="ui-createtest">
                    <ul class="nav flex-column sub-menu">
                      <li class="nav-item">
                        <a class="nav-link" href="adminsetexam.php">Create Test</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="map_ques_test.php">Map Question</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="map_student_test.php">Map Students</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="testview.php">View Test</a>
                      </li>
                    </ul>
                  </div>
                </li>

                <li class="nav-item">
                  <a class="nav-link" data-toggle="collapse" href="#ui-test" aria-expanded="false" aria-controls="ui-test">
                    <i class="menu-icon typcn typcn-coffee"></i>
                    <span class="menu-title">Test Details</span>
                    <i class="menu-arrow"></i>
                  </a>
                  <div class="collapse" id="ui-test">
                    <ul class="nav flex-column sub-menu">
                      <li class="nav-item">
                        <a class="nav-link" href="select-question.php">List of Question</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="viewTest.php">Vew Test</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="viewMapStudents.php">Test Report</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#">View Result</a>
                      </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="collapse" href="#ui-cate" aria-expanded="false" aria-controls="ui-cate">
                    <i class="menu-icon typcn typcn-coffee"></i>
                    <span class="menu-title">Category</span>
                    <i class="menu-arrow"></i>
                  </a>
                  <div class="collapse" id="ui-cate">
                    <ul class="nav flex-column sub-menu">
                      <li class="nav-item">
                        <a class="nav-link" href="catinsert.php">Insert</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#">Update</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#">View</a>
                      </li>
                    </ul>
                  </div>
                </li>

                <li class="nav-item">
                  <a class="nav-link" data-toggle="collapse" href="#ui-Quiz" aria-expanded="false" aria-controls="ui-Quiz">
                    <i class="menu-icon typcn typcn-coffee"></i>
                    <span class="menu-title">Quiz</span>
                    <i class="menu-arrow"></i>
                  </a>
                  <div class="collapse" id="ui-Quiz">
                    <ul class="nav flex-column sub-menu">
                      <li class="nav-item">
                        <a class="nav-link" href="quizinsert.php">Insert</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="quizedit.php">Update</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="quizview.php">View</a>
                      </li>
                    </ul>
                  </div>
                </li>
                <!--
            <li class="nav-item">
              <a class="nav-link" data-toggle="collapse" href="#ui-Coding" aria-expanded="false" aria-controls="ui-Coding">
                <i class="menu-icon typcn typcn-coffee"></i>
                <span class="menu-title">Coding</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Coding">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="codeinsert.php">Insert</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="codeedit.php">Update</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="codeview.php">View</a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="collapse" href="#ui-Project" aria-expanded="false" aria-controls="ui-Project">
                <i class="menu-icon typcn typcn-coffee"></i>
                <span class="menu-title">Project</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Project">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="#">Insert</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">Update</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">View</a>
                  </li>
                </ul>
              </div>
            </li>-->
                <li class="nav-item">
                  <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                    <i class="menu-icon typcn typcn-document-add"></i>
                    <span class="menu-title">User Management</span>
                    <i class="menu-arrow"></i>
                  </a>
                  <div class="collapse" id="auth">
                    <ul class="nav flex-column sub-menu">
                      <li class="nav-item">
                        <a class="nav-link" href="stu_details.php" style="text-decoration:none;"> Student Management </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="teachers_approval.php" style="text-decoration:none;"> Teacher Approval </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="tec_details.php" style="text-decoration:none;"> Teacher Management </a>
                      </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <p class="nav-link" data-toggle="collapse" href="#auth0" aria-expanded="false" aria-controls="auth0">
                    <i class="menu-icon typcn typcn-document-add"></i>
                    <span class="menu-title">Today is : <?php echo date("d/m/Y");
                    $_SESSION['date'] = date("d/m/Y") ?></span>
                    <i class="menu-arrow"></i>
                  </p>
                </li>
                <li class="nav-item">
                  <p class="nav-link" data-toggle="collapse" href="#auth1" aria-expanded="false" aria-controls="auth1">
                    <i class="menu-icon typcn typcn-document-add"></i>
                    <span class="menu-title" id="ct5"></span>
                    <i class="menu-arrow"></i>
                  </p>

                  <script type="text/javascript">
                    function display_ct5() {
                      var x = new Date()
                      var ampm = x.getHours() >= 12 ? ' PM' : ' AM';

                      var x1 = x.getMonth() + 1 + "/" + x.getDate() + "/" + x.getFullYear();
                      x1 = x.getHours() + ":" + x.getMinutes() + ":" + x.getSeconds() + ":" + ampm;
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
      <?php }
} ?>