# AL-186 — фиксация вычислительной среды и независимое воспроизведение

**Версия:** 0.1.0  
**Статус:** L1 — проектная спецификация; реализация и независимая валидация не заявляются.  
**Связанные алгоритмы:** AL-182, AL-183, AL-184, AL-185.  
**Связанные материалы:** Research 14; EXP-118.  
**Нормативный принцип:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-186 вводит в IThink доказательную модель вычислительного исполнения, которая позволяет сохранить точные условия первоначального запуска, сформировать план независимого повторения, провести повторное исполнение в отдельно идентифицированной среде и сравнить результаты по заранее объявленным критериям.

AL-186 не является упаковщиком файлов (AL-185), не заменяет журнал событий (AL-182), не переписывает lifecycle projection (AL-183) и не подменяет проверку байтов артефактов (AL-184). Он связывает эти слои с конкретными вычислительными запусками.

Ключевое различие:

- **Environment captured** — вычислительная среда описана с явно указанной полнотой и происхождением сведений.
- **Execution recorded** — зафиксирован факт конкретного запуска, его входы, команда, выходы, логи и код завершения.
- **Replay attempted** — независимый исполнитель действительно попытался повторить запуск.
- **Reproduction assessed** — выходы сравнили по заранее заданному правилу, сохранив расхождения и неопределённость.
- **Reproduced** — все обязательные критерии конкретного профиля сравнения выполнены; это локальное заключение для данной пары запусков и области применимости, а не универсальная гарантия.

Одна лишь декларация версии ОС, наличие lock-файла, контейнера или совпадающие хеши входов не дают права присваивать статус REPRODUCED.

## 2. Архитектурные инварианты

1. Первоначальный запуск и каждый повторный запуск — разные неизменяемые записи Run.
2. Среда описывается наблюдаемыми фактами и отдельно декларациями оператора. Источник каждого поля обязателен.
3. Значение `unknown` не эквивалентно `not_applicable`, пустой строке, нулю или отсутствию зависимости.
4. Версия без digest/идентификатора сборки не считается точной идентификацией бинарного инструмента, если такой идентификатор доступен.
5. Плавающий тег контейнера (например, `latest`) не является фиксацией среды. Нужен digest манифеста/образа и платформа.
6. Lock-файл фиксирует разрешённое дерево зависимостей только в пределах экосистемы и гарантий конкретного пакетного менеджера; он не доказывает полноту системных библиотек, сетевых ресурсов, драйверов и аппаратных компонентов.
7. Секреты, токены, персональные данные и приватные переменные окружения не записываются в открытом виде. Для чувствительных значений фиксируются имя, политика раскрытия и при необходимости безопасный commitment; соль и ключ не включаются в публичный пакет.
8. Сбор сведений не должен незаметно изменять экспериментальную среду. Любое действие по установке, обновлению, настройке или калибровке фиксируется как отдельная activity.
9. Никакая процедура повторения не должна автоматически перезаписывать первоначальные входы, исходные результаты или AL-182 history.
10. Неудачный, прерванный, частичный или отличающийся повторный запуск сохраняется как самостоятельное свидетельство, а не удаляется как «неудачный тест».
11. Независимость исполнителя, инфраструктуры, источников данных и инструментов оценивается по отдельным измерениям. Разные компьютеры не автоматически независимы, если используют один образ, один кэш, одну сеть зависимостей или одну и ту же ошибочную процедуру.
12. Сходство результатов не доказывает истинность гипотезы, валидность измерительного прибора, причинность или научную корректность интерпретации.

## 3. Слои доказательств

AL-186 хранит раздельно:

| Слой | Что фиксируется | Чего это не доказывает |
|---|---|---|
| Source identity | commit, tree, dirty state, submodules, patch/diff digest | что исходник научно корректен |
| Workflow definition | точный workflow, версия схемы, шаги, команды, параметры | что workflow действительно выполнен |
| Software environment | OS, kernel, architecture, compiler/interpreter/runtime, libraries, package graph | полную эквивалентность машин |
| Hardware environment | CPU/GPU, память, ускорители, firmware, drivers, ограничения | точность или калибровку оборудования |
| Execution record | start/end, exit code, logs, resource observations, inputs/outputs | независимость записи |
| Replay record | отдельный исполнитель, среда, запуск, отклонения | успешное воспроизведение |
| Comparison | метод сравнения, пороги, метрики, неопределённость, расхождения | истинность результата |
| Independence assessment | различия и общие зависимости двух запусков | абсолютную независимость |

## 4. Модель данных

Все документы используют UTF-8 JSON. Поля и enum должны иметь версию схемы. Неизвестные дополнительные поля сохраняются в extension namespace, но не могут менять смысл обязательных полей.

### 4.1 EnvironmentManifest

Обязательные поля:

- `schema_id`: `ithink.environment-manifest`
- `schema_version`: `1.0.0`
- `environment_id`: стабильный уникальный ID описания среды
- `captured_at`: RFC 3339 timestamp с часовым смещением
- `capture_method`: `AUTOMATED`, `DECLARED`, `MIXED`
- `capture_tool`: имя, версия, digest и происхождение инструмента сбора
- `host`: OS family/name/version, kernel, architecture, ABI, locale, timezone
- `compute`: CPU model/vendor/architecture/features/core limits; RAM; GPU/accelerator model, memory, compute capability; virtualization status
- `runtime`: compiler, interpreter, VM, runtime и точные версии/build IDs
- `drivers`: драйверы и firmware, включая версии и источник наблюдения
- `libraries`: системные и динамические библиотеки, версии, digest если доступны
- `dependencies`: пакетный менеджер, lock-файлы, digest каждого lock-файла, resolved package graph, registry/source, package digest и platform marker
- `container`: runtime/version, image reference, immutable image digest, manifest digest, platform, mounts, capabilities, network mode
- `environment_variables`: allowlisted значения и отдельно redacted/omitted имена; секретные значения запрещены
- `resource_limits`: CPU quota, memory limit, GPU visibility, disk quota, process limits, timeout
- `external_services`: endpoint identity, API version, model/service version, region, request parameters, response artifact refs; секреты не сохраняются
- `unknowns`: список неизвестных параметров, причина и потенциальное влияние
- `evidence_refs`: AL-182 event IDs и AL-184 artifact IDs, подтверждающие поля

