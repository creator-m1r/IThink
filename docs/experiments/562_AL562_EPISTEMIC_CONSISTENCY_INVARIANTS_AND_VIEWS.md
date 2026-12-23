# AL-AR04-562 — Invariants and Read-only Views

**Status:** L1 documentary invariants; no runtime enforcement claimed. **Total:** 250 invariants and 15 read-only views.

**INV-562-001 — Claim identity and provenance:** Original claim content is preserved independently from normalized expressions.

**INV-562-002 — Claim identity and provenance:** Every claim occurrence has a distinct occurrence identity.

**INV-562-003 — Claim identity and provenance:** Claim versions retain parent lineage and content digest.

**INV-562-004 — Claim identity and provenance:** Source identity is explicit and never inferred from wording alone.

**INV-562-005 — Claim identity and provenance:** Provenance is required for every externally sourced claim.

**INV-562-006 — Claim identity and provenance:** Derived claims retain all material premise references.

**INV-562-007 — Claim identity and provenance:** Copied sources are not counted as independent corroboration.

**INV-562-008 — Claim identity and provenance:** Source transformations preserve the upstream chain.

**INV-562-009 — Claim identity and provenance:** Missing provenance is represented as UNKNOWN, not guessed.

**INV-562-010 — Claim identity and provenance:** Valid time and record time are distinct fields.

**INV-562-011 — Claim identity and provenance:** Temporal scope is explicit or marked unknown.

**INV-562-012 — Claim identity and provenance:** Context and domain qualifiers survive normalization.

**INV-562-013 — Claim identity and provenance:** Entity identity uncertainty is preserved.

**INV-562-014 — Claim identity and provenance:** Predicate identity and version are explicit.

**INV-562-015 — Claim identity and provenance:** Units and dimensions are typed, not embedded only in prose.

**INV-562-016 — Claim identity and provenance:** Quantifiers and exceptions survive formalization.

**INV-562-017 — Claim identity and provenance:** Modality is preserved across transformations.

**INV-562-018 — Claim identity and provenance:** Original language and translation are both retained when available.

**INV-562-019 — Claim identity and provenance:** Normalization version is recorded for each expression.

**INV-562-020 — Claim identity and provenance:** Normalization ambiguity blocks automatic resolution.

**INV-562-021 — Claim identity and provenance:** Licence and privacy labels propagate to derived artifacts.

**INV-562-022 — Claim identity and provenance:** Owner identity is separate from source identity.

**INV-562-023 — Claim identity and provenance:** Claim status changes create a new versioned event.

**INV-562-024 — Claim identity and provenance:** Historical claims are not silently deleted.

**INV-562-025 — Claim identity and provenance:** A claim is not promoted to observed merely because it is repeated.

**INV-562-026 — Conflict detection and classification:** A contradiction signal is not itself a confirmed contradiction.

**INV-562-027 — Conflict detection and classification:** Conflict detection records the exact pair or set of claims.

**INV-562-028 — Conflict detection and classification:** Contradiction requires explicit scope and formalization.

**INV-562-029 — Conflict detection and classification:** Temporal difference is checked before logical contradiction.

**INV-562-030 — Conflict detection and classification:** Entity identity is checked before predicate comparison.

**INV-562-031 — Conflict detection and classification:** Definition alignment is checked before entailment.

**INV-562-032 — Conflict detection and classification:** Different units are normalized only with valid conversion rules.

**INV-562-033 — Conflict detection and classification:** Uncertainty intervals are not automatically treated as contradictions.

**INV-562-034 — Conflict detection and classification:** Statistical variation is distinct from logical negation.

**INV-562-035 — Conflict detection and classification:** Missing evidence is not treated as refutation.

**INV-562-036 — Conflict detection and classification:** Report and observation are distinct epistemic modes.

**INV-562-037 — Conflict detection and classification:** Simulation and actual observation are never conflated.

