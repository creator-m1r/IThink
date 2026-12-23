# Research 94 — Ценность информации, рациональное метарассуждение и ограниченные когнитивные ресурсы

**Связанный пакет:** AL-AR04-506. **Записей:** 16 источников; 16 уникальных URL; 3 synthesis records.

## Bibliography

1. **Russell, S. & Wefald, E. (1991). Principles of Metareasoning. Artificial Intelligence 49, 361–395.**  
   URL: https://doi.org/10.1016/0004-3702(91)90015-C  
   **Релевантность:** Formalizes computational actions as decisions whose value depends on how they can change later external choices.

2. **Horvitz, E. J. (1988). Reasoning Under Varying and Uncertain Resource Constraints. AAAI-88.**  
   URL: https://cdn.aaai.org/AAAI/1988/AAAI88-020.pdf  
   **Релевантность:** Decision-theoretic computation under uncertain resource limits; partial results have multiple attributes such as accuracy and precision.

3. **Lieder, F. & Griffiths, T. L. (2017). Strategy Selection as Rational Metareasoning. Psychological Review 124(6), 762–794.**  
   URL: https://doi.org/10.1037/rev0000075  
   **Релевантность:** Strategy choice trades predicted outcome quality against time/opportunity cost and can adapt with experience.

4. **Griffiths, T. L., Lieder, F. & Goodman, N. D. (2015). Rational Use of Cognitive Resources: Levels of Analysis Between the Computational and the Algorithmic. Topics in Cognitive Science 7(2), 217–229.**  
   URL: https://doi.org/10.1111/tops.12142  
   **Релевантность:** Resource-rational analysis relates task objectives, algorithm families, computational costs and constrained resource allocation.

5. **Callaway, F. et al. (2018). Learning to Select Computations. arXiv:1711.06892.**  
   URL: https://arxiv.org/abs/1711.06892  
   **Релевантность:** Learns computation-selection policies for termination, allocating computation between options and planning; highlights approximation of costly optimal metareasoning.

6. **Zilberstein, S. (1996). Using Anytime Algorithms in Intelligent Systems. AI Magazine 17(3), 73–83.**  
   URL: https://doi.org/10.1609/aimag.v17i3.1232  
   **Релевантность:** Anytime algorithms expose quality as a function of allocated deliberation time; composed systems need control over interruption and partial results.

7. **Dean, T. & Boddy, M. (1988). An Analysis of Time-Dependent Planning. AAAI-88.**  
   URL: https://cdn.aaai.org/AAAI/1988/AAAI88-009.pdf  
   **Релевантность:** Time-dependent planning motivates interruptible computation whose partial-result utility changes with available time.

8. **Chaloner, K. & Verdinelli, I. (1995). Bayesian Experimental Design: A Review. Statistical Science 10(3), 273–304.**  
   URL: https://doi.org/10.1214/ss/1177009939  
   **Релевантность:** Decision-theoretic experimental design relates observations, utility, prior uncertainty and limited experimental resources.

9. **Howard, R. A. (1966). Information Value Theory. IEEE Transactions on Systems Science and Cybernetics 2(1), 22–26.**  
   URL: https://doi.org/10.1109/TSSC.1966.300074  
   **Релевантность:** Information value depends on consequences and preferences, not only probability or entropy; joint uncertainty reductions can interact.

10. **Lindley, D. V. (1956). On a Measure of the Information Provided by an Experiment. The Annals of Mathematical Statistics 27(4), 986–1005.**  
   URL: https://doi.org/10.1214/aoms/1177728069  
   **Релевантность:** Defines an information measure for experiments and distinguishes knowledge acquisition from decision-specific utility.

11. **Gottlieb, J., Oudeyer, P.-Y., Lopes, M. & Baranes, A. (2013). Information-Seeking, Curiosity, and Attention: Computational and Neural Mechanisms. Trends in Cognitive Sciences 17(11), 585–593.**  
   URL: https://doi.org/10.1016/j.tics.2013.09.001  
   **Релевантность:** Reviews multiple mechanisms for information seeking, including intrinsic/extrinsic drivers, novelty, surprise and information gain.

