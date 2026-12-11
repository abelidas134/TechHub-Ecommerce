
#!/bin/sh
set -eu

PORT="${PORT:-10000}"

# Locate the Render-mounted TiDB CA certificate.
CA_SOURCE="${TIDB_CA_FILE:-/etc/secrets/isrgrootx1.pem}"
CA_DEST="/tmp/isrgrootx1.pem"

if [ ! -f "$CA_SOURCE" ]; then
    echo "ERROR: TiDB CA certificate not found at $CA_SOURCE" >&2
    ls -la /etc/secrets/ >&2 || true
    exit 1
fi

# Copy the certificate to a location readable by Apache/PHP.
cp "$CA_SOURCE" "$CA_DEST"
chmod 644 "$CA_DEST"

# Make PHP use the copied certificate.
export TIDB_CA_FILE="$CA_DEST"

sed -i "s/__PORT__/${PORT}/g" \
    /etc/apache2/ports.conf \
    /etc/apache2/sites-available/000-default.conf

exec "$@"
