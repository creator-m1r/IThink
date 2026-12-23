# Research 188 — Knowledge revision coordination, dependency-directed impact and historical consistency

**Purpose:** research dossier for AL-AR04-600. The sources support the coordination protocol, dependency analysis and history requirements. They do not select a runtime architecture, belief-revision operator, database schema or event broker for IThink.

## 1. Research synthesis

### 1.1 Belief revision is not a generic overwrite

The AGM tradition distinguishes expansion, contraction and revision. Revision accepts new information while managing conflicts with prior commitments; contraction relinquishes a commitment while preserving as much of the remaining theory as the chosen operator permits. These are formal operations over a specified representation of belief, not permission to rewrite arbitrary memory records. The SEP review emphasizes that the classical AGM model assumes a deductively closed belief set, while belief-base, iterated and non-prioritized approaches address different representational and operational conditions. Therefore AL-600 coordinates calls to AL-097 and AL-435; it does not define a competing revision operator.

### 1.2 Relevance matters: do not invalidate everything

Classical revision postulates alone do not guarantee that changes remain local to the subject matter of new information. Relevance-sensitive approaches add constraints to protect unrelated parts of the belief state. AL-600 therefore requires typed dependency edges, exact scope and a reason for every included or excluded dependent object. A filename mention, citation or shared vocabulary is not enough to propagate invalidation.

### 1.3 Truth-maintenance systems motivate explicit reasons and assumption dependencies

Doyle's TMS records reasons for beliefs and supports dependency-directed backtracking when assumptions are defeated. de Kleer's assumption-based TMS makes assumption sets and alternative contexts explicit, which helps explain why inconsistent information and competing explanations should not be collapsed into one current truth flag. These works motivate the representation of justifications, assumptions, defeaters and affected derivations. AL-600 does not instantiate a new TMS; canonical reasoning and belief owners remain in place.

### 1.4 Dependency tracking supports selective revalidation, but epistemic edges are heterogeneous

Self-adjusting computation tracks computational dependencies so that changed inputs can trigger selective recomputation. This is a useful analogy for revalidation frontiers and change propagation. However, a computational dependency is not equivalent to empirical support, common-source dependence, causal influence, semantic mapping or mere citation. AL-600 defines separate edge semantics and propagation policies; only owner-confirmed typed edges participate in the corresponding closure.

### 1.5 Provenance explains where outputs came from, not whether they are true

Database provenance research tracks which source tuples contribute jointly or alternatively to derived query outputs. W3C PROV describes entities, activities and agents. These models support lineage and explanation, but provenance is not truth, authenticity, evidence independence or causal proof. AL-600 reads canonical lineage and does not create another provenance graph.

### 1.6 Append-only event histories preserve corrections and point-in-time states

Event-sourcing guidance describes immutable event histories, replay, projections and compensating events. It also warns about concurrency, duplicate delivery, schema evolution, replay complexity and eventual consistency. AL-600 adopts the documentary principles of immutable history, explicit event identity, idempotency, point-in-time reconstruction and compensating corrections. It does not mandate that IThink implement a new event store or adopt event sourcing across the entire system.

### 1.7 Cross-owner completion is not an atomic transaction

Canonical owners may respond at different times and with different revisions. A locally successful revalidation does not imply that every downstream owner has accepted the change. The coordination case must retain per-owner receipts, partial completion and unresolved frontiers. Eventual consistency and delayed projections must be visible rather than disguised as a global commit.

### 1.8 Iterated revision requires ordered history

A sequence of changes can produce different outcomes depending on order and the policy used to retain prior commitments. AL-600 therefore preserves event order, valid time, record time, owner revision and the baseline against which each decision was made. A later receipt cannot retroactively rewrite the state that was legitimately visible at an earlier cutoff.

## 2. Bibliography (18 sources)

1. **Stanford Encyclopedia of Philosophy — Logic of Belief Revision.** https://plato.stanford.edu/entries/logic-belief-revision/

   Current SEP overview; substantive revision 2026-07-29. Covers expansion, contraction, revision, AGM postulates, belief bases versus deductively closed belief sets, iterated and non-prioritized change, relevance-sensitive revision and limits of classical AGM models.

2. **Alchourrón, Gärdenfors and Makinson (1985) — On the Logic of Theory Change: Partial Meet Contraction and Revision Functions.** https://www.cambridge.org/core/journals/journal-of-symbolic-logic/article/abs/on-the-logic-of-theory-change-partial-meet-contraction-and-revision-functions/7ED837BAD5FB6D9A7C77906D73527F9C

   Foundational formal account of contraction and revision functions. Partial-meet contraction selects among maximal subsets that no longer imply a target proposition; the representation results characterize classes of rational revision operators.

3. **Doyle (1979) — A Truth Maintenance System.** https://www.sciencedirect.com/science/article/pii/0004370279900080

   Foundational TMS paper: records reasons for beliefs, supports revision when discoveries contradict assumptions, dependency-directed backtracking and explanation of beliefs/actions. It motivates explicit justification and dependency records, not an unrestricted automatic truth oracle.

4. **Doyle (1979) — A Glimpse of Truth Maintenance.** https://ijcai.org/proceedings/1979/51

   IJCAI paper introducing reasons for belief and dependency-directed backtracking as a problem-solver subsystem. Useful for the idea that derived beliefs need recorded reasons and affected assumptions must be traced.

