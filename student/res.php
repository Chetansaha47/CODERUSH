<?php
session_start();

if (isset($_SESSION['examid']) && !empty($_SESSION['examid']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] == "student") {
	header("location: " . $_SESSION['base_url'] . "student/question_each.php?Qno=" . base64_encode(0));
	die;
}


if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
	include_once "connection.php";
	include "dashboard.php";
	include "calTime.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
	header("location:" . $_SESSION['base_url'] . "teacher/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
	header("location:" . $_SESSION['base_url'] . "teacher/editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
	header("location:" . $_SESSION['base_url'] . "admin/container.php");
	exit();
} else {
	header("location:index.php");
	exit();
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
				<div class="table-responsive">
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
								<th scope="col">Result Status</th>
								<th scope="col">Analise Test</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$sql = "SELECT * FROM `exam_result` WHERE studentid = '$sid' ORDER BY `examdate` DESC, `submission_time` DESC;";

							try {
								$stmt = $conn->query($sql);

								$res = $stmt->fetchAll(PDO::FETCH_ASSOC);

								foreach ($res as $row) {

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
										<td><?= $row['marks']; ?>
										</td>
										<td>
											<?php
											switch ($row['status']) {
												case 1:
													// Blue badge for neutral/in-progress status
													echo '<span class="badge badge-primary p-2">Under Evaluation</span>';
													break;
												case 2:
													// Green badge for success status
													echo '<span class="badge badge-success p-2">Pass</span>';
													break;
												default:
													// Red badge for failed/error status
													echo '<span class="badge badge-danger p-2">Failed</span>';
													break;
											}
											?>
										</td>
										<td>
											<?php
											if ($row['is_abs'] == 1) {
												echo "<span class=\"badge badge-danger p-2\">ABSENT</span>";
											} else {
												?><button class="view-details-btn" data-examcode="<?= htmlspecialchars($row['examcode']); ?>"
													data-testcode="<?= htmlspecialchars($row['testcode']); ?>">
													View Details
												</button><?php
											}
											?>
										</td>
									</tr>

									<?php

								}

							} catch (PDOException $e) {
								echo 'ERROR _ A - ' . $e->getMessage();
							}

							?>
						</tbody>
					</table>
				</div>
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

				localStorage.clear();
			</script>
		</div>
	</div>
	<style>
		.view-details-btn {
			background-color: #007bff;
			color: white;
			border: none;
			padding: 5px 10px;
			font-size: 0.8rem;
			border-radius: 4px;
			cursor: pointer;
			transition: background-color 0.3s;
		}

		.view-details-btn:hover {
			background-color: #0056b3;
		}

		/* Custom Modal Styles */
		.modal-overlay {
			display: none;
			position: fixed;
			z-index: 1000;
			left: 0;
			top: 0;
			width: 100%;
			height: 100%;
			background-color: rgba(0, 0, 0, 0.6);
			justify-content: center;
			align-items: center;
		}

		.modal-content {
			background-color: #fefefe;
			padding: 30px;
			border-radius: 8px;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
			width: 90%;
			max-width: 1100px;
			max-height: 90vh;
			overflow-y: auto;
			position: relative;
		}

		.close-button {
			color: #aaa;
			position: absolute;
			top: 10px;
			right: 25px;
			font-size: 28px;
			font-weight: bold;
			cursor: pointer;
		}

		.close-button:hover {
			color: black;
		}

		/* Result Analysis Styles */
		#result-summary {
			display: flex;
			flex-wrap: wrap;
			gap: 20px;
			margin-bottom: 2rem;
		}

		.result-summary-card {
			flex: 1 1 200px;
			border-radius: 10px;
			text-align: center;
			padding: 20px;
			color: #fff;
		}

		.result-summary-card h6 {
			margin: 0 0 10px 0;
			font-size: 1rem;
			font-weight: 500;
		}

		.result-summary-card h1 {
			margin: 0;
			font-size: 2.5rem;
		}

		.bg-score {
			background-color: #30cb54ff;
		}

		.bg-percentage {
			background-color: #17a2b8;
		}

		.bg-correct {
			background-color: #b0e038ff;
		}

		.bg-incorrect {
			background-color: #dc3545;
		}

		.question-card {
			background-color: #fff;
			border: 1px solid #e0e0e0;
			border-radius: 8px;
			margin-bottom: 20px;
			padding: 25px;
		}

		.question-header {
			font-size: 1.1rem;
			font-weight: 600;
			margin-bottom: 15px;
		}

		/* NEW: Styles for the question image */
		.question-image {
			max-width: 100%;
			border-radius: 5px;
			margin: 10px 0 15px 0;
			border: 1px solid #ddd;
		}

		.question-image.hidden {
			display: none;
		}

		/* NEW: Styles for the code textarea */
		.code-display {
			width: 100%;
			background-color: #2d2d2d;
			color: #f8f8f2;
			font-family: monospace;
			padding: 15px;
			border-radius: 5px;
			border: 1px solid #444;
			min-height: 100px;
			margin-top: 15px;
			resize: vertical;
		}

		.option {
			padding: 15px;
			border: 1px solid #ced4da;
			border-radius: 5px;
			margin-bottom: 10px;
			position: relative;
		}

		.correct-option {
			background-color: #e9f7ef;
			border-color: #28a745;
			color: #155724;
		}

		.incorrect-option {
			background-color: #f8d7da;
			border-color: #dc3545;
			color: #721c24;
		}

		.student-choice {
			border: 2px solid #007bff;
		}

		.student-choice::after {
			content: '✔';
			position: absolute;
			right: 15px;
			font-size: 1.2rem;
			color: #007bff;
		}

		.answer-summary {
			margin-top: 20px;
			padding-top: 15px;
			border-top: 1px dashed #ced4da;
		}

		.answer-summary .correct {
			color: #28a745;
			font-weight: bold;
		}

		.answer-summary .incorrect {
			color: #dc3545;
			font-weight: bold;
		}
	</style>
	<div id="resultModal" class="modal-overlay">
		<div class="modal-content">
			<span class="close-button">&times;</span>
			<div class="modal-body">
				<div id="modal-header">
					<h3>Result Analysis</h3>
					<hr>
				</div>
				<div id="result-summary"></div>
				<div id="question-details-container">
					<h3>Detailed Analysis</h3>
					<hr>
					<div id="question-details"></div>
				</div>
			</div>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script>
		// Your existing DataTable script
		document.onkeydown = function (e) { return false; }
		window.history.forward();
		function noBack() { window.history.forward(); }
		const table = new DataTable("#tab_record", { order: [] });
		localStorage.clear();
	</script>

	<script>
		window.addEventListener('pageshow', function (event) {
			if (event.persisted) {
				// Page loaded from bfcache, force a server-side check
				window.location.reload();
			}
		});
		$(document).ready(function () {

			const modal = $('#resultModal');
			$('.close-button').on('click', () => modal.fadeOut());
			modal.on('click', e => { if ($(e.target).is(modal)) modal.fadeOut(); });

			$('.view-details-btn').on('click', function () {
				const examCode = $(this).data('examcode');
				const testCode = $(this).data('testcode');

				$('#result-summary').html('');
				$('#question-details').html('<p>Loading analysis...</p>');
				modal.css('display', 'flex').hide().fadeIn();

				$.ajax({
					url: 'fetch_exam_details.php',
					type: 'POST',
					data: { examcode: examCode, testcode: testCode },
					dataType: 'json',
					success: response => {
						if (response.success && response.data.length > 0) {
							renderModalContent(response.data);
						} else {
							$('#question-details').html(`<p>Could not load details. ${response.message || ''}</p>`);
						}
					},
					error: () => { $('#question-details').html('<p>An error occurred while fetching data.</p>'); }
				});
			});

			function renderModalContent(data) {
				$('#result-summary, #question-details').empty();

				let correct = 0, incorrect = 0, unanswered = 0;

				$.each(data, (index, item) => {
					// --- 1. Count Answers (this logic is still valid) ---
					if (!item['student_ans']) {
						unanswered++;
					} else if (item['student_ans'] === item.ans) {
						correct++;
					} else {
						incorrect++;
					}

					// --- 2. Build the Options HTML (New Logic) ---
					const options = [item.op1, item.op2, item.op3, item.op4];
					let optionsHTML = '';

					options.forEach(optionText => {
						let optionClasses = 'option';

						// Check if th5is option is the correct answer
						if (optionText === item.ans) {
							optionClasses += ' correct-option';
						}

						// Check if this option was the student's choice
						if (optionText === item['student_ans']) {
							optionClasses += ' student-choice';
							// If it was their choice AND it's not the correct answer, mark it incorrect
							if (item['student_ans'] !== item.ans) {
								optionClasses += ' incorrect-option';
							}
						}
						optionsHTML += `<div class="${optionClasses}">${optionText || '&nbsp;'}</div>`;
					});

					// --- 3. Prepare other HTML elements ---
					let imgSrc = item.img != "" ? "<?php echo $_SESSION['base_url']; ?>" + item.img : "";
					let imgClass = item.img ? "question-image" : "question-image hidden";
					let imageTag = `<img src="${imgSrc}" class="${imgClass}" alt="Question Image">`;
					let codeTextarea = item.code ? `<textarea readonly class="code-display">${item.code}</textarea>` : "";

					// --- 4. Prepare the summary text (New, simpler logic) ---
					let summaryHTML = '';
					if (!item['student_ans']) {
						// Case: Unanswered
						summaryHTML = `
							Your Answer: <span style="color:#6c757d;">Not Answered</span>
							<br>
							Correct Answer: <span class="correct">${item.ans}</span>`;
					} else {
						// Case: Answered
						let isCorrect = (item['student_ans'] === item.ans);
						let resultClass = isCorrect ? 'correct' : 'incorrect';
						summaryHTML = `
							Your Answer: <span class="${resultClass}">${item['student_ans']}</span>
							<br>
							Correct Answer: <span class="correct">${item.ans}</span>`;
					}

					// --- 5. Assemble the final card ---
					let questionCardHTML = `
					<div class="question-card">
						<div class="question-header">Question ${item['ques_no']}</div>
						<div class="question-content">
							<p>${item.question}</p>
							${imageTag}
							${codeTextarea}
						</div>
						<div class="options-container mt-3">
							${optionsHTML}
						</div>
						<div class="answer-summary">
							${summaryHTML}
						</div>
					</div>`;

					$('#question-details').append(questionCardHTML);
				});
				// --- 6. Update Summary Cards at the top (this is unchanged) ---
				let totalQuestions = data.length;
				let percentage = totalQuestions > 0 ? (correct / totalQuestions) * 100 : 0;
				$('#result-summary').html(`
					<div class="result-summary-card bg-correct m-3"><h6>CORRECT</h6><h1>${correct}</h1></div>
					<div class="result-summary-card bg-incorrect m-3"><h6>INCORRECT</h6><h1>${incorrect}</h1></div>
					<div class="result-summary-card bg-warning m-3"><h6>NOT-ANSWERED</h6><h1>${unanswered}</h1></div><br>
					<div class="result-summary-card bg-score m-3"><h6>SCORE</h6><h1>${correct} / ${totalQuestions}</h1></div>
					<div class="result-summary-card bg-percentage m-3"><h6>PERCENTAGE</h6><h1>${percentage.toFixed(1)}%</h1></div>
				`);

				let status = data[0].status;
				
				if(status == 1){
					$('#result-summary').append(`
				<div class="result-summary-card bg-info m-3"><h6>RESULT</h6><h4 class="mt-2">UNDER EVALUATION</h4></div>
					`);
				} else if(status == 2){
					$('#result-summary').append(`
				<div class="result-summary-card bg-success m-3"><h6>RESULT</h6><h4 class="mt-2">PASSED</h4></div>
					`);
				} else {
					$('#result-summary').append(`
				<div class="result-summary-card bg-danger m-3"><h6>RESULT</h6><h4 class="mt-2">FAILED</h4></div>
					`);
				}
		
			}

		});
		
	</script>

	<?php include "footer.php" ?>
</div>
</div>
<div>
	<div>
	</div>