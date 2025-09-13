let base_url = '127.0.0.1:8080/coderush/admin';

function validateFormData(key, form_data){
    for(item of key){
        if(document.getElementById(item).hasAttribute('required')){
            if(form_data.get(item) == '' || form_data.get(item) == undefined){
                return false;
            }
        }
    }
    return true;
}



function addTestCat(){
    let form_data = new FormData(document.getElementById('testCatForm'));

    if(validateFormData(form_data.keys(), form_data)){
        form_data.append('functionName', '1');

        $.ajax({
            url : 'Controller/MainController.php',
            type : 'post',
            data : form_data,
            processData : false,
            contentType : false,
            success : function(response){
                if(response == '-1'){
                    swal('Data Not Sent!', 'The Server has not recieved any data. Please sent the correct data to proceed.', 'warning');
                    return false;
                } else if (response == '-2') {
                    swal('Category Exists!', 'The Test Category you are willing to insert, already exists. Try adding new Category!', 'warning');
                    return false;
                } else if (response == -'3' || response == -4){
                    swal('Server Cracked!', 'The Test Category you are willing to insert cannot be inserted as the server has failed to insert! Try again after some time!', 'error');
                    return false;
                } else {
                    swal('Test Category Added!','The Test Category has been successfully inserted!', 'success').then((is_Confirmed)=>{
                        if(is_Confirmed){
                            window.location.reload();
                        }
                    });
                }
            },
            error : () => {
                swal('Server Cannot Be Reached!', 'The server cannot accept the request made at the moment! Please try again after some time!', 'error');
                return false;
            }
        });
    } else {
        swal('Missing Data!', 'You have missed some filds to insert data. Please fill out those filds and try again!', 'warning');
        return false;
    }
}
