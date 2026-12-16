FROM php:8.2-apache
RUN docker-php-ext-install mysqli \
 && { echo "display_errors=Off"; echo "log_errors=On"; echo "max_execution_time=60"; } > "$PHP_INI_DIR/conf.d/lab.ini"
COPY src/ /var/www/html/
