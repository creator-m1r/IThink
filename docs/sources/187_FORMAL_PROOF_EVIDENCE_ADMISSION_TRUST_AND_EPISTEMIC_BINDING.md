# Research 187 — Formal proof evidence admission, checker trust, provenance and epistemic claim binding

**Purpose:** research dossier for AL-AR04-599. These sources inform the formal-evidence admission boundary. They do not establish that IThink uses Lean, Rocq, Isabelle, Coq, a particular proof format, kernel, checker or provenance service.

## 1. Research synthesis

### 1.1 A proof is relative to a proposition and environment

A proof checker does not verify a vague topic label. It checks a proof object against an exact proposition under a particular formal environment. Theorem declaration, elaborated target, namespace, parameters, definitions, imported libraries, universe constraints and assumptions must therefore be pinned. A theorem name or rendered statement alone is insufficient to identify the checked proposition.

### 1.2 Proof construction and proof checking have different trust roles

Lean and Rocq document architectures in which complex tactics/elaboration construct a proof term and a smaller kernel checks the resulting term. This reduces the trusted surface for proof construction, but does not eliminate trust in the theorem statement, definitions, imported libraries, axioms, kernel implementation or any external computation used by the proof. A successful kernel check establishes formal derivability under that environment; it does not establish that the statement is the intended natural-language claim.

### 1.3 Axioms, hypotheses, oracles and native computation must remain visible

An axiom or parameter can be a legitimate part of a mathematical theory or a model assumption. The admission record must not treat all assumptions as defects, but must enumerate them and state their role. Lean documents standard axioms and special native-evaluation axioms; Isabelle documents oracle mechanisms through which external reasoners can introduce theorems. The transitive dependency closure matters more than a surface-level theorem declaration.

### 1.4 Independent checking is useful only with dependency analysis

A second run of the same checker is repeatability, not independent implementation diversity. Distinct kernels or checkers can reduce common-mode risk, but their shared specifications, proof parsers, imported libraries, build systems, theorem statements and hardware must be recorded. An independent checker cannot detect that the theorem statement was mistranslated from the source claim unless that semantic bridge is separately reviewed.

### 1.5 Formal evidence must be admitted as a typed relation, not a truth token

Proof-carrying code research demonstrates a consumer-side verification pattern: an untrusted producer supplies a proof that a policy is satisfied, and the consumer checks it. But the policy and its relation to the supplied program remain essential. AL-599 applies this principle to knowledge claims: a checked proof is a typed evidence relation to an exact formal proposition, not a universal certificate of empirical truth, model adequacy or deployment safety.

### 1.6 Provenance records the lineage of artifacts and activities

W3C PROV provides entities, activities, agents, derivation, attribution and revision relations. These concepts support immutable source and proof-artifact lineage, but a provenance chain only records how artifacts are related. It does not certify that the source is honest, that the theorem is meaningful, or that an empirical premise is true.

### 1.7 The epistemic owner remains separate from the proof producer

AL-584 produces proof/solver results; AL-598 assures source-to-formalization fidelity; AL-435 owns epistemic claim state; AL-050 owns evidence lifecycle; AL-588 governs candidate promotion; AL-041 owns empirical scientific conclusion assessment. AL-599 links these existing owners without creating a second claim registry, evidence graph or proof checker.

## 2. Bibliography (19 sources)

1. **Lean Language Reference — Lean 4 reference manual.** https://lean-lang.org/doc/reference/latest/

   Current page surfaced in this research snapshot identifies Lean 4.38.0-rc1. Describes dependent type theory, elaboration and a small kernel that checks core proof terms.

2. **Lean kernel and elaboration — The Kernel — Lean Language Reference.** https://lean-lang.org/doc/reference/latest/Elaboration-and-Compilation/

   The kernel checks core terms; elaborator and tactics produce those terms. A kernel check is relative to the theorem statement and environment supplied.

3. **Lean axioms — Axioms — Lean Language Reference.** https://lean-lang.org/doc/reference/latest/Axioms/

   Documents standard axioms, sorryAx and native-evaluation axioms; a theorem's transitive axiom dependencies affect the trust claim.

4. **Lean proof validation — Validating a Lean Proof.** https://lean-lang.org/doc/reference/latest/ValidatingProofs/

   Explains what a successful proof validation establishes and the remaining trust in theorem statement, imported libraries, axioms and checker.

5. **Lean external kernels — External Kernels — Lean Language Reference.** https://lean-lang.org/doc/reference/latest/External-Kernels/

   Documents independently implemented kernels and export/checking pathways; distinct checker implementations can provide additional assurance when dependency overlap is understood.

