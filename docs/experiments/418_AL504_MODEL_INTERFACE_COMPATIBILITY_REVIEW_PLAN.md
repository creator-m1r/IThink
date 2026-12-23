# EXP-418 — План проверки интерфейсной совместимости научных моделей

**Связанный пакет:** AL-AR04-504. **Тип:** documentary validation plan.  
**Статус:** 96 сценариев, 8 групп × 12; все NOT_STARTED. Фактических результатов нет.

## G1 — Смысл и типы портов

- **T504-001** — Two ports share a name but denote different scientific quantities. **Статус:** NOT_STARTED.
- **T504-002** — Two differently named ports resolve to the same semantic entity. **Статус:** NOT_STARTED.
- **T504-003** — A port has no semantic reference and must remain underspecified. **Статус:** NOT_STARTED.
- **T504-004** — Scalar and vector ports are connected without an explicit mapping. **Статус:** NOT_STARTED.
- **T504-005** — Tensor rank or index convention differs between components. **Статус:** NOT_STARTED.
- **T504-006** — Missing values are encoded as zero in one component and null in another. **Статус:** NOT_STARTED.
- **T504-007** — A latent state is connected to an observation port. **Статус:** NOT_STARTED.
- **T504-008** — A state variable is confused with a control parameter. **Статус:** NOT_STARTED.
- **T504-009** — The same JSON type hides different physical meanings. **Статус:** NOT_STARTED.
- **T504-010** — A derived quantity has no derivation trace. **Статус:** NOT_STARTED.
- **T504-011** — A category label differs across two controlled vocabularies. **Статус:** NOT_STARTED.
- **T504-012** — The target quantity changes meaning between operating regimes. **Статус:** NOT_STARTED.

## G2 — Единицы, координаты и conventions

- **T504-013** — One component reports meters and another expects millimeters. **Статус:** NOT_STARTED.
- **T504-014** — Two values share a dimension but represent different physical quantities. **Статус:** NOT_STARTED.
- **T504-015** — Temperature uses Celsius in one component and Kelvin in another. **Статус:** NOT_STARTED.
- **T504-016** — A conversion applies a multiplicative factor where an offset is required. **Статус:** NOT_STARTED.
- **T504-017** — Coordinate origins differ between components. **Статус:** NOT_STARTED.
- **T504-018** — One frame is left-handed and the other right-handed. **Статус:** NOT_STARTED.
- **T504-019** — A flow is positive in opposite directions in two models. **Статус:** NOT_STARTED.
- **T504-020** — A vector basis differs despite identical array shape. **Статус:** NOT_STARTED.
- **T504-021** — A transform is valid only in a restricted spatial region. **Статус:** NOT_STARTED.
- **T504-022** — A projection loses a component needed by the target phenomenon. **Статус:** NOT_STARTED.
- **T504-023** — A dimensional equation contains a unit-inconsistent coefficient. **Статус:** NOT_STARTED.
- **T504-024** — A pressure port differs between absolute and gauge reference. **Статус:** NOT_STARTED.

## G3 — Время и масштаб

- **T504-025** — One component uses continuous time and the other discrete event time. **Статус:** NOT_STARTED.
- **T504-026** — Two components have different clock domains. **Статус:** NOT_STARTED.
- **T504-027** — Sampling intervals differ from the physical timescale of the process. **Статус:** NOT_STARTED.
- **T504-028** — An output is updated asynchronously but consumed synchronously. **Статус:** NOT_STARTED.
- **T504-029** — A sample-and-hold assumption is implicit in one component. **Статус:** NOT_STARTED.
- **T504-030** — A delayed signal is treated as instantaneous. **Статус:** NOT_STARTED.
- **T504-031** — Temporal interpolation hides a short-lived transient. **Статус:** NOT_STARTED.
- **T504-032** — One model uses daily aggregates and another requires minute-scale dynamics. **Статус:** NOT_STARTED.
- **T504-033** — An event timestamp and a wall-clock timestamp are conflated. **Статус:** NOT_STARTED.
- **T504-034** — A multi-rate link requires orchestration beyond the audit scope. **Статус:** NOT_STARTED.
- **T504-035** — A time-zone offset is mistaken for elapsed physical time. **Статус:** NOT_STARTED.
- **T504-036** — A model's update order changes the interpretation of a shared state. **Статус:** NOT_STARTED.

