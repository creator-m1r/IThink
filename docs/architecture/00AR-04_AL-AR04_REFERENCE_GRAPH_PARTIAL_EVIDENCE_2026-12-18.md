# IThink AL-AR04 Reference Graph — Partial Evidence Register — 2026-12-18

**Repository:** creator-m1r/IThink  
**Версия:** 1.0
**Branch:** main  
**Scope:** targeted full-text extraction from 16 AL-AR04 documents in collision groups 113, 200, 214, 215, 216, 217, 218 and 234.  
**Статус:** partial reference-evidence inventory; NOT a repository-wide reverse-reference graph.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and interpretation

This register records references actually found in the complete text of selected documents. It is an intermediate evidence layer for constructing the canonical AL-AR04 identity registry and preventing a renumbering operation from silently changing semantic targets.

A textual occurrence is not automatically a dependency edge. Each occurrence must be classified as one of:
- `DECLARES_ID` — the document declares its own canonical identifier;
- `HEADER_RELATION` — the document's metadata explicitly lists a relation or dependency;
- `CONTRACT_REFERENCE` — a reference appears in an input/output/interface contract;
- `PROCEDURAL_REFERENCE` — an algorithm is called or used by a procedure;
- `EXPLANATORY_MENTION` — a discussion, comparison, example or historical mention;
- `UNCLASSIFIED_OCCURRENCE` — a text occurrence not yet semantically classified.

This pass provides exact source-document identities and the set of observed identifiers, but not every occurrence's line-level role. Therefore the identifiers below are evidence for follow-up, not permission to migrate.

## 2. Source documents inspected

The complete UTF-8 content was fetched for the following 16 documents. Blob SHAs identify the exact Git blobs inspected.

| Filename / canonical declaration | Blob SHA |
|---|---|
| AL-AR04-234 — Curiosity-Driven Knowledge-Gap Discovery and Self-Generated Question Prioritization | `2f4b3936f3f6c8df67145b2d7a10c837fc781c69` |
| AL-AR04-234 — Early Warning Signals and Forecasting System Degradation | `e62ab5d84de7c6e57ce5f571b9d55e40c6c6f895` |
| AL-AR04-113 — State Estimation / World Model Synchronization (long title) | `f8bba37e0afa421ca7360fd218ce8b29d7e096ef` |
| AL-AR04-113 — Situation Awareness / World Model Synchronization (short title) | `db25cf6656a167cf6a98d1d81747e936e380adab` |
| AL-AR04-200 — Memory-Grounded Teaching Knowledge Retrieval and Curriculum Assembly | `15fe85ccfbf7d83595d8202ceadc225ce665b45e` |
| AL-AR04-200 — Multi-Fidelity Simulation, Active Experiment Selection and Evidence Calibration | `d099c565efaf69e492bb9ef40423913abdc5a5de` |
| AL-AR04-214 — Counterfactual Parameterized World Simulation and Intervention Validation | `ab0051c958f26a5e9f9e2d44087315d675209ba6` |
| AL-AR04-214 — Target-Constrained Adaptive Learning Trajectory Planning and Replanning | `4aec02b0850f6c52ed85f1317a251713e48c2a75` |
| AL-AR04-215 — Causal Mediators, Effect Decomposition and Mechanism Reconstruction | `d5930ba5d946c54aec8cd3828bb9a57436bf6aa1` |
| AL-AR04-215 — Physical-Law Ontology, Fundamental Parameter Space and Admissible Worlds | `b8273569756380601f229c17f7c939dec066c653` |
| AL-AR04-215 — Self-Regulated Learning Agency, Scaffolding and Control Transfer | `3aa61d0ed722ce0950fe12904d8afc9179ea771b` |
| AL-AR04-216 — Causal Emergence, Multiscale Intervention and Macro-Causal Validation | `c1260b05ce6b00eb6757593c60831c9abbeb514b` |
| AL-AR04-216 — Learner Retrieval Practice and Generative Self-Explanation | `0d9c2b644a1c4c96aa785b51de9fd5599a8b47ed` |
| AL-AR04-217 — Causal Mechanism Change Detection, Nonstationary World Adaptation and Reversible Model Evolution | `4748fe0d56af7f459a601505cb50ef3c57b80650` |
| AL-AR04-217 — Learner-Constructed Knowledge Maps, Relational Graph Building and Validation | `950c82e62aea9d31aef46f0252c3af4536ab06e0` |
| AL-AR04-218 — Causal Memory, Experience Transfer and Validated Regularity Consolidation | `48f7e2000cc16a0b31226824bc98491c09ca17d2` |

## 3. Verified observations with architectural impact

### 3.1. AL-AR04-234 is not one coherent target

The curiosity document contains references to:
- AL-AR04-096;
- AL-AR04-123;
- AL-AR04-200;
- AL-AR04-214;
- AL-AR04-228;
- AL-AR04-229;
- AL-AR04-223;
- AL-AR04-217;
- AL-AR04-220;
- AL-AR04-103;
- AL-AR04-235.

