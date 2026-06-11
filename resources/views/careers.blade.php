@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 71, 85, 105;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <span class="section-tag" style="color: rgb(var(--accent-rgb));">KARİYER & KÜLTÜR</span>
                <h1 class="sector-title">Ekibimizin <br><span style="color: rgb(var(--accent-rgb));">Bir Parçası Olun</span></h1>
                <p class="sector-tagline">
                    Yapay zeka, bulut sistemler, yazılım ve dijital medya alanlarında yenilikçi projeler üreten dinamik ekiplerimizde kendinize yer bulun.
                </p>
                <a href="#acik-pozisyonlar" class="btn btn-secondary">Açık Pozisyonları İncele</a>
            </div>
        </div>
    </section>

    <!-- Work Culture Section -->
    <section class="section reveal-on-scroll">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Neden Kadıoğlu?</span>
                <h2 class="section-title">Çalışma Kültürümüz</h2>
                <p>Ekibimizin gelişimini, mutluluğunu ve yaratıcılığını destekleyen modern çalışma standartları sunuyoruz.</p>
            </div>

            <div class="features-grid">
                
                <div class="glass-panel feature-card">
                    <div class="feature-num">01</div>
                    <h3>Hibrit & Esnek Çalışma</h3>
                    <p>Çalışanlarımızın iş-yaşam dengesini gözetiyoruz. Projelerinize odaklanabilmeniz için hibrit ve esnek çalışma saatleri sunuyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">02</div>
                    <h3>Sürekli Eğitim & Akademi</h3>
                    <p><strong>Nexera Academy</strong> platformumuzdaki tüm eğitimlere ve dışarıdan alacağınız sertifikasyon programlarına tam destek sağlıyoruz.</p>
                </div>

                <div class="glass-panel feature-card">
                    <div class="feature-num">03</div>
                    <h3>Modern Teknoloji Stack</h3>
                    <p>Modası geçmiş araçlarla zaman kaybetmiyoruz. Yapay zeka entegrasyonları, modern frameworkler ve güncel altyapılarla çalışıyoruz.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Open Positions Section -->
    <section class="section reveal-on-scroll" id="acik-pozisyonlar">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Başvuru</span>
                <h2 class="section-title">Açık Pozisyonlar</h2>
                <p>Grubumuzun büyüyen ekosisteminde aşağıdaki roller için çalışma arkadaşları arıyoruz.</p>
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Position 1 -->
                <div class="glass-panel tech-container" style="display: flex; justify-content: space-between; align-items: center; padding: 30px; flex-wrap: wrap; gap: 20px;">
                    <div class="plus-marker plus-tl">+</div>
                    <div class="plus-marker plus-tr">+</div>
                    <div class="plus-marker plus-bl">+</div>
                    <div class="plus-marker plus-br">+</div>
                    <div>
                        <span class="mono-indicator" style="color: hsl(var(--color-primary-hsl)); border-color: rgba(37,99,235,0.15); background: rgba(37,99,235,0.03);">SYS // DEV // Y TEAM</span>
                        <h3 style="font-size: 1.3rem; margin-top: 12px; margin-bottom: 6px;">Senior Full Stack Developer (Laravel + Vue)</h3>
                        <p style="font-size: 0.9rem; color: #4b5563;">POS, CRM ve otomasyon platformlarımızın geliştirilmesinde aktif rol alacak tecrübeli yazılımcı.</p>
                    </div>
                    <a href="{{ route('contact') }}?pozisyon=fullstack" class="btn btn-secondary">Başvur</a>
                </div>

                <!-- Position 2 -->
                <div class="glass-panel tech-container" style="display: flex; justify-content: space-between; align-items: center; padding: 30px; flex-wrap: wrap; gap: 20px;">
                    <div class="plus-marker plus-tl">+</div>
                    <div class="plus-marker plus-tr">+</div>
                    <div class="plus-marker plus-bl">+</div>
                    <div class="plus-marker plus-br">+</div>
                    <div>
                        <span class="mono-indicator" style="color: #4b5563; border-color: rgba(71,85,105,0.15); background: rgba(71,85,105,0.03);">SYS // SEC // XY TEAM</span>
                        <h3 style="font-size: 1.3rem; margin-top: 12px; margin-bottom: 6px;">Siber Güvenlik Analisti / Sızma Testi Uzmanı</h3>
                        <p style="font-size: 0.9rem; color: #4b5563;">Web, mobil ve network altyapı güvenliğini sağlayacak, pentest operasyonlarını yürütecek güvenlik danışmanı.</p>
                    </div>
                    <a href="{{ route('contact') }}?pozisyon=security" class="btn btn-secondary">Başvur</a>
                </div>

                <!-- Position 3 -->
                <div class="glass-panel tech-container" style="display: flex; justify-content: space-between; align-items: center; padding: 30px; flex-wrap: wrap; gap: 20px;">
                    <div class="plus-marker plus-tl">+</div>
                    <div class="plus-marker plus-tr">+</div>
                    <div class="plus-marker plus-bl">+</div>
                    <div class="plus-marker plus-br">+</div>
                    <div>
                        <span class="mono-indicator" style="color: #4b5563; border-color: rgba(30,41,59,0.15); background: rgba(30,41,59,0.03);">SYS // MED // DIOREAL</span>
                        <h3 style="font-size: 1.3rem; margin-top: 12px; margin-bottom: 6px;">Kreatif Video Editörü & Yaratıcı Yönetmen</h3>
                        <p style="font-size: 0.9rem; color: #4b5563;">Sosyal medya ve destinasyon projelerimiz için sinematik video prodüksiyonu ve kurgu süreçlerini yönetecek kreatif zihin.</p>
                    </div>
                    <a href="{{ route('contact') }}?pozisyon=editor" class="btn btn-secondary">Başvur</a>
                </div>

            </div>
        </div>
    </section>

    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0;">
        <div class="container">
            <a href="{{ route('contact') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid hsl(var(--color-primary-hsl));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px;">Soru ve Cevaplar</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: #09090b;">İletişime Geçin & SSS</h3>
                    <p style="margin-top: 6px;">Merak ettiklerinizi öğrenin ve insan kaynakları birimimizle bağlantı kurun.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: hsl(var(--color-primary-hsl));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
