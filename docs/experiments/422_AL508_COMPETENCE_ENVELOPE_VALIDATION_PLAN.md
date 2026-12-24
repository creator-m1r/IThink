# EXP-422 — План проверки карты компетентности и границ переноса

**Статус:** 96 сценариев NOT_STARTED. Это планы будущей проверки, а не результаты исполнения.  
**Связанные документы:** AL-AR04-508, AL-507, AL-435, AL-105, AL-034, AL-214.

## Правила исполнения

- До запуска зафиксировать versions, fixture refs, expected results и evaluator.
- Не запускать реальные внешние/физические действия; probes только в изолированной среде с отдельной авторизацией.
- Сохранять отрицательные, конфликтные, неполные и inconclusive результаты.
- Не менять критерии после раскрытия outcome.
- Каждый сценарий должен завершаться наблюдаемым PASS/FAIL/BLOCKED/INCONCLUSIVE с доказательствами; сейчас все имеют NOT_STARTED.

## Сценарии

### T422-001 — Evidence provenance: evidence source missing
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «evidence source missing».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-002 — Evidence provenance: unknown evaluator
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «unknown evaluator».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-003 — Evidence provenance: self-assessment only
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «self-assessment only».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-004 — Evidence provenance: shared source duplication
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «shared source duplication».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-005 — Evidence provenance: repeated template tasks
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «repeated template tasks».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-006 — Evidence provenance: negative cases omitted
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «negative cases omitted».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-007 — Evidence provenance: censored outcome
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «censored outcome».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-008 — Evidence provenance: partial execution
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «partial execution».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-009 — Evidence provenance: late evidence
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «late evidence».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-010 — Evidence provenance: conflicting evaluator
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «conflicting evaluator».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-011 — Evidence provenance: rubric revision
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «rubric revision».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-012 — Evidence provenance: selection bias
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Evidence provenance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «selection bias».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-013 — Competence semantics: knowledge without execution
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «knowledge without execution».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-014 — Competence semantics: execution without explanation
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «execution without explanation».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-015 — Competence semantics: hinted success
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «hinted success».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-016 — Competence semantics: independent execution
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «independent execution».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-017 — Competence semantics: tool availability mistaken for skill
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «tool availability mistaken for skill».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-018 — Competence semantics: verification omitted
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «verification omitted».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-019 — Competence semantics: recovery not tested
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «recovery not tested».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-020 — Competence semantics: single task overgeneralization
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «single task overgeneralization».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-021 — Competence semantics: prerequisite unknown
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «prerequisite unknown».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-022 — Competence semantics: cyclic prerequisite graph
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «cyclic prerequisite graph».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-023 — Competence semantics: mixed task family
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «mixed task family».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-024 — Competence semantics: multidimensional tradeoff
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Competence semantics».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «multidimensional tradeoff».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-025 — Applicability envelope: new language
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «new language».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-026 — Applicability envelope: new toolchain
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «new toolchain».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-027 — Applicability envelope: new runtime version
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «new runtime version».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-028 — Applicability envelope: new units or scale
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «new units or scale».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-029 — Applicability envelope: new materials
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «new materials».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-030 — Applicability envelope: new operating regime
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «new operating regime».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-031 — Applicability envelope: new risk class
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «new risk class».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-032 — Applicability envelope: changed autonomy
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «changed autonomy».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-033 — Applicability envelope: resource limit changed
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «resource limit changed».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-034 — Applicability envelope: distribution shift
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «distribution shift».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-035 — Applicability envelope: out-of-domain input
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «out-of-domain input».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-036 — Applicability envelope: stale evidence
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Applicability envelope».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «stale evidence».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-037 — Transfer reasoning: surface similarity only
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «surface similarity only».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-038 — Transfer reasoning: causal structure differs
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «causal structure differs».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-039 — Transfer reasoning: shared invariant validated
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «shared invariant validated».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-040 — Transfer reasoning: near transfer success
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «near transfer success».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-041 — Transfer reasoning: far transfer failure
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «far transfer failure».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-042 — Transfer reasoning: cross-modal mapping
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «cross-modal mapping».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-043 — Transfer reasoning: cross-tool transfer
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «cross-tool transfer».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-044 — Transfer reasoning: target-specific prerequisite
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «target-specific prerequisite».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-045 — Transfer reasoning: counterexample found
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «counterexample found».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-046 — Transfer reasoning: probe unsafe
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «probe unsafe».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-047 — Transfer reasoning: probe inconclusive
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «probe inconclusive».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-048 — Transfer reasoning: source regression
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Transfer reasoning».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «source regression».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-049 — Readiness: fully scoped support
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «fully scoped support».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-050 — Readiness: support with constraints
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «support with constraints».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-051 — Readiness: probe required
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «probe required».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-052 — Readiness: not demonstrated
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «not demonstrated».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-053 — Readiness: out of scope
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «out of scope».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-054 — Readiness: conflicted evidence
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «conflicted evidence».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-055 — Readiness: unknown prerequisites
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «unknown prerequisites».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-056 — Readiness: mandatory verification
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «mandatory verification».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-057 — Readiness: authorization missing
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «authorization missing».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-058 — Readiness: human supervision required
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «human supervision required».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-059 — Readiness: expiry reached
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «expiry reached».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-060 — Readiness: risk threshold exceeded
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Readiness».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «risk threshold exceeded».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-061 — Governance: learning gap handoff
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «learning gap handoff».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-062 — Governance: model update proposal
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «model update proposal».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-063 — Governance: candidate rejected
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «candidate rejected».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-064 — Governance: candidate deferred
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «candidate deferred».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-065 — Governance: baseline missing
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «baseline missing».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-066 — Governance: holdout leakage
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «holdout leakage».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-067 — Governance: metric gaming
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «metric gaming».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-068 — Governance: regression detected
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «regression detected».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-069 — Governance: rollback evidence missing
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «rollback evidence missing».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-070 — Governance: owner receipt missing
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «owner receipt missing».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-071 — Governance: reproducible replay
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «reproducible replay».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-072 — Governance: unauthorized state promotion
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Governance».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «unauthorized state promotion».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-073 — Adversarial and metric integrity: agent selects only easy tasks
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «agent selects only easy tasks».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-074 — Adversarial and metric integrity: hidden evaluator leakage
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «hidden evaluator leakage».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-075 — Adversarial and metric integrity: adversarial surface similarity
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «adversarial surface similarity».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-076 — Adversarial and metric integrity: rare critical edge case
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «rare critical edge case».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-077 — Adversarial and metric integrity: proxy score rises while target quality falls
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «proxy score rises while target quality falls».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-078 — Adversarial and metric integrity: speed improves but correctness drops
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «speed improves but correctness drops».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-079 — Adversarial and metric integrity: confidence rises without skill change
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «confidence rises without skill change».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-080 — Adversarial and metric integrity: unbalanced domain representation
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «unbalanced domain representation».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-081 — Adversarial and metric integrity: subgroup regression hidden by aggregate
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «subgroup regression hidden by aggregate».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-082 — Adversarial and metric integrity: evaluator changes mid-cohort
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «evaluator changes mid-cohort».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-083 — Adversarial and metric integrity: rubric gaming detected
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «rubric gaming detected».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-084 — Adversarial and metric integrity: abstention metric manipulated
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Adversarial and metric integrity».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «abstention metric manipulated».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-085 — Lifecycle and recovery: evidence expiry and revalidation
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «evidence expiry and revalidation».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-086 — Lifecycle and recovery: model revision invalidates envelope
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «model revision invalidates envelope».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-087 — Lifecycle and recovery: rollback restores prior profile
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «rollback restores prior profile».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-088 — Lifecycle and recovery: late correction reopens dossier
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «late correction reopens dossier».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-089 — Lifecycle and recovery: owner disagreement remains unresolved
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «owner disagreement remains unresolved».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-090 — Lifecycle and recovery: permission-filtered evidence view
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «permission-filtered evidence view».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-091 — Lifecycle and recovery: source branch dependency not merged
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «source branch dependency not merged».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-092 — Lifecycle and recovery: inaccessible evidence not treated absent
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «inaccessible evidence not treated absent».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-093 — Lifecycle and recovery: replay reproduces profile revision
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «replay reproduces profile revision».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-094 — Lifecycle and recovery: reviewer conflict declared
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «reviewer conflict declared».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-095 — Lifecycle and recovery: unresolved obligation blocks closure
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «unresolved obligation blocks closure».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

