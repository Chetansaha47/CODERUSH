 
 <?php
include_once "connection.php";
//echo $_REQUEST['Q_id'];
session_start();
if(isset($_REQUEST['Q_id'])) {

                  $Q_ID = trim($_REQUEST['Q_id']);
                  $C_ID=trim($_REQUEST['CQ_id']);
                  $U_ID=trim($_SESSION['email']);
                  $Question=trim($_REQUEST['question']);	
                  $CODE='<pre>'.trim($_REQUEST['code']).'</pre>';
                  $ANS1=trim($_REQUEST['ans1']);	
                  $ANS2=trim($_REQUEST['ans2']);
                  $ANS3=trim($_REQUEST['ans3']);	
                  $ANS4=trim($_REQUEST['ans4']);	
                  $CORRECT=trim($_REQUEST['correct']);	
                  $D_Level=trim($_REQUEST['level']);	
                  $v_lock='v';	
                  $put_date=date("d/m/Y");
                  //echo "<script>alert( $put_date)</script>";
                  $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata')); 
                  //echo $dateTime->format("d/m/y  H:i A");
                  $put_time=$put_time->format("H:i:s A");
                  // print data
                  // echo "<br>".$C_ID;
                  // echo "<br>".$U_ID;
                  // echo "<br>".$Question;
                  // echo "<br>".$CODE;
                  // echo "<br>".$ANS1;
                  // echo "<br>".$ANS2;
                  // echo "<br>".$ANS3;
                  // echo "<br>". $ANS4;	
                  // echo  "<br>".$CORRECT;	
                  // echo "<br>".$v_lock;;	
                  // echo "<br>".$put_date;
                  // echo  "<br>".$put_time;
                  //
//Need to check duplicate entry......
                 $STH =$conn -> prepare( "select c_id from tab_category where c_name='$C_ID' and v_type='v'" );
                  $exe=$STH -> execute();
                  if($result = $STH ->fetch(PDO::FETCH_ASSOC)){

                    if (!empty($result['c_id'])){
                     $c_id=$result['c_id'];
                      
                    }
                    else{
                      $Message = "Category is not selected....";
                    }
                  }
                   // echo "<br> cat id= ".$c_id;
                    $STH =$conn -> prepare( "select user_id from tab_userprof where email='$U_ID' and user_type!='student' and v_lock='v'" );
                    $exe=$STH -> execute();
                    if($result = $STH ->fetch(PDO::FETCH_ASSOC)){
  
                      if (!empty($result['user_id'])){
                       $u_id=$result['user_id'];
                        
                      }}
                      //echo "<br> user id= ".$u_id;
                      $sql="select * from tab_mcq where Question='$Question' and C_ID='$c_id' and CORRECT= trim('$CORRECT') and v_lock='v' ";
                      $data = $conn->query($sql)->fetchAll(PDO::FETCH_BOTH);
                      // if(!$data){
                      //   echo "<br>. true";}
                      // else{
                      //   echo "<br>. false";}
                     // echo "<br> row count = ".$rowCount;
                    // echo "<br> query= ".$sql;
                      if($data)
                        {       
                           // echo "<br> query= ".$sql;
                           $Message = "Duplicate data...";
                           //echo "<script>alert('Duplicate data...');</script>";
                            //header("location:quizinsert.php?Message={$Message}");      
                        }
                        else  {
                                $sql="INSERT INTO tab_mcq (Q_ID,	C_ID,	U_ID, D_Level,	Question,	code, ANS1,	ANS2,	ANS3,	ANS4,	CORRECT,	v_lock,	put_date,	put_time)
                                VALUES($Q_ID,$c_id,$u_id ,'$D_Level', '$Question',' $CODE',	'$ANS1',	'$ANS2',	'$ANS3',	'$ANS4',	'$CORRECT',	'$v_lock',	'$put_date',	'$put_time')";
                                //echo "<br>".$sql;
                                //mysqli_query($conn, $sql)
                                $conn->query($sql);
                                // $message = 'ok';
                                $Message = "Insert data successfully...";
                                //echo "<script>alert('Insert data successfully...');</script>";
                                //header("location:quizinsert.php?Message={$Message}");
                             }
                
                //echo "<br>".  $Message;
                header("location:quizinsert.php?Message={$Message}");
                   
               }
                    ?>