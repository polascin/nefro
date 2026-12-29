#!/usr/bin/env bash
#
# push_mirror.sh <remote> <vetva> <štítok>: pushne HEAD do jednej zálohy.
# SSH spojenie na hosting občas prerušovane zlyhá, preto sú tri pokusy s odstupom.
# Po poslednom neúspechu vypíše skutočnú chybu Gitu. Produkciu nikdy neblokuje.
# Odstupy (sekundy) možno zmeniť cez NEFRO_MIRROR_DELAYS, predvolene "5 15".

set -uo pipefail

remote=$1
branch=$2
label=$3
read -r -a delays <<<"${NEFRO_MIRROR_DELAYS:-5 15}"
attempt=0

while :; do
	if error=$(git push --quiet "$remote" "HEAD:refs/heads/$branch" 2>&1); then
		note=""
		((attempt > 0)) && note=" (pokus $((attempt + 1)))"
		echo "[$label] Záloha: $branch -> $remote$note"
		exit 0
	fi
	((attempt < ${#delays[@]})) || break
	sleep "${delays[$attempt]}"
	attempt=$((attempt + 1))
done

echo "[$label] Záloha do $remote zlyhala po $((attempt + 1)) pokusoch (produkcie sa to netýka):" >&2
printf '%s\n' "$error" | tail -n 5 | sed "s/^/[$label]   /" >&2
echo "[$label] Doplň ju ručne: git push $remote $branch" >&2
exit 1
