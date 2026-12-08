#!/usr/bin/env bash
# Former name; the check now runs every Trunk linter.
exec bash hooks/check-staged-trunk.sh "$@"
