# Research 72 — Memory Reactivation, Updating, Distortion & Trace Preservation

**Research ID:** 72  
**Related architecture:** AL-AR04-373  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

What happens to information when an established memory is retrieved? Under which conditions can new information affect later remembering? What risks arise from source confusion, reconstruction, temporal/contextual mismatch and false attribution? Which findings can responsibly inform a deterministic, auditable knowledge architecture?

This review intentionally treats "reactivation", "updating", "reconsolidation", "extinction", "integration", "reconstruction" and "persistent revision" as distinct concepts. The scientific literature does not support collapsing them into a single universal process.

## 2. Retrieval has both benefits and costs

Roediger, H. L. III, & Abel, M. (2022). **The double-edged sword of memory retrieval.** *Nature Reviews Psychology*, 1, 708–720.  
https://doi.org/10.1038/s44159-022-00115-2

The review describes how retrieval can strengthen later access to retrieved information while also creating opportunities for errors: information retrieved inaccurately or encoded after retrieval may influence later remembering. Retrieval can also affect related information, with direction depending on conditions. Episodic context is discussed as a useful umbrella for understanding these effects.

**Engineering transfer:** retrieving a memory is not a neutral read guarantee. A retrieval event, its reconstruction output and any later encoding/update must be represented separately. Candidate changes need source-segment and temporal lineage.

**Boundary:** this is a review of human memory research; it does not prescribe a software data model or prove that every retrieval operation modifies a trace.

## 3. Reactivation-induced updating: evidence and boundary conditions

Jardine, K. H., Huff, A. E., Wideman, C. E., McGraw, S. D., & Winters, B. D. (2022). **The evidence for and against reactivation-induced memory updating in humans and nonhuman animals.** *Neuroscience & Biobehavioral Reviews*, 136, 104598.  
https://doi.org/10.1016/j.neubiorev.2022.104598

This review surveys evidence for and against reactivation-induced updating across human and nonhuman animal studies. It highlights replication inconsistencies and the need to clarify conditions that destabilize memories, including the specificity of triggers and boundary conditions.

**Engineering transfer:** reactivation alone cannot be treated as proof that an update occurred or that a historical representation is eligible for modification. The system should preserve positive, null and conflicting evidence, and require explicit owner validation before persistent change.

**Boundary:** the review concerns biological memory experiments. A software update candidate is not evidence of neural destabilization.

## 4. Memory modification and distortion across humans and rodents

Brunswick, C. A., Carpenter, C. M., Dennis, N. A., & Kwapis, J. A. (2025). **Not the same as it ever was: A review of memory modification, updating, and distortion in humans and rodents.** *Neuroscience & Biobehavioral Reviews*, 174, 106195.  
https://doi.org/10.1016/j.neubiorev.2025.106195

The review describes memory as reconstructive and continuous, with modifications that may be adaptive or maladaptive. Updating can help knowledge remain relevant as circumstances change, but integration of incorrect or irrelevant information can distort existing memories.

**Engineering transfer:** preserve original source records and represent later interpretations or corrections as linked revisions. A current interpretation must not rewrite the time-indexed historical record.

**Boundary:** the review surveys biological mechanisms across species; it does not establish a deterministic algorithm for software memory modification.

## 5. Stability and flexibility of memory representations

Zaki, Y., & Cai, D. J. (2025). **Memory engram stability and flexibility.** *Neuropsychopharmacology*, 50, 285–293.  
https://doi.org/10.1038/s41386-024-01979-z

The review examines evidence that memory representations can be stable yet flexible, including reactivation, consolidation, updating, forgetting, schema learning, memory linking and representational drift.

**Engineering transfer:** do not assume that one representation alone captures all historically and currently relevant aspects. Maintain stable source/episode identity alongside versioned interpretations and context-specific links.

**Boundary:** cellular ensembles and representational drift are biological phenomena, not direct analogues of software revision IDs or hashes.

## 6. Memory updating and prediction error

Extensive literature reviews discuss prediction error as one possible factor associated with memory destabilization and updating, while also emphasizing complex conditions and boundary effects. For example:

- **Updating memories—The role of prediction errors in memory reconsolidation** (2015), *Behavioural Brain Research*, DOI 10.1016/j.bbr.2014.10.011.
- **Memory persistence: from fundamental mechanisms to translational opportunities** (2024), *Translational Psychiatry*, DOI 10.1038/s41398-024-02808-z.
- **The evidence for and against reactivation-induced memory updating** (2022), DOI 10.1016/j.neubiorev.2022.104598.

