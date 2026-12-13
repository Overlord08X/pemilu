FROM alpine:3.20

RUN apk add --no-cache postfix opendkim opendkim-utils openssl ca-certificates tzdata

COPY entrypoint.sh /usr/local/bin/mail-entrypoint
RUN chmod +x /usr/local/bin/mail-entrypoint

EXPOSE 25

ENTRYPOINT ["/usr/local/bin/mail-entrypoint"]
