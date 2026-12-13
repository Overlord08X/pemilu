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

cat > /etc/opendkim/opendkim.conf <<EOF
Syslog                  yes
LogWhy                  yes
UMask                   002
UserID                  opendkim:opendkim
Socket                  inet:8891@127.0.0.1
PidFile                 /run/opendkim/opendkim.pid
Domain                  ${MAIL_DOMAIN}
Selector                ${DKIM_SELECTOR}
KeyFile                 /etc/opendkim/keys/${DKIM_SELECTOR}.private
Mode                    s
Canonicalization        relaxed/simple
SignatureAlgorithm      rsa-sha256
OversignHeaders         From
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
postconf -e "smtp_destination_concurrency_limit = 2"
postconf -e "smtp_destination_rate_delay = 1s"
postconf -e "maillog_file = /dev/stdout"

newaliases >/dev/null 2>&1 || true
rm -f /run/opendkim/opendkim.pid /var/spool/postfix/pid/master.pid
opendkim -x /etc/opendkim/opendkim.conf

exec postfix start-fg