Каждое значимое поле может иметь объект наблюдения:

```json
{
  "value": "example",
  "status": "OBSERVED",
  "source": "capture-tool:tool-id",
  "observed_at": "2026-12-22T00:00:00Z",
  "evidence_artifact_id": "ART-ENV-001"
}
```

Допустимые статусы поля: `OBSERVED`, `DECLARED`, `INFERRED`, `UNKNOWN`, `NOT_APPLICABLE`, `REDACTED`. `INFERRED` не может автоматически удовлетворять обязательное поле профиля.

### 4.2 WorkflowDefinition

Workflow должен содержать:

- неизменяемый workflow ID и revision;
- digest полного workflow файла;
- тип и версию workflow schema/runner;
- ordered steps с уникальными ID;
- точные argv-массивы, рабочие каталоги и ожидаемые exit conditions;
- declared inputs/outputs с типами, ограничениями и digest, где применимо;
- параметры запуска и значения по умолчанию после разрешения;
- сетевые обращения и внешние ресурсы, включая точные версии/digests, если доступны;
- правила retry, timeout, parallelism, random seeds и порядок операций;
- side effects, записи на диск, обращения к устройствам и внешним системам;
- preconditions, postconditions, failure conditions и recovery policy;
- ограничения безопасности и необходимые права.

Shell-команда как одна строка допускается только дополнительно к точному argv или в случае shell-specific semantics; shell, версия и интерпретация должны быть названы.

### 4.3 ExecutionRecord

Каждый запуск фиксирует:

- `run_id`, `experiment_id`, `attempt_number`, `run_role` (`ORIGINAL` или `REPLAY`);
- `parent_run_id` для повторов;
- digest workflow definition и EnvironmentManifest;
- точные input artifact IDs + SHA-256/SHA-512 + byte length;
- разрешённые параметры и random seeds;
- исполнитель/организация/runner identity как декларацию или подтверждённую запись;
- start/end time, monotonic duration, timezone, clock source/uncertainty если доступно;
- команды и результаты каждого workflow step;
- exit code, termination reason, timeout/interrupt/OOM/signal;
- stdout/stderr и structured logs как отдельные артефакты;
- resource observations: CPU/GPU/RAM/disk/network, sampling interval и источник;
- output artifact IDs + digests + byte length;
- warnings, deviations, missing observations;
- связь с AL-182 event IDs и AL-185 package ID.

### 4.4 ReplayPlan

План повторения фиксируется до старта:

- target original run ID и его digest;
- критерий независимости;
- какие параметры должны совпасть;
- какие параметры намеренно отличаются;
- обязательные входы и их digest;
- разрешённые преобразования данных;
- environment acceptance policy;
- порядок исполнения;
- правила остановки;
- сравнение и критерии приемки;
- tolerances, units, uncertainty model, confidence level (если научно обоснован);
- заранее зарегистрированные исключения и expected nondeterminism.

После начала исполнения ReplayPlan нельзя редактировать. Изменения создают новую revision, привязанную к новому replay attempt; исходный план остаётся неизменным.

#### 4.4.1 Нормативный контракт v1.0.0

PHP validator принимает sealed JSON-объект со следующими обязательными группами полей:

| Поле | Семантика и ограничение |
|---|---|
| `schema_id`, `schema_version` | `ithink.replay-plan`, версия `1.0.0` |
| `plan_id`, `revision` | стабильная идентичность семейства плана и положительная целая ревизия |
| `plan_sha256` | SHA-256 канонического JSON всего объекта без самого поля `plan_sha256` |
| `experiment_id`, `created_at`, `created_by` | область эксперимента, RFC 3339 timestamp и декларативный автор |
| `status` | только `SEALED`; черновик не допускается к replay |
| `target_original_run_id`, `target_original_record_sha256` | точная ссылка на первоначальный запуск и digest его ExecutionRecord |
| `workflow_id`, `workflow_revision`, `workflow_sha256` | неизменяемая версия workflow |
| `required_inputs` | непустой список artifact ID, SHA-256, byte length и role |
| `required_matches` | непустые обязательные критерии совпадения с JSON Pointer, comparator, ожидаемым значением и обоснованием |
| `allowed_differences` | явно разрешённые различия, каждое с JSON Pointer, ожидаемой вариацией, причиной, scope и способом обработки |
| `environment_requirements` | непустой список измерений независимости и обязательной оценки |
| `acceptance_criteria` | непустой список критериев, операторов, порогов, единиц, rationale, comparator ID/version/digest и uncertainty model |
| `nondeterminism` | список источников недетерминизма, seed policy, метода сравнения и обоснования; каждый такой путь обязан иметь явное правило в `allowed_differences` |
| `execution_constraints` | положительный timeout/max attempts, network policy, side-effect policy и resource constraints |
| `stop_conditions` | непустой список условий немедленной остановки |
| `comparator_profiles` | непустой список comparator profiles с ID, version, поддерживаемым algorithm, immutable configuration и SHA-256 канонического JSON profile без digest field |
| `event_refs` | непустые ссылки на AL-182 event ID и event hash |
| `supersedes` | `null` для revision 1; для последующих ревизий — plan ID, предыдущая revision и её digest |

