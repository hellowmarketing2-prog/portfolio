
const video = document.getElementById("myVideo");

video.addEventListener("click", () => {
    video.muted = !video.muted;
});


// {{-- this is for the rest of the interactive features like dark mode, hamburger menu, scroll to top button, nav progress bar, active link highlighting, nav pill movement, and typing effect in the hero section. --}}

(function () {

    const navbar      = document.getElementById('navbar');
    const progress    = document.getElementById('nav-progress');
    const hamburger   = document.getElementById('hamburger');
    const drawer      = document.getElementById('nav-drawer');
    const sections    = document.querySelectorAll('section[id]');
    const navLinks    = document.querySelectorAll('.nav-center a');
    const drawerLinks = document.querySelectorAll('.nav-drawer a');

    const toggleBtn   = document.getElementById('theme-toggle');
    const moon        = document.getElementById('icon-moon');
    const sun         = document.getElementById('icon-sun');
    const scrollTopBtn = document.getElementById('scroll-top');
    const pill        = document.getElementById('nav-pill');
    const typedEl     = document.getElementById('typed-text');

    // ─────────────────────────────
    // DARK MODE
    // ─────────────────────────────
    if (toggleBtn) {
        const saved = localStorage.getItem('theme');

        if (saved === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            if (moon && sun) {
                moon.style.display = 'none';
                sun.style.display = 'block';
            }
        }

        toggleBtn.addEventListener('click', () => {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

            document.documentElement.setAttribute('data-theme', isDark ? 'light' : 'dark');
            localStorage.setItem('theme', isDark ? 'light' : 'dark');

            if (moon && sun) {
                moon.style.display = isDark ? 'block' : 'none';
                sun.style.display  = isDark ? 'none' : 'block';
            }
        });
    }

    // ─────────────────────────────
    // HAMBURGER MENU (FIXED)
    // ─────────────────────────────
    function closeDrawer() {
        if (!hamburger || !drawer) return;
        hamburger.classList.remove('open');
        drawer.classList.remove('open');
    }

    if (hamburger && drawer) {

        hamburger.addEventListener('click', (e) => {
            e.stopPropagation();
            hamburger.classList.toggle('open');
            drawer.classList.toggle('open');
        });

        // close on link click
        drawerLinks.forEach(link => {
            link.addEventListener('click', closeDrawer);
        });

        // close on outside click
        document.addEventListener('click', (e) => {
            if (!drawer.contains(e.target) && !hamburger.contains(e.target)) {
                closeDrawer();
            }
        });
    }

    // ─────────────────────────────
    // SCROLL TO TOP
    // ─────────────────────────────
    if (scrollTopBtn) {
        window.addEventListener('scroll', () => {
            scrollTopBtn.classList.toggle('visible', window.scrollY > 400);
        }, { passive: true });

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ─────────────────────────────
    // NAV PROGRESS BAR
    // ─────────────────────────────
    window.addEventListener('scroll', () => {

        if (progress) {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.width = (scrollTop / docHeight * 100) + '%';
        }

        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        }

        // active link
        let current = '';
        sections.forEach(s => {
            if (window.scrollY >= s.offsetTop - 90) current = s.id;
        });

        [...navLinks, ...drawerLinks].forEach(a => {
            a.classList.toggle('active', a.getAttribute('href') === '#' + current);
        });

    }, { passive: true });

    // ─────────────────────────────
    // NAV PILL
    // ─────────────────────────────
    function movePill(el) {
        if (!pill || !el) return;
        const li = el.closest('li');
        if (!li) return;

        pill.style.width  = li.offsetWidth + 'px';
        pill.style.left   = li.offsetLeft + 'px';
        pill.style.opacity = '1';
    }

    navLinks.forEach(a => {
        a.addEventListener('mouseenter', () => movePill(a));
    });

    document.querySelector('.nav-links-wrap')?.addEventListener('mouseleave', () => {
        const active = document.querySelector('.nav-center a.active');
        active ? movePill(active) : (pill.style.opacity = '0');
    });

    // ─────────────────────────────
    // TYPING EFFECT
    // ─────────────────────────────
    const phrases = [
        ' PHP & Laravel Developer',
        ' Backend Engineer',
        ' REST API Specialist',
        ' MySQL & Redis Expert',
        ' Clean Code Advocate',
    ];

    let pi = 0, ci = 0, deleting = false;

    function type() {
        if (!typedEl) return;

        const phrase = phrases[pi];
        typedEl.textContent = deleting ? phrase.slice(0, ci--) : phrase.slice(0, ci++);

        if (!deleting && ci > phrase.length) {
            deleting = true;
            setTimeout(type, 1200);
        } else if (deleting && ci < 0) {
            deleting = false;
            ci = 0;
            pi = (pi + 1) % phrases.length;
            setTimeout(type, 300);
        } else {
            setTimeout(type, deleting ? 40 : 70);
        }
    }

    setTimeout(type, 800);

    // ─────────────────────────────
    // SCROLL REVEAL
    // ─────────────────────────────
    const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    revealEls.forEach(el => observer.observe(el));

    // ─────────────────────────────
    // COUNTERS
    // ─────────────────────────────
    const counters = document.querySelectorAll('.stat .num');

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {

            if (!entry.isIntersecting) return;

            const el = entry.target;
            const target = parseInt(el.textContent);

            if (isNaN(target)) return;

            let current = 0;
            const step = Math.ceil(target / 40);

            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = current;
            }, 30);

            counterObserver.unobserve(el);
        });
    }, { threshold: 0.5 });

    counters.forEach(el => counterObserver.observe(el));

})();
