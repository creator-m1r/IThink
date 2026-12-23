# Research 191 — Argument structure, defeasible reasoning, critical questions and burden of justification

**Purpose:** research dossier for AL-AR04-603. These sources inform the representation of arguments, attacks, exceptions, critical questions, burdens and non-monotonic support. They do not prove that IThink's proposed contracts are empirically validated or that any runtime implementation is correct.

## 1. Research synthesis

### 1.1 Argument structure is richer than premise-to-conclusion links

Stephen Toulmin's model distinguishes claim, data, warrant, backing, qualifier and rebuttal. This motivates AL-603's separate records for premises, warrants, backing, qualifiers and defeaters. The model is an analytical representation, not a universal formal logic and not a substitute for proof checking.

### 1.2 Defeasible support is non-monotonic

John L. Pollock's work on defeasible reasoning distinguishes reasons that support a conclusion from undercutting defeaters that attack the connection between reason and conclusion. This distinction is essential: a rebuttal may support an incompatible conclusion, while an undercutter may show that a previously applicable reason no longer licenses the inference. Neither should be collapsed into a generic contradiction flag.

### 1.3 Argumentation frameworks represent conflict and admissibility

Dung's abstract argumentation framework models arguments and attacks, and defines semantics such as conflict-free, admissible and preferred extensions. These are formal properties relative to a supplied argument/attack graph and chosen semantics. They do not establish real-world truth, premise credibility or completeness of the graph. AL-603 therefore records attack provenance and semantics references but delegates graph computation and does not equate admissibility with truth.

### 1.4 Critical questions expose scheme-specific assumptions

Walton, Reed and Macagno describe argumentation schemes and critical questions. An argument from expert opinion, analogy, cause, sign, consequences or generalization has different vulnerabilities. AL-603 requires critical questions to be attached to the scheme and purpose, and requires unanswered questions to remain visible rather than being treated as answered by silence.

### 1.5 Burden of proof is contextual and role-sensitive

Argumentation theory distinguishes burdens of production and persuasion and recognizes that the applicable standard depends on the institutional and decision context. AL-603 therefore requires an explicit burden contract and prohibits burden shifting through rhetorical framing, absence of objection or unequal scrutiny.

### 1.6 Defeasible rule systems need explicit priorities and exceptions

Defeasible logic and related non-monotonic formalisms define how rules, exceptions and priorities interact. Priority semantics cannot be improvised by a presentation layer. AL-603 stores references to canonical rule owners and leaves unresolved conflicts unresolved when no approved priority relation exists.

### 1.7 Informal logic and pragma-dialectics contribute procedural safeguards

Informal logic evaluates relevance, sufficiency and acceptability in context; pragma-dialectical approaches study critical discussion rules and fallacies. These perspectives motivate symmetry, transparent burdens, explicit critical questions and auditable rebuttal lifecycles. They do not provide an automatic truth detector.

## 2. Architectural consequences

- Store claim, premises, warrant, backing, qualifier and rebuttal as distinct typed elements.
- Preserve the difference between rebutting an inference and undercutting the warrant.
- Keep scope, purpose, audience and burden explicit.
- Record implicit premises as candidates requiring review, not as silent additions.
- Treat defeasible conclusions as revisable and context-bound.
- Never equate a non-defeated or admissible argument with a true proposition.
- Do not aggregate heterogeneous argument qualities into one confidence score.
- Preserve multiple explanations when the evidence and attack structure do not warrant a unique conclusion.
- Delegate proof, evidence synthesis, scientific interpretation and truth maintenance to canonical owners.

## 3. Sources

