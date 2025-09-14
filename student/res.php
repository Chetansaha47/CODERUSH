<?php
session_start();
if (!isset($_SESSION['email'])) {
	header("location:index.php");
}
include "connection.php";
include "dashboard.php";
include "calTime.php";
$student_id = $_SESSION['email'];

if ($_SESSION['marks'] == "off") {
	header("location: question_each.php?Qno=0");
}
$studentname = $_SESSION['email'];
?>

<br>
<title>Result Test</title>
<!-- partial -->
<div class="main-panel">
	<div class="content-wrapper">
		<!-- Page Title Header Starts-->
		<div class="row page-title-header">
			<div class="col-12">
				<div class="page-header">
					<h4 class="page-title">Result Dashboard</h4>

				</div>
				<table id="tab_record" class="table">
					<thead class="thead-dark">
						<tr>
							<th scope="col">Exam Code</th>
							<th scope="col">Test Code</th>
							<th scope="col">Total Questions</th>
							<th scope="col">Right Answer</th>
							<th scope="col">Wrong Answer</th>
							<th scope="col">Skip Questions</th>
							<th scope="col">Exam Date</th>
							<th scope="col">Submission Time</th>
							<th scope="col">Marks</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>

			<script>
				//document.addEventListener('contextmenu', event => event.preventDefault());
				document.onkeydown = function (e) {
					return false;
				}
				window.history.forward();
				function noBack() {
					window.history.forward();
				}
				const table = new DataTable("#tab_record");
			</script>
		</div>
	</div>
</div>
</div>
<div>
	<div>
	</div>
	<?php include "footer.php" ?>


