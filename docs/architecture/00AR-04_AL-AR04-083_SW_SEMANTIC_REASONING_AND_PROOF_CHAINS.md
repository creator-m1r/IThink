# AL083-SW-SEMANTIC-REASONING-001 — Проверяемое рассуждение над семантическими представлениями

**Parent:** AL083-SW-SEMANTIC-CANONICALIZATION-001  
**Requirement source:** AL083-SW-REQ-INTERPRETATION-001  
**Owner:** existing AL-AR04-083 owner  
**Status:** SPECIFICATION / NOT IMPLEMENTED  
**Normative effect:** NONE until explicit owner approval

## 1. Назначение и границы

Профиль определяет, как IThink строит проверяемые reasoning cases из неизменяемых SemanticRepresentation, применяет типизированные правила вывода, ведёт реестр предпосылок и неизвестного, формирует proof obligations, ищет контрпримеры и публикует ограниченные выводы с полной трассировкой.

Это не утверждение о сознании, универсальном интеллекте или доступе к абсолютной истине. Профиль не заменяет интерпретацию источника, доменную экспертизу, решения владельцев, runtime-доказательства безопасности и человеческое суждение. Он не создаёт отдельную World Model, онтологию, память, реестр истины или контроллер решений.

Обязательное разделение: источник сообщает; интерпретатор предлагает смысл; семантическое представление кодирует его; reasoning выводит кандидат при заданных предпосылках и правилах; proof evaluator проверяет доказанность; уполномоченный владелец решает допустимость применения. Повторение вывода моделями не превращает его в факт источника.

## 2. Эпистемические классы

Каждое утверждение сохраняет отдельный класс: SOURCE_ASSERTED, DIRECTLY_OBSERVED, MEASURED, OWNER_ACCEPTED, DEDUCED, INDUCTIVE_SUPPORT, ABDUCTIVE_HYPOTHESIS, ANALOGICAL_PROPOSAL, MODEL_PROPOSED, UNKNOWN, DISPUTED, REVOKED_OR_STALE.

Классы не являются одной числовой шкалой уверенности. UNKNOWN не означает false; отсутствие не означает отрицание; гипотеза не является фактом; confidence не меняет эпистемический класс.

## 3. Типы рассуждения

- **Deduction:** PROVED_IN_SCOPE допустим только при установленных предпосылках, применимости версионированного правила, сохранении области действия и закрытии всех обязательных proof obligations. Доказательство относится к формализованным предпосылкам, а не доказывает истинность описания мира.
- **Induction:** сохраняет выборку, метод отбора, охват, смещения, период наблюдений и исключения. По умолчанию результат не выше SUPPORTED_NOT_PROVED.
- **Abduction:** строит конкурирующие объяснительные гипотезы, ожидаемые наблюдения, различающие эксперименты и условия опровержения. Лучшее ранжирование не превращает гипотезу в факт.
- **Analogy:** требует явного отображения отношений, непереносимых отношений, инвариантов, различий и границ переноса. Совпадения слов недостаточно.
- **Constraint propagation:** сужает пространство решений только при объявленных областях, единицах, ограничениях, версии решателя и допущениях. Пустое множество означает противоречие формальной модели, а не невозможность в реальности.
- **Causal reasoning:** разделяет временной порядок, корреляцию, механизм, вмешательство и смешивающие факторы. Одна корреляция не доказывает причинность.
- **Temporal reasoning:** типизирует точки, интервалы, длительности, календарь, часовой пояс, порядок и неопределённость. Не усиливает автоматически смысл before/during/until/within/after.
- **Classification:** возвращает кандидата класса, версию таксономии, границу решения, альтернативы, out-of-distribution статус и право abstain.

## 4. Неизменяемый контекст рассуждения

ReasoningCase связывает вопрос, целевые утверждения, ссылки на семантические представления, source/canonicalization digests, область и назначение, версии профиля и набора правил, журнал предположений, исключённые предпосылки, неизвестное, конфликты, шаги вывода, proof obligations и контрпримеры.

Снимок входных данных фиксируется до вычислений. Изменение источника, интерпретации, онтологии, словаря ролей, единиц, набора правил, решения владельца или значимого контекста делает зависимые результаты STALE. Исторические результаты сохраняются.

## 5. Алгоритм — 14 фаз

### Phase 01 — Request typing
Определить тип задачи: entailment, consistency, explanation, classification, prediction, causal analysis, necessity/sufficiency или поддерживаемая операция. Неопределённые и неподдерживаемые задачи переводить в clarification/abstention.

