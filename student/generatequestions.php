<?php
	session_start();
	if(!isset($_SESSION['email']))
	{
		header("location:index.php");
	}	
	include("connection.php");
	
	$student_id=$_SESSION['email'];
	$examid=$_GET['examid'];
	$testcode=$_GET['testcode'];
	$noquestions=$_GET['noquestions'];
	$examdate=$_GET['examdate'];
	$starttime=$_GET['starttime'];
	$buffertime=$_GET['buffertime'];
	$duration=$_GET['duration'];	
	$lock_status = $_GET['lock_status'];
	
	$starttime = substr($starttime, 0, -3);
	
	$_SESSION['examid'] = $examid;
	$_SESSION['testcode'] = $testcode;
	//$_SESSION['noquestions'] = $noquestions;
	$_SESSION['examdate'] = $examdate;
	$_SESSION['starttime'] = $starttime;
	$_SESSION['buffertime'] = $buffertime;		
	$_SESSION['duration'] = $duration;
	$_SESSION['lock_status'] = $lock_status;
	
	 echo $student_id."<br>";
	 echo $examid."<br>";
	 echo $testcode."<br>";
	 echo $noquestions."<br>";
	 echo $examdate."<br>";
	 echo $starttime."<br>";
	 echo $buffertime."<br>";
	 echo $duration."<br>";
	
	//$ques=array();


	$ip = ''; 
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) 
        $ip = $_SERVER['HTTP_CLIENT_IP']; 
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) 
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR']; 
    elseif (!empty($_SERVER['REMOTE_ADDR'])) 
        $ip = $_SERVER['REMOTE_ADDR']; 

	$qry1 = "select * from logtable where sid='$student_id' and examid='$examid' and examcode='$testcode'";
	//echo $qry1;
	$res=$conn->query($qry1);
	//$rowcount = mysqli_num_rows( $res );
	//if($res>0)
	$count = $res->rowCount();
	
	if($count > 0)
	{
		$row=$res->fetch(PDO::FETCH_ASSOC);
		if($row['ipaddress']!=$ip)
		{
			$_SESSION['ipmissmatched'] = "<span style='color:red'>IP Address is nt matched ..!!</span>";
			header("location:student_test.php");
		}
	}
	else
	{
		date_default_timezone_set('Asia/Kolkata'); // CDT
		$current_date = date('Y-m-d H:i:s');  
		$x = array();
		$x = explode(" ",$current_date);
		$date = $x[0];
		$time = $x[1];
		$qry1 = "insert into logtable set examid='$examid', examcode='$testcode',sid='$student_id',loginDate='$date',loginTime='$time',ipaddress='$ip'";
    	$res=$conn->query($qry1);
	}
	$qry1 = "update test_link set login_status=1 where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
	$res=$conn->query($qry1);
	
	$qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
	echo $qry1;
	$res=$conn->query($qry1);
	$count = $res->rowCount();
	echo "<br> Number of Rows: ".$count."<br>";
	if($count > 0)
	{
		// while($row=$res->fetch_assoc())
		// {
		// 	$ques[] = $row;
		// }
		// $_SESSION['all_question'] = $ques;
		echo "<br> Already Generated<br>";
		header("location:loadallquestions.php?Qno=0");
		
	}
	else
	{
		$category = array();
		$sel="select * from category_student where sid='$student_id'";
		$res=$conn->query($sel);

		while($row=$res->fetch(PDO::FETCH_ASSOC)){
			$category[] = $row['cname']." ";	
		}
		
		$sel = "SELECT * FROM tab_ques WHERE Exam_Id='$examid' and ";
		foreach($category as $i)
		{
			$sel=$sel." q_type='".$i."' OR";
		}
		$sel = substr($sel, 0, -2);
		$sel=$sel."ORDER BY Rand() Limit ".$noquestions;
		
		$rs=$conn->query($sel);
		$questionid=1;
		//$ques=array();
		echo "<br>".$sel;
		//$data = $conn->query($sel)->fetch(PDO::FETCH_ASSOC);
		
		while($row=$rs->fetch(PDO::FETCH_ASSOC))
		{
		//if($data > 0)
		  //{         
			//	echo "<br>Hello<br>";
		  //foreach($data as $row){
		//while($row=$rs->fetch(PDO::FETCH_ASSOC))
		//{
			//$ques[] = $row;
			$opt=array($row['ANS1'],$row['ANS2'],$row['ANS3'],$row['ANS4']);
			//print_r($opt);
			shuffle($opt);
			$question = $row['Question'];
			//$aphoto = $row['aphoto'];
			$op1=$row['ANS1'];
			$op2=$row['ANS2'];
			$op3=$row['ANS3'];
			$op4=$row['ANS4'];
			$qcode=$row['CODE'];
			$ans=$row['q_ans'];
			$qry1 = "INSERT INTO current_test SET studentid='$student_id', examid='$examid', testcode='$testcode', ques_no=$questionid, 
			question='$question',qcode='$qcode',op1='$op1',op2='$op2',op3='$op3',op4='$op4',ans='$ans'";
			echo "<br><br>";
			//echo $qry1;
			$conn->query($qry1);
			$questionid++;
		}
		// $qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
		// $res=$con->query($qry1);
		// while($row=$res->fetch_assoc())
		// {
		// 	$ques = $row;
		// }
		// $_SESSION['all_question'] = $ques;
		echo "<br> 1st Time Generated<br>";
		header("location:loadallquestions.php?Qno=0");		
	}
?>