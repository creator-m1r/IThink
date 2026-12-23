# Research 38 — Contextual Knowledge Retrieval, Entity Disambiguation & Provenance

**Consumer:** AL-AR04-339  
**Status:** literature-grounded architecture input; no claim that human memory retrieval mechanisms directly implement software memory.  
**Purpose:** support a governed contract for resolving ambiguous requests to canonical knowledge references while preserving context, alternatives, source identity and uncertainty.

## 1. Research findings

### R38.01 — Retrieval cues can activate competing memories

**Source:** Jost, K., Khader, P. H., Düsel, P., Richter, F. R., Rohde, K. B., Bien, S., & Rösler, F. (2012). “Controlling conflict from interfering long-term memory representations.” *Journal of Cognitive Neuroscience*. DOI: https://doi.org/10.1162/jocn_a_00199. PubMed: https://pubmed.ncbi.nlm.nih.gov/22288392/.

**Finding:** retrieval cues may be associated with multiple memory representations. In the reported face/spatial-position task, relevant and irrelevant material were both activated; retrieval interference and response conflict were distinguishable.

**Engineering implication:** a query match is not automatically a unique target. A retrieval system should preserve candidate competition and distinguish ambiguity in retrieved knowledge from conflict in the action/answer chosen.

**Limit:** laboratory human-memory results do not establish a software retrieval architecture or a universal neural mechanism.

### R38.02 — Context participates in encoding and retrieval

**Source:** Levy-Gigi, E., & Vakil, E. (2012). “The dual effect of context on memory of related and unrelated themes: discrimination at encoding and cue at retrieval.” *Memory*, 20(7), 728–741. DOI: https://doi.org/10.1080/09658211.2012.701632. PubMed: https://pubmed.ncbi.nlm.nih.gov/22809325/.

**Finding:** context can affect discrimination at encoding and act as a retrieval cue; contextual similarity between target and interfering material changes retrieval outcomes.

**Engineering implication:** provenance context, task context, time, domain and acquisition conditions should be separate typed features. Context can aid selection but must not be used to silently rewrite the underlying claim or source.

**Limit:** context effects vary by task and experimental condition; no universal weighting function follows from this paper.

### R38.03 — Entity linking in short queries is a distinct problem

**Source:** Hasibi, F., Balog, K., & Bratsberg, S. E. (2015). “Entity Linking in Queries: Tasks and Evaluation.” *Proceedings of ICTIR 2015*, 171–180. DOI: https://doi.org/10.1145/2808194.2809473.

**Finding:** query entity linking differs from document entity linking because queries are inherently ambiguous and provide limited context. The work distinguishes semantic mapping from interpretation finding and discusses evaluation.

**Engineering implication:** a short user query must not be forced into one canonical entity merely because one candidate is lexically strongest. Preserve multiple plausible interpretations and detect when more context is needed.

**Limit:** the paper concerns query entity linking; its task definitions do not define all knowledge retrieval or reasoning needs.

### R38.04 — Entity linking requires candidate generation and disambiguation

**Source:** Shen, W., Wang, J., & Han, J. (2015). “Entity Linking with a Knowledge Base: Issues, Techniques, and Solutions.” *IEEE Transactions on Knowledge and Data Engineering*, 27(2), 443–460. DOI: https://doi.org/10.1109/TKDE.2014.2327028. Open manuscript: https://dbgroup.cs.tsinghua.edu.cn/wangjy/papers/TKDE14-entitylinking.pdf.

**Finding:** entity linking maps textual mentions to knowledge-base entities and faces name variation and entity ambiguity. The survey reviews candidate generation, disambiguation, evaluation and applications.

**Engineering implication:** separate candidate generation from candidate selection; retain alias/mention evidence, canonical entity identity, context features and the selected mapping's confidence/uncertainty. A generated candidate is not yet a resolved entity.

**Limit:** entity linking does not solve all forms of conceptual ambiguity, temporal validity, version applicability or causal reasoning.

### R38.05 — Global context can improve coherent disambiguation

**Source:** Oliveira, I. L., Fileto, R., Speck, R., Garcia, L. P. F., Moussallem, D., & Lehmann, J. (2021). “Towards holistic Entity Linking: Survey and directions.” *Information Systems*, 95, 101624. DOI: https://doi.org/10.1016/j.is.2020.101624.

**Finding:** holistic entity linking approaches can use relationships among multiple mentions and semantic coherence across a context, rather than disambiguating every mention independently.

**Engineering implication:** candidate decisions should be checked against the surrounding entity/relation context, but global coherence is a consistency signal, not proof that the most coherent interpretation is true. Preserve local evidence and contradictions.

**Limit:** holistic linking methods may fail when the context itself is incomplete, biased or incorrect.

### R38.06 — Context-aware memory search in long-lived agents

**Source:** Derbinsky, N., & Laird, J. E. (2011). “A Functional Analysis of Historical Memory Retrieval Bias in the Word Sense Disambiguation Task.” *Proceedings of the Twenty-Fifth AAAI Conference on Artificial Intelligence*. Open paper: https://derbinsky.info/_custom/files/research/publications/aaai2011/paper.pdf.

**Finding:** studies functional effects of recency/frequency biases in retrieval from large declarative memory stores for ambiguous cues in a word-sense disambiguation task.

