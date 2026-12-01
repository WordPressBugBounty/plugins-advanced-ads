<?php
/**
 * The class is responsible to detect ads.txt.
 *
 * @package AdvancedAds
 * @author  Advanced Ads <info@wpadvancedads.com>
 * @since   1.48.0
 */

namespace AdvancedAds\Modules\OneClick\AdsTxt;

use AdvancedAds\Framework\Interfaces\Integration_Interface;
use AdvancedAds\Utilities\Conditional;
use AdvancedAds\Utilities\WordPress;

defined( 'ABSPATH' ) || exit;

/**
 * Detector.
 */
class Detector implements Integration_Interface {

	/**
	 * Hook into WordPress
	 *
	 * @return void
	 */
	public function hooks(): void {
		add_action( 'current_screen', [ $this, 'conditional_loading' ] );
	}

	/**
	 * Detect ads.txt physical file
	 *
	 * @return void
	 */
	public function conditional_loading(): void {
		if ( ! Conditional::is_screen_advanced_ads() ) {
			return;
		}
		if ( $this->detect_files() ) {
			add_action( 'all_admin_notices', [ $this, 'show_notice' ] );
		}
	}

	/**
	 * Detect file exists
	 *
	 * @param string $file file name.
	 *
	 * @return bool
	 */
	public function detect_files( $file = 'ads.txt' ): bool {
		$wp_filesystem = $this->get_filesystem();
		if ( null === $wp_filesystem ) {
			return false;
		}

		return $wp_filesystem->exists( $this->site_root() . $file );
	}

	/**
	 * Whether a backed-up ads.txt exists.
	 *
	 * @return bool
	 */
	public function has_backup(): bool {
		return '' !== $this->existing_backup();
	}

	/**
	 * Backup file
	 *
	 * @return bool
	 */
	public function backup_file(): bool {
		$destination = $this->backup_path();

		if ( ! wp_mkdir_p( dirname( $destination ) ) ) {
			return false;
		}

		return $this->move_file( $this->site_root() . 'ads.txt', $destination );
	}

	/**
	 * Revert file
	 *
	 * @return bool
	 */
	public function revert_file(): bool {
		$source = $this->existing_backup();

		return '' !== $source && $this->move_file( $source, $this->site_root() . 'ads.txt' );
	}

	/**
	 * Document root for ads.txt (home URL root), not WordPress ABSPATH — subdirectory installs differ.
	 *
	 * @return string Trailing-slashed absolute path.
	 */
	private function site_root(): string {
		if ( ! function_exists( 'get_home_path' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$home = get_home_path();
		$root = ( is_string( $home ) && '' !== $home ) ? $home : ABSPATH;

		return trailingslashit( $root );
	}

	/**
	 * Backup location: a plugin folder under uploads, not the site root.
	 *
	 * @return string
	 */
	private function backup_path(): string {
		return trailingslashit( wp_upload_dir()['basedir'] ) . 'advanced-ads/ads.txt.bak';
	}

	/**
	 * Path of the backup to restore, or '' if there is none — also finds a backup older versions left in the site root.
	 *
	 * @return string
	 */
	private function existing_backup(): string {
		$wp_filesystem = $this->get_filesystem();
		if ( null === $wp_filesystem ) {
			return '';
		}

		foreach ( [ $this->backup_path(), $this->site_root() . 'ads.txt.bak', ABSPATH . 'ads.txt.bak' ] as $path ) {
			if ( $wp_filesystem->exists( $path ) ) {
				return $path;
			}
		}

		return '';
	}

	/**
	 * Show notice that physical file exists
	 *
	 * @return void
	 */
	public function show_notice(): void {
		?>
		<div class="notice notice-error flex items-center p-4">
			<div>
				<strong><?php esc_html_e( 'File alert!', 'advanced-ads' ); ?></strong> <?php esc_html_e( 'Physical ads.txt found. In order to use PubGuru service you need to delete it or back it up.', 'advanced-ads' ); ?>
			</div>

			<button class="!ml-auto button button-primary js-btn-backup-adstxt" data-text="<?php esc_attr_e( 'Backup the File', 'advanced-ads' ); ?>" data-loading="<?php esc_attr_e( 'Backing Up', 'advanced-ads' ); ?>" data-done="<?php esc_attr_e( 'Backed Up', 'advanced-ads' ); ?>" data-security="<?php echo esc_attr( wp_create_nonce( 'pubguru_oneclick_security' ) ); ?>">
				<?php esc_html_e( 'Backup the File', 'advanced-ads' ); ?>
			</button>
		</div>
		<?php
	}

	/**
	 * Instantiates the WordPress filesystem for use
	 *
	 * @deprecated 1.12.0 Use WordPress::get_filesystem() instead.
	 * @return \WP_Filesystem_Base|null
	 */
	private function get_filesystem() {
		return WordPress::get_filesystem();
	}

	/**
	 * Handle file operations (backup or revert)
	 *
	 * @param string $source      Source file path.
	 * @param string $destination Destination file path.
	 *
	 * @return bool
	 */
	private function move_file( string $source, string $destination ): bool {
		$wp_filesystem = $this->get_filesystem();

		if ( null === $wp_filesystem || ! $wp_filesystem->is_writable( $source ) ) {
			return false;
		}

		return $wp_filesystem->move( $source, $destination );
	}
}