Операторы acceptance criteria v1.0.0: `EQ`, `NEQ`, `LTE`, `GTE`, `ABS_DIFF_LTE`, `REL_DIFF_LTE`, `IN_SET`. Численные операторы требуют неотрицательного числового threshold; `IN_SET` требует непустой список разрешённых значений. Comparator каждой acceptance criterion обязан совпасть по ID, version и digest с одним из `comparator_profiles`.

Один и тот же JSON Pointer нельзя одновременно объявить обязательным к совпадению и разрешённым к различию. Любой nondeterministic field path должен быть явно покрыт разрешённым различием. Неизвестная среда не считается независимой: `UNKNOWN`/ `NOT_APPLICABLE` допускаются только с явным `allow_unknown=true` в конкретном environment requirement.

Канонизация в текущем PHP-срезе рекурсивно сортирует ключи JSON-объектов, сохраняет порядок массивов и использует UTF-8 JSON без escaped slashes/Unicode с сохранением дробной части. Контракт требует, чтобы все участники использовали одинаковую версию канонизатора. Digest подтверждает целостность сериализованного содержимого относительно предъявленного digest, но не автора, время публикации или доверенность хранилища.

#### 4.4.2 Проверяемые границы

`ReplayPlanValidator` проверяет структуру, внутренние противоречия, связи comparator profiles, lineage ревизий и self-digest. Он не подтверждает, что:
- AL-182 event refs существуют в подлинной непрерывной цепочке;
- `created_at` предшествует запуску;
- автор действительно является указанным лицом;
- original ExecutionRecord и входные артефакты уже проверены по байтам;
- выбранные tolerance и uncertainty model научно обоснованы;
- будущий replay соблюдал план.

Эти утверждения должны проверяться последующим `ReproducibilityEvidenceVerifier` через AL-182/AL-184 и фактическую ExecutionRecord. Любое изменение после sealing требует новой revision; обновление digest старой ревизии вместо создания новой запрещено.

#### 4.4.3 EnvironmentIndependenceAssessment v1.0.0

Вход: два валидируемых EnvironmentManifest и необязательный список требований из заранее зарегистрированного ReplayPlan. Выход — структурированный набор измерений, общих причин и unknowns. Скалярный score не вычисляется.

Реализуемые измерения:

| Измерение | Сопоставляемые факты | Интерпретация совпадения |
|---|---|---|
| `host_identity` | machine ID, hostname, hardware UUID, serial number | совпадение идентификаторов — возможная общая идентичность хоста; не аутентификация |
| `host_hardware_profile` | CPU model/architecture, logical CPU count, total memory | общая аппаратная конфигурация; не доказательство одного физического узла |
| `operating_system_stack` | OS family/name/version, kernel, architecture, ABI | общая конфигурация ОС |
| `runtime_stack` | language, interpreter, SAPI, integer size, runtime build, compiler | общая конфигурация runtime |
| `container_stack` | runtime, immutable image digest, platform | общий контейнерный стек; digest обязателен для сильной идентификации образа |
| `resource_limits` | PHP limits, CPU quota, process memory limit, disk quota | общие ограничения ресурсов |
| `loaded_libraries` | полный список extension name/version | одинаковый перечень не доказывает одинаковые бинарные байты |
| `dependency_lockfiles` | наблюдаемые lockfile SHA-256 | одинаковый lockfile не доказывает доверенность источника и установленных байтов |
| `external_services` | явные service IDs | непустое пересечение показывает потенциальную общую точку отказа; пустой список без observation marker остаётся UNKNOWN |
| `capture_implementation` | capture tool ID/version/source digest | совпавший source digest показывает возможную общую ошибку наблюдения; совпавшие ID/version без digest остаются PARTIALLY_KNOWN |

Каждый путь сравнивается только если обе стороны имеют `status=OBSERVED` и ненулевое значение. `DECLARED`, `INFERRED`, `UNKNOWN`, `REDACTED`, отсутствующее или некорректное значение не становится фактом независимости. Возможные статусы измерения: `SHARED`, `DISTINCT`, `PARTIALLY_SHARED`, `PARTIALLY_KNOWN`, `UNKNOWN`. `DISTINCT` означает только различие всех сопоставимых наблюдаемых значений в измерении.

Требования ReplayPlan с `required_assessment=INDEPENDENT` сопоставляются с `DISTINCT` в конкретном измерении. Совпадение критерия обозначается `MATCHED_UNAUTHENTICATED_OBSERVATION`, а не «доказана независимость». Неизвестное значение может быть явно допущено только через `allow_unknown=true`; это фиксируется как `EXPLICITLY_ALLOWED_UNKNOWN`, не как независимость.

Каждая общая/частично общая размерность формирует common-cause edge с типом и потенциальным уровнем влияния. Это гипотеза о возможной общей причине, а не установленная причинная связь. Неизвестные значения сохраняются в отдельном списке. Отсутствие требований означает `NOT_EVALUATED`, а не автоматическое прохождение.

Assessor не доказывает физическую независимость узлов, отдельное администрирование, отсутствие общих операторов, общих upstream-поставщиков, общих исходных данных, одинаковость бинарных файлов, изоляцию сети или причинное влияние совпавших компонентов. Эти измерения требуют дополнительных источников, независимых attestations и отдельного анализа. `physical_host_independence_proven` всегда остаётся `false` в текущей реализации.

### 4.5 ReproductionComparison

Сравнение включает:

- original run ID и replay run ID;
- digest обеих ExecutionRecord;
- comparator ID/version/digest;
- comparison profile ID/version;
- сравниваемые output artifact IDs;
- exact byte comparison status;
- semantic/structural comparison status;
- per-field/per-metric observations;
- declared units, normalization and transformations;
- tolerances and their provenance;
- uncertainty budget/model and its provenance;
- missing/extra outputs;
- differences, warnings and failure reasons;
- final assessment and reviewer/automation provenance.

