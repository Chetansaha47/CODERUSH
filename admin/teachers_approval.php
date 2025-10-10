<?php session_start();
include_once "connection.php";
if (!isset($_SESSION['user_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
    header("location:" . $_SESSION['base_url'] . "container.php");
} else {
    include "dashboard.php";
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
                                                                        class="btn btn-info btn-sm viewBtn"
                                                                        data-id="<?php echo $row['req_id']; ?>">View</a>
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
                <!-- Teacher Request Modal -->
                <div class="modal fade" id="teacherModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Teacher Request Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <form id="teacherForm">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Name</label>
                                            <input type="text" class="form-control" id="name" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Email</label>
                                            <input type="email" class="form-control" id="email" disabled>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Department</label>
                                            <input type="text" class="form-control" id="dept" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Admission Year</label>
                                            <input type="text" class="form-control" id="admission_year" disabled>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>College - ID</label>
                                            <input type="text" class="form-control" id="classroll" disabled>
                                        </div>
                                    </div>
                                    <input type="text" id="req_id_m" name="req_id_m" style="display:none;">

                                </form>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-success" id="approveBtn"
                                    onclick="teacher_action(1, <?= $_SESSION['req_id']; ?>, 2);">Approve</button>
                                <button type="button" class="btn btn-danger" id="rejectBtn"
                                    onclick="teacher_action(2, <?= $_SESSION['req_id']; ?>, 2);">Reject</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            </div>
            </div>
            </div>

            <script>

                window.addEventListener('pageshow', function (event) {
                    if (event.persisted) {
                        // Page loaded from bfcache, force a server-side check
                        window.location.reload();
                    }
                });

                $(document).on("click", ".viewBtn", function () {
                    var reqId = $(this).data("id");

                    $.ajax({
                        url: "<?= $_SESSION['base_url']; ?>admin/Controller/MainController.php",
                        type: "POST",
                        data: { req_id: reqId, functionName: '3' },
                        dataType: "json",
                        success: function (data) {
                            $("#name").val(data.name);
                            $("#email").val(data.email);
                            $("#dept").val(data.dept);
                            $("#admission_year").val(data.admission_year);
                            $("#classroll").val(data.classroll);
                            $("#req_id_m").val(data.req_id);

                            $("#teacherModal").modal("show");
                        }
                    });
                });

                new DataTable(document.getElementById('teachers_approval_frm'));

                function teacher_action(action, req_id, from = 1) {

                    if (action == 1) {
                        swal({
                            title: "Are you sure?",
                            text: "You are about to approve Teacher [ ID " + req_id + " ]",
                            icon: "warning",
                            buttons: true,
                            dangerMode: false
                        }).then((willApprove) => {
                            if (willApprove) {
                                $.ajax({
                                    type: "POST",
                                    url: "<?= $_SESSION['base_url'] ?>admin/Controller/MainController.php",
                                    data: { 'type': action, 'req_id': req_id, 'functionName': '2' },
                                    success: function (response) {
                                        if (response == 1) {

                                            swal({
                                                title: "Approved!",
                                                text: "Teacher [ ID " + req_id + " ] Approved Successfully.",
                                                icon: "success",
                                                button: "OK",
                                            }).then(() => {
                                                if (from == 1) {
                                                    $("#row_mem" + req_id).fadeOut("slow");
                                                } else {
                                                    window.location.reload();
                                                }
                                            });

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
                                    }, error: function (response, msg, error) {
                                        // alert(error);
                                        swal('Error!', 'Error Occurred. Please Try Again.', 'error');
                                        return false;
                                    }
                                });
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
                                        swal({
                                            title: "Rejected!",
                                            text: "Teacher [ ID " + req_id + " ] Rejected Successfully.",
                                            icon: "success",
                                            button: "OK",
                                        }).then(() => {
                                            if (from == 1) {
                                                $("#row_mem" + req_id).fadeOut("slow");
                                            } else {
                                                window.location.reload();
                                            }
                                        });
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