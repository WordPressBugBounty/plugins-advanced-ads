<?php // phpcs:ignoreFile

/**
 * Template for ad positioning.
 *
 * @var string $positioning         how should the ad be positioned.
 * @var array{top?: int, right?: int, bottom?: int, left?: int} $spacing the spacing around the ad.
 * @var array<string, array{title: string, description: string, options: array<string, array{img?: string}>}> $positioning_options array of positioning options.
 */

use AdvancedAds\Utilities\WordPress;

defined( 'ABSPATH' ) || exit;
?>
<div class="advads-ad-positioning-position advads-option-list">
	<span class="label"><?php esc_html_e( 'Text Flow', 'advanced-ads' ); ?></span>

	<div class="advads-ad-positioning-position-groups-wrapper" role="radiogroup" aria-label="<?php esc_attr_e( 'Text Flow', 'advanced-ads' ); ?>">
		<?php foreach ( $positioning_options as $group_name => $group ) : ?>
			<div class="advads-ad-positioning-position-group">
				<h3 class="advads-ad-positioning-position-group-heading"><?php echo esc_html( $group['title'] ); ?></h3>

				<?php foreach ( $group['options'] as $option_name => $option ) : ?>
					<?php $input_id = 'advads-ad-positioning-position-' . $option_name; ?>
					<label
						class="advads-ad-positioning-position-wrapper<?php echo( $option_name === $positioning ? ' is-checked' : '' ); ?>"
						for="<?php echo esc_attr( $input_id ); ?>"
					>
						<input
							type="radio"
							class="advads-ad-positioning-position-option"
							name="advanced_ad[output][position]"
							id="<?php echo esc_attr( $input_id ); ?>"
							value="<?php echo esc_attr( $option_name ); ?>"
							aria-label="<?php echo esc_attr( $group['title'] . ( isset( $option['label'] ) ? ': ' . $option['label'] : '' ) ); ?>"
							<?php checked( $option_name, $positioning ); ?>
						>

						<div class="advads-ad-positioning-position-icon">
							<?php
							echo wp_kses( WordPress::get_svg( 'advads-bknd-ui-pos-' . sanitize_file_name( $option['img'] ?? $group_name ) . '.svg', '/modules/ad-positioning/assets/img/' ), WordPress::allowed_html( 'svg' ) );
							?>
						</div>
					</label>
				<?php endforeach; ?>
				<p class="advads-ad-positioning-position-group-description">
					<?php echo esc_html( $group['description'] ); ?>
				</p>
			</div>
		<?php endforeach; ?>
	</div>
</div>
