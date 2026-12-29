#!/usr/bin/env bash
#
# Overí poistku hooks/deploy.sh proti nasadeniu zo zaostávajúcej main.
# Beží v dočasnom repozitári s náhradným SFTP klientom, na produkciu sa nepripája.

set -euo pipefail

SOURCE=$(cd "$(dirname "$0")/../.." && pwd)
TMP=$(mktemp -d "${TMPDIR:-/tmp}/nefro-guard-XXXXXX")
trap 'rm -rf "$TMP"' EXIT

# Premenné z hooku (GIT_DIR a pod.) by testovacie príkazy presmerovali do skutočného repozitára.
while IFS= read -r name; do unset "$name"; done < <(compgen -e | grep '^GIT_' || true)
export GIT_CONFIG_GLOBAL=/dev/null GIT_CONFIG_NOSYSTEM=1
export GIT_AUTHOR_NAME=Fixture GIT_AUTHOR_EMAIL=fixture@example.invalid
export GIT_COMMITTER_NAME=Fixture GIT_COMMITTER_EMAIL=fixture@example.invalid

mkdir -p "$TMP/bin" "$TMP/work/hooks"
cat >"$TMP/bin/sftp" <<'SH'
#!/usr/bin/env bash
while (($# > 0)); do
	[[ $1 == -b ]] && batch=$2
	shift
done
if target=$(sed -n 's/^get "[^"]*" "\([^"]*\)"$/\1/p' "$batch") && [[ -n $target ]]; then
	[[ $(cat "$PROBE/marker") == none ]] && exit 1
	printf "define('DEPLOY_COMMIT', '%s');\n" "$(cat "$PROBE/marker")" >"$target"
	exit 0
fi
cp "$batch" "$PROBE/uploaded"
SH
chmod +x "$TMP/bin/sftp"

export PROBE=$TMP NEFRO_SFTP_BIN=$TMP/bin/sftp NEFRO_SFTP_TARGET=synthetic@example.invalid
export NEFRO_REMOTE_PATH=/fixture/nefro NEFRO_DEPLOY_CONFIG=$TMP/absent NEFRO_DEPLOY_MODE=sftp
export NEFRO_DEPLOY_GATE=local NEFRO_GATE_CMD=true NEFRO_SKIP_POST_DEPLOY=1
unset NEFRO_DEPLOY_ALLOW_BEHIND NEFRO_DEPLOY_IGNORE_FILE

cp "$SOURCE/hooks/deploy.sh" "$SOURCE/hooks/deploy-ignore.txt" "$TMP/work/hooks/"
cd "$TMP/work"
git init -q -b main
git config core.autocrlf false
echo base >base.txt
git add . && git commit -qm base
BASE=$(git rev-parse HEAD)
git init -q --bare "$TMP/origin.git"
git remote add origin "$TMP/origin.git"
git push -q origin main

# Cudzí commit pridá súbor; „foreign“ ho má, lokálna main nie.
git switch -qc foreign
echo cudzi >foreign.txt
git add . && git commit -qm foreign
FOREIGN=$(git rev-parse HEAD)
git switch -q main
echo moje >mine.txt
git add . && git commit -qm mine

# expect <ok|refused> <popis> <commit produkcie> [argumenty deploy.sh...]
expect() {
	local want=$1 label=$2 got=refused
	printf '%s' "$3" >"$TMP/marker"
	shift 3
	rm -f "$TMP/uploaded"
	if bash hooks/deploy.sh "$@" >"$TMP/log" 2>&1; then got=ok; fi
	if [[ $got != "$want" ]] || { [[ $want == refused ]] && [[ -e $TMP/uploaded ]]; } ||
		{ [[ $want == ok ]] && [[ ! -e $TMP/uploaded ]]; }; then
		echo "Guard probe FAIL: $label (čakané $want, výsledok $got)" >&2
		cat "$TMP/log" >&2
		exit 1
	fi
}

expect ok "aktuálna main sa nasadí" "$BASE" "$BASE"
expect refused "produkcia na cudzom commite, známa báza (incident 2026-12-29)" "$FOREIGN" "$FOREIGN"
expect refused "produkcia sa posunula počas brány" "$FOREIGN" "$BASE"
expect refused "produkcia na lokálne neznámom commite" deadbeef
expect refused "commit produkcie sa nedá zistiť" none "$BASE"

git push -q origin foreign:main
expect refused "origin/main obsahuje cudzí commit" "$BASE" "$BASE"
git remote set-url origin "$TMP/missing.git"
expect ok "nedostupná záloha nasadenie neblokuje" "$BASE" "$BASE"
grep -q 'záloha origin je nedostupná' "$TMP/log" || {
	echo "Guard probe FAIL: chýba upozornenie na nedostupnú zálohu" >&2
	exit 1
}

NEFRO_DEPLOY_ALLOW_BEHIND=1 expect ok "vedomé obídenie" "$FOREIGN" "$FOREIGN"
git remote set-url origin "$TMP/origin.git"
git merge -q -m merge foreign
expect ok "po zlúčení sa nasadí" "$FOREIGN" "$FOREIGN"
if grep -q '^-rm' "$TMP/uploaded"; then
	echo "Guard probe FAIL: po zlúčení sa nesmie nič mazať" >&2
	exit 1
fi

echo "Deploy guard probe: 9 scenárov PASS"
