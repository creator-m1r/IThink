# Research 102 — Context-dependent properties, functional relevance and product significance

**Purpose:** research basis for AL-AR04-514.  
**Evidence rule:** published standards and papers inform the conceptual distinctions; they do not prove that IThink implements these capabilities. Standards are cited by scope and publicly visible metadata only. Conformance requires authoritative standard access, implementation mapping and audit.

## 1. ISO 13584-24:2003 — Parts library: logical model of supplier library

https://www.iso.org/obp/ui?_escaped_fragment_=iso%3Astd%3Aiso%3A13584%3A-24%3Aed-1%3Av1%3Aen

The public standard text defines context as circumstances relevant to something under consideration and a context-dependent characteristic as a part property whose value depends on context parameters. Its example is bearing lifetime depending on radial load, axial load and rotational speed. This directly supports the AL-514 rule that property values and relevance cannot be treated as context-free constants. AL-514 does not implement ISO 13584-24 or claim conformance.

## 2. ISO 10303-235:2019 — Engineering properties and materials information

https://www.iso.org/obp/ui?_escaped_fragment_=iso%3Astd%3Aiso%3A10303%3A-235%3Aed-2%3Av1%3Aen

The published scope covers product/sample definitions, measurement processes, property data values, conditions of validity, standards and testing/approval processes. The introduction explains that engineering property values depend on the process and conditions used to measure them and that tests often simulate real engineering situations. AL-514 therefore keeps property meaning, value, measurement method, context and uncertainty linked. A nominal property value without its measurement/validity conditions is not a universally portable fact.

## 3. Sanfilippo & Borgo (2016) — What are features? An ontology-based review of the literature

https://doi.org/10.1016/j.cad.2016.07.001

Published in *Computer-Aided Design*, 2016, pages 9–18. The review examines feature concepts across engineering and product-lifecycle modeling. It notes that features are often treated as attribute aggregates without a principled account of what they represent, and characterizes a feature as significant for a product lifecycle task. This motivates AL-514's task-scoped property/feature relevance while cautioning against assuming that every attribute is a feature or that feature semantics are uniform across engineering domains.

## 4. Weber / CPM-PDD — Characteristics-Properties Modelling and Property-Driven Development

https://www.cambridge.org/core/journals/design-science/article/ilmenaus-contributions-to-design-science/6BB760848431DBFEE2F5B2D6185827B4

The Design Science account describes the distinction between characteristics (what a product consists of/how it is configured: structure, shape, dimensions, materials, surface) and properties (how it behaves: function, weight, safety, reliability, manufacturability, assemblability, testability, environmental friendliness, cost). It also describes required versus as-is properties during design development. AL-514 adopts this distinction to prevent geometry/material inputs from being confused with behavioral outcomes. The source is a scholarly retrospective, not a normative engineering standard.

## 5. Ali et al. (2009) — Towards a Unified Framework for Contextual Variability in Requirements

https://eprints.bournemouth.ac.uk/19911/1/Raian_Ali_et_al_IWSPM09_Towards_a_Unified_Framework_for_Contextual_Variability_in_Requirements.pdf

This requirements-engineering position paper argues that context influences which requirements apply, which alternatives can satisfy them and how quality should be assessed. It frames context as operating-environment conditions affecting system behavior. AL-514 uses this to require explicit task and context snapshots and to prohibit transferring a relevance assessment after a material context change without reassessment.

## 6. Mapping Requirements to Product Properties: The Mapping Model (2016)

https://www.designsociety.org/download-publication/38813/MAPPING%2BREQUIREMENTS%2BTO%2BPRODUCT%2BPROPERTIES%3A%2BTHE%2BMAPPING%2BMODEL

The paper relates requirements, intended use processes, product functions and function-required properties. It argues that product lifecycle processes and operating conditions contribute to the properties required for a product's purpose. This supports AL-514's trace from task/requirement to function, property and outcome, while keeping the decision and design authorities outside AL-514.

## 7. Affordances in Product Architecture: Linking Technical Functions and Users' Tasks (2005)

https://www.id.iit.edu/wp-content/uploads/2015/06/2005_20DTM-84525.pdf

This design-method paper introduces functional and operational affordance levels and links technical functions with user tasks through a Function-Task Design Matrix. It motivates explicit distinctions among a system's technical capability, the actions it affords in a particular context and the task a user is attempting. AL-514 therefore distinguishes offered, available, perceived, permitted and actually used affordances rather than assuming that a capability is automatically relevant or exercised.

## 8. Explainable software systems: from requirements analysis to system evaluation (2022)

https://link.springer.com/article/10.1007/s00766-022-00393-5

The paper presents a reference model linking abstract goals, concrete characteristics and measurable indicators across requirements analysis, design and evaluation. It emphasizes that abstract quality goals need operationalization into characteristics and indicators. AL-514 uses the general traceability lesson: a relevance claim must be connected to an explicit task/goal, an operational property or behavior, and an evaluation basis. The paper's software-system scope does not directly validate engineering product models.

## 9. A quantitative model of hierarchical product design (2024)

https://www.cambridge.org/core/journals/design-science/article/quantitative-model-of-hierarchical-product-design/A6B6524EA08E7FAB9827FB16CC112F4B

The paper distinguishes requirements (desired states of product properties) from realizations (actual states), and discusses properties across hierarchical product design. This reinforces the need to keep requirement targets separate from measured or modeled actual values and to retain the level of the product hierarchy at which a property applies. AL-514 does not infer actual performance from a requirement or design target.

## 10. Monitoring a Property-Based Product Development — From Requirements to a Mature Product (2011)

https://risk.designsociety.org/download-publication/30402/MONITORING%2BA%2BPROPERTY%2BBased%2BPRODUCT%2BDEVELOPMENT%2B%E2%80%93%2BFROM%2BREQUIREMENTS%2BTO%2BA%2BMATURE%2BPRODUCT

This design-research contribution describes a property-based development sequence from functional requirements to desired behavior, target product properties, function structures and working principles. It illustrates how properties are derived in relation to use mode and external conditions. AL-514 uses it as a lifecycle-oriented example, not as a universal algorithm.

## 11. Synthesis: what the literature supports and what it does not

The sources support these careful conclusions:
- property values can depend on context and measurement procedure;
- requirements, design characteristics, product properties, behavior and outcomes are distinct levels;
- product features/properties gain significance relative to a task, lifecycle activity or intended use;
- operating conditions and stakeholder requirements influence which properties matter;
- function/task/affordance relations require explicit modeling rather than superficial attribute matching;
- requirements should be traced to operational characteristics and evaluation evidence.

They do **not** justify:
- a universal scalar importance score for every property;
- treating frequency, visual prominence or statistical association as functional significance;
- treating a requirement as proof of actual performance;
- transferring relevance between operating regimes without checking applicability;
- averaging away threshold failures or hard constraints;
- inferring causation from a connected graph;
- replacing stakeholder authority, safety assessment or engineering judgment with an automated ranking.

AL-514 is therefore a contract for scoped, traceable assessment, not an autonomous decision-maker or a second owner of goals, context, causal models, model adequacy, attention or resource allocation.
