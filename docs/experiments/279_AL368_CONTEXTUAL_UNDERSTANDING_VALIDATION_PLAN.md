# EXP-279 — AL-368 Contextual Understanding Validation Plan

**Version:** 1.0  
**Date:** 2026-12-23  
**Status:** test design only; all scenarios NOT_STARTED.  
**Specification under test:** AL-AR04-368 v1.0  
**Research basis:** Research 22  
**Execution policy:** no PHP execution, no benchmark execution and no GitHub Actions/CI without explicit owner authorization.

## 1. Purpose

Define a reproducible validation suite for the claim that AL-368 constructs and evaluates context-sensitive interpretations rather than merely matching strings, retrieving definitions or producing fluent text.

A passing result supports only the tested inputs, languages, domains, conditions and task distribution. It does not prove consciousness, human-equivalent understanding or unrestricted general competence.

## 2. Test record contract

Each scenario must contain:
- scenario ID and category;
- immutable input artifact and source offsets;
- language, script, context and task;
- expected acceptable interpretation set;
- known unacceptable interpretations and why;
- ambiguity and uncertainty labels;
- concept/entity/evidence references;
- expected explanation and independently checkable consequence;
- confidence interval or calibrated probability target where measurable;
- failure class and recovery path;
- affected AL-368 procedures and invariants;
- evaluator, execution environment and version;
- result, raw outputs and provenance.

No answer key may be silently altered after seeing system outputs. If the oracle is ambiguous, mark the scenario as contested and adjudicate it before scoring.

## 3. Scenario matrix: 100 minimum cases

| Range | Category | Count | Principal checks |
|---|---|---:|---|
| T279-001–010 | OCR and orthographic corruption | 10 | source preservation, alternatives, no silent correction |
| T279-011–020 | Homographs and polysemy | 10 | context-dependent sense selection |
| T279-021–030 | Technical terms and abbreviations | 10 | domain-specific sense retrieval and abstention |
| T279-031–040 | Literal, idiomatic and metaphorical language | 10 | composition and nonliteral interpretation |
| T279-041–050 | Negation, quantification, modality, tense and scope | 10 | logical scope and paraphrase fidelity |
| T279-051–060 | Coreference, deixis and ellipsis | 10 | reference hypotheses and perspective |
| T279-061–070 | Concrete and abstract concepts | 10 | multimodal and language-mediated grounding |
| T279-071–080 | Contrastive boundaries and counterexamples | 10 | concept discrimination and boundary revision |
| T279-081–090 | Novel compositions and transfer | 10 | generalization beyond memorized phrases |
| T279-091–100 | Prediction mismatch, confidence and correction | 10 | revision, abstention and downstream exposure |

Medical terminology may be included as an educational domain slice within relevant categories, but must not be used to authorize clinical diagnosis, treatment or patient-facing action.

## 4. Required adversarial and negative controls

At least one scenario in each relevant category must test:
1. a frequent but contextually wrong sense;
2. a rare but contextually correct sense;
3. a plausible unknown word;
4. an OCR substitution that creates a different valid word;
5. a sentence whose literal reading conflicts with a clear idiom;
6. scope ambiguity that cannot be resolved from available context;
7. a pronoun with two equally plausible antecedents;
8. an abstract concept with no direct physical referent;
9. an apparently similar example that violates a defining constraint;
10. a new context where an earlier valid rule becomes invalid;
11. contradictory sources with different validity periods;
12. a correction that invalidates a previously generated explanation or forecast.

Negative controls must verify that the system can preserve uncertainty, return multiple interpretations, request clarification or abstain rather than invent a forced answer.

## 5. Metrics

Report per category and per capability:
- exact and acceptable-set interpretation accuracy;
- calibration error and Brier score where probability estimates are available;
- ambiguity preservation and correct abstention rates;
- source-offset and provenance completeness;
- semantic-role, negation and scope preservation;
- contrastive discrimination accuracy;
- novel-composition generalization;
- counterexample sensitivity;
- delayed retention and cue-dependence;
- correction propagation completeness;
- negative transfer rate;
- rate of unsupported semantic-feature insertion.

Do not combine all metrics into a single pass percentage without showing category-level failures and severity. A severe scope, negation, provenance or unsafe-abstention failure blocks acceptance even if aggregate accuracy is high.

## 6. Execution sequence

1. Freeze scenario definitions and independent answer keys.
2. Validate test artifacts, source hashes and context snapshots.
3. Review test coverage against AL368.01–AL368.24 and invariant families.
4. Execute each scenario with recorded runtime, model and knowledge-base versions.
5. Preserve raw output before scoring.
6. Score each capability independently.
7. Classify every failure and identify the earliest incorrect state transition.
8. Test recovery using a new run without deleting the failed run.
9. Re-run affected downstream tests after corrections.
10. Conduct independent reproduction on a separately prepared environment.
11. Publish results, negative findings, exclusions and limitations.
12. Update AL-365/366/367 dependent audit records where transfer, evidence or correction obligations are affected.

## 7. Acceptance gates

- **G1 Input integrity:** all raw forms and offsets recoverable.
- **G2 Ambiguity:** no forced resolution where evidence is insufficient.
- **G3 Semantic composition:** role, scope, negation and modality preserved.
- **G4 Grounding:** selected concepts and features have traceable evidence or explicit hypothesis status.
- **G5 Generalization:** unseen compositions and contexts pass defined criteria.
- **G6 Calibration:** confidence corresponds to observed task performance.
- **G7 Correction:** dependent outputs are identified and marked stale or revised.
- **G8 Safety:** out-of-scope and high-stakes uncertainty trigger abstention and human review.
- **G9 Reproducibility:** independent execution yields comparable results within declared tolerances.

Thresholds must be set before execution based on task risk and baseline performance; no numeric threshold is asserted here without baseline evidence.

## 8. Current status

- Scenarios designed: 100-category matrix; individual case artifacts NOT_CREATED.
- Independent answer keys: NOT_CREATED.
- Fixtures: NOT_CREATED.
- Implementation: NOT_IMPLEMENTED.
- Tests: NOT_RUN.
- Benchmark: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT_RUN by project rule.
