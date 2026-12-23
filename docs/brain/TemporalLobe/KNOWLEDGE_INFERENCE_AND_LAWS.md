# Вывод знаний по правилам и сопоставление идей с законами

**Отдел:** TemporalLobe (вывод и классификация знаний).  
**Код:** [`KnowledgeInferenceEngine.php`](../../../AGI_php/src/Brain/TemporalLobe/KnowledgeInferenceEngine.php).  
**Процедура runtime:** `temporal.knowledge_infer` версии `1.0.0`.  
**Источник переноса:** [`RitaKnowInfer.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaKnowInfer.php) (части `run`, `calc`, `world`, `stem`, `wordsOf`).  
**Тест:** `php AGI_php/tests/expression_purpose_inference_dynamics_capabilities.php`.

## Назначение

Два чистых вывода по явным данным:
- `infer` — правила вида `cond`/`make` над свойствами и связями: `span` (продолжительность жизни без нулевого года), `century` (век по году рождения), `domain` (области по связям открытий/созданий); спорные свойства не дают вывода.
- `match_laws` — сопоставление идей с законами по названию, терминам (основам слов без двух последних букв, не короче трёх) и автору при неоднозначности; идеи помечаются `known/new`, связи `same_as` сохраняют правило.

## `infer`

Вход: `{derived_source?='infer', rules:list<{id,cond,make}>, props:list<{entity,attr,source?,y_from?}>, links?, sorts?, conflicts?}`.

- `cond`/`make` — строки пар `key=value` через `;`.
- `need` — список атрибутов из `cond.has` через `,`.
- Кандидаты-сущности:
  - при `cond.link` (rels через `|`) — уникальные `a` связей с этими `rel`, сортировка по строке;
  - иначе — уникальные `entity` свойств с `attr === need[0]` и `source !== derived_source`, сортировка.
- `have[id][attr]` — последнее по входу значение `y_from` свойств сущности с `source !== derived_source` (непустой год).
- Если какой-либо `need` отсутствует или атрибут в `conflicts` (`kind='prop'`) спорный — сущность пропускается.
- `calc`:
  - `span`: нужны `born`,`died`; при `died<born` → пусто; значение `died-born-(born<0 && died>0 ? 1 : 0)`, годы `[born,died]`;
  - `century`: нужен `born`; `ClaimConsistencyAnalyzer::century`/`centurySpan`; годы века;
  - `domain`: по связям сущности с `rel ∈ cond.link`, у которых `sort.item === link.b` и `axis='domain'`; сортировка по `value`, затем `b`; уникально по `value`; значение = `value`, ref = `b`, годы `null`.
- Каждое выведенное свойство: `{entity, attr: make.attr, value, ref, y_from, y_to, fact:-1, rule: rule.id, source: derived_source}`.

## `match_laws`

Вход: `{derived_source?='infer', rules:map<'by=name'|'by=terms'|'by=author', rule_id>, laws:list<{id,name,note?}>, ideas:list<{id,label,scope?,genus_labels?,authors?}>}`.

1. Законы: ключ — слова названия через пробел (с заменой `ё→е`, нижний регистр); одноимённые законы объединяются, сохраняя первый `id`; в `stems` добавляются основы всех слов названия и примечания. `stem(w)=mb_substr(w,0,max(3,len(w)-2))`.
2. Идея со `scope='concept'` → `sort {value:'known', basis:id, rule:'world.concept'}`, без ссылки и без увеличения `known_count`.
3. Иначе: `words` из `label`; `terms` — основы слов, не входящих в основы `genus_labels`; `authors` — основа последнего слова каждой метки автора.
4. Поиск:
   - `by=name` и точное нормализованное имя закона → соответствующий закон;
   - иначе `by=terms` и непустые `terms`: законы, содержащие все термины; если подходящих больше одного и есть `by=author` — фильтр по авторам и правило `by=author`, иначе `by=terms`; закон берётся только если он ровно один.
5. При совпадении: ссылка `{a:id, rel:'same_as', b:law.id, rule, source:derived_source}` и `known_count++`. `sort`: `{item:id, axis:'world', value:'known'|'new', basis:law.id|'', rule:rule|'law.none', source}`.

## Ошибки и ограничения

- Неверные типы/поля/правила → `InvalidArgumentException`.
- Производные записи и ссылки не сохраняются в память; входные данные не изменяются и не удаляются.
- Вывод зависит только от явных правил/свойств/связей; научная истинность не проверяется.
- Результат детерминирован.