Нельзя заменять несколько метрик одним средним баллом, скрывающим критическое расхождение. Любая агрегация должна сохранять исходные значения и правило агрегации.

#### 4.5.1 ReproductionComparator v1.0.0

Comparator принимает точный profile (`comparator_id`, `version`, `algorithm`, `sha256`) и два уже предоставленных значения. SHA-256 profile вычисляется по каноническому JSON profile без поля `sha256`. Любое изменение profile после sealing обнаруживается. Digest не аутентифицирует автора и не доказывает момент регистрации.

Поддерживаемые алгоритмы:

- `EXACT_BYTES` — прямое сравнение двух binary-safe byte strings; возвращает SHA-256 и byte length для аудита.
- `SHA256` — вычисляет SHA-256 каждого переданного byte string и сравнивает digest.
- `CANONICAL_JSON` — разбирает обе JSON-строки, рекурсивно сортирует ключи объектов, сохраняет порядок массивов и различие JSON number representations; некорректный JSON даёт `INVALID_INPUT`, а не fallback. PHP JSON parser не выявляет duplicate object keys отдельно и не гарантирует точность целых чисел за пределами числового диапазона runtime; для таких данных использовать EXACT_BYTES/SHA256.
- `NUMERIC_TOLERANCE` — сравнивает конечные числовые значения только при точном совпадении единиц. Не выполняет автоматическое преобразование единиц.

Для численного профиля заранее фиксируются `unit`, неотрицательный конечный `tolerance` и `uncertainty_model`. Модели: `NONE`, `INDEPENDENT_STANDARD_UNCERTAINTY`, `CORRELATED_STANDARD_UNCERTAINTY`. При ненулевой модели обе записи обязаны содержать конечную неотрицательную standard uncertainty. Для коррелированной модели profile обязан содержать `correlation_coefficient` в диапазоне [-1, 1]. Комбинированная неопределённость:

[
u_c = \sqrt{u_L^2 + u_R^2 - 2\rho u_L u_R}
]

Профиль также фиксирует неотрицательный `coverage_factor=k`. Сравнение использует guard-band rule: (d=|x_L-x_R|), (L=\max(0,d-ku_c)), (U=d+ku_c). Результат `MATCH`, если (U\le tolerance); `MISMATCH`, если (L>tolerance); иначе `INDETERMINATE`. Это формальная реализация именно объявленного профиля, а не утверждение, что выбранная модель неопределённости или k научно корректны. Standard uncertainty предполагается выраженной в той же единице, что и измеряемое значение; suitability модели, rho и k требует отдельного метрологического обоснования.

Любая отсутствующая неопределённость, несовместимая единица, отрицательный tolerance, нечисловое/бесконечное значение, неподдерживаемая модель или некорректная корреляция дают явный `INVALID_INPUT`/`INVALID_PROFILE`. Модель `NONE` не допускает переданные uncertainty values, чтобы они не игнорировались молча.

Comparator не читает файлы, не проверяет artifact bytes относительно AL-184, не аутентифицирует источник, не выбирает tolerance по результатам и не устанавливает научную истинность. Статус comparator — только результат применения закреплённого алгоритма к переданным значениям.

## 5. Классы воспроизводимости

Статусы не образуют шкалу научной истинности.

- `NOT_ASSESSED` — сравнение не выполнялось.
- `BLOCKED` — нет обязательных данных, прав, ресурсов или безопасных условий.
- `REPLAY_FAILED` — повторный запуск не завершился по установленным условиям.
- `INCOMPARABLE` — результаты нельзя корректно сопоставить (несовместимые единицы, изменившийся контракт, отсутствующий comparator).
- `DIVERGENT` — хотя бы один обязательный критерий сравнения не выполнен.
- `PARTIALLY_REPRODUCED` — явно выделенная подмножина критериев выполнена, но полный профиль не пройден.
- `REPRODUCED_EXACT` — все обязательные выходы побайтно идентичны и критерии профиля пройдены.
- `REPRODUCED_WITHIN_TOLERANCE` — все заранее зарегистрированные численные/структурные критерии находятся в пределах обоснованных допусков.
- `REPRODUCED_WITH_DECLARED_VARIATION` — заранее определённые недетерминированные поля различаются ожидаемым образом, а все обязательные инварианты соблюдены.

Статусы `REPRODUCED_*` доступны только после наличия двух валидных ExecutionRecord, успешной проверки артефактов, полного выполнения обязательных условий ReplayPlan, валидного comparator и оценки независимости. Если критерии не зарегистрированы до replay, автоматическое заключение о воспроизводимости запрещено.

## 6. Независимость повторного запуска

Оцениваются отдельно:

1. исполнитель/оператор;
2. физический host и аппаратная платформа;
3. ОС/kernel и runtime;
4. container/image digest и build provenance;
5. dependency sources, registries, caches;
6. входные данные и способ их получения;
7. workflow implementation и comparator;
8. средства фиксации provenance;
9. доступ к исходной среде и возможность влияния на replay.

Для каждого измерения: `INDEPENDENT`, `SHARED`, `PARTIALLY_SHARED`, `UNKNOWN`, `NOT_APPLICABLE` + обоснование и evidence refs. Итоговый independence assessment не вычисляется простым подсчётом разных полей. Профиль может требовать независимость конкретных измерений. При неизвестном обязательном измерении итоговый уровень не может быть `INDEPENDENTLY_CONFIRMED`.

## 7. Сравнение результатов

### 7.1 Побайтовое сравнение

Для файлов, где ожидается детерминированный вывод, сравниваются digest, размер и наличие. Совпадение хеша — свидетельство идентичности байтов с оговоркой о свойствах хеш-функции, но не семантической корректности результата.

### 7.2 Структурное сравнение

