<?php
include '../connection.php';
include './AdminController.php';

$data = $_REQUEST;
// print_r($data['id_er']); die;

$adminController = new AdminController();
// echo 1; die;

if (isset($data['functionName']) && $data['functionName'] == '1') {
    $result = $adminController->insertTestType($data, $conn);

    echo $result;

} else if (isset($data['functionName']) && $data['functionName'] == '2') {
    try {

        $result = 0;

        if (isset($data['type']) && $data['type'] == 1) {
            if (!isset($data['req_id']) || $data['req_id'] == '') {
                echo -3;
                die;
            }
            $result = $adminController->admin_teacher_action($data, $conn);
        } else if (isset($data['type']) && $data['type'] == 2) {
            if (!isset($data['req_id']) || $data['req_id'] == '') {
                echo -3;
                die;
            }
            $result = $adminController->admin_teacher_action($data, $conn);
        } else {
            echo -6;
            die;
        }

        // $result = 1;

        echo $result;

        die;

    } catch (Exception $e) {
        // echo $e->getMessage();
        echo -1;
        die;
    }
} else if (isset($data['functionName']) && $data['functionName'] == '3') {
    try {

        $result = 0;

        if (!isset($data['req_id']) || $data['req_id'] == '') {
            echo -3;
            die;
        }
        $result = $adminController->get_teacher_request_details($data, $conn);

        // $result = 1;

        $_SESSION['req_id'] = $data['req_id'];

        echo json_encode($result);

        die;

    } catch (Exception $e) {
        // echo $e->getMessage();
        echo -1;
        die;
    }
} else if (isset($data['functionName']) && $data['functionName'] == '4') {
    try {

        $result = 0;

        if (!isset($data['testId']) || $data['testId'] == '') {
            echo -3;
            die;
        }

        $result = $adminController->deleteTest($data, $conn);

        // $result = 1;

        echo $result;

        die;

    } catch (Exception $e) {
        // echo $e->getMessage();
        echo -1;
        die;
    }
} else if (isset($data['functionName']) && $data['functionName'] == '5') {
    if (isset($data['examId']) && ($data['examId'] != '' || !empty($data['examId']))) {

        try {
            $exam_id = $data["examId"];
            $cuttoff = $data["cutoffMarks"] != "" ? $data["cutoffMarks"] : -1;
            $top = isset($data["topFilter"]) && trim($data["topFilter"]) == "custom" ? $data["customTopN"] : (isset($data["topFilter"]) != "" ? $data["topFilter"] : -1);
            $sort = "";

            if (isset($data["sortFilter"]) && trim($data["sortFilter"]) == "marks_desc") {
                $sort = "ORDER BY er.marks DESC";
            } else if (isset($data["sortFilter"]) && trim($data["sortFilter"]) == "marks_asc") {
                $sort = "ORDER BY er.marks ASC";
            } else if (isset($data["sortFilter"]) && trim($data["sortFilter"]) == "time_asc") {
                $sort = "ORDER BY er.submission_time ASC";
            } else if (isset($data["sortFilter"]) && trim($data["sortFilter"]) == "time_desc") {
                $sort = "ORDER BY er.submission_time DESC";
            }

            try {
                $sql = $sql = "SELECT er.* FROM exam_result as er WHERE er.examcode = '$exam_id'";

                if ($cuttoff != -1) {
                    $sql .= " AND er.marks >= $cuttoff";
                }

                $sql .= " $sort";

                if ($top != -1) {
                    $sql .= " LIMIT $top";
                }

                $sql .= ";";

                $res = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

                if (count($res) > 0) {
                    ?>
                        <form onsubmit="return false;" id="resultMForm" enctype="multipart/form-data">

                            <div class="card shadow-sm">

                                <div class="card-header bg-light p-3">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between">

                                        <div class="toolbar-left d-flex align-items-center gap-2">
                                            <label for="pfr" class="form-label mb-0 me-2"><strong>Bulk Action:</strong></label>
                                            <select class="form-select form-select-sm w-auto" name="pfr" id="pfr">
                                                <option selected disabled>-- Select Status --</option>
                                                <option value="PA">Mark Pass All</option>
                                                <option value="PO">Mark Pass Others</option>
                                                <option value="PS">Mark Pass Selected</option>
                                                <option value="FA">Mark Fail All</option>
                                                <option value="FO">Mark Fail Others</option>
                                                <option value="FS">Mark Fail Selected</option>
                                            </select>
                                            <button type="button" onclick="mapResult();" class="btn btn-sm btn-primary">
                                                <i class="bi bi-check-circle me-1"></i> Apply Changes
                                            </button>
                                        </div>

                                        <div class="toolbar-right d-flex align-items-center gap-2 mt-2 mt-md-0">
                                            <span id="selectedCount" class="badge bg-secondary">0 selected</span>
                                            <button id="clearSelection" type="button" class="btn btn-sm btn-outline-danger">Clear</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="resultsTable" class="table table-striped table-hover table-bordered align-middle"
                                            style="width:100%;">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th style="width: 100%; vertical-align: middle;">
                                                        <div class="d-flex justify-content-center">
                                                            <input class="form-check-input" type="checkbox" id="selectAllCheckbox" title="Select All">
                                                        </div>
                                                    </th>
                                                    </th>
                                                    <th class="text-center">Exam Code</th>
                                                    <th class="text-center">Test Code</th>
                                                    <th class="text-center">Student ID</th>
                                                    <th class="text-center">Total Qs</th>
                                                    <th class="text-center">Right</th>
                                                    <th class="text-center">Wrong</th>
                                                    <th class="text-center">Skipped</th>
                                                    <th class="text-center">Exam Date</th>
                                                    <th class="text-center">Submission</th>
                                                    <th class="text-center">Marks</th>
                                                    <th class="text-center">Attendance</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center" style="width: 8%;">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                    <?php
                                    // --- PHP BACKEND CODE (UNCHANGED) ---
                                    foreach ($res as $row) {
                                        $id = $row["id"];
                                        $examid = $row['id'];
                                        $examcode = $row['examcode'];
                                        $testcode = $row['testcode'];
                                        $studentid = $row['studentid'];
                                        $total_questions = $row['total_questions'];
                                        $right_answer = $row['right_answer'];
                                        $wrong_answer = $row['wrong_answer'];
                                        $skip_question = $row['skip_question'];
                                        $examdate = $row['examdate'];
                                        $submission_time = $row['submission_time'];
                                        $marks = $row['marks'];
                                        $is_abs = $row['is_abs'] == 1 ? "ABSENT" : "PRESENT";
                                        $status_val = $row['status']; // Store status value
                                        $status_text = $status_val == 1 ? "UNDER EVALUATION" : ($status_val == 2 ? "PASSED" : "FAILED");
                                        // Set badge color based on status
                                        $status_badge = $status_val == 1 ? "bg-info" : ($status_val == 2 ? "bg-success" : "bg-danger");
                                        ?>
                                                    <tr>
                                                        <td class="text-center"><input class="form-check-input row-checkbox" type="checkbox"
                                                                value="<?= $id; ?>" name="id_er[]" id="id_er_<?= $id; ?>"></td>
                                                        <td class="text-center"><?= htmlspecialchars($examcode); ?></td>
                                                        <td class="text-center"><?= htmlspecialchars($testcode) ?></td>
                                                        <td class="text-center"><?= htmlspecialchars($studentid) ?></td>
                                                        <td class="text-center"><?= htmlspecialchars($total_questions) ?></td>
                                                        <td class="text-center text-success fw-bold"><?= htmlspecialchars($right_answer) ?></td>
                                                        <td class="text-center text-danger fw-bold"><?= htmlspecialchars($wrong_answer) ?></td>
                                                        <td class="text-center text-muted"><?= htmlspecialchars($skip_question) ?></td>
                                                        <td class="text-center"><?= htmlspecialchars($examdate) ?></td>
                                                        <td class="text-center"><?= htmlspecialchars($submission_time) ?></td>
                                                        <td class="text-center fw-bold"><?= htmlspecialchars($marks) ?></td>
                                                        <td class="text-center"><span
                                                                class="badge <?= $row['is_abs'] == 1 ? 'bg-warning' : 'bg-primary'; ?>"><?= htmlspecialchars($is_abs) ?></span>
                                                        </td>
                                                        <td class="text-center"><span
                                                                class="badge <?= $status_badge; ?>"><?= htmlspecialchars($status_text) ?></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="hidden" name="ecodepfr_<?= $id; ?>" id="ecodepfr_<?= $id; ?>"
                                                                value="<?= $examcode; ?>">
                                                            <input type="hidden" name="tcodepfr_<?= $id; ?>" id="tcodepfr_<?= $id; ?>"
                                                                value="<?= $testcode; ?>">
                                                            <button type="button" class="btn btn-sm btn-outline-primary view-details-btn"
                                                                data-bs-toggle="modal" data-bs-target="#resultModal" title="View Detailed Analysis">
                                                                <i class="bi bi-eye-fill"></i> View
                                                            </button>
                                                        </td>
                                                    </tr>
                                    <?php
                                    }
                                    ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="resultModalLabel">
                                            <i class="bi bi-bar-chart-line-fill me-2"></i>Result Analysis
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body bg-light">
                                        <div id="result-summary" class="row g-3 mb-4"></div>
                                        <div id="question-details-container">
                                            <h5 class="mb-3">Detailed Analysis</h5>
                                            <div id="question-details"></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <style>
                            /* --- Refined CSS for a Modern Look --- */

                            /* Style for DataTables controls */
                            div.dt-container .dt-search input,
                            div.dt-container .dt-length select {
                                border-radius: 0.375rem;
                                padding: 0.375rem 0.75rem;
                            }

                            #resultsTable thead th:first-child {
                                display: flex;
                                justify-content: center;
                                align-items: center;
                            }

                            /* Result Summary Cards in Modal */
                            .result-summary-card {
                                border-radius: 0.5rem;
                                text-align: center;
                                padding: 1.25rem;
                                color: #fff;
                                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                            }

                            .result-summary-card h6 {
                                margin: 0 0 0.5rem 0;
                                font-size: 0.9rem;
                                font-weight: 500;
                                text-transform: uppercase;
                            }

                            .result-summary-card h1 {
                                margin: 0;
                                font-size: 2.2rem;
                            }

                            /* Question Card Styling */
                            .question-card {
                                background-color: #fff;
                                border: 1px solid #dee2e6;
                                border-radius: 0.5rem;
                                margin-bottom: 1.5rem;
                                padding: 1.5rem;
                                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
                            }

                            .question-header {
                                font-size: 1.1rem;
                                font-weight: 600;
                                margin-bottom: 1rem;
                                color: #343a40;
                            }

                            .question-image {
                                max-width: 100%;
                                border-radius: 0.375rem;
                                margin: 0.5rem 0 1rem 0;
                                border: 1px solid #ddd;
                            }

                            .code-display {
                                width: 100%;
                                background-color: #2d2d2d;
                                color: #f8f8f2;
                                font-family: 'Fira Code', 'Courier New', monospace;
                                padding: 1rem;
                                border-radius: 0.375rem;
                                border: 1px solid #444;
                                min-height: 100px;
                                margin-top: 1rem;
                            }

                            /* Option Styling */
                            .option {
                                padding: 0.9rem;
                                border: 1px solid #ced4da;
                                border-radius: 0.375rem;
                                margin-bottom: 0.75rem;
                                position: relative;
                                transition: all 0.2s ease-in-out;
                            }

                            .correct-option {
                                background-color: #d1e7dd;
                                border-color: #198754;
                                color: #0f5132;
                                font-weight: bold;
                            }

                            .incorrect-option {
                                background-color: #f8d7da;
                                border-color: #dc3545;
                                color: #842029;
                            }

                            .student-choice {
                                border-width: 2px;
                                border-color: #0d6efd !important;
                            }

                            .student-choice::after {
                                content: 'Your Pick';
                                position: absolute;
                                top: -10px;
                                right: 10px;
                                font-size: 0.7rem;
                                font-weight: bold;
                                color: #fff;
                                background-color: #0d6efd;
                                padding: 2px 6px;
                                border-radius: 10px;
                            }

                            .answer-summary {
                                margin-top: 1.25rem;
                                padding-top: 1.25rem;
                                border-top: 1px dashed #ced4da;
                            }

                            .answer-summary .correct {
                                color: #198754;
                                font-weight: bold;
                            }

                            .answer-summary .incorrect {
                                color: #dc3545;
                                font-weight: bold;
                            }
                        </style>

                        <script>
                            $(document).ready(function () {
                                // --- DATA TABLES INITIALIZATION (UNCHANGED CORE LOGIC) ---
                                const table = $('#resultsTable').DataTable({
                                    layout: {
                                        topStart: {
                                            buttons: [{
                                                extend: 'excelHtml5', text: '<i class="bi bi-file-earmark-excel-fill me-1"></i> Excel', className: 'btn btn-success btn-sm', titleAttr: 'Export to Excel', filename: `exam_results_${new Date().toISOString().slice(0, 10)}`, exportOptions: { columns: ':visible:not(:first-child):not(:last-child)' }
                                            }, {
                                                extend: 'csvHtml5', text: '<i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> CSV', className: 'btn btn-success btn-sm', titleAttr: 'Export to CSV', filename: `exam_results_${new Date().toISOString().slice(0, 10)}`, exportOptions: { columns: ':visible:not(:first-child):not(:last-child)' }
                                            }, {
                                                extend: 'pdfHtml5', text: '<i class="bi bi-file-earmark-pdf-fill me-1"></i> PDF', className: 'btn btn-success btn-sm', title: 'Exam Results - FINAL-2025-G10', filename: 'exam_results_' + new Date().toISOString().slice(0, 10), exportOptions: { columns: ':visible:not(:first-child):not(:last-child)' },
                                                customize: function (doc) {
                                                    if (doc.content) {
                                                        doc.content.splice(0, 0, { margin: [0, 0, 0, 12], alignment: 'center', text: 'CODERUSH EXAM RESULTS', fontSize: 16, bold: true });
                                                    }
                                                    doc['footer'] = (currentPage, pageCount) => ({ text: 'Page ' + currentPage.toString() + ' of ' + pageCount, alignment: 'center' });
                                                    doc.styles.tableHeader = { fillColor: '#4a6cf7', color: '#ffffff', bold: true };
                                                    if (doc.content[1] && doc.content[1].table) {
                                                        doc.content[1].table.widths = Array(doc.content[1].table.body[0].length).fill('*');
                                                    }
                                                }
                                            }]
                                        }
                                    },
                                    columnDefs: [{ orderable: false, targets: [0, 13] }], // Adjusted target for actions column
                                    pageLength: 10,
                                    lengthMenu: [10, 25, 50, 100],
                                    language: { search: "_INPUT_", searchPlaceholder: "Search records..." }
                                });

                                // --- UPGRADED "SELECT ALL" LOGIC ---
                                // This logic correctly interacts with DataTables API to select/deselect
                                // all rows that match the current filter, across all pages.

                                // 1. Handle click on the master "Select All" checkbox
                                $('#selectAllCheckbox').on('click', function () {
                                    const isChecked = $(this).prop('checked');
                                    // Get all rows that match the current search filter
                                    table.rows({ search: 'applied' }).nodes().to$().find('.row-checkbox').prop('checked', isChecked);
                                    updateSelectedCount();
                                });

                                // 2. Handle click on any individual row checkbox
                                $('#resultsTable tbody').on('change', '.row-checkbox', function () {
                                    updateSelectedCount();
                                    // Check if all filtered rows are now selected, and update the master checkbox
                                    const totalFilteredRows = table.rows({ search: 'applied' }).count();
                                    const checkedFilteredRows = table.rows({ search: 'applied' }).nodes().to$().find('.row-checkbox:checked').length;
                                    $('#selectAllCheckbox').prop('checked', totalFilteredRows > 0 && totalFilteredRows === checkedFilteredRows);
                                });

                                // 3. Update count when table is drawn (e.g., after filtering)
                                table.on('draw', function () {
                                    updateSelectedCount();
                                });

                                // 4. Clear selection button
                                $('#clearSelection').on('click', function () {
                                    $('#selectAllCheckbox').prop('checked', false);
                                    // Clear selection from all rows in the table, regardless of filter
                                    table.rows().nodes().to$().find('.row-checkbox').prop('checked', false);
                                    updateSelectedCount();
                                });

                                // 5. Function to update the 'X selected' badge
                                function updateSelectedCount() {
                                    const selectedCount = table.rows({ search: 'applied' }).nodes().to$().find('.row-checkbox:checked').length;
                                    $('#selectedCount').text(selectedCount + ' selected');
                                }


                                // --- VIEW DETAILS MODAL LOGIC (IMPROVED) ---
                                // Using event delegation to handle clicks on view buttons, even on different pages
                                $('#resultsTable tbody').on('click', 'button.view-details-btn', function () {
                                    const row = $(this).closest('tr');
                                    const resultId = row.find('.row-checkbox').val();
                                    const examCode = $('#ecodepfr_' + resultId).val();
                                    const testCode = $('#tcodepfr_' + resultId).val();

                                    if (examCode && testCode) {
                                        $('#result-summary').html('');
                                        $('#question-details').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Loading analysis...</p></div>');

                                        $.ajax({
                                            url: 'admin_fetch_exam_details.php',
                                            type: 'POST',
                                            data: { "examcode": examCode, "testcode": testCode },
                                            dataType: 'json',
                                            success: response => {
                                                if (response.success && response.data.length > 0) {
                                                    renderModalContent(response.data);
                                                } else {
                                                    $('#question-details').html(`<div class="alert alert-warning">Could not load details. ${response.message || ''}</div>`);
                                                }
                                            },
                                            error: () => { $('#question-details').html('<div class="alert alert-danger">An error occurred while fetching data.</div>'); }
                                        });
                                    } else {
                                        console.error("Could not find exam code or test code for result ID: " + resultId);
                                    }
                                });

                                function htmlspecialchars(str) {
                                    if (typeof str !== "string") return str;
                                    return str
                                        .replace(/&/g, "&amp;")
                                        .replace(/</g, "&lt;")
                                        .replace(/>/g, "&gt;")
                                        .replace(/"/g, "&quot;")
                                        .replace(/'/g, "&#039;");
                                }

                                function renderModalContent(data) {
                                    $('#result-summary, #question-details').empty();

                                    let correct = 0, incorrect = 0, unanswered = 0;

                                    $.each(data, (index, item) => {
                                        // Count answers
                                        if (!item['student_ans']) unanswered++;
                                        else if (item['student_ans'] === item.ans) correct++;
                                        else incorrect++;

                                        // Build options HTML
                                        const options = [item.op1, item.op2, item.op3, item.op4];
                                        let optionsHTML = '';
                                        
                                        options.forEach(optionText => {
                                            let optionClasses = 'option';
                                            if (optionText === item.ans) optionClasses += ' correct-option';
                                            if (optionText === item['student_ans']) {
                                                optionClasses += ' student-choice';
                                                if (item['student_ans'] !== item.ans) {
                                                    optionClasses += ' incorrect-option';
                                                }
                                            }

                                            // Escape special HTML characters before inserting
                                            const safeText = htmlspecialchars(optionText);

                                            optionsHTML += `<div class="${optionClasses}">${safeText || '&nbsp;'}</div>`;
                                        });

                                        // Prepare other elements
                                        let imgSrc = item.img ? "<?php echo $_SESSION['base_url']; ?>" + item.img : "";
                                        let imageTag = item.img ? `<img src="${imgSrc}" class="question-image" alt="Question Image">` : "";
                                        let codeTextarea = item.code ? `<textarea readonly class="code-display">${item.code}</textarea>` : "";

                                        // Prepare summary text
                                        let summaryHTML = '';
                                        if (!item['student_ans']) {
                                            summaryHTML = `Your Answer: <span class="text-muted">Not Answered</span><br>Correct Answer: <span class="correct">${item.ans}</span>`;
                                        } else {
                                            let isCorrect = (item['student_ans'] === item.ans);
                                            summaryHTML = `Your Answer: <span class="${isCorrect ? 'correct' : 'incorrect'}">${item['student_ans']}</span><br>Correct Answer: <span class="correct">${item.ans}</span>`;
                                        }

                                        // Assemble the final card
                                        let questionCardHTML = `
                                        <div class="question-card">
                                            <div class="question-header">Question ${item['ques_no']}</div>
                                            <div class="question-content">
                                                <p>${item.question}</p>
                                                ${imageTag}
                                                ${codeTextarea}
                                            </div>
                                            <div class="options-container mt-3">${optionsHTML}</div>
                                            <div class="answer-summary">${summaryHTML}</div>
                                        </div>`;
                                        $('#question-details').append(questionCardHTML);
                                    });

                                    // Update Summary Cards
                                    let totalQuestions = data.length;
                                    let percentage = totalQuestions > 0 ? (correct / totalQuestions) * 100 : 0;
                                    let summaryCards = `
                                        <div class="col"><div class="result-summary-card bg-success"><h6>Correct</h6><h1>${correct}</h1></div></div>
                                        <div class="col"><div class="result-summary-card bg-danger"><h6>Incorrect</h6><h1>${incorrect}</h1></div></div>
                                        <div class="col"><div class="result-summary-card bg-warning text-dark"><h6>Unanswered</h6><h1>${unanswered}</h1></div></div>
                                        <div class="col"><div class="result-summary-card bg-primary"><h6>Score</h6><h1>${correct}/${totalQuestions}</h1></div></div>
                                        <div class="col"><div class="result-summary-card bg-info text-dark"><h6>Percentage</h6><h1>${percentage.toFixed(1)}%</h1></div></div>
                                    `;
                                    $('#result-summary').html(summaryCards);

                                    let status = data[0].status;
                                    let statusCard = '';
                                    if (status == 1) statusCard = `<div class="col"><div class="result-summary-card bg-info"><h6>Result</h6><h4>EVALUATING</h4></div></div>`;
                                    else if (status == 2) statusCard = `<div class="col"><div class="result-summary-card" style="background-color:#198754;"><h6>Result</h6><h4>PASSED</h4></div></div>`;
                                    else statusCard = `<div class="col"><div class="result-summary-card" style="background-color:#dc3545;"><h6>Result</h6><h4>FAILED</h4></div></div>`;
                                    $('#result-summary').append(statusCard);
                                }
                            });

                            // --- MAP RESULT FUNCTION (UNCHANGED AS REQUESTED) ---
                            function mapResult() {
                                let form_data = new FormData(document.getElementById("resultMForm"));
                                const res = $('#pfr').val();
                                if (res == null || res == undefined || res == "") {
                                    swal("Result Type Missing!", "Please select a a valid result type.", "warning");
                                    return false;
                                }
                                form_data.append("functionName", '6');
                                form_data.append('examid', '<?= $exam_id; ?>');

                                $.ajax({
                                    url: "<?= $_SESSION['base_url']; ?>admin/Controller/MainController.php",
                                    type: "POST",
                                    data: form_data,
                                    processData: false,
                                    contentType: false,
                                    success: function (response) {
                                        if (response == 1) {
                                            swal("Result Published!", "The result for Exam ID [ <?= $exam_id; ?> ] has been modified.", "success").then(() => {
                                                window.location.reload();
                                            });
                                        } else {
                                            alert(response);
                                            return false;
                                        }
                                    },
                                    error: function (xhr, status, error) {
                                        console.log(xhr + " " + status + " " + error);
                                        swal("Server Denied!", "Server didn't respond to your request.", "error");
                                        return false;
                                    }
                                });
                            }
                        </script>
                    <?php
                } else {
                    echo -1;
                }
            } catch (Exception $e) {
                // return $e->getMessage();
                echo -2;
            }

        } catch (Exception $e) {
            echo -3;
            die;
        }
    } else {
        echo -4;
        die;
    }
} else if (isset($data['functionName']) && $data['functionName'] == '6') {

    if (!isset($data['pfr']) || $data['pfr'] == "") {
        echo -1;
        die;
    }

    if ($data['pfr'] == 'PS' || $data['pfr'] == 'FS') {
        if (!isset($data['id_er']) || empty($data['id_er'])) {
            echo -2;
            die;
        }
    }

    try {
        $res = $adminController->updateExamResult($data, $conn);

        echo $res;

        die;
    } catch (Exception $e) {
        echo -1;
        die;
    }
} else {
    echo -2;
    die;
}