### Phase 02 — Scope freeze
Зафиксировать домен, период, популяцию, единицы, юрисдикцию/контекст эксплуатации, исключения и назначение. Пропущенная область действия — UNKNOWN, не универсальная область.

### Phase 03 — Evidence snapshot
Разрешить точные source snapshots, SemanticRepresentation, canonicalization receipts, решения владельцев и версии. Проверить digest, отзыв и устаревание; не подменять снимок плавающим latest во время расчёта.

### Phase 04 — Premise ledger
Создать журнал предпосылок с source span, epistemic class, владельцем, scope, validity interval, polarity, modality, quantifier и evidence ref. Не сливать похожие утверждения с разным происхождением.

### Phase 05 — Assumption ledger
Отделить явные предпосылки от допущений. Записать origin, необходимость, scope, владельца, срок и approval. Model-proposed допущения остаются pending.

### Phase 06 — Unknown and contradiction inventory
Перечислить пропуски, неоднозначности, альтернативные интерпретации, несовместимые ограничения и конфликтующие источники. Сохранить обе стороны конфликта.

### Phase 07 — Rule selection
Выбрать только зарегистрированные версионированные правила с подходящими preconditions, допустимым scope, доказательствами применимости и запретами.

### Phase 08 — Inference graph construction
Построить граф зависимостей вывода. Каждый шаг содержит premises, rule/version, conclusion, assumptions, scope, provenance, validity и limitations. Циклы оформлять отдельной fixed-point процедурой.

### Phase 09 — Rule execution and scope checks
Выполнить правило с проверкой отрицания, кванторов, модальности, исключений, условий, единиц, времени и ролей. Неподтверждённые preconditions дают CONDITIONAL/HEURISTIC/UNRESOLVED/INVALID.

### Phase 10 — Proof-obligation generation
Сформировать obligations: premise support, rule applicability, scope preservation, condition satisfaction, necessity/sufficiency, temporal order, measurement validity, quantifier coverage, negation preservation и completeness.

### Phase 11 — Counterexample and alternative search
Искать опровержения через граничные значения, альтернативные присваивания, adversarial cases, противоречивые предпосылки и доменные режимы отказа.

### Phase 12 — Independent challenge
При необходимости передать замороженные premises и claim независимому checker или человеку. Записать общие зависимости моделей, источников, правил и реализаций.

### Phase 13 — Conclusion and abstention
Выдать типизированный outcome с proof chain, unknowns и scope. При недостатке данных abstain с перечнем незакрытых obligations.

### Phase 14 — Owner routing and immutable receipt
Направить доменные решения владельцу, конфликты в AL-067, safety claims в AL-624, последствия обучения/памяти в существующие процессы. Сохранить immutable receipt; не активировать политику, обучение или deployment автоматически.

## 6. Направленность необходимости и достаточности

Для A и B различать: A необходимо для B (B implies A); A достаточно для B (A implies B); оба направления; ни одно не установлено; отношение неизвестно. Нельзя обратить импликацию. Контрпример необходимости: B истинно при A ложном. Контрпример достаточности: A истинно при B ложном. Сценарий обязан удовлетворять тем же scope и предпосылкам.

## 7. Proof obligations и доказательства

Статусы: DISCHARGED, PARTIALLY_DISCHARGED, OPEN, FAILED, BLOCKED, NOT_APPLICABLE, UNKNOWN. Закрытие требует evidence подходящего типа и scope. Цитата подтверждает трассировку, не истинность. Тест подтверждает поведение только в заявленной конфигурации. Объяснение модели не является независимым доказательством. Owner approval — полномочие на решение, а не замена технического evidence.

PARTIALLY_DISCHARGED нельзя округлить до DISCHARGED. NOT_APPLICABLE требует обоснования. Обязательные открытые или failed obligations исключают PROVED_IN_SCOPE.

## 8. Контрпримеры и фальсификация

Counterexample связывает claim, способ построения, сценарий, assumptions, scope, результат и воспроизводимость. Результаты различают REFUTES_CLAIM_IN_SCOPE, REVEALS_MISSING_CONDITION, REVEALS_SCOPE_ERROR, REVEALS_CONTRADICTION, INCONCLUSIVE и INVALID_CONSTRUCTION.

Неудачный поиск не доказывает отсутствия контрпримеров. Ограниченный поиск сообщает границы, глубину, полноту решателя и бюджет. «Не найдено» не преобразуется в «доказано», кроме полного перебора конечного домена с доказанной полнотой.

