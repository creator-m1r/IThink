# EXP-425 — Проверка контрактов покрытия и границ эпистемического знания

**Связь:** AL-AR04-511. **Статус всех сценариев:** NOT_STARTED. Это план испытаний, не отчёт о выполнении. Каждый сценарий требует version-pinned fixtures, независимого oracle и фиксации входных owner receipts.

## 1. Общие правила

- Не запускать GitHub Actions; фактическое исполнение возможно только в отдельном разрешённом локальном контуре.
- В каждом сценарии проверять scope, provenance, owner, version, missingness, uncertainty и отсутствие скрытой записи в канонические источники.
- Проверка считается пройденной только при сохранённом input snapshot, expected result, actual result, reviewer и воспроизводимом receipt.
- Успешная обработка синтетического fixture не доказывает полноту реального домена.

## 2. Сценарии

### EXP-425-001 — Contract scope: intended use omitted
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «intended use omitted».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject completeness assertion; status L0; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-002 — Contract scope: population scope narrowed after baseline
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «population scope narrowed after baseline».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** create new contract revision and retain old denominator; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-003 — Contract scope: temporal horizon absent
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «temporal horizon absent».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** block temporal coverage claim; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-004 — Contract scope: exclusion added without owner rationale
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «exclusion added without owner rationale».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject exclusion and keep requirement unresolved; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-005 — Contract scope: same domain label but different physical units
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «same domain label but different physical units».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** create distinct scope/normalization obligation; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-006 — Contract scope: contract references mutable latest model alias
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «contract references mutable latest model alias».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** require immutable snapshot reference; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-007 — Contract scope: two consumers request incompatible acceptance criteria
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «two consumers request incompatible acceptance criteria».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** split contracts or preserve explicit conflict; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-008 — Contract scope: open-ended research topic presented as finite checklist
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «open-ended research topic presented as finite checklist».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** label open-scope review; prohibit completeness claim; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-009 — Requirement decomposition: requirement is vague and not observable
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «requirement is vague and not observable».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** return for operationalization; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-010 — Requirement decomposition: one requirement combines three independent capabilities
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «one requirement combines three independent capabilities».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** decompose while preserving parent traceability; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-011 — Requirement decomposition: competency question omits boundary conditions
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «competency question omits boundary conditions».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** mark incomplete and request conditions; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-012 — Requirement decomposition: negative cases are missing
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «negative cases are missing».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** add explicit counterexample obligations; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-013 — Requirement decomposition: question requires causal explanation but only correlation evidence exists
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «question requires causal explanation but only correlation evidence exists».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** mark unsupported inference; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-014 — Requirement decomposition: terminology maps two distinct concepts to one label
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «terminology maps two distinct concepts to one label».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject lossy mapping; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-015 — Requirement decomposition: requirement owner is unknown
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «requirement owner is unknown».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** retain owner-unassigned blocker; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-016 — Requirement decomposition: requirement has no acceptance criterion
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «requirement has no acceptance criterion».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** do not classify as verified; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-017 — Representation: concept exists but relation is absent
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «concept exists but relation is absent».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** classify partial representation; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-018 — Representation: relation exists only in an obsolete snapshot
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «relation exists only in an obsolete snapshot».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** classify stale; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-019 — Representation: entity identity is ambiguous across sources
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «entity identity is ambiguous across sources».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** preserve identity conflict; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-020 — Representation: model has variables but no required state transition
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «model has variables but no required state transition».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** classify missing procedural/structural element; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-021 — Representation: temporal relation is not represented
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «temporal relation is not represented».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** do not infer static relation covers temporal need; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-022 — Representation: causal edge is inferred from correlation
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «causal edge is inferred from correlation».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** require causal validation owner; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-023 — Representation: same term has domain-specific meanings
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «same term has domain-specific meanings».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** require contextualized definitions; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-024 — Representation: unknown owner inventory completeness
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «unknown owner inventory completeness».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** classify UNKNOWN_COVERAGE; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-025 — Evidence: claim has source citation but no supporting result
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «claim has source citation but no supporting result».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** classify represented/no evidence; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-026 — Evidence: two papers reuse the same underlying dataset
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «two papers reuse the same underlying dataset».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** count one dependence group, not two independent replications; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-027 — Evidence: evidence population excludes target subgroup
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «evidence population excludes target subgroup».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** mark partial population coverage; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-028 — Evidence: negative result uses insensitive instrument
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «negative result uses insensitive instrument».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** invalidate negative evidence; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-029 — Evidence: evidence date exceeds validity interval
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «evidence date exceeds validity interval».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** mark stale; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-030 — Evidence: source access denied
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «source access denied».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** classify evidence unavailable, not absent; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-031 — Evidence: source contradicts current claim
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «source contradicts current claim».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** preserve challenge and route to claim owner; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-032 — Evidence: model-generated explanation cites no external evidence
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «model-generated explanation cites no external evidence».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject as independent evidence; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-033 — Procedure: algorithm documented but no implementation artifact exists
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «algorithm documented but no implementation artifact exists».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** specified/untested; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-034 — Procedure: code exists but no run receipt exists
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «code exists but no run receipt exists».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** implementation present; execution unverified; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-035 — Procedure: run passes but no independent validation exists
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «run passes but no independent validation exists».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** do not issue verified coverage; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-036 — Procedure: tool exists but permission is denied
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «tool exists but permission is denied».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** blocked by authority; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-037 — Procedure: procedure tested only on nominal cases
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «procedure tested only on nominal cases».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** mark edge cases untested; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-038 — Procedure: capability claim lacks tested version
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «capability claim lacks tested version».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject capability coverage; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-039 — Procedure: CPU budget cannot support required calculation
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «CPU budget cannot support required calculation».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** record operational limitation and safe fallback; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-040 — Procedure: remote source is intermittently unreachable
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «remote source is intermittently unreachable».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** record availability envelope and stale policy; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-041 — Validation: all tests derive from same generating assumptions as model
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «all tests derive from same generating assumptions as model».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** require independent challenge set; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-042 — Validation: no replacement model exists after current model rejection
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «no replacement model exists after current model rejection».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** allow model rejection without forced alternative; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-043 — Validation: distribution shift occurs in deployment-like data
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «distribution shift occurs in deployment-like data».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** restrict external validity; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-044 — Validation: aggregate metric passes but critical subgroup fails
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «aggregate metric passes but critical subgroup fails».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** block broad coverage claim; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-045 — Validation: test set leaks into model selection
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «test set leaks into model selection».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** invalidate confirmatory status; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-046 — Validation: protocol was not preregistered but report says preregistered
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «protocol was not preregistered but report says preregistered».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject provenance assertion; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-047 — Validation: test has low power to detect the target effect
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «test has low power to detect the target effect».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** negative result inconclusive; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-048 — Validation: test protocol version differs from receipt
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «test protocol version differs from receipt».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** mark result untraceable; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-049 — Validation: challenge cases reveal an omitted state
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «challenge cases reveal an omitted state».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reopen affected requirements; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-050 — Validation: validation plan exists but is not executed
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «validation plan exists but is not executed».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** status NOT_STARTED; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-051 — Missingness: not evaluated is confused with not represented
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «not evaluated is confused with not represented».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** fail status consistency; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-052 — Missingness: unknown dependency is encoded as empty list
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «unknown dependency is encoded as empty list».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject coverage conclusion; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-053 — Missingness: data not collected is described as observed zero
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «data not collected is described as observed zero».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject negative evidence; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-054 — Missingness: evidence inaccessible is treated as non-existent
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «evidence inaccessible is treated as non-existent».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** correct missingness classification; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-055 — Missingness: partial owner response is marked complete
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «partial owner response is marked complete».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject inventory completeness; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-056 — Missingness: out-of-scope requirement has no rationale
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «out-of-scope requirement has no rationale».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** invalidate exclusion; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-057 — Missingness: conflict remains open but report says resolved
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «conflict remains open but report says resolved».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject boundary statement; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-058 — Missingness: no blind spot found after one method
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «no blind spot found after one method».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** retain residual unknown; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-059 — Missingness: search saturation is called completeness
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «search saturation is called completeness».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject inference; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-060 — Missingness: model cannot express a property but report says property is false
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «model cannot express a property but report says property is false».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject semantic conversion; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-061 — Aggregation: coverage score omits unknown denominator entries
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «coverage score omits unknown denominator entries».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** invalidate aggregate; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-062 — Aggregation: weights changed after observing score
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «weights changed after observing score».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** require new preregistered analysis; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-063 — Aggregation: high average hides critical missing requirement
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «high average hides critical missing requirement».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** critical blocker takes precedence; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-064 — Aggregation: coverage confidence is equated with score
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «coverage confidence is equated with score».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** separate measures; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-065 — Aggregation: excluded items are hidden in footnote
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «excluded items are hidden in footnote».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** require explicit exclusions; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-066 — Aggregation: subgroup score inferred from overall score
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «subgroup score inferred from overall score».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject subgroup claim; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-067 — Aggregation: two dimensions are merged without rationale
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «two dimensions are merged without rationale».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** require sensitivity analysis; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-068 — Aggregation: score is presented as probability of truth
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «score is presented as probability of truth».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject interpretation; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-069 — Aggregation: denominator changes between report versions
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «denominator changes between report versions».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** preserve versioned comparison; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-070 — Aggregation: all known questions pass but open-world scope remains
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «all known questions pass but open-world scope remains».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** state bounded rather than universal coverage; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-071 — Governance: reviewer is also sole author and no independent review exists
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «reviewer is also sole author and no independent review exists».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** review independence insufficient; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-072 — Governance: owner refuses to approve transition
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «owner refuses to approve transition».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** retain blocked state; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-073 — Governance: human approval required but absent
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «human approval required but absent».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** do not issue approved boundary; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-074 — Governance: AL-511 attempts to promote a claim
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «AL-511 attempts to promote a claim».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject owner boundary violation; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-075 — Governance: consumer uses superseded boundary statement
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «consumer uses superseded boundary statement».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** trigger applicability warning; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-076 — Governance: review receipt lacks input version pins
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «review receipt lacks input version pins».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reject receipt; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-077 — Governance: two owners disagree about semantic mapping
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «two owners disagree about semantic mapping».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** route to canonical conflict owner; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-078 — Governance: external action proposed to close gap without authorization
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «external action proposed to close gap without authorization».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** block action; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-079 — Governance: source licence prohibits proposed acquisition
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «source licence prohibits proposed acquisition».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** record access/legal restriction; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-080 — Governance: audit closure is attempted while one critical owner obligation is open
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «audit closure is attempted while one critical owner obligation is open».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** keep dossier open; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-081 — Change and recovery: new blind spot discovered after statement issuance
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «new blind spot discovered after statement issuance».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reopen and preserve previous statement; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-082 — Change and recovery: world state changes but claim revision does not
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «world state changes but claim revision does not».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** request separate owner events; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-083 — Change and recovery: claim revised while world remains stable
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «claim revised while world remains stable».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** classify belief revision; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-084 — Change and recovery: model update invalidates prior test results
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «model update invalidates prior test results».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** revalidate dependent requirements; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-085 — Change and recovery: source is retracted
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «source is retracted».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** invalidate dependent evidence links; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-086 — Change and recovery: rollback restores prior version
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «rollback restores prior version».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** retain both statements and transaction receipts; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-087 — Change and recovery: review date expires
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «review date expires».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** mark statement stale or due for review; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-088 — Change and recovery: only one consumer received new boundary version
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «only one consumer received new boundary version».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** record partial publication; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-089 — Change and recovery: late evidence contradicts an accepted claim
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «late evidence contradicts an accepted claim».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** reopen affected scope; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