5. **de Kleer (1986) — An Assumption-Based TMS.** https://www.sciencedirect.com/science/article/pii/0004370286900809

   Assumption-based TMS models belief support through assumption sets and justifications, supporting inconsistent information and multiple contexts. It illustrates why assumption dependencies and alternatives must be explicit.

6. **de Kleer (1986) full text — An Assumption-Based TMS.** https://www.dekleer.org/Publications/An%20Assumption-Based%20TMS.pdf

   Full-text exposition of nodes, justifications, in/out assumptions and dependency-directed services. The system's dependency representation is a conceptual source, not a prescribed IThink database schema.

7. **Levi (2004) — Supposition and Belief Change.** https://academic.oup.com/book/3641/chapter-abstract/144971690

   Discusses justified contraction and competing strategies for relinquishing beliefs; supports explicit rationale for what is withdrawn rather than treating belief change as simple overwrite.

8. **Green, Karvounarakis and Tannen (2007) — Provenance Semirings.** https://doi.org/10.1145/1265530.1265535

   Database provenance algebra tracks how source tuples contribute jointly or alternatively to derived outputs. It motivates typed derivation lineage, while not equating provenance with truth or causal dependence.

9. **Acar et al. (2006) — A Library for Self-Adjusting Computation.** https://www.sciencedirect.com/science/article/pii/S1571066106001290

   Describes dependency tracking and change propagation for computations affected by changing inputs. Relevant to selective revalidation, with important limits: computational dependency is not the same as epistemic support or factual validity.

10. **Acar (2005) — Self-Adjusting Computation.** https://csd.cmu.edu/academics/doctoral/degrees-conferred/umut-a-acar

   Doctoral research abstract on dependence tracking and change propagation under external input changes. Supports incremental impact analysis, not a claim that every knowledge dependency is computationally deterministic.

11. **Microsoft Azure Architecture Center — Event Sourcing pattern.** https://learn.microsoft.com/en-us/azure/architecture/patterns/event-sourcing

   Architecture guidance on append-only event histories, replay, projections, compensating events, schema evolution, concurrency and eventual consistency. It also warns of operational complexity and that projections may lag behind the event stream.

12. **AWS Prescriptive Guidance — Event sourcing pattern.** https://docs.aws.amazon.com/prescriptive-guidance/latest/cloud-design-patterns/event-sourcing-pattern.html

   Describes immutable event stores, point-in-time reconstruction, replay and snapshots, plus concurrency, idempotency, eventual consistency, schema evolution and external side-effect hazards during replay.

13. **W3C — PROV-O: The PROV Ontology.** https://www.w3.org/TR/prov-o/

   Standard ontology for entities, activities, agents, derivation and attribution. Useful for owner/source lineage links; it does not certify authenticity, semantic correctness or truth.

14. **W3C — PROV Model Primer.** https://www.w3.org/TR/prov-primer/

   Primer on provenance entities, activities, agents, derivation and bundles. Supports explicit lineage and responsible activity attribution.

15. **Darwiche and Pearl (1997) — On the Logic of Iterated Belief Revision.** https://doi.org/10.1007/BF00248565

   Formalizes constraints on sequences of belief revisions. It shows that repeated revision is a distinct problem from one-shot input assimilation and motivates preserving ordered revision history.

16. **Parikh (1999) — Belief Revision and Relevant Changes.** https://www.ijcai.org/Proceedings/99-1/Papers/020.pdf

   Introduces relevance-sensitive belief change: revision should protect unrelated parts of a belief state from unnecessary change. This supports bounded impact scope and explicit justification for each affected region.

17. **Makinson (2003) — Bridges from Classical to Nonmonotonic Logic.** https://www.elsevier.com/books/bridges-from-classical-to-nonmonotonic-logic/makinson/978-0-444-51210-4

   Survey-oriented treatment of nonmonotonic reasoning and belief change. Useful for distinguishing monotonic consequence from defeasible assumptions and revision under new information.

18. **Green et al. (2007) — Provenance for Database Transformations — research overview.** https://simons.berkeley.edu/talks/provenance-database-transformations

   Explains provenance annotations through relational transformations and the distinction between joint and alternative contributions. Supports typed provenance propagation rather than untyped citation reachability.

## 3. Interpretation limits

- AGM postulates apply to specified belief representations and revision operators. They do not dictate how IThink should resolve every empirical, temporal, causal, ethical or safety conflict.
- TMS dependency structures are useful conceptual models, but the coordinator must not create a duplicate truth-maintenance or belief store.
- Incremental computation literature concerns computation graphs and recomputation. Its dependency semantics cannot be transferred wholesale to empirical evidence or semantic relations.
- Provenance semirings describe contribution structure for supported data transformations. They do not establish that an input source is authentic or a proposition true.
- Event sourcing is a design pattern with substantial trade-offs. AL-600's immutable-history requirements do not imply a mandate to replace existing IThink persistence with an event store.
- Compensating events preserve the original event and record correction; they do not erase the original or prove that all downstream projections have already converged.
- A dependency closure is only as complete as the canonical owners' exposed relations, declared scope and snapshot guarantees. Unknown dependencies must remain visible.
- This dossier is documentary research. It does not claim that AL-600 has been implemented, empirically validated or connected to live owner services.
