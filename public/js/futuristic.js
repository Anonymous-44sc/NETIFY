/**
 * Futuristic UI System — Netify
 * Scroll Reveal, Count-Up Animations, and Interactive Effects
 */

document.addEventListener('DOMContentLoaded', function () {

    // ---- SCROLL REVEAL ----
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-scale, .reveal-stagger');

    if (revealElements.length > 0) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    // Don't unobserve — keeps it simple; elements stay revealed
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));
    }

    // ---- COUNT-UP ANIMATION ----
    const countElements = document.querySelectorAll('[data-count-to]');

    if (countElements.length > 0) {
        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.counted) {
                    entry.target.dataset.counted = 'true';
                    animateCount(entry.target);
                }
            });
        }, { threshold: 0.5 });

        countElements.forEach(el => countObserver.observe(el));
    }

    function animateCount(el) {
        const target = parseFloat(el.dataset.countTo);
        const suffix = el.dataset.countSuffix || '';
        const prefix = el.dataset.countPrefix || '';
        const decimals = el.dataset.countDecimals ? parseInt(el.dataset.countDecimals) : 0;
        const duration = 2000;
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = eased * target;

            if (decimals > 0) {
                el.textContent = prefix + current.toFixed(decimals) + suffix;
            } else {
                el.textContent = prefix + Math.floor(current).toLocaleString('id-ID') + suffix;
            }

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                if (decimals > 0) {
                    el.textContent = prefix + target.toFixed(decimals) + suffix;
                } else {
                    el.textContent = prefix + Math.floor(target).toLocaleString('id-ID') + suffix;
                }
            }
        }

        requestAnimationFrame(update);
    }

    // ---- TILT EFFECT ON GLASS CARDS ----
    const tiltCards = document.querySelectorAll('.glass-card-futuristic');

    tiltCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / 20;
            const rotateY = (centerX - x) / 20;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-6px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });

});
