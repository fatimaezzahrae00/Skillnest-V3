# FROM php:8.3-apache
FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql