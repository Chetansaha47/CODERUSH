<?php
session_start();
include "connection.php";
if( !isset($_SESSION['u_type']) ) {
    header($_SESSION['base_url'] . 'student/index.php');
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else {
    $examcode = $_POST['examid'];
    $etype = $_POST['examType'];
    $catid = $_POST['catid'];
    $level = $_POST['dlevel'];
    $category = $catid;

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
    } else {
        $level = 'A';
    }

    if ($category != 'Select One' || $category != 'All') {
        $sql = "select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v'  and a.v_lock='v' and b.v_lock='v'";
        // echo 2;
    } else if (($category != 'Select One' || $category != 'All') && ($level == 'All')) {
        $sql = "select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v' and a.v_lock='v' and b.v_lock='v'";
        // echo 3;
    } else if (($category != 'Select One' || $category != 'All') && ($level != 'All')) {
        $sql = "select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v'  and a.v_lock='v' and b.v_lock='v'";
        // echo 4;
    }

    if ($level != 'A') {
        $sql .= " and D_Level ='$d_Level'";
    }

    // echo $sql;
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
                                            <th scope="col">Code</th>
                                            <th scope="col">Option A</th>
                                            <th scope="col">Option B</th>
                                            <th scope="col">Option C</th>
                                            <th scope="col">Option D</th>
                                            <th scope="col">Answer</th>
                                            <th scope="col">Contributer</th>
                                        </tr>
                                    </thead>
                                    <?php
                                    //if(isset($_GET['data'])){
                                    //echo 
                                    // $sel=$_GET['data'];
                                    // echo $sql;
                                    $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                    if ($data > 0) {
                                        foreach ($data as $row) {
                                            $checked = "";
                                            if (in_array($row['Q_ID'], $checked_arr)) {
                                                $checked = "checked";
                                            }
                                    ?>
                                            <tbody>
                                                <div id="checkboxlist">
                                                    <tr>
                                                        <td><label><input type="checkbox" class="checkbox" id="check" name="sample[]" value="<?php echo $row['Q_ID']; ?>" <?php echo $checked ?>></label></td>
                                                        <td><?php echo $row['cname']; ?></td>
                                                        <td><?php echo $row['Question']; ?></td>
                                                        <td><?php echo $row['code']; ?></td>
                                                        <td><?php echo $row['ANS1']; ?></td>
                                                        <td><?php echo $row['ANS2']; ?></td>
                                                        <td><?php echo $row['ANS3']; ?></td>
                                                        <td><?php echo $row['ANS4']; ?></td>
                                                        <td><?php echo $row['CORRECT']; ?></td>
                                                        <td><?php echo $row['name']; ?></td>
                                                    </tr>
                                            </tbody>
                                        <?php
                                        }
                                        ?>
                                </table><br>
                                <input type="submit" class="btn btn-inverse-danger btn-fw" id="save_rec" name="submitrec" value="Save">
                            </form>
                        </div>
                        <h3 class="page-title" id="msg"></h3>
                    <?php
                                    }
                    ?>

                    </div>
                </div>
            </div>
        </div>
    </div>






    <?php
    /*if(isset($_POST["getQuestion"])){ 
    $_SESSION['examcode']=$_POST['exam'];
    if(isset($_POST["type"])){ 
    $_SESSION['category']=$_POST['type'];}
    $_SESSION['q_level']=$_POST['dlevel'];
    $_SESSION['subject']=$_POST['category'];
    $d_Level="";
    $etype=$_POST['type'];
    $level=$_SESSION['q_level'];
    $category=$_SESSION['subject'];
    $examcode=$_POST['exam'];
    $checked_arr = array();

    $qry1 = "select * from tab_ques where exam_id='$examcode' and Exam_type='$etype'";
    //echo $qry1;
    $rs=$conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
    if($rs> 0)
    {
        foreach($rs as $row){
            $checked_arr[] = $row['Q_ID'];
            //echo "<br>". $row['Q_ID'];
        }
    }

    if($level=="Easy"){
        $d_Level='E';
    }
    else if($level=="Medium"){
        $d_Level='M';
    }
    else if ($level=="Hard"){
        $d_Level='H';
    }
    
    if($category == "All")
    {
        $sql="select x.cname,a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join category_student as x on a.C_ID=x.cid where a.v_lock=b.v_lock group by x.cname,a.Question";
    }
    if($level == "All")
    {
        $sql="select x.cname,a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join category_student as x on a.C_ID=x.cid where x.CNAME='$category' and a.v_lock=b.v_lock group by x.cname,a.Question";
    }
    else if($category!='Select One' || $category!='All') 
    {
        $sql="select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v' and a.D_Level='$d_Level' and a.v_lock='v' and b.v_lock='v' group by x.c_name,a.Question";
    }
    else if(($category!='Select One' || $category!='All') && ($level=='All')){
        $sql="select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v' and a.v_lock='v' and b.v_lock='v' group by x.c_name,a.Question";
    }
    else if(($category!='Select One' || $category!='All') && ($level!='All')){
        $sql="select x.C_NAME as cname, a.*,b.* from tab_mcq as a inner join tab_userprof as b on a.U_ID=b.user_id inner join tab_category as x on a.C_ID =x.c_ID where x.C_NAME='$category' and x.V_type='v' and a.D_Level='$d_Level' and a.v_lock='v' and b.v_lock='v' group by x.c_name,a.Question";
    }*/
    ?>


    <script>
        new DataTable('#tab_record', {

        });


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

<?php } ?>