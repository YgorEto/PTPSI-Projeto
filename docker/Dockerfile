FROM php:8.3-apache
RUN docker-php-ext-install mysqli

# erros só nos registos e não no ecrã (no PC o docker-compose volta a mostrá-los)
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# o código da app vai dentro da imagem (no PC a pasta docs/E4 é ligada por cima)
COPY docs/E4/ /var/www/html/

# o Railway diz a porta na variável PORT; no PC fica a 80
CMD sed -i "s/^Listen .*/Listen ${PORT:-80}/" /etc/apache2/ports.conf \
 && sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf \
 && apache2-foreground
