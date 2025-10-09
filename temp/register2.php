<!DOCTYPE html>
<?php
	session_start();
	//include("db.php");
?>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Student Registration Form</title>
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
    
  </head>
  <body>
    <!-- Banner -->
  <div class="footer-copyright text-center py-5">
    <table border="0" align="center">
      <tr>
        <td rowspan=2>
          <img src="Static Images\Screenshot 2024-01-17 194204.png" alt="FIEM" height="90px" weidth="90px" align="left">
        </td>
        <td>
         FUTURE INSTITUTE OF ENGINEERING AND MANGEMENT (CA DEPARTENT)
        </td>
        <td rowspan=2>
          <img src="Static Images\Screenshot 2024-01-17 194204.png" height="90px" weidth="90px" alt="FIEM" align="left">
        </td>
      </tr>
      <tr>
        <td>
          <h5 align="center"><em>Hope to have some awesome sharing of knowledge!</em></h5>
        </td>
      </tr>
    </table>
  </div>
<!-- Banner end stu_sign.php-->
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth register-bg-1 theme-one">
          <div class="row w-100">
            <div class="col-lg-4 mx-auto">
              <h3 class="text-center mb-4">Student Registration Form</h3>
              <div class="auto-form-wrapper">
                <form action="stu_sign.php" method="post" enctype="multipart/form-data" onsubmit="return handleData()">
                <div class="form-group">
                    <div class="input-group">
                      <input type="text" class="form-control"  name="studentname"  placeholder="Full Name" >
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="College Id" name="collegeid" >
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <select class="form-control" name="dept" >
                      <option>Select Department</option>
                      <option>BCA</option>
                      <option>MCA</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="Admission Year" name="year" >
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="College ID" name="classroll" >
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="University Roll" name="uniroll" >
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <input type="email" class="form-control" placeholder="Emailid" name="Emailid" >
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <input type="password" class="form-control" placeholder="Password">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <input type="password" class="form-control" placeholder="Confirm Password" name="Password">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <p style="text-align:left; font-size: 14px; color:black; font-weight:bold">Preffered Area:&nbsp;&nbsp;&nbsp;</p>
                    <label class="form-check-label"><br>
                    <?php
                    include_once "connection.php";
                        $sql="SELECT * FROM tab_category where v_type='v'";
                        $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                        if($data > 0)
                        {
                          foreach($data as $row){
                    ?>
                    <br>
                    
                            <input  type="checkbox"  name="category[]" value="<?php echo $row['C_NAME']; ?>"> <?php echo $row['C_NAME']; ?>
                    <?php
                        }}
                    ?>
                    </label>
                    </div>
                  </div>
                  <br><br>
                  <script>
                    function handleData()
                      {
                          var form_data = new FormData(document.querySelector("form"));
                          if(!form_data.has("category[]"))
                          {
                            alert('You have not select any single subject choice');
                              document.getElementById("chk_option_error").style.visibility = "visible";
                          }
                          else
                          {
                              document.getElementById("chk_option_error").style.visibility = "hidden";
                          }
                          return false;
                      }
                  </script>
                 <!-- <div class="form-group row">
                            <label class="col-sm-3 col-form-label">User Type</label>
                            <div class="col-sm-9">
                              <select class="form-control">
                                <option>Admin</option>
                                <option>Moderator</option>
                                <option>Teacher</option>
                                <option>Student</option>
                              </select>
                            </div>
                          </div>
                  <div class="form-group">
                        <label>Profile Photo</label>
                        <input type="file" id="Profile-pic" name="img" class="form-control" accept=".jpg,.png,.jpeg">
                        <label for="Profile-pic" class="choose-icon"><i class="fa fa-camera" aria-hidden="true"></i></label>
                    </div>-->
                  <div class="form-group d-flex justify-content-center">
                    <div class="form-check form-check-flat mt-0">
                      <label class="form-check-label">
                        <input type="checkbox" class="form-check-input" checked> I agree to the terms </label>
                    </div>
                  </div>
                  <div class="form-group">
                    <!--<button class="btn btn-primary submit-btn btn-block" >Register</button>-->
                    <input  class="btn btn-primary submit-btn btn-block" type="submit" value="Register" name="submit">
                  </div>
                  <div class="text-block text-center my-3">
                    <span class="text-small font-weight-semibold">Already have and account ?</span>
                    <a href="index.php" class="text-black text-small">Login</a>
                  </div>
                </form>
                <?php
                    if(isset($_SESSION['message_pass']))
                    {
                      echo $_SESSION['message_pass']."<br>";
                      unset($_SESSION['message_pass']);
                    }
                    if(isset($_SESSION['message_unique']))
                    {
                      echo $_SESSION['message_unique']."<br>";
                      unset($_SESSION['message_unique']);
                    }
                    if(isset($_SESSION['success']))
                    {
                      echo $_SESSION['success']."<br>";
                      unset($_SESSION['success']);
                    }
                ?>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
        <!-- Banner -->
  <div class="footer-copyright text-center py-5">
    <table border="0" align="center">
      <tr>
       
        <td>
          © 2024 Copyright: FUTURE INSTITUTE OF ENGINEERING AND MANGEMENT (CA DEPARTENT)
        </td>
 
      </tr>
      <tr>
        
      </tr>
    </table>
  </div>
<!-- Banner end -->
    <!-- plugins:js -->
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="assets/vendors/js/vendor.bundle.addons.js"></script>
    <!-- endinject -->
    <!-- inject:js -->
    <script src="assets/js/shared/off-canvas.js"></script>
    <script src="assets/js/shared/misc.js"></script>
    <!-- endinject -->
    <script src="assets/js/shared/jquery.cookie.js" type="text/javascript"></script>
  </body>
</html>