<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aziz Ali — PHP Developer</title>
    <meta name="description" content="Senior PHP & Laravel Developer based in Pakistan. Building robust, scalable web applications.">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="/css/portfolio.css">
</head>
<body>

<div id="nav-progress"></div>

<nav id="navbar">

    {{-- ── LOGO ── --}}
    <a href="#hero" class="logo">
        <div class="logo-avatar">
            <img src="/images/your-image.png" alt="Aziz Ali" />
        </div>
        <div class="logo-text">
            <span class="logo-name">Aziz Ali</span>
            <span class="logo-role">PHP Developer</span>
        </div>
    </a>

    {{-- ── CENTER LINKS ── --}}
    <div class="nav-links-wrap">
        <span class="nav-pill" id="nav-pill"></span>
        <ul class="nav-center">
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#experience">Experience</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>

    {{-- ── RIGHT SIDE ── --}}
    <div class="nav-right">

        {{-- Status badge --}}
        <div class="nav-status">
            <span class="status-dot"></span>
            <span>Open to work</span>
        </div>

        {{-- Divider --}}
        <div class="nav-divider"></div>

        {{-- Social icons --}}
        <div class="nav-social">
            <a href="https://github.com/hellowmarketing2-prog" title="GitHub" target="_blanck" aria-label="GitHub">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.385-1.335-1.755-1.335-1.755-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12c0-6.63-5.37-12-12-12"/></svg>
            </a>
            <a href="#" title="LinkedIn" aria-label="LinkedIn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
            <a href="mailto:your@email.com" title="Email" aria-label="Email">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </a>
        </div>

        {{-- Divider --}}
        <div class="nav-divider"></div>

        {{-- Hire Me CTA --}}
        <a href="#contact" class="nav-cta">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Hire Me
        </a>

        {{-- Dark Mode Toggle --}}
        <button id="theme-toggle" aria-label="Toggle dark mode" title="Toggle dark mode">
            <svg id="icon-moon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg id="icon-sun" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        </button>

        {{-- Hamburger --}}
        <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

{{-- ── MOBILE DRAWER ── --}}
<div class="nav-drawer" id="nav-drawer">
    <a href="/">
    <div class="drawer-header">
        <div class="drawer-profile">
            <div class="drawer-avatar">
                <img src="/images/your-image.png" alt="Aziz Ali" />
            </div>
            <div>
                <div class="drawer-name">Aziz Ali</div>
                <div class="drawer-role">PHP Developer</div>
            </div>
        </div>
        <div class="nav-status"><span class="status-dot"></span><span>Open to work</span></div>
    </div>
    </a>
    <div class="drawer-links">
        <a href="#about"      class="drawer-link"><span class="dl-num"></span><span>About</span></a>
        <a href="#skills"     class="drawer-link"><span class="dl-num"></span><span>Skills</span></a>
        <a href="#experience" class="drawer-link"><span class="dl-num"></span><span>Experience</span></a>
        <a href="#projects"   class="drawer-link"><span class="dl-num"></span><span>Projects</span></a>
        <a href="#contact"    class="drawer-link"><span class="dl-num"></span><span>Contact</span></a>
    </div>
    <div class="drawer-footer">
        <a href="#contact" class="drawer-cta">Hire Me ✦</a>
        <div class="drawer-socials">
            <a href="#" aria-label="GitHub"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.385-1.335-1.755-1.335-1.755-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12c0-6.63-5.37-12-12-12"/></svg></a>
            <a href="#" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
        </div>
    </div>
</div>

{{-- Scroll to top --}}
<button id="scroll-top" aria-label="Scroll to top">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
</button>