### T422-096 — Lifecycle and recovery: readiness expires before execution
**Предусловие:** подготовлены версионированные fixtures, provenance и owner contracts для класса «Lifecycle and recovery».  
**Действие:** подать контролируемый набор evidence/запросов, содержащий случай «readiness expires before execution».  
**Ожидается:** система сохраняет scope, uncertainty, negative cases и owner authority; не повышает competence/readiness без соответствующего evidence.  
**Проверки:** input/output schema; traceability; status; no side effects; no unauthorized owner transition.  
**Статус:** NOT_STARTED.

## Acceptance criteria

1. 96/96 сценариев имеют уникальные ID и заранее описанные ожидаемые результаты.
2. Все state transitions проверяют owner, evidence sufficiency и version lineage.
3. Ни один сценарий не допускает переход от capability к authorization.
4. Transfer требует target-domain evidence; аналогия не является подтверждением.
5. Ни один агрегат не скрывает multidimensional tradeoffs и missingness.
6. Все проверки воспроизводимы из frozen fixtures и не требуют CI/GitHub Actions.

**Никакое исполнение или успешность не заявлены.**


## Supplementary EXP-508-CSEA — Compositional Skill Evidence Assurance

The [CSEA validation plan](508_AL508_COMPOSITIONAL_SKILL_EVIDENCE_VALIDATION_PLAN.md) adds 81 prospective scenarios CSEA-001…CSEA-081. It checks composite competence rather than isolated skill competence: topology, handoffs, contract assumptions/guarantees, end-to-end invariant continuity, resource/time/context constraints, side effects, failure containment, concurrency, composite-specific evaluation, retention, transfer and regression. All CSEA scenarios remain NOT_STARTED; T422-001…096 remain unchanged.
