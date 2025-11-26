FROM php:zts-alpine

WORKDIR /var/www/html
    
RUN apk update &&\
    apk add --no-cache \
        $PHPIZE_DEPS \
        git \
        make \
        libffi-dev;
    
RUN docker-php-ext-install ffi sockets
RUN pecl install parallel

CMD ["php", "main.php"]