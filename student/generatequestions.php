<?php
session_start();
if (!isset($_SESSION['email'])) {
	header("location:index.php");
}
include_once "connection.php";
try {
	$student_id = $_SESSION['email'];
	$examid = $_GET['examid'];
	$testcode = $_GET['testcode'];
	$noquestions = $_GET['noquestions'];
	$examdate = $_GET['examdate'];
	$starttime = $_GET['starttime'];
	$endtime = $_GET['endtime'];
	$buffertime = $_GET['buffertime'];
	$duration = $_GET['duration'];
	$lock_status = $_GET['lock_status'];

	// $starttime = substr($starttime, 0, -3);

	$_SESSION['examid'] = $examid;
	$_SESSION['testcode'] = $testcode;
	//$_SESSION['noquestions'] = $noquestions;
	$_SESSION['examdate'] = $examdate;
	$_SESSION['starttime'] = $starttime;
	$_SESSION['endtime'] = $endtime;
	$_SESSION['buffertime'] = $buffertime;
	$_SESSION['duration'] = $duration;
	$_SESSION['lock_status'] = $lock_status;
	//$ques=array();
} catch (Exception $e) {
	echo "GROUP A - OUTTER | " . $e->getMessage();
	die;
}

try {

	$ip = '127.0.0.1'; // Default or placeholder IP address

	// $ip = (!empty($_SERVER['HTTP_CLIENT_IP'])) ? $_SERVER['HTTP_CLIENT_IP'] : (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];

	// $mac_address = '00:00:00:00:00:00'; // Default or placeholder MAC address

	// $target_ip = $ip; // Replace with the target IP address
	// $arp_output = shell_exec(command: "arp -a $target_ip");

	if (preg_match("/([0-9a-fA-F]{2}[:-]){5}([0-9a-fA-F]{2})/", $arp_output, $matches)) {
		$mac_address = $matches[0];
	}

	$qry1 = "select * from logtable where sid='$student_id' and examid='$examid' and examcode='$testcode'";
	//echo $qry1;
	$res = $conn->query($qry1);
	//$rowcount = mysqli_num_rows( $res );
	//if($res>0)
	$count = $res->rowCount();

	if ($count > 0) {
		$row = $res->fetch(PDO::FETCH_ASSOC);
		if ($row['ipaddress'] != $ip) {
			$_SESSION['ipmissmatched'] = "<span style='color:red'>IP Address is not matched ..!!</span>";
			header("location:student_test.php");
		}
	} else {
		date_default_timezone_set('Asia/Kolkata'); // CDT
		$current_date = date('Y-m-d H:i:s');
		$x = [];
		$x = explode(" ", $current_date);
		$date = $x[0];
		$time = $x[1];
		$qry1 = "insert into logtable set examid='$examid', examcode='$testcode',sid='$student_id',loginDate='$date',loginTime='$time',ipaddress='$ip', mac_address='$mac_address';";
		$res = $conn->query($qry1);
	}

	// echo "LINE _ E 1"; die;
	$qry1 = "update test_link set login_status=1 where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
	$res = $conn->query($qry1);

	$qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode';";
	// echo $qry1;
	$res = $conn->query($qry1);
	$count = $res->rowCount();
	// echo "<br> Number of Rows: $count<br>";

	if ($count > 0) {
		// while($row=$res->fetch_assoc())
		// {
		// 	$ques[] = $row;
		// }
		// $_SESSION['all_question'] = $ques;
		echo "<br> Already Generated<br>";
		header("location:loadallquestions.php?Qno=" . base64_encode(0));

	} else {
		$category = [];
		$sel = "select * from category_student where sid='$student_id'";
		$res = $conn->query($sel);
		// echo $sel; die;

		$category = [];
		while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
			$category[] = $row['cname'];
		}

		// Check if the array is not empty to avoid a syntax error in the query
		if (!empty($category)) {
			// Sanitize the input to prevent SQL injection
			// This is a crucial step!
			$sanitized_categories = array_map(function ($cat) use ($conn) {
				return $conn->quote($cat);
			}, $category);

			// Build the WHERE clause dynamically
			$where_clause = "q_type = " . implode(" OR q_type = ", $sanitized_categories);

			// Construct the final query
			$sel = "SELECT * FROM tab_ques WHERE Exam_Id = '$examid' AND ($where_clause) ";

			// Now you can execute the query
			// $stmt = $conn->query($sel);
		} else {
			// Handle the case where no categories were found
			$sel = "SELECT * FROM tab_ques WHERE Exam_Id = '$examid'";
		}

		// echo $sel;
		// die;

		$sel .= "ORDER BY RAND() LIMIT $noquestions;";

		// echo $sel; die;

		$rs = $conn->query($sel);
		$questionid = 1;

		$res = $rs->fetchALL(PDO::FETCH_ASSOC);
		foreach ($res as $row) {

			$opt = [preg_replace('/\'/', "\'", $row['ANS1']), preg_replace('/\'/', "\'", $row['ANS2']), preg_replace('/\'/', "\'", $row['ANS3']), preg_replace('/\'/', "\'", $row['ANS4'])];
			//print_r($opt);
			shuffle($opt);
			$question = preg_replace('/\'/', "\'", $row['Question']);
			//$aphoto = $row['aphoto'];
			$op1 = $opt[0];
			$op2 = $opt[1];
			$op3 = $opt[2];
			$op4 = $opt[3];
			$qcode = preg_replace('/\'/', "\'", $row['CODE']);
			$ans = preg_replace('/\'/', "\'", $row['q_ans']);
			$img = $row['img'];

			try {
				$qry1 = "INSERT INTO current_test SET studentid='$student_id', examid='$examid', testcode='$testcode', ques_no=$questionid, question='$question', op1='$op1',op2='$op2',op3='$op3',op4='$op4',ans='$ans', img='$img', code='$qcode';";
				echo "<br><br>";
				$conn->query($qry1);
				$questionid++;
			} catch (Exception $e) {
				echo 'Message: INNER - A | ' . $e->getMessage();
				die;
			}
		}


		header("location:loadallquestions.php?Qno=" . base64_encode(0));
	}
} catch (Exception $e) {
	echo 'Message: OUTER - A | ' . $e->getMessage();
	die;
}