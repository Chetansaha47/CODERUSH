<?php  
    session_start();
    include "connection.php";
    if(!isset($_SESSION['email'])){
        header("location:index.php");
    }

    if(isset($_SESSION["examid"]) && !empty($_SESSION["examid"]))
    {
		header("location: question_each.php?Qno=".base64_encode(0));
    }

    $sid = $_SESSION['email'];
    if(isset($_POST['updatepass']))
    {
        $new_password = md5(base64_encode($_POST['new_password']));
        $confirm_password = md5( $_POST['confirm_password']);
        if($new_password == $confirm_password)
        {
            $qry1="UPDATE user_login SET upass='$confirm_password' where uname='$sid'";
            echo $qry1;
            $conn->query($qry1);
            $qry2="UPDATE tab_userprof SET pass='$confirm_password' where email='$sid'";
            $conn->query($qry2);
            $_SESSION['pass'] = "<span style='color:green'>Password updated successfully</span>";
            header("location:editprofile_dash.php");
        }
        else
        {
            $_SESSION['pass'] = "<span style='color:red'>Password not matched</span>";
            header("location:editprofile_dash.php");
        }
        
    }
    if(isset($_POST['alt_contact']))
    {
        $alt_contact = trim($_POST['contact']);
        $qry1="UPDATE tab_userprof SET alt_phone='$alt_contact' where email='$sid'";
        echo $qry1;
        $conn->query($qry1);
        $_SESSION['msg'] = "<span style='color:green'>Phone Number updated successfully</strong>";
        header("location:editprofile_dash.php");
    }

    // $buf=$_FILES['studentphoto']['tmp_name'];
    // $fm=time().$_FILES['studentphoto']['name'];
    // move_uploaded_file($buf,"upload/".$fm);

    if(isset($_FILES['studentphoto']) && isset($_POST['upload_file']))
    {
        $file_name = $_FILES['studentphoto']['name'];
        $file_type = $_FILES['studentphoto']['type'];
        $file_tmp = $_FILES['studentphoto']['tmp_name'];
        $file_name_final=time().$file_name;
        //move_uploaded_file($file_tmp,"profile-images/".$file_name_final);
        
        if($file_type == "image/jpeg" || $file_type == "image/jpg" )
        {
            if(move_uploaded_file($file_tmp,"profile-images/".$file_name_final))
            {
                $qry1="UPDATE tab_userprof SET photo='$file_name_final' where email='$sid'";
                $conn->query($qry1);
                $_SESSION['status'] = "<span style='color:green'>Picture uploaded successfully</span>";
                header("location:editprofile_dash.php");
            }
            else
            {
                $_SESSION['status'] = "<span style='color:red'>Picture not uploaded successfully</span>";
                header("location:editprofile_dash.php");
            }
        }
        else
        {
            $_SESSION['status'] = "<span style='color:red'>File extention must be .jpeg or .jpg</strong>";
            header("location:editprofile_dash.php");
        }



        //move_uploaded_file($file_name,"profile-images/".$file_name);
        
        // $buf=$_FILES['studentphoto']['tmp_name'];
        // $fm=time().$_FILES['studentphoto']['name'];
        // move_uploaded_file($buf,"upload/".$fm);
    }
    
	if(isset($_POST['sub_area']))
    {
		//$qry1 = "DELETE FROM category_student where sid='$sid'";
		//echo $qry1;
		if(!empty($_POST['category'])) {    
			$qry1 = "delete from category_student where sid='$sid'";
			$conn->query($qry1);
            foreach($_POST['category'] as $value)
			{
				echo $value;				
                $qry2="INSERT INTO category_student SET sid='$sid', cname='$value', cid=(SELECT C_ID FROM `tab_category` where `C_NAME`='$value' and v_type='v')";
                $conn->query($qry2);
				$_SESSION['domain'] = "<span style='color:green'>Interested Area Updated</strong>";
            }
			header("location:editprofile_dash.php");

        }
		else
		{
			$_SESSION['msg'] = "<span style='color:green'>Interested Area Not Selected</strong>";
			
			$qry1 = "SELECT * FROM category_student WHERE sid='$sid'";
			//echo $qry1;
			$rs=$conn->query($qry1);
			if($rs->num_rows > 0)
			{
				echo "hello";
				$qry2 = "delete from category_student where sid='$sid'";
				$conn->query($qry2);
			}
			header("location:editprofile_dash.php");
		}
    }
    
?>