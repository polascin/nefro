#!/usr/bin/env bash
# Use the same file types, exclusions and formatter as the Trunk Check workflow.
set -euo pipefail

if git diff --cached --quiet --no-renames --diff-filter=AMT; then
	exit 0
fi

# Trunk reads its project configuration from the working tree even in index mode.
# If only part of that configuration is staged, run in a disposable local clone.
if ! git diff --quiet -- .trunk; then
	root=$(git rev-parse --show-toplevel)
	base=$(git rev-parse HEAD)
	tree=$(git write-tree)
	temp=$(mktemp -d)
	cleanup() {
		cd "$root" || return 1
		node -e 'require("node:fs").rmSync(process.argv[1], {recursive: true, force: true, maxRetries: 3})' "$temp"
	}
	trap cleanup EXIT

	# A hook can inherit GIT_INDEX_FILE or GIT_DIR from the calling git commit.
	while IFS= read -r name; do unset "$name"; done < <(git rev-parse --local-env-vars)
	git clone --quiet --shared --no-checkout -- "$root" "$temp/repo"
	cd "$temp/repo"
	git update-ref --no-deref HEAD "$base"
	git read-tree --reset -u "$tree"
fi

# git commit can supply its own temporary index (for example, with a pathspec).
index=$(git rev-parse --path-format=absolute --git-path index)
trunk check --filter=prettier --index-file="$index" --upstream=HEAD \
	--ignore-git-state --no-fix --show-existing --diff=none --ci
