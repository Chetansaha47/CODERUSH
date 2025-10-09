<?php
include_once "connection.php";
$name=$_REQUEST["name"];
$mail=$_REQUEST["email"];
$pass=md5($_REQUEST["psw"]);
$conpsw=md5($_REQUEST["psw-repeat"]);
if($pass==$conpsw){
	$image_name=$_FILES["img"]['name'];
	$image_path=$_FILES["img"]['tmp_name'];
	$folder="./images/".$image_name;
	move_uploaded_file($image_path,$folder);
	$sql="SELECT email FROM tab_userprof WHERE email=:mail";
	$data=$conn->prepare($sql);
	$data->bindparam(':mail',$mail);
	if($exe=$data->execute()){
		if($res=$data->fetch(PDO::FETCH_ASSOC)){
			echo "<script>alert('User Already Exists... Instead of Sign-In. Please do Log-In. Press Ok to Continue...')</script>";
		    echo "<script>window.location.href='login.php'</script>";
		}else{
			$sql_2="INSERT INTO `tab_userprof`(`user_id`, `name`, `email`, `pass`, `photo`) VALUES ('',:nme,:mail,:pass,:img)";
			$data_2=$conn->prepare($sql_2);
			$data_2->bindparam(':nme',$name);
			$data_2->bindparam(':mail',$mail);
			$data_2->bindparam(':pass',$pass);
			$data_2->bindparam(':img',$folder);
			if($exe_2=$data_2->execute()){
				echo "<script>alert('You Have Registered Successfully... Thank You.')</script>";
		        echo "<script>window.location.href='login.php'</script>";
			}else{
				echo "<script>window.location.href='error.php'</script>";
			} 
		}
	}else{
		echo "<script>window.location.href='error.php'</script>";
	}
}else{
	echo "<script>alert('Password and Repeat Password Miss-Match. Correct It , and try again...')</script>";
	echo "<script>window.location.href='index.php'</script>";
}?>