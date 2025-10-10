<?php session_start();
include_once "connection.php";
try {
	if (!isset($_SESSION['user_type'])) {
		header("location:" . $_SESSION['base_url'] . 'student/index.php');
	} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
		header("location:" . $_SESSION['base_url'] . "student/container.php");
	} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
		$_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
	} else {
		include "Controller/AdminController.php";

		$ac = new AdminController();
		
		if (isset($_POST['submitrec'])) {
			$examcode = $_SESSION['examcode'];
			$category = preg_replace('/\'/', "\'", $_SESSION['category']);
			$level = $_SESSION['q_level'];
			$sub = preg_replace('/\'/', "\'", $_SESSION['subject']);
		} else {
			echo -1;
			die;
		}
		if (empty($_POST['sample'])) {
			echo -1;
			die;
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
				
				$sql = "SELECT * FROM tab_ques WHERE Exam_Id = '$examcode' AND Q_ID = $qid;";
				$count = 0;
				try{
					$count = $conn->query($sql)->rowCount() ?? 0;
				} catch(Exception $e) {
					echo "Error: ". $e->getMessage();
				}

				// echo $qid."\t";

				switch ($count) {
					case 0:
						$qry1 = "insert into tab_ques set Exam_Id ='$examcode', Exam_type='$category', q_level='$level', q_type='$catG', Q_ID=$qid, Question='$Question',CODE='$CODE', ANS1='$ANS1', ANS2='$ANS2', ANS3='$ANS3', ANS4='$ANS4',  q_ans='$CORRECT', img='$img';";
						// echo $qry1;
						try {
							$res = $conn->query($qry1);
						} catch (Exception $e) {
							echo 'Message: INNER-B : ' . $e->getMessage();
							die;
						}
						break;
					default:
						continue;
				}
			}
			echo 1;
			die;
			
		}
	}
} catch (Exception $e) {
	echo 'Message: ' . $e->getMessage();
	die;
}