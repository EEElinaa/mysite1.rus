<?php
/**
 * Block Patterns
 *
 * @package fitness_health_coach
 * @since 1.0
 */

function fitness_health_coach_register_block_patterns() {
	$fitness_health_coach_block_pattern_categories = array(
		'fitness-health-coach' => array( 'label' => esc_html__( 'Fitness Health Coach', 'fitness-health-coach' ) ),
		'pages' => array( 'label' => esc_html__( 'Pages', 'fitness-health-coach' ) ),
	);

	$fitness_health_coach_block_pattern_categories = apply_filters( 'fitness_health_coach_fitness_health_coach_block_pattern_categories', $fitness_health_coach_block_pattern_categories );

	foreach ( $fitness_health_coach_block_pattern_categories as $name => $properties ) {
		if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties );
		}
	}
}
add_action( 'init', 'fitness_health_coach_register_block_patterns', 9 );