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
    //if($_POST["cate"]!='Select One' || $_POST["dlevel"]!='Select One' || $_POST["exam"]!='Select One')
    
    $examid = $_POST['exam'];
    if (isset($_POST["cate"])) {
        $category = $_POST["cate"];
        $level = $_POST["dlevel"];
        $d_Level = "";
        $type = $_POST["etype"];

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
        // echo  $level."<br>";
        // echo  $d_Level."<br>";
        //if(!isset($_POST["cate"]))
        //if($examid!='Select One' &&($type=='' || $d_Level=='' || $category=='' || $level==''))
        //{
        //$sql="select * from exam_link where examid='$examid' and v_lock='v'";
        //echo $sql;
        $_SESSION['examcode'] = $examid;
        $_SESSION['category'] = $type;
        $_SESSION['q_level'] = $level;
        $_SESSION['q_type'] = $category;
?>
        <input type="hidden" id="examid" value="<?php echo $_SESSION['examcode']; ?>">
        <input type="hidden" id="category" value="<?php echo $_SESSION['category']; ?>">
        <input type="hidden" id="q_level" value="<?php echo $_SESSION['q_level']; ?>">
        <input type="hidden" id="q_type" value="<?php echo $_SESSION['q_type']; ?>">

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
                                        //echo "<script>alert('Yes....');</script>";                         
                                        foreach ($data as $row) {
                                    ?>
                                            <form action="" method="post" name="savedata">
                                                <tbody>
                                                    <div id="checkboxlist">
                                                        <tr>
                                                            <td><label><input type="checkbox" class="checkbox" id="check" name="sample[]" value="<?php echo $row['Q_ID']; ?>"></label></td>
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
                        </div><?php   }
                                } ?>
                <input type="button" class="btn btn-inverse-danger btn-fw" id="save_rec" name="submitrec" value="Save">
                <h3 class="page-title" id="msg"></h3>
                </form>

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
                        /*   
                           $('#tab_record').on('click',function(){
                               //if($('.checkbox').checked = false){
                                   //alert('select at least one...');
                                   var table1 = document.getElementById('tab_record');
                                   for(var i = 1; i < table1.rows.length; i++)
                                       {
                                       table1.rows[i].onclick = function()
                                           {
                                               rIndex = this.rowIndex;
                                               //console.log(this.cells[0].innerHTML);
                                               var id = this.cells[9].innerHTML;
                                               alert(id);
                                           }
                                       }
                           });*/
                        function addslashes(str) {
                            return (str + '').replace(/[\\"!'{&}#~`/(^+)@$*,-]/g, '\\$&').replace(/\u0000/g, '\\0');
                        }
                        $('#save_rec').on('click', function() {
                            var x = document.getElementById("tab_record").rows.length;
                            //alert("Found " + x-1 + " tr elements in the table.");
                            try {
                                var table = document.getElementById("tab_record");
                                var rows = table.getElementsByTagName('tr');
                                var exam = document.getElementById("examid").value;
                                var cat = document.getElementById("category").value;
                                var level = document.getElementById("q_level").value;
                                var type = document.getElementById("q_type").value;
                                var chk = document.getElementById("check").value;
                                //var chk=form.getElementsByTagName("input");
                                exam = addslashes(exam);
                                alert(chk);
                                //window.location.href = "mapQuesAddTest.php?examcode="+exam+"&category="+cat+"&q_level="+level+"&q_type="+type+"&sample="+chk;

                                //     $.post("mapQuesAddTest.php", { 
                                //         examcode: exam,
                                //         category: cat,
                                //         q_level: level,
                                //         q_type: type
                                //     },
                                //     function(data) {
                                //         alert(data);
                                //         $('#msg').html(data);
                                //     //alert(data);
                                //     //$('#myForm')[0].reset();
                                // //window.location.href = "mcqinsert.php"
                                //     });
                                // for (var ica = 0; ica < rows.length; ica++) 
                                //     {
                                //     var cols = rows[ica].getElementsByTagName('td');

                                //     // get identifier in first cell of current row

                                //     if (cols.length > 1)
                                //         {
                                //         var value = cols[0].getElementsByTagName('input')[0].checked == true;
                                //             if(value==true){
                                //                 var id=cols[0].innerHTML[0].checked;
                                //                 //alert("Question Id = "+cols);
                                //             }
                                //         }
                                //     }    
                            } catch (e) {
                                alert(e);
                            }

                        });
                    });
                    //
                </script>

            <?php
            //echo "<script>alert('hi am ');</script>";
            if (isset($_POST['submitrec'])) {
                echo "<script>alert('hi am Inn...');</script>";
                echo "Indrajit...";
            }
        }
            ?>