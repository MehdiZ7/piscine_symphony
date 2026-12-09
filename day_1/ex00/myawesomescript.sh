#!/bin/sh

curl -sI --max-time 5 "$1" | grep -i "location" | cut -d' ' -f2 | grep -o '[^[:space:]]*'
