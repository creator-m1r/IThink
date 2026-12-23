# Research 40 — Request Fulfillment, Task Success & Dialogue-State Evaluation

**Consumer:** AL-AR04-341  
**Purpose:** ground a read-only audit that checks whether explicit user requirements survive task decomposition, execution and response delivery.  
**Evidence class:** peer-reviewed surveys, benchmark papers and dataset documentation.  
**Transfer boundary:** dialogue-system evaluation concepts inform IThink's audit design; they do not prove that benchmark scores measure general intelligence or that a user request can always be reduced to slots.

## 1. Research sources

### R40.01 — Evaluation must be tied to the system's intended function

**Source:** Deriu, J., Rodrigo, A., Otegi, A., Echegoyen, G., Rosset, S., Agirre, E., & Cieliebak, M. (2021). “Survey on evaluation methods for dialogue systems.” *Artificial Intelligence Review*, 54, 755–810. DOI: https://doi.org/10.1007/s10462-020-09866-x  
Open full text: https://pmc.ncbi.nlm.nih.gov/articles/PMC7817575/

**Finding:** The survey distinguishes task-oriented dialogue, conversational agents and interactive question answering. It explains that evaluation should be appropriate to the system's function. For task-oriented dialogue, task-success is tied to both constraints that define the target and requested information that the user expects to receive. Dialogue efficiency is a separate dimension. The authors also emphasize repeatability and explainability of evaluation methods and note that automated evaluation does not remove the need for human evaluation in all settings.

**Engineering implication:** AL-341 must not equate fluent response, low turn count or a completed internal plan with task success. It must compare the original constraints and requested outputs against the actual result and what was delivered.

**Limit:** the survey covers dialogue systems and does not provide a universal fulfillment metric for open-ended engineering, scientific or creative requests.

### R40.02 — Multi-domain dialogue state and schema-guided requests

**Source:** Rastogi, A., Zang, X., Sunkara, S., Gupta, R., & Khaitan, P. (2020). “Towards Scalable Multi-Domain Conversational Agents: The Schema-Guided Dialogue Dataset.” *Proceedings of the AAAI Conference on Artificial Intelligence*, 34(05), 8689–8696. Preprint: https://arxiv.org/abs/1909.05855.  
Dataset/schema documentation: https://github.com/google-research-datasets/dstc8-schema-guided-dialogue

**Finding:** Schema-Guided Dialogue provides multi-domain conversations with service intents, requested slots and slot values. The task representation tracks active intent, requested information and constraints; the benchmark reports intent accuracy, requested-slot F1 and joint goal accuracy.

**Engineering implication:** an interaction may contain several simultaneous task domains and distinct information requirements. AL-341 should preserve multi-part obligations and distinguish user-supplied constraints from requested outputs.

**Limit:** a slot schema is a useful representation for structured tasks, but it is not sufficient for arbitrary natural-language instructions, nuanced constraints, creative work or implicit discourse meaning.

### R40.03 — Robustness and end-to-end task-oriented dialogue evaluation

**Source:** Zang, X., Rastogi, A., Sunkara, S., Gupta, R., Zhang, J., & Chen, J. (2021). “RADDLE: An Evaluation Benchmark and Analysis Platform for Robust Task-oriented Dialog Systems.” *Proceedings of the 59th Annual Meeting of the Association for Computational Linguistics*, 4418–4429.  
https://aclanthology.org/2021.acl-long.341/

**Finding:** RADDLE studies robust task-oriented dialogue systems and includes dialogue state tracking and end-to-end modelling. Its task-state framing makes it possible to inspect whether a system has correctly recovered the user's goal and constraints rather than evaluating only surface wording.

**Engineering implication:** test cases should include noisy, incomplete, ambiguous and adversarially perturbed requests, and should separately report requirement extraction errors and end-to-end fulfillment errors.

**Limit:** a benchmark's task definitions and perturbations cover only a subset of real-world requests. Benchmark success is not proof of universal instruction understanding.

### R40.04 — Long-horizon goal lifecycle and dependency-sensitive completion