**INV-562-038 — Conflict detection and classification:** Prediction and retrospective fact are distinct.

**INV-562-039 — Conflict detection and classification:** Normative incompatibility is distinct from factual contradiction.

**INV-562-040 — Conflict detection and classification:** Quantifier mismatch is checked explicitly.

**INV-562-041 — Conflict detection and classification:** Domain boundaries are part of conflict scope.

**INV-562-042 — Conflict detection and classification:** A conflict may have more than two participants.

**INV-562-043 — Conflict detection and classification:** One claim may participate in multiple conflict sets.

**INV-562-044 — Conflict detection and classification:** False-positive signals remain auditable.

**INV-562-045 — Conflict detection and classification:** Conflict classification may remain underdetermined.

**INV-562-046 — Conflict detection and classification:** Conflict type is versioned when diagnosis changes.

**INV-562-047 — Conflict detection and classification:** Text similarity alone cannot establish contradiction.

**INV-562-048 — Conflict detection and classification:** Negation scope and polarity are explicitly parsed.

**INV-562-049 — Conflict detection and classification:** Conflict severity is based on consequence and reuse, not wording.

**INV-562-050 — Conflict detection and classification:** Detection failure rates are measured against a declared evaluation set.

**INV-562-051 — Logic profiles and paraconsistency:** Every inference operation declares its logic profile.

**INV-562-052 — Logic profiles and paraconsistency:** Logic profile and rule-set version are immutable references.

**INV-562-053 — Logic profiles and paraconsistency:** Classical inference is not applied blindly to inconsistent premises.

**INV-562-054 — Logic profiles and paraconsistency:** Paraconsistent behavior prevents arbitrary explosion in designated conflict scope.

**INV-562-055 — Logic profiles and paraconsistency:** Four-valued states are treated as evidence profiles, not metaphysical truth labels.

**INV-562-056 — Logic profiles and paraconsistency:** TRUE_ONLY requires support and no recorded refutation in scope.

**INV-562-057 — Logic profiles and paraconsistency:** FALSE_ONLY requires refutation and no recorded support in scope.

**INV-562-058 — Logic profiles and paraconsistency:** BOTH preserves support and refutation simultaneously.

**INV-562-059 — Logic profiles and paraconsistency:** NEITHER preserves absence of both support and refutation.

**INV-562-060 — Logic profiles and paraconsistency:** NEITHER is not equivalent to false.

**INV-562-061 — Logic profiles and paraconsistency:** BOTH is not automatically resolved by averaging confidence.

**INV-562-062 — Logic profiles and paraconsistency:** Negation semantics are explicit for each logic profile.

**INV-562-063 — Logic profiles and paraconsistency:** Conjunction semantics are explicit for each logic profile.

**INV-562-064 — Logic profiles and paraconsistency:** Disjunction semantics are explicit for each logic profile.

**INV-562-065 — Logic profiles and paraconsistency:** Implication semantics are explicit for each logic profile.

**INV-562-066 — Logic profiles and paraconsistency:** Entailment rules are tested against declared semantics.

**INV-562-067 — Logic profiles and paraconsistency:** Cross-logic translation records soundness limitations.

**INV-562-068 — Logic profiles and paraconsistency:** Probabilistic confidence is not substituted for logical validity.

**INV-562-069 — Logic profiles and paraconsistency:** Defeasible conclusions retain defeat conditions.

**INV-562-070 — Logic profiles and paraconsistency:** Temporal logic claims include interval semantics.

**INV-562-071 — Logic profiles and paraconsistency:** Modal claims distinguish necessity, possibility and actuality.

**INV-562-072 — Logic profiles and paraconsistency:** Unknown logic profile blocks automatic resolution.

**INV-562-073 — Logic profiles and paraconsistency:** Logic selection is domain-scoped and reviewable.

**INV-562-074 — Logic profiles and paraconsistency:** No logic profile is declared universally adequate without proof.

