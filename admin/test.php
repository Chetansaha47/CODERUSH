<?php session_start();
if ((isset($_SESSION['u_type']) && $_SESSION['u_type'] != 'admin') || !isset($_SESSION['u_type'])) {
  header("location:../student/index.php");
} else { ?><script>
    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl,
        <?php echo json_encode($merged_results); ?>
      );
      calendar.render();
    });
  </script>
  <div class="container">
    <div id='calendar'></div>
  </div>

<?php } ?>