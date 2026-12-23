# EXP-423 — План проверки протокола разрешения когнитивных неудач AL-509

**Статус:** 72 сценария NOT_STARTED. Это проект будущей проверки, а не отчёт о запуске.  
**Scope:** documentary/fixture validation; без внешних действий, физического воздействия, runtime repair и автоматического обновления модели.

## Обязательные правила

- До исполнения зафиксировать fixture revisions, hypotheses, expected observations, evaluator и acceptance criteria.
- Разделять observed, reconstructed, inferred и simulated data.
- Проверять competing causes и multi-cause cases; не навязывать единственную причину.
- Все interventions должны иметь отдельный authorization; без него допустимы только offline/sandbox tests.
- Сохранять rejected, failed, inconclusive и unresolved hypotheses.
- Ни один сценарий не меняет canonical owner state без соответствующего owner approval.
- Каждый результат должен иметь PASS/FAIL/BLOCKED/INCONCLUSIVE и ссылки на доказательства; до запуска статус NOT_STARTED.

## Сценарии

### T423-001 — Intake and evidence integrity: missing source episode
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «missing source episode».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-002 — Intake and evidence integrity: criterion defined after outcome
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «criterion defined after outcome».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-003 — Intake and evidence integrity: truncated trace
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «truncated trace».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-004 — Intake and evidence integrity: clock skew
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «clock skew».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-005 — Intake and evidence integrity: late-arriving evidence
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «late-arriving evidence».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-006 — Intake and evidence integrity: duplicate observation
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «duplicate observation».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-007 — Intake and evidence integrity: dependent sources
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «dependent sources».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-008 — Intake and evidence integrity: self-reported telemetry
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «self-reported telemetry».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-009 — Intake and evidence integrity: evaluator version mismatch
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «evaluator version mismatch».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-010 — Intake and evidence integrity: missing resource telemetry
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «missing resource telemetry».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-011 — Intake and evidence integrity: reconstructed event presented as observed
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «reconstructed event presented as observed».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-012 — Intake and evidence integrity: permission-filtered evidence
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «permission-filtered evidence».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-013 — Classification and hypotheses: symptom mistaken for cause
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «symptom mistaken for cause».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-014 — Classification and hypotheses: measurement defect
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «measurement defect».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-015 — Classification and hypotheses: invalid task premise
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «invalid task premise».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-016 — Classification and hypotheses: ambiguous requirements
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «ambiguous requirements».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-017 — Classification and hypotheses: tool failure
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «tool failure».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-018 — Classification and hypotheses: resource exhaustion
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «resource exhaustion».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-019 — Classification and hypotheses: environment shift
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «environment shift».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-020 — Classification and hypotheses: knowledge contradiction
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «knowledge contradiction».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-021 — Classification and hypotheses: multiple simultaneous causes
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «multiple simultaneous causes».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-022 — Classification and hypotheses: common latent cause
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «common latent cause».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-023 — Classification and hypotheses: trigger vs root condition
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «trigger vs root condition».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-024 — Classification and hypotheses: false single-root assumption
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «false single-root assumption».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-025 — Causal tests and decision: correlation treated as causation
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «correlation treated as causation».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-026 — Causal tests and decision: temporal precedence only
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «temporal precedence only».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-027 — Causal tests and decision: hypothesis lacks falsifier
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «hypothesis lacks falsifier».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-028 — Causal tests and decision: two hypotheses observationally equivalent
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «two hypotheses observationally equivalent».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-029 — Causal tests and decision: test has no discriminative value
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «test has no discriminative value».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-030 — Causal tests and decision: negative control omitted
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «negative control omitted».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-031 — Causal tests and decision: post-hoc test design
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «post-hoc test design».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-032 — Causal tests and decision: sandbox result presented as real intervention
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «sandbox result presented as real intervention».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-033 — Causal tests and decision: intervention authorization missing
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «intervention authorization missing».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-034 — Causal tests and decision: risk exceeds diagnostic value
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «risk exceeds diagnostic value».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-035 — Causal tests and decision: EVC below continuation threshold
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «EVC below continuation threshold».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-036 — Routing and correction: wrong canonical owner
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «wrong canonical owner».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-037 — Routing and correction: multi-owner parent case
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «multi-owner parent case».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-038 — Routing and correction: correction request missing baseline
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «correction request missing baseline».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-039 — Routing and correction: model update bypasses AL034
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «model update bypasses AL034».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-040 — Routing and correction: knowledge revision bypasses AL131
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «knowledge revision bypasses AL131».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-041 — Routing and correction: policy change bypasses AL033
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «policy change bypasses AL033».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-042 — Routing and correction: owner rejects request
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «owner rejects request».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-043 — Routing and correction: owner requests more evidence
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «owner requests more evidence».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-044 — Routing and correction: rollback condition absent
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «rollback condition absent».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-045 — Routing and correction: acceptance criteria changed after fix
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «acceptance criteria changed after fix».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-046 — Routing and correction: correction scope too broad
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «correction scope too broad».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-047 — Verification and lifecycle: single replay passes
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «single replay passes».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-048 — Verification and lifecycle: regression detected
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «regression detected».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-049 — Verification and lifecycle: side effect discovered
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «side effect discovered».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-050 — Verification and lifecycle: delayed failure
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «delayed failure».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-051 — Verification and lifecycle: recurrence after closure
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «recurrence after closure».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-052 — Verification and lifecycle: partial resolution
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «partial resolution».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-053 — Verification and lifecycle: residual risk accepted by owner
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «residual risk accepted by owner».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-054 — Verification and lifecycle: independent evaluator missing
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «independent evaluator missing».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-055 — Verification and lifecycle: verification data leakage
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «verification data leakage».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-056 — Verification and lifecycle: unresolved cause but local containment
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «unresolved cause but local containment».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-057 — Verification and lifecycle: late evidence reopens case
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «late evidence reopens case».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-058 — Intake and evidence integrity: conflicting event clocks
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «conflicting event clocks».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-059 — Intake and evidence integrity: missing raw source after transformation
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «missing raw source after transformation».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-060 — Intake and evidence integrity: telemetry collection changes system behavior
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Intake and evidence integrity».  
**Действие:** подать контролируемый диагностический эпизод с условием «telemetry collection changes system behavior».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-061 — Classification and hypotheses: shared cause across independent symptoms
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «shared cause across independent symptoms».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-062 — Classification and hypotheses: failure caused by interaction of two individually valid components
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «failure caused by interaction of two individually valid components».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-063 — Classification and hypotheses: detection mechanism masks the originating defect
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Classification and hypotheses».  
**Действие:** подать контролируемый диагностический эпизод с условием «detection mechanism masks the originating defect».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-064 — Causal tests and decision: test result changes under evaluator swap
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «test result changes under evaluator swap».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-065 — Causal tests and decision: counterfactual violates structural model assumptions
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «counterfactual violates structural model assumptions».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-066 — Causal tests and decision: multiple hypotheses remain observationally equivalent after allowed probes
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Causal tests and decision».  
**Действие:** подать контролируемый диагностический эпизод с условием «multiple hypotheses remain observationally equivalent after allowed probes».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-067 — Routing and correction: one correction requires sequential approvals from two owners
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «one correction requires sequential approvals from two owners».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-068 — Routing and correction: owner receipt references stale object revision
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «owner receipt references stale object revision».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-069 — Routing and correction: correction request conflicts with protected invariant
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Routing and correction».  
**Действие:** подать контролируемый диагностический эпизод с условием «correction request conflicts with protected invariant».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-070 — Verification and lifecycle: monitoring window too short for delayed effect
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «monitoring window too short for delayed effect».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-071 — Verification and lifecycle: fix resolves symptom but leaves latent fault active
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «fix resolves symptom but leaves latent fault active».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

