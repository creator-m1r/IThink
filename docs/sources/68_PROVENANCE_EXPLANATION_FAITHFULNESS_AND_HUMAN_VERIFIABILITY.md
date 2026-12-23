# Research 68 — Provenance, Explanation Faithfulness & Human Verifiability

**Research ID:** 68  
**Related architecture:** AL-AR04-369  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

What is required for an explanation of a cognitive/AI output to be more than a plausible narrative: how should it connect exact sources, transformations, inference steps and output claims, and how can a reviewer verify it without confusing provenance, causality, logical warrant and historical influence?

Research 68 supports an important separation:
- provenance explains where entities and activities came from and how they were transformed;
- an inference warrant explains why a conclusion follows, or is supported, under stated assumptions;
- a causal account explains causal relations under a suitable causal model and evidence;
- a faithful explanation must not claim more than the records and methods justify;
- human-facing explanation usefulness depends on whether the intended reviewer can verify the relevant claim, not merely whether a fluent rationale is supplied.

## 2. W3C PROV-DM — provenance entities, activities and agents

W3C. *PROV-DM: The PROV Data Model*. W3C Recommendation, 30 April 2013.  
https://www.w3.org/TR/prov-dm/

PROV-DM represents provenance through entities, activities and agents and typed relations such as usage, generation, derivation, attribution, association and delegation. It is domain-agnostic while allowing application-specific extensions.

**Engineering transfer:** every explanation path should bind exact source/output entities to the activities that used and generated them, and preserve responsible agent identity. The trace can support a path from observation to result only to the granularity actually recorded.

**Boundary:** PROV is a provenance model, not a truth calculus, causal identification method or guarantee that a recorded process was correct.

## 3. W3C PROV Constraints and semantics

W3C. *Constraints of the PROV Data Model*. W3C Recommendation, 30 April 2013.  
https://www.w3.org/TR/prov-constraints/

W3C. *Semantics of the PROV Data Model*. W3C Working Group Note, 30 April 2013.  
https://www.w3.org/TR/prov-sem/

The constraints work defines validity conditions for provenance instances; the semantics note gives a model-theoretic account of PROV statements and their consistency.

**Engineering transfer:** an explanation audit should check that provenance records are structurally valid and that the declared temporal/derivation relations are consistent before presenting them as a path. A syntactically present edge is not automatically a valid edge.

**Boundary:** valid provenance says that the provenance description is consistent under its constraints; it does not establish the truth of source content or the soundness of an inference algorithm.

## 4. Fok & Weld (2024): In Search of Verifiability

Raymond Fok and Daniel S. Weld. *In Search of Verifiability: Explanations Rarely Enable Complementary Performance in AI-Advised Decision Making*. Proceedings of the AAAI Conference on Human Computation and Crowdsourcing, 2024, 45(3), 317–332.  
https://doi.org/10.1002/aaai.12182  
Preprint: https://arxiv.org/abs/2305.07722

The authors argue that explanations are useful for human decision making to the extent that they enable the decision maker to verify the correctness of a recommendation. Merely exposing an internal rationale or producing a plausible explanation does not guarantee that the user can check the recommendation.

**Engineering transfer:** AL-369 must assess reviewer verifiability, not only whether an explanation contains a long trace. For a declared audience and purpose, the reviewer needs access to exact evidence, assumptions, method, units and a concrete verification operation.

**Boundary:** verifiability is task- and domain-dependent. The paper does not define one universal explanation format or guarantee that every real-world claim can be independently verified.

## 5. Explanation Ontology — user-centered explanation requirements

*Explanation Ontology: A general-purpose, semantic representation for supporting user-centered explanations*. Semantic Web, 2024.  
https://doi.org/10.3233/SW-233282

The work organizes explanation types and their sufficiency conditions, distinguishing data explanations, rationale explanations and safety/performance explanations. It connects a rationale explanation to a system trace and a local explanation rather than to free-form prose alone.

**Engineering transfer:** explanation purpose must be explicit. A data lineage explanation, a rationale explanation and a safety assurance explanation have different evidence requirements. AL-369 therefore pins audience, purpose and verification goal before judging sufficiency.

**Boundary:** an ontology can organize explanation concepts; it does not itself prove the underlying trace or warrant correct.

## 6. Provenance-enabled explainable AI (PXAI)

*Provenance-Enabled Explainable AI*. Proceedings of the ACM on Management of Data (SIGMOD), 2024, Article 250.  
https://personal.benujcich.georgetown.domains/papers/25_SIGMOD.pdf

