<?php session_start();
try {
	if (!isset($_SESSION['u_type'])) {
		header("location:" . $_SESSION['base_url'] . 'student/index.php');
	} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
		header("location:" . $_SESSION['base_url'] . "student/container.php");
	} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
		$_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
	} else {
		include "connection.php";
		include "Controller/AdminController.php";

		$ac = new AdminController();
		
		if (isset($_POST['submitrec'])) {
			$examcode = $_SESSION['examcode'];
			$category = preg_replace('/\'/', "\'", $_SESSION['category']);
			$level = $_SESSION['q_level'];
			$sub = preg_replace('/\'/', "\'", $_SESSION['subject']);
		}
		if (empty($_POST['sample'])) {
			$_SESSION['status'] = "<span style='color:red'></span>";
			echo "<script>alert('Atleast One Student Should be Selected!'); location.href = 'map_ques_test.php';</script>";

		} else {
			$sample = $_POST['sample'];

			$qry1 = "select * from tab_mcq where Q_ID in(";
			$length = count($sample);
			
			for ($i = 0; $i < $length; $i++) {
				$qry1 .= "'$sample[$i]',";
			}

			$qry1 = substr($qry1, 0, -1);
			$qry1 = "$qry1)";

			$result = [];
			$testcode = [];
			$temp_testcode = '';
			try {
				$res = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
			} catch (Exception $e) {
				echo 'Message: INNER-A : ' . $e->getMessage();
				die;
			}
			$i = 0;
			foreach ($res as $row) {
				$result[] = $row;

				$temp_testcode = $examcode;
				$temp_testcode = $temp_testcode . $result[$i]['Q_ID'];
				$testcode[] = $temp_testcode;
				$i++;
			}

			$len = count($testcode);
			
			for ($i = 0; $i < $len; $i++) {
				$qid = $result[$i]['Q_ID'];
				$Question = preg_replace('/\'/', "\'", $result[$i]['Question']);
				$CODE = preg_replace('/\'/', "\'", $result[$i]['code']);
				$catG = preg_replace('/\'/', "\'", $ac->getCatName($result[$i]['C_ID'], $conn));
				$ANS1 = preg_replace('/\'/', "\'", $result[$i]['ANS1']);
				$ANS2 = preg_replace('/\'/', "\'", $result[$i]['ANS2']);
				$ANS3 = preg_replace('/\'/', "\'", $result[$i]['ANS3']);
				$ANS4 = preg_replace('/\'/', "\'", $result[$i]['ANS4']);
				$CORRECT = preg_replace('/\'/', "\'", $result[$i]['CORRECT']);
				$img = $result[$i]['img'];
				$qry1 = "insert into tab_ques set Exam_Id ='$examcode', Exam_type='$category', q_level='$level', q_type='$catG', Q_ID=$qid, Question='$Question',CODE='$CODE', ANS1='$ANS1', ANS2='$ANS2', ANS3='$ANS3', ANS4='$ANS4',  q_ans='$CORRECT', img='$img';";
				echo $qry1;
				try {
					$res = $conn->query($qry1);
				} catch (Exception $e) {
					echo 'Message: INNER-B : ' . $e->getMessage();
					die;
				}
			}
			echo "<script>alert('Questions have been maped successfully!'); location.href = 'map_ques_test.php';</script>";
			
		}
	}
} catch (Exception $e) {
	echo 'Message: ' . $e->getMessage();
	die;
}
?>