# build args

FROM nginx:1.31.10-alpine@sha256:7fc0fb4af7bf006aeb31aea88069976060f8f0a0a86b667126742cc17f4e31ae AS nginx_build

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
