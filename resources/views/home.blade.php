@extends('layouts.app')

@section('content')

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="hero-subtitle">YENİ NESİL DİJİTAL SİNERJİ</span>
                <h1 class="hero-title">Geleceğin Entegre <br><span class="text-gradient">Dijital Ekosistemi</span></h1>
                <p class="hero-description">
                    Kadıoğlu Dijital Group; medya, teknoloji, yazılım, siber güvenlik, eğitim ve topluluk platformlarını tek bir stratejik vizyon altında birleştiren yeni nesil bir dijital holding yapılanmasıdır.
                </p>
                <div class="hero-buttons">
                    <a href="#sektorler-kesimi" class="btn btn-primary btn-glow">Ekosistemi Keşfet</a>
                    <a href="#iletisim-kesimi" class="btn btn-secondary">Bizimle Görüşün</a>
                </div>
            </div>
            
            <div class="hero-visual" aria-hidden="true">
                <div class="ecosystem-globe">
                    <!-- Concentric tech rings & blueprints -->
                    <div class="globe-ring-2"></div>
                    <div class="globe-ring-3"></div>
                    <div class="globe-crosshair-h"></div>
                    <div class="globe-crosshair-v"></div>
                    <div class="globe-center"></div>
                    <!-- Nodes representing different sectors with customized labels & SVG icons inside -->
                    <a href="{{ route('sectors.media') }}" class="node node-1" title="Media & Experience">
                        <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.53c-.26-.81-1-1.4-1.9-1.4h-1v-3c0-.55-.45-1-1-1h-6v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.4z"/></svg>
                        <span class="node-label">SYS // MED</span>
                    </a>
                    <a href="{{ route('sectors.tech') }}" class="node node-2" title="Technology & Software">
                        <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
                        <span class="node-label">SYS // DEV</span>
                    </a>
                    <a href="{{ route('sectors.cyber') }}" class="node node-3" title="Cyber Security & IT">
                        <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 15l-4-4 1.41-1.41L11 13.17l5.59-5.59L18 9l-7 7z"/></svg>
                        <span class="node-label">SYS // SEC</span>
                    </a>
                    <a href="{{ route('sectors.education') }}" class="node node-4" title="Education Platform">
                        <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5.89 12.57L12 15.9l6.11-3.33L12 9.24l-6.11 3.33zM12 22a7 7 0 0 0 7-7h-2a5 5 0 1 1-10 0H5a7 7 0 0 0 7 7z"/></svg>
                        <span class="node-label">SYS // EDU</span>
                    </a>
                    <a href="{{ route('sectors.community') }}" class="node node-5" title="Community & Platforms">
                        <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        <span class="node-label">SYS // COM</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="scroll-indicator">
            <span>Kaydır</span>
            <div class="mouse-scroll"></div>
        </div>
    </section>

    <!-- Purpose / Misyon Section -->
    <section class="section reveal-on-scroll" id="amac-kesimi">
        <div class="container">
            <div class="glass-panel purpose-box">
                <span class="section-tag">Grup Amacı</span>
                <h2 class="purpose-lead">Sadece hizmet sunan bir yapı değil; yeni nesil dijital ekosistemler geliştiren çok yönlü bir vizyon.</h2>
                <p class="purpose-text">
                    Kadıoğlu Dijital Group; medya, teknoloji, yazılım, siber güvenlik, eğitim ve dijital platform alanlarında faaliyet gösteren markaları tek bir stratejik yapı altında bir araya getiren yeni nesil bir dijital grup yapılanmasıdır. Farklı sektörlerde faaliyet gösteren işletmelerin dijital dünyadaki görünürlüğünü, teknolojik altyapısını, marka değerini, güvenliğini ve sürdürülebilir büyümesini destekleyen bütüncül çözümler üretmeyi amaçlıyoruz. Kendi markalarımızı geliştirerek dijital projelere ve geleceğe yatırım yapıyoruz.
                </p>
            </div>
        </div>
    </section>

    <!-- Sectors (Faaliyet Kolları) Section -->
    <section class="section reveal-on-scroll" id="sektorler-kesimi">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Faaliyet Kolları</span>
                <h2 class="section-title">Uzmanlık ve İnovasyon Odakları</h2>
                <p>Grubumuz altındaki her bir yapılanma, kendi alanında lider standartları ve sürdürülebilir çözümleri üretmek için entegre çalışır.</p>
            </div>

            <div class="sectors-grid">
                
                <!-- 1. Media & Experience -->
                <div class="glass-panel sector-card card-media">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span class="mono-tag">[ SEC // 01 ]</span>
                        <div class="status-beacon">
                            <span class="beacon-dot"></span>
                            <span style="color: #4b5563; font-size: 0.65rem;">LIVE</span>
                        </div>
                    </div>
                    <div>
                        <div class="sector-icon">
                            <svg viewBox="0 0 24 24" width="30" height="30"><path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.53c-.26-.81-1-1.4-1.9-1.4h-1v-3c0-.55-.45-1-1-1h-6v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.4z"/></svg>
                        </div>
                        <div class="sector-info">
                            <h3>Media & Experience</h3>
                            <p>Sosyal medya yönetimi, profesyonel video & fotoğraf prodüksiyonu, dijital reklam ve influencer marketing projeleri.</p>
                        </div>
                    </div>
                    <div class="sector-footer">
                        <span class="brand-badge">Dioreal</span>
                        <a href="{{ route('sectors.media') }}" class="btn-link">Detaylar <svg viewBox="0 0 24 24" width="16" height="16"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                    </div>
                </div>

                <!-- 2. Technology & Software -->
                <div class="glass-panel sector-card card-tech">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span class="mono-tag">[ SEC // 02 ]</span>
                        <div class="status-beacon">
                            <span class="beacon-dot"></span>
                            <span style="color: #4b5563; font-size: 0.65rem;">STABLE</span>
                        </div>
                    </div>
                    <div>
                        <div class="sector-icon">
                            <svg viewBox="0 0 24 24" width="30" height="30"><path fill="currentColor" d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
                        </div>
                        <div class="sector-info">
                            <h3>Technology & Software</h3>
                            <p>CRM, SaaS, POS ve QR menü sistemleri, kurumsal otomasyon yazılımları ve özelleştirilmiş API entegrasyonları.</p>
                        </div>
                    </div>
                    <div class="sector-footer">
                        <span class="brand-badge">X & Y Team</span>
                        <a href="{{ route('sectors.tech') }}" class="btn-link">Detaylar <svg viewBox="0 0 24 24" width="16" height="16"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                    </div>
                </div>

                <!-- 3. Cyber Security & IT -->
                <div class="glass-panel sector-card card-cyber">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span class="mono-tag">[ SEC // 03 ]</span>
                        <div class="status-beacon">
                            <span class="beacon-dot"></span>
                            <span style="color: #4b5563; font-size: 0.65rem;">SECURED</span>
                        </div>
                    </div>
                    <div>
                        <div class="sector-icon">
                            <svg viewBox="0 0 24 24" width="30" height="30"><path fill="currentColor" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 15l-4-4 1.41-1.41L11 13.17l5.59-5.59L18 9l-7 7z"/></svg>
                        </div>
                        <div class="sector-info">
                            <h3>Cyber Security & IT</h3>
                            <p>Sızma testleri, siber güvenlik danışmanlığı, yüksek kullanılabilirlikli (HA) sunucu kümeleme ve cluster çözümleri.</p>
                        </div>
                    </div>
                    <div class="sector-footer">
                        <span class="brand-badge">Xy</span>
                        <a href="{{ route('sectors.cyber') }}" class="btn-link">Detaylar <svg viewBox="0 0 24 24" width="16" height="16"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                    </div>
                </div>

                <!-- 4. Education Platform -->
                <div class="glass-panel sector-card card-education">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span class="mono-tag">[ SEC // 04 ]</span>
                        <div class="status-beacon">
                            <span class="beacon-dot"></span>
                            <span style="color: #4b5563; font-size: 0.65rem;">ACTIVE</span>
                        </div>
                    </div>
                    <div>
                        <div class="sector-icon">
                            <svg viewBox="0 0 24 24" width="30" height="30"><path fill="currentColor" d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5.89 12.57L12 15.9l6.11-3.33L12 9.24l-6.11 3.33zM12 22a7 7 0 0 0 7-7h-2a5 5 0 1 1-10 0H5a7 7 0 0 0 7 7z"/></svg>
                        </div>
                        <div class="sector-info">
                            <h3>Education Platform</h3>
                            <p>Yapay zeka, teknoloji ve medya eğitimleri, sertifikasyon programları ve kurumsal webinar/workshop altyapıları.</p>
                        </div>
                    </div>
                    <div class="sector-footer">
                        <span class="brand-badge">Nexera Academy</span>
                        <a href="{{ route('sectors.education') }}" class="btn-link">Detaylar <svg viewBox="0 0 24 24" width="16" height="16"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                    </div>
                </div>

                <!-- 5. Community & Digital Platforms -->
                <div class="glass-panel sector-card card-community">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span class="mono-tag">[ SEC // 05 ]</span>
                        <div class="status-beacon">
                            <span class="beacon-dot"></span>
                            <span style="color: #4b5563; font-size: 0.65rem;">ONLINE</span>
                        </div>
                    </div>
                    <div>
                        <div class="sector-icon">
                            <svg viewBox="0 0 24 24" width="30" height="30"><path fill="currentColor" d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        </div>
                        <div class="sector-info">
                            <h3>Community & Platforms</h3>
                            <p>Dijital üyelik sistemleri, sosyal fayda odaklı platformlar, forum altyapıları ve emekli kamu networking projeleri.</p>
                        </div>
                    </div>
                    <div class="sector-footer">
                        <span class="brand-badge">Silvermind</span>
                        <a href="{{ route('sectors.community') }}" class="btn-link">Detaylar <svg viewBox="0 0 24 24" width="16" height="16"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Group Vision Section -->
    <section class="section reveal-on-scroll" id="vizyon-kesimi">
        <div class="container">
            <div class="glass-panel vision-banner">
                <div class="vision-left">
                    <span class="section-tag">Grup Vizyonu</span>
                    <h2 class="vision-title">Tek Sinerji, <br><span class="text-gradient">Küresel Etki</span></h2>
                    <p class="vision-lead">
                        Birbirinden bağımsız görünen medya, teknoloji, yazılım, güvenlik ve eğitim alanlarını tek bir entegre dijital ekosistem içerisinde birleştirmeyi hedefleriz.
                    </p>
                    <p>
                        Amacımız; Türkiye merkezli ancak global vizyona sahip, sürdürülebilir, ölçeklenebilir ve teknolojik olarak en üst düzey standartlarda dijital markalar oluşturmaktır.
                    </p>
                </div>
                
                <div class="vision-right">
                    <div class="vision-stat-grid">
                        <div class="stat-item">
                            <div class="stat-num">5</div>
                            <div class="stat-label">Stratejik Sektör</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-num">%100</div>
                            <div class="stat-label">Dijital Entegrasyon</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-num">HA</div>
                            <div class="stat-label">Sunucu Altyapısı</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-num">AI</div>
                            <div class="stat-label">Gelecek Vizyonu</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section reveal-on-scroll" id="iletisim-kesimi">
        <div class="container contact-grid">
            
            <div class="contact-info-panel">
                <span class="section-tag">İletişim</span>
                <h3>Sinerji Oluşturalım</h3>
                <p>Projeleriniz, yatırımlarınız veya teknolojik altyapı talepleriniz için Kadıoğlu Dijital Group uzmanlarıyla iletişime geçin.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>E-posta</h4>
                            <p>info@kadioglugroup.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Telefon</h4>
                            <p>+90 (212) 555 00 00</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Adres</h4>
                            <p>Levent, Büyükdere Cd. No:190, Şişli/İstanbul, Türkiye</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AJAX Handled Contact Form -->
            <div class="glass-panel contact-form-panel">
                <h3 class="form-title">İletişim Formu</h3>
                <form id="iletisim-formu" action="{{ route('contact.submit') }}" method="POST" novalidate>
                    @csrf
                    
                    <div class="form-group">
                        <input type="text" name="name" id="name" class="form-control" placeholder=" " required autocomplete="name">
                        <label for="name" class="form-label">Adınız Soyadınız</label>
                        <div class="form-error"></div>
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" id="email" class="form-control" placeholder=" " required autocomplete="email">
                        <label for="email" class="form-label">E-posta Adresiniz</label>
                        <div class="form-error"></div>
                    </div>

                    <div class="form-group">
                        <select name="subject" id="subject" class="form-control" required style="appearance: none;">
                            <option value="" disabled selected hidden></option>
                            <option value="Medya & Prodüksiyon (Dioreal)">Medya & Prodüksiyon (Dioreal)</option>
                            <option value="Yazılım Geliştirme & SaaS (X / Y)">Yazılım Geliştirme & SaaS (X / Y)</option>
                            <option value="Siber Güvenlik & IT (Xy)">Siber Güvenlik & IT (Xy)</option>
                            <option value="Eğitim & Nexera Academy">Eğitim & Nexera Academy</option>
                            <option value="Topluluk & Silvermind">Topluluk & Silvermind</option>
                            <option value="Genel Görüşme / Ortaklık">Genel Görüşme / Ortaklık</option>
                        </select>
                        <label for="subject" class="form-label">İlgi Alanınız / Konu</label>
                        <div class="form-error"></div>
                    </div>

                    <div class="form-group">
                        <textarea name="message" id="message" class="form-control" placeholder=" " required></textarea>
                        <label for="message" class="form-label">Mesajınız</label>
                        <div class="form-error"></div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-glow">Mesaj Gönder</button>
                </form>
            </div>
            
        </div>
    </section>

@endsection
