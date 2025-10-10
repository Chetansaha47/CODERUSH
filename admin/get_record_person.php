<?php
session_start();
include_once "connection.php";
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
    $d = $_POST["dept"];
    $y = $_POST["year"];
    $type = $_POST["type"];
    //echo $d."<br>".$y;
    if ($d != "" || $y != "") {
        $sql = "SELECT * FROM tab_userprof WHERE dept= '$d' AND admission_year= '$y' and user_type='$type' group by email";
    } else {
        $sql = "SELECT * FROM tab_userprof WHERE user_type='$type' group by email";
    }

    //echo $sql;
?>
    <script language="javascript" src="function.js" type="text/javascript"></script>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <div class="form-group">
                    <div class="table-responsive">
                        <form action="" method="post" enctype="multipart/form-data">

                            <table id="tab_record" class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">All<br><label><input type="checkbox" name="sample" id="select_all"></label></th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Join Year</th>
                                        <th scope="col">Mail Id</th>
                                        <th scope="col">Phone No.</th>
                                        <th scope="col">Photo</th>
                                    </tr>
                                </thead>

                                <?php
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
                                                    <td><label><input type="checkbox" class="checkbox" id="chk" name="sample[]" value="<?php echo $row['user_id']; ?>"></label></td>
                                                    <td><?php echo $row['name']; ?></td>
                                                    <td><?php echo $row['admission_year']; ?></td>
                                                    <td><?php echo $row['email']; ?></td>
                                                    <td><?php echo $row['pass']; ?></td>
                                                    <td> <img src="<?php echo $image; ?>" class="img-thumbnail float-right" alt="Profile Picture" style="width:100px; height: 100px;"></td>
                                                </tr>
                                        </tbody>
                                    <?php } ?>
                            </table><br>
                    </div>
                    <div class="row">
                        <div class="col-xs-2">
                            <button type="button" name="update" class="btn btn-success" onclick="setCategory()">Lock Record </button>
                        </div>
                        <div class="col-xs-4">
                            <button type="submit" name="refresh_data" class="btn btn-danger">Refresh</button>
                        </div>
                    </div>
                    </form>
                    <?php
                                    /*if(isset($_POST['sub_area']))
                    {
                //$qry1 = "DELETE FROM category_student where sid='$sid'";
                //echo $qry1;
                    if(!empty($_POST['category'])) {    
                        $qry1 = "delete from category_student where sid='$sid'";
                        $con->query($qry1);
                        foreach($_POST['category'] as $value)
                        {
                            echo $value;				
                            $qry2="INSERT INTO category_student SET sid='$sid', cname='$value'";
                            $con->query($qry2);
                            //$_SESSION['domain'] = "<span style='color:green'>Interested Area Updated</strong>";
                        }
                        header("location:container.php");

                    }
                    else
                    {
                        //$_SESSION['msg'] = "<span style='color:green'>Interested Area Not Selected</strong>";
                        
                        $qry1 = "SELECT * FROM category_student WHERE sid='$sid'";
                        //echo $qry1;
                        $rs=$con->query($qry1);
                        if($rs->num_rows > 0)
                        {
                            echo "hello";
                            $qry2 = "delete from category_student where sid='$sid'";
                            $con->query($qry2);
                        }
                        header("location:container.php");
                    }
                }*/
                    ?>
                <?php
                                }
                                if (isset($_POST['update'])) {
                                    //$no_stu = sizeof($_POST['sample']);
                                    //$ins="UPDATE `tab_userprof` SET `v_type`='v' WHERE v_lock='L' and user_type='$type'";
                                    //$conn->query($ins);
                                    echo "<script>alert('Those person will locked for login...')</script>";
                                    if (!empty($_POST['sample'])) {
                                        foreach ($_POST["sample"] as $value) {
                                            $ins = "UPDATE `tab_userprof` SET `v_lock`='L' WHERE user_id='$value' and user_type='$type'";
                                            //$ins1="UPDATE `user_login` SET `v_lock`='L' WHERE id='$value' and user_type='$type'";
                                            //echo "<p>Inside- " .$value."</p><br>";
                                            $conn->query($ins);
                                            //$conn->query($ins1);
                                            //}
                                            //}
                                            echo "<script>alert('Those person will locked for login...')</script>";
                                        }
                                    }
                                }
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

            <?php }
        /*
    if(isset($_POST['submitrec'])){
            $e_name =  $_SESSION['exam_name'];
            $no_ques = $_SESSION['no_question'];
            $cat = $_SESSION['category'];
            $duration = $_SESSION['time'];
            $no_stu = sizeof($_POST['sample']);
            if(!empty($_POST['sample'])) {
              $ins="INSERT INTO exam_link (examname,category,noquestions,nostudents,duration,st) values ('$e_name','$cat',$no_ques,$no_stu,$duration,0)";
              $con->query($ins);


                foreach($_POST['sample'] as $value){
                  $ins="INSERT INTO test (stdid,testid) values ('$value','$e_name')";
                  $conn->query($ins);
                }
        
            }
        
        }*/
            ?>