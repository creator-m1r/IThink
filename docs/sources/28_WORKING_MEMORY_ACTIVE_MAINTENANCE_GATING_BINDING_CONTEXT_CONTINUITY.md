# Research 28 — Working Memory, Active Maintenance, Gating, Binding and Context Continuity

**Supports:** AL-AR04-440. This is a focused source synthesis for computational architecture. It preserves disagreement among working-memory theories and does not claim that a digital system reproduces human cognition.

## 1. Strategic prioritization and limited active maintenance

**Source:** Allen, R. J., Atkinson, A. L., & Hitch, G. J. (2025; first published online 2024). *Getting value out of working memory through strategic prioritisation: Implications for storage and control*. Quarterly Journal of Experimental Psychology, 78(2), 405–424. https://doi.org/10.1177/17470218241258102

The review describes working memory as an active system for temporary maintenance and processing in support of cognition and action. It summarizes evidence that selective prioritization can improve memory for prioritized items, while not necessarily improving overall task performance. Prioritization is effortful and interacts with encoding, maintenance, retrieval, distraction and executive load.

**AL-440 consequence:** active maintenance, selection and task performance must be measured separately. Do not infer a general intelligence gain from better retention of one selected item.

**Limitations:** much of the reviewed evidence is based on visual working-memory paradigms with young adults; transfer to all modalities and computational systems is not automatic.

## 2. Input gating and stability/flexibility

**Source:** van Dooren, R., Jongkees, B. J., & Sellaro, R. (2025). *Self-prioritization in working memory gating*. Attention, Perception, & Psychophysics, 87, 399–414. https://doi.org/10.3758/s13414-024-02869-8

The article describes input gating as regulating whether new information enters working memory or whether current contents are maintained against interference. Gate opening supports updating; gate closing supports maintenance. The paper discusses theoretical links to prefrontal–basal-ganglia models while examining self-prioritization.

**AL-440 consequence:** implement explicit admission/update and maintenance/protection operations. Treat gating as a functional computational abstraction, not a claim that the software reproduces dopamine or basal-ganglia circuitry.

**Limitations:** biological mechanisms and task-specific gating effects cannot be reduced to one universal digital threshold.

## 3. Item updating versus item-to-context binding updating

**Source:** Kessler, Y., & Verschooren, S. (2025). *Working memory updating for free items and for item-to-context bindings: When attention is enough and when gating is needed*. Memory & Cognition. https://doi.org/10.3758/s13421-025-01728-7

The paper distinguishes updating an item from updating the binding between an item and its context. Its findings support the possibility that these forms of updating can involve different mechanisms: attention may suffice for some item updates, while binding updates may require controlled gating.

**AL-440 consequence:** item identity and temporary binding identity are separate records and operations. Replacing a role/context binding must not silently replace the item itself.

**Limitations:** this is a specific experimental paradigm and does not establish that all real-world context updates follow the same split.

## 4. Cognitive stability and task switching

**Source:** Egner, T. (2023). *Principles of cognitive control over task focus and task switching*. Nature Reviews Psychology, 2, 702–714. https://doi.org/10.1038/s44159-023-00234-4

The perspective distinguishes cognitive stability (maintaining a task focus and shielding it from distraction) from flexibility (switching when circumstances change). It proposes partially independent mechanisms whose strategic regulation is influenced by recent task demands and episodic reinstatement when context resembles a prior experience.

**AL-440 consequence:** preserve task sets and context snapshots independently from the attention scheduler. Resume can use context recognition, but must validate owner revisions and current facts rather than blindly replay an old state.

**Limitations:** the proposed architecture is a theoretical synthesis; it is not a settled complete model.

## 5. Working memory and the role of attention control

**Source:** Lee, Y., & Engle, R. (2026). *Beyond Working Memory Capacity: Attention Control as the Underlying Mechanism of Cognitive Abilities*. Journal of Intelligence, 14(2), 22. https://doi.org/10.3390/jintelligence14020022

The review argues that some working-memory-capacity effects may reflect attention control, including goal maintenance and interference management, rather than storage capacity alone. It recommends distinguishing attention control, storage and representational processes in measurement.

**AL-440 consequence:** keep AL-439 attentional control separate from AL-440 active-state maintenance and temporary representations. Evaluate each subsystem with distinct metrics and cross-system tests.

**Limitations:** this is a theoretical review and the relative contributions vary by domain.

## 6. Contemporary working-memory research directions

**Source:** Adam, K. C. S., Klatt, L.-I., Miller, J. A., Rösner, M., Fukuda, K., & Kiyonaga, A. (2024). *Beyond Routine Maintenance: Current Trends in Working Memory Research*. Journal of Cognitive Neuroscience. https://doi.org/10.1162/jocn_a_02298

The symposium review highlights sensory modalities, context-sensitive and action-oriented representations, the structure/integration of multiple items and overlap between working memory and other cognitive processes.

**AL-440 consequence:** do not assume working memory is only verbal storage or a fixed set of slots. Represent modality, task context, future action role, feature bindings and integration dependencies.

**Limitations:** the review surveys active research questions; it does not prescribe one universal architecture.

## 7. Research-to-specification trace

| Source | Contribution | AL-440 design consequence | Evidence boundary |
|---|---|---|---|
| R28-01 | active maintenance and selective prioritization | separate maintenance from performance outcomes | domain transfer uncertain |
| R28-02 | input gating and maintenance/update balance | explicit input gate and protected active state | functional abstraction only |
| R28-03 | item vs item-context binding update | separate item and binding identities/operations | paradigm-specific evidence |
| R28-04 | stability/flexibility and task switching | versioned task sets and validated resumption | theoretical synthesis |
| R28-05 | attention control and storage contributions | separate AL-439 and AL-440 metrics | relative contribution varies |
| R28-06 | modality/context/action/structure trends | multimodal, contextual and relational active state | active research landscape |

## 8. Falsifiable design hypotheses

1. Separating item updates from binding updates will reduce context-contamination errors compared with a single mutable record.
2. Controlled input gating will reduce accidental overwrites of active premises while preserving timely updates when task context changes.
3. Immutable checkpoints plus continuity certificates will reduce undetected context drift after interruptions compared with unversioned summaries.
4. Explicit open-variable records will reduce fabricated premise completion and make blocked reasoning chains diagnosable.
5. Active/latent representation states with stable retrieval references will reduce active-state pressure without increasing unrecoverable information loss.
6. Branch isolation and compatibility-checked merges will reduce cross-hypothesis contamination compared with shared mutable context.
7. Separate measures for attention allocation, working-state integrity and task performance will reveal failure causes hidden by a single aggregate score.

These hypotheses require controlled fixtures, representative multimodal tasks, interruption and context-change scenarios, explicit baselines, false-positive/negative accounting, resource measurements, independent adjudication and replication. No experiment was performed for this dossier.

## 9. Open research questions

- Is active working memory best represented as a set of activated items, temporary bindings, task-specific state or a hybrid?
- Which state updates should follow attention automatically, and which require explicit gating?
- How should capacity depend on item complexity, relational density, modality and interference?
- How can implicit premises be captured without making the system overconfident about inferred context?
- How should a continuity certificate distinguish harmless context change from a premise-breaking change?
- How can shared working state support genuine parallel processing without race conditions?
- What minimum state must be preserved to resume a multi-step proof, diagnosis, design or scientific inquiry?
- Which biological analogies are useful at the functional level, and which should remain descriptive only?

**Research status:** source-grounded design synthesis. No systematic meta-analysis, new experiment, implementation, local runtime validation or independent reproduction was performed.
