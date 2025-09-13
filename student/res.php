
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
	
	if($_SESSION['marks']=="off")
    {
		header("location: question_each.php?Qno=0");
    }
	$studentname = $_SESSION['email'];
?>

<br>
<title>Result Test</title>
<!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Result Dashboard</h4>
                  
                </div>
              </div>
     
		  <table id="tab_record" class="table">
				<thead class="thead-dark">
					<tr>
					  <th scope="col">Exam Code</th>
					  <th scope="col">Test Code</th>
					  <th scope="col">Total Questions</th>
					  <th scope="col">Right Answer</th>
					  <th scope="col">Wrong Answer</th>
					  <th scope="col">Skip Questions</th>
					  <th scope="col">Exam Date</th>
					  <th scope="col">Submission Time</th>
					  <th scope="col">Marks</th>      
					</tr>
				</thead>
				<tbody>
				<?php
					$qry1 = "select * from exam_result where studentid='$student_id' order by examdate desc"; 
					//echo $qry1;
					$res=$conn->query($qry1);
					while($row=$res->fetch(PDO::FETCH_ASSOC))
					{
				?>
					<tr>
					  <td><?php echo $row['examcode'];?></td>
					  <td><?php echo $row['testcode'];?></td>
					  <td><?php echo $row['total_questions'];?></td>
					  <td><?php echo $row['right_answer'];?></td>
					  <td><?php echo $row['wrong_answer'];?></td>
					  <td><?php echo $row['skip_question'];?></td>
					  <td><?php echo $row['examdate'];?></td>
					  <td><?php echo $row['submission_time'];?></td>
					  <td><?php echo $row['marks'];?></td>
					</tr>
				<?php
					}
				?>
				</tbody>
		 </table>
		

  <script>
	//document.addEventListener('contextmenu', event => event.preventDefault());
	document.onkeydown = function (e) 
	{
		return false;
	}
	window.history.forward(); 
	function noBack() { 
		window.history.forward(); 
	}
  </script>
       </div>
          </div>
          </div>
          </div><div>
	<div>
</div>
<?php include("footer.php")?>