Для JSON, таблиц, массивов, изображений, геометрии, сигналов и иных структур должны существовать специализированные comparator с версией и явными правилами canonicalization. Нормализация не должна молча удалять существенные поля.

### 7.3 Численное сравнение

Для каждого значения фиксируются единица измерения, метод измерения, абсолютный/относительный допуск, область применимости, оценка неопределённости, источник допуска и правило обработки NaN/Inf/missing values. Нельзя выбирать допуск после просмотра расхождения.

Для независимых измерений, если это обосновано дисциплиной и предпосылки выполнены, может использоваться нормированное расхождение с объединённой стандартной неопределённостью:

`E_n = |x_1 - x_2| / sqrt(U_1^2 + U_2^2)`

Это не универсальная метрика. Её применение требует корректной модели неопределённости, совместимых единиц, оценки корреляции и указания коэффициента охвата. При коррелированных неопределённостях используется ковариационная модель, а не механическая формула выше.

### 7.4 Стохастические результаты

Для ML, Monte Carlo, вероятностных моделей и иных стохастических workflow фиксируются seeds, RNG implementation/version, число повторов, распределения, агрегаты, интервалы и заранее установленный статистический критерий. Один удачный повтор не доказывает воспроизводимость распределения. Совпадение seed не гарантирует идентичность между разными hardware/runtime.

## 8. Жизненный цикл AL-186

1. Получить AL-182 integrity report и verified head hash.
2. Загрузить AL-183 projection и AL-184 artifact evidence report.
3. Проверить, что их head hash и experiment identity совпадают.
4. Проверить AL-185 package, если он существует; отсутствие пакета должно быть явно отражено, а не подменено.
5. Зарегистрировать исходный workflow и его immutable revision.
6. Снять EnvironmentManifest до запуска либо получить доказательства среды, собранные во время первоначального запуска. Позднее восстановленное описание помечать как DECLARED/INFERRED, а не OBSERVED.
7. Зафиксировать исходный ExecutionRecord и все входы/выходы.
8. Сформировать ReplayPlan с критериями и допустимыми отличиями до исполнения.
9. Выбрать независимый runner и оценить общие зависимости.
10. Проверить policy/permissions/safety. Физические устройства, опасные процессы, внешние сервисы и побочные эффекты требуют отдельного допуска и безопасной изоляции.
11. Выполнить replay как отдельную activity без изменения original run.
12. Снять EnvironmentManifest повторной среды и Replay ExecutionRecord.
13. Проверить byte integrity всех входов/выходов через AL-184 совместимый механизм.
14. Выполнить версионированное сравнение.
15. Сохранить все расхождения, неизвестные поля, логи, отказы и частичные результаты.
16. Рассчитать independence assessment по объявленному профилю.
17. Сформировать AL-186 report, связать его с AL-182 event history и включить как artifact в AL-185.
18. Не изменять исходную гипотезу, не повышать научную уверенность и не объявлять причинность автоматически.

## 9. Формат отчёта

Рекомендуемая структура `reproducibility-report.json`:

```json
{
  "schema_id": "ithink.reproducibility-report",
  "schema_version": "1.0.0",
  "experiment_id": "EXP-001",
  "al182_head_hash": "sha256:...",
  "original_run_id": "RUN-ORIGINAL-001",
  "replay_run_ids": ["RUN-REPLAY-001"],
  "environment_manifest_ids": ["ENV-ORIGINAL-001", "ENV-REPLAY-001"],
  "replay_plan_id": "REPLAY-PLAN-001",
  "comparison_ids": ["CMP-001"],
  "environment_capture_status": "PARTIAL",
  "execution_status": "RECORDED",
  "reproduction_status": "NOT_ASSESSED",
  "independence_status": "UNKNOWN",
  "unknowns": [],
  "deviations": [],
  "limitations": [],
  "evidence_refs": []
}
```

Пример иллюстративен: значения и digest не являются фактическими доказательствами.

## 10. Связь с AL-182…AL-185

- AL-182 хранит append-only события: capture, workflow registration, original execution, replay plan freeze, replay start/end, comparison, review.
- AL-183 проверяет допустимый порядок lifecycle-событий; отдельные статусы replay не должны задним числом менять состояние первоначального эксперимента.
- AL-184 проверяет байтовую целостность всех manifest/report/log/input/output artifacts.
- AL-185 упаковывает EnvironmentManifest, WorkflowDefinition, ExecutionRecord, ReplayPlan, comparison и report как зарегистрированные артефакты.
- AL-186 связывает каждый отчёт с точным AL-182 head hash и идентификаторами AL-183/AL-184/AL-185, если применимо.

## 11. Предлагаемая структура реализации PHP

Реализован начальный PHP-срез AL-186; он опубликован, но не проверен запуском:

