# Research 219 — Procedure Specification Integrity, Completeness, Executability and Verification

**Supports:** AL-AR04-631. Research-grounded design synthesis; not a systematic review, certification basis or evidence that IThink implements these methods.

## 1. Requirements engineering and well-formed specification artifacts

**Source:** ISO/IEC/IEEE 29148:2018, *Systems and software engineering — Life cycle processes — Requirements engineering*. https://www.iso.org/standard/72089.html

The standard defines requirements-engineering processes and information items across system/software life cycles. Its terminology distinguishes requirements verification (whether requirements are well-formed) from requirements validation (whether the requirements define the intended system), and defines traceability as derivation and allocation paths.

**AL-631 consequence:** assess both individual statements and the set as a whole; distinguish specification quality from stakeholder-intent validity; preserve bidirectional derivation/flow-down references. A well-formed procedure can still encode the wrong intent.

**Limitations:** the standard concerns requirements engineering; AL-631 adapts relevant principles to cognitive procedures without claiming conformance or reproducing normative text.

## 2. System, software and hardware V&V lifecycle

**Source:** IEEE 1012-2024, *IEEE Standard for System, Software, and Hardware Verification and Validation*. https://standards.ieee.org/ieee/1012/7324/

The standard defines V&V processes for development products and their intended use, including analysis, evaluation, review, inspection, assessment and testing across systems, software, hardware and interfaces.

**AL-631 consequence:** distinguish artifact inspection, analytical reasoning, demonstrations and empirical tests. A documentary review is not an execution test; a successful test is not a proof of all possible behaviors.

**Limitations:** this source is a process standard, not a turnkey algorithm for checking cognitive specifications.

## 3. NASA Systems Engineering Handbook

**Source:** NASA, *Systems Engineering Handbook*, NASA/SP-2016-6105 Rev2. https://science.nasa.gov/wp-content/uploads/2023/04/nasa_systems_engineering_handbook_0.pdf

The handbook describes verification methods including analysis, inspection, demonstration and test; it distinguishes verification against specified requirements from validation against intended purpose and environment. It also emphasizes requirement flow-down and bidirectional traceability.

**AL-631 consequence:** maintain separate evidence classes and trace every assessment result to its requirement, procedure step, artifact and applicable context. Do not label internal consistency as validation of intended purpose.

**Limitations:** systems-engineering guidance must be adapted to IThink's cognitive artifact model and does not establish scientific validity of cognitive hypotheses.

## 4. Requirements analysis: clarity, completeness and consistency

**Source:** NASA Software Engineering Handbook, SWE-051 — Software Requirements Analysis. https://swehb.nasa.gov/spaces/SWEHBVD/pages/102695426/SWE-051%2B-%2BSoftware%2BRequirements%2BAnalysis

NASA guidance discusses clarity, completeness, consistency, traceability and review techniques, including formal inspection and checking for undefined conditions.

**AL-631 consequence:** missing conditions and ambiguous language are explicit findings, not invitations for an assessor to guess intended behavior. Review findings need source locations and a reproducible rationale.

**Limitations:** the handbook page is guidance for software requirements; it is not itself a formal proof of procedure correctness.

## 5. Formalization and validation of system requirements

**Source:** *A survey on the formalisation of system requirements and their validation*, Array, 7 (2020), 100030. https://doi.org/10.1016/j.array.2020.100030

The survey reviews formalization of natural-language requirements, ambiguity, underspecified references, semantic analysis, consistency and attainability, as well as pattern-based specification approaches.

**AL-631 consequence:** natural-language procedure statements may need explicit interpretations and formal predicates before stronger reachability or consistency conclusions are justified. Multiple readings must remain visible when the source does not decide between them.

**Limitations:** formalization cannot recover stakeholder intent that was never specified; formal consistency does not prove that the model captures reality.

## 6. Axiomatic program correctness and Hoare triples

**Source:** C. A. R. Hoare (1969), *An Axiomatic Basis for Computer Programming*, Communications of the ACM 12(10), 576–580. https://doi.org/10.1145/363235.363259

