# Research 186 — Formalization assurance, semantic preservation, model adequacy and software/system verification

**Purpose:** research register for AL-AR04-598. This bibliography informs formalization assurance. It does not declare any listed standard or tool implemented, licensed, deployed, certified or adopted as IThink's universal logic.

## 1. Research synthesis

### 1.1 The source-to-model gap is a distinct correctness problem

A proof system can correctly derive a conclusion from a formal encoding while that encoding omits a source exception, reverses a quantifier, changes a unit, collapses a modality or silently strengthens an assumption. AL-598 therefore treats semantic interpretation, formalization, inference and empirical validation as separately versioned activities. This complements AL-597's semantic structures and AL-584's inference/proof execution rather than duplicating either.

### 1.2 Formal languages have explicit semantic contracts

OCL, SysML, TLA+, Alloy, SMT-LIB, TPTP, Lean, Rocq, Isabelle, Dafny, SPARK and ACSL demonstrate different approaches to constraints, state transitions, relational models, solver problems, theorem proofs and program contracts. They are not interchangeable. Each has a language definition, type system, logic, semantics, supported subset and trusted toolchain. A representation must declare which semantics it uses and which source phenomena it cannot encode.

### 1.3 Proof checking and model adequacy are independent

A proof checker can establish that a derivation conforms to a formal calculus, but not that the source statement was translated correctly or that its premises describe reality. Likewise, a satisfiable model only shows that an interpretation satisfies the encoded constraints. Model adequacy requires traceability, assumptions, abstraction disclosure, independent reconstruction and validation against intended use.

### 1.4 Bounded analysis and approximation must be reported honestly

Alloy-style finite-scope analysis, bounded model checking, abstract interpretation and solver search limits have distinct semantics. A finite counterexample may demonstrate a real violation if it maps to the source domain; a bounded absence of counterexamples does not automatically prove an unbounded property. Over-approximation and under-approximation preserve different classes of conclusions, so the approximation direction must be stated.

### 1.5 Verification is not validation

NASA and IEEE V&V material distinguishes conformance to specified requirements from suitability for intended use and stakeholder needs. A verified model may still formalize the wrong requirement. Conversely, validation evidence does not replace a proof obligation for a safety or correctness property. AL-598 preserves separate records and reviewers for these activities.

### 1.6 Provenance and structure validation are not truth certificates

W3C PROV-O represents entities, activities, agents and derivation; RDF/OWL provide formal semantics and entailment; SHACL validates graph shapes. These are valuable components of an auditable formalization dossier, but provenance records can be incomplete or false, and structural graph conformance does not verify physical-world claims.

### 1.7 AL-598 is an assurance bridge, not another reasoning engine

AL-584 already owns deduction, induction, abduction, argumentation, SAT/SMT, proof objects and independent proof checking. AL-521 owns contradiction episodes and reconciliation. AL-598 owns the upstream assurance question: does the formal model encode the intended source meaning with an explicit scope, assumption set and preservation relation?

## 2. Bibliography (35 sources)

1. **OMG OCL 2.4 — Object Constraint Language Specification.** https://www.omg.org/spec/OCL/2.4/ — Normative constraint language for UML/MOF models; syntax, typing and evaluation conformance are distinct.

2. **OMG SysML v2.0 — Systems Modeling Language Version 2.0.** https://www.omg.org/spec/SysML/2.0/ — Formal modeling language for requirements, structure, behavior, analysis and verification; model expressivity does not validate stakeholder intent.

3. **OMG SysML v2 overview — SysML v2 official overview.** https://www.omg.org/sysml/SysML-2.htm — Describes textual and graphical notations, formal semantic foundation and API; use the normative specification for conformance.

4. **ISO/IEC 19514:2017 — Systems Modeling Language (SysML).** https://www.iso.org/standard/65231.html — ISO catalogue reports the 2017 edition was reviewed and confirmed current in 2025.

5. **IEEE 1012-2024 — System, Software, and Hardware Verification and Validation.** https://standards.ieee.org/ieee/1012/7324/ — Active lifecycle V&V standard covering conformance to requirements and intended use; access to normative text may require subscription.

