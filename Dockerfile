FROM php:8.2-fpm-alpine

RUN apk add --no-cache nginx gettext \
    && mkdir -p /run/nginx /etc/nginx/http.d

WORKDIR /var/www/html

COPY . /var/www/html

RUN cp /var/www/html/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh \
    && sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh \
    && mkdir -p /var/www/html/database /var/www/html/uploads/tickets \
    && chown -R www-data:www-data /var/www/html/database /var/www/html/uploads

EXPOSE 10000

CMD ["/usr/local/bin/docker-entrypoint.sh"]
