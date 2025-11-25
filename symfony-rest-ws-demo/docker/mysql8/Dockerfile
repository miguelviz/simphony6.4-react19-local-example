FROM mysql:8.4

ARG TZ=UTC
ENV TZ=${TZ}

COPY my.cnf /etc/mysql8/conf.d/my.cnf

COPY initdb/ /docker-entrypoint-initdb.d/