1. Toulmin, S. E. (1958). *The Uses of Argument*. Cambridge University Press. https://doi.org/10.1017/CBO9780511840005
2. Pollock, J. L. (1987). Defeasible reasoning. *Cognitive Science*, 11(4), 481–518. https://doi.org/10.1207/s15516709cog1104_4
3. Pollock, J. L. (1995). *Cognitive Carpentry: A Blueprint for How to Build a Person*. MIT Press. https://mitpress.mit.edu/9780262661053/cognitive-carpentry/
4. Dung, P. M. (1995). On the acceptability of arguments and its fundamental role in nonmonotonic reasoning, logic programming and n-person games. *Artificial Intelligence*, 77(2), 321–357. https://doi.org/10.1016/0004-3702(94)00041-X
5. Walton, D., Reed, C., & Macagno, F. (2008). *Argumentation Schemes*. Cambridge University Press. https://doi.org/10.1017/CBO9780511802034
6. Prakken, H., & Sartor, G. (1997). Argument-based extended logic programming with defeasible priorities. *Journal of Applied Non-Classical Logics*, 7(1–2), 25–75. https://doi.org/10.1080/11663081.1997.10510900
7. Nute, D. (1994). Defeasible logic. In D. Gabbay, C. J. Hogger & J. A. Robinson (eds.), *Handbook of Logic in Artificial Intelligence and Logic Programming*, Vol. 3, pp. 353–395. Oxford University Press. https://doi.org/10.1093/oso/9780198537472.003.0007
8. Reiter, R. (1980). A logic for default reasoning. *Artificial Intelligence*, 13(1–2), 81–132. https://doi.org/10.1016/0004-3702(80)90014-4
9. Kraus, S., Lehmann, D., & Magidor, M. (1990). Nonmonotonic reasoning, preferential models and cumulative logics. *Artificial Intelligence*, 44(1–2), 167–207. https://doi.org/10.1016/0004-3702(90)90101-5
10. van Eemeren, F. H., Grootendorst, R., & Snoeck Henkemans, A. F. (2002). *Argumentation: Analysis, Evaluation, Presentation*. Lawrence Erlbaum Associates.
11. Govier, T. (2010). *A Practical Study of Argument* (7th ed.). Wadsworth.
12. Hitchcock, D. (2005). Good reasoning on the Toulmin model. *Argumentation*, 19, 373–391. https://doi.org/10.1007/s10503-005-4429-0
13. Modgil, S., & Prakken, H. (2014). The ASPIC+ framework for structured argumentation: a tutorial. *Argument & Computation*, 5(1), 31–62. https://doi.org/10.1080/19462166.2013.869766
14. Walton, D. (2006). *Fundamentals of Critical Argumentation*. Cambridge University Press. https://doi.org/10.1017/CBO9780511807039
15. Mercier, H., & Sperber, D. (2011). Why do humans reason? Arguments for an argumentative theory. *Behavioral and Brain Sciences*, 34(2), 57–74. https://doi.org/10.1017/S0140525X10000968
16. Stanford Encyclopedia of Philosophy. Informal Logic. https://plato.stanford.edu/entries/logic-informal/
17. Stanford Encyclopedia of Philosophy. Non-monotonic Logic. https://plato.stanford.edu/entries/logic-nonmonotonic/
18. Stanford Encyclopedia of Philosophy. Argument and Argumentation. https://plato.stanford.edu/entries/argument/
19. Bench-Capon, T. J. M., & Dunne, P. E. (2007). Argumentation in artificial intelligence. *Artificial Intelligence*, 171(10–15), 619–641. https://doi.org/10.1016/j.artint.2007.05.001
20. Besnard, P., & Hunter, A. (2008). *Elements of Argumentation*. MIT Press. https://mitpress.mit.edu/9780262026434/elements-of-argumentation/

## 4. Evidence limitations

The literature contains multiple non-equivalent argumentation formalisms and semantics. No single scheme, attack relation or admissibility semantics is universally correct for every domain. The cited works support the need for explicit representation and context, not a claim that one formalism should govern all IThink reasoning. Domain-specific legal, scientific, engineering and safety burdens must remain owner- and policy-defined.
