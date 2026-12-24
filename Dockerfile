FROM wordpress:php8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends unzip curl \
    && rm -rf /var/lib/apt/lists/* \
    && curl -fsSL https://downloads.wordpress.org/plugin/sqlite-database-integration.latest-stable.zip -o /tmp/sqlite.zip \
    && unzip -q /tmp/sqlite.zip -d /usr/src/wordpress/wp-content/plugins/ \
    && cp /usr/src/wordpress/wp-content/plugins/sqlite-database-integration/db.copy /usr/src/wordpress/wp-content/db.php \
    && rm /tmp/sqlite.zip \
    && curl -fsSL https://downloads.wordpress.org/theme/devflow-portfolio.latest-stable.zip -o /tmp/devflow.zip \
    && unzip -q /tmp/devflow.zip -d /usr/src/wordpress/wp-content/themes/ \
    && rm /tmp/devflow.zip

COPY wp-config.php /usr/src/wordpress/wp-config.php
COPY .htaccess /usr/src/wordpress/.htaccess
COPY apache/portfolio.conf /etc/apache2/conf-enabled/portfolio.conf
COPY wp-content/themes/portfolio-dark /usr/src/wordpress/wp-content/themes/portfolio-dark
COPY wp-content/mu-plugins /usr/src/wordpress/wp-content/mu-plugins
COPY devflow-overrides/patterns/ /usr/src/wordpress/wp-content/themes/devflow-portfolio/patterns/
COPY devflow-overrides/assets/debashish.png /usr/src/wordpress/wp-content/themes/devflow-portfolio/assets/images/debashish.png
COPY render-entrypoint.sh /usr/local/bin/render-entrypoint.sh
COPY wp-install.php /usr/local/bin/wp-install.php

RUN sed -i 's/\r$//' /usr/local/bin/render-entrypoint.sh \
    && chmod +x /usr/local/bin/render-entrypoint.sh \
    && mkdir -p /usr/src/wordpress/wp-content/uploads /usr/src/wordpress/wp-content/database \
    && chown -R www-data:www-data /usr/src/wordpress/wp-content

EXPOSE 80
CMD ["/usr/local/bin/render-entrypoint.sh"]
