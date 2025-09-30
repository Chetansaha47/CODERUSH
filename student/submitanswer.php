<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
}
include "connection.php";

// print_r($_POST); die;

$student_id = $_SESSION['email'];
if (isset($_SESSION['noquestions'])) {
    $total_ques = $_SESSION['noquestions'];
}
if (isset($_SESSION['examid'])) {
    $examid = $_SESSION['examid'];
}
if (isset($_SESSION['testcode'])) {
    $testcode = $_SESSION['testcode'];
}
if (isset($_SESION['total_answer'])) {
    $total_answer = $_SESION['total_answer'];

}

if (isset($_POST['answer-save'])) //For Save Answer
{

    $qno = base64_decode($_POST['questionno']);
    $questionno = $qno + 1;
    $answer = $_POST['answer'];

    // echo $student_id.'<br>';
    // echo $total_ques.'<br>';
    // echo $examid.'<br>';
    // echo $testcode.'<br>';
    // echo "Q1- ". $questionno .'<br>'; 
    // echo "Q2- (-1) ". $questionno + 1 .'<br>'; die;
    // echo $answer.'<br>'; die;

    if ($answer != '') {
        $qry1 = "update current_test set student_ans='$answer' where ques_no='$questionno' and studentid='$student_id' and examid='$examid' and testcode='$testcode'";
        // echo $qry1;
        // die;

        $conn->query($qry1);

        $ques = [];

        $qry1 = "select * from current_test where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
        
        $res = $conn->query($qry1);
        $count = $res->rowCount();

        $_SESSION['noquestions'] = $count;
        
        while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
            $ques[] = $row;
        }
        

        $_SESSION['all_question'] = $ques;

        $_SESSION['student'] = "off";
        $_SESSION['editprofile'] = "off";
        $_SESSION['marks'] = "off";
        $_SESSION['question'] = "on";
        $_SESSION['exittest'] = "off";


        switch ($questionno) {
            case $count:
                header("location: question_each.php?Qno=".base64_encode(0));
                break;
            default:
                header("location: question_each.php?Qno=" . base64_encode($questionno));
                break;
        }

    } else {
        header("location:question_each.php?Qno=" . base64_encode($questionno - 1));
    }
} else if (isset($_POST['submit-exit'])) // For Submit and Exit
{
    $qno = base64_decode($_POST['questionno']);
    $questionno = $qno + 1;
    $answer = $_POST['answer'];

    $qry1 = "update current_test set student_ans='$answer' where ques_no='$questionno' and studentid='$student_id' and examid='$examid' and testcode='$testcode'";
    //echo $qry1;

    $conn->query($qry1);

    $qry1 = "update test_link set completed=1,login_status=0 where studentid='$student_id' and examid='$examid' and testcode='$testcode'";
    $conn->query($qry1);

    ////////// SET SESSION VARIABLE FOR EACH PAGE ////////////////////////
    $_SESSION['student'] = "on";
    $_SESSION['editprofile'] = "on";
    $_SESSION['marks'] = "on";
    $_SESSION['question'] = "off";
    $_SESSION['exittest'] = "on";
    /////////////////////////////////////////////////////////////////////////

    // header("location:exitTest.php");

    echo 1;
    die;
} else if (isset($_POST['auto-save']) && $_POST['auto-save'] == true) // For Auto Submit
{
    $questionno = base64_decode($_POST['qno']);
    $answer = $_POST['ans'];
    $qry1 = "update current_test set student_ans='$answer' where ques_no='$questionno' and studentid='$student_id' 
        and examid='$examid' and testcode='$testcode'";
    //echo $qry1;

    $conn->query($qry1);

    ////////// SET SESSION VARIABLE FOR EACH PAGE ////////////////////////
    $_SESSION['student'] = "on";
    $_SESSION['editprofile'] = "on";
    $_SESSION['marks'] = "on";
    $_SESSION['question'] = "off";
    $_SESSION['exittest'] = "on";
    $_SESSION["auto-submit"] = 1;
    /////////////////////////////////////////////////////////////////////////

    header("location:exitTest.php");
    echo 1; 
    die;
} else {
    header("location:question_each.php?Qno=" . base64_encode(0));
}

?>



<script>
    localStorage.clear();
</script>
<input type="text" id="ans" value="<?php echo $total_answer; ?>">