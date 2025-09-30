<script>
    localStorage.clear();
</script>


// const startingMinutes = "<?php echo $duration ?>";
// const countdoenEl = document.getElementById('countdown');

// var lock_status = 0
// if (localStorage.getItem("lock_status")) {
// //lock_status = parseInt(localStorage.getItem('lock_status'))+1;
// lock_status = localStorage.getItem('lock_status');
// lock_status++;
// localStorage.setItem('lock_status', lock_status);
// //alert("Increment "+lock_status);
// }
// else {
// localStorage.setItem('lock_status', 0);
// }

// if (localStorage.getItem("time")) {
// var time = localStorage.getItem('time');
// }
// else {
// var time = parseInt(startingMinutes) * 60;
// }
// updateCountdown();
// var x = setInterval(updateCountdown, 1000);

// function updateCountdown() {
// alert(time);
// const minutes = Math.floor((time) / 60);
// let seconds = time % 60;
// if (seconds < 0) { // clearInterval(x); // //localStorage.clear(); // var
    qno=document.getElementById("questionno").value; // var ans=$("input[type='radio' ][name='answer' ]:checked").val();
    // window.location='submitanswer.php?qno=' + qno + '&ans=' + ans; // } // else if (seconds < 10) { //
    countdoenEl.innerHTML=`${minutes} : 0${seconds}`; // time--; // localStorage.setItem('time', time); // } // else {
    // countdoenEl.innerHTML=`${minutes} : ${seconds}`; // time--; // localStorage.setItem('time', time); // } // }