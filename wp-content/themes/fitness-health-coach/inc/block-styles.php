<?php
/**
 * Block Styles
 *
 * @package fitness_health_coach
 * @since 1.0
 */

if ( function_exists( 'register_block_style' ) ) {
	function fitness_health_coach_register_block_styles() {

		//Wp Block Padding Zero
		register_block_style(
			'core/group',
			array(
				'name'  => 'fitness-health-coach-padding-0',
				'label' => esc_html__( 'No Padding', 'fitness-health-coach' ),
			)
		);

		//Wp Block Post Author Style
		register_block_style(
			'core/post-author',
			array(
				'name'  => 'fitness-health-coach-post-author-card',
				'label' => esc_html__( 'Theme Style', 'fitness-health-coach' ),
			)
		);

		//Wp Block Button Style
		register_block_style(
			'core/button',
			array(
				'name'         => 'fitness-health-coach-button',
				'label'        => esc_html__( 'Plain', 'fitness-health-coach' ),
			)
		);

		//Post Comments Style
		register_block_style(
			'core/post-comments',
			array(
				'name'         => 'fitness-health-coach-post-comments',
				'label'        => esc_html__( 'Theme Style', 'fitness-health-coach' ),
			)
		);

		//Latest Comments Style
		register_block_style(
			'core/latest-comments',
			array(
				'name'         => 'fitness-health-coach-latest-comments',
				'label'        => esc_html__( 'Theme Style', 'fitness-health-coach' ),
			)
		);


		//Wp Block Table Style
		register_block_style(
			'core/table',
			array(
				'name'         => 'fitness-health-coach-wp-table',
				'label'        => esc_html__( 'Theme Style', 'fitness-health-coach' ),
			)
		);


		//Wp Block Pre Style
		register_block_style(
			'core/preformatted',
			array(
				'name'         => 'fitness-health-coach-wp-preformatted',
				'label'        => esc_html__( 'Theme Style', 'fitness-health-coach' ),
			)
		);

		//Wp Block Verse Style
		register_block_style(
			'core/verse',
			array(
				'name'         => 'fitness-health-coach-wp-verse',
				'label'        => esc_html__( 'Theme Style', 'fitness-health-coach' ),
			)
		);
	}
	add_action( 'init', 'fitness_health_coach_register_block_styles' );
}