The evidence does not justify a universal rule that every mismatch triggers memory updating, or that a prediction-error signal alone is sufficient to establish that an existing memory has been modified.

**Engineering transfer:** if IThink uses a prediction-error term, it must be grounded in an exact prediction registered before outcome observation, with pinned target, horizon, context, observation quality and comparison rule. The mismatch remains a discrepancy artifact until canonical owners determine what it means.

**Boundary:** do not equate prediction error with surprise, novelty, contradiction, reward prediction error or a software diff. Do not infer a biological reconsolidation window from a timestamp or retrieval event.

## 7. Source monitoring and reconstructed memory

Source monitoring research demonstrates that identifying where remembered information came from is a distinct cognitive task and can be error-prone. Johnson, Hashtroudi & Lindsay (1993), *Source Monitoring*, Psychological Bulletin, 114(1), 3–28, DOI 10.1037/0033-2909.114.1.3, is a foundational review. AL-218 and AL-272-50 already use this literature to justify explicit source labels.

**Engineering transfer:** source attribution belongs at the content-segment level where feasible. Original observation, later report, internal inference, reconstruction and current observation must not be merged into a single unattributed narrative.

**Boundary:** software provenance fields do not guarantee that the underlying human or external source was accurate; they only make attribution inspectable.

## 8. Implications for deterministic knowledge architecture

1. **Preserve the original:** immutable original event/source snapshots remain independently addressable.
2. **Represent later knowledge separately:** new observation and interpretation become linked, time-indexed records or candidates.
3. **Bind every candidate to its parent:** exact object/version, not a fuzzy topic or alias.
4. **Preserve segment origins:** direct record, source assertion, current observation, reconstruction, inference, user correction and unknown.
5. **Keep time dimensions separate:** event, observation, retrieval, recorded, valid and commit times.
6. **Treat discrepancy as a signal:** mismatch may arise from error, change in world, context shift, source conflict or measurement failure.
7. **Do not overstate prediction error:** require pre-outcome prediction and comparison contract.
8. **Isolate candidates:** unapproved revisions must not contaminate canonical reads.
9. **Validate exact candidate:** bind validation, reviewer, approval and commit to the same immutable candidate hash/version.
10. **Preserve history through compensation:** a failed update is not erased; a compensating revision is a new event.
11. **Preserve dependence and counterevidence:** duplicated reports do not become independent corroboration.
12. **Maintain historical/current distinction:** a statement can remain historically true while no longer describing current conditions.

## 9. Mapping to AL-373

AL-373 consumes:
- AL-272-50 original memory, reconstruction, source labels and reactivation update candidates;
- AL-023/118/325 retrieval identity, cue and candidate records;
- AL-150 episode/event identity and temporal boundaries;
- AL-050/074 provenance and canonical persistence;
- AL-058 freshness and invalidation;
- AL-107/220 uncertainty and calibration;
- AL-113/243 World Model/context revisions;
- AL-131 epistemic diagnosis and KnowledgeRevision;
- AL-218 evidence review, retrospective replay and validated consolidation;
- AL-130 trace/replay;
- AL-330 candidate isolation, semantic diff, validation, governance, commit and compensation;
- AL-335 context/version compatibility;
- AL-352 consolidation fidelity;
- AL-362 forecast/hypothesis boundary evidence where applicable;
- AL-372 availability and exact-target reactivation.

AL-373 audits only the cross-owner lineage and original-memory preservation boundary. It creates no memory-update mechanism, source monitor, evidence verifier, belief updater, revision lifecycle or approval workflow.

## 10. Scientific limitations

- Human and animal studies use different tasks, measures and biological systems.
- Reactivation-induced updating has documented null findings and replication problems.
- The conditions under which memories become modifiable are not universal or fully settled.
- Retrieval can strengthen, weaken, distort or leave later memory unaffected depending on context and procedure.
- Prediction error is not a universal sufficient trigger.
- Biological memory traces are not equivalent to software records, hashes or revision candidates.
- The research does not establish that IThink should emulate any particular neural mechanism.
- All software transfer requires independent tests with exact provenance, temporal leakage, source-dependence, candidate-isolation and historical reconstruction fixtures.
