# Research 235 — Software Artifact Change Control, Source Provenance and Build Integrity

**Date:** 2026-12-23  
**Supports:** AL-AR04-083-SW — Software Artifact Change Control Profile  
**Evidence type:** standards, government guidance and primary platform documentation  
**Purpose:** ground source revision identity, secure development, technical change controls, source/build provenance, software inventory, review and release evidence.  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Research question

Which established engineering practices can support a verifiable lifecycle for changes to IThink source code, architecture, schemas, dependencies, build artifacts and releases, while keeping source authorship, review, approval, merge, build, release, deployment and rollback as separate claims?

The research is intentionally about evidence and control boundaries. It does not claim that IThink conforms to a standard, has achieved any SLSA level, or has implemented a secure software supply chain.

## 2. Sources

### R235-01 — NIST SP 800-218, Secure Software Development Framework (SSDF) Version 1.1

- Publisher: National Institute of Standards and Technology.
- Publication: February 2022, final.
- URL: https://csrc.nist.gov/pubs/sp/800/218/final
- Related overview: https://csrc.nist.gov/Projects/ssdf
- Relevance: secure development practices can be integrated into different SDLC models; software security includes development processes, configuration and risk practices, not only code scanning.
- Use in AL083-SW: source and dependency management, secure development lifecycle, review, vulnerability handling, verification and release controls.
- Limitation: SSDF is guidance, not a certificate of software safety or proof that a particular project has implemented the practices.

### R235-02 — NIST SP 800-218A, Secure Software Development Practices for Generative AI and Dual-Use Foundation Models: An SSDF Community Profile

- Publisher: NIST.
- Publication: July 26, 2024, final.
- URL: https://csrc.nist.gov/pubs/sp/800/218/a/final
- DOI: https://doi.org/10.6028/NIST.SP.800-218A
- Relevance: supplements SSDF 1.1 with AI-specific secure development practices for AI model development and AI systems that use models.
- Use in AL083-SW: explicit treatment of AI-assisted development, model/data provenance, model-specific security considerations and the need to preserve the normal software lifecycle controls when AI is involved.
- Limitation: the profile supplements SP 800-218; it does not make an AI-generated patch correct, safe or authorized.

### R235-03 — NIST SP 800-218 Rev. 1, SSDF Version 1.2 (Draft)

- Publisher: NIST.
- Publication status: Initial Public Draft, December 17, 2025.
- URL: https://csrc.nist.gov/Projects/ssdf/publications
- Relevance: current draft direction for future secure software development guidance.
- Use in AL083-SW: monitor for future revision and review changes before updating normative references.
- Limitation: explicitly a draft as of this research date. It is not treated as a final standard or as a binding acceptance criterion.

### R235-04 — SLSA v1.2, Source Track: Requirements for Producing Source

- Publisher: OpenSSF / SLSA.
- Status: Approved.
- URL: https://slsa.dev/spec/v1.2/source-requirements
- Related source verification: https://slsa.dev/spec/v1.2/verifying-source
- Related source-system assessment: https://slsa.dev/spec/v1.2/assessing-source-systems
- Relevance: defines source revision, repository, branch, proposed change, source control system, source provenance, authenticated roles and technical control levels. It distinguishes version control, preserved history/provenance, continuous technical controls and two-party review.
- Use in AL083-SW: exact repository and revision identity; branch history continuity; controls over protected branches/tags; actor attribution; contemporaneous source provenance; independent review; source verification.
- Limitation: SLSA source levels can be claimed only when the exact controls and continuity are actually configured and evidenced. The existence of Git commits or a PR does not establish a source level. This research does not assign an SLSA level to IThink.

### R235-05 — SLSA v1.2, Build Track: Requirements and Provenance

- Publisher: OpenSSF / SLSA.
- Build requirements: https://slsa.dev/spec/v1.2/build-requirements
- Provenance: https://slsa.dev/spec/v1.2/provenance
- Track overview: https://slsa.dev/spec/v1.2/tracks
- Relevance: build provenance identifies the builder, build process, inputs/dependencies and output artifact digests. Completeness, authenticity and resistance to tampering are distinct properties.
- Use in AL083-SW: bind a release artifact to exact source revision, build definition, builder identity, toolchain, dependencies, external parameters and output digest.
- Limitation: a provenance document may have different assurance strength depending on the build platform and level. A self-authored JSON manifest or hash alone is not a trusted attestation.

### R235-06 — GitHub Docs: About Protected Branches

- Publisher: GitHub.
- URL: https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-protected-branches/about-protected-branches
- Relevance: branch protection can restrict deletion and force pushes and require specified conditions for changes to important branches.
- Use in AL083-SW: identify the difference between normative review requirements and technical source-control enforcement.
- Limitation: documentation describes available platform behavior, not the actual settings of IThink. Current repository metadata reported main protected=false at audit time; no settings were changed by this research.

