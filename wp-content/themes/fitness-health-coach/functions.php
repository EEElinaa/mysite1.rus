<?php
/**
 * Fitness Health Coach functions and definitions
 *
 * @package fitness_health_coach
 * @since 1.0
 */

if ( ! function_exists( 'fitness_health_coach_support' ) ) :
	function fitness_health_coach_support() {

		load_theme_textdomain( 'fitness-health-coach', get_template_directory() . '/languages' );

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		add_theme_support('woocommerce');

		// Enqueue editor styles.
		add_editor_style(get_stylesheet_directory_uri() . '/assets/css/editor-style.css');

		/* Theme Credit link */
		define('FITNESS_HEALTH_COACH_BUY_NOW',__('https://www.cretathemes.com/products/fitness-wordpress-theme','fitness-health-coach'));
		define('FITNESS_HEALTH_COACH_PRO_DEMO',__('https://pattern.cretathemes.com/fitness-health-coach/','fitness-health-coach'));
		define('FITNESS_HEALTH_COACH_THEME_DOC',__('https://pattern.cretathemes.com/free-guide/fitness-health-coach/','fitness-health-coach'));
		define('FITNESS_HEALTH_COACH_PRO_THEME_DOC',__('https://pattern.cretathemes.com/pro-guide/fitness-health-coach/','fitness-health-coach'));
		define('FITNESS_HEALTH_COACH_SUPPORT',__('https://wordpress.org/support/theme/fitness-health-coach/','fitness-health-coach'));
		define('FITNESS_HEALTH_COACH_REVIEW',__('https://wordpress.org/support/theme/fitness-health-coach/reviews/#new-post','fitness-health-coach'));
		define('FITNESS_HEALTH_COACH_PRO_THEME_BUNDLE',__('https://www.cretathemes.com/products/wordpress-theme-bundle','fitness-health-coach'));
		define('FITNESS_HEALTH_COACH_PRO_ALL_THEMES',__('https://www.cretathemes.com/collections/wordpress-block-themes','fitness-health-coach'));

	}
endif;

add_action( 'after_setup_theme', 'fitness_health_coach_support' );

if ( ! function_exists( 'fitness_health_coach_styles' ) ) :
	function fitness_health_coach_styles() {
		// Register theme stylesheet.
		$fitness_health_coach_theme_version = wp_get_theme()->get( 'Version' );

		$fitness_health_coach_version_string = is_string( $fitness_health_coach_theme_version ) ? $fitness_health_coach_theme_version : false;
		wp_enqueue_style(
			'fitness-health-coach-style',
			get_template_directory_uri() . '/style.css',
			array(),
			$fitness_health_coach_version_string
		);

		wp_enqueue_style( 'dashicons' );

		wp_enqueue_style( 'fitness-health-coach-animate-css', esc_url(get_template_directory_uri()).'/assets/css/animate.css' );

		wp_enqueue_script( 'fitness-health-coach-jquery-wow', esc_url(get_template_directory_uri()) . '/assets/js/wow.js', array('jquery') );

		wp_style_add_data( 'fitness-health-coach-style', 'rtl', 'replace' );

		//font-awesome
		wp_enqueue_style( 'fitness-health-coach-fontawesome', get_template_directory_uri() . '/inc/fontawesome/css/all.css'
			, array(), '6.7.0' );


		// Enqueue Swiper CSS
		wp_enqueue_style(
		    'fitness-health-coach-swiper-bundle-style',
		    get_template_directory_uri() . '/assets/css/swiper-bundle.css',
		    array(),
		    $fitness_health_coach_version_string
		);

		// Enqueue Swiper JS
		wp_enqueue_script(
		    'fitness-health-coach-swiper-bundle-scripts',
		    get_template_directory_uri() . '/assets/js/swiper-bundle.js',
		    array('jquery'),
		    $fitness_health_coach_version_string,
		    true
		);

		// Enqueue Custom Script (depends on Swiper too)
		wp_enqueue_script(
		    'fitness-health-coach-custom-script',
		    get_template_directory_uri() . '/assets/js/custom-script.js',
		    array('jquery'),
		    $fitness_health_coach_version_string,
		    true
		);
	}
endif;

add_action( 'wp_enqueue_scripts', 'fitness_health_coach_styles' );

/* Enqueue admin-notice-script js */
add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'appearance_page_fitness-health-coach') return;

    wp_enqueue_script('admin-notice-script', get_template_directory_uri() . '/get-started/js/admin-notice-script.js', ['jquery'], null, true);
    wp_localize_script('admin-notice-script', 'pluginInstallerData', [
        'ajaxurl'     => admin_url('admin-ajax.php'),
        'nonce'       => wp_create_nonce('install_cretatestimonial_nonce'), // Match this with PHP nonce check
        'redirectUrl' => admin_url('themes.php?page=fitness-health-coach-guide-page'),
    ]);
});

add_action('wp_ajax_check_creta_testimonial_activation', function () {
    include_once ABSPATH . 'wp-admin/includes/plugin.php';
    $fitness_health_coach_plugin_file = 'creta-testimonial-showcase/creta-testimonial-showcase.php';

    if (is_plugin_active($fitness_health_coach_plugin_file)) {
        wp_send_json_success(['active' => true]);
    } else {
        wp_send_json_success(['active' => false]);
    }
});

