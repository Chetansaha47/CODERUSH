<?php
session_start();
if ((isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin') || !isset($_SESSION['user_type'])) {
    header("location:" . $_SESSION['base_url'] . "student/dashboard.php");
} else { ?>
    <div id="throbber" style="display:none; min-height:120px;"></div>
    <div id="noty-holder"></div>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <i class="fa fa-bars" aria-hidden="true" style="color: white;"></i>
                </button>
                <div class="navbar-brand">
                </div>
            </div>

            <form action="" class="navbar-form navbar-left">
                <div class="input-group">
                    <div class="input-group-btn">
                        <button class="btn  search-btn-icon">
                            <i class="fa fa-search" aria-hidden="true"></i>
                        </button>
                    </div>
                    <input type="Search" placeholder="Search..." class="form-control-serch search-box" />
                </div>
            </form>

            <!-- Top Menu Items -->
            <div class="items">
                <ul class="nav navbar-right top-nav">
                    <li class="editpro">
                        <i class="fasett fa-cog" aria-hidden="true" class="menu-button" id="menu-button"></i>
                        <h3 class="pull-left login-person-head" style="color:white;">Welcome Admin</h3>
                    </li>
                </ul>
            </div>

            <!-- Sidebar Menu Items - These collapse to the responsive navigation menu on small screens -->
            <div class="collapse navbar-collapse navbar-ex1-collapse" style="background-color:#1c4e80; border:1px solid #1c4e80;">
                <ul class="nav navbar-nav side-nav">
                    <a href="list_qs.php"><img class="logostyle" src="img/logo.png" alt="LOGO""></a>
				<li>
                   <a class=" active" href="dashboard.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-home" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Home </span></a>
                    </li>
                    <!---<li>
                   <a class="active" href="addquestion.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-home" aria-hidden="true"></i>   <span style="color:white;font-size:20px;">  Add Question </span></a>
                </li>--->
                    <li>
                        <a class="#" href="addc.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-cogs" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Add Category </span></a>
                    </li>
                    <li>
                        <a class="#" href="select-question.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-user-o" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> List of Questions </span></a>
                    </li>
                    <li>
                        <a class="#" href="aresult.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-calendar" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Results </span></a>
                    </li>
                    <!---<li>
                    <a class="#" href="registered.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Registered Student </span></a>
                </li>--->
                    <li>
                        <a class="#" href="adminsetexam.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Set Test </span></a>
                    </li>
                    <li>
                        <a class="#" href="adminsetexam.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Modify Test </span></a>
                    </li>
                    <li>
                        <a class="#" href="viewTest.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> View Test </span></a>
                    </li>
                    <li>
                        <a class="#" href="mapStudents.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Map Students </span></a>
                    </li>
                    <li>
                        <a class="#" href="viewMapStudents.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> View Map Students </span></a>
                    </li>
                    <li>
                        <a class="#" href="examinfo.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Control Test </span></a>
                    </li>
                    <li>
                        <a class="#" href="logtable.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-envelope" aria-hidden="true"></i>  <span style="color:white;font-size:20px;"> Log Table </span></a>
                    </li>
                    <li>
                        <a class="#" href="logout.php" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-cogs" aria-hidden="true"></i>   <span style="color:white;font-size:20px;"> Logout </span></a>
                    </li>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </nav>

    <?php } ?>