## 9. Причинное и объяснительное рассуждение

Каждый анализ отделяет наблюдаемые переменные, предполагаемые причины, временной порядок, механизм, confounders, selection effects, intervention assumptions, предсказания, альтернативные причинные графы и критерии фальсификации. Ранжирование абдуктивного объяснения не является причинным доказательством.

## 10. Противоречия и пересмотр знаний

Противоречия — first-class records. Запрещено разрешать их голосованием моделей, одним лишь приоритетом новизны, усреднением уверенности или удалением неудобной предпосылки. Проверяются полномочия источника, применимость, scope, время, определения, качество измерений и решения владельцев. При отзыве предпосылки зависимые выводы становятся STALE/RETRACTED; исторические receipts не переписываются.

## 11. Таксономия результатов

PROVED_IN_SCOPE; SUPPORTED_NOT_PROVED; PLAUSIBLE_HYPOTHESIS; REFUTED_IN_SCOPE; CONTRADICTORY_INPUT; INSUFFICIENT_INFORMATION; BLOCKED; PARTIALLY_RESOLVED; UNKNOWN; STALE; NOT_RUN. Скаляром confidence нельзя схлопывать эти категории.

## 12. Детерминизм и ресурсы

Фиксировать seed, identity реализации, digest набора правил, версии решателя, порядок обхода, точность чисел, timeout, memory budget и cutoff. Недетерминированные методы декларируют это и сохраняют реальные альтернативы. Timeout и исчерпание ресурсов не означают SAT, UNSAT, true или false.

## 13. Read-only projections

1. ReasoningCaseSummary
2. FrozenInputSnapshot
3. PremiseLedger
4. AssumptionLedger
5. UnknownInventory
6. ContradictionInventory
7. RuleApplicabilityMatrix
8. InferenceDependencyGraph
9. InferenceStepTrace
10. ConclusionLineage
11. ProofObligationMatrix
12. CounterexampleCatalog
13. NecessitySufficiencyMatrix
14. CausalHypothesisComparison
15. TemporalConstraintReport
16. MeasurementValidityReport
17. QuantifierCoverageReport
18. NegationAndPolarityAudit
19. ScopeCoverageReport
20. EvidenceClassDistribution
21. SourceTraceabilityMatrix
22. AlternativeExplanationSet
23. FalsificationPlan
24. IndependentChallengeReport
25. AbstentionExplanation
26. StalenessImpactGraph
27. OwnerRoutingReceipt
28. ReproducibilityManifest
29. ResourceLimitReport
30. ReasoningAssessmentReceipt

Проекции вычисляются из первичных записей и не имеют самостоятельных полномочий изменения.

## 14. Инварианты

