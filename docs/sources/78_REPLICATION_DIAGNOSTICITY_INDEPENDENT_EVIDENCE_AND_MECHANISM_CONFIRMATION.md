# Research 78 — Replication Diagnosticity, Independent Evidence & Mechanism Confirmation Boundaries

**Research ID:** 78  
**Related architecture:** AL-AR04-379  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How should IThink distinguish computational reproducibility, same-data robustness, independent replication, theory-guided replication and generalizability testing? What makes a study diagnostic of a prior claim? How should evidence dependence and the boundary between replicating a phenomenon and confirming its mechanism be represented?

## 2. National Academies (2019): reproducibility and replicability

National Academies of Sciences, Engineering, and Medicine. **Reproducibility and Replicability in Science.** Washington, DC: The National Academies Press, 2019. DOI: 10.17226/25303.  
https://nap.nationalacademies.org/catalog/25303/reproducibility-and-replicability-in-science

The report distinguishes computational reproducibility—consistent results using the same input data, computational steps, methods, code and conditions—from replicability—consistent results across studies addressing the same scientific question, each with its own data. It also distinguishes generalizability to other contexts or populations.

The report cautions that a successful replication does not guarantee that the original result was correct, and a single failed replication does not conclusively refute a claim. Replication comparisons require attention to uncertainty and the similarity of result distributions; matching significance thresholds alone is restrictive and unreliable. Replication criteria vary by field and study design.

**Engineering transfer:** a second execution over the same observations is not new-data replication. A new-data study needs its own acquisition and provenance identity. A failed attempt must be classified by design quality, uncertainty, context and possible boundary conditions, not automatically treated as falsification.

**Boundary:** the report's definitions are adopted for its stated synthesis and should not be imposed as universal terminology where a discipline explicitly uses other definitions. IThink must preserve the operational definition used by each study and map it transparently.

## 3. Nosek & Errington (2020): what is replication?

Nosek, B. A., & Errington, T. M. (2020). **What is replication?** *PLOS Biology*, 18(3), e3000691. DOI: 10.1371/journal.pbio.3000691.  
https://journals.plos.org/plosbiology/article?id=10.1371/journal.pbio.3000691

The authors argue that replication should be defined by diagnosticity with respect to a prior claim, rather than by procedural repetition alone. A study qualifies as a replication when outcomes consistent with the prior claim would increase confidence and outcomes inconsistent with it would decrease confidence. Replication is therefore a theoretical commitment about how all possible outcomes will be interpreted.

They warn that post-outcome decisions to call favorable studies replications while dismissing unfavorable studies as non-replications can enable motivated reinterpretation. Replication studies inevitably differ in units, treatments, outcomes and settings. Close procedural repetition can be useful when the theory is immature because it limits uncertainty about which conditions matter, but procedure alone is not the definition.

**Engineering transfer:** pin the prior claim, predicted outcomes and their evidential implications before outcome exposure. Keep both favorable and unfavorable attempts linked to the claim. Preserve direct/close and conceptual/theory-guided labels as descriptive attributes, not verdicts of diagnosticity.

**Boundary:** this is a conceptual perspective, not a universal statistical test. It was commissioned and not externally peer reviewed, as stated in the article. Its diagnosticity criterion informs the architecture but does not replace domain-specific experimental standards.

## 4. Preregistration is not a guarantee

van den Akker, O. R., van Assen, M. A. L. M., Bakker, M., Elsherif, M., Wong, T. K., & Wicherts, J. M. (2024). **Preregistration in practice: A comparison of preregistered and non-preregistered studies in psychology.** *Behavior Research Methods*, 56, 5424–5433. DOI: 10.3758/s13428-023-02277-0.  
https://pubmed.ncbi.nlm.nih.gov/37950113/

The comparison of 193 preregistered studies with 193 related non-preregistered studies did not find robust evidence in that sample that preregistration reduced positive results, effect sizes or statistical errors. Preregistered studies more often contained power analyses and typically had larger samples. The authors did not find robust evidence that preregistration prevented p-hacking and HARKing.

**Engineering transfer:** preregistration is a provenance and precommitment artifact, not proof of unbiased analysis. AL-379 consumes AL-363's protocol history and checks detail, outcome exposure and deviations; it must not assign a blanket quality bonus to the mere presence of a registration.

**Boundary:** findings concern the studied psychology sample and should not be generalized to all disciplines or all preregistration regimes.

## 5. Pre-analysis plans and selective reporting

Brodeur, A., Cook, N. M., Hartley, J. S., & Heyes, A. (2024). **Do Pre-Registration and Pre-Analysis Plans Reduce p-Hacking and Publication Bias? Evidence from 15,992 Test Statistics and Suggestions for Improvement.** Institute for Replication Discussion Paper 101.  
https://www.rwi-essen.de/fileadmin/user_upload/RWI/Publikationen/I4R_Discussion_Paper_Series/101_I4R_Brodeur_Cook_Heyes_Hartley.pdf

The paper studies test statistics from RCT studies in leading economics journals. It reports that preregistration often lacked a sufficiently detailed pre-analysis plan to meaningfully constrain post-data decisions; when accompanied by a pre-analysis plan, patterns were consistent with reduced p-hacking and publication bias in the studied context.

**Engineering transfer:** distinguish a timestamped registration from a sufficiently detailed analysis commitment. Preserve what was specified, what was left open, and which decisions occurred after data access.

