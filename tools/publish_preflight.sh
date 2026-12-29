#!/bin/sh
# tools/publish_preflight.sh
# Kontrola pred publikovaním: odhalí prekážky nasadenia skôr, než vznikne článok.
# Nič nenasadzuje, nemení súbory a nemaže (iba git fetch).
# Použitie: sh tools/publish_preflight.sh [--quick]   (--quick vynechá lokálnu bránu)
# Návratový kód: 0 = možno publikovať, 1 = najprv vyrieš hlásené problémy.

cd "$(dirname "$0")/.." || exit 1
fail=0
ok() { echo "[preflight] OK    $1"; }
bad() {
	echo "[preflight] CHYBA $1"
	fail=1
}

branch=$(git branch --show-current)
if [ "$branch" = "main" ]; then ok "vetva main"; else bad "vetva je '$branch', produkcia sa nasadzuje iba z main"; fi

if [ "$(git config --get core.hooksPath)" = "hooks" ]; then ok "hooky sú zapnuté"; else bad "core.hooksPath nie je 'hooks' (spusti hooks/install.ps1)"; fi

if git fetch --quiet origin main; then
	behind=$(git rev-list --count HEAD..origin/main)
	if [ "$behind" -eq 0 ]; then
		ok "main nezaostáva za origin/main"
	else
		bad "main zaostáva o $behind commitov (git merge --ff-only origin/main)"
		git ls-files --others --exclude-standard | while IFS= read -r f; do
			if git cat-file -e "origin/main:$f" 2>/dev/null; then
				echo "[preflight]       zlúčeniu prekáža nesledovaný súbor: $f (odlož ho do private/, nemaž)"
			fi
		done
	fi
else
	bad "origin nie je dostupný"
fi

if git diff --quiet HEAD -- '*.php' '*.js' '*.mjs' '*.cjs'; then
	ok "sledované PHP a JS súbory zodpovedajú HEAD"
else
	bad "rozpracované zmeny v PHP alebo JS, brána ich odmietne"
fi

if git ls-remote server main >/dev/null 2>&1; then ok "záloha server je dostupná"; else bad "záloha server nie je dostupná (SSH alias websupport, core.sshCommand)"; fi

if remote=$(sh hooks/deploy.sh --remote-commit 2>/dev/null) && [ -n "$remote" ]; then
	ok "produkcia odpovedá, commit $remote"
else
	bad "commit produkcie sa nedá zistiť (SSH/SFTP)"
fi

if [ "${1:-}" = "--quick" ]; then
	echo "[preflight]       lokálna brána vynechaná (--quick)"
elif sh hooks/local_gate.sh; then
	ok "lokálna brána"
else
	bad "lokálna brána neprešla, nasadenie by zlyhalo"
fi

if [ "$fail" -eq 0 ]; then echo "[preflight] Možno publikovať."; else echo "[preflight] Najprv vyrieš chyby vyššie. Bránu neobchádzaj."; fi
exit "$fail"
