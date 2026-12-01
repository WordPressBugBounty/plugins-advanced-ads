<?php
/**
 * Render column.
 *
 * @package AdvancedAds
 * @var int   $ad_id Ad ID.
 * @var list<array{edit_link: string, title: string}> $groups Groups the ad is used in.
 * @var list<array{edit_link: string, title: string}> $placements Placements the ad is used in.
 */

use AdvancedAds\Utilities\WordPress;

defined( 'ABSPATH' ) || exit;

if ( $groups ) :
	?>
	<strong><?php echo esc_html__( 'Groups', 'advanced-ads' ) . ':'; ?></strong>
	<div>
		<?php
		$group_links = [];
		foreach ( $groups as $group ) {
			$group_links[] = '<a href="' . esc_url( $group['edit_link'] ) . '" target="_blank">'
				. esc_html( $group['title'] ) . '</a>';
		}
		echo wp_kses( implode( ', ', $group_links ), WordPress::allowed_html( 'link' ) );
		?>
	</div>
	<?php
endif;

if ( $groups && $placements ) {
	echo '<br>';
}

if ( $placements ) :
	?>
	<strong><?php echo esc_html__( 'Placements', 'advanced-ads' ) . ':'; ?></strong>
	<div>
		<?php
		$placement_links = [];
		foreach ( $placements as $placement ) {
			$placement_links[] = '<a href="' . esc_url( $placement['edit_link'] ) . '" target="_blank">'
				. esc_html( $placement['title'] ) . '</a>';
		}
		echo wp_kses( implode( ', ', $placement_links ), WordPress::allowed_html( 'link' ) );
		?>
	</div>
	<?php
endif;
