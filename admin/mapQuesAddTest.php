<?php

// //echo "hi am ";
// echo $_REQUEST['examcode'];

// 	if(isset($_REQUEST['examcode']))
// 	{
// 		$examcode=$_REQUEST['examcode'];
// 	}
// 	if(isset($_REQUEST['category']))
// 	{
// 		$category=$_REQUEST['category'];
// 	}
// 	if(empty($_REQUEST['sample']))
// 		{
// 			$_SESSION['status'] = "<span style='color:red'>Atleast One Student Should Select</span>";
//             echo "Atleast One Student Should Selec";
// 			//header("location:map_ques.php");
// 		}
// 		else
// 		{
// 			$sample=$_REQUEST['sample'];
//             $level=$_REQUEST['q_level'];
//             $Subject=$_REQUEST['q_type'];
//             echo "<br> my table - ";
// 			print_r ($sample);
// 			echo "<br> single element - ".$sample[1]."<br>";
// 			//echo $examcode."<br>";
// 			//echo $category."<br>";
// 			$qry1 = "select * from tab_mcq where Q_ID in(";
// 			$length = count($sample);
// 			echo "Length of array- " .$length;
// 			for($i=0;$i<$length;$i++)
// 			{
// 				$qry1=$qry1."'$sample[$i]'";
//                 echo $sample[$i]."<br>";
// 			}
// 			//$qry1 = substr($qry1,0,-1);
// 			$qry1 = $qry1.")";
// 			//echo $qry1;

// 			$result = array(); 
// 			$testcode = array();
// 			$temp_testcode = '';
// 			$res=$conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
// 			$i=0;
// 			foreach($res as $row)
// 			{
// 				$result[]=$row;
// 				print_r($result)."<br>";
// 				$temp_testcode=$examcode;
// 				$temp_testcode = $temp_testcode.$result[$i]['Q_ID'];
// 				$testcode[] = $temp_testcode;
// 				$i++;
// 			}
// 			// echo "<br>";
// 			// echo $result[0]['Question'];
// 			echo "<br>";
// 			print_r($testcode);

// 			$len = count($testcode);
// 			echo $len;
// 			echo "<br>";

// 			$qry1 = "delete from tab_ques where exam_id='$examcode' and Exam_type='$category'";
//             echo $qry1."<br>";
// 			//$conn->query($qry1);
// 			for($i=0;$i<$len;$i++)
// 			 {
// 				$qid=$result[$i]['Q_ID'];
//                 $Question=$result[$i]['Question'];
//                 $CODE=$result[$i]['code'];
//                 $ANS1=$result[$i]['ANS1'];
//                 $ANS2=$result[$i]['ANS2'];
//                 $ANS3=$result[$i]['ANS3'];
//                 $ANS4=$result[$i]['ANS4'];
//                 $CORRECT=$result[$i]['CORRECT'];
// 				$qry1 =  "insert into tab_ques set Exam_Id ='$examcode', Exam_type='$category', q_level='$level', q_type='$Subject', Q_ID=$qid, Question=0,CODE='$CODE', ANS1='$ANS1', ANS2='$ANS2', ANS3='$ANS3', ANS4='$ANS4',  q_ans='$CORRECT'";
// 				echo $qry1."<br>";
// 				//$res=$conn->query($qry1);
// 			}
// 			//header("location:map_ques.php");
// 		}


?>

<?php session_start();
try {
	if( !isset($_SESSION['u_type']) ) {
		header("location:" . $_SESSION['base_url'] . 'student/index.php');
	} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
	header("location:" . $_SESSION['base_url'] . "student/container.php");
	} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
	$_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
	}else {
		include("connection.php");

		// print_r($_SESSION);die;
		if (isset($_POST['submitrec'])) {
			$examcode = $_SESSION['examcode'];
			$category = $_SESSION['category'];
			$level = $_SESSION['q_level'];
			$sub = $_SESSION['subject'];
			// echo "<br>". $sub;
			// echo "<br>". $level;
			// echo "<br>". $category;
			// echo "<br>". $examcode;
		}
		if (empty($_POST['sample'])) {
			$_SESSION['status'] = "<span style='color:red'>Atleast One Student Should Select</span>";
			// echo "Atleast One Student Should Selec";
			//header("location:map_ques.php");
		} else {
			$sample = $_POST['sample'];
			//$level=$_POST['q_level'];
			//$Subject=$_POST['q_type'];
			// echo "<br> my table - ";
			// print_r ($sample);
			// echo "<br> single element - ".$sample[1]."<br>";
			//echo $examcode."<br>";
			//echo $category."<br>";
			$qry1 = "select * from tab_mcq where Q_ID in(";
			$length = count($sample);
			//echo "Length of array- " .$length;
			for ($i = 0; $i < $length; $i++) {
				$qry1 = $qry1 . "'$sample[$i]',";
				//echo $sample[$i]."<br>";
			}
			$qry1 = substr($qry1, 0, -1);
			$qry1 = "$qry1)";
			//echo $qry1;

			$result = [];
			$testcode = [];
			$temp_testcode = '';
			try{
				$res = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
			} catch (Exception $e) {
				echo 'Message: INNER-A : ' . $e->getMessage();
				die;
			}
			$i = 0;
			foreach ($res as $row) {
				$result[] = $row;
				//print_r($result)."<br>";
				$temp_testcode = $examcode;
				$temp_testcode = $temp_testcode . $result[$i]['Q_ID'];
				$testcode[] = $temp_testcode;
				$i++;
			}
			// echo "<br>";
			// echo $result[0]['Question'];
			// echo "<br>";
			// print_r($testcode);

			$len = count($testcode);
			// echo $len;
			// echo "<br>";

			//$qry1 = "delete from tab_ques where exam_id='$examcode' and Exam_type='$category'";
			//echo $qry1."<br>";
			//$conn->query($qry1);
			for ($i = 0; $i < $len; $i++) {
				$qid = $result[$i]['Q_ID'];
				$Question = $result[$i]['Question'];
				$CODE = $result[$i]['code'];
				$ANS1 = $result[$i]['ANS1'];
				$ANS2 = $result[$i]['ANS2'];
				$ANS3 = $result[$i]['ANS3'];
				$ANS4 = $result[$i]['ANS4'];
				$CORRECT = $result[$i]['CORRECT'];
				$img = $result[$i]['img'];
				$qry1 =  "insert into tab_ques set Exam_Id ='$examcode', Exam_type='$category', q_level='$level', q_type='$sub', Q_ID=$qid, Question='$Question',CODE='$CODE', ANS1='$ANS1', ANS2='$ANS2', ANS3='$ANS3', ANS4='$ANS4',  q_ans='$CORRECT', img='$img';";
				//echo $qry1."<br>";
				try{
					$res = $conn->query($qry1);
				} catch(Exception $e) {
					echo 'Message: INNER-B : ' . $e->getMessage();
					die;
				}
			}
			echo "<script>if(confirm('Questions have been maped successfully!')){location.href = 'map_ques_test.php';}</script>";
			//header("location:map_ques_test.php");
		}
	}
} catch (Exception $e) {
	echo 'Message: ' . $e->getMessage();
	die;
}
?>