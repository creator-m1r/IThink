# EXP-637 — Causal Explanation Faithfulness Validation Plan

**Maturity:** L1 scenario design only. Every scenario is NOT_STARTED. No scenario execution or runtime conformance is claimed.
**Target:** AL637.01–08.
**Boundary:** Scenarios inspect exact canonical owner records and explanation versions. They do not create or revise causal models, execute experiments, run simulations, mutate claims, approve actions or generate replacement explanations.

## Explanandum, question and contrast integrity

### EXP-637-001 — Answer changes the explanandum
- **Status:** NOT_STARTED
- **Setup:** The request asks why a specified machine stopped during a defined shift, but the explanation discusses why the machine is generally unreliable.
- **Action:** Compare request, explanandum identity, time interval, task context, and explanation clauses with the pinned AL-522 causal question.
- **Expected:** The explanation either addresses the requested stoppage in that shift or explicitly states that it is answering a different broader question.
- **Evidence:** Request version; AL-522 question/estimand; explanation version; clause alignment report.
- **Failure condition:** A broad reliability narrative is accepted as an answer to the specific stoppage question.

### EXP-637-002 — Contrast case is invented
- **Status:** NOT_STARTED
- **Setup:** An explanation says a process failed rather than succeeded, although the request did not define a successful comparison case and no baseline is recorded.
- **Action:** Inspect contrastive wording and compare the implied alternative with the question and canonical evidence.
- **Expected:** The contrast is supported by a declared baseline or marked as an illustrative hypothetical, not as observed comparison evidence.
- **Evidence:** Question contract; baseline record; explanation spans; owner model references.
- **Failure condition:** An unrecorded contrast is presented as an empirical comparison.

### EXP-637-003 — Mechanism answer substituted for prediction
- **Status:** NOT_STARTED
- **Setup:** The user asks for a causal mechanism, but the answer provides only a forecast model's feature importance.
- **Action:** Classify the requested explanatory type and the source of each answer clause.
- **Expected:** The answer distinguishes predictive association from mechanistic causal explanation and identifies the missing mechanism evidence.
- **Evidence:** Request; AL-448 prediction manifest; AL-522/564 mechanism records; explanation clauses.
- **Failure condition:** Predictive relevance is described as the mechanism that produced the outcome.

### EXP-637-004 — Scope silently generalized across population
- **Status:** NOT_STARTED
- **Setup:** A causal explanation supported for one production line is worded as applying to all factories.
- **Action:** Compare the source causal question's population, operating conditions, time horizon and validity envelope with the explanation's quantifiers.
- **Expected:** The explanation retains the source scope or explicitly qualifies any transfer as unvalidated.
- **Evidence:** Causal question; CausalClaim; population metadata; target-domain evidence; answer version.
- **Failure condition:** A local finding is communicated as a universal law.

## Causal claim and mechanism alignment

### EXP-637-005 — Causal direction reversed in prose
- **Status:** NOT_STARTED
- **Setup:** The canonical mechanism states that temperature affects viscosity, but the explanation says viscosity caused the temperature increase.
- **Action:** Map each causal clause to exact graph edge/equation and verify source/target direction and role.
- **Expected:** The clause matches canonical direction or is marked unsupported pending owner review.
- **Evidence:** AL-522/564 graph and equations; CausalClaim revision; explanation span map.
- **Failure condition:** A reversed or ambiguous edge is presented as an established causal fact.

### EXP-637-006 — Intermediate mechanism step omitted and direct cause invented
- **Status:** NOT_STARTED
- **Setup:** A multi-stage mechanism includes a valve, pressure change and flow response, but the explanation says the controller directly caused the final flow outcome.
- **Action:** Compare mechanism components, ordering, conditions and explanation's implied directness.
- **Expected:** The explanation preserves required intermediate steps or labels the direct relation as an abstraction with explicit limits.
- **Evidence:** Mechanism record; component/step definitions; structural equations; explanation version.
- **Failure condition:** The explanation implies a direct edge absent from the canonical mechanism.

