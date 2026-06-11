<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- SEO Meta Tags -->
    <title>{{ $title ?? 'Kadıoğlu Dijital Group | Yeni Nesil Dijital Ekosistem' }}</title>
    <meta name="description" content="{{ $meta_description ?? 'Kadıoğlu Dijital Group; medya, teknoloji, yazılım, siber güvenlik, eğitim ve dijital platform markalarını bir araya getiren stratejik yapıdır.' }}">
    <meta name="author" content="Kadıoğlu Dijital Group">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Fonts (Outfit for Headers, Inter for Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles and Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Premium Glow Background Effect -->
    <div class="bg-glow" aria-hidden="true">
        <div class="glow-orb glow-orb-1"></div>
        <div class="glow-orb glow-orb-2"></div>
    </div>

    <!-- Header / Navigation -->
    <header id="main-header" class="site-header">
        <div class="container header-container">
            <a href="{{ route('home') }}" class="logo-link" id="nav-logo">
                <span class="logo-text">KADIOĞLU</span>
                <span class="logo-accent">DIJITAL GROUP</span>
                <span class="logo-dot"></span>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="desktop-nav" aria-label="Main Navigation">
                <ul class="nav-list">
                    <li><a href="{{ route('home') }}" class="{{ Route::currentRouteName() == 'home' ? 'active' : '' }}">Ana Sayfa</a></li>
                    <li><a href="{{ route('about') }}" class="{{ Route::currentRouteName() == 'about' ? 'active' : '' }}">Hakkımızda</a></li>
                    <li><a href="{{ route('ecosystem') }}" class="{{ Route::currentRouteName() == 'ecosystem' ? 'active' : '' }}">Ekosistem</a></li>
                    <li class="nav-dropdown-trigger">
                        <span class="dropdown-label">Faaliyet Alanları <svg class="chevron-icon" viewBox="0 0 24 24" width="16" height="16"><path fill="currentColor" d="M7 10l5 5 5-5z"/></svg></span>
                        <ul class="nav-dropdown">
                            <li><a href="{{ route('sectors.media') }}" class="{{ Route::currentRouteName() == 'sectors.media' ? 'active' : '' }}">Media & Experience</a></li>
                            <li><a href="{{ route('sectors.tech') }}" class="{{ Route::currentRouteName() == 'sectors.tech' ? 'active' : '' }}">Technology & Software</a></li>
                            <li><a href="{{ route('sectors.cyber') }}" class="{{ Route::currentRouteName() == 'sectors.cyber' ? 'active' : '' }}">Cyber Security & IT</a></li>
                            <li><a href="{{ route('sectors.education') }}" class="{{ Route::currentRouteName() == 'sectors.education' ? 'active' : '' }}">Education Platform</a></li>
                            <li><a href="{{ route('sectors.community') }}" class="{{ Route::currentRouteName() == 'sectors.community' ? 'active' : '' }}">Community & Platforms</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('careers') }}" class="{{ Route::currentRouteName() == 'careers' ? 'active' : '' }}">Kariyer</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <div class="status-beacon" style="margin-right: 15px;" id="network-status" title="Sistem durumu kararlı">
                    <span class="beacon-dot"></span>
                    <span style="font-size: 0.72rem; color: #4b5563;">SYS // STABLE</span>
                </div>
                <a href="{{ route('contact') }}" class="btn btn-primary btn-glow" id="cta-contact">İletişime Geç</a>
                <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Menüyü Aç/Kapat" aria-expanded="false">
                    <span class="bar bar-1"></span>
                    <span class="bar bar-2"></span>
                    <span class="bar bar-3"></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Menu Overlay -->
    <div class="mobile-nav-overlay" id="mobile-nav-overlay" aria-hidden="true">
        <div class="mobile-nav-container">
            <nav class="mobile-nav" aria-label="Mobile Navigation">
                <ul class="mobile-nav-list">
                    <li><a href="{{ route('home') }}" class="mobile-nav-link {{ Route::currentRouteName() == 'home' ? 'active' : '' }}">Ana Sayfa</a></li>
                    <li><a href="{{ route('about') }}" class="mobile-nav-link {{ Route::currentRouteName() == 'about' ? 'active' : '' }}">Hakkımızda</a></li>
                    <li><a href="{{ route('ecosystem') }}" class="mobile-nav-link {{ Route::currentRouteName() == 'ecosystem' ? 'active' : '' }}">Ekosistem</a></li>
                    <li class="mobile-submenu-header">Faaliyet Alanları</li>
                    <li><a href="{{ route('sectors.media') }}" class="mobile-nav-link submenu-link {{ Route::currentRouteName() == 'sectors.media' ? 'active' : '' }}">Media & Experience</a></li>
                    <li><a href="{{ route('sectors.tech') }}" class="mobile-nav-link submenu-link {{ Route::currentRouteName() == 'sectors.tech' ? 'active' : '' }}">Technology & Software</a></li>
                    <li><a href="{{ route('sectors.cyber') }}" class="mobile-nav-link submenu-link {{ Route::currentRouteName() == 'sectors.cyber' ? 'active' : '' }}">Cyber Security & IT</a></li>
                    <li><a href="{{ route('sectors.education') }}" class="mobile-nav-link submenu-link {{ Route::currentRouteName() == 'sectors.education' ? 'active' : '' }}">Education Platform</a></li>
                    <li><a href="{{ route('sectors.community') }}" class="mobile-nav-link submenu-link {{ Route::currentRouteName() == 'sectors.community' ? 'active' : '' }}">Community & Platforms</a></li>
                    <li><a href="{{ route('careers') }}" class="mobile-nav-link {{ Route::currentRouteName() == 'careers' ? 'active' : '' }}">Kariyer</a></li>
                    <li class="mobile-nav-cta">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-block btn-glow mobile-nav-close-trigger">İletişime Geç</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <main id="main-content" class="main-wrapper">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand-col">
                <a href="{{ route('home') }}" class="logo-link footer-logo">
                    <span class="logo-text">KADIOĞLU</span>
                    <span class="logo-accent">DIJITAL GROUP</span>
                </a>
                <p class="footer-description">
                    Medya, teknoloji, yazılım, siber güvenlik, eğitim ve dijital platformları tek bir ekosistemde birleştiren yeni nesil dijital grup yapılanması.
                </p>
                <div class="footer-socials">
                    <a href="#" class="social-icon" aria-label="LinkedIn"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg></a>
                    <a href="#" class="social-icon" aria-label="Twitter"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.52 8.52 0 0 1-5.3 1.83c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg></a>
                    <a href="#" class="social-icon" aria-label="Instagram"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6A3.6 3.6 0 0 0 16.4 4H7.6m8.4 2.25a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5M12 7.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9m0 2a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/></svg></a>
                </div>
            </div>

            <div class="footer-links-col">
                <h4 class="footer-title">Hızlı Menü</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Ana Sayfa</a></li>
                    <li><a href="{{ route('about') }}">Hakkımızda</a></li>
                    <li><a href="{{ route('ecosystem') }}">Ekosistemimiz</a></li>
                    <li><a href="{{ route('careers') }}">Kariyer</a></li>
                    <li><a href="{{ route('contact') }}">İletişim</a></li>
                </ul>
            </div>

            <div class="footer-links-col">
                <h4 class="footer-title">Sektörler & Markalar</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('sectors.media') }}">Media & Experience (Dioreal)</a></li>
                    <li><a href="{{ route('sectors.tech') }}">Technology & Software (X / Y)</a></li>
                    <li><a href="{{ route('sectors.cyber') }}">Cyber Security & IT (Xy)</a></li>
                    <li><a href="{{ route('sectors.education') }}">Education Platform (Nexera Academy)</a></li>
                    <li><a href="{{ route('sectors.community') }}">Community & Platforms (Silvermind)</a></li>
                </ul>
            </div>

            <div class="footer-contact-col">
                <h4 class="footer-title">İletişim Bilgileri</h4>
                <p class="footer-contact-info">
                    <strong>E-posta:</strong> info@kadioglugroup.com<br>
                    <strong>Telefon:</strong> +90 (212) 555 00 00<br>
                    <strong>Adres:</strong> Levent, Büyükdere Cd. No:190, Şişli/İstanbul, Türkiye
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-flex">
                <p class="copyright">&copy; {{ date('Y') }} Kadıoğlu Dijital Group. Tüm Hakları Saklıdır.</p>
                <div class="footer-bottom-links">
                    <a href="#">Gizlilik Politikası</a>
                    <a href="#">Kullanım Şartları</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification (for success/error messages) -->
    <div id="toast-container" class="toast-container" aria-live="polite" aria-atomic="true"></div>

</body>
</html>
