#!/usr/bin/env bash
#
# Check that the plugin version agrees everywhere it is set.
#
# usage: bin/check-version.sh [expected-version]

set -euo pipefail

cd "$(dirname "$0")/.."

header=$(sed -n 's/^ \* Version: *//p' boldgrid-inspirations.php | tr -d '[:space:]')
stable=$(sed -n 's/^Stable tag: *//p' readme.txt | tr -d '[:space:]')
package=$(sed -n 's/^  "version": "\(.*\)",$/\1/p' package.json)
expected=${1:-$header}
status=0

check() {
	if [ "$2" != "$expected" ]; then
		echo "$1 is '$2', expected '$expected'" >&2
		status=1
	fi
}

if [ -z "$expected" ]; then
	echo 'No version found in the plugin header' >&2
	exit 1
fi

check 'Plugin header version' "$header"
check 'readme.txt stable tag' "$stable"
check 'package.json version' "$package"

bin/release-notes.sh "$expected" > /dev/null || status=1

[ "$status" -eq 0 ] && echo "Version $expected is consistent"
exit "$status"