**INV-562-075 — Diagnosis and context partition:** Conflict diagnosis is separate from conflict detection.

**INV-562-076 — Diagnosis and context partition:** At least one alternative diagnosis is retained when plausible.

**INV-562-077 — Diagnosis and context partition:** Normalization error is considered as a possible cause.

**INV-562-078 — Diagnosis and context partition:** Verifier error is considered as a possible cause.

**INV-562-079 — Diagnosis and context partition:** Source duplication is considered when corroboration appears numerous.

**INV-562-080 — Diagnosis and context partition:** Context mismatch is tested before choosing a winning claim.

**INV-562-081 — Diagnosis and context partition:** Entity collision is tested before source reliability ranking.

**INV-562-082 — Diagnosis and context partition:** Temporal partitioning preserves both historical states.

**INV-562-083 — Diagnosis and context partition:** Different populations are not merged without evidence.

**INV-562-084 — Diagnosis and context partition:** Different jurisdictions are not silently conflated.

**INV-562-085 — Diagnosis and context partition:** Different operating regimes retain separate scopes.

**INV-562-086 — Diagnosis and context partition:** Definition versions are explicit in diagnosis.

**INV-562-087 — Diagnosis and context partition:** Granularity mismatch is considered.

**INV-562-088 — Diagnosis and context partition:** Measurement protocols are compared before judging results.

**INV-562-089 — Diagnosis and context partition:** Causal structure alternatives remain explicit.

**INV-562-090 — Diagnosis and context partition:** MIS enumeration is bounded and reports incomplete search.

**INV-562-091 — Diagnosis and context partition:** A minimal inconsistent subset is minimal relative to declared rules.

**INV-562-092 — Diagnosis and context partition:** Multiple MIS may coexist and are all retained when found.

**INV-562-093 — Diagnosis and context partition:** Minimal correction sets are candidate sets, not decisions.

**INV-562-094 — Diagnosis and context partition:** Hitting sets do not automatically identify a false claim.

**INV-562-095 — Diagnosis and context partition:** Culprit selection uses evidence and declared criteria.

**INV-562-096 — Diagnosis and context partition:** Uncertainty in diagnosis is explicit.

**INV-562-097 — Diagnosis and context partition:** Diagnosis changes preserve previous diagnosis versions.

**INV-562-098 — Diagnosis and context partition:** No source is rejected solely because it is recent or unpopular.

**INV-562-099 — Diagnosis and context partition:** Unresolved diagnosis remains a valid case state.

**INV-562-100 — Revision and epistemic entrenchment:** Revision candidates identify exact claims and versions affected.

**INV-562-101 — Revision and epistemic entrenchment:** Retain-current candidate is considered where plausible.

**INV-562-102 — Revision and epistemic entrenchment:** Qualification and scope restriction are available alternatives.

**INV-562-103 — Revision and epistemic entrenchment:** Context partition is preferred when claims are conditionally compatible.

**INV-562-104 — Revision and epistemic entrenchment:** Supersession preserves historical claim versions.

**INV-562-105 — Revision and epistemic entrenchment:** Retraction from current use does not erase archival evidence.

**INV-562-106 — Revision and epistemic entrenchment:** Request-evidence is a valid candidate outcome.

**INV-562-107 — Revision and epistemic entrenchment:** Unresolved is a valid candidate outcome.

**INV-562-108 — Revision and epistemic entrenchment:** Revision criteria are declared before outcome comparison where possible.

**INV-562-109 — Revision and epistemic entrenchment:** Information loss is assessed separately from consistency gain.

**INV-562-110 — Revision and epistemic entrenchment:** Entrenchment is not derived from repetition count.

**INV-562-111 — Revision and epistemic entrenchment:** Entrenchment is not derived from popularity.

**INV-562-112 — Revision and epistemic entrenchment:** Entrenchment is not derived from model confidence alone.

**INV-562-113 — Revision and epistemic entrenchment:** Primary evidence quality contributes to entrenchment assessment.

