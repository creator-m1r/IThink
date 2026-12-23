# EXP-392 — План исследовательской проверки AL-479

**Статус:** NOT_STARTED. **Тип:** документальный обзор и архитектурная проверка.  
**Пакет:** AL-AR04-479; 36 evidence-analysis algorithms, 90 invariants, 10 read-only evidence views.

## Цель

Систематизировать нейронаучные и когнитивные данные о накоплении свидетельств, оценке источников, независимости исследований, конвергенции, гетерогенности, противоречиях, достаточности и пересмотре убеждений.

## Правила

1. Все 96 сценариев имеют статус NOT_STARTED; план не означает выполнения.
2. Различать data, evidence, claim, hypothesis, confidence, truth and action permission.
3. Разделять consistency, convergence, independence and heterogeneity.
4. Не считать разные публикации независимыми, пока не проверены dataset, cohort, authorship, methods and lineage.
5. Не перемножать likelihood зависимых источников.
6. Не считать отсутствие статистической значимости доказательством отсутствия эффекта.
7. Учитывать priors, model misspecification, measurement error and publication bias.
8. Не проводить эксперименты на людях/животных, клинические процедуры, neural recordings or stimulation.
9. Не запускать CI/GitHub Actions.

## Сценарии — 96 (8 групп × 12)

### G1 — Claims, hypotheses and prior state

- **T392-001** — Compound claim not decomposed. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-002** — Hypothesis set omits plausible alternative. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-003** — No prior belief snapshot. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-004** — Claim scope changes after result. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-005** — Prediction confused with causal claim. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-006** — Mechanistic claim inferred from correlation. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-007** — Absence hypothesis omitted. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-008** — Alternative explanations not enumerated. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-009** — Subclaim support generalized to whole theory. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-010** — Time scope unspecified. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-011** — Population scope unspecified. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-012** — Claim is not falsifiable or operational. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

### G2 — Source provenance and duplication

- **T392-013** — Secondary citation treated as primary. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-014** — Duplicate preprint and article counted twice. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-015** — Same cohort reused across publications. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-016** — Reanalysis counted as independent replication. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-017** — Dataset lineage missing. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-018** — Citation chain ends without primary source. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-019** — Study version mismatch. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-020** — Unpublished source provenance unclear. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-021** — Data transformation undocumented. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-022** — Author overlap ignored. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-023** — Shared lab and protocol ignored. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-024** — Publication corrections/retractions not tracked. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

### G3 — Evidence quality and measurement

- **T392-025** — Measurement lacks construct validity. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-026** — Instrument calibration absent. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-027** — Low power interpreted as no effect. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-028** — Outcome switching unrecorded. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-029** — Post-hoc exclusions hidden. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-030** — Missing data mechanism ignored. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-031** — Unblinded assessment bias. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-032** — Selective reporting. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-033** — Proxy measure mistaken for direct observation. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-034** — Reliability confused with validity. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-035** — Study design cannot identify causal claim. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-036** — Pilot result presented as confirmatory evidence. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

### G4 — Independence, dependence and convergence

- **T392-037** — Independent samples assumed from different papers. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-038** — Correlated measurement errors ignored. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-039** — Same funding or method dependencies unexamined. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-040** — Method diversity mistaken for independence. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-041** — Multiple labs share same data source. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-042** — Common confounder produces convergence. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-043** — One evidence stream dominates synthesis. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-044** — Triangulation claims lack distinct methods. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-045** — Shared code pipeline introduces common bias. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-046** — Replication uses same sample. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-047** — Convergence and consistency conflated. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-048** — Heterogeneity erased by averaging. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

### G5 — Contradictions, null results and heterogeneity

- **T392-049** — Conflicting results averaged without explanation. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-050** — Null p-value treated as evidence of no effect. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-051** — Equivalence bounds absent. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-052** — Negative result lacks sensitivity analysis. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-053** — Context moderator ignored. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-054** — Population differences ignored. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-055** — Contradiction dismissed as bad study without basis. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-056** — Publication bias omitted. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-057** — Outlier removed post hoc. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-058** — Effect direction consistent but magnitude differs. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-059** — Conflicting methods measure different constructs. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-060** — Evidence against hypothesis omitted. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

### G6 — Quantitative synthesis and robustness

- **T392-061** — P-values mechanically combined. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-062** — Dependent likelihoods multiplied. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-063** — Prior sensitivity not assessed. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-064** — Meta-analysis ignores heterogeneity. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-065** — Bayes factor misinterpreted as posterior probability. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-066** — Confidence interval interpreted as posterior. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-067** — One study drives pooled result. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-068** — Influence analysis missing. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-069** — Model misspecification ignored. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-070** — Selective study inclusion. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-071** — Effect units/scales incompatible. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-072** — Synthesis uncertainty omitted. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

### G7 — Sufficiency, uncertainty and belief revision

- **T392-073** — Sufficiency threshold not tied to error cost. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-074** — High-risk conclusion based on weak evidence. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-075** — Reversible and irreversible decisions treated alike. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-076** — Scientific confidence confused with action permission. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-077** — Unresolved alternatives suppressed. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-078** — Need for additional experiment not assessed. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-079** — Uncertainty mistaken for evidence against claim. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-080** — Insufficient data declared support. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-081** — Premature stopping. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-082** — Decision threshold changes without explanation. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-083** — Prior update disproportionate to diagnosticity. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-084** — Old belief state overwritten. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

### G8 — Confidence, explanation and owner boundaries

- **T392-085** — Confidence not calibrated by task. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-086** — Evidence quality and subjective confidence conflated. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-087** — Explanation omits contradictory studies. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-088** — Revision has no provenance. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-089** — World Model updated outside AL-423. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-090** — Confidence updated outside AL-435. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-091** — Evidence system duplicates memory owner. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-092** — Real action authorized by evidence score. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-093** — Read-only view mutates canonical state. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-094** — Review marked complete without execution. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-095** — Clinical/human/animal procedure proposed without approval. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.
- **T392-096** — CI/GitHub Actions launched contrary to constraint. **Проверка:** зафиксировать claim, hypotheses, provenance, quality, independence, diagnosticity, contradictions, uncertainty, revision rationale and canonical owner; статус `NOT_STARTED`.

## Критерии приёмки

- 96 уникальных сценариев T392-001–T392-096, восемь групп по 12.
- Каждый сценарий остаётся NOT_STARTED до фактического выполнения.
- Источники и алгоритмы имеют взаимные ссылки.
- Не создаются новые owners для evidence integration, belief revision, memory, confidence, causal reasoning or action authorization.
- Научные и нейробиологические гипотезы не описываются как результаты эксперимента.
