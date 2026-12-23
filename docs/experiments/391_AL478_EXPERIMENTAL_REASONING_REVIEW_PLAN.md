# EXP-391 — План исследовательской проверки AL-478

**Статус:** NOT_STARTED. **Тип:** документальный обзор и архитектурная проверка.  
**Пакет:** AL-AR04-478; 36 evidence-analysis algorithms, 88 invariants, 10 read-only evidence views.

## Цель

Систематизировать нейронаучные, когнитивные и методологические данные о выборе научных исследований, active sampling, curiosity, expected information gain, Bayesian optimal experimental design, контролях, измерениях, preregistration, репликации и обновлении научного знания.

## Правила

1. Все 96 сценариев имеют статус NOT_STARTED; план не означает выполнения.
2. Разделять information sampling, information search, curiosity and task-directed exploration.
3. Различать model discrimination, parameter estimation, prediction, mechanism testing and discovery.
4. Учитывать priors, utility, модельную неопределённость, computational limits and misspecification.
5. Не считать expected information gain универсальной целью и не ставить его выше безопасности/этики.
6. Разделять exploratory and confirmatory analyses.
7. Не проводить эксперименты на людях/животных, клинические процедуры, neural recordings or stimulation.
8. Не запускать CI/GitHub Actions.

## Сценарии — 96 (8 групп × 12)

### G1 — Research goal, hypotheses and model discrimination

- **T391-001** — No explicit scientific goal. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-002** — Prediction target confused with mechanism. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-003** — Parameter estimation confused with model discrimination. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-004** — Explanandum shifts after design selection. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-005** — Competing models not recorded. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-006** — Only preferred model considered. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-007** — Model predictions overlap under chosen design. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-008** — No baseline model. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-009** — Hypothesis confidence mistaken for evidence. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-010** — Research question lacks operational outcome. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-011** — Target population unspecified. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-012** — Time scale missing. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

### G2 — Information value and experiment choice

- **T391-013** — Entropy reduction treated as sole objective. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-014** — Information irrelevant to target question. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-015** — Value of information ignores cost. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-016** — Negative result assumed uninformative. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-017** — Experiment selected by convenience only. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-018** — Expected information calculated under one fragile prior. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-019** — Model misspecification ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-020** — High information but unsafe design. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-021** — Expensive measurement adds little discrimination. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-022** — Decision relevance omitted. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-023** — Information gain confused with reward. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-024** — No stopping criterion for sufficient information. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

### G3 — Controls, causality and measurement

- **T391-025** — No negative control where needed. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-026** — Sham and active control conflated. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-027** — Manipulation changes multiple factors. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-028** — Measurement mistaken for intervention. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-029** — Confounder omitted. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-030** — Mediator adjusted incorrectly. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-031** — Unit of analysis mismatched. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-032** — Technical repeats counted as independent. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-033** — Instrument drift creates apparent effect. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-034** — Calibration missing. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-035** — Causal graph not specified. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-036** — Naturalistic observation overclaimed as intervention. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

### G4 — Sampling, power and statistical integrity

- **T391-037** — Sample size unjustified. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-038** — Power insufficient for null inference. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-039** — Optional stopping unaccounted. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-040** — Multiplicity ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-041** — Post-hoc exclusions. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-042** — Selection bias and attrition omitted. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-043** — Missing data mechanism ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-044** — Cluster structure ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-045** — Pseudoreplication. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-046** — No minimum effect threshold. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-047** — Subgroup analysis invented after results. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-048** — Sample does not support target population. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

### G5 — Active and adaptive information sampling

- **T391-049** — Adaptive selection history ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-050** — Active sampling confused with open search. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-051** — Curiosity diverges from task goal. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-052** — Sequential design lacks error control. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-053** — Sampling policy not recorded. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-054** — Prior mismatch distorts expected information. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-055** — Only easy-to-measure stimuli sampled. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-056** — Model disagreement not exploited. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-057** — OOD test treated as representative population. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-058** — No ecological prior. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-059** — Attention allocation biases observed sample. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-060** — Information seeking assumed to be universally reward-driven. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

### G6 — Safety, ethics and ecological validity

- **T391-061** — Human intervention without ethics approval. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-062** — Animal protocol treated as automatically permissible. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-063** — Risk-benefit analysis absent. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-064** — Non-invasive alternative ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-065** — Simulation presented as empirical evidence. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-066** — Lab control destroys ecological validity. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-067** — Field observation lacks causal control. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-068** — Unsafe experiment selected for information gain. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-069** — Privacy/data governance ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-070** — No feasible admissible design but plan proceeds. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-071** — Clinical procedure proposed without authorization. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-072** — Real-world action bypasses AL-417. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

### G7 — Preregistration, outcomes and interpretation

- **T391-073** — Preregistration after outcome knowledge. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-074** — Exploratory analysis called confirmatory. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-075** — Outcome switching. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-076** — Stopping rule changed without record. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-077** — Protocol deviations hidden. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-078** — Null result omitted. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-079** — Ambiguous outcome interpreted post hoc. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-080** — Multiple outcomes selectively reported. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-081** — Pilot setup treated as hypothesis confirmation. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-082** — Measurement failure interpreted as theoretical failure. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-083** — Outcome interpretation not mapped to alternatives. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-084** — Confidence increased by attractive narrative. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

### G8 — Replication, provenance and owner boundaries

- **T391-085** — Same dataset called independent replication. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-086** — Replication failure hidden. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-087** — Laboratory/population differences ignored. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-088** — Raw data lineage missing. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-089** — Code/instrument version absent. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-090** — Protocol history overwritten. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-091** — World Model updated before evidence review. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-092** — Confidence updated without AL-435. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-093** — Causal owner duplicated. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-094** — Experiment plan treated as action authorization. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-095** — Review scenario marked complete without execution. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.
- **T391-096** — CI/GitHub Actions launched contrary to constraint. **Проверка:** зафиксировать goal, hypotheses, design, predicted outcomes, controls, measurement validity, sample, risk/ethics, interpretation, provenance and canonical owner; статус `NOT_STARTED`.

## Критерии приёмки

- 96 уникальных сценариев T391-001–T391-096, восемь групп по 12.
- Каждый сценарий остаётся NOT_STARTED до фактического выполнения.
- Источники и алгоритмы имеют взаимные ссылки.
- Не создаются новые owners для experimental design, information seeking, planning, memory, causality or action authorization.
- Инженерные гипотезы не описываются как результаты эксперимента.
