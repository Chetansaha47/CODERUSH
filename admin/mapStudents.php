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
  $category = '';


  if (isset($_POST['get_record'])) {
    $examcode = $_POST['examcode'];
    $category = $_POST['category'];
  } else {
    $_POST['examcode'] = '';
    $row['examid'] = '';
  }
  //$sel = "SELECT * from exam_link";
  //$rs=$con->query($sel);
?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam-Student Map</title>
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

      /*  table, td, th,tr {
  border: 1px solid;
}
#tab_record{
  width:100%;
  
}
th{
  text-align: center;
}*/
      td {
        text-align: center !important;
        vertical-align: middle !important;
      }

      th {
        text-align: center !important;
        background-color: #3b3d3c;
        color: white;
        vertical-align: middle !important;
      }
    </style>


  </head>

  <body class="p-3 mb-2 bg-info text-white">
    <?php
    include 'header.php';
    $_SESSION['examcode'] = '';
    ?>

    <div class="container-fluid">
      <div class="row text-center">
        <div class="col-md-12 dashhead">
          <h2> STUDENT-EXAM INFORMATION</h2>
          <!-- <form action="ins-setexam.php" method="post" enctype="multipart/form-data"> -->
          <form action="" method="post" enctype="multipart/form-data" class="row g-3" style="text-align: left;" name="form1" id="form1">
            <div class="col-md-6">
              <label for="examcode" class="form-label">Exam Code</label><br>
              <select id="examcode" class="form-select form-control" name="examcode">
                <option selected>--SELECT HERE--</option>
                <?php
                $sel = "SELECT * from exam_link";
                $rs = $con->query($sel);
                while ($row = $rs->fetch_assoc()) {
                  echo "<option value=\"{$row['examid']}\"";
                  if ($_POST['examcode'] == $row['examid']) {
                    echo 'selected="selected"';
                  }
                  echo ">{$row['examid']}</option>";
                }
                ?>
              </select><br>
            </div>
            <div class="col-md-6">
              <label for="ename" class="form-label">Category</label>
              <input type="text" class="form-control" id="category" name="category" value="<?php echo $category; ?>" readonly="readonly">
            </div>
            <div class="col-md-12">
              <input type="submit" name="get_record" value="Get Record" class="btn btn-info">
            </div>
          </form>
          <?php
          if (isset($_SESSION['status'])) {
            echo $_SESSION['status'];
            unset($_SESSION['status']);
          }
          ?>

          <br><br>
          <?php
          if (isset($_POST['get_record'])) {
            $examcode = $_POST['examcode'];
            $_SESSION['examcode'] = $_POST['examcode'];
            $_SESSION['category'] = $_POST['category'];
            //$_SESSION['examcode'] = $examcode;		

            $checked_arr = array();

            $qry1 = "select * from test_link where examid='$examcode'";
            $rs = $con->query($qry1);
            if ($rs->num_rows > 0) {
              while ($row = $rs->fetch_assoc()) {
                $checked_arr[] = $row['studentid'];
              }
            }
            //print_r($checked_arr);

            if ($category == "all") {
              $qry1 = "SELECT distinct user_details.classroll,user_details.uniroll,user_details.studentname,user_details.dept,user_details.admission_year,user_details.studentmail,user_details.phoneno FROM user_details INNER JOIN category_student ON user_details.studentmail = category_student.sid order by user_details.admission_year DESC";
            } else {
              $qry1 = "SELECT * FROM user_details INNER JOIN category_student ON user_details.studentmail = category_student.sid where cname='$category' order by user_details.admission_year DESC";
            }
            $res = $con->query($qry1);
          ?>
            <table id="tab_record" class="table">
              <thead class="thead-dark">
                <tr>
                  <th scope="col">All<br><label><input type="checkbox" name="sample" id="select_all"></label></th>
                  <th scope="col">Class Roll</th>
                  <th scope="col">University Roll</th>
                  <th scope="col">Name</th>
                  <th scope="col">Department</th>
                  <th scope="col">Admission Year</th>
                  <th scope="col">Mail Id</th>
                  <th scope="col">Phone No.</th>
                </tr>
              </thead>
              <form action="mapStudentsAction.php" method="post">

                <tbody>
                  <div id="checkboxlist">
                    <?php
                    while ($row = $res->fetch_assoc()) {
                      $checked = "";
                      if (in_array($row['studentmail'], $checked_arr)) {
                        $checked = "checked";
                      }
                    ?>
                      <tr>
                        <td><label><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['studentmail']; ?>" <?php echo $checked ?>></label></td>
                        <td><?php echo $row['classroll']; ?></td>
                        <td><?php echo $row['uniroll']; ?></td>
                        <td><?php echo $row['studentname']; ?></td>
                        <td><?php echo $row['dept']; ?></td>
                        <td><?php echo $row['admission_year']; ?></td>
                        <td><?php echo $row['studentmail']; ?></td>
                        <td><?php echo $row['phoneno']; ?></td>
                      </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>
        <input type="submit" name="select_student" value="Submit" class="btn btn-primary">
      <?php
          }
      ?>
      </form>
      </div>
    </div>
    </div>

    </div><!-- /#wrapper -->
    <script type="text/javascript" src="jquery.min.js"></script>
    <script>
      $(function() {
        $("#examcode").change(function() {
          var examid = $("#examcode option:selected").text();
          $.ajax({
            type: "GET",
            url: "dataAjax.php?examid=" + examid,
            dataType: "html",
            success: function(data) {
              $("#category").val(data);
            }
          });

        });
      });
    </script>
    <script>
      /*document.getElementById('examcode').onchange=function()
	{
		document.getElementById('form1').submit();
	}
	function setSelected(value){
	var examcode = document.getElementById('examcode');
	var options = examcode.options;
	for(var i=0;i<options.length;i++){
		if(options[i].value == value){
			examcode.selectedIndex = i;
		}
	}   
}*/
      $(document).ready(function() {
        $('#select_all').on('click', function() {
          if (this.checked) {
            $('.checkbox').each(function() {
              this.checked = true;
            });
          } else {
            $('.checkbox').each(function() {
              this.checked = false;
            });
          }
        });

        $('.checkbox').on('click', function() {
          if ($('.checkbox:checked').length == $('.checkbox').length) {
            $('#select_all').prop('checked', true);
          } else {
            $('#select_all').prop('checked', false);
          }
        });
      });
    </script>
  </body>

  </html>
<?php } ?>