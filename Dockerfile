FROM php:8.3-apache

RUN apt-get update \
	&& docker-php-ext-install pdo_mysql mysqli \
	&& rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html
