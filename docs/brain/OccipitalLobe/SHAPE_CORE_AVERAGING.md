# Ядро форм: кластеризация поз и скользящее среднее

**Отдел:** OccipitalLobe (зрение, накопление форм).  
**Код:** [`ShapeCoreAverager.php`](../../../AGI_php/src/Brain/OccipitalLobe/ShapeCoreAverager.php).  
**Процедура runtime:** `occipital.shape_core` версии `1.0.0`.  
**Источник переноса:** [`RitaShapeCore.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/imagination/RitaShapeCore.php).  
**Тест:** `php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php`.

## Назначение

Чистое накопление ядра форм понятия из наблюдаемых контуров: кластеризация по явному виду и ближайшей позе, обновление средней формы и признаков скользящим средним с выравниванием начала обхода, ограничение числа поз на сторону. Состояние передаётся явно; БД не используется; выбор вида передаётся вызывающей стороной (например, из `occipital.silhouette_recognize`).

## Форма и расстояние

- `shape` — список из `16..256` точек `[x,y]`; координаты зажимаются в `0..1`.
- `distance(a,b)`: при равном числе точек `n` перебирается сдвиг начала `s ∈ [-w, w]`, где `w = max(1, round(n/8))`; расстояние — среднее `hypot(a[i] - b[(i+s+n) mod n])`; возвращается `[d, s]` с минимальным `d` (первый минимальный сдвиг). При разном числе точек — `[INF, 0]`.

## Состояние

`state = {cores: list<core>}`; `core = {concept, view, pose, n, shape, aspect, features, palette, texture, source}`:
- `concept`, `view`, `source` — непустые строки; `pose`, `n` — целые `>=1`; `shape` — валидная форма; `aspect` — число; `features`, `palette` — массивы; `texture` — массив или `null`.

## Операции

### `learn`

Вход: `{state?, concept, view?, object:{shape, features?, aspect?, palette?, texture?, view?}, source, config?:{split?, max?, aspect?}}`.

1. `shape` нормализуется; если невалидна → `result=null`, состояние не меняется.
2. `features` — числовые значения `object.features` (нечисловые отбрасываются).
3. `aspect = clamp(object.aspect ?? 1, 0.05..20)`.
4. `palette` — только строки вида `#rrggbb`; `texture` — `{w,h,rgba}` при длине `rgba <= 40000`, иначе `null`.
5. Кандидаты — ядра того же `concept` и `view` (сортировка по `pose`). Для каждого валидного ядра: `d = distance(core.shape, shape).d + config.aspect · |log(aspect / max(0.05, core.aspect))|`; выбрать минимальное.
6. Если кандидатов нет или (`best.d > split` и число ядер этого вида `< max`): создать новую позу `pose = max(pose по concept+view) + 1`, `n=1`, `new=true`.
7. Иначе обновить лучшее ядро (`n+1`): точки — `round(mean_i + (shape[(i+shift+n)%n] - mean_i)/(n+1), 4)`; признаки — скользящее среднее по ключам (если ключа не было — `x`); `aspect` — скользящее среднее; `palette` — новая непустая или прежняя; `texture` — новая непустая или прежняя; `source` — новый; `new=false`.

Конфиг по умолчанию: `split=0.07`, `max=6`, `aspect=0.1`; `max` — целое `>=1`, остальные `>=0`.

### `cores`

Вход `{state, concept, poses?=4}`: ядра понятия сортируются по `view` (возр.), `n` (убыв.), `pose` (возр.); на каждый вид возвращается не более `poses` записей.

### `distance`

Вход `{shape_a, shape_b}` → `[d, shift]` для двух валидных форм.

## Выход

`ithink-shape-core/1`: `operation`, `result` (`{state,result}` для `learn`, `{state,cores}` для `cores`, `[d,shift]` для `distance`), `candidate_only` (`false` только для `distance`), `input_mutated=false`.

## Ошибки и ограничения

- Невалидное состояние/форма/конфиг/операция → `InvalidArgumentException`.
- Выбор вида не выполняется внутри этого класса — он передаётся явно; текстуры и палитры не интерпретируются.
- Усреднённые формы — кандидатные представления, не доказательство тождества и не 3D-реконструкция.
- Вход не мутируется; результат детерминирован.
