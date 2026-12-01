<?php
/**
 * Render pro version marketing pitch
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   1.48.0
 */

defined( 'ABSPATH' ) || exit;
?>
<h3><?php esc_html_e( 'All Access – with all available add-ons', 'advanced-ads' ); ?></h3>
<ul>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'Advanced Ads Pro', 'advanced-ads' ); ?></li>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'Tracking', 'advanced-ads' ); ?></li>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'Responsive, AMP and Mobile ads', 'advanced-ads' ); ?></li>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'Google Ad Manager Integration', 'advanced-ads' ); ?></li>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'Sticky Ads', 'advanced-ads' ); ?></li>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'PopUp Ads', 'advanced-ads' ); ?></li>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'Selling Ads', 'advanced-ads' ); ?></li>
	<li><span class="dashicons dashicons-yes"></span><?php esc_html_e( 'Ad Slider', 'advanced-ads' ); ?></li>
</ul>
<p><?php esc_html_e( 'Risk free with 30-day Money-Back guarantee', 'advanced-ads' ); ?></p>
<a class="button button-primary"
		href="
			<?php
				echo esc_url(
					add_query_arg(
						[
							'page'         => 'advanced-ads-app',
							'path'         => '/license',
							'utm_source'   => 'advancedads',
							'utm_medium'   => 'in-plugin',
							'utm_campaign' => 'a2-in_plugin-pricing_table-all_access_plan',
						],
						admin_url( 'admin.php' )
					)
				);
				?>
		"

target="_blank"><?php esc_html_e( 'Get All Access', 'advanced-ads' ); ?></a>