**Engineering implication:** recency and frequency can be candidate-ranking signals, but must be explicit, bounded and subordinate to semantic fit, validity, source quality and task context. Frequent retrieval is not evidence of truth.

**Limit:** results concern a specific cognitive architecture/task; do not directly transfer its bias functions to IThink.

### R38.07 — Context-aware cue selection can improve search

**Source:** Cornell, C. A., Norman, K. A., Griffiths, T. L., Zhang, Q., et al. (2024). “Improving Memory Search Through Model-Based Cue Selection.” *Psychological Science*, 35(1). DOI: https://doi.org/10.1177/09567976231215298.

**Finding:** in the reported human memory experiment (N=195), model-selected effective cues improved recall compared with less effective cues; cue content mattered.

**Engineering implication:** query expansion should be selective and explainable. Add only cues that are supported by the active task/context and preserve original query terms so expansion does not drift into a different question.

**Limit:** human recall experiment does not validate any particular software query expansion model.

### R38.08 — Provenance is necessary for authoritative knowledge

**Source:** Sikos, L. F., & Philp, D. (2020). “Provenance-Aware Knowledge Representation: A Survey of Data Models and Contextualized Knowledge Graphs.” *Data Science and Engineering*, 5, 293–316. DOI: https://doi.org/10.1007/s41019-020-00118-0. Open access: https://link.springer.com/article/10.1007/s41019-020-00118-0.

**Finding:** standard RDF triples do not inherently provide a complete provenance attachment mechanism for generated/processed statements; provenance-aware and contextualized knowledge representations address source authority and context.

**Engineering implication:** retrieval results should preserve claim-level source/provenance references and contextual scope. A text snippet detached from its origin is not an authoritative knowledge object.

**Limit:** provenance representation improves traceability; it does not guarantee source truth or semantic correctness.

## 2. Cross-source synthesis

1. Candidate generation and candidate resolution are different operations.
2. Ambiguous cues may legitimately yield multiple candidates.
3. Local lexical fit and global contextual coherence are distinct signals.
4. Context may disambiguate, but must not silently alter the original request.
5. Recency/frequency can bias retrieval; neither is truth or authority.
6. Retrieval result identity must be canonical, version-pinned and source-bound.
7. A candidate may be relevant but stale, superseded, out of scope or untrusted.
8. Similar names do not prove entity identity; aliases require explicit evidence.
9. Related concepts must not be merged merely because their names or embeddings are close.
10. Reconstruction from retrieved fragments must retain dependency links and identify missing premises.
11. Contradictory candidates should remain visible until an authorized owner resolves them.
12. Low confidence or unresolved ambiguity should trigger a bounded clarification request or a multi-interpretation answer, not fabricated certainty.

## 3. Required distinctions for AL-339

| Condition | Allowed state | Forbidden shortcut |
|---|---|---|
| Candidate found by lexical match | CANDIDATE | Resolved entity |
| One candidate ranks first | TOP_RANKED_CANDIDATE | Proven correct |
| Multiple candidates remain plausible | AMBIGUOUS | Arbitrarily select one |
| Context supports one candidate | CONTEXTUALLY_SUPPORTED | Certain without source evidence |
| Candidate source is stale | STALE_CANDIDATE | Current knowledge |
| Candidate is superseded | SUPERSEDED | Delete history |
| Source is unknown | PROVENANCE_UNKNOWN | Authoritative fact |
| Context is absent | CONTEXT_INSUFFICIENT | Infer user's intent |
| Two claims conflict | CONFLICT_PRESERVED | Average or silently merge |
| Candidate reconstructed from fragments | RECONSTRUCTED_WITH_DEPENDENCIES | Original canonical record |
| No candidate found | NO_MATCH_WITHIN_SEARCH_SCOPE | Knowledge does not exist |
| Search not performed | NOT_SEARCHED | No match |

## 4. Source list

- Jost et al. (2012): https://doi.org/10.1162/jocn_a_00199
- Levy-Gigi & Vakil (2012): https://doi.org/10.1080/09658211.2012.701632
- Hasibi et al. (2015): https://doi.org/10.1145/2808194.2809473
- Shen et al. (2015): https://doi.org/10.1109/TKDE.2014.2327028
- Oliveira et al. (2021): https://doi.org/10.1016/j.is.2020.101624
- Derbinsky & Laird (2011): https://derbinsky.info/_custom/files/research/publications/aaai2011/paper.pdf
- Cornell et al. (2024): https://doi.org/10.1177/09567976231215298
- Sikos & Philp (2020): https://doi.org/10.1007/s41019-020-00118-0

## 5. Evidence limitations

- These studies do not validate an IThink retrieval engine.
- Human memory retrieval is an analogy and source of testable design questions, not a software architecture proof.
- Entity linking does not replace temporal, causal, epistemic, version or applicability reasoning.
- Semantic similarity is not identity, entailment, authority or permission to merge.
- Ranking confidence is not calibrated probability unless calibration is independently established.
- Context may be missing, contradictory, stale, manipulated or irrelevant.
- AL-339 is a read-only cross-owner retrieval integrity and routing specification. It does not create a new canonical memory, entity registry, search index, embedding store, ranking model, ontology, provenance graph or World Model.
