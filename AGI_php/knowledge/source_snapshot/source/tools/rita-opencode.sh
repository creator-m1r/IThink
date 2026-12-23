#!/bin/sh
# Рита для OpenCode (D-588m): поднять локальный сервер, если ещё не поднят. В OpenCode — модель «rita/rita».
cd "$(dirname "$0")/../.." || exit 1
if curl -s -m 2 http://127.0.0.1:8787/health >/dev/null 2>&1; then echo "Рита уже слушает 127.0.0.1:8787"; exit 0; fi
mkdir -p Rita/var/learn
echo "Рита: http://127.0.0.1:8787/v1 (журнал Rita/var/learn/rita-openai.log)"
PHP_CLI_SERVER_WORKERS=2 exec php -d memory_limit=2048M -S 127.0.0.1:8787 Rita/tools/rita-openai.php >> Rita/var/learn/rita-openai.log 2>&1
