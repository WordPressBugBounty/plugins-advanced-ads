<?php
/**
 * Array with admin notices
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 */

use AdvancedAds\Utilities\WordPress;

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'ADVADS_NOTICE_TYPES' ) ) {
	define(
		'ADVADS_NOTICE_TYPES',
		[
			'info'      => 'info',
			'subscribe' => 'subscribe',
			'error'     => 'plugin_error',
			'promo'     => 'promo',
		]
	);
}

$advanced_ads_admin_notices = [
	// email tutorial.
	'nl_first_steps'  => [
		'type'         => ADVADS_NOTICE_TYPES['subscribe'],
		'text'         => __( 'Thank you for activating <strong>Advanced Ads</strong>. Would you like to receive the first steps via email?', 'advanced-ads' ),
		'confirm_text' => __( 'Yes, send it', 'advanced-ads' ),
		'global'       => false,
	],
	// free add-ons.
	'nl_free_addons'  => [
		'type'         => ADVADS_NOTICE_TYPES['subscribe'],
		'text'         => __( 'Hey, welcome to Advanced Ads! Join our newsletter and snag <strong>2 free add-ons</strong> plus our email intro course. It’s the perfect way to get started smoothly!', 'advanced-ads' ),
		'confirm_text' => __( 'Subscribe me now', 'advanced-ads' ),
		'global'       => false,
	],
	// adsense newsletter group.
	'nl_adsense'      => [
		'type'   => ADVADS_NOTICE_TYPES['subscribe'],
		'text'   => __( 'Learn more about how and <strong>how much you can earn with AdSense</strong> and Advanced Ads from my dedicated newsletter.', 'advanced-ads' ),
		'global' => false,
	],
	// missing license codes.
	'license_invalid' => [
		'type' => ADVADS_NOTICE_TYPES['error'],
		'text' => __( 'One or more license keys for <strong>Advanced Ads add-ons are invalid or missing</strong>.', 'advanced-ads' ) . ' '
		/* translators: %s is a target URL. */
		. sprintf( __( 'Please <a href="%s">add valid license keys</a>.', 'advanced-ads' ), admin_url( 'admin.php?page=advanced-ads-app&path=/license' ) ),
	],
	// please review.
	'review'          => [
		'type'   => ADVADS_NOTICE_TYPES['info'],
		// 'text' => '<img src="' . ADVADS_BASE_URL . 'admin/assets/img/thomas.png" alt="Thomas" width="80" height="115" class="advads-review-image"/>'
		'text'   => '<div style="float: left; font-size: 4em; line-height: 1em; margin-right: 0.5em;">' . WordPress::get_count_ads() . '</div>'
					. '<div style="float:left;">'
					. '<p>' . __( '… ads created using <strong>Advanced Ads</strong>.', 'advanced-ads' ) . '</p>'
					. '<p>' . __( 'Do you find the plugin useful and would like to thank us for updates, fixing bugs and improving your ad setup?', 'advanced-ads' ) . '</p>'
					. '<p>' . __( 'If Advanced Ads helps you, you can leave a review.', 'advanced-ads' ) . '</p>'
					. '<p>'
					. '<span class="dashicons dashicons-external"></span>&nbsp;<strong><a href="https://wordpress.org/support/plugin/advanced-ads/reviews/#new-post" target="_blank">' . __( 'Sure, I appreciate your work', 'advanced-ads' ) . '</a></strong>'
					. ' &nbsp;&nbsp;<span class="dashicons dashicons-sos"></span>&nbsp;<a href="https://wpadvancedads.com/support/?utm_source=advanced-ads&utm_medium=link&utm_campaign=notice-review" target="_blank">' . __( 'Yes, but help me first to solve a problem, please', 'advanced-ads' ) . '</a>'
					. '</p></div>',
		'global' => false,
	],
	'monetize_wizard' => [
		'type' => ADVADS_NOTICE_TYPES['info'],
		'text' => sprintf(
			wp_kses_post(
			/* translators: %s: URL to the Advanced Ads setup wizard. */
				__( 'Quickly set up Advanced Ads and monetize your website with just a few clicks. <a class="button button-primary" href="%s">Launch the wizard</a>', 'advanced-ads' )
			),
			admin_url( 'admin.php?page=advanced-ads-app&path=/wizard' )
		),
	],
];

// List of plugins that handle ads and may conflict with Advanced Ads.
$plugin_conflicts = [
	// Ad management / insertion plugins.
	'ad-inserter/ad-inserter.php'                       => 'Ad Inserter',
	'adsanity/adsanity.php'                             => 'AdSanity',
	'wp-quads/wpquads.php'                              => 'WP QUADS',
	'quick-adsense-reloaded/quick-adsense-reloaded.php' => 'Quick AdSense Reloaded',
	'simple-ads-manager/simple-ads-manager.php'         => 'Simple Ads Manager',
	'adrotate/adrotate.php'                             => 'AdRotate',
	'adrotate-pro/adrotate-pro.php'                     => 'AdRotate Pro',
	'wp-insert/wp-insert.php'                           => 'WP Insert',
	'insert-post-ads/insert-post-ads.php'               => 'Insert Post Ads',

	// AdSense specific plugins.
	'adsense-plugin/adsense-plugin.php'                 => 'AdSense Plugin',
	'google-adsense/google-adsense.php'                 => 'Google AdSense',
	'adsense-made-easy/adsense-made-easy.php'           => 'AdSense Made Easy',

	// Auto ads / monetization plugins.
	'monetag/monetag.php'                               => 'Monetag',
	'media-net-ads/media-net-ads.php'                   => 'Media.net Ads',
	'ezoic/ezoic.php'                                   => 'Ezoic',
	'mediavine-control-panel/mediavine.php'             => 'Mediavine',
];


// Loop through conflict plugins.
foreach ( $plugin_conflicts as $slug => $name ) {
	if ( is_plugin_active( $slug ) ) {
		// Generate unique notice ID.
		$notice_id = str_replace( ' ', '_', strtolower( $name ) );
		$notice_id = sanitize_title( $notice_id ) . '_active';

		$advanced_ads_admin_notices[ $notice_id ] = [
			'type'   => ADVADS_NOTICE_TYPES['error'],
			'text'   => sprintf(
				/* translators: %s: Plugin name */
				__( 'The <strong>%s</strong> plugin is active. Running it alongside <strong>Advanced Ads</strong> may lead to ad placement or display issues. Use only one plugin to insert ads.', 'advanced-ads' ),
				esc_html( $name )
			),
			'global' => true,
		];
	}
}

$advanced_ads_admin_notices = apply_filters(
	'advanced-ads-notices',
	$advanced_ads_admin_notices
);
