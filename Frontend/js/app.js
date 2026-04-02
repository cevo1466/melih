// Frontend/js/app.js

document.addEventListener('alpine:init', () => {
    // Merkezi state yönetimi
    Alpine.store('app', {
        user: null,
        packages: [],
        schedules: [],
        loading: false,
        error: null,
        success: null,
        verifyEmail: '',
        apiBase: '../Backend/api/',

        init() {
            const storedUser = localStorage.getItem('zeta_user');
            if (storedUser) {
                this.user = JSON.parse(storedUser);
                if(window.location.pathname.includes('dashboard.html')) {
                    this.fetchDashboardData();
                }
            } else {
                if(window.location.pathname.includes('dashboard.html')) {
                    window.location.href = 'login.html';
                }
            }
        },

        initVerify() {
            const email = localStorage.getItem('zeta_verify_email');
            if (!email) {
                window.location.href = 'register.html';
                return;
            }
            this.verifyEmail = email;
        },

        async login(email, password) {
            this.loading = true;
            this.error = null;
            try {
                const response = await fetch(this.apiBase + 'login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await response.json();
                
                if (data.status === 'success') {
                    this.user = data.data;
                    localStorage.setItem('zeta_user', JSON.stringify(this.user));
                    window.location.href = 'dashboard.html';
                } else if (data.need_verification) {
                    localStorage.setItem('zeta_verify_email', data.email);
                    window.location.href = 'verify.html';
                } else {
                    this.error = data.message;
                }
            } catch (err) {
                this.error = 'Bağlantı hatası oluştu.';
            } finally {
                this.loading = false;
            }
        },

        logout() {
            this.user = null;
            localStorage.removeItem('zeta_user');
            window.location.href = 'index.html';
        },

        async register(full_name, email, password) {
            this.loading = true;
            this.error = null;
            try {
                const response = await fetch(this.apiBase + 'register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ full_name, email, password })
                });
                
                const data = await response.json();
                
                if (response.status === 201 || data.status === 'success') {
                    localStorage.setItem('zeta_verify_email', email);
                    window.location.href = 'verify.html';
                } else {
                    this.error = data.message;
                }
            } catch (err) {
                this.error = 'Bağlantı hatası oluştu. Lütfen tekrar deneyin.';
            } finally {
                this.loading = false;
            }
        },

        async verify(code) {
            this.loading = true;
            this.error = null;
            this.success = null;
            try {
                const response = await fetch(this.apiBase + 'verify_email.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: this.verifyEmail, code })
                });
                
                const data = await response.json();
                
                if (data.status === 'success') {
                    this.success = data.message;
                    localStorage.removeItem('zeta_verify_email');
                    setTimeout(() => {
                        window.location.href = 'login.html';
                    }, 2000);
                } else {
                    this.error = data.message;
                }
            } catch (err) {
                this.error = 'Doğrulama sırasında bağlantı hatası oluştu.';
            } finally {
                this.loading = false;
            }
        },

        async resendCode() {
            this.loading = true;
            this.error = null;
            this.success = null;
            try {
                const response = await fetch(this.apiBase + 'resend_code.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: this.verifyEmail })
                });
                const data = await response.json();
                if (data.status === 'success') {
                    this.success = data.message;
                } else {
                    this.error = data.message;
                }
            } catch (err) {
                this.error = 'Kod gönderilirken bağlantı hatası oluştu.';
            } finally {
                this.loading = false;
            }
        },

        async fetchDashboardData() {
            this.loading = true;
            try {
                // Fetch Packages
                const resPackages = await fetch(this.apiBase + 'user_data.php');
                const dataPackages = await resPackages.json();
                if(dataPackages.status === 'success') {
                    this.packages = dataPackages.data.packages;
                }

                // Fetch Schedule
                const resSchedule = await fetch(this.apiBase + 'schedule.php');
                const dataSchedule = await resSchedule.json();
                if(dataSchedule.status === 'success') {
                    this.schedules = dataSchedule.data;
                }
            } catch (err) {
                console.error("Dashboard veri çekme hatası", err);
            } finally {
                this.loading = false;
            }
        },

        contactViaWhatsApp(type, packageName = '') {
            if (!this.user) return;
            
            const phoneNumber = '905535580962'; // Zehra Hanım'ın işletme numarası
            let message = '';
            
            if (type === 'trial') {
                message = `Merhaba Zehra Hanım, Zeta Pilates sisteminize kaydoldum. İsmim ${this.user.full_name}. Ücretsiz deneme dersi randevusu oluşturmak istiyorum, uygun vaktiniz var mıdır?`;
            } else if (type === 'package') {
                message = `Merhaba Zehra Hanım, Zeta Pilates sisteminize kaydoldum. İsmim ${this.user.full_name}. '${packageName}' paketinizi satın almak / bilgi almak istiyorum. Yardımcı olabilir misiniz?`;
            }
            
            const encodedMessage = encodeURIComponent(message);
            window.open(`https://wa.me/${phoneNumber}?text=${encodedMessage}`, '_blank');
        }
    });
});

// GSAP Animasyonları
document.addEventListener("DOMContentLoaded", (event) => {
    // Sadece index sayfasında çalışacak animasyonlar
    if(document.querySelector('.hero-section')) {
        gsap.registerPlugin(ScrollTrigger);

        let ctx = gsap.context(() => {
            // Hero Parallax & Fade in
            const tl = gsap.timeline();
            
            tl.to(".reveal-hero", {
                y: 0,
                opacity: 1,
                visibility: "visible",
                duration: 1.2,
                stagger: 0.15,
                ease: "power3.out"
            });

            tl.to(".hero-img-1", {
                y: 0,
                opacity: 1,
                visibility: "visible",
                duration: 1.5,
                ease: "expo.out"
            }, "-=0.8");

            tl.to(".hero-img-2", {
                x: 0,
                opacity: 1,
                visibility: "visible",
                duration: 1.5,
                ease: "back.out(1.2)"
            }, "-=1.2");

            // Scroll Elementleri
            gsap.utils.toArray('.scroll-reveal').forEach(elem => {
                gsap.fromTo(elem, 
                    { y: 50, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 1,
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: elem,
                            start: "top 85%",
                            toggleActions: "play none none reverse"
                        }
                    }
                );
            });
        });

        // Cleanup function for memory management
        window.addEventListener("unload", () => {
            ctx.revert();
        });
    }
});
