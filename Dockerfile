FROM php:8.3-apache

# Enable Apache modules used by the app.
RUN a2enmod headers rewrite

# Copy project files into the web root.
COPY . /var/www/html/

# PHP settings (uploads and hardening).
RUN { \
      echo "upload_max_filesize=3M"; \
      echo "post_max_size=8M"; \
      echo "display_errors=Off"; \
      echo "log_errors=On"; \
      echo "expose_php=Off"; \
      echo "session.cookie_httponly=1"; \
      echo "session.cookie_samesite=Lax"; \
      echo "session.use_strict_mode=1"; \
    } > /usr/local/etc/php/conf.d/app.ini

# Render passes $PORT at runtime; Apache listens on 80 by default and
# Render maps it, but we expose 80 explicitly for local runs too.
EXPOSE 80
