<?php // phpcs:ignore WordPress.Files.FileName.InvalidClassFileName
/**
 * Backward compatibility shim for add-ons reading the license status.
 *
 * @deprecated 2.0.27 Use {@see \AdvancedAds\License\License} instead.
 * @package AdvancedAds
 */

use AdvancedAds\License\License;
use AdvancedAds\Utilities\Addons;

defined( 'ABSPATH' ) || exit;

/**
 * Handle add-on licenses.
 *
 * @deprecated 2.0.27 Use {@see License}.
 */
class Advanced_Ads_Admin_Licenses {

	/**
	 * Return an instance of this class.
	 *
	 * @deprecated 2.0.27
	 *
	 * @return self
	 */
	public static function get_instance() {
		static $instance;

		if ( null === $instance ) {
			$instance = new self();
		}

		return $instance;
	}

	/**
	 * Get license status of an add-on.
	 *
	 * @deprecated 2.0.27 Use {@see License::license_for_addon()}.
	 *
	 * @param string $slug Options slug of the add-on, i.e. its text domain such as `advanced-ads-gam`.
	 *
	 * @return string|false `valid` or `expired` from the license covering the add-on on this site, false when none does.
	 */
	public function get_license_status( $slug = '' ) {
		_deprecated_function( __METHOD__, '2.0.27', '\AdvancedAds\License\License::license_for_addon()' );

		$addon_id = Addons::addon_id_for_text_domain( (string) $slug );
		$row      = null === $addon_id ? null : License::get_instance()->license_for_addon( $addon_id );
		if ( null === $row ) {
			return false;
		}

		return 'expired' === strtolower( (string) ( $row['status'] ?? '' ) ) ? 'expired' : 'valid';
	}
}
