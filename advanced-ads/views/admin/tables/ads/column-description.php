<?php
/**
 * Render the "Notes" column content in the ad list.
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   1.48.0
 *
 * @var string $description ad description.
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="advads-ad-list-description">
	<?php echo esc_html( $description ); ?>
</div>
