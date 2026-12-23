# Research 70 — Episodic Context, Source Monitoring & Working-Memory Admission

**Research ID:** 70  
**Related architecture:** AL-AR04-371  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

Which findings support a separation between retrieving an episode, reconstructing its context/source, selecting information for an active task and maintaining/restoring a bounded working representation? What are the risks when these operations are treated as one undifferentiated "memory" process?

Research 70 does not define another memory subsystem. IThink already has canonical owners for episodic retrieval, reconstruction, source monitoring, attention, working memory, workspace integration and restoration. The research supports a narrow audit of the handoff between those owners.

## 2. Source monitoring: remembering an item is not remembering its source

Johnson, Hashtroudi & Lindsay (1993). *Source Monitoring*. Psychological Bulletin, 114(1), 3–28.  
https://doi.org/10.1037/0033-2909.114.1.3

The source-monitoring framework treats judgments about where information came from as a distinct process from remembering the information itself. People may confuse externally perceived information, internally generated thoughts, imagination and inference. Source attribution uses qualitative characteristics and contextual information, and can be erroneous.

**Engineering transfer:** content and source must remain separate fields. A recalled phrase, claim or event description must not acquire an external-source attribution merely because it is familiar or fluent. A workspace item must preserve whether its source was a direct event record, user statement, external source, internal inference, reconstruction or simulation.

**Boundary:** this is a cognitive framework, not a guarantee that a software system can infer source from content. For IThink, source status must come from explicit provenance and owner-issued records.

## 3. Context as a retrieval cue: retrieved-context models

Polyn & Cutler (2017). *Retrieved-context models of memory search and the neural representation of time*.  
https://memory.psy.vanderbilt.edu/files/pubs/PolyCutl17.pdf

Retrieved-context accounts model temporal context as a representation that changes as events are experienced. Items become associated with the context active during encoding; retrieval can reinstate part of that context, which then influences subsequent search.

**Engineering transfer:** retrieval requests should preserve task/time/context cues, and the active workspace should record which context version caused a memory candidate to be retrieved. Context reinstatement must be explicit and versioned; it cannot silently rewrite the current task context.

**Boundary:** computational cognitive models explain selected behavioral phenomena. A software context vector or task descriptor is not thereby a biological temporal-context representation.

## 4. Empirical evidence for temporal-context reinstatement

Manning et al. (2018). *Human Episodic Memory Retrieval Is Accompanied by a Neural Contiguity Effect*. Journal of Neuroscience, 38(17), 4200–4211.  
https://doi.org/10.1523/JNEUROSCI.2312-17.2018

The study reported that successful retrieval of a studied item was accompanied by reinstatement of aspects of the temporal context associated with its original presentation. The result supports a relation between episodic recollection and temporal-context recovery in the studied task.

**Engineering transfer:** when an episode is admitted to an active workspace, the original temporal context and its uncertainty should remain attached. The audit checks whether context references survive candidate → workspace → checkpoint → restoration.

**Boundary:** the observed neural result does not specify a universal software algorithm or prove that every memory retrieval reinstates context in the same way.

## 5. Context-dependent retrieval and mental reinstatement

*The role of context in episodic memory: Behavior and neurophysiology* (2021), Psychology of Learning and Motivation, 75, 157–199.  
https://doi.org/10.1016/bs.plm.2021.06.003

The review discusses retrieved-context models in which context representation changes over time and recovered memories reinstate their own contextual features, which can become cues for subsequent search.

*Remembering and reconstructing episodic context: An overview of source monitoring methods and behavioral findings* (2021), Psychology of Learning and Motivation, 75, 79–124.  
https://doi.org/10.1016/bs.plm.2021.06.002

The chapter distinguishes source memory based on remembering contextual features from reconstructive source guessing. The distinction matters because a plausible source reconstruction is not equivalent to direct source recollection.

**Engineering transfer:** a workspace must preserve both the source attribution and how that attribution was obtained. If source attribution is reconstructed or unknown, the label must survive compression and restoration.

**Boundary:** source-monitoring judgments are task- and context-dependent; no single behavioral cue is a universally reliable source detector.

## 6. Working-memory gating and item-to-context binding

Kessler & Verschooren (2025). *Working memory updating for free items and for item-to-context bindings*. Memory & Cognition.  
https://doi.org/10.3758/s13421-025-01728-7

The work examines updating of working-memory contents and item-to-context bindings. It motivates treating the identity of an item and its contextual binding as related but distinguishable representational components.

**Engineering transfer:** a workspace pointer must bind both canonical item identity and task/context identity. Updating the item content without updating or validating its context binding can produce stale or mis-scoped working memory.

**Boundary:** the behavioral task does not prescribe a production workspace data model or universal update policy.

## 7. Strategic prioritization and gating

Allen, Atkinson & Hitch (2024). *Getting value out of working memory through strategic prioritisation*. Quarterly Journal of Experimental Psychology.  
https://doi.org/10.1177/17470218241258102

The work addresses strategic prioritization in working memory. It supports the general observation that maintaining information is selective and that priority can influence what is retained for a task.

