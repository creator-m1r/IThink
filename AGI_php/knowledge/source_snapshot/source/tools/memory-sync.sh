#!/bin/zsh
# Общая база выученного: один вызов у любого исполнителя (Rita/memory/README.md, D-241p).
#   Rita/tools/memory-sync.sh [путь к базе, по умолчанию Rita/var/lab/brain.sqlite] [--loop[=секунд]]
# Выгрузка в файлы SQL идёт сама при каждой записи выученного (RitaMemory, D-242p); этот скрипт — git-часть: pull, коммит своей
# папки, push. С --loop повторяет её каждые N секунд (по умолчанию 600): запустил и не думаешь.
# 1. слова учителя, которых нет в словаре (fill/new-words.txt), становятся кандидатами в памяти;
# 2. memory-publish --push: свежее из GitHub (pull), выгрузка своей папки Rita/memory/<машина>/, проверка расхождений
#    с другими машинами, коммит только своей папки, git push.
# После этого у остальных исполнителей выученное появляется с git pull, а в main оно попадает слиянием ветки исполнителя.
cd ${0:A:h}/../..
db=Rita/var/lab/brain.sqlite; loop=0
for a in "$@"; do
  case $a in
    --loop) loop=600 ;;
    --loop=*) loop=${a#--loop=} ;;
    *) db=$a ;;
  esac
done
words=${db:h}/fill/new-words.txt
run() {
  [[ -f $words ]] && php Rita/tools/words-import.php --db=$db --file=$words
  php Rita/tools/memory-publish.php --db=$db --push
}
if (( loop > 0 )); then
  while true; do run; echo "$(date +%H:%M:%S) синхронизация выполнена; следующая через ${loop} с"; sleep $loop; done
else
  run
fi
