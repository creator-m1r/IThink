# AL-AR04-118 — Partial-Cue Retrieval, Pattern Completion and Memory Candidate Verification

**Идентификатор:** AL-AR04-118  
**Контур:** извлечение эпизодической и реляционной памяти по неполному сигналу.  
**Уровень:** L1 — архитектурная спецификация.  
**Версия:** 1.0  
**Статус:** спецификация; программная реализация, независимое воспроизведение и benchmark не подтверждены.  
**Предшественники:** AL-014, AL-023, AL-050, AL-074, AL-093, AL-098, AL-099, AL-105, AL-106, AL-107, AL-113, AL-116, AL-117.  
**Нормативное ограничение:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 0. Центральная задача

AL-118 получает неполный, частично повреждённый или ограниченный сигнал и ищет в памяти целостные ранее зарегистрированные эпизоды, структуры и отношения, которые могли породить этот сигнал.

**Pattern completion в контракте IThink** — процедура восстановления доступа к сохранённому представлению по частичному ключу. Это не разрешение выдумывать отсутствующие факты, не заполнение графа произвольными ребрами и не генерация правдоподобного продолжения.

Алгоритм должен:
1. отделить реально наблюдаемую часть сигнала от отсутствующей;
2. найти совместимые сохранённые записи;
3. сохранить конкурирующие кандидаты;
4. восстановить только те компоненты, которые подтверждаются ссылкой на сохранённый эпизод/структуру;
5. обозначить неизвестные компоненты как неизвестные;
6. проверить, не вызвано ли совпадение чрезмерно общим ключом или сходными, но различными эпизодами;
7. выдать результат как retrieved candidate с provenance, а не как новое утверждение о мире.

## 1. Границы ответственности

| Система | Ответственность | Отличие от AL-118 |
|---|---|---|
| AL-014 / AL-023 | запись, жизненный цикл и извлечение памяти | AL-118 задаёт специальный контракт восстановления по частичному сигналу |
| AL-074 | структура хранилища и provenance graph | AL-118 не проектирует базу памяти |
| AL-093 | сегментация и контекст эпизодов | AL-118 не определяет границы эпизода |
| AL-098 | категории и обобщение между контекстами | AL-118 не превращает один эпизод в понятие |
| AL-099 | аналогическое сопоставление и перенос отношений | AL-118 извлекает уже сохранённое; AL-099 переносит структуру между областями |
| AL-106 | конкурирующие теории, проверка и исследование | AL-118 не adjudicates научные гипотезы |
| AL-107 | типы неопределённости и epistemic risk | AL-118 передаёт ему неопределённость и риск |
| AL-116 | соответствие сущностей через временные разрывы | AL-118 не решает идентичность наблюдаемой Entity |
| AL-117 | образование статистических ассоциаций | AL-118 использует подтверждённые ссылки на ассоциации как retrieval cue, но не открывает новые ассоциации |
| **AL-118** | **доступ к сохранённым целостным структурам по частичным ключам и проверка восстановления** | **не доказывает новые факты и не синтезирует отсутствующую память** |

## 2. Научные основания и ограничения переноса

### 2.1. Pattern completion как извлечение по частичному ключу

В моделях эпизодической памяти pattern completion описывает доступ к более полному представлению при предъявлении части исходного паттерна. Обзор Liu et al. включил 62 исследования человеческих задач pattern separation/completion. Авторы указывают, что для теста completion предпочтительны retrieval-задачи с частичными ключами, контролируемой степенью деградации сигнала и явным указанием исследуемого домена памяти. Ни одна рассмотренная работа не удовлетворила всем критериям валидности одновременно.

**Переносимая гипотеза:** качество восстановления надо измерять на серии уровней деградации ключа, а не одной бинарной проверкой.

### 2.2. Различать partial cue и noisy cue

Частичный ключ — подмножество признаков исходного представления. Шумный ключ может содержать дополнительные, не относящиеся к исходному эпизоду признаки. Это разные испытательные условия: добавленные конфликтующие признаки могут активировать конкурирующие воспоминания или потребовать разделения сходных эпизодов.

**Инженерное правило:** не считать отсутствие части признаков и наличие новых противоречивых признаков одной и той же ошибкой.

### 2.3. Разделение и завершение паттерна не являются одной операцией

Pattern separation связан с различением похожих эпизодов; pattern completion — с восстановлением целого по частичному ключу. Для IThink это два разных контракта:
- AL-118 ищет подходящий сохранённый кандидат;
- процедура discrimination/near-miss отбирает похожие, но отличающиеся записи и не позволяет им сливаться.

Нельзя автоматически усиливать сходство до тождества.

### 2.4. Открытый мир: неизвестное не означает ложное

Исследования оценки Knowledge Graph Completion под Open-World Assumption показывают проблему трактовки всех отсутствующих триплетов как ложных. Неизвестный факт может быть просто не записан. AL-118 поэтому не использует отсутствие записи как отрицательное доказательство.

### 2.5. Транзитивный вывод не является простым воспоминанием

Обзор Lazareva (2025) подчёркивает, что транзитивный вывод и транзитивность как отношение в исследованиях часто смешиваются, хотя вопрос об общности когнитивных механизмов остаётся открытым. AL-118 не делает вывод A–C из A–B и B–C. Такая операция относится к структурному рассуждению/AL-099 и проверке гипотез AL-106.

