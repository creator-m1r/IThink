# Research 54 — Neurobiology of Goal-Directed Behavior, Prospective Planning and Hierarchical Anticipation

## Scope and evidence discipline

Focused research dossier for AL-AR04-466. It is not a systematic review. Behavioral, neural, lesion, stimulation and computational-model evidence are distinguished. A model's fit to behavior does not prove its biological implementation. Neural activation or decoding does not by itself establish causal necessity.

## Core sources

1. **Mattar, M. G. & Daw, N. D. (2026), “Planning in the brain: It’s not what you think it is,” Trends in Cognitive Sciences 49(1), 435–450.** Argues planning includes simulation-supported learning, replay, temporally abstract representations and meta-learning; forward search is one special case. https://pmc.ncbi.nlm.nih.gov/articles/PMC13224046/
2. **Jensen, K. T., Hennequin, G. & Mattar, M. G. (2024), “A recurrent network model of planning explains hippocampal replay and human behavior,” Nature Neuroscience 27, 1340–1348.** Models prefrontal control of planning and imagined policy rollouts with relationships to hippocampal replay. DOI: 10.1038/s41593-024-01675-7. https://www.nature.com/articles/s41593-024-01675-7
3. **Tarder-Stoll, H., Baldassano, C. & Aly, M. (2024), “The brain hierarchically represents the past and future during multistep anticipation,” Nature Communications 15, 9094.** Context-specific temporal sequence representations across hippocampus and higher-order visual regions. https://www.nature.com/articles/s41467-024-53293-3
4. **Miller, J. A. & Constantinidis, C. (2024), “Timescales of learning in prefrontal cortex,” Nature Reviews Neuroscience 25, 597–610.** Reviews interaction between working-memory timescales and long-term learning in goal-directed behavior. https://www.nature.com/articles/s41583-024-00836-8
5. **“The representation and valuation of subgoals in the human brain during model-based hierarchical behavior” (Neuron, 2026), DOI: 10.1016/j.neuron.2025.12.023.** Reports latent sequential subgoal representation and differentiated valuation-related neural signals. https://www.sciencedirect.com/science/article/abs/pii/S0896627325009791
6. **Montagrin et al. (2024), “The hippocampus dissociates present from past and future goals,” Nature Communications 15, 4815.** Investigates hippocampal representation of goals over temporal frames. https://www.nature.com/articles/s41467-024-48648-9
7. **Gollwitzer, P. M. & Sheeran, P. (2025), “Psychology of Planning,” Annual Review of Psychology 76, 303–328.** Reviews implementation intentions and if-then planning, including effects on prospective memory, attention and self-regulation. https://www.annualreviews.org/content/journals/10.1146/annurev-psych-021524-110536
8. **“The ventromedial prefrontal cortex and intention representation in prospective memory” (Neuropsychologia, 2025), 109220.** Lesion study of intention representation and prospective cue monitoring; sample is small and should not be overgeneralized. https://www.sciencedirect.com/science/article/abs/pii/S0028393225001551
9. **“Common brain areas in spatial navigation and visuo-spatial planning: A meta-analysis” (2025).** ALE meta-analysis compares navigation and Tower of London planning, finding shared and task-specific network contributions. https://pubmed.ncbi.nlm.nih.gov/40692000/
10. **Whittington et al. (2025), “A tale of two algorithms: Structured slots explain prefrontal sequence memory and are unified with hippocampal cognitive maps,” Neuron 113, 321–333.e6.** Computational account of prefrontal sequence memory and hippocampal maps. DOI: 10.1016/j.neuron.2024.10.017. https://www.sciencedirect.com/science/article/pii/S0896627324007657
11. **“A mechanistic theory of planning in prefrontal cortex” (eLife, 2026).** Proposes a spacetime-attractor mechanism for inferring desirable future trajectories from prefrontal dynamics and connectivity; a mechanistic model with explicitly stated generalization limits. https://elifesciences.org/articles/109757
12. **“Rational use of episodic and working memory: A normative account of prospective memory” (2021), Neuropsychologia 158, 107657.** Computational account of concurrent plans at different timescales and bounded memory resources. https://www.sciencedirect.com/science/article/pii/S0028393220303298

## Synthesis and architectural implications

- Goal-directed behavior depends on interaction across timescales: active goal maintenance and working memory are shaped by learned long-term structure.
- Prospective memory has separable retrospective content (what intention was formed) and prospective components (detecting when it should be executed). Ongoing tasks compete for resources.
- Hippocampal replay may support prospective evaluation, memory-guided learning or both. Its function depends on task and temporal context.
- Temporal sequence representations can extend into both past and future at multiple scales and be context-specific.
- Hierarchical behavior can involve latent subgoals and action chunks. The inferred boundaries and their valuation must not be conflated.
- Planning is not necessarily serial search. Candidate mechanisms include rollouts, replay, temporal abstraction, cognitive maps, attractor-like inference and learned strategies.
- Planning time may itself be controlled according to expected benefit and computational opportunity cost.
- Spatial navigation and abstract planning show overlapping and distinct neural contributions.
- Existing IThink owners remain authoritative for runtime, executive control, causal planning, memory, decision selection, prediction/counterfactual reasoning and action execution. AL-466 supplies evidence and does not transfer their algorithmic responsibilities.

## Limitations and open questions

The 2026 planning synthesis is a theoretical review, not a direct demonstration of one universal neural planner. Computational models may fit behavior without matching the biological mechanism. fMRI temporal resolution limits sequence inference; neural decoding does not prove causal use. Lesion samples can be small and network effects complicate localization. Rodent replay, primate prefrontal sequence coding and human prospective planning differ in task and measurement. Latent subgoals are inferred from behavior/model structure and may not correspond to explicit conscious representations. The role of subjective imagery, language, attention and expertise varies by task. No single model currently resolves all these questions.

No new human/animal experiments, neural recordings, lesions, stimulation, clinical assessments, runtime tests, independent replications or benchmarks were performed for this dossier.

## Mapping

- AL466.01–.08: sources 3, 4, 6–8.
- AL466.09–.16: sources 1–3, 7, 12.
- AL466.17–.24: sources 5–9.
- AL466.25–.30: sources 1, 2, 5, 10, 11.
- AL466.31–.36: sources 1–11.