- **RSN-INV-001:** Source assertions and derived conclusions remain different epistemic classes.
- **RSN-INV-002:** UNKNOWN is not false, empty, absent or NOT_APPLICABLE.
- **RSN-INV-003:** Every premise has exact provenance and scope.
- **RSN-INV-004:** Every assumption has explicit origin and acceptance status.
- **RSN-INV-005:** Model-proposed assumptions cannot silently become accepted premises.
- **RSN-INV-006:** Every inference step names a versioned rule.
- **RSN-INV-007:** Every rule application records its preconditions.
- **RSN-INV-008:** Every conclusion has a complete premise-to-rule lineage.
- **RSN-INV-009:** Negation and polarity are preserved.
- **RSN-INV-010:** Quantifier scope is preserved.
- **RSN-INV-011:** Modal and deontic force is preserved.
- **RSN-INV-012:** Necessary and sufficient relations remain directional.
- **RSN-INV-013:** Induction does not emit deductive proof.
- **RSN-INV-014:** Abduction does not emit established fact.
- **RSN-INV-015:** Analogy records disanalogies and transfer limits.
- **RSN-INV-016:** Correlation alone does not establish causality.
- **RSN-INV-017:** Temporal order does not establish causal direction.
- **RSN-INV-018:** Measurement uncertainty and units remain attached.
- **RSN-INV-019:** Contradictory premises are retained, not averaged away.
- **RSN-INV-020:** Confidence cannot discharge a proof obligation.
- **RSN-INV-021:** Similarity cannot establish entailment.
- **RSN-INV-022:** An unsearched counterexample space is not declared empty.
- **RSN-INV-023:** A bounded counterexample search reports its bounds.
- **RSN-INV-024:** Failed search is not proof of absence.
- **RSN-INV-025:** Proof obligations have typed evidence.
- **RSN-INV-026:** PARTIALLY_DISCHARGED is not DISCHARGED.
- **RSN-INV-027:** NOT_APPLICABLE requires a rationale.
- **RSN-INV-028:** Owner approval does not replace technical evidence.
- **RSN-INV-029:** Citations establish traceability, not truth.
- **RSN-INV-030:** Tests establish only behavior under their declared setup.
- **RSN-INV-031:** Independent review records shared dependencies.
- **RSN-INV-032:** Scope omissions are UNKNOWN rather than universal.
- **RSN-INV-033:** Source and semantic snapshot digests are immutable.
- **RSN-INV-034:** Rule-pack changes invalidate dependent assessments.
- **RSN-INV-035:** Ontology changes invalidate dependent assessments.
- **RSN-INV-036:** Unit-registry changes invalidate dependent assessments.
- **RSN-INV-037:** Role-dictionary changes invalidate dependent assessments.
- **RSN-INV-038:** Retraction propagates staleness to dependent conclusions.
- **RSN-INV-039:** Historical receipts are never silently overwritten.
- **RSN-INV-040:** Cycles are not disguised as acyclic proof graphs.
- **RSN-INV-041:** Fixed-point reasoning declares its convergence contract.
- **RSN-INV-042:** Solver timeout does not imply satisfiable or unsatisfiable.
- **RSN-INV-043:** Resource exhaustion cannot be converted into a proof.
- **RSN-INV-044:** Numeric precision and rounding are explicit.
- **RSN-INV-045:** Overflow behavior is explicit.
- **RSN-INV-046:** Timezone and calendar assumptions are explicit.
- **RSN-INV-047:** Conflicting source authority is routed to its owner.
- **RSN-INV-048:** AL-067 remains the semantic conflict arbitration owner.
- **RSN-INV-049:** AL-624 remains the safety proof/runtime closure owner.
- **RSN-INV-050:** AL-034 remains continuous-learning governance owner.
- **RSN-INV-051:** AL-050 and AL-074 retain consolidation and memory ownership.
- **RSN-INV-052:** AL-072 retains decision traceability ownership.
- **RSN-INV-053:** Reasoning does not autonomously mutate long-term memory.
- **RSN-INV-054:** Reasoning does not autonomously modify its own rules.
- **RSN-INV-055:** Reasoning does not activate normative policy.
- **RSN-INV-056:** Unsupported operations return explicit abstention.
- **RSN-INV-057:** Conclusions state the domain and time boundary.
- **RSN-INV-058:** Every hypothesis includes potential falsifiers.
- **RSN-INV-059:** Every causal graph lists material confounders or unknowns.
- **RSN-INV-060:** Every classification may abstain.
- **RSN-INV-061:** Out-of-distribution inputs are not forced into known classes.
- **RSN-INV-062:** Every conclusion separates evidence from interpretation.
- **RSN-INV-063:** Every unresolved issue remains visible in the result.
- **RSN-INV-064:** Every transformation is versioned and attributable.
- **RSN-INV-065:** Deterministic replay claims require reproducibility evidence.
- **RSN-INV-066:** Nondeterministic runs preserve actual candidate outputs.
- **RSN-INV-067:** Every external owner decision is bound to an immutable receipt.
- **RSN-INV-068:** Reasoning projections cannot mutate canonical source objects.
- **RSN-INV-069:** One successful inference does not validate unrelated claims.
- **RSN-INV-070:** Partial results cannot be promoted to complete results.
- **RSN-INV-071:** Contradictory evidence blocks only claims whose scope it affects.
- **RSN-INV-072:** Every final receipt lists limitations and missing evidence.

## 15. Владение и интеграция

AL083-REQ отвечает за извлечение; AL083-CAN — за представление и канонизацию; данный профиль — только за reasoning procedure и derived evidence. AL-067 сохраняет арбитраж конфликтов; AL-624 — безопасность и runtime closure; AL-034/050/072/074 — обучение, консолидацию, ответственность и память. Владелец AL-AR04-083 контролирует утверждение и переходы.

## 16. Граница реализации

Документ является спецификацией. Он не заявляет реализованный theorem prover, causal engine, SAT/SMT solver, model checker или независимый verifier. План испытаний отдельный; все сценарии NOT_STARTED.

## 17. Управление изменениями

Изменения семантики вывода, epistemic classes, rule contracts, proof-obligation discharge, outcome taxonomy и владельцев требуют версионированного ChangeRecord и review. Исторические receipts сохраняют исходную версию профиля.
