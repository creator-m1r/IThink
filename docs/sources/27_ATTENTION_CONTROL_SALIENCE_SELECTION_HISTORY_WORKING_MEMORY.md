# Research 27 — Attention Control, Salience, Selection History and Working-Memory Prioritization

**Supports:** AL-AR04-439. This is a focused research synthesis for computational attention architecture. It distinguishes findings, theoretical interpretations and design hypotheses; it does not establish a complete brain model or validate IThink.

## 1. Attentional capture and control: a tripartite account

**Source:** Theeuwes, J. (2025). *Attentional Capture and Control*. Annual Review of Psychology, 76, 251–273. https://doi.org/10.1146/annurev-psych-011624-025340

The review discusses interaction and competition among top-down control, bottom-up capture and selection-history influences. Salient events may capture attention even when inconsistent with current goals; control over capture is conditional rather than absolute.

**AL-439 implications:** represent goal-directed bias, stimulus-driven salience and selection history as separate influences. A single relevance score would erase important distinctions. The system needs explicit capture detection, resistance and audit.

**Limitations:** findings are task- and stimulus-dependent; no single control rule eliminates attentional capture in every setting.

## 2. Large-scale functional networks and the limits of an independent attention system

**Source:** Cook, A. J., Im, H. Y., & Giaschi, D. E. (2025). *Large-scale functional networks underlying visual attention*. Neuroscience & Biobehavioral Reviews, 173, 106165. https://doi.org/10.1016/j.neubiorev.2025.106165

This review compares evidence from fMRI, EEG, MEG and behavioral tasks. It discusses dorsal attention, ventral attention and executive-control network contributions, while warning that treating attention as a fully independent system can obscure interactions with sensory and cognitive processes.

**AL-439 implications:** attention is an interacting control layer across IThink subsystems, not an isolated module that owns perception, working memory or executive control. Keep task and modality dependence explicit.

**Limitations:** visual-attention focus does not automatically generalize to every sensory modality or all forms of internal attention.

## 3. Attention as a multilevel balancing process

**Source:** *Attention as a multi-level system of weights and balances* (2022). Wiley WIREs Cognitive Science. https://doi.org/10.1002/wcs.1633

The article offers an integrative conceptual view in which attention dynamically balances externally and internally generated signals. Top-down, bottom-up and experience-driven factors influence competition across processing levels.

**AL-439 implications:** represent priority as a structured vector and selection as a context-sensitive comparison, not a single hard-coded number. External stimuli and internal memories/thoughts must both be eligible targets.

**Limitations:** this is a conceptual synthesis, not a universally accepted quantitative theory.

## 4. Working-memory prioritization

**Source:** Allen, R. J., Atkinson, A. L., & Hitch, G. J. (2025; first published 2024). *Getting value out of working memory through strategic prioritisation: Implications for storage and control*. Quarterly Journal of Experimental Psychology, 78(2), 405–424. https://doi.org/10.1177/17470218241258102

The review describes selective attention as a means of prioritizing some contents in capacity-limited working memory. Prioritization is effortful and interacts with encoding, maintenance, retrieval, distraction and executive load; improved memory for prioritized items does not necessarily mean overall task performance improves.

**AL-439 implications:** active working-memory access should be explicitly managed; selection, maintenance and retrieval are distinct operations. A local improvement in one target's retention must not be mistaken for a global cognitive performance gain.

**Limitations:** much of the reviewed evidence derives from visual working-memory paradigms and should not be assumed identical across all domains.

## 5. Individual differences in attention control

**Source:** Unsworth, N., Miller, A. L., & Strayer, D. L. (2024). *Individual differences in attention control: A meta-analysis and re-analysis of latent variable studies*. Psychonomic Bulletin & Review, 31, 2487–2533. https://doi.org/10.3758/s13423-024-02516-1

The meta-analysis and re-analysis considered 90 independent samples and more than 23,000 participants, reporting evidence for a coherent attention-control factor in most included studies and associations with working memory, shifting, intelligence, long-term memory and processing speed.

**AL-439 implications:** attention control is related to several cognitive functions but should not be collapsed into any one of them. A system audit should measure multiple task outcomes and avoid attributing all failures to attention.

**Limitations:** latent-variable relationships do not by themselves identify a unique mechanism or prove a direct causal architecture.

