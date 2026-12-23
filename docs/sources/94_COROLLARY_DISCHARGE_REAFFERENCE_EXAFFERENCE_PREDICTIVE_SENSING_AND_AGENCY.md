# Research 94 — Corollary Discharge, Reafference/Exafference, Predictive Sensing & Agency Models

**Purpose:** scientific grounding for AL-AR04-395.  
**Status:** curated research dossier. Sources motivate testable engineering distinctions between action signals, predicted sensory consequences and actual sensory input. They do not establish that a computational system has subjective agency or consciousness.

## 1. Straka, Simmers & Chagnaud (2018): A New Perspective on Predictive Motor Signaling

Straka, H., Simmers, J. & Chagnaud, B. P. (2018). *A New Perspective on Predictive Motor Signaling*. Current Biology 28(5):R232–R243.
- https://doi.org/10.1016/j.cub.2018.01.033
- https://www.sciencedirect.com/science/article/pii/S0960982218300356

Review of corollary discharge and efference copy as predictive motor-to-sensory signals. These signals can help distinguish self-generated reafferent input from external exafferent input and can coordinate sensory and motor systems.

**AL-395 implication:** a predictive signal must be explicitly identified and linked to an action episode. A command log alone is not proof that the relevant predictive signal existed or reached the sensory processing path.

## 2. Bansal et al. (2018): The function and failure of sensory predictions

Bansal, S. et al. (2018). *The function and failure of sensory predictions*. Annals of the New York Academy of Sciences 1426:199–220.
- https://doi.org/10.1111/nyas.13686
- https://www.visualcognition.ca/spering/publications/BansalEtal.ANYAS.2018.pdf

Reviews predictive signaling/corollary discharge across sensory modalities and the role of sensory predictions in monitoring perceptual and motor acts. It discusses prediction failure and its possible consequences for perception and cognition.

**AL-395 implication:** preserve prediction, actual sensory input, mismatch and alternative explanations as separate records. The review does not justify deleting raw input when it matches an expected self-generated component.

## 3. Crapse & Sommer (2008): Corollary discharge across the animal kingdom

Crapse, T. B. & Sommer, M. A. (2008). *Corollary discharge across the animal kingdom*. Nature Reviews Neuroscience 9:587–600.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC5153363/

Review of corollary-discharge mechanisms across animal groups. It describes the challenge that an organism's own movement changes sensory input and can make self-generated disturbances difficult to distinguish from environmental events.

**AL-395 implication:** origin attribution should be action-conditioned and modality-aware. A sensory change coincident with movement is not automatically caused by that movement.

## 4. Poulet & Hedwig (2007): New insights into corollary discharges mediated by identified neural pathways

Poulet, J. F. & Hedwig, B. (2007). *New insights into corollary discharges mediated by identified neural pathways*. Trends in Neurosciences 30(1):14–21.
- https://doi.org/10.1016/j.tins.2006.11.005
- https://pubmed.ncbi.nlm.nih.gov/17137642/

Review of identified pathways in which motor-related corollary discharge signals interact with sensory processing, including modulation of self-generated sensory responses and discrimination of self-generated versus externally generated information.

**AL-395 implication:** source attribution requires more than the presence of a motor command; it depends on a valid motor-to-sensory correspondence path.

## 5. Wen & Imamizu (2022): The sense of agency in perception, behaviour and human–machine interactions

Wen, W. & Imamizu, H. (2022). *The sense of agency in perception, behaviour and human–machine interactions*. Nature Reviews Psychology 1:211–222.
- https://doi.org/10.1038/s44159-022-00030-6
- https://www.nature.com/articles/s44159-022-00030-6

Review of sense of agency in perception and behavior, including human-machine interaction and joint control. It treats agency as a complex research construct, not merely a motor command or single sensor match.

**AL-395 implication:** an engineering system may track actor/action attribution evidence and its uncertainty. It must not label a computational estimate as subjective agency.

## 6. Wen, Hamada, Suzuishi & Chang (2023): What is sense of agency and why is it important for humans?

Wen, W., Hamada, H., Suzuishi, Y. & Chang, A. (2023). *What is sense of agency and why is it important for humans?* Japanese Journal of Psychonomic Science 42(1):53–64.
- https://doi.org/10.14947/psychono.42.7
- https://www.jstage.jst.go.jp/article/psychono/42/1/42_42.7/_article/-char/en

Review of leading theories of sense of agency and their relation to action selection, perception and behavior.

**AL-395 implication:** comparator/forward-model accounts are important but not exhaustive; retain alternative explanatory frameworks and do not infer phenomenology from a software label.

## 7. Predictive Sensing: The Role of Motor Signals in Sensory Processing (2019)

Review article on the role of motor signals in sensory processing.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC6733654/

Discusses reafference and exafference, the need to distinguish sensory input caused by an organism's own movement from external sensory events, and the role of predictive motor signals in this distinction.

**AL-395 implication:** self-generated and external sensory components may coexist; origin classification must allow mixed and unresolved states.

## 8. Internal Models in Biological Control (2019)

Review chapter/article on internal models and biological control.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC6520231/

Discusses forward models, efference copy and sensory reafference cancellation as proposed mechanisms for predicting sensory consequences of movement.

**AL-395 implication:** any engineering cancellation/attenuation analogue must retain immutable raw observations and separately record derived residual/unexpected components. A proposed biological mechanism is not an instruction to erase evidence.

## 9. Synthesis: supported principles and unsupported claims

Supported as design motivations:
- motor-related signals can inform sensory processing about expected consequences of movement;
- sensory input can arise from own movement, external events or both;
- forward-model comparison is one influential account of action-origin monitoring;
- timing, sensor pathway and motor realization matter for correspondence;
- agency is a broader construct with multiple theories and levels.

Not established:
- every observation can be decomposed into a clean binary self/external label;
- a predicted/observed match proves exclusive causation;
- a mismatch proves an external event;
- raw sensory data should be discarded after cancellation;
- a software actor-origin label is subjective agency;
- a biological mechanism maps one-to-one to a software module.

## 10. Open research questions

1. How should one represent mixed self-generated and external components in a single sensor observation without inventing a decomposition unsupported by data?
2. How can the system distinguish a local reflex, a central action and passive mechanical movement when their effects overlap?
3. Which predictive signals are valid for which sensor pathways, and how should their latency and transformation lineage be recorded?
4. How should shared human-robot control represent distributed or joint action origin?
5. How should sensory attenuation preserve evidence and unexpected residuals in auditable systems?
6. How can action-origin attribution be validated independently of the forward model that generated the prediction?
