<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>|Index|</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</head>
<body>

<header>
  <!-- Navbar -->
<nav class="navbar-dark">
    <!-- Container wrapper -->
    <h2 align="centre">Computer Application Department FIEM</h2>
    <!-- Container wrapper -->
</nav>
<!-- Navbar -->
</header>

<main>
<table class="table table-dark" align="center">
  <tr>
  <td>
    <div class="container">   
    <div class="row">
      <div class="col-md-6 offset-md-3">
        <!-- Sign Up form -->
        <form method="post" enctype="multipart/form-data" action="index_action.php" class="Signup">
          <div class="blink_me"><h3>Sign-Up Now!!</h3></div>
          <div class="form-group">
              <label for="name">Full Name</label>
            <input type="text" class="form-control" placeholder="Full Name" name="name" pattern="[A-Za-z ]+[A-Za-z]" required>
          </div>
          <div class="form-group">
              <label for="email">Email</label>
            <input type="text" class="form-control" placeholder="Enter Email" name="email" pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" required>
          </div>      
          <div class="form-group">
              <label for="psw">Password</label>
            <input type="password" class="form-control" placeholder="Enter Password" name="psw" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required> 
          </div>   
          <div class="form-group">
            <label for="psw-repeat">Repeat Password</label>
            <input type="password" class="form-control" placeholder="Repeat Password" name="psw-repeat" required>
            <span id="wrong_pass_alert"></span>
          </div>
          <div class="form-group">
            <label>Profile Photo</label>
            <input type="file" id="Profile-pic" name="img" class="form-control" accept=".jpg,.png,.jpeg">
            <label for="Profile-pic" class="choose-icon"><i class="fa fa-camera" aria-hidden="true"></i></label>
          </div>
          <div class="form-group">
            <label class="term-policy"><input type="checkbox" required> By creating an account you agree to our Terms & Privacy.</label>
          </div>
          <input type="submit" class="btn btn-success">Signup
          <label><input type="checkbox" checked="checked" name="remember"> Remember me</label>
          <hr>
          <div class="form-group">
            <p class="not-yet">Already have an account? <a href="login.php">Login</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>
  </td>
  </tr>
</table>
</main>


<footer class="page-footer font-large" id="foot"> 

  <!-- Copyright -->
  <div class="footer-copyright text-center py-5">
    <table border="0" align="center">
      <tr>
        <td rowspan=2>
          <img src="Static Images\Screenshot 2024-01-17 194204.png" alt="FIEM" height="90px" weidth="90px" align="left">
        </td>
        <td>
          © 2020 Copyright: FUTURE INSTITUTE OF ENGINEERING AND MANGEMENT (CA DEPARTENT)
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
  <!-- Copyright -->

</footer>



<style type="text/css">
  body{
    background-color: 	#212529;
  }#foot{
    color:white;
    background-color: black;
  }.blink_me {
  animation: blinker 1s linear infinite;
}

@keyframes blinker {
  50% {
    opacity: 0;
  }
}

h3,h2 {
  text-shadow:
    1px 1px 1px red,
    2px 2px 1px red;
  text-align:center;
}
</style>






</body>
</html>



