# Research 110 — Engineering Assurance Cases, Argument Structure & Independent Evidence Review

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-411.  
**Status:** official source records and public guidance reviewed; verify licensed editions, contract applicability and competent authority before project adoption.

## 1. ISO/IEC/IEEE 15026-2:2022 — Assurance case
- Official ISO record: https://www.iso.org/standard/80625.html
- Official IEC publication record: https://webstore.iec.ch/en/publication/80195
- IEEE Standards Association record: https://standards.ieee.org/ieee/15026/10236/
- Edition 2, published 2022-11-07; official ISO/IEC records identify it as published. IEEE record identifies it as an active standard.
- Scope: requirements for assurance-case structure and terminology, applicable to developing and maintaining assurance cases.
- Crucial limitation: the standard defines structure and meaning; it does not itself impose quality requirements on case contents or guarantee that the engineering claim is true.
- **AL-411 implication:** use its structure/terminology as a foundation, then explicitly audit inference warrants, evidence provenance/applicability, independence, counterevidence, uncertainty, change and authority. Do not claim AL-411 verdict is ISO certification.

## 2. ISO/IEC/IEEE 15026-2:2022 — uncertainty and case scope
- Public ISO Online Browsing Platform: https://www.iso.org/obp/ui/?_escaped_fragment_=iso:std:iso-iec-ieee:15026:-2:ed-2:v1:en
- The standard describes assurance cases as auditable artefacts connecting claims to tangible evidence under a context. It recognizes uncertainty in inference validity, context relevance, and evidence relevance/trustworthiness.
- It notes assurance cases can address safety, reliability, maintainability, human factors, operability and security, and can be tailored to audiences and lifecycle stages.
- **AL-411 implication:** preserve claim scope, context and confidence limits; do not convert evidence count into confidence score. Audience-specific reports must not mutate the underlying case.

## 3. Goal Structuring Notation (GSN) — representation and governance
- Safety-Critical Systems Club GSN standardization portal: https://scsc.uk/gsn
- The portal is maintained by the GSN Standard Working Group, associated with the Assurance Case Working Group; it provides standardization information and guidance.
- **AL-411 implication:** GSN may be used as one graphical representation of goals/claims, strategies/arguments, context, assumptions and evidence. It is not the only permitted representation. Store a representation-neutral typed graph and retain the original notation/source file.

## 4. NASA — safety assurance cases
- NASA Safety and Mission Assurance article (2020-09-22): https://sma.nasa.gov/news/articles/newsitem/2020/09/22/new-tool-for-developing-safety-assurance-cases
- NASA describes safety assurance cases as auditable artifacts connecting safety claims to evidence and rationale, including why verification is appropriate and how counterarguments are addressed.
- **AL-411 implication:** counterarguments, verification rationale and rebuttal disposition are first-class records; evidence alone is not the complete argument.

## 5. Source interpretation and limitations

1. ISO/IEC/IEEE 15026-2:2022 is a structural/terminological standard, not a universal proof of case-content quality.
2. A valid graph shape does not prove a valid inference. Warrants and their applicability conditions require review.
3. Independence is multidimensional; repeated reports can share raw data, instruments, models or assumptions.
4. Reviewer independence is a governance claim requiring role, competence, conflict and organizational evidence.
5. Evidence sufficiency depends on claim, risk context, scope, governing basis and authority; no universal count is prescribed.
6. GSN is a representation option, not an exclusive database schema.
7. NASA safety-case material is context-specific guidance, not a universal regulatory requirement.

## 6. Explicit non-claims

- No claim that ISO 15026-2 defines the full AL-411 audit algorithm.
- No formal theorem-proving or proof of physical truth.
- No universal numerical confidence or evidence sufficiency threshold.
- No automatic independence certification.
- No regulatory compliance certification, risk acceptance or operational authorization.
- No implementation or independent validation of AL-411 has been performed.