**Source:** Zhang, Y., Nayveri, H., Khaziev, R., Yilmaz, E., Tur, G., Hakkani-Tür, D., & Thadakamalla, H. P. (2026). “ATOD: An Evaluation Framework and Benchmark for Agentic Task-Oriented Dialogue Systems.” *Proceedings of AACL 2026*, long papers.  
https://aclanthology.org/2026.aacl-long.109/

**Finding:** ATOD introduces synthetic dialogue trajectories annotated for concurrent goals, dependencies and long-horizon state, with evaluation of dependency-sensitive completion, memory recall and proactivity. The paper's central concern is recovering goal lifecycle information from dialogue trajectories.

**Engineering implication:** a request can contain dependent and concurrent obligations; a task may be partially complete even when one branch is done. Evaluation should represent dependency closure and distinguish completion from unresolved work.

**Limit:** the benchmark uses synthetic dialogues and a bounded annotation scheme. It is an emerging evaluation resource, not a validated general-purpose measure of agentic competence or human-like cognition.

## 2. Cross-source synthesis

1. Evaluation criteria must reflect the user's actual requested outcome, not a generic notion of response quality.
2. Constraints and requested outputs are different: one limits acceptable solutions, the other describes what information/artifact must be returned.
3. Multi-domain and multi-part requests require preserving several concurrent obligations.
4. Goal completion and response delivery are separate events.
5. Execution success, postcondition verification and user-facing disclosure are separate.
6. A missing required output is not repaired by adding unrelated useful content.
7. Dialogue efficiency is not a substitute for correctness or completeness.
8. Automated task-success measures need bounded definitions and should not be overgeneralized.
9. Unclear, conflicting or impossible obligations must remain explicitly unresolved, clarified, declined or blocked.
10. The audit must preserve an evidence path for every fulfillment verdict.

## 3. Distinctions AL-341 must preserve

| Distinction | Correct treatment | Invalid shortcut |
|---|---|---|
| Request constraint vs requested output | Constraint limits acceptable result; requested output is deliverable | Merge into generic intent |
| Explicit vs inferred requirement | Explicit wording vs owner-generated hypothesis | Treat inference as user instruction |
| Goal vs task | Desired outcome vs operational work | Completed subtask means goal complete |
| Plan complete vs execution complete | Plan has no pending nodes vs action actually ran | Plan closure means action happened |
| Execution vs verification | Operation occurred vs postcondition checked | Tool returned success means goal achieved |
| Delivered vs accepted | Response/artifact delivered vs user accepted it | No complaint means acceptance |
| Partial vs complete | Mandatory obligations individually classified | Average coverage hides missing requirement |
| Declined vs blocked | Policy/authority refusal vs inability/dependency failure | Same generic failure |
| Deferred vs forgotten | Explicitly pending with owner/time condition vs omitted | Pending disappears |
| Not applicable vs unknown | Reasoned inapplicability vs unavailable information | Missing field defaults to N/A |
| Attempted vs completed | Action initiated vs confirmed outcome | Attempt = completion |
| Useful extra vs required item | Additional help cannot replace requested item | Relevance = fulfillment |

## 4. Design limits and safeguards

- AL-341 consumes canonical owner outputs; it does not independently reinterpret the user's intention or create GoalRecords.
- Natural-language requests cannot always be reduced to slot-value pairs. Structured obligation extraction must preserve links to exact source spans and the originating owner interpretation.
- Implicit obligations remain hypotheses unless a canonical owner confirms their status.
- A numeric coverage score may not hide a single mandatory unfulfilled constraint.
- User satisfaction is useful feedback but does not prove objective task completion.
- A successful handoff receipt does not prove the downstream result satisfies the original goal.
- The audit is bounded by the user utterances, conversation state, owner artifacts, execution receipts and response segments actually inspected.

## 5. References

- Deriu et al. (2021): https://doi.org/10.1007/s10462-020-09866-x
- Rastogi et al. (2020): https://arxiv.org/abs/1909.05855
- Schema-Guided Dialogue dataset: https://github.com/google-research-datasets/dstc8-schema-guided-dialogue
- RADDLE (ACL 2021): https://aclanthology.org/2021.acl-long.341/
- ATOD (AACL 2026): https://aclanthology.org/2026.aacl-long.109/