Hoare's axiomatic approach represents program properties through assertions and inference rules, including precondition–program–postcondition triples. The framework makes proof obligations explicit around state-changing operations.

**AL-631 consequence:** each cognitive procedure operation should expose its required entry condition and promised exit condition; composition requires the previous postcondition to support the next precondition. This is a specification discipline, not a claim that every cognitive operation is deterministic code.

**Limitations:** classical Hoare logic requires a chosen semantics and logic; nondeterminism, concurrency, probability and external environments need additional models.

## 7. Guarded commands, nondeterminism and termination

**Source:** E. W. Dijkstra (1975), *Guarded commands, nondeterminacy and formal derivation of programs*, Communications of the ACM 18(8), 453–457. https://doi.org/10.1145/360933.360975

Dijkstra presents guarded alternatives and repetition as explicit constructs for nondeterministic programs, with a calculus for formal derivation. The work makes branch guards, nondeterministic choice and repetitive behavior part of the program semantics.

**AL-631 consequence:** branch predicates, their complements, nondeterministic choices and loop exit conditions must be explicit. A missing branch or an unproved progress condition cannot be concealed by prose that says “repeat until complete.”

**Limitations:** the calculus applies to a defined programming model; it does not decide the adequacy of an open-world cognitive environment.

## 8. Temporal logic and finite-state model checking

**Source:** E. M. Clarke, E. A. Emerson and A. P. Sistla (1986), *Automatic verification of finite-state concurrent systems using temporal logic specifications*, ACM TOPLAS 8(2), 244–263. https://doi.org/10.1145/5397.5399

The paper describes checking whether finite-state concurrent systems satisfy temporal-logic specifications and discusses fairness. Model checking can produce counterexamples when a modeled system violates a property.

**AL-631 consequence:** reachability, safety and progress claims should be checked relative to an explicit transition model and assumptions; counterexample paths are more informative than a bare “failed” label.

**Limitations:** state-space verification is bounded by the model, abstraction and state-space size. A checked model does not prove that the model faithfully represents the intended procedure.

## 9. NASA formal methods overview

**Source:** NASA Langley Research Center, *What is Formal Methods?* https://shemesh.larc.nasa.gov/fm/fm-what.html

NASA describes formal methods as mathematically rigorous techniques for specification, design and verification, and explains symbolic examination of state spaces alongside the practical challenge of state-space explosion.

**AL-631 consequence:** classify findings by method and model boundary; distinguish a manually inspected document, a symbolic analysis, a model-checked state space and a theorem-proved claim. Explicitly record boundedness and abstraction limitations.

**Limitations:** the overview is introductory guidance and not a standard or complete formal-methods taxonomy.

## 10. NASA systems modeling and V&V work products

**Source:** NASA-HDBK-1009A, *NASA Systems Modeling Handbook for Systems Engineering*. https://standards.nasa.gov/standard/NASA/NASA-HDBK-1009

The handbook covers modeling work products for stakeholder expectations, ConOps, technical requirements, product verification and product validation, including model organization and relationships between engineering artifacts.

**AL-631 consequence:** keep source procedure, semantic model, verification obligations and evidence reports explicitly linked. A diagram or generated projection must remain traceable to the authoritative source artifact.

**Limitations:** the handbook focuses on systems engineering models; AL-631's assessment-local projections are not a replacement for a governed system model.

## 11. Synthesis and unresolved research questions

The sources support explicit requirements, traceability, pre/postcondition reasoning, guarded branches, state-transition models, counterexamples and distinct verification/validation evidence. They do not support a universal automatic checker for arbitrary natural-language cognitive procedures.

Open questions for later research:
- How should AL-631 preserve multiple semantically plausible interpretations without turning assessment into unauthorized belief revision?
- Which fragments of natural-language procedures can be formalized soundly, and how should unsupported formalization be reported?
- How can assessment-local state models remain bounded without hiding reachable failure paths?
- How should the system measure manual executability and inter-reviewer disagreement?
- Which defect classes can be checked deterministically, and which require domain-owner judgment?
- How can a counterexample be minimized without altering its validity or provenance?

