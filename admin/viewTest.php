<?php
session_start();
if( !isset($_SESSION['u_type']) ) {
    header($_SESSION['base_url'] . 'student/index.php');
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if ($_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  header("location:" . $_SESSION['base_url'] . "container.php");
} else {
	include("connection.php");
?>

	<title>Test Report</title>
	<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
	<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

	<?php
	include 'dashboard.php';
	?>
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
				<form action="" method="post" enctype="multipart/form-data">
					<!--<p style="font-size:20px; color:blue;">Exam Record</p>-->

					<?php
					$qry1 = "select * from exam_link";
					$rs = $conn->query($qry1);
					?>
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
												while ($row = $rs->fetch(PDO::FETCH_ASSOC)) {
												?>
													<tr>
														<td><?php echo $row['examid']; ?></td>
														<td><?php echo $row['noquestions']; ?></td>
														<td><?php echo $row['description']; ?></td>
														<td><?php echo $row['description']; ?></td>
														<td><?php echo $row['examdate']; ?></td>
														<td><?php echo $row['starttime']; ?></td>
														<td><?php echo $row['endtime']; ?></td>
														<td><?php echo $row['buffertime']; ?></td>
														<td><?php echo $row['duration']; ?></td>

														<td><button type="submit" class="btn btn-success">Edit</button>
															<button type="button" class="btn btn-danger" id="delTest" onclick="deleteTest('<?php echo $row['examid']; ?>');">Delete</button>
														</td>
													</tr>
												<?php
												}
												?>

											</tbody>
										</table>
				</form>
			</div>
		</div>
	</div>
	</div>
	</div>

	</div><!-- /#wrapper -->
	<script>
		function deleteTest(examid) {
			//var data = document.getElementById("delTest").value;
			var data = examid;
			//alert(data);
			window.location.href = "editDeleteTest.php?examid=" + data;
		}
	</script>
	</div>
	</div>
	</div>
	</div>

<?php include("footer.php");
} ?>