<?php
$session = session_id();
if (empty($session)) {
    session_start();
    //echo 'session..';
}
// print_r($_SESSION); die;
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 1) {

    // session_start();

    // $inactivity_timeout = 1800;

    // include "logging.php";

    // if (isset($res_log['log_time']) && !empty($res_log['log_time']) && (time() - $res_log['log_time'] > $inactivity_timeout)) {
    //     header("location:". $_SESSION['base_url'] ."logout.php");
    // }

    // $sql = "UPDATE `login_details` SET `log_time`='" . time() . "' WHERE `user_id`='" . $_SESSION['user_id'] . "' ORDER BY `login_details_id` DESC LIMIT 1";
    // $res = mysqli_query($conn, $sql);

    include "dashboard.php";
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'teacher' && $_SESSION['view_f'] == 0) {
    header("location:" . $_SESSION['base_url'] . "editprofile.php");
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

?>

<title>
    Activity | <?= $_SESSION['client'] ?? $_SESSION['name'] ?>
</title>

<style>
    .activity-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .chart-container {
        margin-top: 30px;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
    }

    .table-responsive {
        margin-top: 20px;
    }

    .page-title-heading {
        color: #1a73e8;
        font-weight: 600;
        text-align: center;
        margin-bottom: 25px;
    }
</style>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="activity-container">
            <h2 class="page-title-heading">Teacher Activity & Analytics</h2>

            <div class="chart-container">
                <h4 class="text-center">Time Spent on Platform (Last 7 Days)</h4>
                <div id="timeSpentChart" style="height: 400px;"></div>
            </div>

            <div class="table-responsive">
                <h4 class="text-center mt-5">Recent Activity History</h4>
                <table id="activityTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Activity</th>
                            <th>Details</th>
                            <th>Time Spent (mins)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2025-09-15</td>
                            <td>Created Test</td>
                            <td>Data Structures Quiz</td>
                            <td>45</td>
                        </tr>
                        <tr>
                            <td>2025-09-14</td>
                            <td>Updated Profile</td>
                            <td>Changed profile picture</td>
                            <td>5</td>
                        </tr>
                        <tr>
                            <td>2025-09-13</td>
                            <td>Graded Test</td>
                            <td>Java Fundamentals Exam</td>
                            <td>60</td>
                        </tr>
                        <tr>
                            <td>2025-09-12</td>
                            <td>Logged In</td>
                            <td>Daily check-in</td>
                            <td>10</td>
                        </tr>
                        <tr>
                            <td>2025-09-11</td>
                            <td>Created Test</td>
                            <td>C++ Programming Test</td>
                            <td>50</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    google.charts.load('current', {
        'packages': ['corechart', 'bar']
    });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        // Static data for demonstration
        var chartData = [
            ['Date', 'Time Spent (minutes)'],
            ['Mon, Sep 12', 45],
            ['Tue, Sep 13', 60],
            ['Wed, Sep 14', 10],
            ['Thu, Sep 15', 25],
            ['Fri, Sep 16', 75],
            ['Sat, Sep 17', 5],
            ['Sun, Sep 18', 20]
        ];

        var data = google.visualization.arrayToDataTable(chartData);

        var options = {
            title: 'Time Spent on Platform (Minutes)',
            chartArea: {
                width: '80%'
            },
            hAxis: {
                title: 'Minutes',
                minValue: 0
            },
            vAxis: {
                title: 'Date'
            },
            legend: {
                position: 'none'
            },
            colors: ['#1a73e8']
        };

        var chart = new google.visualization.BarChart(document.getElementById('timeSpentChart'));
        chart.draw(data, options);
    }

    $(document).ready(function () {
        $('#activityTable').DataTable({
            "order": [
                [0, "desc"]
            ]
        });
    });

    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        // Page loaded from bfcache, force a server-side check
        window.location.reload();
      }
    });
</script>

</div>
</div>

<?php

include "footer.php";