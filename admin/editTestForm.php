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

    // Fetch test details
    if (isset($_GET['examid'])) {
        $examid = $_GET['examid'];
        $query = "SELECT * FROM exam_link WHERE examid = :examid";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':examid', $examid);
        $stmt->execute();
        $test = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        header("location:viewTest.php");
        exit();
    }

    // Update test details
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $examid = $_POST['examid'];
        $noquestions = $_POST['noquestions'];
        $description = $_POST['description'];
        $examdate = $_POST['examdate'];
        $starttime = $_POST['starttime'];
        $endtime = $_POST['endtime'];
        $buffertime = $_POST['buffertime'];
        $duration = $_POST['duration'];

        $query = "UPDATE exam_link SET noquestions = :noquestions, description = :description, examdate = :examdate, starttime = :starttime, endtime = :endtime, buffertime = :buffertime, duration = :duration WHERE examid = :examid";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':noquestions', $noquestions);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':examdate', $examdate);
        $stmt->bindParam(':starttime', $starttime);
        $stmt->bindParam(':endtime', $endtime);
        $stmt->bindParam(':buffertime', $buffertime);
        $stmt->bindParam(':duration', $duration);
        $stmt->bindParam(':examid', $examid);
        $stmt->execute();

        header("location:viewTest.php");
        exit();
    }
    ?>
        <?php
        include 'dashboard.php';
        ?>
            <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet">
            <title>Edit Exam Details</title>
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row page-title-header">
                        <div class="col-12">
                            <div class="page-header">
                                <h4 class="page-title">Edit Test</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <form method="post">
                            <input type="hidden" name="examid" value="<?= htmlspecialchars($test['examid']) ?>">
                            <div class="form-group">
                                <label>Exam Code</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($test['examid']) ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Total Questions</label>
                                <input type="number" class="form-control" name="noquestions"
                                    value="<?= htmlspecialchars($test['noquestions']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <input type="text" class="form-control" name="description"
                                    value="<?= htmlspecialchars($test['description']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Exam Date</label>
                                <input type="date" class="form-control" name="examdate"
                                    value="<?= htmlspecialchars($test['examdate']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Start Time</label>
                                <input type="time" class="form-control" name="starttime"
                                    value="<?= htmlspecialchars($test['starttime']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>End Time</label>
                                <input type="time" class="form-control" name="endtime" value="<?= htmlspecialchars($test['endtime']) ?>"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Buffer Time</label>
                                <input type="number" class="form-control" name="buffertime"
                                    value="<?= htmlspecialchars($test['buffertime']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Duration (Minutes)</label>
                                <input type="number" class="form-control" name="duration"
                                    value="<?= htmlspecialchars($test['duration']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="viewTest.php" class="btn btn-default">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
            </div>
</div>
</div>



    <?php
    include 'footer.php';
}

?>