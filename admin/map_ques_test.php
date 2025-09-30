<?php
include("connection.php");
session_start();
if (!isset($_SESSION['u_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
    $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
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

                        <form class="row g-3" style="text-align: left;">
                            <div class="col-md-3">
                                <label for="examid" class="form-label">Select Exam Id</label>
                                <select class="form-control" name="exam" id="exam_id" onchange="run();">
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
                                    <?php
                                    }
                                }
                                ?>

                                </select><br>
                            </div>
                            <div class="col-md-3">
                                <label for="examid" class="form-label">Exam Type</label>
                                <select class="form-control" name="type" id="exam_Type" disabled onchange="run3();">
                                    <option>Select One</option>
                                </select><br>
                            </div>
                            <div class="col-md-3">
                                <label for="category" class="form-label">Select Subject</label><br>
                                <select class="form-control" name="category" id="cat_id" onchange="run1()">
                                    <option>Select One</option>
                                <?php
                                $sql = "SELECT * FROM tab_category where v_type='v';";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if ($data > 0) {
                                    foreach ($data as $row) {
                                        //$_SESSION['category']= $row['C_NAME'];
                                        $category = $row['C_NAME'];
                                        $id = $row['C_ID'];
                                        //$_SESSION['c_id']
                                        ?>
                                            <option value="<?php echo $category; ?>"><?php echo $category; ?> </option>
                                        <?php
                                    }
                                }
                                ?>
                                    <option value="All">All</option>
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
                                    $(document).ready(function () {
                                        // $('#exam_id').on('change', function(){
                                        var Temp_exam_id = $('#Temp_exam_id').val();
                                        // alert(Temp_exam_id);
                                        if (Temp_exam_id) {
                                            $.ajax({
                                                type: 'POST',
                                                url: 'ajaxData.php',
                                                data: 'exam_id=' + Temp_exam_id,
                                                success: function (html) {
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
                                    <option value="E">Easy</option>
                                    <option value="M">Medium</option>
                                    <option value="H">Hard</option>
                                    <option value="A">ALL</option>
                                </select>
                            </div>
                    </div>

                    <input type="hidden" name="level" id="dlevelx" />
                    <input type="hidden" name="type2" id="qtype" />

                    <!--<button type="submit" class="btn btn-success mr-2" name="insert" value="submit">Submit</button>-->
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <!-- <input type="button" id="submitFormData"  onclick="GetDataTeacher();" value="Set" class="btn btn-success" />-->
                            <input type="button" class="btn btn-success" name="getQuestion" onclick="GetDataQuestions()"
                                value="Get Record">
                            <button class="btn btn-primary btn-fw" name="reset" value="Reset">Cancel</button>
                        </div>
                    </div>
                    </form>

                    <div id="results_question">
                        <!-- All data will display here  -->
                    </div>
                </div>
            </div>
            </div>
    <?php include("footer.php"); ?>

            <script>
                function changeCatagory(testID) {
                    if (testID == undefined || testID == '') {
                        swal('Test ID Missing!', 'Invalid Choice! The test ID is missing. Try again...', 'error');
                        return false;
                    }

                    $.ajax({

                    });
                }

                function GetDataQuestions() {
                    $.ajax({

                        url: "<?= $_SESSION['base_url']; ?>admin/getQuestion.php",

                        type: "POST",

                        data: {
                            examid: $("#exam_id").val(),
                            examType: $("#exam_Type").val(),
                            catid: $("#cat_id").val(),
                            dlevel: $("#dlevel").val()
                        },
                        success: function (response) {
                            // alert(response);
                            // return;
                            $("#results_question").html(response)
                        },
                        error: function (xhr, status, error) {
                            swal('Error!', 'An error occurred while fetching questions: ' + error, 'error');
                        }
                    });
                }

            </script>

<?php } ?>