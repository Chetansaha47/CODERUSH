<?php
// It's better to check for a session and start it if it doesn't exist.
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
include_once "connection.php";

// --- Session and Access Control Logic (Unchanged) ---
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
  include "dashboard.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
  header("location:" . $_SESSION['base_url'] . "editprofile.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
  exit();
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
  header("location:" . $_SESSION['base_url'] . "admin/container.php");
  exit();
} else {
  header("location:" . $_SESSION['base_url'] . "student/index.php");
  exit();
}
// Store the email from the session in a variable
$email = $_SESSION['email'];
?>
<title>Quiz View</title>

<style>
  /* --- Improved Design --- */
  .card {
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
  }
  
  .table th, .table td {
    vertical-align: middle;
    padding: 1rem;
  }
  
  .table thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .table-hover tbody tr:hover {
    background-color: #f1f1f1;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transform: translateY(-2px);
    transition: all 0.2s ease-in-out;
  }

  .thumb {
    width: 120px;
    height: 80px;
    object-fit: cover; /* Ensures image aspect ratio is maintained */
    border-radius: 8px;
    border: 2px solid #ddd;
    cursor: pointer;
    transition: transform 0.3s ease, border-color 0.3s ease;
  }

  .thumb:hover {
    transform: scale(1.1);
    border-color: #007bff;
  }

  /* Modal background */
  .modal {
    display: none;
    position: fixed;
    z-index: 9999;
    padding-top: 60px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.9);
    opacity: 0; /* Hidden by default for animation */
    transition: opacity 0.4s ease;
  }

  /* Modal image with zoom animation */
  .modal-content {
    margin: auto;
    display: block;
    max-width: 85%;
    max-height: 85%;
    border-radius: 10px;
    transform: scale(0.8);
    transition: transform 0.4s ease;
  }

  /* Animations for showing modal */
  .modal.show {
    opacity: 1;
  }
  .modal.show .modal-content {
    transform: scale(1);
  }

  /* Close button */
  .close {
    position: absolute;
    top: 20px;
    right: 40px;
    color: #f1f1f1;
    font-size: 45px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
  }

  .close:hover, .close:focus {
    color: #ff5555;
    text-decoration: none;
  }
</style>
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row page-title-header">
      <div class="col-12">
        <div class="page-header">
          <h4 class="page-title">View MCQs</h4>
        </div>
      </div>
    </div>
    <div class="col-lg-12 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">My Questions</h4>
          <p class="card-description"> A list of all multiple-choice questions you have created. </p>
          <div class="table-responsive">
            <table class="table table-striped table-hover" id="quiz-view-table">
              <thead>
                <tr>
                  <th>Q ID</th>
                  <th>Category</th>
                  <th>Level</th>
                  <th>Question</th>
                  <th>Code Snippet</th>
                  <th>Image</th>
                  <th>Option A</th>
                  <th>Option B</th>
                  <th>Option C</th>
                  <th>Option D</th>
                  <th>Answer</th>
                  <th>Date Added</th>
                </tr>
              </thead>
              <tbody>
                <?php
                /* IMPROVEMENT 1: Use a JOIN to avoid the N+1 query problem.
                  This fetches the category name in the same query, making it much more efficient.

                  IMPROVEMENT 2: Use prepared statements to prevent SQL injection.
                  The user's email is passed as a parameter (:email), not directly in the query string.
                */
                $sql = "SELECT 
                          mcq.*, 
                          cat.C_NAME 
                        FROM 
                          tab_mcq AS mcq
                        LEFT JOIN 
                          tab_category AS cat ON mcq.C_ID = cat.C_ID
                        WHERE 
                          mcq.U_ID = (SELECT user_id FROM `tab_userprof` WHERE email = :email AND v_lock='v' AND user_type != 'student') 
                        AND 
                          mcq.v_lock='v'
                        ORDER BY
                          mcq.Q_ID DESC";
                
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':email', $email, PDO::PARAM_STR);
                $stmt->execute();
                
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // IMPROVEMENT 3: Correct way to check if the array has results.
                if (!empty($data)) {
                  foreach ($data as $row) {
                    ?>
                    <tr>
                      <td><?= htmlspecialchars($row['Q_ID']); ?></td>
                      <td><?= htmlspecialchars($row['C_NAME'] ?? '-?-'); ?></td>
                      <td><?= htmlspecialchars($row['D_Level']); ?></td>
                      <td><?= htmlspecialchars($row['Question']); ?></td>
                      <td><?= !empty($row['code']) ? '<pre><code>' . htmlspecialchars($row['code']) . '</code></pre>' : ''; ?></td>
                      <td>
                        <?php if (isset($row['img']) && !empty($row['img'])) { ?>
                          <img src="<?= htmlspecialchars($_SESSION['base_url'] . $row['img']); ?>" 
                               alt="Question Image <?= htmlspecialchars($row['Q_ID']); ?>" 
                               class="thumb quiz-thumb">
                        <?php } ?>
                      </td>
                      <td><?= htmlspecialchars($row['ANS1']); ?></td>
                      <td><?= htmlspecialchars($row['ANS2']); ?></td>
                      <td><?= htmlspecialchars($row['ANS3']); ?></td>
                      <td><?= htmlspecialchars($row['ANS4']); ?></td>
                      <td><?= htmlspecialchars($row['CORRECT']); ?></td>
                      <td><?= htmlspecialchars($row['put_date']); ?></td>
                    </tr>
                  <?php }
                }
                $_SESSION['Q_id'] = NULL; // This line's logic is preserved
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include "footer.php"; ?>
</div>

<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg" src="" alt="Enlarged Image">
</div>

<script>
  window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      // Page loaded from bfcache, force a server-side check
      window.location.reload(); 
    }
  });
  // Initialize DataTable for search, sort, and pagination functionality
  const table = new DataTable("#quiz-view-table");

  const modal = document.getElementById("imgModal");
  const modalImg = document.getElementById("modalImg");
  const closeModal = document.getElementsByClassName("close")[0];
  const tableBody = document.querySelector("#quiz-view-table tbody");

  /* IMPROVEMENT 5: Modern & Efficient Event Handling.
    Instead of adding an 'onload' to every image, we add one listener to the table body.
    This is called "event delegation" and is much more efficient.
  */
  tableBody.addEventListener('click', function(event) {
    if (event.target && event.target.classList.contains('quiz-thumb')) {
      modal.style.display = "block";
      modalImg.src = event.target.src;
      // Trigger the animation by adding the 'show' class after a tiny delay
      setTimeout(() => modal.classList.add('show'), 10);
    }
  });

  function hideModal() {
    modal.classList.remove('show');
    // Wait for the animation to finish before hiding the element
    setTimeout(() => modal.style.display = "none", 400);
  }

  // Close modal when X is clicked
  closeModal.onclick = hideModal;

  // Close modal when clicking on the background
  modal.onclick = function(event) {
    if (event.target === modal) {
      hideModal();
    }
  };
</script>