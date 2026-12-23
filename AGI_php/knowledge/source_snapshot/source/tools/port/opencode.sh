#!/bin/sh
# Портированные модели для OpenCode (D-597m-10): служба C++ (модель в памяти) + мост OpenAI на 127.0.0.1:8771.
# В OpenCode — провайдер «port», модель «qwen--qwen2.5-0.5b-instruct».  Остановить: pkill -f mir_run; pkill -f port/openai.php
cd "$(dirname "$0")/../../.." || exit 1
# модели по порядку получают порты 8770, 8771+1, …: sh opencode.sh openai--gpt-oss-20b qwen--qwen2.5-0.5b-instruct
[ $# -eq 0 ] && set -- openai--gpt-oss-20b qwen--qwen2.5-0.5b-instruct
mkdir -p "$HOME/mir-models/logs"
P=8770
for M in "$@"; do
  [ -f "$HOME/mir-models/$M/port.json" ] || { echo "нет модели $M"; continue; }
  if ! curl -s -m 2 "http://127.0.0.1:$P/gen" >/dev/null 2>&1; then
    nohup php Rita/tools/port.php serve "$M" --port=$P --threads=8 >> "$HOME/mir-models/logs/serve-$M.log" 2>&1 &
  fi
  P=$((P + 2))
done
if ! curl -s -m 2 http://127.0.0.1:8771/health >/dev/null 2>&1; then
  # мост поднимается заново, если упал; без предела времени запроса (первый шаг агента — минуты)
  nohup sh -c 'while true; do php -d max_execution_time=0 -d max_input_time=-1 -d default_socket_timeout=7200 -S 127.0.0.1:8771 Rita/tools/port/openai.php; sleep 2; done' >> "$HOME/mir-models/logs/openai.log" 2>&1 &
fi
sleep 2; echo "модели: http://127.0.0.1:8771/v1 (журналы ~/mir-models/logs)"; curl -s http://127.0.0.1:8771/v1/models; echo
