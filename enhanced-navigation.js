/**
 * NeelixberliN Enhanced Navigation
 * Erweiterte Navigation mit Animationen und Interaktivität
 */

class NeelixberliNEnhancedNavigation {
    constructor() {
        this.init();
    }

    init() {
        this.setupSmoothScrolling();
        this.setupMobileMenu();
        this.setupSearchEnhancement();
        this.setupScrollEffects();
        this.setupKeyboardNavigation();
        this.setupTouchOptimization();
        console.log('🚀 Enhanced Navigation initialisiert!');
    }

    // Smooth Scrolling für Anker-Links
    setupSmoothScrolling() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', (e) => {
                e.preventDefault();
                const target = document.querySelector(anchor.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // Erweiterte Mobile Menu Funktionalität
    setupMobileMenu() {
        const menuToggle = document.querySelector('.menu-toggle, .mobile-menu-toggle');
        const mobileMenu = document.querySelector('.mobile-menu, .nav-menu');
        
        if (menuToggle && mobileMenu) {
            menuToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
                menuToggle.classList.toggle('active');
                
                // ARIA Accessibility
                const isOpen = mobileMenu.classList.contains('active');
                menuToggle.setAttribute('aria-expanded', isOpen);
                mobileMenu.setAttribute('aria-hidden', !isOpen);
            });

            // Schließe Menu bei Klick außerhalb
            document.addEventListener('click', (e) => {
                if (!menuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.classList.remove('active');
                    menuToggle.classList.remove('active');
                    menuToggle.setAttribute('aria-expanded', false);
                    mobileMenu.setAttribute('aria-hidden', true);
                }
            });

            // Escape-Taste schließt Menu
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                    menuToggle.classList.remove('active');
                    menuToggle.focus();
                }
            });
        }
    }

    // Erweiterte Such-Funktionalität
    setupSearchEnhancement() {
        const searchForms = document.querySelectorAll('.search-form, form[role="search"]');
        
        searchForms.forEach(form => {
            const searchInput = form.querySelector('input[type="search"], input[name="s"]');
            
            if (searchInput) {
                // Live Search Suggestions
                let searchTimeout;
                
                searchInput.addEventListener('input', (e) => {
                    clearTimeout(searchTimeout);
                    const query = e.target.value.trim();
                    
                    if (query.length >= 3) {
                        searchTimeout = setTimeout(() => {
                            this.performLiveSearch(query);
                        }, 300);
                    }
                });

                // Search Input Focus Effekte
                searchInput.addEventListener('focus', () => {
                    form.classList.add('search-focused');
                });

                searchInput.addEventListener('blur', () => {
                    setTimeout(() => {
                        form.classList.remove('search-focused');
                    }, 200);
                });
            }
        });
    }

    // Live Search Implementation
    performLiveSearch(query) {
        console.log('🔍 Live Search:', query);
    }

    // Scroll-Effekte für Navigation
    setupScrollEffects() {
        let lastScrollTop = 0;
        const header = document.querySelector('header, .site-header, .main-header');
        
        if (header) {
            window.addEventListener('scroll', () => {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Header verstecken/zeigen beim Scrollen
                if (scrollTop > lastScrollTop && scrollTop > 100) {
                    header.classList.add('header-hidden');
                } else {
                    header.classList.remove('header-hidden');
                }
                
                // Scroll-Indikator
                const scrollPercent = (scrollTop / (document.body.scrollHeight - window.innerHeight)) * 100;
                this.updateScrollIndicator(scrollPercent);
                
                lastScrollTop = scrollTop;
            }, { passive: true });
        }
    }

    // Scroll-Indikator aktualisieren
    updateScrollIndicator(percent) {
        let indicator = document.querySelector('.scroll-indicator');
        
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.className = 'scroll-indicator';
            indicator.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                height: 3px;
                background: linear-gradient(90deg, #00ccff, #0099ff);
                z-index: 9999;
                transition: width 0.1s ease;
            `;
            document.body.appendChild(indicator);
        }
        
        indicator.style.width = `${percent}%`;
    }

    // Keyboard Navigation
    setupKeyboardNavigation() {
        const menuItems = document.querySelectorAll('.menu-item a, .nav-link');
        
        menuItems.forEach((item, index) => {
            item.addEventListener('keydown', (e) => {
                switch(e.key) {
                    case 'ArrowRight':
                    case 'ArrowDown':
                        e.preventDefault();
                        const nextItem = menuItems[index + 1];
                        if (nextItem) nextItem.focus();
                        break;
                        
                    case 'ArrowLeft':
                    case 'ArrowUp':
                        e.preventDefault();
                        const prevItem = menuItems[index - 1];
                        if (prevItem) prevItem.focus();
                        break;
                        
                    case 'Home':
                        e.preventDefault();
                        menuItems[0].focus();
                        break;
                        
                    case 'End':
                        e.preventDefault();
                        menuItems[menuItems.length - 1].focus();
                        break;
                }
            });
        });

        this.createSkipLink();
    }

    // Skip-Link erstellen
    createSkipLink() {
        if (!document.querySelector('.skip-link')) {
            const skipLink = document.createElement('a');
            skipLink.className = 'skip-link';
            skipLink.href = '#main';
            skipLink.textContent = 'Zum Hauptinhalt springen';
            skipLink.style.cssText = `
                position: absolute;
                top: -40px;
                left: 6px;
                background: #00ccff;
                color: #1a1a2e;
                padding: 8px 16px;
                text-decoration: none;
                border-radius: 4px;
                z-index: 10000;
                transition: top 0.3s;
            `;
            
            skipLink.addEventListener('focus', () => {
                skipLink.style.top = '6px';
            });
            
            skipLink.addEventListener('blur', () => {
                skipLink.style.top = '-40px';
            });
            
            document.body.insertBefore(skipLink, document.body.firstChild);
        }
    }

    // Performance Optimierung für Touch Events
    setupTouchOptimization() {
        const touchElements = document.querySelectorAll('a, button, .menu-item');
        
        touchElements.forEach(element => {
            element.addEventListener('touchstart', function() {
                this.classList.add('touch-active');
            }, { passive: true });
            
            element.addEventListener('touchend', function() {
                setTimeout(() => {
                    this.classList.remove('touch-active');
                }, 150);
            }, { passive: true });
        });
    }
}

// Auto-Initialisierung
document.addEventListener('DOMContentLoaded', () => {
    new NeelixberliNEnhancedNavigation();
});

// Export für Module
if (typeof module !== 'undefined' && module.exports) {
    module.exports = NeelixberliNEnhancedNavigation;
}