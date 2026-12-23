#!/bin/sh
# Полный перенос DeepSeek-R1-0528 по одному файлу (D-597m): скачать (8 потоков, сверка SHA-256) → Рита переносит
# в базу знаний SQL: каждый нейрон — строка со своими значениями, части и связи → исходник удаляется. Перенесённое пропускается — можно прерывать и продолжать.
# Место кончается (свободно меньше файла + запаса) — остановка с записью; продолжение — с --out на внешнем диске.
#   sh Rita/tools/deepseek-all.sh <папка-исходников> <папка-переноса> [запас ГБ=20] [репозиторий] [файлов] [drop|keep]
#   по умолчанию — DeepSeek-R1-0528, 163 файла, исходник удаляется; V2-Lite: … 20 deepseek-ai/DeepSeek-V2-Lite 4 keep
RAW=$1; OUT=$2; KEEP=${3:-20}
REPO=${4:-deepseek-ai/DeepSeek-R1-0528}; TOTAL=${5:-163}; DROP=${6:-drop}
cd "$(dirname "$0")/../.." || exit 1
mkdir -p "$RAW" "$OUT"
i=1
while [ $i -le $TOTAL ]; do
  F=$(printf 'model-%05d-of-%06d.safetensors' $i $TOTAL)
  DONE=$(php -r '$p = $argv[1] . "/ds.sqlite"; if (!is_file($p)) exit; $d = new PDO("sqlite:" . $p); $s = $d->prepare("SELECT count(*) FROM ds_shard WHERE name = ?"); $s->execute([$argv[2]]); echo $s->fetchColumn();' "$OUT" "$F" 2>/dev/null)
  if [ "$DONE" = "1" ]; then i=$((i + 1)); continue; fi
  FREE=$(df -k "$OUT" | tail -1 | awk '{print int($4 / 1048576)}')
  if [ "$FREE" -lt $((KEEP + 12)) ]; then echo "$(date '+%F %T') стоп: свободно $FREE ГБ, следующий $F"; exit 4; fi
  echo "$(date '+%F %T') $F: скачивание"
  sh Rita/tools/hf-fetch.sh $REPO "$F" "$RAW" 8 || { echo "$(date '+%F %T') $F: ошибка скачивания, повтор"; sleep 30; continue; }
  D=""; [ "$DROP" = "drop" ] && D="--drop"
  php Rita/tools/deepseek.php --shard="$RAW/$F" --out="$OUT" $D || { echo "$(date '+%F %T') $F: ошибка переноса"; exit 3; }
  i=$((i + 1))
done
echo "$(date '+%F %T') все $TOTAL файлов $REPO перенесены"
