// Gestion améliorée du menu mobile
document.addEventListener('DOMContentLoaded', function() {
    const boutonMenuMobile = document.getElementById('boutonMenuMobile');
    const boutonFermerMenu = document.getElementById('boutonFermerMenu');
    const menuMobile = document.getElementById('menuMobile');
    const liensMenu = menuMobile.querySelectorAll('a');

    // Fonction pour ouvrir le menu
    function ouvrirMenu() {
        menuMobile.classList.add('menu-ouvert');
        document.body.style.overflow = 'hidden'; // Empêche le défilement
    }

    // Fonction pour fermer le menu
    function fermerMenu() {
        menuMobile.classList.remove('menu-ouvert');
        document.body.style.overflow = ''; // Rétablit le défilement
    }

    // Événements
    boutonMenuMobile.addEventListener('click', ouvrirMenu);
    boutonFermerMenu.addEventListener('click', fermerMenu);

    // Fermer le menu quand on clique sur un lien
    liensMenu.forEach(lien => {
        lien.addEventListener('click', fermerMenu);
    });

    // Fermer le menu en cliquant à l'extérieur
    menuMobile.addEventListener('click', function(e) {
        if (e.target === menuMobile) {
            fermerMenu();
        }
    });

    // Fermer le menu avec la touche Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && menuMobile.classList.contains('menu-ouvert')) {
            fermerMenu();
        }
    });
});