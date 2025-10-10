<?php
session_start();
include_once "connection.php";
if (!isset($_SESSION['user_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
    $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {


    include 'dashboard.php';

    // Handle delete request via AJAX
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['examid'])) {
        $examid = $_GET['examid'];
        try {
            $qry1 = "DELETE FROM exam_link WHERE examid = :examid";
            $stmt = $conn->prepare($qry1);
            $stmt->bindParam(':examid', $examid, PDO::PARAM_STR);
            $stmt->execute();
            echo json_encode(['status' => 'success']);
            exit();
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit();
        }
    }
    ?>
        <title>Test Report</title>
        <style>
            .page-header {
                padding-bottom: 9px;
                margin: 40px 0 20px;
                border-bottom: 1px solid #eee;
            }

            .panel {
                border-radius: 0;
                box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
            }

            .table>tbody>tr>td {
                vertical-align: middle;
            }

            .btn-group-sm>.btn+.btn {
                margin-left: 5px;
            }
        </style>
        <div class="main-panel">
            <div class="container-fluid">
                <div class="row page-title-header">
                    <div class="col-12">
                        <div class="page-header">
                            <h4 class="page-title">View Test Examination</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="form-group">
                                <div class="table-responsive">
                                    <table id="tab_record" class="table table-striped table-bordered table-hover">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th scope="col">Exam Code</th>
                                                <th scope="col">Total Questions</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Exam Date</th>
                                                <th scope="col">Start Time</th>
                                                <th scope="col">End Time</th>
                                                <th scope="col">Buffer Time</th>
                                                <th scope="col">Duration (Minutes)</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $qry1 = "SELECT * FROM exam_link ORDER BY examdate DESC, starttime DESC;";
                                        $rs = $conn->query($qry1);
                                        while ($row = $rs->fetch(PDO::FETCH_ASSOC)) {
                                            ?>
                                                <tr id="row_<?php echo $row['examid']; ?>">
                                                    <td><?php echo htmlspecialchars($row['examid']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['noquestions']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['examdate']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['starttime']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['endtime']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['buffertime']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['duration']); ?></td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="editTestForm.php?examid=<?php echo $row['examid']; ?>"
                                                                class="btn btn-success">Edit</a>
                                                            <button type="button" class="btn btn-danger"
                                                                onclick="deleteTest('<?php echo $row['examid']; ?>')">Delete</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                    <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <script>
            function deleteTest(examid) {
                if (confirm('Are you sure you want to delete this test?')) {
                    $.ajax({
                        url: 'viewTest.php?action=delete&examid=' + examid,
                        type: 'GET',
                        success: function (response) {
                            var result = JSON.parse(response);
                            if (result.status === 'success') {
                                alert('Test deleted successfully!');
                                $('#row_' + examid).remove();
                            } else {
                                alert('Error deleting test: ' + result.message);
                            }
                        },
                        error: function (xhr, status, error) {
                            alert('Error deleting test: ' + error);
                        }
                    });
                }
            }
        </script>
<?php include "footer.php";
}
; ?>