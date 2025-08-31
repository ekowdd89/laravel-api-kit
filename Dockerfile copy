# ===================================
# BASE IMAGE
# ===================================
FROM php:8.2-fpm AS base

ARG NODE_VERSION=20
ARG POSTGRES_VERSION=15
ARG WWWGROUP=1000

WORKDIR /var/www/html

ENV DEBIAN_FRONTEND=noninteractive TZ=UTC

# Dependensi umum
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libicu-dev \
    libpq-dev \
    unzip \
    git \
    curl \
    supervisor \
    && docker-php-ext-install intl zip \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install pdo pdo_pgsql pgsql
RUN apt-get update && apt-get install -y gosu
RUN which supervisord
# ===================================
# NODE BUILD
# ===================================
FROM base AS node-build
ARG NODE_VERSION=20

RUN apt-get update && apt-get install -y --no-install-recommends gnupg ca-certificates \
    && mkdir -p /etc/apt/keyrings \
    && curl -fsSL https://deb.nodesource.com/gpgkey/nodesource-repo.gpg.key \
    | gpg --dearmor -o /etc/apt/keyrings/nodesource.gpg \
    && echo "deb [signed-by=/etc/apt/keyrings/nodesource.gpg] https://deb.nodesource.com/node_${NODE_VERSION}.x nodistro main" \
    > /etc/apt/sources.list.d/nodesource.list \
    && apt-get update && apt-get install -y --no-install-recommends nodejs \
    && npm install -g npm pnpm yarn \
    && curl -fsSL https://bun.sh/install | bash - \
    && ln -s /root/.bun/bin/bun /usr/bin/bun \
    && rm -rf /var/lib/apt/lists/*


# ===================================
# DEVELOPMENT IMAGE
# ===================================
FROM base AS dev
ARG POSTGRES_VERSION=15
ARG WWWGROUP=1000

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# DB Clients + Xdebug/PCOV
RUN apt-get update && apt-get install -y --no-install-recommends \
    curl gnupg lsb-release supervisor \
    && mkdir -p /etc/apt/keyrings \
    && curl -fsSL https://www.postgresql.org/media/keys/ACCC4CF8.asc | gpg --dearmor -o /etc/apt/keyrings/pgdg.gpg \
    && echo "deb [signed-by=/etc/apt/keyrings/pgdg.gpg] http://apt.postgresql.org/pub/repos/apt $(lsb_release -cs)-pgdg main" \
    > /etc/apt/sources.list.d/pgdg.list \
    && apt-get update && apt-get install -y --no-install-recommends postgresql-client-${POSTGRES_VERSION} \
    && pecl install xdebug pcov \
    && docker-php-ext-enable xdebug pcov \
    && rm -rf /var/lib/apt/lists/*

# Node tools masuk dev
COPY --from=node-build /usr/bin/node /usr/bin/
COPY --from=node-build /usr/bin/npm /usr/bin/
COPY --from=node-build /usr/bin/pnpm /usr/bin/
COPY --from=node-build /usr/bin/yarn /usr/bin/
COPY --from=node-build /usr/bin/bun /usr/bin/

# User non-root
RUN groupadd --force -g $WWWGROUP app \
    && useradd -ms /bin/bash --no-user-group -g $WWWGROUP -u 1337 app

COPY docker/start-container /usr/local/bin/start-container
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-app.ini
RUN chmod +x /usr/local/bin/start-container

EXPOSE 8000
ENTRYPOINT ["start-container"]


# ===================================
# PRODUCTION IMAGE
# ===================================
FROM base AS prod
ARG POSTGRES_VERSION=15
ARG WWWGROUP=1000

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Minimal DB clients
RUN apt-get update && apt-get install -y --no-install-recommends \
    curl gnupg lsb-release \
    && mkdir -p /etc/apt/keyrings \
    && curl -fsSL https://www.postgresql.org/media/keys/ACCC4CF8.asc | gpg --dearmor -o /etc/apt/keyrings/pgdg.gpg \
    && echo "deb [signed-by=/etc/apt/keyrings/pgdg.gpg] http://apt.postgresql.org/pub/repos/apt $(lsb_release -cs)-pgdg main" \
    > /etc/apt/sources.list.d/pgdg.list \
    && apt-get update && apt-get install -y --no-install-recommends postgresql-client-${POSTGRES_VERSION} \
    && rm -rf /var/lib/apt/lists/*

# Copy Node (opsional)
COPY --from=node-build /usr/bin/node /usr/bin/
COPY --from=node-build /usr/bin/npm /usr/bin/
COPY --from=node-build /usr/bin/pnpm /usr/bin/
COPY --from=node-build /usr/bin/yarn /usr/bin/
COPY --from=node-build /usr/bin/bun /usr/bin/

# User non-root
RUN groupadd --force -g $WWWGROUP app \
    && useradd -ms /bin/bash --no-user-group -g $WWWGROUP -u 1337 app

COPY docker/start-container /usr/local/bin/start-container
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-app.ini
RUN chmod +x /usr/local/bin/start-container

EXPOSE 8000
ENTRYPOINT ["start-container"]
