// Example: Simple form validation
function validateForm(formId){
    let form = document.getElementById(formId);
    let inputs = form.querySelectorAll('input, textarea');
    for(let i=0; i<inputs.length; i++){
        if(inputs[i].value.trim() === ''){
            alert('Please fill all fields');
            inputs[i].focus();
            return false;
        }
    }
    return true;
}