The early-warning / system-degradation document contains four occurrences of AL-AR04-234 and no other `AL-AR04-NNN` references in the extracted identifier pattern. Its internal dependency metadata needs separate semantic extraction.

**Consequence:** references to AL-AR04-234 elsewhere cannot be resolved by selecting either document based on filename or creation order. The two documents have materially different functional ownership domains. A future migration must allocate distinct canonical IDs and update only references whose meaning is established by their surrounding text and interface contract.

### 3.2. AL-AR04-113 variants expose different dependency neighborhoods

The state-estimation / world-model synchronization document references:
AL-AR04-092, 093, 094, 095, 097, 098, 099, 100, 101, 103, 105, 107, 109, 110, 111, 112, 115, 089, 096, 102 and 073.

The situation-awareness / world-model synchronization document references:
AL-AR04-074, 082, 095, 096, 097, 098, 099, 101, 105, 107, 108, 109, 110, 111, 112, 115, 114, 090, 121 and 122.

**Consequence:** the two 113 documents do not merely differ in title wording. Their dependency neighborhoods differ. The exact role of each occurrence still needs classification, but these distinct neighborhoods are strong evidence that the files describe separate specifications and must not be merged or overwritten.

### 3.3. AL-AR04-200 variants have different ownership

The memory-grounded teaching document references AL-AR04-104 and AL-AR04-019 in the extracted AL-AR04 identifier pattern. It explicitly defines a teaching-knowledge retrieval and curriculum assembly function.

The multi-fidelity simulation document declares AL-AR04-200 and its extracted AL-AR04 reference set contains only its own identifier. Its purpose and title identify simulation fidelity, active experiment selection and evidence calibration.

**Consequence:** these are separate capabilities. The teaching document is not a harmless alternate title for the simulation document. Resolve the identifier collision without merging their specifications.

### 3.4. AL-AR04-214 variants have different ownership

The counterfactual simulation document and the adaptive learning trajectory document both explicitly declare AL-AR04-214. Their titles and full text distinguish parameterized-world simulation/intervention validation from learner-trajectory planning/replanning.

The physical-law ontology document (one of the AL-AR04-215 collisions) mentions AL-214 ten times in its extracted identifier pattern, while the self-regulated learning document mentions AL-214 three times. These occurrences are not yet individually classified as calls, contracts or explanatory references.

**Consequence:** AL-214 is a high-priority reference-resolution target. The two documents currently sharing it cannot be selected interchangeably by a consumer.

### 3.5. AL-AR04-215, 216 and 217 each contain cross-domain collisions

AL-215 contains three different explicit specifications:
- causal mediators / effect decomposition / mechanism reconstruction;
- physical-law ontology / fundamental parameter space / admissible worlds;
- self-regulated learning agency / scaffolding / control transfer.

AL-216 contains:
- causal emergence / multiscale intervention / macro-causal validation;
- learner retrieval practice / generative self-explanation.

AL-217 contains:
- causal mechanism change detection / nonstationary world adaptation / reversible model evolution;
- learner-constructed knowledge maps / relational graph building and validation.

The learner-facing specifications use compact references such as `AL-215`, `AL-216`, and `AL-217` repeatedly, while the canonical declaration line uses `AL-AR04-NNN`. This creates an additional namespace question: the compact form may be a local shorthand, a historical identifier, or an intentional cross-document reference. It must not be rewritten by blind string replacement.

The causal / physical documents also use compact AL-IDs in their `Связи` metadata and body. A parser must preserve the exact token and its source context.

### 3.6. AL-AR04-218 references multiple earlier causal and representational algorithms

The inspected AL-218 document includes references to AL-073, AL-130, AL-141, AL-146, AL-154, AL-199, AL-150, AL-163, AL-201, AL-212, AL-131, AL-132, AL-149, AL-217, AL-213, AL-099, AL-118 and AL-219. Its high occurrence count for AL-218 includes repeated self-references and must not be interpreted as 106 separate dependency edges.

**Consequence:** reference extraction must deduplicate by source-target-role while preserving all occurrence locations. Raw occurrence count is not edge count.

## 4. Preliminary collision-to-reference risk matrix

