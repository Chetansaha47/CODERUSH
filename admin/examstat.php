i<?php
    session_start();
    if ((isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin') || !isset($_SESSION['user_type'])) {
        header("location:" .
            $_SESSION['base_url']
            . "student/index.php");
    } else {
        include("db.php");
        $id = $_GET['qid'];
        $st = $_GET['status'];
        $examid = $_GET['examid'];
        if ($examid == '')
            header("location:examinfo.php");
        //echo $id;
        //echo $st;
        if ($st == 0) {
            $sel = "UPDATE exam_link SET st = 1 WHERE examname='$id'";
            $rs = $con->query($sel);
        } else {
            $sel = "UPDATE exam_link SET st = 0 WHERE examname='$id'";
            $rs = $con->query($sel);
        }
        //   

        /*if($examid != '')
		{
			$_SESSION['examid'] = $examid;
		}*/
        header("Location: examinfo.php");
    }

    ?>