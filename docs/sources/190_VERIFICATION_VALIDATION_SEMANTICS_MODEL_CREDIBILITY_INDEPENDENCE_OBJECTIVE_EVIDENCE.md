# Research 190 — Verification and validation semantics, model credibility, independence and objective evidence

**Purpose:** evidence dossier for AL-AR04-602. Sources support the distinction between assurance types, scope-bounded credibility, evaluator independence, criterion traceability and objective evidence. They do not define a universal IThink verdict vocabulary or prove that any IThink component conforms to a referenced standard.

## 1. Research synthesis and architectural consequences

### 1.1 Verification and validation answer different questions

NASA systems-engineering guidance distinguishes verification against specified requirements from validation against intended purpose and stakeholder expectations in the intended environment. A test may satisfy a software requirement while the resulting system still fails its intended purpose. AL-602 therefore refuses to map a verification PASS into a validation PASS unless a separate owner-native validation receipt exists for the intended use and environment.

### 1.2 Model credibility is use- and risk-dependent

NASA-STD-7009B and FDA's 2023 guidance treat model and simulation credibility as a lifecycle and intended-use problem. FDA's framework is risk-informed and applies to specified computational-model domains. ASME V&V 40 likewise relates credibility assessment to the model's role in a decision and the consequences of being wrong. These sources motivate exact target, context of use, acceptance criteria, model revision and credibility evidence in every receipt. They do not justify a single universal model score.

### 1.3 Independence has multiple dimensions

NASA IV&V materials distinguish technical, managerial and financial independence. AL-049 also defines verifier independence and its limits. AL-602 imports those canonical owner qualifications; it does not infer independence from different names, teams, model instances or network processes. Independence is a property of the actual relationship and access path, not a label.

### 1.4 Laboratory results require competence and impartiality context

ISO/IEC 17025:2017 specifies requirements for competence, impartiality and consistent operation of testing and calibration laboratories. AL-602 preserves laboratory identity, scope, method, calibration and impartiality references when supplied by the canonical laboratory or measurement owner. A laboratory's accreditation or a certificate does not make every result valid for every target, sample or intended use.

### 1.5 Objective evidence must remain traceable to requirements

NIST SP 800-160 Rev. 1 describes verification as objective evidence that a system, system element or artifact fulfills specified requirements and identifies traceability as evidence supporting assurance claims. AL-602 therefore requires a pinned criterion, target baseline and source-evidence chain. A status detached from its criterion and evidence is not a usable assurance receipt.

### 1.6 AI system evaluation requires repeatable methods and independent review

NIST AI RMF 1.0 recommends documented and repeatable testing, evaluation, verification and validation processes, with independent review helping mitigate internal biases and conflicts. It frames trustworthiness in context and across system roles. AL-602 preserves evaluator identity, method, dataset, uncertainty and independent-review references without turning the framework into an automatic certification.

### 1.7 No single verification standard covers every domain

NIST's software verification guidance notes that no single standard can encompass every software-testing type and context. This supports an extensible owner-specific assurance taxonomy rather than a universal PASS field. Software verification, scientific validation, metrology, formal proof, physical qualification and model credibility must retain their own method and acceptance semantics.

### 1.8 A receipt is not a universal truth statement

The sources consistently frame assurance in relation to specified requirements, intended uses, model context, evidence, methods and organizational competence. AL-602 consequently treats every receipt as a bounded statement. It does not convert an authentic document, a cryptographically intact hash, a proof checker result or a successful test into unrestricted truth, safety or permission to act.

## 2. Bibliography (11 sources)

1. **NASA Systems Engineering Handbook — Verification and Validation distinctions; requirements and intended-use correspondence.** https://www.nasa.gov/reference/2-0-fundamentals-of-systems-engineering/

   NASA distinguishes verification against specified requirements from validation against intended purpose and stakeholder expectations in the operational environment. This is a systems-engineering framing; it supports AL-602's type separation and does not create a universal definition for every epistemic domain.

2. **NASA Technical Standards System — NASA-STD-7009B, Standard for Models and Simulations, Version B, Change 1 (2024-03-05).** https://standards.nasa.gov/standard/nasa/nasa-std-7009

   The active NASA standard establishes lifecycle practices and acceptance criteria for modeling and simulation, including credibility products across development and use. It supports explicit model context, lifecycle stage and acceptance criteria. Its domain is NASA modeling and simulation, not general proof of real-world truth.

3. **U.S. Food and Drug Administration — Assessing the Credibility of Computational Modeling and Simulation in Medical Device Submissions (Final Guidance, November 2023).** https://www.fda.gov/regulatory-information/search-fda-guidance-documents/assessing-credibility-computational-modeling-and-simulation-medical-device-submissions

   FDA recommends a risk-informed framework for credibility assessment of physics-based, mechanistic and other first-principles computational models used in medical-device submissions. It supports intended-use-specific credibility and risk-proportionate evidence; it does not apply to every AI model or every domain.

