
FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mysqli pdo_mysql mbstring \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

ENV PORT=10000

COPY docker/apache-ports.conf /etc/apache2/ports.conf
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000

CMD ["sh", "-c", "if [ -f /etc/secrets/isrgrootx1.pem ]; then cp /etc/secrets/isrgrootx1.pem /tmp/isrgrootx1.pem && chmod 644 /tmp/isrgrootx1.pem; else echo 'ERROR: TiDB CA certificate missing'; exit 1; fi; sed -i \"s/__PORT__/${PORT:-10000}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
