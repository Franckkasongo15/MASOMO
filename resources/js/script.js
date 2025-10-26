document.addEventListener('DOMContentLoaded', () => {

    // 1. Cibler les éléments
    const button = document.getElementById('burger-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');

    // Vérification de sécurité
    if (!button || !mobileMenu) return;

    // 2. Écouteur d'événement au clic
    button.addEventListener('click', () => {

        // Basculer la visibilité du menu mobile
        mobileMenu.classList.toggle('hidden');

        // Basculer la visibilité des icônes
        iconOpen.classList.toggle('hidden');
        iconClose.classList.toggle('hidden');

        // Gérer l'attribut d'Accessibilité (obligatoire pour un pro)
        const isExpanded = button.getAttribute('aria-expanded') === 'true' || false;
        button.setAttribute('aria-expanded', !isExpanded);
    });

});

//alert("hello")








document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.getElementById('carousel-container');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const indicatorsContainer = document.getElementById('indicators');

    if (!carousel || !prevBtn || !nextBtn || !indicatorsContainer) {
        console.error("Un ou plusieurs éléments requis sont introuvables. Vérifiez vos IDs.");
        return;
    }

    const items = carousel.querySelectorAll('div');
    if (items.length === 0) return;

    // Calculez la largeur totale de chaque élément (y compris le gap)
    const itemWidth = items[0].offsetWidth;
    const gap = parseFloat(window.getComputedStyle(carousel).gap) || 0;
    const scrollStep = itemWidth + gap;

    // Ajoutez la classe overflow-x-auto à votre conteneur
    carousel.classList.add('overflow-x-auto', 'whitespace-nowrap');

    // Générer les indicateurs et leur ajouter l'événement de clic
    items.forEach((_, index) => {
        const indicator = document.createElement('div');
        indicator.classList.add('w-6', 'h-6', 'rounded-full', 'bg-green-600', 'cursor-pointer', 'inline-block', 'mx-1');
        indicator.addEventListener('click', () => {
            carousel.scrollTo({
                left: index * scrollStep,
                behavior: 'smooth'
            });
        });
        indicatorsContainer.appendChild(indicator);
    });

    const indicators = indicatorsContainer.querySelectorAll('div');
    let currentIndex = 0;

    // Met à jour l'UI (boutons et indicateurs) en fonction de la position de défilement
    function updateUI() {
        const scrollLeft = carousel.scrollLeft;
        currentIndex = Math.round(scrollLeft / scrollStep);

        prevBtn.disabled = currentIndex <= 0;
        nextBtn.disabled = currentIndex >= items.length - 1;

        indicators.forEach((indicator, index) => {
            if (index === currentIndex) {
                indicator.classList.remove('bg-green-400');
                indicator.classList.add('bg-orange-600');
            } else {
                indicator.classList.remove('bg-orange-600');
                indicator.classList.add('bg-green-400');
            }
        });
    }

    // Événements des boutons de navigation
    prevBtn.addEventListener('click', () => {
        carousel.scrollTo({
            left: (currentIndex - 1) * scrollStep,
            behavior: 'smooth'
        });
    });

    nextBtn.addEventListener('click', () => {
        carousel.scrollTo({
            left: (currentIndex + 1) * scrollStep,
            behavior: 'smooth'
        });
    });

    // Écouteur d'événement pour le défilement (défilement de la souris, boutons, etc.)
    carousel.addEventListener('scroll', () => {
        updateUI();
    });

    // --- Fonctionnalité de balayage avec la souris ---
    let isDown = false;
    let startX;
    let scrollLeft;

    carousel.addEventListener('mousedown', (e) => {
        isDown = true;
        carousel.classList.add('cursor-grabbing');
        startX = e.pageX - carousel.offsetLeft;
        scrollLeft = carousel.scrollLeft;
    });

    carousel.addEventListener('mouseleave', () => {
        if (isDown) endDrag();
    });

    carousel.addEventListener('mouseup', () => {
        if (isDown) endDrag();
    });

    carousel.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - carousel.offsetLeft;
        const walk = (x - startX) * 1.5;
        carousel.scrollLeft = scrollLeft - walk;
    });

    function endDrag() {
        isDown = false;
        carousel.classList.remove('cursor-grabbing');

        // "Claquer" sur l'élément le plus proche
        const currentScrollPosition = carousel.scrollLeft;
        const newIndex = Math.round(currentScrollPosition / scrollStep);

        carousel.scrollTo({
            left: newIndex * scrollStep,
            behavior: 'smooth'
        });
    }

    // Initialisation
    updateUI();
});
