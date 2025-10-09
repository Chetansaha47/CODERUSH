<?php
session_start();
include_once "connection.php";

if (isset($_SESSION["examid"]) && !empty($_SESSION["examid"]) && isset($_SESSION['user_type']) && $_SESSION['user_type'] == "student") {
  header("location: question_each.php?Qno=" . base64_encode(0));
}

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
	header("Location:".$_SESSION['base_url']."student/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  header("location:" . $_SESSION['base_url'] . "teacher/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "teacher/editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Registration</title>
  <link rel="shortcut icon" href="<?= $_SESSION['base_url']; ?>assets/images/favicon.ico" />

  <!-- Bootstrap 3.3.0 CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css">

  <!-- Optional icons -->
  <link rel="stylesheet"
    href="<?= $_SESSION['base_url']; ?>assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">

  <style>
    body {
      background: #f5f7fa;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }

    .header-banner {
      text-align: center;
      background: #fff;
      border-bottom: 3px solid #337ab7;
      padding: 20px 0;
      margin-bottom: 30px;
    }

    .header-banner img {
      height: 90px;
      margin: 0 20px;
    }

    .header-title {
      font-weight: 600;
      font-size: 18px;
      margin-top: 10px;
    }

    .header-sub {
      font-style: italic;
      color: #555;
      margin-top: 5px;
    }

    .panel-custom {
      background: #fff;
      border-radius: 8px;
      padding: 25px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
    }

    .checkbox label {
      font-weight: normal;
      display: block;
      margin-bottom: 6px;
    }

    .btn-primary {
      border-radius: 6px;
    }

    .footer-banner {
      background: #2c3e50;
      color: #fff;
      padding: 15px 0;
      margin-top: 40px;
      text-align: center;
    }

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

  <script type="text/javascript">
    function handleData() {
      var form_data = new FormData(document.querySelector("form"));
      if (!form_data.has("category[]")) {
        valid = confirm('You have not selected any single subject choice');
        document.getElementById("chk_option_error").style.visibility = "visible";
        return false;
      } else {
        document.getElementById("chk_option_error").style.visibility = "hidden";
        return true;
      }
    }
    function validateForm() {
      var pass = document.forms["form1"]["Password"].value;
      var repass = document.forms["form1"]["RePassword"].value;
      if ((pass === "") || (repass === "")) {
        alert("Re-Password must be filled out...");
        return false;
      } else if (pass !== repass) {
        alert("Password and Re-Password must be same...");
        return false;
      } else {
        return true;
      }
    }

    function registerStudent() {
      if (handleData() && validateForm()) {
        $.ajax({
          url: 'stu_sign.php',
          type: 'POST',
          data: new FormData(document.querySelector("form")),
          contentType: false,
          processData: false,
          success: function (response) {

            if (response == 1) {
              alert('Registration Completed Successfully! WELCOME to CODERUSH-<?= date('Y'); ?>');
              window.location.href = '<?= $_SESSION['base_url']; ?>student/container.php';
            } else if(response == -2){ 
              alert('Please fill all the mandatory fields to continue!');
            } else if(response == -3){ 
              alert('Password must be at least 5 characters long!');
            } else if(response == -1){ 
              alert('Email ID or Class Roll or University Roll already registered! Please use another one.');
            } else if(response.startsWith("Error")) {
              alert('Server has got an issue while validating your data. Try again!');
            } else {
              // Show the error message returned from the server
              alert(response);
            }
          },
          error: function (xhr, status, error) {
            // Handle error response
            console.error('Registration failed:', error);
            // Optionally, show an error message to the user
          }
        });
      } else {
        alert('Please fill the mandatory fields to continue.');
        return false;
      }
    }
  </script>
</head>

<body>
  <!-- Header with both images -->
  <div class="header-banner">
    <img src="<?= $_SESSION['base_url']; ?>assets/images/ca-main.png" alt="FIEM Left">
    <span class="header-title">
      FUTURE INSTITUTE OF ENGINEERING AND MANAGEMENT (CA DEPARTMENT)
    </span>
    <img src="<?= $_SESSION['base_url']; ?>Static Images/Screenshot 2024-01-17 194204.png" alt="FIEM Right">
    <div class="header-sub">Hope to have some awesome sharing of knowledge!</div>
  </div>

  <div class="container">
    <div class="row">
      <div class="col-sm-6 col-sm-offset-3">
        <div class="panel-custom">
          <h3 class="text-center">Student Registration Form</h3>
          <hr>
          <form method="post" name="form1" onsubmit="return false">
            <div class="form-group">
              <input type="text" class="form-control" name="studentname" placeholder="Full Name" required>
            </div>
            <div class="form-group">
              <select class="form-control" name="dept" id="dept" required>
                <option disabled selected>Select Department</option>
                <option value="CA-(BCA)">BCA</option>
                <option value="CA-(MCA)">MCA</option>
                <option value="BTech-CSE">CSE</option>
                <option value="BTech-CSDS">CSDS</option>
                <option value="BTech-ECE">ECE</option>
                <option value="BTech-IT">IT</option>
                <option value="Others">Others</option>
              </select>
              <input type="text" class="form-control" id="depto" name="depto" placeholder="Enter your department"
                style="display:none; margin-top:10px;">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" placeholder="Admission Year" name="year" required>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" placeholder="Class Roll" name="classroll" required>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" placeholder="University Roll" name="uniroll">
            </div>
            <div class="form-group">
              <input type="email" class="form-control" placeholder="Email ID (will be your user id)" name="Emailid"
                required>
            </div>
            <div class="form-group">
              <input type="password" class="form-control" placeholder="Password (min 5 chars)" id="Password"
                name="Password" required>
            </div>
            <div class="form-group">
              <input type="password" class="form-control" placeholder="Confirm Password" name="RePassword" required>
            </div>

            <div class="form-group">
              <label><strong>Preferred Area:</strong></label>
              <?php
              include_once "connection.php";
              $sql = "SELECT * FROM tab_category where v_type='v' AND C_ID != 0;";
              $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
              if ($data > 0) {
                foreach ($data as $row) {
                  echo '<div class="checkbox">
                            <label><input type="checkbox" name="category[]" value="' . $row['C_NAME'] . '"> ' . $row['C_NAME'] . '</label>
                          </div>';
                }
              }
              ?>
              <small id="chk_option_error" style="color:red; visibility:hidden;">Please select at least one
                option</small>
            </div>

            <button name="submit" class="btn btn-primary btn-block" onclick="registerStudent()">Register</button>

            <div class="text-center" style="margin-top:15px;">
              Already have an account? <a href="<?= $_SESSION['base_url']; ?>student/index.php">Login</a>
            </div>
          </form>

          <?php
          if (isset($_SESSION['message_pass'])) {
            echo "<br>" . $_SESSION['message_pass'];
            unset($_SESSION['message_pass']);
          }
          if (isset($_SESSION['message_unique'])) {
            echo "<br>" . $_SESSION['message_unique'];
            unset($_SESSION['message_unique']);
          }
          if (isset($_SESSION['success'])) {
            echo "<br>" . $_SESSION['success'];
            unset($_SESSION['success']);
          }
          ?>

          <div id="protection-alert">Right click is prohibited.</div>
        </div>
      </div>
    </div>
  </div>

  <div class="footer-banner">
    © 2024 FUTURE INSTITUTE OF ENGINEERING AND MANAGEMENT (CA DEPARTMENT)
  </div>

  <script>
    window.addEventListener('pageshow', function(event) {
      if (event.persisted) {
        // Page loaded from bfcache, force a server-side check
        window.location.reload(); 
      }
    });

    let deptSelect = document.querySelector('select#dept');
    let deptInput = document.querySelector('input#dept');

    deptSelect.addEventListener('change', function () {
      if (this.value === 'Others') {
        // Hide select and show text field
        deptSelect.style.display = 'none';
        deptInput.style.display = 'block';
        deptInput.required = true;
        deptInput.focus();
      } else {
        // If user reselects from text back to select (optional reset)
        deptInput.style.display = 'none';
        deptSelect.style.display = 'block';
        deptInput.required = false;
      }
    });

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
  </script>

  <!-- Bootstrap JS -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
</body>

</html>

<?php } ?>