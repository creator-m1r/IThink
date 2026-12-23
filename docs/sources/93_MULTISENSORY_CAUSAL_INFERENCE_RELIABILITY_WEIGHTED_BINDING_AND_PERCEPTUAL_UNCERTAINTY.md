# Research 93 — Multisensory Causal Inference, Reliability-Weighted Integration & Perceptual Evidence Binding

**Purpose:** scientific grounding for AL-AR04-394.  
**Status:** curated research dossier. These sources motivate explicit source-binding uncertainty, modality-specific reliability, temporal correspondence and segregation of independent causes. They do not establish one universally optimal perceptual architecture.

## 1. Körding et al. (2007): Causal inference in multisensory perception

Körding, K. P., Beierholm, U., Ma, W. J., Quartz, S., Tenenbaum, J. B. & Shams, L. (2007). *Causal Inference in Multisensory Perception*. PLOS ONE 2(9): e943.
- https://doi.org/10.1371/journal.pone.0000943
- https://journals.plos.org/plosone/article?id=10.1371/journal.pone.0000943

The paper formalizes the problem of inferring whether sensory cues arise from a common cause or independent causes. The model accounts for noisy measurements and uncertainty about causal structure, and predicts integration versus segregation behavior.

**AL-394 implication:** downstream world-state assertions must retain whether the upstream binding is supported, ambiguous or segregated. Similarity and temporal/spatial proximity do not establish a common source.

## 2. Rohe, Ehlis & Noppeney (2019): Hierarchical Bayesian causal inference

Rohe, T., Ehlis, A.-C. & Noppeney, U. (2019). *The neural dynamics of hierarchical Bayesian causal inference in multisensory perception*. Nature Communications 10, 1907.
- https://doi.org/10.1038/s41467-019-09664-2
- https://www.nature.com/articles/s41467-019-09664-2

The study combines Bayesian modeling with EEG representational similarity analysis to examine hierarchical processing of audiovisual causal structure. It discusses integration under common-cause assumptions and segregation under independent-cause assumptions, with uncertainty over causal structure.

**AL-394 implication:** keep modality-specific estimates and causal-binding uncertainty available even when a higher-level integrated representation is formed. A single final percept must not erase the lower-level evidence needed to audit it.

## 3. Noppeney (2021): Perceptual inference, learning and attention in a multisensory world

Noppeney, U. (2021). *Perceptual Inference, Learning, and Attention in a Multisensory World*. Annual Review of Neuroscience 44:449–473.
- https://doi.org/10.1146/annurev-neuro-100120-085519

This review describes reliability-sensitive multisensory integration, causal binding (common vs independent sources), and interactions between attention and multisensory inference. Reliability is tied to momentary sensory uncertainty rather than being an invariant property of a channel.

**AL-394 implication:** retain per-modality, per-attribute, per-context quality and uncertainty. Attention priority and sensor reliability are different quantities.

## 4. Deroy, Spence & Noppeney (2016): Metacognition in multisensory perception

Deroy, O., Spence, C. & Noppeney, U. (2016). *Metacognition in Multisensory Perception*. Trends in Cognitive Sciences 20(10):736–747.
- https://doi.org/10.1016/j.tics.2016.08.006

The review discusses uncertainty about individual sensory signals, integrated percepts and the causal structure that binds or separates them. It highlights the distinction between confidence in a perceptual estimate and confidence in the inferred causal relationship between signals.

**AL-394 implication:** one confidence value cannot represent both confidence in an attribute estimate and confidence that the modalities share a cause. Keep uncertainty dimensions separate.

## 5. Buehner et al. (2021): Temporal binding in multisensory and motor-sensory contexts

*Temporal Binding in Multisensory and Motor-Sensory Contexts: Toward a Unified Model* (2021), Frontiers in Human Neuroscience.
- https://doi.org/10.3389/fnhum.2021.629437
- https://pmc.ncbi.nlm.nih.gov/articles/PMC8026855/

The review considers temporal binding in multisensory and motor-sensory settings, including the grouping of signals associated with a common causal event and segregation of unrelated signals.

**AL-394 implication:** timing evidence must preserve clock domain, sampling, latency, jitter and uncertainty. Motor feedback and sensory observations cannot be joined using wall-clock proximity alone.

## 6. Colonius & Diederich (2020): Formal models and measures of multisensory integration

Colonius, H. & Diederich, A. (2020). *Formal models and quantitative measures of multisensory integration: A selective overview*. European Journal of Neuroscience 51(5):1161–1178.
- https://doi.org/10.1111/ejn.13813

This overview compares formal approaches to multisensory integration and discusses concepts including Bayesian causal inference, probability summation, coactivation and temporal integration windows. It emphasizes that different models and paradigms require distinct measures.

**AL-394 implication:** validation must compare alternative binding models and task-specific measures; a single fusion-benefit metric cannot characterize all modalities and tasks.

## 7. Synthesis: supported principles and unsupported claims

Supported as design motivations:
- sensory cues may arise from common or independent causes;
- causal binding itself is uncertain and should not be hidden;
- reliability-weighted integration is conditional on the common-cause model and task;
- separate modality estimates and integrated estimates can both be informative;
- attention and reliability interact but are not identical;
- temporal and spatial correspondence are evidence, not proof, of shared cause;
- uncertainty about attribute value and uncertainty about source identity are distinct.

Not established:
- forced fusion is always optimal;
- one Bayesian model is universally correct for all modalities and environments;
- agreement among sensors proves truth or independence;
- a single scalar confidence captures signal, causal and model uncertainty;
- neural processing levels map one-to-one to IThink modules;
- perceptual integration implies consciousness or subjective experience.

## 8. Open research questions

1. How should source dependence be represented when two modalities share preprocessing, clock, calibration or model components?
2. Which uncertainty decomposition is stable across continuous, discrete and symbolic sensor outputs?
3. How can partial binding preserve attribute-level provenance without creating an unmanageable number of records?
4. What evidence is sufficient to move from a perceptual hypothesis to a canonical world-state assertion?
5. How should a world model represent unresolved disagreement between a high-quality modality and several correlated lower-quality modalities?
6. How should dynamic calibration changes invalidate only the affected historical and current assertions?
7. How can sensor health, observation validity, causal binding and world-state truth be measured independently?
