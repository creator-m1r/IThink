# Интерпретация визуальной сцены по явным таблицам правил

**Отдел:** OccipitalLobe (зрение/восприятие).  
**Код:** [`VisualSceneInterpreter.php`](../../../AGI_php/src/Brain/OccipitalLobe/VisualSceneInterpreter.php).  
**Процедура runtime:** `occipital.interpret_scene` версии `1.0.0`.  
**Источник переноса:** [`RitaSee.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/perception/RitaSee.php).  
**Тест:** `php AGI_php/tests/perception_fraction_transform_capabilities.php`.

## Назначение

Кандидатная интерпретация явных объектов сцены: форма, цвет и размерное слово выбираются **упорядоченными таблицами правил** по целочисленным признакам; при размере в миллиметрах подбирается типовой предмет по логарифмической ошибке с ограничением отношения сторон `2/3..1.5`. Связи фильтруются по существующим id объектов, флаг масштаба фиксируется явно. Изображения не декодируются, тождество не заявляется.

## Вход

- `scene`: `{objects: list<object>, relations?: list, scale?: {mmPerPx?: number|null}}`:
  - объект: `{id, aspect?, extent?, circularity?, convexity?, elongation?, symmetry?, corners?, holes?, share?, color?: {h,s,v}, size?: {w,h,unit}}`; значения по умолчанию как в источнике (`aspect=1`, `elongation=1`, остальные 0; `unit='px'`);
  - обрабатываются первые 40 объектов; объекты без `id` пропускаются;
  - `relations` фильтруются: остаются массивы, у которых `a` и `b` входят в id объектов.
- `shape_rules`, `color_rules`, `size_rules`: списки правил `{value, when: map<признак, условие>}`; признаки: `aspect`, `extent`, `circularity`, `convexity`, `elongation`, `corners`, `holes`, `symmetry`, `share`, `h`, `s`, `v`.
  - условие: скаляр (равенство) или `{op, value}`, `op ∈ {==, !=, >, >=, <, <=, in, not_in}`;
  - первое подходящее правило задаёт значение; если ни одно не подошло — значение из `defaults`.
- `defaults`: `{shape?, color?, size?}`; по умолчанию `shape='unknown'`, `color='none'`, `size='none'` (`none` превращается в `null` в результате).
- `typical_sizes`: список `{concept, length, width, height}` — целые `>=0`.
- `known_concepts`: необязательный список строк; если задан, типовые размеры вне списка пропускаются.
- `excluded_size_concepts`: список строк, исключаемых из подбора размера.

## Алгоритм

1. Проверить правила/типовые размеры/сцену.
2. Для каждого объекта (первые 40) вычислить признаки:
   `aspect=round(100·aspect)`, `extent=round(100·extent)`, `circularity=round(100·circularity)`, `convexity=round(100·convexity)`, `elongation=round(100·elongation)`, `symmetry=round(100·symmetry)`, `corners`, `holes`, `share=round(share)`, `h/s/v` (целые).
3. `shape = firstMatch(shape_rules, f, defaults.shape)`; `color = firstMatch(color_rules, f, defaults.color)`; `sizeWord = firstMatch(size_rules, f, defaults.size)`.
4. `w`, `h`, `unit` из `size`; если `unit === 'mm'`, вычислить `like(w,h)`:
   - `w<=0 || h<=0` → `null`;
   - `a=max(w,h)`, `b=min(w,h)`;
   - для каждого типового размера (в порядке входа), пропуская excluded/неизвестные: отсортировать `[length,width,height]` по убыванию; если вторая сторона `<=0` — пропустить; `ra=a/d0`, `rb=b/d1`; если `ra` или `rb` вне `[2/3, 1.5]` — пропустить; `err=|log(ra)|+|log(rb)|`; выбрать минимальный `err` (при равенстве остаётся первый).
5. Отфильтровать связи по id объектов.
6. `scale = (scene.scale.mmPerPx ?? null) !== null`.

## Выход

`ithink-visual-scene/1`: `status=VISUAL_INTERPRETATION_CANDIDATE_ONLY`, `objects` (`{id, shape, color, size_word, w, h, unit, share, like}`), `relations`, `scale`, `rule_counts`, `defaults`, `truth_verified=false`, `identity_claimed=false`, `input_mutated=false`.

## Ошибки и ограничения

- Неверные типы, неизвестный признак в правиле, неподдерживаемый оператор, отрицательные размеры/списки, нестроковый `unit` → `InvalidArgumentException`.
- Все названия классов и пороги — данные правил; в PHP только вычисление признаков и порядок.
- Результат — кандидатная интерпретация; он не подтверждает тождество и не является измерением.
- Вход не мутируется; результат детерминирован.
