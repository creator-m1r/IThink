# P-001 — проверка границ runtime-контрактов AL-AR04-073 и AL-AR04-121

**Artifact ID:** P001-RUNTIME-ALIGNMENT-001  
**Версия:** 0.1.0-draft | **Дата:** 2026-12-17  
**Статус:** DRAFT — документальная сверка архитектурных спецификаций; реализация runtime не подтверждена.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Цель и предел проверки

Проверено содержание двух архитектурных документов IThink:
- `docs/architecture/00AR-04_AL-AR04-073_UNIFIED_COGNITIVE_RUNTIME_FUNCTIONAL_SKILL_INVOCATION_SHARED_STATE_LONG_TERM_MEMORY.md`;
- `docs/architecture/00AR-04_AL-AR04-121_COMPOSITIONAL_SKILL_EXECUTION_CONTRACT_VERIFICATION_GOVERNANCE.md`.

Это сверка документальных контрактов, а не аудит исполняемого runtime. Фактические source-code types, SQL schema, serializers, validation code, storage transactions и runtime API в рамках этой проверки не подтверждены. Нельзя объявлять предлагаемые ниже структуры реализованными.

## 2. Что AL-AR04-073 документально определяет

AL-073 описывает единый когнитивный runtime, в котором навыки вызываются в пределах общей идентичности, целей, состояния, памяти, правил и ответственности. Разные функции могут исполняться последовательно или параллельно, но остаются под единым контрактом.

В документе приведены логические сущности:

### 2.1. SkillDefinition

Документальные поля:
- `skill_id`;
- `skill_version`;
- `domain`;
- `purpose`;
- `input_schema`;
- `output_schema`;
- `preconditions`;
- `contraindications`;
- `memory_permissions`;
- `dependencies`;
- `resource_limits`;
- `procedure_ref`;
- `tests_ref`;
- `maturity`.

### 2.2. SkillExecution

Документальные поля:
- `execution_id`;
- `task_id`;
- `skill_id`;
- `skill_version`;
- `contract_hash`;
- `input_refs`;
- `state`;
- `resource_usage`;
- `output_ref`;
- `validation_ref`;
- `error_ref`.

### 2.3. Invocation и общий cognitive context

AL-073 описывает пакет вызова с Invocation ID, typed input, task context, memory refs и contract hash. Входы собираются по input schema, проверяются полнота и типы, затем проверяются предусловия, полномочия, зависимости и ресурсы. Выход валидируется по output schema; несоответствие не должно превращаться в успешный результат.

Документ отдельно подчёркивает provenance, версии схем и политик, сохранение последовательности входов/навыков/решений/последствий, shared state и долгосрочную память.

**Граница:** эти поля являются документальной логической моделью AL-073. Их нельзя использовать как утверждённые имена колонок, сериализуемые структуры или сигнатуры функций без проверки реального кода.

## 3. Что AL-AR04-121 документально определяет

AL-121 описывает композицию уже определённых навыков, проверку совместимости контрактов, сохранение локальных и глобальных инвариантов, моделирование всех путей завершения и governance статусов композиции.

### 3.1. SkillContract

Документальные поля:
- `skill_id`;
- `skill_version`;
- `source_document`;
- `evidence_status`;
- `applicability_domain`;
- `input_schema`;
- `output_schema`;
- `preconditions`;
- `hold_conditions`;
- `postconditions`;
- `termination_conditions`;
- `failure_modes`;
- `recovery_contract`;
- `side_effects`;
- `resource_profile`;
- `authority_requirements`;
- `timing_model`;
- `observation_requirements`;
- `uncertainty_policy`;
- `provenance_ids`.

### 3.2. InterfaceBinding

Документальные поля:
- `binding_id`;
- `producer_skill`;
- `producer_output_path`;
- `consumer_skill`;
- `consumer_input_path`;
- `source_type`;
- `target_type`;
- `source_unit`;
- `target_unit`;
- `conversion_rule_id`;
- `null_policy`;
- `temporal_alignment_rule`;
- `provenance`;
- `validation_status`.

### 3.3. CompositeContract

Документальные поля:
- `composition_id`;
- `component_versions`;
- `entry_conditions`;
- `global_invariants`;
- `derived_preconditions`;
- `derived_hold_conditions`;
- `derived_postconditions`;
- `permitted_terminal_states`;
- `forbidden_states`;
- `assumptions`;
- `guarantees`;
- `unresolved_obligations`;
- `verification_scope`;
- `contract_version`.

AL-121 прямо запрещает считать композицию простым склеиванием последовательностей. Необходимы проверки типов, единиц, nullability, temporal semantics, provenance, resource/timing compatibility, cycles, hold conditions, cancellation, timeout, partial execution, unknown outcome и terminal states. Выход композиции не является разрешением на действие; authorization и runtime hand-off относятся к другим контурам.

