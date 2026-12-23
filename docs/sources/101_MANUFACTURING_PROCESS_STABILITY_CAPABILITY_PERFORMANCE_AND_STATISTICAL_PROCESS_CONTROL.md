# Research 101 — Manufacturing Process Stability, Capability, Performance & Statistical Process Control

**Purpose:** research grounding for AL-AR04-402.  
**Status:** curated public references; not a licensed normative standards copy, legal opinion or certification.

## 1. NIST/SEMATECH Engineering Statistics Handbook — What is Process Capability?
- https://www.itl.nist.gov/div898/handbook/pmc/section1/pmc16.htm
- Chapter 6 overview: https://www.nist.gov/publications/nistsematech-engineering-statistics-handbook-chapter-6-process-or-product-monitoring
- Topics: process capability, specification limits, Cp/Cpk/Cpm, in-control process, distribution assumptions, sample estimation and non-normal data.

NIST frames capability as a comparison between the output of an in-control process and specification limits. The handbook explains common capability indices and their assumptions. It notes that the conventional Cp/Cpk family relies on normality assumptions and discusses alternatives when data are non-normal.

**AL-402 implication:** a capability index cannot be interpreted without the process stability/model, characteristic, specification, data window and assumptions. A numerically computed index does not prove that the selected model is appropriate.

## 2. NIST/SEMATECH Engineering Statistics Handbook — Assessing Process Stability
- https://www.itl.nist.gov/div898/handbook/ppc/section4/ppc45.htm
- Chapter 3: https://www.itl.nist.gov/div898/handbook/ppc/ppc.htm

The handbook discusses process characterization and stability over time, including the use of plots/control charts to identify process behavior. A stable process is treated as having consistent behavior over the assessed period; stability is not the same as conformance to product specifications.

**AL-402 implication:** passing inspection or observing no out-of-specification values does not establish statistical stability. Stability evidence must be time-ordered and scoped to the process regime.

## 3. ISO 22514-1:2014 — General principles and concepts
- Official ISO page: https://www.iso.org/standard/64135.html
- Edition 2, published 2014-06; ISO page reports reviewed and confirmed in 2024.
- Scope: general principles and concepts for process capability and performance in manufacturing/process management.

**AL-402 implication:** process capability/performance studies need explicit application context and appropriate criteria.

## 4. ISO 22514-2:2026 — Time-dependent process models
- Official ISO page: https://www.iso.org/standard/88883.html
- Edition 3, 2026-02.
- Scope: statistics for estimating capability/performance of processes, particularly when a process does not remain in statistical control; continuous characteristics and multiple process distribution types are addressed.

**AL-402 implication:** non-stable/time-dependent process data do not justify pretending the process is stable. A method specifically intended for the observed process model is required, with its own scope and assumptions.

## 5. ISO 22514-5:2019 — Attribute characteristics
- Official ISO page: https://www.iso.org/standard/52963.html
- Scope: process capability and performance indices for attribute characteristics.

**AL-402 implication:** continuous-variable indices cannot be transferred to pass/fail, count or attribute data without an appropriate method.

## 6. ISO 22514-6:2013 — Multivariate normal characteristics
- Official ISO page: https://www.iso.org/standard/52962.html
- Scope: capability/performance statistics where a family of related quantities must be considered together; methods largely designed for bivariate normal quantities.

**AL-402 implication:** marginal univariate indices do not automatically establish joint conformity when characteristics are correlated.

## 7. ISO 22514-7:2021 — Capability of measurement processes
- ISO Online Browsing Platform: https://www.iso.org/obp/ui/?_escaped_fragment_=iso:std:iso:22514:-7:ed-2:v1:en
- Scope: capability of a measurement process. The introduction describes measurement-process capability in terms of statistical properties of results from a predictable measurement process.

**AL-402 implication:** measurement-process capability and manufacturing-process capability are separate objects. The former supports, but does not replace, manufacturing process assessment.

## 8. ISO 22514-8:2014 — Machine performance of a multi-state production process
- Official ISO page: https://www.iso.org/standard/61630.html
- Scope: short-term capability/machine performance for a production tool in a multi-state process.

**AL-402 implication:** a machine performance study is not automatically a study of the full manufacturing route, suppliers, material variation, shifts and downstream operations.

## 9. ISO/TR 22514-9:2023 — Geometrical specifications
- Official ISO page: https://www.iso.org/standard/69643.html
- Scope: process capability statistics for characteristics defined by geometrical specifications.

**AL-402 implication:** geometric product specifications may require methods beyond a simple scalar two-sided normal tolerance index.

## 10. Conceptual distinctions

- Control limits describe statistical behavior of a process; specification limits describe requirements for product/characteristic values.
- Stability is about consistency over time; capability compares a suitably modeled process with specification limits.
- Cp/Cpk and Pp/Ppk use different variation concepts and are not synonyms.
- Within-subgroup and overall variation answer different questions.
- Process capability is conditional on process scope, population, time window, sampling, measurement system and model assumptions.
- Machine performance, measurement-process capability, attribute capability, multivariate capability and geometric capability are distinct contexts.
- A signal identifies behavior warranting investigation; it does not prove a specific physical cause.
- No signal does not prove that no change occurred.
- Process capability does not itself authorize product release or reduced inspection.

## 11. Not established by these sources

The sources do not establish:
- a universal minimum sample size for every process, index and sampling design;
- a universal Cpk threshold suitable for every product, customer or risk context;
- that normality can be assumed for every manufacturing process;
- that a stable process is necessarily capable or that a capable estimate implies future stability;
- that control charts identify the physical cause of every signal;
- that a capability index grants regulatory/customer approval;
- that AL-402 may calculate indices, control a machine or authorize production.

## 12. Open research questions

1. How should process capability be represented for hybrid discrete-continuous production systems?
2. How should capability estimates account for measurement uncertainty and correlated multi-sensor measurements without double-counting variation?
3. How should nonstationary process models connect to process epochs and controlled change records?
4. How should multi-cavity/multi-machine production be pooled or stratified under partial sharing of common causes?
5. How should capability and conformity claims be reconciled when sorting/rework changes the observed output distribution?
6. How should a process-level causal improvement claim be linked to mechanism evidence without treating statistical correlation as causation?
