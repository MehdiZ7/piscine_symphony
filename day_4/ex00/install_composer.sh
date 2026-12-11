#!/bin/bash
# Installe Composer et affiche sa version.
mkdir -p "$HOME/.local/bin"
curl -sS https://getcomposer.org/installer | php -- --install-dir="$HOME/.local/bin" --filename=composer
export PATH="$HOME/.local/bin:$PATH"
composer --version 2>/dev/null | head -n 1