## 4. Сопоставление P-001 с AL-073

| Область P-001 | Документальная точка AL-073 | Вывод |
|---|---|---|
| Версия процедуры и схема | SkillDefinition.skill_version, input/output schema | Версионирование обязательно; фактический registry format не подтверждён |
| Входной запрос | CognitiveTask, typed input, task context | P-001 должен ссылаться на task/invocation context через утверждённый контракт; конкретное поле не добавлять самостоятельно |
| Исполнение | SkillExecution | P-001 execution trace должен быть представлен как evidence/ref, не как новая отдельная identity |
| Ресурсы | resource_limits, resource_usage | P-001 ResourceLedger логически согласуется; единицы/схема runtime неизвестны |
| Результат | output_ref, validation_ref, error_ref | Manifest и evidence должны быть выходными артефактами/ссылками, но точный output schema не утверждён |
| Происхождение | provenance, contract_hash, policy/state versions | P-001 должен сохранять provenance и версии, не изобретая несовместимый формат |

## 5. Сопоставление P-001 с AL-121

| Область P-001 | Документальная точка AL-121 | Вывод |
|---|---|---|
| Snapshot manifest schema | SkillContract.input_schema/output_schema | Schema P-001 должна стать частью versioned contract после утверждения |
| Ошибки и неизвестные состояния | failure_modes, recovery_contract, uncertainty_policy | PARTIAL/BLOCKED/UNKNOWN_OUTCOME должны быть явными, не сводиться к PASS/FAIL |
| ResourceLedger | resource_profile, timing_model | Требуются типы единиц и правила измерения |
| Проверка manifest read-back | postconditions, observation_requirements | Read-back — проверяемое постусловие, evidence обязателен |
| Генератор фикстур | provenance_ids, verification_scope | Версия генератора и fixture lineage должны быть записаны |
| Будущая композиция P-001 с другими процедурами | InterfaceBinding, CompositeContract | Нельзя предполагать, что выход P-001 совместим со входом P-002/P-003 без явного binding и contract verification |

## 6. Ограничения и запреты

1. Не создавать в P-001 собственные Cognitive Identity, глобальные цели, память, внимание, планировщик или отдельную модель мира.
2. Не объявлять SnapshotManifest новым core runtime state. Это предметный артефакт/результат процедуры.
3. Не придумывать API поля Invocation/Result сверх фактических контрактов AL-073.
4. Не считать документальные поля AL-073/121 реализованными типами, SQL таблицами или программными интерфейсами.
5. Не считать `contract_hash` автоматически равным manifest_digest: scope и canonical payload могут быть разными.
6. Не считать output_ref равным файловому пути: ссылка может иметь иной storage model.
7. Не считать AL-121 компилятором схемы P-001; он описывает правила композиционной проверки, а не конкретную реализацию сериализатора.
8. Не объявлять P-001 APPROVED_FOR_SCOPED_USE только на основании согласованности документов.

## 7. Что нужно проверить в runtime-коде

Перед формализацией любого invocation/result adapter необходимо:
- найти реальный SkillDefinition/SkillExecution implementation и schema;
- найти сериализацию input_schema/output_schema;
- найти создание invocation packet и валидацию typed input;
- найти фактическое хранение contract_hash и вычисление hash;
- установить способ хранения output_ref/validation_ref/error_ref;
- установить, как runtime записывает provenance и version references;
- проверить transaction/atomicity/retry semantics;
- найти реализацию AL-121 binding/contract validation, если она существует;
- сопоставить реальный код с документами и записать расхождения отдельными findings;
- не изменять существующие runtime-контракты в рамках предметной миграции без отдельного архитектурного решения.

Если реализация отсутствует, фиксировать I0/NOT_IMPLEMENTED. Если путь не найден, фиксировать NOT_LOCATED/UNVERIFIED, а не делать вывод об отсутствии во всём репозитории без полного поиска.

## 8. Результат сверки

Документальная совместимость направления P-001 с AL-073/121 предварительно подтверждается на уровне архитектурных понятий: versioned skill, typed input/output, execution record, provenance, resource profile, explicit error states, postcondition verification и композиционные binding contracts.

**Не подтверждены:** runtime API, конкретные схемы сериализации, физическое хранение, транзакции, реализации validators, manifest format и fixture generator. Поэтому P-001, Snapshot Manifest model и fixture generator остаются DRAFT; новые API поля не назначаются.

## 9. История изменений

| Версия | Дата | Изменение |
|---|---|---|
| 0.1.0-draft | 2026-12-17 | Первая документальная сверка AL-073/121 с P-001; перечислены логические поля, соответствия, ограничения и runtime verification plan. |
