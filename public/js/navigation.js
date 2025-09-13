/**
 * Universal Dynamic Navigation System for Two Good Co - Laravel Version
 * This script creates and manages navigation across all pages
 */

class TwoGoodNavigation {
    constructor() {
        this.currentPage = this.getCurrentPage();
        this.init();
    }

    getCurrentPage() {
        const path = window.location.pathname;
        // Handle Laravel routes
        if (path === '/' || path.includes('home')) return 'home';
        if (path.includes('about')) return 'about';
        if (path.includes('events')) return 'events';
        if (path.includes('gallery')) return 'gallery';
        if (path.includes('contact')) return 'contact';
        return 'home';
    }

    createNavigationHTML() {
        return `
            <div id="nav">
                <div id="nav-part1">
                    <img src="${window.location.origin}/images/logo.png" alt="Two Good Co Logo" class="nav-logo">
                </div>
                <div id="nav-part2">
                    <div id="links">
                        <a href="/" class="nav-link ${this.currentPage === 'home' ? 'active' : ''}">HOME</a>
                        <a href="/gallery" class="nav-link ${this.currentPage === 'gallery' ? 'active' : ''}">GALLERY</a>
                        <a href="/browse-events" class="nav-link ${this.currentPage === 'events' ? 'active' : ''}">EVENTS</a>
                        <a href="/about" class="nav-link ${this.currentPage === 'about' ? 'active' : ''}">ABOUT</a>
                        <a href="/contact" class="nav-link ${this.currentPage === 'contact' ? 'active' : ''}">CONTACT</a>
                    </div>
                    <div id="icons">
                        <i class="ri-menu-fill nav-menu-icon"></i>
                        <i class="ri-user-3-line nav-user-icon"></i>
                    </div>
                </div>
            </div>
            <div id="cursor"></div>
        `;
    }

