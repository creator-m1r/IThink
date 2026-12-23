# AL-515 — Explanatory Sufficiency Invariants and Read-Only Views

**Scope:** 100 unique invariants in 10 groups; 8 read-only projections.  
**Status:** documentary contract only; no runtime validation claimed.

## Purpose

The invariants constrain a purpose-bounded explanation package that remains traceable to owner-controlled evidence, models, assumptions and source records. They do not define a new causal model, explanation generator, abstraction engine, compression algorithm or completion authority.

## 1. Question, target and intended use

**INV515-001** — Каждый dossier имеет точный explanandum reference and revision.

**INV515-002** — Вопрос why/how/what-if/how-possible/how-actually фиксируется как отдельный тип вопроса.

**INV515-003** — Contrast class указывается, если explanation contrastive.

**INV515-004** — Intended use and permitted uses не выводятся из стиля запроса.

**INV515-005** — Audience assumptions не подменяют факты о пользователе.

**INV515-006** — Target identity and configuration разрешаются через canonical owners.

**INV515-007** — Time horizon and system boundary фиксируются явно.

**INV515-008** — Смена explanandum создаёт новую contract revision.

**INV515-009** — Неопределённая постановка оставляет обязательства unresolved.

**INV515-010** — Универсальная sufficiency без declared scope запрещена.

## 2. Explanation types and claim semantics

**INV515-011** — Description не считается explanation без заявленного объяснительного отношения.

**INV515-012** — Prediction-only evidence не подтверждает causal claim.

**INV515-013** — Statistical association не переименовывается в mechanism.

**INV515-014** — Functional, causal, mechanistic, mathematical, historical and normative claims имеют разные evidence requirements.

**INV515-015** — How-possibly model не выдаётся за how-actually model.

**INV515-016** — Claim polarity, modality, quantifier and temporal scope сохраняются.

**INV515-017** — Normative requirement не представляется как empirical causal fact.

**INV515-018** — Один dossier может содержать несколько explanation modes, но их claims не смешиваются.

**INV515-019** — Каждый claim связан с source revision and epistemic status.

**INV515-020** — Coherence or fluency не доказывают truth or explanatory success.

## 3. Obligation coverage and completeness

**INV515-021** — Required obligations выводятся из contract and domain owners.

**INV515-022** — Каждое required obligation имеет status and verification method.

**INV515-023** — Каждое satisfied obligation связано с claim/evidence/model references.

**INV515-024** — Uncovered obligation остаётся видимым.

**INV515-025** — NOT_APPLICABLE требует explicit rationale and authority.

**INV515-026** — Completeness означает coverage declared obligations, не total universe of facts.

**INV515-027** — Наличие текста в ответе не считается evidence of obligation satisfaction.

**INV515-028** — One claim may support multiple obligations only when mapping is justified.

**INV515-029** — Contradictory claims не засчитываются как resolved coverage.

**INV515-030** — Changing acceptance criteria invalidates prior coverage verdict.

## 4. Evidence, fidelity and provenance

**INV515-031** — Каждый factual claim имеет evidence route or explicit unsupported/hypothesis status.

**INV515-032** — Evidence type должен соответствовать type of claim.

**INV515-033** — AL-512 correspondence receipts используются без локального переопределения.

**INV515-034** — AL-435 epistemic status and uncertainty are preserved.

**INV515-035** — Model version and applicability domain are pinned.

**INV515-036** — Negative evidence and failed tests remain in the dossier.

**INV515-037** — Source dependence is not mistaken for independent corroboration.

**INV515-038** — Evidence cutoff is recorded and reproducible.

**INV515-039** — Unsupported narrative detail cannot be silently inserted.

**INV515-040** — Fidelity is assessed separately from communicative clarity.

## 5. Mechanism, causal and contrastive structure

**INV515-041** — Mechanistic explanation identifies entities, activities, properties and organization where required.

**INV515-042** — Required intermediate links are explicitly represented.

**INV515-043** — Graph connectivity alone does not establish causal relation.

**INV515-044** — Intervention claims require authorized intervention design and receipt.

**INV515-045** — Counterfactual statements distinguish observed, modeled and hypothetical status.

**INV515-046** — Contrastive explanation discriminates target from declared alternative.

**INV515-047** — An explanation compatible with all alternatives may fail contrastive adequacy.

**INV515-048** — Competing causal mechanisms remain visible until adjudicated by owner.

**INV515-049** — Circular restatement is not accepted as explanatory mechanism.

**INV515-050** — Unidentified causal link remains unresolved rather than narrated.

## 6. Abstraction, omission and compression

**INV515-051** — Abstraction level is declared and linked to AL-437/209 owners.

**INV515-052** — Compact view does not delete canonical source details.

**INV515-053** — Each omitted detail has an OmissionJustificationRecord.

**INV515-054** — Omission is scoped to one contract and intended use.

**INV515-055** — Hard constraints, safety boundaries and normative obligations cannot be omitted when applicable.

**INV515-056** — Claim polarity, uncertainty and boundary conditions survive presentation compression.

**INV515-057** — Task-sufficiency certificate is not generalized beyond its TaskEnvelope.

**INV515-058** — Representation loss is qualified through AL-209/513 owner receipts.

