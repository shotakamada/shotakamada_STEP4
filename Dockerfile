FROM php:8.4.19-apache

#http://localhost:8080/
COPY src/ /var/www/html/

#http://localhost:8080/from.php
COPY src/from.php /var/www/html/