// Add block patterns
require get_template_directory() . '/inc/block-patterns.php';

// Add block styles
require get_template_directory() . '/inc/block-styles.php';

// Block Filters
require get_template_directory() . '/inc/block-filters.php';

// Svg icons
require get_template_directory() . '/inc/icon-function.php';

// TGM plugin
require get_template_directory() . '/inc/tgm/tgm.php';

// Customizer
require get_template_directory() . '/inc/customizer.php';

// Get Started.
require get_template_directory() . '/inc/get-started/get-started.php';

// Add Getstart admin notice
function fitness_health_coach_admin_notice() { 
    global $pagenow;
    $theme_args      = wp_get_theme();
    $meta            = get_option( 'fitness_health_coach_admin_notice' );
    $name            = $theme_args->__get( 'Name' );
    $current_screen  = get_current_screen();

    if( !$meta ){
	    if( is_network_admin() ){
	        return;
	    }

	    if( ! current_user_can( 'manage_options' ) ){
	        return;
	    } if($current_screen->base != 'appearance_page_fitness-health-coach-guide-page' && $current_screen->base != 'toplevel_page_cretats-theme-showcase' ) { ?>

	    <div class="notice notice-success dash-notice">
	        <h1><?php esc_html_e('Hey, Thank you for installing Fitness Health Coach Theme!', 'fitness-health-coach'); ?></h1>
	        <p><a href="javascript:void(0);" id="install-activate-button" class="button admin-button info-button get-start-btn">
				   <?php echo __('Nevigate Getstart', 'fitness-health-coach'); ?>
				</a> 
	        	<script type="text/javascript">
				document.getElementById('install-activate-button').addEventListener('click', function () {
				    const fitness_health_coach_button = this;
				    const fitness_health_coach_redirectUrl = '<?php echo esc_url(admin_url("themes.php?page=fitness-health-coach-guide-page")); ?>';
				    // First, check if plugin is already active
				    jQuery.post(ajaxurl, { action: 'check_creta_testimonial_activation' }, function (response) {
				        if (response.success && response.data.active) {
				            // Plugin already active — just redirect
				            window.location.href = fitness_health_coach_redirectUrl;
				        } else {
				            // Show Installing & Activating only if not already active
				            fitness_health_coach_button.textContent = 'Nevigate Getstart';

				            jQuery.post(ajaxurl, {
				                action: 'install_and_activate_creta_testimonial_plugin',
				                nonce: '<?php echo wp_create_nonce("install_activate_nonce"); ?>'
				            }, function (response) {
				                if (response.success) {
				                    window.location.href = fitness_health_coach_redirectUrl;
				                } else {
				                    alert('Failed to activate the plugin.');
				                    fitness_health_coach_button.textContent = 'Try Again';
				                }
				            });
				        }
				    });
				});
				</script>

	        	<a class="button button-primary site-edit" href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>"><?php esc_html_e('Site Editor', 'fitness-health-coach'); ?></a> 
				<a class="button button-primary buy-now-btn" href="<?php echo esc_url( FITNESS_HEALTH_COACH_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Pro', 'fitness-health-coach'); ?></a>
				<a class="button button-primary bundle-btn" href="<?php echo esc_url( FITNESS_HEALTH_COACH_PRO_THEME_BUNDLE ); ?>" target="_blank"><?php esc_html_e('Get Bundle', 'fitness-health-coach'); ?></a>
	        </p>
	        <p class="dismiss-link"><strong><a href="?fitness_health_coach_admin_notice=1"><?php esc_html_e( 'Dismiss', 'fitness-health-coach' ); ?></a></strong></p>
	    </div>
	    <?php

	}?>
	    <?php

	}
}

add_action( 'admin_notices', 'fitness_health_coach_admin_notice' );

if( ! function_exists( 'fitness_health_coach_update_admin_notice' ) ) :
/**
 * Updating admin notice on dismiss
*/
function fitness_health_coach_update_admin_notice(){
    if ( isset( $_GET['fitness_health_coach_admin_notice'] ) && $_GET['fitness_health_coach_admin_notice'] = '1' ) {
        update_option( 'fitness_health_coach_admin_notice', true );
    }
}
endif;
add_action( 'admin_init', 'fitness_health_coach_update_admin_notice' );

//After Switch theme function
add_action('after_switch_theme', 'fitness_health_coach_getstart_setup_options');
function fitness_health_coach_getstart_setup_options () {
    update_option('fitness_health_coach_admin_notice', FALSE );
}
add_action('admin_bar_menu', 'your_plugin_adminbar_link', 100);
function your_plugin_adminbar_link($wp_admin_bar) {
    $wp_admin_bar->add_node([
        'id'    => 'yourplugin_upgrade',
        'title' => ' Upgrade to Pro',
        'href'  => 'https://www.cretathemes.com/products/fitness-wordpress-theme',
        'meta'  => array(
            'target' => '_blank',
        )
    ]);
}