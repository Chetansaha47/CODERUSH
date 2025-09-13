<?php
	session_start();
	if(!isset($_SESSION['email']))
	{
		header("location:index.php");
	}
	include("connection.php");
	
    
    // if(isset($_SESSION['all_question']))
    // {
    //     $data =  $_SESSION['all_question'];
    // }
    $index = $_GET['Qno'];
    $student_id = $_SESSION['email'];
    $examid = $_SESSION['examid'];
	$testcode = $_SESSION['testcode'];

    $ques=array();

    $qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
    //echo $qry1;
	$res=$conn->query($qry1);
	$count = $res->rowCount();
	
	$_SESSION['noquestions']= $count;
	echo $count;
    while($row=$res->fetch(PDO::FETCH_ASSOC))
    {
        $ques[] = $row;
    }
    //print_r($ques);
     
    $_SESSION['all_question'] = $ques;
	
	$_SESSION['student']="off"; 
	$_SESSION['editprofile']="off"; 
	$_SESSION['marks']="off"; 
	$_SESSION['question']="on"; 
	$_SESSION['exittest']="off"; 
	
	//print_r($ques);
    header("location: question_each.php?Qno=".$index);
	//header("location: question_each/".$index);
	//header("location: question/".$index);
    //header("location: question_each.php");
?>