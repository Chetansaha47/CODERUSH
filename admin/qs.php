<?php session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else { ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>

    <body>
        <center>
            <div>
                <a href="#">Home</a>
                <a href="#">Logout</a>
            </div>
            <h1 style="color:darkblue;font-size:50px;">Add Question</h1>
            <form action="" method="post">
                <p><label class="text-decoration">Select Question Category: </label></p>
                <p> <select name="question" class="box">
                        <option>---Select Here---</option>
                        <option value="Python">Python</option>
                        <option value="C">C</option>
                        <option value="C++">C++</option>
                        <option value="Linux">Linux</option>
                    </select></p>
                <p><label class="text-decoration">Enter The Question:</label></p>
                <p><input type="text" name="aques" placeholder="Enter the question" class="box"></p>
                <p><label class="text-decoration">Option 1:</label></p>
                <p><input type="text" name="opt1" placeholder="Option 1" class="box"></p>
                <p><label class="text-decoration">Option 2:</label></p>
                <p><input type="text" name="opt2" placeholder="Option 2" class="box"></p>
                <p><label class="text-decoration">Option 3:</label></p>
                <p><input type="text" name="opt3" placeholder="Option 3" class="box"></p>
                <p><label class="text-decoration">Option 4:</label></p>
                <p><input type="text" name="opt4" placeholder="Option 4" class="box"></p>
                <p><label class="text-decoration">Answer:</label></p>
                <p><input type="text" name="Ans" placeholder="Answer" class="box"></p>
                <p><input type="submit" name="submit" value="submit" class="button"></p>
            </form>
        </center>
    </body>

    </html>

<?php } ?>