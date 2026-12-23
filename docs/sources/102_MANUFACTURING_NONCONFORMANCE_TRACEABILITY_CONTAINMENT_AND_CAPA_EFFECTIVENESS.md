# Research 102 — Manufacturing Nonconformance Control, Product Genealogy, Containment & Corrective-Action Effectiveness

**Purpose:** research grounding for AL-AR04-403.  
**Status:** curated public references. Guidance and summaries do not replace licensed standards, sector rules, customer-specific requirements or regulatory advice.

## 1. ISO 9001 Auditing Practices Group — Nonconformity: review and closing
- Official ISO/IAF APG PDF: https://committee.iso.org/files/live/sites/tc176/files/PDF%20APG%20New%20Disclaimer%2012-2023/ISO-TC%20176-TF_APG-ReviewNonconformity.pdf
- Search references: turn578107search45, turn578107search46, turn578107search47, turn578107search50.
- The guidance discusses correction, cause analysis and corrective action as distinct parts of a response; the need for objective evidence; iterative assessment of possible causes; checking whether a problem is systemic; and verification that corrective action has been implemented and is effective.
- It notes that the first factor found should not automatically be called the root cause and that a nonconformity may be accidental or systemic depending on evidence.

**AL-403 implication:** consume cause status from AL-145/327/380; independently audit whether the cause-to-action chain, implementation and effectiveness evidence are complete. Do not duplicate root-cause inference.

## 2. ISO 9001: Quality management systems — control of nonconforming outputs and corrective action
- ISO 9001 Auditing Practices Group landing page: https://committee.iso.org/home/tc176/iso-9001-auditing-practices-group.html
- APG caveat: its papers are non-definitive auditing guidance and are not themselves normative requirements.
- Publicly accessible text reproductions of ISO 9001 clause 8.7/10.2 were located, but the applicable official edition and licensed normative text must be checked by the implementing organization. One 2026 text copy surfaced at https://site.tre-altamira.com/wp-content/uploads/ISO_9001_2026en-1.pdf; this is not an official ISO-hosted copy and must not be treated as an authoritative controlled standard.
- Core themes include identification/control of nonconforming outputs to prevent unintended use/delivery; correction, segregation/containment/return/suspension, customer communication or concession; verification after correction; documented information describing nonconformity/actions/concessions/authority; and evaluation of recurrence causes and corrective-action effectiveness.

**AL-403 implication:** keep containment, disposition, correction verification, concession and authority as separate typed records and states.

## 3. GS1 EPCIS 2.0 — event-based visibility and traceability
- GS1 standard landing page: https://www.gs1.org/standards/epcis
- GS1 explainer: https://support.gs1.org/support/solutions/articles/43000755325
- GS1 EPCIS Workbench FAQ: https://epcisworkbench.gs1.org/ui/faq
- Search references: turn578107search0, turn578107search2, turn578107search9, turn578107search12.
- GS1 describes EPCIS events as records of real-world business-process events: what object was involved, when and where an event occurred, and the business context. EPCIS 2.0 supports object status observations such as temperature or shock. EPCIS is intended for visibility and data sharing across business processes and organizations.

**AL-403 implication:** product genealogy and exposure history should be reconstructed from identity-linked events and transformations, not inferred from current location or static status alone.

## 4. GS1 Global Traceability Standard
- GS1 support explanation: https://support.gs1.org/support/solutions/articles/43000734523-what-is-the-scope-of-the-gs1-global-traceability-standard-
- Search reference: turn578107search6.
- GS1 describes a sector-agnostic traceability approach across end-to-end supply chains and lifecycle events for traceable objects.

**AL-403 implication:** preserve supplier, manufacturer, subcontractor, logistics and customer event boundaries; do not assume one enterprise's records prove end-to-end coverage.

## 5. GS1 Batch/Lot Identifier vocabulary
- https://ref.gs1.org/voc/hasBatchLotNumber
- Search reference: turn578107search8.
- GS1 describes a batch/lot identifier as linking an item to manufacturer-relevant traceability information; the meaning may encode production lot, shift, machine, time or internal production code. Uniqueness and reuse constraints must be considered.

**AL-403 implication:** lot IDs require explicit namespace, issuer and mapping context. Supplier batch, internal lot, shift code and machine code are not automatically interchangeable.

## 6. FDA — Guide to Inspections of Quality Systems, CAPA
- Official FDA PDF: https://www.fda.gov/files/Guide-to-Inspections-of-Quality-Systems.pdf
- Search references: turn578107search1, turn578107search10, turn578107search3.
- FDA describes CAPA as a system to collect/analyze quality problem information, investigate, take appropriate action, verify/validate actions, communicate responsibilities and document results. The guide calls for checking effectiveness and whether corrective action creates adverse effects.

**AL-403 implication:** action completion is not effectiveness. Review recurrence trends and adverse effects in the affected device/product/process context. Regulatory scope is limited to the applicable FDA framework.

## 7. FDA — Responding to Form 483 Observations at the Conclusion of a Drug CGMP Inspection
- Official FDA PDF: https://www.fda.gov/media/191427/download
- Search reference: turn578107search4.
- The guidance says an effectiveness check should be more than routine sampling/testing; if effectiveness is inadequate, the investigation and CAPA plan may need to be revisited, including reconsidering whether one or more root causes were missed.

**AL-403 implication:** define recurrence, follow-up opportunity, detection sensitivity and adverse-effect checks before judging effectiveness. A failed effectiveness review routes back to causal owners; it is not automatically closed.

## 8. Non-equivalences for the IThink model

- Detection event != causal origin.
- Current status != event history.
- Complete genealogy != accurate genealogy.
- Missing genealogy != unaffected product.
- Known affected population != potentially affected population.
- Containment proposal != authorization != execution != verification.
- Digital block != physical segregation.
- Correction != corrective action.
- Rework != repair != concession/use-as-is.
- Work completion != conformity verification.
- Action implementation != effectiveness.
- No observed recurrence != proof of no recurrence.
- Case closure != CAPA closure != product release.
- Notification != concession.
- Root-cause hypothesis != confirmed cause.
- Lot identity != supplier batch identity without explicit mapping.

## 9. Research limitations and open questions

1. Sector-specific traceability rules may require serialization, UDI, food traceability, aerospace part genealogy or other data beyond generic GS1 event models.
2. Containment boundaries may require risk-based owner decisions; there is no universal safe radius or fixed time window.
3. Effectiveness follow-up depends on recurrence rate, exposure opportunity, detection sensitivity, severity and regulatory/customer context; no universal recurrence-free period is defined here.
4. Rework and repair may alter object identity, configuration, conformity evidence and warranty/regulatory obligations differently by sector.
5. Digital and physical inventory controls may be owned by separate MES/ERP/WMS systems and require independent reconciliation.
6. Product already delivered, installed, consumed or transformed requires domain-specific downstream exposure and notification handling.
7. No standard/source cited here authorizes AL-403 to quarantine, recall, release, notify or close cases.