### R235-07 — GitHub Docs: Available Rules for Rulesets

- Publisher: GitHub.
- URL: https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-rulesets/available-rules-for-rulesets
- Relevance: rulesets can enforce selected repository/branch/tag policies, including signed-commit requirements and other rules.
- Use in AL083-SW: enumerate enforcement controls as observable configuration and require a fresh read of settings for each assurance claim.
- Limitation: available rules do not imply that a repository has enabled them. The repository rulesets endpoint returned an empty list in this audit; no ruleset was created or changed.

### R235-08 — ECMA-424, CycloneDX Bill of Materials Specification, 2nd Edition / CycloneDX 1.7

- Publisher: Ecma International, Technical Committee 54.
- Publication: December 2025.
- Standard page: https://ecma-international.org/publications-and-standards/standards/ecma-424/
- Specification: https://tc54.org/ecma424/
- Relevance: structured inventory of software/hardware components, services, dependencies, vulnerabilities, cryptographic artifacts, AI models, licensing and attestations.
- Use in AL083-SW: candidate SBOM representation for release and dependency transparency.
- Limitation: generating a BOM does not prove that the inventory is complete or that components are safe; completeness and generation provenance must be assessed separately.

### R235-09 — SPDX Specification 3.0.1

- Publisher: SPDX Project / Linux Foundation.
- Specification: https://spdx.dev/wp-content/uploads/sites/31/2024/12/SPDX-3.0.1-1.pdf
- Online specification: https://spdx.github.io/spdx-spec/v3.0/
- Relevance: machine-readable bill-of-materials data model covering packages, files, snippets, build information, AI models, datasets, creator/supplier/distributor identity, provenance, integrity, licenses, copyright, vulnerabilities and relationships.
- Use in AL083-SW: alternative or complementary representation for software composition, licensing and provenance.
- Limitation: selecting SPDX does not create an inventory pipeline or verify its contents. A project must specify its serialization, profile, generation tool and validation evidence.

## 3. Cross-source synthesis

1. **Source revision and build artifact are different objects.** Source provenance explains how a revision came to exist; build provenance explains how an output artifact was produced from inputs.
2. **Version control is necessary but not sufficient.** A repository commit provides a revision identifier and history, but does not by itself prove authorized review, protected-branch enforcement, trusted authorship or release provenance.
3. **Policy text and technical enforcement are different evidence classes.** A documented rule is normative evidence; branch protection/rulesets and source-control attestations are evidence of enforcement. Neither should be substituted for the other.
4. **Review and approval are distinct.** A technical reviewer assesses a candidate. An authorized owner decides whether the exact candidate may proceed. The approval must be bound to the exact source revision and target scope.
5. **Build provenance is not a correctness proof.** It establishes or supports where/how an artifact was built, not whether the program meets its requirements.
6. **SBOM is inventory evidence, not a safety verdict.** Component identities, versions, licenses, vulnerabilities and relationships must be preserved; unknown or incomplete inventory remains explicit.
7. **AI-assisted software development needs provenance and normal controls.** Model/tool contribution should be disclosed where known, but AI involvement neither grants nor removes human responsibility and does not replace testing or independent review.
8. **Control continuity matters.** A policy or branch protection rule must be observed across the relevant history before claiming that every revision was produced under it.
9. **Release, deployment and rollback are separate lifecycle events.** A sealed package is not proof of installation; an installation is not acceptance; a rollback plan is not a verified recovery.
10. **Standards do not certify IThink.** They supply vocabulary, control patterns and evidence requirements. IThink must establish its own implementation, owner authority, operational scope and independent validation.

## 4. Design consequences for IThink

- Keep AL-083 as the single change-governance owner. Add software-specific source/build/release obligations as an AL-083 profile, not a new independent AL owner.
- Bind every software package to one parent ChangeRecord and immutable source revisions.
- Keep source provenance, build provenance, review, approval, release, deployment and recovery evidence distinct.
- Require direct project-owner approval for normative core changes, with L3/L4 controls according to AL-083.
- Do not infer server-side enforcement from AGENTS.md or from a draft PR.
- Do not claim SLSA source/build levels without exact technical controls, attestation evidence and continuity.
- Do not require GitHub Actions by default. IThink's CL rule remains in force; local evidence and NOT_RUN/UNKNOWN states must be represented honestly.
- Do not create a new source-control provider, builder, signing service, SBOM pipeline, approval API or deployment controller in a documentary specification.
- Revisit this dossier when NIST SP 800-218 Rev.1 is finalized or SLSA/CycloneDX/SPDX specifications change materially.

## 5. Research limitations

This is a documentary source review. It does not assess the legal applicability of any standard to a specific IThink deployment, conduct a penetration test, verify a build service, inspect private repository administration settings, establish a trusted signer, or certify source/build provenance. Repository state observations are time-bounded to 2026-12-23 and must be rechecked before operational decisions.
