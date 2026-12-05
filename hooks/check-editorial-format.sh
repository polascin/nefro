#!/usr/bin/env bash
# Validate the staged blobs, including partially staged files, using Trunk's pin.
set -euo pipefail

paths=(
	':(top,glob)editorial/**/*.html' ':(top,glob)editorial/**/*.md'
	':(top,glob)*.html' ':(top,glob)*.md'
	':(top,exclude).audit.md' ':(top,exclude).audit-history.md'
	':(top,exclude,glob)PUBLIKOVANIE_*.md'
)

if git diff --cached --quiet --no-renames --diff-filter=AMT -- "${paths[@]}"; then
	exit 0
fi

version=$(git show :.trunk/trunk.yaml | sed -nE 's/^[[:space:]]*- prettier@([0-9]+\.[0-9]+\.[0-9]+)[[:space:]]*$/\1/p')
if [[ -z $version ]] || ! command -v npx >/dev/null 2>&1; then
	echo "Prettier potrebuje npx (Node.js) a verziu uvedenú v .trunk/trunk.yaml." >&2
	exit 1
fi

git diff --cached --name-only -z --no-renames --diff-filter=AMT -- "${paths[@]}" |
	while IFS= read -r -d '' path; do
		mode=$(git ls-files --format='%(objectmode)' -- ":(literal)$path")
		[[ $mode == 100644 || $mode == 100755 ]] || continue
		if ! git cat-file blob ":$path" | npx --yes --prefer-offline "prettier@$version" --check --stdin-filepath "$path"; then
			printf 'Kontrola Prettier zlyhala pre %s. Po kontrole výpisu môžeš upraviť formát príkazom:\n' "$path" >&2
			printf '  npx prettier@%s --write %q\n' "$version" "$path" >&2
			exit 1
		fi
	done
