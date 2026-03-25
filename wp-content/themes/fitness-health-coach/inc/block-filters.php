<?php
/**
 * Block Filters
 *
 * @package fitness_health_coach
 * @since 1.0
 */

function fitness_health_coach_block_wrapper( $fitness_health_coach_block_content, $fitness_health_coach_block ) {

	if ( 'core/button' === $fitness_health_coach_block['blockName'] ) {
		
		if( isset( $fitness_health_coach_block['attrs']['className'] ) && strpos( $fitness_health_coach_block['attrs']['className'], 'has-arrow' ) ) {
			$fitness_health_coach_block_content = str_replace( '</a>', fitness_health_coach_get_svg( array( 'icon' => esc_attr( 'caret-circle-right' ) ) ) . '</a>', $fitness_health_coach_block_content );
			return $fitness_health_coach_block_content;
		}
	}

	if( ! is_single() ) {
	
		if ( 'core/post-terms'  === $fitness_health_coach_block['blockName'] ) {
			if( 'post_tag' === $fitness_health_coach_block['attrs']['term'] ) {
				$fitness_health_coach_block_content = str_replace( '<div class="taxonomy-post_tag wp-block-post-terms">', '<div class="taxonomy-post_tag wp-block-post-terms flex">' . fitness_health_coach_get_svg( array( 'icon' => esc_attr( 'tags' ) ) ), $fitness_health_coach_block_content );
			}

			if( 'category' ===  $fitness_health_coach_block['attrs']['term'] ) {
				$fitness_health_coach_block_content = str_replace( '<div class="taxonomy-category wp-block-post-terms">', '<div class="taxonomy-category wp-block-post-terms flex">' . fitness_health_coach_get_svg( array( 'icon' => esc_attr( 'category' ) ) ), $fitness_health_coach_block_content );
			}
			return $fitness_health_coach_block_content;
		}
		if ( 'core/post-date' === $fitness_health_coach_block['blockName'] ) {
			$fitness_health_coach_block_content = str_replace( '<div class="wp-block-post-date">', '<div class="wp-block-post-date flex">' . fitness_health_coach_get_svg( array( 'icon' => esc_attr( 'calendar' ) ) ), $fitness_health_coach_block_content );
			return $fitness_health_coach_block_content;
		}
		if ( 'core/post-author' === $fitness_health_coach_block['blockName'] ) {
			$fitness_health_coach_block_content = str_replace( '<div class="wp-block-post-author">', '<div class="wp-block-post-author flex">' . fitness_health_coach_get_svg( array( 'icon' => esc_attr( 'user' ) ) ), $fitness_health_coach_block_content );
			return $fitness_health_coach_block_content;
		}
	}
	if( is_single() ){

		// Add chevron icon to the navigations
		if ( 'core/post-navigation-link' === $fitness_health_coach_block['blockName'] ) {
			if( isset( $fitness_health_coach_block['attrs']['type'] ) && 'previous' === $fitness_health_coach_block['attrs']['type'] ) {
				$fitness_health_coach_block_content = str_replace( '<span class="post-navigation-link__label">', '<span class="post-navigation-link__label">' . fitness_health_coach_get_svg( array( 'icon' => esc_attr( 'prev' ) ) ), $fitness_health_coach_block_content );
			}
			else {
				$fitness_health_coach_block_content = str_replace( '<span class="post-navigation-link__label">Next Post', '<span class="post-navigation-link__label">Next Post' . fitness_health_coach_get_svg( array( 'icon' => esc_attr( 'next' ) ) ), $fitness_health_coach_block_content );
			}
			return $fitness_health_coach_block_content;
		}
		if ( 'core/post-date' === $fitness_health_coach_block['blockName'] ) {
            $fitness_health_coach_block_content = str_replace( '<div class="wp-block-post-date">', '<div class="wp-block-post-date flex">' . fitness_health_coach_get_svg( array( 'icon' => 'calendar' ) ), $fitness_health_coach_block_content );
            return $fitness_health_coach_block_content;
        }
		if ( 'core/post-author' === $fitness_health_coach_block['blockName'] ) {
            $fitness_health_coach_block_content = str_replace( '<div class="wp-block-post-author">', '<div class="wp-block-post-author flex">' . fitness_health_coach_get_svg( array( 'icon' => 'user' ) ), $fitness_health_coach_block_content );
            return $fitness_health_coach_block_content;
        }

	}
    return $fitness_health_coach_block_content;
}
	
add_filter( 'render_block', 'fitness_health_coach_block_wrapper', 10, 2 );
