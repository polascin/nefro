#!/usr/bin/env bash
# Verifies hooks/check-staged-trunk.sh on this machine (Windows Git Bash or macOS).
# Works in a throwaway clone with hooks disabled, so nothing is deployed or pushed.
# Usage: bash tools/verify_trunk_hook.sh    (exit 0 = all scenarios as expected)
set -euo pipefail

root=$(git rev-parse --show-toplevel)
command -v trunk >/dev/null 2>&1 || {
	echo "FAIL: Trunk CLI nie je v PATH" >&2
	exit 1
}
echo "Stroj: $(uname -s) $(uname -m), $(trunk --version 2>/dev/null | tail -1)"
echo "core.hooksPath v repozitári: $(git -C "$root" config core.hooksPath || echo '(nenastavené)')"

work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
git clone --quiet --shared "$root" "$work/repo"
cd "$work/repo"
# Test the working-tree version of the hook and Trunk config, not only HEAD.
cp "$root/hooks/check-staged-trunk.sh" hooks/
cp "$root/.trunk/trunk.yaml" .trunk/
git config core.hooksPath /dev/null
git config user.name verify
git config user.email verify@localhost
git add -A
git commit --quiet --no-verify --allow-empty -m base

printf '# Test\n\nOld bare https://example.com/old\n' >docs-old.md
git add docs-old.md
git commit --quiet --no-verify -m old

failures=0
scenario() { # name expected_exit
	local name=$1 expected=$2 actual=0
	bash hooks/check-staged-trunk.sh >"$work/out.log" 2>&1 || actual=$?
	[[ $actual -ne 0 ]] && actual=1
	if [[ $actual -eq $expected ]]; then
		echo "OK   $name (exit $actual)"
	else
		echo "FAIL $name (exit $actual, očakávaný $expected)"
		sed -E 's/\x1b\[[0-9;]*[A-Za-z]//g' "$work/out.log" | grep -vE '^\s*$' | tail -20
		failures=$((failures + 1))
	fi
	git reset --quiet --hard
	git clean --quiet -fd
}

printf '\nNew line without issues.\n' >>docs-old.md
git add docs-old.md
scenario "A: starý nález v upravenom súbore prejde" 0

printf '# T\n\nSee https://example.com/x\n' >new.md
git add new.md
scenario "B: nová holá URL (markdownlint MD034) zastaví" 1

# shellcheck disable=SC2016 # the test script is written literally on purpose
printf '#!/usr/bin/env bash\nfor f in $(ls *.txt); do cat "$f"; done\n' >tools/zz-verify.sh
git add tools/zz-verify.sh
scenario "C: shellcheck SC2045 zastaví" 1

printf 'a: 1\na: 2\n' >zz-verify.yaml
git add zz-verify.yaml
scenario "D: duplicitný kľúč v YAML (yamllint) zastaví" 1

printf '{"a":1,\n  "b":2}\n' >zz-verify.json
git add zz-verify.json
scenario "E: neformátovaný JSON (prettier) zastaví" 1

mkdir -p editorial/social/zz-verify
printf '# T\n\nhttps://example.com/y\n' >editorial/social/zz-verify/nahlad.md
git add editorial
scenario "F: holá URL v editorial/social prejde (výnimka)" 0

if [[ $failures -eq 0 ]]; then
	echo "Výsledok: všetky scenáre OK"
else
	echo "Výsledok: $failures scenár(e) zlyhali" >&2
	exit 1
fi