6. **Lean proof objects — Frequently Asked Questions — Proof Objects.** https://lean-lang.org/faq/

   Describes proof terms, kernel checking, exporting and independent checking; a proof object can be checked separately from the tactic process.

7. **Rocq core language — Core language — Rocq Prover Reference Manual.** https://rocq-prover.org/doc/v9.0/refman/language/core/index.html

   Describes proof terms in the Calculus of Inductive Constructions and kernel type checking, with elaboration/tactics outside the small trusted kernel.

8. **Rocq assumptions — Functions and assumptions — Rocq Prover Reference Manual.** https://rocq-prover.org/refman/language/core/assumptions.html

   Axioms, parameters, hypotheses and variables extend the global environment; their role must be included in theorem dependency analysis.

9. **Rocq proof mode — Proof mode — Rocq Prover 9.3.0.** https://rocq-prover.org/refman/proofs/writing-proofs/proof-mode.html

   Describes interactive proof state and tactic-driven construction; proof completion is distinct from downstream interpretation of theorem meaning.

10. **Rocq official release documentation — Rocq Prover Reference Manual.** https://rocq-prover.org/refman/index.html

   Current documentation surfaced here identifies Rocq 9.3.0; it distinguishes proof construction, kernel checking and extracted program behavior.

11. **Isabelle oracle semantics — Isar Reference Manual — Oracles.** https://isabelle.in.tum.de/website-Isabelle2025-1/dist/library/Doc/Isar_Ref/isar-ref.pdf

   The manual explains that oracle-based external reasoners can introduce arbitrary theorems; users must assess trust in the reasoner and translation link.

12. **Isabelle theory specification — Theory Specification — Oracles.** https://isabelle.in.tum.de/library/Doc/Isar_Ref/Spec.html

   Documents oracle commands and transitive oracle dependencies; oracle use must remain visible in theorem trust reports.

13. **W3C PROV-O — The PROV Ontology.** https://www.w3.org/TR/prov-o/

   Defines entities, activities, agents, derivation and attribution relations suitable for provenance descriptions; provenance itself is not a truth certificate.

14. **W3C PROV Primer — PROV Model Primer.** https://www.w3.org/TR/prov-primer/

   Explains derivation and revision as new entities, provenance bundles and plan/activity relations; supports immutable lineage rather than overwrite.

15. **Necula 1997 — Proof-Carrying Code.** https://homes.cs.washington.edu/~mernst/teaching/6.893/readings/necula-popl97.pdf

   Foundational paper on a consumer checking a supplied safety proof against a policy; proof checking does not remove the need to define the policy and the code-to-policy relation.

16. **Necula and Schneck 2002 — Proof-Carrying Code with Untrusted Proof Rules.** https://people.eecs.berkeley.edu/~necula/ISSS02/

   Explores moving high-level proof rules outside the trusted base while validating that they entail a trusted low-level policy; relevant to separating proof producer from consumer/checker.

17. **ANSSI 2020 — Requirements on the Use of Coq in the Context of Common Criteria Evaluations, v1.1.** https://cyber.gouv.fr/sites/default/files/document/anssi-requirements-on-the-use-of-coq-in-the-context-of-common-criteria-evaluations-v1.1-en.pdf

   Security evaluation guidance recommends auditing assumptions used by key theorems; it distinguishes axioms from environmental/model hypotheses.

18. **Rocq project overview — The Rocq Prover.** https://rocq-prover.org/

   Official project overview and release information; Rocq is the successor name for Coq and supports machine-checked formalization.

19. **PROV qualified provenance — The PROV Namespace.** https://www.w3.org/ns/prov/

   Defines provenance relations such as wasAssociatedWith, wasAttributedTo and wasDerivedFrom; useful for expressing responsibility and derivation paths.

## 3. Version and interpretation cautions

- Lean reference documentation surfaced in this snapshot identifies version 4.38.0-rc1. Do not silently describe a release candidate as a stable installed toolchain.
- Rocq's official documentation surfaced here identifies 9.3.0. Older Coq documentation should not be substituted for current Rocq semantics without version qualification.
- Isabelle's oracle documentation is a concrete reminder that an external reasoner may be trusted as an axiom-like source. The presence of an internal derivation object does not remove that dependency.
- An independent proof checker can check a formal proof object, but does not independently validate the natural-language theorem statement, source-to-model mapping or physical-world interpretation.
- Proof-carrying code is a security architecture pattern for checking a supplied proof against a declared policy. It is not equivalent to a general truth oracle or an authorization to execute a program.
- PROV-O expresses provenance relations. It does not guarantee source authenticity, evidence independence, semantic correctness or empirical truth.
- This research dossier is documentary. No prover, checker, provenance runtime, certificate format or external package is selected for IThink by the bibliography.
