<?php
session_start();
if (!isset($_SESSION['email'])) {
	header("location:index.php");
}
// include("dashboard.php");
include "calTime.php";
include "connection.php";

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

if ($_SESSION['question'] == "off") {
	header("location:student_test.php");
}



// print_r($data); die;
/*echo $student_id."<br>";
echo $examid."<br>";
echo $testcode."<br>";
echo $noquestions."<br>";
echo $examdate."<br>";
echo $starttime."<br>";
echo $buffertime."<br>";
echo $duration."<br>";*/

$Qno = $_GET['Qno'];
// echo $Qno; die;
?>
<style>
	.grid-container {
		display: grid;
		grid-template-columns: auto auto auto;
		padding: 100px 10px;

	}

	.grid-item {}
</style>
<script>
	// document.addEventListener('contextmenu', event => event.preventDefault());
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

<!-- Required meta tags -->

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- plugins:css -->
<link rel="stylesheet" href="assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">
<link rel="stylesheet" href="assets/vendors/iconfonts/ionicons/dist/css/ionicons.css">
<link rel="stylesheet" href="assets/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css">
<link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
<link rel="stylesheet" href="assets/vendors/css/vendor.bundle.addons.css">
<!-- endinject -->
<!-- plugin css for this page -->
<!-- End plugin css for this page -->
<!-- inject:css -->
<link rel="stylesheet" href="assets/css/shared/style.css">
<!-- endinject -->
<!-- Layout styles -->
<link rel="stylesheet" href="assets/css/demo_1/style.css">
<!-- End Layout styles -->
<link rel="shortcut icon" href="assets/images/favicon.ico" />

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
</head>

