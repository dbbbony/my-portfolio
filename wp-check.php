<?php
/** Startup self-check run as www-data before Apache starts. */

$_SERVER['HTTP_HOST'] = 'my-portfolio-a7k3.onrender.com';
$_SERVER['SERVER_NAME'] = 'my-portfolio-a7k3.onrender.com';
$_SERVER['HTTPS'] = 'on';
$_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
$_SERVER['REQUEST_URI'] = '/';

require '/var/www/html/wp-load.php';

echo 'CHECK: loaded wp-load; installed=' . ( is_blog_installed() ? 'yes' : 'no' ) . '; home=' . home_url() . '; theme=' . wp_get_theme()->get_stylesheet() . "\n";
