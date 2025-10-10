<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include("db.php");
  $examid = -1;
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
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
        /* background-color: transparent !important;
    color: red !important; */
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

      /* table, td, th,tr {
  border: 1px solid;
}
#tab_record{
  width:100%;
  
}
#tab_exam_record{
  width:100%;
  
}*/
      td {
        text-align: center !important;
        vertical-align: middle;
      }

      th {
        text-align: center !important;
        background-color: #3b3d3c;
        color: white;
        vertical-align: middle;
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
              <h3 class="pull-left login-person-head" style="color:white;">Welcome <?php echo $_SESSION['admin_name']; ?></h3>
            </li>
          </ul>
        </div>

        <!-- Sidebar Menu Items - These collapse to the responsive navigation menu on small screens -->
        <div class="collapse navbar-collapse navbar-ex1-collapse" style="background-color:#1c4e80; border:1px solid #1c4e80;">
          <ul class="nav navbar-nav side-nav">
            <a href="list_qs.php"><img class="logostyle" src="img/logo.png" alt="LOGO""></a>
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
            <br>
            <h2> TEST RECORD</h2>
            <!-- <form action="ins-setexam.php" method="post" enctype="multipart/form-data"> -->
            <form action="" method="post" enctype="multipart/form-data">
              <!--<p style="font-size:20px; color:blue;">Exam Record</p>-->
              <p>
              <table id="tab_record" class="table">
                <thead class="thead-dark">
                  <tr>
                    <th scope="col">Exam Name</th>
                    <th scope="col">Category</th>
                    <th scope="col">No. of Questions</th>
                    <th scope="col">No. of Students</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Status</th>
                    <th scope="col">View List</th>
                  </tr>
                </thead>

                <?php
                $sel = "SELECT * FROM exam_link";
                $rs = $con->query($sel);
                while ($row = $rs->fetch_assoc()) {
                ?>
                  <tbody>
                    <tr>
                      <td><?php echo $row['examname']; ?></td>
                      <td><?php echo $row['category']; ?></td>
                      <td><?php echo $row['noquestions']; ?></td>
                      <td><?php echo $row['nostudents']; ?></td>
                      <td><?php echo $row['duration']; ?></td>

                      <form method="post" action="">
                        <?php
                        if ($row['st'] == 0) {
                        ?>
                          <td><a href="examstat.php?qid=<?php echo $row['examname']; ?>&status=0" class="btn btn-danger" name="deactive">Deactive</a></td>
                          <!-- <td><input type="submit" name="deactive" value="Deactive" class="btn btn-danger"></td>     -->
                        <?php
                        } else {
                        ?>
                          <td><a href="examstat.php?qid=<?php echo $row['examname']; ?>&status=1" class="btn btn-success" name="active">Active</a></td>
                          <!-- <td><input type="submit" name="active" value="Active" class="btn btn-success"></td>    -->
                        <?php
                        }
                        ?>
                        <td><a href="examinfo.php?eid=<?php echo $row['examname']; ?>"><img src="img\view-list_10650271.png" style="width: 40px;"></a></td>
                    </tr>
                  </tbody>
                <?php } ?>
            </form>
            </table>


            <?php
            if (!isset($_GET['eid'])) {
              echo '<BODY onLoad="hideTable()">';
            } else if (isset($_GET['eid'])) {
              $examid = $_GET['eid'];
              echo '<BODY onLoad="showTable()">';

            ?>
              <h2 id="tab_exam_caption"> SELECTED STUDENTS</h2>
              <table id="tab_exam_record" class="table">
                <thead class="thead-dark">
                  <tr>
                    <th scope="col">Exam ID</th>
                    <th scope="col">Class Roll</th>
                    <th scope="col">University Roll</th>
                    <th scope="col">Name</th>
                    <th scope="col">Department</th>
                    <th scope="col">Admission Year</th>
                    <th scope="col">Mail Id</th>
                    <th scope="col">Phone No.</th>
                  </tr>
                </thead>
                <?php
                $sel = "SELECT test.testid,user_details.studentname,user_details.dept, user_details.admission_year, user_details.classroll, 
			  user_details.uniroll,user_details.phoneno,test.stdid FROM test INNER JOIN user_details ON user_details.studentmail=test.stdid and test.testid='$examid';";

                $rs = $con->query($sel);
                while ($row = $rs->fetch_assoc()) {
                ?>
                  <tbody>
                    <tr>
                      <td><?php echo $row['testid']; ?></td>
                      <td><?php echo $row['classroll']; ?></td>
                      <td><?php echo $row['uniroll']; ?></td>
                      <td><?php echo $row['studentname']; ?></td>
                      <td><?php echo $row['dept']; ?></td>
                      <td><?php echo $row['admission_year']; ?></td>
                      <td><?php echo $row['stdid']; ?></td>
                      <td><?php echo $row['phoneno']; ?></td>
                    </tr>
                  </tbody>
                <?php } ?>
              </table>
              <button type="button" class="btn btn-primary" id="btn_close" onClick='javascript:hideTable();'>Close</button>
              <!--<input type='button' id="btn_close" onClick='javascript:hideTable();' value='close'>-->
            <?php
              //unset($_GET['eid']);
            }
            ?>
          </div>
        </div>
      </div>

    </div><!-- /#wrapper -->
    <script>
      //window.history.pushState({}, '', '/');
      function showTable() {
        document.getElementById('tab_exam_record').style.visibility = "visible";
        document.getElementById('btn_close').style.visibility = "visible";
        document.getElementById('tab_exam_caption').style.visibility = "visible";
      }

      function hideTable() {
        document.getElementById('tab_exam_record').style.visibility = "hidden";
        document.getElementById('btn_close').style.visibility = "hidden";
        document.getElementById('tab_exam_caption').style.visibility = "hidden";
      }
    </script>


  </body>

  </html>
<?php } ?>