/**
 * Portofolio Muhammad Aulia — JavaScript Vanilla
 * Fitur: navbar mobile, scroll reveal, typing animation, skill bars, form dummy
 */

(function () {
    'use strict';

    // ========== Navbar: scroll effect & mobile menu ==========
    const header = document.getElementById('site-header');
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');

    function onScroll() {
        if (!header) return;
        if (window.scrollY > 20) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            const isOpen = navMenu.classList.toggle('is-open');
            navToggle.classList.toggle('is-open', isOpen);
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        // Tutup menu saat link diklik (mobile)
        navMenu.querySelectorAll('.navbar__link').forEach(function (link) {
            link.addEventListener('click', function () {
                navMenu.classList.remove('is-open');
                navToggle.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // ========== Smooth scroll untuk anchor internal ==========
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ========== Scroll reveal (Intersection Observer) ==========
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window && revealElements.length > 0) {
        const revealObserver = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.12,
            }
        );

        revealElements.forEach(function (el) {
            revealObserver.observe(el);
        });
    } else {
        // Fallback jika browser lama
        revealElements.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    // ========== Skill progress bars (animate saat terlihat) ==========
    const skillFills = document.querySelectorAll('.skill-card__fill');

    if ('IntersectionObserver' in window && skillFills.length > 0) {
        const barObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const fill = entry.target;
                        const level = fill.getAttribute('data-level') || '0';
                        fill.style.width = level + '%';
                    }
                });
            },
            { threshold: 0.5 }
        );

        skillFills.forEach(function (fill) {
            barObserver.observe(fill);
        });
    }

    // ========== Typing animation (halaman Home) ==========
    const typingData = window.portfolioTyping;

    if (typingData) {
        const nameEl = document.getElementById('typing-name');
        const lineEls = [
            document.getElementById('typing-line-1'),
            document.getElementById('typing-line-2'),
            document.getElementById('typing-line-3'),
        ].filter(Boolean);

        const typingSpeed = 55;
        const lineDelay = 400;

        function typeText(element, text, callback) {
            if (!element) {
                if (callback) callback();
                return;
            }

            let index = 0;
            element.textContent = '';

            function tick() {
                if (index < text.length) {
                    element.textContent += text.charAt(index);
                    index += 1;
                    setTimeout(tick, typingSpeed);
                } else if (callback) {
                    setTimeout(callback, lineDelay);
                }
            }

            tick();
        }

        function runTypingSequence() {
            typeText(nameEl, typingData.name, function () {
                let i = 0;

                function nextLine() {
                    if (i >= typingData.lines.length) return;
                    typeText(lineEls[i], typingData.lines[i], function () {
                        i += 1;
                        nextLine();
                    });
                }

                nextLine();
            });
        }

        // Mulai setelah halaman siap
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', runTypingSequence);
        } else {
            setTimeout(runTypingSequence, 300);
        }
    }

    // ========== Contact form dummy (tanpa backend) ==========
    const contactForm = document.getElementById('contact-form');
    const formFeedback = document.getElementById('form-feedback');

    if (contactForm && formFeedback) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const name = contactForm.querySelector('#name');
            const email = contactForm.querySelector('#email');
            const message = contactForm.querySelector('#message');

            formFeedback.hidden = false;
            formFeedback.classList.remove('is-error');

            if (!name.value.trim() || !email.value.trim() || !message.value.trim()) {
                formFeedback.textContent = 'Mohon lengkapi semua field.';
                formFeedback.classList.add('is-error');
                return;
            }

            if (!email.value.includes('@')) {
                formFeedback.textContent = 'Format email tidak valid.';
                formFeedback.classList.add('is-error');
                return;
            }

            formFeedback.textContent =
                'Pesan berhasil dikirim (simulasi). Terima kasih, ' + name.value.trim() + '!';
            contactForm.reset();
        });
    }

    // ========== Fade-in untuk terminal card ==========
    const terminalCard = document.getElementById('terminal-card');
    if (terminalCard) {
        terminalCard.classList.add('fade-in');
    }
})();
