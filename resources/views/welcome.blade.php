<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simpul Code | Solusi Website & Infrastruktur Digital</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600|manrope:600,700,800&display=swap" rel="stylesheet" />

    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .logo-img { height: 120px; object-fit: contain; margin: -40px 0; }
        .lang-toggle { 
            background: none; border: 1px solid var(--border-color); color: var(--text-primary); 
            cursor: pointer; padding: 0.4rem 0.6rem; border-radius: 8px; display: flex; 
            align-items: center; justify-content: center; transition: all var(--transition-speed) ease; 
            font-weight: 600; font-size: 0.85rem; font-family: var(--font-body);
        }
        .lang-toggle:hover { border-color: var(--color-primary); color: var(--color-primary); }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container navbar-container">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Simpul Code" class="logo-img">
            </a>
            <div class="nav-links">
                <a href="{{ url('/') }}#home">{{ __('messages.nav_home') }}</a>
                <a href="{{ url('/') }}#services">{{ __('messages.nav_services') }}</a>
                <a href="{{ url('/') }}#portfolio">{{ __('messages.nav_portfolio') }}</a>
                <a href="{{ url('/') }}#footer">{{ __('messages.nav_contact') }}</a>
                
                <div style="display: flex; gap: 0.5rem; align-items: center;">
                    <a href="{{ route('switchLang', app()->getLocale() == 'id' ? 'en' : 'id') }}" class="lang-toggle" aria-label="Switch Language">
                        {{ app()->getLocale() == 'id' ? 'EN' : 'ID' }}
                    </a>
                    
                    <button class="theme-toggle" id="themeToggle" aria-label="Toggle Dark/Light Mode">
                        <svg id="themeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <!-- Default Sun Icon for Toggle -->
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Modern Aurora Global Background -->
    <div class="global-bg-elements">
        <div class="bg-glow glow-1"></div>
        <div class="bg-glow glow-2"></div>
        <div class="bg-glow glow-3"></div>
    </div>

    <!-- Hero Section -->
    <section class="hero-split" id="home">

        <div class="container hero-split-container">
            <div class="hero-content-left">
                <p class="hero-pretitle">Layanan Infrastruktur Digital Terpercaya</p>
                <h1 class="hero-title">
                    {{ __('messages.hero_title_1') }} 
                    <span>{{ __('messages.hero_title_2') }}</span>
                </h1>
                <p class="hero-subtitle">{!! __('messages.hero_subtitle') !!}</p>
                
                <ul class="hero-features">
                    <li>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Performa Tinggi & Scalable
                    </li>
                    <li>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Keamanan Server Terjamin
                    </li>
                    <li>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Dukungan Teknis 24/7
                    </li>
                </ul>

                <div class="hero-buttons" style="justify-content: flex-start;">
                    <a href="https://wa.me/1234567890" class="btn btn-primary">{{ __('messages.btn_consultation') }}</a>
                    <a href="#portfolio" class="btn btn-outline">{{ __('messages.btn_portfolio') }}</a>
                </div>
            </div>
            <div class="hero-image-right">
                <div class="hero-image-wrapper">
                    <img src="{{ asset('images/hero-tech-landscape.png') }}" alt="Developer Working">
                    
                    <!-- Floating Cards -->
                    <div class="floating-card card-1">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2DD4BF" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Website</span>
                    </div>
                    <div class="floating-card card-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2DD4BF" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>VPS</span>
                    </div>
                    <div class="floating-card card-3">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2DD4BF" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Cloud</span>
                    </div>
                    <div class="floating-card card-4">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2DD4BF" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>DevOps</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section" id="services">
        <div class="container">
            <h2 class="section-title">{{ __('messages.services_title') }}</h2>
            <p class="section-subtitle">{{ __('messages.services_subtitle') }}</p>
            
            <div class="services-grid">
                <!-- Website -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                    </div>
                    <h3 class="service-title">{{ __('messages.srv_web_title') }}</h3>
                    <p class="service-desc">{{ __('messages.srv_web_desc') }}</p>
                </div>
                <!-- Server -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect><rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="6" y1="18" x2="6.01" y2="18"></line></svg>
                    </div>
                    <h3 class="service-title">{{ __('messages.srv_svr_title') }}</h3>
                    <p class="service-desc">{{ __('messages.srv_svr_desc') }}</p>
                </div>
                <!-- DevOps -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    </div>
                    <h3 class="service-title">{{ __('messages.srv_dev_title') }}</h3>
                    <p class="service-desc">{{ __('messages.srv_dev_desc') }}</p>
                </div>
                <!-- Cloud -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path></svg>
                    </div>
                    <h3 class="service-title">{{ __('messages.srv_cld_title') }}</h3>
                    <p class="service-desc">{{ __('messages.srv_cld_desc') }}</p>
                </div>
                <!-- Monitoring -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h4l2-9 5 18 2-9h7"></path></svg>
                    </div>
                    <h3 class="service-title">{{ __('messages.srv_mon_title') }}</h3>
                    <p class="service-desc">{{ __('messages.srv_mon_desc') }}</p>
                </div>
                <!-- Maintenance -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                    </div>
                    <h3 class="service-title">{{ __('messages.srv_mtn_title') }}</h3>
                    <p class="service-desc">{{ __('messages.srv_mtn_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="section" id="portfolio" style="background-color: transparent;">
        <div class="container">
            <h2 class="section-title">{{ __('messages.port_title') }}</h2>
            <p class="section-subtitle">{{ __('messages.port_subtitle') }}</p>
            
            <div class="portfolio-grid">
                <!-- Port 1 -->
                <div class="portfolio-card">
                    <div class="portfolio-img" style="padding: 0;">
                        <img src="{{ asset('images/portfolio/port1.png') }}" alt="Sistem ERP Internal" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="portfolio-info">
                        <div class="portfolio-category">{{ __('messages.port_1_cat') }}</div>
                        <h3 class="portfolio-title">{{ __('messages.port_1_title') }}</h3>
                    </div>
                </div>
                <!-- Port 2 -->
                <div class="portfolio-card">
                    <div class="portfolio-img" style="padding: 0;">
                        <img src="{{ asset('images/portfolio/port2.png') }}" alt="Auto-Scaling E-Commerce" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="portfolio-info">
                        <div class="portfolio-category">{{ __('messages.port_2_cat') }}</div>
                        <h3 class="portfolio-title">{{ __('messages.port_2_title') }}</h3>
                    </div>
                </div>
                <!-- Port 3 -->
                <div class="portfolio-card">
                    <div class="portfolio-img" style="padding: 0;">
                        <img src="{{ asset('images/portfolio/port3.png') }}" alt="Migrasi On-Premise ke VPS" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="portfolio-info">
                        <div class="portfolio-category">{{ __('messages.port_3_cat') }}</div>
                        <h3 class="portfolio-title">{{ __('messages.port_3_title') }}</h3>
                    </div>
                </div>
                <!-- Port 4 -->
                <div class="portfolio-card">
                    <div class="portfolio-img" style="padding: 0;">
                        <img src="{{ asset('images/portfolio/port4.png') }}" alt="Website Agensi Kreatif" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="portfolio-info">
                        <div class="portfolio-category">{{ __('messages.port_4_cat') }}</div>
                        <h3 class="portfolio-title">{{ __('messages.port_4_title') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Simpul Code" class="logo-img">
                    </div>
                    <p class="footer-desc">{{ __('messages.footer_desc') }}</p>
                </div>
                <div>
                    <h4 class="footer-title">{{ __('messages.footer_srv') }}</h4>
                    <ul class="footer-links">
                        <li><a href="#">{{ __('messages.srv_web_title') }}</a></li>
                        <li><a href="#">{{ __('messages.srv_svr_title') }}</a></li>
                        <li><a href="#">{{ __('messages.srv_cld_title') }}</a></li>
                        <li><a href="#">{{ __('messages.srv_dev_title') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-title">{{ __('messages.footer_contact') }}</h4>
                    <ul class="footer-links">
                        <li><a href="mailto:simpullab@gmail.com">simpullab@gmail.com</a></li>
                        <li><a href="#">WhatsApp</a></li>
                        <li><a href="#">GitHub</a></li>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">LinkedIn</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; 2026 Simpul Code. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Script -->
    <script>
        // Navbar Scroll Effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Theme Toggle
        const themeToggleBtn = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        
        // Cek Local Storage atau OS preference
        const currentTheme = localStorage.getItem('theme') || 'dark'; // Default to dark
        document.documentElement.setAttribute('data-theme', currentTheme);
        updateIcon(currentTheme);

        themeToggleBtn.addEventListener('click', () => {
            const newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });

        function updateIcon(theme) {
            if (theme === 'dark') {
                themeIcon.innerHTML = '<circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>';
            } else {
                themeIcon.innerHTML = '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>';
            }
        }
    </script>
</body>
</html>
