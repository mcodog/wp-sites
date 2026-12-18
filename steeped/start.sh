#!/usr/bin/env sh
# Boots Steeped on WordPress Playground at http://127.0.0.1:9402 (admin is logged in).
cd "$(dirname "$0")"
# Git Bash on Windows would rewrite /wordpress/... into a Windows path
export MSYS_NO_PATHCONV=1
exec npx -y @wp-playground/cli@latest server \
	--port=9402 \
	--mount-dir "$(pwd -W 2>/dev/null || pwd)/theme" /wordpress/wp-content/themes/steeped \
	--mount-dir "$(pwd -W 2>/dev/null || pwd)/plugin" /wordpress/wp-content/plugins/steeped-shop \
	--blueprint=./blueprint.json \
	--login