## G4 — Состояния, границы и физические ограничения

- **T504-037** — Two components both write the same shared state. **Статус:** NOT_STARTED.
- **T504-038** — A port is declared output in one model but mutable state in another. **Статус:** NOT_STARTED.
- **T504-039** — Initial conditions are mistaken for boundary conditions. **Статус:** NOT_STARTED.
- **T504-040** — One component is used outside its declared parameter range. **Статус:** NOT_STARTED.
- **T504-041** — A regime transition invalidates a component's assumptions. **Статус:** NOT_STARTED.
- **T504-042** — Mass balance fails because a boundary flux is omitted. **Статус:** NOT_STARTED.
- **T504-043** — A flux is counted twice after coupling. **Статус:** NOT_STARTED.
- **T504-044** — A conservation claim lacks domain provenance. **Статус:** NOT_STARTED.
- **T504-045** — Two components define different control volumes. **Статус:** NOT_STARTED.
- **T504-046** — Grid resolutions differ and remapping is required. **Статус:** NOT_STARTED.
- **T504-047** — A forbidden state in one component is reachable through the proposed link. **Статус:** NOT_STARTED.
- **T504-048** — An unmodeled external forcing term is required by the receiving component. **Статус:** NOT_STARTED.

## G5 — Формализмы и неопределённость

- **T504-049** — A deterministic component consumes a stochastic distribution without a declared summary rule. **Статус:** NOT_STARTED.
- **T504-050** — A stochastic model's single seeded trajectory is mistaken for its distribution. **Статус:** NOT_STARTED.
- **T504-051** — Epistemic uncertainty is converted to aleatoric noise. **Статус:** NOT_STARTED.
- **T504-052** — Covariance is dropped during coordinate transformation. **Статус:** NOT_STARTED.
- **T504-053** — Two components reuse the same training dataset but appear independent. **Статус:** NOT_STARTED.
- **T504-054** — A black-box port omits an internal variable required by the coupling. **Статус:** NOT_STARTED.
- **T504-055** — An ODE component is connected to a discrete-event model without a timing contract. **Статус:** NOT_STARTED.
- **T504-056** — A PDE mesh and agent-based spatial grid have different resolutions. **Статус:** NOT_STARTED.
- **T504-057** — A lossy aggregation is labeled reversible. **Статус:** NOT_STARTED.
- **T504-058** — An adapter's error is not propagated. **Статус:** NOT_STARTED.
- **T504-059** — Non-associative transformations are applied in different orders. **Статус:** NOT_STARTED.
- **T504-060** — An ensemble statistic is connected to an individual-agent state. **Статус:** NOT_STARTED.

## G6 — Совместимость и ремонт

- **T504-061** — All port types match but semantic meanings do not. **Статус:** NOT_STARTED.
- **T504-062** — All semantic meanings match but valid ranges do not overlap. **Статус:** NOT_STARTED.
- **T504-063** — A pair is conditionally compatible only under a bounded regime. **Статус:** NOT_STARTED.
- **T504-064** — One mandatory port is undocumented. **Статус:** NOT_STARTED.
- **T504-065** — A component pair is compatible but the full composition contains an incompatible cycle. **Статус:** NOT_STARTED.
- **T504-066** — A suggested adapter would violate a conservation constraint. **Статус:** NOT_STARTED.
- **T504-067** — A repair requires changing the source model and must be routed to its owner. **Статус:** NOT_STARTED.
- **T504-068** — A minimal adapter is mathematically valid but scientifically irrelevant to the explanandum. **Статус:** NOT_STARTED.
- **T504-069** — A compatibility report hides one critical mismatch behind an average score. **Статус:** NOT_STARTED.
- **T504-070** — An interface exposes too few variables to preserve the target phenomenon. **Статус:** NOT_STARTED.
- **T504-071** — A proposed repair changes the meaning of the target variable. **Статус:** NOT_STARTED.
- **T504-072** — A previously compatible pair becomes incompatible after a model version update. **Статус:** NOT_STARTED.

