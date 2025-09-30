<?php session_start();
if (!isset($_SESSION['u_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
    header("location:" . $_SESSION['base_url'] . "container.php");
} else {
    include "dashboard.php";
    include "connection.php";
    ?>

            <title>Teachers Approval</title>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row page-title-header">
                        <div class="col-12">
                            <div class="page-header">
                                <h4 class="page-title">Teacher Request Approval</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <form class="forms-sample">
                                    <div class="form-group">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="teachers_approval_frm">
                                                <thead>
                                                    <tr>
                                                        <th>Request ID</th>
                                                        <th>Email</th>
                                                        <th>Name</th>
                                                        <th>Date</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $sql = "SELECT * FROM teacher_profile_req where v_lock='t' and user_type='teacher' order by req_id desc";
                                                $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                                if ($data > 0) {
                                                    foreach ($data as $row) {
                                                        $req_id = $row['req_id'];
                                                        $email = $row['email'];
                                                        $name = $row['name'];
                                                        $date = $row['requested_time'];
                                                        ?>
                                                            <tr id="row_mem<?php echo $req_id; ?>">
                                                                <td><?php echo $req_id; ?></td>
                                                                <td><?php echo $email; ?></td>
                                                                <td><?php echo $name; ?></td>
                                                                <td><?php echo $date; ?></td>
                                                                <td>
                                                                    <a href="javascript:void(0);" onclick="return false;"
                                                                        class="btn btn-info btn-sm">View</a>
                                                                    <a href="javascript:void(0);"
                                                                        onclick="teacher_action(1, <?= $req_id ?>);"
                                                                        class="btn btn-success btn-sm">Approve</a>
                                                                    <a href="javascript:void(0);"
                                                                        onclick="teacher_action(2, <?= $req_id ?>);"
                                                                        class="btn btn-danger btn-sm">Reject</a>
                                                                </td>
                                                            </tr>
                                                    <?php
                                                    }
                                                }
                                                ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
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
                new DataTable(document.getElementById('teachers_approval_frm'));

                function teacher_action(action, req_id) {
                    if (action == 1) {
                        $.ajax({
                            type: "POST",
                            url: "<?= $_SESSION['base_url'] ?>admin/Controller/MainController.php",
                            data: { 'type': action, 'req_id': req_id, functionName: '2' },
                            success: function (response) {
                                if (response == 1) {
                                    swal('Approved!', "Teacher [ ID " + req_id + " ] Approved Successfully.", 'success');
                                    // location.reload();
                                    $("#row_mem" + req_id).fadeOut('slow');
                                } else if (response == -1) {
                                    swal('Error!', 'User Doesnot Exists with this Email. Please Try Again.', 'error');
                                    return false;
                                } else if (response == -3) {
                                    swal('Error!', 'Data not retrived!. Please Try Again.', 'error');
                                    return false;
                                } else if (response == -4) {
                                    swal('Error!', 'Something Went Wrong. Please Try Again.', 'error');
                                    return false;
                                } else if (response == -5) {
                                    swal('Error!', 'Email Already Registered. Please Try Again.', 'error');
                                    return false;
                                } else if (response == -6) {
                                    swal('Error!', 'Invalid data sent to the server. Please Try Again.', 'error');
                                    return false;
                                } else {
                                    swal('Error!', 'Error Occurred. Please Try Again.', 'error');
                                    return false;
                                }
                            },
                            error: function (response, msg, error) {
                                alert(error); return false;
                                swal('Error!', 'Error Occurred. Please Try Again.', 'error');
                                return false;
                            }
                        });
                    } else if (action == 2) {
                        // Reject action can be handled here if needed

                        if (confirm("Are you sure you want to reject this request [ ID - " + req_id + " ] ? ")) {
                            $.ajax({
                                type: "POST",
                                url: "<?= $_SESSION['base_url'] ?>admin/Controller/MainController.php",
                                data: { 'type': action, 'req_id': req_id, functionName: '2' },
                                success: function (response) {
                                    if (response == 1) {
                                        swal('Rejected!', "Teacher [ ID " + req_id + " ] Rejected Successfully.", 'success');
                                        // location.reload();
                                        $("#row_mem" + req_id).fadeOut('slow');
                                    } else if (response == -1) {
                                        swal('Error!', 'User Doesnot Exists with this Email. Please Try Again.', 'error');
                                        return false;
                                    } else if (response == -3) {
                                        swal('Error!', 'Data not retrived!. Please Try Again.', 'error');
                                        return false;
                                    } else if (response == -4) {
                                        swal('Error!', 'Something Went Wrong. Please Try Again.', 'error');
                                        return false;
                                    } else if (response == -6) {
                                        swal('Error!', 'Invalid data sent to the server. Please Try Again.', 'error');
                                        return false;
                                    } else {
                                        swal('Error!', 'Error Occurred. Please Try Again.', 'error');
                                        return false;
                                    }
                                },
                                error: function (response, msg, error) {
                                    alert(error); return false;
                                    swal('Error!', 'Error Occurred. Please Try Again.', 'error');
                                    return false;
                                }
                            });
                        } else {
                            return false;
                        }
                    } else {
                        swal('Error!', 'Invalid Action. Please Try Again.', 'error');
                        return false;
                    }
                }
            </script>

    <?php include "footer.php";
} ?>