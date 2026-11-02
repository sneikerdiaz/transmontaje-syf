# --- Etapa 1: Compilar Assets (Tailwind / Vite) ---
FROM node:24-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM php:8.4.27-fpm-alpine

# Instalar Nginx, Supervisor y extensiones de PHP necesarias
RUN apk add --no-cache nginx supervisor bash \
    && docker-php-ext-install pdo pdo_mysql bcmath

# Configurar directorios
WORKDIR /var/www/html

# Copiar el código del proyecto
COPY --chown=www-data:www-data . .

# Copiar los assets ya compilados desde la etapa anterior
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build

# Instalar dependencias de Composer (Optimizado para producción)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Permisos correctos para Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Copiar archivos de configuración de Nginx y Supervisor
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-custom.ini

EXPOSE 80

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]