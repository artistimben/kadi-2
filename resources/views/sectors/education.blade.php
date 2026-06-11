@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 100, 116, 139;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <span class="mono-tag" style="color: rgb(var(--accent-rgb));">[ SEC // EDU ]</span>
                    <div class="status-beacon">
                        <span class="beacon-dot"></span>
                        <span style="color: #4b5563; font-size: 0.65rem;">SYS // ACTIVE</span>
                    </div>
                </div>
                <h1 class="sector-title">Geleceğin Dijital <br><span style="color: rgb(var(--accent-rgb));">Eğitim Ekosistemi</span></h1>
                <p class="sector-tagline">
                    Yapay zeka, medya, yazılım ve dijital dönüşüm odaklı eğitim programlarımız, online sertifikasyon çözümlerimiz ve kurumsal workshop altyapılarımızla geleceği şekillendiriyoruz.
                </p>
                <a href="#detay-kesimi" class="btn btn-secondary">Eğitim Çözümlerini Keşfet</a>
            </div>
        </div>
    </section>

    <!-- Detailed Features / Services -->
    <section class="section reveal-on-scroll" id="detay-kesimi" style="--accent-rgb: 100, 116, 139;">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag" style="color: rgb(var(--accent-rgb));">Neler Yapıyoruz?</span>
                <h2 class="section-title">Yeni Nesil Eğitim Modelimiz</h2>
                <p>Teorik bilgiyi pratikle birleştiren, interaktif ve sonuç odaklı öğrenme yolları sunuyoruz.</p>
            </div>

            <div class="features-grid">
                
                <div class="glass-panel feature-card">
                    <div class="feature-num">01</div>
                    <h3>Online Eğitim Platformları</h3>
                    <p>Her yerden, her zaman erişilebilir, modern video oynatma ve ders yönetim (LMS) sistemlerine sahip dijital öğrenim alanları tasarlıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">02</div>
                    <h3>Teknoloji & Yazılım</h3>
                    <p>Yazılım geliştirme, veritabanı yönetimi ve modern web teknolojileri üzerine uzman eğitmenler eşliğinde derinlemesine müfredatlar hazırlıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">03</div>
                    <h3>Yapay Zeka & Medya</h3>
                    <p>Prompt mühendisliği, üretken yapay zeka araçları, dijital içerik üretimi ve yeni nesil medya trendlerini kapsayan eğitim programları sunuyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">04</div>
                    <h3>Sertifikasyon Programları</h3>
                    <p>Eğitimlerini başarıyla tamamlayan katılımcıların uzmanlıklarını tescilleyen, endüstri standartlarında geçerli sertifikasyon altyapıları sunuyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">05</div>
                    <h3>Kurumsal Eğitimler</h3>
                    <p>Şirketlerin dijital dönüşüm süreçlerini hızlandıracak, çalışanların yetkinliklerini güncelleyecek kurumsal gelişim paketleri hazırlıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">06</div>
                    <h3>Webinar & Workshop</h3>
                    <p>Sektör liderlerini ve öğrencileri bir araya getiren canlı dijital seminerler, interaktif workshoplar ve soru-cevap organizasyonları yürütüyoruz.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Brand Spotlight -->
    <section class="section reveal-on-scroll" style="--accent-rgb: 249, 115, 22;">
        <div class="container">
            <div class="glass-panel spotlight-panel">
                <div class="spotlight-content">
                    <span class="spotlight-label">ONLINE AKADEMİMİZ</span>
                    <h2 class="spotlight-title">Nexera Academy</h2>
                    <p class="spotlight-desc">
                        <strong>Nexera Academy</strong> (nexeraacademy.com), Kadıoğlu Dijital Group'un eğitim alanındaki amiral gemisidir. Bireysel ve kurumsal düzeyde teknolojik gelişim eğitimlerini, modern uzaktan eğitim metodolojileriyle bir araya getiren küresel bir öğrenme platformudur.
                    </p>
                    <div class="spotlight-list">
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>E-öğrenim LMS Platformu</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>AI Destekli Müfredat</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Uluslararası Sertifika</span>
                        </div>
                        <div class="spotlight-list-item">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Canlı Sektör Webinar\'ları</span>
                        </div>
                    </div>
                </div>
                
                <div class="spotlight-visual" aria-hidden="true">
                    <div class="visual-outline"></div>
                    <div class="visual-outline-inner"></div>
                    <div class="visual-core">
                        <span>Nexera</span>
                        <small>ACADEMY</small>
                    </div>
                </div>
            </div>
        </div>
    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0; --accent-rgb: 30, 41, 59;">
        <div class="container">
            <a href="{{ route('sectors.community') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid rgb(var(--accent-rgb));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px; color: rgb(var(--accent-rgb));">Sırada Ne Var?</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: #09090b;">Community & Digital Platforms</h3>
                    <p style="margin-top: 6px;">Sosyal topluluk platformları, forumlar ve Silvermind markasını inceleyin.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: rgb(var(--accent-rgb));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
