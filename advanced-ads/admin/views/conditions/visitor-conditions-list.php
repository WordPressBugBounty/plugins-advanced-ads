<?php
/**
 * Visitor conditions list template.
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   1.x.x
 *
 * @var array<string, array<string, mixed>> $conditions       Visitor conditions definitions.
 * @var string                              $form_name        Form name.
 * @var string                              $list_target      Target list.
 * @var array<int, array<string, mixed>>    $set_conditions   Set conditions.
 * @var array<string, mixed>                $conditions_types Conditions types.
 */

use AdvancedAds\Utilities\WordPress;

defined( 'ABSPATH' ) || exit;
?>
<table id="<?php echo esc_attr( $list_target ); ?>" class="advads-conditions-table">
	<tbody>
	<?php
	if ( isset( $set_conditions ) ) :
		$i = 0;
		foreach ( $set_conditions as $_options ) :
			if ( isset( $conditions[ $_options['type'] ]['metabox'] ) ) {
				$metabox = $conditions[ $_options['type'] ]['metabox'];
			} else {
				continue;
			}
			$connector = ( ! isset( $_options['connector'] ) || 'or' !== $_options['connector'] ) ? 'and' : 'or';
			if ( method_exists( $metabox[0], $metabox[1] ) ) {
				if ( $i > 0 ) :
					?>
					<tr class="advads-conditions-connector advads-conditions-connector-<?php echo esc_attr( $connector ); ?>">
						<td colspan="3">
							<?php echo wp_kses( Advanced_Ads_Visitor_Conditions::render_connector_option( $i, $connector, $form_name ), WordPress::allowed_html( 'checkbox' ) ); ?>
						</td>
					</tr>
				<?php endif; ?>
				<tr>
					<td class="advads-conditions-type"><?php echo esc_html( $conditions[ $_options['type'] ]['label'] ); ?></td>
					<td>
						<?php call_user_func( [ $metabox[0], $metabox[1] ], $_options, $i ++, $form_name ); // phpcs:ignore ?>
					</td>
					<td>
						<?php /* translators: %s: name of the selected item. */ ?>
						<button type="button" class="advads-conditions-remove button" aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s', 'advanced-ads' ), $conditions[ $_options['type'] ]['label'] ) ); ?>">x</button>
					</td>
				</tr>
				<?php
			}
		endforeach;
	endif;
	?>
	</tbody>
</table>
