<?php
add_action( 'admin_menu', 'fitness_health_coach_getting_started' );
function fitness_health_coach_getting_started() {
	add_theme_page( esc_html__('Get Started', 'fitness-health-coach'), esc_html__('Get Started', 'fitness-health-coach'), 'edit_theme_options', 'fitness-health-coach-guide-page', 'fitness_health_coach_test_guide');
}

// Add a Custom CSS file to WP Admin Area
function fitness_health_coach_admin_theme_style() {
   wp_enqueue_style('custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/get-started/get-started.css');
  
}
add_action('admin_enqueue_scripts', 'fitness_health_coach_admin_theme_style');

//guidline for about theme
function fitness_health_coach_test_guide() { 
	//custom function about theme customizer
	$return = add_query_arg( array()) ;
	$theme = wp_get_theme( 'fitness-health-coach' );
?>
	<div class="wrapper-outer">
		<div class="left-main-box">
			<div class="intro"><h3><?php echo esc_html( $theme->Name ); ?></h3></div>
			<div class="left-inner">
				<div class="about-wrapper">
					<div class="col-left">
						<p><?php echo esc_html( $theme->get( 'Description' ) ); ?></p>
					</div>
					<div class="col-right">
						<img role="img" src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/get-started/images/screenshot.png" alt="" />
					</div>
				</div>
				<div class="link-wrapper">
					<h4><?php esc_html_e('Important Links', 'fitness-health-coach'); ?></h4>
					<div class="link-buttons">
						<a class="visit-btn" href="<?php echo esc_url( home_url() ); ?>" target="_blank"><?php esc_html_e('Visit Site', 'fitness-health-coach'); ?></a>
						<a href="<?php echo esc_url( FITNESS_HEALTH_COACH_THEME_DOC ); ?>" target="_blank"><?php esc_html_e('Free Setup Guide', 'fitness-health-coach'); ?></a>
						<a href="<?php echo esc_url( FITNESS_HEALTH_COACH_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Support Forum', 'fitness-health-coach'); ?></a>
						<a href="<?php echo esc_url( FITNESS_HEALTH_COACH_PRO_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'fitness-health-coach'); ?></a>
						<a href="<?php echo esc_url( FITNESS_HEALTH_COACH_PRO_THEME_DOC ); ?>" target="_blank"><?php esc_html_e('Pro Setup Guide', 'fitness-health-coach'); ?></a>
					</div>
				</div>
				<div class="support-wrapper">
					<div class="editor-box">
						<i class="dashicons dashicons-admin-appearance"></i>
						<h4><?php esc_html_e('Theme Customization', 'fitness-health-coach'); ?></h4>
						<p><?php esc_html_e('Effortlessly modify & maintain your site using editor.', 'fitness-health-coach'); ?></p>
						<div class="support-button">
							<a class="button button-primary" href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>" target="_blank"><?php esc_html_e('Site Editor', 'fitness-health-coach'); ?></a>
						</div>
					</div>
					<div class="support-box">
						<i class="dashicons dashicons-microphone"></i>
						<h4><?php esc_html_e('Need Support?', 'fitness-health-coach'); ?></h4>
						<p><?php esc_html_e('Go to our support forum to help you in case of queries.', 'fitness-health-coach'); ?></p>
						<div class="support-button">
							<a class="button button-primary" href="<?php echo esc_url( FITNESS_HEALTH_COACH_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Get Support', 'fitness-health-coach'); ?></a>
						</div>
					</div>
					<div class="review-box">
						<i class="dashicons dashicons-star-filled"></i>
						<h4><?php esc_html_e('Leave Us A Review', 'fitness-health-coach'); ?></h4>
						<p><?php esc_html_e('Are you enjoying Our Theme? We would Love to hear your Feedback.', 'fitness-health-coach'); ?></p>
						<div class="support-button">
							<a class="button button-primary" href="<?php echo esc_url( FITNESS_HEALTH_COACH_REVIEW ); ?>" target="_blank"><?php esc_html_e('Rate Us', 'fitness-health-coach'); ?></a>
						</div>
					</div>
				</div>
			</div>
			<div class="go-premium-box">
				<h4><?php esc_html_e('Why Go For Premium?', 'fitness-health-coach'); ?></h4>
				<ul class="pro-list">
					<li><?php esc_html_e('Advanced Customization Options', 'fitness-health-coach');?></li>
					<li><?php esc_html_e('One-Click Demo Import', 'fitness-health-coach');?></li>
					<li><?php esc_html_e('WooCommerce Integration & Enhanced Features', 'fitness-health-coach');?></li>
					<li><?php esc_html_e('Performance Optimization & SEO-Ready', 'fitness-health-coach');?></li>
					<li><?php esc_html_e('Premium Support & Regular Updates', 'fitness-health-coach');?></li>
				</ul>
			</div>
		</div>
		<div class="right-main-box">
			<div class="right-inner">
				<div class="pro-boxes">
					<h4><?php esc_html_e('Get Theme Bundle', 'fitness-health-coach'); ?></h4>
					<p><?php esc_html_e('60+ Premium WordPress Themes', 'fitness-health-coach'); ?></p>
					<p class="main-bundle-price" ><strong class="cancel-bundle-price"><?php esc_html_e('$2340', 'fitness-health-coach'); ?></strong><span class="bundle-price"><?php esc_html_e('$86', 'fitness-health-coach'); ?></span></p>
					<img role="img" src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/get-started/images/bundle.png" alt="bundle image" />
					<p><?php esc_html_e('SUMMER SALE: ', 'fitness-health-coach'); ?><strong><?php esc_html_e('Extra 20%', 'fitness-health-coach'); ?></strong><?php esc_html_e(' OFF on WordPress Theme Bundle Use Code: ', 'fitness-health-coach'); ?><strong><?php esc_html_e('“HEAT20”', 'fitness-health-coach'); ?></strong></p>
					<a href="<?php echo esc_url( FITNESS_HEALTH_COACH_PRO_THEME_BUNDLE ); ?>" target="_blank"><?php esc_html_e('Get Theme Bundle For ', 'fitness-health-coach'); ?><span><?php esc_html_e('$86', 'fitness-health-coach'); ?></a>
				</div>
				<div class="pro-boxes pro-theme-container">
					<h4><?php esc_html_e('Fitness Health Coach Pro', 'fitness-health-coach'); ?></h4>
					<p class="pro-theme-price" ><?php esc_html_e('$39', 'fitness-health-coach'); ?></p>
					<img role="img" src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/get-started/images/premium.png" alt="premium image" />
					<p><?php esc_html_e('SUMMER SALE: ', 'fitness-health-coach'); ?><strong><?php esc_html_e('Extra 25%', 'fitness-health-coach'); ?></strong><?php esc_html_e(' OFF on WordPress Block Themes! Use Code: ', 'fitness-health-coach'); ?><strong><?php esc_html_e('“SUMMER25”', 'fitness-health-coach'); ?></strong></p>
					<a href="<?php echo esc_url( FITNESS_HEALTH_COACH_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Upgrade To Pro At Just at $29.25', 'fitness-health-coach'); ?></a>
				</div>
				<div class="pro-boxes last-pro-box">
					<h4><?php esc_html_e('View All Our Themes', 'fitness-health-coach'); ?></h4>
					<img role="img" src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/get-started/images/all-themes.png" alt="all themes image" />
					<a href="<?php echo esc_url( FITNESS_HEALTH_COACH_PRO_ALL_THEMES ); ?>" target="_blank"><?php esc_html_e('View All Our Premium Themes', 'fitness-health-coach'); ?></a>
				</div>
			</div>
		</div>
	</div>
<?php } ?>