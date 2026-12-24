<?php
/** CLI auto-installer run at container boot (before Apache starts). */

$_SERVER['HTTP_HOST'] = 'my-portfolio-a7k3.onrender.com';
$_SERVER['SERVER_NAME'] = 'my-portfolio-a7k3.onrender.com';
$_SERVER['HTTPS'] = 'on';
$_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
$_SERVER['REQUEST_URI'] = '/';

define( 'WP_INSTALLING', true );

require_once '/var/www/html/wp-load.php';

if ( ! is_blog_installed() ) {
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	wp_install( 'Debashish Debnath', 'admin', 'admin@example.com', true, '', 'Portfolio-Admin-2026!' );
	echo "WordPress installed.\n";
} else {
	echo "WordPress already installed.\n";
}
