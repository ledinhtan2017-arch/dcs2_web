(function () {
    'use strict';

    if (!('IntersectionObserver' in window) ||
        (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;

    var elements = document.querySelectorAll(
        'main .section-title, main .sport-card, main .brand-card, main .product-card, main .support-section'
    );
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            entry.target.classList.remove('is-reveal-pending');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -40px 0px', threshold: 0 });

    elements.forEach(function (element) {
        // Content already on screen should never flash invisible on page load.
        if (element.getBoundingClientRect().top < window.innerHeight) return;
        element.classList.add('scroll-reveal', 'is-reveal-pending');
        element.addEventListener('focusin', function () {
            element.classList.remove('is-reveal-pending');
            observer.unobserve(element);
        }, { once: true });
        observer.observe(element);
    });
}());
