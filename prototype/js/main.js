//λειτουργια μενου για συνδεση ή εγγραφη
const memberBtn  = document.getElementById('member_button');
const memberMenu = document.getElementById('member_menu');

if (memberBtn && memberMenu) {   // το dropdown υπάρχει μόνο στις δημόσιες σελίδες
memberBtn.addEventListener('click', function (event){
    event.stopPropagation();
    const isOpen = memberMenu.classList.toggle('show');
    memberBtn.setAttribute('aria-expanded', isOpen);
});

document.addEventListener('click', function (event) {
    memberMenu.classList.remove('show');
    memberBtn.setAttribute('aria-expanded', 'false');
});
}

//λειτουργια μενου για κινητα
const phoneMenu = document.getElementById ('phone_menu');
const menuLinks = document.getElementById ('menu_links');

phoneMenu.addEventListener('click', function () {
    const isOpen =menuLinks.classList.toggle('open');
    phoneMenu.setAttribute ('aria-expanded', isOpen);
    phoneMenu.textContent = isOpen ? 'X' : '☰';
});