{{-- ── HERO ──────────────────────────────────────────── --}}
<div id="hero-wrap">
<section id="hero">
    <div class="hero-left reveal-left visible">
        <div class="hero-badge">Available for Freelance &amp; Full-time</div>
        <h1>
            <span class="h1-greeting ">Hi, I'm</span>
            <span class="name spacee">Aziz Ali</span>
        </h1>
        <p class="tagline"><span class="typed-prefix">{ </span><span id="typed-text"></span><span class="cursor"></span><span class="typed-suffix"> }</span></p>
        <p>I build fast, secure, and scalable web applications using PHP, Laravel, and modern backend technologies. Clean code and solid architecture are my priorities.</p>
        <div class="hero-btns">
            <a href="#projects" class="btn">View My Work →</a>
            <a href="#contact" class="btn btn-ghost">Get In Touch</a>
        </div>
    </div>
    <div class="hero-right reveal-right visible">
        <div class="hero-card">
            <div class="hero-avatar">
                <img src="/images/your-image.png" alt="Your Name" />
            </div>
            <h3>Aziz Ali</h3>
            <p class="role">PHP / Laravel Developer</p>
            <div class="hero-stats">
                <div class="stat"><div class="num">3+</div><div class="lbl">Years Exp.</div></div>
                <div class="stat"><div class="num">20+</div><div class="lbl">Projects Done</div></div>
                <div class="stat"><div class="num">15+</div><div class="lbl">Happy Clients</div></div>
                <div class="stat"><div class="num">100%</div><div class="lbl">On-time Delivery</div></div>
            </div>
            <div class="availability">Open to new opportunities</div>
        </div>
    </div>
</section>
</div>

{{-- ── ABOUT ─────────────────────────────────────────── --}}
<section id="about">
    <div class="about-inner">
        <div class="about-grid">
            <div class="about-img-wrap reveal-left">
                <div class="about-img">
                    <img src="/images/about-uzair.png" alt="Your Name" />
                </div>
                <div class="exp-badge">🏆 3+ Years of Experience</div>
            </div>
            <div class="about-text reveal-right">
                <p class="section-label about-me">About Me</p>
                <h2 class="section-title">Passionate PHP Developer from Pakistan</h2>
                <p>I'm a dedicated PHP & Laravel developer with 3+ years of experience building production-grade web applications. I specialize in backend development, RESTful APIs, and database architecture.</p>
                <p>I write clean, maintainable code following SOLID principles and design patterns. Whether it's a small business website or a complex enterprise system, I deliver quality solutions on time.</p>
                <div class="about-highlights">
                    <div class="highlight-item"><span class="dot"></span> Expert in Laravel, PHP 8+, and MySQL</div>
                    <div class="highlight-item"><span class="dot"></span> Strong understanding of MVC architecture & OOP</div>
                    <div class="highlight-item"><span class="dot"></span> Experience with REST APIs, Sanctum & Passport</div>
                    <div class="highlight-item"><span class="dot"></span> Familiar with Vue.js, Alpine.js & Livewire</div>
                    <div class="highlight-item"><span class="dot"></span> Git, Linux, Docker & CI/CD workflows</div>
                </div>
                <a href="my_Cv/Aziz_Ali_CV.pdf" title="My_Cv"  target="_blank" class="btn" style="margin-top:0.5rem;">Download CV ↓</a>
            </div>
        </div>
    </div>
</section>
<hr>

