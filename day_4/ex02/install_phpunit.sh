#!/bin/bash

cd "$(dirname "$0")"
composer require --dev phpunit/phpunit:^10.5 --no-interaction
vendor/bin/phpunit --version | head -n 1