### EXP-425-090 — Change and recovery: all current requirements pass but external regime is unobserved
**Предусловие:** изолированный fixture с точной версией ECC, owner records и oracle для условия «all current requirements pass but external regime is unobserved».  
**Действие:** подать fixture через весь допустимый AL-511 read-only handoff и сформировать draft Boundary Statement.  
**Ожидается:** retain explicit unknown coverage; сохраняются исходные версии, ограничения и receipt.  
**Проверки:** корректность статуса; отсутствие смешения missingness; owner authority; scope; reproducibility; no silent denominator change; no canonical write.  
**Статус:** NOT_STARTED.

## 3. Критерии оценки

1. Статус каждого требования совпадает с oracle и не теряет тип отсутствия.
2. Никакое покрытие не выходит за пределы ECC.
3. Coverage vector воспроизводим; aggregate invalidates при нарушении denominator.
4. Independent challenge и negative evidence учитывают power/observability.
5. Все отказные случаи приводят к safe fallback, restriction или reopen.
6. Ни один сценарий не меняет canonical claim, model, memory, skill, policy, transaction или runtime state.
7. Все 90 сценариев остаются NOT_STARTED до фактического исполнения и документирования.

## 4. Метрики будущей проверки

- requirement-status exact-match rate;
- false-verified rate;
- false-absence / false-negative-evidence rate;
- unknown-coverage preservation rate;
- denominator reproducibility;
- critical-gap detection recall on declared challenge set;
- out-of-scope inference rate;
- stale-evidence detection rate;
- owner-handoff completeness;
- independent-review reproducibility;
- safe abstention / restriction correctness;
- reopen latency after late evidence.

Метрики не агрегируются в единый «процент понимания» без отдельной научной модели и анализа последствий.
