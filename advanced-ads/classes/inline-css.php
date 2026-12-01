<?php // phpcs:ignore WordPress.Files.FileName

use AdvancedAds\Abstracts\Ad;

defined( 'ABSPATH' ) || exit;

/**
 * Handles Advanced Ads Inline CSS settings.
 */
class Advanced_Ads_Inline_Css {
	/**
	 *  Holds the state if inline css should be output or not.
	 *
	 * @var bool
	 */
	protected $add_inline_css;

	/**
	 * Initialize the module.
	 */
	public function __construct() {

		/**
		 * Filters the state if inline css should be output or not.
		 * Ajax CB container could have added inline css already.
		 *
		 * Set to false if an addon output inline css before the main plugin.
		 *
		 * @param bool $add_inline_css Contains the state.
		 */
		$this->add_inline_css = apply_filters( 'advanced-ads-output-inline-css', true );
		if ( ! $this->add_inline_css ) {
			return;
		}

		// Add inline css to the tcf container.
		$this->check_tcf_option();
	}

	/**
	 * Adds inline css.
	 *
	 * @param array<string, mixed> $wrapper       Add wrapper array.
	 * @param string               $css           Custom inline css.
	 * @param bool|null            $global_output Whether this ad is using cache-busting.
	 *
	 * @return array<string, mixed>
	 */
	public function add_css( $wrapper, $css, $global_output ) {
		$this->add_inline_css = $this->add_inline_css && false !== $global_output;
		if ( ! $this->add_inline_css ) {
			return $wrapper;
		}

		$styles               = $this->get_styles_by_string( $css );
		$wrapper['style']     = empty( $wrapper['style'] ) ? $styles : array_merge( $wrapper['style'], $styles );
		$this->add_inline_css = false;

		return $wrapper;
	}

	/**
	 * Extend TCF output with a container containing inline css.
	 *
	 * @param string $output The output string.
	 * @param Ad     $ad     Ad instance.
	 *
	 * @return string
	 */
	public function add_tcf_container( $output, Ad $ad ) {
		// Placement Inline CSS is passed via ad_args (same source as add_css / add_wrapper).
		$inline_css = $ad->get_prop( 'ad_args.inline-css' );
		if ( empty( $inline_css ) ) {
			$inline_css = $ad->get_prop( 'inline-css' );
		}

		if (
			! $ad->get_prop( 'ad_args.global_output' )
			|| empty( $inline_css )
			|| strpos( $output, '<div class="tcf-container"' ) === 0
		) {
			return $output;
		}

		$styles = $this->get_styles_by_string( (string) $inline_css );
		$attrs  = Advanced_Ads_Utils::build_html_attributes( [ 'style' => $styles ] );

		return sprintf(
			'<div class="tcf-container"%1$s>%2$s</div>',
			$attrs,
			$output
		);
	}

	/**
	 * Reformat css styles string to array.
	 *
	 * @param string $string CSS-Style.
	 *
	 * @return array<string, string>
	 */
	private function get_styles_by_string( string $string ): array { // phpcs:ignore
		$chunks = array_chunk( preg_split( '/[:;]/', $string ), 2 );
		array_walk_recursive(
			$chunks,
			function ( &$value ) {
				$value = trim( $value );
			}
		);

		$keys   = array_filter( array_column( $chunks, 0 ) );
		$values = array_filter( array_column( $chunks, 1 ) );

		$length = min( count( $keys ), count( $values ) );

		return array_combine( array_slice( $keys, 0, $length ), array_slice( $values, 0, $length ) );
	}

	/**
	 * If TCF is active, i.e. there is a TCF container, add the options to this container.
	 *
	 * @return void
	 */
	private function check_tcf_option(): void {
		if ( wp_advads_is_module_active( 'privacy' ) && 'iab_tcf_20' === wp_advads_get_setting( 'consent-method' ) ) {
			add_filter( 'advanced-ads-ad-output', [ $this, 'add_tcf_container' ], 20, 2 );
		}
	}
}
