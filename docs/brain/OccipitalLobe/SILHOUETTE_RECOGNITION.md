# Распознавание силуэта по явным шаблонам и контурам

**Отдел:** OccipitalLobe (зрение/восприятие).  
**Код:** [`SilhouetteRecognizer.php`](../../../AGI_php/src/Brain/OccipitalLobe/SilhouetteRecognizer.php).  
**Процедура runtime:** `occipital.silhouette_recognize` версии `1.0.0`.  
**Источник переноса:** [`RitaRecognize.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/perception/RitaRecognize.php).  
**Тест:** `php AGI_php/tests/perception_fraction_transform_capabilities.php`.

## Назначение

Взвешенное расстояние между признаками силуэта объекта кадра и подписями шаблонов/наблюдённых контуров. Возвращает ближайшего кандидата, расстояние, процент совпадения `round(100·exp(-d))` и адрес происхождения. Совпадение — кандидат, а не доказательство тождества; изображения не декодируются.

## Вход

`analyze(array $input): array`; допустимые поля: `operation`, `object`, `concept`, `except`, `templates`, `contours`, `weights`, `views`, `frames`, `exclude_source`, `like_limit`.

- `operation` ∈ `match`, `best`, `view` (по умолчанию `match`).
- `object`: `{aspect?, extent?, circularity?, convexity?, elongation?, symmetry?, holes?, corners?}` — доли (по умолчанию `aspect=1`, `elongation=1`, остальные `0`); `holes`, `corners` — целые `>=0`.
- `templates`: список `{concept, view, aspect?, extent?, circularity?, convexity?, elongation?, symmetry?, holes?, corners?}`; признаки шаблона в **процентной шкале** (`доля × 100`), `concept` — идентификатор кадра/образа, `view` — сторона/поза.
- `contours`: список `{concept, n, features, source?}`; `features` — ассоциативный массив долей (как у объекта) плюс `holes`, `corners`; записи с числом ключей `<8` пропускаются.
- `weights`: карта признак → число (по умолчанию вес `1.0`).
- `views`: список сторон для `view` (по умолчанию `['side','front']`; пустой список заменяется этим значением).
- `frames`: карта `концепт → идентификатор кадра` (по умолчанию кадр совпадает с концептом).
- `exclude_source`: источник, чьи контуры не используются (строки или `null`).
- `like_limit`: целое, порог «похоже» (по умолчанию `60`).

## Алгоритм

1. Проверить входы; нормировать объект, шаблоны, контуры, веса, кадры, исключаемый источник.
2. Расстояние объекта и подписи `sign`:
   - `w(k)` = вес признака или `1.0`;
   - `lg(a,b) = |log(max(a,0.01) / max(b,0.01))|`;
   - `d = w(aspect)·lg(o.aspect, sign.aspect/100) + w(elongation)·lg(o.elongation, sign.elongation/100) + w(extent)·|o.extent - sign.extent/100| + w(circularity)·|...| + w(convexity)·|...| + w(symmetry)·|...| + w(holes)·((o.holes>0) != (sign.holes>0) ? 1 : 0) + w(corners)·lg(1+o.corners, 1+sign.corners)`.
3. `match(concept)`: кадр `frame = frames[concept] ?? concept`; рассмотреть шаблоны с `template.concept === frame` и контуры с `contour.concept === concept` (и `source !== exclude_source`); выбрать минимальное расстояние; вернуть `{concept, from: frame, view, [seen], distance, address, score, within_like_limit, like_limit}`, где `address = wireframe:<frame>|<view>` или `contour:<concept>|<n>`; `null`, если кандидатов нет.
4. `best(except?)`: рассмотреть все шаблоны и контуры, исключая `source === exclude_source`; если `except` задан — исключить понятия/шаблоны с `concept === except` или с тем же кадром, что и `except`; выбрать минимальное расстояние; вернуть кандидата с `address`.
5. `view(concept)`: среди шаблонов кадра с `view ∈ views` выбрать ближайший; если шаблонов нет — `views[0]`.
6. `score = round(100 * exp(-distance))`; `within_like_limit = score >= like_limit`.

## Выход

`ithink-silhouette-recognition/1`: `status=SILHOUETTE_MATCH_CANDIDATE_ONLY`, `operation`, `object`, `result` (`{match}` или `{view}`), `truth_verified=false`, `identity_claimed=false`, `input_mutated=false`.

## Ошибки и ограничения

- Неизвестное поле, неверные типы/операция, отрицательные `holes`/`corners`, шаблон без `view`, нечисловой вес → `InvalidArgumentException`.
- Признаки шаблонов задаются в процентной шкале источника; признаки объекта — в долях. Это явно и не пересчитывается скрыто.
- Результат не подтверждает тождество и не выполняет распознавание изображения; все данные явные.
- Вход не мутируется; результат детерминирован.
