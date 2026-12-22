#!/usr/bin/env bash
#
# Install WordPress and its PHPUnit test suite, and create the test database.

set -euo pipefail

if [ $# -lt 3 ]; then
	echo "usage: $0 <db-name> <db-user> <db-pass> [db-host] [wp-version]"
	exit 1
fi

DB_NAME=$1
DB_USER=$2
DB_PASS=$3
DB_HOST=${4-localhost}
WP_VERSION=${5-latest}

WP_TESTS_DIR=${WP_TESTS_DIR-/tmp/wordpress-tests-lib}
WP_CORE_DIR=${WP_CORE_DIR-/tmp/wordpress}

WORK_DIR=$(mktemp -d)
trap 'rm -rf "$WORK_DIR"' EXIT

if [ "$WP_VERSION" == 'latest' ]; then
	WP_VERSION=$(curl -fsSL https://api.wordpress.org/core/version-check/1.7/ | grep -o '"version":"[^"]*"' | head -n 1 | cut -d '"' -f 4)
fi

# The development repository tags the first release of a branch as x.y.0.
WP_TAG=$WP_VERSION
if [[ "$WP_TAG" =~ ^[0-9]+\.[0-9]+$ ]]; then
	WP_TAG=$WP_TAG.0
fi

install_wp() {
	mkdir -p "$WP_CORE_DIR"
	curl -fsSL "https://wordpress.org/wordpress-$WP_VERSION.tar.gz" | tar -xz --strip-components=1 -C "$WP_CORE_DIR"
}

install_test_suite() {
	mkdir -p "$WP_TESTS_DIR"
	curl -fsSL "https://github.com/WordPress/wordpress-develop/archive/refs/tags/$WP_TAG.tar.gz" | tar -xz --strip-components=1 -C "$WORK_DIR"
	cp -R "$WORK_DIR/tests/phpunit/includes" "$WORK_DIR/tests/phpunit/data" "$WP_TESTS_DIR/"

	sed \
		-e "s:dirname( __FILE__ ) . '/src/':'$WP_CORE_DIR/':" \
		-e "s:__DIR__ . '/src/':'$WP_CORE_DIR/':" \
		-e "s/youremptytestdbnamehere/$DB_NAME/" \
		-e "s/yourusernamehere/$DB_USER/" \
		-e "s/yourpasswordhere/$DB_PASS/" \
		-e "s|localhost|$DB_HOST|" \
		"$WORK_DIR/wp-tests-config-sample.php" > "$WP_TESTS_DIR/wp-tests-config.php"
}

install_db() {
	# DB_HOST may include a port or a socket.
	local host=${DB_HOST%%:*}
	local port_or_socket=''
	local args=()

	if [[ "$DB_HOST" == *:* ]]; then
		port_or_socket=${DB_HOST#*:}
	fi

	if [[ "$port_or_socket" =~ ^[0-9]+$ ]]; then
		args=( --host="$host" --port="$port_or_socket" --protocol=tcp )
	elif [ -n "$port_or_socket" ]; then
		args=( --socket="$port_or_socket" )
	else
		args=( --host="$host" --protocol=tcp )
	fi

	mysqladmin create "$DB_NAME" --user="$DB_USER" --password="$DB_PASS" "${args[@]}"
}

install_wp
install_test_suite
install_db