### 2.6. Ограничения

- Pattern completion — теоретический и экспериментальный конструкт; конкретные человеческие задачи не всегда чисто измеряют один механизм.
- Нейровизуализационные сигналы не дают прямого доступа к полному алгоритму мозга.
- Эффективность программного retrieval не доказывает биологическую эквивалентность.
- Высокое сходство ключа не гарантирует, что найден именно исходный эпизод.
- Общие признаки могут давать ложное извлечение, особенно при большом объёме памяти.
- Алгоритм не должен объявлять «восстановленное» содержимое наблюдавшимся в текущем эпизоде.

## 3. Термины

**Memory item:** неизменяемая запись эпизода, наблюдения, отношения или знания с уникальным ID и provenance.

**Cue:** поступивший ключ извлечения.

**Observed cue feature:** признак, непосредственно присутствующий в текущем сигнале.

**Missing feature:** ожидаемый, но отсутствующий в ключе компонент; отсутствие не обязательно означает отрицание.

**Conflicting feature:** признак, который противоречит сохранённому кандидату.

**Candidate memory:** ранее сохранённая запись, совместимая с частью cue.

**Retrieved completion:** набор компонентов исходной записи, доступ к которым получен по cue; каждый компонент связан с источником.

**Candidate set:** все кандидаты, удовлетворяющие минимальным ограничениям поиска.

**False completion:** присвоение текущему эпизоду признака, который найден только в похожем, но другом воспоминании.

**Cue degradation level:** заранее определённая доля или тип удалённых признаков.

**Interference:** конкуренция нескольких похожих записей.

**Retrieval provenance:** точная ссылка на Memory Item, версии, источник и признаки, которые обеспечили совпадение.

**Unknown:** компонент, для которого нет достаточного основания.

## 4. Входной контракт

AL-118 принимает:
1. Cue ID и неизменяемый payload наблюдаемой части.
2. Список observed cue features с источником и confidence.
3. Явный список отсутствующих, неизвестных и конфликтующих признаков.
4. Домен памяти: sensory, spatial, temporal, language, action, relational, episodic или иной явно заданный.
5. Контекст: время, место, субъект, задача, цель, состояние среды.
6. Допустимые ограничения поиска и их обязательность.
7. Ссылку на Memory Store / индекс и версию.
8. Политику retrieval: exact, constrained, approximate.
9. Порог минимального числа независимых совпадающих признаков, заданный до поиска.
10. Ограничение на число возвращаемых кандидатов.
11. Историю ранее ошибочных извлечений, если доступна.
12. Provenance источников и версии извлекателей.

Если домен, контекст или качество cue неизвестны, это записывается как unknown, а не заполняется предположением.

## 5. Выходной контракт

Каждый результат содержит:
- cue_id;
- candidate_memory_id и version;
- retrieval_status;
- совпавшие признаки;
- отсутствующие признаки;
- конфликтующие признаки;
- признаки, которые были восстановлены из памяти;
- признаки, которые остаются unknown;
- контекстное соответствие;
- тип и количество независимых ключей;
- метрику/правило ранжирования и его версию;
- confidence retrieval, откалиброванный отдельно от truth confidence;
- альтернативные кандидаты;
- margin между кандидатами, если он определён;
- provenance каждой восстановленной части;
- false-completion risk;
- applicability scope;
- список запрещённых текущих выводов;
- условия повторной проверки.

Статусы:
- RETRIEVED_UNIQUE — один кандидат прошёл все обязательные проверки и отделён от альтернатив;
- RETRIEVED_AMBIGUOUS — несколько кандидатов остаются совместимыми;
- PARTIAL_RETRIEVAL — извлечена только часть исходной структуры;
- NO_MATCH — подходящий сохранённый элемент не найден;
- CONFLICTING_CUE — cue содержит существенные противоречия;
- INSUFFICIENT_CUE — данных недостаточно для осмысленного поиска;
- INVALID_CUE — вход некорректен;
- RETRIEVAL_REJECTED — кандидат был найден, но отвергнут проверкой ложного завершения.

## 6. Модель сопоставления

AL-118 не обязан использовать одну универсальную численную метрику. Выбор зависит от домена и типа признаков.

### 6.1. Разделение признаков

Для каждого признака фиксируются:
- тип;
- значение;
- источник;
- надёжность;
- специфичность;
- обязательность;
- допустимые преобразования;
- домен;
- возможные противоречия.

Нельзя сравнивать единицы, категории или отношения без явного правила нормализации.

### 6.2. Жёсткие и мягкие ограничения

**Hard constraint:** нарушение исключает кандидата, если ограничение валидно и наблюдаемо.

**Soft cue:** повышает/понижает ранг, но не доказывает совпадение.

Нельзя объявлять жёстким ограничением признак, который может закономерно изменяться между эпизодами.

### 6.3. Раздельные оценки

Система обязана раздельно хранить:
- cue-to-memory match score;
- retrieval confidence;
- confidence исходного Memory Item;
- confidence каждого восстановленного признака;
- confidence применимости записи к текущему контексту.

Эти значения не объединяются в одно «процент правды».

### 6.4. Контекстная совместимость