{{-- work results section --}}
<section id="work-results">
    <div class="section-wrap">

        <p class="section-label">My Work</p>
        <h2 class="section-title">Featured Work & Results</h2>
        <p class="section-sub">
            Real projects showcasing my problem-solving skills, development process, and results.
        </p>

        <div class="results-grid">

            <!-- PROJECT 1 -->
            <div class="result-card">
                <h3>🛒 Multi-Vendor E-Commerce Platform</h3>

                <div class="result-block">
                    <span>Problem</span>
                    <p>Needed a scalable system where multiple vendors could manage products, orders, and payments securely.</p>
                </div>

                <div class="result-block">
                    <span>Solution</span>
                    <p>Built a full Laravel-based marketplace with vendor dashboard, Stripe integration, and optimized database queries.</p>
                </div>

                <div class="result-block highlight">
                    <span>Result</span>
                    <p>Improved performance by 60% and created a fully functional marketplace system.</p>
                </div>

                <div class="result-tags">
                    <span>Laravel</span>
                    <span>MySQL</span>
                    <span>Stripe</span>
                </div>
            </div>

            <!-- PROJECT 2 -->
            <div class="result-card">
                <h3>📡 SaaS REST API Backend</h3>

                <div class="result-block">
                    <span>Problem</span>
                    <p>Required a secure and scalable API system for multi-tenant SaaS application.</p>
                </div>

                <div class="result-block">
                    <span>Solution</span>
                    <p>Developed REST API using Laravel Sanctum, implemented authentication, rate limiting, and role-based access.</p>
                </div>

                <div class="result-block highlight">
                    <span>Result</span>
                    <p>Delivered a high-performance API capable of handling thousands of requests efficiently.</p>
                </div>

                <div class="result-tags">
                    <span>Laravel</span>
                    <span>Sanctum</span>
                    <span>Redis</span>
                </div>
            </div>

            <!-- PROJECT 3 -->
            <div class="result-card">
                <h3>📋 Project Management System</h3>

                <div class="result-block">
                    <span>Problem</span>
                    <p>Teams needed a centralized system to manage tasks, deadlines, and communication.</p>
                </div>

                <div class="result-block">
                    <span>Solution</span>
                    <p>Created real-time task manager with team collaboration, file uploads, and notifications.</p>
                </div>

                <div class="result-block highlight">
                    <span>Result</span>
                    <p>Improved team productivity and streamlined workflow management.</p>
                </div>

                <div class="result-tags">
                    <span>Laravel</span>
                    <span>Vue.js</span>
                    <span>WebSockets</span>
                </div>
            </div>

        </div>

    </div>
</section>
<hr>
{{-- ── SKILLS ────────────────────────────────────────── --}}
<section id="skills">
    <div class="section-wrap">
        <p class="section-label reveal">What I Work With</p>
        <h2 class="section-title reveal d1">Technical Skills</h2>
        <p class="section-sub reveal d2">Technologies and tools I use to build reliable, high-performance applications.</p>

        <div class="skills-categories">
            <div class="skill-category reveal d1">
                <h4>Core — Backend</h4>
                <div class="skills-grid">
                    <div class="skill-pill primary-skill reveal-scale d1"><span class="si">🐘</span> PHP 8+</div>
                    <div class="skill-pill primary-skill reveal-scale d2"><span class="si">🔴</span> Laravel 10/11</div>
                    <div class="skill-pill reveal-scale d3"><span class="si">🔷</span> OOP & SOLID</div>
                    <div class="skill-pill reveal-scale d4"><span class="si">🔗</span> REST APIs</div>
                    <div class="skill-pill reveal-scale d5"><span class="si">🛡️</span> Sanctum / Passport</div>
                    <div class="skill-pill reveal-scale d6"><span class="si">📬</span> Laravel Queues</div>
                    <div class="skill-pill reveal-scale d1"><span class="si">📡</span> WebSockets / Echo</div>
                    <div class="skill-pill reveal-scale d2"><span class="si">🧪</span> PHPUnit / Pest</div>
                </div>
            </div>
            <div class="skill-category reveal d2">
                <h4>Database</h4>
                <div class="skills-grid">
                    <div class="skill-pill primary-skill reveal-scale d1"><span class="si">🗄️</span> MySQL</div>
                    <div class="skill-pill reveal-scale d2"><span class="si">🐘</span> PostgreSQL</div>
                    <div class="skill-pill reveal-scale d3"><span class="si">🔴</span> Redis</div>
                    <div class="skill-pill reveal-scale d4"><span class="si">📊</span> Eloquent ORM</div>
                    <div class="skill-pill reveal-scale d5"><span class="si">🔍</span> Query Optimization</div>
                </div>
            </div>
            <div class="skill-category reveal d3">
                <h4>Frontend & Tools</h4>
                <div class="skills-grid">
                    <div class="skill-pill reveal-scale d1"><span class="si">🌐</span> JavaScript / Alpine.js</div>
                    <div class="skill-pill reveal-scale d2"><span class="si">⚡</span> Livewire</div>
                    <div class="skill-pill reveal-scale d3"><span class="si">🎨</span> Tailwind CSS</div>
                    <div class="skill-pill reveal-scale d4"><span class="si">🔧</span> Git & GitHub</div>
                    <div class="skill-pill reveal-scale d5"><span class="si">🐳</span> Docker</div>
                    <div class="skill-pill reveal-scale d6"><span class="si">🐧</span> Linux / SSH</div>
                    <div class="skill-pill reveal-scale d1"><span class="si">☁️</span> AWS / DigitalOcean</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- video section  --}}

