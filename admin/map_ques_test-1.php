<?php
include("connection.php");
session_start();
if( !isset($_SESSION['u_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
    include("dashboard.php");
    //echo $_SESSION['user_id'];

    $_SESSION['examcode'] = '';
    $_SESSION['category'] = '';
    $_SESSION['q_level'] = '';
    $_SESSION['subject'] = '';
?>
    <script language="javascript" src="function.js" type="text/javascript"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>Question Management</title>
    <div class="main-panel">
        <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
                <div class="col-12">
                    <div class="page-header">
                        <h4 class="page-title">Question Management</h4>
                    </div>
                </div>

                <form action="" method="post" class="row g-3" style="text-align: left;">
                    <div class="col-md-3">
                        <label for="examid" class="form-label">Select Exam Id</label>
                        <select class="form-control" name="exam" id="exam_id" onchange="run()">
                            <option>Select One</option>
                            <?php
                            $sql = "SELECT * FROM exam_link where v_lock='v' group by examid";
                            $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                            if ($data > 0) {
                                foreach ($data as $row) {
                                    $_SESSION['examid'] = $row['examid'];
                                    $examid = $row['examid'];
                                    //$id =$row['C_ID'];
                                    //$_SESSION['c_id']
                            ?>
                                    <option value="<?php echo $examid; ?>"><?php echo $examid; ?> </option>
                            <?php }
                            } ?>

                        </select><br>
                    </div>
                    <div class="col-md-3">
                        <label for="examid" class="form-label">Exam Type</label>
                        <select class="form-control" name="type" id="exam_Type" disabled onchange="run3()">
                            <option>Select One</option>
                            <?php
                            /* if(isset( $_GET['Temp_exam_id'])){
                      $exam= $_GET['Temp_exam_id'];
                        $sql= "SELECT * FROM exam_link where v_lock='v' and examid='$exam' group by examid" ;
                        echo $sql;
                        $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                        if($data > 0)
                          {                                         
                          foreach($data as $row){
                              //$_SESSION['examid']= $row['examid'];
                              $examtype= $row['TC_NAME'];
                              //$id =$row['C_ID'];
                              //$_SESSION['c_id']*/
                            ?>
                            <!--<option value="<?php // echo $examtype; 
                                                ?>"><?php //echo $examtype; 
                                                    ?> </option>-->
                            <?php //}}}
                            ?>

                        </select><br>
                    </div>
                    <div class="col-md-3">
                        <label for="category" class="form-label">Select Subject</label><br>
                        <select class="form-control" name="category" id="cat_id" onchange="run1()">
                            <option>Select One</option>
                            <?php
                            $sql = "SELECT * FROM tab_category where v_type='v' GROUP BY C_NAME";
                            $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                            if ($data > 0) {
                                foreach ($data as $row) {
                                    //$_SESSION['category']= $row['C_NAME'];
                                    $category = $row['C_NAME'];
                                    $id = $row['C_ID'];
                                    //$_SESSION['c_id']
                            ?>
                                    <option value="<?php echo $category; ?>"><?php echo $category; ?> </option>
                            <?php }
                            } ?>
                            <option>All</option>
                        </select><br>
                    </div>
                    <input type="hidden" id="selcat" name="cat" />
                    <input type="hidden" id="Temp_exam_id" />
                    <input type="hidden" id="ex_type" />
                    <script>
                        function run1() {
                            document.getElementById("selcat").value = document.getElementById("cat_id").value;
                        }

                        function run2() {
                            document.getElementById("dlevelx").value = document.getElementById("dlevel").value;
                        }

                        function run() {
                            //var exam=document.getElementById("exam_id").value;
                            document.getElementById("Temp_exam_id").value = document.getElementById("exam_id").value;
                            document.getElementById("exam_Type").disabled = false;
                            $(document).ready(function() {
                                // $('#exam_id').on('change', function(){
                                var Temp_exam_id = $('#Temp_exam_id').val();
                                // alert(Temp_exam_id);
                                if (Temp_exam_id) {
                                    $.ajax({
                                        type: 'POST',
                                        url: 'ajaxData.php',
                                        data: 'exam_id=' + Temp_exam_id,
                                        success: function(html) {
                                            $('#exam_Type').html(html);
                                            //$('#city').html('<option value="">Select state first</option>'); 
                                        }
                                    });
                                } else {
                                    $('#exam_Type').html('<option value="">Select None</option>');
                                    //$('#city').html('<option value="">Select state first</option>'); 
                                }
                            });
                            //})
                        }
                        //alert (exam);
                        function run3() {
                            //var exam=document.getElementById("exam_id").value;
                            document.getElementById("ex_type").value = document.getElementById("exam_Type").value;
                            //alert (exam);
                        }
                    </script>
                    <div class="col-sm-3">
                        <label for="level" class="form-label">Select Difficulty Level</label>

                        <select class="form-control" id="dlevel" name="dlevel" onchange="run2()">
                            <option>Select One</option>
                            <?php
                            //include("connection.php");
                            $sql = "SELECT D_Level, CASE WHEN D_Level='E' THEN 'Easy' WHEN D_Level='M' THEN 'Medium' WHEN D_Level='H' then 'Hard' else 'All' END AS level from tab_mcq where v_lock='v' group BY `D_Level` ";
                            $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                            if ($data > 0) {
                                foreach ($data as $row) {
                                    $d_level = $row['level'];

                            ?>
                                    <option value="<?php echo $d_level; ?>"><?php echo $d_level; ?> </option>
                            <?php
                                }
                            }    ?>

                        </select>
                    </div>
            </div>
            <input type="hidden" name="level" id="dlevelx" />
            <input type="hidden" name="type2" id="qtype" />

            <!--<button type="submit" class="btn btn-success mr-2" name="insert" value="submit">Submit</button>-->


            <div class="form-group row">

                <div class="col-sm-3">
                    <!-- <input type="button" id="submitFormData"  onclick="GetDataTeacher();" value="Set" class="btn btn-success" />-->
                    <input type="submit" class="btn btn-success" name="getQuestion" value="Get Record">
                    <button class="btn btn-primary btn-fw" name="reset" value="Reset">Cancel</button>
                </div>
            </div>
            </form>
            <?php
            if (isset($_POST["getQuestion"])) {
                $_SESSION['examcode'] = $_POST['exam'];
                if (isset($_POST["type"])) {
                    $_SESSION['category'] = $_POST['type'];
                }
                $_SESSION['q_level'] = $_POST['dlevel'];
                $_SESSION['subject'] = $_POST['category'];
                $d_Level = "";
                $etype = $_POST['type'];
                $level = $_SESSION['q_level'];
                $category = $_SESSION['subject'];
                $examcode = $_POST['exam'];
                $checked_arr = array();

                $qry1 = "select * from tab_ques where exam_id='$examcode' and Exam_type='$etype'";
                //echo $qry1;
                $rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
                if ($rs > 0) {
                    foreach ($rs as $row) {
                        $checked_arr[] = $row['Q_ID'];
                        //echo "<br>". $row['Q_ID'];
                    }
                }

                if ($level == "Easy") {
                    $d_Level = 'E';
                } else if ($level == "Medium") {
                    $d_Level = 'M';
                } else if ($level == "Hard") {
                    $d_Level = 'H';
                }

                if ($category == "All") {
                    $sql = "select x.cname,a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join category_student as x on a.C_ID=x.cid where a.v_lock=b.v_lock group by x.cname,a.Question";
                }
                if ($level == "All") {
                    $sql = "select x.cname,a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join category_student as x on a.C_ID=x.cid where x.CNAME='$category' and a.v_lock=b.v_lock group by x.cname,a.Question";
                } else if ($category != 'Select One' || $category != 'All') {
                    $sql = "select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v' and a.D_Level='$d_Level' and a.v_lock='v' and b.v_lock='v' group by x.c_name,a.Question";
                } else if (($category != 'Select One' || $category != 'All') && ($level == 'All')) {
                    $sql = "select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v' and a.v_lock='v' and b.v_lock='v' group by x.c_name,a.Question";
                } else if (($category != 'Select One' || $category != 'All') && ($level != 'All')) {
                    $sql = "select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v' and a.D_Level='$d_Level' and a.v_lock='v' and b.v_lock='v' group by x.c_name,a.Question";
                }
            ?>


                <div id="results">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <!-- <div class="col-md-6 grid-margin stretch-card">-->
                                <div class="form-group">
                                    <div class="table-responsive">
                                        <form action="mapQuesAddTest.php" method="post" enctype="multipart/form-data">

                                            <table id="tab_record" class="table">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th scope="col">All<br><label><input type="checkbox" name="sample" id="select_all"></label></th>
                                                        <th scope="col">Type</th>
                                                        <th scope="col">Question</th>
                                                        <th scope="col">Ans</th>
                                                        <th scope="col">Created by</th>

                                                    </tr>
                                                </thead>

                                                <?php
                                                //if(isset($_GET['data'])){
                                                //echo 
                                                // $sel=$_GET['data'];
                                                //echo $sql;
                                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                                if ($data > 0) {
                                                    foreach ($data as $row) {
                                                        $checked = "";
                                                        if (in_array($row['Q_ID'], $checked_arr)) {
                                                            $checked = "checked";
                                                        }
                                                ?>
                                                        <form action="" method="post" name="savedata">
                                                            <tbody>
                                                                <div id="checkboxlist">
                                                                    <tr>
                                                                        <td><label><input type="checkbox" class="checkbox" id="check" name="sample[]" value="<?php echo $row['Q_ID']; ?>" <?php echo $checked ?>></label></td>
                                                                        <td><?php echo $row['cname']; ?></td>
                                                                        <td><?php echo $row['Question']; ?></td>
                                                                        <td><?php echo $row['CORRECT']; ?></td>
                                                                        <td><?php echo $row['name']; ?></td>
                                                                        <td style="display:none"><?php echo $row['ANS1']; ?></td>
                                                                        <td style="display:none"><?php echo $row['ANS2']; ?></td>
                                                                        <td style="display:none"><?php echo $row['ANS3']; ?></td>
                                                                        <td style="display:none"><?php echo $row['code']; ?></td>
                                                                        <td style="display:none"><?php echo $row['Q_ID']; ?></td>
                                                                    </tr>
                                                            </tbody>
                                                        <?php } ?>
                                            </table><br>
                                    </div>
                                    <input type="submit" class="btn btn-inverse-danger btn-fw" id="save_rec" name="submitrec" value="Save">
                                    <h3 class="page-title" id="msg"></h3><?php  }
                                                                    } ?>
                            </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    </div>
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
    <script>
        /* function GetQuestionDetails(){
      function addslashes( str ) 
        {
          return (str + '').replace(/[\\"!'{&}#~`/(^+)@$*,-]/g, '\\$&').replace(/\u0000/g, '\\0');
        }
    var cat = $("#cat_id").val();
    var level = $("#dlevel").val();
    var eid;//=$("#Temp_exam_id").val();
    var type=($("#exam_Type").val());
    eid=addslashes($("#Temp_exam_id").val());
    var type = $("#ex_type").val();
    //  alert(cat);
    //  alert(level);
      //alert(type);
     if(cat!='Select One' || level!='Select One'){
       $.post("get_question.php", { 
        cate: cat,
        dlevel: level,
        exam: eid,
        etype: type
     },
    function(data) {
      //alert(type);
      $('#results').html(data);
      //alert(data);
	 //$('#myForm')[0].reset();
   //window.location.href = "mcqinsert.php"
    });}
    else{
      alert('Some error occured, Please check input...');
    }
}*/
    </script>
    <!-- code for save temp table -->



<?php }
include("footer.php"); ?>