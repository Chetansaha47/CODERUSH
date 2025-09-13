function TimeCalculation(time)
{
	var c=0; 
	var h='';
	var m='';
	var s='';
	var t='';

	for (let i = 0; i < time.length; i++) 
	{
	   if(time[i]!=':' && time[i]!= ' ' && c==0 && (time[i]>=0 && time[i]<=9 ))
	   {
		   h=h+time[i];
	   }
	   else if(time[i]==':' && c==0)
	   {
		   c=c+1;
	   }
	   else if(time[i]!=':' && time[i]!= ' '&& c==1 && (time[i]>=0 && time[i]<=9 ))
	   {
		   m=m+time[i];
	   }
	   else if(time[i]==':' && c==1)
	   {
		   c=c+1;
	   }
	   else if(time[i]!=':' && time[i]!= ' ' && c==2 && (time[i]>=0 && time[i]<=9 ))
	   {
		   s=s+time[i];
	   }
	   else if(time[i]==':' && c==2)
	   {
		   c=c+1;
	   }
	   else if (time[i]=='a' || time[i]=='A' || time[i]=='p' || time[i]=='P' || time[i]=='m' || time[i]=='M')
	   {
		   t=t+time[i];
	   }
	 }
	 if(s == '')
		 s=s+"00";
	 if((t == "PM" || t == "pm" || t == "Pm" || t == "pM")&& (h>=1 && h<=11))
	 {
		 h = parseInt(h)+12;
	 }
	 if((t == "AM" || t == "am" || t == "Am" || t == "aM")&& (h==12))
	 {
		 h = "0"+(parseInt(h)-12);
	 }
	var resultTime = h+":"+m+":"+s;
	return resultTime;
}