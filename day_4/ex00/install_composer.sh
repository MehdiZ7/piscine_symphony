#!/bin/bash
# Installe Composer (global pour l'utilisateur) puis affiche les versions.
set -euo pipefail

if ! command -v php >/dev/null 2>&1; then
	echo "PHP est introuvable. Installe-le d'abord :" >&2
	echo "  sudo apt update && sudo apt install -y php-cli php-mbstring php-xml php-curl php-zip php-intl php-mysql php-gd php-sqlite3" >&2
	exit 1
fi

if ! command -v curl >/dev/null 2>&1; then
	echo "curl est introuvable. Installe-le :" >&2
	echo "  sudo apt install -y curl ca-certificates" >&2
	exit 1
fi

COMPOSER_BIN=""

if command -v composer >/dev/null 2>&1; then
	COMPOSER_BIN="$(command -v composer)"
elif [ -x "$HOME/.local/bin/composer" ]; then
	COMPOSER_BIN="$HOME/.local/bin/composer"
else
	echo "Installation de Composer dans $HOME/.local/bin..."
	mkdir -p "$HOME/.local/bin"

	SETUP="$(mktemp)"
	trap 'rm -f "$SETUP"' EXIT

	curl -fsSL https://getcomposer.org/installer -o "$SETUP"
	EXPECTED="$(curl -fsSL https://composer.github.io/installer.sig)"
	ACTUAL="$(php -r "echo hash_file('sha384', '$SETUP');")"

	if [ "$EXPECTED" != "$ACTUAL" ]; then
		echo "Signature de l'installateur invalide." >&2
		exit 1
	fi

	php "$SETUP" --install-dir="$HOME/.local/bin" --filename=composer
	chmod +x "$HOME/.local/bin/composer"
	COMPOSER_BIN="$HOME/.local/bin/composer"

	if ! grep -q 'HOME/.local/bin' "$HOME/.bashrc" 2>/dev/null; then
		printf '\nexport PATH="$HOME/.local/bin:$PATH"\n' >> "$HOME/.bashrc"
	fi
	export PATH="$HOME/.local/bin:$PATH"
fi

COMPOSER_VERSION="$("$COMPOSER_BIN" --version 2>/dev/null | head -n 1)"

echo
echo "== Versions =="
echo "PHP      : $(php -r 'echo PHP_VERSION;')"
echo "Composer : $COMPOSER_VERSION"
echo "Chemin   : $COMPOSER_BIN"
echo
echo "Extensions PHP :"
php -m | grep -Ei '^(mbstring|xml|curl|zip|intl|pdo_mysql|gd|sqlite3)$' | sed 's/^/  - /'
