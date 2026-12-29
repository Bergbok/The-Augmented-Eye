FROM php:8.4-apache

ENV DB_NAME=the_augmented_eye \
    DB_USER=augmented_eye \
    DB_PASS=augmented_eye \
    FTP_USER=augmented_eye \
    FTP_PASS=augmented_eye

# the database and FTP server only listen on 127.0.0.1, so the credentials
# above never leave the container

RUN apt-get update \
    && apt-get install -y --no-install-recommends mariadb-server vsftpd libssl-dev \
    && docker-php-ext-install pdo_mysql ftp \
    && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/augmented-eye.ini
COPY docker/apache.conf /etc/apache2/conf-available/augmented-eye.conf
COPY docker/mariadb.cnf /etc/mysql/mariadb.conf.d/99-augmented-eye.cnf
COPY docker/vsftpd.conf /etc/vsftpd.conf
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/entrypoint

RUN a2enmod rewrite setenvif && a2enconf augmented-eye

COPY src/ /var/www/html/

# seed the FTP server with the staff's profile pictures
RUN useradd --create-home --home-dir /srv/ftp-data --shell /bin/sh "$FTP_USER" \
    && echo "$FTP_USER:$FTP_PASS" | chpasswd \
    && mkdir /srv/ftp-data/Profile-Pictures /srv/ftp-data/Galleries \
    && cp images/pfp-placeholder.png /srv/ftp-data/Profile-Pictures/ \
    && cp images/staff/kimberly.webp /srv/ftp-data/Profile-Pictures/1.webp \
    && cp images/staff/donovan.webp /srv/ftp-data/Profile-Pictures/3.webp \
    && chown -R "$FTP_USER:$FTP_USER" /srv/ftp-data

# seed the database at build time so the container starts quickly
COPY database/ /tmp/database/
RUN mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld \
    && { mariadbd --user=mysql & } \
    && timeout 60 sh -c 'until mariadb-admin ping --silent; do sleep 0.5; done' \
    && cat /tmp/database/*.sql | mariadb --default-character-set=utf8mb4 \
    && mariadb -e "CREATE USER '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASS'; GRANT SELECT, INSERT, UPDATE, DELETE ON $DB_NAME.* TO '$DB_USER'@'127.0.0.1';" \
    && mariadb-admin shutdown \
    && wait \
    && rm -rf /tmp/database

EXPOSE 80
STOPSIGNAL SIGTERM
CMD ["entrypoint"]