<section id="video-section">
    <div class="section-wrap">

        <p class="section-label reveal">Introduction</p>
        <h2 class="section-title reveal d1">A Quick Look At My Work</h2>
        <p class="section-sub reveal d2">
            Watch how I build scalable Laravel applications with clean architecture and modern UI.
        </p>

        <div class="video-card reveal d3">

            <video id="myVideo"
                   autoplay
                   muted
                   loop
                   playsinline
                   poster="/videos/video.mp4">

                <source src="/videos/video.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>

        </div>

        <div class="video-cta reveal d4">
            <a href="#contact" class="btn">Let’s Work Together →</a>
        </div>

    </div>
</section>
<hr>
{{-- ── EXPERIENCE ────────────────────────────────────── --}}
<section id="experience">
    <div class="section-wrap">
        <p class="section-label reveal">My Journey</p>
        <h2 class="section-title reveal d1">Work Experience</h2>
        <p class="section-sub reveal d2">A timeline of my professional experience and growth as a PHP developer.</p>

        <div class="timeline">
            <div class="timeline-item reveal d1">
                <div class="timeline-dot">💼</div>
                <div class="timeline-body">
                    <div class="period">Jan 2023 — Present</div>
                    <h3>Senior PHP / Laravel Developer</h3>
                    <p class="company">Company Name · Full-time · Lahore, Pakistan</p>
                    <ul>
                        <li>Architected and developed multi-tenant SaaS platform serving 5,000+ users</li>
                        <li>Built RESTful APIs consumed by mobile apps (iOS & Android)</li>
                        <li>Reduced query execution time by 60% through indexing and eager loading</li>
                        <li>Implemented CI/CD pipelines using GitHub Actions and Docker</li>
                    </ul>
                </div>
            </div>
            <div class="timeline-item reveal d2">
                <div class="timeline-dot">🚀</div>
                <div class="timeline-body">
                    <div class="period">Jun 2021 — Dec 2022</div>
                    <h3>PHP / Laravel Developer</h3>
                    <p class="company">Company Name · Full-time · Remote</p>
                    <ul>
                        <li>Developed e-commerce platforms with payment gateway integrations (Stripe, JazzCash)</li>
                        <li>Created admin dashboards with role-based access control (RBAC)</li>
                        <li>Maintained and upgraded legacy PHP codebases to Laravel</li>
                    </ul>
                </div>
            </div>
            <div class="timeline-item reveal d3">
                <div class="timeline-dot">🎓</div>
                <div class="timeline-body">
                    <div class="period">2020 — 2021</div>
                    <h3>Junior PHP Developer</h3>
                    <p class="company">Freelance · Self-employed</p>
                    <ul>
                        <li>Built custom WordPress plugins and PHP-based web applications</li>
                        <li>Delivered 10+ client projects on Fiverr and Upwork</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── PROJECTS ──────────────────────────────────────── --}}