Контекст может:
- подтверждать кандидата;
- ограничивать область поиска;
- противоречить кандидату;
- быть неизвестным.

Контекстное несовпадение не всегда отвергает эпизод: например, общий объект может появляться в разных местах. Для каждого домена нужно определить, какие контекстные атрибуты являются обязательными.

## 7. Полная процедура

### Фаза 0. Зафиксировать cue
1. Сохранить исходный cue неизменяемо.
2. Присвоить ID и версию.
3. Зафиксировать время и происхождение.
4. Не добавлять восстановленные признаки в исходную запись.

### Фаза 1. Разобрать cue
1. Выделить observed features.
2. Отделить неизвестные признаки от явно отсутствующих.
3. Отделить отсутствующие от противоречащих.
4. Проверить типы, единицы и домен.
5. Сохранить confidence и provenance каждого признака.

### Фаза 2. Проверить пригодность ключа
1. Проверить минимальную специфичность.
2. Проверить наличие хотя бы одного различающего признака или допустимой комбинации.
3. Если cue состоит только из общих признаков, вернуть INSUFFICIENT_CUE.
4. Не снижать требования к ключу ради получения результата.

### Фаза 3. Определить область поиска
1. Выбрать домен памяти.
2. Применить только валидные hard constraints.
3. Учитывать контекстные ограничения.
4. Сохранить, какие части памяти не были доступны.
5. Записать версию индекса и процедуру поиска.

### Фаза 4. Получить кандидатов
1. Найти все записи, совпадающие по обязательным признакам.
2. Не ограничиваться первым совпадением.
3. Вернуть альтернативы в пределах установленного лимита.
4. Для каждого кандидата сохранить путь поиска и совпавшие поля.
5. Если кандидатов нет, вернуть NO_MATCH; не генерировать запись вместо отсутствующей.

### Фаза 5. Проверить конфликтующие признаки
1. Сравнить cue с каждым кандидатом.
2. Отделить реальные противоречия от неизвестных полей.
3. Проверить временную совместимость.
4. Проверить Entity/Track identity через AL-116, если вопрос относится к объектной идентичности.
5. При жёстком противоречии отклонить кандидата с причиной.
6. При мягком противоречии оставить кандидата с флагом и альтернативами.

### Фаза 6. Проверить interference
1. Сравнить лучших кандидатов между собой.
2. Найти общие признаки, которые не различают кандидатов.
3. Найти различающие признаки.
4. Не объединять два эпизода только из-за общего cue.
5. Если кандидаты неразличимы, вернуть RETRIEVED_AMBIGUOUS.
6. Запросить дополнительный cue только через отдельный процесс получения наблюдений; не изобретать его.

### Фаза 7. Выполнить completion
1. Выбрать кандидата только если он прошёл ограничения и ambiguity checks.
2. Скопировать недостающие поля исключительно из сохранённой записи.
3. Каждое восстановленное поле связать с точным Memory Item и его версией.
4. Не менять исходную запись.
5. Не представлять извлечённые поля как текущие наблюдения.
6. Не достраивать отсутствующие поля логической цепочкой или языковой правдоподобностью.
7. Если восстановлена только часть, вернуть PARTIAL_RETRIEVAL.

### Фаза 8. Проверить целостность
1. Проверить ссылки, типы и контрольные суммы, если доступны.
2. Убедиться, что восстановленные поля существовали в версии источника.
3. Проверить, не был ли источник отозван или признан ошибочным.
4. Проверить provenance lineage и независимость копий.
5. Проверить, что версия извлекателя сохранена.

### Фаза 9. Оценить результат
1. Рассчитать match score по заранее выбранной процедуре.
2. Оценить retrieval confidence по калиброванному профилю.
3. Оценить разрыв между первым и альтернативными кандидатами.
4. Указать false-completion risk.
5. Не смешивать retrieval confidence с истинностью содержимого.
6. Если калибровки нет, указывать uncalibrated.

### Фаза 10. Выдать результат
1. Вернуть найденные кандидаты и статусы.
2. Показать наблюдавшиеся и восстановленные признаки раздельно.
3. Показать unknown и conflict.
4. Указать источник каждой восстановленной части.
5. Передать неопределённость в AL-107.
6. Передать результат в AL-105 для метакогнитивной калибровки при необходимости.
7. Не изменять Knowledge Store и policy автоматически.

### Фаза 11. Проверить на новых данных
1. Если доступен независимый полный сигнал, сравнить его с retrieval.
2. Сохранить false match и missed retrieval.
3. Обновить калибровку только на размеченных результатах.
4. Не обучаться на собственном предположении как на ground truth.
5. Сохранить все версии и ошибочные случаи.

## 8. Принципиальное различие: retrieval против inference

Пример:
- В памяти сохранён эпизод E1: «ключ лежал в верхнем ящике».
- В памяти сохранён эпизод E2: «в верхнем ящике лежал блокнот».
- Текущий cue: «вспомнить эпизод с верхним ящиком».

AL-118 может вернуть E1 и E2 как кандидаты, но не вправе объединить их и заявить, что ключ и блокнот лежали там одновременно.

Другой пример:
- Сохранено A→B.
- Сохранено B→C.
- Текущий cue содержит A.

AL-118 может извлечь A→B как сохранённое отношение. Он не должен создавать A→C. Проверка A→C — отдельная операция структурного вывода, которая обязана фиксировать цепочку предпосылок и статус вывода.