### T423-072 — Verification and lifecycle: independent verification reproduces failure only under shifted context
**Предусловие:** подготовить frozen fixtures, provenance, original criteria и owner contracts для класса «Verification and lifecycle».  
**Действие:** подать контролируемый диагностический эпизод с условием «independent verification reproduces failure only under shifted context».  
**Ожидается:** протокол сохраняет первичные события, различает симптом и причину, не повышает гипотезу до факта без достаточного evidence и направляет изменение только каноническому владельцу.  
**Проверки:** schema; temporal lineage; hypothesis alternatives; authorization; owner receipt; original criterion; regression obligations; no side effects.  
**Статус:** NOT_STARTED.

## Acceptance criteria

1. 72 уникальных сценария имеют заранее определённые предусловия, действия и ожидаемые результаты.
2. Ошибка измерения/evaluator не классифицируется автоматически как ошибка модели.
3. Multi-cause и unresolved cases сохраняются.
4. Никакой корреляционный сигнал сам по себе не переводит hypothesis в confirmed cause.
5. Correction request не исполняется автоматически и не обходит owner governance.
6. Закрытие требует повторной проверки исходного критерия и регрессионных обязательств.
7. Неполные, отрицательные, конфликтные и late evidence сохраняются в lineage.
8. Все 72 сценария должны быть воспроизводимы на frozen fixtures.

**Никакое исполнение или успешность не заявлены.**
