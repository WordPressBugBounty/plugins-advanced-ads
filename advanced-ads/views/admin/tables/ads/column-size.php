<?php
/**
 * Render the ad size column content in the ad list.
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   1.48.0
 *
 * @var string $size ad size string.
 */

defined( 'ABSPATH' ) || exit;
?>
<span class="advads-ad-size">
	<?php echo esc_html( $size ); ?>
</span>