**INV-562-114 — Revision and epistemic entrenchment:** Independent replication contributes when genuinely independent.

**INV-562-115 — Revision and epistemic entrenchment:** Method transparency and falsifiability are assessed.

**INV-562-116 — Revision and epistemic entrenchment:** Domain applicability limits entrenchment transfer.

**INV-562-117 — Revision and epistemic entrenchment:** High entrenchment does not make a claim unrevisable.

**INV-562-118 — Revision and epistemic entrenchment:** Low entrenchment does not make a claim false.

**INV-562-119 — Revision and epistemic entrenchment:** Revision reversibility is recorded.

**INV-562-120 — Revision and epistemic entrenchment:** Candidate predictions are recorded before verification.

**INV-562-121 — Revision and epistemic entrenchment:** Candidate rejection criteria are explicit.

**INV-562-122 — Revision and epistemic entrenchment:** Dissenting evaluations remain visible.

**INV-562-123 — Revision and epistemic entrenchment:** Accepted revision has accountable owner and authority.

**INV-562-124 — Revision and epistemic entrenchment:** No candidate writes canonical knowledge during evaluation.

**INV-562-125 — Verification and evidence quality:** Verification is matched to claim type.

**INV-562-126 — Verification and evidence quality:** Primary source inspection is preferred over derivative summaries where available.

**INV-562-127 — Verification and evidence quality:** Raw measurement data are retained when permitted.

**INV-562-128 — Verification and evidence quality:** Measurement calibration and protocol are recorded.

**INV-562-129 — Verification and evidence quality:** Independent replication discloses shared data and apparatus.

**INV-562-130 — Verification and evidence quality:** Shared models and generators are disclosed.

**INV-562-131 — Verification and evidence quality:** Shared assumptions are disclosed.

**INV-562-132 — Verification and evidence quality:** A failed verifier is not treated as evidence of correctness.

**INV-562-133 — Verification and evidence quality:** Timeout and unavailable verification remain inconclusive.

**INV-562-134 — Verification and evidence quality:** Evidence against each competing claim is visible.

**INV-562-135 — Verification and evidence quality:** Evidence quality and source reliability are separate dimensions.

**INV-562-136 — Verification and evidence quality:** Evidence recency is evaluated against claim scope.

**INV-562-137 — Verification and evidence quality:** Data leakage is checked in empirical comparisons.

**INV-562-138 — Verification and evidence quality:** Counterexamples are preserved with conditions.

**INV-562-139 — Verification and evidence quality:** Statistical uncertainty is not removed by narrative certainty.

**INV-562-140 — Verification and evidence quality:** Formal proof claims identify axioms and inference rules.

**INV-562-141 — Verification and evidence quality:** A proof in one logic is not transferred to another without justification.

**INV-562-142 — Verification and evidence quality:** Evidence bundles retain negative results.

**INV-562-143 — Verification and evidence quality:** Verification outcomes are versioned.

**INV-562-144 — Verification and evidence quality:** Conflicting verifier outcomes remain visible.

**INV-562-145 — Verification and evidence quality:** No unsupported weighted average hides disagreement.

**INV-562-146 — Verification and evidence quality:** Evidence thresholds reflect consequence of error.

**INV-562-147 — Verification and evidence quality:** Human review is recorded as review, not infallible truth.

**INV-562-148 — Verification and evidence quality:** Verification independence is assessed dimension by dimension.

**INV-562-149 — Verification and evidence quality:** A resolved status requires supporting evidence and rationale.

**INV-562-150 — Propagation, ownership and audit:** Every conflict case has a stable identifier.

**INV-562-151 — Propagation, ownership and audit:** Conflict graph snapshots are versioned.

**INV-562-152 — Propagation, ownership and audit:** Conflict edges contain scope and logic references.

**INV-562-153 — Propagation, ownership and audit:** Changed claims trigger downstream impact analysis.

