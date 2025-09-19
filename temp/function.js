function setUpdateAction(id) {
    var Qid=id;
    alert(Qid);
    if (confirm("Are you sure want to update these rows?")) {
        //alert(Qid);
       // window.location.href =  "quizedit.php?id="+Qid;
    }
	//document.frmUser.submit();
};
function setDeleteAction(id) {
    alert(id);
    var Qid=id;
	if (confirm("Are you sure want to delete these rows?")) {
        //document.frmUser.action = "edit_code.php";//?id="+id;
        //window.location.href = "delete_code.php?id="+Qid;
        //document.frmUser.submit();
       
    }
};
function SubmitFormData() {
    alert('hi..');
   
};
function setCategory() {
    //var cid=document.getElementById("category").value;
    //alert('cid');
    if (confirm("Are you sure want to set this category?")) {
        //alert(Qid);
        //window.location.href =  "quizedit.php?id="+Qid;
        alert(document.getElementById(CQ_id).value);

        //document.getElementById(cid).style.visibility = "visible";
    }
	//document.frmUser.submit();
};

