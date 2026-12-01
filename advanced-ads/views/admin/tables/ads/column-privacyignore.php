<?php
/**
 * Render 'debug' column.
 *
 * @package AdvancedAds
 *
 * @var bool $privacyignore Debug mode checked or not.
 */

defined( 'ABSPATH' ) || exit;

echo $privacyignore ? esc_html__( 'Enabled', 'advanced-ads' ) : '&mdash;';
