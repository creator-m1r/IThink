#!/bin/sh
# Скачивание файла Hugging Face в N потоков (куски — отдельные файлы с докачкой, затем склейка) со сверкой SHA-256 из LFS (D-597m).
#   sh Rita/tools/hf-fetch.sh <репозиторий> <файл> <папка> [потоков=8]
set -e
REPO=$1; FILE=$2; DIR=$3; N=${4:-8}
URL="https://huggingface.co/$REPO/resolve/main/$FILE"
mkdir -p "$DIR"; OUT="$DIR/$FILE"
META=$(curl -s "https://huggingface.co/api/models/$REPO/paths-info/main" --data-urlencode "paths=$FILE" --data "expand=true")
SIZE=$(printf '%s' "$META" | php -r 'echo json_decode(stream_get_contents(STDIN), true)[0]["lfs"]["size"];')
SHA=$(printf '%s' "$META" | php -r 'echo json_decode(stream_get_contents(STDIN), true)[0]["lfs"]["oid"];')
if [ -f "$OUT" ] && [ "$(stat -f %z "$OUT")" = "$SIZE" ] && [ "$(shasum -a 256 "$OUT" | cut -d' ' -f1)" = "$SHA" ]; then echo "$FILE: уже есть, сверено"; exit 0; fi
MB=1048576
PART=$(( (SIZE / N / MB + 1) * MB ))
i=0
while [ $i -lt $N ]; do
  A=$(( i * PART )); B=$(( A + PART - 1 ))
  if [ $A -lt $SIZE ]; then
    [ $B -ge $SIZE ] && B=$(( SIZE - 1 ))
    ( P="$OUT.part$i"; L=$(( B - A + 1 ))
      until [ -f "$P" ] && [ "$(stat -f %z "$P")" = "$L" ]; do
        H=0; [ -f "$P" ] && H=$(stat -f %z "$P")
        # длиннее нужного — повтор внутри куска (L-324m): кусок заново
        if [ "$H" -gt "$L" ]; then rm -f "$P"; H=0; fi
        # без --retry: повтор curl пишет кусок с начала поверх дописанного; докачку делает этот цикл
        curl -sfL --speed-limit 50000 --speed-time 30 -r $(( A + H ))-$B "$URL" >> "$P" || sleep 2
      done ) &
  fi
  i=$(( i + 1 ))
done
wait
: > "$OUT"
i=0
while [ -f "$OUT.part$i" ]; do cat "$OUT.part$i" >> "$OUT"; rm "$OUT.part$i"; i=$(( i + 1 )); done
GOT=$(shasum -a 256 "$OUT" | cut -d' ' -f1)
if [ "$GOT" != "$SHA" ]; then echo "$FILE: сумма не сошлась ($GOT != $SHA) — файл удалён, нужно скачать заново"; rm -f "$OUT"; exit 3; fi
echo "$FILE: $SIZE байт, SHA-256 сошлась"
