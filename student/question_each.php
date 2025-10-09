<?php
session_start();
if (!isset($_SESSION['email'])) {
	header("location:index.php");
}
// include("dashboard.php");

// print_r($_SESSION); die;
include "calTime.php";
include_once "connection.php";

if (isset($_SESSION['all_question'])) {
	$data = $_SESSION['all_question'];
}

if (isset($_SESSION['email'])) {
	$student_id = $_SESSION['email'];
}
if (isset($_SESSION['examid'])) {
	$examid = $_SESSION['examid'];
}
if (isset($_SESSION['testcode'])) {
	$testcode = $_SESSION['testcode'];
}
if (isset($_SESSION['noquestions'])) {
	$noquestions = $_SESSION['noquestions'];
}
if (isset($_SESSION['examdate'])) {
	$examdate = $_SESSION['examdate'];
}
if (isset($_SESSION['starttime'])) {
	$starttime = $_SESSION['starttime'];
}
if (isset($_SESSION['buffertime'])) {
	$buffertime = $_SESSION['buffertime'];
}
if (isset($_SESSION['duration'])) {
	$duration = $_SESSION['duration'];
}

if (!isset($_SESSION['examid']) || empty($_SESSION['examid'])) {
	header("location:res.php");
}

// echo $_SESSION['starttime']. '    ' .$_SESSION['endtime']; die;

date_default_timezone_set('Asia/Kolkata');
// print_r($_SESSION); die;
if (isset($_SESSION['examdate']) && isset($_SESSION['endtime'])) {

	$exam_end_datetime_string = $_SESSION['examdate'] . ' ' . $_SESSION['endtime'];
	$official_end_timestamp_calculated = strtotime($exam_end_datetime_string);

	$current_timestamp = time();

	if ($official_end_timestamp_calculated !== false) {
		$exam_end_timestamp = $official_end_timestamp_calculated;
		$remaining_time = $exam_end_timestamp - $current_timestamp;
	} else {
		$remaining_time = 0;
	}

} else {
	$remaining_time = 0;
}

$js_initial_time = max(0, $remaining_time);

$Qno = base64_decode($_GET['Qno']);

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>CODERUSH | Exam-Panel</title>
	<link rel="shortcut icon" href="<?= $_SESSION['base_url']; ?>assets/images/favicon.ico" />
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
		.question-panel {
			min-height: 400px;
		}

		.question-matrix .btn {
			margin: 5px;
		}

		.main-container {
			margin-top: 80px;
			/* Adjust for fixed navbar */
		}

		#protection-alert {
			display: none;
			position: fixed;
			bottom: 100px;
			/* Position it above the footer */
			left: 50%;
			transform: translateX(-50%);
			background-color: #d9534f;
			/* Bootstrap's 'danger' red */
			color: white;
			padding: 15px;
			border-radius: 5px;
			z-index: 10002;
			/* High z-index to appear on top */
			font-size: 16px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
			text-align: center;
		}

		/* New overlay style to hide content */
		#protection-overlay {
			display: none;
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: rgba(255, 255, 255, 1);
			color: #000;
			z-index: 10001;
			/* Above content, below alert */
			justify-content: center;
			align-items: center;
			font-size: 2em;
			text-align: center;
		}

		#protection-overlay.active {
			display: flex;
		}

		/* Hide content when printing */
		@media print {
			body * {
				display: none !important;
			}

			body::after {
				content: "Printing and content capture are not allowed.";
				color: #000;
				font-size: 24px;
				text-align: center;
				display: block !important;
				padding: 50px;
			}
		}

		/* Optional: Style for the locked tab content */
		.locked-content {
			display: flex;
			align-items: center;
			justify-content: center;
			height: 300px;
			background-color: #f8f9fa;
			border: 1px solid #dee2e6;
			border-top: none;
			border-radius: 0 0 .25rem .25rem;
		}

		.locked-content i {
			font-size: 2rem;
			margin-right: 15px;
		}
	</style>
</head>

