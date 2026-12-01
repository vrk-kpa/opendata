FROM postgres:19@sha256:4ea94de574c17f0372722806c949757050fbb1cd7648410fe45d6bba275cc00e

# allow all connections
RUN echo "host all  all    0.0.0.0/0  md5" >> /var/lib/postgresql/pg_hba.conf

# include setup scripts
COPY ./docker-entrypoint-initdb.d /docker-entrypoint-initdb.d
