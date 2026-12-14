FROM php:8.3-apache

# Enable rewrite + headers.
RUN a2enmod headers rewrite

# Allow .htaccess to drive routing (AllowOverride All on /var/www/html).
RUN sed -ri 's!<Directory /var/www/>\s*\n\s*Options Indexes FollowSymLinks\s*\n\s*AllowOverride None!<Directory /var/www/>\n        Options Indexes FollowSymLinks\n        AllowOverride All!g' /etc/apache2/apache2.conf \
    || true

# Apply via a conf.d snippet too, so it works even if sed above missed the file layout.
RUN printf '<Directory /var/www/html/>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/allow-htaccess.conf \
    && a2enconf allow-htaccess

# Copy project files into the web root.
COPY . /var/www/html/

# PHP runtime settings (uploads and hardening).
RUN { \
      echo "upload_max_filesize=3M"; \
      echo "post_max_size=4M"; \
      echo "display_errors=Off"; \
      echo "log_errors=On"; \
      echo "expose_php=Off"; \
    } > /usr/local/etc/php/conf.d/app.ini

EXPOSE 80
