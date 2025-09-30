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
    include "dashboard.php";
    //echo $_SESSION['user_id'];
?>
    <script language="javascript" src="function.js" type="text/javascript"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>MAP Student </title>
    <div class="main-panel">
        <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
                <div class="col-12">
                    <div class="page-header">
                        <h4 class="page-title">MAP Student</h4>
                    </div>
                </div>
                <form action="#" method="post" class="row g-3" style="text-align: left;">
                    <div class="col-md-3">
                        <label for="examid" class="form-label">Select Exam Id</label>
                        <select class="form-control" name="exam" id="exam_id" onchange="run()">
                            <option>Select One</option>
                            <?php
                            $sql = "SELECT * FROM exam_link where v_lock='v'";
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
                        <select class="form-control" name="type" id="exam_Type" disabled onchange="run1()">
                            <option>Select One</option>
                        </select><br>
                    </div>
                    <div class="col-md-3">
                        <label for="category" class="form-label">Select Stream</label><br>
                        <select class="form-control" name="dept" id="stream">
                            <option>Select One</option>
                            <?php
                            $sql = "SELECT DISTINCT dept FROM `tab_userprof` where v_lock='v' and user_type='student'";
                            $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                            if ($data > 0) {
                                foreach ($data as $row) {
                                    //$_SESSION['category']= $row['C_NAME'];
                                    $dept = $row['dept'];
                                    //$id =$row['C_ID'];
                                    $_SESSION['year'] = $row['admission_year'];
                            ?>
                                    <option value="<?php echo $dept; ?>"><?php echo $dept; ?> </option>
                            <?php }
                            } ?>
                            <option>All</option>
                        </select><br>
                    </div>

                    <div class="col-md-3">
                        <label for="category" class="form-label">Select Year</label><br>
                        <select class="form-control" name="admyr" id="Admyear">
                            <option>Select One</option>
                            <?php
                            $sql = "SELECT DISTINCT admission_year FROM `tab_userprof` where v_lock='v' and user_type='student'";
                            $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                            if ($data > 0) {
                                foreach ($data as $row) {
                                    //$_SESSION['category']= $row['C_NAME'];
                                    $year = $row['admission_year'];
                                    //$id =$row['C_ID'];
                                    //$_SESSION['c_id']
                            ?>
                                    <option value="<?php echo $year; ?>"><?php echo $year; ?> </option>
                            <?php }
                            } ?>
                            <option>All</option>
                        </select><br>
                    </div>
                    <input type="hidden" id="selcat" name="cat" />
                    <input type="hidden" id="Temp_exam_id" />
                    <input type="hidden" id="ex_type" name="test_type" />
                    <script>
                        function run() {
                            var exam = document.getElementById("exam_id").value;
                            document.getElementById("Temp_exam_id").value = document.getElementById("exam_id").value;
                            document.getElementById("exam_Type").disabled = false;
                            //var Temp_exam_id = $('#Temp_exam_id').val();
                            //alert(Temp_exam_id);
                            $(document).ready(function() {
                                // $('#exam_id').on('change', function(){
                                var Temp_exam_id = $('#Temp_exam_id').val();
                                //alert(Temp_exam_id);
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

                        function run1() {
                            document.getElementById("ex_type").value = document.getElementById("exam_Type").value;
                        }
                    </script>
            </div>
            <input type="hidden" name="level" id="dlevelx" />
            <input type="hidden" name="type2" id="qtype" />
            <!--<button type="submit" class="btn btn-success mr-2" name="insert" value="submit">Submit</button>-->

            <!-- <input type="button" id="submitFormData"  onclick="GetDataTeacher();" value="Set" class="btn btn-success" />-->
            <input type="submit" class="btn btn-success" name="fetch_rect" value="Get Record">
            <input class="btn btn-primary btn-fw" type='submit' name='submitAdd' value='Cancel' onclick='window.location.reload();'>
            <?php
            // if(isset($_POST['fetch_rect']))
            // {
            //          $_SESSION["E_Type"]=$_POST['test_type'];
            // }
            ?>
            </form>


            <div id="student">
                <!-- All data will display here  -->
                <br>
            </div>

            <div class="form-group">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <!-- <div class="col-md-6 grid-margin stretch-card">-->
                            <div class="form-group">
                                <!-- <input type="button" id="submitFormData"  onclick="GetDataTeacher();" value="Set" class="btn btn-success" />-->
                                <div class="form-group row">
                                    <div class="table-responsive">
                                        <form method="post" onsubmit="return false;">
                                            <input type="submit" class="btn btn-warning btn-fw" name="save_student" id="submit_button" value="Save">
                                            <table id="tab_record" class="table tab_stu_rec">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th scope="col">All<br><label><input type="checkbox" name="sample" id="select_all"></label></th>
                                                        <th scope="col">University Roll</th>
                                                        <th scope="col">Name</th>
                                                        <th scope="col">Dept</th>
                                                        <th scope="col">Batch</th>
                                                        <th scope="col">Email</th>
                                                    </tr>
                                                </thead>

                                                <?php
                                                if (isset($_POST['fetch_rect'])) {
                                                    // echo "<br> Exam id - ".$_POST['exam'];
                                                    // echo "<br> stream - ". $_POST['dept'];
                                                    // echo "<br> year - ". $_POST['admyr'];

                                                    if ((isset($_POST['type']) && $_POST['type'] == '') || !isset($_POST['type']) || (isset($_POST['exam']) && $_POST['exam'] == '') || !isset($_POST['exam'])) {
                                                        echo "
                                                            <script>
                                                                swal('Requied Fields Missed!', 'Oops! You missed some required fields fill it up and try again...', 'warning');
                                                            </script>
                                                        ";

                                                        die;
                                                    }
                                                    $examid = $_POST['exam'];
                                                    $syear = $_POST['admyr'];
                                                    $sdept = $_POST['dept'];
                                                    $_SESSION["E_Type"] = $_POST['test_type'];
                                                    $checked_arr = array();
                                                    $qry1 = "select * from test_link where examid='$examid' ";
                                                    //echo $_SESSION["E_Type"];
                                                    $rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
                                                    if ($rs > 0) {
                                                        foreach ($rs as $row) {
                                                            $checked_arr[] = $row['studentid'];
                                                            //echo "<br>". $row['Q_ID'];
                                                        }
                                                    }
                                                    if ($syear == 'Select One') {
                                                        echo "<script>alert('Please select a valid year!'); history.back();</script>";
                                                    } else {
                                                        if ($syear != 'All' && $sdept != 'All') {
                                                            $sql = "select distinct a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.dept='$sdept' and b.admission_year='$syear'  and b.v_lock='v' and b.user_type='student'";
                                                        } else if ($syear != 'All' && $sdept == 'All') {
                                                            $sql = "select distinct a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.admission_year='$syear'  and b.v_lock='v' and b.user_type='student'";
                                                        } else if ($syear == 'All' && $sdept != 'All') {
                                                            $sql = "select distinct a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where  b.dept='$sdept'  and b.v_lock='v' and b.user_type='student' ";
                                                        } else if ($syear == 'All' && $sdept == 'All') {
                                                            $sql = "select distinct a.cname,b.* from category_student as a inner join tab_userprof as b on a.sid=b.email where b.v_lock='v' and b.user_type='student'";
                                                        } else {
                                                            echo "<script>alert('Please select a valid filter!'); history.back();</script>";
                                                        }
                                                    }
                                                ?>
                                                    <tbody id="tbody">

                                                        <?php

                                                        $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                                        if ($data > 0) {
                                                            foreach ($data as $row) {
                                                                $checked = "";
                                                                if (in_array($row['email'], $checked_arr)) {
                                                                    $checked = "checked";
                                                                }

                                                                // $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                                                // if($data > 0)
                                                                // {            
                                                                // //echo "<script>alert('Yes....');</script>";                         
                                                                //     foreach($data as $row){
                                                                //     if($row['photo']!= null)
                                                                //         {
                                                                //             $image = "profile-images\\".$row['photo'];
                                                                //             //echo $image;
                                                                //         }
                                                                //         else{
                                                                //             $image = "images\Default_Profile_Image.jpg";
                                                                //         }

                                                        ?>
                                                                <div id="checkboxlist">
                                                                    <tr>
                                                                        <td><label><input type="checkbox" class="checkbox" name="sample[]" value="<?php echo $row['email']; ?>" <?php echo $checked ?>></label></td>
                                                                        <td><?php echo $row['uniroll']; ?></td>
                                                                        <td><?php echo $row['name']; ?></td>
                                                                        <td><?php echo $row['dept']; ?></td>
                                                                        <td><?php echo $row['admission_year']; ?></td>
                                                                        <td><?php echo $row['email']; ?></td>
                                                                    </tr>
                                                                </div>
                                                        <?php }
                                                        } ?>
                                                    </tbody>
                                                <?php } ?>
                                            </table>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        $(document).ready(function() {
                            const table = new DataTable('.tab_stu_rec', {
                                "columnDefs": [{
                                    "orderable": false,
                                    "targets": [0]
                                }]
                            });

                            $('#select_all').on('click', function() {
                                let isChecked = this.checked;

                                table.rows({
                                    search: 'applied'
                                }).every(function() {
                                    $(this.node()).find('.checkbox').prop('checked', isChecked);
                                });
                            });


                            $('#tab_record').on('change', '.checkbox', function() {
                                var totalCheckboxes = table.$('.checkbox').length;
                                var checkedCheckboxes = table.$('.checkbox:checked').length;

                                $('#select_all').prop('checked', totalCheckboxes === checkedCheckboxes);
                            });

                            $('#submit_button').on('click', function() {
                                var selectedData = [];


                                table.rows({
                                    search: 'applied'
                                }).every(function() {
                                    var rowData = this.data();
                                    var rowNode = $(this.node());


                                    if (rowNode.find('.checkbox').prop('checked')) {

                                        selectedData.push({
                                            email: rowData[5],
                                        });
                                    }
                                });


                                let formData = new FormData();

                                let array = new Array();


                                selectedData.forEach(function(item, index) {
                                    array.push(item.email);
                                });

                                formData.append("sample", array);

                                formData.append("save_student", 'Save');


                                $.ajax({
                                    url: '<?= $_SESSION['base_url'] ?>admin/mapStuAddTest.php',
                                    type: 'POST',
                                    data: formData,
                                    contentType: false,
                                    processData: false,
                                    success: function(response) {
                                        if (response == 1) {
                                            swal('Students Mapped Successfully!', 'All the students are mapped with the test link successfully.', 'success').then((is_Confirmed) => {
                                                if (is_Confirmed) {
                                                    window.location.reload();
                                                }
                                            });
                                        } else {
                                            swal('Server Error!', 'Something went wrong! Try again!', 'error');
                                            return false;
                                        }
                                    },
                                    error: function(msg) {
                                        alert("URL : " + this.url + '  has got an error with a status text : ' + msg.statusText + '  and status code :  ' + msg.status + ' along with a response text : ' + msg.responseText);
                                        return false;
                                    }
                                });

                            });
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
<?php }
include("footer.php"); ?>