**INV-562-154 — Propagation, ownership and audit:** Affected conclusions are marked stale until revalidated.

**INV-562-155 — Propagation, ownership and audit:** Unaffected conclusions retain a documented rationale.

**INV-562-156 — Propagation, ownership and audit:** Unknown graph impact remains explicitly unknown.

**INV-562-157 — Propagation, ownership and audit:** Canonical owner is assigned by knowledge domain.

**INV-562-158 — Propagation, ownership and audit:** AL-562 does not directly mutate canonical stores.

**INV-562-159 — Propagation, ownership and audit:** Owner receipt identifies exact proposal version.

**INV-562-160 — Propagation, ownership and audit:** Owner rejection is preserved with rationale.

**INV-562-161 — Propagation, ownership and audit:** Owner silence does not count as acceptance.

**INV-562-162 — Propagation, ownership and audit:** Cross-owner proposals retain independent decisions.

**INV-562-163 — Propagation, ownership and audit:** Learning proposals include tests and rollback plan.

**INV-562-164 — Propagation, ownership and audit:** Policy conflicts route through authority governance.

**INV-562-165 — Propagation, ownership and audit:** External action requires a separate authorization path.

**INV-562-166 — Propagation, ownership and audit:** Read-only views cannot change source claims.

**INV-562-167 — Propagation, ownership and audit:** Audit exports preserve privacy and licence constraints.

**INV-562-168 — Propagation, ownership and audit:** Conflict closure retains unresolved dissent.

**INV-562-169 — Propagation, ownership and audit:** Closed cases can be reopened through linked versions.

**INV-562-170 — Propagation, ownership and audit:** Metrics report denominator and evaluation population.

**INV-562-171 — Propagation, ownership and audit:** False resolution rate is tracked.

**INV-562-172 — Propagation, ownership and audit:** Unresolved conflict age is tracked without forcing closure.

**INV-562-173 — Propagation, ownership and audit:** Architecture changes require approved change control.

**INV-562-174 — Propagation, ownership and audit:** L1 documentation is not runtime enforcement.

**INV-562-175 — Safety, temporal integrity and resource control:** Untrusted input cannot rewrite logic profiles or ownership.

**INV-562-176 — Safety, temporal integrity and resource control:** Adversarial claims cannot self-assign canonical status.

**INV-562-177 — Safety, temporal integrity and resource control:** Simulated claims remain SIMULATED after ingestion.

**INV-562-178 — Safety, temporal integrity and resource control:** Forecasts remain PREDICTED until independently observed.

**INV-562-179 — Safety, temporal integrity and resource control:** Instructions remain normative inputs, not factual observations.

**INV-562-180 — Safety, temporal integrity and resource control:** Expired claims are not current without renewal evidence.

**INV-562-181 — Safety, temporal integrity and resource control:** Future-valid claims are not applied prematurely.

**INV-562-182 — Safety, temporal integrity and resource control:** Timezone and calendar conventions are explicit where material.

**INV-562-183 — Safety, temporal integrity and resource control:** Conflicting policy versions are not silently averaged.

**INV-562-184 — Safety, temporal integrity and resource control:** High-consequence unresolved conflicts are escalated.

**INV-562-185 — Safety, temporal integrity and resource control:** Sensitive data are minimized in conflict reports.

**INV-562-186 — Safety, temporal integrity and resource control:** Access control is checked before exposing evidence.

**INV-562-187 — Safety, temporal integrity and resource control:** Resource budgets bound MIS and hitting-set search.

**INV-562-188 — Safety, temporal integrity and resource control:** Partial enumeration is labelled PARTIAL.

**INV-562-189 — Safety, temporal integrity and resource control:** Timeout never produces a false RESOLVED status.

**INV-562-190 — Safety, temporal integrity and resource control:** Recovery validates graph and claim digests.

**INV-562-191 — Safety, temporal integrity and resource control:** Recovery checks policy and logic versions.

