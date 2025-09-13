<?php 
	session_start();
    include("connection.php");
    if(isset($_POST['submit']))
    {
        $studentname=trim($_POST['studentname']);
        $dept=trim($_POST['dept']);
        $year=trim($_POST['year']);
        $classroll=trim($_POST['classroll']);
        $uniroll=trim($_POST['uniroll']);
        $studentmail=trim($_POST['Emailid']);
        $pass=trim($_POST['Password']);
		
		$numlength = strlen((string)$pass);
		echo $numlength;
		if($numlength<5)
		{
			//echo "hello";
			$_SESSION['message_pass']="<span style='color:red'>Password should be greater than five digit...</span>";
			header("location:index.php");
		}
		else
		{
			$qry1 = "SELECT * FROM tab_userprof WHERE email='$studentmail' or classroll='$classroll' or uniroll='$uniroll'";
			$res=$conn->query($qry1);
			$count = $res->rowCount();	
			echo $count;
			//$rs=$conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
			//$count = count($rs);
				
				if($count>0)
				{	echo $count;
					$_SESSION['message_unique']="<span style='color:red'>Email Address or College Id Already Exist</span>";
					echo "<script>alert('Address or College Id Already Exist');</script>";
					header("location:index.php");
				}	
				else
				{
					$STH =$conn -> prepare( "SELECT count(*)+1 as 'ID' FROM tab_userprof where v_lock='v'" );
								$exe=$STH -> execute();
								if($result = $STH ->fetch(PDO::FETCH_ASSOC)){

									if (!empty($result['ID'])){
									$_SESSION['S_id']=$result['ID'];
									//echo $_SESSION['Q_id']; 
									}
								$S_ID= $_SESSION['S_id'];
								}              

					$qry1="INSERT INTO tab_userprof SET user_id='$S_ID', name='$studentname', dept='$dept', admission_year='$year', classroll='$classroll', 
					uniroll='$uniroll',email='$studentmail',pass='$pass', user_type='student', v_lock='v'";
					$conn->query($qry1);
					//echo "<br>".$qry1;
					//echo "<script>alert('step 1');</script>";
					$qry1="INSERT INTO user_login SET id='$S_ID', uname='$studentmail', upass='$pass' , v_lock='v', user_type='student' ";
					//echo "<br>".$qry1;
					$conn->query($qry1);
					//echo "<script>alert('step 2');</script>";
					if(!empty($_POST['category'])) {    
						foreach($_POST['category'] as $value){
							$qry2="INSERT INTO category_student SET sid='$studentmail', cname='$value' ,cid=(SELECT C_ID FROM `tab_category` where `C_NAME`='$value')";
							$conn->query($qry2);
							//echo "<br>".$qry2;
						}
					}
					$_SESSION['email']=$studentmail;
					//echo "hi";
					//$_SESSION['success']="<span style='color:green'>Registration Completed Successfully</span>";
					echo "<script>alert('Registration Completed Successfully');</script>";
					header("location:editprofile.php");
				}
			
		}
    }    
?>