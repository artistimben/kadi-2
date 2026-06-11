@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 244, 63, 94;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <span class="section-tag" style="color: rgb(244, 63, 94);">İLETİŞİM</span>
                <h1 class="sector-title">Destek ve <br><span style="color: rgb(244, 63, 94);">Ortaklık Kanalları</span></h1>
                <p class="sector-tagline">
                    İşletmeniz için teknolojik, medyasal veya kurumsal taleplerinizle ilgili bizimle iletişime geçin. Uzman ekibimiz size en kısa sürede dönecektir.
                </p>
                <a href="#sss-kesimi" class="btn btn-secondary">Sıkça Sorulan Soruları Gör</a>
            </div>
        </div>
    </section>

    <!-- Main Contact Grid (Form & Details) -->
    <section class="section reveal-on-scroll">
        <div class="container contact-grid">
            
            <div class="contact-info-panel">
                <h3>Genel Merkez</h3>
                <p>Kadıoğlu Dijital Group holding yapılanması idari işler ve yönetim ofisi.</p>
                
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

            <!-- Form -->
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

    <!-- FAQ (Sıkça Sorulan Sorular) Accordion Section -->
    <section class="section reveal-on-scroll" id="sss-kesimi">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Destek</span>
                <h2 class="section-title">Sıkça Sorulan Sorular</h2>
                <p>Kadıoğlu Dijital Group ekosistemi ve markaları hakkında en çok merak edilen konular.</p>
            </div>

            <div class="glass-panel" style="padding: 40px; max-width: 800px; margin: 0 auto;">
                
                <!-- FAQ Item 1 -->
                <div class="faq-item" style="border-bottom: 1px solid rgba(0,0,0,0.06); padding: 20px 0;">
                    <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-weight: 600; font-size: 1.1rem; color: hsl(var(--color-text-hsl));">
                        <span>Kadıoğlu Dijital Group markalarıyla nasıl iş birliği yapabilirim?</span>
                        <span class="faq-chevron" style="transition: transform 0.3s;">&darr;</span>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; color: hsl(var(--color-text-muted-hsl)); font-size: 0.95rem; line-height: 1.6; margin-top: 0;">
                        <p style="padding-top: 10px;">Yukarıdaki iletişim formunu doldurarak ilgilendiğiniz sektörü (Medya, Yazılım, Siber Güvenlik vb.) belirtmeniz durumunda, ilgili markamızın (Dioreal, Xy, Nexera vb.) iş geliştirme birimi 24 saat içinde sizinle iletişime geçerek detayları paylaşacaktır.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item" style="border-bottom: 1px solid rgba(0,0,0,0.06); padding: 20px 0;">
                    <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-weight: 600; font-size: 1.1rem; color: hsl(var(--color-text-hsl));">
                        <span>Yazılım ve otomasyon talepleri için süreç nasıl ilerliyor?</span>
                        <span class="faq-chevron" style="transition: transform 0.3s;">&darr;</span>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; color: hsl(var(--color-text-muted-hsl)); font-size: 0.95rem; line-height: 1.6; margin-top: 0;">
                        <p style="padding-top: 10px;">Teknoloji & Yazılım departmanımız (Y Yazılım Ekibi), taleplerinizi aldıktan sonra analiz aşamasına geçer. Süreç, gereksinim analizi, tel kafes (wireframe) tasarımlar, geliştirme (X Altyapısı üzerinde), siber güvenlik testleri (Xy tarafından) ve son yayına alma adımlarını kapsayan anahtar teslim bir modelle ilerler.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item" style="border-bottom: 1px solid rgba(0,0,0,0.06); padding: 20px 0;">
                    <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-weight: 600; font-size: 1.1rem; color: hsl(var(--color-text-hsl));">
                        <span>Nexera Academy eğitim sertifikaları nerede geçerlidir?</span>
                        <span class="faq-chevron" style="transition: transform 0.3s;">&darr;</span>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; color: hsl(var(--color-text-muted-hsl)); font-size: 0.95rem; line-height: 1.6; margin-top: 0;">
                        <p style="padding-top: 10px;">Nexera Academy (nexeraacademy.com) eğitim platformumuz tarafından sağlanan başarı sertifikaları, endüstri standardında geçerliliğe sahiptir ve dijital olarak doğrulanabilir (blokzincir veya sorgulama koduyla). Özellikle teknoloji, yazılım ve dijital pazarlama alanındaki sertifikalarımız kurumsal iş ortaklarımız nezdinde referans kabul edilir.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item" style="border-bottom: 1px solid rgba(0,0,0,0.06); padding: 20px 0;">
                    <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-weight: 600; font-size: 1.1rem; color: hsl(var(--color-text-hsl));">
                        <span>Siber güvenlik sızma testleri (pentest) ne kadar sürer?</span>
                        <span class="faq-chevron" style="transition: transform 0.3s;">&darr;</span>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; color: hsl(var(--color-text-muted-hsl)); font-size: 0.95rem; line-height: 1.6; margin-top: 0;">
                        <p style="padding-top: 10px;">Siber Güvenlik markamız <strong>Xy</strong> tarafından gerçekleştirilen sızma testlerinin süresi, test edilecek sistemlerin büyüklüğüne (web sitesi sayısı, API endpoints, IP adresleri, sunucu adedi vb.) bağlı olarak değişir. Genellikle standart bir kurumsal altyapı testi 5 ila 15 iş günü arasında tamamlanarak raporlanır.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Inline Accordion JS Script for Contact Page -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const faqQuestions = document.querySelectorAll('.faq-question');
            faqQuestions.forEach(q => {
                q.addEventListener('click', () => {
                    const item = q.closest('.faq-item');
                    const answer = item.querySelector('.faq-answer');
                    const chevron = item.querySelector('.faq-chevron');
                    const isActive = item.classList.toggle('active');

                    if (isActive) {
                        answer.style.maxHeight = answer.scrollHeight + 'px';
                        chevron.style.transform = 'rotate(180deg)';
                    } else {
                        answer.style.maxHeight = '0px';
                        chevron.style.transform = 'rotate(0deg)';
                    }
                });
            });
            
            // Check for position applicant parameter from Careers page
            const urlParams = new URLSearchParams(window.location.search);
            const position = urlParams.get('pozisyon');
            const selectSubject = document.getElementById('subject');
            if (position && selectSubject) {
                if (position === 'fullstack') {
                    selectSubject.value = 'Yazılım Geliştirme & SaaS (X / Y)';
                } else if (position === 'security') {
                    selectSubject.value = 'Siber Güvenlik & IT (Xy)';
                } else if (position === 'editor') {
                    selectSubject.value = 'Medya & Prodüksiyon (Dioreal)';
                }
                // Trigger label float
                selectSubject.dispatchEvent(new Event('change'));
            }
        });
    </script>

@endsection