<section id="projects">
    <div class="section-wrap">
        <p class="section-label reveal">My Work</p>
        <h2 class="section-title reveal d1">Featured Projects</h2>
        <p class="section-sub reveal d2">Real-world applications I've built — from SaaS platforms to REST APIs.</p>

        <div class="projects-grid">
            <div class="project-card reveal d1">
                <div class="project-banner" style="background: linear-gradient(135deg, #eff6ff, #dbeafe);"><span class="banner-icon">🛒</span></div>
                <div class="project-body">
                    <h3>Multi-Vendor E-Commerce Platform</h3>
                    <p>Full-featured marketplace with vendor management, Stripe payments, order tracking, and admin panel.</p>
                    <div class="tags"><span class="tag">Laravel 10</span><span class="tag">MySQL</span><span class="tag">Stripe</span><span class="tag">Livewire</span></div>
                    <div class="project-links"><a href="#"><span>↗ Live Demo</span></a><a href="#"><span>⌥ GitHub</span></a></div>
                </div>
            </div>
            <div class="project-card reveal d2">
                <div class="project-banner" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7);"><span class="banner-icon">📡</span></div>
                <div class="project-body">
                    <h3>REST API — SaaS Backend</h3>
                    <p>Scalable multi-tenant API with JWT auth, rate limiting, role-based permissions, and full test coverage.</p>
                    <div class="tags"><span class="tag">Laravel</span><span class="tag">Sanctum</span><span class="tag">Redis</span><span class="tag">PHPUnit</span></div>
                    <div class="project-links"><a href="#"><span>↗ Live Demo</span></a><a href="#"><span>⌥ GitHub</span></a></div>
                </div>
            </div>
            <div class="project-card reveal d3">
                <div class="project-banner" style="background: linear-gradient(135deg, #faf5ff, #ede9fe);"><span class="banner-icon">📋</span></div>
                <div class="project-body">
                    <h3>Project Management System</h3>
                    <p>Real-time task manager with teams, deadlines, file uploads, notifications, and activity logs.</p>
                    <div class="tags"><span class="tag">Laravel</span><span class="tag">Vue.js</span><span class="tag">WebSockets</span><span class="tag">MySQL</span></div>
                    <div class="project-links"><a href="#"><span>↗ Live Demo</span></a><a href="#"><span>⌥ GitHub</span></a></div>
                </div>
            </div>
            <div class="project-card reveal d4">
                <div class="project-banner" style="background: linear-gradient(135deg, #fff7ed, #fed7aa);"><span class="banner-icon">🏥</span></div>
                <div class="project-body">
                    <h3>Hospital Management System</h3>
                    <p>Patient records, appointment scheduling, billing, and doctor management with PDF report generation.</p>
                    <div class="tags"><span class="tag">Laravel</span><span class="tag">MySQL</span><span class="tag">DomPDF</span><span class="tag">Tailwind</span></div>
                    <div class="project-links"><a href="#"><span>↗ Live Demo</span></a><a href="#"><span>⌥ GitHub</span></a></div>
                </div>
            </div>
            <div class="project-card reveal d5">
                <div class="project-banner" style="background: linear-gradient(135deg, #fefce8, #fef08a);"><span class="banner-icon">💬</span></div>
                <div class="project-body">
                    <h3>Real-time Chat Application</h3>
                    <p>One-to-one and group chat with file sharing, read receipts, and push notifications.</p>
                    <div class="tags"><span class="tag">Laravel</span><span class="tag">Pusher</span><span class="tag">Alpine.js</span><span class="tag">MySQL</span></div>
                    <div class="project-links"><a href="#"><span>↗ Live Demo</span></a><a href="#"><span>⌥ GitHub</span></a></div>
                </div>
            </div>
            <div class="project-card reveal d6">
                <div class="project-banner" style="background: linear-gradient(135deg, #f0f9ff, #bae6fd);"><span class="banner-icon">📊</span></div>
                <div class="project-body">
                    <h3>Analytics & Reporting Dashboard</h3>
                    <p>Business intelligence dashboard with dynamic charts, scheduled reports, and CSV/PDF export.</p>
                    <div class="tags"><span class="tag">Laravel</span><span class="tag">Chart.js</span><span class="tag">Queues</span><span class="tag">Redis</span></div>
                    <div class="project-links"><a href="#"><span>↗ Live Demo</span></a><a href="#"><span>⌥ GitHub</span></a></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── CONTACT ───────────────────────────────────────── --}}
