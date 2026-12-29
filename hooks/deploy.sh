#!/usr/bin/env bash

set -uo pipefail

usage() {
	cat <<'EOF'
Použitie: hooks/deploy.sh [--dry-run | --remote-commit] [base-ref]

Bez base-ref nasadí zmeny z posledného commitu. S base-ref nasadí všetky
zmeny od daného commitu po HEAD. --dry-run iba vypíše plán bez pripojenia.
--remote-commit vypíše DEPLOY_COMMIT zo servera (na kontrolu driftu) a skončí.

Nasadenie sa odmietne, ak HEAD neobsahuje commit, na ktorom stojí produkcia,
alebo main niektorej zálohy. NEFRO_DEPLOY_ALLOW_BEHIND=1 to vedome obíde
(napr. zámerný návrat na staršiu verziu alebo prvé nasadenie).
EOF
}

DRY_RUN=0
REMOTE_COMMIT_ONLY=0
BASE_REF=""

while (($# > 0)); do
	case "$1" in
	--dry-run)
		DRY_RUN=1
		;;
	--remote-commit)
		REMOTE_COMMIT_ONLY=1
		;;
	-h | --help)
		usage
		exit 0
		;;
	--*)
		echo "[deploy] Neznámy prepínač: $1" >&2
		usage >&2
		exit 2
		;;
	*)
		if [[ -n $BASE_REF ]]; then
			echo "[deploy] Povolený je najviac jeden base-ref." >&2
			exit 2
		fi
		BASE_REF=$1
		;;
	esac
	shift
done

REPO_ROOT=$(git rev-parse --show-toplevel 2>/dev/null) || {
	echo "[deploy] Skript musí bežať v Git repozitári." >&2
	exit 1
}
cd "$REPO_ROOT" || exit 1
DEPLOY_HEAD=$(git rev-parse --verify HEAD) || exit 1

DEPLOY_CONFIG=${NEFRO_DEPLOY_CONFIG:-"$HOME/.config/nefro/deploy.env"}
if [[ -r $DEPLOY_CONFIG ]]; then
	# Strojovo lokálne nastavenie zostáva mimo synchronizovaného repozitára.
	# shellcheck source=/dev/null
	source "$DEPLOY_CONFIG"
fi

# Workflow deploy.yml bol 2026-12-08 zrušený; režim Actions už nemá kto vykonať.
if [[ ${NEFRO_DEPLOY_MODE:-sftp} == actions ]] && ((! REMOTE_COMMIT_ONLY && ! DRY_RUN)); then
	echo "[deploy] NEFRO_DEPLOY_MODE=actions už nie je podporovaný (deploy.yml bol zrušený); produkcia nebola zmenená." >&2
	exit 1
fi

if [[ -n $BASE_REF ]] && ! git rev-parse --verify "${BASE_REF}^{commit}" >/dev/null 2>&1; then
	echo "[deploy] Neplatný base-ref: $BASE_REF" >&2
	exit 1
fi

if ((! REMOTE_COMMIT_ONLY && ! DRY_RUN)); then
	DEPLOY_BRANCH=$(git symbolic-ref --quiet --short HEAD 2>/dev/null || true)
	if [[ $DEPLOY_BRANCH != main ]]; then
		echo "[deploy] Produkcia sa smie nasadiť iba z vetvy main." >&2
		exit 1
	fi
fi

