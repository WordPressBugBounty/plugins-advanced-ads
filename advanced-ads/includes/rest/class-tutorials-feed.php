<?php
/**
 * Tutorials feed REST endpoint.
 *
 * Fetches tutorial posts from wpadvancedads.com only when requested,
 * using a neutral User-Agent (no site URL).
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 */

namespace AdvancedAds\Rest;

use AdvancedAds\Constants;
use AdvancedAds\Framework\Interfaces\Routes_Interface;
use AdvancedAds\Utilities\Conditional;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Rest Tutorials_Feed.
 */
class Tutorials_Feed implements Routes_Interface {

	/**
	 * Transient key for the tutorials feed HTML.
	 */
	const TRANSIENT_KEY = 'advads_feed_posts_v2';

	/**
	 * Registers routes with WordPress.
	 *
	 * @return void
	 */
	public function register_routes(): void {
		register_rest_route(
			Constants::REST_BASE,
			'/tutorials-feed',
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_feed' ],
				'permission_callback' => [ $this, 'can_view' ],
			]
		);
	}

	/**
	 * Permission callback — same capability as the dashboard widget.
	 *
	 * @return bool
	 */
	public function can_view(): bool {
		return Conditional::user_can( 'advanced_ads_see_interface' );
	}

	/**
	 * Render a Load-tutorials placeholder (no remote request).
	 *
	 * @return void
	 */
	public static function render_placeholder(): void {
		?>
		<div class="advads-tutorials-feed" data-advads-tutorials-feed>
			<button type="button" class="button">
				<?php esc_html_e( 'Load tutorials', 'advanced-ads' ); ?>
			</button>
		</div>
		<?php
	}

	/**
	 * Return tutorials feed HTML.
	 *
	 * @return WP_REST_Response
	 */
	public function get_feed(): WP_REST_Response {
		return rest_ensure_response(
			[
				'html' => $this->get_feed_html(),
			]
		);
	}

	/**
	 * Get tutorials feed HTML (cached 2h; failed fetches are not cached).
	 *
	 * @return string
	 */
	private function get_feed_html(): string {
		$cached = get_transient( self::TRANSIENT_KEY );
		if ( false !== $cached && is_string( $cached ) ) {
			return $cached;
		}

		$content = $this->fetch_feed_html();
		if ( empty( $content ) ) {
			return is_string( $content ) ? $content : '';
		}

		set_transient( self::TRANSIENT_KEY, $content, 2 * HOUR_IN_SECONDS );

		return $content;
	}

	/**
	 * Fetch and render feed HTML from wpadvancedads.com.
	 *
	 * @return bool|string HTML content.
	 */
	private function fetch_feed_html() {
		$adsense_obj = \Advanced_Ads_AdSense_Report_Data::get_data_from_options( 'domain' );
		$adsense_num = $adsense_obj->get_sums()['28days'] ?? 0;
		$currency    = $adsense_obj->get_currency() ?? '';

		$feed_id          = '1';
		$valid_currencies = [ 'EUR', 'USD', 'GBP', 'CHF' ];

		if ( $adsense_num > 1000 && in_array( $currency, $valid_currencies, true ) ) {
			$feed_id = '8361';
		} elseif ( $adsense_num > 100 && in_array( $currency, $valid_currencies, true ) ) {
			$feed_id = '8364';
		}

		// Every site requests all three categories and picks one here, so the request does not reveal the AdSense earnings.
		$feeds   = [];
		$request = [
			'timeout'    => 10,
			'user-agent' => 'AdvancedAds/' . ADVADS_VERSION,
		];

		foreach ( [ '1', '8364', '8361' ] as $category ) {
			$response = wp_remote_get(
				sprintf( 'https://wpadvancedads.com/wp-json/wp/v2/posts?categories=%s&per_page=3', $category ),
				$request
			);

			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				return false;
			}

			$feeds[ $category ] = json_decode( wp_remote_retrieve_body( $response ), true );
		}

		$rss_posts = $feeds[ $feed_id ];

		ob_start();
		include ADVADS_ABSPATH . 'views/admin/widgets/rss-posts.php';
		$content = ob_get_clean();

		return $content;
	}
}
