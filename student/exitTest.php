

<?php

session_start();

// print_r($_SESSION);die;

// Redirect unauthenticated users
if (!isset($_SESSION['email'])) {
	header("location:index.php");
	exit();
}

// Ensure database connection and necessary files are included
include "connection.php"; // This should establish the $conn variable
include "calTime.php";

// Redirect if test conditions are not met
if ($_SESSION['exittest'] == "off") {
	header("location: question_each?Qno=0");
	exit();
}

if ($_SESSION['exittest'] == "off" && $_SESSION['question'] == "off") {
	header("location: student");
	exit();
}

// --- Input Validation and Sanitization ---
// echo $student_id = mysqli_real_escape_string($conn, $_SESSION['email']);
// echo $examid = mysqli_real_escape_string($conn, $_SESSION['examid'] ?? '');
// echo $testcode = mysqli_real_escape_string($conn, $_SESSION['testcode'] ?? '');
// echo $noquestions = (int) ($_SESSION['noquestions'] ?? 0);
// echo $examdate = mysqli_real_escape_string($conn, $_SESSION['examdate'] ?? '');
$student_id = $_SESSION['email'];
$examid = $_SESSION['examid'] ?? '';
$testcode = $_SESSION['testcode'] ?? '';
$noquestions = (int) ($_SESSION['noquestions'] ?? 0);
$examdate = $_SESSION['examdate'] ?? '';

// --- Score Calculation ---
$ra = 0; // Right Answers
$wa = 0; // Wrong Answers
$sa = 0; // Skipped Answers
$marks = 0;

$qry1 = "select ans, student_ans from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode'";


$res = $conn->query($qry1);

if ($res) {
	$r = $res->fetchAll(PDO::FETCH_ASSOC);
	foreach ($r as $row) {
		// print_r($row);echo '<br>';
		if ($row['ans'] == $row['student_ans']) {
			$marks++;
			$ra++;
		} else if ($row['student_ans'] == '') {
			$sa++;
		} else {
			$wa++;
			// echo $wa; 
		}
	}
}	

// echo $wa .''. $sa .''. $ra .''. $marks .''. $noquestions .'';die;

// --- Insert Exam Result ---
date_default_timezone_set('Asia/Kolkata');
$submission_time = date('Y-m-d H:i:s');

// Sanitize variables for insertion

try {

	$qry_insert = "
        INSERT INTO exam_result (
            examcode, testcode, studentid, total_questions,
            right_answer, wrong_answer, skip_question,
            examdate, submission_time, marks
        ) VALUES (
            '$examid', '$testcode', '$student_id', '$noquestions',
            '$ra', '$wa', '$sa', '$examdate', '$submission_time', '$marks'
        );";

		// echo $qry_insert;
		// die;

	$conn->query($qry_insert);

} catch (Exception $e) {
	echo 'Message: ' . $e->getMessage();
	die;
}

// --- Cleanup (Delete records from temporary tables) ---
$qry_delete_current = "delete from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode';";
if ($conn->query($qry_delete_current)) {
	unset($_SESSION['total_answer']);
	unset($_SESSION['exittest']);
	unset($_SESSION['question']);

	echo 1;
	die;
}

?>

<script language="javascript" src="serverDate.js"></script>

<script>

	localStorage.clear();



	window.history.forward();

	function noBack() {

		window.history.forward();

	}

	document.addEventListener('contextmenu', event => event.preventDefault());



	document.onkeydown = function (e) {

		return false;

	}

	var st = srvTime();

	var dt = new Date(st);

	//var now = dt.getTime();

	h = dt.getHours();

	m = dt.getMinutes();

	s = dt.getSeconds();

	time = h + ":" + m + ":" + s;

	//alert(time);

	//document.write(h+":"+m+":"+s);

	function myFunction() {

		document.cookie = escape("time") + "=" + escape(time) + "; path=/";

	}



</script>

