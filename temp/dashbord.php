<?php
session_start();
include_once "connection.php";

      $sql="SELECT count(*)+1 as 'Q_ID' FROM `tab_ques`";
      $data=$conn->prepare($sql);
      $exe=$data->execute();
      $_SESSION['Q_id']=$exe;
?>
<!-- Under Constraction -->
<!-- Under Constraction -->
<!DOCTYPE html>
<html>
<head>

  <title>
    User Panel
  </title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="assets/js/shared/jquery.cookie.js"></script>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <h2 align="centre">Computer Application Department FIEM</h2>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="dashbord.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Contact Us</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Accounts
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="index.php">New Registration</a>
          <a class="dropdown-item" href="login.php">Login Through Other Accounts</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="#"><--!--></a>
        </div>
        <hr>
      </li>
      <li class="nav-item">
        <div class="dropdown">
          <a href="#" class="dropdown-toggle profile-image" data-toggle="dropdown">
          <img src="http://placehold.it/30x30" class="img-circle special-img"><b class="caret"></b></a>
          <ul class="dropdown-menu">
              <li><a href="#"><i class="fa fa-cog"></i> Account</a></li>
              <li class="divider"></li>
              <li><a href="logout.php"><i class="fa fa-sign-out"></i> Sign-out</a></li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <hr style="color: revert;">
      </li>
    </ul>
    <form class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
  </div>
</nav>
<main>

<table class="table table-striped table-dark">
  <thead>
    <th scope="col">
      {Today is :<?php echo date("d/m/Y");?> }
    </th>
    <th scope="col">
      {Your Name : <?php echo $_SESSION['client'] ?? $_SESSION['name']; ?>}
    </th>
    <th scope="col">
      {Your ID : <?php echo $_SESSION['user_id'] ?>}
    </th>
  </thead>
</table>
echo "<script>window.location.href='container.php'</script>";

<form method="post" enctype="multipart/form-data" action="#">
  
  <div class="form-group">
    <label for="exampleFormControlTextarea1">Enter Your Question</label>
    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" required></textarea>
  </div>
  <div class="form-group">
    <label for="exampleFormControlTextarea1">Enter Your Question's Answer</label>
    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
  </div>
  <div class="form-group">
    <label for="formFileDisabled" class="form-label">Enter Supportive Image for Your Question</label>
    <input class="form-control" type="file" id="formFileDisabled"/>
  </div>
  <input type="submit" name="submit" value="Submit" id="sub">
  <input type="reset" name="reset" value="Reset" id="reset">
</form>


<nav class="navbar-light" style="background-color: #e3f2fd;">
  <h3 align="centre"><em>Questions Till Now (Q<\>A)</em></h3>
</nav>

<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">Index Number</th>
      <th scope="col">Question ID</th>
      <th scope="col">Question</th>
      <th scope="col">Question Related Document</th>
      <th scope="col">Question Maker ID</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Mark</td>
      <td>Otto</td>
      <td><a href="#">View</a></td>
      <td>Test2</td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Jacob</td>
      <td>Thornton</td>
      <td><a href="#">View</a></td>
      <td>Test2</td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Larry</td>
      <td>the Bird</td>
      <td><a href="#">View</a></td>
      <td>Test2</td>
    </tr>
  </tbody>
  <tfoot>
    <tr>
      <th scope="row" colspan="8">
        <div class="input-group">
          <select class="custom-select" id="inputGroupSelect04">
            <option id="opt_m" selected>Atmost By</option>
            <option id="opt" value="1">10</option>
            <option id="opt" value="2">20</option>
            <option id="opt" value="3">25</option> 
          </select>
          <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button" onclick="#">Apply</button>
          </div>
        </div>
      </th>
    </tr>
  </tfoot>
</table>
</main>
<style type="text/css">
body{
  background-color: #e3f2fd;;
}
h3,h2 {
  text-shadow:
    1px 1px 1px red,
    2px 2px 1px red;
  text-align:center;
}th,td{
  text-align: center;
}#opt_m{
  color: darkred;
}#opt{
  color: green;
}#reset:hover{
  color: white;
  background-color: red;
}#reset{
  color: red;
  border: 40px;
}#sub:hover{
  color: white;
  background-color: green;
}#sub{
  color: green;
  border: 40px;
}
</style>
</body>
</html>