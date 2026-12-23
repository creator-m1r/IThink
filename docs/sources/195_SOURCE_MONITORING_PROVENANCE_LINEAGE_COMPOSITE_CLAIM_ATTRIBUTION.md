# Research 195 — Source monitoring, provenance lineage and attribution fidelity in composite claims

**Purpose:** focused research dossier for AL-AR04-607. It supports explicit source attribution, transformation lineage and limits on reconstructing source identity from content. It does not prescribe a universal source detector or define truth/evidence authority.

## 1. Research synthesis and engineering consequences

1. The source-monitoring framework treats judgments about the origin of remembered information as distinct from remembering the information itself. Perceptual, contextual and cognitive-operation features may inform attribution, but source judgments can be wrong. For IThink, provenance must therefore be explicit and owner-issued; fluency or familiarity is not a source identifier.
2. Source attribution must distinguish externally presented material from internally generated thought, imagination and inference. A generated reconstruction cannot acquire an external source label merely because it resembles an earlier document or conversation.
3. Episodic-memory retrieval is reconstructive. Later knowledge and context can influence the reconstructed account. A derived summary must remain a new artifact with its own inputs and transformation record, never overwrite the original trace.
4. A single composite assertion can contain heterogeneous roles: direct quotation, paraphrase, translation, transcription, OCR, summary, synthesis, inference and generated connective text. These roles are bound to exact spans, not merely to a whole paragraph.
5. W3C PROV-DM and PROV-O provide generic entity/activity/agent and derivation relations suitable for source-to-transformation-to-output lineage. PROV constraints help assess structural validity of provenance descriptions. They do not decide whether a quotation supports a proposition or whether a paraphrase preserves its meaning.
6. Citation chains must distinguish the document actually consulted from a primary source merely named in a secondary source. A bibliography hop is not evidence that the upstream work was read or that the final claim is directly supported by it.
7. Scope drift can occur through removal of negation, modality, population qualifiers, time bounds, caveats or speaker attribution. Exact textual matching alone cannot detect all semantic scope changes; those findings require explicit comparison and owner review.
8. The proposed audit is read-only. It can report exact-span match, incomplete lineage, scope delta or attribution ambiguity; it cannot establish truth, scientific validity, author competence, legal permission or participant agreement.

## 2. External sources

1. Johnson, M. K., Hashtroudi, S., & Lindsay, D. S. (1993). *Source Monitoring*. Psychological Bulletin, 114(1), 3–28. https://memlab.yale.edu/sites/default/files/files/1993_Johnson_Hashtroudi_Lindsay_PsychBull.pdf
2. Mitchell, K. J., & Johnson, M. K. (2009). *Source Monitoring 15 Years Later: What Have We Learned from fMRI about the Neural Mechanisms of Source Memory?* Psychological Bulletin, 135(4), 638–677. https://memlab.yale.edu/sites/default/files/files/2009_Mitchell_Johnson_PsychBull.pdf
3. W3C. *PROV-DM: The PROV Data Model*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-dm/
4. W3C. *PROV-O: The PROV Ontology*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-o/
5. W3C. *Constraints of the PROV Data Model*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-constraints/
6. *Is episodic-like memory like episodic memory?* (2024). Review discussing source memory, constructive retrieval and distinctions between episodic and semantic memory. https://pmc.ncbi.nlm.nih.gov/articles/PMC11449162/
7. *Knowledge and the Reliability of Constructive Memory* (2021). Review of constructive remembering and the interaction of episodic traces with prior knowledge. https://pmc.ncbi.nlm.nih.gov/articles/PMC8273185/
8. Paller, K. A. *Recurring Memory Reactivation: The Offline Component of Learning* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC10981210/

## 3. Existing IThink research and owner contracts

- Research 70 — Episodic Context, Source Monitoring & Working-Memory Admission.
- Research 87 — Episodic Counterfactual Thinking, Constructive Memory, Source Monitoring, Hindsight Bias & Regret.
- AL-418 — episodic source/perspective binding, reconstruction and retrieval-induced contamination.
- AL-387 — experience-to-knowledge admission integrity and candidate provenance closure.
- AL-057 / AL-320 — conversational provenance continuity and dialogue source typing.
- AL-603 / AL-604 / AL-605 / AL-606 — argument source bindings, derivation-preserving interchange, participant moves and revision continuity.
- AL-050 / AL-074 / AL-130 — canonical provenance and event lineage.

## 4. Limits and non-claims

- Source-monitoring research does not provide a deterministic algorithm for identifying source from prose.
- PROV structural validity does not prove source truth, quotation adequacy, semantic fidelity or legal reuse rights.
- Exact quotation matching does not establish that the quoted proposition is true or fairly contextualized.
- A paraphrase may be faithful without being verbatim; a translation may be accurate while still requiring translation lineage and uncertainty.
- This is a focused engineering research synthesis, not a systematic literature review.
