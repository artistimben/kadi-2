@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 37, 99, 235;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <span class="mono-tag" style="color: rgb(var(--accent-rgb));">[ SEC // MEDIA ]</span>
                    <div class="status-beacon">
                        <span class="beacon-dot"></span>
                        <span style="color: #4b5563; font-size: 0.65rem;">SYS // RUNNING</span>
                    </div>
                </div>
                <h1 class="sector-title">Dijital Deneyim ve <br><span style="color: rgb(var(--accent-rgb));">Medya Stratejileri</span></h1>
                <p class="sector-tagline">
                    Sosyal medya yönetimi, dijital reklamcılık ve yaratıcı içerik üretimiyle markanızın hikayesini anlatıyor, hedef kitlenizle derin bağlar kuruyoruz.
                </p>
                <a href="#detay-kesimi" class="btn btn-secondary">Faaliyet Alanlarını Keşfet</a>
            </div>
        </div>
    </section>

    <!-- Detailed Features / Services -->
    <section class="section reveal-on-scroll" id="detay-kesimi" style="--accent-rgb: 37, 99, 235;">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag" style="color: rgb(var(--accent-rgb));">Neler Yapıyoruz?</span>
                <h2 class="section-title">Yaratıcı Çözümlerimiz</h2>
                <p>Hikaye anlatımını teknolojik inovasyon ile harmanlayarak, markanızı dijital dünyada öne çıkarıyoruz.</p>
            </div>

            <div class="features-grid">
                
                <div class="glass-panel feature-card">
                    <div class="feature-num">01</div>
                    <h3>Sosyal Medya & İçerik</h3>
                    <p>Etkileşimi yüksek içerik üretimi, profesyonel topluluk yönetimi ve planlı içerik takvimleri ile markanızın sesini güçlendiriyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">02</div>
                    <h3>Profesyonel Prodüksiyon</h3>
                    <p>Yüksek çözünürlüklü fotoğraf ve sinematik video prodüksiyonu ile markanızın hikayesini görsel bir şölene dönüştürüyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">03</div>
                    <h3>Influencer & Reklam</h3>
                    <p>Doğru hedef kitle analizleriyle yürüttüğümüz influencer iş birlikleri ve optimize edilmiş dijital reklam bütçeleriyle görünürlüğü artırıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">04</div>
                    <h3>Turizm & Yaşam Tarzı</h3>
                    <p>Destinasyon tanıtımları, turizm odaklı medya projeleri ve lifestyle editorial yayıncılık ile sektörel etkileşim oluşturuyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">05</div>
                    <h3>Etkinlik & Konumlandırma</h3>
                    <p>Marka konumlandırma danışmanlığı, lansmanlar, kurumsal event ve organizasyon yönetimleriyle prestijinizi güçlendiriyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">06</div>
                    <h3>Lifestyle Yayıncılık</h3>
                    <p>Yaşam tarzı, kültür ve trendleri takip eden editorial içerikler ve dijital dergiler üreterek geniş kitlelere ulaşıyoruz.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Brand Spotlight -->
    <section class="section reveal-on-scroll" style="--accent-rgb: 244, 63, 94;">
        <div class="container">
            <div class="glass-panel spotlight-panel">
                <div class="spotlight-content">
                    <span class="spotlight-label">AMBALAJ MARKAMIZ</span>
                    <h2 class="spotlight-title">Dioreal</h2>
                    <p class="spotlight-desc">
                        Dioreal, Kadıoğlu Dijital Group'un "Media & Experience" vizyonunun öncü markasıdır. Estetik algısı yüksek, kreatif odaklı ve dijital trendleri belirleyen yapısıyla, grubun tüm medya ve tanıtım projelerini koordine eder.
                    </p>
                    <div class="spotlight-list">
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Yaratıcı Fotoğrafçılık</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Lifestyle Projeleri</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Etkinlik Yönetimi</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Medya Planlama</span>
                        </div>
                    </div>
                </div>
                
                <div class="spotlight-visual" aria-hidden="true">
                    <div class="visual-outline"></div>
                    <div class="visual-outline-inner"></div>
                    <div class="visual-core">
                        <span>Dioreal</span>
                        <small>EXPERIENCE</small>
                    </div>
                </div>
            </div>
        </div>
    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0; --accent-rgb: 71, 85, 105;">
        <div class="container">
            <a href="{{ route('sectors.tech') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid rgb(var(--accent-rgb));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px; color: rgb(var(--accent-rgb));">Sırada Ne Var?</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: #09090b;">Technology & Software</h3>
                    <p style="margin-top: 6px;">CRM, SaaS ve kurumsal otomasyon çözümlerimizi ve X/Y yapılanmasını inceleyin.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: rgb(var(--accent-rgb));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
