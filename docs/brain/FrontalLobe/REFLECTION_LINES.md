# Линии размышления о понятии

**Отдел:** FrontalLobe (порождение линий мысли).  
**Код:** [`ReflectionLineEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/ReflectionLineEngine.php).  
**Процедура runtime:** `frontal.reflect_lines` версии `1.0.0`.  
**Источник переноса:** [`RitaReflect.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaReflect.php).  
**Тест:** `php AGI_php/tests/abduction_reflection_teacher_hypothesis_capabilities.php`.

## Назначение

Детерминированно порождает утверждения-размышления о понятии по явному снимку знаний: суть, необходимости, результат, противоположность, причина/следствие, строение, слабое место, закон, примеры величин, цикл, место, аналогия, ценность и собственная мысль. Учитывает уже сказанные линии (`told`), ограничивает число линий и добавляет `reflect_ask` или `reflect_done`.

## Вход

- `operation`: `reflect` (по умолчанию) или `line`.
- `topic` — идентификатор понятия; `concepts` — карта `id → {head?, mods?}` (наличие `topic` определяет известность).
- Для `reflect`: `order` — список имён линий; `told` — список уже сказанных видов (`reflect_*`); `lines` — максимум новых линий (по умолчанию 1); `ring` (по умолчанию 2), `times` (0).
- Для `line`: `line` — имя одной линии.
- Снимок: `relations` (`{subj,rel,obj,qty?,n?}`), `essence` (`{concept,kind,note,n}`), `genera` (`map<concept,list<parent>>`), `events` (`{id,subj}`), `causal` (`{cause,effect}`), `decomposition_steps` (`{rel,items,qty}`), `weaknesses` (`{where,owner,genus,part,failure,note,addr}`), `laws` (`{id,name,note,terms}`), `constants`, `measures` (`{concept,param,title,num,den,unit}`), `place` (`map<concept,{spheres|sphere}>`), `self_concept`, `relation_order`.

## Линии

| Линия | Условие и результат |
|---|---|
| `essence` | Первая `essential`-строка темы (по `n`) → `reflect_essence` с `note` и `source_essence:<тема>#<n>`; иначе первые две рода темы, первая `essential`-строка рода → `reflect_essence_genus` (`status=derived`, доказательство `source_relation:<тема>|is_a|<род>` + эссенция рода). |
| `needs` / `opposite` | Объекты связей `needs` / `opposite_of` (первые 3) → `reflect_needs` / `reflect_opposite`; доказательство `source_relation:<тема>|<rel>|<obj>`. |
| `gives` | Объекты `gives` (первые 3); если пусто — `used_for` (первые 3) → `reflect_use` без доказательства. |
| `cause` | События темы (`subj=topic`) по порядку; при входящих `causal` → `whence` (`effect` + до 2 причин), доказательство для **всех** причин; иначе при исходящих → `effects` (до 2 следствий с `inv=true`), без доказательства. |
| `structure` | Первый шаг `decomposition_steps`; пропускается при `rel=made_of_any`; → `decomp_step` с `items` и `qty` по элементам (список выравнивается по индексу, карта — по ключу; `null → 1`). |
| `weak` | Первое слабое место → `weak_genus` (род и пустая часть) или `weak_main`; `count=[qty>1?2:1,1]`, `qty` — последняя связь `has_part owner→part`; доказательство `[addr]`. |
| `law` | Кандидаты — законы, содержащие тему в `terms`; сортировка по позиции термина и id; предпочитается закон без термина из `constants`; → `reflect_law` с остальными терминами, `note`, `name`, доказательство `source_law:<id>`. |
| `example` | Заголовок величины начинается с `head` темы, не более 2 слов, владелец непустой и его основа не встречается в словах заголовка; сортировка: простые владельцы без `mods` первыми (устойчиво), по одному на владельца, первые 2 → `reflect_example` с точным текстом дробей (`5/2 → 2,5`, `1/3 → 1/3`, `−5/2 → −2,5`) и доказательством `source_measure:<id>|<param>`. |
| `cycle` | `next` темы и предыдущий по `next` с сортировкой `n`, `subj`; → `reflect_cycle` / `reflect_cycle_prev`. |
| `place` | Первая сфера места темы; пропускается при пустой сфере или `obj:world`; → `world_place_pn` с `root=obj:world`. |
| `analogy` | Обход колец (`KnowledgeGraphRingTraversal`) от темы с связями `needs`,`gives`, исключая `opposite_of` и рода; → `reflect_analogy` (`status=derived`) с ближайшим кандидатом и до 2 общими объектами. |
| `value` | Ближайший по кольцам объект из `values` концепта `self_concept`; → `reflect_value` (`status=derived`) с путём и доказательством `rings:<путь через >`. |
| `thought` | Строки `essence` вида `thought` для темы; выбор `times % count`; → `reflect_thought` с `source_essence:<тема>#<n>`. |

## Поведение `reflect`

Если темы нет в `concepts` — `claims=[]`, `topic_known=false`. Иначе линии перебираются по `order`, пропускаются уже сказанные (`reflect_<line>` в `told`) и пустые; каждая полученная линия получает `values.line = reflect_<line>`. При достижении `lines` цикл прекращается. В конец добавляется `reflect_ask` (если есть новые линии) или единственный `reflect_done` (если новых нет). Возвращаются `claims`, `used_lines`, `topic_known`, строка `trace`.

## Ошибки и ограничения

- Некорректные типы, пустой `topic`, не-список `order`, отрицательные `ring`/`times`/`lines`, нулевой знаменатель величины → `InvalidArgumentException`.
- В коде нет словарей предметной области: линии, законы, величины, роли и порядок колец передаются явными данными.
- Снимок не изменяется; мировые запросы и запись в память не выполняются; утверждения сохраняют происхождение и статус, но не являются независимо проверенными фактами.
