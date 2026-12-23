#!/bin/sh
# Текст книги для чтения Ритой (D-663m): PDF или DjVu → постраничный текст Rita/var/books/lib/<имя>/NNNN.txt.
# Текстовый слой берётся, если он чистый (не меньше 400 знаков на страницу и не больше 3 % слов со смесью латиницы и
# кириллицы — след плохого распознавания); иначе страница распознаётся заново (tesseract, русский), параллельно.
#   sh Rita/tools/book-text.sh <книга.pdf|.djvu> [папка] [--ocr]     (--ocr — распознавать всегда)
# Печатает папку и способ (layer | ocr). Повторный запуск пропускает готовые страницы.
set -e
export LC_ALL=en_US.UTF-8
cd "$(dirname "$0")/../.."
P=Rita/var/bin/pdfpages
# одна страница распознаванием (вызов самого себя из параллельной очереди): --page <книга> <папка> <номер>
if [ "$1" = "--page" ]; then
  book="$2"; out="$3"; f=$(printf "%s/%04d.txt" "$out" "$4"); [ -s "$f" ] && exit 0
  img="$out/.img/$4"
  case "$book" in
    *.pdf) "$P" render "$book" "$4" "$img.png" 300 && tesseract "$img.png" "$img" -l rus >/dev/null 2>&1 ;;
    *.djvu) ddjvu -format=tiff -page="$4" -mode=black -scale=300 "$book" "$img.tif" 2>/dev/null && tesseract "$img.tif" "$img" -l rus >/dev/null 2>&1 ;;
  esac
  [ -f "$img.txt" ] && mv "$img.txt" "$f"; rm -f "$img.png" "$img.tif"; exit 0
fi
book="$1"; [ -f "$book" ] || { echo "нет файла: $book" >&2; exit 1; }
name=$(basename "$book" | sed -E 's/\.(pdf|djvu)$//; s/[^[:alnum:]А-Яа-яЁё]+/-/g; s/^-+|-+$//g' | cut -c1-80)
out="${2:-Rita/var/books/lib/$name}"; force="$3"; [ "$2" = "--ocr" ] && { out="Rita/var/books/lib/$name"; force="--ocr"; }
mkdir -p "$out"
[ -x "$P" ] || swiftc -O -o "$P" Rita/tools/book/pdfpages.swift 2>/dev/null
case "$book" in
  *.pdf) n=$("$P" count "$book" 2>/dev/null); layer() { "$P" text "$book" 2>/dev/null; } ;;
  *.djvu) n=$(djvused -e n "$book"); layer() { i=1; while [ $i -le $n ]; do echo "--- page $i"; djvutxt --page=$i "$book" 2>/dev/null || true; i=$((i+1)); done; } ;;
  *) echo "не PDF и не DjVu" >&2; exit 1 ;;
esac
tmp="$out/.layer"; layer > "$tmp" || true
mode=layer
if [ "$force" = "--ocr" ]; then mode=ocr; else
  # чистота слоя: знаков на страницу и доля слов со смесью алфавитов
  set -- $(awk -v n="$n" '/^--- page /{next}{c+=length($0); for(i=1;i<=NF;i++){w++; if($i ~ /[A-Za-z]/ && $i ~ /[А-Яа-яЁё]/) m++}} END{printf "%d %d\n", (n>0?c/n:0), (w>0?m*1000/w:1000)}' "$tmp")
  [ "$1" -ge 400 ] && [ "$2" -le 30 ] || mode=ocr
fi
if [ "$mode" = layer ]; then
  awk -v d="$out" '/^--- page /{f=sprintf("%s/%04d.txt", d, $3); printf "" > f; next}{print >> f}' "$tmp"
else
  mkdir -p "$out/.img"
  i=1; while [ $i -le $n ]; do echo $i; i=$((i+1)); done | xargs -P 8 -I{} sh "$0" --page "$book" "$out" {}
  rmdir "$out/.img" 2>/dev/null || true
fi
rm -f "$tmp"
printf '%s\n%s\n%s\n' "$book" "$mode" "$n" > "$out/.source"
echo "$out $mode $n"