PXAI describes maintaining provenance during model inference, including dependencies between outputs, intermediate variables, input features, parameters and operators. The provenance graph can support explanations of how an inference output depends on its inputs and computations.

**Engineering transfer:** path coverage should include intermediate representations and operations, not only source-to-final-output citations. Explanation claims should bind to the exact computational path and its dependencies.

**Boundary:** model-level computational provenance does not automatically explain semantic reasons, establish causal effects in the world or verify the truth of inputs.

## 7. Multi-granular provenance in data preparation pipelines (2025)

Luca Gregori, Pasquale Leonardo Lazzaro, Marialaura Lazzaro, Paolo Missier and Riccardo Torlone. *An LLM-guided platform for multi-granular collection and management of data provenance*. Journal of Big Data, 12, article 187 (2025).  
https://doi.org/10.1186/s40537-025-01209-3

The paper studies collection and querying of provenance across data-preparation pipelines, including transformations and fine-grained derivation of data items. It motivates provenance as a basis for transparency, reproducibility and understanding how preprocessing influences later predictions.

**Engineering transfer:** a high-level "data was processed" edge is insufficient when the explanation depends on specific filtering, normalization, joins, feature derivation or record-level changes. AL-369 checks transformation granularity relative to each claim's verification need.

**Boundary:** the prototype concerns data-preparation pipelines and does not provide a complete cognitive inference or causal explanation architecture.

## 8. Explanation fidelity and requirements-aware verification

Research on explanation verification emphasizes that faithfulness, stability, robustness and human utility are distinct properties. An explanation may be stable but wrong, faithful to a model but insufficient for a user to verify an instance, or useful for debugging while not establishing causal influence.

**Engineering transfer:** AL-369 reports independent dimensions: path coverage, warrant fidelity, source accessibility, uncertainty preservation, audience sufficiency and reviewer verification. It does not collapse them into one explanation score.

**Boundary:** no finite set of metrics can certify every possible explanation purpose or establish full observability of opaque systems.

## 9. Synthesis for IThink

1. Bind every explanation claim to the exact output claim/segment it explains.
2. Pin source, observation, transformation, inference, branch and output versions.
3. Include intermediate artifacts and operations when they materially contribute to the conclusion.
4. Distinguish recorded relations from owner-derived, logically entailed and reconstructed relations.
5. Never infer causal influence from provenance or temporal order alone.
6. Distinguish procedural provenance from inferential warrant and premise truth.
7. Preserve exact units, normalization, filters, assumptions, exclusions and algorithm versions.
8. Preserve defeaters, counterevidence, unresolved conflicts and uncertainty.
9. Distinguish executed operations from proposals, simulations and reconstructions.
10. Verify the explanation against a declared audience, task and reviewer permission boundary.
11. A source citation must point to a relevant exact fragment/record, not merely a document title.
12. If a required artifact is inaccessible, report a verification limitation.
13. A trace can be complete for execution accounting while an explanation path remains incomplete.
14. An explanation can be well sourced but lack an inferential warrant.
15. A faithful explanation is not proof that the underlying conclusion is true.
16. A bounded audit PASS is not a claim of universal transparency or complete access to internal cognition.

## 10. Mapping to AL-369

AL-369 consumes:
- AL-130 CognitiveTrace, TraceCompleteness, DecisionRecord, EvidenceLink and trace-based explanation;
- AL-336 retrospective decision-explanation fidelity;
- AL-340 cross-owner claim identity/status/provenance continuity;
- AL-274 SupportGraph, ClaimVerificationSet, ResponseTrace and output claim binding;
- AL-356 execution lifecycle and cross-owner conformance;
- AL-368 query/context/logic assurance;
- AL-050/074 source evidence and canonical provenance;
- AL-043/044/053/054 retrieval, reasoning, evidence validation and synthesis;
- AL-098/339 abstraction/transfer and contextual retrieval;
- AL-129 branch/merge receipts;
- AL-131/330 belief/hypothesis revision;
- AL-238/327 causal reconstruction and model receipts.

It audits whether explanation claims have sufficiently complete, faithful and accessible paths across those owner artifacts. It does not create any canonical trace, explanation, graph, evidence object, causal result or replay.

## 11. Research limitations

The literature supports provenance-aware traceability, multi-granular transformation lineage and the importance of human verifiability. It does not establish that all cognitive operations can be observed, that provenance proves causal influence, or that a single explanation metric can certify correctness. AL-369 therefore reports bounded, claim-level path coverage and reviewer-verification findings with explicit unknowns.
