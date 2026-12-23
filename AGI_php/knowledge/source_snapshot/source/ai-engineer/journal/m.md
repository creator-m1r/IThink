## f5-1-4 — 2026-11-14

Сделано: readiness-ворота данных и журнал прототипов.

- `RitaProtoReadiness` читает пороги из `rita_proto_readiness_rule`, формирует dossier по слотам, уровням подтверждения, насыщению, четырём видам источников и ненайденному; провал добавляет `readiness_gate` и останавливает генерацию.
- `RitaProtoJournal` сохраняет dossier, каждую четырёхосевую оценку и append-only очередь пересмотра П-334.
- `RitaSuperposition::collapse` получил необязательный readiness после mutator; старый путь не изменён.
- `Rita/kb/99-proto-readiness.sql` содержит пороги, таблицы журнала и структурный род `obj:part`.

Проверки: `node --test Rita/tests/rita-proto-readiness.test.mjs` — 3/3; `node --test Rita/tests/rita-superposition.test.mjs` — 19/19; `php -l` трёх PHP-файлов — чисто.

Ограничение: наследованные карточки слотов с неполными фактами требуют отдельной пробы на полной картине мира; записано в `Rita/docs/DOUBTS.md`.
