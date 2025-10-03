<?php
include("connection.php");
session_start();
if (!isset($_SESSION['u_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
    $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
    include "dashboard.php";
    $_SESSION['examcode'] = '';
    $_SESSION['category'] = '';
    $_SESSION['q_level'] = '';
    $_SESSION['subject'] = '';
    ?>
            <script language="javascript" src="function.js" type="text/javascript"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
            <title>Exam Question Mapping</title>

            <style>
                .main-panel .cortex {
                    padding: 20px;
                }

                .content-wrapper {
                    background: #fff;
                    padding: 25px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                }

                h4.page-title {
                    margin-bottom: 20px;
                    color: #333;
                }

                form.row {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 20px;
                    margin-bottom: 20px;
                }

                form .form-group,
                form .col-md-3,
                form .col-sm-3 {
                    flex: 1 1 200px;
                }

                label {
                    font-weight: bold;
                    margin-bottom: 5px;
                    display: block;
                }

                select,
                input[type="text"],
                input[type="button"],
                button {
                    width: 100%;
                    padding: 8px 10px;
                    border-radius: 4px;
                    border: 1px solid #ccc;
                    margin-bottom: 10px;
                    font-size: 14px;
                }

                input[type="button"],
                button {
                    cursor: pointer;
                    transition: all 0.3s;
                }

                input[type="button"]:hover,
                button:hover {
                    opacity: 0.9;
                }

                #results_question {
                    margin-top: 30px;
                }
            </style>

            <div class="main-panel">
                <div class="cortex">
                    <div class="content-wrapper">
                        <div class="row page-title-header">
                            <div class="col-12">
                                <div class="page-header">
                                    <h4 class="page-title">Question Management</h4>
                                </div>
                            </div>
                        </div>

                        <form class="row" style="text-align: left;">
                            <!-- Exam Selection -->
                            <div class="col-md-3">
                                <label for="examid">Select Exam Id</label>
                                <select name="exam" id="exam_id" onchange="run();">
                                    <option>Select One</option>
                                <?php
                                $sql = "SELECT * FROM exam_link WHERE v_lock = 'v' AND TIMESTAMP(examdate, starttime) > NOW() ORDER BY examdate ASC, starttime ASC;";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if ($data > 0) {
                                    foreach ($data as $row) {
                                        $_SESSION['examid'] = $row['examid'];
                                        $examid = $row['examid'];
                                        ?>
                                            <option value="<?php echo $examid; ?>"><?php echo $examid; ?></option>
                                    <?php
                                    }
                                }
                                ?>
                                </select>
                            </div>

                            <!-- Exam Type -->
                            <div class="col-md-3">
                                <label for="exam_Type">Exam Type</label>
                                <select name="type" id="exam_Type" disabled onchange="run3();">
                                    <option>Select One</option>
                                </select>
                            </div>

                            <!-- Subject Category -->
                            <div class="col-md-3">
                                <label for="category">Select Subject</label>
                                <select name="category" id="cat_id" onchange="run1()">
                                    <option>Select One</option>
                                <?php
                                $sql = "SELECT * FROM tab_category where v_type='v';";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if ($data > 0) {
                                    foreach ($data as $row) {
                                        $category = $row['C_NAME'];
                                        $id = $row['C_ID'];
                                        ?>
                                            <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                                    <?php
                                    }
                                }
                                ?>
                                    <option value="All">All</option>
                                </select>
                            </div>

                            <!-- Difficulty Level -->
                            <div class="col-sm-3">
                                <label for="level">Select Difficulty Level</label>
                                <select id="dlevel" name="dlevel" onchange="run2()">
                                    <option>Select One</option>
                                    <option value="E">Easy</option>
                                    <option value="M">Medium</option>
                                    <option value="H">Hard</option>
                                    <option value="A">ALL</option>
                                </select>
                            </div>

                            <input type="hidden" id="selcat" name="cat" />
                            <input type="hidden" id="Temp_exam_id" />
                            <input type="hidden" id="ex_type" />
                            <input type="hidden" name="level" id="dlevelx" />
                            <input type="hidden" name="type2" id="qtype" />

                            <!-- Buttons -->
                            <div class="col-12" style="margin-top:10px;">
                                <input type="button" class="btn btn-success" onclick="GetDataQuestions()" value="Get Record">
                                <button class="btn btn-primary" type="reset">Cancel</button>
                            </div>
                        </form>

                        <!-- Results Container -->
                        <div id="results_question"></div>
                    </div>
                </div>
        <?php include "footer.php"; ?>
            </div>


            <script>
                function run1() {
                    document.getElementById("selcat").value = document.getElementById("cat_id").value;
                }

                function run2() {
                    document.getElementById("dlevelx").value = document.getElementById("dlevel").value;
                }

                function run() {
                    document.getElementById("Temp_exam_id").value = document.getElementById("exam_id").value;
                    document.getElementById("exam_Type").disabled = false;

                    var Temp_exam_id = $('#Temp_exam_id').val();
                    if (Temp_exam_id) {
                        $.ajax({
                            type: 'POST',
                            url: 'ajaxData.php',
                            data: 'exam_id=' + Temp_exam_id,
                            success: function (html) {
                                $('#exam_Type').html(html);
                            }
                        });
                    } else {
                        $('#exam_Type').html('<option value="" disabled selected>Select None</option>');
                    }
                }

                function run3() {
                    document.getElementById("ex_type").value = document.getElementById("exam_Type").value;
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
                            $("#results_question").html(response)
                        },
                        error: function (xhr, status, error) {
                            swal('Error!', 'An error occurred while fetching questions: ' + error, 'error');
                        }
                    });
                }
            </script>

<?php } ?>