- `AGI_php/src/EnvironmentManifestValidator.php` — проверка базовой схемы v1.0.0, observation envelope/status, источника и времени наблюдения, списков evidence refs и запрета на сохранение secret-like environment variables.
- `AGI_php/src/EnvironmentManifestBuilder.php` — ограниченный сбор PHP runtime, части host facts через PHP API и чтение доступных системных файлов; shell-команды и сеть не используются. Machine ID, hostname, hardware UUID и serial number явно остаются UNKNOWN в portable default adapter; сбор идентификаторов требует отдельного доверенного adapter и privacy review.
- `AGI_php/src/WorkflowDefinitionValidator.php` — проверка immutable workflow envelope, digest syntax, runner identity, ordered steps, argv arrays, retry/timeout, network policy и safety approval metadata. Команды не исполняются.
- `AGI_php/src/ExecutionRecordValidator.php` — проверка отдельной записи запуска, original/replay linkage, workflow/environment digests, временных границ, monotonic duration, runner, termination/exit code, step history, artifact references, AL-182 event refs и self-digest. Validator не доказывает подлинность исполнения.
- `AGI_php/src/ReplayPlanValidator.php` — проверка sealed replay plan, original run/record digest, workflow revision, обязательных входов, required matches, разрешённых различий, environment requirements, acceptance criteria, uncertainty model, nondeterminism, comparator digests, execution constraints, stop conditions, AL-182 event refs, self-digest и revision lineage.
- `AGI_php/src/EnvironmentIndependenceAssessor.php` — сравнение десяти измерений среды, явные common-cause edges, unknowns и проверка заранее заданных требований без общего балла и без утверждения аутентифицированной независимости.
- `AGI_php/src/ReproductionComparator.php` — profile-pinned exact bytes, SHA-256, canonical JSON и численное сравнение с явной uncertainty model/guard-band decision rule.
- `AGI_php/src/ReproducibilityEvidenceVerifier.php` — сквозная проверка двух ExecutionRecord, двух EnvironmentManifest, workflow, sealed ReplayPlan, digest links, предоставленных artifact bytes, detached AL-182 history, terminal run-event references и preregistration chronology; required matches вычисляются заново по закреплённым ожиданиям.
- `AGI_php/src/ReproducibilityReportBuilder.php` — детерминированное представление verifier result: source digest, report self-digest, статусы PASS/FAIL/UNKNOWN, issue/warning provenance, evidence sections, ограничения и рекомендуемые действия. Builder не проверяет исходный bundle повторно и не повышает verdict.
- `AGI_php/src/AcceptanceCriteriaEvaluator.php` — извлекает original/replay измерения из разных output artifact instances, каждый из которых связан с соответствующим ExecutionRecord; проверяет SHA-256/byte length, JSON Pointer, единицы, pinned comparator profile и неопределённость; выдаёт PASS/FAIL/INDETERMINATE/NOT_EVALUATED.
- `AGI_php/tests/al186_environment_manifest.php` — harness с 21 assertions.
- `AGI_php/tests/al186_workflow_definition.php` — harness с 17 assertions.
- `AGI_php/tests/al186_execution_record.php` — harness с 34 assertions.
- `AGI_php/tests/al186_replay_plan.php` — harness с 48 assertions.
- `AGI_php/tests/al186_environment_independence.php` — harness с 33 assertions.
- `AGI_php/tests/al186_reproduction_comparator.php` — harness с 29 assertions.
- `AGI_php/tests/al186_reproducibility_evidence.php` — сквозной harness с 36 assertions.
- `AGI_php/tests/al186_reproducibility_report.php` — harness report builder с 45 assertions.
- `AGI_php/tests/al186_acceptance_criteria.php` — harness evaluator с 39 assertions.
- Все девять harness зарегистрированы в локальном `AGI_php/tests/run.php`; 302 assertions написаны, но не запускались.

EnvironmentIndependenceAssessor намеренно не доказывает независимость физического узла: различие machine identifiers остаётся неаутентифицированным наблюдением. Совпадение runtime, зависимостей, библиотек, контейнера или внешних сервисов фиксируется как возможная общая причина. Неизвестное не трактуется как независимость.

ReproductionComparator применяет только digest-проверенный profile. Численный comparator не преобразует единицы автоматически и может вернуть INDETERMINATE, если интервал неопределённости пересекает границу допуска. Это не заменяет метрологическое обоснование профиля.

ReproducibilityEvidenceVerifier в текущем срезе:
- принимает original/replay records, обе manifests, workflow, sealed plan, полный ordered AL-182 export + head hash и map фактически предоставленных artifact bytes;
- независимо запускает структурные validators, пересчитывает canonical workflow digest и обе manifest digests, сверяет cross-links и byte length/SHA-256 каждого переданного input/output/log artifact; workflow digest — SHA-256 канонического JSON workflow object без поля `definition_sha256`;
- требует, чтобы каждый required input из ReplayPlan присутствовал в обоих ExecutionRecord с теми же digest и byte length; дополнительные незапланированные входы также отклоняются как потенциально влияющие на результат;
- проверяет AL-182 event-chain consistency, ссылки событий обоих запусков и plan, terminal event/head binding каждого запуска, а также chronology: original завершён → plan зарегистрирован → replay начат;
- пересчитывает required matches; SHA256/EXACT_BYTES сравниваются по фактическим bytes, а expected digest проверяется отдельно. EXACT_VALUE сопоставляет обе стороны с preregistered expected value; BYTE_LENGTH проверяет обе длины;
- ReproducibilityEvidenceVerifier передаёт preregistered environment_requirements в EnvironmentIndependenceAssessor; положительный verdict требует совпадения всех наблюдаемых требований либо явно разрешённого UNKNOWN. Разрешение UNKNOWN не превращается в доказательство физической независимости;
- каждый acceptance criterion в ReplayPlan schema 1.1.0 обязан содержать measurement_binding с отдельными original/replay ссылками на разные output artifact instances и абсолютным JSON Pointer; старые планы schema 1.0.0 не принимаются новой версией validator;
- AcceptanceCriteriaEvaluator сначала пересчитывает digest sealed ReplayPlan, затем повторно проверяет digest и длину output artifact; threshold после sealing не может быть изменён без новой revision. Он требует числовой measurement object {value, unit, optional standard_uncertainty}, не выполняет автоматическое преобразование единиц и сверяет pinned comparator id/version/digest и uncertainty model;
- LTE/GTE используют replay measurement interval; ABS_DIFF_LTE использует uncertainty propagation с объявленной корреляцией; REL_DIFF_LTE использует консервативную прямоугольную оценку, а если исходный denominator interval включает ноль — возвращает INDETERMINATE; EQ/NEQ/IN_SET поддерживаются только при uncertainty_model=NONE;
- comparator profile tolerance обязан быть нулевым для LTE/GTE/EQ/NEQ/IN_SET и совпадать с threshold для ABS_DIFF_LTE/REL_DIFF_LTE. Для ненулевой модели неопределённости обязателен coverage_factor; коррелированная модель требует correlation_coefficient в [-1,1];
- aggregation не скрывает INDETERMINATE за отдельным FAIL: пока хотя бы один критерий неопределён или не вычислен, итог не становится ALL_PASSED. HAS_FAILURES означает, что все критерии вычислены, но один или несколько не прошли;
- положительный reproduction verdict требует ALL_PASSED для всех заранее объявленных критериев; complete-but-failed evidence получает ACCEPTANCE_CRITERIA_FAILED, а не REPRODUCED.

