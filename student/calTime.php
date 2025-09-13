<?php
function TimeCalculation($time)
{
	$c=0; 
	$h='';
	$m='';
	$s='';
	$t='';

	for ($i = 0; $i < strlen($time); $i++) 
	{
		//echo $time."<br>";
		//echo $i."<br>";
		//echo $time[$i]."<br>";
	   if ($time[$i]=='a' || $time[$i]=='A' || $time[$i]=='p' || $time[$i]=='P' || $time[$i]=='m' || $time[$i]=='M')
	   {
		   $t=$t.$time[$i];
		   //$t=$t."M";
		   //echo $t."<br>";
	   }
	   else if($time[$i]!=':' && $time[$i]!= ' ' && $c==0 && ($time[$i]>=0 && $time[$i]<=9 ))
	   {
		   $h=$h.$time[$i];
		   //echo "HOUR: ".$h."<br>";
	   }
	   else if($time[$i]==':' && $c==0)
	   {
		   $c=$c+1;
	   }
	   else if($time[$i]!=':' && $time[$i]!= " " && $c==1 && ($time[$i]>=0 && $time[$i]<=9 ))
	   {
		   $m=$m.$time[$i];
		   //echo "MIN: ".$m."<br>";
	   }
	   else if($time[$i]==':' && $c==1)
	   {
		   $c=$c+1;
	   }
	   else if($time[$i]!=':' && $time[$i]!= ' ' && $c==2 &&($time[$i]>=0 && $time[$i]<=9 ))
	   {
		   $s=$s.$time[$i];
		   //echo "SEC: ".$s."<br>";
	   }
	   else if($time[$i]==':' && $c==2)
	   {
		   $c=$c+1;
	   }
	   if($i==strlen($time)-1)
	   {
		   //echo "LAST: ".$i."<br>";
		   break;
	   }
		   
	 }
	// echo $h." ".$m." ".$s."<br>";
	 if($s == '')
		 $s=$s."00";
	 if(($t == "PM" || $t == "pm" || $t == "Pm" || $t == "pM")&& ($h>=1 && $h<=11))
	 {
		 $h = (int)($h)+12;
		 //echo $h."   ";
	 }
	 if(($t == "AM" || $t == "am" || $t == "Am" || $t == "aM")&& ($h==12))
	 {
		 $h = "0".((int)($h)-12);
		 //echo $h."   ";
	 }
	$resultTime = $h.":".$m.":".$s;
	//echo $resultTime."<br>";
	return $resultTime;
}
?>