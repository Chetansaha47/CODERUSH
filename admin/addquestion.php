<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {

?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
      body {
        font-family: 'lato' !important;
        background-color: white;
      }

      /*navbar start*/

      @media(min-width:768px) {

        body {
          margin-top: 50px;
        }
      }

      #wrapper {
        padding-left: 0;
      }

      #page-wrapper {
        width: 100%;
        padding: 0;
      }

      /* Side Navigation */

      @media(min-width:768px) {

        #wrapper {
          padding-left: 225px;
        }

        #page-wrapper {
          padding: 2px 10px;
        }

        .side-nav {
          position: fixed;
          top: -21px;
          left: 225px;
          width: 225px;
          margin-left: -225px;
          border: none;
          border-radius: 0;
          overflow-y: auto;
          background-color: #1c4e80;
          bottom: 0;
          overflow-x: hidden;
          padding-bottom: 40px;
          margin-top: 20px;
        }

        .side-nav>li>a {
          width: 225px;
          border-bottom: 1px solid #6C7278;
          margin-top: 15px;
        }
      }

      .navbar-inverse .navbar-collapse,
      .navbar-inverse .navbar-form {
        border-color: #616060 !important;
      }

      .navbar-ex1-collapse {
        background-color: #fff;
      }

      .logostyle {
        width: 60%;

        max-width: 186px;
        margin-top: 10px;
        margin-left: 55px;
      }

      .navbar-inverse .navbar-nav>li>.active {
        border-left: 3px solid white;
      }

      .nav>li>a {
        position: relative;
        display: block;
        padding: 12px 15px;
        margin-right: 15px;
      }

      .nav .open>a,
      .nav .open>a:focus,
      .nav .open>a:hover {
        background-color: transparent;
        border-color: white;
      }

      a {
        color: white !important;
        text-decoration: none;
      }

      .form-control-serch {
        height: 32px;
        padding: 0px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        border-radius: 0px 22px 22px 0px;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
        transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
      }

      .search-btn-icon {
        background-color: #fff;
        border: 1px solid #E8E8E8;
        border-right: transparent !important;
        border-top-left-radius: 30px;
        border-bottom-left-radius: 30px;
        height: 32px;
        margin-left: 200px;
      }

      .search-box {
        border-left: transparent !important;
        border-top-right-radius: 30px;
        border-bottom-right-radius: 30px;
        border: 1px solid #E8E8E8;
        height: 32px;
      }

      .fasett {
        display: inline-block;
        font: normal normal normal 14px/1 FontAwesome;
        font-size: 25px;
        text-rendering: auto;
        color: white;
        margin-top: 10px;
        margin-right: 30px;
        cursor: pointer;
      }

      a:hover {
        background-color: transparent !important;
      }

      .editpro h5 {
        margin-right: 15px;
        margin-top: 15px;
        color: white;
      }

      /*navbar end*/
      @media screen and (max-device-width: 640px) {

        .search-btn-icon {
          background-color: #fff;
          border: 1px solid #E8E8E8;
          border-right: transparent !important;
          border-top-left-radius: 30px;
          border-bottom-left-radius: 30px;
          height: 32px;
          margin-left: 115px;
        }

        .editpro h5 {
          margin-right: 12px;
          margin-top: 15px;
          color: white;
          margin-left: 158px;
        }

        .dashhead h1 {
          margin-top: 180px;
        }
      }
    </style>
  </head>

  <body class="p-3 mb-2 bg-info text-white">
    <div id="throbber" style="display:none; min-height:120px;"></div>
    <div id="noty-holder"></div>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
            <span class="sr-only">Toggle navigation</span>
            <i class="fa fa-bars" aria-hidden="true" style="color: white;"></i>
          </button>
          <div class="navbar-brand">
          </div>
        </div>

        <form action="" class="navbar-form navbar-left">
          <div class="input-group">
            <div class="input-group-btn">
              <button class="btn  search-btn-icon">
                <i class="fa fa-search" aria-hidden="true"></i>
              </button>
            </div>
            <input type="Search" placeholder="Search..." class="form-control-serch search-box" />
          </div>
        </form>

        <!-- Top Menu Items -->
        <div class="items">
          <ul class="nav navbar-right top-nav">
            <li class="editpro">
              <i class="fasett fa-cog" aria-hidden="true" class="menu-button" id="menu-button"></i>
              <h3 class="pull-left login-person-head" style="color:white;">Welcome Admin</h3>
            </li>
          </ul>
        </div>

        <!-- Sidebar Menu Items - These collapse to the responsive navigation menu on small screens -->
        <div class="collapse navbar-collapse navbar-ex1-collapse" style="background-color:#1c4e80; border:1px solid #1c4e80;">
          <ul class="nav navbar-nav side-nav">
            <a href="dashboard.php"><img class="logostyle" src="img/logo.png" alt="LOGO""></a>
                <li>
                   <a class=" active" href="addquestion.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-home" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Add Question </span></a>
            </li>
            <li>
              <a class="#" href="addc.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-cogs" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Add Category </span></a>
            </li>
            <li>
              <a class="#" href="select-question.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-user-o" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> List of Questions </span></a>
            </li>
            <li>
              <a class="#" href="aresult.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-calendar" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Results </span></a>
            </li>
            <li>
              <a class="#" href="registered.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Registered Student </span></a>
            </li>
            <li>
              <a class="#" href="adminsetexam.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Set Test </span></a>
            </li>
            <li>
              <a class="#" href="examinfo.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Control Test </span></a>
            </li>
            <li>
              <a class="#" href="logtable.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Log Table </span></a>
            </li>
            <li>
              <a class="#" href="logout.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-cogs" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Logout </span></a>
            </li>
          </ul>
        </div>
        <!-- /.navbar-collapse -->
      </nav>


      <div class="container-fluid">
        <div class="row text-center">
          <div class="col-md-12 dashhead">
            <h1> ADD QUESTION</h1>
            <form action="ins-ques.php" method="post" enctype="multipart/form-data">

              <p><label style="font-size:20px; color:blue;">Select Category</label>

                <select name="question" class="box">
                  <option>--SELECT HERE--</option>
                  <?php
                  include "db.php";
                  $sel = "SELECT * FROM category";
                  $rs = $con->query($sel);
                  while ($row = $rs->fetch_assoc()) {
                  ?>

                    <option value="<?php echo $row['cname']; ?>"><?php echo $row['cname']; ?></option>

                  <?php } ?>
                </select>
              </p>

              <p><label style="font-size:20px; color:blue;">Enter The Question</label>
                <input type="text" name="aques" placeholder="Enter the question" class="box">
              </p>
              <label style="font-size:20px; color:blue;">Image</label>
              <center><input type="file" name="aphoto" class="box"></center>
              <label style="font-size:20px; color:blue;">Option 1:</label>
              <input type="text" name="opt1" placeholder="Option 1" class="box" style="width:100px;">
              <label style="font-size:20px; color:blue;">Option 2:</label>
              <input type="text" name="opt2" placeholder="Option 2" class="box" style="width:100px;">
              <label style="font-size:20px; color:blue;">Option 3:</label>
              <input type="text" name="opt3" placeholder="Option 3" class="box" style="width:100px;">
              <label style="font-size:20px; color:blue;">Option 4:</label>
              <input type="text" name="opt4" placeholder="Option 4" class="box" style="width:100px;">
              <label style="font-size:20px; color:blue;">Answer:</label>
              <input type="text" name="Ans" placeholder="Answer" class="box" style="width:100px;">
              <br><br>
              <p> <input type="submit" name="submit" value="submit" class="button"></p>
            </form>
          </div>
        </div>
      </div>

    </div><!-- /#wrapper -->
  </body>

  </html>

<?php } ?>