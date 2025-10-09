<?php
    session_start();
	if(!isset($_SESSION['email']))
	{
		header("location:index.php");
	}
	include("dashboard.php");
	include("calTime.php");
	include_once "connection.php";
	
	if(isset($_SESSION['all_question']))
    {
        $data =  $_SESSION['all_question'];
    }
	
	if(isset($_SESSION['email']))
    {
        $student_id =  $_SESSION['email'];
    }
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
	if(isset($_SESSION['starttime']))
    {
        $starttime =  $_SESSION['starttime'];
    }
	if(isset($_SESSION['buffertime']))
    {
        $buffertime =  $_SESSION['buffertime'];
    }
	if(isset($_SESSION['duration']))
    {
        $duration =  $_SESSION['duration'];
    }
	
	if($_SESSION['question']=="off")
	{
		header("location:student_test.php");
	}
	
	
	
	//print_r($data);
	/*echo $student_id."<br>";
	echo $examid."<br>";
	echo $testcode."<br>";
	echo $noquestions."<br>";
	echo $examdate."<br>";
	echo $starttime."<br>";
	echo $buffertime."<br>";
	echo $duration."<br>";*/
	
    $Qno = $_GET['Qno'];
	//echo $Qno;
?>
	<style>
			.grid-container {
			  display: grid;
			  grid-template-columns: auto auto auto;
			  padding: 100px 10px;
			  
			}
			.grid-item {	  
			  
			  
			  
			}
	</style>
		<script>
		document.addEventListener('contextmenu', event => event.preventDefault());
		</script>
		<script>
			//document.addEventListener("DOMContentLoaded", fullScreen);
		document.addEventListener('contextmenu', event => event.preventDefault());
		</script>
		
		<title>Test Window</title>

	<div class="main-panel" >
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">CODERUSH TEST 2024</h4>
        </div>
		

		<!--<div class="col-md-12 d-flex align-items-stretch grid-margin">
					<div class="col-16">
					<div class="form-group">
					<div class="card">
						<div class="card-body">
							<p><b>Time Left: <b></p>
							<p id="countdown"></p>	
							<p>Total Question: <?php echo " ".count($data);?></p>	
							<p>Total Answered: <?php echo " ".$rowcount;?></p> 
					</div>
				</div>
			  </div>
			</div>
		 </div>-->
		 <?php
				$qry1= "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode' and student_ans <> ''";
				$res=$conn->query($qry1);
				$rowcount = $res->rowCount();
		?>
	
	<div class="bs-example">
    <div class="bg-success p-2 text-dark bg-opacity-25 d-flex justify-content-between">
							<div >Time Left: <b><span id="countdown"><span></div>
							<div >Total Answered: <?php echo " ".$rowcount;?></div> 
		</div>
       </div>
    <body id="fullbody" onload="myFunction('<?php echo $Qno ?>','<?php echo $noquestions ?>')">
	<!---<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #6ab187;">
		<a class="navbar-brand" href="#" class="font-weight-bold"><h3>CODERUSH 2024</h3></a>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		<span class="navbar-toggler-icon"></span>
		</button>
	</nav>--->
	</div>
	    <div class="Container grid-container" >
	
	<div class="col-md-12 d-flex align-items-stretch grid-margin">
      <div class="col-16">
			<div class="form-group">
			<div class="card">
                   <div class="card-body">
				   <div class="text-center">Total Question: <?php echo " ".count($data);?>	</div>
				   <br>
			<div class="left">
			<?php			
					$col = 5;
					$row = ceil($noquestions/$col);
					//echo $row."<br>";
					//echo $col."<br>";					
					$Q_sl=1;
					for($i=0;$i<$row;$i++)
					{
						for($j=0;$j<$col;$j++)
						{
							if($data[$Q_sl-1]['student_ans'] == '')
							{
				?>
							<button type="button" class="btn btn-info" style="width:53px; height:43px;" onclick="selectQuestion('<?php echo $Q_sl ?>')"><strong><?php echo $Q_sl; ?></strong></button>
				<?php
								if($Q_sl== $noquestions)
								{
									break;
								}
							}
							else
							{
				?>
							<button type="button" class="btn btn-dark" style="width:53px;height:43px;" onclick="selectQuestion('<?php echo $Q_sl ?>')"><strong><?php echo $Q_sl; ?></strong></button>
				<?php								
							}
							$Q_sl++;
						}					
						echo "<br><br>";
						/*if($i==$row-1)
						{
							break;
						}*/
					}
				?>
	</div></div>
		</div>
		</div>
		</div>
		</div>
		<div class="col-md-12 d-flex align-items-stretch grid-margin">
      <div class="col-16">
			<div class="form-group">
                <form name="myForm" action="submitanswer.php" method="post">
					<input type="hidden" name="questionno" id ="Q_no" value="<?php echo $Qno; ?>">
                    <h5 class="card-title py-2">Q<?php echo $data[$Qno]['ques_no'].". "; echo $data[$Qno]['question']; ?> </h5>
					<?php
                    if($data[$Qno]['qcode']!=null)
                    {
						$qcode = $data[$Qno]['qcode'];
						echo $qcode;
                    }

					//$ans[] = $row;
              		$opt=array($data[$Qno]['op1'],$data[$Qno]['op2'],$data[$Qno]['op3'],$data[$Qno]['op4']);

                    ?>                  
                    <div class="form-check">    
                        <input type="hidden" value="" name="answer" checked>                   
						<?php
						foreach ($opt as $choice) 
						{    
							if($choice == $data[$Qno]['student_ans']) 
							{
								echo "<input type='radio' value='$choice' name='answer' id='ans' checked>".$choice."<br>";
							}
							else
							{
								echo "<input type='radio' value='$choice' name='answer' id='ans'>".$choice."<br>";
							}           
                        } unset($choice);
						?>
                    </div>
					<br><br>
					
				</form>
            </div>
        </div>
		</div>

		

		
	</div>
	</div>	
	</div>
	<div class="card text-center">
	<div class="card" >
	<div class="card-header">
						<input type="submit" class="btn btn-success" name="answer-save" value="Save Answer">
						<button type="button" class="btn btn-primary" id="btn-next" onclick="next('<?php echo $Qno; ?>','<?php echo $noquestions; ?>')">Next Question</button>
						<input type="submit" class="btn btn-danger" name="submit-exit" value="Submit and Exit">
	</div>
	</div> 
		</div>
	</div> 
		
		<?php
			// print_r($_SESSION['each_question']);
			// echo "<br>";
			//function showQuestion($data)
			//{
			// echo $data['ques_no']." ";
			// echo $data['question']."<br>";
			// echo $data['qphoto']."<br>";
			// echo $data['op1']."<br>";
			// echo $data['op2']."<br>";
			// echo $data['op3']."<br>";
			// echo $data['op4']."<br>";
		?>
		<script>
			function next(Qno,total)
			{
				//alert("hi");
				if(parseInt(Qno)==parseInt(total)-1)
				{
					//alert("Hello");
					document.getElementById("btn-next").disabled = true;
				}
				else
				{
					Qno=parseInt(Qno)+1;
					window.location = 'question_each.php?Qno='+Qno;
					//window.location = 'question_each/'+Qno;
					//window.location = Qno;
				}
			}
			
			function selectQuestion(Qno)
			{
				Qno=parseInt(Qno)-1;
				window.location = 'question_each.php?Qno='+Qno;
				//window.location = 'question_each.php'+Qno;
				//window.location = Qno;
			}
			function myFunction(Qno,total_ques)
			{
				if(((parseInt(Qno))+1)== total_ques)
				{
					document.getElementById("btn-next").disabled = true;
				}
			}			
			
			const startingMinutes = "<?php echo $duration?>";			
			const countdoenEl = document.getElementById('countdown');	
			
			var lock_status = 0
			if(localStorage.getItem("lock_status"))
			{
				//lock_status = parseInt(localStorage.getItem('lock_status'))+1;
				lock_status = localStorage.getItem('lock_status');
				lock_status++;
				localStorage.setItem('lock_status', lock_status);
				//alert("Increment  "+lock_status);
			} 
			else
			{
				localStorage.setItem('lock_status', 0);
			}	
			
			if(localStorage.getItem("time"))
			{
				var time = localStorage.getItem('time');
			} 
			else
			{
				var time = parseInt(startingMinutes)*60;
			}			
			updateCountdown();
			var x = setInterval(updateCountdown,1000);			
			
			function updateCountdown()
			{
				const minutes = Math.floor((time)/60);
				let seconds = time%60;
				if(seconds<0)
				{
					clearInterval(x);
					//localStorage.clear();
					
					var qno = document.getElementById("Q_no").value;
					var ans = $("input[type='radio'][name='answer']:checked").val();
					window.location = 'submitanswer.php?qno='+qno+'&ans='+ans;
				}
				else if(seconds<10)
				{
					countdoenEl.innerHTML = `${minutes} : 0${seconds}`;
					time--;
					localStorage.setItem('time', time);
				}
				else
				{
					countdoenEl.innerHTML = `${minutes} : ${seconds}`;
					time--;
					localStorage.setItem('time', time);
				}				
			}
			
			 document.onkeydown = function (e) 
			 {
			 	return false;
			 }
			 window.onblur = function () 
			 {
			// 	 //output.innerHTML += "browser tab is changed </br>";
			 	 //lock_status = parseInt(lock_status)+1;
			// 	 //document.write(lock_status);
			// 	 //alert(localStorage.getItem("lock_status"));
			 	 //if((value = parseInt(localStorage.getItem("lock_status"))) < 2)
			 	 //{
			 			//alert(value+"  Worning: Don't Nevigate to the other Page. Next Time Your Profile Will Be Locked.."+lock_status);
			 	 //}
				 
			// 	 //myFunction();
			 	 //window.location = 'logout.php';
			 }
			/*function myFunction() 
			{
				var value = 1;
				document.cookie = escape("check_navigation") + "=" +  escape(value) + "; path=/";
				
			}*/
		</script>
	</div></div>
	<?php include("footer.php")?>
	