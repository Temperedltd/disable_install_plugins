#!/usr/bin/env bash
set -euo pipefail

project_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
test_dir="$(mktemp -d "${TMPDIR:-/tmp}/disable-install-plugins-package.XXXXXX")"

cleanup() {
	rm -rf "$test_dir"
}

trap cleanup EXIT

version="$(bash "$project_dir/scripts/release-build.sh" plugin-version "$project_dir/disable-install-plugins.php")"
zip_path="$(bash "$project_dir/scripts/release-build.sh" build-zip "$project_dir" "$test_dir" "$version")"
contents="$(unzip -Z1 "$zip_path")"

if printf '%s\n' "$contents" | grep -Ev '^disable-install-plugins/' >/dev/null; then
	echo 'Release ZIP contains an entry outside the plugin directory.' >&2
	exit 1
fi

for required_file in \
	'disable-install-plugins/disable-install-plugins.php' \
	'disable-install-plugins/includes/admin.php' \
	'disable-install-plugins/mu-plugin/disable-install-plugins.php'; do
	if ! printf '%s\n' "$contents" | grep -Fx "$required_file" >/dev/null; then
		echo "Release ZIP is missing $required_file." >&2
		exit 1
	fi
done

if ! unzip -p "$zip_path" 'disable-install-plugins/disable-install-plugins.php' | grep -F 'Plugin Name: Disable Install Plugins' >/dev/null; then
	echo 'Packaged conventional plugin entrypoint does not contain the expected header.' >&2
	exit 1
fi

printf 'Release package structure is valid for conventional and MU installation.\n'