## G7 — Provenance и независимость

- **T504-073** — Two models cite the same underlying dataset as independent support. **Статус:** NOT_STARTED.
- **T504-074** — A port transformation has no provenance record. **Статус:** NOT_STARTED.
- **T504-075** — A model version changes after compatibility assessment. **Статус:** NOT_STARTED.
- **T504-076** — A calibration constant is shared but not declared. **Статус:** NOT_STARTED.
- **T504-077** — A source has uncertain licensing or usage rights. **Статус:** NOT_STARTED.
- **T504-078** — An adapter reuses a parameter fitted on the target holdout data. **Статус:** NOT_STARTED.
- **T504-079** — A derived variable's uncertainty has no source trace. **Статус:** NOT_STARTED.
- **T504-080** — An old compatibility status is reused after scope changes. **Статус:** NOT_STARTED.
- **T504-081** — Two model versions have different boundary assumptions. **Статус:** NOT_STARTED.
- **T504-082** — A semantic mapping is disputed by domain reviewers. **Статус:** NOT_STARTED.
- **T504-083** — A compatibility claim has no evidence or rationale. **Статус:** NOT_STARTED.
- **T504-084** — A port mapping depends on a preprocessing step not included in provenance. **Статус:** NOT_STARTED.

## G8 — Архитектурные границы и handoff

- **T504-085** — AL-504 attempts to generate a missing mechanism instead of handing off. **Статус:** NOT_STARTED.
- **T504-086** — AL-137-21 requests an interface audit before composition. **Статус:** NOT_STARTED.
- **T504-087** — AL-193 supplies competing causal model families for pairwise checks. **Статус:** NOT_STARTED.
- **T504-088** — AL-436 resolves a disputed variable meaning. **Статус:** NOT_STARTED.
- **T504-089** — AL-442 receives a formal dimensional proof obligation. **Статус:** NOT_STARTED.
- **T504-090** — AL-245/030 receive a provenance conflict. **Статус:** NOT_STARTED.
- **T504-091** — AL-503 supplies target explanatory obligations. **Статус:** NOT_STARTED.
- **T504-092** — AL-502 supplies a cross-source bridge assumption. **Статус:** NOT_STARTED.
- **T504-093** — A compatibility result is incorrectly promoted to empirical support. **Статус:** NOT_STARTED.
- **T504-094** — A model is executed automatically after receiving COMPATIBLE. **Статус:** NOT_STARTED.
- **T504-095** — An assessment attempts to write directly into the World Model. **Статус:** NOT_STARTED.
- **T504-096** — A suggested adapter is silently inserted into an active theory. **Статус:** NOT_STARTED.

## Протокол будущей проверки

Каждый сценарий должен фиксировать: component refs/versions; port refs; target phenomenon; coupling purpose; semantic refs; types/shapes; units/dimensions; coordinate frames; sign conventions; temporal semantics; valid ranges/regimes; boundary and initial conditions; conservation constraints; uncertainty/covariance; provenance/dependence; proposed adapters; expected dimension-wise statuses; actual result; reviewer and deviations. Проверка не исполняет компоненты и не делает композиционный вывод из одного совпавшего атрибута.

## Метрики

- semantic mismatch detection precision/recall;
- type/shape mismatch detection;
- dimensional and unit conversion correctness;
- coordinate/sign convention mismatch detection;
- temporal synchronization and scale mismatch detection;
- valid-range and regime leakage;
- conservation/balance violation detection;
- read/write conflict detection;
- uncertainty and covariance preservation;
- provenance/dependence completeness;
- false COMPATIBLE and false INCOMPATIBLE rates;
- adapter contract completeness;
- target-phenomenon interface sufficiency;
- reviewer disagreement and unresolved status calibration.

Critical false COMPATIBLE, dropped conservation terms, lost uncertainty, and missing provenance cannot be compensated by aggregate metric scores.

## Ограничения

Все сценарии NOT_STARTED. Runtime, SQL, hardware, robotics, external actions, human/animal experiments, neural recordings/stimulation, CI and GitHub Actions не запускались. Документальный сценарий не является доказательством реальной совместимости моделей.