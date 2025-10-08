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
                            <div class="table-toolbar">
                                <div class="toolbar-right">
                                    <span id="selectedCount">0 selected</span>
                                    <button id="clearSelection" class="btn btn-sm btn-danger">Clear</button>
                                </div>
                                <hr>
                                <div class="toolbar-left">
                                    <label for="pfr">Select Status</label>
                                    <select class="form-control mb-2" name="pfr" id="pfr">
                                        <option selected disabled>-- Select --</option>
                                        <option value="PA">Mark Pass All</option>
                                        <option value="PO">Mark Pass Others (This marks those who are left for result publication, if all are left for result publication then it marks all as Pass, USE CAREFULLY)</option>
                                        <option value="PS">Mark Pass Selected</option>
                                        <option value="FA">Mark Fail All</option>
                                        <option value="FO">Mark Fail Others (This marks those who are left for result publication, if all are left for result publication then it marks all as Failed, USE CAREFULLY)</option>
                                        <option value="FS">Mark Fail Selected</option>
                                    </select>
                                    <input type="button" value="Apply Changes" onclick="mapResult();" class="btn btn-success" />
                                </div>
                            </div>
                            <hr/>
                            <div class="table-responsive">
                                <table id="resultsTable" class="">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 5%;">
                                                <input class="form-check-input" type="checkbox" id="selectAllCheckbox" title="Select All">
                                            </th>
                                            <th class="text-center">Exam Code</th>
                                            <th class="text-center">Test Code</th>
                                            <th class="text-center">Student ID</th>
                                            <th class="text-center">Total Questions</th>
                                            <th class="text-center">Right Answer</th>
                                            <th class="text-center">Wrong Answer</th>
                                            <th class="text-center">Skipped Question</th>
                                            <th class="text-center">Exam Date</th>
                                            <th class="text-center">Submission Time</th>
                                            <th class="text-center">Marks</th>
                                            <th class="text-center">Attendance</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center" style="width: 8%;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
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
                                            $status = $row['status'] == 1 ? "UNDER EVALUATION" : ($row['status'] == 2 ? "PASSED" : "FAILED");

                                            ?>
                                                        <tr>
                                                            <td class="text-center"><input class="form-check-input row-checkbox" type="checkbox" value="<?= $id; ?>" name="id_er[]" id="id_er_<?= $id; ?>"></td>
                                                            <td class="text-center"> <?= htmlspecialchars($examcode); ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($testcode) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($studentid) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($total_questions) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($right_answer) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($wrong_answer) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($skip_question) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($examdate) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($submission_time) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($marks) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($is_abs) ?> </td>
                                                            <td class="text-center"> <?= htmlspecialchars($status) ?> </td>
                                                            <td class="text-center">
                                                                <input type="hidden" name="ecodepfr_<?= $id; ?>" id="ecodepfr_<?= $id; ?>" value="<?= $examcode; ?>">
                                                                <input type="hidden" name="tcodepfr_<?= $id; ?>" id="tcodepfr_<?= $id; ?>" value="<?= $testcode; ?>">
                                                                <button class="btn btn-sm btn-primary m-2" id="viewStuTestAns" id="<?= $id; ?>">View</button>
                                                            </td>
                                                        </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                        <style>
                            .view-details-btn {
                                background-color: #007bff;
                                color: white;
                                border: none;
                                padding: 5px 10px;
                                font-size: 0.8rem;
                                border-radius: 4px;
                                cursor: pointer;
                                transition: background-color 0.3s;
                            }

                            .view-details-btn:hover {
                                background-color: #0056b3;
                            }

                            /* Custom Modal Styles */
                            .modal-overlay {
                                display: none;
                                position: fixed;
                                z-index: 1000;
                                left: 0;
                                top: 0;
                                width: 100%;
                                height: 100%;
                                background-color: rgba(0, 0, 0, 0.6);
                                justify-content: center;
                                align-items: center;
                            }

                            .modal-content {
                                background-color: #fefefe;
                                padding: 30px;
                                border-radius: 8px;
                                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                                width: 90%;
                                max-width: 1100px;
                                max-height: 90vh;
                                overflow-y: auto;
                                position: relative;
                            }

                            .close-button {
                                color: #aaa;
                                position: absolute;
                                top: 10px;
                                right: 25px;
                                font-size: 28px;
                                font-weight: bold;
                                cursor: pointer;
                            }

                            .close-button:hover {
                                color: black;
                            }

                            /* Result Analysis Styles */
                            #result-summary {
                                display: flex;
                                flex-wrap: wrap;
                                gap: 20px;
                                margin-bottom: 2rem;
                            }

                            .result-summary-card {
                                flex: 1 1 200px;
                                border-radius: 10px;
                                text-align: center;
                                padding: 20px;
                                color: #fff;
                            }

                            .result-summary-card h6 {
                                margin: 0 0 10px 0;
                                font-size: 1rem;
                                font-weight: 500;
                            }

                            .result-summary-card h1 {
                                margin: 0;
                                font-size: 2.5rem;
                            }

                            .bg-score {
                                background-color: #30cb54ff;
                            }

                            .bg-percentage {
                                background-color: #17a2b8;
                            }

                            .bg-correct {
                                background-color: #b0e038ff;
                            }

                            .bg-incorrect {
                                background-color: #dc3545;
                            }

                            .question-card {
                                background-color: #fff;
                                border: 1px solid #e0e0e0;
                                border-radius: 8px;
                                margin-bottom: 20px;
                                padding: 25px;
                            }

                            .question-header {
                                font-size: 1.1rem;
                                font-weight: 600;
                                margin-bottom: 15px;
                            }

                            /* NEW: Styles for the question image */
                            .question-image {
                                max-width: 100%;
                                border-radius: 5px;
                                margin: 10px 0 15px 0;
                                border: 1px solid #ddd;
                            }

                            .question-image.hidden {
                                display: none;
                            }

                            /* NEW: Styles for the code textarea */
                            .code-display {
                                width: 100%;
                                background-color: #2d2d2d;
                                color: #f8f8f2;
                                font-family: monospace;
                                padding: 15px;
                                border-radius: 5px;
                                border: 1px solid #444;
                                min-height: 100px;
                                margin-top: 15px;
                                resize: vertical;
                            }

                            .option {
                                padding: 15px;
                                border: 1px solid #ced4da;
                                border-radius: 5px;
                                margin-bottom: 10px;
                                position: relative;
                            }

                            .correct-option {
                                background-color: #e9f7ef;
                                border-color: #28a745;
                                color: #155724;
                            }

                            .incorrect-option {
                                background-color: #f8d7da;
                                border-color: #dc3545;
                                color: #721c24;
                            }

                            .student-choice {
                                border: 2px solid #007bff;
                            }

                            .student-choice::after {
                                content: '✔';
                                position: absolute;
                                right: 15px;
                                font-size: 1.2rem;
                                color: #007bff;
                            }

                            .answer-summary {
                                margin-top: 20px;
                                padding-top: 15px;
                                border-top: 1px dashed #ced4da;
                            }

                            .answer-summary .correct {
                                color: #28a745;
                                font-weight: bold;
                            }

                            .answer-summary .incorrect {
                                color: #dc3545;
                                font-weight: bold;
                            }
                        </style>
                        <div id="resultModal" class="modal-overlay">
                            <div class="modal-content">
                                <span class="close-button">&times;</span>
                                <div class="modal-body">
                                    <div id="modal-header">
                                        <h3>Result Analysis</h3>
                                        <hr>
                                    </div>
                                    <div id="result-summary"></div>
                                    <div id="question-details-container">
                                        <h3>Detailed Analysis</h3>
                                        <hr>
                                        <div id="question-details"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function () {

                                const modal = $('#resultModal');
                                $('.close-button').on('click', () => modal.fadeOut());
                                modal.on('click', e => { if ($(e.target).is(modal)) modal.fadeOut(); });

                                // === START: CORRECTED CODE ===
                                // Use event delegation on the table body to handle clicks on any 'View' button.
                                $('#resultsTable tbody').on('click', 'button#viewStuTestAns', function () {
                                    // 'this' refers to the specific button that was clicked.
                                    // Find the parent table row to locate the correct data.
                                    const row = $(this).closest('tr');
                                    // Get the unique result ID from the checkbox value in the same row.
                                    const resultId = row.find('.row-checkbox').val();
                                    
                                    // Now, use the unique resultId to find the corresponding exam and test codes.
                                    const examCode = $('#ecodepfr_' + resultId).val();
                                    const testCode = $('#tcodepfr_' + resultId).val();
                                    
                                    // If codes are found, proceed with the AJAX call.
                                    if(examCode && testCode) {
                                        $('#result-summary').html('');
                                        $('#question-details').html('<p>Loading analysis...</p>');
                                        modal.css('display', 'flex').hide().fadeIn();
    
                                        $.ajax({
                                            url: 'admin_fetch_exam_details.php',
                                            type: 'POST',
                                            data: { "examcode": examCode, "testcode": testCode },
                                            dataType: 'json',
                                            success: response => {
                                                if (response.success && response.data.length > 0) {
                                                    renderModalContent(response.data);
                                                } else {
                                                    $('#question-details').html(`<p>Could not load details. ${response.message || ''}</p>`);
                                                }
                                            },
                                            error: () => { $('#question-details').html('<p>An error occurred while fetching data.</p>'); }
                                        });
                                    } else {
                                        console.error("Could not find exam code or test code for result ID: " + resultId);
                                    }
                                });
                                // === END: CORRECTED CODE ===

                                function renderModalContent(data) {
                                    $('#result-summary, #question-details').empty();

                                    let correct = 0, incorrect = 0, unanswered = 0;

                                    $.each(data, (index, item) => {
                                        // --- 1. Count Answers (this logic is still valid) ---
                                        if (!item['student_ans']) {
                                            unanswered++;
                                        } else if (item['student_ans'] === item.ans) {
                                            correct++;
                                        } else {
                                            incorrect++;
                                        }

                                        // --- 2. Build the Options HTML (New Logic) ---
                                        const options = [item.op1, item.op2, item.op3, item.op4];
                                        let optionsHTML = '';

                                        options.forEach(optionText => {
                                            let optionClasses = 'option';

                                            // Check if th5is option is the correct answer
                                            if (optionText === item.ans) {
                                                optionClasses += ' correct-option';
                                            }

                                            // Check if this option was the student's choice
                                            if (optionText === item['student_ans']) {
                                                optionClasses += ' student-choice';
                                                // If it was their choice AND it's not the correct answer, mark it incorrect
                                                if (item['student_ans'] !== item.ans) {
                                                    optionClasses += ' incorrect-option';
                                                }
                                            }
                                            optionsHTML += `<div class="${optionClasses}">${optionText || '&nbsp;'}</div>`;
                                        });

                                        // --- 3. Prepare other HTML elements ---
                                        let imgSrc = item.img != "" ? "<?php echo $_SESSION['base_url']; ?>" + item.img : "";
                                        let imgClass = item.img ? "question-image" : "question-image hidden";
                                        let imageTag = `<img src="${imgSrc}" class="${imgClass}" alt="Question Image">`;
                                        let codeTextarea = item.code ? `<textarea readonly class="code-display">${item.code}</textarea>` : "";

                                        // --- 4. Prepare the summary text (New, simpler logic) ---
                                        let summaryHTML = '';
                                        if (!item['student_ans']) {
                                            // Case: Unanswered
                                            summaryHTML = `
                                                Your Answer: <span style="color:#6c757d;">Not Answered</span>
                                                <br>
                                                Correct Answer: <span class="correct">${item.ans}</span>`;
                                        } else {
                                            // Case: Answered
                                            let isCorrect = (item['student_ans'] === item.ans);
                                            let resultClass = isCorrect ? 'correct' : 'incorrect';
                                            summaryHTML = `
                                                Your Answer: <span class="${resultClass}">${item['student_ans']}</span>
                                                <br>
                                                Correct Answer: <span class="correct">${item.ans}</span>`;
                                        }

                                        // --- 5. Assemble the final card ---
                                        let questionCardHTML = `
                                        <div class="question-card">
                                            <div class="question-header">Question ${item['ques_no']}</div>
                                            <div class="question-content">
                                                <p>${item.question}</p>
                                                ${imageTag}
                                                ${codeTextarea}
                                            </div>
                                            <div class="options-container mt-3">
                                                ${optionsHTML}
                                            </div>
                                            <div class="answer-summary">
                                                ${summaryHTML}
                                            </div>
                                        </div>`;

                                        $('#question-details').append(questionCardHTML);
                                    });
                                    // --- 6. Update Summary Cards at the top (this is unchanged) ---
                                    let totalQuestions = data.length;
                                    let percentage = totalQuestions > 0 ? (correct / totalQuestions) * 100 : 0;
                                    $('#result-summary').html(`
                                        <div class="result-summary-card bg-correct m-3"><h6>CORRECT</h6><h1>${correct}</h1></div>
                                        <div class="result-summary-card bg-incorrect m-3"><h6>INCORRECT</h6><h1>${incorrect}</h1></div>
                                        <div class="result-summary-card bg-warning m-3"><h6>NOT-ANSWERED</h6><h1>${unanswered}</h1></div><br>
                                        <div class="result-summary-card bg-score m-3"><h6>SCORE</h6><h1>${correct} / ${totalQuestions}</h1></div>
                                        <div class="result-summary-card bg-percentage m-3"><h6>PERCENTAGE</h6><h1>${percentage.toFixed(1)}%</h1></div>
                                    `);

                                    let status = data[0].status;
                                    
                                    if(status == 1){
                                        $('#result-summary').append(`
                                    <div class="result-summary-card bg-info m-3"><h6>RESULT</h6><h4 class="mt-2">UNDER EVALUATION</h4></div>
                                        `);
                                    } else if(status == 2){
                                        $('#result-summary').append(`
                                    <div class="result-summary-card bg-success m-3"><h6>RESULT</h6><h4 class="mt-2">PASSED</h4></div>
                                        `);
                                    } else {
                                        $('#result-summary').append(`
                                    <div class="result-summary-card bg-danger m-3"><h6>RESULT</h6><h4 class="mt-2">FAILED</h4></div>
                                        `);
                                    }
                            
                                }

                            });
        
                            $(document).ready(function () {
                                const table = $('#resultsTable').DataTable({
                                    layout: {
                                        topStart: {
                                            buttons: [
                                                {
                                                    extend: 'excelHtml5',
                                                    text: '<i class="bi bi-file-earmark-excel-fill me-1"></i> Excel',
                                                    className: 'btn btn-success',
                                                    titleAttr: 'Export to Excel',
                                                    filename: `exam_results_${new Date().toISOString().slice(0, 10)}`,
                                                    exportOptions: { columns: ':visible:not(:first-child):not(:last-child)' }
                                                },
                                                {
                                                    extend: 'csvHtml5',
                                                    text: '<i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> CSV',
                                                    className: 'btn btn-success',
                                                    titleAttr: 'Export to CSV',
                                                    filename: `exam_results_${new Date().toISOString().slice(0, 10)}`,
                                                    exportOptions: { columns: ':visible:not(:first-child):not(:last-child)' }
                                                },
                                                {
                                                    extend: 'pdfHtml5',
                                                    text: '<i class="bi bi-file-earmark-pdf-fill"></i> PDF',
                                                    className: 'btn btn-success',
                                                    title: 'Exam Results - FINAL-2025-G10',
                                                    filename: 'exam_results_' + new Date().toISOString().slice(0, 10),
                                                    exportOptions: {
                                                        columns: ':visible:not(:first-child):not(:last-child)'
                                                    },
                                                    customize: function (doc) {
                                                        // Safe way to add header - check if content exists
                                                        if (doc.content) {
                                                            // Create a new content array with header first
                                                            var newContent = [
                                                                {
                                                                    margin: [0, 0, 0, 0],
                                                                    alignment: 'center',
                                                                    text: 'CODERUSH EXAM RESULTS',
                                                                    fontSize: 16,
                                                                    bold: true
                                                                }
                                                            ];
                                                            
                                                            // Add the original content after header
                                                            newContent = newContent.concat(doc.content);
                                                            doc.content = newContent;
                                                        }

                                                        // Alternative: Add image header safely
                                                        doc['header'] = function(currentPage, pageCount, pageSize) {
                                                            return [
                                                                {
                                                                    image: 'data:image/png;base64,<?= base64_encode(file_get_contents($_SESSION['base_url'].'images/Default_Profile_Image.jpg')); ?>', // Your base64 image
                                                                    width: 100,
                                                                    alignment: 'left',
                                                                    margin: [0, 0, 0, 0]
                                                                }
                                                            ];
                                                        };

                                                        // Safe footer implementation
                                                        doc['footer'] = function(currentPage, pageCount) {
                                                            return {
                                                                text: 'Page ' + currentPage + ' of ' + pageCount,
                                                                alignment: 'center',
                                                                margin: [0, 10, 0, 0]
                                                            };
                                                        };

                                                        // Safe style definitions
                                                        doc.styles = doc.styles || {};
                                                        doc.styles.title = {
                                                            color: '#2c3e50',
                                                            fontSize: 16,
                                                            alignment: 'center',
                                                            margin: [0, 10, 0, 0]
                                                        };
                                                        
                                                        doc.styles.tableHeader = {
                                                            fillColor: '#4a6cf7',
                                                            color: '#ffffff',
                                                            bold: true
                                                        };

                                                        // Safe table width adjustment
                                                        if (doc.content && doc.content[1] && doc.content[1].table) {
                                                            var colCount = doc.content[1].table.body[0].length;
                                                            doc.content[1].table.widths = Array(colCount).fill('*');
                                                        }
                                                    }
                                                }
                                            ]
                                        }
                                    },
                                    columnDefs: [{ orderable: false, targets: [0, 7] }],
                                    pageLength: 10,
                                    lengthMenu: [50, 50, 50, 50],
                                    language: {
                                        search: "_INPUT_",
                                        searchPlaceholder: "Search records..."
                                    }
                                });

                                $('#selectAllCheckbox').on('click', function () {
                                    const isChecked = $(this).prop('checked');
                                    table.rows({ search: 'applied' }).nodes().to$().find('.row-checkbox').prop('checked', isChecked);
                                    updateSelectedCount();
                                });

                                $('#resultsTable tbody').on('change', '.row-checkbox', function () {
                                    updateSelectedCount();
                                    const totalFilteredRows = table.rows({ search: 'applied' }).count();
                                    const checkedFilteredRows = table.rows({ search: 'applied' }).nodes().to$().find('.row-checkbox:checked').length;
                                    $('#selectAllCheckbox').prop('checked', totalFilteredRows > 0 && totalFilteredRows === checkedFilteredRows);
                                });

                                $('#clearSelection').on('click', function () {
                                    $('#selectAllCheckbox').prop('checked', false);
                                    table.rows().nodes().to$().find('.row-checkbox').prop('checked', false);
                                    updateSelectedCount();
                                });

                                $('#resultsTable tbody').on('click', '.view-details', function () {
                                    const rowData = table.row($(this).parents('tr')).data();
                                    alert(`Viewing details for ${rowData[2]} (${rowData[1]})`);
                                });

                                function updateSelectedCount() {
                                    const selectedCount = table.rows({ search: 'applied' }).nodes().to$().find('.row-checkbox:checked').length;
                                    $('#selectedCount').text(selectedCount + ' selected');
                                }
                            });
                            function mapResult(){
                                let form_data = new FormData(document.getElementById("resultMForm"));

                                const res = $('#pfr').val();

                                if(res == null || res == undefined || res == ""){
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
                                    success: function(response){
                                        if(response == 1){
                                            swal("Result Published!", "The result for Exam ID [ <?= $exam_id; ?> ] has been modified.", "success").then(() =>{
                                                window.location.reload();
                                            });
                                        } else {
                                            alert(response);
                                            // swal("Server Busy!", "Your reuest cannot be made at this moment. Please try again later...", "error");

                                            return false;
                                        }
                                    },
                                    error: function(xhr, status, error){
                                        console.log(xhr+" "+status+" "+error);
                                        swal("Server Denied!", "Server didn't responed to your request.", "error");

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

    if(!isset($data['pfr']) || $data['pfr'] == ""){
        echo -1;
        die;
    }

    if($data['pfr'] == 'PS' || $data['pfr'] == 'FS'){
        if(!isset($data['id_er']) || empty($data['id_er'])){
            echo -2;
            die;
        }
    }

    try{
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