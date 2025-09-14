<?php if( !isset($_SESSION['u_type']) ) {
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


    <div class="container mt-5">
        <h2 class="mb-4">Teachers Approval Requests</h2>
        <table id="approvalTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Email</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Example static rows, replace with PHP loop for dynamic data -->
                <tr>
                    <td>1</td>
                    <td>teacher1@example.com</td>
                    <td>2024-06-01 10:30</td>
                    <td>
                        <button class="btn btn-success btn-sm">Approve</button>
                        <button class="btn btn-danger btn-sm">Reject</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>teacher2@example.com</td>
                    <td>2024-06-02 11:15</td>
                    <td>
                        <button class="btn btn-success btn-sm">Approve</button>
                        <button class="btn btn-danger btn-sm">Reject</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            $('#approvalTable').DataTable();
        });
    </script>
<?php } ?>
