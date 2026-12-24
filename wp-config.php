<?php
/**
 * WordPress configuration for the Portfolio container.
 */

if ( ! empty( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) {
	$pd_proto = explode( ',', $_SERVER['HTTP_X_FORWARDED_PROTO'] )[0];
	if ( 'https' === trim( $pd_proto ) ) {
		$_SERVER['HTTPS'] = 'on';
	}
}

define( 'DB_NAME', getenv( 'WORDPRESS_DB_NAME' ) ?: 'wordpress' );
define( 'DB_USER', getenv( 'WORDPRESS_DB_USER' ) ?: 'wordpress' );
define( 'DB_PASSWORD', getenv( 'WORDPRESS_DB_PASSWORD' ) ?: 'wp_portfolio_pass_2026' );
define( 'DB_HOST', getenv( 'WORDPRESS_DB_HOST' ) ?: 'db:3306' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'pd-9f3a1c7e2b6d4a8f0c5e1d7b3a9f2c6e8d4b0a1f5c7e3d9b2a6f8c4e0d1b7a3f' );
define( 'SECURE_AUTH_KEY',  'pd-2c6e8d4b0a1f5c7e3d9b2a6f8c4e0d1b7a3f9f3a1c7e2b6d4a8f0c5e1d7b3a9f' );
define( 'LOGGED_IN_KEY',    'pd-5c7e3d9b2a6f8c4e0d1b7a3f9f3a1c7e2b6d4a8f0c5e1d7b3a9f2c6e8d4b0a1f' );
define( 'NONCE_KEY',        'pd-0d1b7a3f9f3a1c7e2b6d4a8f0c5e1d7b3a9f2c6e8d4b0a1f5c7e3d9b2a6f8c4e' );
define( 'AUTH_SALT',        'pd-7b3a9f2c6e8d4b0a1f5c7e3d9b2a6f8c4e0d1b7a3f9f3a1c7e2b6d4a8f0c5e1d' );
define( 'SECURE_AUTH_SALT', 'pd-1c7e2b6d4a8f0c5e1d7b3a9f2c6e8d4b0a1f5c7e3d9b2a6f8c4e0d1b7a3f9f3a' );
define( 'LOGGED_IN_SALT',   'pd-4a8f0c5e1d7b3a9f2c6e8d4b0a1f5c7e3d9b2a6f8c4e0d1b7a3f9f3a1c7e2b6d' );
define( 'NONCE_SALT',       'pd-8d4b0a1f5c7e3d9b2a6f8c4e0d1b7a3f9f3a1c7e2b6d4a8f0c5e1d7b3a9f2c6e' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_DISPLAY', true );
@ini_set( 'display_errors', 1 );
define( 'DISALLOW_FILE_EDIT', true );
define( 'AUTOMATIC_UPDATER_DISABLED', false );

define( 'WP_HOME', ( ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https://' : 'http://' ) . ( $_SERVER['HTTP_HOST'] ?? 'localhost' ) );
define( 'WP_SITEURL', WP_HOME );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