**INV-562-192 — Safety, temporal integrity and resource control:** Recursive conflict analysis has a termination bound.

**INV-562-193 — Safety, temporal integrity and resource control:** Duplicate analysis runs are deduplicated without deleting provenance.

**INV-562-194 — Safety, temporal integrity and resource control:** No automatic deletion of conflict evidence is permitted.

**INV-562-195 — Safety, temporal integrity and resource control:** No automatic self-modification follows conflict closure.

**INV-562-196 — Safety, temporal integrity and resource control:** No external action follows from epistemic resolution alone.

**INV-562-197 — Safety, temporal integrity and resource control:** Stopping rationale preserves residual uncertainty.

**INV-562-198 — Safety, temporal integrity and resource control:** Restart conditions are recorded for deferred cases.

**INV-562-199 — Safety, temporal integrity and resource control:** The system may explicitly conclude that no resolution is currently justified.

**INV-562-200 — Meta-quality and scientific integrity:** Conflict metrics distinguish detection from resolution.

**INV-562-201 — Meta-quality and scientific integrity:** Evaluation datasets separate tuning and held-out assessment.

**INV-562-202 — Meta-quality and scientific integrity:** Ground truth for conflict labels has an explicit adjudication protocol.

**INV-562-203 — Meta-quality and scientific integrity:** Inter-annotator disagreement is preserved.

**INV-562-204 — Meta-quality and scientific integrity:** Domain shift limits metric transfer.

**INV-562-205 — Meta-quality and scientific integrity:** False-conflict and missed-conflict costs are reported separately.

**INV-562-206 — Meta-quality and scientific integrity:** MIS coverage reports search completeness.

**INV-562-207 — Meta-quality and scientific integrity:** Information-loss metrics specify their reference baseline.

**INV-562-208 — Meta-quality and scientific integrity:** Resolution quality is not measured only by closure rate.

**INV-562-209 — Meta-quality and scientific integrity:** Calibration is measured separately for support and refutation.

**INV-562-210 — Meta-quality and scientific integrity:** Source dependence estimates disclose uncertainty.

**INV-562-211 — Meta-quality and scientific integrity:** Every derived metric has reproducible computation lineage.

**INV-562-212 — Meta-quality and scientific integrity:** Benchmark cases include contextually compatible claim pairs.

**INV-562-213 — Meta-quality and scientific integrity:** Benchmark cases include genuine logical contradictions.

**INV-562-214 — Meta-quality and scientific integrity:** Benchmark cases include incomplete evidence cases.

**INV-562-215 — Meta-quality and scientific integrity:** Benchmark cases include ambiguous entity cases.

**INV-562-216 — Meta-quality and scientific integrity:** Benchmark cases include temporal updates.

**INV-562-217 — Meta-quality and scientific integrity:** Benchmark cases include modal and normative distinctions.

**INV-562-218 — Meta-quality and scientific integrity:** Regression checks preserve previously correct distinctions.

**INV-562-219 — Meta-quality and scientific integrity:** Adversarial tests include forged provenance.

**INV-562-220 — Meta-quality and scientific integrity:** Adversarial tests include copied-source amplification.

**INV-562-221 — Meta-quality and scientific integrity:** Adversarial tests include scope-stripping normalization.

**INV-562-222 — Meta-quality and scientific integrity:** Adversarial tests include explosion-triggering inconsistent inputs.

**INV-562-223 — Meta-quality and scientific integrity:** All test results require execution evidence before PASS.

**INV-562-224 — Meta-quality and scientific integrity:** Scientific sources are references, not proof that implementation works.

**V562_CLAIM_LINEAGE — claim versions, occurrences, original expressions and provenance**

**V562_CONTRADICTION_SIGNAL_QUEUE — candidate conflict signals, severity, scope and triage state**

**V562_CONFLICT_SETS — claim groups, formalization, logic profile and conflict status**

**V562_CONTEXT_ALIGNMENT — entity, predicate, time, domain, modality, units and definition checks**

