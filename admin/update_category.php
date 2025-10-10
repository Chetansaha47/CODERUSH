<?php
session_start();
if (!isset($_SESSION['user_type'])) {
    header('Location: ' . $_SESSION['base_url'] . 'student/index.php');
    exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
    header("Location: " . $_SESSION['base_url'] . "student/container.php");
    exit();
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
    header("Location: " . $_SESSION['base_url'] . "container.php");
    exit();
} else {
    include("dashboard.php");
    include_once "connection.php";

    // Update logic
    if (isset($_POST['update'])) {
        $C_ID = $_POST['C_ID'];
        $C_NAME = $_POST['C_NAME'];
        $Description = $_POST['Description'];
        $put_date = $_SESSION['date'];
        $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
        $put_time = $put_time->format("H:i:s A");

        $sql = "UPDATE tab_category SET C_NAME=:C_NAME, Description=:Description, put_date=:put_date, put_time=:put_time WHERE C_ID=:C_ID";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':C_ID', $C_ID);
        $stmt->bindParam(':C_NAME', $C_NAME);
        $stmt->bindParam(':Description', $Description);
        $stmt->bindParam(':put_date', $put_date);
        $stmt->bindParam(':put_time', $put_time);
        $stmt->execute();

        // Use JavaScript to reload the page after update
        echo "<script>alert('Category updated successfully!'); window.location.href = 'update_category.php';</script>";
        exit();
    }

    // Fetch all categories for the table
    $sql = "SELECT * FROM tab_category WHERE v_type='v'";
    $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
?>
    <title>Update Category</title>
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row page-title-header">
                <div class="col-12">
                    <div class="page-header">
                        <h4 class="page-title">Update Category</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Category Update Form</h4>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="update_category_table">
                                    <thead>
                                        <tr>
                                            <th>C ID</th>
                                            <th>Category</th>
                                            <th>Description</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($data as $row) { ?>
                                            <tr>
                                                <form method="post">
                                                    <td>
                                                        <input type="text" class="form-control" name="C_ID" value="<?php echo $row['C_ID']; ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control" name="C_NAME" value="<?php echo $row['C_NAME']; ?>">
                                                    </td>
                                                    <td>
                                                        <textarea class="form-control" name="Description"><?php echo $row['Description']; ?></textarea>
                                                    </td>
                                                    <td><?php echo $row['put_date']; ?></td>
                                                    <td><?php echo $row['put_time']; ?></td>
                                                    <td>
                                                        <button type="submit" class="btn btn-primary" name="update">Update</button>
                                                    </td>
                                                </form>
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
        let table = new DataTable('#update_category_table', {
            // options
        });
    </script>
<?php
   
}
?>
