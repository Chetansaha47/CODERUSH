<?php
session_start();
include "connection.php";
$mail=$_REQUEST['mail'];
$pass=md5(base64_encode($_REQUEST['pass']));

$sql="SELECT * FROM `tab_userprof` WHERE email=:mail and pass=:pass and user_type='student' and v_lock='v'";
$data=$conn->prepare($sql);
$data->bindparam(':mail',$mail);
$data->bindparam(':pass',$pass);
try{
	$exe=$data->execute();
	if($exe){	
		if($res=$data->fetch(PDO::FETCH_ASSOC)){
			
			if (!empty($res['user_id'])){
				foreach($res as $r) {
					$_SESSION['name'] = $res['name'];
					$_SESSION['user_id']= $res['user_id'];
					$_SESSION['email']= $res['email'];
					$_SESSION['photo']= $res['photo'];
					$_SESSION['user_type']=$res['user_type'];
				}
				//echo $_SESSION['user_id'];
				//echo $_SESSION['client'];
				//echo "<script type='text/javascript'>alert($_SESSION[user_id]);</script>";
				echo "<script>window.location.href='container.php'</script>";
				}		
		}else{
			echo "<script>alert('User Does Not Exists... Instead of Log-In. Please do Sign-In. Press Ok to Continue...')</script>";
			echo "<script>window.location.href='index.php'</script>";
		}

	}else{
		echo "<script>window.location.href='error.php'</script>";
	}
} catch(Exception $e) {
	// echo $e->getMessage(); die;
	echo "<script> alert('Server has got an issue while validating your data. Try again!'); history.back(); </script>";
}