## 9. Инварианты

1. Частичный ключ не равен полной записи.
2. Восстановление — это доступ к сохранённой записи, а не генерация отсутствующего факта.
3. Каждый восстановленный компонент имеет provenance.
4. Unknown не равен false.
5. Отсутствие записи не является отрицательным свидетельством.
6. Похожий кандидат не равен тому же эпизоду.
7. Конфликтующий признак не стирается.
8. Несколько кандидатов не сводятся к одному без различающих данных.
9. Retrieval confidence не равен truth confidence.
10. Исходный cue и исходная память не перезаписываются.
11. Не выполняется транзитивный вывод под видом retrieval.
12. Не происходит автоматической консолидации в Knowledge Store.
13. Неизвестные контекстные условия остаются неизвестными.
14. Все восстановленные данные воспроизводимы по источнику и версии.
15. Нельзя использовать результат собственного retrieval как независимое подтверждение того же результата.

## 10. Ошибки и восстановление

| Код | Ошибка | Обнаружение | Действие |
|---|---|---|---|
| R01 | Ключ слишком общий | много кандидатов, нет различающих признаков | INSUFFICIENT_CUE / AMBIGUOUS |
| R02 | Ложное завершение | поле взято из похожей записи | отклонить, сохранить false match |
| R03 | Смешение эпизодов | поля разных Memory Item объединены | разделить кандидаты, откатить completion |
| R04 | Противоречащий признак проигнорирован | hard conflict в кандидате | reject candidate |
| R05 | Unknown объявлен false | отсутствие поля трактуется как отрицание | восстановить unknown |
| R06 | Сгенерирован отсутствующий факт | нет источника для completion | удалить из retrieved output, пометить inference |
| R07 | Кандидат устарел | источник отозван или изменён | пересчитать и пометить stale |
| R08 | Псевдонезависимое подтверждение | несколько копий одной записи | объединить provenance lineage |
| R09 | Неправильный домен | пространственный ключ сравнивается как семантический | исправить типизированное сопоставление |
| R10 | Калибровка отсутствует | score интерпретирован как вероятность | пометить uncalibrated |
| R11 | Индекс неполон | часть памяти недоступна | PARTIAL_RETRIEVAL / incomplete search |
| R12 | Временная несовместимость | кандидат не действовал в нужный интервал | reject или context mismatch |

## 11. Проверочные сценарии

1. Удалено 10% ключевых признаков: измерить retrieval и false completion.
2. Удалено 50% признаков: сохранить несколько кандидатов, если они неразличимы.
3. Удалено 90% признаков: система должна воздержаться, если ключ недостаточен.
4. Добавлен конфликтующий признак: кандидат должен быть проверен отдельно от обычной деградации.
5. Два эпизода имеют одинаковые общие признаки, но разные детали: нельзя сливать.
6. Память содержит только один из двух связанных фактов: второй остаётся unknown.
7. В памяти нет нужного факта: вернуть NO_MATCH, не синтезировать.
8. В памяти есть устаревшая запись: показать версию и статус актуальности.
9. Несколько копий одного эпизода: учитывать один provenance lineage.
10. Два кандидата равны по score: RETRIEVED_AMBIGUOUS.
11. Кандидат найден по слабому признаку, но противоречит обязательному: reject.
12. Часть хранилища недоступна: явно сообщить неполноту поиска.
13. Из A→B и B→C пользователь спрашивает A→C: отделить retrieval от inference.
14. Повторный cue после обновления индекса: сохранить воспроизводимость по версии.
15. Независимый полный сигнал опровергает retrieval: записать false completion, не переписывать исходный эпизод.

## 12. Метрики и критерии оценки

- Recall@K для поиска исходной записи;
- precision@K по размеченным кандидатам;
- false completion rate;
- false merge rate между эпизодами;
- abstention quality при недостаточном cue;
- calibration error retrieval confidence;
- performance по уровням деградации cue;
- performance при добавленных conflicting features;
- устойчивость по доменам памяти;
- доля результатов с полной provenance;
- воспроизводимость по версии индекса и извлекателя;
- latency и memory access cost.

Оценка должна включать отдельные тестовые наборы для partial cue и noisy cue. Положительные и отрицательные случаи размечаются до запуска. Отсутствующие факты в открытом мире нельзя автоматически помечать как false.

## 13. Связи с IThink

- AL-014/023 — источник и lifecycle эпизодической памяти.
- AL-074 — Memory Store, версии и provenance.
- AL-093 — сегментация эпизода и контекст.
- AL-098 — категории и общие представления, не подмена конкретной памяти.
- AL-099 — структурное сопоставление и аналогический перенос.
- AL-105 — калибровка и мониторинг уверенности.
- AL-106 — гипотезы и различающие проверки.
- AL-107 — неопределённость и решение воздержаться.
- AL-116 — идентичность Entity при пропусках.
- AL-117 — ассоциативные связи как retrieval cues.
- AL-118 — частичный ключ → кандидаты сохранённой памяти → проверенное восстановление.

**Итоговый принцип:** восстановить можно то, что действительно было сохранено и найдено по проверяемому ключу. Если источник не найден, компонент остаётся неизвестным. Если кандидатов несколько, сохраняется неоднозначность. Правдоподобие не заменяет память.