6. **NASA Systems Engineering Handbook — NASA/SP-2016-6105 Rev 2.** https://science.nasa.gov/wp-content/uploads/2023/04/nasa_systems_engineering_handbook_0.pdf — Systems engineering lifecycle guidance; explicitly distinguishes product verification against requirements from validation against intended use.

7. **NASA Systems Modeling Handbook — NASA-HDBK-1009A.** https://standards.nasa.gov/node/3111 — Model planning, organization, SysML modeling, requirements, product verification and validation.

8. **NASA SWE-070 — Models, Simulations, Tools — Software Engineering Handbook.** https://swehb.nasa.gov/spaces/SWEHBVD/pages/102695452/SWE-070%2B-%2BModels%2BSimulations%2BTools — Guidance on model/simulation verification, boundary conditions, numerical error estimates and evidence.

9. **TLA+ — TLA+ home and specification resources.** https://lamport.azurewebsites.net/tla/tla.html — Mathematical specification language for concurrent and distributed systems; model checking and proof obligations depend on declared state/action semantics.

10. **TLA+ Toolbox — TLA+ Toolbox documentation.** https://lamport.azurewebsites.net/tla/toolbox.html — Tool support for authoring and checking TLA+ specifications; tool output is scoped to the supplied model and bounds.

11. **Alloy — Alloy Analyzer and language.** https://alloytools.org/ — Relational modeling and bounded analysis; finite scope must be disclosed and cannot be reported as an unbounded theorem.

12. **SMT-LIB 2.7 — The SMT-LIB Standard.** https://smt-lib.org/language.shtml — Standardized language and theory signatures for satisfiability modulo theories; solver behavior and supported logics remain implementation-specific.

13. **TPTP Problem Library — Thousands of Problems for Theorem Provers.** https://tptp.org/ — Benchmark library, formats and evaluation guidance for automated theorem proving; release snapshot referenced: TPTP-v10.0.1, 2026-12-16.

14. **TPTP Language — TPTP language and annotated formulae.** https://tptp.org/UserDocs/TPTPLanguage/TPTPLanguage.shtml — Typed and untyped first-order and higher-order problem formats, formula roles and non-classical logic variants.

15. **Lean Language Reference — Lean 4 reference manual.** https://lean-lang.org/doc/reference/latest/ — Dependent type theory and small proof-checking kernel; tactics generate terms checked by the kernel, but imported axioms and trusted components still matter.

16. **Rocq Prover — Rocq Prover documentation.** https://rocq-prover.org/doc/ — Interactive theorem prover and proof assistant documentation; proof terms are checked by a kernel within a declared theory.

17. **Isabelle — Isabelle documentation and tutorial.** https://isabelle.in.tum.de/documentation.html — Generic proof assistant with object logics, proof methods and kernel-checked derivations; trust depends on logic and imported theories.

18. **Dafny Reference — Dafny language reference — specifications.** https://dafny.org/dafny/DafnyRef/DafnyRef.html — Preconditions, postconditions, invariants, frame conditions and termination clauses for program verification.

19. **SPARK User's Guide — SPARK 2014 User's Guide.** https://docs.adacore.com/spark2014-docs/html/ug/ — Contracts, data-flow analysis and proof-oriented verification for Ada/SPARK; guarantees are limited to supported language subsets and proof assumptions.

20. **ACSL — ANSI/ISO C Specification Language.** https://frama-c.com/download/acsl.pdf — Formal specification language for C programs, including function contracts, logic annotations and behavioral properties.

21. **Frama-C — Frama-C platform.** https://frama-c.com/ — Static analysis and deductive verification framework for C; analysis results depend on selected plug-ins, models and assumptions.

22. **Hoare 1969 — An Axiomatic Basis for Computer Programming.** https://doi.org/10.1145/363235.363259 — Foundational treatment of program triples and axiomatic reasoning; pre/postcondition logic is only as meaningful as its assertions and semantics.

23. **Floyd 1967 — Assigning Meanings to Programs.** https://doi.org/10.1016/S0049-237X(08)72021-7 — Foundational flowchart-based program correctness and inductive assertions.

