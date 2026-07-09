FROM php:8.2-cli
COPY . /app/
WORKDIR /app
EXPOSE 80
CMD php -S 0.0.0.0:${PORT:-80} -t /app
