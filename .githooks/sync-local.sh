#!/usr/bin/env sh

REPO_ROOT=$(git rev-parse --show-toplevel) || exit 1
cd "$REPO_ROOT" || exit 1

PREV_COMMIT="${1:-}"
if [ -z "$PREV_COMMIT" ]; then
  PREV_COMMIT="HEAD@{1}"
fi

if ! git rev-parse --verify "$PREV_COMMIT" >/dev/null 2>&1; then
  exit 0
fi

CHANGED_FILES=$(git diff --name-only "$PREV_COMMIT" HEAD)

if printf '%s\n' "$CHANGED_FILES" | grep -qE '^composer\.(json|lock)$'; then
  if command -v composer >/dev/null 2>&1; then
    composer install --prefer-dist --no-interaction
  else
    printf '%s\n' 'Peringatan: perintah composer tidak ditemukan di PATH; sinkronisasi dependensi dilewati.' >&2
  fi
fi

if printf '%s\n' "$CHANGED_FILES" | grep -qE '^database/migrations/'; then
  if command -v php >/dev/null 2>&1; then
    php artisan migrate --ansi
  else
    printf '%s\n' 'Peringatan: perintah php tidak ditemukan di PATH; migrasi basis data dilewati.' >&2
  fi
fi

if printf '%s\n' "$CHANGED_FILES" | grep -qE '^(config/|routes/|\.env\.example)'; then
  if command -v php >/dev/null 2>&1; then
    php artisan optimize:clear --ansi
  else
    printf '%s\n' 'Peringatan: perintah php tidak ditemukan di PATH; pembersihan cache aplikasi dilewati.' >&2
  fi
fi
