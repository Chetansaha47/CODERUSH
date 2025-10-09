<?php
// Start output buffering to prevent header errors
ob_start();
include_once "connection.php";
session_start();
if (!isset($_SESSION['email'])) {
    ob_end_clean();
    header("location:index.php");
    exit();
} else {
    include("dashboard.php");
}

// Check if Q_ID is provided
if (!isset($_GET['Q_ID'])) {
    ob_end_clean();
    header("location:select-question.php");
    exit();
}

$Q_ID = $_GET['Q_ID'];

// Fetch the question details
$sel = "SELECT m.*, c.C_ID, c.C_NAME FROM tab_mcq m
        JOIN tab_category c ON m.C_ID = c.C_ID
        WHERE m.Q_ID = :Q_ID";
$stmt = $conn->prepare($sel);
$stmt->bindParam(':Q_ID', $Q_ID);
$stmt->execute();
$question = $stmt->fetch(PDO::FETCH_ASSOC);

// If question not found, redirect back
if (!$question) {
    ob_end_clean();
    header("location:select-question.php");
    exit();
}

// Handle form submission for update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Question = $_POST['Question'];
    $ANS1 = $_POST['ANS1'];
    $ANS2 = $_POST['ANS2'];
    $ANS3 = $_POST['ANS3'];
    $ANS4 = $_POST['ANS4'];
    $CORRECT = $_POST['CORRECT'];
    try {
        $qry1 = "UPDATE tab_mcq SET
                 Question = :Question,
                 ANS1 = :ANS1,
                 ANS2 = :ANS2,
                 ANS3 = :ANS3,
                 ANS4 = :ANS4,
                 CORRECT = :CORRECT
                 WHERE Q_ID = :Q_ID";
        $stmt = $conn->prepare($qry1);
        $stmt->bindParam(':Question', $Question);
        $stmt->bindParam(':ANS1', $ANS1);
        $stmt->bindParam(':ANS2', $ANS2);
        $stmt->bindParam(':ANS3', $ANS3);
        $stmt->bindParam(':ANS4', $ANS4);
        $stmt->bindParam(':CORRECT', $CORRECT);
        $stmt->bindParam(':Q_ID', $Q_ID);
        $stmt->execute();
        // Clean the output buffer before redirecting
        ob_end_clean();
        // Redirect back to select-question.php with the category ID
        header("location:select-question.php?category=" . $question['C_ID'] . "&button=1");
        exit();
    } catch (PDOException $e) {
        $error = "Error updating question: " . $e->getMessage();
    }
}
?>
<title>Edit Question</title>
<div class="main-panel">
  <div class="content-wrapper">
    <!-- Page Title Header Starts-->
    <div class="row page-title-header">
      <div class="col-12">
        <div class="page-header">
          <h4 class="page-title">Edit Question</h4>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-xs-12">
          <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="form-group">
              <label style="font-size:16px; color:blue;">Question:</label>
              <textarea class="form-control" name="Question" rows="3" required style="width:100%;"><?php echo htmlspecialchars($question['Question']); ?></textarea>
            </div>

            <div class="form-group">
              <label style="font-size:16px; color:blue;">Option 1:</label>
              <input type="text" class="form-control" name="ANS1" value="<?php echo htmlspecialchars($question['ANS1']); ?>" required style="width:100%;">
            </div>

            <div class="form-group">
              <label style="font-size:16px; color:blue;">Option 2:</label>
              <input type="text" class="form-control" name="ANS2" value="<?php echo htmlspecialchars($question['ANS2']); ?>" required style="width:100%;">
            </div>

            <div class="form-group">
              <label style="font-size:16px; color:blue;">Option 3:</label>
              <input type="text" class="form-control" name="ANS3" value="<?php echo htmlspecialchars($question['ANS3']); ?>" required style="width:100%;">
            </div>

            <div class="form-group">
              <label style="font-size:16px; color:blue;">Option 4:</label>
              <input type="text" class="form-control" name="ANS4" value="<?php echo htmlspecialchars($question['ANS4']); ?>" required style="width:100%;">
            </div>

            <div class="form-group">
              <label style="font-size:16px; color:blue;">Correct Answer:</label>
              <input type="text" class="form-control" name="CORRECT" value="<?php echo htmlspecialchars($question['CORRECT']); ?>" required style="width:100%;">
            </div>

            <div style="margin-top: 20px;">
              <button type="submit" class="btn btn-primary">Save Changes</button>
              <a href="select-question.php?category=<?php echo $question['C_ID']; ?>&button=1" class="btn btn-default">Cancel</a>
              <a href="container.php" class="btn btn-info">Back to Dashboard</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
// Flush the output buffer at the end
ob_end_flush();
?>
