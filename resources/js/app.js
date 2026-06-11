/* -------------------------------------------------------------
   KADIOĞLU DİJİTAL GROUP - Core JavaScript
   Mobile Navigation, Scroll Observers, and AJAX Contact Handling
   ------------------------------------------------------------- */

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. MOBILE MENU TOGGLE
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileNavOverlay = document.getElementById('mobile-nav-overlay');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link, .mobile-nav-close-trigger');

    if (mobileMenuToggle && mobileNavOverlay) {
        mobileMenuToggle.addEventListener('click', () => {
            const isOpen = mobileNavOverlay.classList.toggle('open');
            mobileMenuToggle.setAttribute('aria-expanded', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        // Close menu on link click
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileNavOverlay.classList.remove('open');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });
    }

    // 2. HEADER SHRINK FALLBACK
    const header = document.getElementById('main-header');
    
    if (header) {
        const supportsScrollAnimation = CSS.supports('(animation-timeline: scroll())');
        
        if (!supportsScrollAnimation) {
            const handleScroll = () => {
                if (window.scrollY > 50) {
                    header.classList.add('shrink');
                } else {
                    header.classList.remove('shrink');
                }
            };
            
            window.addEventListener('scroll', handleScroll);
            handleScroll(); // Run once in case user loads page scrolled down
        }
    }

    // 3. REVEAL ON SCROLL FALLBACK
    const supportsViewTimeline = CSS.supports('(animation-timeline: view()) and (animation-range: entry)');
    const revealElements = document.querySelectorAll('.reveal-on-scroll');

    if (!supportsViewTimeline && revealElements.length > 0) {
        // Prepare elements with js-reveal class
        revealElements.forEach(el => {
            el.classList.add('js-reveal');
        });

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    // Stop observing once animated in
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px' // Trigger slightly before element is fully in view
        });

        revealElements.forEach(el => {
            revealObserver.observe(el);
        });
    }

    // 4. TOAST NOTIFICATION GENERATOR
    const toastContainer = document.getElementById('toast-container');

    const showToast = (title, message, type = 'success') => {
        if (!toastContainer) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const iconSvg = type === 'success' 
            ? `<svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2m-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>`
            : `<svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2m1 15h-2v-2h2v2m0-4h-2V7h2v6z"/></svg>`;

        toast.innerHTML = `
            <div class="toast-icon">${iconSvg}</div>
            <div class="toast-content">
                <div class="toast-title">${title}</div>
                <div class="toast-desc">${message}</div>
            </div>
            <button class="toast-close" aria-label="Kapat">&times;</button>
        `;

        toastContainer.appendChild(toast);

        // Close toast button trigger
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(20px)';
            setTimeout(() => toast.remove(), 300);
        });

        // Auto remove toast
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(20px)';
                setTimeout(() => toast.remove(), 300);
            }
        }, 5000);
    };

    // 5. AJAX CONTACT FORM SUBMISSION
    const contactForm = document.getElementById('iletisim-formu');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Clear previous errors
            const formGroups = contactForm.querySelectorAll('.form-group');
            formGroups.forEach(g => g.classList.remove('has-error'));
            const errorMessages = contactForm.querySelectorAll('.form-error');
            errorMessages.forEach(msg => msg.textContent = '');

            // Get form values
            const formData = new FormData(contactForm);
            const data = Object.fromEntries(formData.entries());
            
            // Basic clientside validation
            let hasErrors = false;
            
            if (!data.name || data.name.trim() === '') {
                showFieldError('name', 'Lütfen adınızı giriniz.');
                hasErrors = true;
            }
            if (!data.email || data.email.trim() === '') {
                showFieldError('email', 'Lütfen e-posta adresinizi giriniz.');
                hasErrors = true;
            } else if (!validateEmail(data.email)) {
                showFieldError('email', 'Lütfen geçerli bir e-posta adresi giriniz.');
                hasErrors = true;
            }
            if (!data.subject) {
                showFieldError('subject', 'Lütfen konu başlığı seçiniz.');
                hasErrors = true;
            }
            if (!data.message || data.message.trim().length < 10) {
                showFieldError('message', 'Mesajınız en az 10 karakter olmalıdır.');
                hasErrors = true;
            }

            if (hasErrors) {
                showToast('Hata', 'Lütfen form alanlarını kontrol edip tekrar deneyiniz.', 'error');
                return;
            }

            // Show submit loading status
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;
            submitBtn.textContent = 'Gönderiliyor...';
            submitBtn.disabled = true;

            try {
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    showToast('Başarılı', result.message, 'success');
                    contactForm.reset();
                } else {
                    // Handle server errors
                    if (result.errors) {
                        Object.keys(result.errors).forEach(key => {
                            showFieldError(key, result.errors[key][0]);
                        });
                        showToast('Hata', 'Form doğrulama hatası oluştu.', 'error');
                    } else {
                        showToast('Hata', result.message || 'Bir hata oluştu. Lütfen tekrar deneyiniz.', 'error');
                    }
                }
            } catch (err) {
                console.error(err);
                showToast('Hata', 'Sunucu ile bağlantı kurulamadı. Lütfen internetinizi kontrol ediniz.', 'error');
            } finally {
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
            }
        });

        function showFieldError(fieldName, message) {
            const inputElement = contactForm.querySelector(`[name="${fieldName}"]`);
            if (inputElement) {
                const group = inputElement.closest('.form-group');
                if (group) {
                    group.classList.add('has-error');
                    const errorDiv = group.querySelector('.form-error');
                    if (errorDiv) {
                        errorDiv.textContent = message;
                    }
                }
            }
        }

        function validateEmail(email) {
            const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(String(email).toLowerCase());
        }
    }

    // 6. INTERACTIVE ECOSYSTEM MAP PREVIEW HOVER
    const nodes = document.querySelectorAll('.hero-visual .node');
    if (nodes.length > 0) {
        nodes.forEach(node => {
            node.addEventListener('mouseenter', () => {
                // Pause rotation timeline when hovering a node to let users hover easily
                const globe = document.querySelector('.ecosystem-globe');
                if (globe) {
                    globe.style.animationPlayState = 'paused';
                }
            });
            
            node.addEventListener('mouseleave', () => {
                const globe = document.querySelector('.ecosystem-globe');
                if (globe) {
                    globe.style.animationPlayState = 'running';
                }
            });
        });
    }

});
