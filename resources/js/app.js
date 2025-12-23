import './bootstrap';

/**
 * LIBRES - Theme, Animation & Device Controller
 * Handles theme switching, animations, device detection, and UI interactions
 */

// ==================== DEVICE DETECTOR ====================
const DeviceDetector = {
    init() {
        this.detectDevice();
        this.applyDeviceClasses();
        window.addEventListener('resize', () => this.applyDeviceClasses());
    },

    getDeviceInfo() {
        const ua = navigator.userAgent;
        return {
            isMobile: /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(ua),
            isTablet: /iPad|Android/i.test(ua) && !/Mobile/i.test(ua),
            isDesktop: !/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(ua),
            isIOS: /iPad|iPhone|iPod/.test(ua),
            isAndroid: /Android/.test(ua),
            isWindows: /Windows/.test(ua),
            isMac: /Macintosh/.test(ua),
            isLinux: /Linux/.test(ua) && !/Android/.test(ua),
            isTouchDevice: 'ontouchstart' in window || navigator.maxTouchPoints > 0,
            screenWidth: window.innerWidth,
            screenHeight: window.innerHeight
        };
    },

    detectDevice() {
        this.device = this.getDeviceInfo();
        return this.device;
    },

    applyDeviceClasses() {
        const html = document.documentElement;
        const device = this.detectDevice();

        // Remove previous classes
        html.classList.remove('is-mobile', 'is-tablet', 'is-desktop', 'is-ios', 'is-android', 'is-windows', 'is-mac', 'is-touch');

        // Apply device type
        if (device.isMobile) html.classList.add('is-mobile');
        if (device.isTablet) html.classList.add('is-tablet');
        if (device.isDesktop) html.classList.add('is-desktop');

        // Apply OS
        if (device.isIOS) html.classList.add('is-ios');
        if (device.isAndroid) html.classList.add('is-android');
        if (device.isWindows) html.classList.add('is-windows');
        if (device.isMac) html.classList.add('is-mac');

        // Touch support
        if (device.isTouchDevice) html.classList.add('is-touch');

        // Breakpoint classes
        html.classList.remove('bp-xs', 'bp-sm', 'bp-md', 'bp-lg', 'bp-xl');
        if (device.screenWidth < 480) html.classList.add('bp-xs');
        else if (device.screenWidth < 640) html.classList.add('bp-sm');
        else if (device.screenWidth < 768) html.classList.add('bp-md');
        else if (device.screenWidth < 1024) html.classList.add('bp-lg');
        else html.classList.add('bp-xl');
    },

    isMobile() { return this.device?.isMobile || false; },
    isTablet() { return this.device?.isTablet || false; },
    isDesktop() { return this.device?.isDesktop || false; },
    isIOS() { return this.device?.isIOS || false; },
    isAndroid() { return this.device?.isAndroid || false; }
};

// ==================== THEME MANAGEMENT ====================
const ThemeManager = {
    STORAGE_KEY: 'libres-theme',

    init() {
        this.applyInitialTheme();
        this.bindThemeToggle();
        this.watchSystemPreference();
    },

    applyInitialTheme() {
        const html = document.documentElement;
        const savedTheme = localStorage.getItem(this.STORAGE_KEY);
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (savedTheme) {
            html.setAttribute('data-theme', savedTheme);
        } else if (systemPrefersDark) {
            html.setAttribute('data-theme', 'dark');
        } else {
            html.setAttribute('data-theme', 'light');
        }
    },

    bindThemeToggle() {
        const toggles = document.querySelectorAll('#themeToggle, .theme-toggle');
        toggles.forEach(toggle => {
            toggle.addEventListener('click', () => this.toggle());
        });
    },

    toggle() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        // Add transition class for smooth animation
        html.classList.add('theme-transition');
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem(this.STORAGE_KEY, newTheme);

        // Remove transition class after animation completes
        setTimeout(() => html.classList.remove('theme-transition'), 500);
    },

    watchSystemPreference() {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem(this.STORAGE_KEY)) {
                document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light');
            }
        });
    }
};

// ==================== ANIMATION CONTROLLER ====================
const AnimationController = {
    init() {
        this.observeElements();
        this.initScrollAnimations();
    },

    observeElements() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.animate-on-scroll').forEach((el) => observer.observe(el));
    },

    initScrollAnimations() {
        const navbar = document.querySelector('.navbar, .feed-header');
        if (!navbar) return;

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }, { passive: true });
    }
};