**V562_FOUR_VALUED_EVIDENCE — support/refutation profile and evidence lineage**

**V562_MIS_EXPLANATIONS — minimal inconsistent subsets, assumptions and search completeness**

**V562_MCS_CANDIDATES — minimal correction sets, culprit candidates and impact estimates**

**V562_CONFLICT_GRAPH — typed claim/source/context/evidence/revision graph**

**V562_DIAGNOSIS_BRANCHES — alternative causes and supporting/contradicting evidence**

**V562_ENTRENCHMENT_PROFILE — evidence quality, replication, scope and revision resistance**

**V562_REVISION_CANDIDATES — retain/qualify/partition/supersede/retract/defer alternatives**

**V562_VERIFICATION_MATRIX — evidence checks, source dependencies and outcomes**

**V562_DOWNSTREAM_CONSISTENCY — stale, invalidated, unaffected and revalidated descendants**

**V562_OWNER_HANDOFFS — canonical owners, proposal receipts and dispositions**

**V562_UNRESOLVED_CONFLICT_AUDIT — open disputes, dissent, residual uncertainty and reopening criteria**


## Additional invariants — governance and interoperability

**INV-562-225 — Operational governance:** Conflict resolution does not grant permission to execute a real-world action.

**INV-562-226 — Operational governance:** A canonical owner cannot approve a change outside the owner's declared domain.

**INV-562-227 — Operational governance:** Cross-domain claims retain separate owner decisions and scopes.

**INV-562-228 — Operational governance:** Conflicting authority records are escalated rather than averaged.

**INV-562-229 — Operational governance:** A policy update creates a new effective-time version.

**INV-562-230 — Operational governance:** A historical policy remains available for audit after supersession.

**INV-562-231 — Operational governance:** Emergency containment is recorded separately from epistemic resolution.

**INV-562-232 — Operational governance:** A conflict case cannot authorize destructive deletion of source records.

**INV-562-233 — Operational governance:** Owner review records both decision and decision rationale.

**INV-562-234 — Operational governance:** Delegated authority includes its scope and expiry.

**INV-562-235 — Operational governance:** A revoked authority cannot approve a later revision.

**INV-562-236 — Operational governance:** A resolution proposal cannot alter its own approval criteria.

**INV-562-237 — Operational governance:** External reviewers receive only evidence permitted by access policy.

**INV-562-238 — Epistemic lifecycle and interoperability:** Claim translation between logic profiles records semantic loss or non-equivalence.

**INV-562-239 — Epistemic lifecycle and interoperability:** A consistency profile identifies its exact claim-set snapshot.

**INV-562-240 — Epistemic lifecycle and interoperability:** Partial consistency checks never imply global consistency.

**INV-562-241 — Epistemic lifecycle and interoperability:** Consistency results state the domain and query scope checked.

**INV-562-242 — Epistemic lifecycle and interoperability:** A new claim invalidates only profiles whose dependencies include it.

**INV-562-243 — Epistemic lifecycle and interoperability:** A profile with missing dependencies is marked incomplete.

**INV-562-244 — Epistemic lifecycle and interoperability:** A claim may be supported in one context and refuted in another.

**INV-562-245 — Epistemic lifecycle and interoperability:** Conflicting epistemic statuses are not collapsed into a single scalar.

**INV-562-246 — Epistemic lifecycle and interoperability:** A superseded claim remains queryable as historical knowledge.

**INV-562-247 — Epistemic lifecycle and interoperability:** An unresolved claim is excluded from unsupported definitive summaries.

**INV-562-248 — Epistemic lifecycle and interoperability:** A summary preserves material dissent and uncertainty.

**INV-562-249 — Epistemic lifecycle and interoperability:** A claim's confidence is not copied unchanged after scope modification.

**INV-562-250 — Epistemic lifecycle and interoperability:** A reopened case links to the prior closure and new evidence.

