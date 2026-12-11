#!/bin/bash
# Installe PHPUnit (LTS) en dépendance de développement et affiche sa version.
cd "$(dirname "$0")"
composer require --dev phpunit/phpunit:^10.5 --no-interaction
vendor/bin/phpunit --version | head -n 1
