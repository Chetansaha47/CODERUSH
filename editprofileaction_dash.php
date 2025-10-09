<?php
session_start();
include_once "connection.php";

if (isset($_POST) && $_POST['valid'] == 'v') {
    unset($_POST['valid']);

    if (!empty($_POST)) {
        // print_r($_POST); die;

        $img = $_SESSION['photo'] != "" ? $_SESSION['photo'] : "";
        $phn = $_SESSION['alt_phone'] != "" ? $_SESSION['alt_phone'] : "";

        if(preg_match("/[a-zA-Z]/", $phn) == 1) {
            echo -4;
            die;
        }

        $pass = "";
        $o_pass = "";

        if (isset($_POST['new_password']) && $_POST['new_password'] != "") {
            if (strlen($_POST["new_password"]) < 5) {
                echo -2;
                die;
            } else {
                if (isset($_POST['confirm_password']) && $_POST['confirm_password'] == $_POST['new_password']) {
                    $pass = md5(base64_encode(preg_replace('/\'/', "\'", $_POST['new_password'])));
                    $o_pass = preg_replace('/\'/', "\'", $_POST['new_password']);
                } else {
                    echo -3;
                    die;
                }
            }
        }

        if (isset($_POST['contact']) && $_POST['contact'] != '') {
            if (strlen($_POST['contact'] < 10) || !preg_match('/^[6-9]\d{9}$/', $_POST['contact'])) {
                echo -4;
                die;
            } else {
                $phn = $_POST['contact'];
            }
        }

        // print_r($_FILES); die;

        if (isset($_FILES['studentphoto']) && $_FILES['studentphoto']['error'] == 0 && !empty($_FILES['studentphoto'])) {
            // $uploadDir = "/opt/lampp/htdocs/CODERUSH/";   
            $file_name = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $_FILES['studentphoto']['name']);;
            $file_tmp = $_FILES['studentphoto']['tmp_name'];

            if (!is_dir("{$uploadDir}teachers_profile_pic")) {
                mkdir("{$uploadDir}teachers_profile_pic", 0777, true);
            }

            $file_name_final = "teachers_profile_pic/" . $_SESSION['user_id'] . "_" . time() . "_" . basename($file_name);
            $uploadPath = "$uploadDir$file_name_final";

            if (isset($_SESSION['photo']) && $_SESSION['photo'] != "") {
                $oldPhotoPath = $uploadDir . $_SESSION['photo'];
                if (is_file($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }

            // Move uploaded file
            if (move_uploaded_file($file_tmp, $uploadPath)) {
                $img = $file_name_final;
            } else {
                echo -5;
                die;
            }
        }

        if (!empty($_POST['category'])) {
            $sid = $_SESSION['email'];
        
            try {

                $qry = "DELETE FROM `category_student` WHERE `sid`='$sid';";
                $conn->query($qry);

                foreach ($_POST['category'] as $value) {
                    $sql = "SELECT `C_ID` FROM `tab_category` WHERE `C_NAME`='$value';";

                    $cid = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC)[0]["C_ID"];

                    $qry2 = "INSERT INTO category_student SET sid='$sid', cname='$value', cid='$cid'";
                    $conn->query($qry2);
                }

            } catch (Exception $e) {
                echo $e->getMessage();
                echo -1;
                die;
            }

            $sid = $_SESSION["user_id"];

            $qry = "";

            $qry = ($pass != "" && $o_pass != "") ? "UPDATE `tab_userprof` SET `pass`='$pass', `o_pass`='$o_pass', `photo`='$img', `alt_phone`='$phn', `view_f`=1 WHERE `user_id`=$sid; UPDATE `user_login` SET `upass`='$pass' WHERE `id`=$sid;" : "UPDATE `tab_userprof` SET `photo`='$img', `alt_phone`='$phn', `view_f`=1 WHERE `user_id`=$sid;";

            try {
                if ($conn->query($qry)) {

                    $sql = "SELECT * FROM `tab_userprof` WHERE `user_id` = $sid;";

                    $res = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC)[0];

                    session_unset();
                
                    foreach ($res as $key => $value) {
                        $_SESSION[$key] = $value;
                    }

                    echo 1;
                    die;

                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo -1;
                die;
            }


        } else {
            echo -6;
            die;
        }
    } else {
        echo -1;
        die;
    }

} else {
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
        header("location:" . $_SESSION['base_url'] . "container.php");
    } else if (isset($_SESSION["user_type"]) && $_SESSION["user_type"] == "admin") {
        header("location:" . $_SESSION['base_url'] . "admin/container.php");
        exit();
    } else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
        header("location:" . $_SESSION['base_url'] . "editprofile.php");
    } else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
        header("location:" . $_SESSION['base_url'] . "student/container.php");
        exit();
    } else {
        header("location:" . $_SESSION['base_url'] . "student/index.php");
        exit();
    }
}