sftp_escape() {
	local value=$1
	value=${value//\\/\\\\}
	value=${value//\"/\\\"}
	printf '%s' "$value"
}

resolve_sftp_bin() {
	SFTP_BIN=${NEFRO_SFTP_BIN:-""}
	SFTP_WINDOWS_CLIENT=0

	if [[ -z $SFTP_BIN ]]; then
		case $(uname -s 2>/dev/null || true) in
		MINGW* | MSYS* | CYGWIN*)
			# Git for Windows dodáva nepodpísané sftp.exe, ktoré môže blokovať
			# Windows Application Control. Systémový OpenSSH klient je podpísaný.
			if [[ -x /c/Windows/System32/OpenSSH/sftp.exe ]]; then
				SFTP_BIN=/c/Windows/System32/OpenSSH/sftp.exe
				SFTP_WINDOWS_CLIENT=1
			fi
			;;
		esac
	fi

	if [[ -z $SFTP_BIN ]]; then
		SFTP_BIN=$(command -v sftp 2>/dev/null || true)
	fi
	if [[ -z $SFTP_BIN || ! -x $SFTP_BIN ]]; then
		echo "[deploy] Chýba spustiteľný SFTP klient." >&2
		return 1
	fi

	if [[ $SFTP_BIN == *.exe ]] && command -v cygpath >/dev/null 2>&1; then
		SFTP_WINDOWS_CLIENT=1
	fi
}

sftp_local_path() {
	local value=$1
	if ((SFTP_WINDOWS_CLIENT)); then
		value=$(cygpath -m "$value") || return 1
	fi
	sftp_escape "$value"
}

# Pripojenie sa rozlisuje len tu, aby --remote-commit aj samotny deploy pouzivali
# rovnaky ciel, kluc aj remote cestu.
setup_sftp() {
	SFTP_TARGET=${NEFRO_SFTP_TARGET:-""}
	REMOTE_PATH=${NEFRO_REMOTE_PATH:-"/data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro"}
	REMOTE_PATH=${REMOTE_PATH%/}
	resolve_sftp_bin || exit 1

	# Bez `declare -g`: systémový macOS Bash 3.2 tento prepínač nepodporuje.
	# Premenná bez `local` zostáva globálna aj po návrate z funkcie.
	SFTP_OPTIONS=(-q -o BatchMode=yes -o ConnectTimeout=20 -o StrictHostKeyChecking=accept-new)
	# Rovnaké pripojenie pre kroky po nasadení (UPSERT článkov, PDF); ssh má port cez -p.
	SSH_OPTIONS=(-o BatchMode=yes -o ConnectTimeout=20 -o StrictHostKeyChecking=accept-new)

	# Bez strojovo lokálneho cieľa zostáva zachovaný pôvodný explicitný prístup.
	# Vďaka tomu konfigurácia Macu nemení správanie na synchronizovanom Windows stroji.
	if [[ -z $SFTP_TARGET ]]; then
		SFTP_HOST=${NEFRO_SFTP_HOST:-"shell.r1.websupport.sk"}
		SFTP_USER=${NEFRO_SFTP_USER:-"uid58858"}
		SFTP_TARGET="${SFTP_USER}@${SFTP_HOST}"
		SFTP_OPTIONS+=(-P "${NEFRO_SFTP_PORT:-26650}" -4)
		SSH_OPTIONS+=(-p "${NEFRO_SFTP_PORT:-26650}" -4)
		# WebSupport AAAA spojenie nadviaže, ale výmena bannera často vyprší.
		SFTP_KEY=${NEFRO_SFTP_KEY:-"$HOME/.ssh/nefro_deploy"}
		if [[ ! -f $SFTP_KEY ]]; then
			# Pri --remote-commit musí na stdout ísť výlučne SHA, inak by volajúci
			# dostal ako "commit" túto hlášku; nenulový koniec ho pošle na fallback.
			if ((REMOTE_COMMIT_ONLY)); then
				echo "[deploy] SSH kľúč nenájdený: $SFTP_KEY" >&2
				exit 1
			fi
			echo "[deploy] SSH kľúč nenájdený; tento stroj nemá deploy oprávnenie: $SFTP_KEY"
			exit 0
		fi
		SFTP_OPTIONS+=(-i "$SFTP_KEY")
		SSH_OPTIONS+=(-i "$SFTP_KEY" -o IdentitiesOnly=yes)
	fi

	if ! command -v mktemp >/dev/null 2>&1; then
		echo "[deploy] Chýba príkaz: mktemp" >&2
		exit 1
	fi
}

# WebSupport SFTP občas spojenie hneď zatvorí (exit 255, text Connection closed).
# Opakuje sa iba tento prípad. Úspešný put pri opakovaní prepíše tie isté súbory.
sftp_batch() {
	local batch=$1
	local attempt output rc
	for attempt in 1 2 3 4; do
		if output=$("$SFTP_BIN" "${SFTP_OPTIONS[@]}" -b "$batch" "$SFTP_TARGET" 2>&1); then
			printf '%s' "$output"
			return 0
		fi
		rc=$?
		if ((attempt < 4)) && [[ $output == *'Connection closed'* ]]; then
			echo "[deploy] SFTP spojenie sa zatvorilo, pokus ${attempt}/4." >&2
			sleep "$attempt"
			continue
		fi
		printf '%s\n' "$output" >&2
		return "$rc"
	done
	return 1
}

# Vypíše DEPLOY_COMMIT z produkčného deploy_info.php. Beží v podprocese, aby sa
# dočasné súbory upratali samy a nezmenili trap volajúceho.
read_remote_commit() (
	batch=$(mktemp "${TMPDIR:-/tmp}/nefro_rc_batch_XXXXXX") || exit 1
	info=$(mktemp "${TMPDIR:-/tmp}/nefro_rc_info_XXXXXX") || {
		rm -f "$batch"
		exit 1
	}
	trap 'rm -f "$batch" "$info"' EXIT
	{
		printf 'get "%s" "%s"\n' \
			"$(sftp_escape "$REMOTE_PATH/deploy_info.php")" \
			"$(sftp_local_path "$info")"
		printf 'quit\n'
	} >"$batch"
	if ! sftp_batch "$batch" >/dev/null; then
		echo "[deploy] Nepodarilo sa načítať vzdialený deploy_info.php." >&2
		exit 1
	fi
	commit=$(sed -n "s/.*DEPLOY_COMMIT'[[:space:]]*,[[:space:]]*'\([0-9a-fA-F]\{4,40\}\)'.*/\1/p" "$info" | head -1)
	if [[ -z $commit ]]; then
		echo "[deploy] Vo vzdialenom deploy_info.php chýba DEPLOY_COMMIT." >&2
		exit 1
	fi
	printf '%s\n' "$commit"
)

# Pri neúspechu končí nenulovo, aby si volajúci mohol zvoliť vlastný fallback.
if ((REMOTE_COMMIT_ONLY)); then
	setup_sftp
	read_remote_commit
	exit $?
fi

# --- Poistka proti nasadeniu zo zaostávajúcej main ---
# 2026-12-29: produkcia stála na commite, ktorý lokálna main neobsahovala. Rozdiel
# base..HEAD preto vyzeral ako zmazanie a z produkcie zmizlo šesť cudzích súborov.
contains_commit() {
	git rev-parse --quiet --verify "${1}^{commit}" >/dev/null 2>&1 &&
		git merge-base --is-ancestor "$1" "$DEPLOY_HEAD"
}

refuse_behind() {
	echo "[deploy] ODMIETNUTÉ: $1" >&2
	echo "[deploy] Nasadenie by mohlo zmazať alebo vrátiť cudzie zmeny; produkcia nebola zmenená." >&2
	echo "[deploy] Zosúlaď: git fetch --all && git merge origin/main (nasadenie potom spustí post-merge)." >&2
	exit 1
}

check_production_commit() {
	local commit
	commit=$(read_remote_commit) || refuse_behind "commit produkcie sa nedá zistiť, bez neho nemožno overiť, čo by sa prepísalo."
	contains_commit "$commit" || refuse_behind "produkcia stojí na $commit, ktorý HEAD $(git rev-parse --short "$DEPLOY_HEAD") neobsahuje."
}

check_mirrors() {
	local mirrors remote listing sha attempt
	mirrors=$(git config --get nefro.mirrors || echo "server origin")
	for remote in $mirrors; do
		git remote get-url "$remote" >/dev/null 2>&1 || continue
		listing=""
		for attempt in 1 2 3; do
			listing=$(GIT_TERMINAL_PROMPT=0 git -c http.lowSpeedLimit=1000 -c http.lowSpeedTime=20 \
				ls-remote "$remote" refs/heads/main 2>/dev/null) && break
			listing="nedostupné"
			((attempt < 3)) && sleep "$attempt"
		done
		if [[ $listing == nedostupné ]]; then
			# Vývoj nezávisí od záloh; rozhodujúca je kontrola samotnej produkcie.
			echo "[deploy] UPOZORNENIE: záloha $remote je nedostupná, jej main sa neporovnala." >&2
			continue
		fi
		sha=${listing%%[[:space:]]*}
		[[ -z $sha ]] && continue
		contains_commit "$sha" || refuse_behind "$remote/main (${sha:0:8}) obsahuje commity, ktoré v HEAD chýbajú."
	done
}

ALLOW_BEHIND=${NEFRO_DEPLOY_ALLOW_BEHIND:-0}

IGNORE_FILE=${NEFRO_DEPLOY_IGNORE_FILE:-"$REPO_ROOT/hooks/deploy-ignore.txt"}
declare -a PATHSPECS=(.)

if [[ -r $IGNORE_FILE ]]; then
	while IFS= read -r pattern || [[ -n $pattern ]]; do
		pattern=${pattern%$'\r'}
		[[ -z $pattern || $pattern == \#* ]] && continue
		PATHSPECS+=(":(exclude,glob)$pattern")
	done <"$IGNORE_FILE"
else
	echo "[deploy] Chýba ignore súbor: $IGNORE_FILE" >&2
	exit 1
fi

declare -a UPLOADS=()
declare -a DELETES=()

if [[ -n $BASE_REF ]]; then
	while IFS= read -r -d '' path; do
		UPLOADS+=("$path")
	done < <(git diff --name-only -z --diff-filter=ACMR "$BASE_REF" "$DEPLOY_HEAD" -- "${PATHSPECS[@]}")
	while IFS= read -r -d '' path; do
		DELETES+=("$path")
	done < <(git diff --name-only -z --diff-filter=D "$BASE_REF" "$DEPLOY_HEAD" -- "${PATHSPECS[@]}")
else
	while IFS= read -r -d '' path; do
		UPLOADS+=("$path")
	done < <(git diff-tree --root --no-commit-id -r -z --diff-filter=ACMR \
		--name-only "$DEPLOY_HEAD" -- "${PATHSPECS[@]}")
	while IFS= read -r -d '' path; do
		DELETES+=("$path")
	done < <(git diff-tree --root --no-commit-id -r -z --diff-filter=D \
		--name-only "$DEPLOY_HEAD" -- "${PATHSPECS[@]}")
fi

if ((${#UPLOADS[@]} == 0 && ${#DELETES[@]} == 0)); then
	echo "[deploy] Žiadne nasaditeľné zmeny."
	exit 0
fi

validate_path() {
	local path=$1
	if [[ $path == *$'\n'* || $path == *$'\r'* ]]; then
		echo "[deploy] Cesta obsahuje nepovolený nový riadok: $path" >&2
		return 1
	fi
	if [[ $path == /* || $path == ../* || $path == */../* ]]; then
		echo "[deploy] Nebezpečná relatívna cesta: $path" >&2
		return 1
	fi
}

for path in ${UPLOADS[@]+"${UPLOADS[@]}"} ${DELETES[@]+"${DELETES[@]}"}; do
	validate_path "$path" || exit 1
done

echo "[deploy] Upload: ${#UPLOADS[@]}, zmazanie: ${#DELETES[@]}"

if ((DRY_RUN)); then
	if [[ -n $BASE_REF ]] && ! contains_commit "$BASE_REF"; then
		echo "[deploy] UPOZORNENIE: HEAD neobsahuje $BASE_REF; skutočné nasadenie by sa odmietlo." >&2
	fi
	for path in ${UPLOADS[@]+"${UPLOADS[@]}"}; do
		printf '[deploy] PUT %s\n' "$path"
	done
	for path in ${DELETES[@]+"${DELETES[@]}"}; do
		printf '[deploy] RM  %s\n' "$path"
	done
	exit 0
fi

# Rýchle odmietnutie ešte pred bránou, ktorá trvá minúty.
if [[ $ALLOW_BEHIND == 1 ]]; then
	echo "[deploy] UPOZORNENIE: kontrola zaostávania je vypnutá (NEFRO_DEPLOY_ALLOW_BEHIND=1)." >&2
else
	if [[ -n $BASE_REF ]]; then
		contains_commit "$BASE_REF" || refuse_behind "HEAD neobsahuje bázový commit $BASE_REF."
	fi
	check_mirrors
fi

# Integračná sada (Docker) nahrádza GitHub „Regression gate“ na main. Ak ju
# NEFRO_GATE_INTEGRATION nevynúti (1) ani nevypne (0), spustí sa automaticky,
# keď delta obsahuje kód, nielen obsah (články, PDF, obrázky, dokumentáciu).
if [[ -z ${NEFRO_GATE_INTEGRATION:-} && -z ${NEFRO_GATE_CMD:-} ]]; then
	CODE_CHANGED=0
	for path in ${UPLOADS[@]+"${UPLOADS[@]}"} ${DELETES[@]+"${DELETES[@]}"}; do
		case $path in
		add_*_article.php | pdf/* | img/* | *.md | *.pdf | *.png | *.jpg | *.jpeg | *.webp | *.svg) ;;
		*)
			CODE_CHANGED=1
			break
			;;
		esac
	done
	if ((CODE_CHANGED)); then
		if docker info >/dev/null 2>&1; then
			echo "[deploy] Delta obsahuje kód: spúšťam aj integračnú sadu (niekoľko minút)."
			export NEFRO_GATE_INTEGRATION=1
		else
			echo "[deploy] UPOZORNENIE: delta obsahuje kód, ale Docker nie je dostupný; integračná sada sa nespustí." >&2
		fi
	fi
fi

# Brána pred nasadením je lokálna (hooks/local_gate.sh), aby vývoj nezávisel
# od GitHubu. NEFRO_GATE_CMD umožní v izolovanom teste podstrčiť vlastnú bránu.
case ${NEFRO_DEPLOY_GATE:-local} in
github)
	echo "[deploy] NEFRO_DEPLOY_GATE=github už nie je podporovaná (deploy.yml bol zrušený); produkcia nebola zmenená." >&2
	exit 1
	;;
local)
	if [[ -n ${NEFRO_GATE_CMD:-} ]]; then
		GATE_CMD=(bash -c "$NEFRO_GATE_CMD")
	else
		GATE_CMD=(bash "$REPO_ROOT/hooks/local_gate.sh")
	fi
	;;
*)
	echo "[deploy] Neznáma brána NEFRO_DEPLOY_GATE=${NEFRO_DEPLOY_GATE}; produkcia nebola zmenená." >&2
	exit 1
	;;
esac

if ! "${GATE_CMD[@]}"; then
	echo "[deploy] Brána pred nasadením neprešla; produkcia nebola zmenená." >&2
	exit 1
fi

if [[ $(git rev-parse HEAD) != "$DEPLOY_HEAD" || $(git symbolic-ref --quiet --short HEAD) != main ]]; then
	echo "[deploy] HEAD alebo vetva sa počas overovania zmenili; nasadenie sa nevykonalo." >&2
	exit 1
fi

setup_sftp

# Až tesne pred nahratím: počas brány mohla nasadiť iná relácia alebo počítač.
[[ $ALLOW_BEHIND == 1 ]] || check_production_commit

BATCH_FILE=$(mktemp "${TMPDIR:-/tmp}/nefro_deploy_batch_XXXXXX") || exit 1
DEPLOY_INFO=$(mktemp "${TMPDIR:-/tmp}/nefro_deploy_info_XXXXXX") || {
	rm -f "$BATCH_FILE"
	exit 1
}
declare -a SNAPSHOT_FILES=()
trap 'rm -f "$BATCH_FILE" "$DEPLOY_INFO" ${SNAPSHOT_FILES[@]+"${SNAPSHOT_FILES[@]}"}' EXIT

COMMIT=$(git rev-parse --short "$DEPLOY_HEAD")
BRANCH=$(git symbolic-ref --quiet --short HEAD 2>/dev/null || printf 'detached')
TIMESTAMP=$(date '+%d.%m.%Y %H:%M')
UNIX_TS=$(date '+%s')

cat >"$DEPLOY_INFO" <<PHPEOF
<?php
// Automaticky generované deploy skriptom - neupravovať manuálne
define('DEPLOY_TIME', '$TIMESTAMP');
define('DEPLOY_TIMESTAMP', $UNIX_TS);
define('DEPLOY_COMMIT', '$COMMIT');
define('DEPLOY_BRANCH', '$BRANCH');
PHPEOF

for path in ${DELETES[@]+"${DELETES[@]}"}; do
	remote=$(sftp_escape "$REMOTE_PATH/$path")
	printf -- '-rm "%s"\n' "$remote" >>"$BATCH_FILE"
done

declare -a SEEN_DIRS=()
for path in ${UPLOADS[@]+"${UPLOADS[@]}"}; do
	[[ $path == */* ]] || continue
	directory=${path%/*}
	current=""
	IFS='/' read -r -a parts <<<"$directory"
	for part in "${parts[@]}"; do
		current=${current:+"$current/"}$part
		seen=0
		for seen_directory in ${SEEN_DIRS[@]+"${SEEN_DIRS[@]}"}; do
			if [[ $seen_directory == "$current" ]]; then
				seen=1
				break
			fi
		done
		((seen)) && continue
		SEEN_DIRS+=("$current")
		remote=$(sftp_escape "$REMOTE_PATH/$current")
		printf -- '-mkdir "%s"\n' "$remote" >>"$BATCH_FILE"
	done
done

for path in ${UPLOADS[@]+"${UPLOADS[@]}"}; do
	snapshot=$(mktemp "${TMPDIR:-/tmp}/nefro_deploy_source_XXXXXX") || exit 1
	SNAPSHOT_FILES+=("$snapshot")
	if ! git show "${DEPLOY_HEAD}:$path" >"$snapshot"; then
		echo "[deploy] Nepodarilo sa pripraviť overený súbor: $path" >&2
		exit 1
	fi
	local_path=$(sftp_local_path "$snapshot") || exit 1
	remote=$(sftp_escape "$REMOTE_PATH/$path")
	printf 'put "%s" "%s"\n' "$local_path" "$remote" >>"$BATCH_FILE"
done

local_info=$(sftp_local_path "$DEPLOY_INFO") || exit 1
remote_info=$(sftp_escape "$REMOTE_PATH/deploy_info.php")
printf 'put "%s" "%s"\n' "$local_info" "$remote_info" >>"$BATCH_FILE"
printf 'quit\n' >>"$BATCH_FILE"

echo "[deploy] Uploading cez SSH profil $SFTP_TARGET..."
SFTP_OUTPUT=$(sftp_batch "$BATCH_FILE")
RC=$?

while IFS= read -r line; do
	line=${line%$'\r'}
	[[ $line =~ ^remote\ mkdir\ .*:\ Failure$ ]] && continue
	[[ -n $line ]] && printf '%s\n' "$line"
done <<<"$SFTP_OUTPUT"

if ((RC != 0)); then
	echo "[deploy] SFTP zlyhalo (exit code: $RC)." >&2
	exit "$RC"
fi

echo "[deploy] Hotovo! ($TIMESTAMP, $BRANCH@$COMMIT)"

# --- Kroky po nasadení (predtým job „Deploy production“ v GitHub Actions) ---
# UPSERT upravených článkov: nahraný add_*_article.php zmení obsah v DB až
# spustením na serveri. Zámerne len upravené (M), nie nové (A): pri prvom
# vložení šablóna rozosiela newsletter avízo a to sa nesmie spustiť bez dozoru.
if [[ ${NEFRO_SKIP_POST_DEPLOY:-0} == 1 ]]; then
	exit 0
fi

resolve_ssh_bin() {
	SSH_BIN=${NEFRO_SSH_BIN:-""}
	if [[ -z $SSH_BIN && -x /c/Windows/System32/OpenSSH/ssh.exe ]]; then
		SSH_BIN=/c/Windows/System32/OpenSSH/ssh.exe
	fi
	SSH_BIN=${SSH_BIN:-$(command -v ssh 2>/dev/null || true)}
	[[ -n $SSH_BIN ]]
}

POST_FAIL=0
declare -a CHANGED_ARTICLES=()
if [[ -n $BASE_REF ]]; then
	while IFS= read -r -d '' path; do
		CHANGED_ARTICLES+=("$path")
	done < <(git diff --name-only -z --diff-filter=M "$BASE_REF" "$DEPLOY_HEAD" -- ':(glob)add_*_article.php' ':(exclude,glob)add_TEMPLATE_*')
else
	while IFS= read -r -d '' path; do
		CHANGED_ARTICLES+=("$path")
	done < <(git diff-tree --no-commit-id -r -z --diff-filter=M --name-only "$DEPLOY_HEAD" -- ':(glob)add_*_article.php' ':(exclude,glob)add_TEMPLATE_*')
fi

if ((${#CHANGED_ARTICLES[@]} > 0)); then
	if resolve_ssh_bin; then
		for path in "${CHANGED_ARTICLES[@]}"; do
			echo "[deploy] UPSERT $path"
			if ! "$SSH_BIN" "${SSH_OPTIONS[@]}" "$SFTP_TARGET" "php '$REMOTE_PATH/$path'"; then
				echo "[deploy] UPSERT zlyhal: $path" >&2
				POST_FAIL=1
			fi
		done
		echo "[deploy] Regenerácia neaktuálnych PDF..."
		if ! "$SSH_BIN" "${SSH_OPTIONS[@]}" "$SFTP_TARGET" "php '$REMOTE_PATH/generate_all_article_pdfs.php' --stale"; then
			echo "[deploy] Regenerácia PDF zlyhala." >&2
			POST_FAIL=1
		fi
	else
		echo "[deploy] Chýba ssh; UPSERT upravených článkov spusti ručne: ${CHANGED_ARTICLES[*]}" >&2
		POST_FAIL=1
	fi
fi

# Smoke test verejných stránok (rovnaké URL ako v bývalom Actions jobe).
if command -v curl >/dev/null 2>&1; then
	SMOKE_BASE=${NEFRO_SMOKE_BASE_URL:-"https://nefro.polascin.net"}
	for path in / /privacy.php /terms.php; do
		code=$(curl -s -o /dev/null -m 30 -w '%{http_code}' "$SMOKE_BASE$path" || echo 000)
		echo "[deploy] Smoke $path -> HTTP $code"
		[[ $code == 200 ]] || POST_FAIL=1
	done
fi

if ((POST_FAIL)); then
	echo "[deploy] Súbory sú nasadené, ale krok po nasadení zlyhal; skontroluj výpis vyššie." >&2
	exit 3
fi
