<?php
/**
 * Daily license sync via Action Scheduler.
 *
 * @package AdvancedAds
 */

namespace AdvancedAds\Crons;

use AdvancedAds\Constants;
use AdvancedAds\Framework\Interfaces\Integration_Interface;
use AdvancedAds\License\License;
use AdvancedAds\License\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Refreshes the stored licenses from the shop once a day, so status and expiry stay current without a manual sync.
 */
class Licenses implements Integration_Interface {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function hooks(): void {
		add_action( Constants::CRON_JOB_LICENSE_VALIDATE, [ $this, 'sync' ] );
		add_action( 'add_option_' . Store::OPTION_NAME, [ self::class, 'schedule_job' ], 10, 0 );
		add_action( 'update_option_' . Store::OPTION_NAME, [ self::class, 'schedule_job' ], 10, 0 );
	}

	/**
	 * Unschedule the daily sync (plugin deactivation).
	 *
	 * @return void
	 */
	public static function unschedule_all(): void {
		if ( ! function_exists( 'as_unschedule_all_actions' ) ) {
			return;
		}

		as_unschedule_all_actions( Constants::CRON_JOB_LICENSE_VALIDATE, [], Constants::CRON_GROUP_ADVANCED_ADS );
	}

	/**
	 * Schedule the daily sync once licenses are stored; runs whenever the stored list is written.
	 *
	 * @return void
	 */
	public static function schedule_job(): void {
		if ( ! function_exists( 'as_has_scheduled_action' ) ) {
			return;
		}

		if ( [] === License::get_instance()->get_licenses() ) {
			self::unschedule_all();
			return;
		}

		if ( as_has_scheduled_action( Constants::CRON_JOB_LICENSE_VALIDATE, [], Constants::CRON_GROUP_ADVANCED_ADS ) ) {
			return;
		}

		as_schedule_recurring_action(
			time() + DAY_IN_SECONDS,
			DAY_IN_SECONDS,
			Constants::CRON_JOB_LICENSE_VALIDATE,
			[],
			Constants::CRON_GROUP_ADVANCED_ADS,
			true
		);
	}

	/**
	 * Cron callback: refresh the stored licenses, or stop once none are left (e.g. after a disconnect).
	 *
	 * A failed sync writes nothing, so the next run simply tries again.
	 *
	 * @return void
	 */
	public function sync(): void {
		if ( [] === License::get_instance()->get_licenses() ) {
			self::unschedule_all();
			return;
		}

		License::get_instance()->sync();
	}
}
