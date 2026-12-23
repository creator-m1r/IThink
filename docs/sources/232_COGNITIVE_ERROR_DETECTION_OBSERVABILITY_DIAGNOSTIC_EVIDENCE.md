# Research 232 — Cognitive Error-Detection Coverage, Observability and Diagnostic Evidence

## 1. Purpose and limitations

This source set informs an assurance specification, not an implemented detector. It combines risk-management, observability, measurement, fault diagnosis and causal anomaly distinctions. A publication or standard is not proof that IThink implements the described capability. The draft Internet-Draft is work in progress and is treated as a proposal, not a standard.

## 2. Sources

1. **NIST, Artificial Intelligence Risk Management Framework (AI RMF 1.0), 2023.** https://doi.org/10.6028/NIST.AI.100-1 — Govern, Map, Measure and Manage; monitoring, measurement validity, context and risk evidence.
2. **NIST, AI RMF Playbook.** https://airc.nist.gov/AI_RMF_Knowledge_Base/Playbook — Practical guidance for documenting, measuring, monitoring and managing AI risks; use as guidance, not a certification.
3. **Google SRE, Monitoring Distributed Systems.** https://sre.google/sre-book/monitoring-distributed-systems/ — Monitoring signals, alerting, symptom/causal distinction, and the limitations of aggregate metrics.
4. **OpenTelemetry, Observability Primer.** https://opentelemetry.io/docs/concepts/observability-primer/ — Signals, context propagation and instrumentation concepts; telemetry presence does not imply complete observability.
5. **Suhr, Kaltenpoth and Vreeken, Root Cause Analysis of Measurement and Mechanistic Anomalies (2026).** https://vreeken.groups.cispa.de/pubs/2026/cali-suhr%2Ckaltenpoth%2Cvreeken.pdf — Distinguishes measurement errors from changes in the underlying causal mechanism; identifiability depends on assumptions and evidence.
6. **MA-RCA: Leveraging multi-agent framework for root cause analysis (2025).** https://link.springer.com/article/10.1007/s40747-025-02096-0 — Discusses telemetry mapping, semantic gaps, combinatorial causal search and hallucination risk in automated RCA.
7. **C-ADL: A causal architecture description language for design-time root cause analysis and counterfactual reasoning in distributed systems (2026).** https://doi.org/10.1016/j.jss.2026.112902 — Distinguishes association from intervention and counterfactual analysis; causal assumptions must be explicit.
8. **Causal Diagnostics for Semantic Drift in Autonomous Agent Communications, Internet-Draft (2026).** https://rsync.nic.funet.fi/pub/doc/netinfo/internet-drafts/draft-das-causal-semantic-handoff-diagnostics-00.html — Proposed evidence-bounded handoff localization and distinction between earliest observable discrepancy and proven underlying cause; non-standard work in progress.

## 3. Synthesis for AL-640

- Detection coverage needs an explicit denominator and a declared operating envelope; counting available alerts is not a coverage measure.
- Instrumentation, signal transformation, missingness and context propagation determine what can be observed.
- Negative findings require evidence that a relevant detector ran under applicable conditions; no alert alone cannot establish no fault.
- Diagnosis and causal attribution require competing explanations and discriminating evidence; some cases remain non-identifiable.
- Measurement anomalies and genuine mechanism changes can require different responses and must not be collapsed.
- Detector plurality is not evidential independence when data, models, prompts, clocks or evaluators are shared.
- Aggregate metrics can conceal rare-event and subgroup false negatives; evaluation protocol and labels need provenance.
- Event time, record time, sampling, buffering, retries and alert suppression affect detection fidelity.
- AL-640 remains read-only and routes substantive findings to existing canonical owners.

## 4. Research limitations

Some sources are operational guidance, not peer-reviewed evidence. The 2026 papers and Internet-Draft may have limited independent replication or evolving status. Their numerical results must not be generalized to IThink or unrelated task distributions. No benchmark performance or implementation claim is made.
