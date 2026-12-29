#!/bin/bash
# starts MariaDB, the FTP server and Apache, and exits if any of them does
set -eu

trap 'kill $(jobs -p) 2>/dev/null; wait; exit 0' TERM INT

mkdir -p /run/mysqld /var/run/vsftpd/empty
chown mysql:mysql /run/mysqld

mariadbd --user=mysql &

# Apache starts last, so an open port 80 means the whole site is ready
for _ in $(seq 150); do
    mariadb-admin ping --silent >/dev/null 2>&1 && break
    sleep 0.2
done

vsftpd /etc/vsftpd.conf &
apache2-foreground &

wait -n
echo 'A service exited, stopping the container.' >&2
exit 1
