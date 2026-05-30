FROM php:8.2-apache
COPY src/form.php /var/www/html/
COPY src/confirm.php /var/www/html/
COPY src/style.css /var/www/html/