    createAuthModalHTML() {
        return `
            <div id="auth-modal" class="auth-modal">
                <div class="auth-modal-overlay">
                    <div class="auth-modal-content">
                        <button class="auth-modal-close">&times;</button>
                        <div class="auth-tabs">
                            <button class="auth-tab active" data-tab="login">Login</button>
                            <button class="auth-tab" data-tab="register">Register</button>
                        </div>
                        <div class="auth-forms">
                            <form id="login-form" class="auth-form active" action="/login" method="POST">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''}">
                                <h2>Welcome Back</h2>
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Email" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" placeholder="Password" required>
                                </div>
                                <div class="form-group">
                                    <label class="remember-me">
                                        <input type="checkbox" name="remember"> Remember me
                                    </label>
                                </div>
                                <button type="submit" class="auth-submit">Login</button>
                                <p class="auth-switch">Don't have an account? <a href="#" class="switch-to-register">Register here</a></p>
                            </form>
                            <form id="register-form" class="auth-form" action="/register" method="POST">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''}">
                                <h2>Join Two Good Co</h2>
                                <div class="form-group">
                                    <input type="text" name="name" placeholder="Full Name" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Email" required>
                                </div>
                                <div class="form-group">
                                    <input type="tel" name="mobile" placeholder="Mobile Number" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="department" placeholder="Department" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="enrollment_no" placeholder="Enrollment Number" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" placeholder="Password (min 8 characters)" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                                </div>
                                <button type="submit" class="auth-submit">Register</button>
                                <p class="auth-switch">Already have an account? <a href="#" class="switch-to-login">Login here</a></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    injectCSS() {
        const css = `
            /* Dynamic Navigation Styles */
            .nav-link.active {
                color: #1a1a1a !important;
                font-weight: 600;
                position: relative;
            }

            .nav-link.active::after {
                content: '';
                position: absolute;
                bottom: -5px;
                left: 0;
                width: 100%;
                height: 2px;
                background: linear-gradient(90deg, #1a1a1a, #333);
                border-radius: 1px;
            }

            .nav-menu-icon, .nav-user-icon {
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .nav-menu-icon:hover, .nav-user-icon:hover {
                transform: scale(1.1);
                color: #1a1a1a;
            }

            /* Auth Modal Styles */
            .auth-modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                backdrop-filter: blur(10px);
                z-index: 10000;
                display: none;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transition: all 0.3s ease;
            }

            .auth-modal.active {
                display: flex;
                opacity: 1;
            }

            .auth-modal-overlay {
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }

            .auth-modal-content {
                background: linear-gradient(135deg, #ffffff 0%, #f8f8f8 100%);
                border-radius: 20px;
                padding: 3rem;
                max-width: 450px;
                width: 100%;
                position: relative;
                box-shadow: 0 25px 50px rgba(0,0,0,0.3);
                transform: scale(0.9);
                transition: transform 0.3s ease;
                max-height: 90vh;
                overflow-y: auto;
            }

            .auth-modal.active .auth-modal-content {
                transform: scale(1);
            }

            .auth-modal-close {
                position: absolute;
                top: 15px;
                right: 15px;
                background: none;
                border: none;
                font-size: 24px;
                cursor: pointer;
                color: #666;
                transition: color 0.3s ease;
            }

            .auth-modal-close:hover {
                color: #1a1a1a;
            }

            .auth-tabs {
                display: flex;
                margin-bottom: 2rem;
                border-bottom: 1px solid #eee;
            }

            .auth-tab {
                flex: 1;
                padding: 1rem;
                background: none;
                border: none;
                font-family: 'Gilroy', sans-serif;
                font-weight: 600;
                text-transform: uppercase;
                cursor: pointer;
                color: #666;
                transition: all 0.3s ease;
                border-bottom: 2px solid transparent;
            }

            .auth-tab.active {
                color: #1a1a1a;
                border-bottom-color: #1a1a1a;
            }

            .auth-form {
                display: none;
            }

            .auth-form.active {
                display: block;
            }

            .auth-form h2 {
                font-family: 'Futura', sans-serif;
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
                text-align: center;
                color: #1a1a1a;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-group input {
                width: 100%;
                padding: 1rem;
                border: 2px solid #eee;
                border-radius: 10px;
                font-family: 'Gilroy', sans-serif;
                font-size: 1rem;
                transition: border-color 0.3s ease;
                background: #fff;
            }

            .form-group input:focus {
                outline: none;
                border-color: #1a1a1a;
            }

            .auth-submit {
                width: 100%;
                padding: 1rem;
                background: linear-gradient(135deg, #1a1a1a 0%, #333 100%);
                color: #fff;
                border: none;
                border-radius: 10px;
                font-family: 'Gilroy', sans-serif;
                font-weight: 600;
                font-size: 1rem;
                text-transform: uppercase;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .auth-submit:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            }

            .remember-me {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                font-size: 0.9rem;
                color: #666;
                cursor: pointer;
            }

            .remember-me input[type="checkbox"] {
                width: auto;
                margin: 0;
            }

            .auth-switch {
                text-align: center;
                margin-top: 1rem;
                font-size: 0.9rem;
                color: #666;
            }

            .auth-switch a {
                color: #1a1a1a;
                text-decoration: none;
                font-weight: 600;
                transition: color 0.3s ease;
            }

            .auth-switch a:hover {
                color: #F7EFE9;
                text-decoration: underline;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .auth-modal-content {
                    padding: 2rem;
                    margin: 1rem;
                }
            }
        `;

        const style = document.createElement('style');
        style.textContent = css;
        document.head.appendChild(style);
    }

    init() {
        // Inject CSS
        this.injectCSS();

        // Create navigation
        const navHTML = this.createNavigationHTML();
        document.body.insertAdjacentHTML('afterbegin', navHTML);

        // Create auth modal
        const modalHTML = this.createAuthModalHTML();
        document.body.insertAdjacentHTML('beforeend', modalHTML);

        // Initialize event listeners
        this.initializeEventListeners();

        // Initialize navbar animations if GSAP is available
        if (typeof gsap !== 'undefined') {
            this.initializeNavbarAnimations();
        }
    }

    initializeEventListeners() {
        // Menu icon click - redirect to menu page
        const menuIcon = document.querySelector('.nav-menu-icon');
        if (menuIcon) {
            menuIcon.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = '/menu';
            });
        }

        // User icon click
        const userIcon = document.querySelector('.nav-user-icon');
        if (userIcon) {
            userIcon.addEventListener('click', (e) => {
                e.preventDefault();
                this.openAuthModal();
            });
        }

        // Auth modal functionality
        this.initializeAuthModal();
    }

    openAuthModal() {
        const modal = document.getElementById('auth-modal');
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    closeAuthModal() {
        const modal = document.getElementById('auth-modal');
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    }

    initializeAuthModal() {
        const modal = document.getElementById('auth-modal');
        const closeBtn = document.querySelector('.auth-modal-close');
        const overlay = document.querySelector('.auth-modal-overlay');
        const tabs = document.querySelectorAll('.auth-tab');
        const forms = document.querySelectorAll('.auth-form');

        // Close modal
        [closeBtn, overlay].forEach(element => {
            if (element) {
                element.addEventListener('click', (e) => {
                    if (e.target === element) {
                        this.closeAuthModal();
                    }
                });
            }
        });

        // Tab switching
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetTab = tab.getAttribute('data-tab');

                // Update active tab
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                // Update active form
                forms.forEach(form => {
                    form.classList.remove('active');
                    if (form.id === `${targetTab}-form`) {
                        form.classList.add('active');
                    }
                });
            });
        });

        // Form submissions - let Laravel handle these
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                // Let the form submit naturally to Laravel
                console.log(`${form.id} submitted to Laravel`);
            });
        });

        // Handle switch links
        const switchToRegister = document.querySelector('.switch-to-register');
        const switchToLogin = document.querySelector('.switch-to-login');

        if (switchToRegister) {
            switchToRegister.addEventListener('click', (e) => {
                e.preventDefault();
                // Switch to register tab
                const registerTab = document.querySelector('[data-tab="register"]');
                if (registerTab) {
                    registerTab.click();
                }
            });
        }

        if (switchToLogin) {
            switchToLogin.addEventListener('click', (e) => {
                e.preventDefault();
                // Switch to login tab
                const loginTab = document.querySelector('[data-tab="login"]');
                if (loginTab) {
                    loginTab.click();
                }
            });
        }
    }

    initializeNavbarAnimations() {
        // Wait for page-specific trigger elements
        setTimeout(() => {
            const triggers = [
                '.about-hero',
                '.events-hero',
                '.gallery-hero',
                '.contact-hero',
                '#page1'
            ];

            let activeTrigger = null;
            for (const trigger of triggers) {
                const element = document.querySelector(trigger);
                if (element) {
                    activeTrigger = trigger;
                    break;
                }
            }

            if (activeTrigger && typeof ScrollTrigger !== 'undefined') {
                // Animate logo
                gsap.to("#nav-part1 img", {
                    transform: "translateY(-100%)",
                    scrollTrigger: {
                        trigger: activeTrigger,
                        scroller: "#main",
                        start: "top 0",
                        end: "top -5%",
                        scrub: true,
                    },
                });

                // Animate navigation links
                gsap.to("#nav-part2 #links", {
                    transform: "translateY(-100%)",
                    opacity: 0,
                    scrollTrigger: {
                        trigger: activeTrigger,
                        scroller: "#main",
                        start: "top 0",
                        end: "top -5%",
                        scrub: true,
                    },
                });

                ScrollTrigger.refresh();
            }
        }, 500);
    }
}

// Initialize navigation when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new TwoGoodNavigation();
});

// Export for global access
window.TwoGoodNavigation = TwoGoodNavigation;