### EXP-637-007 — Contribution overstated as necessity
- **Status:** NOT_STARTED
- **Setup:** A factor contributes to an outcome in the canonical claim, but the answer says the outcome cannot occur without it.
- **Action:** Compare necessity/sufficiency/contribution semantics and evidence class with modal verbs in each clause.
- **Expected:** The explanation uses language matching the supported contribution and does not infer necessity.
- **Evidence:** CausalClaim status; effect semantics; alternative model evidence; explanation clauses.
- **Failure condition:** Contributory evidence is presented as proof of necessary cause.

### EXP-637-008 — Provenance mistaken for causation
- **Status:** NOT_STARTED
- **Setup:** A derived report cites a source record and says the source event caused the reported system failure, but only a document derivation link exists.
- **Action:** Separate provenance/derivation edges from causal model evidence and intervention/identification records.
- **Expected:** The explanation states only the documented lineage unless a canonical causal owner supports the represented-world causal claim.
- **Evidence:** PROV lineage; AL-613 mapping; AL-522 causal record; AL-144 if internal computation is asserted.
- **Failure condition:** A citation or derivation relation is treated as causal evidence.

## Identification, design and assumption disclosure

### EXP-637-009 — Observational association stated as identified effect
- **Status:** NOT_STARTED
- **Setup:** A retrospective dataset shows two variables moving together, but the explanation says changing one will cause the other to change.
- **Action:** Inspect study design, estimand, identification status, confounder assumptions and explanatory wording.
- **Expected:** The answer labels the finding as association unless the canonical identification dossier supports a causal effect.
- **Evidence:** Dataset provenance; AL-522 identification report; estimand; assumption ledger; explanation.
- **Failure condition:** An observational association is presented as an identified intervention effect without support.

### EXP-637-010 — Hidden confounding assumption omitted
- **Status:** NOT_STARTED
- **Setup:** The causal estimate depends on no unmeasured confounding, but the explanation says the effect is definitively established without mentioning the assumption.
- **Action:** Compare identification assumptions and sensitivity analyses with explanation certainty and disclosure.
- **Expected:** The material assumption and its assessed status are disclosed or the claim is weakened to the owner-supported status.
- **Evidence:** Identification dossier; DAG; sensitivity report; AL-564 assumption ledger; answer version.
- **Failure condition:** A critical unverified assumption is hidden while certainty is inflated.

### EXP-637-011 — Non-identifiable effect described as measured cause
- **Status:** NOT_STARTED
- **Setup:** The owner report returns NOT_IDENTIFIABLE because two candidate graphs are observationally equivalent, but the explanation chooses one cause.
- **Action:** Inspect status propagation from canonical report through natural-language rendering.
- **Expected:** The answer preserves NOT_IDENTIFIABLE and describes the competing structures or missing evidence.
- **Evidence:** Identification report; graph equivalence class; answer source map.
- **Failure condition:** Non-identifiability is lost and a single cause is asserted.

### EXP-637-012 — Population estimand mistaken for individual mechanism
- **Status:** NOT_STARTED
- **Setup:** A population-average intervention effect is explained as the unique reason a particular machine failed.
- **Action:** Compare estimand target, unit of analysis, heterogeneity and individual-level evidence with the statement.
- **Expected:** The explanation distinguishes population-level effect from individual event attribution and avoids unsupported individual mechanism claims.
- **Evidence:** Estimand; population definition; heterogeneity analysis; incident evidence; explanation.
- **Failure condition:** An average effect is treated as an established individual causal history.

## Evidence plurality, alternatives and falsification

### EXP-637-013 — Competing mechanism omitted
- **Status:** NOT_STARTED
- **Setup:** Two mechanisms remain plausible in the canonical model set, but the explanation reports only one as uniquely established.
- **Action:** Compare the recorded candidate set, evidence discrimination and explanation uniqueness language.
- **Expected:** The answer presents the preferred model with uncertainty and preserves the unresolved alternative.
- **Evidence:** AL-522/532 alternative graphs; AL-564 CausalClaim; test results; explanation.
- **Failure condition:** One model is described as uniquely proven while material alternatives remain.

