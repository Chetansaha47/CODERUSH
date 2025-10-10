<?php  
    session_start();
    if(!isset($_SESSION['email'])){
       header("location:index.php");
    }
    else{
    include_once "connection.php";
    $email_id = $_SESSION['email'];
	if($_SESSION['editprofile']=="off")
    {
		header("location: question_each.php?Qno=0");
    }
   
    $sel="SELECT * FROM tab_userprof WHERE email='$email_id' and v_lock='v' and user_type='student'";
	//$res=$conn->query($sel);
	//$count = $res->rowCount();
	//if($count >0)
	//{
		
	//}
     $data = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
	 
                        if($data > 0)
                        {
                          foreach($data as $row){
                            if($row['photo']!= null)
                                {
                                    $image = "profile-images\\".$row['photo'];
                                    //echo $image;
                                }
                                else{
                                  $image = "images\Default_Profile_Image.jpg";
                                }
                               
                    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <title>User Profile </title>
       <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
                          -->
        <meta charset="utf-8">
    
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!-- plugins:css -->
        <link rel="stylesheet" href="assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="assets/vendors/iconfonts/ionicons/dist/css/ionicons.css">
        <link rel="stylesheet" href="assets/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css">
        <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
        <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.addons.css">
        <!-- endinject -->
        <!-- plugin css for this page -->
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <link rel="stylesheet" href="assets/css/shared/style.css">
        <!-- endinject -->
        <!-- Layout styles -->
        <link rel="stylesheet" href="assets/css/demo_1/style.css">
        <!-- End Layout styles -->
        <link rel="shortcut icon" href="assets/images/favicon.ico" />

        <!-- endinject -->
        <!-- Plugin js for this page-->
        <!-- End plugin js for this page-->
        <!-- inject:js -->
        
    </head>
    <body style="background-color:#BDBDBD;">
        

        <div class="page-header">
                  <h4 class="page-title">Profile Edit</h4>
                  <div class="col-md-2"></div>
        </div>
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
          <a class="navbar-brand brand-logo" href="#">
          <h5>User Profile of <?php echo $row['name'];?></h5>
          <a class="navbar-brand brand-logo-mini" href="#">
            <img src="assets/images/logo-mini.svg" alt="logo" /> </a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center">
          <ul class="navbar-nav">
            <li class="nav-item font-weight-semibold d-none d-lg-block">Help : +91 9433555690</li>
            <li class="nav-item dropdown language-dropdown">
              <a class="nav-link dropdown-toggle px-2 d-flex align-items-center" id="LanguageDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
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
          <form class="ml-auto search-form d-none d-md-block" action="#" >
            <div class="form-group">
              <input type="search" class="form-control" placeholder="Search Here">
            </div>
          </form>
          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator" id="messageDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <i class="mdi mdi-bell-outline"></i>
                <span class="count">0</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="messageDropdown">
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
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="notificationDropdown">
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
                <img class="img-xs rounded-circle" src=<?php echo $image; ?> alt="Profile image"></a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src=<?php echo $image;?> alt="Profile image">
                  <p class="mb-1 mt-3 font-weight-semibold"><?php echo $_SESSION['client'] ?? $_SESSION['name']; ?></p>
                  <p class="font-weight-light text-muted mb-0"><?php echo $_SESSION['email'] ?></p>
                </div>
                <a class="dropdown-item">My Profile <span class="badge badge-pill badge-danger">0</span><i class="dropdown-item-icon ti-dashboard"></i></a>
                <a class="dropdown-item">Messages<i class="dropdown-item-icon ti-comment-alt"></i></a>
                <a class="dropdown-item">Activity<i class="dropdown-item-icon ti-location-arrow"></i></a>
                <a class="dropdown-item">FAQ<i class="dropdown-item-icon ti-help-alt"></i></a>
                <a class="dropdown-item" href="logout.php">Sign Out<i class="dropdown-item-icon ti-power-off"></i></a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>

      <div class="content-wrapper">
            <!-- Page Title Header Starts-->

 
        <div class="row">
              <div class="col-md-12 d-flex align-items-stretch grid-margin">
                <div class="row flex-grow">
                  <div class="col-12">
                  <div class="card-group">
                    <div class="card">
                      <div class="card-body">
                        <h2 class="card-title">User Details</h2>
                        <div class="form-group">
                           <label >Mail id</label>
                           <input type="text" class="form-control" id="username" value="<?php echo $row['email']; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="class_roll">Class Roll</label>
                            <input type="text" class="form-control" id="class_roll" value="<?php echo $row['classroll']; ?>" readonly>
                            </div>
                        <div class="form-group">
                            <label for="university_roll">University Roll</label>
                            <input type="text" class="form-control" id="university_roll" value="<?php echo $row['uniroll']; ?>" readonly>
                        </div>
                       
                        <div class="form-group">

                            <label for="dept">Department</label>
                            <input type="text" class="form-control" id="dept" value="<?php echo $row['dept']; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="admission_year">Admission Year</label>
                            <input type="text" class="form-control" id="admission_year" value="<?php echo $row['admission_year']; ?>" readonly>
                        </div>
                    </div> 
                    </div>
               
           


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Change Password</h4>
                         <form class="forms-sample" action="editprofileaction.php" method="post">
                            <div class="form-group">
                                <div class="table-responsive">
                                    <div class="form-group">
                                        <label for="new_password">New Password</label>
                                        <input type="text" maxlength="10" size="10" class="form-control" name="new_password" placeholder="Enter New Phone Number" required>
                                    </div>
                                    <div class="form-group">
                                            <label for="confirm_password">Confirm Password</label>
                                            <input type="text" maxlength="10" size="10" class="form-control" name="confirm_password" placeholder="Enter New Phone Number" required>
                                                    <?php
                                                        if(isset($_SESSION['pass']))
                                                        {
                                                            echo $_SESSION['pass'];
                                                            unset($_SESSION['pass']);
                                                        }
                                                    ?>
                                        </div>
                                </div>
                                        <input type="submit" class="btn" name="updatepass" value="Update Password" style="background-color: #356449; color: white; font-weight: bold;">
                            </form><br>
                  <div class="form-group"><br><br>
                    <h4 class="card-title">Change Contact Number</h4>
                         <form class="forms-sample" action="editprofileaction.php" method="post">
                            <div class="form-group">
                                <div class="table-responsive">
                                    <div class="form-group">
                                        <label for="new_contact">Alternative Contact Number</label>
                                        <input type="text" name="contact" class="form-control"  value="<?php echo $row['alt_phone'];?>" placeholder="Enter Alternative Phone Number">
                                        <?php
                                            if(isset($_SESSION['msg']))
                                            {
                                                echo $_SESSION['msg'];
                                                unset($_SESSION['msg']);
                                            }
                                        ?>
                                    </div>
                                    </div>
                                    <input type="submit"  name="alt_contact" class="btn btn-success"  value="Update Contact Number" style="background-color: #356449; color: white; font-weight: bold;">
                      </form><br>
                  </div>
                  </div>
                </div>
              </div>
            </div>
            
       
            <div class="card">
              <div class="card-body">
              <h4 class="card-title">Change Profile Picture</h4><br>
									<div class="form-group">
                            <label for="formFile" class="form-label">Upload Your Profile Picture</label>
                    </div>
                    <div class="form-group">
                        <img src="<?php echo $image; ?>" class="img-thumbnail float-right" alt="Profile Picture" style="width:200px; height: 200px;">
                    </div>
                <form action="profileaction_dash.php" method="post" enctype="multipart/form-data">
                        
                            <div class="form-group">
                            <input class="form-control" type="file" id="formFile" name="studentphoto">
                            <?php
                                if(isset($_SESSION['user_type']))
                                {
                                    echo $_SESSION['user_type'];
                                    unset($_SESSION['user_type']);
                                }
                            ?>
                        </div>
                        <div class="form-group">
                    <input type="submit" name="upload_file" class="btn btn-success" id="picture" value="Upload Picture" style="background-color: #356449; color: white; font-weight: bold;">
                    </div>
                </form><br>
                </div>
        </div>
     
            <div class="card">
              <div class="card-body">
              <h4 class="card-title">Area of Interest</h4><br>
                <form action="editprofileaction.php" method="post">				
                 <?php
                    $checked_arr = array();
                    $checked_value = array();
                    $qry1 = "SELECT * FROM category_student WHERE sid='$email_id'";
                    //echo $qry1;
                    $rs=$conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
                    if($rs> 0)
                    {
                                    foreach($rs as $row)
                      {
                        $checked_arr[] = $row['cname'];
                      }
                    }
                    
                    $sel="SELECT * FROM tab_category where v_type='v'";
                    $rs=$conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
                    if($rs> 0)
                    {
                                    foreach($rs as $row){
                      $checked = "";
                      if (in_array($row['C_NAME'], $checked_arr))
                      {
                        $checked = "checked";
                      }
                  ?>
                          <div>
                          <input  type="checkbox"  name="category[]"  value="<?php echo $row['C_NAME']; ?>" <?php echo $checked ?>>
                        <label  for="flexSwitchCheckDefault"><?php echo $row['C_NAME']; ?></label>                            
                      </div>
                  <?php
                    }}
                  ?>
                  <br>
                  <input type="submit"  name="sub_area" class="btn btn-success"  value="Choose Interested Area" style="background-color: #356449; color: white; font-weight: bold;">
                </form>     
                </div> <input type="button" onclick="window.location='container.php'" class="btn btn-danger" value="Back to Home"/>
              </div>
                        
            <?php }
			}
		} ?>
       
      </div>
     
    </div>
  </div>
 </div>
</div>
</div>

        </div> 


        <script>
            
            // function checkPassword() {
            //     var new_password = document.getElementById("new_password").value;
            //     var confirm_password = document.getElementById("confirm_password").value;
            //     if(new_password == confirm_password)
            //     {
            //         window.location.href  = 'editprofileaction.php?pass='+new_password;
            //     }
            //     else
            //     {
            //         document.getElementById('danger').innerHTML = "Password Missmatch" 
            //     }
            // }
            // function checkPassword(){
            //     var alt_contact = document.getElementById("alt_contact").value;
            //     window.location.href  = 'editprofileaction.php?alt_contact='+alt_contact;
            // }
            // function uploadPicture(){
            //     var upload_file = document.getElementById("formFile").value;
            //     window.location.href  = 'editprofileaction.php?upload_file='+upload_file;
            // }
        </script><?php include("footer.php")?>
        
    
    </body>

    
</html>