Verifier не аутентифицирует AL-182 exporter, физический host, оператора, trusted timestamp или факт исполнения. Согласованная цепочка с корректным hash head — проверка внутренней целостности предоставленного экспорта, а не криптографическое доказательство его происхождения.

ReplayPlanValidator проверяет структуру и контрольную сумму плана, но не доказывает, что план существовал до исполнения. ReproducibilityEvidenceVerifier сопоставляет plan registration event с sealed plan digest, original end и replay start, проверяет exported AL-182 chain, record event references и per-run terminal head hashes. Это подтверждает лишь внутреннюю согласованность предоставленной истории и заявленную хронологию, но не аутентифицирует экспортера или доверенную временную метку. Self-digest не является электронной подписью и не аутентифицирует автора.

ReproducibilityReportBuilder строит отдельный digest-linked report:
- source report должен иметь точные schema_id/schema_version и обязательные collections;
- source report canonical JSON SHA-256 сохраняется как provenance reference;
- все известные проверки отображаются как PASS, FAIL или UNKNOWN; отсутствующее поле не считается PASS;
- issues, warnings, event history, artifact verification, environment independence, required-match comparisons и acceptance state сохраняются раздельно;
- original source claims сохраняются отдельно от bounded claims итогового report; положительный source verdict требует согласованных claims, пустого issues list, всех критических checks=true, environment requirements satisfied, ALL_MATCHED, VERIFIED artifact status и статуса ALL_PASSED с каждым per-criterion result=PASS; противоречивый статус не переносится в итоговый verdict;
- для каждого PASS acceptance result report builder требует original/replay measurement provenance: разные artifact IDs, SHA-256, byte length, JSON Pointer, конечное числовое value и одинаковую unit. Это проверка внутренней согласованности отчёта, а не повторное хеширование исходных bytes;
- claims physical host authentication, event exporter authentication, execution authenticity, scientific validity и universal reproducibility принудительно остаются false в rendered report, даже если исходный report пытается передать true;
- итоговый report получает собственный SHA-256, вычисляемый по canonical JSON без поля report_sha256;
- builder не повторяет верификацию bundle, не доказывает авторство и не подменяет verifier.

Report builder не повышает verdict: REPRODUCED_WITHIN_DECLARED_SCOPE возможен только при согласованном complete status, assessment и reproduction_established=true от verifier. Даже этот статус ограничен заявленной парой запусков и required-match scope.
AcceptanceCriteriaEvaluator не принимает metric value из отдельного параметра вызывающего кода: значения извлекаются по JSON Pointer из output artifact bytes, сверенных с соответствующим ExecutionRecord. Единицы должны совпадать буквально; автоматическая конверсия запрещена, поскольку для неё потребовались бы preregistered conversion rules и происхождение коэффициентов. Для численных criteria comparator profile ссылается на один и тот же uncertainty model, unit и версию; при смене порога требуется новая revision ReplayPlan.

Встроенные comparator должны быть чистыми функциями над уже проверенными данными. Исполнение workflow выполняется отдельным runner interface с allowlist, sandbox policy, лимитами и журналированием. AL-186 verifier не должен сам запускать эксперимент при проверке пакета.

## 12. Безопасность и приватность

- Не исполнять команды из исследовательского пакета автоматически при его открытии или проверке.
- Replay запускается только после явного допуска и в ограниченной среде.
- По умолчанию отключить сеть; если сеть нужна, перечислить endpoints, DNS policy, TLS identity и загружаемые digest.
- Ограничить CPU, RAM, GPU, disk, process count, runtime и размер логов.
- Запретить привилегированный контейнер и неограниченный доступ к host mounts.
- Не пробрасывать секреты в публичные environment dumps.
- Фиксировать версию sandbox/runtime и его границы; sandbox не объявлять абсолютной защитой.
- Для реального оборудования определить interlock, безопасное состояние, operator approval, калибровку и аварийную остановку.
- Не включать в переносимый пакет чувствительные данные без отдельного privacy review и redaction map.

## 13. Ограничения версии 0.1.0

- Формат является IThink-specific draft, не сертифицированной реализацией SLSA, W3C PROV или Workflow Run RO-Crate.
- Автоматический сбор всех драйверов, firmware, аппаратных характеристик и внешних зависимостей не гарантируется.
- Независимость доверенной временной метки и идентичность физического оборудования не удостоверяются.
- Подписи/attestations, trusted builder identity, TEE attestation и аппаратные root-of-trust не реализованы.
- Повторное исполнение произвольных workflow не реализовано и не должно включаться без sandbox/allowlist.
- Универсальный comparator для любых научных данных невозможен; профили сравнения предметно-специфичны.
- Неопределённость измерений нельзя корректно оценить без соответствующей модели и исходных данных.
- AL-186 не доказывает истинность гипотез, валидность измерений или научную корректность интерпретаций.

## 14. Критерии зрелости

- **L0:** идея и список требований.
- **L1:** спецификация, схемы, алгоритмы, источники и план валидации.
- **L2:** локальная реализация валидаторов/record builders и unit harness.
- **L3:** ручные интеграционные проверки на реальных записях, без автоматического CI.
- **L4:** независимый повтор на отдельной среде, внешняя проверка provenance/metadata и документированный аудит.
- **L5:** дисциплинарные профили для численных, стохастических, ML, инженерных и аппаратных экспериментов с накопленными независимыми результатами.

