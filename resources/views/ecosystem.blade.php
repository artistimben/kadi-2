@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 6, 182, 212;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <span class="section-tag" style="color: rgb(6, 182, 212);">SİNERJİ DÖNGÜSÜ</span>
                <h1 class="sector-title">Kadıoğlu Dijital <br><span style="color: rgb(6, 182, 212);">Ekosistem Modeli</span></h1>
                <p class="sector-tagline">
                    Medya, yazılım, güvenlik, eğitim ve toplulukları tek bir kesintisiz döngüde birleştiren, Türkiye'nin en inovatif dijital holding altyapısı.
                </p>
                <a href="#dongu-kesimi" class="btn btn-secondary">Döngü Akışını İncele</a>
            </div>
        </div>
    </section>

    <!-- Visual Cycle Diagram Section -->
    <section class="section reveal-on-scroll" id="dongu-kesimi">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Entegrasyon Modeli</span>
                <h2 class="section-title">5 Sektör, Tek Sinerji Akışı</h2>
                <p>Her bir faaliyet kolumuz, zincirin bir halkası olarak sonraki sektörü besler ve bütünsel büyümeyi tetikler.</p>
            </div>

            <!-- Custom Ecosystem Flow Chart in CSS & Blade -->
            <div class="glass-panel tech-container" style="padding: 50px; overflow-x: auto;">
                <div class="plus-marker plus-tl">+</div>
                <div class="plus-marker plus-tr">+</div>
                <div class="plus-marker plus-bl">+</div>
                <div class="plus-marker plus-br">+</div>
                
                <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; align-items: start; position: relative; min-width: 800px;">
                    
                    <!-- Loop items (Media -> Tech -> Cyber -> Education -> Community) -->
                    <!-- 1. Media & Experience -->
                    <div style="text-align: center; border: 1px solid rgba(0, 0, 0, 0.05); padding: 20px 12px; border-radius: 8px; background: #ffffff;">
                        <span class="mono-tag" style="display: block; margin-bottom: 12px; font-size: 0.65rem;">SYS // MED</span>
                        <div style="width: 54px; height: 54px; border-radius: 8px; background: rgba(37, 99, 235, 0.04); border: 1px solid rgba(37, 99, 235, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; color: rgb(37, 99, 235); box-shadow: var(--shadow-premium);">
                            <svg viewBox="0 0 24 24" width="24" height="24"><path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.53c-.26-.81-1-1.4-1.9-1.4h-1v-3c0-.55-.45-1-1-1h-6v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.4z"/></svg>
                        </div>
                        <h4 style="font-size: 0.95rem; margin-bottom: 8px; font-weight: 700; color: #09090b;">1. Medya (Dioreal)</h4>
                        <p style="font-size: 0.8rem; line-height: 1.5; color: #6b7280; min-height: 60px;">Kitle erişimi, reklam gücü ve marka pazarlama desteği sağlar.</p>
                        <div class="mono-indicator" style="margin-top: 16px; font-size: 0.6rem; color: rgb(37, 99, 235); background: rgba(37, 99, 235, 0.03);">[ DATA_FLOW_1 ]</div>
                    </div>

                    <!-- 2. Technology & Software -->
                    <div style="text-align: center; border: 1px solid rgba(0, 0, 0, 0.05); padding: 20px 12px; border-radius: 8px; background: #ffffff;">
                        <span class="mono-tag" style="display: block; margin-bottom: 12px; font-size: 0.65rem;">SYS // DEV</span>
                        <div style="width: 54px; height: 54px; border-radius: 8px; background: rgba(71, 85, 105, 0.04); border: 1px solid rgba(71, 85, 105, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; color: rgb(71, 85, 105); box-shadow: var(--shadow-premium);">
                            <svg viewBox="0 0 24 24" width="24" height="24"><path fill="currentColor" d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
                        </div>
                        <h4 style="font-size: 0.95rem; margin-bottom: 8px; font-weight: 700; color: #09090b;">2. Yazılım (X / Y)</h4>
                        <p style="font-size: 0.8rem; line-height: 1.5; color: #6b7280; min-height: 60px;">Otomasyon, CRM, SaaS and dijital ürün altyapısı geliştirir.</p>
                        <div class="mono-indicator" style="margin-top: 16px; font-size: 0.6rem; color: rgb(71, 85, 105); background: rgba(71, 85, 105, 0.03);">[ DEV_PIPE ]</div>
                    </div>

                    <!-- 3. Cyber Security & IT -->
                    <div style="text-align: center; border: 1px solid rgba(0, 0, 0, 0.05); padding: 20px 12px; border-radius: 8px; background: #ffffff;">
                        <span class="mono-tag" style="display: block; margin-bottom: 12px; font-size: 0.65rem;">SYS // SEC</span>
                        <div style="width: 54px; height: 54px; border-radius: 8px; background: rgba(15, 23, 42, 0.04); border: 1px solid rgba(15, 23, 42, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; color: rgb(15, 23, 42); box-shadow: var(--shadow-premium);">
                            <svg viewBox="0 0 24 24" width="24" height="24"><path fill="currentColor" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 15l-4-4 1.41-1.41L11 13.17l5.59-5.59L18 9l-7 7z"/></svg>
                        </div>
                        <h4 style="font-size: 0.95rem; margin-bottom: 8px; font-weight: 700; color: #09090b;">3. Güvenlik (Xy)</h4>
                        <p style="font-size: 0.8rem; line-height: 1.5; color: #6b7280; min-height: 60px;">Cluster yönetimi, sunucu koruması ve sızma testleri sağlar.</p>
                        <div class="mono-indicator" style="margin-top: 16px; font-size: 0.6rem; color: rgb(15, 23, 42); background: rgba(15, 23, 42, 0.03);">[ SEC_TUNNEL ]</div>
                    </div>

                    <!-- 4. Education (Nexera Academy) -->
                    <div style="text-align: center; border: 1px solid rgba(0, 0, 0, 0.05); padding: 20px 12px; border-radius: 8px; background: #ffffff;">
                        <span class="mono-tag" style="display: block; margin-bottom: 12px; font-size: 0.65rem;">SYS // EDU</span>
                        <div style="width: 54px; height: 54px; border-radius: 8px; background: rgba(100, 116, 139, 0.04); border: 1px solid rgba(100, 116, 139, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; color: rgb(100, 116, 139); box-shadow: var(--shadow-premium);">
                            <svg viewBox="0 0 24 24" width="24" height="24"><path fill="currentColor" d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5.89 12.57L12 15.9l6.11-3.33L12 9.24l-6.11 3.33zM12 22a7 7 0 0 0 7-7h-2a5 5 0 1 1-10 0H5a7 7 0 0 0 7 7z"/></svg>
                        </div>
                        <h4 style="font-size: 0.95rem; margin-bottom: 8px; font-weight: 700; color: #09090b;">4. Eğitim (Nexera)</h4>
                        <p style="font-size: 0.8rem; line-height: 1.5; color: #6b7280; min-height: 60px;">Yazılımcılar ve nitelikli dijital medya uzmanları yetiştirir.</p>
                        <div class="mono-indicator" style="margin-top: 16px; font-size: 0.6rem; color: rgb(100, 116, 139); background: rgba(100, 116, 139, 0.03);">[ TALENT_API ]</div>
                    </div>

                    <!-- 5. Community & Platforms -->
                    <div style="text-align: center; border: 1px solid rgba(0, 0, 0, 0.05); padding: 20px 12px; border-radius: 8px; background: #ffffff;">
                        <span class="mono-tag" style="display: block; margin-bottom: 12px; font-size: 0.65rem;">SYS // COM</span>
                        <div style="width: 54px; height: 54px; border-radius: 8px; background: rgba(30, 41, 59, 0.04); border: 1px solid rgba(30, 41, 59, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; color: rgb(30, 41, 59); box-shadow: var(--shadow-premium);">
                            <svg viewBox="0 0 24 24" width="24" height="24"><path fill="currentColor" d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        </div>
                        <h4 style="font-size: 0.95rem; margin-bottom: 8px; font-weight: 700; color: #09090b;">5. Topluluk (Silvermind)</h4>
                        <p style="font-size: 0.8rem; line-height: 1.5; color: #6b7280; min-height: 60px;">Sosyal networkler ve aktif üye geri bildirim döngüleri sunar.</p>
                        <div class="mono-indicator" style="margin-top: 16px; font-size: 0.6rem; color: rgb(30, 41, 59); background: rgba(30, 41, 59, 0.03);">[ FEEDBACK_SYS ]</div>
                    </div>

                </div>
            </div>

            </div>
        </div>
    </section>

    <!-- Synergy Detailed Explanations -->
    <section class="section reveal-on-scroll">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Nasıl Entegre Oluyoruz?</span>
                <h2 class="section-title">Karşılıklı Değer Üretimi</h2>
                <p>Grubumuz altındaki veri, teknoloji ve kitle akışının detayları.</p>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                
                <div class="glass-panel" style="padding: 40px;">
                    <h3 style="font-size: 1.4rem; margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: hsl(var(--color-primary-hsl));"></span>
                        Medya &rarr; Yazılım &rarr; Güvenlik
                    </h3>
                    <p style="font-size: 1rem; line-height: 1.7;">
                        <strong>Dioreal</strong> ile ulaşılan milyonlarca kullanıcının dijital alışkanlıkları analiz edilerek, <strong>Y Yazılım Ekibi</strong> tarafından POS, QR menü, CRM ve otomasyon araçları geliştirilir. Geliştirilen bu uygulamaların ve kullanıcı verilerinin güvenliği ise 7/24 sızma testleri ve failover kümeleme sunucu sistemleriyle <strong>Xy</strong> tarafından koruma altına alınır.
                    </p>
                </div>

                <div class="glass-panel" style="padding: 40px;">
                    <h3 style="font-size: 1.4rem; margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: hsl(var(--color-cyan-hsl));"></span>
                        Güvenlik &rarr; Eğitim &rarr; Topluluk
                    </h3>
                    <p style="font-size: 1rem; line-height: 1.7;">
                        <strong>Xy</strong> markamızın siber güvenlik ve altyapı tecrübesi, <strong>Nexera Academy</strong> platformundaki yapay zeka ve teknoloji eğitimlerinin müfredatını besler. Bu akademiden sertifika alarak yetişen yeni nesil yazılımcılar ve analistler, <strong>Silvermind</strong> topluluk platformlarının moderasyonunu ve yönetimini üstlenerek organik bir kullanıcı ekosistemi kurarlar.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0;">
        <div class="container">
            <a href="{{ route('careers') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid hsl(var(--color-cyan-hsl));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px;">Bizimle Çalışın</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: hsl(var(--color-text-hsl));">Kariyer & Çalışma Kültürümüz</h3>
                    <p style="margin-top: 6px;">Ekibimize katılın ve bu teknolojik ekosistemin bir parçası olun.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: hsl(var(--color-cyan-hsl));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
