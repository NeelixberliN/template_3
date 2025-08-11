<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Performance Optimizations -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    
    <?php
    // SEO & Meta Tags
    global $post;
    $meta_description = '';
    if (is_single() || is_page()) {
        $meta_description = get_post_meta($post->ID, '_meta_description', true);
        if (!$meta_description && has_excerpt()) {
            $meta_description = wp_trim_words(get_the_excerpt(), 25, '...');
        }
        if (!$meta_description) {
            $meta_description = wp_trim_words(strip_tags($post->post_content), 25, '...');
        }
    }
    
    if (is_home() || is_front_page()) {
        $meta_description = 'Deutschlands erste KI-gestützte digitale Suchtberatung. Anonyme Hilfe, wissenschaftliches Drogenlexikon und 24/7 Crisis Detection.';
    }
    ?>
    
    <?php if ($meta_description): ?>
    <meta name="description" content="<?php echo esc_attr($meta_description); ?>">
    <?php endif; ?>
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php wp_title(''); ?>">
    <meta property="og:description" content="<?php echo esc_attr($meta_description); ?>">
    <meta property="og:url" content="<?php echo esc_url(get_permalink()); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="NeelixberliN">
    
    <?php if (has_post_thumbnail() && (is_single() || is_page())): ?>
    <?php $thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large'); ?>
    <meta property="og:image" content="<?php echo esc_url($thumbnail[0]); ?>">
    <?php endif; ?>
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@neelixberlin">
    
    <!-- Canonical URL -->
    <?php if (is_single() || is_page()): ?>
    <link rel="canonical" href="<?php echo esc_url(get_permalink()); ?>">
    <?php endif; ?>
    
    <!-- Progressive Web App -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#00d4ff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="NeelixberliN">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip Link für Accessibility -->
<a class="skip-link sr-only" href="#main-content"><?php _e('Zum Hauptinhalt springen', 'neelixberlin'); ?></a>

<!-- HEADER -->
<header class="header-2025" role="banner">
    <div class="header-content">
        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-2025" rel="home">
            <?php bloginfo('name'); ?>
        </a>
        
        <!-- KI-POWERED SMART SEARCH -->
        <div class="smart-search">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="search-form">
                <input type="text" 
                       class="search-input" 
                       id="smartSearch"
                       name="s"
                       value="<?php echo get_search_query(); ?>"
                       placeholder="🤖 KI-Suche: 'Benzos Entzug', 'MDMA Wechselwirkungen'..." 
                       autocomplete="off"
                       aria-label="<?php _e('Suche', 'neelixberlin'); ?>">
                <svg class="search-icon" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
            </form>
            <div id="searchSuggestions" class="search-suggestions" role="listbox" aria-expanded="false"></div>
        </div>
        
        <!-- Desktop Navigation -->
        <nav class="main-navigation" role="navigation" aria-label="<?php _e('Hauptmenü', 'neelixberlin'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'menu_class' => 'primary-menu',
                'container' => false,
                'fallback_cb' => 'wp_page_menu'
            ]);
            ?>
        </nav>
        
        <!-- Mobile Menu Toggle -->
        <button class="menu-toggle" 
                onclick="toggleMenu()" 
                aria-controls="fullscreenMenu"
                aria-expanded="false"
                aria-label="<?php _e('Menü öffnen', 'neelixberlin'); ?>">
            ☰
        </button>
    </div>
</header>

<!-- FLOATING ACTION BUTTON MENU -->
<div class="fab-menu" id="fabMenu" role="navigation" aria-label="<?php _e('Schnellzugriff', 'neelixberlin'); ?>">
    <button class="fab-main" 
            onclick="toggleFab()" 
            aria-controls="fabOptions"
            aria-expanded="false"
            aria-label="<?php _e('Schnellzugriff-Menü', 'neelixberlin'); ?>">
        🆘
    </button>
    <div class="fab-options" id="fabOptions" role="menu">
        <button class="fab-item" 
                data-action="crisis" 
                onclick="triggerCrisis()" 
                title="<?php _e('🆘 Notfall-Hilfe', 'neelixberlin'); ?>"
                role="menuitem">🆘</button>
        <button class="fab-item" 
                data-action="search" 
                onclick="focusSearch()" 
                title="<?php _e('🔍 KI-Suche', 'neelixberlin'); ?>"
                role="menuitem">🔍</button>
        <button class="fab-item" 
                data-action="chat" 
                onclick="openChat()" 
                title="<?php _e('💬 KI-Chat', 'neelixberlin'); ?>"
                role="menuitem">💬</button>
        <button class="fab-item" 
                data-action="help" 
                onclick="showHelp()" 
                title="<?php _e('❓ Hilfe', 'neelixberlin'); ?>"
                role="menuitem">❓</button>
    </div>
</div>

