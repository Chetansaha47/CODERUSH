<?php
session_start();
                include_once "connection.php";
                $id=$_REQUEST['id'];
                //echo $_COOKIE["gfg"]; 
                //echo "my id ".$id;
                    $query = "update tab_mcq set v_lock='d' WHERE Q_ID=".$id."";
                    //echo $query;
                    $conn->query($query);
                    //$query_run= mysqli_query($conn, $query) or die ( mysqli_error($conn));;                
                header("Location:quizedit.php");
                exit();

                ?>
