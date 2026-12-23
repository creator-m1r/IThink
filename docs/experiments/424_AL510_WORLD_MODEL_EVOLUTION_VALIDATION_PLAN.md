# EXP-424 — План проверки AL-510: согласование эволюции модели мира

**Статус:** 65 сценариев NOT_STARTED. Это будущая программа испытаний; выполнение не заявляется.  
**Scope:** documentary and fixture-based validation of semantic deltas, owner routing, dependency obligations, cross-representation consistency and transaction handoffs.

## Протокол испытания

- Зафиксировать discovery package, owner, revision, digest, intended use and acceptance criteria до запуска.
- Зафиксировать before-state snapshots и версии всех участников.
- Использовать synthetic/frozen fixtures; не менять production knowledge, SQL, policy, models or external systems.
- Разделять observed, inferred, simulated and reconstructed evidence.
- Проверять успешные, отрицательные, конфликтные, частичные и unresolved исходы.
- Проверять, что AL-510 не пишет в canonical owner stores и не обходит approvals.
- Результат каждого сценария: PASS/FAIL/BLOCKED/INCONCLUSIVE; до исполнения — NOT_STARTED.

## Сценарии

### T424-001 — Discovery intake and identity: package without source digest
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «package without source digest» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-002 — Discovery intake and identity: discovery candidate not accepted by owner
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «discovery candidate not accepted by owner» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-003 — Discovery intake and identity: stale discovery revision
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «stale discovery revision» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-004 — Discovery intake and identity: intended use omitted
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «intended use omitted» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-005 — Discovery intake and identity: before snapshot incomplete
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «before snapshot incomplete» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-006 — Discovery intake and identity: same wording with changed quantifier
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «same wording with changed quantifier» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-007 — Discovery intake and identity: rename changes causal meaning
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «rename changes causal meaning» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-008 — Discovery intake and identity: refinement broadens scope
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «refinement broadens scope» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-009 — Discovery intake and identity: generalization lacks transfer evidence
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «generalization lacks transfer evidence» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-010 — Discovery intake and identity: belief revision misclassified as world update
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «belief revision misclassified as world update» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-011 — Discovery intake and identity: world update misclassified as belief revision
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «world update misclassified as belief revision» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-012 — Discovery intake and identity: two source packages share hidden ancestor
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «two source packages share hidden ancestor» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-013 — Decomposition and impact: one discovery maps to multiple claims
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «one discovery maps to multiple claims» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-014 — Decomposition and impact: concept split requires dependent query changes
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «concept split requires dependent query changes» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-015 — Decomposition and impact: new relation affects multiple models
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «new relation affects multiple models» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-016 — Decomposition and impact: dependency graph contains unknown edge
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «dependency graph contains unknown edge» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-017 — Decomposition and impact: consumer unavailable during impact analysis
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «consumer unavailable during impact analysis» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-018 — Decomposition and impact: direct impact mistaken for transitive impact
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «direct impact mistaken for transitive impact» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-019 — Decomposition and impact: unaffected consumer declaration lacks evidence
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «unaffected consumer declaration lacks evidence» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-020 — Decomposition and impact: cross-representation unit mismatch
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «cross-representation unit mismatch» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-021 — Decomposition and impact: causal direction mismatch
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «causal direction mismatch» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-022 — Decomposition and impact: temporal validity mismatch
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «temporal validity mismatch» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-023 — Decomposition and impact: model interface compatibility failure
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «model interface compatibility failure» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-024 — Decomposition and impact: retrieval consumer uses superseded revision
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «retrieval consumer uses superseded revision» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-025 — Reconciliation and governance: partial propagation creates temporary inconsistency
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «partial propagation creates temporary inconsistency» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-026 — Reconciliation and governance: temporary inconsistency accidentally published
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «temporary inconsistency accidentally published» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-027 — Reconciliation and governance: two owners propose incompatible changes
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «two owners propose incompatible changes» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-028 — Reconciliation and governance: multiple valid scoped branches
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «multiple valid scoped branches» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-029 — Reconciliation and governance: owner cannot be resolved
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «owner cannot be resolved» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-030 — Reconciliation and governance: proposer attempts self-approval
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «proposer attempts self-approval» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-031 — Reconciliation and governance: semantic owner differs from transaction coordinator
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «semantic owner differs from transaction coordinator» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-032 — Reconciliation and governance: change conflicts with invariant
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «change conflicts with invariant» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-033 — Reconciliation and governance: policy proposal bypasses policy owner
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «policy proposal bypasses policy owner» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-034 — Reconciliation and governance: model update bypasses AL034
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «model update bypasses AL034» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-035 — Reconciliation and governance: runtime consumer bypasses AL038
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «runtime consumer bypasses AL038» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-036 — Transaction and publication: transaction prepare sees stale version
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «transaction prepare sees stale version» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-037 — Transaction and publication: participant rejects prepare
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «participant rejects prepare» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-038 — Transaction and publication: partial commit across participants
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «partial commit across participants» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-039 — Transaction and publication: idempotent retry with same payload
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «idempotent retry with same payload» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-040 — Transaction and publication: idempotency key reused with different payload
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «idempotency key reused with different payload» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-041 — Transaction and publication: commit succeeds but one receipt is unavailable
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «commit succeeds but one receipt is unavailable» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-042 — Transaction and publication: rollback requested after external irreversible effect
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «rollback requested after external irreversible effect» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-043 — Transaction and publication: semantic merge loses qualifier
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «semantic merge loses qualifier» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-044 — Transaction and publication: last-write-wins hides conflict
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «last-write-wins hides conflict» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-045 — Transaction and publication: owner publishes unapproved delta
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «owner publishes unapproved delta» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-046 — Transaction and publication: publication manifest differs from dossier
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «publication manifest differs from dossier» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-047 — Post-publication verification: one representation updated but dependent model stale
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «one representation updated but dependent model stale» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-048 — Post-publication verification: published claims have correct evidence but wrong scope
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «published claims have correct evidence but wrong scope» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-049 — Post-publication verification: new concept breaks old retrieval query
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «new concept breaks old retrieval query» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-050 — Post-publication verification: model consistency holds but empirical adequacy fails
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «model consistency holds but empirical adequacy fails» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-051 — Post-publication verification: consumer uses stale cache
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «consumer uses stale cache» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-052 — Post-publication verification: new evidence reopens superseded claim
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «new evidence reopens superseded claim» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-053 — Post-publication verification: rollback restores prior version but not external side effect
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «rollback restores prior version but not external side effect» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-054 — Post-publication verification: residual inconsistency accepted with explicit owner
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «residual inconsistency accepted with explicit owner» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-055 — Post-publication verification: global consistency claimed from local checks
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «global consistency claimed from local checks» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-056 — Post-publication verification: unknown dependency later discovered
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «unknown dependency later discovered» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-057 — Post-publication verification: world update invalidates prior prediction
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «world update invalidates prior prediction» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-058 — Discovery intake and identity: one candidate yields separate world update and belief revision deltas
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Discovery intake and identity».  
**Действие:** подать change dossier с условием «one candidate yields separate world update and belief revision deltas» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-059 — Decomposition and impact: same entity has different valid-time revisions
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Decomposition and impact».  
**Действие:** подать change dossier с условием «same entity has different valid-time revisions» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-060 — Reconciliation and governance: unknown semantic mapping blocks automatic merge
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «unknown semantic mapping blocks automatic merge» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-061 — Reconciliation and governance: independent model owner approves only its own representation
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Reconciliation and governance».  
**Действие:** подать change dossier с условием «independent model owner approves only its own representation» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-062 — Transaction and publication: participant acknowledges commit but consumer cache remains stale
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «participant acknowledges commit but consumer cache remains stale» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-063 — Transaction and publication: recovery discovers one participant has advanced beyond manifest
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Transaction and publication».  
**Действие:** подать change dossier с условием «recovery discovers one participant has advanced beyond manifest» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-064 — Post-publication verification: consumer is safe only after applicability contract refresh
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «consumer is safe only after applicability contract refresh» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