## 6. Locus coeruleus–norepinephrine and adaptive gain

**Source:** Torres, A. S., Robison, M. K., & Brewer, G. A. (2025). *The role of the LC-NE system in attention: From cells, to systems, to sensory-motor control*. Neuroscience & Biobehavioral Reviews, 106233. https://doi.org/10.1016/j.neubiorev.2025.106233

The review discusses links between LC-NE dynamics, neural gain, signal-to-noise regulation, cognitive flexibility, task engagement and distractibility, and compares several theoretical accounts.

**AL-439 implications:** signal amplification and global readiness are useful computational analogies, but they must remain distinct from semantic priority. Attention may need a readiness/gain state in addition to target-specific allocation.

**Limitations:** a neuromodulatory mechanism is not equivalent to a software scheduler or a single tunable gain variable. Translation requires explicit tests.

## 7. Attention and working memory: conceptual distinctions

**Source:** Oberauer, K. (2019). *Working Memory and Attention – A Conceptual Analysis and Review*. Journal of Cognition, 2(1), 36. https://doi.org/10.5334/joc.58

The review examines competing ways of relating attention to working memory, including attention as a limited resource and attention as selective processing. It emphasizes that theoretical definitions differ.

**AL-439 implications:** distinguish access selection from storage capacity and maintenance. AL-439 controls attentional access; canonical memory and chunking/retrieval owners retain their respective storage responsibilities.

**Limitations:** conceptual distinctions vary among models; the architecture should preserve testable alternatives rather than declare one settled mapping.

## 8. Research-to-specification trace

| Source | Research contribution | AL-439 consequence | Evidence boundary |
|---|---|---|---|
| R27-01 | top-down, bottom-up and selection-history influences | three separate control dimensions | capture remains context-dependent |
| R27-02 | large-scale networks interact with sensory/executive systems | attention as cross-system control layer | visual attention does not cover all cognition |
| R27-03 | multilevel balancing of internal/external signals | vector priority and structured competition | conceptual synthesis |
| R27-04 | selective prioritization in limited working memory | explicit active slots, maintenance and retrieval | task/domain generalization limited |
| R27-05 | meta-analytic attention-control relationships | multi-outcome audits and construct separation | correlational latent structure |
| R27-06 | LC-NE gain and flexibility theories | readiness/gain separate from semantic priority | biological analogy, not software equivalence |
| R27-07 | competing attention/working-memory definitions | separate access, storage and maintenance | theoretical plurality retained |

## 9. Falsifiable design hypotheses

1. Separating salience, goal relevance and selection history will reduce irrelevant capture compared with one blended priority score, without unacceptable missed-hazard increase.
2. Explicit checkpoint/resumption records will reduce context-loss errors after interruption compared with restarting tasks from summaries alone.
3. Background monitoring with bounded trigger policies will preserve more relevant deferred signals at lower resource cost than continuous full-depth processing.
4. A multidimensional priority profile will make allocation decisions more auditable and improve detection of hidden trade-offs compared with a scalar priority score.
5. Explicit active-slot and retrieval management will reduce working-memory overload without increasing unrecoverable information loss.
6. Fairness/anti-starvation constraints will reduce indefinite neglect of eligible low-frequency tasks while preserving mandatory and safety work.
7. Auditing selection history will reveal self-reinforcing capture loops that are invisible to purely current-signal scoring.

These hypotheses require controlled fixtures, baselines, false-positive/false-negative accounting, realistic interruption patterns, resource measurements, independent adjudication and replication. No experiment was performed for this dossier.

## 10. Open research questions

- How should a computational system estimate salience when context changes rapidly?
- Which bottom-up signals should interrupt a high-priority task, and under what evidence standard?
- How can selection history be used without creating feedback loops?
- What is the correct relationship between attention allocation, working-memory access and storage capacity?
- Can attentional fairness be measured without imposing harmful rigid quotas?
- How should internal and external targets compete when both have uncertain relevance?
- Which parts of biological attention are functionally transferable to digital cognition and which are substrate-specific?
- How can missed targets be measured when they never entered the system's target register?

**Research status:** source-grounded design synthesis. No systematic meta-analysis, new experiment, implementation, local runtime validation or independent reproduction was performed.
