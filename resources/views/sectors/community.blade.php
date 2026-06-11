@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 30, 41, 59;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <span class="mono-tag" style="color: rgb(var(--accent-rgb));">[ SEC // COM ]</span>
                    <div class="status-beacon">
                        <span class="beacon-dot"></span>
                        <span style="color: #4b5563; font-size: 0.65rem;">SYS // ONLINE</span>
                    </div>
                </div>
                <h1 class="sector-title">Bağlar Kuran <br><span style="color: rgb(var(--accent-rgb));">Dijital Platformlar</span></h1>
                <p class="sector-tagline">
                    İnsanları ortak amaçlar, meslekler ve ilgi alanları etrafında birleştiren forumlar, özel topluluk ağları ve sosyal fayda odaklı dijital altyapılar geliştiriyoruz.
                </p>
                <a href="#detay-kesimi" class="btn btn-secondary">Topluluk Çözümlerini Keşfet</a>
            </div>
        </div>
    </section>

    <!-- Detailed Features / Services -->
    <section class="section reveal-on-scroll" id="detay-kesimi" style="--accent-rgb: 30, 41, 59;">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag" style="color: rgb(var(--accent-rgb));">Neler Yapıyoruz?</span>
                <h2 class="section-title">Dijital Topluluk Ekosistemimiz</h2>
                <p>Güvenli, etkileşimli ve ölçeklenebilir üyelik sistemleriyle kullanıcıları değer üreten topluluklara dönüştürüyoruz.</p>
            </div>

            <div class="features-grid">
                
                <div class="glass-panel feature-card">
                    <div class="feature-num">01</div>
                    <h3>Topluluk Platformları</h3>
                    <p>Fikir alışverişi, iş birliği ve bilgi paylaşımını teşvik eden, modern arayüzlü ve dinamik dijital forum altyapıları tasarlıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">02</div>
                    <h3>Sosyal Fayda Projeleri</h3>
                    <p>Toplumun farklı kesimlerine dokunan, yardımlaşma, bilgi erişimi ve dayanışmayı destekleyen sosyal fayda odaklı platformlar kuruyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">03</div>
                    <h3>Özel Hedef Kitle Ağları</h3>
                    <p>Belli meslek grupları, yaş grupları veya hobi toplulukları için özelleştirilmiş, kapalı devre sosyal networking çözümleri sunuyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">04</div>
                    <h3>Dijital Üyelik Altyapıları</h3>
                    <p>Kullanıcı profilleri, abonelik paketleri, özel yetkilendirme modelleri ve topluluk içi ödeme geçitlerini yöneten üyelik sistemleri kuruyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">05</div>
                    <h3>Emekli Kamu Platformları</h3>
                    <p>Emekli olmuş kamu görevlilerinin networking yapabilecekleri, yardımlaşabilecekleri ve sosyal hayatlarını sürdürebilecekleri niş platformlar inşa ediyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">06</div>
                    <h3>Gelişmiş Moderasyon</h3>
                    <p>Toplulukların güvenli kalmasını sağlayan otomatik içerik filtreleri, kullanıcı raporlama mekanizmaları ve rol atama altyapıları sunuyoruz.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Brand Spotlight -->
    <section class="section reveal-on-scroll" style="--accent-rgb: 139, 92, 246;">
        <div class="container">
            <div class="glass-panel spotlight-panel">
                <div class="spotlight-content">
                    <span class="spotlight-label">TOPLULUK MARKAMIZ</span>
                    <h2 class="spotlight-title">Silvermind</h2>
                    <p class="spotlight-desc">
                        <strong>Silvermind</strong>, Kadıoğlu Dijital Group'un dijital topluluk ve sosyal fayda vizyonunu temsil eden çatı markasıdır. İnsanların dijital ortamda verimli ve güvenli şekilde sosyalleşmelerini, mesleki deneyim paylaşmalarını ve dayanışma projeleri yürütmelerini koordine eder.
                    </p>
                    <div class="spotlight-list">
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Silvermind Sosyal Network</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Kamu & Emekli Portalları</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Sosyal Fayda Entegrasyonu</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Güvenli Forum Altyapısı</span>
                        </div>
                    </div>
                </div>
                
                <div class="spotlight-visual" aria-hidden="true">
                    <div class="visual-outline"></div>
                    <div class="visual-outline-inner"></div>
                    <div class="visual-core">
                        <span>Silvermind</span>
                        <small>PLATFORMS</small>
                    </div>
                </div>
            </div>
        </div>
    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0; --accent-rgb: 37, 99, 235;">
        <div class="container">
            <a href="{{ route('about') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid rgb(var(--accent-rgb));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px; color: rgb(var(--accent-rgb));">Sırada Ne Var?</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: #09090b;">Hakkımızda</h3>
                    <p style="margin-top: 6px;">Kadıoğlu Dijital Group kurumsal tarihçesini, değerlerini ve kilometre taşlarını inceleyin.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: rgb(var(--accent-rgb));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