24. **Cousot & Cousot 1977 — Abstract Interpretation: A Unified Lattice Model for Static Analysis.** https://doi.org/10.1145/512950.512973 — Abstract interpretation, sound approximation and static analysis; over- and under-approximation have different preservation consequences.

25. **Lamport 1994 — The Temporal Logic of Actions.** https://doi.org/10.1007/978-1-4612-4132-5_8 — TLA foundations for reasoning about state transitions and concurrent systems.

26. **Jackson 2006 — Software Abstractions: Logic, Language, and Analysis.** https://mitpress.mit.edu/9780262101141/software-abstractions/ — Alloy-based relational modeling, abstraction and bounded analysis.

27. **W3C RDF 1.1 Semantics — RDF 1.1 Semantics.** https://www.w3.org/TR/rdf11-mt/ — Formal model-theoretic semantics and entailment for RDF graphs; formal entailment is relative to graph and semantics.

28. **W3C OWL 2 Primer — OWL 2 Web Ontology Language Primer, Second Edition.** https://www.w3.org/TR/owl2-primer/ — Ontology axioms and description-logic modeling; open-world assumptions and formal entailment must be respected.

29. **W3C PROV-O — The PROV Ontology.** https://www.w3.org/TR/prov-o/ — Representing entities, activities, agents, derivation and provenance; provenance is a basis for assessment, not a proof of truth.

30. **W3C SHACL 1.2 Core — Shapes Constraint Language 1.2 Core Working Draft.** https://www.w3.org/TR/shacl-core/ — Graph-shape constraints; current 1.2 document is a Working Draft, not a final Recommendation. Structural validation is not empirical truth.

31. **NIST AI RMF 1.0 — Artificial Intelligence Risk Management Framework.** https://www.nist.gov/itl/ai-risk-management-framework — Governance, mapping, measurement and management framework; provenance, transparency and explainability support risk management but do not prove model correctness.

32. **Stanford Encyclopedia — Defeasible Reasoning.** https://plato.stanford.edu/entries/reasoning-defeasible/ — Distinguishes defeasible consequence, warrant, rebutting and undercutting defeaters, belief revision and argumentation.

33. **Stanford Encyclopedia — Non-monotonic Logic.** https://plato.stanford.edu/entries/logic-nonmonotonic/ — Survey of defeasible consequence and retraction; AL-598 uses it to clarify the logic-profile boundary rather than to implement inference.

34. **Dung 1995 — On the Acceptability of Arguments and its Fundamental Role in Nonmonotonic Reasoning, Logic Programming and n-Person Games.** https://doi.org/10.1016/0004-3702(94)00041-X — Abstract argumentation frameworks and acceptability semantics; already integrated at the AL-584 reasoning-engine layer.

35. **TPTP Benchmark Library — TPTP-v10.0.1 release record.** https://tptp.tptp.org/ — Versioned theorem-proving problems and reproducibility support; benchmark success is not a guarantee of application-domain model adequacy.

## 3. Version and status cautions

- OMG OCL 2.4 is the published normative specification listed by OMG; the syntax, type/well-formedness and evaluation conformance points are distinct.
- OMG SysML v2.0 is listed by OMG with language and transformation specifications. ISO/IEC 19514:2017 covers SysML v1 and was reviewed/confirmed current in 2025; it is not the SysML v2 specification.
- IEEE 1012-2024 is listed as an active standard and published 2025-08-22; full normative text may require subscription.
- SMT-LIB 2.7 is the current official language-standard release surfaced in the research snapshot.
- TPTP-v10.0.1 is the library release dated 2026-12-16; benchmarks and formats are versioned and should be pinned.
- The current Lean reference surfaced here covers Lean 4.38.0-rc1; do not silently assume that release is stable or identical to an installed toolchain.
- SHACL 1.2 Core surfaced as a Working Draft. Do not call it a final W3C Recommendation.
- Tool and solver results are limited by supported theories, options, encodings, trusted components and resource bounds.
- No formal language or proof assistant is selected as the sole universal IThink representation by this research register.
