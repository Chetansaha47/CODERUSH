<?php

session_start();

include "connection.php";

$studentid = $_SESSION["email"];

$sql = "SELECT el.examid
FROM test_link AS tl
INNER JOIN exam_link AS el ON tl.examid = el.examid
WHERE tl.studentid = '$studentid'
  AND el.examdate = CURDATE()
  AND tl.login_status = 0
  AND TIMESTAMPDIFF(
        MINUTE,
        TIMESTAMP(CURDATE(), el.starttime),
        NOW()
      ) > el.buffertime;
";

$result = $conn->query($sql);

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $examid = $row['examid'];

    $sql = "SELECT * FROM exam_result WHERE examcode = '$examid' AND studentid = '$studentid';";

    switch ($conn->query($sql)->rowCount()) {
        case 0:
            $updateSql = "UPDATE test_link SET is_abs = 1 WHERE studentid = '$studentid' AND examid = '$examid'";

            try {
                if ($conn->query($updateSql)) {

                    $sql = "SELECT * FROM exam_link WHERE examid = '$examid';";

                    try {
                        $result = $conn->query($sql);
                        $row = $result->fetch(PDO::FETCH_ASSOC);

                        $nq = $row["noquestions"];

                        $testcode = $_SESSION['classroll'];

                        $sql = "INSERT INTO exam_result (examcode, testcode, studentid, total_questions, right_answer, wrong_answer, skip_question, examdate, submission_time, marks, is_abs) VALUES ('$examid', '$testcode', '$studentid', $nq, 0, 0, 0, CURDATE(), NOW(), 0, 1);";

                        try {
                            if ($conn->query($sql)) {
                                echo "success";
                                continue;
                            } else {
                                echo "failed-inner-A";
                                continue;
                            }
                        } catch (Exception $e) {
                            echo "Error: INNER - C - " . $e->getMessage();
                            continue;
                        }
                    } catch (Exception $e) {
                        echo "Error: INNER - B - " . $e->getMessage();
                        continue;
                    }
                } else {
                    echo "failed-outer-A";
                    continue;
                }
            } catch (Exception $e) {
                echo "Error: OUTTER - A - " . $e->getMessage();
                continue;
            }
        default:
            echo "failed-outer-0";
            continue;
    }
}

