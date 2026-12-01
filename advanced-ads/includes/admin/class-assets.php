<?php
/**
 * Assets manages the enqueuing of styles and scripts for the administration area.
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   1.47.0
 */

namespace AdvancedAds\Admin;

use Advanced_Ads_Display_Conditions;
use AdvancedAds\Constants;
use AdvancedAds\Framework\Interfaces\Integration_Interface;
use AdvancedAds\License\Exchange_Handler;
use AdvancedAds\License\License;
use AdvancedAds\License\Shop_Client;
use AdvancedAds\Modules\AdSense\Utils;
use AdvancedAds\Utilities\Conditional;

defined( 'ABSPATH' ) || exit;

/**
 * Admin Assets.
 */
class Assets implements Integration_Interface {

	/**
	 * Hook into WordPress.
	 *
	 * @return void
	 */
	public function hooks(): void {
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_styles' ], 10, 0 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_scripts' ], 9, 0 );
	}

	/**
	 * Enqueue styles
	 *
	 * @return void
	 */
	public function enqueue_styles(): void {
		// Bail if we should bail.
		if ( $this->should_bail() ) {
			return;
		}

		// Only Advanced Ads screens — admin.css/ui.css have unscoped rules that leak into core lists.
		if ( Conditional::is_screen_advanced_ads() ) {
			wp_advads()->registry->enqueue_style( 'ui' );
			wp_advads()->registry->enqueue_style( 'admin' );
			wp_advads()->registry->enqueue_style( 'notifications' );
		}
	}

	/**
	 * Enqueue scripts
	 *
	 * @return void
	 */
	public function enqueue_scripts(): void {
		global $post;

		$screen  = get_current_screen();
		$is_ours = Conditional::is_screen_advanced_ads();

		// The WP Dashboard widget reads endpoints and i18n; everything else is for our own screens.
		if ( $is_ours || 'dashboard' === $screen->id ) {
			$this->enqueue_endpoints();
			$this->enqueue_i18n();
		}

		if ( $is_ours ) {
			$this->enqueue_security();
			$this->enqueue_site_info();
		}

		// Bail if we should bail.
		if ( $this->should_bail() ) {
			return;
		}

		// The ad block (block editor, site editor, widgets) and the classic editor shortcode button read advadsglobal.
		if ( $is_ours || in_array( $screen->base, [ 'post', 'site-editor', 'widgets' ], true ) ) {
			wp_advads_json_add(
				[
					'ajax_nonce'           => wp_create_nonce( 'advanced-ads-admin-ajax-nonce' ),
					'create_ad_url'        => esc_url( admin_url( 'post-new.php?post_type=advanced_ads' ) ),
					'create_your_first_ad' => __( 'Create your first ad', 'advanced-ads' ),
				],
				'advadsglobal'
			);
		}

		if ( $is_ours ) {
			wp_advads()->registry->enqueue_script( 'admin-global' );
			wp_advads()->registry->enqueue_script( 'commands' );
			wp_advads()->registry->enqueue_script( 'admin' );
			wp_advads()->registry->enqueue_script( 'conditions' );
			wp_advads()->registry->enqueue_script( 'adblocker-image-data' );
			wp_advads()->registry->enqueue_script( 'notifications-center' );

			$translation_array = [
				'condition_or'                 => __( 'or', 'advanced-ads' ),
				'condition_and'                => __( 'and', 'advanced-ads' ),
				/* translators: %s: name of the selected item. */
				'remove_item'                  => __( 'Remove %s', 'advanced-ads' ),
				'after_paragraph_promt'        => __( 'After which paragraph?', 'advanced-ads' ),
				'page_level_ads_enabled'       => Utils::get_auto_ads_messages()['enabled'],
				'today'                        => __( 'Today', 'advanced-ads' ),
				'yesterday'                    => __( 'Yesterday', 'advanced-ads' ),
				'this_month'                   => __( 'This Month', 'advanced-ads' ),
				/* translators: 1: The number of days. */
				'last_n_days'                  => __( 'Last %1$d days', 'advanced-ads' ),
				/* translators: 1: An error message. */
				'error_message'                => __( 'An error occurred: %1$s', 'advanced-ads' ),
				'all'                          => __( 'All', 'advanced-ads' ),
				'active'                       => __( 'Active', 'advanced-ads' ),
				'no_results'                   => __( 'There were no results returned for this ad. Please make sure it is active, generating impressions and double check your ad parameters.', 'advanced-ads' ),
				'show_inactive_ads'            => __( 'Show inactive ads', 'advanced-ads' ),
				'hide_inactive_ads'            => __( 'Hide inactive ads', 'advanced-ads' ),
				'display_conditions_form_name' => Advanced_Ads_Display_Conditions::FORM_NAME, // not meant for translation.
				'close'                        => __( 'Close', 'advanced-ads' ),
				'close_save'                   => __( 'Close and save', 'advanced-ads' ),
				'confirmation'                 => __( 'Data you have entered has not been saved. Are you sure you want to discard your changes?', 'advanced-ads' ),
				'admin_page'                   => $screen->id,
				'placements_allowed_ads'       => [
					'action' => 'advads_placements_allowed_ads',
					'nonce'  => wp_create_nonce( 'advads-create-new-placement' ),
				],
			];

			// TODO: remove later start using global data variable.
			wp_advads_json_add( $translation_array, 'advadstxt' );
		}

		if ( Constants::POST_TYPE_AD === $screen->id ) {
			wp_enqueue_media( [ 'post' => $post ] );
		}

		// Ad edit screen.
		if ( 'post' === $screen->base && Constants::POST_TYPE_AD === $screen->post_type ) {
			wp_advads()->registry->enqueue_script( 'ad-positioning' );
		}

		if ( in_array( $screen->id, [ 'edit-post', 'edit-page' ], true ) && current_user_can( 'edit_posts' ) ) {
			wp_advads()->registry->enqueue_script( 'page-quick-edit' );
			wp_advads_json_add( 'page_quick_edit', [ 'nonce' => wp_create_nonce( 'advads-post-quick-edit' ) ] );
		}
	}

	/**
	 * Global variables: advancedAds
	 *
	 * @return void
	 */
	private function enqueue_security() {
		$security = [
			'ajaxNonce' => wp_create_nonce( 'advanced-ads-admin-ajax-nonce' ),
		];

		wp_advads_json_add( 'security', $security );
	}

	/**
	 * Global variables: advancedAds
	 *
	 * @return void
	 */
	private function enqueue_site_info() {
		$endpoints = [
			'blogId'             => get_current_blog_id(),
			'homeUrl'            => get_home_url(),
			'siteUrl'            => get_site_url(),
			'phpVersion'         => phpversion(),
			'wpVersion'          => get_bloginfo( 'version' ),
			'proVersion'         => defined( 'AAP_VERSION' ),
			'hasAnyValidLicense' => License::get_instance()->has_valid_license(),
			'currentUserEmail'   => get_current_user_id() ? wp_get_current_user()->user_email : '',
		];

		wp_advads_json_add( 'siteInfo', $endpoints );
	}

	/**
	 * Global variables: advancedAds
	 *
	 * @return void
	 */
	private function enqueue_endpoints() {
		$endpoints = [
			'adminUrl'     => esc_url( admin_url( '/' ) ),
			'ajaxUrl'      => esc_url( admin_url( 'admin-ajax.php' ) ),
			'assetsUrl'    => esc_url( ADVADS_BASE_URL ),
			'dashboardUrl' => esc_url( admin_url( 'admin.php?page=advanced-ads' ) ),
			'editAd'       => esc_url( admin_url( 'post.php?action=edit&post=' ) ),
			'licenseNonce' => wp_create_nonce( Exchange_Handler::ACTION ),
			'restUrl'      => esc_url_raw( rest_url() ),
			'restNonce'    => wp_create_nonce( 'wp_rest' ),
			'shopUrl'      => esc_url( Shop_Client::base_url() ),
			'siteUrl'      => esc_url( site_url() ),
		];

		wp_advads_json_add( 'endpoints', $endpoints );
	}

	/**
	 * Localize i18n strings
	 *
	 * @return void
	 */
	private function enqueue_i18n() {
		$data = [
			'btnCloseLabel'      => __( 'Close', 'advanced-ads' ),
			'searchResultsLabel' => __( 'Showing search results for', 'advanced-ads' ),
			'tutorialsFeedError' => __( 'Error: the Advanced Ads blog feed could not be downloaded.', 'advanced-ads' ),
		];

		wp_advads_json_add( 'i18n', $data );
	}

	/**
	 * Check if we should bail from enqueueing assets.
	 *
	 * @return bool
	 */
	private function should_bail(): bool {
		$wp_screen = get_current_screen();

		$bail_screens = [
			'advanced-ads_page_advanced-ads-tools',
		];

		return in_array( $wp_screen->id, $bail_screens, true );
	}
}
