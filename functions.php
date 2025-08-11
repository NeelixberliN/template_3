<?php
/**
 * NeelixberliN Theme Functions - SAUBER & OPTIMIERT
 * Version: 2025.1.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function neelixberlin_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));
    add_theme_support('custom-logo');
    add_theme_support('responsive-embeds');
    
    // Custom image sizes
    add_image_size('neelixberlin-featured', 1200, 600, true);
    add_image_size('neelixberlin-medium', 600, 400, true);
    add_image_size('neelixberlin-thumbnail', 300, 200, true);
    
    // Register menu locations
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'neelixberlin'),
        'footer' => __('Footer Menu', 'neelixberlin'),
    ));
}
add_action('after_setup_theme', 'neelixberlin_setup');

// Enqueue scripts and styles
function neelixberlin_scripts() {
    $theme_version = wp_get_theme()->get('Version');
    
    // Main stylesheet
    wp_enqueue_style(
        'neelixberlin-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );
    
    // Enhanced navigation JavaScript (nur wenn Datei existiert)
    $nav_js_path = get_template_directory() . '/assets/js/enhanced-navigation.js';
    if (file_exists($nav_js_path)) {
        wp_enqueue_script(
            'neelixberlin-navigation',
            get_template_directory_uri() . '/assets/js/enhanced-navigation.js',
            array(),
            $theme_version,
            true
        );
    }
    
    // Localize script for AJAX
    if (!is_admin()) {
        wp_localize_script('neelixberlin-navigation', 'neelixAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('neelix_nonce'),
            'emergency_contacts' => array(
                array(
                    'name' => 'Telefonseelsorge',
                    'phone' => '0800 111 0 111',
                    'type' => 'crisis'
                ),
                array(
                    'name' => 'Sucht & Drogen Hotline',
                    'phone' => '01805 313 031',
                    'type' => 'addiction'
                ),
                array(
                    'name' => 'Notarzt',
                    'phone' => '112',
                    'type' => 'emergency'
                )
            )
        ));
    }
}
add_action('wp_enqueue_scripts', 'neelixberlin_scripts');

// Remove unnecessary WordPress features for performance
function neelixberlin_remove_bloat() {
    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    
    // Remove unnecessary generator tags
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    
    // Remove REST API links (security)
    remove_action('wp_head', 'rest_output_link_wp_head');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    
    // Cleanup head
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);
    remove_action('wp_head', 'wp_shortlink_wp_head', 10);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'wp_resource_hints', 2);
}
add_action('init', 'neelixberlin_remove_bloat');

// Security headers
function neelixberlin_security_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header_remove('X-Powered-By');
    }
}
add_action('send_headers', 'neelixberlin_security_headers');

// Register sidebar
function neelixberlin_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'neelixberlin'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'neelixberlin'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'neelixberlin_widgets_init');

// Crisis Detection AJAX Handler
function handle_crisis_detection() {
    if (!wp_verify_nonce($_POST['nonce'], 'neelix_nonce')) {
        wp_die('Security check failed');
    }
    
    $text = sanitize_textarea_field($_POST['text']);
    $context = sanitize_text_field($_POST['context']);
    
    // Simple crisis detection
    $crisis_keywords = array(
        'suizid' => 10,
        'selbstmord' => 10,
        'umbringen' => 9,
        'sterben wollen' => 9,
        'nicht mehr leben' => 8,
        'suchtdruck' => 6,
        'verzweifelt' => 6,
        'hoffnungslos' => 7,
        'kann nicht mehr' => 6
    );
    
    $crisis_level = 0;
    $detected_keywords = array();
    
    foreach ($crisis_keywords as $keyword => $weight) {
        if (stripos($text, $keyword) !== false) {
            $crisis_level += $weight;
            $detected_keywords[] = $keyword;
        }
    }
    
    $crisis_level = min(10, $crisis_level);
    
    $response = array(
        'crisis_level' => $crisis_level,
        'detected_keywords' => $detected_keywords,
        'emergency_contacts' => array(
            array(
                'name' => 'Telefonseelsorge',
                'phone' => '0800 111 0 111',
                'available' => '24/7'
            ),
            array(
                'name' => 'Sucht & Drogen Hotline', 
                'phone' => '01805 313 031',
                'available' => '24/7'
            )
        )
    );
    
    wp_send_json_success($response);
}
add_action('wp_ajax_crisis_detection', 'handle_crisis_detection');
add_action('wp_ajax_nopriv_crisis_detection', 'handle_crisis_detection');

// AJAX search suggestions
function neelixberlin_ajax_search() {
    if (!wp_verify_nonce($_POST['nonce'], 'neelix_nonce')) {
        wp_die('Security check failed');
    }
    
    $query = sanitize_text_field($_POST['query']);
    
    if (strlen($query) < 2) {
        wp_send_json_error('Query too short');
        return;
    }
    
    // Simple search
    $posts = get_posts(array(
        'post_type' => 'post',
        'posts_per_page' => 5,
        's' => $query,
        'post_status' => 'publish'
    ));
    
    $suggestions = array();
    foreach ($posts as $post) {
        $suggestions[] = array(
            'title' => $post->post_title,
            'url' => get_permalink($post->ID),
            'category' => 'Artikel'
        );
    }
    
    // Add some static suggestions
    $suggestions[] = array(
        'title' => 'Drogenlexikon A-Z durchsuchen',
        'url' => '/drogen-lexikon-sucht-verhalten/?s=' . urlencode($query),
        'category' => 'Suche'
    );
    
    wp_send_json_success($suggestions);
}
add_action('wp_ajax_neelixberlin_search', 'neelixberlin_ajax_search');
add_action('wp_ajax_nopriv_neelixberlin_search', 'neelixberlin_ajax_search');

// Breadcrumbs function
function neelixberlin_breadcrumbs() {
    if (is_front_page()) return;
    
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    echo '<a href="' . home_url('/') . '">Home</a>';
    
    if (is_category() || is_single()) {
        echo ' › ';
        $category = get_the_category();
        if ($category && !is_wp_error($category)) {
            echo '<a href="' . get_category_link($category[0]->term_id) . '">' . $category[0]->name . '</a>';
        }
    }
    
    if (is_single()) {
        echo ' › <span>' . get_the_title() . '</span>';
    } elseif (is_page()) {
        echo ' › <span>' . get_the_title() . '</span>';
    } elseif (is_category()) {
        echo ' › <span>' . single_cat_title('', false) . '</span>';
    }
    
    echo '</nav>';
}

// Image optimization
function neelixberlin_responsive_images($html, $post_id, $size) {
    if (strpos($html, 'srcset') === false) {
        $srcset = wp_get_attachment_image_srcset($post_id, $size);
        $sizes = wp_get_attachment_image_sizes($post_id, $size);
        
        if ($srcset && $sizes) {
            $html = str_replace('<img', '<img srcset="' . esc_attr($srcset) . '" sizes="' . esc_attr($sizes) . '"', $html);
        }
    }
    
    // Add lazy loading
    if (strpos($html, 'loading=') === false) {
        $html = str_replace('<img', '<img loading="lazy"', $html);
    }
    
    return $html;
}
add_filter('wp_get_attachment_image', 'neelixberlin_responsive_images', 10, 3);

// Custom post excerpt
function neelixberlin_custom_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'neelixberlin_custom_excerpt_length', 999);

function neelixberlin_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'neelixberlin_excerpt_more');

// Emergency contact shortcode
function neelixberlin_emergency_contacts_shortcode($atts) {
    ob_start();
    ?>
    <div class="emergency-contacts-widget">
        <h3>🚨 Sofortige Hilfe</h3>
        <div class="contact-grid">
            <div class="contact-card">
                <h4>Telefonseelsorge</h4>
                <a href="tel:08001110111" class="phone-number">0800 111 0 111</a>
                <p>24/7 kostenlos & anonym</p>
            </div>
            <div class="contact-card">
                <h4>Sucht & Drogen Hotline</h4>
                <a href="tel:01805313031" class="phone-number">01805 313 031</a>
                <p>24/7 Suchtberatung</p>
            </div>
            <div class="contact-card">
                <h4>Notarzt</h4>
                <a href="tel:112" class="phone-number">112</a>
                <p>Bei Lebensgefahr</p>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('emergency_contacts', 'neelixberlin_emergency_contacts_shortcode');

// PWA Manifest Fix
function neelixberlin_custom_manifest() {
    ?>
    <link rel="manifest" href="data:application/json;base64,<?php echo base64_encode(json_encode([
        'name' => 'NeelixberliN',
        'short_name' => 'NeelixberliN',
        'description' => 'KI-gestützte Suchtberatung',
        'start_url' => '/',
        'display' => 'standalone',
        'background_color' => '#00ccff',
        'theme_color' => '#00ccff',
        'icons' => [
            [
                'src' => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="192" height="192" viewBox="0 0 192 192"><rect width="192" height="192" fill="#00ccff" rx="20"/><text x="96" y="120" font-family="Arial" font-size="120" text-anchor="middle" fill="#1a1a2e">N</text></svg>'),
                'sizes' => '192x192',
                'type' => 'image/svg+xml'
            ]
        ]
    ])); ?>">
    
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="NeelixberliN">
    <?php
}
add_action('wp_head', 'neelixberlin_custom_manifest', 1);

// Performance: Remove query strings from static resources
function neelixberlin_remove_query_strings($src) {
    $output = preg_split("/(&ver|\?ver)/", $src);
    return $output[0];
}
add_filter('script_loader_src', 'neelixberlin_remove_query_strings');
add_filter('style_loader_src', 'neelixberlin_remove_query_strings');

// Disable XML-RPC (security)
add_filter('xmlrpc_enabled', '__return_false');

// Limit login attempts (basic security)
add_action('wp_login_failed', function() {
    $attempts = get_transient('login_attempts_' . $_SERVER['REMOTE_ADDR']) ?: 0;
    set_transient('login_attempts_' . $_SERVER['REMOTE_ADDR'], $attempts + 1, 3600);
});

add_action('wp_login', function() {
    delete_transient('login_attempts_' . $_SERVER['REMOTE_ADDR']);
});

// Performance: Remove jQuery Migrate
function neelixberlin_remove_jquery_migrate() {
    if (!is_admin()) {
        wp_deregister_script('jquery');
        wp_register_script('jquery', includes_url('/js/jquery/jquery.min.js'), false, null, true);
        wp_enqueue_script('jquery');
    }
}
add_action('wp_enqueue_scripts', 'neelixberlin_remove_jquery_migrate');

// Desktop Navigation einfügen - ROBUST
function neelixberlin_inject_desktop_navigation() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // Nur auf Desktop (über 768px)
        if (window.innerWidth <= 768) return;
        
        console.log('🚀 Desktop Navigation wird eingefügt...');
        
        // Warte 1 Sekunde für vollständiges Laden
        setTimeout(function() {
            
            // Verschiedene Header-Selektoren versuchen
            const headerSelectors = [
                '.site-header',
                'header',
                '.header',
                '.main-header',
                '.page-header',
                '#header',
                '#masthead'
            ];
            
            let header = null;
            for (let selector of headerSelectors) {
                header = document.querySelector(selector);
                if (header) {
                    console.log('✅ Header gefunden mit:', selector);
                    break;
                }
            }
            
            // Falls kein Header gefunden, erstelle einen
            if (!header) {
                console.log('⚠️ Kein Header gefunden - erstelle eigenen');
                header = document.createElement('div');
                header.className = 'injected-header';
                header.style.cssText = `
                    background: linear-gradient(135deg, #00ccff 0%, #00b8e6 50%, #0099cc 100%);
                    padding: 20px 0;
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    z-index: 9999;
                    box-shadow: 0 4px 20px rgba(0, 204, 255, 0.3);
                `;
                document.body.insertBefore(header, document.body.firstChild);
                
                // Body Padding für fixed header
                document.body.style.paddingTop = '100px';
            }
            
            // Prüfen ob bereits vorhanden
            if (header.querySelector('.desktop-nav-injected')) {
                console.log('✅ Navigation bereits vorhanden');
                return;
            }
            
            // Navigation erstellen
            const nav = document.createElement('nav');
            nav.className = 'desktop-nav-injected';
            nav.innerHTML = `
                <a href="/" class="nav-btn">Startseite</a>
                <a href="/beitraege/" class="nav-btn">Beiträge</a>
                <a href="/news/" class="nav-btn">News</a>
                <a href="/ki-tools/" class="nav-btn">KI Tools</a>
                <a href="/drogenlexikon/" class="nav-btn">Drogenlexikon</a>
                <a href="/angehoerige/" class="nav-btn">Angehörige</a>
            `;
            
            // Navigation Styles
            nav.style.cssText = `
                display: flex !important;
                gap: 15px !important;
                align-items: center !important;
                justify-content: center !important;
                flex-wrap: wrap !important;
                margin: 20px auto !important;
                padding: 0 20px !important;
                max-width: 1200px !important;
            `;
            
            // In Header einfügen
            header.appendChild(nav);
            
            // Button Styles
            nav.querySelectorAll('.nav-btn').forEach(btn => {
                btn.style.cssText = `
                    padding: 10px 20px !important;
                    background: rgba(255, 255, 255, 0.2) !important;
                    backdrop-filter: blur(10px) !important;
                    border-radius: 20px !important;
                    color: #1a1a2e !important;
                    text-decoration: none !important;
                    font-weight: 600 !important;
                    font-size: 14px !important;
                    transition: all 0.3s ease !important;
                    border: 1px solid rgba(255, 255, 255, 0.3) !important;
                    white-space: nowrap !important;
                `;
                
                // Hover Events
                btn.addEventListener('mouseenter', function() {
                    this.style.background = 'rgba(255, 255, 255, 0.9)';
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.1)';
                    this.style.color = '#00ccff';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.background = 'rgba(255, 255, 255, 0.2)';
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                    this.style.color = '#1a1a2e';
                });
                
                // Aktuelle Seite markieren
                if (window.location.pathname.includes(btn.getAttribute('href'))) {
                    btn.style.background = 'rgba(255, 255, 255, 0.9)';
                    btn.style.color = '#00ccff';
                }
            });
            
            console.log('✅ Desktop Navigation erfolgreich eingefügt!');
            
        }, 1000);
    });
    </script>
    
    <style>
    @media screen and (min-width: 769px) {
        .desktop-nav-injected {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .injected-header {
            transition: all 0.3s ease;
        }
    }
    
    @media screen and (max-width: 768px) {
        .desktop-nav-injected,
        .injected-header {
            display: none !important;
        }
        
        body {
            padding-top: 0 !important;
        }
    }
    </style>
    <?php
}
add_action('wp_head', 'neelixberlin_inject_desktop_navigation');

// Performance monitoring (nur für Admins)
function neelixberlin_performance_monitor() {
    if (current_user_can('manage_options') && WP_DEBUG) {
        $execution_time = timer_stop(0, 3);
        $memory_usage = memory_get_peak_usage(true) / 1024 / 1024;
        $query_count = get_num_queries();
        
        echo '<!-- Performance: ' . $execution_time . 's, ' . round($memory_usage, 2) . 'MB, ' . $query_count . ' queries -->';
    }
}
add_action('wp_footer', 'neelixberlin_performance_monitor');

// Cleanup on theme deactivation
function neelixberlin_cleanup() {
    delete_transient('neelixberlin_cache');
    wp_cache_flush();
}
register_deactivation_hook(__FILE__, 'neelixberlin_cleanup');

?>