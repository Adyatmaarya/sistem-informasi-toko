document.addEventListener('DOMContentLoaded', function() {

    // Slider Hero
    const slides = document.querySelectorAll('.hero-slide');
    let currentSlide = 0;

    if (slides.length > 0) {
        slides.forEach((slide, index) => {
            slide.style.display = index === 0 ? 'flex' : 'none';
        });

        setInterval(function() {
            slides[currentSlide].style.display = 'none';

            currentSlide++;

            if (currentSlide >= slides.length) {
                currentSlide = 0;
            }

            slides[currentSlide].style.display = 'flex';
        }, 4000);
    }

});

// Dropdown notifikasi navbar
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('notificationButton');
    const menu = document.getElementById('notificationMenu');

    if (!button || !menu) {
        return;
    }

    button.addEventListener('click', function (event) {
        event.stopPropagation();
        const isOpen = menu.classList.toggle('show');
        button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
        if (!menu.contains(event.target) && !button.contains(event.target)) {
            menu.classList.remove('show');
            button.setAttribute('aria-expanded', 'false');
        }
    });
});
