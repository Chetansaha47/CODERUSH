<?php
session_start();
include_once "connection.php";
if (!isset($_SESSION['u_type'])) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "student") {
    header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin' && $_SESSION['u_type'] == "teacher") {
    $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
} else {
    $examcode = $_POST['examid'];
    $etype = preg_replace('/\'/', "\'", $_POST['examType']);
    $catid = $_POST['catid'];
    $level = $_POST['dlevel'];
    $_SESSION['subject'] = $category = $catid;

    $_SESSION['examcode'] = $_POST['examid'];
    $_SESSION['category'] = $_POST['examType'];
    $_SESSION['q_level'] = $_POST['dlevel'];

    $checked_arr = [];

    $qry1 = "select * from tab_ques where exam_id='$examcode' and Exam_type='$etype'";
    $rs = $conn->query($qry1)->fetchAll(PDO::FETCH_BOTH);
    if ($rs > 0) {
        foreach ($rs as $row) {
            $checked_arr[] = $row['Q_ID'];
        }
    }

    $sql = "SELECT DISTINCT a.*, x.C_NAME as cname FROM tab_mcq as a INNER JOIN tab_category as x ON a.C_ID = x.C_ID WHERE a.v_lock = 'v' AND x.v_type = 'v'";

    if ($category !== 'All') {
        $sql .= " AND x.C_NAME = '$category'";
    }
    if ($level !== 'A') {
        $sql .= " AND a.D_Level = '$level'";
    }
    ?>

            <!-- Results Table -->

            <!-- DataTables CSS -->
            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

            <!-- DataTables JS -->
            <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

            <style>
                .thumb {
                    width: 60px;
                    height: 60px;
                    object-fit: cover;
                    cursor: pointer;
                    border: 2px solid #ccc;
                    border-radius: 8px;
                    margin: 5px;
                    transition: transform 0.3s, box-shadow 0.3s;
                }

                .thumb:hover {
                    transform: scale(1.1);
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                }

                /* --- Modal Styling --- */
                .modal {
                    display: none;
                    position: fixed;
                    z-index: 1050;
                    padding-top: 100px;
                    left: 0;
                    top: 0;
                    width: 100%;
                    height: 100%;
                    overflow: auto;
                    background-color: rgba(0, 0, 0, 0.9);
                    animation: fadeIn 0.3s;
                }

                .modal-content {
                    margin: auto;
                    display: block;
                    max-width: 80%;
                    max-height: 80vh;
                    border-radius: 10px;
                }

                .close {
                    position: absolute;
                    top: 25px;
                    right: 45px;
                    color: #f1f1f1;
                    font-size: 40px;
                    font-weight: bold;
                    transition: 0.3s;
                    cursor: pointer;
                }

                .close:hover,
                .close:focus {
                    color: #bbb;
                    text-decoration: none;
                }

                @keyframes fadeIn {
                    from {
                        opacity: 0;
                    }

                    to {
                        opacity: 1;
                    }
                }
            </style>

            <div id="results" style="margin-top:20px;">
                <div class="card" style="border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <div class="table-responsive">
                            <form onsubmit="return false;" id="mapQuestionsTestForm" method="post" enctype="multipart/form-data">
                                <table id="tab_record" class="table-info" style="width:100%; border-collapse:collapse;">
                                    <thead style="background:#343a40; color:#fff; text-align:center;">
                                        <tr>
                                            <th scope="col">All<br><input type="checkbox" name="sample" id="select_all"></th>
                                            <th scope="col">Type</th>
                                            <th scope="col">Question</th>
                                            <th scope="col">Code</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Option A</th>
                                            <th scope="col">Option B</th>
                                            <th scope="col">Option C</th>
                                            <th scope="col">Option D</th>
                                            <th scope="col">Answer</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                                    if ($data > 0) {
                                        foreach ($data as $row) {
                                            $checked = in_array($row['Q_ID'], $checked_arr) ? "checked" : "";
                                            ?>
                                                <tr style="text-align:center;">
                                                    <td><input type="checkbox" class="checkbox" name="sample[]"
                                                            value="<?php echo $row['Q_ID']; ?>" <?php echo $checked ?>></td>
                                                    <td><?php echo $row['cname']; ?></td>
                                                    <td style="text-align:left;"><?php echo $row['Question']; ?></td>
                                                    <td><?php echo $row['code']; ?></td>
                                                    <td data-label="Image">
                                                <?php if (!empty($row['img'])) { ?>
                                                            <img src="<?= $_SESSION['base_url'] . htmlspecialchars($row['img']); ?>"
                                                                alt="<?= "Q-" . $row['Q_ID']; ?>" class="thumb">
                                                <?php } ?>
                                                    </td>
                                                    <td><?php echo $row['ANS1']; ?></td>
                                                    <td><?php echo $row['ANS2']; ?></td>
                                                    <td><?php echo $row['ANS3']; ?></td>
                                                    <td><?php echo $row['ANS4']; ?></td>
                                                    <td><?php echo $row['CORRECT']; ?></td>
                                                </tr>
                                        <?php
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                                <br>
                                <input type="submit" class="btn btn-danger" id="save_rec" name="submitrec"
                                    onclick="mapQuestionsTest('mapQuestionsTestForm');" value="Save">
                            </form>
                        </div>
                        <h3 class="page-title" id="msg"></h3>
                    </div>
                </div>
            </div>

            <div id="imgModal" class="modal">
                <span class="close">&times;</span>
                <img class="modal-content" id="modalImg">
            </div>

            <!-- JS for DataTable and Checkbox -->
            <script>
                $(document).ready(function () {
                    new DataTable('#tab_record');

                    // Select All checkbox
                    const selectAll = $('#select_all');
                    const checkboxes = $('.checkbox');

                    selectAll.on('change', function () {
                        checkboxes.prop('checked', this.checked);
                    });

                    checkboxes.on('change', function () {
                        selectAll.prop('checked', checkboxes.length === $('.checkbox:checked').length);
                    });
                });

                function mapQuestionsTest(formid) {
                    let form_data = new FormData(document.getElementById(formid));

                    form_data.append('submitrec', true);

                    $.ajax({
                        url: "<?= $_SESSION['base_url']; ?>admin/mapQuesAddTest.php",
                        type: "POST",
                        data: form_data,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response == 1) {
                                swal('Questions Mapped!', 'Questions are mapped for the Exam ID [ <?= $_SESSION['examcode']; ?> ].', 'success').then(() => {
                                    window.location.reload();
                                })
                            } else {
                                alert(response);
                                // swal('Warning!', 'Something went wrong! Try again!', 'warning');
                                return false;
                            }
                        },
                        error: function (xhr, status, error) {
                            console.log(xhr + " " + status + " " + error);
                            alert("Server cannot be reached at this moment!");
                        }
                    });
                }

                // --- Modern Image Modal Logic ---
                const modal = document.getElementById("imgModal");
                const modalImg = document.getElementById("modalImg");
                const closeModal = document.querySelector("#imgModal .close");
                const tableBody = document.querySelector("#tab_record tbody");

                // Event delegation for opening the modal
                if (tableBody) {
                    tableBody.addEventListener('click', function (e) {
                        if (e.target && e.target.classList.contains('thumb')) {
                            modal.style.display = "block";
                            modalImg.src = e.target.src;
                        }
                    });
                }

                // Close the modal
                const closeTheModal = () => {
                    modal.style.display = "none";
                }

                closeModal.onclick = closeTheModal;

                // Close modal when clicking outside the image
                window.onclick = function (event) {
                    if (event.target == modal) {
                        closeTheModal();
                    }
                }
            </script>

            <style>
                #tab_record th,
                #tab_record td {
                    padding: 10px;
                    border: 1px solid #dee2e6;
                    font-size: 14px;
                }

                #tab_record tr:nth-child(even) {
                    background-color: #f9f9f9;
                }

                #tab_record tr:hover {
                    background-color: #f1f1f1;
                }

                .btn-danger {
                    padding: 8px 20px;
                    border-radius: 5px;
                    background-color: #dc3545;
                    color: #fff;
                    border: none;
                    cursor: pointer;
                    font-size: 14px;
                    transition: all 0.3s;
                }

                .btn-danger:hover {
                    background-color: #c82333;
                }
            </style>

<?php } ?>