Переход между уровнями требует записанных свидетельств; наличие кода или тестовых сценариев не является достаточным основанием.

## 15. Открытые вопросы

1. Какие минимальные платформенные capture adapters первыми поддержать: PHP CLI, Python, C++/CMake, macOS, Linux?
2. Как хранить полные package graph для Composer, pip/uv, npm, apt/dpkg и системных библиотек без ложного обещания полноты?
3. Как отделять environment equivalence от environment identity для CPU/GPU numerical kernels?
4. Какие предметные профили неопределённости вводить первыми?
5. Как описывать внешние API и модели, версии которых могут изменяться без прозрачного идентификатора?
6. Как удостоверять независимость времени, runner и оператора без инфраструктуры доверенной аттестации?
7. Как согласовать приватную redaction map с переносимым публичным объектом?

## 16. Интеграция AL-254

AL-254 не создаёт параллельные environment manifests, execution records, replay plans или reproduction comparators. `TransferEvaluationEvidenceBinder` передаёт исходный bundle в `ReproducibilityEvidenceVerifier`, сохраняет исходные records/manifests/workflow/replay plan и список artifact IDs в supplemental payload AL-185. При переносе bytes восстанавливаются из проверенного AL-185 package, затем AL-186 verifier запускается повторно. Статусы COMPLETE/INCOMPLETE/INVALID и claim `reproduction_established` сохраняются без повышения. См. [AL-AR04-254](../architecture/00AR-04_AL-AR04-254_PORTABLE_EXPERIMENT_REPLAY_PACKAGE.md) и [EXP-130](../experiments/130_AL254_PORTABLE_REPLAY_PACKAGE_VALIDATION_PLAN.md).

## 17. Интеграция AL-255 — подготовка независимого replay

`IndependentReplayPreparation` выполняет pre-execution gate. Он вызывает существующие AL-182/AL-186 validators, связывает исходный ORIGINAL/SUCCEEDED run, исходный EnvironmentManifest, immutable WorkflowDefinition и sealed ReplayPlan с точной AL-182 регистрацией плана. Затем проверяет chronology, отсутствие более раннего replay start, network/side-effect/approval policy и полный исходный artifact closure (inputs, outputs, logs), пересчитывая SHA-256 и byte length каждого объекта. Required input subset дополнительно сверяется с sealed ReplayPlan и WorkflowDefinition. Результат — детерминированный replay request, а не запуск. `argv`/shell остаются данными; process execution, PATH lookup, dependency installation, network access, SQL writes и event append отсутствуют. Request digest повторно проверяется полным rebuild из исходного bundle. См. [AL-AR04-255](../architecture/00AR-04_AL-AR04-255_INDEPENDENT_REPLAY_PREPARATION.md) и [EXP-131](../experiments/131_AL255_INDEPENDENT_REPLAY_PREPARATION_VALIDATION_PLAN.md).

AL-255 не удостоверяет target host, не выдаёт execution authorization, не утверждает replay attempt и не формирует reproduction verdict. Для следующего этапа нужен отдельный admission/approval gate и затем явно контролируемый executor.

## 18. Интеграция AL-256 — допуск целевого узла

`ReplayNodeAdmissionGate` повторно проверяет AL-255 request на исходном bundle, валидирует target EnvironmentManifest, использует существующий `EnvironmentIndependenceAssessor` и оценивает только зарегистрированные адаптеры совместимости runner/resources. В L1 поддержан `runner:php-cli` (OBSERVED PHP language, CLI SAPI, совпадающий major/minor) и `max_memory_bytes` (только OBSERVED `process_memory_limit_bytes`). Неизвестные/неподдерживаемые требования блокируют admission; общий RAM не подменяет лимит процесса. `HUMAN_REVIEW_REQUIRED` означает только передачу человеку на рассмотрение, а не APPROVED. Human decision/signature и execution authorization не создаются; target-side sandbox enforcement остаётся `NOT_ASSESSED`. См. [AL-AR04-256](../architecture/00AR-04_AL-AR04-256_TARGET_NODE_ADMISSION_GATE.md) и [EXP-132](../experiments/132_AL256_TARGET_NODE_ADMISSION_VALIDATION_PLAN.md).

## 19. Интеграция AL-257 — human approval record

AL-257 использует существующий AL-182 `REVIEW_DECISION_RECORDED` event type и CAS append; новой таблицы/миграции не добавляет. Root-pinned Ed25519 certificate связывает signer subject/key, REPLAY_APPROVER role, permission и exact experiment/workflow/target allowlists. Подписанное решение привязано к request/report/target digests, nonce, сроку до 900 секунд и `INDEPENDENT_REPLAY_ONCE`. Решение сохраняется только после AL-182 integrity check. `APPROVED_REVOCATION_UNCHECKED` не является execution authorization: revocation status, trusted time и происхождение unsigned AL-256 report остаются неподтверждёнными. AL-258 обязан повторно выполнить AL-255/256 проверки и проверить revocation до исполнения. См. [AL-AR04-257](../architecture/00AR-04_AL-AR04-257_HUMAN_APPROVAL_RECORD.md) и [EXP-133](../experiments/133_AL257_HUMAN_APPROVAL_VALIDATION_PLAN.md).

## 20. Источники

См. [Research 14 — вычислительная среда, provenance и воспроизводимость](../sources/14_COMPUTATIONAL_ENVIRONMENT_PROVENANCE_AND_REPRODUCIBILITY.md) и [EXP-118 — план валидации AL-186](../experiments/118_AL186_ENVIRONMENT_AND_REPRODUCIBILITY_VALIDATION_PLAN.md).
