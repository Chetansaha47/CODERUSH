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
  if ($_REQUEST['exam_id'] != "Select Subject") {
    $examid = $_REQUEST['exam_id'];
    //$examtype=$_SESSION['Exam_type'];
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
                      <th scope="col">Exam Type</th>
                      <th scope="col">Question</th>
                      <th scope="col">Date</th>
                      <th scope="col">Description</th>
                    </tr>
                  </thead>

                  <?php
                  $sql = "select * from exam_link where examid='$examid'  and v_lock='v'";
                  $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                  if ($data > 0) {
                    //echo "<script>alert('Yes....');</script>";                         
                    foreach ($data as $row) {
                  ?>
                      <tbody>
                        <div id="checkboxlist">
                          <tr>
                            <td><label><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['id']; ?>"></label></td>
                            <td><?php echo $row['TC_NAME']; ?></td>
                            <td><?php echo $row['noquestions']; ?></td>
                            <td><?php echo $row['examdate']; ?></td>
                            <td><?php echo $row['description']; ?></td>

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