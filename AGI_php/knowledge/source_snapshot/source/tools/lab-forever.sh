#!/bin/zsh
# Лаборатория Риты без перерыва: упала — поднять снова через 5 секунд (обучение Алисы продолжит сторож лаборатории,
# если его не останавливали кнопкой). Остановить всё: кнопка «Остановить» на странице, затем Ctrl+C здесь.
#   Rita/tools/lab-forever.sh [порт]
cd ${0:A:h}/../..
while true; do
  RITA_LAB_SEATS=${RITA_LAB_SEATS:-alice/teacher} node Rita/tools/rita-lab.mjs --port=${1:-8790}
  echo "$(date +%H:%M:%S) лаборатория остановилась — перезапуск через 5 с"; sleep 5
done
