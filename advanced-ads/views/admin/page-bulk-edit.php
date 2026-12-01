<?php
/**
 * Page/Post bulk edit fields
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   2.0
 */

defined( 'ABSPATH' ) || exit;
?>
<fieldset class="inline-edit-col-right">
	<table class="advads-bulk-edit-fields">
		<tr>
			<td>
				<span class="title"><?php esc_html_e( 'Disable ads', 'advanced-ads' ); ?></span></td>
			<td>
				<label>
					<select name="advads_disable_ads">
						<option value="">— <?php esc_html_e( 'No Change', 'advanced-ads' ); ?> —</option>
						<option value="on"><?php esc_html_e( 'Disable', 'advanced-ads' ); ?></option>
						<option value="off"><?php esc_html_e( 'Allow', 'advanced-ads' ); ?></option>
					</select>
				</label>
			</td>
		</tr>
		<?php
		/**
		 * Fires after free bulk-edit rows so Pro can add its own.
		 */
		do_action( 'advanced-ads-post-bulk-edit-fields' );
		?>
	</table>
</fieldset>
