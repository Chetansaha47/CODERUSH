<?php
session_start();
if (!isset($_SESSION['email'])) {
	header("location:index.php");
}
include "connection.php";
include "dashboard.php";
include "calTime.php";
$student_id = $_SESSION['email'];

if (isset($_SESSION['examid']) && !empty($_SESSION['examid'])) {
	header("location: ".$_SESSION['base_url']."student/question_each.php?Qno=".base64_encode(0)); die;
}
$sid = $_SESSION['email'];

// print_r($_SESSION); die;	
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
						<?php 
							$sql = "SELECT * FROM `exam_result` WHERE studentid = '$sid' ORDER BY `examdate` DESC, `submission_time` DESC;";

							try{
								$stmt = $conn->query($sql);

								$res = $stmt->fetchAll(PDO::FETCH_ASSOC);

								foreach($res as $row){

									?>

									<tr>
										<td><?= $row['examcode']; ?></td>
										<td><?= $row['testcode']; ?></td>
										<td><?= $row['total_questions']; ?></td>
										<td><?= $row['right_answer']; ?></td>
										<td><?= $row['wrong_answer']; ?></td>
										<td><?= $row['skip_question']; ?></td>
										<td><?= $row['examdate']; ?></td>
										<td><?= $row['submission_time']; ?></td>
										<td><?= $row['marks']; ?></td>
									</tr>

									<?php

								}

							} catch(PDOException $e){
								echo 'ERROR _ A - '. $e->getMessage();
							}

						?>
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
				const table = new DataTable("#tab_record",{
					order : []
				});
				
				localStorage.clear();
			</script>
		</div>
	</div>
	
	<?php include "footer.php" ?>
</div>
</div>
<div>
	<div>
	</div>


