<script>
	var lock_status = localStorage.getItem('lock_status')
	if(lock_status == 2)
	{
		localStorage.removeItem("lock_status");
	}
</script>

<?php
//session_start();
// include("connection.php");
//$_SESSION['user_id']=null;
//session_unset();
//header("location:index.php");
?>


<?php
session_start();
include("connection.php");
if(isset($_SESSION['lock_status']))
{
	$lock_status = $_SESSION['lock_status']+1;
}
if(isset($_SESSION['examid']))
{
	$examid = $_SESSION['examid'];
}
if(isset($_SESSION['testcode']))
{
	$testcode = $_SESSION['testcode'];
}
if(isset($_SESSION['student_id']))
{
	$student_id = $_SESSION['student_id'];
}
if(isset($_SESSION['lock_status']) && isset($_SESSION['examid'])&& isset($_SESSION['testcode']))
{
	$qry1 = "update test_link set lock_status=$lock_status where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
	//echo $qry1;
	$res=$conn->query($qry1); 
}

?>
<script type="text/javascript">
    window.location="index.php";
</script>

<?php
	session_destroy();
?>