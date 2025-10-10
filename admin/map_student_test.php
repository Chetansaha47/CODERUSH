<?php
include_once "connection.php";
session_start();
if (!isset($_SESSION['user_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if ($_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
    $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
    include "dashboard.php";
    ?>
            <title>MAP Student</title>
            <script language="javascript" src="function.js" type="text/javascript"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
            <style>
                .cortex {
                    padding: 20px;
                    max-width: 1300px;
                    margin: auto;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background-color: #f4f6f9;
                }

                .content-wrapper {
                    background: #fff;
                    padding: 25px 30px;
                    border-radius: 12px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                }

                h3.page-title {
                    font-size: 26px;
                    font-weight: 700;
                    color: #333;
                    margin-bottom: 20px;
                }

                /* ---------- Form Styling ---------- */
                .form-label {
                    font-weight: 600;
                    margin-bottom: 5px;
                    color: #555;
                }

                .form-control {
                    padding: 10px 12px;
                    font-size: 15px;
                    border-radius: 8px;
                    border: 1px solid #ccc;
                    transition: 0.3s;
                }

                .form-control:focus {
                    border-color: #4CAF50;
                    box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
                    outline: none;
                }

                .btn {
                    padding: 10px 22px;
                    border-radius: 8px;
                    font-size: 15px;
                    cursor: pointer;
                    transition: 0.3s;
                }

                .btn-success:hover {
                    background-color: #45a049;
                }

                .btn-primary:hover {
                    background-color: #0056b3;
                }

                .btn-warning:hover {
                    background-color: #e6a300;
                }

                /* ---------- Table Styling ---------- */
                table.dataTable {
                    border-collapse: separate !important;
                    border-spacing: 0 8px;
                    width: 100% !important;
                }

                table.dataTable thead th {
                    background-color: #4CAF50;
                    color: #fff;
                    border: none;
                    padding: 12px 10px;
                }

                table.dataTable tbody tr {
                    background-color: #fdfdfd;
                    border-radius: 10px;
                }

                table.dataTable tbody tr:hover {
                    background-color: #e6f7ff;
                    transition: 0.3s;
                }

                table.dataTable tbody td {
                    padding: 10px;
                    vertical-align: middle;
                }

                .checkbox {
                    transform: scale(1.3);
                    cursor: pointer;
                }

                .table-responsive {
                    margin-top: 25px;
                    overflow-x: auto;
                }

                /* ---------- Responsive Form Layout ---------- */
                @media screen and (max-width: 991px) {
                    .content-wrapper {
                        padding: 20px;
                    }

                    .btn {
                        width: 100%;
                        margin-bottom: 10px;
                    }
                }

                /* ---------- Hover effect for select ---------- */
                select.form-control:hover {
                    border-color: #4CAF50;
                }
            </style>
            <div class="main-panel">
                <div class="cortex">
                    <div class="content-wrapper">

                        <!-- Page Header -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h3 class="page-title">MAP Student</h3>
                            </div>
                        </div>

                        <!-- Filter Form -->
                        <form action="#" method="post" class="row g-3" style="text-align: left;">
                            <div class="col-md-3">
                                <label for="exam_id" class="form-label">Select Exam Id</label>
                                <select class="form-control" name="exam" id="exam_id" onchange="run()">
                                    <option value="">Select One</option>
                                <?php
                                $sql = "SELECT * FROM exam_link WHERE v_lock = 'v' AND TIMESTAMP(examdate, starttime) > NOW() ORDER BY examdate ASC, starttime ASC;";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if ($data) {
                                    foreach ($data as $row) {
                                        $examid = $row['examid'];
                                        ?>
                                            <option value="<?= $examid ?>"><?= $examid ?></option>
                                <?php }
                                } ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="exam_Type" class="form-label">Exam Type</label>
                                <select class="form-control" name="type" id="exam_Type" disabled onchange="run1()">
                                    <option value="">Select One</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="stream" class="form-label">Select Stream</label>
                                <select class="form-control" name="dept" id="stream">
                                    <option value="">Select One</option>
                                <?php
                                $sql = "SELECT DISTINCT dept FROM tab_userprof WHERE v_lock='v' AND user_type='student'";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if ($data) {
                                    foreach ($data as $row) {
                                        $dept = $row['dept'];
                                        ?>
                                            <option value="<?= $dept ?>"><?= $dept ?></option>
                                <?php }
                                } ?>
                                    <option value="All">All</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="Admyear" class="form-label">Select Year</label>
                                <select class="form-control" name="admyr" id="Admyear">
                                    <option value="">Select One</option>
                                <?php
                                $sql = "SELECT DISTINCT admission_year FROM tab_userprof WHERE v_lock='v' AND user_type='student'";
                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                if ($data) {
                                    foreach ($data as $row) {
                                        $year = $row['admission_year'];
                                        ?>
                                            <option value="<?= $year ?>"><?= $year ?></option>
                                <?php }
                                } ?>
                                    <option value="All">All</option>
                                </select>
                            </div>

                            <input type="hidden" id="Temp_exam_id" />
                            <input type="hidden" id="ex_type" name="test_type" />

                            <div class="col-12 mt-2">
                                <input type="submit" class="btn btn-success" name="fetch_rect" value="Get Record">
                                <input type="button" class="btn btn-primary" value="Cancel" onclick="window.location.reload();">
                            </div>
                        </form>

                        <!-- Students Table -->
                        <div id="student">
                            <div class="table-responsive">
                                <form method="post" onsubmit="return false;">
                                    <input type="submit" class="btn btn-warning mb-2" name="save_student" id="submit_button"
                                        value="Save">
                                    <table id="tab_record" class="table table-striped table-bordered tab_stu_rec">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="select_all"></th>
                                                <th>University Roll</th>
                                                <th>Name</th>
                                                <th>Dept</th>
                                                <th>Batch</th>
                                                <th>Email</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        if (isset($_POST['fetch_rect'])) {
                                            $examid = $_POST['exam'];
                                            $syear = $_POST['admyr'];
                                            $sdept = $_POST['dept'];
                                            $_SESSION['examid'] = $examid;
                                            $_SESSION["E_Type"] = $_POST['test_type'];

                                            $checked_arr = array();
                                            $rs = $conn->query("SELECT * FROM test_link WHERE examid='$examid'")->fetchAll(PDO::FETCH_BOTH);
                                            foreach ($rs as $row) {
                                                $checked_arr[] = $row['studentid'];
                                            }

                                            $sql = "SELECT b.*, GROUP_CONCAT(a.cname) as categories FROM category_student a INNER JOIN tab_userprof b ON a.sid = b.email WHERE b.v_lock='v' AND b.user_type='student'";

                                            $params = [];
                                            if ($syear != 'All' && !empty($syear)) {
                                                $sql .= " AND b.admission_year = :syear";
                                                $params[':syear'] = $syear;
                                            }
                                            if ($sdept != 'All' && !empty($sdept)) {
                                                $sql .= " AND b.dept = :sdept";
                                                $params[':sdept'] = $sdept;
                                            }

                                            $sql .= " GROUP BY b.email";  // ensures one row per student
                                    
                                            $stmt = $conn->prepare($sql);
                                            $stmt->execute($params);
                                            $data = $stmt->fetchAll(PDO::FETCH_BOTH);


                                            foreach ($data as $row) {
                                                $checked = in_array($row['email'], $checked_arr) ? "checked" : "";
                                                ?>
                                                    <tr>
                                                        <td><input type="checkbox" class="checkbox" name="sample[]"
                                                                value="<?= $row['email'] ?>" <?= $checked ?>></td>
                                                        <td><?= $row['uniroll'] ?></td>
                                                        <td><?= $row['name'] ?></td>
                                                        <td><?= $row['dept'] ?></td>
                                                        <td><?= $row['admission_year'] ?></td>
                                                        <td><?= $row['email'] ?></td>
                                                    </tr>
                                        <?php }
                                        } ?>
                                        </tbody>
                                    </table>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

        <?php include "footer.php"; ?>
            </div>

            <!-- Optional: Smooth Scroll to Table -->
            <script>
                window.addEventListener('pageshow', function (event) {
                    if (event.persisted) {
                        // Page loaded from bfcache, force a server-side check
                        window.location.reload();
                    }
                });
                
                function run() {
                    var exam = document.getElementById("exam_id").value;
                    document.getElementById("Temp_exam_id").value = document.getElementById("exam_id").value;
                    document.getElementById("exam_Type").disabled = false;
                    $(document).ready(function () {
                        var Temp_exam_id = $('#Temp_exam_id').val();
                        if (Temp_exam_id != '') {
                            $.ajax({
                                type: 'POST',
                                url: 'ajaxDataTestType.php',
                                data: 'exam_id=' + Temp_exam_id,
                                success: function (html) {
                                    $('#exam_Type').html(html);
                                }
                            });
                        } else {
                            $('#exam_Type').html('<option value="">Select None</option>');
                        }
                    });
                }

                function run1() {
                    document.getElementById("ex_type").value = document.getElementById("exam_Type").value;
                }

                $(document).ready(function () {
                    const table = new DataTable('.tab_stu_rec', {
                        "columnDefs": [{
                            "orderable": false,
                            "targets": [0]
                        }]
                    });

                    $('#select_all').on('click', function () {
                        let isChecked = this.checked;

                        table.rows({
                            search: 'applied'
                        }).every(function () {
                            $(this.node()).find('.checkbox').prop('checked', isChecked);
                        });
                    });

                    $('#tab_record').on('change', '.checkbox', function () {
                        var totalCheckboxes = table.$('.checkbox').length;
                        var checkedCheckboxes = table.$('.checkbox:checked').length;

                        $('#select_all').prop('checked', totalCheckboxes === checkedCheckboxes);
                    });

                    $('#submit_button').on('click', function () {
                        var selectedData = [];

                        table.rows({
                            search: 'applied'
                        }).every(function () {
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

                        selectedData.forEach(function (item, index) {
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
                            success: function (response) {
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
                            error: function (msg) {
                                alert("URL : " + this.url + '  has got an error with a status text : ' + msg.statusText + '  and status code :  ' + msg.status + ' along with a response text : ' + msg.responseText);
                                return false;
                            }
                        });
                    });
                });
            </script>

    <?php
}
