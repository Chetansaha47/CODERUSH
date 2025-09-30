<?php session_start();
include("connection.php");
if( !isset($_SESSION['u_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) &&  $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
	if (isset($_POST['save_student'])) {
		$exam_id = $_SESSION['examid'];
		$email = $_SESSION['user_id'];
		$e_type = $_SESSION["E_Type"];
		//echo "<br> e type - ". $e_type;

		/*$STH =$conn -> prepare( "SELECT count(*)+1 as 'ID' FROM test_link where state=1" );
     $exe=$STH -> execute();
     if($result = $STH ->fetch(PDO::FETCH_ASSOC)){

       if (!empty($result['ID'])){
         $_SESSION['T_id']=$result['ID'];
         //echo $_SESSION['Q_id']; 
       }
       else{
         echo "None";
       }
     } */
	}

	//echo "hi am ";
	if (empty($_POST['sample'])) {
		$_SESSION['status'] = "<span style='color:red'>Atleast One Student Should Select</span>";
		echo "Atleast One Student Should be Selected";
		header("location:map_student_test.php");
	} else {
		$sample = explode(',', $_POST['sample']);
		//$level=$_POST['q_level'];
		//$Subject=$_POST['q_type'];
		//echo "<br> my table - "; 
		// echo "<br> single element - ".$sample[1]."<br>";
		//echo $examcode."<br>";
		//echo $category."<br>";
		$qry1 = "select * from tab_userprof where email in(";
		$length = count($sample);
		//echo "Length of array- " .$length;
		for ($i = 0; $i < $length; $i++) {
			$qry1 = $qry1 . "'$sample[$i]',";
			//echo $sample[$i]."<br>";
		}
		$qry1 = substr($qry1, 0, -1);
		$qry1 = $qry1 . ")";
		//echo $qry1;

		$result = array();
		$testcode = array();
		$temp_testcode = '';
		$res = $conn->query($qry1);
		$res = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
		$i = 0;
		//while($row=$res->fetch_assoc())
		foreach ($res as $row) {
			$result[] = $row;
			//print_r($result)."<br>";
			//$temp_testcode=$exam_id;
			$temp_testcode = $result[$i]['uniroll'];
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

		//$qry1 = "delete from test_link where exam_id='$examcode'";
		//echo $qry1."<br>";
		//$conn->query($qry1);
		for ($i = 0; $i < $len; $i++) {
			$semail = $result[$i]['email'];
			// $Question=$result[$i]['Question'];
			// $CODE=$result[$i]['code'];
			// $ANS1=$result[$i]['ANS1'];
			// $ANS2=$result[$i]['ANS2'];
			// $ANS3=$result[$i]['ANS3'];
			// $ANS4=$result[$i]['ANS4'];
			//$CORRECT=$result[$i]['CORRECT'];
			$qry1 =  "insert into test_link set examid ='$exam_id', E_Type='$e_type', testcode='$testcode[$i]', studentid='$semail', login_status=0, lock_status=0, completed=0";
			//echo $qry1."<br>";
			$res = $conn->query($qry1);
		}
		echo 1;
		//header("location:map_student_test.php");
	}
}
