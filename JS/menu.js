// Seleziono l'elemento con id "mobile-menu" (icona hamburger)
const menuToggle = document.getElementById('mobile-menu');

// Seleziono l'elemento con classe "nav-list" (la lista delle voci del menu)
const navList = document.querySelector('.nav-list');

// Agisce al click sull'icona
menuToggle.addEventListener('click', () => {

    // se il menu è già visibile nascondilo
   if (navList.style.display === 'flex') {
        navList.style.display = 'none';
    // altrimenti mostralo
    } else {
        navList.style.display = 'flex';
    }
});