<body>
	<div id="protection-overlay">
		<div>
			<i class="fa fa-lock" style="font-size: 4em;"></i>
			<p>Content is protected.</p>
		</div>
	</div>

	<nav class="navbar navbar-inverse navbar-fixed-top">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="#">
					<img src="<?= $_SESSION['base_url']; ?>assets/images/ca-main.png" alt="logo"
						style="height:30px; margin-top:-5px; border-radius:50%;">
				</a>
				<span class="navbar-text hidden-xs">Help: +91 9433555690</span>
			</div>
		</div>
	</nav>

	<div class="container main-container">
		<div class="row" id="main-desktop-content">
			<div class="col-md-3 col-sm-12">
				<div class="panel panel-default">
					<div class="panel-heading">Question Matrix</div>
					<div class="panel-body question-matrix text-center">
						<?php
						$col = 5;
						$Q_sl = 1;
						for ($i = 0; $i < ceil($noquestions / $col); $i++) {
							for ($j = 0; $j < $col; $j++) {
								if ($Q_sl > $noquestions)
									break;
								$button_class = ($data[$Q_sl - 1]['student_ans'] == '') ? ($Q_sl - 1 == $Qno ? 'btn-warning' : 'btn-info') : 'btn-success';
								?>
								<button type="button" class="btn btn-sm <?php echo $button_class; ?>"
									onclick="selectQuestion('<?php echo $Q_sl; ?>')">
									<strong><?php echo $Q_sl; ?></strong>
								</button>
								<?php
								$Q_sl++;
							}
						}
						?>
					</div>
				</div>
			</div>

			<div class="col-md-6 col-sm-12">
				<form name="myForm" id="myForm" action="submitanswer.php" method="post">
					<div class="panel panel-default question-panel">
						<div class="panel-heading">Question No. <?php echo $data[$Qno]['ques_no']; ?></div>
						<div class="panel-body">
							<input type="hidden" name="questionno" id="questionno"
								value="<?php echo base64_encode($Qno); ?>">

							<p class="lead"><strong>Q.<?php echo $data[$Qno]['ques_no'] . ". "; ?></strong>
								<?php echo $data[$Qno]['question']; ?></p>

							<?php if (!empty($data[$Qno]['code'])) { ?>
								<pre
									style="background-color:#f8f8f8; padding:15px; border-radius:4px;"><?php echo htmlspecialchars($data[$Qno]['code']); ?></pre>
							<?php } ?>

							<?php if (!empty($data[$Qno]['img'])) { ?>
								<div class="text-center">
									<img src="<?= $_SESSION['base_url'] . $data[$Qno]['img']; ?>" class="img-responsive"
										style="max-height: 250px; margin: 10px auto;" alt="Question Image">
								</div>
							<?php } ?>

							<hr>
							<div class="form-group">
								<?php
								$opt = [$data[$Qno]['op1'], $data[$Qno]['op2'], $data[$Qno]['op3'], $data[$Qno]['op4']];
								foreach ($opt as $choice) {
									$checked = ($choice == $data[$Qno]['student_ans']) ? 'checked' : '';
									?>
									<div class="radio">
										<label>
											<input type="radio" name="answer" value="<?= htmlspecialchars($choice); ?>"
												<?= $checked; ?>>
											<?= htmlspecialchars($choice); ?>
										</label>
									</div>
								<?php } ?>
							</div>
						</div>
					</div>

					<div class="text-center well well-sm">
						<input type="submit" class="btn btn-success" name="answer-save" value="Save Answer">
						<button type="button" class="btn btn-primary" id="btn-next"
							onclick="next('<?php echo $Qno; ?>','<?php echo $noquestions; ?>')">Next</button>
						<button type="button" class="btn btn-danger" onclick="submit_and_exit();">Submit and
							Exit</button>
					</div>
				</form>
			</div>
			<?php
			$qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode' and student_ans <> ''";

			$res = $conn->query($qry1);

			$rowcount = $res->rowCount();
			?>

			<div class="col-md-3 col-sm-12">
				<div class="panel panel-default text-center">
					<div class="panel-heading">Test Information</div>
					<div class="panel-body">
						<p><strong>Time Left:</strong> <span id="countdown" class="text-danger"></span></p>
						<p><strong>Total Questions:</strong> <?php echo count($data); ?></p>
						<p><strong>Answered:</strong> <?php echo $rowcount; ?></p>
					</div>
				</div>
			</div>
		</div>
		<div class="row" id="mobile-tablet-warning" style="display: none;">
			<div class="bg-light text-center">
				<div class="container p-4">
					<i class="bi bi-laptop-fill text-danger" style="font-size: 4rem;"></i>
					<h1 class="display-5 mt-3 mb-3 text-danger fw-bold">Device Not Supported</h1>
					<p class="lead">
						This application requires a Desktop/Monitor.
					</p>
					<p class="fs-6 text-muted">
						Please access on a desktop computer.
					</p>
					<div class="mt-4">
						<i class="bi bi-phone-fill me-2 text-secondary"></i>
						<i class="bi bi-tablet-landscape-fill me-2 text-secondary"></i>
						<span class="text-muted">Not Allowed</span>
						<i class="bi bi-pc-display-horizontal ms-3 text-success"></i>
						<span class="text-muted">Required</span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div id="protection-alert">Right click is prohibited.</div>


	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

	<script>

		function next(Qno, total) {
			if (parseInt(Qno) == parseInt(total) - 1) {
				document.getElementById("btn-next").disabled = true;
			}
			else {
				Qno = parseInt(Qno) + 1;
				window.location = 'question_each.php?Qno=' + btoa(Qno);
			}
		}

		function nextCheck(Qno, total) {
			if (parseInt(Qno) == parseInt(total) - 1) {
				document.getElementById("btn-next").disabled = true;
			}
		}

		nextCheck('<?= $Qno; ?>', '<?= $noquestions; ?>')

		function selectQuestion(Qno) {
			Qno = parseInt(Qno) - 1;
			window.location = 'question_each.php?Qno=' + btoa(Qno);
		}

		function myFunction(Qno, total_ques) {
			if (((parseInt(Qno)) + 1) == total_ques) {
				document.getElementById("btn-next").disabled = true;
			}
		}

		const startingTime = "<?php echo $js_initial_time; ?>";
		const countdownEl = document.getElementById('countdown');

		var time = parseInt(startingTime);

		function autoSubmitAndExit() {
			clearInterval(x);

			const qno = document.getElementById("questionno").value;
			const ans = $("input[type='radio'][name='answer']:checked").val() || '';

			$.ajax({
				type: "POST",
				url: "<?= $_SESSION['base_url'] ?>student/submitanswer.php",
				data: {
					qno: qno,
					ans: ans,
					"auto-save": true
				},
				async: false,
				success: function (response) {
					if (response != 1) {
						alert("Some error occurred while saving your final answer. Please contact support.");
						return;
					}
					console.log("Final answer saved.");
					alert("Time is up! Your test has been submitted automatically.");
				},
				error: function (xhr, status, error) {
					console.error("Error saving final answer:", error);
					alert("Some error occurred while saving your final answer. Please contact support.");
				}
			});

			window.location.href = '<?= $_SESSION['base_url']; ?>student/res.php';
		}


		if (time <= 0) {
			autoSubmitAndExit();
		}

		updateCountdown();
		var x = setInterval(updateCountdown, 1000);

		function updateCountdown() {
			time--;

			if (time <= 0) {
				autoSubmitAndExit();
			}

			let tempTime = time;

			const hours = Math.floor(tempTime / 3600);
			tempTime %= 3600;

			const minutes = Math.floor(tempTime / 60);
			const seconds = tempTime % 60;

			const formattedHours = hours < 10 ? `0${hours}` : hours;
			const formattedMinutes = minutes < 10 ? `0${minutes}` : minutes;
			const formattedSeconds = seconds < 10 ? `0${seconds}` : seconds;

			countdownEl.innerHTML = `${formattedHours} : ${formattedMinutes} : ${formattedSeconds}`;
		}

		document.onkeydown = function (e) {
			return false;
		}

		function submit_and_exit(type = 0) {
			let form_data = new FormData(document.getElementById('myForm'));
			form_data.append('submit-exit', true);
			if (type == 0) {
				if (confirm("Are you sure you want to submit and exit the test?")) {
					$.ajax({
						type: "POST",
						url: "submitanswer.php",
						data: form_data,
						processData: false,
						contentType: false,
						success: function (response) {
							if (response == 1) {
								$.ajax({
									type: "GET",
									url: "exitTest.php",
									success: function (response) {
										if (response == 1) {
											alert("You have submitted the test. Thank you. We hope for the best");
											localStorage.clear();
											window.location.href = '<?= $_SESSION['base_url']; ?>student/res.php';
										}
										else {
											alert("Some error occured -- A1");
											alert(response);
										}
									},
									error: function (error) {
										console.log(error);
										alert("Some error occured -- A2");
									}
								});
							}
							else {
								alert(response);
								alert("Some error occured -- B");
							}
						},
						error: function (error) {
							console.log(error);
							alert("Some error occured -- C");
						}
					});
				} else {
					return false;
				}
			} else {
				$.ajax({
					type: "POST",
					url: "submitanswer.php",
					data: form_data,
					processData: false,
					contentType: false,
					success: function (response) {
						if (response == 1) {
							$.ajax({
								type: "GET",
								url: "exitTest.php",
								success: function (response) {
									if (response == 1) {
										alert("Your test has been submitted due to violation of exam rules.");
										localStorage.clear();
										window.location.href = '<?= $_SESSION['base_url']; ?>student/res.php';
									}
									else {
										alert("Some error occured -- A1");
										alert(response);
									}
								},
								error: function (error) {
									console.log(error);
									alert("Some error occured -- A2");
								}
							});
						}
						else {
							alert(response);
							alert("Some error occured -- B");
						}
					},
					error: function (error) {
						console.log(error);
						alert("Some error occured -- C");
					}
				});

			}
		}

		const alertBox = document.getElementById('protection-alert');
		const overlay = document.getElementById('protection-overlay');

		function showProtectionAlert(message = "Right click is prohibited.") {
			alertBox.textContent = message;
			if (alertBox.style.display !== 'block') {
				alertBox.style.display = 'block';
				setTimeout(() => {
					alertBox.style.display = 'none';
				}, 3000); // Hide the alert after 3 seconds
			}
		}

		// 1. Disable Right-Click Context Menu
		document.addEventListener('contextmenu', function (e) {
			e.preventDefault();
			showProtectionAlert();
		});

		// 2. Listen for key presses to block common shortcuts
		document.addEventListener('keydown', function (e) {
			if (e.ctrlKey && ['s', 'p', 'c', 'u'].includes(e.key.toLowerCase()) || e.key === 'F12') {
				e.preventDefault();
				showProtectionAlert();
			}
		});

		// 3. Detect Print Screen key press
		document.addEventListener('keyup', function (e) {
			if (e.key === 'PrintScreen') {
				navigator.clipboard.writeText('').catch(err => {
					console.warn('Could not clear clipboard:', err);
				});
				showProtectionAlert();
			}
		});

		// 4. NEW: Add overlay when window loses focus
		window.addEventListener('blur', function () {
			overlay.classList.add('active');
		});

		// 5. NEW: Remove overlay when window regains focus
		window.addEventListener('focus', function () {
			overlay.classList.remove('active');
		});

		// 6. Copy Paste prohibited
		document.addEventListener('selectstart', function (e) {
			e.preventDefault();
			showProtectionAlert("Text selection is disabled.");
		});

		// 7. Disable Tab Switching
		(function () {
			const warnLimit = 1;   // max tab switches allowed
			let count = <?= $_SESSION['ct']; ?>;
			let navigatingAway = false;  // flag to ignore genuine navigation

			window.addEventListener("beforeunload", () => {
				navigatingAway = true;
			});

			document.addEventListener("visibilitychange", () => {
				if (document.hidden && !navigatingAway) {
					count++;
					// update session via AJAX
					fetch("tab_change_tracker.php", {
						method: "POST",
						headers: { "Content-Type": "application/json" },
						body: JSON.stringify({ action: "increment" })
					});

					if (count > warnLimit) {
						submit_and_exit(1);
					} else {
						showProtectionAlert("Warning: Changing tabs is not allowed. Next time test will be submitted.");
					}
				}
			});
		})();

		// 8. Prevent Back Navigation
		window.history.forward();

		// --- Configuration ---
		// The maximum width for which the restriction should be active.
		// 992px is the Bootstrap 'lg' breakpoint, covering most tablets in landscape.
		// Using 1200px (Bootstrap 'xl') restricts even large tablets.
		const RESTRICT_MAX_WIDTH = 1200; // Pixels (Restricts Mobile/Small Tablet/Large Tablet)

		// ID of the main content wrapper (the part to hide)
		const CONTENT_ID = 'main-desktop-content';

		// ID of the warning message wrapper (the part to show)
		const WARNING_ID = 'mobile-tablet-warning';

		// -------------------------------------------------------------

		/**
		 * Checks the viewport width and toggles the visibility of the content 
		 * and the warning message accordingly.
		 */
		function enforceRestriction() {
			const mainContent = document.getElementById(CONTENT_ID);
			const warningMessage = document.getElementById(WARNING_ID);

			// Safety check: ensure both elements exist
			if (!mainContent || !warningMessage) {
				console.error("Missing required DOM elements (main-desktop-content or mobile-tablet-warning).");
				return;
			}

			// Use window.matchMedia for reliable, dynamic media query checking
			const mediaQuery = window.matchMedia(`(max-width: ${RESTRICT_MAX_WIDTH - 1}px)`);

			if (mediaQuery.matches) {
				// Condition: Screen is too small (Mobile or Tablet)
				mainContent.style.display = 'none';
				warningMessage.style.display = 'flex'; // Use flex to center content
			} else {
				// Condition: Screen is large enough (Desktop/XL)
				mainContent.style.display = 'flex'; // or 'grid', 'flex', etc. based on your layout
				warningMessage.style.display = 'none';
			}
		}

		// 1. Run the check when the page loads
		window.onload = enforceRestriction;

		// 2. Run the check whenever the browser window is resized (e.g., orientation change on mobile)
		window.addEventListener('resize', enforceRestriction);

		// 3. (Optional but recommended) Run on DOMContentLoaded for faster initial check
		document.addEventListener('DOMContentLoaded', enforceRestriction);

	</script>

	<style>
		body {
			/* Add padding to the bottom to prevent the fixed footer from overlapping content */
			padding-bottom: 80px;
		}

		#footer {
			position: fixed;
			bottom: 0;
			width: 100%;
			height: 80px;
			background-color: #222;
			/* Equivalent to bg-dark */
			color: #9d9d9d;
			/* Equivalent to text-white-50 */
			padding-top: 20px;
		}

		.social-link {
			transition: transform 0.2s ease-in-out, color 0.2s ease-in-out;
			font-size: 24px;
			/* Larger icon size */
			color: #9d9d9d;
			margin-left: 15px;
		}

		.social-link:hover,
		.social-link:focus {
			color: #ffffff !important;
			transform: scale(1.15);
			text-decoration: none;
		}
	</style>

	<footer id="footer">
		<div class="container">
			<div class="row">
				<!-- Left Side: Copyright -->
				<div class="col-md-12 text-center">
					<p style="margin-top:10px;">
						Copyright &copy; 2025 CA-FIEM. All Rights Reserved.
					</p>
				</div>
			</div>
		</div>
	</footer>

	<!-- Bootstrap 3 requires jQuery -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	<!-- Bootstrap JS v3.3.0 -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
</body>

</html>