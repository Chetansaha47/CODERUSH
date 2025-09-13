<?php  
  session_start();
  if(!isset($_SESSION['student_id'])){
    header("location:index");
  }
  include("db.php");
  $student_id = $_SESSION['student_id'];
  
  if($_SESSION['student']=="off")
  {
	  header("location: question_each?Qno=0");
  }
  
  include "calTime.php";
  //echo $student_id;
  $date = '';
  $time = '';

  date_default_timezone_set('Asia/Kolkata'); // CDT
  $current_date = date('Y-m-d H:i:s');  
  //echo $current_date;
  $x = array();
  $x = explode(" ",$current_date);
  $date = $x[0];
  //$date = str_replace("/","-",$date);
  $time = $x[1];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>CODERUSH 2024</title>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
      <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
	  <script language="javascript" src="serverDate.js"></script>
	  <script language="javascript" src="calTime.js"></script>
	  <script>
		//document.addEventListener('contextmenu', event => event.preventDefault());
		
		//Current Date and Time
		// var st = srvTime();
		// var dt = new Date(st);	
		// var y = dt.getFullYear();
		// var m = dt.getMonth()+1;
		// if(m<10)
		// {
		// 	m="0"+m;
		// }
		// var d = dt.getDate();
		// if(d<10)
		// {
		// 	d="0"+d;
		// }
		// var date = y+"-"+m+"-"+d;
		
		// var h = dt.getHours();
		// var m = dt.getMinutes();
		// if(h<9)
		// {
		// 	h="0"+h;
		// }
		// if(m<9)
		// {
		// 	m="0"+m;
		// }
		// s = dt.getSeconds();
		// if(s<9)
		// {
		// 	s="0"+s;
		// }
		// var time = h+":"+m+":"+s;
		
		// function myFunction() 
		// {
		// 	document.cookie = escape("date") + "=" +  escape(date) + "; path=/";
		// 	document.cookie = escape("time") + "=" +  escape(time) + "; path=/";
		// }
	  </script> 
		
	  <style>
			.popup-box{
			/*display: none;*/
			position: fixed;
			text-align: center;
			width: 100%;
			height: 100%;
			z-index: 10;
			top: 0;
			left: 0;
		}

		.popup-inner{
			max-width: 300px;
			min-height: 160px;
			background: white;
			box-shadow: rgba(22, 31, 39, 0.42) 0px 60px 123px -25px, rgba(19, 26, 32, 0.08) 0px 35px 75px -35px;
			border-color:
				rgb(213, 220, 226)
				rgb(213, 220, 226)
				rgb(184, 194, 204);			
			
			border-radius: 25px;
			padding: 15px;
			margin: auto;
			top: 25%;
			position: relative;
		}
		.popup-msg{
			font-weight: bold;
			color: black;
			padding: 20px 20px 0 20px;
			fint-size: 40px;
			/*background-color: green;*/
		}

		/*.next-step-btn{
			margin:20px auto 0;
		background: linear-gradient(rgb(204,0,0), rgb(130,0,0));
		filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#015eab', endColorstr='#10276b');
			border: none !important;
			padding: 10px 40px !important;
			color: #fff !important;
			font-weight: bold;
			border-radius: 3px;
			cursor: pointer;
		}
		*/
		.transparent-layer{
			position: fixed;
			width: 100%;
			height: 100%;
			background: white;
			opacity: 0.0;
		overflow: hidden;
		} 
	  
	  </style>  
	  
  </head>
<body onload="myFunction()">
  <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #6ab187;"">
    <a class="navbar-brand" href="#" class="font-weight-bold"><h3>CODERUSH 2024</h3></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="student"><h5>Home</h5> <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item active">
          <a class="nav-link" href="editprofile"><h5>Edit Profile</h5></a>
        </li>
        <!-- <li class="nav-item active">
          <a class="nav-link" href="category.php"><h5>Select Quiz</h5></a>
        </li> -->
      
        <li class="nav-item active">
          <a class="nav-link " href="res"><h5>Results</h5></a>
        </li>
        
      </ul>
        <?php
            $student_id = $_SESSION['student_id'];
            $sel="SELECT * FROM user_details WHERE studentmail='$student_id'";
            $rs=$con->query($sel);
            if($rs->num_rows>0){
                $row=$rs->fetch_assoc();
            }
			$_SESSION['studentname'] = $row['studentname'];
            //  echo $row['studentname'];
        ?>
      <div class="d-flex" style="padding: 0 10px;">
              <a class="btn btn-light"><?php echo $row['studentname']; ?></a>
      </div>    
      <div class="d-flex">
              <a class="btn btn-danger" href="logout">Logout</a>    
      </div>
    </div>
  </nav>