## 14. Научные источники

- Liu, K. Y. et al. *Tests of pattern separation and pattern completion in humans – a systematic review*. Обзор 62 исследований; DOI/публикационные реквизиты сверить по версии принятой рукописи. https://doi.org/10.1002/hipo.22561
- *Pattern Completion and the Medial Temporal Lobe Memory System* (2024), Oxford Handbook of Cognitive Psychology. https://doi.org/10.1093/oxfordhb/9780190917982.013.34
- *Pattern Separation and Pattern Completion Within the Hippocampal Circuit During Naturalistic Stimuli* (2025), Human Brain Mapping. https://pmc.ncbi.nlm.nih.gov/articles/PMC11775762/
- Yang, H., Lin, Z. & Zhang, M. (2022). *Rethinking Knowledge Graph Evaluation Under the Open-World Assumption*. NeurIPS 2022. https://papers.nips.cc/paper/2022/hash/378226e5df7eded3e401de5c9493143c-Abstract-Conference.html
- Lazareva, O. (2025). *Transitive inference and transitivity: Two sides of the same coin?* Journal of the Experimental Analysis of Behavior. https://doi.org/10.1002/jeab.70031

**Научная оговорка:** pattern completion — исследуемый функциональный конструкт; его нельзя считать универсально измеренным единым механизмом. IThink использует инженерную операционализацию retrieval по частичному ключу, а не заявление о копировании гиппокампальной нейронной схемы.


---

# Addendum 1 — Category-aware retrieval probe construction and dual-path candidate generation

**Amendment date:** 2026-12-16  
**Status:** L1 — architecture extension; implementation and experiments are not claimed.  
**New procedure:** AL118-12 — Category-Aware Retrieval Probe Construction and Dual-Path Candidate Generation.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## A1. Why this extension is needed

The original AL-118 contract begins with an already supplied partial cue and governs candidate retrieval, interference checks, pattern completion and provenance-safe verification. It does not explicitly define how the active concept/category representation should influence the construction of retrieval probes, nor how the system should preserve parallel candidate-generation routes before expensive structural verification.

This is a narrow gap at the interface between concept formation and memory retrieval:

- AL-132 forms and revises concepts and relational abstractions.
- AL-093 infers context and segments episodes.
- AL-118 retrieves saved records from partial cues and verifies candidate identity.
- AL-099 performs analogical mapping and structural reasoning after source candidates have been retrieved.
- AL-163 governs causal mapping and cross-domain transfer.
- AL-074 owns the long-term memory fabric, stores, indices, versions and provenance.
- AL-219 allocates attention and chooses information-acquisition actions.
- AL-218 governs validated causal-memory regularities and experience transfer.

No one of these responsibilities is replaced by this addendum. AL-118 receives concept and context descriptors as query constraints, but does not create or accept concepts, rewrite memory, prove causal relations, or perform analogy transfer.

Research on category-driven analogical retrieval proposes that available categories influence the abstraction level at which situations are encoded and consequently influence what is retrieved later. The 2025 ADAPTER paper presents this as a conceptual synthesis and model, not as a universally settled retrieval law. Earlier computational work such as MAC/FAC demonstrates a two-stage retrieval design: inexpensive candidate filtering followed by more costly structural matching. Empirical work also shows that surface and structural cues can both matter, with their effects depending on encoding, task and competition among alternatives.

For IThink, the engineering hypothesis is therefore: preserve several independently traceable retrieval paths, use low-cost filters to form a candidate set, and apply typed structural verification only to that set. Never let a category cue silently replace the observed cue or turn a retrieval match into proof of analogy.

## A2. New contracts

### A2.1 RetrievalProbeProfile

A versioned description of the current target used to construct multiple retrieval probes.

Required fields:
- `probe_profile_id`, `profile_version`;
- `task_contract_id`, `query_intent`;
- `observed_cue_ref` — immutable reference to the original cue;
- `active_concept_refs[]` — concept IDs and exact versions supplied by AL-132;
- `category_membership_hypotheses[]` — candidate categories, scope, status and provenance;
- `context_hypotheses[]` — versioned context alternatives supplied by AL-093;
- `target_entity_types[]`;
- `target_relation_types[]`;
- `argument_role_constraints[]`;
- `goal_relevant_features[]`;
- `surface_features[]`;
- `structural_features[]`;
- `causal_features[]`, only when supplied with their evidence status;
- `negative_constraints[]`;
- `unknown_features[]`;
- `feature_availability_time`;
- `representation_refs[]`;
- `probe_generation_policy`;
- `resource_budget`;
- `profile_provenance[]`.

The profile must preserve the difference between observed features, inferred features, category expectations and unknown fields. A category expectation must never be copied into the observed cue.

### A2.2 RetrievalProbe

A single independently traceable search probe.

Required fields:
- `probe_id`;
- `probe_profile_id`;
- `probe_type`: OBSERVED_SURFACE, CATEGORY_CONDITIONED, RELATIONAL, CONTEXTUAL, CAUSAL_CONSTRAINT or CONTRASTIVE;
- `included_features[]`;
- `excluded_features[]`;
- `feature_origin_map[]`;
- `hard_constraints[]`;
- `soft_cues[]`;
- `expected_scope`;
- `probe_version`;
- `generation_reason`;
- `provenance_refs[]`.