4. **American Society of Mechanical Engineers — ASME V&V 40-2018 — Assessing Credibility of Computational Modeling through Verification and Validation: Application to Medical Devices.** https://www.asme.org/codes-standards/find-codes-standards/assessing-credibility-of-computational-modeling-through-verification-and-validation-application-to-medical-devices

   ASME describes a framework for assessing relevance and adequacy of completed V&V activities in relation to how a computational model is relied upon and the consequences of an incorrect decision. It does not prescribe one quantitative credibility score or replace domain-specific V&V methods.

5. **International Organization for Standardization — ISO/IEC 17025:2017 — General requirements for the competence of testing and calibration laboratories.** https://www.iso.org/standard/17025

   The ISO catalogue states that ISO/IEC 17025:2017 covers laboratory competence, impartiality and consistent operation and was reviewed and confirmed in 2023. It informs laboratory receipt fields and impartiality qualifications; AL-602 does not claim laboratory accreditation or conformity.

6. **NASA Independent Verification and Validation Program — IV&V Overview — Verification, validation and independence.** https://www.nasa.gov/ivv-overview/

   NASA describes technical, managerial and financial independence as distinct parameters of IV&V. These dimensions support preserving an owner-issued independence assessment rather than treating a different user or process name as proof of independence.

7. **NASA Software Engineering Handbook — SWE-141 — Software Independent Verification and Validation.** https://swehb.nasa.gov/spaces/SWEHBVD/pages/102695499/SWE-141%2B-%2BSoftware%2BIndependent%2BVerification%2Band%2BValidation

   NASA guidance describes IV&V as objective examination of safety- and mission-critical software processes and products, with independence requirements and lifecycle considerations. It is software-assurance guidance and does not define the epistemic authority of other IThink domains.

8. **National Institute of Standards and Technology — Artificial Intelligence Risk Management Framework (AI RMF 1.0), NIST AI 100-1 (2023).** https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf

   NIST AI RMF treats validity and reliability as contextual trustworthiness characteristics and recommends documented, repeatable testing, evaluation, verification and validation, with independent review as a way to mitigate internal bias and conflicts. The framework is voluntary and context-sensitive, not a universal pass/fail standard.

9. **National Institute of Standards and Technology — SP 800-160 Vol. 1 Rev. 1 — Engineering Trustworthy Secure Systems (November 2022).** https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-160v1r1.pdf

   NIST describes verification as providing objective evidence that a system, element or artifact fulfills specified requirements and identifies traceability as evidence supporting assurance and trustworthiness claims. It informs criterion-to-evidence traceability and does not certify an implementation by documentation alone.

10. **National Institute of Standards and Technology — Recommended Minimum Standards for Vendor or Developer Verification (Testing) of Software — Background and Approach (updated 2026-07-08).** https://www.nist.gov/itl/executive-order-improving-nations-cybersecurity/recommended-minimum-standards-vendor-or-0

   NIST's guidance explains that no single verification standard covers every software-testing context and recommends lifecycle-wide practices aligned with secure software development. It supports method-specific verification contracts and explicit limits rather than a universal testing recipe.

11. **NASA Software Engineering Handbook — SWE-055 — Requirements Validation.** https://swehb.nasa.gov/spaces/SWEHBVD/pages/102695440/SWE-055%2B-%2BRequirements%2BValidation

   NASA guidance describes validation as lifecycle activity tied to end-user and stakeholder expectations in the target environment, planned and recorded in a validation plan. It supports keeping intended-use validation separate from specification verification.

## 3. Interpretation limits

- Standards and guidance have domain-specific scopes, normative force, versions and intended users. Their presence in this dossier does not imply IThink certification, compliance or implementation.
- Verification, validation, calibration, qualification, formal proof, replication, reproduction, inspection and demonstration are not interchangeable. Their relationship must be established by the relevant owner and criterion.
- A successful verification result establishes only the specified requirement for the pinned subject, method, environment and scope.
- A model-credibility assessment does not establish that the model is true or suitable outside its declared context of use.
- Laboratory competence and impartiality do not make a particular measurement automatically correct or universally applicable.
- Technical, managerial and financial independence are distinct; a self-review cannot be upgraded by renaming the reviewer or splitting the execution into separate processes.
- A signature or content hash can support authenticity/integrity claims under a trust model but cannot prove truth, relevance, completeness or intended-use validity.
- A composite receipt is a structured presentation of owner-native results, not a new verification authority or an epistemic adjudication.
- This dossier is documentary research. It does not claim that AL-602 has been implemented, that any receipt has been checked, or that any external standard has been applied to a live system.