**Boundary:** this is a specific empirical context, not a universal causal estimate of preregistration effects.

## 6. Selection within and across studies in meta-analysis

**P-hacking in meta-analyses: A formalization and new meta-analytic methods.** *Research Synthesis Methods*, 2024. DOI: 10.1002/jrsm.1701.  
https://onlinelibrary.wiley.com/doi/full/10.1002/jrsm.1701

The paper formalizes selection across studies (such as preferential publication of affirmative findings) and selection within studies (researcher choices that select favorable estimates). It explains why methods addressing publication selection alone can remain compromised when the published primary-study estimates are themselves selected.

**Engineering transfer:** do not assume that a set of published estimates is an unbiased representation of all attempts. Preserve known study families, unreported attempts, outcome classes and within-study analytic selection receipts. AL-379 audits completeness and lineage; AL-054 remains the synthesis/dependence owner.

**Boundary:** the paper develops methods for specified meta-analytic settings; it does not provide a universal correction for every form of selective reporting.

## 7. Analytic multiverse and researcher degrees of freedom

Del Giudice, M., & Gangestad, S. W. (2021). **A Traveler’s Guide to the Multiverse: Promises, Pitfalls, and a Framework for the Evaluation of Analytic Decisions.** *Advances in Methods and Practices in Psychological Science*, 4(1). DOI: 10.1177/2515245920954925.  
https://www.psychologicalscience.org/journals/ampps/2515245920954925/

The authors explain that alternative analytic specifications are not automatically equivalent. Measurement, effect and power/precision nonequivalence must be considered; multiverse analyses can mislead when arbitrary and principled alternatives are mixed.

**Engineering transfer:** same-data robustness analyses should preserve the justification and identity of each analytic universe. They can reveal sensitivity, but they are not independent replications and do not replace theory.

## 8. Replication versus evidence accumulation

**The logical structure of experiments lays the foundation for a theory of reproducibility.** (2023).  
https://pmc.ncbi.nlm.nih.gov/articles/PMC10014247/

The work distinguishes reproducibility of a specific result from meta-analytic estimation of an underlying effect and from robustness to alternative specifications. These are related but not interchangeable targets.

**Engineering transfer:** never convert the number of repeated computations, alternative analyses or published reports into an unqualified count of independent confirmations. Evidence accumulation must be based on the canonical evidence synthesis and dependence owners, with the exact target quantity preserved.

**Boundary:** conceptual distinctions do not supply a universal aggregation formula.

## 9. Engineering synthesis for IThink

The research supports the following distinctions and safeguards:

1. Same-data computational replay, same-data robustness and new-data replication are separate evidence classes.
2. Replication is claim-relative and diagnostic; a study must confront the prior claim rather than merely resemble the original procedure.
3. Both favorable and unfavorable outcomes must retain their declared evidential consequences.
4. A successful replication does not certify the original study; one failure does not automatically refute the claim.
5. New-data identity must be demonstrated through acquisition and unit provenance, not inferred from filenames, publications or lab names.
6. Dependence is multidimensional: samples, cohorts, acquisition, site, personnel, measurement, instruments, code, models, assumptions and publication families.
7. Missing dependence evidence remains UNKNOWN.
8. Preregistration is not a guarantee; detailed analysis plans, outcome exposure and deviations matter.
9. A replicated empirical endpoint does not by itself confirm the causal mechanism that allegedly produced it.
10. Mechanism confirmation requires discriminating evidence among mechanism alternatives, using canonical causal/scientific owners.
11. Meta-analysis and evidence pooling remain with AL-054; AL-379 only audits replication-specific identity, diagnosticity, dependence and claim-scope.
12. Generalization beyond tested units, treatments, outcomes, settings and times requires an explicit warrant.

## 10. Mapping to IThink owners

- AL-054: evidence synthesis and source dependence.
- AL-050/074/182: provenance, data identity, raw-data integrity and event history.
- AL-181: falsifiability and experimental protocol audit.
- AL-137: scientific hypotheses, experiments and theory revision.
- AL-363: research episode continuity, preregistration, amendments, outcome exposure and belief maintenance.
- AL-347: claim-to-evidence traceability and assurance arguments.
- AL-345: correlated failure and triangulation.
- AL-376: challenge diversity, evaluator independence and residual ignorance.
- AL-377: independent validation of diagnosis/revision.
- AL-378: causal query and counterfactual semantic equivalence.
- AL-218/352: validated consolidation and fidelity.
- AL-131/330: belief revision and governed commit.

## 11. Primary references

1. National Academies (2019): https://doi.org/10.17226/25303
2. Nosek & Errington (2020): https://doi.org/10.1371/journal.pbio.3000691
3. van den Akker et al. (2024): https://doi.org/10.3758/s13428-023-02277-0
4. Brodeur et al. (2024): https://www.rwi-essen.de/fileadmin/user_upload/RWI/Publikationen/I4R_Discussion_Paper_Series/101_I4R_Brodeur_Cook_Heyes_Hartley.pdf
5. P-hacking in meta-analyses (2024): https://doi.org/10.1002/jrsm.1701
6. Del Giudice & Gangestad (2021): https://doi.org/10.1177/2515245920954925
7. The logical structure of experiments (2023): https://pmc.ncbi.nlm.nih.gov/articles/PMC10014247/

These sources motivate the engineering requirements. They do not validate AL-379 or imply a universal replication standard across all disciplines.
