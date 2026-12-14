// Έλεγχος τηςφορμας στον browser
const loginForm = document.getElementById("login_form");

loginForm.addEventListener("submit", function (event) {
    let valid = true;
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    document.getElementById("email_error").textContent = "";
    document.getElementById("password_error").textContent = "";

    if (!email.includes("@") || !email.includes(".")) { 
        //ελεγχει αν υπαρχει παπακι και τελεια στο mail, αν δεν βγαζει error
        document.getElementById("email_error").textContent = "Το email δεν είναι αποδεκτό";
        valid = false;
    }
    if (password == "") {
        //ελέγεχει αν το πεδίο του κώδικου είναι συμπληρωμένο αλλίως βγάζει error
        document.getElementById("password_error").textContent = "Παρακαλώ συμπληρώστε τον κωδικό πρόσβασης";
        valid = false;
    }
    if (!valid) {
        event.preventDefault();
    }
});