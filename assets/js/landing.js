/**
 * ============================================
 * FUTUREPATH - Landing Page JavaScript
 * Bulacan Polytechnic College
 * Connected to landing.css animations
 * Version: 1.1.0
 * ============================================
 */

(function() {
    'use strict';

    // ===========================
    // MOBILE NAVIGATION
    // ===========================
    function initMobileNav() {
        const navbar = document.querySelector('.navbar');
        const navLinks = document.querySelector('.nav-links');
        
        if (!navbar || !navLinks) return;

        // Create mobile menu button
        const menuBtn = document.createElement('button');
        menuBtn.className = 'mobile-menu-btn';
        menuBtn.setAttribute('aria-label', 'Toggle navigation menu');
        menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
        
        const loginBtn = navbar.querySelector('.login-btn');
        navbar.insertBefore(menuBtn, loginBtn);

        // Toggle menu
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = menuBtn.querySelector('i');
            icon.className = navLinks.classList.contains('active') 
                ? 'fa-solid fa-xmark' 
                : 'fa-solid fa-bars';
        });

        // Close on link click
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                menuBtn.querySelector('i').className = 'fa-solid fa-bars';
            });
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!navbar.contains(e.target) && navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
                menuBtn.querySelector('i').className = 'fa-solid fa-bars';
            }
        });
    }

    // ===========================
    // NAVBAR SCROLL EFFECT
    // ===========================
    function initNavbarScroll() {
        const header = document.querySelector('header');
        if (!header) return;

        let ticking = false;
        
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    if (window.scrollY > 80) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    // ===========================
    // SMOOTH SCROLL WITH PROGRESS BAR
    // ===========================
    function initSmoothScroll() {
        // Create scroll progress bar
        let progressBar = document.querySelector('.scroll-progress');
        if (!progressBar) {
            progressBar = document.createElement('div');
            progressBar.className = 'scroll-progress';
            document.body.appendChild(progressBar);
        }
        
        // Update progress bar on scroll
        window.addEventListener('scroll', () => {
            const winHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = (window.scrollY / winHeight) * 100;
            progressBar.style.width = progress + '%';
        });

        // Smooth scroll for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#' || targetId.length < 2) return;
                
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    
                    // Add click animation
                    this.classList.add('nav-clicked');
                    setTimeout(() => this.classList.remove('nav-clicked'), 300);
                    
                    // Get header height for offset
                    const header = document.querySelector('header');
                    const headerHeight = header && header.classList.contains('scrolled') 
                        ? header.offsetHeight 
                        : 0;
                    
                    const targetPos = target.offsetTop - headerHeight - 20;
                    const startPos = window.pageYOffset;
                    const distance = targetPos - startPos;
                    const duration = 1000; // 1 second smooth scroll
                    let startTime = null;
                    
                    // Custom smooth scroll with easing
                    function smoothScrollAnimation(currentTime) {
                        if (startTime === null) startTime = currentTime;
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        
                        // Ease-in-out cubic
                        const easing = progress < 0.5
                            ? 4 * progress * progress * progress
                            : 1 - Math.pow(-2 * progress + 2, 3) / 2;
                        
                        window.scrollTo(0, startPos + (distance * easing));
                        
                        if (progress < 1) {
                            requestAnimationFrame(smoothScrollAnimation);
                        } else {
                            // Highlight target section briefly
                            target.classList.add('section-highlight');
                            setTimeout(() => target.classList.remove('section-highlight'), 1500);
                        }
                    }
                    
                    requestAnimationFrame(smoothScrollAnimation);
                }
            });
        });
    }

    // ===========================
    // ACTIVE NAV LINK
    // ===========================
    function initActiveNavLink() {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-links a');
        
        if (sections.length === 0) return;

        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            const headerHeight = header ? header.offsetHeight : 0;
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop - headerHeight - 100;
                if (window.scrollY >= sectionTop) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + currentSection) {
                    link.classList.add('active');
                }
            });
        });
    }

    // ===========================
    // SCROLL ANIMATIONS
    // ===========================
    function initScrollAnimations() {
        const elements = document.querySelectorAll(
            '.feature-card, .degree-card, .step, .stat-card, .about-text, .about-image, .cta-content, .contact-container > div'
        );

        if (!('IntersectionObserver' in window)) {
            elements.forEach(el => el.classList.add('visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { 
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        });

        elements.forEach(el => {
            el.classList.add('animate-on-scroll');
            observer.observe(el);
        });
    }

    // ===========================
    // ANIMATED COUNTERS
    // ===========================
    function initCounters() {
        const counters = document.querySelectorAll('.stat-card h2');
        if (counters.length === 0) return;

        const animateCounter = (counter) => {
            const text = counter.textContent.trim();
            const target = parseInt(text.replace(/[^\d]/g, '')) || 0;
            const suffix = text.replace(/[\d]/g, '');
            const duration = 2000;
            const startTime = performance.now();

            const update = (currentTime) => {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(target * eased);
                
                counter.textContent = current + suffix;
                
                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    counter.textContent = target + suffix;
                }
            };
            
            requestAnimationFrame(update);
        };

        if (!('IntersectionObserver' in window)) {
            counters.forEach(animateCounter);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => observer.observe(counter));
    }

    // ===========================
    // CONTACT FORM
    // ===========================
    function initContactForm() {
        const form = document.getElementById('contactForm');
        if (!form) return;

        const messageBox = form.querySelector('.form-message');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const nameInput = form.querySelector('[name="name"]');
            const emailInput = form.querySelector('[name="email"]');
            const messageInput = form.querySelector('[name="message"]');
            
            const name = nameInput ? nameInput.value.trim() : '';
            const email = emailInput ? emailInput.value.trim() : '';
            const message = messageInput ? messageInput.value.trim() : '';
            
            if (!name || !email || !message) {
                showMessage('Please fill in all fields.', 'error');
                return;
            }
            
            if (!isValidEmail(email)) {
                showMessage('Please enter a valid email address.', 'error');
                return;
            }
            
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            try {
                await new Promise(resolve => setTimeout(resolve, 1500));
                showMessage('Thank you! Your message has been sent successfully.', 'success');
                form.reset();
            } catch (error) {
                showMessage('An error occurred. Please try again.', 'error');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        function showMessage(text, type) {
            if (!messageBox) return;
            messageBox.textContent = text;
            messageBox.className = 'form-message ' + type;
            messageBox.style.display = 'block';
            
            setTimeout(() => {
                messageBox.style.display = 'none';
            }, 5000);
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }
    }

    // ===========================
    // BACK TO TOP
    // ===========================
    function initBackToTop() {
        let btn = document.querySelector('.back-to-top');
        
        if (!btn) {
            btn = document.createElement('button');
            btn.className = 'back-to-top';
            btn.setAttribute('aria-label', 'Back to top');
            btn.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';
            document.body.appendChild(btn);
        }

        window.addEventListener('scroll', () => {
            btn.classList.toggle('show', window.scrollY > 500);
        });

        btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ===========================
    // PARALLAX EFFECT
    // ===========================
    function initParallax() {
        const hero = document.querySelector('.hero');
        if (!hero) return;

        // Only enable on desktop
        if (window.innerWidth < 768) return;

        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const scrolled = window.pageYOffset;
                    const rate = scrolled * 0.3;
                    hero.style.backgroundPosition = `center ${rate}px`;
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    // ===========================
    // RIPPLE EFFECT ON NAV CLICKS
    // ===========================
    function initRippleEffect() {
        const navLinks = document.querySelectorAll('.nav-links a, .mobile-menu-btn, .login-btn');
        
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // Don't apply ripple on regular links without href
                if (this.tagName === 'A' && !this.getAttribute('href')?.startsWith('#')) return;
                
                const ripple = document.createElement('span');
                ripple.className = 'ripple-effect';
                
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });
    }

    // ===========================
    // INITIALIZE
    // ===========================
    document.addEventListener('DOMContentLoaded', function() {
        initMobileNav();
        initNavbarScroll();
        initSmoothScroll();
        initActiveNavLink();
        initScrollAnimations();
        initCounters();
        initContactForm();
        initBackToTop();
        initParallax();          // ✅ FIXED (was initHeroParallax)
        initRippleEffect();
        
        console.log('%c🎓 FuturePath ', 'background:#2E7D32;color:#fff;padding:8px 16px;border-radius:5px;font-weight:bold;', 'Ready');
    });

})();
