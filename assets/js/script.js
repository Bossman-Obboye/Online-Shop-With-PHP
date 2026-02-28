/**
 * assets/js/script.js
 * ShopVault — Main JavaScript Module
 */

// =============================================
// MODULE: Page Loader
// =============================================
const Loader = {
    init() {
        window.addEventListener('load', () => {
            const loader = document.getElementById('page-loader');
            if (loader) {
                setTimeout(() => loader.classList.add('hidden'), 400);
            }
        });
    }
};

// =============================================
// MODULE: Dark Mode
// =============================================
const DarkMode = {
    init() {
        const html = document.documentElement;
        const toggle = document.getElementById('darkToggle');
        const stored = localStorage.getItem('theme') || 'light';

        html.setAttribute('data-theme', stored);

        if (toggle) {
            toggle.addEventListener('click', () => {
                const current = html.getAttribute('data-theme');
                const next = current === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
            });
        }
    }
};

// =============================================
// MODULE: Navbar Scroll Effect
// =============================================
const Navbar = {
    init() {
        const nav = document.getElementById('mainNavbar');
        if (!nav) return;

        const onScroll = () => {
            nav.classList.toggle('scrolled', window.scrollY > 30);
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }
};

// =============================================
// MODULE: AOS (Animate On Scroll)
// =============================================
const Animations = {
    init() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 700,
                easing: 'ease-out-cubic',
                once: true,
                offset: 60
            });
        }
    }
};

// =============================================
// MODULE: Ripple Effect on Buttons
// =============================================
const Ripple = {
    init() {
        document.querySelectorAll('.btn-submit, .btn-hero-primary, .btn-hero-secondary').forEach(btn => {
            btn.classList.add('ripple');
            btn.addEventListener('click', function (e) {
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                const el = document.createElement('span');
                el.classList.add('ripple-effect');
                el.style.cssText = `width:${size}px;height:${size}px;left:${x}px;top:${y}px`;
                this.appendChild(el);
                setTimeout(() => el.remove(), 700);
            });
        });
    }
};

// =============================================
// MODULE: Flash Message Auto-dismiss
// =============================================
const FlashMessages = {
    init() {
        const container = document.getElementById('flashContainer');
        if (!container) return;

        setTimeout(() => {
            container.querySelectorAll('.flash-msg').forEach(msg => {
                msg.style.transition = 'opacity 0.5s, transform 0.5s';
                msg.style.opacity   = '0';
                msg.style.transform = 'translateX(40px)';
                setTimeout(() => msg.remove(), 500);
            });
        }, 4500);
    }
};

// =============================================
// MODULE: Password Toggle Visibility
// =============================================
const PasswordToggle = {
    init() {
        document.querySelectorAll('.pwd-toggle').forEach(btn => {
            btn.addEventListener('click', function () {
                const target = document.getElementById(this.dataset.target);
                if (!target) return;
                const isPass = target.type === 'password';
                target.type = isPass ? 'text' : 'password';
                this.querySelector('i').className = isPass ? 'fas fa-eye-slash' : 'fas fa-eye';
            });
        });
    }
};

// =============================================
// MODULE: Password Strength Meter
// =============================================
const PasswordStrength = {
    levels: [
        { label: 'Very Weak', color: '#ef4444', width: '15%' },
        { label: 'Weak',      color: '#f97316', width: '35%' },
        { label: 'Fair',      color: '#eab308', width: '55%' },
        { label: 'Strong',    color: '#22c55e', width: '80%' },
        { label: 'Very Strong', color: '#10b981', width: '100%' }
    ],

    getScore(pwd) {
        let score = 0;
        if (pwd.length >= 8)  score++;
        if (pwd.length >= 12) score++;
        if (/[A-Z]/.test(pwd)) score++;
        if (/[0-9]/.test(pwd)) score++;
        if (/[^A-Za-z0-9]/.test(pwd)) score++;
        return Math.min(score, this.levels.length - 1);
    },

    init() {
        const pwdInput = document.getElementById('password');
        const bar   = document.querySelector('.pwd-strength-fill');
        const label = document.querySelector('.pwd-strength-text');
        if (!pwdInput || !bar || !label) return;

        pwdInput.addEventListener('input', () => {
            const val = pwdInput.value;
            if (val.length === 0) {
                bar.style.width = '0';
                label.textContent = '';
                return;
            }
            const level = this.levels[this.getScore(val)];
            bar.style.width      = level.width;
            bar.style.background = level.color;
            label.textContent    = level.label;
            label.style.color    = level.color;
        });
    }
};

// =============================================
// MODULE: Client-side Form Validation Visuals
// =============================================
const FormValidation = {
    init() {
        // Confirm password matching
        const confirmPwd = document.getElementById('confirm_password');
        const newPwd     = document.getElementById('password') || document.getElementById('new_password');
        const matchMsg   = document.getElementById('pwd-match-msg');

        if (confirmPwd && newPwd && matchMsg) {
            const check = () => {
                const match = confirmPwd.value === newPwd.value;
                confirmPwd.classList.toggle('is-invalid', confirmPwd.value.length > 0 && !match);
                confirmPwd.classList.toggle('is-valid',   confirmPwd.value.length > 0 &&  match);
                matchMsg.textContent = confirmPwd.value.length === 0 ? '' :
                    match ? '' : 'Passwords do not match';
                matchMsg.style.color = '#ef4444';
            };
            confirmPwd.addEventListener('input', check);
            newPwd.addEventListener('input', check);
        }

        // Email format
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', () => {
                const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value);
                emailInput.classList.toggle('is-invalid', emailInput.value.length > 0 && !valid);
                emailInput.classList.toggle('is-valid',   emailInput.value.length > 0 &&  valid);
            });
        }

        // Prevent double submit
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function () {
                const btn = this.querySelector('.btn-submit');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                }
            });
        });
    }
};

// =============================================
// MODULE: Smooth Scroll for Anchor Links
// =============================================
const SmoothScroll = {
    init() {
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (!target) return;
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    }
};

// =============================================
// BOOTSTRAP INIT
// =============================================
const BootstrapInit = {
    init() {
        // Tooltips
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el);
        });
    }
};

// =============================================
// APP ENTRY POINT
// =============================================
document.addEventListener('DOMContentLoaded', () => {
    DarkMode.init();       // First: apply theme before render
    Loader.init();
    Navbar.init();
    Animations.init();
    Ripple.init();
    FlashMessages.init();
    PasswordToggle.init();
    PasswordStrength.init();
    FormValidation.init();
    SmoothScroll.init();
    BootstrapInit.init();
});
