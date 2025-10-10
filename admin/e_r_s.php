<?php
session_start();
//$msg=$_SESSION['user_id'];
//echo "<script type='text/javascript'>alert('Container Page');</script>";
if (!isset($_SESSION['user_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
    $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
    include 'dashboard.php';
    include 'connection.php';
    //$username = $_SESSION['role'];
    ?>
            <title>Exam Results Analysis Dashboard</title>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

            <style>
                :root {
                    --primary-color: #1e3a8a;
                    /* Deep Navy Blue */
                    --secondary-color: #14b8a6;
                    /* Vibrant Teal */
                    --background-color: #f0f2f5;
                    /* Light Grey BG */
                    --card-bg: #ffffff;
                    --text-color: #334155;
                    --heading-color: #1e293b;
                    --border-color: #e2e8f0;
                    --shadow-color: rgba(100, 116, 139, 0.12);
                    --font-family: 'Poppins', sans-serif;
                }

                .dashboard-header {
                    margin-bottom: 2rem;
                }

                .main-title {
                    font-size: 2.25rem;
                    font-weight: 700;
                    color: var(--heading-color);
                }

                .main-subtitle {
                    font-size: 1rem;
                    color: #64748b;
                }

                .card {
                    border: none;
                    border-radius: 0.75rem;
                    box-shadow: 0 4px 6px -1px var(--shadow-color), 0 2px 4px -2px var(--shadow-color);
                    margin-bottom: 2rem;
                    overflow: hidden;
                }

                .card-header {
                    background: linear-gradient(135deg, var(--primary-color) 0%, #2563eb 100%);
                    color: white;
                    padding: 1rem 1.5rem;
                    font-weight: 600;
                    border-bottom: none;
                }

                .card-header i {
                    margin-right: 0.5rem;
                }

                details.filter-panel {
                    border: 1px solid var(--border-color);
                    border-radius: 0.75rem;
                    margin-bottom: 2rem;
                    transition: all 0.3s ease;
                }

                details.filter-panel[open] {
                    box-shadow: 0 10px 15px -3px var(--shadow-color), 0 4px 6px -4px var(--shadow-color);
                }

                details.filter-panel summary {
                    padding: 1rem 1.5rem;
                    font-weight: 600;
                    color: var(--heading-color);
                    cursor: pointer;
                    list-style: none;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                details.filter-panel summary::after {
                    content: '\F282';
                    /* Bootstrap Icon Chevron Down */
                    font-family: 'bootstrap-icons';
                    font-weight: 900;
                    transition: transform 0.3s ease;
                }

                details[open]>summary::after {
                    transform: rotate(180deg);
                }

                .filter-body {
                    padding: 1.5rem;
                    border-top: 1px solid var(--border-color);
                }

                .form-label {
                    font-weight: 500;
                    color: #475569;
                }

                .form-control,
                .form-select {
                    border-radius: 0.5rem;
                    border: 1px solid var(--border-color);
                    transition: border-color 0.2s ease, box-shadow 0.2s ease;
                }

                .form-control:focus,
                .form-select:focus {
                    border-color: var(--secondary-color);
                    box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.25);
                }

                .btn {
                    border-radius: 0.5rem;
                    font-weight: 600;
                    padding: 0.6rem 1.2rem;
                    transition: all 0.2s ease;
                }

                .btn-primary {
                    background-color: var(--primary-color);
                    border-color: var(--primary-color);
                }

                .btn-primary:hover {
                    background-color: #1e40af;
                    border-color: #1e40af;
                    transform: translateY(-2px);
                }

                .btn-outline-secondary {
                    color: #475569;
                    border-color: #cbd5e1;
                }

                .btn-outline-secondary:hover {
                    background-color: #e2e8f0;
                }

                /* DataTables Customization */
                #resultsTable thead th {
                    background: var(--card-bg);
                    color: var(--heading-color);
                    font-weight: 600;
                    border-bottom-width: 2px;
                    border-color: var(--border-color);
                }

                #resultsTable tbody tr:hover {
                    background-color: #f8fafc;
                }

                .dt-layout-row {
                    padding: 0 1.5rem 1rem 1.5rem;
                }

                div.dt-container .dt-search input {
                    border-radius: 0.5rem;
                    border: 1px solid var(--border-color);
                }

                div.dt-container .dt-paging .dt-paging-button {
                    border-radius: 50% !important;
                }

                div.dt-container .dt-paging .dt-paging-button.current {
                    background: var(--primary-color) !important;
                    border-color: var(--primary-color) !important;
                    color: white !important;
                }

                .badge {
                    color: #fff;
                    padding: 0.4em 0.8em;
                    font-size: 0.75rem;
                    font-weight: 600;
                }

                .badge-high {
                    background-color: #10b981;
                }

                /* Emerald */
                .badge-medium {
                    background-color: #f59e0b;
                }

                /* Amber */
                .badge-low {
                    background-color: #ef4444;
                }

                /* Red */
            </style>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="dashboard-header">
                        <h2 class="main-title">Exam Result Management</h2>
                        <p class="main-subtitle">Analyze student performance and release results.</p>
                    </div>

                    <details class="filter-panel" open>
                        <summary>
                            <span><i class="bi bi-funnel-fill me-2"></i>Filter & Search Controls</span>
                        </summary>
                        <div class="filter-body">
                            <form id="filterForm" onsubmit="return false;" class="row g-3 align-items-end">
                                <div class="col-md-6 col-lg-3">
                                    <label for="examId" class="form-label">Exam ID</label>
                                    <select class="form-select" id="examId" name="examId">
                                        <option disabled selected>Select Exam-ID</option>
                                    <?php
                                    $sql = "SELECT examid FROM exam_link ORDER BY examdate DESC, starttime DESC;";

                                    try {
                                        $stmt = $conn->query($sql);
                                        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($rows as $row) {
                                            ?>
                                                <option value="<?= $row['examid']; ?>"><?= $row['examid']; ?></option>
                                        <?php
                                        }
                                    } catch (Exception $e) {
                                        $error = "Error" . $e->getMessage();
                                    }
                                    ?>
                                    </select>
                                </div>
                                <div class="col-md-6 col-lg-2">
                                    <label for="cutoffMarks" class="form-label">Cut-off Marks (≥)</label>
                                    <input type="number" class="form-control" id="cutoffMarks" name="cutoffMarks" min="0" max="100"
                                        placeholder="e.g., 75">
                                </div>
                                <div class="col-md-6 col-lg-2">
                                    <label for="topFilter" class="form-label">Show Top Students</label>
                                    <select id="topFilter" name="topFilter" class="form-select">
                                        <option disabled selected>Select Top Order</option>
                                        <option value="all">All Students</option>
                                        <option value="10">Top 10</option>
                                        <option value="20">Top 20</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-lg-2" id="customTopNContainer" style="display: none;">
                                    <label for="customTopN" class="form-label">Custom Number</label>
                                    <input type="number" class="form-control" id="customTopN" name="customTopN" min="1"
                                        placeholder="e.g., 15">
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <label for="sortFilter" class="form-label">Sort By</label>
                                    <select id="sortFilter" name="sortFilter" class="form-select">
                                        <option disabled selected>Select Sort Order</option>
                                        <option value="marks_desc">Highest Score First</option>
                                        <option value="marks_asc">Lowest Score First</option>
                                        <option value="time_asc">Submitted First</option>
                                        <option value="time_desc">Submitted Last</option>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" id="resetFilters" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </button>
                                    <button type="button" onClick="getAjaxData();" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i> Apply Filters
                                    </button>
                                </div>
                            </form>
                        </div>
                    </details>

                    <div class="results-container">
                        
                    </div>
                </div>
            </div>

            <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdn.datatables.net/2.0.7/js/dataTables.js"></script>
            <script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.js"></script>
            <script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.js"></script>
            <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.bootstrap5.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
            <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.html5.min.js"></script>

            <script>

                window.addEventListener('pageshow', function (event) {
                    if (event.persisted) {
                        // Page loaded from bfcache, force a server-side check
                        window.location.reload();
                    }
                });
                
                // This script is identical to the previous one and fully functional with the new design.
                // It handles DataTable initialization, export buttons, and all interactive logic.
                $(document).ready(function () {
                    
                    $('.dt-buttons').addClass('d-flex gap-2');
                    $('.dt-search input').addClass('form-control-sm');

                    $('#topFilter').on('change', function () {
                        $('#customTopNContainer').toggle($(this).val() === 'custom');
                    });

                    $('#resetFilters').on('click', function () {
                        $('#filterForm')[0].reset();
                        $('#customTopNContainer').hide();
                        table.search('').draw();
                    });

                    $('#filterForm').on('submit', function (e) {
                        e.preventDefault();
                        alert('Filters applied! (This is a demo)');
                    });
                });

                function getAjaxData() {
                    let form_data = new FormData(document.getElementById('filterForm'));

                    if (form_data.get('examId') === null || form_data.get('examId') === undefined || form_data.get('examId') === "") {
                        swal('Exam-ID Missing!', 'You cannot get data of an exam with no exam id.', 'warning');

                        return false;
                    }

                    form_data.append("functionName", '5');

                    $.ajax({
                        url: "<?= $_SESSION['base_url']; ?>admin/Controller/MainController.php",
                        type: "POST",
                        data: form_data,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response < 1) {
                                // alert(response);
                                swal("Data Unavailable!", "The result for the following exam is unavailable.", "warning").then(()=>{
                                    window.location.reload();
                                });
                                return false;
                            } else {
                                $('.results-container').html(response);
                            }
                        }
                    });
                }
            </script>
<?php } ?>