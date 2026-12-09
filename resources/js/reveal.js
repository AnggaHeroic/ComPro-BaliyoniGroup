// Muncul-saat-digulir: elemen [data-reveal] naik tipis sambil memudar, sekali saja. [data-reveal-stagger] membuat anaknya bergantian.
export default () => {
    clearTimeout(window.__revealTimer);
    const root = document.documentElement;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        root.classList.remove('reveal-ready');
        return;
    }

    document.querySelectorAll('[data-reveal-stagger]').forEach((container) => {
        [...container.children].forEach((child, i) => {
            child.setAttribute('data-reveal', '');
            child.style.setProperty('--reveal-delay', `${Math.min(i, 12) * 70}ms`);
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

    document.querySelectorAll('[data-reveal]').forEach((el) => observer.observe(el));
};
