# Research 230 — Normative Value Pluralism, Preference Limits and Cross-Lifecycle Legitimacy

**Scope:** value alignment beyond preference matching; pluralistic values; first-order and second-order normative choices; stakeholder representation; rights, duties and constraints; preference inference limits; social and moral aggregation; advisory AI; decision control and user agency.

**Architectural use:** AL-AR04-638. This research supports read-only assurance of normative input provenance and continuity across canonical value, decision, goal, authority, action, outcome and revision owners. It does not define the values IThink must adopt or authorize the system to adjudicate moral or legal disputes.

**Evidence discipline:** philosophical arguments, conceptual frameworks, empirical datasets, systematic reviews and decision-theoretic models are distinct evidence types. A dataset, benchmark, predicted judgment, survey average or published normative argument is not itself a legitimate mandate for a particular decision.

## 1. Beyond Preferences in AI Alignment

**Source:** Tan Zhi-Xuan, Micah Carroll, Matija Franklin and Hal Ashton (2025), *Philosophical Studies*, 182, 1813–1863. Published online 9 November 2024. https://doi.org/10.1007/s11098-024-02249-w ; https://arxiv.org/abs/2408.16984

The paper challenges preferentist assumptions that human values can be adequately represented by preferences, that rationality is preference maximization, and that alignment should simply match or aggregate individual preferences. It discusses the limits of utility representations for thick semantic values and incommensurability, and argues for considering normative standards appropriate to an AI system's social role and negotiated with relevant stakeholders.

**AL-638 consequence:** a preference signal is not a complete value representation, and a high preference score is not a normative warrant. Assurance must preserve value semantics, social role, stakeholder authority, incommensurability and negotiated procedure.

**Limitations:** this is a philosophical and conceptual argument, not an operational consensus or proof that one alternative normative framework is universally correct.

## 2. A Roadmap to Pluralistic Alignment

**Source:** Taylor Sorensen, Jared Moore, Jillian Fisher, Mitchell Gordon, Niloofar Mireshghallah, Christopher Michael Rytting, Andre Ye, Liwei Jiang, Ximing Lu, Nouha Dziri, Tim Althoff and Yejin Choi (2024). https://arxiv.org/abs/2402.05070

