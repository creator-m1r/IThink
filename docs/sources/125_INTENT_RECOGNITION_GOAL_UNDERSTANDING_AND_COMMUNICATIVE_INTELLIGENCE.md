# Research 125 — Intent Recognition, Goal Understanding and Communicative Intelligence

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-426.  
**Status:** research survey and standards review; the proposed IThink architecture is not empirically validated.

## 1. Amado, Shainkopf, Pereira, Mirsky & Meneguzzi (2024)
**A Survey on Model-Free Goal Recognition.** Proceedings of IJCAI 2024, Survey Track, pp. 7923–7931.
- https://ijcai.org/proceedings/2024/877
- DOI: https://doi.org/10.24963/ijcai.2024/877
- Defines goal recognition as inferring an agent's intentions from observations and surveys model-free approaches, assumptions, domains and limitations.
- **AL-426 implication:** infer candidate goals from evidence and observed activity, but preserve uncertainty and disclose model/domain assumptions.
- **Limit:** agent-goal recognition is not identical to understanding a human's communicative intention in conversation.

## 2. ISO 24617-2:2020
**Language resource management — Semantic annotation framework (SemAF) — Part 2: Dialogue acts.**
- https://www.iso.org/standard/76443.html
- Current edition 2; ISO page reports reviewed and confirmed in 2026.
- Defines dialogue segmentation, communicative functions, dimensions, qualifiers and relations; supports spoken, written and multimodal dialogue annotation and recognition/generation.
- **AL-426 implication:** preserve communicative function separately from semantic content and support multiple dimensions of dialogue activity.
- **Limit:** dialogue-act annotation is not a complete theory of hidden user goals or a general authorization model.

## 3. DialogBank / ISO 24617-2 explanatory resources
- https://dialogbank.lsv.uni-saarland.de/?page_id=268
- Explains dialogue acts as communicative activity with function and semantic content, including participant, addressee, qualifiers, dependencies and rhetorical relations.
- **AL-426 implication:** intent records should preserve participant attribution, response dependencies, uncertainty qualifiers and dialogue relations.
- **Limit:** explanatory resource is secondary to the normative ISO standard.

## 4. Atuhurra, Kamigaito, Watanabe & Nichols (2024)
**Domain Adaptation in Intent Classification Systems: A Review.**
- https://arxiv.org/abs/2404.14415
- Reviews intent-classification tasks, datasets, methods and domain adaptation limitations.
- **AL-426 implication:** domain-specific intent labels and training assumptions must be explicit; domain transfer should be separately evaluated rather than assumed.
- **Limit:** classification of task-oriented dialogue intents does not establish a system's ability to infer complex goals or stakeholder values.

## 5. Research synthesis and design decisions

1. Goal recognition is an inference from observations, not direct access to another agent's private mental state.
2. Communicative function and semantic content must be represented separately.
3. The same surface form can support different communicative functions depending on context and intended effect.
4. Domain adaptation is a real source of error; a domain-specific classifier cannot be assumed to generalize without evaluation.
5. Intent hypotheses need alternatives, counterevidence and calibrated uncertainty.
6. Human goal inference and user intent interpretation are related but non-identical tasks; AL-426 explicitly keeps them separate.
7. A request, goal or intention does not grant authority to execute an action.

## 6. Non-claims

- No claim that IThink can directly observe private mental states.
- No claim that behavior uniquely determines intention.
- No claim that intent classification is equivalent to goal understanding.
- No claim that dialogue-act labels alone reveal practical goals.
- No claim that an inferred goal constitutes consent or authorization.
- No claim that AL-426 is implemented or empirically validated.