van Dooren, Jongkees & Sellaro (2025). *Self-prioritization in working memory gating*. Memory & Cognition.  
https://doi.org/10.3758/s13414-024-02869-8

The study examines prioritization effects in working-memory gating.

**Engineering transfer:** admission and retention decisions should expose the owner-issued reason and preserve separate priority dimensions. The audit must not reconstruct an alternative priority score; it verifies that the receiving workspace representation matches the decision actually made by AL-272-36/57.

**Boundary:** human prioritization findings do not establish that one universal software ranking function is optimal.

## 8. Working memory needs pointers

Awh & Vogel (2025). *Working memory needs pointers*. Trends in Cognitive Sciences.  
https://doi.org/10.1016/j.tics.2024.12.006

The perspective emphasizes the role of pointers in working-memory representation and how pointers can support access to information without requiring every detail to remain active.

**Engineering transfer:** bounded workspace items may be references to canonical long-term objects rather than copied payloads. Such pointers must retain stable identity, version, access scope, source provenance and a clear failure mode if resolution is unavailable.

**Boundary:** a software pointer is an engineering analogy, not a claim that biological working memory literally uses database references.

## 9. Reconstruction can be distorted by retrieval

Roediger & Abel (2022). *The double-edged sword of memory retrieval*. Nature Reviews Psychology, 1, 708–720.  
https://doi.org/10.1038/s44159-022-00115-2

The review describes how retrieval can strengthen later access while also creating opportunities for errors, changes to related memories and encoding of information introduced during retrieval.

**Engineering transfer:** reading/reconstructing a memory must not silently overwrite the original event record. Any new reconstruction, summary or interpretation remains a derived object with its own source set, assumptions, revision and provenance. The workspace may hold it for current reasoning only with its derived status preserved.

**Boundary:** findings about human memory modification do not imply that software retrieval necessarily modifies canonical memory. AL-371 audits explicit software lifecycle records rather than assuming biological reconsolidation.

## 10. Episodic retrieval and computational cognitive architectures

Nuxoll & Laird (2004). *A Cognitive Model of Episodic Memory Integrated With a General Cognitive Architecture*. Proceedings of the International Conference on Cognitive Modeling.  
https://web.eecs.umich.edu/~soar/sitemaker/docs/pubs/nuxoll-2004-ICCM-epmem.pdf

The paper describes functional stages of episodic memory in a cognitive architecture: encoding, storage, retrieval and use of retrieved memories. It is an early computational example of integrating episodic memory with a broader cognitive architecture.

**Engineering transfer:** retrieval and use are distinct stages. A memory being retrieved does not mean it has been admitted, integrated, retained or made applicable to the active task. Each stage requires an explicit contract and receipt.

**Boundary:** this is a particular cognitive architecture and task demonstration, not a universal model of memory or evidence of human-equivalent cognition.

## 11. Synthesis for IThink

1. Content and source are distinct; source attribution must remain explicit.
2. Recollection, reconstructed source, inference and familiarity must not be collapsed.
3. Context cues are part of retrieval identity and must remain attached to the candidate.
4. Candidate retrieval and working-memory admission are separate operations.
5. Item identity and task/context binding are distinct but jointly necessary.
6. A bounded workspace may use pointers to canonical memory, but pointers require exact version and access scope.
7. Priority and admission decisions must retain their canonical owner and reason.
8. Compression must preserve provenance, epistemic status, temporal scope, exceptions and dependencies.
9. A checkpoint is a versioned state artifact, not proof of successful restoration.
10. Restoration must validate target task/workspace identity and current compatibility.
11. A reconstructed or summarized item cannot be re-ingested as an original event.
12. Missing context or source evidence must remain UNKNOWN/INCOMPLETE.
13. The audit should compare owner-issued receipts rather than create a competing retrieval or attention policy.
14. The system must not claim that engineering context reinstatement reproduces biological episodic memory.

## 12. Mapping to AL-371

AL-371 consumes:
- AL-023/118/325 retrieval candidates and artifacts;
- AL-150 event/episode identity and segmentation;
- AL-218/272-50 memory type, source monitoring and reconstruction status;
- AL-050/074 provenance, canonical item/version and storage refs;
- AL-058 freshness/invalidation;
- AL-149/207 temporal semantics;
- AL-339 contextual retrieval and reconstruction integrity;
- AL-272-36 attention/admission/eviction decisions;
- AL-272-57 workspace integration, compression, checkpoint and restoration receipts;
- AL-335 version/context compatibility;
- AL-130 event/provenance trace;
- AL-352 consolidation fidelity;
- AL-357 goal/intent continuity where applicable.

It checks that the owner records form a semantically intact candidate-to-workspace lifecycle. It creates no memory item, workspace state, checkpoint, priority score, attention decision, provenance graph or restoration operation.

## 13. Research limitations

The literature supports contextual retrieval cues, separate source monitoring, selective working-memory maintenance and the possibility that retrieval can alter later remembering. It does not specify a universal software architecture, prove a single biological mechanism, or establish that a computational workspace is equivalent to human working memory. AL-371 therefore limits its claims to inspectable owner records, exact version bindings and task-scoped lifecycle continuity.
