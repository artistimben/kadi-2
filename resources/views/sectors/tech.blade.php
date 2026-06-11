@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 71, 85, 105;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <span class="mono-tag" style="color: rgb(var(--accent-rgb));">[ SEC // TECH ]</span>
                    <div class="status-beacon">
                        <span class="beacon-dot"></span>
                        <span style="color: #4b5563; font-size: 0.65rem;">SYS // RUNNING</span>
                    </div>
                </div>
                <h1 class="sector-title">Geleceği İnşa Eden <br><span style="color: rgb(var(--accent-rgb));">Teknolojik Çözümler</span></h1>
                <p class="sector-tagline">
                    Modern SaaS platformları, gelişmiş otomasyon sistemleri, kurumsal CRM yazılımları ve özelleştirilmiş yazılım mimarileri ile işletmeleri dijital geleceğe hazırlıyoruz.
                </p>
                <a href="#detay-kesimi" class="btn btn-secondary">Teknoloji Çözümlerini Keşfet</a>
            </div>
        </div>
    </section>

    <!-- Detailed Features / Services -->
    <section class="section reveal-on-scroll" id="detay-kesimi" style="--accent-rgb: 71, 85, 105;">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag" style="color: rgb(var(--accent-rgb));">Neler Yapıyoruz?</span>
                <h2 class="section-title">Yazılım ve Teknoloji Portföyümüz</h2>
                <p>Güvenilir, ölçeklenebilir ve yüksek performanslı kod yapılarıyla dijital ürünlerinizi sıfırdan geliştiriyoruz.</p>
            </div>

            <div class="features-grid">
                
                <div class="glass-panel feature-card">
                    <div class="feature-num">01</div>
                    <h3>Web & Mobil Geliştirme</h3>
                    <p>Modern framework'ler ve performans odaklı dillerle, hem web tarayıcılarında hem de yerel iOS/Android platformlarında kusursuz çalışan uygulamalar geliştiriyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">02</div>
                    <h3>Kurumsal Otomasyon</h3>
                    <p>İş süreçlerinizi hızlandıracak, insan kaynaklı hataları minimize edecek ve verimliliği artıracak özel ERP ve iş takip otomasyonları inşa ediyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">03</div>
                    <h3>SaaS & Bulut Platformları</h3>
                    <p>Çok kiracılı (multi-tenant) mimariye sahip, ölçeklenebilir, abonelik tabanlı SaaS platformlarını sıfırdan bulut altyapısıyla tasarlayıp yayına alıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">04</div>
                    <h3>POS & QR Menü Çözümleri</h3>
                    <p>Restoran ve perakende işletmeleri için tasarlanmış yeni nesil bulut tabanlı POS sistemleri ve temassız QR menü sipariş yönetim sistemleri sunuyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">05</div>
                    <h3>CRM & Müşteri Yönetimi</h3>
                    <p>Satış süreçlerinizi, müşteri verilerinizi ve pazarlama kampanyalarınızı tek bir merkezi panel üzerinden takip edebileceğiniz özelleştirilmiş CRM yazılımları geliştiriyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">06</div>
                    <h3>API & Entegrasyon</h3>
                    <p>Farklı sistemler, ödeme geçitleri, e-ticaret altyapıları ve veritabanları arasında hızlı ve güvenli veri akışı sağlayan API ve entegrasyon çözümleri sunuyoruz.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Brand / Architecture Spotlight -->
    <section class="section reveal-on-scroll" style="--accent-rgb: 6, 182, 212;">
        <div class="container">
            <div class="glass-panel spotlight-panel">
                <div class="spotlight-content">
                    <span class="spotlight-label">GELIŞTIRME GÜCÜMÜZ</span>
                    <h2 class="spotlight-title">X Altyapısı & Y Yazılım Ekibi</h2>
                    <p class="spotlight-desc">
                        Teknolojik projelerimizin arkasında yatan güç, ölçeklenebilir ve modern <strong>X Altyapısı</strong> ile uzman mühendislerden oluşan <strong>Y Yazılım Ekibi</strong>'nin ortak sinerjisidir. En güncel kodlama standartları ve esnek çalışma metodolojileriyle dijital çözümleri hayata geçiriyoruz.
                    </p>
                    <div class="spotlight-list">
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>X Ölçeklenebilir Altyapı</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Y Uzman Yazılım Kadrosu</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Mikroservis Mimarisi</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Sürekli Entegrasyon (CI/CD)</span>
                        </div>
                    </div>
                </div>
                
                <div class="spotlight-visual" aria-hidden="true">
                    <div class="visual-outline"></div>
                    <div class="visual-outline-inner"></div>
                    <div class="visual-core">
                        <span>X / Y</span>
                        <small>SOFTWARE</small>
                    </div>
                </div>
            </div>
        </div>
    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0; --accent-rgb: 15, 23, 42;">
        <div class="container">
            <a href="{{ route('sectors.cyber') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid rgb(var(--accent-rgb));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px; color: rgb(var(--accent-rgb));">Sırada Ne Var?</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: #09090b;">Cyber Security & IT</h3>
                    <p style="margin-top: 6px;">Siber güvenlik danışmanlığı, sızma testleri, HA sistemleri ve Xy markasını inceleyin.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: rgb(var(--accent-rgb));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
