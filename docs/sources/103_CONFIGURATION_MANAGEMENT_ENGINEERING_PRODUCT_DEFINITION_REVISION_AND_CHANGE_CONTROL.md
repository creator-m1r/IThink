# Research 103 — Configuration Management, Engineering Product Definition Revision & Design-Change Control

**Purpose:** research grounding for AL-AR04-404.  
**Status:** curated public references and limited interpretations. This dossier does not reproduce licensed standards or replace the organization's controlled editions, sector standards or engineering-authority procedures.

## 1. ISO 10007:2017 — Quality management: Guidelines for configuration management
- Public catalog/abstract: https://www.iso.org/standard/70400.html
- Publicly indexed extracts and bibliographic record: https://www.iteh.eu/catalog/standards/iso/a779c3ed-00ca-4798-9a60-8f07ee800b8f/iso-10007-2017
- Search references: turn685384search48, turn685384search49, turn685384search50, turn685384search51, turn685384search4, turn685384search5.
- Key concepts: configuration item identification; configuration information; approved configuration baselines; change control; evaluation and disposition; implementation and verification; configuration status accounting; configuration audit.
- Baseline plus approved changes represents the current approved configuration. Configuration information can include requirements, specifications, drawings, parts lists, data models, test specifications, handbooks and operational/support information.
- Change evaluation can consider statutory/regulatory requirements, interchangeability/re-identification, interfaces, manufacturing/test/inspection methods, inventory/purchasing, delivery and customer support.
- Configuration status accounting preserves identity, title, effective dates, revision status, change history, baseline membership, build status and processing status.

**AL-404 implication:** use exact approved baseline identity and lifecycle-scoped artifact/effectivity concordance; consume AL-330 for change lifecycle and AL-355/065/272-76 for generic dependency impact. Do not recreate these owners.

**Access caution:** search extracts from third-party mirrors are not controlled copies. Verify the currently adopted ISO edition through the organization's standards subscription before normative implementation.

## 2. ASME Y14.35-2025 — Revision of Engineering Product Definition Datasets and Associated Documents
- Official ASME product page: https://www.asme.org/codes-standards/find-codes-standards/y14-35-revision-engineering-drawings-associated-documents
- ANSI Webstore bibliographic page: https://webstore.ansi.org/standards/asme/asmey14352025
- Search references: turn685384search0, turn685384search1.
- ASME describes Y14.35-2025 as defining practices for revising engineering product definition datasets and associated documents, and methods for identifying and recording revisions. It applies to original drawings and associated documents/data files within product-definition datasets.
- The ASME product page identifies the 2025 edition and says it remains in effect; the normative text is sold/licensed.

**AL-404 implication:** revision identity and revision history need exact records across drawings and product-definition datasets. The audit must not assume a drawing revision alone establishes the complete product configuration.

**Access caution:** this specification does not reproduce Y14.35 requirements. Obtain the controlled standard and related Y14 documents for implementation.

## 3. ISO 9001:2015 — Design and development changes (clause 8.3.6)
- ISO official standard landing page: https://www.iso.org/standard/62085.html
- Publicly indexed extract: turn685384search6; additional indexed sector adoption extract: turn685384search53.
- Clause 8.3.6 addresses identification, review and control of design/development changes to prevent adverse impact on conformity. Documented information includes design changes, review results, authorization and actions taken to prevent adverse impacts.
- This is a limited public extract; verify the applicable controlled edition and any amendment or sector-specific adoption.

**AL-404 implication:** audit not only whether an engineering change exists, but whether the approved configuration representations and affected lifecycle artifacts reflect it within the authorized scope.

## 4. Configuration-baseline and lifecycle semantics

Cross-source principles used by this specification:
- Baseline is a time-pinned approved product definition, not merely the latest revision label.
- Approved changes update the approved configuration only within their authorized scope/effectivity.
- Configuration status accounting must retain revision history and relationships between configuration items and documents.
- Implementation verification is separate from change approval.
- Configuration audit is separate from geometric validation, product acceptance and regulatory certification.
- As-designed, as-built, as-delivered and as-maintained configurations can legitimately differ, but transitions need traceable events and authority.
- Product structure, interfaces, manufacturing, inspection, delivery and support are relevant change-evaluation dimensions.

## 5. Domain-specific distinctions and open research requirements

1. ISO 10007 does not prescribe one universal PLM/PDM schema or one required decomposition granularity.
2. ASME Y14.35 governs revision practices for product-definition datasets/documents; it does not by itself prove geometric correctness or manufacturability.
3. BOM semantics vary across engineering, manufacturing, service, procurement and enterprise systems; exact mapping contracts are organization-specific.
4. Effectivity may use serial number, lot, date/time, plant, line, customer, market, jurisdiction, software/hardware combination or combinations of these.
5. Revision labels may be letters, numbers, compound identifiers or controlled configuration codes; lexicographic ordering is not a universal version rule.
6. Interchangeability requires functional, material, interface, tolerance, safety and approval evidence; identical part numbers or geometric similarity are insufficient.
7. Neutral CAD exports can omit native feature history, constraints, PMI, coordinate systems, units or other metadata; preservation must be checked for the actual exchange profile.
8. Software/firmware, parameter sets, NC programs, tooling and inspection plans may be part of the production configuration and must be version-bound where they affect the product/process.
9. Retrofit applicability differs from new-production applicability and may require separate kits, service instructions and serial effectivity.
10. The authoritative source for actual consumption, installed components and delivered configuration is enterprise-specific and may span ERP, MES, WMS, QMS, PLM and service systems.

## 6. Explicit non-claims

- No assertion that this specification alone establishes ISO 9001, ISO 10007, ASME or regulatory compliance.
- No universal revision naming, effectivity, interchangeability or BOM mapping rule.
- No claim that all source systems are observable or that a finite scan proves completeness.
- No authority to create/release a baseline, approve an ECO, issue a substitute or release product.
- No replacement for licensed standards, engineering authority, configuration-management plan or sector-specific procedures.
