# Research 128 — Scientific Discovery, Hypothesis Testing and Evidence Synthesis

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-429.  
**Status:** selected methodological and institutional sources; this dossier does not validate the proposed architecture.

## 1. NOAA Scientific Integrity Commons — Research Design, Conduct, and Data Management
- https://sciencecouncil.noaa.gov/scientific-integrity-commons/resources-on-responsible-and-ethical-science/professional-standards-of-scientific-research/research-design-conduct-and-data-management/
- Guidance covers testable and falsifiable hypotheses where feasible, predefined methods, operational definitions, controls, analysis plans, recordkeeping, reproducibility, transparency and responsible research practices.
- **AL-429 implication:** hypothesis, protocol, variables, measurement and analysis choices must be specified clearly enough for scrutiny and independent evaluation.
- **Limit:** institutional guidance does not prescribe one universal method for all disciplines.

## 2. National Academies (2019) — Reproducibility and Replicability in Science
- https://www.nationalacademies.org/read/25303
- DOI: https://doi.org/10.17226/25303
- The report distinguishes computational reproducibility (same data and computational steps) from replicability (new data/study addressing the same question), and emphasizes uncertainty, methods transparency and context.
- **AL-429 implication:** store separate reproduction and replication records; compare the specific target attribute and uncertainty, not just a binary label.
- **Limit:** terminology differs across disciplines; every IThink dossier must state its operational definitions.

## 3. NIST — Research Data Framework (RDaF) Version 2.0, SP 1500-18r2 (February 2024)
- https://nvlpubs.nist.gov/nistpubs/SpecialPublications/1500-18/NIST.SP.1500-18r2.pdf
- Addresses research data lifecycle, provenance, preservation and FAIR-related reproducibility concerns.
- **AL-429 implication:** raw data, metadata, processing history, retention, access and reuse restrictions are first-class research records.
- **Limit:** FAIR data principles do not guarantee scientific validity or ethical permission to disclose data.

## 4. Psychological Science / Association for Psychological Science — Submission and Preregistration Guidance
- https://psychologicalscience.org/publications/psychological_science/ps-submissions
- Explains preregistration, deviations, materials availability and transparent reporting of planned versus exploratory work.
- **AL-429 implication:** preregistration is an immutable timestamped plan; deviations are disclosed, and exploratory analyses are not relabeled confirmatory.
- **Limit:** preregistration is not suitable or required in the same form for every research design.

## 5. NASA Systems Engineering Handbook — Verification and Validation
- https://www.nasa.gov/reference/2-0-fundamentals-of-systems-engineering/
- Distinguishes verification of conformance to requirements from validation that a product serves its intended purpose in its intended environment.
- **AL-429 implication:** distinguish checking an instrument, procedure or model against a specification from establishing that it measures or explains the intended phenomenon.
- **Limit:** engineering V&V concepts need discipline-specific adaptation for basic science and qualitative inquiry.

## 6. U.S. Treasury — Tenets of Gold Standard Science
- https://home.treasury.gov/gold-standard-science/tenets-of-gold-standard-science
- Lists reproducibility, transparency, communication of error/uncertainty, skepticism, falsifiability where applicable, unbiased review, acceptance of negative results and conflict-of-interest disclosure.
- **AL-429 implication:** negative results, uncertainty, alternative explanations and conflicts are not optional metadata; they affect interpretation.
- **Limit:** policy framing is not a substitute for discipline-specific standards or independent scientific judgment.

## 7. Synthesis and architectural decisions

1. A research question must precede the choice of method; method selection is not a substitute for specifying the intended inference.
2. Hypotheses require explicit scope, premises and testable consequences where possible.
3. The same dataset and code can support computational reproduction, but independent replication requires new data or an independent study.
4. A replication outcome is interpreted relative to target attributes, uncertainty and contextual differences; success/failure is not a universal binary verdict.
5. Raw data, transformations, protocols, analysis environments and deviations must remain traceable.
6. Null and negative results can be informative; failure to reject a null is not proof of no effect.
7. Causal claims require an identification argument; prediction and association alone do not establish causality.
8. Scientific conclusions are scoped, revisable claims, not permanent universal facts.

## 8. Non-claims

- No claim that every scientific question can be reduced to a falsifiable hypothesis.
- No claim that preregistration eliminates bias or guarantees correct inference.
- No claim that statistical significance establishes practical importance or truth.
- No claim that one replication failure automatically refutes a finding.
- No claim that a successful replication proves universality.
- No claim that AL-429 is implemented or empirically validated.