12. **Oudeyer, P.-Y. & Kaplan, F. (2007). What Is Intrinsic Motivation? A Typology of Computational Approaches. Frontiers in Neurorobotics 1:6.**  
   URL: https://doi.org/10.3389/neuro.12.006.2007  
   **Релевантность:** Separates computational families of intrinsic motivation and warns against conflating mechanisms with observed outcomes.

13. **Settles, B. (2009). Active Learning Literature Survey. University of Wisconsin–Madison, TR1648.**  
   URL: https://minds.wisc.edu/items/37538f44-36ae-413e-8967-e6c831e17a8e  
   **Релевантность:** Surveys query selection when labels/information are costly and acquisition can be actively chosen.

14. **Gershman, S. J., Horvitz, E. J. & Tenenbaum, J. B. (2015). Computational Rationality: A Converging Paradigm for Intelligence in Brains, Minds, and Machines. Science 349(6245), 273–278.**  
   URL: https://doi.org/10.1126/science.aac6076  
   **Релевантность:** Frames intelligence under uncertainty as decisions that account for effort, precision and timeliness of computation.

15. **Shachter, R. D. (1986). Evaluating Influence Diagrams. Operations Research 34(6), 871–882.**  
   URL: https://doi.org/10.1287/opre.34.6.871  
   **Релевантность:** Influence diagrams represent dependencies among uncertain variables, decisions and information; support sensitivity and value-of-information analysis.

16. **Sutton, R. S. & Barto, A. G. (2018). Reinforcement Learning: An Introduction, 2nd ed. MIT Press.**  
   URL: https://mitpress.mit.edu/9780262039246/reinforcement-learning/  
   **Релевантность:** Provides foundations for reward-driven learning; the technical reward variable must not be confused with human values or epistemic truth.

## Synthesis records

1. **Information quantity is not decision value**  
   Entropy or information gain describes a change in uncertainty under a chosen representation. Decision-dependent VOI additionally depends on which decision may change, its consequences, preferences and constraints. The architecture must preserve both rather than substitute one for the other.

2. **Rational metareasoning is a control problem over computations**  
   A computation is itself an action with uncertain result and cost. The next step is justified by its expected marginal effect on the result, the cost of delay and resource opportunity cost. Exact optimal metareasoning may be intractable, so approximations must expose uncertainty and calibration limits.

3. **Curiosity, attention and global resource arbitration are different owners**  
   Information seeking can arise from multiple mechanisms, while attention selects processing access and portfolio resource management allocates shared capacity. A unified system must coordinate these signals without collapsing them into one opaque motivation score or creating duplicate controllers.

## Архитектурная интерпретация

1. Information gain отвечает на вопрос об изменении неопределённости; VOI — о влиянии информации на конкретное решение.
2. EVC относится к дополнительному внутреннему вычислению, а не к внешнему получению данных.
3. Стоимость вычисления включает opportunity cost и задержку, а не только число операций.
4. Partial/anytime result требует явного качества, покрытия и обязательств, которые ещё не закрыты.
5. Любознательность и новизна могут инициировать исследование, но не обладают автоматическим правом прерывать текущую цель.
6. Метрики и модели ценности контекстны; калибровка требует сравнения прогнозов с фактическими исходами.
7. Источники задают основания и гипотезы для проектирования, но не подтверждают runtime-конформность IThink.

## Связь с владельцами

AL-468 supplies epistemic evidence; AL-438 discovers opportunities; AL-427/032 owns decision value and preferences; AL-439 owns attentional selection; AL-045 owns EVC and within-task stopping; AL-046 owns cross-task resource arbitration; AL-434 owns physical capacity; AL-039 acquires information; AL-506 validates handoff semantics only.