<!-- FULLSCREEN MENU -->
<div class="fullscreen-menu" id="fullscreenMenu" role="dialog" aria-labelledby="menuTitle" aria-hidden="true">
    <div class="menu-content">
        <div class="menu-section">
            <h3 class="menu-title" id="menuTitle"><?php _e('🆘 Sofort-Hilfe', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/akut-anker/')); ?>" class="menu-item">
                    <span class="menu-icon">⚡</span>
                    <span class="menu-label"><?php _e('Akut-Anker', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/der-dialog-trainer/')); ?>" class="menu-item">
                    <span class="menu-icon">🤖</span>
                    <span class="menu-label"><?php _e('KI-Dialog', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/kontakt/')); ?>" class="menu-item">
                    <span class="menu-icon">📞</span>
                    <span class="menu-label"><?php _e('Notfall-Kontakt', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <h3 class="menu-title"><?php _e('📚 Drogenlexikon A-Z', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/category/drogenlexikon-a-z-facts-risiken/drogenlexikon-a-alkohol-amphetamine/')); ?>" class="menu-item">
                    <span class="menu-icon">🅰️</span>
                    <span class="menu-label"><?php _e('A - Alkohol', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/category/drogenlexikon-a-z-facts-risiken/drogenlexikon-b-badesalz-benzodiazepine/')); ?>" class="menu-item">
                    <span class="menu-icon">🅱️</span>
                    <span class="menu-label"><?php _e('B - Benzos', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/category/drogenlexikon-a-z-facts-risiken/drogenlexikon-c-cannabis-chemsex-crystal/')); ?>" class="menu-item">
                    <span class="menu-icon">🅲</span>
                    <span class="menu-label"><?php _e('C - Cannabis', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/drogen-lexikon-sucht-verhalten/')); ?>" class="menu-item">
                    <span class="menu-icon">📖</span>
                    <span class="menu-label"><?php _e('Alle 200+ Artikel', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <h3 class="menu-title"><?php _e('👨‍👩‍👧‍👦 Angehörige', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/der-anker-fuer-angehoerige/')); ?>" class="menu-item">
                    <span class="menu-icon">⚓</span>
                    <span class="menu-label"><?php _e('Anker für Angehörige', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/category/angehoerige-hilfe-ratschlaege-verstaendnis/')); ?>" class="menu-item">
                    <span class="menu-icon">💙</span>
                    <span class="menu-label"><?php _e('Hilfe & Ratschläge', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <h3 class="menu-title"><?php _e('🤖 KI-Tools', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/ein-impuls-fuer-dich/')); ?>" class="menu-item">
                    <span class="menu-icon">💫</span>
                    <span class="menu-label"><?php _e('Tages-Impuls', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/mein-tages-anker/')); ?>" class="menu-item">
                    <span class="menu-icon">🎯</span>
                    <span class="menu-label"><?php _e('Tages-Anker', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/dein-sucht-kompass/')); ?>" class="menu-item">
                    <span class="menu-icon">🧭</span>
                    <span class="menu-label"><?php _e('Sucht-Kompass', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <!-- Close Button -->
        <button class="menu-close" 
                onclick="toggleMenu()" 
                aria-label="<?php _e('Menü schließen', 'neelixberlin'); ?>"
                style="position: fixed; top: 20px; right: 20px; background: var(--glass-bg); backdrop-filter: var(--glass-blur); border: 1px solid var(--glass-border); padding: 10px; border-radius: 50%; font-size: 20px; cursor: pointer; z-index: 10002;">
            ✕
        </button>
    </div>
</div>

<!-- CRISIS DETECTION BANNER - MOBILE OPTIMIERT -->
<div class="crisis-banner" id="crisisBanner" role="alert" aria-live="assertive" aria-hidden="true">
    <div class="crisis-text"><?php _e('🚨 Benötigst du sofortige Hilfe?', 'neelixberlin'); ?></div>
    <div class="crisis-actions">
        <a href="tel:112" class="crisis-btn" data-action="emergency">
            <?php _e('📞 Notruf 112', 'neelixberlin'); ?>
        </a>
        <a href="tel:08001110111" class="crisis-btn" data-action="hotline">
            <?php _e('☎️ Telefonseelsorge', 'neelixberlin'); ?>
        </a>
        <button type="button" class="crisis-btn" data-action="chat" onclick="openCrisisChat()">
            <?php _e('💬 Crisis-Chat', 'neelixberlin'); ?>
        </button>
        <button type="button" class="crisis-btn crisis-close" data-action="close" onclick="hideCrisis()" aria-label="Banner schließen">
            <?php _e('✕ Schließen', 'neelixberlin'); ?>
        </button>
    </div>
</div>

<!-- SEARCH SUGGESTIONS STYLING -->
<style>
.search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 0 0 var(--radius-lg) var(--radius-lg);
    border: 1px solid var(--glass-border);
    border-top: none;
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
}

.search-suggestions.show {
    display: block;
}

.suggestion-item {
    padding: var(--space-4);
    cursor: pointer;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    transition: background 0.2s;
}

.suggestion-item:hover {
    background: rgba(0, 212, 255, 0.1);
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-title {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.suggestion-category {
    font-size: 0.875rem;
    color: rgba(44, 44, 84, 0.6);
}
</style>

<!-- CRITICAL JAVASCRIPT FOR NAVIGATION -->
<script>
// Navigation state
window.navigationState = {
    menuOpen: false,
    fabOpen: false,
    crisisMode: false,
    searchActive: false
};

// Essential functions
window.toggleMenu = function() {
    const menu = document.getElementById('fullscreenMenu');
    const isOpen = window.navigationState.menuOpen;
    
    if (isOpen) {
        menu.classList.remove('active');
        menu.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = 'auto';
        window.navigationState.menuOpen = false;
    } else {
        menu.classList.add('active');
        menu.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        window.navigationState.menuOpen = true;
    }
    
    const toggle = document.querySelector('.menu-toggle');
    if (toggle) {
        toggle.setAttribute('aria-expanded', !isOpen);
    }
};

window.toggleFab = function() {
    const fabMenu = document.getElementById('fabMenu');
    const isOpen = window.navigationState.fabOpen;
    
    fabMenu.classList.toggle('open');
    window.navigationState.fabOpen = !isOpen;
    
    const fabMain = fabMenu.querySelector('.fab-main');
    if (fabMain) {
        fabMain.setAttribute('aria-expanded', !isOpen);
    }
};

window.focusSearch = function() {
    const searchInput = document.getElementById('smartSearch');
    if (searchInput) {
        searchInput.focus();
        searchInput.select();
    }
    if (window.navigationState.fabOpen) {
        window.toggleFab();
    }
};

window.triggerCrisis = function() {
    window.showCrisisBanner();
    if (window.navigationState.fabOpen) {
        window.toggleFab();
    }
};

// Crisis Banner Funktionen - Mobile optimiert
window.showCrisisBanner = function() {
    const banner = document.getElementById('crisisBanner');
    if (banner) {
        banner.classList.add('show');
        banner.setAttribute('aria-hidden', 'false');
        banner.style.display = 'block';
        
        if (window.navigationState) {
            window.navigationState.crisisMode = true;
        }
        
        console.log('Crisis banner shown');
    }
};

window.hideCrisis = function() {
    const banner = document.getElementById('crisisBanner');
    if (banner) {
        banner.classList.remove('show');
        banner.setAttribute('aria-hidden', 'true');
        
        // Wichtig: Style direkt setzen für Mobile
        banner.style.display = 'none';
        banner.style.visibility = 'hidden';
        banner.style.opacity = '0';
        
        if (window.navigationState) {
            window.navigationState.crisisMode = false;
        }
        
        console.log('Crisis banner closed');
    }
};

window.openCrisisChat = function() {
    window.open('/akut-anker/', '_blank');
    // Banner nach kurzer Verzögerung schließen
    setTimeout(() => {
        window.hideCrisis();
    }, 500);
};

window.openChat = function() {
    window.open('/der-dialog-trainer/', '_blank');
    if (window.navigationState.fabOpen) {
        window.toggleFab();
    }
};

window.showHelp = function() {
    if (window.navigationState.fabOpen) {
        window.toggleFab();
    }
    alert('Hilfe: Nutze das Suchfeld für KI-gestützte Suche oder klicke auf 🆘 für Notfall-Hilfe.');
};

// Event Listener für Mobile Touch Events
document.addEventListener('DOMContentLoaded', function() {
    const banner = document.getElementById('crisisBanner');
    
    if (banner) {
        // Touch Events für Mobile
        banner.addEventListener('touchstart', function(e) {
            if (e.target.classList.contains('crisis-close') || 
                e.target.textContent.includes('✕') || 
                e.target.textContent.includes('Schließen')) {
                e.preventDefault();
                e.stopPropagation();
                window.hideCrisis();
            }
        }, { passive: false });
        
        // Click Events (Fallback)
        banner.addEventListener('click', function(e) {
            if (e.target.classList.contains('crisis-close') || 
                e.target.getAttribute('data-action') === 'close') {
                e.preventDefault();
                e.stopPropagation();
                window.hideCrisis();
            }
        });
        
        // ESC Key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && banner.classList.contains('show')) {
                window.hideCrisis();
            }
        });
    }
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (window.navigationState.menuOpen) {
            window.toggleMenu();
        }
        if (window.navigationState.fabOpen) {
            window.toggleFab();
        }
    }
    
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        window.focusSearch();
    }
});

// Click outside to close menus
document.addEventListener('click', function(e) {
    const menu = document.getElementById('fullscreenMenu');
    const menuToggle = document.querySelector('.menu-toggle');
    if (window.navigationState.menuOpen && 
        !menu.contains(e.target) && 
        !menuToggle.contains(e.target)) {
        window.toggleMenu();
    }
});

// Admin bar compatibility
if (document.body.classList.contains('admin-bar')) {
    const header = document.querySelector('.header-2025');
    if (header) {
        header.style.top = window.innerWidth > 782 ? '32px' : '46px';
    }
}

// Debug Funktion
window.testCrisis = function() {
    console.log('Testing crisis banner...');
    window.showCrisisBanner();
    
    setTimeout(() => {
        console.log('Auto-hiding crisis banner...');
        window.hideCrisis();
    }, 3000);
};
</script>

<!-- Main Content Wrapper -->
<div id="page" class="site">
    <main id="main-content" class="main-content" role="main">
<?php
