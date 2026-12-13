FROM php:8.4-fpm-bookworm

# System dependencies and PHP extensions
RUN sed -i \
        -e 's|http://deb.debian.org/debian-security|https://security.debian.org/debian-security|g' \
        -e 's|http://deb.debian.org/debian|https://ftp.debian.org/debian|g' \
        /etc/apt/sources.list.d/debian.sources \
    && apt-get \
        -o Acquire::Retries=5 \
        -o Acquire::https::Timeout=120 \
        update \
    && apt-get \
        -o Acquire::Retries=5 \
        -o Acquire::https::Timeout=120 \
        install -y --no-install-recommends \
        ca-certificates \
        curl \
        git \
        unzip \
        libicu-dev \
        libldap2-dev \
        libonig-dev \
        libsqlite3-dev \
        libzip-dev \
    && docker-php-ext-configure ldap \
        --with-libdir=lib/$(dpkg-architecture --query DEB_HOST_MULTIARCH) \
    && docker-php-ext-install -j2 \
        bcmath \
        intl \
        ldap \
        mbstring \
        pcntl \
        pdo_sqlite \
        zip \
        opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

# Microsoft ODBC driver and SQL Server PHP extensions
RUN curl \
        --fail \
        --show-error \
        --location \
        --retry 5 \
        --connect-timeout 30 \
        --max-time 300 \
        --output /tmp/packages-microsoft-prod.deb \
        https://packages.microsoft.com/config/debian/12/packages-microsoft-prod.deb \
    && dpkg -i /tmp/packages-microsoft-prod.deb \
    && rm /tmp/packages-microsoft-prod.deb \
    && apt-get \
        -o Acquire::Retries=5 \
        -o Acquire::https::Timeout=120 \
        update \
    && ACCEPT_EULA=Y apt-get \
        -o Acquire::Retries=5 \
        -o Acquire::https::Timeout=120 \
        install -y --no-install-recommends \
        msodbcsql18 \
        unixodbc-dev \
    && pecl install sqlsrv-5.13.1 pdo_sqlsrv-5.13.1 \
    && docker-php-ext-enable sqlsrv pdo_sqlsrv \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Trust the development SQL Server certificate
COPY docker/sqlserver/certs/sqlserver.crt \
    /usr/local/share/ca-certificates/purchase-sqlserver.crt

# Trust the verified development AD LDAPS certificate
COPY dc01-ldaps.pem \
    /usr/local/share/ca-certificates/dc01-ldaps.crt

RUN update-ca-certificates

WORKDIR /var/www/html

CMD ["php-fpm"]
