<script language="javascript" src="serverDate.js"></script>
<script>
	localStorage.clear();
	
	window.history.forward(); 
	function noBack() { 
		window.history.forward(); 
	} 
	document.addEventListener('contextmenu', event => event.preventDefault());
	
	document.onkeydown = function (e) 
	{
		return false;
	}
	var st = srvTime();
	var dt = new Date(st);
	//var now = dt.getTime();	
	h = dt.getHours();
	m = dt.getMinutes();
	s = dt.getSeconds();
	time = h+":"+m+":"+s;
	//alert(time);
	//document.write(h+":"+m+":"+s);
	function myFunction() 
	{
		document.cookie = escape("time") + "=" +  escape(time) + "; path=/";
	}
	
</script>

<?php  
	session_start();
	if(!isset($_SESSION['email']))
	{
		header("location:index.php");
	}
	include("connection.php");
	include("dashboard.php");
	include("calTime.php");
	
	$student_id = $_SESSION['email'];
	
	if(isset($_SESSION['examid']))
	{
		$examid =  $_SESSION['examid'];
	}
	if(isset($_SESSION['testcode']))
	{
		$testcode =  $_SESSION['testcode'];
	}
	if(isset($_SESSION['noquestions']))
    {
        $noquestions =  $_SESSION['noquestions'];
    }
	if(isset($_SESSION['examdate']))
    {
        $examdate =  $_SESSION['examdate'];
    }
	
	if($_SESSION['exittest']=="off")
    {
		header("location: question_each?Qno=0");
    }
	
	if($_SESSION['exittest']=="off" && $_SESSION['question']=="off")
    {
		header("location: student");
    }
	
	$ra = 0;
	$wa = 0;
	$sa = 0;
	$marks = 0;
	
	date_default_timezone_set('Asia/Kolkata'); // CDT
	$current_date = date('Y-m-d H:i:s');  
	
	$x = array();
	$x = explode(" ",$current_date);
	$date = $x[0];
	
	$time = $x[1];

	$qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
	//echo $qry1;
	$res=$conn->query($qry1);
	while($row=$res->fetch(PDO::FETCH_ASSOC))
	{
		//echo $row['student_ans']."<br>";
		if($row['ans'] == $row['student_ans'])
		{
			$marks++;
			$ra++;
		}
		else if($row['student_ans'] == '')
		{
			//echo "hi<br>";
			$sa++;
		}
		else
		{
			$wa++;
		}
	}  
	
	$qry1 = "Insert into exam_result set examcode='$examid', testcode='$testcode', studentid='$student_id', total_questions='$noquestions', right_answer='$ra', wrong_answer='$wa', skip_question='$sa', examdate='$examdate', submission_time='$time', marks='$marks'";	    
	$conn->query($qry1);	
	
	$qry1 = "delete from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
	$conn->query($qry1);
	//echo $qry1;
	
	$qry1 = "delete from logtable where sid='$student_id' and examid='$examid' and examcode='$testcode'";
	$conn->query($qry1);
	unset($_SESSION['total_answer']);

	$_SESSION['exittest']="off"; 
	
?>



<div class="container-fluid" style="height: 450px;">
    <div class="row text-center">
        <div class="col-md-12 dashhead" style="padding-top: 100px;">
        <br>
            <h1> Congratulation ...!!</h1>
            <h2>Your Answer Has Been Submitted Successfully..</h2>
        
        </div>
    </div>
</div>
             
 <?php include("footer.php")?>