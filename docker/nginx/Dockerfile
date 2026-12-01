# build args

FROM nginx:1.31.9-alpine@sha256:fb4658584bd9a916ffb6f6e365f97c25cfdb2923801f551ea08356e695f14ff7 AS nginx_build

# install pkgs
RUN apk add --update-cache minijinja-cli

# copy config, nginx templated configs & jinja2 templates
COPY nginx.conf /etc/nginx/nginx.conf
COPY templates /etc/nginx/templates
COPY jinja2-templates /etc/nginx/jinja2-templates

# install entrypoint scripts
COPY docker-entrypoint.d/100-install-jinja2-templates.sh /docker-entrypoint.d/
RUN chmod +x /docker-entrypoint.d/*.sh

# install www directory
COPY www /var/www/


HEALTHCHECK --interval=15s --timeout=5s \
  CMD curl -f http://localhost/health || exit 1

# Development image
FROM nginx_build AS nginx_development

ENV DEV_MODE=true
RUN minijinja-cli /etc/nginx/jinja2-templates/server.conf.template.j2 -o /etc/nginx/templates/server.conf.template --env

#
# Production image
#
FROM nginx_build AS production
RUN minijinja-cli /etc/nginx/jinja2-templates/server.conf.template.j2 -o /etc/nginx/templates/server.conf.template --env
