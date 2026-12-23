# Research 118 — Working Memory, Attention Allocation and Cognitive Context Management

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-419.  
**Status:** public research sources reviewed; applicability and limitations recorded.

## 1. Baddeley & Hitch (1974) and later working-memory models
- Baddeley, A. D., & Hitch, G. (1974), Working Memory. In *The Psychology of Learning and Motivation*, 8, 47–89.
- Foundational multi-component account distinguishing temporary maintenance and active manipulation; later models include domain-specific buffers and executive control.
- Accessible overview: https://pmc.ncbi.nlm.nih.gov/articles/PMC8853083/
- **AL-419 implication:** distinguish passive short-term retention from active task-oriented manipulation, integration and control.
- **Limit:** human cognitive constructs do not dictate a one-to-one software module decomposition.

## 2. Egner (2023), Principles of cognitive control over task focus and task switching
- *Nature Reviews Psychology* 2, 702–714.
- https://www.nature.com/articles/s44159-023-00234-4
- The perspective distinguishes cognitive stability (maintaining focus and resisting distraction) from cognitive flexibility (switching when circumstances demand it), and discusses strategic regulation using recent task demands and episodic context recognition.
- **AL-419 implication:** represent focus stability and switch readiness separately; use task history and context recognition as signals, not as sole authorities.
- **Limit:** the proposed cognitive architecture is a theoretical synthesis, not a universal settled mechanism or a directly executable scheduler.

## 3. Hester & Garavan (2005), Working memory and executive function: influence of content and load on control of attention
- *Memory & Cognition* 33(2), 221–233.
- https://pubmed.ncbi.nlm.nih.gov/16028577/
- The experiments report that increasing working-memory load can reduce executive attention control in the tested paradigms, with content-specific effects.
- **AL-419 implication:** measure active load and avoid uncontrolled growth of the focus set.
- **Limit:** laboratory task effects should not be translated into a universal numeric capacity threshold for software.

## 4. The role of attention control in complex real-world tasks
- https://pmc.ncbi.nlm.nih.gov/articles/PMC8853083/
- Reviews working memory as temporary maintenance/manipulation for ongoing complex activity and discusses executive control, integration and selective attention under load.
- **AL-419 implication:** working memory must bind active information to ongoing goals and support selective control, not merely hold a list of recent tokens.
- **Limit:** review findings span varied tasks and models; they do not establish a single canonical architecture.

## 5. The working memory costs of a central attentional bottleneck in multitasking
- https://pmc.ncbi.nlm.nih.gov/articles/PMC9363301/
- Reviews the relation between working-memory control operations and central bottlenecks in multitasking, including inhibition, switching and updating.
- **AL-419 implication:** model task switching as a controlled operation with costs, checkpoints and possible interference.
- **Limit:** the central-bottleneck account is not a complete explanation of every form of parallel computation; software concurrency must be specified on its own terms.

## 6. Paas & van Merriënboer (2020), Cognitive-Load Theory: Methods to Manage Working Memory Load in the Learning of Complex Tasks
- *Current Directions in Psychological Science* 29(4).
- https://journals.sagepub.com/doi/10.1177/0963721420922183
- Reviews methods for managing working-memory load in complex learning, emphasizing the interaction of task, learner and environment.
- **AL-419 implication:** capacity policies should depend on task complexity, available resources and context rather than a fixed universal item count.
- **Limit:** instructional cognitive-load methods are not direct substitutes for operating-system memory management or a general AI attention policy.

## 7. NIST AI Risk Management Framework 1.0 — AI RMF Core and Human-AI Interaction
- https://www.nist.gov/itl/ai-risk-management-framework
- https://airc.nist.gov/airmf-resources/airmf/5-sec-core/
- https://airc.nist.gov/airmf-resources/airmf/appendices/app-c-ai-risk-management-and-human-ai-interaction/
- NIST emphasizes contextualized risk management, clear human roles, documented oversight, continuous management and the danger that formalized representations can omit necessary context.
- **AL-419 implication:** do not reduce context to one score; preserve human authority, access scope, risk context and auditability.
- **Limit:** AI RMF is a voluntary risk-management framework, not a working-memory algorithm.

## 8. Strategic prioritisation in working memory
- https://journals.sagepub.com/doi/10.1177/17470218241258102
- Reviews value-directed prioritisation during encoding, maintenance and retrieval and its interaction with executive load and distraction.
- **AL-419 implication:** support explicit user priorities and task-dependent attention allocation while preserving other relevance dimensions.
- **Limit:** experimental value prioritization does not justify ignoring safety constraints or equating assigned value with truth.

## 9. Architectural conclusions

1. Working memory is a bounded active workspace over durable memory, not a duplicate knowledge store.
2. Goal maintenance and selective attention are core operations.
3. Focus stability and switch readiness should be modeled separately.
4. Switching requires checkpoints, restoration cues and explicit cost accounting.
5. Load and resource pressure must be observable, but no universal human capacity number should be hard-coded as an AI limit.
6. Relevance, urgency, novelty, risk, confidence and user priority must remain distinct.
7. Context compression must preserve constraints, provenance, exceptions, unknowns and recovery links.
8. Parallel task workspaces require isolation and explicit context transfer.
9. Readiness is decision-specific and never grants execution authority.
10. Attention policy adaptation is governed and auditable.

## 10. Non-claims

- No claim that IThink reproduces human subjective experience or biological working memory.
- No universal fixed number of working-memory slots is prescribed.
- No claim that a single scalar attention score captures cognition or truth.
- No claim that task-switching research directly determines software scheduler implementation.
- No claim that NIST AI RMF defines a cognitive architecture.
- No claim that AL-419 has been implemented or empirically validated.
