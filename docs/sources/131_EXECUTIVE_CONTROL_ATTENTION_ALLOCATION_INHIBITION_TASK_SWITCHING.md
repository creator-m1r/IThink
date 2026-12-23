# Research 131 — Executive Control, Attention Allocation, Inhibition and Task Switching

## Назначение
Научная основа AL-543: исполнительные функции, task-set shifting, selective attention, inhibition, working memory, interruption costs, prospective memory and cognitive control. Human cognitive models provide functional analogies, not direct proof of equivalent software mechanisms.

## Источники
1. Miyake, A., Friedman, N. P., Emerson, M. J., Witzki, A. H., Howerter, A. & Wager, T. D. (2000). The Unity and Diversity of Executive Functions and Their Contributions to Complex “Frontal Lobe” Tasks: A Latent Variable Analysis. *Cognitive Psychology*, 41(1), 49–100. https://doi.org/10.1006/cogp.1999.0734 — shifting, updating and inhibition; unity/diversity framework.
2. Monsell, S. (2003). Task switching. *Trends in Cognitive Sciences*, 7(3), 134–140. https://doi.org/10.1016/S1364-6613(03)00028-7 — switch costs, task-set reconfiguration and preparation.
3. Egner, T. (2023). Principles of cognitive control over task focus and task switching. *Nature Reviews Psychology*, 2, 702–714. https://doi.org/10.1038/s44159-023-00234-4 — stability, flexibility, focus and switch readiness.
4. Baddeley, A. (2000). The episodic buffer: a new component of working memory? *Trends in Cognitive Sciences*, 4(11), 417–423. https://doi.org/10.1016/S1364-6613(00)01538-2 — working memory integration and episodic buffer.
5. Baddeley, A. (1996). Exploring the central executive. *Quarterly Journal of Experimental Psychology A*, 49(1), 5–28. https://doi.org/10.1080/713755608 — executive control and working-memory coordination.
6. Norman, D. A. & Shallice, T. (1986). Attention to Action: Willed and Automatic Control of Behavior. In *Consciousness and Self-Regulation*, Vol. 4, 1–18. — supervisory attentional system and contention scheduling.
7. Vandierendonck, A. (2014). Symbiosis of executive and selective attention in working memory. *Frontiers in Human Neuroscience*, 8, 588. https://doi.org/10.3389/fnhum.2014.00588 — selective attention and executive task coordination.
8. Mayr, U., Kuhns, D. & Hubbard, J. (2014). Long-term memory and the control of attentional control. *Cognitive Psychology*, 72, 1–26. https://doi.org/10.1016/j.cogpsych.2014.02.001 — interruption, updating and interference from memory.
9. Unsworth, N., Miller, A. L. & Strayer, D. L. (2024). Individual differences in attention control: A meta-analysis and re-analysis of latent variable studies. *Psychonomic Bulletin & Review*, 31, 2487–2533. https://doi.org/10.3758/s13423-024-02516-1 — meta-analysis of attention control.
10. Einstein, G. O. & McDaniel, M. A. (1990). Normal aging and prospective memory. *Journal of Experimental Psychology: Learning, Memory, and Cognition*, 16(4), 717–726. https://doi.org/10.1037/0278-7393.16.4.717 — delayed intentions and prospective memory.
11. Smith, R. E. (2003). The cost of remembering to remember in event-based prospective memory. *Journal of Experimental Psychology: Learning, Memory, and Cognition*, 29(3), 347–361. https://doi.org/10.1037/0278-7393.29.3.347 — prospective memory monitoring cost.
12. McDaniel, M. A. & Einstein, G. O. (2000). Strategic and automatic processes in prospective memory retrieval: A multiprocess framework. *Applied Cognitive Psychology*, 14, S127–S144. https://doi.org/10.1002/acp.775 — strategic monitoring and cue-triggered retrieval.
13. Monsell, S. & Driver, J. (Eds.). (2000). *Control of Cognitive Processes: Attention and Performance XVIII*. MIT Press. — attentional control and cognitive coordination.
14. Botvinick, M. M., Braver, T. S., Barch, D. M., Carter, C. S. & Cohen, J. D. (2001). Conflict monitoring and cognitive control. *Psychological Review*, 108(3), 624–652. https://doi.org/10.1037/0033-295X.108.3.624 — conflict monitoring and adaptive control.
15. Posner, M. I. & Petersen, S. E. (1990). The attention system of the human brain. *Annual Review of Neuroscience*, 13, 25–42. https://doi.org/10.1146/annurev.ne.13.030190.000325 — alerting, orienting and executive attention networks.

## Архитектурный синтез
- Shifting, updating and inhibition are distinguishable functional demands but may share control resources; do not assume three isolated controllers.
- Task switching incurs reconfiguration and carry-over costs; explicit checkpoint/retrieval/revalidation is a conservative software design response.
- Cognitive stability and flexibility must be jointly managed; excessive stability misses important changes, excessive switching destroys continuity.
- Selective attention and working memory interact; a working task-set should contain operationally relevant pointers and state, not duplicate the whole memory.
- Interruptions can disrupt maintenance and expose task state to interference; checkpoints and freshness checks are required.
- Prospective memory research motivates explicit trigger-bound pending intentions, while reminding and acting remain separate.
- Conflict monitoring can inform adaptive control, but error/surprise signals are not automatically authoritative.
- Human neurocognitive architecture is an inspiration for functional decomposition, not a literal software blueprint.

## Ограничения и открытые вопросы
Task switching costs vary by task, preparation, cueing and individual/contextual factors. Executive-function taxonomies are debated. Prospective-memory results depend on event/time cues and ongoing task demands. Software checkpointing, task scheduling and authorization are engineering analogies and require independent validation. AL-543 is a documentary architecture specification only.
