<?php

session_start();

if (!isset($_SESSION['email'])) {
	header("location:index.php");
	exit();
}

include_once "connection.php";
include "calTime.php";


if ($_SESSION['exittest'] == "off") {
	header("location: " . $_SESSION['base_url'] . "student/question_each?Qno=" . base64_encode(0));
	exit();
} else if ($_SESSION['exittest'] == "off" && $_SESSION['question'] == "off") {
	header("location: " . $_SESSION['base_url'] . "student/res.php");
	exit();
}

$student_id = $_SESSION['email'];
$examid = $_SESSION['examid'] ?? '';
$testcode = $_SESSION['testcode'] ?? '';
$noquestions = (int) ($_SESSION['noquestions'] ?? 0);
$examdate = $_SESSION['examdate'] ?? '';


$ra = 0;
$wa = 0;
$sa = 0;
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

date_default_timezone_set('Asia/Kolkata');
$submission_time = date('Y-m-d H:i:s');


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

	$conn->query($qry_insert);

} catch (Exception $e) {
	echo 'Message: ' . $e->getMessage();
	die;
}

$sql_sa = "SELECT * FROM `current_test` WHERE `studentid`='$student_id' AND `examid` = '$examid' AND `testcode`='$testcode';";
try {
	$res = $conn->query($sql_sa)->fetchAll(PDO::FETCH_ASSOC);

	foreach ($res as $row) {
		$question = preg_replace('/\'/', "\'", $row['question']);
		$op1 = preg_replace('/\'/', "\'", $row['op1']);
		$op2 = preg_replace('/\'/', "\'", $row['op2']);
		$op3 = preg_replace('/\'/', "\'", $row['op3']);
		$op4 = preg_replace('/\'/', "\'", $row['op4']);
		$qcode = preg_replace('/\'/', "\'", $row['code']);
		$ans = preg_replace('/\'/', "\'", $row['ans']);
		$img = $row['img'];
		$questionid = $row['ques_no'];
		$student_ans = preg_replace('/\'/', "\'", $row['student_ans']);

		try {
			$qry1 = "INSERT INTO student_test_answer SET studentid='$student_id', examid='$examid', testcode='$testcode', ques_no=$questionid, question='$question', op1='$op1',op2='$op2',op3='$op3',op4='$op4',ans='$ans', img='$img', code='$qcode', student_ans='$student_ans';";

			$conn->query($qry1);
		} catch (Exception $e) {
			// pass
		}
	}

} catch (Exception $e) {
	// pass
}



$qry_delete_current = "delete from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode';";
if ($conn->query($qry_delete_current)) {


	$qry1 = "update test_link set completed=1,login_status=0 where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
	$conn->query($qry1);


	unset($_SESSION['total_answer']);
	unset($_SESSION['exittest']);
	unset($_SESSION['question']);
	unset($_SESSION['test_end_timestamp']);
	unset($_SESSION['examid']);
	unset($_SESSION['testcode']);
	unset($_SESSION['examdate']);
	unset($_SESSION['starttime']);
	unset($_SESSION['endtime']);
	unset($_SESSION['buffertime']);
	unset($_SESSION['duration']);
	unset($_SESSION['lock_status']);
	unset($_SESSION['all_question']);

	if (isset($_SESSION['auto-submit']) && $_SESSION['auto-submit'] == 1) {
		unset($_SESSION['auto-submit']);
	}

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