<div class="container-fluid">
    <div class="row text-center">
      <div class="col-md-12 dashhead">
      <br>
        <h2> EXAM SCHEDULE</h2>
        <!-- <form action="ins-setexam.php" method="post" enctype="multipart/form-data"> -->
        <form action="" method="post" enctype="multipart/form-data">
          <!--<p style="font-size:20px; color:blue;">Exam Record</p>-->
          <p>
          <table id="tab_record" class="table">
            <thead class="thead-dark">
                    <tr>
                      <th scope="col">Exam Code</th>
                      <th scope="col">Test Code</th>
                      <th scope="col">Description</th>
                      <th scope="col">Total Questions</th>
                      <th scope="col">Exam Date</th>
                      <th scope="col">Start Time</th>
                      <th scope="col">Duration (Minutes)</th>
                      <th scope="col">Action</th>        
                    </tr>
            </thead>

            <?php 
              $student_id = $_SESSION['student_id'];
              $x=$student_id;
			//   if (isset($_COOKIE['date']))
			//   {
			// 	  $date =  $_COOKIE["date"];
			// 	  //echo $date;
			//   }
			//   if (isset($_COOKIE['time']))
			//   {
			// 	  $time =  $_COOKIE["time"];
			// 	  //echo $time."<br>";
			//   }
			 
			  
			  //echo $date."<br>";
			  //echo $time."<br>";
			  
			  	$time = date_parse($time);
				$time = $time['hour'] * 3600 + $time['minute'] * 60 + $time['second'];

              //echo $student_id ;
                $sel="SELECT  test_link.examid,test_link.testcode,test_link.completed,test_link.login_status,test_link.lock_status,exam_link.description,exam_link.noquestions,exam_link.examdate,exam_link.starttime,exam_link.buffertime,exam_link.endtime,exam_link.duration,exam_link.active FROM exam_link INNER JOIN test_link ON test_link.examid=exam_link.examid WHERE test_link.studentid='$student_id' and exam_link.active=1";
                $rs=$con->query($sel);
                while($row=$rs->fetch_assoc()){   
					$starttime = TimeCalculation($row['starttime']);
					$endtime = TimeCalculation($row['endtime']);
					//echo $starttime." ".$endtime."<br>";
					$buffertime = TimeCalculation($row['buffertime']);
					
            ?>
            <tbody>
                    <tr>
                      <td><?php echo $row['examid'];?></td>
                      <td><?php echo $row['testcode'];?></td>
                      <td><?php echo $row['description'];?></td>
                      <td><?php echo $row['noquestions'];?></td>
                      <td><?php echo $row['examdate'];?></td>
                      <td><?php echo $row['starttime'];?></td>
                      <td><?php echo $row['duration'];?></td>
					  <?php
					  //echo $row['status'];
					  //$starttime = substr($row['starttime'], 0, -3);

					  
					  $starttime = date_parse($starttime);
					  $starttime = $starttime['hour'] * 3600 + $starttime['minute'] * 60 + $starttime['second'];

					  $endtime = date_parse($endtime);
					  $endtime = $endtime['hour'] * 3600 + $endtime['minute'] * 60 + $endtime['second'];
					  //echo $time." ".$starttime." ".$endtime."<br>";
					  
					  if(($date > $row['examdate'])|| (($date == $row['examdate'])&& $time>$endtime))
					  {
					  ?>
						<td><button type="button" class="btn btn-danger" id="start_test" onclick="StartTest('<?php echo $row['examid'];?>','<?php echo $row['testcode'];?>','<?php echo $row['noquestions'];?>','<?php echo $row['examdate'];?>','<?php echo $row['starttime'];?>','<?php echo $row['buffertime'];?>','<?php echo $row['duration'];?>','<?php echo $row['login_status'];?>','<?php echo $row['completed'];?>','<?php echo $row['lock_status'];?>')" >Test Expired</button></td>
					  <?php
					  }
					  else if(($date == $row['examdate'])&&($row['completed'] == 1))
					  {
					  ?>
						<!---<td><button type="button" class="btn " id="start_test" style="color: orange; opacity: 0.6; cursor: not-allowed">Test Completed</button></td>--->
						<td><button type="button" class="btn btn-dark" id="start_test"  onclick="StartTest('<?php echo $row['examid'];?>','<?php echo $row['testcode'];?>','<?php echo $row['noquestions'];?>','<?php echo $row['examdate'];?>','<?php echo $row['starttime'];?>','<?php echo $row['buffertime'];?>','<?php echo $row['duration'];?>','<?php echo $row['login_status'];?>','<?php echo $row['completed'];?>','<?php echo $row['lock_status'];?>')">Test Completed</button></td>
					  <?php
					  }
					  else if(($date == $row['examdate'])&& $time> $starttime && $time< $endtime && $row['lock_status'] == 2 )
					  {
					  ?>
						 <td><button type="button" class="btn btn-warning" id="start_test" onclick="StartTest('<?php echo $row['examid'];?>','<?php echo $row['testcode'];?>','<?php echo $row['noquestions'];?>','<?php echo $row['examdate'];?>','<?php echo $row['starttime'];?>','<?php echo $row['buffertime'];?>','<?php echo $row['duration'];?>','<?php echo $row['login_status'];?>','<?php echo $row['completed'];?>','<?php echo $row['lock_status'];?>')">
                         Test Locked</button></td>
					  <?php
					  }		
					  else if(($date == $row['examdate'])&& $time> $starttime && $time< $endtime && $row['completed'] == 0 && $row['lock_status'] < 2 || $row['login_status']==1)
					  {
					  ?>
						 <td><button type="button" class="btn btn-success" id="start_test" onclick="StartTest('<?php echo $row['examid'];?>','<?php echo $row['testcode'];?>','<?php echo $row['noquestions'];?>','<?php echo $row['examdate'];?>','<?php echo $row['starttime'];?>','<?php echo $row['buffertime'];?>','<?php echo $row['duration'];?>','<?php echo $row['login_status'];?>','<?php echo $row['completed'];?>','<?php echo $row['lock_status'];?>')">
                         Test Progress</button></td>
					  <?php
						if(isset($_SESSION['ipmissmatched']))
						{
							echo $_SESSION['ipmissmatched'];
							unset($_SESSION['ipmissmatched']);
						}
					  }			
					  else if(($date == $row['examdate'])&& ($time < $starttime) && ($row['login_status'] == 0))
					  {
					  ?>
						<td><button type="button" class="btn btn-primary" id="start_test" onclick="StartTest('<?php echo $row['examid'];?>','<?php echo $row['testcode'];?>','<?php echo $row['noquestions'];?>','<?php echo $row['examdate'];?>','<?php echo $row['starttime'];?>','<?php echo $row['buffertime'];?>','<?php echo $row['duration'];?>','<?php echo $row['login_status'];?>','<?php echo $row['completed'];?>','<?php echo $row['lock_status'];?>')">
                         Test Will Start</button></td>
					  <?php
					  }
					  ?>
                    </tr>
            </tbody>
              <?php }?>
                    </form>
            </table>
			<div class="popup-box" id="hid" style="display: block; visibility: hidden">
				<div class="transparent-layer"></div>
				<div class="popup-inner" style="">	
					<div class="popup-msg" id="msg" ><br></div>		
					<button class="btn btn-primary" onclick="location.href = 'student';" style="margin-top: 60px;">OK</button>
				</div>
			</div>
    <footer style="background: #111;padding: 20px 23px;color: white;text-align: center;">
        <p>Created By CA DEPARTMENT |  2021 All rights reserved</p>
    </footer>
    <script>
		//var res='';
