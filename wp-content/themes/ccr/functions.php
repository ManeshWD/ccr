<?php
/**
 * CCR functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package CCR
 */

if ( ! function_exists( 'ccr_setup' ) ) :
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     *
     * Note that this function is hooked into the after_setup_theme hook, which
     * runs before the init hook. The init hook is too late for some features, such
     * as indicating support for post thumbnails.
     */
    function ccr_setup() {
        /*
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         * If you're building a theme based on CCR, use a find and replace
         * to change 'ccr' to the name of your theme in all the template files.
         */
        load_theme_textdomain( 'ccr', get_template_directory() . '/languages' );

        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support( 'title-tag' );

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support( 'post-thumbnails' );

        // Register navigation menus.
        register_nav_menus( array(
            'primary' => esc_html__( 'Primary', 'ccr' ),
        ) );

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ) );

        // Add theme support for selective refresh for widgets.
        add_theme_support( 'customize-selective-refresh-widgets' );
    }
endif;
add_action( 'after_setup_theme', 'ccr_setup' );

/**
 * Enqueue scripts and styles.
 */
function ccr_scripts() {
    // Fonts
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@400;700&family=Great+Vibes&display=swap', array(), null );

    // Theme Styles
    wp_enqueue_style( 'ccr-style', get_stylesheet_uri() );
    wp_enqueue_style( 'ccr-main', get_template_directory_uri() . '/assets/css/main.css', array(), filemtime( get_template_directory() . '/assets/css/main.css' ) );
    wp_enqueue_style( 'ccr-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), filemtime( get_template_directory() . '/assets/css/responsive.css' ) );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    // Theme JS
    wp_enqueue_script( 'ccr-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), filemtime( get_template_directory() . '/assets/js/main.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'ccr_scripts' );

/**
 * Auto-assign the first available menu to 'primary' location if not set.
 * This ensures the menu shows up immediately without manual assignment.
 */
function ccr_auto_assign_menu() {
    $locations = get_nav_menu_locations();

    // If 'primary' location already has a menu, do nothing.
    if ( ! empty( $locations['primary'] ) ) {
        return;
    }

    // Get all menus and assign the first one.
    $menus = wp_get_nav_menus();
    if ( ! empty( $menus ) ) {
        $locations['primary'] = $menus[0]->term_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }
}
add_action( 'after_setup_theme', 'ccr_auto_assign_menu', 20 );

/**
 * Highlights search terms in the given text.
 */
function ccr_highlight_search_results( $text ) {
    if ( is_search() && ! is_admin() ) {
        $query = get_search_query();
        if ( ! empty( $query ) ) {
            $keys = implode( '|', array_filter( explode( ' ', preg_quote( $query ) ) ) );
            $text = preg_replace( '/(' . $keys . ')/iu', '<mark class="search-highlight">$1</mark>', $text );
        }
    }
    return $text;
}
add_filter( 'the_title', 'ccr_highlight_search_results' );
add_filter( 'get_the_excerpt', 'ccr_highlight_search_results' );
add_filter( 'the_excerpt', 'ccr_highlight_search_results' );
add_filter( 'the_content', 'ccr_highlight_search_results' );

/**
 * EXTREME GLOBAL SEARCH
 * Part 1: Searching Custom Fields (wp_postmeta)
 */

// 1a. Join the postmeta table
function ccr_search_join( $join, $query ) {
    global $wpdb;
    if ( is_search() && $query->is_main_query() && ! is_admin() ) {
        $join .= " LEFT JOIN {$wpdb->postmeta} AS ccr_pm ON ({$wpdb->posts}.ID = ccr_pm.post_id) ";
    }
    return $join;
}
add_filter( 'posts_join', 'ccr_search_join', 10, 2 );

// 1b. Make sure results are distinct
function ccr_search_distinct( $where, $query ) {
    if ( is_search() && $query->is_main_query() && ! is_admin() ) {
        return "DISTINCT";
    }
    return $where;
}
add_filter( 'posts_distinct', 'ccr_search_distinct', 10, 2 );

// 1c. Modify the search query to check post_title, post_content AND meta_value
function ccr_advanced_search_logic( $search, $wp_query ) {
    global $wpdb;

    if ( empty( $search ) || ! $wp_query->is_search() || is_admin() ) {
        return $search;
    }

    $q = $wp_query->query_vars;
    $n = ! empty( $q['exact'] ) ? '' : '%';

    $search = '';
    $search_and = '';

    foreach ( (array) $q['search_terms'] as $term ) {
        $term = esc_sql( $wpdb->esc_like( $term ) );
        $search .= "{$search_and}(({$wpdb->posts}.post_title LIKE '{$n}{$term}{$n}') OR ({$wpdb->posts}.post_content LIKE '{$n}{$term}{$n}') OR (ccr_pm.meta_value LIKE '{$n}{$term}{$n}'))";
        $search_and = ' AND ';
    }

    if ( ! empty( $search ) ) {
        $search = " AND ({$search}) ";
    }

    return $search;
}
add_filter( 'posts_search', 'ccr_advanced_search_logic', 10, 2 );

/**
 * EXTREME GLOBAL SEARCH
 * Part 2: Dynamic Template File Scanner
 * Physically scans .php files when searching to catch hardcoded text.
 */
function ccr_extreme_template_scanner( $posts, $query ) {
    if ( is_admin() || ! is_search() || ! $query->is_main_query() ) {
        return $posts;
    }

    $search_query = strtolower( get_search_query() );
    if ( empty( $search_query ) ) {
        return $posts;
    }

    $template_dir = get_template_directory();
    
    // Directories to scan
    $scan_dirs = array(
        $template_dir,
        $template_dir . '/templates',
        $template_dir . '/pages',
    );
    
    $matched_templates = array();
    
    foreach ( $scan_dirs as $dir ) {
        if ( ! is_dir( $dir ) ) continue;
        
        $files = scandir( $dir );
        foreach ( $files as $file ) {
            if ( $file === '.' || $file === '..' ) continue;
            
            $path = $dir . '/' . $file;
            if ( is_file( $path ) && pathinfo( $path, PATHINFO_EXTENSION ) === 'php' ) {
                $content = file_get_contents( $path );
                // Case-insensitive search inside the raw PHP file
                if ( stripos( $content, $search_query ) !== false ) {
                    // This template contains the word! Keep track of it.
                    $rel_path = str_replace( $template_dir . '/', '', $path );
                    
                    // Windows path normalization
                    $rel_path = str_replace( '\\', '/', $rel_path );
                    
                    $matched_templates[] = $rel_path;
                }
            }
        }
    }
    
    if ( ! empty( $matched_templates ) ) {
        $matched_templates = array_unique( $matched_templates );
        $front_page_id = get_option( 'page_on_front' );
        
        foreach ( $matched_templates as $template ) {
            $pages_to_add = array();
            
            // If the matching content is in front-page.php (or it maps to the front page)
            if ( $template === 'front-page.php' && $front_page_id ) {
                $pages_to_add[] = get_post( $front_page_id );
            } else {
                // Query custom pages that are using this specific template
                $args = array(
                    'post_type' => 'page',
                    'meta_key' => '_wp_page_template',
                    'meta_value' => $template,
                    'posts_per_page' => -1,
                    'post_status' => 'publish'
                );
                $pages = get_posts( $args );
                if ( $pages ) {
                    $pages_to_add = array_merge( $pages_to_add, $pages );
                }
            }
            
            // Inject the discovered pages into the organic search results
            foreach ( $pages_to_add as $page ) {
                if ( $page ) {
                    $already_in = false;
                    foreach ( $posts as $p ) {
                        if ( $p->ID == $page->ID ) {
                            $already_in = true;
                            break;
                        }
                    }
                    if ( ! $already_in ) {
                        // Push to the very top!
                        array_unshift( $posts, $page );
                    }
                }
            }
        }
    }

    return $posts;
}
add_filter( 'the_posts', 'ccr_extreme_template_scanner', 10, 2 );

