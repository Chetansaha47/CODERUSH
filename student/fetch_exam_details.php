<?php
session_start();
header('Content-Type: application/json');

// Basic security checks
if (!isset($_SESSION['email']) || !isset($_POST['examcode']) || !isset($_POST['testcode'])) {
    echo json_encode(['success' => false, 'message' => 'Authentication or required parameters missing.']);
    exit;
}

include "connection.php"; // Your database connection file

$student_id = $_SESSION['email'];
$examcode = $_POST['examcode'];
$testcode = $_POST['testcode'];

$response = [
    'success' => false,
    'data' => [],
    'message' => ''
];

try {
    // This query fetches the detailed answers for a specific exam attempt
    // NOTE: Make sure the table and column names match your database schema from the screenshot
    $sql = "SELECT ques_no, question, img, op1, op2, op3, op4, ans, student_ans, code 
            FROM student_test_answer 
            WHERE studentId = :studentid AND examId = :examid AND testcode = :testcode 
            ORDER BY ques_no ASC";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':studentid', $student_id);
    $stmt->bindParam(':examid', $examcode);
    $stmt->bindParam(':testcode', $testcode);
    
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($results) {
        $response['success'] = true;
        $response['data'] = $results;
    } else {
        $response['message'] = 'No detailed records found for this exam.';
    }

} catch (PDOException $e) {
    $response['message'] = 'Database Error: ' . $e->getMessage();
}

echo json_encode($response);