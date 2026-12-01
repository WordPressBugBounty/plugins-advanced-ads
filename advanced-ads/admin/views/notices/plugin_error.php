<?php defined( 'ABSPATH' ) || exit; ?>
<div class="notice notice-error advads-notice advads-admin-notice is-dismissible inline" data-notice="<?php echo esc_attr( $_notice ); ?>"><p><?php echo wp_kses_post( $text ); ?></p></div>
