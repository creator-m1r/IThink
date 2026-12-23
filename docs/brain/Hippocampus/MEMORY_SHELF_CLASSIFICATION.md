# Классификация записей-кандидатов по полкам памяти

**Отдел:** Hippocampus (кодирование, сортировка и консолидация памяти).  
**Код:** [`MemoryShelfClassifier.php`](../../../AGI_php/src/Brain/Hippocampus/MemoryShelfClassifier.php).  
**Процедура runtime:** `memory.shelf_classify` версии `1.0.0`.  
**Тест:** `php AGI_php/tests/extended_brain_capabilities.php` (локально PASS).

## Назначение

Детерминированная предсортировка записей-кандидатов по четырём полкам: `useful`, `review`, `junk`, `conflict`. Классификатор использует только явные признаки текста и переданные вызывающей стороной лексические факты. Он не удаляет, не переписывает и не повышает записи памяти.

## Вход

`classify(array $records): array`, `records` — список:
- `record_id` (необязательно; иначе `record-<index>`);
- `text` (строка, обязательно);
- `kind` (строка, по умолчанию `unknown`);
- `seen` (целое `>= 0`, по умолчанию 0);
- `known_ratio` (`null` или целое `0..100`);
- `has_verb`, `genus_known`, `subject_noun` (`bool` или `null` — неизвестно).

Конфигурация конструктора: `garbage_patterns` (список валидных regex), `review_known_ratio_threshold` (50), `useful_known_ratio_threshold` (70), `useful_min_seen` (2).

## Признаки

- `words_count` — число буквенных слов;
- `cyrillic_only` — текст содержит только кириллицу, цифры, пробелы и разрешённую пунктуацию;
- `garbage` — совпадение хотя бы с одним regex мусора (по умолчанию повтор трёх символов, `ые[ео]`, `ыо`, сочетания `ъ/ь` с двумя гласными);
- `first_person` — маркеры личного голоса (`я`, `мне`, `меня`, `мой`…);
- `has_number`, `word_shape` — наличие цифры / типичная словоформа;
- `has_verb`, `genus_known`, `subject_noun` — из входа или `null`.

## Алгоритм решения

1. `cyrillic_only == false` или `garbage == true` → `junk` (`FOREIGN_ALPHABET_OR_GARBAGE`).
2. Иначе если `kind == 'claim'` и (`genus_known === false` или `subject_noun === false`) → `conflict` (`CLAIM_CONFLICTS_WITH_KNOWN_STRUCTURE`).
3. Иначе если `first_person == true` → `review` (`PERSONAL_OR_UNVERIFIED_VOICE`).
4. Иначе если `kind == 'claim'` и (`genus_known === null` или `subject_noun === null`) → `review` (`CLAIM_STRUCTURE_UNKNOWN`).
5. Иначе если `known_ratio !== null` и `< review_known_ratio_threshold` → `review` (`LOW_KNOWN_LEXICAL_RATIO`).
6. Иначе если `kind == 'claim'` и `genus_known === true` и `subject_noun === true` → `useful` (`STRUCTURED_CLAIM_WITH_KNOWN_STRUCTURE`).
7. Иначе если `seen >= useful_min_seen` и `known_ratio >= useful_known_ratio_threshold` → `useful` (`REPEATED_WITH_HIGH_KNOWN_RATIO`).
8. Иначе если `word_shape` или `has_number` или `has_verb === true` → `review` (`PLAUSIBLE_BUT_UNCONFIRMED`).
9. Иначе → `review` (`INSUFFICIENT_POSITIVE_EVIDENCE`).

## Выход

`ithink-memory-shelf-classification/1`: `record_count`, `counts` по полкам, `results` (record_id, shelf, status=`SHELF_CANDIDATE_ONLY`, reason_codes, features, original_status, `promotion_performed=false`, `deletion_performed=false`), thresholds, `input_mutated=false`, примечание.

## Ограничения

- Решение — сигнал триажа, не истина и не разрешение на консолидацию.
- Неизвестные признаки остаются `null`; догадки запрещены.
- Конфликт не перезаписывает существующую память.