// ==================== MODAL MANAGER ====================
const ModalManager = {
    init() {
        this.bindTriggers();
        this.bindClose();
    },

    bindTriggers() {
        document.querySelectorAll('[data-modal-target]').forEach((trigger) => {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                this.open(trigger.dataset.modalTarget);
            });
        });
    },

    bindClose() {
        document.querySelectorAll('.modal-close, [data-modal-close]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const modal = btn.closest('.modal-backdrop');
                if (modal) this.close(modal.id);
            });
        });

        document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
            backdrop.addEventListener('click', (e) => {
                if (e.target === backdrop) this.close(backdrop.id);
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const active = document.querySelector('.modal-backdrop.active');
                if (active) this.close(active.id);
            }
        });
    },

    open(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        document.body.style.overflow = 'hidden';
        modal.classList.add('active');
    },

    close(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
};

// ==================== ALERT MANAGER ====================
const AlertManager = {
    init() {
        document.querySelectorAll('.alert').forEach((alert) => {
            setTimeout(() => this.hide(alert), 5000);
            const closeBtn = alert.querySelector('.alert-close');
            if (closeBtn) closeBtn.addEventListener('click', () => this.hide(alert));
        });
    },

    hide(alert) {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';
        setTimeout(() => alert.remove(), 300);
    },

    show(message, type = 'success') {
        const icons = {
            success: '<path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            error: '<path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            warning: '<path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
            info: '<path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
        };

        const alert = document.createElement('div');
        alert.className = `alert alert-${type} animate-fade-in-down`;
        alert.style.cssText = 'position:fixed;top:80px;right:20px;z-index:2001;max-width:400px;';
        alert.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">${icons[type] || icons.success}</svg>
            <span>${message}</span>
            <button class="alert-close" style="margin-left:auto;background:none;border:none;cursor:pointer;color:inherit;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        `;

        document.body.appendChild(alert);
        setTimeout(() => this.hide(alert), 5000);
        alert.querySelector('.alert-close').addEventListener('click', () => this.hide(alert));
    }
};

// ==================== LIKE SYSTEM ====================
const LikeSystem = {
    init() {
        document.querySelectorAll('.like-btn, .dislike-btn').forEach((btn) => {
            btn.addEventListener('click', (e) => this.handleClick(e, btn));
        });
    },

    handleClick(e, btn) {
        e.preventDefault();
        const form = btn.closest('form');
        if (!form) return;

        btn.classList.add('animate-scale-in');
        setTimeout(() => btn.classList.remove('animate-scale-in'), 300);

        const isLike = btn.classList.contains('like-btn');
        const countSpan = btn.querySelector('.count');

        if (btn.classList.contains('active')) {
            btn.classList.remove('active');
            if (countSpan) countSpan.textContent = Math.max(0, parseInt(countSpan.textContent) - 1);
        } else {
            btn.classList.add('active');
            if (countSpan) countSpan.textContent = parseInt(countSpan.textContent) + 1;

            const sibling = btn.parentElement.querySelector(isLike ? '.dislike-btn' : '.like-btn');
            if (sibling?.classList.contains('active')) {
                sibling.classList.remove('active');
                const sibCount = sibling.querySelector('.count');
                if (sibCount) sibCount.textContent = Math.max(0, parseInt(sibCount.textContent) - 1);
            }
        }

        form.submit();
    }
};

// ==================== FORM VALIDATION ====================
const FormValidation = {
    init() {
        document.querySelectorAll('form[data-validate]').forEach((form) => {
            form.addEventListener('submit', (e) => this.handleSubmit(e, form));
        });
    },

    handleSubmit(e, form) {
        let valid = true;
        form.querySelectorAll('[required]').forEach((field) => {
            if (!field.value.trim()) {
                valid = false;
                field.style.borderColor = 'var(--danger)';
            } else {
                field.style.borderColor = '';
            }
        });
        if (!valid) e.preventDefault();
    }
};

// ==================== IMAGE PREVIEW ====================
const ImagePreview = {
    init() {
        document.querySelectorAll('input[type="file"][accept*="image"]').forEach((input) => {
            input.addEventListener('change', (e) => this.handleSelect(e));
        });
    },

    handleSelect(e) {
        const input = e.target;
        const preview = document.querySelector(input.dataset.preview);
        if (!preview) return;

        preview.innerHTML = '';
        Array.from(input.files).forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.className = 'animate-scale-in';
                img.style.cssText = 'width:100px;height:100px;object-fit:cover;border-radius:12px;';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
};

// ==================== INITIALIZE ====================
document.addEventListener('DOMContentLoaded', () => {
    DeviceDetector.init();
    ThemeManager.init();
    AnimationController.init();
    ModalManager.init();
    AlertManager.init();
    LikeSystem.init();
    FormValidation.init();
    ImagePreview.init();

    console.log('LIBRES Theme Controller v2.0 initialized', DeviceDetector.getDeviceInfo());
});

// Export for global access
window.LIBRES = {
    DeviceDetector,
    ThemeManager,
    AnimationController,
    ModalManager,
    AlertManager,
    LikeSystem,
    FormValidation,
    ImagePreview
};
