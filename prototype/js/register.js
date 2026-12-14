const form =document.getElementById("register_form");

form.addEventListener("submit", function (event) {
    let valid = true;

    function showError(id,message){
        document.getElementById(id).textContent = message;
        if (message !=""){
            valid = false;
        }
    }


    const username = document.getElementById("username").value.trim();
    const email = document.getElementById("email").value.trim();
    const password =document.getElementById("password").value;
    const confirm = document.getElementById("confirm_password").value;
    const role = document.getElementById("role_id").value;
    const code = document.getElementById("reg_code").value.trim();

    showError("username_error", (username.length < 3 || username.length > 50) ? "οι χαρακτήρες πρέπει να είναι απο 3 έως 50" : "");
    showError("email_error", (!email.includes("@") || !email.includes(".")) ? "Το email δεν είναι έγκυρο" : "");
    showError("password_error", password.length < 8 ? "Τουλάχιστον 8 χαρακτήρες" : "");
    showError("confirm_password_error", password != confirm ? "Οι κωδικοί δεν ταιριάζουν" : "");
    showError("role_id_error", role == "" ? "Επιλέξτε ρόλο" : "");
    showError("reg_code_error", code == "" ? "Συμπληρώστε τον κωδικό εγγραφής" : "");

    if (!valid) {
        event.preventDefault();   //αν υπάρχιυν λάθη η φόρμα δεν στέλνεται
    }

});