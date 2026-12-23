#!/bin/sh
# Сравнить падения проб двух прогонов world-check (навык rita, раздел 5): новые падения и исправленные — по вопросам.
#   sh Rita/tools/probes-diff.sh старое.txt новое.txt
[ $# -eq 2 ] || { echo "sh Rita/tools/probes-diff.sh старое.txt новое.txt"; exit 2; }
a=$(mktemp); b=$(mktemp)
grep "ВОПРОС" "$1" | sed -E 's/ → .*//' | sort > "$a"; grep "ВОПРОС" "$2" | sed -E 's/ → .*//' | sort > "$b"
echo "было: $(tail -1 "$1")"; echo "стало: $(tail -1 "$2")"
echo "новые падения:"; comm -13 "$a" "$b"
echo "исправлены:"; comm -23 "$a" "$b"
rm -f "$a" "$b"
