FROM php:8.2-cli
WORKDIR /var/www
COPY . .
EXPOSE 8080 8081
CMD ["php", "Server.php"]