<?php
session_start();
include_once "connection.php";

$studentid = $_SESSION["email"];

$sql = "SELECT el.examid FROM exam_link AS el INNER JOIN test_link AS tl ON tl.examid = el.examid WHERE tl.studentid = :studentid AND tl.login_status = 0 AND NOW() > TIMESTAMP(el.examdate, el.starttime) + INTERVAL el.buffertime MINUTE;";

$stmt = $conn->prepare($sql);
$stmt->execute([':studentid' => $studentid]);
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($exams as $exam) {
    $examid = $exam['examid'];

    // Check if exam_result already exists
    $checkSql = "SELECT * FROM exam_result WHERE examcode = :examid AND studentid = :studentid";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([':examid' => $examid, ':studentid' => $studentid]);

    if ($checkStmt->fetch() === false) {
        // Mark as absent in test_link
        $updateSql = "UPDATE test_link SET is_abs = 1 WHERE studentid = :studentid AND examid = :examid";
        $updateStmt = $conn->prepare($updateSql);
        if ($updateStmt->execute([':studentid' => $studentid, ':examid' => $examid])) {

            // Get exam details
            $examSql = "SELECT noquestions FROM exam_link WHERE examid = :examid";
            $examStmt = $conn->prepare($examSql);
            $examStmt->execute([':examid' => $examid]);
            $examRow = $examStmt->fetch(PDO::FETCH_ASSOC);

            if ($examRow) {
                $nq = $examRow["noquestions"];
                $testcode = $_SESSION['classroll'];

                // Insert absent record into exam_result
                $insertSql = "
                    INSERT INTO exam_result 
                        (examcode, testcode, studentid, total_questions, right_answer, wrong_answer, skip_question, examdate, submission_time, marks, is_abs, status)
                    VALUES 
                        (:examid, :testcode, :studentid, :nq, 0, 0, 0, CURDATE(), NOW(), 0, 1, 'Failed')
                ";
                $insertStmt = $conn->prepare($insertSql);
                if ($insertStmt->execute([
                    ':examid'    => $examid,
                    ':testcode'  => $testcode,
                    ':studentid' => $studentid,
                    ':nq'        => $nq
                ])) {
                    echo "success";
                    continue;
                } else {
                    echo "failed-insert";
                    continue;
                }
            } else {
                echo "failed-no-exam-data";
                continue;
            }
        } else {
            echo "failed-update";
            continue;
        }
    } else {
        echo "already-exists";
        continue;
    }
}