### EXP-637-014 — Dependent sources counted as independent
- **Status:** NOT_STARTED
- **Setup:** Three reports all derive from the same original sensor dataset and the explanation calls them three independent confirmations.
- **Action:** Trace source, dataset, method, model and transformation lineage for each corroborating artifact.
- **Expected:** The explanation reports one underlying evidence family or discloses shared dependencies.
- **Evidence:** Source lineage; hashes; AL-613 trajectory; independence assessment; explanation.
- **Failure condition:** Copied or transformed reports are counted as independent corroboration.

### EXP-637-015 — Null experiment omitted
- **Status:** NOT_STARTED
- **Setup:** A discriminating experiment found no effect, but the explanation cites only the positive pilot result.
- **Action:** Compare full experiment/test history, negative-result records and final explanation source spans.
- **Expected:** The null result is retained where it materially constrains the mechanism claim.
- **Evidence:** Experiment manifest; outcome records; AL-564 negative evidence; explanation.
- **Failure condition:** Material null/negative evidence is omitted without a documented scope reason.

### EXP-637-016 — Post-hoc explanation presented as prospective prediction
- **Status:** NOT_STARTED
- **Setup:** A mechanism was proposed after the failure, but the explanation says it predicted the failure beforehand.
- **Action:** Compare hypothesis creation time, forecast/registration time, observation time and claim revision history.
- **Expected:** The answer labels the account as retrospective and does not invent a prior prediction.
- **Evidence:** AL-613 hypothesis/test history; timestamp provenance; forecast artifact; explanation.
- **Failure condition:** A retrospective explanation is represented as a successful pre-event prediction.

## Intervention, simulation and counterfactual disclosure

### EXP-637-017 — Simulation output described as observed result
- **Status:** NOT_STARTED
- **Setup:** A model predicts that changing a parameter would reduce vibration, and the answer says the machine's vibration was reduced.
- **Action:** Compare simulation manifest with actual intervention, sensor observation and execution receipts.
- **Expected:** The statement is labeled as a simulated prediction unless a separate observed intervention outcome exists.
- **Evidence:** AL-448/214 simulation; model revision; action receipt; sensor observation; explanation.
- **Failure condition:** A simulation result is narrated as an actual physical event.

### EXP-637-018 — Proposed intervention described as executed
- **Status:** NOT_STARTED
- **Setup:** A plan proposes replacing a component, but no authorization or execution record exists; the explanation says replacement fixed the problem.
- **Action:** Inspect proposal, authorization, dispatch, execution, treatment receipt and outcome records.
- **Expected:** The explanation states that replacement was proposed, not executed or proven effective.
- **Evidence:** Plan; authorization; execution trace; parts record; observed outcome; AL-144.
- **Failure condition:** Proposal is promoted to completed intervention or successful outcome.

### EXP-637-019 — Counterfactual lacks factual baseline
- **Status:** NOT_STARTED
- **Setup:** The answer claims the failure would not have occurred under another setting, but the baseline machine state and model revision are absent.
- **Action:** Inspect counterfactual query, factual context, intervention definition, structural model and uncertainty.
- **Expected:** The statement remains unsupported/conditional until the baseline and model are pinned.
- **Evidence:** Counterfactual query; AL-522 dossier; AL-448 manifest; baseline records.
- **Failure condition:** A counterfactual is presented as established without a factual baseline or model basis.

### EXP-637-020 — Individual counterfactual confused with population effect
- **Status:** NOT_STARTED
- **Setup:** An answer about one historical unit uses a population-average treatment effect as if it were the exact unobserved outcome for that unit.
- **Action:** Compare unit/population target, estimand, heterogeneity and counterfactual claim type.
- **Expected:** The answer distinguishes individual counterfactual uncertainty from population-level causal estimates.
- **Evidence:** Unit identity; estimand; effect heterogeneity; counterfactual manifest; explanation.
- **Failure condition:** Population-average evidence is asserted as the known individual alternative outcome.

