#!/bin/zsh
# Локальная Алиса учит Риту (D-482m): сервер модели (llama.cpp) → прослойка Ollama → alice-build в режиме quality,
# запись только в песочницу Rita/var/alice-sandbox (приёмка и перенос в память — отдельно, после проверки).
#
#   Rita/tools/alice-run.sh start   — поднять всё, что не запущено (повторный запуск безопасен)
#   Rita/tools/alice-run.sh stop    — остановить запись Алисы (сервер и прослойка остаются)
#   Rita/tools/alice-run.sh status  — что работает и сколько записано
#
# Модель: ALICE_GGUF (по умолчанию ~/mir-models/alice/YandexGPT-5-Lite-8B-instruct-Q4_K_M.gguf),
# сервер: ALICE_LLAMA (llama-server из Homebrew: brew install llama.cpp), порты 8081 (модель) и 11435 (прослойка).
cd "$(dirname "$0")/../.." || exit 1
SB=Rita/var/alice-sandbox
GGUF=${ALICE_GGUF:-$HOME/mir-models/alice/YandexGPT-5-Lite-8B-instruct-Q4_K_M.gguf}
LLAMA=${ALICE_LLAMA:-$(command -v llama-server || echo /opt/homebrew/bin/llama-server)}
mkdir -p $SB/build $SB/out
up() { curl -s -m2 -o /dev/null "$1"; }
case "${1:-status}" in
  start)
    if ! up http://127.0.0.1:8081/health; then
      nohup "$LLAMA" -m "$GGUF" --host 127.0.0.1 --port 8081 -c 8192 -ngl 99 --alias alice >> $SB/llama.log 2>&1 & disown
      for i in {1..60}; do up http://127.0.0.1:8081/health && break; sleep 1; done
    fi
    if ! up http://127.0.0.1:11435/api/tags; then
      nohup node Rita/tools/alice-ollama-shim.mjs >> $SB/shim.log 2>&1 & disown; sleep 1
    fi
    if ! pgrep -f "alice-build.mjs.*--mode=quality" >/dev/null; then
      [ -d $SB/memory ] || cp -R Rita/memory $SB/memory
      rm -f $SB/build/stop
      RITA_AUTOSYNC=off RITA_MEMORY_DIR=$SB/memory OLLAMA_HOST=http://127.0.0.1:11435 \
        nohup node Rita/tools/alice-build.mjs --model=alice --mode=quality --db=$SB/brain.sqlite --file=$SB/out/alice-new.sql --steps=0 >> $SB/build.out 2>&1 & disown
    fi
    "$0" status ;;
  stop) touch $SB/build/stop; echo "Алиса остановится после текущего шага" ;;
  status)
    up http://127.0.0.1:8081/health && echo "модель: работает" || echo "модель: нет"
    up http://127.0.0.1:11435/api/tags && echo "прослойка: работает" || echo "прослойка: нет"
    pgrep -f "alice-build.mjs.*--mode=quality" >/dev/null && echo "запись Алисы: идёт" || echo "запись Алисы: нет"
    cat $SB/build/state.json 2>/dev/null; echo ;;
esac