<body id="fullbody" onload="myFunction('<?php echo $Qno ?>','<?php echo $noquestions ?>')">
	<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
		<div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
			<a class="navbar-brand brand-logo" href="javascript:void(0);">
				<img class="rounded-circle" src="<?= $_SESSION['base_url']; ?>assets/images/ca-main.png" alt="logo"
					height="100%" width="100%" />
			</a>
		</div>
		<div class="navbar-menu-wrapper d-flex align-items-center">
			<ul class="navbar-nav">
				<li class="nav-item font-weight-semibold d-none d-lg-block">Help : +91 9433555690</li>
				<!-- <li class="navbar-brand ml-5"><h3>CODERUSH 2025</h3></li> -->
			</ul>
		</div>
	</nav>
	<div class="Container grid-container">
		<?php
		$qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode' and student_ans <> ''";
		$res = $conn->query($qry1);
		//$rowcount = mysqli_num_rows( $res );
		$rowcount = $res->rowCount();
		?>
		<div class="left grid-item">
			<div class="question_matrix" style="margin: 20px 50px;">
				<?php
				$col = 5;
				$row = ceil($noquestions / $col);
				$Q_sl = 1;

				for ($i = 0; $i < $row; $i++) {
					for ($j = 0; $j < $col; $j++) {
						if ($Q_sl > $noquestions) {
							break;
						}

						$button_class = ($data[$Q_sl - 1]['student_ans'] == '') ? 'btn-info' : 'btn-dark';
						?>

						<button type="button" class="btn <?php echo $button_class; ?>" style="width:40px;"
							onclick="selectQuestion('<?php echo $Q_sl; ?>')">
							<strong>
								<?php echo $Q_sl; ?>
							</strong>
						</button>

						<?php
						$Q_sl++;
					}
					echo "<br><br>";
				}
				?>
			</div>
		</div>
		<div class="middle grid-item">
			<div>
				<form name="myForm" id="myForm" action="submitanswer.php" method="post">
					<input type="hidden" name="questionno" id="questionno" value="<?php echo $Qno; ?>">
					<h5 class="card-title py-2">Q
						<?php echo $data[$Qno]['ques_no'] . ". ";
						echo $data[$Qno]['question']; ?>
					</h5>
					<?php
					if (!empty($data[$Qno]['code']) && $data[$Qno]['code'] != '') {
						$qcode = $data[$Qno]['code'];
						?>
						<textarea rows="10" cols="50" readonly style="background-color: #f1f1f1; width:100%;" class="mr-15"
							disabled><?php echo $qcode; ?></textarea><br>
						<?php
					}

					if ($data[$Qno]['img'] != null || !empty($data[$Qno]['img'])) {
						$img = $data[$Qno]['img'];
						echo "<br><img src='" . $_SESSION['base_url'] . "$img' height='200px' width='300px'/><br>";
					}

					//$ans[] = $row;
					$opt = [$data[$Qno]['op1'], $data[$Qno]['op2'], $data[$Qno]['op3'], $data[$Qno]['op4']];

					?>
					<div class="form-check">
						<!-- <input type="hidden" value="" name="answer" checked> -->

						<?php
						// print_r($opt); die;
						for ($i = 0; $i < count($opt); $i++) {
							$choice = $opt[$i];
							// echo "<br/>";
							// echo $choice ." ". $data[$Qno]['student_ans'];
							switch ($choice) {
								case $data[$Qno]['student_ans']:
									?><input type='radio' value='<?= $choice; ?>' name='answer' id='ans_<?= $i; ?>' checked><?= $choice; ?><br><?php
										break;
								default:
									?><input type='radio' value='<?= $choice; ?>' name='answer' id='ans_<?= $i; ?>'><?= $choice; ?><br><?php
										break;
							}
						}
						?>
					</div>
					<br><br>
					<div class="card text-center">
						<div class="card">
							<div class="card-header">
								<input type="submit" class="btn btn-success" name="answer-save" value="Save Answer">
								<button type="button" class="btn btn-primary" id="btn-next"
									onclick="next('<?php echo $Qno; ?>','<?php echo $noquestions; ?>')">Next
									Question</button>
								<input type="button" class="btn btn-danger" name="submit-exit" value="Submit and Exit"
									onclick="submit_and_exit();">
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
		<div class="right grid-item">
			<p>Time Left</p>
			<p id="countdown"></p>
			<p>Total Question:
				<?php echo " " . count($data); ?>
			</p>
			<p>Total Answered:
				<?php echo " " . $rowcount; ?>
			</p>
		</div>
	</div>
	<script>
		function next(Qno, total) {
			//alert("hi");
			if (parseInt(Qno) == parseInt(total) - 1) {
				//alert("Hello");
				document.getElementById("btn-next").disabled = true;
			}
			else {
				Qno = parseInt(Qno) + 1;
				window.location = 'question_each.php?Qno=' + Qno;
				//window.location = 'question_each/'+Qno;
				//window.location = Qno;
			}
		}

		function selectQuestion(Qno) {
			Qno = parseInt(Qno) - 1;
			window.location = 'question_each.php?Qno=' + Qno;
			//window.location = 'question_each.php'+Qno;
			//window.location = Qno;
		}
		function myFunction(Qno, total_ques) {
			if (((parseInt(Qno)) + 1) == total_ques) {
				document.getElementById("btn-next").disabled = true;
			}
		}

		const startingMinutes = "<?php echo $duration ?>";
		const countdoenEl = document.getElementById('countdown');

		var lock_status = 0
		if (localStorage.getItem("lock_status")) {
			//lock_status = parseInt(localStorage.getItem('lock_status'))+1;
			lock_status = localStorage.getItem('lock_status');
			lock_status++;
			localStorage.setItem('lock_status', lock_status);
			//alert("Increment  "+lock_status);
		}
		else {
			localStorage.setItem('lock_status', 0);
		}

		if (localStorage.getItem("time")) {
			var time = localStorage.getItem('time');
		}
		else {
			var time = parseInt(startingMinutes) * 60;
		}
		updateCountdown();
		var x = setInterval(updateCountdown, 1000);

		function updateCountdown() {
			// alert(time);
			const minutes = Math.floor((time) / 60);
			let seconds = time % 60;
			if (seconds < 0) {
				clearInterval(x);
				//localStorage.clear();

				var qno = document.getElementById("questionno").value;
				var ans = $("input[type='radio'][name='answer']:checked").val();
				window.location = 'submitanswer.php?qno=' + qno + '&ans=' + ans;
			}
			else if (seconds < 10) {
				countdoenEl.innerHTML = `${minutes} : 0${seconds}`;
				time--;
				localStorage.setItem('time', time);
			}
			else {
				countdoenEl.innerHTML = `${minutes} : ${seconds}`;
				time--;
				localStorage.setItem('time', time);
			}
		}

		document.onkeydown = function (e) {
			return false;
		}

		function submit_and_exit() {
			let form_data = new FormData(document.getElementById('myForm'));
			form_data.append('submit-exit', true);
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
									alert("You have submitted the test. Thank you.");
									localStorage.clear();
									window.location.href = '<?= $_SESSION['base_url']; ?>student/container.php';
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
	</script>
	<div>
		<div>
			<div>
				<?php include "footer.php" ?>