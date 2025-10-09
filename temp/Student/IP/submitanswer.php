<script>
	localStorage.clear();
</script>
<input type="text" id="ans" value="<?php echo $total_answer; ?>">
<?php
    session_start();
	if(!isset($_SESSION['email']))
	{
		header("location:index.php");
	}
	include_once "connection.php";

    $student_id = $_SESSION['email'];
    if(isset($_SESSION['total_ques']))
    {
        $total_ques =  $_SESSION['total_ques'];
    }
    if(isset($_SESSION['examid']))
    {
        $examid =  $_SESSION['examid'];
    }
    if(isset($_SESSION['testcode']))
    {
        $testcode =  $_SESSION['testcode'];
    }
	if(isset($_SESION['total_answer']))
    {
        $total_answer = $_SESION['total_answer'];
        
    }
	
    if (isset($_POST['answer-save'])) //For Save Answer
    {
		
        $questionno = $_POST['questionno']+1;
        $answer = $_POST['answer'];
		
		// echo $student_id.'<br>';
		// echo $total_ques.'<br>';
		// echo $examid.'<br>';
		// echo $testcode.'<br>';
		// echo $questionno.'<br>';
		// echo $answer.'<br>';
		
        if($answer != '')
        {
            $qry1 = "update current_test set student_ans='$answer' where ques_no='$questionno' and studentid='$student_id' and examid='$examid' and testcode='$testcode'" ;
            //echo $qry1;

            $conn->query($qry1);
            //echo 'Hi';
            //header("location:question_each?Qno=".$questionno-1);
			//header("location:question/".$questionno-1);
            //$total_answer = $total_answer+1;
            $q = $questionno-1;
            echo $q;
			header("location:loadallquestions.php?Qno=".$q);
        }
		else
		{
            $q = $questionno-1;
            echo $q;
			//header("location:question_each/".$questionno-1);
			header("location:question_each.php?Qno=".$q);
		}		
    }
	
    if (isset($_POST['submit-exit'])) // For Submit and Exit
    {
        $questionno = $_POST['questionno']+1;
        $answer = $_POST['answer'];
        
        $qry1 = "update current_test set student_ans='$answer' where ques_no='$questionno' and studentid='$student_id' 
        and examid='$examid' and testcode='$testcode'" ;
        //echo $qry1;

        $conn->query($qry1);

        $qry1 = "update test_link set completed=1,login_status=0 where studentid='$student_id' and examid='$examid' and testcode='$testcode'" ;
        $conn->query($qry1);
				
		////////// SET SESSION VARIABLE FOR EACH PAGE ////////////////////////
			$_SESSION['student']="on"; 
			$_SESSION['editprofile']="on"; 
			$_SESSION['marks']="on"; 
			$_SESSION['question']="off"; 
			$_SESSION['exittest']="on"; 
	/////////////////////////////////////////////////////////////////////////
		
        header("location:exitTest.php");
    }
  
    if(isset($_GET['qno'])) // For Auto Submit
	{
		$questionno = $_GET['qno'];
		$answer = $_GET['ans'];
		$qry1 = "update current_test set student_ans='$answer' where ques_no='$questionno' and studentid='$student_id' 
        and examid='$examid' and testcode='$testcode'" ;
        //echo $qry1;

        $conn->query($qry1);

        $qry1 = "update test_link set completed=1,login_status=0 where studentid='$student_id' and examid='$examid' and testcode='$testcode'" ;
        $conn->query($qry1);
		
    		
		////////// SET SESSION VARIABLE FOR EACH PAGE ////////////////////////
			$_SESSION['student']="on"; 
			$_SESSION['editprofile']="on"; 
			$_SESSION['marks']="on"; 
			$_SESSION['question']="off"; 
			$_SESSION['exittest']="on"; 
	/////////////////////////////////////////////////////////////////////////
		
        header("location:exitTest.php");
	}
?>