<section id="contact">
    <div class="section-wrap">
        <div class="contact-grid">
            <div class="contact-info reveal-left">
                <p class="section-label contact-me">Contact</p>
                <h2 class="section-title">Let's Build Something Together</h2>
                <p>Have a project in mind or looking for a PHP developer? I'm available for freelance work and full-time opportunities. Let's talk!</p>
                <div class="contact-links">
                    <a href="mailto:your@email.com" class="contact-link"><span class="ci">✉️</span> hellow.marketing.2@gmail.com</a>
                    <a href="tel:+923000000000" class="contact-link"><span class="ci">📱</span> +92 03014420829</a>
                    <a href="#" class="contact-link"><span class="ci"><img class="linkedin" src="images/linkedin.png" alt="LinkedIn"></span> linkedin.com/in/yourname</a>
                    <a href="#" class="contact-link"><span class="ci"><img class="github" src="images/github.png" alt=""></span> github.com/yourname</a>
                    <a href="#" class="contact-link"><span class="ci">📍</span> Lahore, Pakistan</a>
                </div>
            </div>
           
            <form class="contact-form">
    
    <h2 class="contact-me">Contact Me</h2>

    <div class="input-group">
        <input type="text" required>
        <label>Your Name</label>
    </div>

    <div class="input-group">
        <input type="email" required>
        <label>Your Email</label>
    </div>

    <div class="input-group">
        <input type="text">
        <label>Subject</label>
    </div>

    <div class="input-group">
        <textarea required></textarea>
        <label>Your Message</label>
    </div>

    <button type="submit">Send Message →</button>

</form>
        </div>
    </div>
</section>

{{-- ── FOOTER ────────────────────────────────────────── --}}
<footer class="footer">

    <div class="footer-container">

        <!-- Brand -->
        <div class="footer-section brand">
            <h2>Aziz Ali</h2>
            <p>
               Laravel Developer focused on building secure, fast and user-friendly web solutions for businesses and startups.
            </p>

            <div class="badges">
                <span>✔ 2+ Years Experience</span>
                <span>✔ 50+ Projects</span>
                <span>✔ Fast Delivery</span>
            </div>
        </div>

        <!-- Navigation -->
        <div class="footer-section">
            <h3>Navigation</h3>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="#about">About Me</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>

                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <!-- Services -->
        <div class="footer-section">
            <h3>My Services</h3>
            <ul>
                <li>Laravel Web Apps</li>
                <li>REST API Development</li>
                <li>Bug Fixing & Optimization</li>
                <li>Admin Panels</li>
                <li>Database Design</li>
            </ul>
        </div>

        <!-- Newsletter -->
        <div class="footer-section">
            <h3>Stay Updated</h3>
            <p>Subscribe for tips, updates & offers.</p>

            <form class="newsletter">
                <input type="email" placeholder="Enter your email">
                <button type="submit">Subscribe</button>
            </form>

            <div class="social-icons">
                <a href="https://github.com/hellowmarketing2-prog" target="_blank" title="GitHub" aria-label="GitHub">
                    <i class="fab fa-github"></i>
                </a>
                <a href="https://www.linkedin.com/in/aziz-ali-b5a8b11a/" target="_blank" title="LinkedIn" aria-label="LinkedIn">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="https://www.facebook.com/aziz.ali.7549" target="_blank" title="Facebook" aria-label="Facebook">
                    <i class="fab fa-facebook"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- Bottom -->
    <div class="footer-bottom">
        <p>
            Designed & Built by <strong>Aziz Ali</strong> using Laravel · 
            © {{ date('Y') }} All rights reserved.
        </p>
    </div>

    <!-- Back to Top -->
    <button id="topBtn">↑</button>

</footer>
{{-- this is for video section --}}
<script>
const video = document.getElementById("myVideo");

video.addEventListener("click", () => {
    video.muted = !video.muted;
});
</script>

{{-- this is for the rest of the interactive features like dark mode, hamburger menu, scroll to top button, nav progress bar, active link highlighting, nav pill movement, and typing effect in the hero section. --}}
<script>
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
</script>

</body>
</html>
<a href="https://wa.me/923014420829?text=Hi%20Aziz%20Ali%2C%20I%20visited%20your%20portfolio%20and%20want%20to%20hire%20you" 
   class="whatsapp-float" 
   target="_blank" 
   aria-label="Chat on WhatsApp">

    <i class="fab fa-whatsapp"></i>
</a>