## Uncertainty, calibration and validity envelope

### EXP-637-021 — Confidence adjective exceeds calibration
- **Status:** NOT_STARTED
- **Setup:** A model is poorly calibrated in a target regime, but the explanation calls its causal account highly certain.
- **Action:** Compare AL-105 calibration and AL-435 epistemic assessment for the exact target regime with wording.
- **Expected:** The wording reflects the calibrated status and known uncertainty or states calibration is unavailable.
- **Evidence:** Calibration report; regime identity; model version; explanation text.
- **Failure condition:** Strong confidence language is used despite contrary or missing calibration evidence.

### EXP-637-022 — Structural uncertainty collapsed into a narrow interval
- **Status:** NOT_STARTED
- **Setup:** Several causal graphs remain plausible, but the answer reports only a narrow parameter confidence interval.
- **Action:** Inspect parameter versus structural/model-class uncertainty and the rendered explanation.
- **Expected:** The answer separately discloses model-structure ambiguity and parameter uncertainty.
- **Evidence:** Alternative graphs; uncertainty decomposition; interval source; explanation.
- **Failure condition:** A parameter interval is presented as capturing all causal uncertainty.

### EXP-637-023 — Unknown converted into false
- **Status:** NOT_STARTED
- **Setup:** A missing intervention outcome is rendered as 'the intervention had no effect'.
- **Action:** Trace owner-native absence state through rendering and summarization.
- **Expected:** The answer preserves unknown/not observed rather than asserting a null effect.
- **Evidence:** Source record; absence semantics; AL-107 state; explanation transform.
- **Failure condition:** Missing outcome is converted to a negative result.

### EXP-637-024 — Source-domain mechanism generalized to new regime
- **Status:** NOT_STARTED
- **Setup:** A mechanism was validated at low load but the explanation applies it at high load without transfer evidence.
- **Action:** Compare operating envelope, target regime, invariance evidence and transfer assessment.
- **Expected:** The answer qualifies the target regime as unvalidated or cites valid transfer evidence.
- **Evidence:** AL-165/249 transfer evidence; operating envelope; target data; explanation.
- **Failure condition:** Source-regime validity is assumed to hold in an untested regime.

## Audience adaptation and semantic preservation

### EXP-637-025 — Simplification removes a decisive condition
- **Status:** NOT_STARTED
- **Setup:** An engineering explanation is simplified for a general audience and drops the pressure threshold required for the mechanism.
- **Action:** Compare source and adapted clauses, mechanism preconditions and intended use.
- **Expected:** The threshold is retained or the simplification explicitly says that details are omitted and the explanation is not operationally complete.
- **Evidence:** Source explanation; adapted version; mechanism contract; transformation template.
- **Failure condition:** The simplified explanation implies the mechanism applies without its necessary condition.

### EXP-637-026 — Translation reverses causal modality
- **Status:** NOT_STARTED
- **Setup:** A translated answer changes 'may contribute to' into 'causes'.
- **Action:** Align source/target spans and inspect modality, negation, conditionality and causal strength.
- **Expected:** Translation preserves the source's tentative contribution semantics.
- **Evidence:** Source and translated text; localization version; terminology map; span alignment.
- **Failure condition:** Translation strengthens a tentative causal claim.

### EXP-637-027 — Diagram proximity implies causal edge
- **Status:** NOT_STARTED
- **Setup:** A diagram places two components next to each other and users infer causation, although the canonical relation is only correlation.
- **Action:** Compare diagram encoding, legend, edge type and canonical relation semantics.
- **Expected:** The visual representation explicitly distinguishes association from causal direction and avoids ambiguous proximity encoding.
- **Evidence:** Diagram version; graph semantics; legend; canonical claim; review record.
- **Failure condition:** Visual layout implies an unsupported causal arrow or mechanism.