var countdoenEl;
  function StartTest(examid,testcode,noquestions,examdate,starttime,buffertime,duration,login_status,state,lock_status)
  {
	alert(examid+" "+testcode+" " +noquestions+" "+examdate+" "+starttime+" "+buffertime+" "+duration+" "+login_status+" "+state+" "+lock_status);
	
	//Check Date and Time for Exam		
	
	dt1 = new Date(examdate);
	//alert("1 "+dt1);
	dt1 = new Date(examdate).getTime();
	//alert("2 "+dt1);
	
	//dt = new Date(); //Server time is comming from serverDate.js file
	var st = srvTime();
	var dt = new Date(st);
	
	//alert("3 "+dt);
	var y = dt.getFullYear();
	var m = dt.getMonth()+1;
	if(m<10)
	{
		m="0"+m;
	}
	var d = dt.getDate();
	if(d<10)
	{
		d="0"+d;
	}
	var res = y+"-"+m+"-"+d;
	//alert("4 "+res);
	dt2 = new Date(res).getTime();
	//alert("5 "+dt2);
	if(dt1==dt2)
	{
		//const date1 = '4:00 AM';
		var c=0; //c=0 1
		var h1='';
		var m1='';
		var s1='';
		var t='';
		var h3='';
		var m3='';
		var s3='';
		
		//var time1 = TimeCalculation(starttime);
		
		for (let i = 0; i < starttime.length; i++) 
		{
		   if(starttime[i]!=':' && starttime[i]!= ' ' && c==0 && (starttime[i]>=0 && starttime[i]<=9 ))
		   {
			   h1=h1+starttime[i];
		   }
		   else if(starttime[i]==':' && c==0)
		   {
			   c=c+1;
		   }
		   else if(starttime[i]!=':' && starttime[i]!= ' '&& c==1 && (starttime[i]>=0 && starttime[i]<=9 ))
		   {
			   m1=m1+starttime[i];
		   }
		   else if(starttime[i]==':' && c==1)
		   {
			   c=c+1;
		   }
		   else if(starttime[i]!=':' && starttime[i]!= ' ' && c==2 && (starttime[i]>=0 && starttime[i]<=9 ))
		   {
			   s1=s1+starttime[i];
		   }
		   else if(starttime[i]==':' && c==2)
		   {
			   c=c+1;
		   }
		   else if (starttime[i]=='a' || starttime[i]=='A' || starttime[i]=='p' || starttime[i]=='P' || starttime[i]=='m' || starttime[i]=='M')
		   {
			   t=t+starttime[i];
		   }
		 }
		/*if(m1<9)
		{
			m1="0"+m1;
		}*/
		 if(s1 == '')
			 s1=s1+"00";
		 if((t == "PM" || t == "pm" || t == "Pm" || t == "pM")&& (h1>=1 && h1<=11))
		 {
			 h1 = parseInt(h1)+12;
		 }
		 if((t == "AM" || t == "am" || t == "Am" || t == "aM")&& (h1==12))
		 {
			 h1 = "0"+(parseInt(h1)-12);
		 }
		var time1 = h1+":"+m1+":"+s1;
		
		//var T1 = h1+":"+m1;
		//alert("6 "+time1);

		//const date2 = new Date();
		var st2 = srvTime();
		var date2 = new Date(st2);
		
		//alert("7 "+date2);

		var h2 = date2.getHours();
		var m2 = date2.getMinutes();
		if(h2<=9)
		{
			h2="0"+h2;
		}
		if(m2<=9)
		{
			m2="0"+m2;
		}
		s2 = date2.getSeconds();
		if(s2<=9)
		{
			s2="0"+s2;
		}
		var time2 = h2+":"+m2+":"+s2;
		//var T2 = h2+":"+m2;
		
		//alert("8 "+time2);
		
		m3 = parseInt(m1)+parseInt(buffertime);
		if(m3>=60)
		{
			h3 = parseInt(h1)+parseInt(m3/60);
			m3 = parseInt(m3%60);
		}
		else
		{
			h3 = h1;
		}
		if(m3<=9)
		{
			m3="0"+parseInt(m3);
		}
		if(h3==24)
		{
			//alert(h1);
			h3="00";
		}
		var time3 = h3+":"+m3+":"+s1;
		//var T3 = h3+":"+m3;
		//alert("9 "+time3);
		
		time1 = Date.parse('01/01/2024'+' '+time1);
		time2 = Date.parse('01/01/2024'+' '+time2);
		time3 = Date.parse('01/01/2024'+' '+time3);
		if(state == 1)
		{
			document.getElementById("hid").style.visibility = "visible";
			document.getElementById("msg").innerHTML = "<br>Test Completed Successfully..<br> ";
		}
		else if(lock_status == 2)
		{
			document.getElementById("hid").style.visibility = "visible";
			document.getElementById("msg").innerHTML = "<br><br>Your Examid Has Been Locked<br> ";
		}
		else if(time2<time1)
		{
			//alert("Not Start Yet ...");	
			//showIt();
			document.getElementById("hid").style.visibility = "visible";
			var countDownDate = new Date(y,m,d,h1,m1,s1).getTime();

			displayCountDown();
			var x = setInterval(displayCountDown,1000);
			
			function displayCountDown() 
			{	
				  //var now = new Date().getTime();
				  var st = srvTime();
				  var dt = new Date(st);
				  var now = dt.getTime();
				  //alert(now);
				  var distance = countDownDate - now;
					//(distance);
				  //var days = Math.floor(distance / (1000 * 60 * 60 * 24));
				  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
				  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
				  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
				
				  if (hours<=0 && minutes<=0 && seconds<=0) 
				  {
					clearInterval(x);
					//alert("Expire");
					window.location = 'generatequestions?examid='+examid+'&testcode='+testcode+'&noquestions='+noquestions+'&examdate='+examdate+'&starttime='+starttime+'&buffertime='+buffertime+'&duration='+duration+'&lock_status='+lock_status;
				  }
				  else if(hours<10 && minutes<10 && seconds<10)
				  {
					  document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>0" +hours + " : 0" + minutes + " : 0" + seconds;
				  }
				  else if(hours<10 && minutes>=10 && seconds>=10)
				  {
					  document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>0"+hours + " : " + minutes + " : " + seconds;
				  }
				  else if(hours<10 && minutes<10 && seconds>=10)
				  {
					  document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>0"+hours + " : 0" + minutes + " : " + seconds;
				  }
				  else if(hours<10 && minutes>=10 && seconds<10)
				  {
					  document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>0"+hours + " : " + minutes + " : 0" + seconds;
				  }
				  
				  else if(hours>=10 && minutes<10 && seconds<10)
				  {
					document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>"+hours + " : 0" + minutes + " : 0" + seconds;
				  }	
				  else if(hours>=10 && minutes>=10 && seconds>=10)
				  {
					  document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>"+hours + " : " + minutes + " : " + seconds;
				  }
				  else if(hours>=10 && minutes<10 && seconds>=10)
				  {
					  document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>"+hours + " : " + minutes + " : " + seconds;
				  }				  
				  else if(hour>=10 && minutes>=10 && seconds<10)
				  {
					  document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>"+hours + " : 0" + minutes + " : 0" + seconds;
				  }  
			}			
		}
		else if((time2>time1)&&(time2<=time3) && (login_status==0))
		{
			//alert("Allow to the Exam");
			window.location = 'generatequestions?examid='+examid+'&testcode='+testcode+'&noquestions='+noquestions+'&examdate='+examdate+'&starttime='+starttime+'&buffertime='+buffertime+'&duration='+duration+'&lock_status='+lock_status;
		}
		else if((time2>time1)&&(time2<=time3) && (login_status==1))
		{
			//alert("Allow to the Exam");
			window.location = 'generatequestions?examid='+examid+'&testcode='+testcode+'&noquestions='+noquestions+'&examdate='+examdate+'&starttime='+starttime+'&buffertime='+buffertime+'&duration='+duration+'&lock_status='+lock_status;
		}
		else if((time2>time3) && (login_status==1))
		{
			window.location = 'generatequestions?examid='+examid+'&testcode='+testcode+'&noquestions='+noquestions+'&examdate='+examdate+'&starttime='+starttime+'&buffertime='+buffertime+'&duration='+duration+'&lock_status='+lock_status;
		}
		else if((time2>time1)&& state == 1)
		{
			document.getElementById("hid").style.visibility = "visible";
			document.getElementById("msg").innerHTML = "<br>Completed Your Exam <br>Successfully ..!!";
			//alert("Not Allow in the Exam");
		}
		else if((time2>time1)&&(time2>time3))
		{
			document.getElementById("hid").style.visibility = "visible";
			document.getElementById("msg").innerHTML = "<br>Reporting Time Over<br>Not Allowed in the Exam<br>";
			//alert("Not Allow in the Exam");
		}		
		//login_status
	}
	else if(dt2 < dt1)
	{
		//alert("Exam date: "+examdate);
		document.getElementById("hid").style.visibility = "visible";
		document.getElementById("msg").innerHTML = "Exam Date On<br><br> "+examdate;
	}
	else
	{
		//alert("Exam completed on : "+examdate);
		document.getElementById("hid").style.visibility = "visible";
		document.getElementById("msg").innerHTML = "Exam Completed On<br><br> "+examdate;
	}
  }	
function removeColon( s)
{
    //if (s.length == 4) 
        s= s.replace(":", "");     
    //if (s.length == 5) 
        s= s.replace(":", "");     
    return parseInt(s);
} 
// Main function which finds difference
function diff( s1,  s2)
{
    time1 = removeColon(s1); 
    time2 = removeColon(s2); 
    // difference between hours
	
	x = parseInt(time2 / 100);
	y = parseInt(time1 / 100);
	
	hourDiff = parseInt(x-y);
      
    minDiff = parseInt(time2 % 100 - time1 % 100);   
	
    if (minDiff < 0) {
        hourDiff--;
        minDiff = minDiff + 60;
    }	
	var total = parseInt((hourDiff).toString())*60+parseInt((minDiff).toString());
	return total;
}
// Driver program to test above functions
    s1 = "14:00";
    s2 = "16:45";
    diff(s1, s2);
	
	document.onkeydown = function (e) 
	{
		return false;
	}
	window.history.forward(); 
	function noBack() { 
		window.history.forward(); 
	}
    </script>
  </body>
</html>