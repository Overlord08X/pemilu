#!/bin/sh
set -e

MAIL_DOMAIN="${MAIL_DOMAIN:-pemilu.tech}"
MAIL_HOSTNAME="${MAIL_HOSTNAME:-mail.${MAIL_DOMAIN}}"
DKIM_SELECTOR="${DKIM_SELECTOR:-default}"

mkdir -p /etc/opendkim/keys /run/opendkim /var/spool/postfix

if [ ! -f "/etc/opendkim/keys/${DKIM_SELECTOR}.private" ]; then
    opendkim-genkey -b 2048 -d "${MAIL_DOMAIN}" -s "${DKIM_SELECTOR}" -D /etc/opendkim/keys
    echo "Generated DKIM key at /etc/opendkim/keys/${DKIM_SELECTOR}.txt:"
    cat "/etc/opendkim/keys/${DKIM_SELECTOR}.txt"
fi

chown -R opendkim:opendkim /etc/opendkim/keys /run/opendkim
chmod 700 /etc/opendkim/keys
chmod 600 "/etc/opendkim/keys/${DKIM_SELECTOR}.private"

cat > /etc/opendkim/TrustedHosts <<'EOF'
127.0.0.1
::1
localhost
10.0.0.0/8
172.16.0.0/12
192.168.0.0/16
EOF
chmod 644 /etc/opendkim/TrustedHosts

cat > /etc/opendkim/opendkim.conf <<EOF
Syslog                  yes
SyslogSuccess           yes
LogWhy                  yes
UMask                   002
UserID                  opendkim:opendkim
Socket                  inet:8891@127.0.0.1
PidFile                 /run/opendkim/opendkim.pid
Domain                  ${MAIL_DOMAIN}
Selector                ${DKIM_SELECTOR}
KeyFile                 /etc/opendkim/keys/${DKIM_SELECTOR}.private
Mode                    s
SubDomains              no
Canonicalization        relaxed/relaxed
SignatureAlgorithm      rsa-sha256
OversignHeaders         From
InternalHosts           /etc/opendkim/TrustedHosts
ExternalIgnoreList      /etc/opendkim/TrustedHosts
EOF

postconf -e "myhostname = ${MAIL_HOSTNAME}"
postconf -e "mydomain = ${MAIL_DOMAIN}"
postconf -e "myorigin = ${MAIL_DOMAIN}"
postconf -e "inet_interfaces = all"
postconf -e "inet_protocols = ipv4"
postconf -e "mydestination = localhost"
postconf -e "mynetworks = 127.0.0.0/8 10.0.0.0/8 172.16.0.0/12 192.168.0.0/16"
postconf -e "smtpd_relay_restrictions = permit_mynetworks, reject_unauth_destination"
postconf -e "smtpd_tls_security_level = none"
postconf -e "smtp_tls_security_level = may"
postconf -e "smtp_tls_protocols = !SSLv2, !SSLv3"
postconf -e "smtp_tls_CAfile = /etc/ssl/certs/ca-certificates.crt"
postconf -e "smtp_tls_loglevel = 1"
postconf -e "smtpd_milters = inet:127.0.0.1:8891"
postconf -e "non_smtpd_milters = inet:127.0.0.1:8891"
postconf -e "milter_default_action = accept"
postconf -e "milter_protocol = 6"
postconf -e "smtp_connect_timeout = 4s"
postconf -e "smtp_helo_timeout = 15s"
postconf -e "smtp_mail_timeout = 15s"
postconf -e "smtp_rcpt_timeout = 15s"
postconf -e "smtp_mx_address_limit = 1"
postconf -e "smtp_mx_session_limit = 1"
postconf -e "smtp_destination_concurrency_limit = 1"
postconf -e "initial_destination_concurrency = 1"
postconf -e "default_destination_concurrency_limit = 1"
postconf -e "smtp_destination_rate_delay = 5s"
postconf -e "smtp_tls_connection_reuse = yes"
postconf -e "smtp_connection_cache_on_demand = yes"
postconf -e "connection_cache_ttl_limit = 60s"
postconf -e "smtp_connection_cache_time_limit = 300s"
postconf -e "smtp_connection_reuse_time_limit = 300s"
postconf -e "smtp_connection_cache_destinations = static:all"
postconf -e "minimal_backoff_time = 180s"
postconf -e "maximal_backoff_time = 300s"
postconf -e "queue_run_delay = 120s"
postconf -e "qmgr_message_active_limit = 2000"
postconf -e "bounce_queue_lifetime = 1h"
postconf -e "notify_classes ="
postconf -M smtp/unix="smtp unix - - n - 1 smtp"
postconf -M tlsproxy/unix="tlsproxy unix - - n - 0 tlsproxy"

SMTP_RELAY_HOST="${SMTP_RELAY_HOST:-}"
SMTP_RELAY_PORT="${SMTP_RELAY_PORT:-587}"
SMTP_RELAY_USERNAME="${SMTP_RELAY_USERNAME:-}"
SMTP_RELAY_PASSWORD="${SMTP_RELAY_PASSWORD:-}"
SMTP_RELAY_FROM="${SMTP_RELAY_FROM:-}"

if [ -n "${SMTP_RELAY_HOST}" ] && [ -n "${SMTP_RELAY_USERNAME}" ] && [ -n "${SMTP_RELAY_PASSWORD}" ]; then
  printf '[%s]:%s %s:%s\n' "${SMTP_RELAY_HOST}" "${SMTP_RELAY_PORT}" "${SMTP_RELAY_USERNAME}" "${SMTP_RELAY_PASSWORD}" > /etc/postfix/sasl_passwd
  chmod 600 /etc/postfix/sasl_passwd
  postmap lmdb:/etc/postfix/sasl_passwd
  chmod 600 /etc/postfix/sasl_passwd.lmdb

  postconf -e "relayhost = [${SMTP_RELAY_HOST}]:${SMTP_RELAY_PORT}"
  postconf -e "smtp_sasl_auth_enable = yes"
  postconf -e "smtp_sasl_password_maps = lmdb:/etc/postfix/sasl_passwd"
  postconf -e "smtp_sasl_security_options = noanonymous"
  postconf -e "smtp_sasl_tls_security_options = noanonymous"
  postconf -e "smtp_tls_security_level = encrypt"
  postconf -e "smtp_destination_rate_delay = 0s"
  postconf -e "smtp_destination_concurrency_limit = 2"
  postconf -e "default_destination_concurrency_limit = 2"
  postconf -e "minimal_backoff_time = 60s"
  postconf -M smtp/unix="smtp unix - - n - 2 smtp"

  if [ -n "${SMTP_RELAY_FROM}" ]; then
    printf 'noreply@%s %s\n' "${MAIL_DOMAIN}" "${SMTP_RELAY_FROM}" > /etc/postfix/generic
    postmap lmdb:/etc/postfix/generic
    printf '/^DKIM-Signature:/ IGNORE\n' > /etc/postfix/smtp_header_checks
    postconf -e "smtp_generic_maps = lmdb:/etc/postfix/generic"
    postconf -e "smtp_header_checks = regexp:/etc/postfix/smtp_header_checks"
  fi
fi

postconf -e "maillog_file = /dev/stdout"

newaliases >/dev/null 2>&1 || true
rm -f /run/opendkim/opendkim.pid /var/spool/postfix/pid/master.pid /var/run/syslogd.pid
# Pastikan log OpenDKIM masuk ke stdout container (docker logs) untuk verifikasi DKIM-Signature.
syslogd -S -O /proc/1/fd/1
opendkim -x /etc/opendkim/opendkim.conf

exec postfix start-fg
