(function () {
    const prefersReducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const pageContainers = Array.from(document.querySelectorAll('.gr-page-transition'));
    let isNavigating = false;
    let progressBar = null;

    function getProgressBar() {
        if (!progressBar) {
            progressBar = document.createElement('div');
            progressBar.className = 'gr-nav-progress';
            progressBar.setAttribute('aria-hidden', 'true');
            document.body.appendChild(progressBar);
        }
        return progressBar;
    }

    function resetPageState() {
        isNavigating = false;
        if (progressBar) {
            progressBar.classList.remove('is-active');
        }
        pageContainers.forEach(function (el) {
            el.classList.remove('is-leaving');
        });
    }

    // Recover cleanly on Safari Back/Forward cache (bfcache)
    window.addEventListener('pageshow', function () {
        resetPageState();
        revealVisibleElements();
    });

    // 1. Smooth Page Leave Transition on internal navigation links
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
                event.defaultPrevented ||
                isNavigating
            ) {
                return;
            }

            event.preventDefault();
            isNavigating = true;

            const bar = getProgressBar();
            requestAnimationFrame(function () {
                bar.classList.add('is-active');
            });

            pageContainers.forEach(function (el) {
                el.classList.add('is-leaving');
            });

            const targetUrl = link.href;
            window.setTimeout(function () {
                window.location.href = targetUrl;
            }, 150);

            window.setTimeout(function () {
                if (document.visibilityState === 'visible') {
                    resetPageState();
                }
            }, 4000);
        });
    }

    // 2. Zero-Flicker Scroll Reveal (html.aos-ready is already active from <head>)
    const aosElements = Array.from(document.querySelectorAll('[data-aos]'));
    if (aosElements.length === 0) return;

    function finishElement(el) {
        if (el.classList.contains('aos-done')) return;
        el.classList.add('aos-animate', 'aos-done');
        el.style.removeProperty('--aos-duration');
        el.style.removeProperty('--aos-delay');
    }

    function revealElement(el) {
        if (el.classList.contains('aos-animate')) return;

        const rawDuration = parseInt(el.getAttribute('data-aos-duration') || '420', 10);
        const rawDelay = parseInt(el.getAttribute('data-aos-delay') || '0', 10);
        const duration = Number.isNaN(rawDuration) ? 420 : Math.min(Math.max(rawDuration, 150), 500);
        const delay = Number.isNaN(rawDelay) ? 0 : Math.min(Math.max(rawDelay, 0), 150);

        el.style.setProperty('--aos-duration', duration + 'ms');
        el.style.setProperty('--aos-delay', delay + 'ms');
        el.classList.add('aos-animate');

        window.setTimeout(function () {
            finishElement(el);
        }, duration + delay + 40);
    }

    function revealVisibleElements() {
        const vh = window.innerHeight || document.documentElement.clientHeight;
        aosElements.forEach(function (el) {
            if (el.classList.contains('aos-animate')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top <= vh + 80) {
                revealElement(el);
            }
        });
    }

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        aosElements.forEach(finishElement);
        return;
    }

    const observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting || entry.boundingClientRect.top <= (window.innerHeight || 800) + 80) {
                    revealElement(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.02,
            rootMargin: '0px 0px 80px 0px',
        }
    );

    aosElements.forEach(function (el) {
        observer.observe(el);
    });

    // Trigger initial viewport reveals smoothly on the very next paint frame
    requestAnimationFrame(revealVisibleElements);
    window.addEventListener('load', revealVisibleElements, { once: true });
    window.addEventListener('resize', revealVisibleElements, { passive: true });

    let scrollTimer = null;
    window.addEventListener(
        'scroll',
        function () {
            if (scrollTimer !== null) return;
            scrollTimer = window.requestAnimationFrame(function () {
                scrollTimer = null;
                revealVisibleElements();
            });
        },
        { passive: true }
    );
})();
