<?php
include_once "connection.php";
session_start();
if( !isset($_SESSION['user_type']) ) {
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
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['Q_ID'])) {
        $Q_ID = $_GET['Q_ID'];
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        try {
            $qry1 = "DELETE FROM tab_mcq WHERE Q_ID = :Q_ID";
            $stmt = $conn->prepare($qry1);
            $stmt->bindParam(':Q_ID', $Q_ID, PDO::PARAM_STR);
            $stmt->execute();
            ob_end_clean();
            header("location:select-question.php?category=" . $category . "&button=1");
            exit();
        } catch (PDOException $e) {
            die("Error deleting question: " . $e->getMessage());
        }
    }
?>
    <title>Student Management</title>
    <div class="main-panel">
        <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
                <div class="col-12">
                    <div class="page-header">
                        <h4 class="page-title">List of Questions</h4>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xs-2">
                            <form action="" method="post">
                                <label style="font-size:20px; color:blue;">Select Category</label>
                                <span class="input-group-append" allign="right">
                                    <select class="form-control" name="category" onchange="document.getElementById('text_content').value=this.options[this.selectedIndex].text">
                                        <option>Select One</option>
                                        <?php
                                        $sql = "SELECT * FROM tab_category where v_type='v'";
                                        $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                        if ($data > 0) {
                                            foreach ($data as $row) {
                                                $category = $row['C_NAME'];
                                                $id = $row['C_ID'];
                                        ?>
                                                <option value="<?php echo $id; ?>"><?php echo $category; ?> </option>
                                        <?php }
                                        } ?>
                                    </select>
                                    <input type="submit" class="btn btn-success" name="button"></span>
                                <input type="hidden" name="test_text" id="text_content" value="" />
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Question No</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Name of the Question</th>
                                                <th scope="col">Opt 1</th>
                                                <th scope="col">Opt 2</th>
                                                <th scope="col">Opt 3</th>
                                                <th scope="col">Opt 4</th>
                                                <th scope="col">Answer</th>
                                                <th scope="col">Delete</th>
                                                <th scope="col">Edit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_POST['category']) && isset($_POST['button'])) {
                                                $cat = $_POST['category'];
                                                $sel = "SELECT * FROM tab_mcq where c_id=:cat and v_lock='v'";
                                                $stmt = $conn->prepare($sel);
                                                $stmt->bindParam(':cat', $cat, PDO::PARAM_STR);
                                                $stmt->execute();
                                                $data = $stmt->fetchAll(PDO::FETCH_BOTH);
                                                $count = count($data);
                                                echo "<h4 class='page-title'>Total No of Questions: $count</h4>";
                                                if ($count > 0) {
                                                    $i = 1;
                                                    foreach ($data as $row) {
                                            ?>
                                                        <tr>
                                                            <td><?php echo $i++; ?></td>
                                                            <td><?php echo $_POST['test_text']; ?></td>
                                                            <td><?php echo $row['Question']; ?></td>
                                                            <td><?php echo $row['ANS1']; ?></td>
                                                            <td><?php echo $row['ANS2']; ?></td>
                                                            <td><?php echo $row['ANS3']; ?></td>
                                                            <td><?php echo $row['ANS4']; ?></td>
                                                            <td><?php echo $row['CORRECT']; ?></td>
                                                            <td><a onclick="return confirm('Are You Sure');" href="?action=delete&Q_ID=<?php echo $row['Q_ID']; ?>&category=<?php echo $cat; ?>" class="btn btn-danger">Delete</a></td>
                                                            <td><a href="editq.php?Q_ID=<?php echo $row['Q_ID']; ?>" class="btn btn-success">Update</a></td>
                                                        </tr>
                                            <?php }
                                                }
                                            } ?>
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
        let table = new DataTable('.table', {
            // options
        });
    </script>
<?php } ?>
