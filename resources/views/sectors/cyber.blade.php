@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 15, 23, 42;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <span class="mono-tag" style="color: rgb(var(--accent-rgb));">[ SEC // CYBER ]</span>
                    <div class="status-beacon">
                        <span class="beacon-dot"></span>
                        <span style="color: #4b5563; font-size: 0.65rem;">SYS // SECURED</span>
                    </div>
                </div>
                <h1 class="sector-title">Gelişmiş Siber Savunma <br><span style="color: rgb(var(--accent-rgb));">& Kesintisiz IT</span></h1>
                <p class="sector-tagline">
                    Siber güvenlik danışmanlığı, sızma testleri, yüksek kullanılabilirlikli (HA) cluster çözümleri ve proaktif izleme sistemleri ile dijital varlıklarınızı koruyoruz.
                </p>
                <a href="#detay-kesimi" class="btn btn-secondary">IT Güvenlik Çözümlerini Keşfet</a>
            </div>
        </div>
    </section>

    <!-- Detailed Features / Services -->
    <section class="section reveal-on-scroll" id="detay-kesimi" style="--accent-rgb: 15, 23, 42;">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag" style="color: rgb(var(--accent-rgb));">Neler Yapıyoruz?</span>
                <h2 class="section-title">Siber Güvenlik ve Altyapı Çözümlerimiz</h2>
                <p>Olası tehditleri önceden belirleyip engelleyen güvenlik sistemleri kuruyor ve sistemlerinizi 7/24 ayakta tutuyoruz.</p>
            </div>

            <div class="features-grid">
                
                <div class="glass-panel feature-card">
                    <div class="feature-num">01</div>
                    <h3>Siber Güvenlik Danışmanlığı</h3>
                    <p>Kurumunuzun dijital risklerini analiz ediyor, uluslararası standartlara uygun güvenlik politikaları ve savunma stratejileri oluşturuyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">02</div>
                    <h3>Penetrasyon (Sızma) Testleri</h3>
                    <p>Sistemlerinizi potansiyel saldırganların gözünden inceliyor, ağ, web ve mobil uygulama açıklarınızı tespit ederek kapatılmasını sağlıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">03</div>
                    <h3>Yüksek Kullanılabilirlik (HA)</h3>
                    <p>Hiçbir veri ve kesinti yaşamamanız için tasarlanmış, yedekli (failover) çalışan sunucu mimarileri ve cluster (kümeleme) sistemleri kuruyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">04</div>
                    <h3>Sunucu & Sistem Yönetimi</h3>
                    <p>Linux, Windows, bulut sunucu altyapılarınızın optimizasyonunu, güncellemesini, yedekleme politikalarını ve yönetim operasyonlarını üstleniyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">05</div>
                    <h3>Network & Ağ Güvenliği</h3>
                    <p>Güvenli ağ topolojileri tasarlıyor, firewall (güvenlik duvarı), VPN ve IDS/IPS sistemleriyle dış ağ tehditlerini engelliyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">06</div>
                    <h3>Güvenlik İzleme & Log</h3>
                    <p>Sistemlerinizdeki hareketleri 7/24 izleyen, anomali tespiti yapan proaktif SIEM ve log izleme mekanizmaları kuruyoruz.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Brand Spotlight -->
    <section class="section reveal-on-scroll" style="--accent-rgb: 34, 197, 94;">
        <div class="container">
            <div class="glass-panel spotlight-panel">
                <div class="spotlight-content">
                    <span class="spotlight-label">SİBER GÜVENLİK MARKAMIZ</span>
                    <h2 class="spotlight-title">Xy</h2>
                    <p class="spotlight-desc">
                        <strong>Xy</strong>, Kadıoğlu Dijital Group'un veri ve sistem güvenliğini sağlayan uzman siber güvenlik markasıdır. En karmaşık sızma testlerinden yüksek kullanılabilirlikli (HA) veri merkezi operasyonlarına kadar tüm IT süreçlerinde dijital kalkanınız olur.
                    </p>
                    <div class="spotlight-list">
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Xy Güvenlik Çözümleri</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Cluster & High Availability</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>7/24 SOC Proaktif İzleme</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Veri Kurtarma & Failover</span>
                        </div>
                    </div>
                </div>
                
                <div class="spotlight-visual" aria-hidden="true">
                    <div class="visual-outline"></div>
                    <div class="visual-outline-inner"></div>
                    <div class="visual-core">
                        <span>Xy</span>
                        <small>SECURITY</small>
                    </div>
                </div>
            </div>
        </div>
    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0; --accent-rgb: 100, 116, 139;">
        <div class="container">
            <a href="{{ route('sectors.education') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid rgb(var(--accent-rgb));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px; color: rgb(var(--accent-rgb));">Sırada Ne Var?</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: #09090b;">Education Platform</h3>
                    <p style="margin-top: 6px;">Online eğitim platformları, yapay zeka & yazılım eğitimleri ve Nexera Academy portalını inceleyin.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: rgb(var(--accent-rgb));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
