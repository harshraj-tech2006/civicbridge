/**
 * CivicBridge - Vanilla JS Animations & Scroll Observers
 *
 * Handles IntersectionObserver scroll reveals, animated statistics counters,
 * sticky navbar scroll state, and prefers-reduced-motion accessibility.
 */

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    initStickyNavbar();
    initScrollReveal(prefersReducedMotion);
    initImpactCounters(prefersReducedMotion);
});

/**
 * Add subtle elevation to the sticky glassmorphism navbar on scroll.
 */
function initStickyNavbar() {
    const navbar = document.getElementById('cbNavbar');
    if (!navbar) {
        return;
    }

    const updateScrollState = () => {
        navbar.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    updateScrollState();
    window.addEventListener('scroll', updateScrollState, { passive: true });
}

/**
 * Reveal elements smoothly as they enter the viewport using IntersectionObserver.
 *
 * @param {boolean} prefersReducedMotion
 */
function initScrollReveal(prefersReducedMotion) {
    const elements = document.querySelectorAll('.cb-reveal');
    if (!elements.length) {
        return;
    }

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.14,
            rootMargin: '0px 0px -36px 0px',
        }
    );

    elements.forEach((el) => observer.observe(el));
}

/**
 * Animate impact statistics counters when scrolled into view.
 *
 * @param {boolean} prefersReducedMotion
 */
function initImpactCounters(prefersReducedMotion) {
    const counters = document.querySelectorAll('[data-counter-target]');
    if (!counters.length) {
        return;
    }

    const setFinalValue = (el) => {
        const target = parseInt(el.getAttribute('data-counter-target'), 10);
        const suffix = el.getAttribute('data-counter-suffix') || '';
        if (!Number.isNaN(target)) {
            el.textContent = target.toLocaleString() + suffix;
        }
    };

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        counters.forEach(setFinalValue);
        return;
    }

    const animateCounter = (el) => {
        const target = parseInt(el.getAttribute('data-counter-target'), 10);
        const suffix = el.getAttribute('data-counter-suffix') || '';
        if (Number.isNaN(target)) {
            return;
        }

        const duration = 1100;
        const startTime = performance.now();

        const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.round(target * eased);
            el.textContent = value.toLocaleString() + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.35 }
    );

    counters.forEach((counter) => observer.observe(counter));
}
