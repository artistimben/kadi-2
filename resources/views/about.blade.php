@extends('layouts.app')

@section('content')

    <!-- Sector Hero Section -->
    <section class="sector-hero" style="--accent-rgb: 37, 99, 235;">
        <div class="sector-hero-glow"></div>
        <div class="container">
            <div class="sector-hero-content">
                <span class="section-tag" style="color: rgb(var(--accent-rgb));">Hakkımızda</span>
                <h1 class="sector-title">Geleceğin Dijital <br><span style="color: rgb(var(--accent-rgb));">Holding Yapılanması</span></h1>
                <p class="sector-tagline">
                    Kadıoğlu Dijital Group, dijital ekosistemin tüm gereksinimlerini tek bir stratejik şemsiye altında toplayarak küresel markalar oluşturan yeni nesil bir güç birliğidir.
                </p>
                <a href="#tarihce" class="btn btn-secondary">Kilometre Taşlarımızı İnceleyin</a>
            </div>
        </div>
    </section>

    <!-- Detailed Content / Mission -->
    <section class="section reveal-on-scroll">
        <div class="container">
            <div class="glass-panel purpose-box" style="text-align: left; padding: 50px;">
                <span class="section-tag">Kurumsal Vizyonumuz</span>
                <h2 class="purpose-lead" style="margin-bottom: 20px;">Birbirini Besleyen Teknolojik Güç</h2>
                <p style="margin-bottom: 20px; font-size: 1.1rem; line-height: 1.8;">
                    Kadıoğlu Dijital Group yalnızca bağımsız hizmet sunan markaların birleşimi değildir; her bir markanın diğerini beslediği, ortak veri ve altyapı sinerjisiyle çalışan entegre bir yapıdır. Medya gücümüz olan <strong>Dioreal</strong> ile ulaştığımız kitleleri, <strong>Nexera Academy</strong> eğitim platformunda teknolojiyle eğitiyor, <strong>Y Yazılım Ekibi</strong> ve <strong>X Altyapısı</strong> ile ürettiğimiz ürünleri bu kitlelerle buluşturuyoruz. Tüm bu operasyonları siber güvenlik markamız <strong>Xy</strong> ile koruma altına alırken, <strong>Silvermind</strong> ile de bu ekosistemin sürdürülebilir topluluklarını inşa ediyoruz.
                </p>
                <p style="font-size: 1.1rem; line-height: 1.8;">
                    Türkiye merkezli olarak başlayan bu dijital dönüşüm yolculuğumuz, küresel vizyonumuz ve ölçeklenebilir bulut çözümlerimizle sınırları aşmayı hedefler. Sektörleri birleştiren bütüncül bakış açımızla, iş ortaklarımızın ve kendi markalarımızın sürdürülebilir büyümesine öncülük ediyoruz.
                </p>
            </div>
        </div>
    </section>

    <!-- Timeline / Tarihçe -->
    <section class="section reveal-on-scroll" id="tarihce">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Tarihçe</span>
                <h2 class="section-title">Yolculuğumuz</h2>
                <p>Adım adım büyüyen ve entegre bir dijital holdinge dönüşen grubumuzun gelişim kronolojisi.</p>
            </div>

            <div class="glass-panel tech-container" style="padding: 50px;">
                <div class="plus-marker plus-tl">+</div>
                <div class="plus-marker plus-tr">+</div>
                <div class="plus-marker plus-bl">+</div>
                <div class="plus-marker plus-br">+</div>
                
                <!-- Custom Timeline Grid -->
                <div style="display: flex; flex-direction: column; gap: 40px; position: relative;">
                    <!-- Timeline Line -->
                    <div style="position: absolute; left: 16px; top: 10px; bottom: 10px; width: 1px; border-left: 2px dashed rgba(0, 0, 0, 0.08);" aria-hidden="true"></div>

                    <!-- Milestone 2020 -->
                    <div style="display: flex; gap: 30px; position: relative;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #ffffff; border: 1.5px solid hsl(var(--color-primary-hsl)); display: flex; align-items: center; justify-content: center; z-index: 2; flex-shrink: 0; box-shadow: var(--shadow-premium);">
                            <span class="beacon-dot"></span>
                        </div>
                        <div style="flex-grow: 1; border: 1px solid rgba(0,0,0,0.04); padding: 20px; border-radius: 8px; background: rgba(0,0,0,0.005);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                                <h3 style="font-size: 1.15rem; font-weight: 700; color: #09090b;">Kuruluş ve İlk Adımlar</h3>
                                <span class="mono-tag" style="font-size: 0.65rem;">[ REG // 2020 ]</span>
                            </div>
                            <p style="font-size: 0.9rem; color: #4b5563; line-height: 1.6;">Kadıoğlu Dijital'in temelleri atıldı. Medya ve deneyim odaklı yayıncılık markası <strong>Dioreal</strong> hayata geçirilerek sosyal medya yönetimi ve profesyonel fotoğraf/video prodüksiyon projelerine başlandı.</p>
                        </div>
                    </div>

                    <!-- Milestone 2022 -->
                    <div style="display: flex; gap: 30px; position: relative;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #ffffff; border: 1.5px solid hsl(var(--color-cyan-hsl)); display: flex; align-items: center; justify-content: center; z-index: 2; flex-shrink: 0; box-shadow: var(--shadow-premium);">
                            <span class="beacon-dot" style="background-color: hsl(var(--color-cyan-hsl));"></span>
                        </div>
                        <div style="flex-grow: 1; border: 1px solid rgba(0,0,0,0.04); padding: 20px; border-radius: 8px; background: rgba(0,0,0,0.005);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                                <h3 style="font-size: 1.15rem; font-weight: 700; color: #09090b;">Teknoloji ve Yazılım Entegrasyonu</h3>
                                <span class="mono-tag" style="font-size: 0.65rem; color: hsl(var(--color-cyan-hsl));">[ DEV // 2022 ]</span>
                            </div>
                            <p style="font-size: 0.9rem; color: #4b5563; line-height: 1.6;">Ölçeklenebilir SaaS platformları ve POS/CRM otomasyon sistemleri geliştirmek amacıyla <strong>Y Yazılım Ekibi</strong> kuruldu. Grubun tüm yazılımsal gücünü besleyen esnek <strong>X Altyapısı</strong> mimarisi tasarlanarak devreye alındı.</p>
                        </div>
                    </div>

                    <!-- Milestone 2024 -->
                    <div style="display: flex; gap: 30px; position: relative;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #ffffff; border: 1.5px solid hsl(var(--color-lime-hsl)); display: flex; align-items: center; justify-content: center; z-index: 2; flex-shrink: 0; box-shadow: var(--shadow-premium);">
                            <span class="beacon-dot" style="background-color: hsl(var(--color-lime-hsl));"></span>
                        </div>
                        <div style="flex-grow: 1; border: 1px solid rgba(0,0,0,0.04); padding: 20px; border-radius: 8px; background: rgba(0,0,0,0.005);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                                <h3 style="font-size: 1.15rem; font-weight: 700; color: #09090b;">Siber Güvenlik & Eğitim Dikey Büyümesi</h3>
                                <span class="mono-tag" style="font-size: 0.65rem; color: hsl(var(--color-lime-hsl));">[ SEC // 2024 ]</span>
                            </div>
                            <p style="font-size: 0.9rem; color: #4b5563; line-height: 1.6;">Siber güvenlik çözümleri sunan <strong>Xy</strong> markası faaliyete geçirildi. Hemen ardından, grubun yapay zeka, medya ve yazılım alanlarında nitelikli iş gücü yetiştirmesini sağlayan online akademi projesi <strong>Nexera Academy</strong> (nexeraacademy.com) kuruldu.</p>
                        </div>
                    </div>

                    <!-- Milestone 2026 -->
                    <div style="display: flex; gap: 30px; position: relative;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #ffffff; border: 1.5px solid hsl(var(--color-primary-hsl)); display: flex; align-items: center; justify-content: center; z-index: 2; flex-shrink: 0; box-shadow: var(--shadow-premium);">
                            <span class="beacon-dot"></span>
                        </div>
                        <div style="flex-grow: 1; border: 1px solid rgba(0,0,0,0.04); padding: 20px; border-radius: 8px; background: rgba(0,0,0,0.005);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                                <h3 style="font-size: 1.15rem; font-weight: 700; color: #09090b;">Yeni Nesil Entegre Dijital Grup Yapılanması</h3>
                                <span class="mono-tag" style="font-size: 0.65rem;">[ COM // 2026 ]</span>
                            </div>
                            <p style="font-size: 0.9rem; color: #4b5563; line-height: 1.6;">Sosyal topluluk ve sosyal fayda platformlarımızı bir araya getiren <strong>Silvermind</strong> markası ekosisteme katıldı. Kadıoğlu Dijital Group; medya, yazılım, güvenlik, eğitim ve toplulukları tek bir çatı altında birleştiren entegre holding yapılanmasını tamamlayarak küresel hedeflerine odaklandı.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Corporate Values -->
    <section class="section reveal-on-scroll">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Değerlerimiz</span>
                <h2 class="section-title">Bizi Yöneten İlkeler</h2>
                <p>Her bir kararımızda, projemizde ve markamızda bu temel kurumsal değerleri ön planda tutarız.</p>
            </div>

            <div class="features-grid">
                <div class="glass-panel feature-card" style="border-top: 4px solid hsl(var(--color-primary-hsl));">
                    <h3 style="margin-top: 10px;">Sürdürülebilir Büyüme</h3>
                    <p>Hızlı ve geçici başarılar yerine; planlı, altyapısı sağlam, çevreye ve topluma değer katan sürdürülebilir modeller tasarlıyoruz.</p>
                </div>

                <div class="glass-panel feature-card" style="border-top: 4px solid hsl(var(--color-cyan-hsl));">
                    <h3 style="margin-top: 10px;">Bütüncül Sinerji</h3>
                    <p>Grubumuzun her departmanı ve markası bir yapbozun parçası gibidir. Birlikte çalışarak tek başlarına üretebileceklerinden çok daha fazlasını üretirler.</p>
                </div>

                <div class="glass-panel feature-card" style="border-top: 4px solid hsl(var(--color-lime-hsl));">
                    <h3 style="margin-top: 10px;">Teknolojik İnovasyon</h3>
                    <p>Yapay zeka, bulut bilişim, yüksek kullanılabilirlikli cluster sunucular ve modern güvenlik protokolleriyle teknolojiyi en üst düzeyde kullanırız.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Circular Navigation Flow Banner -->
    <section class="section reveal-on-scroll" style="padding: 40px 0;">
        <div class="container">
            <a href="{{ route('ecosystem') }}" class="glass-panel" style="display: flex; justify-content: space-between; align-items: center; padding: 40px; text-decoration: none; border-left: 5px solid hsl(var(--color-primary-hsl));">
                <div>
                    <span class="section-tag" style="margin-bottom: 6px;">Sırada Ne Var?</span>
                    <h3 style="font-size: 1.8rem; font-weight: 700; color: hsl(var(--color-text-hsl));">Dijital Ekosistem ve Sinerji Akışı</h3>
                    <p style="margin-top: 6px;">Markalarımızın birbirlerini nasıl beslediğini ve veri akış diyagramını görün.</p>
                </div>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(0,0,0,0.08); color: hsl(var(--color-primary-hsl));">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

@endsection