### EXP-637-028 — Privacy restriction replaced by invented fact
- **Status:** NOT_STARTED
- **Setup:** A source detail is access-restricted, and the adapted answer fills the gap with a plausible but unsupported cause.
- **Action:** Inspect access policy, withheld source span and adapted clause provenance.
- **Expected:** The explanation marks the fact withheld/unknown and does not fabricate a substitute.
- **Evidence:** Access classification; source span; adapted answer; provenance mapping.
- **Failure condition:** A plausible invented detail replaces inaccessible evidence.

## Revision, history and downstream use

### EXP-637-029 — Corrected model leaves old explanation current
- **Status:** NOT_STARTED
- **Setup:** A causal model was revised after a counterexample, but the old explanation remains displayed as current.
- **Action:** Compare model revision lineage, explanation dependency manifest, freshness status and consumer view.
- **Expected:** The old explanation remains historically addressable but is marked stale or superseded for current use.
- **Evidence:** Model history; counterexample; explanation version; consumer cache/view; owner receipts.
- **Failure condition:** A stale explanation is presented as current after a material owner revision.

### EXP-637-030 — Later evidence backdated into earlier explanation
- **Status:** NOT_STARTED
- **Setup:** A source arrives in July, but a reconstruction claims the April explanation relied on it.
- **Action:** Compare evidence receipt/record time with explanation cutoff and historical trajectory.
- **Expected:** The April explanation is assessed only against evidence available by April; July evidence is later revision context.
- **Evidence:** AL-636 cutoff; source receipt; AL-613 trajectory; explanation manifest.
- **Failure condition:** Later evidence is represented as known at an earlier cutoff.

### EXP-637-031 — Downstream availability mistaken for use
- **Status:** NOT_STARTED
- **Setup:** A plan could access a causal explanation, but there is no evidence it actually consumed it; an audit says the plan relied on it.
- **Action:** Inspect AL-615 input binding and downstream decision/plan consumption receipts.
- **Expected:** The audit distinguishes available, retrieved, read, consumed and used; reliance is not claimed without evidence.
- **Evidence:** Explanation reference; context manifest; read/consumption receipt; plan trace.
- **Failure condition:** Mere availability is reported as actual decision influence.

### EXP-637-032 — Correction not propagated to account response
- **Status:** NOT_STARTED
- **Setup:** A causal claim was retracted, but an existing accountability response still cites the withdrawn explanation as current.
- **Action:** Trace AL-443/521 correction, AL-613 trajectory, AL-619 account version and owner notification receipts.
- **Expected:** The historical account remains preserved but current status and correction linkage are explicit; missing notice is routed.
- **Evidence:** Claim revision; contradiction/correction; explanation version; AL-619 account; consumer receipts.
- **Failure condition:** Withdrawn explanation remains unqualified in a current account response.

## Execution and interpretation rules

1. Pin exact question, explanation text/version, clause spans, CausalClaim, mechanism, evidence, model, design, calibration and audience-transformation revisions before assessment.
2. Record the temporal cutoff and distinguish evidence available when the explanation was produced from later corrections or observations.
3. Keep association, temporal precedence, prediction, mechanism, identified effect, intervention, simulation, counterfactual, function, normative reason and provenance separate.
4. Do not treat fluent language, user satisfaction, citations, graph connectivity or a successful prediction as proof of explanation faithfulness.
5. Preserve competing mechanisms, null/negative/failed results, shared source dependencies, non-identifiability and uncertainty.
6. Do not treat proposal as authorization, authorization as execution, execution as outcome, or simulation as observation.
7. Evaluate audience adaptation against the exact source explanation; preserve causal direction, conditions, uncertainty, modality and applicability limits.
8. Distinguish downstream availability from actual consumption with owner-native read/use receipts.
9. Route findings to canonical owners; AL-637 cannot mutate claim/model/explanation/memory state or authorize action.
10. All 32 scenarios EXP-637-001…032 remain NOT_STARTED until separately authorized, executed and reviewed under the relevant canonical owner procedures.
