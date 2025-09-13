$(document).ready(function() {
$("#savedata").click(function() {
    //alert('hi..');
    //alert(document.getElementById("QA4").value);
        var qid = $("#Q_id").val();
        var cname = $("#cname").val();
        var ques = $("#question").val();
        var code=$("#Q_Code").val();
        var ans1=$("#QA1").val();
        var ans2=$("#QA2").val();
        var ans3=$("#QA3").val();
        var ans4=$("#QA4").val();
        var correct=$("#QC_Ans").val();
        var uid=$("#email").val();
        //var formData = $('#myForm').serialize();
     if (qid == '' || cname == '' || ques == '' || ans1 == '' || ans2 == '' || ans3 == '' || ans4 == '' || correct == '') {
         alert("Please fill all fields...!!!!!!\nCode(Optional)");
         }
         else{
            //alert(qid);
            //alert(ques);
               //window.location.href = "mcqinsert.php?Q_id="+qid;//+"&qid=" + qid  ;
               $.post("mcqinsert.php", 
               { 
                   Q_id: qid 
                   //C_id: cname
                   // ques: ques, 
                   // code:code, 
                   // ans1: ans1, 
                   // ans2: ans2, 
                   // ans3: ans3, 
                   // ans4: ans4, 
                   // correct: correct 
                })}//,
            // //    
            // );

            //formData="cname="+cname+"&qid="+qid+"&ques="+ques+"&correct="+correct;
           /* $.ajax({

                type :'POST',
                data : "cname="+cname+"&qid="+qid+"&ques="+ques+"&correct="+correct+"&code="+code+"&ans1="+ans1+"&ans2="+ans2+"&ans3="+ans3+"&ans4="+ans4+"&correct="+correct,
                url  : 'qinsert.php', 
                //dataType : 'json',
                //encode : true,
                success : function(){
                    alert("It worked!");
                }});*/

            })});
/*
https://www.webslesson.info/2021/05/submit-form-without-page-refresh-using-javascript-with-php.html
function save_data()
{
	var form_element = document.getElementsByClassName('form_data');

	var form_data = new FormData();

	for(var count = 0; count < form_element.length; count++)
	{
		form_data.append(form_element[count].name, form_element[count].value);
	}

	document.getElementById('submit').disabled = true;

	var ajax_request = new XMLHttpRequest();

	ajax_request.open('POST', 'process_data.php');

	ajax_request.send(form_data);

	ajax_request.onreadystatechange = function()
	{
		if(ajax_request.readyState == 4 && ajax_request.status == 200)
		{
			document.getElementById('submit').disabled = false;

			var response = JSON.parse(ajax_request.responseText);

			if(response.success != '')
			{
				document.getElementById('sample_form').reset();

				document.getElementById('message').innerHTML = response.success;

				setTimeout(function(){

					document.getElementById('message').innerHTML = '';

				}, 5000);

				document.getElementById('name_error').innerHTML = '';

				document.getElementById('email_error').innerHTML = '';

				document.getElementById('website_error').innerHTML = '';
				document.getElementById('comment_error').innerHTML = '';
				document.getElementById('gender_error').innerHTML = '';
			}
			else
			{
				//display validation error
				document.getElementById('name_error').innerHTML = response.name_error;
				document.getElementById('email_error').innerHTML = response.email_error;
				document.getElementById('website_error').innerHTML = response.website_error;
				document.getElementById('comment_error').innerHTML = response.comment_error;
				document.getElementById('gender_error').innerHTML = response.gender_error;
			}

			
		}
	}
}
	

*/