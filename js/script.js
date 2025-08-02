// js/script.js

document.addEventListener('DOMContentLoaded', () => {
    const hamburgerButton = document.getElementById('hamburger-button');
    const navMenu = document.getElementById('nav-menu');

    if (hamburgerButton && navMenu) {
        hamburgerButton.addEventListener('click', () => {
            // Menambah atau menghapus class 'show' pada menu navigasi
            navMenu.classList.toggle('show');
        });
    }
});