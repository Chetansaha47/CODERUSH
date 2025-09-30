<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}

if (isset($_SESSION["examid"]) && !empty($_SESSION["examid"])) {
    header("location: question_each.php?Qno=" . base64_encode(0));
}

include("connection.php");
include("dashboard.php");

// --- Securely Fetch User Profile ---
// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM tab_userprof WHERE email = :email AND v_lock = 'v'");
$stmt->execute([':email' => $_SESSION['email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// If no user is found, handle it gracefully
if (!$user) {
    // You can redirect or show an error message
    die("Error: User profile not found or account is not verified.");
}
?>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-7 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">User Details</h2>
                        <div class="form-group">
                            <label>Mail id</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['email']); ?>"
                                readonly>
                        </div>
                        <div class="form-group">
                            <label>Class Roll</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['classroll']); ?>"
                                readonly>
                        </div>
                        <div class="form-group">
                            <label>University Roll</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['uniroll']); ?>"
                                readonly>
                        </div>
                        <div class="form-group">
                            <label>Department</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['dept']); ?>"
                                readonly>
                        </div>
                        <div class="form-group">
                            <label>Admission Year</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($user['admission_year']); ?>" readonly>
                        </div>

                        <hr class="mt-4 mb-4">

                        <h4 class="card-title">Area of Interest</h4>
                        <form action="profileaction_dash.php" method="post">
                            <?php
                            // Fetch student's current interests
                            $stmt_interests = $conn->prepare("SELECT cname FROM category_student WHERE sid = :sid");
                            $stmt_interests->execute([':sid' => $user['email']]);
                            $user_interests = $stmt_interests->fetchAll(PDO::FETCH_COLUMN);

                            // Fetch all available categories
                            $stmt_categories = $conn->prepare("SELECT C_NAME FROM tab_category WHERE v_type = 'v'");
                            $stmt_categories->execute();
                            $all_categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);

                            if ($all_categories) {
                                foreach ($all_categories as $category) {
                                    $c_name = htmlspecialchars($category['C_NAME']);
                                    $checked = in_array($category['C_NAME'], $user_interests) ? "checked" : "";
                                    echo "<div><input type='checkbox' name='category[]' value='{$c_name}' {$checked}> <label>{$c_name}</label></div>";
                                }
                            }
                            ?>
                            <button type="submit" name="sub_area" class="btn btn-success mt-3">Update Interested
                                Areas</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 grid-margin">
                <div class="card stretch-card mb-4">
                    <div class="card-body">
                        <h4 class="card-title">Change Password</h4>
                        <form action="profileaction_dash.php" method="post">
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" class="form-control" name="new_password"
                                    placeholder="Enter New Password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password"
                                    placeholder="Confirm New Password" required>
                                <?php if (isset($_SESSION['pass'])) {
                                    echo '<div class="text-danger mt-1">' . htmlspecialchars($_SESSION['pass']) . '</div>';
                                    unset($_SESSION['pass']);
                                } ?>
                            </div>
                            <button type="submit" class="btn btn-primary" name="updatepass">Update Password</button>
                        </form>
                    </div>
                </div>

                <div class="card stretch-card mb-4">
                    <div class="card-body">
                        <h4 class="card-title">Change Contact Number</h4>
                        <form action="profileaction_dash.php" method="post">
                            <div class="form-group">
                                <label for="contact">Alternative Contact Number</label>
                                <input type="text" name="contact" class="form-control"
                                    value="<?= htmlspecialchars($user['alt_phone']); ?>"
                                    placeholder="Enter Alternative Phone Number">
                                <?php if (isset($_SESSION['msg'])) {
                                    echo '<div class="text-danger mt-1">' . htmlspecialchars($_SESSION['msg']) . '</div>';
                                    unset($_SESSION['msg']);
                                } ?>
                            </div>
                            <button type="submit" name="alt_contact" class="btn btn-primary">Update Contact</button>
                        </form>
                    </div>
                </div>

                <div class="card stretch-card">
                    <div class="card-body">
                        <h4 class="card-title">Change Profile Picture</h4>
                        <?php $image = !empty($user['photo']) ? "profile-images/" . htmlspecialchars($user['photo']) : "images/Default_Profile_Image.jpg"; ?>
                        <img src="<?= $image; ?>" class="img-thumbnail mx-auto d-block my-3" alt="Profile Picture"
                            style="width:150px; height: 150px;">
                        <form action="profileaction_dash.php" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="formFile">Upload New Picture</label>
                                <input class="form-control" type="file" id="formFile" name="studentphoto" required>
                                <?php if (isset($_SESSION['status'])) {
                                    echo '<div class="text-danger mt-1">' . htmlspecialchars($_SESSION['status']) . '</div>';
                                    unset($_SESSION['status']);
                                } ?>
                            </div>
                            <button type="submit" name="upload_file" class="btn btn-primary">Upload Picture</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include("footer.php"); ?>
</div>