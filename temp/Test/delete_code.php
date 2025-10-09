<?php
session_start();
                include_once "connection.php";
                 $id=$_REQUEST['id'];
                 $tag=$_REQUEST['tag'];
                
                $put_date=date("d/m/Y");
                $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata')); 
                $put_time=$put_time->format("H:i:s A");
                if($tag=='delete'){
                    $query = "update tab_testcat set v_type='d' WHERE TC_ID=".$id."";
                    //echo $query;
                    $conn->query($query);
                    echo "<script>alert('Delete data successfully...');</script>";
                }
                else{
                    $name=$_REQUEST['tname'];
                    $desc=$_REQUEST['tdesc'];
                    $query = "UPDATE `tab_testcat` SET `TC_NAME`='$name',`Description`='$desc',`put_date`='$put_date',`put_time`='$put_time' WHERE  TC_ID=$id";
                    $conn->query($query);
                    //echo $query;
                    echo "<script>alert('Update data successfully...');</script>";
                }
                             
                header("location:test_catedit.php");
                exit();

                ?>
