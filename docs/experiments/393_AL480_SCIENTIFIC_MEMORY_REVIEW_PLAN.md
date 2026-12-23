# EXP-393 — План документальной проверки AL-480

**Статус:** NOT_STARTED. **Тип:** документальный обзор и архитектурная проверка.

## Цель
Проверить требования к научной памяти: различение эпизодов и обобщений, provenance, контекст, консолидация, schema formation, reconsolidation, theory versioning, drift, retrieval и согласованность владельцев.

## Правила
1. Все 96 сценариев остаются NOT_STARTED до фактического выполнения.
2. Не смешивать biological replay с software replay.
3. Различать memory consolidation и scientific validation.
4. Сохранять контрпримеры, версии, provenance, неопределённость и границы применимости.
5. Не считать каждое извлечение reconsolidation.
6. Не удалять эпизодические основания при формировании схем.
7. Не создавать новых canonical owners.
8. Не проводить эксперименты на людях/животных, клинические процедуры, neural recordings/stimulation.
9. Не запускать CI/GitHub Actions.

## Сценарии — 96 (8 групп × 12)

### G1 — Knowledge items, claims and epistemic status

- **T393-001** — Observation stored as universal law. **Статус:** NOT_STARTED.
- **T393-002** — Definition confused with empirical claim. **Статус:** NOT_STARTED.
- **T393-003** — Model confused with reality. **Статус:** NOT_STARTED.
- **T393-004** — Hypothesis marked as established fact. **Статус:** NOT_STARTED.
- **T393-005** — Evidence link missing from claim. **Статус:** NOT_STARTED.
- **T393-006** — Epistemic status reduced to true/false. **Статус:** NOT_STARTED.
- **T393-007** — Composite claim not decomposed. **Статус:** NOT_STARTED.
- **T393-008** — Normative preference stored as empirical fact. **Статус:** NOT_STARTED.
- **T393-009** — Open question filled by unsupported inference. **Статус:** NOT_STARTED.
- **T393-010** — Historical statement loses date. **Статус:** NOT_STARTED.
- **T393-011** — Theory and teaching simplification conflated. **Статус:** NOT_STARTED.
- **T393-012** — Unknown represented as false. **Статус:** NOT_STARTED.

### G2 — Provenance, versions and source lineage

- **T393-013** — Primary source replaced by generated summary. **Статус:** NOT_STARTED.
- **T393-014** — Citation chain broken. **Статус:** NOT_STARTED.
- **T393-015** — Dataset lineage missing. **Статус:** NOT_STARTED.
- **T393-016** — Same source duplicated as separate knowledge. **Статус:** NOT_STARTED.
- **T393-017** — License omitted. **Статус:** NOT_STARTED.
- **T393-018** — Standard version omitted. **Статус:** NOT_STARTED.
- **T393-019** — Analysis version missing. **Статус:** NOT_STARTED.
- **T393-020** — Source correction not propagated. **Статус:** NOT_STARTED.
- **T393-021** — Automated extraction lacks model provenance. **Статус:** NOT_STARTED.
- **T393-022** — Quotation context lost. **Статус:** NOT_STARTED.
- **T393-023** — Derived schema has no source links. **Статус:** NOT_STARTED.
- **T393-024** — Retrieval cannot reconstruct origin. **Статус:** NOT_STARTED.

### G3 — Episodic memory, schemas and abstraction

- **T393-025** — Single episode generalized to a rule. **Статус:** NOT_STARTED.
- **T393-026** — Repeated cases merged without differences. **Статус:** NOT_STARTED.
- **T393-027** — Schema candidate not marked provisional. **Статус:** NOT_STARTED.
- **T393-028** — Counterexample dropped during consolidation. **Статус:** NOT_STARTED.
- **T393-029** — Episodic details lost after abstraction. **Статус:** NOT_STARTED.
- **T393-030** — Surface similarity mistaken for structural relation. **Статус:** NOT_STARTED.
- **T393-031** — Schema distorts recalled event. **Статус:** NOT_STARTED.
- **T393-032** — No held-out cases for generalization. **Статус:** NOT_STARTED.
- **T393-033** — Frequency mistaken for evidence strength. **Статус:** NOT_STARTED.
- **T393-034** — Distinct episodes merged into one. **Статус:** NOT_STARTED.
- **T393-035** — Salient event overweights schema. **Статус:** NOT_STARTED.
- **T393-036** — Schema cannot explain original cases. **Статус:** NOT_STARTED.

### G4 — Context, transfer and applicability boundaries

- **T393-037** — Population boundary omitted. **Статус:** NOT_STARTED.
- **T393-038** — Time interval omitted. **Статус:** NOT_STARTED.
- **T393-039** — Equipment version changed. **Статус:** NOT_STARTED.
- **T393-040** — Domain transfer assumed without evidence. **Статус:** NOT_STARTED.
- **T393-041** — Scale invariance assumed. **Статус:** NOT_STARTED.
- **T393-042** — Environmental condition ignored. **Статус:** NOT_STARTED.
- **T393-043** — Jurisdiction missing for regulation. **Статус:** NOT_STARTED.
- **T393-044** — Unit mismatch during integration. **Статус:** NOT_STARTED.
- **T393-045** — Population shift mistaken for theory failure. **Статус:** NOT_STARTED.
- **T393-046** — Contextual exception generalized. **Статус:** NOT_STARTED.
- **T393-047** — Method limitations lost in summary. **Статус:** NOT_STARTED.
- **T393-048** — Out-of-domain case treated as contradiction. **Статус:** NOT_STARTED.

