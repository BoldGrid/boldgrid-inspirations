#!/usr/bin/env bash
#
# Print the readme.txt changelog entry for a version. Fails if there is none.
#
# usage: bin/release-notes.sh <version>

set -euo pipefail

version=${1:?usage: $0 <version>}

notes=$(awk -v heading="= $version =" '
	/^== / { in_changelog = ( $0 ~ /^== Changelog ==/ ); in_version = 0; next }
	in_changelog && /^= .* =[[:space:]]*$/ { sub( /[[:space:]]+$/, "" ); in_version = ( $0 == heading ); next }
	in_version { print }
' "$(dirname "$0")/../readme.txt" | sed '/./,$!d')

if ! grep -q '^\*' <<< "$notes"; then
	echo "readme.txt has no changelog lines for $version" >&2
	exit 1
fi

printf '%s\n' "$notes"
