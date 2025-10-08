<?php
session_start();

class AdminController
{

    public function __construct()
    {
    }

    public function insertTestType($data, PDO $conn)
    {
        if (empty($data)) {
            return '-1';
        }

        try {
            $category = $data['TC_NAME'] ?? '';
            $catName = preg_replace('/\'/', "\'", $category);
            $v_lock = 'v';
            $C_ID = $data['C_ID'] ?? '';

            if ($catName == '' || $C_ID == '') {
                return '-1';
            }

            $stmt = $conn->prepare("SELECT * FROM tab_testcat  where TC_NAME= :TC_NAME;");
            $stmt->bindParam(':TC_NAME', $catName);

            $stmt->execute();

            if ($stmt->rowCount() > 0) {

                return '-2';
            } else {

                $put_date = date('Y-m-d');

                $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));

                $put_time = $put_time->format("H:i:s A");
                $des = $_POST['Description'] ?? '';

                $descT = preg_replace('/\'/', "\'", $des);

                $sql = "INSERT INTO tab_testcat (TC_ID,	TC_NAME,	Description,	put_date,	put_time,v_type)
                VALUES($C_ID, '$catName','$descT',	'$put_date','$put_time', '$v_lock')";

                if ($conn->query($sql)) {
                    return '1';
                } else {
                    return '-4';
                }
            }
        } catch (Exception $e) {
            return '-3';
        }
    }

    public function getCatName($catID, PDO $conn)
    {
        $cat = (int) $catID;

        $sql = "SELECT C_NAME FROM tab_category WHERE C_ID = $cat;";

        $query = $conn->prepare($sql);

        $query->execute();

        $res = $query->fetch(PDO::FETCH_ASSOC);

        return $res['C_NAME'];
    }

    public function admin_teacher_action($data, PDO $conn)
    {
        $type = $data['type'] ?? '';
        $req_id = $data['req_id'] ?? '';

        if ($type == '' || $req_id == '') {
            return '-3';
        } else if ($type == 1) {
            try {

                $sql = "SELECT * FROM teacher_profile_req WHERE req_id=$req_id and v_lock='t';";

                $query = $conn->prepare($sql);

                $query->execute();

                $res = $query->fetch(PDO::FETCH_ASSOC);

                if (!empty($res)) {

                    $mail = $res['email'];

                    $qry1 = "SELECT * FROM tab_userprof WHERE email='$mail';";

                    $rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
                    $count = count($rs);

                    $qry2 = "SELECT * FROM `user_login` WHERE uname='$mail';";

                    $rs2 = $conn->query($qry2)->fetchAll(PDO::FETCH_BOTH);

                    $count2 = count($rs2);

                    if ($count > 0 || $count2 > 0) {
                        return -5;
                    } else {
                        $STH = $conn->prepare("SELECT count(*)+1 as 'ID' FROM tab_userprof;");

                        if ($STH->execute()) {
                            $result = $STH->fetch(PDO::FETCH_ASSOC);

                            if (!empty($result['ID'])) {
                                $_SESSION['S_id'] = $result['ID'];
                            }
                            $S_ID = $_SESSION['S_id'];
                        }
                        // echo 'ID- '.$S_ID;
                        $S_ID = $_SESSION['S_id'];

                        $res1 = ['user_id' => $S_ID, 'name' => $res['name'], 'dept' => $res['dept'], 'admission_year' => $res['admission_year'], 'classroll' => $res['classroll'], 'uniroll' => $res['uniroll'], 'email' => $res['email'], 'pass' => $res['pass'], 'user_type' => 'teacher', 'v_lock' => 'v', 'o_pass' => $res['o_pass'], 'view_f' => 0]; // tab_userprof data array

                        $res2 = ['id' => $S_ID, 'uname' => $mail, 'upass' => $res['pass'], 'user_type' => 'teacher', 'v_lock' => 'v']; // user_login data array

                        $sql = "INSERT INTO tab_userprof (user_id,	name,	dept,	admission_year,	classroll,	uniroll,	email,	pass,	user_type,	v_lock,	o_pass, view_f) VALUES(:user_id,	:name,	:dept,	:admission_year, :classroll,	:uniroll,	:email,	:pass,	:user_type,	:v_lock,	:o_pass, :view_f)";

                        $query = $conn->prepare($sql);

                        if ($query->execute($res1)) {

                            $sql = "INSERT INTO user_login (id,	uname,	upass,	user_type,	v_lock) VALUES(:id,	:uname,	:upass,	:user_type,	:v_lock)";

                            $query = $conn->prepare($sql);

                            $ul_lid = $conn->lastInsertId();

                            if ($query->execute($res2)) {
                                $sql = "UPDATE teacher_profile_req SET v_lock='a' WHERE req_id=:req_id";
                                $query = $conn->prepare($sql);
                                $query->bindParam(":req_id", $req_id, PDO::PARAM_INT);
                                if ($query->execute()) {

                                    // $sql = "SELECT * FROM tab_userprof WHERE user_id=:user_id;";
                                    // $query = $conn->prepare($sql);
                                    // $query->bindParam("", $req_id, PDO::    PARAM_INT);
                                    // if($query->execute()){

                                    // Email sending code commented for troubleshooting
                                    // foreach ($query->fetchAll(PDO::FETCH_BOTH) as $row) {
                                    //     $to = $row['email'];
                                    //     $subject = "Teacher Profile Approved - CODERUSH";

                                    //     $message = "<html>
                                    //     <head>
                                    //     <title>Teacher Profile Approved - CODERUSH</title>
                                    //     </head>
                                    //     <body>
                                    //     <p>Dear " . $row['name'] . ",</p>
                                    //     <p>Your teacher profile has been approved. You can now log in to the CODERUSH platform using the following credentials:</p>
                                    //     <table>
                                    //     <tr>
                                    //     <th>Email</th><td>" . $row['email'] . "</td>
                                    //     </tr>
                                    //     <tr>
                                    //     <th>Password</th><td>" . $row['o_pass'] . "</td>
                                    //     </tr>
                                    //     </table>
                                    //     <p>Please change your password after your first login for security purposes.</p>
                                    //     <p>Best regards,<br>CODERUSH Team</p>
                                    //     </body>
                                    //     </html>";

                                    //     // Always set content-type when sending HTML email
                                    //     $headers = "MIME-Version: 1.0\r\n";
                                    //     $headers .= "Content-type:text/html;charset=UTF-8\r\n";

                                    //     // More headers
                                    //     $headers .= "From: CODERUSH<smarak.haldar.official@gmail.com>\r\n";

                                    //     if (mail($to, $subject, $message, $headers)) {
                                    //         return 1;
                                    //     } else {
                                    //         return -2;
                                    //     }

                                    // } 


                                    //     return 1;

                                    // } else {
                                    //     return '-4';
                                    // }

                                    return 1;

                                } else {

                                    $sql = "DELETE FROM tab_userprof WHERE user_id=:user_id";
                                    $query = $conn->prepare($sql);
                                    $query->bindParam(":user_id", $S_ID, PDO::PARAM_INT);
                                    $query->execute();

                                    $sql = "DELETE FROM user_login WHERE id=:id";
                                    $query = $conn->prepare($sql);
                                    $query->bindParam(":id", $ul_lid, PDO::PARAM_INT);
                                    $query->execute();

                                    return '-4';
                                }
                            } else {

                                $sql = "DELETE FROM tab_userprof WHERE user_id=:user_id";
                                $query = $conn->prepare($sql);
                                $query->bindParam(":user_id", $S_ID, PDO::PARAM_INT);
                                $query->execute();

                                return '-4';

                            }
                        } else {
                            return '-4';
                        }
                    }

                } else {
                    return '-1';
                }
            } catch (Exception $e) {
                // print_r($e); die;
                return '-4';
            }
        } else if ($type == 2) {
            try {

                $sql = "SELECT * FROM teacher_profile_req WHERE req_id=$req_id and v_lock='t';";

                $query = $conn->prepare($sql);

                $query->execute();

                $res = $query->fetch(PDO::FETCH_ASSOC);

                if (!empty($res)) {

                    $sql = "UPDATE teacher_profile_req SET v_lock='r' WHERE req_id=:req_id";
                    $query = $conn->prepare($sql);
                    $query->bindParam(":req_id", $req_id, PDO::PARAM_INT);
                    if ($query->execute()) {
                        return '1';
                    } else {
                        return '-4';
                    }

                } else {
                    return '-1';
                }
            } catch (Exception $e) {
                return '-4';
            }

        } else {
            return '-3';
        }
    }

    public function get_teacher_request_details($data, PDO $conn)
    {
        $req_id = $data['req_id'] ?? '';


        if (isset($_POST['req_id'])) {
            $req_id = intval($_POST['req_id']);
            $qry = "SELECT * FROM teacher_profile_req WHERE req_id = $req_id";
            $result = $conn->query($qry);
            try {
                $row = $result->fetchAll(PDO::FETCH_ASSOC)[0];
                return $row;
            } catch (Exception $e) {
                return -1;
            }
        }

    }

    public function deleteTest($data, PDO $conn)
    {
        $exam_id = $data['testId'];

        $sql = "DELETE FROM exam_link WHERE examid = '$exam_id';";

        try {
            if ($conn->query($sql)) {
                $sql = "DELETE FROM test_link WHERE examid = '$exam_id';";

                try {
                    if ($conn->query($sql)) {
                        $sql = "DELETE FROM tab_ques WHERE Exam_Id = '$exam_id';";
                        try {
                            if ($conn->query($sql)) {
                                $sql = "DELETE FROM student_test_answer WHERE examid = '$exam_id'";
                                try {
                                    if ($conn->query($sql)) {
                                        return 1;
                                    } else {
                                        return 0;
                                    }
                                } catch (Exception $e) {
                                    return -1;
                                }
                            } else {
                                return -2;
                            }
                        } catch (Exception $e) {
                            return -3;
                        }
                    } else {
                        return -4;
                    }
                } catch (Exception $e) {
                    return -5;
                }
            }
            return -6;
        } catch (Exception $e) {
            return -7;
        }
    }
    
    public function updateExamResult($data, PDO $conn){

        try{
            $examid = $data["examid"];

            $sql = "UPDATE exam_result SET status=";

            switch ($data['pfr']) {
                case 'PA':
                    $sql .= "2 WHERE examcode = '$examid';";
                    break;
                case 'FA':
                    $sql .= "3 WHERE examcode = '$examid';";
                    break;
                case 'PS':
                    $sql .= "2 WHERE examcode = '$examid' AND id IN (";

                    for ($i = 0; $i < count($data["id_er"]); $i++) {
                        $id = $data["id_er"][$i];

                        switch ($i) {
                            case 0:
                                $sql .= (string) $id;
                                break;
                            default:
                                $sql .= ", $id";
                        }
                    }

                    $sql .= ");";
                    break;
                case "FS":
                    $sql .= "3 WHERE examcode = '$examid' AND id IN (";

                    for ($i = 0; $i < count($data["id_er"]); $i++) {
                        $id = $data["id_er"][$i];

                        switch ($i) {
                            case 0:
                                $sql .= (string) $id;
                                break;
                            default:
                                $sql .= ", $id";
                        }
                    }

                    $sql .= ");";
                    break;
                case "PO":
                    $sql .= "2 WHERE examcode = '$examid' AND status=1;";
                    break;
                case "FO":
                    $sql .= "3 WHERE examcode = '$examid' AND status=1;";
                    break;
                default:
                    return -1;
            }

            // return $sql;

            if($conn->query($sql)) {
                return 1;
            } else {
                return 0;
            }
        } catch (Exception $e) {
            return -1;
        }

    }
}