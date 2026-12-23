# Research 87 — Episodic Counterfactual Thinking, Constructive Memory, Source Monitoring, Hindsight Bias & Regret

**Purpose:** scientific grounding for AL-AR04-388.  
**Status:** curated research dossier. Findings are task- and method-specific; they do not establish a complete theory of mind or a direct software architecture.

## 1. Counterfactual thought: functions and mechanisms

Byrne, R. M. J. (2016). *Counterfactual Thought*. Annual Review of Psychology, 67, 135–157.
- https://doi.org/10.1146/annurev-psych-122414-033249
- https://pubmed.ncbi.nlm.nih.gov/26393873/

The review describes how people construct alternatives to reality, compare them with actual outcomes, and use them in causal reasoning, learning, intentions, decisions, regret and relief. Counterfactual construction mutates aspects of a mental representation of reality to construct an alternative.

**AL-388 implication:** represent the factual anchor and the explicit mutation separately; preserve the alternative as a branch rather than rewriting the source episode.

## 2. Episodic counterfactual thinking as a distinct simulation type

De Brigard, F. & Parikh, N. (2019). *Episodic Counterfactual Thinking*. Current Directions in Psychological Science, 28(1).
- https://doi.org/10.1177/0963721418806512
- https://www.psychologicalscience.org/journals/current-directions/0963721418806512

The review distinguishes episodic counterfactual thinking from episodic memory, episodic future thinking and semantic counterfactual thinking using temporal context, episodic detail and modal profile (perceived possibility/impossibility).

**AL-388 implication:** a branch must identify its temporal orientation, episodic specificity and modality; "imagined past", "possible future" and "general what-if" are not interchangeable.

## 3. Constructive memory and future simulation

Schacter, D. L. & Addis, D. R. (2007). *The Cognitive Neuroscience of Constructive Memory: Remembering the Past and Imagining the Future*. Philosophical Transactions of the Royal Society B.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC2429996/

The paper reviews evidence that episodic memory is constructive rather than a literal playback, and that flexible recombination of elements from past experience supports imagining future episodes. Constructive processes can be adaptive but also produce distortions.

**AL-388 implication:** memory retrieval and simulation must share structured source references without collapsing their epistemic types. Recombination is not evidence that a constructed episode occurred.

## 4. Counterfactual imagination can interfere with memory for performed actions

Bergström et al. (2024). *Counterfactual imagination impairs memory for true actions: EEG and behavioural evidence*.
- https://doi.org/10.1080/17588928.2024.2315814

In the reported experiment, imagining counterfactual versions of earlier actions was associated with poorer later memory for actions actually performed, compared with relevant control conditions. The study also examined neural signatures associated with retrieval and source discrimination.

**AL-388 implication:** protect the factual episode through immutable event references, distinct branch identity, source tags, and explicit memory-contamination warnings. Do not assume a textual "hypothetical" label alone prevents interference.

## 5. Hindsight bias and retrospective simulation

Markman, K. D. & Dyczewski, E. (2013). *Mental Simulation: Looking Back in Order to Look Ahead*.
- https://doi.org/10.1093/oxfordhb/9780199730018.013.0019

The chapter reviews retrospective and prospective mental simulation. It describes adaptive functions and risks, including hindsight bias in retrospective thought and biased forecasts in prospective simulation.

**AL-388 implication:** maintain the original decision-time information set separately from the later information set. A hindsight reconstruction must not masquerade as an original forecast.

## 6. Functional and dysfunctional counterfactuals

Smallman, R. & Summerville, A. (2018). *Counterfactual thought in reasoning and performance*.
- https://doi.org/10.1111/spc3.12376

The review discusses how counterfactual thought can support or hinder reasoning and performance. It identifies conditions associated with functional counterfactuals, including accurate antecedent identification, actionability, future-relevant behavioral change and an opportunity to apply the lesson.

**AL-388 implication:** a lesson candidate must specify a modifiable antecedent, actual control boundary and future application context; an attractive alternative narrative alone is not actionable learning.

## 7. Episodic future and counterfactual thinking intersect with memory and decisions

Schacter, D. L., Benoit, R. G., De Brigard, F. & Szpunar, K. K. (2015). *Episodic future thinking and episodic counterfactual thinking: Intersections between memory and decisions*.
- https://doi.org/10.1016/j.nlm.2013.12.008

The review compares future-oriented and counterfactual episodic simulation and their relations to episodic memory and decision-making, including shared and dissociable features.

**AL-388 implication:** past-directed alternatives may inform future planning, but a retrospective branch and prospective scenario require distinct temporal labels and provenance.

## 8. Cognitive neuroscience of counterfactual reasoning

Van Hoeck et al. (2015). *Cognitive neuroscience of human counterfactual reasoning*.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC4511878/

The review describes counterfactual reasoning as involving coordinated systems associated with affective processing, mental simulation and cognitive control. It emphasizes that the underlying psychological and neural foundations remain incompletely understood.

**AL-388 implication:** counterfactual evaluation, memory construction, valuation and control should be treated as interacting functions with separate contracts. Do not infer a direct software module map from neuroimaging.

## 9. Neural bases of counterfactual representations — recent meta-analysis

Armstrong, M. J., Veleshnja, O. & Seghezzi, S. (2026). *“I could have done otherwise”: The neural bases of counterfactual representations*. Neuroscience & Biobehavioral Reviews, 180, 106460.
- https://doi.org/10.1016/j.neubiorev.2025.106460
- https://pubmed.ncbi.nlm.nih.gov/41213446/

The reported meta-analysis pooled 20 fMRI studies and found a distributed set of regions associated with counterfactual generation and evaluation, with partial differences between these task classes. The authors discuss valuation, control, memory construction and affect-related contributions.

**AL-388 implication:** generation and evaluation are distinguishable operations; any computational design should preserve this distinction. Neural associations are not evidence that an artificial system experiences regret or has equivalent neural functions.

## 10. Research synthesis and non-claims

The sources support:
- explicit factual anchors and alternative mutations;
- distinctions among episodic counterfactual, episodic memory and future simulation;
- source monitoring and protection against imagination/reality confusion;
- decision-time vs hindsight information separation;
- actionability and future opportunity as conditions for useful lessons;
- separate representations for alternative generation and evaluation.

The sources do **not** establish that:
- one counterfactual branch is the uniquely correct alternative past;
- a simulated outcome is an observed potential outcome;
- counterfactual fluency or vividness establishes plausibility;
- regret is a single universal scalar;
- outcome regret proves poor decision process or moral blame;
- neuroimaging directly specifies a software architecture;
- an AI system with a regret variable experiences human emotion.

## 11. Open research questions

1. What branch representation best supports deep alternative exploration while keeping factual event identity immutable?
2. How can source monitoring remain reliable after many rounds of replay, summarization and natural-language retelling?
3. How should the system represent several mutually incompatible alternatives without privileging the most vivid one?
4. Which forms of regret are useful for engineering decision review, and which require explicit human preference or affective reports?
5. How should decision-time rationality be evaluated when beliefs were incomplete, uncertain or miscalibrated?
6. How can lessons from a counterfactual branch be transferred without treating the simulated outcome as independent evidence?
