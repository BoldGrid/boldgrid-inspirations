#!/usr/bin/env bash
#
# Install and activate a built ZIP on an existing WordPress site, and check that it loads.
#
# usage: bin/smoke-package.sh <zip> <wordpress-path>

set -euo pipefail

zip=${1:?usage: $0 <zip> <wordpress-path>}
path=${2:?usage: $0 <zip> <wordpress-path>}
version=$("$(dirname "$0")/check-version.sh" | awk '{ print $2 }')

wp --path="$path" plugin install "$zip" --force --activate

# The single quoted PHP must not be expanded by the shell.
# shellcheck disable=SC2016
result=$(wp --path="$path" eval '
	$settings = get_option( "boldgrid_settings" );
	$library  = isset( $settings["library"]["boldgrid-inspirations/boldgrid-inspirations.php"] );
	echo "\nresult:" . BOLDGRID_INSPIRATIONS_VERSION . ":" . (int) $library . ":" .
		(int) class_exists( "Boldgrid\Library\Library\Start" ) . ":" .
		(int) (bool) has_action( "admin_notices", array( "Boldgrid_Inspirations_Eol_Notice", "render" ) );
' | tail -n 1)

if [ "$result" != "result:$version:1:1:1" ]; then
	echo "The packaged plugin did not load correctly: $result" >&2
	exit 1
fi

echo "The packaged plugin $version activates, loads the BoldGrid Library and hooks the end-of-life notice"
