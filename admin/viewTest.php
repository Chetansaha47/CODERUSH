<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}
include("connection.php");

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
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <?php include 'dashboard.php'; ?>
    <title>Examination Management</title>
    <div class="main-panel">
        <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
                <div class="col-12">
                    <div class="page-header">
                        <h4 class="page-title">View Test Examination</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table id="tab_record" class="table">
                                    <thead class="thead-dark">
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
                                        $qry1 = "SELECT * FROM exam_link";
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
                                                    <a href="editTestForm.php?examid=<?php echo $row['examid']; ?>" class="btn btn-success">Edit</a>
                                                    <button type="button" class="btn btn-danger" onclick="deleteTest('<?php echo $row['examid']; ?>')">Delete</button>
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
    <script>
        function deleteTest(examid) {
            if (confirm('Are you sure you want to delete this test?')) {
                $.ajax({
                    url: 'viewTest.php?action=delete&examid=' + examid,
                    type: 'GET',
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.status === 'success') {
                            alert('Test deleted successfully!');
                            location.reload(); // Refresh the page after successful deletion
                        } else {
                            alert('Error deleting test: ' + result.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error deleting test: ' + error);
                    }
                });
            }
        }
    </script>
    <?php include("footer.php"); ?>
