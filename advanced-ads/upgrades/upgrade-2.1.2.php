<?php
/**
 * Migrate legacy ads.txt option keys into the settings-registry shape.
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   2.1.2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map old ads.txt storage onto the new field keys.
 *
 * Old (`advanced_ads_ads_txt`):
 * - custom
 * - networks.adsense.disabled
 *
 * New:
 * - advanced_ads_ads_txt[content]
 * - advanced-ads[ads-txt][adsense-toggle]
 *
 * @return void
 */
function advads_upgrade_2_1_2_migrate_ads_txt_settings(): void {
	$ads_txt = get_option( 'advanced_ads_ads_txt', [] );
	if ( ! is_array( $ads_txt ) ) {
		return;
	}

	$changed = false;

	if ( ! array_key_exists( 'content', $ads_txt ) && array_key_exists( 'custom', $ads_txt ) ) {
		$ads_txt['content'] = $ads_txt['custom'];
		$changed            = true;
	}

	if ( $changed ) {
		update_option( 'advanced_ads_ads_txt', $ads_txt );
	}

	$disabled = null;
	if ( isset( $ads_txt['networks']['adsense'] ) && is_array( $ads_txt['networks']['adsense'] ) && array_key_exists( 'disabled', $ads_txt['networks']['adsense'] ) ) {
		$disabled = (bool) $ads_txt['networks']['adsense']['disabled'];
	}

	if ( null === $disabled ) {
		return;
	}

	$main = get_option( ADVADS_SLUG, [] );
	if ( ! is_array( $main ) ) {
		$main = [];
	}

	if ( isset( $main['ads-txt'] ) && is_array( $main['ads-txt'] ) && array_key_exists( 'adsense-toggle', $main['ads-txt'] ) ) {
		return;
	}

	if ( ! isset( $main['ads-txt'] ) || ! is_array( $main['ads-txt'] ) ) {
		$main['ads-txt'] = [];
	}

	$main['ads-txt']['adsense-toggle'] = $disabled;
	update_option( ADVADS_SLUG, $main );
}

advads_upgrade_2_1_2_migrate_ads_txt_settings();