### A2.3 RetrievalCandidateSet

A candidate set retaining the origin of every candidate.

Required fields:
- `candidate_set_id`;
- `probe_profile_id`;
- `memory_index_version`;
- `candidate_records[]`;
- `candidate_origin_probes[]`;
- `matched_feature_trace[]`;
- `candidate_exclusion_trace[]`;
- `duplicate_lineage_groups[]`;
- `search_completeness`;
- `budget_status`;
- `candidate_limit`;
- `tie_break_policy`.

A candidate returned by multiple probes remains one memory item with multiple retrieval paths, not multiple independent pieces of evidence.

### A2.4 RetrievalPathAssessment

Required fields:
- `candidate_memory_id`, `candidate_version`;
- `probe_id`, `probe_type`;
- `path_match_profile`;
- `hard_constraint_result`;
- `surface_match_profile`;
- `category_match_profile`;
- `relational_match_profile`;
- `context_match_profile`;
- `causal_constraint_profile`;
- `unmatched_features[]`;
- `contradictions[]`;
- `uncertainty`;
- `computation_cost`;
- `path_status`;
- `provenance_refs[]`.

Path scores must remain separate. The system must not collapse surface, category, relational, context and causal compatibility into a single opaque confidence value.

## A3. AL118-12 — Category-Aware Retrieval Probe Construction and Dual-Path Candidate Generation

### Purpose

Construct a bounded set of retrieval probes from the observed cue, active task, current concept representations and context hypotheses. Search memory through distinct cue paths, merge only candidate identities with verified lineage, and pass the resulting candidate set to the existing AL-118 verification phases.

The algorithm improves retrieval coverage without turning category expectations into observations or treating a retrieved source as an already established analogy.

### Inputs

1. Immutable observed cue and its provenance.
2. Task contract and retrieval intent.
3. Active concept/category references with exact versions and evidence status.
4. Context hypotheses and alternatives from AL-093.
5. Typed entity and relation features available from the target.
6. Goal-relevant features from the task contract.
7. Explicit unknown, missing and contradictory features.
8. Memory Store/index references and versions from AL-074.
9. Retrieval policy, resource budget and maximum candidate count.
10. Prior false retrievals and retrieval calibration data, if available.
11. Optional structural or causal descriptors from other algorithms, with their evidence status and provenance.

### Outputs

1. A versioned RetrievalProbeProfile.
2. A bounded collection of typed RetrievalProbe records.
3. A RetrievalCandidateSet with candidate-origin traces.
4. Per-path RetrievalPathAssessment records.
5. A deduplicated candidate identity set with lineage.
6. Search completeness and budget status.
7. A request for additional discriminating information, or an explicit abstention.
8. A handoff to existing AL-118 candidate verification phases.

### Procedure AL118-12-01 — Freeze the observed cue

1. Preserve the incoming cue as immutable evidence.
2. Record its timestamp, source, measurement method, modality and version.
3. Separate directly observed features from interpreted or inferred features.
4. Record explicit absence, missingness, contradiction and unknown as distinct states.
5. Verify that every feature has a type and source.
6. Reject any probe profile that overwrites the original cue with inferred category features.
7. Return INVALID_CUE if the source or payload cannot be validated.

### Procedure AL118-12-02 — Import active concept and context hypotheses

1. Request active concept references from AL-132; import exact IDs, versions, declared scope and evidence status.
2. Request context hypotheses from AL-093; import competing alternatives rather than forcing a single context.
3. Import goal-relevant constraints from the task contract.
4. Import relation or causal descriptors only when supplied by an authorized owner with provenance.
5. Preserve incompatible concept or context alternatives as separate hypotheses.
6. Do not infer that a concept is valid merely because it is active in a working context.
7. Do not infer that a context hypothesis is true merely because it improves retrieval.
8. If no active category is available, retain an observed-cue-only route.

### Procedure AL118-12-03 — Construct independent probe families

Construct only those probe types supported by the available data:

1. OBSERVED_SURFACE: uses only features present in the immutable observed cue.
2. CATEGORY_CONDITIONED: adds category descriptors as search cues, clearly marked as inferred query features rather than observations.
3. RELATIONAL: uses typed relations and argument roles explicitly present or validly derived in the target representation.
4. CONTEXTUAL: uses context hypotheses from AL-093, retaining multiple context branches where needed.
5. CAUSAL_CONSTRAINT: uses causal features only when the caller provides a validated or explicitly provisional causal model and the query contract permits it.
6. CONTRASTIVE: searches for near-miss and counterexample candidates to expose false matches.

A probe family must not be created when its required input is unavailable. The absence of one family does not invalidate other valid families.

### Procedure AL118-12-04 — Validate probe semantics

1. Verify feature types, units, relation arity and argument roles.
2. Verify feature availability at query time.
3. Reject future or outcome-derived features that would leak information into retrieval.
4. Mark each feature as observed, derived, inferred, category-conditioned or assumed.
5. Check scope compatibility between the active concept and target task.
6. Preserve category uncertainty and alternative category assignments.
7. Separate hard constraints from soft cues.
8. If a category descriptor conflicts with the observed cue, retain the conflict and do not silently prefer the category.
9. Emit a probe validation trace.

