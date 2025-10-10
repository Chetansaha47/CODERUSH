<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
  include_once "connection.php";
  if ($_REQUEST['sexam'] != "Select One") {
    $examid = $_REQUEST['sexam'];
    $syear = $_REQUEST['syear'];
    $sdept = $_REQUEST['sdept'];
    // echo $examid."<br>";
    // echo $syear."<br>";
    // echo $sdept."<br>";
?>

    <div class="col-lg-12 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <!-- <div class="col-md-6 grid-margin stretch-card">-->
          <div class="form-group">
            <div class="table-responsive">
              <form action="" method="post" enctype="multipart/form-data">

                <table id="tab_record" class="table">
                  <thead class="thead-dark">
                    <tr>
                      <th scope="col">All<br><label><input type="checkbox" name="sample" id="select_all"></label></th>
                      <th scope="col">Pass_Key</th>
                      <th scope="col">Name</th>
                      <th scope="col">Subject</th>
                      <th scope="col">Dept</th>
                      <th scope="col">Batch</th>
                      <th scope="col">Photo</th>
                    </tr>
                  </thead>

                  <?php
                  if (($syear != 'Select One' && $sdept != 'Select One') || ($syear != 'All' && $sdept != 'All')) {
                    $sql = "select a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.dept='$sdept' and b.admission_year='$syear'  and b.v_lock='v' and b.user_type='student' group by b.name";
                  } else if ($syear != 'Select One' && $sdept == 'All') {
                    $sql = "select a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.admission_year='$syear'  and b.v_lock='v' and b.user_type='student' group by  b.name";
                  } else if ($syear == 'All' && $sdept != 'Select One') {
                    $sql = "select a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.dept='$sdept'  and b.v_lock='v' and b.user_type='student' group by b.name";
                  } else if ($syear == 'All' && $sdept == 'All') {
                    $sql = "select a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where b.v_lock='v' and b.user_type='student' group by  b.name";
                  } else if ($sdept == 'All') {
                    $sql = "select a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.admission_year='$syear'  and  b.v_lock='v' and b.user_type='student' group by  b.name";
                  } else if ($syear == 'All') {
                    $sql = "select a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.dept='$sdept'  and  b.v_lock='v' and b.user_type='student' group by  b.name";
                  }
                  //    echo $examid."<br>";
                  //    echo $syear."<br>";
                  //    echo $sdept."<br>";
                  //    echo $sql;
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if ($data > 0) {
                    //echo "<script>alert('Yes....');</script>";                         
                    foreach ($data as $row) {
                      if ($row['photo'] != null) {
                        $image = "profile-images\\" . $row['photo'];
                        //echo $image;
                      } else {
                        $image = "images\Default_Profile_Image.jpg";
                      }
                  ?>
                      <tbody>
                        <div id="checkboxlist">
                          <tr>
                            <td><label><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['id']; ?>"></label></td>
                            <td><?php echo $row['uniroll']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <!--<td><?php echo $row['cname']; ?></td>-->
                            <td><?php echo $row['dept']; ?></td>
                            <td><?php echo $row['admission_year']; ?></td>
                            <td><img src="<?php echo $image; ?>" class="img-thumbnail float-right" alt="Profile Picture" style="width:100px; height: 100px;"></td>
                          </tr>
                      </tbody>
                    <?php } ?>
                </table>
            </div>

          <?php     }
          ?>

          <!-- not done -->
        <?php
      }
      /*
     else{
             
             $sql="select a.*,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where a.CNAME='$category' and b.v_lock='v' and b.user_type='student'";
             //BCA or MCA
             //Admision year
             $sql="select a.*,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where a.CNAME='$category' and b.admission_year='' and b.v_lock='v' and b.user_type='student'";
             $sql="select a.*,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where a.CNAME='$category' and b.dept='' and b.v_lock='v' and b.user_type='student'";
             $sql="select a.*,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where a.CNAME='$category' and b.admission_year='' and b.dept='' and b.v_lock='v' and b.user_type='student'";
             */
        ?>
        <!--   <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                      
                               <div class="form-group">
                            <div class="table-responsive">
               <form action="" method="post" enctype="multipart/form-data">
               
                 <table id="tab_record" class="table">
                 <thead class="thead-dark">
                   <tr>
                           <th scope="col">All<br><label><input type="checkbox" name="sample" id="select_all"></label></th>
                           <th scope="col">Pass Key</th>
                           <th scope="col">Dept</th>
                           <th scope="col">Year</th>
                           <th scope="col">Name</th>
                           <th scope="col">Mobile</th>
                           <th scope="col">Photo</th>
                   </tr>
                   </thead>
     
                   <?php
                    //if(isset($_GET['data'])){
                    //echo 
                    // $sel=$_GET['data'];
                    //echo $sel;
                    $data = $conn->query($sel)->fetchAll(PDO::FETCH_BOTH);
                    if ($data > 0) {
                      //echo "<script>alert('Yes....');</script>";                         
                      foreach ($data as $row) {
                        if ($row['photo'] != null) {
                          $image = "profile-images\\" . $row['photo'];
                          //echo $image;
                        } else {
                          $image = "images\Default_Profile_Image.jpg";
                        }
                    ?>            
                   <tbody>
                   <div id="checkboxlist">
                   <tr>
                       <td><label><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['user_id']; ?>"></label></td>
                       <td><?php echo $row['uniroll']; ?></td>
                       <td><?php echo $row['dept']; ?></td>
                       <td><?php echo $row['admission_year']; ?></td>
                       <td><?php echo $row['name']; ?></td>
                       <td><?php echo $row['alt_phone']; ?></td>
                       <td><?php echo $image; ?></td>
                     </tr> 
                     </tbody>
                 <?php } ?>
               </table><br>
               </div>
                   <input type="submit" name="submitrec" value="Submit">-->
      <?php     }
      ?>
      <?php
      //}
      ?>

      <script>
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


    <?php } ?>