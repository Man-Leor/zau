FROM php:8.2-cli
COPY . /app/
WORKDIR /app
RUN chmod +x /app/entrypoint.sh
EXPOSE 80
CMD ["/app/entrypoint.sh"]