### G5 — Integration, conflicts and theory revision

- **T393-049** — Conflicting definitions silently merged. **Статус:** NOT_STARTED.
- **T393-050** — Synonyms treated as identical concepts. **Статус:** NOT_STARTED.
- **T393-051** — Homonyms merged across disciplines. **Статус:** NOT_STARTED.
- **T393-052** — Alternative theory deleted. **Статус:** NOT_STARTED.
- **T393-053** — Contradiction erased by averaging. **Статус:** NOT_STARTED.
- **T393-054** — Theory revision lacks prior version. **Статус:** NOT_STARTED.
- **T393-055** — Anomaly dismissed before measurement audit. **Статус:** NOT_STARTED.
- **T393-056** — New evidence not compared with old schema. **Статус:** NOT_STARTED.
- **T393-057** — Conceptual drift untracked. **Статус:** NOT_STARTED.
- **T393-058** — Theory successor loses preserved invariants. **Статус:** NOT_STARTED.
- **T393-059** — Cause inferred from correlation. **Статус:** NOT_STARTED.
- **T393-060** — Unresolved conflict hidden. **Статус:** NOT_STARTED.

### G6 — Consolidation, replay and memory transformation

- **T393-061** — Consolidation removes provenance. **Статус:** NOT_STARTED.
- **T393-062** — Replay analogy treated as literal software mechanism. **Статус:** NOT_STARTED.
- **T393-063** — Compression loses numerical ranges. **Статус:** NOT_STARTED.
- **T393-064** — Derived summary irreversible. **Статус:** NOT_STARTED.
- **T393-065** — Interference unmonitored. **Статус:** NOT_STARTED.
- **T393-066** — Old knowledge inaccessible after new learning. **Статус:** NOT_STARTED.
- **T393-067** — Reconsolidation treated as guaranteed edit. **Статус:** NOT_STARTED.
- **T393-068** — Sleep replay described as universal mechanism. **Статус:** NOT_STARTED.
- **T393-069** — Animal evidence generalized to humans. **Статус:** NOT_STARTED.
- **T393-070** — Memory stability equated with truth. **Статус:** NOT_STARTED.
- **T393-071** — Forgetting confused with retrieval failure. **Статус:** NOT_STARTED.
- **T393-072** — One representation erases context-specific memories. **Статус:** NOT_STARTED.

### G7 — Stability, drift, obsolescence and retrieval

- **T393-073** — Outdated standard presented as current. **Статус:** NOT_STARTED.
- **T393-074** — Distribution drift undetected. **Статус:** NOT_STARTED.
- **T393-075** — Old theory status not timestamped. **Статус:** NOT_STARTED.
- **T393-076** — No review trigger for unstable knowledge. **Статус:** NOT_STARTED.
- **T393-077** — Confidence and evidence quality conflated. **Статус:** NOT_STARTED.
- **T393-078** — No retrieval of exceptions. **Статус:** NOT_STARTED.
- **T393-079** — Missing knowledge treated as negative evidence. **Статус:** NOT_STARTED.
- **T393-080** — Obsolete tool assumptions persist. **Статус:** NOT_STARTED.
- **T393-081** — Repeated mentions counted as independent replications. **Статус:** NOT_STARTED.
- **T393-082** — Uncertainty lost in explanation. **Статус:** NOT_STARTED.
- **T393-083** — Confidence score ignores domain. **Статус:** NOT_STARTED.
- **T393-084** — Historical truth erased by present revision. **Статус:** NOT_STARTED.

### G8 — Owner boundaries, explanations and safety

- **T393-085** — AL-480 creates second memory owner. **Статус:** NOT_STARTED.
- **T393-086** — AL-480 creates second World Model. **Статус:** NOT_STARTED.
- **T393-087** — AL-480 duplicates semantic network. **Статус:** NOT_STARTED.
- **T393-088** — AL-480 duplicates abstraction owner. **Статус:** NOT_STARTED.
- **T393-089** — World Model mutated outside AL-423. **Статус:** NOT_STARTED.
- **T393-090** — Confidence updated outside AL-435. **Статус:** NOT_STARTED.
- **T393-091** — Learning trajectory duplicated outside AL-214. **Статус:** NOT_STARTED.
- **T393-092** — External publication inferred from stored knowledge. **Статус:** NOT_STARTED.
- **T393-093** — Clinical/animal experiment proposed. **Статус:** NOT_STARTED.
- **T393-094** — Neural recording/stimulation proposed. **Статус:** NOT_STARTED.
- **T393-095** — Review scenario marked complete without execution. **Статус:** NOT_STARTED.
- **T393-096** — CI/GitHub Actions launched. **Статус:** NOT_STARTED.

## Критерии приёмки
- 96 уникальных сценариев T393-001–T393-096, восемь групп по 12.
- Каждый сценарий остаётся NOT_STARTED до выполнения.
- Источники и алгоритмы имеют взаимные ссылки.
- Не создаются новые owners для memory, semantic integration, abstraction, learning, confidence, World Model or provenance.
