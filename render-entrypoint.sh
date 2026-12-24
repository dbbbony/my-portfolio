#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ ! -e /var/www/html/index.php ]; then
	echo "Copying WordPress core to /var/www/html ..."
	cp -a /usr/src/wordpress/. /var/www/html/
fi

php /usr/local/bin/wp-install.php || true

chown -R www-data:www-data /var/www/html/wp-content

runuser -u www-data -- php /usr/local/bin/wp-check.php 2>&1 || true

exec apache2-foreground
