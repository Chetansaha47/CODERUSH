<?php
session_start();
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
    include "dashboard.php";
} else if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) { 
  header("location:".$_SESSION['base_url']."editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
    //echo 'My session..';
    header("location:".$_SESSION['base_url']."student/container.php");
    exit();
    //echo $_SESSION['user_id'];
} else {
    header("location:".$_SESSION['base_url']."student/index.php");
    exit();
}
include "connection.php";
$email_id = $_SESSION['email'];
//echo $student_id;
$sel = "SELECT * FROM tab_userprof WHERE email='$email_id' and v_lock='v';";
$data = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
if ($data > 0) {
    foreach ($data as $row) {
        ?>
        <div class="main-panel">
            <div class="content-wrapper">
                <!-- Page Title Header Starts-->
                <div class="row">
                    <div class="col-md-12 d-flex align-items-stretch grid-margin">
                        <div class="row flex-grow">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h2 class="card-title">User Details</h2>
                                        <div class="form-group">
                                            <label>Mail id</label>
                                            <input type="text" class="form-control" id="username"
                                                value="<?php echo $row['email']; ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="class_roll">Class Roll</label>
                                            <input type="text" class="form-control" id="class_roll"
                                                value="<?php echo $row['classroll']; ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="university_roll">University Roll</label>
                                            <input type="text" class="form-control" id="university_roll"
                                                value="<?php echo $row['uniroll']; ?>" readonly>
                                        </div>

                                        <div class="form-group">

                                            <label for="dept">Department</label>
                                            <input type="text" class="form-control" id="dept"
                                                value="<?php echo $row['dept']; ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="admission_year">Admission Year</label>
                                            <input type="text" class="form-control" id="admission_year"
                                                value="<?php echo $row['admission_year']; ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-stretch grid-margin">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Change Password</h4>
                                        <form class="forms-sample" action="editprofileaction_dash.php" method="post">
                                            <div class="form-group">
                                                <div class="table-responsive">
                                                    <div class="form-group">
                                                        <label for="new_password">New Password</label>
                                                        <input type="text" value="<?php echo $row['pass']; ?>"
                                                            class="form-control" name="new_password"
                                                            placeholder="Enter New Phone Number" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="confirm_password">Confirm Password</label>
                                                        <input type="text" maxlength="10" size="10" class="form-control"
                                                            name="confirm_password" placeholder="Enter New Phone Number"
                                                            required>
                                                        <?php
                                                        if (isset($_SESSION['pass'])) {
                                                            echo $_SESSION['pass'];
                                                            unset($_SESSION['pass']);
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                                <input type="submit" class="btn" name="updatepass" value="Update Password"
                                                    style="background-color: #356449; color: white; font-weight: bold;">
                                        </form><br>
                                        <div class="form-group"><br><br>
                                            <h4 class="card-title">Change Contact Number</h4>
                                            <form class="forms-sample" action="editprofileaction.php" method="post">
                                                <div class="form-group">
                                                    <div class="table-responsive">
                                                        <div class="form-group">
                                                            <label for="new_contact">Alternative Contact Number</label>
                                                            <input type="text" name="contact" class="form-control"
                                                                value="<?php echo $row['alt_phone']; ?>"
                                                                placeholder="Enter Alternative Phone Number">
                                                            <?php
                                                            if (isset($_SESSION['msg'])) {
                                                                echo $_SESSION['msg'];
                                                                unset($_SESSION['msg']);
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <input type="submit" name="alt_contact" class="btn btn-success"
                                                        value="Update Contact Number"
                                                        style="background-color: #356449; color: white; font-weight: bold;">
                                                </div>
                                            </form><br>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 d-flex align-items-stretch grid-margin">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Change Profile Picture</h4><br>
                                <?php
                                $image = "images\Default_Profile_Image.jpg";
                                if ($row['photo'] != null) {
                                    $image = "profile-images\\" . $row['photo'];
                                }
                                ?>
                                <div class="form-group">
                                    <label for="formFile" class="form-label">Upload Your Profile Picture</label>
                                </div>
                                <div class="form-group">
                                    <img src="<?php echo $image; ?>" class="img-thumbnail float-right" alt="Profile Picture"
                                        style="width:200px; height: 200px;">
                                </div>
                                <form action="editprofileaction_dash.php" method="post" enctype="multipart/form-data">

                                    <div class="form-group">
                                        <input class="form-control" type="file" id="formFile" name="studentphoto">
                                        <?php
                                        if (isset($_SESSION['status'])) {
                                            echo $_SESSION['status'];
                                            unset($_SESSION['status']);
                                        }
                                        ?>
                                    </div>
                                    <div class="form-group">
                                        <input type="submit" name="upload_file" class="btn btn-success" id="picture"
                                            value="Upload Picture"
                                            style="background-color: #356449; color: white; font-weight: bold;">
                                    </div>
                                </form><br>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-stretch grid-margin">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Area of Interest</h4><br>
                                <form action="editprofileaction_dash.php" method="post">
                                    <?php
                                    $checked_arr = array();
                                    $checked_value = array();
                                    $qry1 = "SELECT * FROM category_student WHERE sid='$email_id'";
                                    //echo $qry1;
                                    $rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
                                    if ($rs > 0) {
                                        foreach ($rs as $row) {
                                            $checked_arr[] = $row['cname'];
                                        }
                                    }

                                    $sel = "SELECT * FROM tab_category where v_type='v'";
                                    $rs = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
                                    if ($rs > 0) {
                                        foreach ($rs as $row) {
                                            $checked = "";
                                            if (in_array($row['C_NAME'], $checked_arr)) {
                                                $checked = "checked";
                                            }
                                            ?>
                                            <div>
                                                <input type="checkbox" name="category[]" value="<?php echo $row['C_NAME']; ?>" <?php echo $checked ?>>
                                                <label for="flexSwitchCheckDefault"><?php echo $row['C_NAME']; ?></label>
                                            </div>
                                            <?php
                                        }
                                    }
                                    ?>
                                    <input type="submit" name="sub_area" class="btn btn-success" value="Choose Interested Area"
                                        style="background-color: #356449; color: white; font-weight: bold;">
                                </form>
                            </div>

                        <?php }
} ?>
                </div>
            </div>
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
</script><?php include("footer.php") ?>