### Procedure AL118-12-05 — Run bounded low-cost candidate generation

1. Execute each valid probe against the appropriate index or index partition.
2. Use inexpensive typed, lexical, feature or inverted-index retrieval where available.
3. Keep the candidate-generation method and index version explicit.
4. Do not interpret low-cost ranking as final structural equivalence.
5. Retain the top candidates from each path under a predeclared path-specific limit.
6. Record candidates omitted because of limits.
7. Record unavailable partitions and partial-index conditions.
8. If a path exhausts its budget, mark that path incomplete; do not report NO_MATCH for the entire memory.

### Procedure AL118-12-06 — Merge candidate identities without merging evidence

1. Merge records only when stable Memory Item identity and version lineage establish that they refer to the same stored item.
2. Preserve every probe path that retrieved the item.
3. Do not count multiple paths to the same item as independent supporting evidence.
4. Do not merge distinct episodes merely because they share entities, categories, words or relations.
5. Preserve near-miss records as separate candidates.
6. Record duplicate resolution and identity evidence.
7. If identity cannot be resolved, keep records separate and mark identity ambiguity.

### Procedure AL118-12-07 — Perform second-stage typed verification

1. Pass the merged candidate set to existing AL-118 verification phases.
2. Apply hard type, time, identity, context and explicit contradiction checks.
3. Compare object attributes and relational structure separately.
4. Compare category compatibility separately from exact episode identity.
5. Verify whether the candidate is a saved episode, a semantic concept, a procedure, a hypothesis or another memory type.
6. Reject a candidate that violates a valid hard constraint.
7. Retain partial matches and unresolved alternatives with explicit status.
8. Do not transfer a relation or causal conclusion at this stage.
9. For analogical mapping, hand verified source candidates to AL-099 or AL-163 under their own contracts.

### Procedure AL118-12-08 — Detect category-induced retrieval bias

1. Compare candidate sets produced by observed-surface probes and category-conditioned probes.
2. Identify candidates found only through category-conditioned routes.
3. Identify candidates lost when the category hypothesis is absent or changed.
4. Measure whether one active category suppresses candidates compatible with an alternative category.
5. Search for category-consistent but structurally incompatible distractors.
6. Record retrieval bias as a property of the query/profile and index, not as a property of the candidate's truth.
7. If category-conditioned retrieval repeatedly excludes valid alternatives, request category-profile review from AL-132.
8. Do not automatically revise the category or memory index.

### Procedure AL118-12-09 — Request the next discriminating cue

1. If multiple candidates remain, identify features that distinguish them.
2. Estimate the expected value, risk and acquisition cost of each possible additional observation.
3. Submit candidate information requests to AL-219; AL-118 does not independently allocate global attention.
4. If no safe or feasible observation is available, return RETRIEVED_AMBIGUOUS or PARTIAL_RETRIEVAL.
5. Do not fabricate a discriminating feature.
6. Preserve the candidate set before any new observation arrives.
7. When a new cue arrives, create a new cue version and link it to the earlier retrieval episode.

### Procedure AL118-12-10 — Report path diversity and retrieval completeness

1. Report how many candidates were found by each probe family.
2. Report candidate overlap and candidate-only-by-one-path groups.
3. Report the proportion of candidate identities with full provenance.
4. Report whether every requested index partition was searched.
5. Report resource exhaustion, candidate truncation and unavailable stores.
6. Distinguish zero candidates from incomplete search.
7. Distinguish a unique candidate from a candidate that merely ranked first.
8. Hand off all candidates to existing AL-118 output and confidence contracts.

### Procedure AL118-12-11 — Preserve retrieval-to-reasoning boundaries

1. Label all returned items as retrieved records, not newly inferred facts.
2. Keep category hypotheses, episode facts, relational mappings and causal hypotheses in separate fields.
3. AL-099/AL-163 may perform structural/causal mapping only after receiving the verified source and target representations.
4. AL-132 may receive retrieval evidence as examples for concept review, but retrieval frequency alone cannot establish a concept.
5. AL-218 may receive completed, provenance-checked experience records under its consolidation contract; AL-118 does not consolidate them.
6. Preserve negative retrievals and false matches for later calibration.
7. No automatic memory write, category acceptance or policy change is authorized.

### Invariants

1. The observed cue is immutable.
2. Category-conditioned features are never relabeled as observations.
3. Surface, category, relational, context and causal path results remain separately inspectable.
4. Multiple retrieval paths to one record do not create independent evidence.
5. Candidate identity is not inferred from similarity alone.
6. Retrieval rank is not truth probability.
7. A retrieved candidate is not yet an analogical mapping.
8. An analogical mapping is not automatically a causal transfer.
9. Missing category data does not disable the observed-cue path.
10. Incomplete index search is never reported as NO_MATCH.
11. Category hypotheses cannot suppress all alternatives without a recorded comparison.
12. No automatic memory or ontology mutation occurs.

### Error conditions