| Collision group | Distinct document identities confirmed | Reference risk | Required next operation |
|---|---:|---|---|
| 113 | 2 | High: distinct dependency neighborhoods | Classify each declared predecessor, next-ID reservation and body reference |
| 200 | 2 | High: teaching vs simulation ownership | Inspect all consumers of 200 and contracts |
| 214 | 2 | High: counterfactual world vs learner trajectory | Trace every 214 occurrence in 215/216/217 and other consumers |
| 215 | 3 | Critical: causal / physical ontology / pedagogy | Resolve compact AL-215 namespace and all incoming references |
| 216 | 2 | High: causal emergence vs learning pedagogy | Resolve compact AL-216 references in 217/218 and consumers |
| 217 | 2 | High: causal mechanism change vs learner knowledge maps | Resolve compact AL-217 references in AL-218 and consumers |
| 234 | 2 | High: curiosity vs early warning | Trace all repository-wide 234 references; preserve both specifications |
| 078–081 | 2 each in known pairs | High: executive control, values, decisions, stewardship | Full reference audit before any renumbering |
| 113/200/214/215/216/217/234 | — | Combined risk | No automated alias mapping until all targets are disambiguated |

## 5. Reference graph data model

The final graph must be an occurrence-preserving multigraph, not a simple set of numeric pairs.

Each reference occurrence should contain:

```json
{
  "occurrence_id": "sha256(source_blob_sha + line + column + token)",
  "source_document_id": "registry document key",
  "source_blob_sha": "git blob SHA",
  "source_path": "repository path",
  "line": 0,
  "column": 0,
  "raw_token": "AL-215",
  "normalized_candidate": "AL-AR04-215",
  "target_resolution": "AMBIGUOUS",
  "target_document_id": null,
  "role": "UNCLASSIFIED_OCCURRENCE",
  "context_excerpt": "short source context",
  "parser_version": "explicit version",
  "review_status": "PENDING"
}
```

A resolved edge must additionally record:
- the target registry key;
- relation type (depends_on, invokes, provides_input_to, consumes_output_from, supersedes, reserves_next_id, mentions, or another controlled relation);
- evidence basis (explicit metadata, contract, procedure, prose, code symbol, test, generated catalogue);
- reviewer and resolution timestamp;
- whether the reference is normative or informative.

A target must remain unresolved when:
- the same raw identifier maps to more than one canonical candidate;
- a compact identifier has multiple possible namespaces;
- the reference appears without enough context;
- the source document is not yet registered;
- the referenced document is absent from the audited tree snapshot.

## 6. Deterministic extraction rules

1. Preserve every raw token exactly as found.
2. Store byte/character offsets and line/column positions; do not retain only counts.
3. Normalize only into a candidate field; never overwrite the raw token.
4. Distinguish `AL-AR04-215` from `AL-215` until namespace equivalence is formally approved.
5. Extract ranges such as `AL-199–215` as range expressions, not as a fabricated list of individually verified references. Expand a range only when the document's convention defines inclusive range semantics.
6. Do not treat every self-reference as a dependency.
7. Do not interpret a heading, bibliography, example, or comparison as a runtime call.
8. Preserve all duplicate occurrences and group them only in derived views.
9. Resolve references against the registry snapshot from the same commit as the source blob.
10. If the registry changes, recompute affected resolution results and retain prior graph versions for audit.

## 7. Repository-wide reverse-reference search status

The Git tree can be read, and selected source files can be fetched by path. However, the available GitHub code-search endpoints returned zero indexed matches with an incomplete search result for exact AL-AR04 queries. Therefore this pass cannot claim a repository-wide reverse-reference search.

The following surfaces remain to be scanned from the Git tree/blob contents:
- every Markdown document, not only AL-AR04 files;
- JSON, YAML and TOML registries/configuration;
- PHP/C++/Python/Swift/JavaScript source;
- tests and fixtures;
- GitHub Actions workflows;
- generated catalogues, manifests and interface maps;
- links in README and contributor instructions.

A complete scan should operate on one immutable tree SHA and produce a deterministic machine-readable occurrence file. If the connector cannot retrieve all blobs within its per-call or response-size limits, use a local clone or a dedicated repository archive workflow; do not mark the graph complete based on search snippets.

## 8. Safe next sequence

1. Complete the header and body reference extraction for every document in all 20 duplicate-prefix groups.
2. Extract all source blobs from the same immutable tree SHA.
3. Build the occurrence-preserving reference index.
4. Classify reference roles using local context and document contracts.
5. Resolve compact AL-ID namespace policy.
6. Generate candidate canonical IDs for confirmed duplicate specifications.
7. Produce a migration impact report showing every changed reference and its target before changing any file.
8. Run deterministic validator and tests on a dedicated branch.
9. Require a second review of every changed target.
10. Merge migration only when all ambiguous references are resolved or explicitly quarantined.

## 9. Explicit non-claims

- This is not a complete graph of the repository.
- No incoming-reference count is asserted.
- No textual occurrence is promoted to a dependency edge without semantic classification.
- No identifiers, aliases, filenames or links were changed.
- No implementation or CI execution is claimed.
- The inspected blob SHAs identify the exact document versions; they are not commit SHAs.

**Conclusion:** the collision groups contain distinct capabilities with distinct reference neighborhoods. The next safe step is a deterministic occurrence index and semantic classification, not a blind renumbering. AL-AR04-238 remains blocked until identity and reference resolution is complete.
