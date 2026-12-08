#!/usr/bin/env bash
# Local replacement of the GitHub Trunk Check workflow (.github/workflows/trunk-check.yaml).
# Runs every linter enabled in .trunk/trunk.yaml over the files staged for commit:
#   1) Prettier with --show-existing: a touched file must be fully formatted
#      (stricter than the workflow, kept from the former prettier-only hook);
#   2) all other linters in hold-the-line mode against HEAD, so only issues the
#      commit introduces fail, which is what the workflow reports in push mode.
set -euo pipefail

if git diff --cached --quiet --no-renames --diff-filter=AMT; then
	exit 0
fi

if ! command -v trunk >/dev/null 2>&1; then
	echo "pre-commit: chýba Trunk CLI (https://docs.trunk.io/cli); commit zastavený." >&2
	exit 1
fi

# Trunk reads its project configuration from the working tree even in index mode.
# If only part of that configuration is staged, run in a disposable local clone.
if ! git diff --quiet -- .trunk; then
	root=$(git rev-parse --show-toplevel)
	base=$(git rev-parse HEAD)
	tree=$(git write-tree)
	temp=$(mktemp -d)
	# shellcheck disable=SC2329 # invoked through trap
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
common=(--index-file="$index" --upstream=HEAD --ignore-git-state --no-fix --diff=none --ci)

status=0
trunk check --filter=prettier --show-existing "${common[@]}" || status=1
trunk check --exclude=prettier "${common[@]}" || status=1
if [[ $status -ne 0 ]]; then
	echo "pre-commit: Trunk našiel problém v súboroch na commit (výpis vyššie)." >&2
	echo "  Formátovanie opraví: trunk fmt <súbor>; ostatné nálezy oprav ručne." >&2
fi
exit "$status"
