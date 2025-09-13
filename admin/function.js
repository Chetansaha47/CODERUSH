function setCategory() {
    var cid=document.getElementById("chk").value;
    //alert('cid');
    if (confirm("Are you sure want to set this category?")) {
        //alert(Qid);
        //window.location.href =  "quizedit.php?id="+Qid;
        alert(cid);

        //document.getElementById(cid).style.visibility = "visible";
    }
	//document.frmUser.submit();

}
function setviewAction(id) {
    alert(id);
    var Qid=id;
	if (confirm("Are you sure want to delete these rows?")) {
        //document.frmUser.action = "edit_code.php";//?id="+id;
        window.location.href = "delete_code.php?id="+Qid;
        //document.frmUser.submit();
       
    }
}
function GetRecords()
{
    var catid = $("#cat_id").val();
    $.post("get_record.php", { cid: catid },
    function(data) {
      $('#results').html(data);
    });
}
function SaveRecords()
{
    var catid = $("#cat_id").val();
    $.post("get_record.php", { cid: catid },
    function(data) {
      $('#results').html(data);
    });
}
function GetPersonDetails()
{
    var dept = $("#seldept").val();
    var year = $("#selyear").val();
    var type = $("#type").val();
     //alert($("#seldept").val());
     $.post("get_record_person.php", { 
        dept: dept,
        year: year,
        type: type
     },
    function(data) {
      //alert(type);
      $('#results').html(data);
      //alert(data);
	 //$('#myForm')[0].reset();
    });
}

function GetQuestionDetails(){
    var cat = $("#categ").val();
    var level = $("#dlev").val();
    //var type = $("#type").val();
     //alert($("#seldept").val());
     $.post("get_question.php", { 
        cate: cat,
        dlevel: level
     },
    function(data) {
      //alert(type);
      $('#results').html(data);
      //alert(data);
	 //$('#myForm')[0].reset();
    });
}

