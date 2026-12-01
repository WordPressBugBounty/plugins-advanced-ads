<?php
/**
 * Render RSS section
 *
 * @package AdvancedAds
 */

use AdvancedAds\Rest\Tutorials_Feed;

defined( 'ABSPATH' ) || exit;
?>
<div class="advads-widget-wrapper">
	<div class="section-title">
		<h3><?php esc_html_e( 'Latest Tutorials from Advanced Ads', 'advanced-ads' ); ?></h3>
	</div>

	<?php Tutorials_Feed::render_placeholder(); ?>
</div>