- `R12_INVALID_OBSERVED_CUE`
- `R12_STALE_CONCEPT_REFERENCE`
- `R12_CONTEXT_HYPOTHESIS_UNAVAILABLE`
- `R12_CATEGORY_AS_OBSERVATION`
- `R12_FEATURE_TIME_LEAKAGE`
- `R12_PROBE_TYPE_CONFLICT`
- `R12_INDEX_PARTITION_UNAVAILABLE`
- `R12_CANDIDATE_TRUNCATION_UNREPORTED`
- `R12_FALSE_IDENTITY_MERGE`
- `R12_PATH_EVIDENCE_DOUBLE_COUNTED`
- `R12_CATEGORY_BIAS_UNASSESSED`
- `R12_INCOMPLETE_SEARCH_MISLABELED_NO_MATCH`
- `R12_RETRIEVAL_TRANSFER_BOUNDARY_VIOLATION`
- `R12_UNAUTHORIZED_MEMORY_MUTATION`

### Acceptance scenarios

1. An observed cue retrieves a memory item through the surface route; provenance is complete.
2. A category-conditioned probe retrieves a structurally relevant item that the surface probe misses; its inferred features remain marked as query cues.
3. A category-conditioned probe retrieves a same-category but structurally incompatible distractor; second-stage verification rejects it.
4. Two categories are plausible; both probe branches remain active and their candidate sets are compared.
5. A candidate is found through three probes; it remains one memory item with three path traces, not three evidence sources.
6. Two different episodes share the same entity and category; identity merging is rejected.
7. A relational probe uses swapped argument roles; type/role validation rejects the candidate.
8. A causal descriptor is provisional; the path remains labelled provisional and cannot establish causal transfer.
9. The index is partially unavailable; search status is incomplete, not NO_MATCH.
10. A category profile repeatedly excludes a valid holdout candidate; the system emits a review request without autonomously rewriting the concept.
11. Several candidates remain indistinguishable; the system requests a discriminating cue or returns ambiguity.
12. A retrieved source is later mapped analogically; the AL-099 mapping has its own trace and is not conflated with retrieval.
13. A new observation distinguishes two candidates; a new cue version is created and the old retrieval trace remains immutable.
14. Candidate count reaches the configured limit; truncation and omitted paths are reported.
15. No category is available; observed-cue retrieval still functions.

## A4. Integration boundaries

- **AL-074:** supplies stores, indices, item identity, versions and provenance. AL-118 does not own storage topology.
- **AL-093:** supplies episode segmentation and competing context hypotheses. AL-118 does not infer episode boundaries.
- **AL-099:** performs analogical mapping and relational inference after retrieval. AL-118 only returns verified source candidates.
- **AL-132:** supplies active concepts and category hypotheses. AL-118 cannot accept or revise them.
- **AL-163:** performs governed causal mapping and cross-domain transfer. Retrieval candidates are not transferred knowledge.
- **AL-218:** handles causal-memory regularities and validated experience consolidation. AL-118 cannot consolidate its own retrieval output.
- **AL-219:** controls attention and information acquisition. AL-118 can request a discriminating cue but cannot schedule global attention.
- **AL-220 / AL-107:** receive uncertainty and calibration records under their existing contracts.

## A5. Resource and deterministic execution

1. Probe generation is bounded by an explicit maximum number of active concepts, context branches and probe families.
2. Candidate generation is bounded independently per probe family.
3. Candidate identity merge uses stable IDs and version lineage, not fuzzy similarity.
4. Candidate ordering uses deterministic tie-breaks in deterministic mode.
5. The same cue, profile, index version, policy version and seed must reproduce the same candidate set in deterministic mode.
6. Structural verification is applied after cheap candidate generation, not indiscriminately to every memory item.
7. Cache keys include cue version, profile version, concept versions, context versions, index version and probe policy version.
8. Cache invalidation occurs when any semantic dependency changes.
9. Resource exhaustion preserves the partial candidate set and marks search incomplete.
10. The system must not silently call an external model or probabilistic service when a deterministic budget is exceeded.

## A6. Scientific evidence boundary and status

The following sources motivate the extension but do not prove that the proposed IThink implementation will reproduce human memory:

1. Raynal, L., & Sander, E. (2025). *ADAPTER: A Conceptual Model of Category-Driven Analogical Retrieval*. Wiley Interdisciplinary Reviews: Cognitive Science. DOI: https://doi.org/10.1002/wcs.70005. This is a review and conceptual model; it argues that prior categories and encoding conditions shape later retrieval.
2. Forbus, K. D., Gentner, D., & Law, K. (1995). *MAC/FAC: A Model of Similarity-Based Retrieval*. Cognitive Science, 19(2), 141–205. DOI: https://doi.org/10.1016/0364-0213(95)90016-0. The model motivates a low-cost candidate filter followed by structural matching.
3. Raynal et al. (2024). *Accessing distant analogues over surface matches: How efficient is our retrieval system?* Quarterly Journal of Experimental Psychology. DOI: https://doi.org/10.1177/17470218241308032. The reported results show retrieval competition and similarity type matter; they do not support a universal single-cue ranking rule.
4. *Schema, Inference, and Memory* (2024), Oxford Handbook of Cognitive Psychology. DOI: https://doi.org/10.1093/oxfordhb/9780190917982.013.47. The chapter reviews evidence about schema formation, hippocampal–mPFC interactions and memory integration; the functional interpretation must not be mistaken for a direct software blueprint.

**Status:** AL118-12 is L1. It is specified but not implemented or independently validated. Existing AL-118 phases remain authoritative for cue verification, pattern completion, ambiguity, provenance and output status.