### T424-065 — Post-publication verification: new discovery contradicts one delta but leaves sibling deltas valid
**Предусловие:** frozen discovery package, before-state snapshot, owner map, dependency fixture and acceptance criteria для класса «Post-publication verification».  
**Действие:** подать change dossier с условием «new discovery contradicts one delta but leaves sibling deltas valid» и пройти только разрешённые owner handoffs.  
**Ожидается:** типизированное изменение, его scope и lineage сохраняются; impact obligations направляются владельцам; неизвестное не скрывается; publication и verification не подменяют друг друга.  
**Проверки:** identity; semantic delta; temporal scope; owner authority; dependency completeness; transaction receipt; cross-representation invariants; residual risk; no direct write.  
**Статус:** NOT_STARTED.

## Acceptance criteria

1. Все 65 сценариев имеют уникальный ID, предусловие, действие, ожидаемый результат и проверки.
2. Semantic delta не может быть автоматически расширена до универсального знания.
3. Неизвестные зависимости и недоступные consumers не трактуются как отсутствие влияния.
4. AL-042, AL-050, AL-065, AL-066, AL-067 и другие owners сохраняют write authority.
5. Partial publication никогда не маркируется как глобально завершённая.
6. Post-publication verification проверяет exact published revisions against approved dossier.
7. Belief revision, world update, model update and policy update остаются разными типами операций.
8. Все rejected, blocked, partial and unresolved cases сохраняются.

**Никакое исполнение или успешность не заявлены.**
