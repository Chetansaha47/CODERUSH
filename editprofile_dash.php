<?php
session_start();
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
    include "dashboard.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
    header("location:" . $_SESSION['base_url'] . "editprofile.php");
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
                <div class="row page-title-header">
                    <div class="col-12">
                        <div class="page-header">
                            <h4 class="page-title">Profile @<?= $_SESSION['name']; ?></h4>

                        </div>
                    </div>
                </div>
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
                                                <input type="text" class="form-control" value="<?= $row['classroll']; ?>"
                                                    readonly>
                                            </div>
                                            <div class="form-group">
                                                <label>Department</label>
                                                <input type="text" class="form-control" value="<?= $row['dept']; ?>" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label>Joining Year</label>
                                                <input type="text" class="form-control" value="<?= $row['admission_year']; ?>"
                                                    readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Profile Update Form -->
                                    <form onsubmit="return false;" id="update-form" enctype="multipart/form-data"
                                        class="d-flex flex-wrap">

                                        <!-- Change Password + Contact -->
                                        <div class="card ml-auto mr-5">
                                            <div class="card-body">
                                                <h4 class="card-title">Change Password</h4>
                                                <div class="form-group">
                                                    <label for="new_password">New Password</label>
                                                    <input type="password" maxlength="10" class="form-control"
                                                        name="new_password" placeholder="Enter New Password" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="confirm_password">Confirm Password</label>
                                                    <input type="password" maxlength="10" class="form-control"
                                                        name="confirm_password" placeholder="Confirm New Password" required>
                                                </div>

                                                <br><br>
                                                <h4 class="card-title">Change Contact Number</h4>
                                                <div class="form-group">
                                                    <label for="new_contact">Alternative Contact Number</label>
                                                    <input type="text" name="contact" class="form-control"
                                                        value="<?= $row['alt_phone']; ?>"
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
                                                    <img src="<?= $image; ?>" class="img-thumbnail float-right"
                                                        alt="Profile Picture" id="preview" style="width:200px; height:200px;">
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
                <button onclick="update_profile();" class="btn btn-success">Submit</button>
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
                        url: "<?= $_SESSION['base_url']; ?>editprofileaction_dash.php",
                        type: "post",
                        data: form_data,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response == 1) {
                                alert("Profile details updated successfully!");
                                location.reload();
                            } else if (response == -1) {
                                alert("Something went wrong! Please try again later.");
                                return false;
                            } else if (response == -2) {
                                alert("Password length cannot be less than 5.");
                                return false;
                            } else if (response == -3) {
                                alert("Password Miss-match! Check the confirm password again!.");
                                return false;
                            } else if (response == -4) {
                                alert("Please give either a correct contact or skip it..");
                                return false;
                            } else if (response == -5) {
                                alert("The photo you uploaded is having some problem to get uploaded in the SERVER! Please try again later.");
                                return false;
                            } else if (response == -6) {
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
        <?php }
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
</script><?php include("footer.php") ?>