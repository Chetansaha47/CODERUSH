<?php


if (isset($_SESSION["examid"]) && !empty($_SESSION["examid"]) && isset($_SESSION['user_type']) && $_SESSION['user_type'] == "student") {
    header("location: question_each.php?Qno=" . base64_encode(0));
}

session_start();
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'student') {
    include "dashboard.php";
    include "calTime.php";
    include_once "connection.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {
    header("location:" . $_SESSION['base_url'] . "teacher/container.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
    header("location:" . $_SESSION['base_url'] . "teacher/editprofile.php");
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
    header("location:" . $_SESSION['base_url'] . "admin/container.php");
    exit();
} else {
    header('location:index.php');
    exit;
}


date_default_timezone_set('Asia/Kolkata'); // server timezone
$current_date = date('Y-m-d H:i:s');
$date = date('Y-m-d');
$time = date('H:i:s');

// --- PHP LOGIC FOR TAB LOCKING ---
// In a real application, you would fetch the student's current active round from the database.
// For this example, we'll hardcode it to 1. Change this value to 2 or 3 to see the other tabs become active.
$active_round = 1;

?>
<script language="javascript" src="serverDate.js"></script>

<title>Test View</title>
<style>
    /* Optional: Style for the locked tab content */
    .locked-content {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 300px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-top: none;
        border-radius: 0 0 .25rem .25rem;
    }

    .locked-content i {
        font-size: 2rem;
        margin-right: 15px;
    }
</style>

<div class="main-panel" id="main-desktop-content">
    <div class="content-wrapper">
        <div class="row page-title-header">
            <div class="col-12">
                <div class="page-header">
                    <h4 class="page-title">Student Dashboard</h4>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    <ul class="nav nav-tabs" id="examRoundsTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link <?php if ($active_round == 1)
                                echo 'active';
                            else
                                echo 'disabled'; ?>" id="round1-tab" data-toggle="tab" href="#round1" role="tab"
                                aria-controls="round1"
                                aria-selected="<?php echo $active_round == 1 ? 'true' : 'false'; ?>">Round 1</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if ($active_round == 2)
                                echo 'active';
                            else
                                echo 'disabled'; ?>" id="round2-tab" data-toggle="tab" href="#round2" role="tab"
                                aria-controls="round2"
                                aria-selected="<?php echo $active_round == 2 ? 'true' : 'false'; ?>">Round 2</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if ($active_round == 3)
                                echo 'active';
                            else
                                echo 'disabled'; ?>" id="round3-tab" data-toggle="tab" href="#round3" role="tab"
                                aria-controls="round3"
                                aria-selected="<?php echo $active_round == 3 ? 'true' : 'false'; ?>">Round 3</a>
                        </li>
                    </ul>

                    <div class="tab-content" id="examRoundsTabContent">

                        <div class="tab-pane fade <?php if ($active_round == 1)
                            echo 'show active'; ?>" id="round1" role="tabpanel" aria-labelledby="round1-tab">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title text-center">EXAM SCHEDULE</h4>
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <div class="table-responsive">
                                                <table id="exam1" class="table table-striped table-hover">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th scope="col">Exam Code</th>
                                                            <th scope="col">Test Code</th>
                                                            <th scope="col">Description</th>
                                                            <th scope="col">Total Questions</th>
                                                            <th scope="col">Exam Date</th>
                                                            <th scope="col">Start Time</th>
                                                            <th scope="col">Duration (Minutes)</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $student_id = $_SESSION['email'] ?? '';
                                                        // prepare current timestamps to compare reliably
                                                        $nowTimestamp = strtotime("$date $time");

                                                        $sel = "SELECT test_link.examid,test_link.testcode,test_link.completed,test_link.login_status,test_link.lock_status,exam_link.description,exam_link.noquestions,exam_link.examdate,exam_link.starttime,exam_link.buffertime,exam_link.endtime,exam_link.duration,exam_link.v_lock FROM exam_link INNER JOIN test_link ON test_link.examid=exam_link.examid WHERE test_link.studentid=:studentid and exam_link.v_lock='v' ORDER BY exam_link.examdate DESC, exam_link.starttime DESC;";
                                                        try {
                                                            $stmt = $conn->prepare($sel);
                                                            $stmt->execute([':studentid' => $student_id]);
                                                            $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                                        } catch (PDOException $e) {
                                                            echo "<tr><td colspan='8'>ERROR _ 101A -> " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                                                            $res = [];
                                                        }

                                                        foreach ($res as $row) {
                                                            // sanitize outputs
                                                            $examid = htmlspecialchars($row['examid']);
                                                            $testcode = htmlspecialchars($row['testcode']);
                                                            $description = htmlspecialchars($row['description']);
                                                            $noquestions = htmlspecialchars($row['noquestions']);
                                                            $examdate = htmlspecialchars($row['examdate']);
                                                            $starttime = htmlspecialchars($row['starttime']);
                                                            $duration = htmlspecialchars($row['duration']);
                                                            $buffertime = intval($row['buffertime']);
                                                            $completed = intval($row['completed']);
                                                            $login_status = intval($row['login_status']);
                                                            $lock_status = intval($row['lock_status']);

                                                            // compute reliable timestamps
                                                            $examStartTs = strtotime($row['examdate'] . ' ' . $row['starttime']);
                                                            $examEndTs = strtotime($row['examdate'] . ' ' . $row['endtime']);
                                                            $bufferEndTs = $examStartTs + ($buffertime * 60);

                                                            ?>
                                                            <tr>
                                                                <td><?php echo $examid; ?></td>
                                                                <td><?php echo $testcode; ?></td>
                                                                <td><?php echo $description; ?></td>
                                                                <td><?php echo $noquestions; ?></td>
                                                                <td><?php echo $examdate; ?></td>
                                                                <td><?php echo $starttime; ?></td>
                                                                <td><?php echo $duration; ?></td>
                                                                <?php
                                                                // Determine which button to show (ordered from most final -> earliest)
                                                                if ($nowTimestamp > $examEndTs || $completed == 1) {
                                                                    // Exam expired
                                                                    ?>
                                                                    <td>
                                                                        <a href="<?= $_SESSION['base_url']; ?>student/res.php"><button type="button" class="btn btn-success" id="start_test">View Result</button></a>
                                                                    </td>
                                                                    <?php
                                                                } elseif ($nowTimestamp >= $examStartTs && $nowTimestamp <= $examEndTs && $lock_status == 2) {
                                                                    // Locked during exam window
                                                                    ?>
                                                                    <td>
                                                                        <button type="button" class="btn btn-warning"
                                                                            id="start_test"
                                                                            onclick="StartTest('<?php echo $examid; ?>','<?php echo $testcode; ?>','<?php echo $noquestions; ?>','<?php echo $examdate; ?>','<?php echo $starttime; ?>','<?php echo $buffertime; ?>','<?php echo $duration; ?>','<?php echo $login_status; ?>','<?php echo $completed; ?>','<?php echo $lock_status; ?>','<?= htmlspecialchars($row['endtime']) ?>')">Test
                                                                            Locked</button>
                                                                    </td>
                                                                    <?php
                                                                } elseif ($nowTimestamp >= $examStartTs && $nowTimestamp <= $examEndTs && $completed == 0 && $lock_status < 2) {
                                                                    // Within exam window and allowed (not completed, not locked)
                                                                    ?>
                                                                    <td>
                                                                        <button type="button" class="btn btn-success"
                                                                            id="start_test"
                                                                            onclick="StartTest('<?php echo $examid; ?>','<?php echo $testcode; ?>','<?php echo $noquestions; ?>','<?php echo $examdate; ?>','<?php echo $starttime; ?>','<?php echo $buffertime; ?>','<?php echo $duration; ?>','<?php echo $login_status; ?>','<?php echo $completed; ?>','<?php echo $lock_status; ?>','<?= htmlspecialchars($row['endtime']) ?>')"
                                                                            data-toggle="modal" data-target="#myModal">Test
                                                                            Progress</button>
                                                                    </td>
                                                                    <?php
                                                                } elseif ($nowTimestamp < $examStartTs) {
                                                                    // Exam in future
                                                                    ?>
                                                                    <td>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="start_test"
                                                                            onclick="StartTest('<?php echo $examid; ?>','<?php echo $testcode; ?>','<?php echo $noquestions; ?>','<?php echo $examdate; ?>','<?php echo $starttime; ?>','<?php echo $buffertime; ?>','<?php echo $duration; ?>','<?php echo $login_status; ?>','<?php echo $completed; ?>','<?php echo $lock_status; ?>','<?= htmlspecialchars($row['endtime']) ?>')"
                                                                            data-toggle="modal" data-target="#myModal">Test Will
                                                                            Start</button>
                                                                    </td>
                                                                    <?php
                                                                } else {
                                                                    // Fallback
                                                                    ?>
                                                                    <td>
                                                                        <button type="button" class="btn btn-secondary"
                                                                            disabled>Unavailable</button>
                                                                    </td>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </tr>
                                                        <?php } // foreach ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade <?php if ($active_round == 2)
                            echo 'show active'; ?>" id="round2" role="tabpanel" aria-labelledby="round2-tab">
                            <?php if ($active_round == 2): ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title text-center">ROUND 2 CONTENT</h4>
                                        <p>Your tests and schedule for Round 2 will appear here.</p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="locked-content">
                                    <i class="mdi mdi-lock-outline"></i>
                                    <h4>Round 2 is currently locked.</h4>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="tab-pane fade <?php if ($active_round == 3)
                            echo 'show active'; ?>" id="round3" role="tabpanel" aria-labelledby="round3-tab">
                            <?php if ($active_round == 3): ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title text-center">ROUND 3 CONTENT</h4>
                                        <p>Your tests and schedule for Round 3 will appear here.</p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="locked-content">
                                    <i class="mdi mdi-lock-outline"></i>
                                    <h4>Round 3 is currently locked.</h4>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade" id="myModal" data-backdrop="static" tabindex="-1" role="dialog"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Start Test Status</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="popup-box" id="hid" style="display: block; visibility: hidden">
                        <div class="transparent-layer"></div>
                        <div class="modal-body">
                            <div class="popup-inner" style="">
                                <div class="popup-msg text-center" id="msg"><br></div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary"
                                        data-dismiss="modal">Understood</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <?php include "footer.php" ?>
</div>
<div id="mobile-tablet-warning" class="bg-light text-center" style="display: none;">
    <div class="container p-4">
        <i class="bi bi-laptop-fill text-danger" style="font-size: 4rem;"></i>
        <h1 class="display-5 mt-3 mb-3 text-danger fw-bold">Device Not Supported</h1>
        <p class="lead">
            This application requires a Desktop/Monitor.
        </p>
        <p class="fs-6 text-muted">
            Please access on a desktop computer.
        </p>
        <div class="mt-4">
            <i class="bi bi-phone-fill me-2 text-secondary"></i>
            <i class="bi bi-tablet-landscape-fill me-2 text-secondary"></i>
            <span class="text-muted">Not Allowed</span>
            <i class="bi bi-pc-display-horizontal ms-3 text-success"></i>
            <span class="text-muted">Required</span>
        </div>
    </div>
</div>
<script>
    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        // Page loaded from bfcache, force a server-side check
        window.location.reload();
      }
    });
    // Robust parser for time strings like "14:00", "2:30 PM", "02:30:00", etc.
    function parseTimeString(timeStr) {
        // Trim
        timeStr = (timeStr || '').trim();
        // Try to match HH:MM(:SS)?( AM|PM)?
        const m = timeStr.match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?\s*(AM|PM|am|pm)?$/);
        if (!m) return null;
        let hh = parseInt(m[1], 10);
        const mm = parseInt(m[2], 10);
        const ss = m[3] ? parseInt(m[3], 10) : 0;
        const ampm = m[4];
        if (ampm) {
            const ap = ampm.toLowerCase();
            if (ap === 'pm' && hh < 12) hh += 12;
            if (ap === 'am' && hh === 12) hh = 0;
        }
        return { h: hh, m: mm, s: ss };
    }

    function StartTest(examid, testcode, noquestions, examdate, starttime, buffertime, duration, login_status, state, lock_status, endtime) {
        // server time from srvTime() provided by serverDate.js
        const st = srvTime();
        const serverNow = new Date(st);

        // build current date string (YYYY-MM-DD)
        const y = serverNow.getFullYear();
        const mm = serverNow.getMonth() + 1;
        const dd = serverNow.getDate();
        const curDateStr = y + "-" + (mm < 10 ? "0" + mm : mm) + "-" + (dd < 10 ? "0" + dd : dd);

        // if exam date is not the same day
        if (curDateStr !== examdate) {
            // If exam date in future
            const examDateObj = new Date(examdate);
            const curDateObj = new Date(curDateStr);
            if (curDateObj < examDateObj) {
                document.getElementById("hid").style.visibility = "visible";
                document.getElementById("msg").innerHTML = "Exam Date On<br><br> " + examdate;
            } else {
                document.getElementById("hid").style.visibility = "visible";
                document.getElementById("msg").innerHTML = "Exam Completed On<br><br> " + examdate;
            }
            return;
        }

        // parse starttime and build Date objects for today
        const parsed = parseTimeString(starttime);
        if (!parsed) {
            document.getElementById("hid").style.visibility = "visible";
            document.getElementById("msg").innerHTML = "Invalid start time format: " + starttime;
            return;
        }
        const startDate = new Date(y, serverNow.getMonth(), serverNow.getDate(), parsed.h, parsed.m, parsed.s);
        const bufferEndDate = new Date(startDate.getTime() + (parseInt(buffertime, 10) || 0) * 60 * 1000);
        // parse endtime (if provided) to build exam end date
        let endDate = null;
        const parsedEnd = parseTimeString(endtime);
        if (parsedEnd) {
            endDate = new Date(y, serverNow.getMonth(), serverNow.getDate(), parsedEnd.h, parsedEnd.m, parsedEnd.s);
        }

        const nowTs = serverNow.getTime();
        const startTs = startDate.getTime();
        const bufferEndTs = bufferEndDate.getTime();
        const endTs = endDate ? endDate.getTime() : (startTs + (parseInt(duration, 10) || 0) * 60 * 1000);

        // State / lock checks first
        if (parseInt(state, 10) === 1) {
            document.getElementById("hid").style.visibility = "visible";
            document.getElementById("msg").innerHTML = "<br>Test Completed Successfully..<br> ";
            return;
        }
        if (parseInt(lock_status, 10) === 2) {
            document.getElementById("hid").style.visibility = "visible";
            document.getElementById("msg").innerHTML = "<br><br>Your Examid Has Been Locked<br> ";
            return;
        }

        // Not started yet
        if (nowTs < startTs) {
            document.getElementById("hid").style.visibility = "visible";
            // Start countdown to startDate
            let countdownInterval = null;
            function displayCountDown() {
                const st = srvTime();
                const now = new Date(st).getTime();
                let distance = startTs - now;
                if (distance <= 0) {
                    clearInterval(countdownInterval);
                    // redirect to generatequestions when countdown reaches zero
                    window.location = 'generatequestions.php?examid=' + encodeURIComponent(examid) + '&testcode=' + encodeURIComponent(testcode) + '&noquestions=' + encodeURIComponent(noquestions) + '&examdate=' + encodeURIComponent(examdate) + '&starttime=' + encodeURIComponent(starttime) + '&buffertime=' + encodeURIComponent(buffertime) + '&duration=' + encodeURIComponent(duration) + '&lock_status=' + encodeURIComponent(lock_status) + '&endtime=' + encodeURIComponent(endtime);
                    return;
                }
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                const hh = hours < 10 ? "0" + hours : hours;
                const mm = minutes < 10 ? "0" + minutes : minutes;
                const ss = seconds < 10 ? "0" + seconds : seconds;
                document.getElementById("msg").innerHTML = "Exam Will Start After<br>H : M : S<br>" + hh + " : " + mm + " : " + ss;
            }
            displayCountDown();
            countdownInterval = setInterval(displayCountDown, 1000);
            return;
        }

        // During allowed window (from start to buffer end or to endtime depending on login_status rules)
        // original logic allowed when time between start and bufferEnd (or start and end depending on login_status) and login_status value permitted
        if (nowTs >= startTs && nowTs <= endTs) {
            // If reporting time has passed (beyond buffer) and login_status prevents late login, show message
            if (nowTs > bufferEndTs && parseInt(login_status, 10) === 0) {
                document.getElementById("hid").style.visibility = "visible";
                document.getElementById("msg").innerHTML = "<br>Reporting Time Over<br>Not Allowed in the Exam<br>";
                return;
            }
            // allow to exam
            window.location = 'generatequestions.php?examid=' + encodeURIComponent(examid) + '&testcode=' + encodeURIComponent(testcode) + '&noquestions=' + encodeURIComponent(noquestions) + '&examdate=' + encodeURIComponent(examdate) + '&starttime=' + encodeURIComponent(starttime) + '&buffertime=' + encodeURIComponent(buffertime) + '&duration=' + encodeURIComponent(duration) + '&lock_status=' + encodeURIComponent(lock_status) + '&endtime=' + encodeURIComponent(endtime);
            return;
        }

        // After end (but not caught earlier)
        if (nowTs > endTs) {
            document.getElementById("hid").style.visibility = "visible";
            document.getElementById("msg").innerHTML = "<br>Reporting Time Over<br>Not Allowed in the Exam<br>";
            return;
        }

        // fallback
        document.getElementById("hid").style.visibility = "visible";
        document.getElementById("msg").innerHTML = "<br>Not allowed to start the exam at this time.<br>";
    }

    function removeColon(s) {
        return parseInt((s || '').replace(/:/g, ''), 10);
    }

    // DataTable init (ensure DataTable library loaded)
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            $('#tab_record').DataTable({
                "order": []
            });
        }
    });

    window.history.forward();
    function noBack() {
        window.history.forward();
    }

    new DataTable('#exam1', {
        'order': []
    });

    // --- Configuration ---
    // The maximum width for which the restriction should be active.
    // 992px is the Bootstrap 'lg' breakpoint, covering most tablets in landscape.
    // Using 1200px (Bootstrap 'xl') restricts even large tablets.
    const RESTRICT_MAX_WIDTH = 1200; // Pixels (Restricts Mobile/Small Tablet/Large Tablet)

    // ID of the main content wrapper (the part to hide)
    const CONTENT_ID = 'main-desktop-content';

    // ID of the warning message wrapper (the part to show)
    const WARNING_ID = 'mobile-tablet-warning';

    // -------------------------------------------------------------

    /**
     * Checks the viewport width and toggles the visibility of the content 
     * and the warning message accordingly.
     */
    function enforceRestriction() {
        const mainContent = document.getElementById(CONTENT_ID);
        const warningMessage = document.getElementById(WARNING_ID);

        // Safety check: ensure both elements exist
        if (!mainContent || !warningMessage) {
            console.error("Missing required DOM elements (main-desktop-content or mobile-tablet-warning).");
            return;
        }

        // Use window.matchMedia for reliable, dynamic media query checking
        const mediaQuery = window.matchMedia(`(max-width: ${RESTRICT_MAX_WIDTH - 1}px)`);

        if (mediaQuery.matches) {
            // Condition: Screen is too small (Mobile or Tablet)
            mainContent.style.display = 'none';
            warningMessage.style.display = 'flex'; // Use flex to center content
        } else {
            // Condition: Screen is large enough (Desktop/XL)
            mainContent.style.display = 'flex'; // or 'grid', 'flex', etc. based on your layout
            warningMessage.style.display = 'none';
        }
    }

    // 1. Run the check when the page loads
    window.onload = enforceRestriction;

    // 2. Run the check whenever the browser window is resized (e.g., orientation change on mobile)
    window.addEventListener('resize', enforceRestriction);

    // 3. (Optional but recommended) Run on DOMContentLoaded for faster initial check
    document.addEventListener('DOMContentLoaded', enforceRestriction);
</script>