The authors distinguish three approaches to pluralistic alignment: Overton pluralism (presenting a spectrum of reasonable responses), steerable pluralism (allowing steering toward perspectives) and distributional pluralism (calibration to a population's value distribution). They also discuss multi-objective, trade-off-steerable and jury-pluralistic benchmarks, warning that conventional alignment can reduce distributional pluralism.

**AL-638 consequence:** an assurance review must state which pluralism target and evaluation procedure are being used. Diversity of generated answers, user steering and population representation are different properties and cannot be collapsed into one pluralism score.

**Limitations:** the roadmap is a research agenda and benchmark proposal, not a settled definition of legitimate pluralism or a general guarantee that a model represents all affected groups.

## 3. Value Kaleidoscope: Engaging AI with Pluralistic Human Values, Rights, and Duties

**Source:** Taylor Sorensen et al. (2024), Proceedings of the AAAI Conference on Artificial Intelligence (AAAI-24). https://ojs.aaai.org/index.php/AAAI/article/view/29970

The work introduces ValuePrism, a large-scale dataset of contextualized values, rights and duties, and the Value Kaleidoscope model for generating, explaining and assessing how pluralistic human values may support or oppose judgments. The paper emphasizes that value pluralism includes values that can be in tension and that statistical averaging can wash out such tensions.

**AL-638 consequence:** values, rights and duties should be represented as contextualized and potentially conflicting considerations. Dataset coverage or model-generated judgments cannot replace the actual authority, consent or participation required for a real decision.

**Limitations:** generated dataset entries and annotator judgments are context-dependent; they do not establish universal normative truth, complete stakeholder coverage or legitimate consent.

## 4. The value alignment problem in advisory AI: a systematic literature review

**Source:** Dimitris Kalles (2026), *AI and Ethics*. https://doi.org/10.1007/s43681-026-01015-4

The systematic review analyzes 83 peer-reviewed studies published from 2011 to 2025 on value alignment in advisory, decision-support and recommendation contexts. It identifies personalized preference-based tuning, normative/principle-driven frameworks, fairness/cultural adaptation and cognitive-bias mitigation as major approaches. It describes value alignment as dynamic and context-sensitive, while identifying risks such as hidden bias, overreliance, adversarial exploitation and cognitive distortion.

**AL-638 consequence:** value continuity is not a one-time configuration check. The assessment needs revision, context, subgroup coverage, overreliance, manipulation and drift evidence across the advisory lifecycle.

**Limitations:** a systematic review summarizes the included literature and its classification choices; it does not demonstrate that a particular architecture is aligned or that the identified approaches solve the problem.

## 5. Plurality of value pluralism and AI value alignment

**Source:** Atoosa Kasirzadeh (2024). OpenReview paper. https://openreview.net/pdf?id=AOokh1UYLH

The paper distinguishes first-order value choices (which values are selected and how they are implemented) from second-order choices (who has legitimate authority to make those selections and through what processes). It argues that pluralistic alignment must engage both levels and warns against superficial or cosmetic pluralism.

**AL-638 consequence:** recording multiple values is not sufficient. The decision must also retain who selected, represented, prioritized or excluded them, under what mandate and with which contestation process.

**Limitations:** the framework is a normative conceptual analysis; it does not provide a complete operational governance protocol for every institution or jurisdiction.

## 6. Aggregation Problems in Machine Ethics and AI Alignment

**Source:** Kevin Baum and Marija Slavkovik (2025), Proceedings of the Eighth AAAI/ACM Conference on AI, Ethics, and Society (AIES 2025). https://ojs.aaai.org/index.php/AIES/article/view/36554

The paper distinguishes moral aggregation from social aggregation and analyzes their roles across moral evaluation, moral assessment and moral decision. It highlights that machine ethics and value-alignment approaches may aggregate different objects and uncertainties, even when both use the language of value aggregation.

**AL-638 consequence:** an aggregate must declare what is aggregated (normative frameworks, stakeholder judgments, preferences, evidence or risks), who is represented, which procedure is used and what legitimacy limits remain. A numeric result cannot be assumed to resolve authority or consent.

**Limitations:** the analysis clarifies conceptual and procedural problems; it does not supply a universal aggregation rule or establish that a specific aggregation is legitimate.

## 7. A matter of principle? AI alignment as the fair treatment of claims

**Source:** Iason Gabriel and Geoff Keeling (2025), *Philosophical Studies*, 182, 1951–1973. https://doi.org/10.1007/s11098-025-02300-4

The authors examine the normative challenge of AI alignment and propose understanding alignment through the fair treatment of claims. The work questions whether goals, preferences or broad principles alone capture the relevant normative structure.

**AL-638 consequence:** normative decisions should retain the claims made by affected parties, their standing, supporting reasons, possible conflicts and the procedure by which they are considered. Stakeholder representation is not merely a preference count.

**Limitations:** this is a philosophical account and does not by itself determine the legal status or relative priority of specific claims.

## 8. On the (non-) reliance on algorithms — a decision-theoretic account

**Source:** *Journal of Mathematical Psychology* (2024), 119, 102844. https://doi.org/10.1016/j.jmp.2024.102844

The paper develops a decision-theoretic account of reliance on algorithms using value of information and value of control. It discusses why people may choose not to rely on an algorithm even where algorithmic advice could improve measured performance, including ambiguity aversion and the value of retaining control.

**AL-638 consequence:** the availability or expected accuracy of advice does not establish that a person has delegated decision authority. The assessment must distinguish advice access, reliance, control transfer, explicit delegation and authorization.

**Limitations:** the model is a theoretical account of algorithm reliance and does not predict every user's behavior or define the legitimate scope of delegation.

## Synthesis for AL-638

The literature supports the following assurance distinctions:

- **Preference is not the whole of value:** preserve semantic content, rights, duties, context and incommensurability.
- **Pluralism has two levels:** represent multiple values and preserve legitimate authority over which values are selected and how they are implemented.
- **Aggregation is typed:** distinguish aggregation of preferences, judgments, moral frameworks, claims and evidence.
- **Representation is not participation:** model-predicted judgments and dataset labels do not establish real consent, voting or representation.
- **Rights are not ordinary weights:** a non-compensable constraint must not disappear inside an optimizer or reward.
- **Metrics are proxies:** optimization can change the relationship between a measured signal and the value it was intended to represent.
- **Advice is not delegation:** access to an algorithm's recommendation does not itself transfer control or authority.
- **Alignment is dynamic and contextual:** revisions, subgroup effects, incentives, manipulation and overreliance require lifecycle review.
- **Legitimacy is not a score:** no single aggregate, satisfaction measure, benchmark or confidence value certifies normative legitimacy.

**Relationship to existing IThink owners:** Research 230 complements AL-108 (value/preference formation and normative choice), AL-080 (deep uncertainty and precautionary governance), AL-527 (deliberation and decision status), AL-526/548 (goal and agency boundaries), AL-635 (learning integrity), AL-636 (historical reconstruction) and AL-637 (explanation faithfulness). AL-638 uses the literature only to define cross-owner inspection obligations; it creates no normative authority or decision procedure.