**INV515-059** — Drill-down does not claim reversibility if source was irreversibly lost.

**INV515-060** — Minimality is not equated with shortest wording or fewest facts.

## 7. Depth, stopping and uncertainty

**INV515-061** — Explanatory depth is selected relative to question and domain norms.

**INV515-062** — More detail is not automatically better.

**INV515-063** — Less detail is not automatically more efficient or sufficient.

**INV515-064** — Stopping requires obligation coverage or explicit blocked status.

**INV515-065** — Stopping does not assert that no deeper explanation exists.

**INV515-066** — Residual uncertainty remains attached to claims and models.

**INV515-067** — Unknown mechanism is not replaced by plausible prose.

**INV515-068** — Competing interpretations preserve dissent and provenance.

**INV515-069** — Scope transfer requires explicit validation.

**INV515-070** — Stale model, context or evidence reopens the dossier.

## 8. Reconstructibility and independent review

**INV515-071** — Every claim dependency projection is read-only.

**INV515-072** — Every edge type retains canonical owner semantics.

**INV515-073** — Reviewer can navigate claim to evidence/model/assumption revisions.

**INV515-074** — Reconstructibility refers to retained lineage, not recovery of deleted data.

**INV515-075** — Unavailable runtime trace cannot be fabricated from source code alone.

**INV515-076** — Independent review records reviewer competence and conflicts.

**INV515-077** — Replay uses frozen inputs and exact versions where replay is technically possible.

**INV515-078** — Non-reproducible result is marked with exact gap.

**INV515-079** — Overview and detailed view resolve to same underlying dossier revision.

**INV515-080** — Review findings are append-only and superseded through versioning.

## 9. Human communication and audience

**INV515-081** — Communicative adequacy is separate from factual soundness.

**INV515-082** — Audience adaptation cannot alter claim truth conditions.

**INV515-083** — Unfamiliar terms are defined without removing technical precision.

**INV515-084** — Visual/graphical explanation preserves the same claims and uncertainty as prose.

**INV515-085** — User satisfaction is not used as sole correctness measure.

**INV515-086** — Explanation interactivity cannot change canonical source records.

**INV515-087** — Each view indicates its depth and intended audience.

**INV515-088** — Short answer may expose limitations and drill-down links.

**INV515-089** — Conflicting explanations are not hidden to make presentation simpler.

**INV515-090** — Accessibility or translation transformations preserve semantic qualifiers.

## 10. Governance, owner routing and lifecycle

**INV515-091** — AL-515 does not create a second causal or scientific reasoning engine.

**INV515-092** — AL-515 does not replace AL-436 understanding tests.

**INV515-093** — AL-515 does not replace AL-80 completion authority.

**INV515-094** — AL-515 does not replace AL-58 representation sufficiency algorithm.

**INV515-095** — AL-515 does not replace AL-437 abstraction discovery.

**INV515-096** — AL-515 does not replace AL-209 representation switching.

**INV515-097** — AL-515 does not update World Model, ontology or canonical claims.

**INV515-098** — Canonical changes are routed to owners and AL-510 governance.

**INV515-099** — Receipt expiration and reopen triggers are explicit.

**INV515-100** — Documentary L1 status is not runtime or empirical validation.

## Read-only views

### EV515-V01 — Explanation Contract and Explanandum Register
Contracts, target, question type, contrast class, intended use, audience assumptions, scope and owner manifest.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

### EV515-V02 — Explanatory Obligation Coverage Matrix
Required/optional obligations mapped to claims, evidence routes, model/trace receipts, tests and unresolved gaps.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

### EV515-V03 — Claim–Evidence–Model Lineage
Typed claim nodes and links to canonical evidence, model, assumptions, provenance, uncertainty and owner revisions.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

### EV515-V04 — Mechanism and Contrast Structure
Entities, activities, organization, intermediate steps, causal/functional relations, counterfactual commitments and competing explanations.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

### EV515-V05 — Abstraction, Omission and Loss Ledger
Presentation level, omitted detail, omission rationale, AL-58/209/513 receipts, source drill-down and reversibility limits.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

### EV515-V06 — Uncertainty, Conflict and Boundary Register
Unknowns, dissent, model assumptions, validity domain, negative evidence, boundary conditions and transfer limitations.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

### EV515-V07 — Multi-Level Explanation Navigator
Linked overview, intermediate and detailed views resolving to the same dossier revision; no canonical writes.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

### EV515-V08 — Reconstruction, Review and Receipt History
Independent reviewer replay/reconstruction, adequacy dimensions, stale triggers, supersession chain and governance routing.

**Access:** read-only. **Required keys:** dossier_id, contract_revision, evidence_cutoff, owner_revision, query_revision and intended_use. Missing lineage is rendered as missing; views cannot infer, rewrite or hide canonical data.

## View-wide requirements

1. Every row identifies exact ExplanationContract and dossier revisions.
2. Every view preserves claim type, epistemic status, source provenance and intended-use scope.
3. Owner-derived data retain owner identity, revision and validity interval.
4. Unknown, unsupported, stale, blocked and conflicted data remain visible.
5. Views never mutate canonical records, infer missing mechanisms, resolve dissent by averaging or claim universal sufficiency.
6. Every compact view has a source drill-down route or an explicit statement that source recovery is unavailable.
