(function () {
    const prefersReducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const pageContainers = Array.from(document.querySelectorAll('.gr-page-transition'));

    function markEntered() {
        pageContainers.forEach(function (el) {
            el.classList.remove('is-leaving');
            el.classList.add('is-entered');
        });
    }

    // 1. Page Enter Transition
    if (prefersReducedMotion) {
        markEntered();
    } else {
        requestAnimationFrame(function () {
            requestAnimationFrame(markEntered);
        });
    }

    // Recover cleanly from browser Back/Forward cache (bfcache)
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            markEntered();
        }
    });

    // 2. Page Leave Transition on internal navigation links
    if (!prefersReducedMotion && pageContainers.length > 0) {
        document.addEventListener('click', function (event) {
            const link = event.target.closest('a');
            if (!link) return;

            const href = link.getAttribute('href');
            const isInternal = link.origin === window.location.origin;
            const isModified = event.metaKey || event.ctrlKey || event.shiftKey || event.altKey;
            const isSamePageHash =
                link.pathname === window.location.pathname &&
                link.search === window.location.search &&
                link.hash !== '';

            if (
                !href ||
                href.startsWith('#') ||
                href.startsWith('javascript:') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.target === '_blank' ||
                link.hasAttribute('download') ||
                link.hasAttribute('data-no-transition') ||
                !isInternal ||
                isModified ||
                isSamePageHash ||
                event.defaultPrevented
            ) {
                return;
            }

            event.preventDefault();
            pageContainers.forEach(function (el) {
                el.classList.remove('is-entered');
                el.classList.add('is-leaving');
            });

            window.setTimeout(function () {
                window.location.href = link.href;
            }, 180);
        });
    }

    // 3. Scroll Reveal (AOS-compatible IntersectionObserver)
    const aosElements = Array.from(document.querySelectorAll('[data-aos]'));
    if (aosElements.length === 0) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        aosElements.forEach(function (el) {
            el.classList.add('aos-animate');
        });
        return;
    }

    document.documentElement.classList.add('aos-ready');

    aosElements.forEach(function (el) {
        const duration = el.getAttribute('data-aos-duration');
        const delay = el.getAttribute('data-aos-delay');
        if (duration) {
            el.style.setProperty('--aos-duration', duration + 'ms');
        }
        if (delay) {
            el.style.setProperty('--aos-delay', delay + 'ms');
        }
    });

    const observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                    if (entry.target.getAttribute('data-aos-once') !== 'false') {
                        observer.unobserve(entry.target);
                    }
                }
            });
        },
        {
            threshold: 0.05,
            rootMargin: '0px 0px -24px 0px',
        }
    );

    aosElements.forEach(function (el) {
        observer.observe(el);
    });
})();
