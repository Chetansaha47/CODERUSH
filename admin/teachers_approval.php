<?php session_start();
if (!isset($_SESSION['u_type'])) {
    header('http://localhost/student/index.php');
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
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
            </script>

    <?php include "footer.php";
} ?>