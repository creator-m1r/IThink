# Научные якоря: от мозга и познания к переносимым алгоритмам

**Версия:** 0.3  
**Дата обновления:** 2026-12-10

---

## 1. Predictive Processing / Predictive Coding
→ `11_PREDICTIVE_LOOP` · полезность B · био-идентичность C/D

## 2. Global Neuronal Workspace
→ `12_WORKSPACE_BROADCAST` · B / C-D

## 3. Cognitive architectures (ACT-R, Soar, Common Model)
→ `10`, `13`, `15`, `18` · B

## 4. Basal ganglia–inspired selection (функционально)
→ `13` Go/NoGo, RPE, explore–exploit · B эвристика

## 5. Complementary Learning Systems
→ `14` episodic / structured · B

## 6. Comparative WM / attention
→ `09`, `16` · B для лимитов и отбора

## 7. Value, RPE, preferred outcomes; somatic markers (функционально)
→ `17_VALUE_AND_PREFERENCE` · B для явных P · C+ для «меток»

## 8. Hierarchical goals / options (HRL + goal stack)
→ `18_HIERARCHICAL_GOALS_AND_OPTIONS` · B

## 9. Theory of Mind / social prediction (функционально)
→ `19_OTHER_MODEL_TOM` · B для perspective split и false belief representation · C для видовых параллелей

## 10. Metacognition (monitoring & control)
→ `20_SELF_MODEL_AND_METACOGNITION` · B для audit/control цикла · C/D для нейронных коррелятов

---

## Правило цитирования

1. Функциональное зерно  
2. Шаг рецепта  
3. Статус уверенности  
4. Не «мозг = numbered list»

См. `docs/architecture/00BA_FUNCTIONAL_UNIFIED_BRAIN_ALGORITHMS.md`


## 11. Event Segmentation: prediction error и prediction uncertainty
→ `26_EVENT_SEGMENTATION_AND_SITUATION_MODEL` · расширение `36_DUAL_SIGNAL_EVENT_BOUNDARY_AND_MODEL_REVISION`

- *Multiple event segmentation mechanisms in the human brain* (2026), eLife: https://pmc.ncbi.nlm.nih.gov/articles/PMC13341109/ . Вычислительное моделирование и fMRI; исследуются отдельно error-driven и uncertainty-driven границы. Поддерживает различение сигналов в исследованной задаче, не доказывает алгоритм IThink.
- Shim, W. M. et al. (2026), *Constructing events across perception, action, and thought*, Trends in Neurosciences. DOI: https://doi.org/10.1016/j.tins.2026.10.002 . Обзор внешних и внутренних границ событий в восприятии, действии, мышлении и памяти.
- Furutachi, S. & Hofer, S. B. (2026), *Rethinking Predictive Processing*, Annual Review of Neuroscience, 49, 471–494. DOI: https://doi.org/10.1146/annurev-neuro-102124-031410 . Обзор эмпирических ограничений и неоднозначностей интерпретации prediction error.
- Zacks, J. M. et al. (2007), *Event perception: A mind-brain perspective*. Psychological Bulletin, 133(2), 273–293. DOI: https://doi.org/10.1037/0033-2909.133.2.273 . Базовая рамка Event Segmentation Theory.

**Разделение уровней:** PE и PU — разные вычислительные сигналы; конкретная матрица решений, пороги и внутренние триггеры алгоритма 36 — инженерная гипотеза IThink, нуждающаяся в отдельной проверке.


## 12. Causal discovery, interventions и инвариантность
→ `31_ASSOCIATIVE_LINK_DISCOVERY_FROM_REPEATED_EXPERIENCE` · `23_ACTION_EFFECT_GROUNDING` · практический рецепт `37_CAUSAL_HYPOTHESIS_TESTING_WITH_INTERVENTIONS`

- Yao, D., Rancati, D., Cadei, R., Fumero, M. & Locatello, F. (2025), *Unifying Causal Representation Learning with the Invariance Principle*, ICLR 2025: https://proceedings.iclr.cc/paper_files/paper/2025/hash/85381f4549b5ddf1d48e2e287d7d3d15-Abstract-Conference.html . Анализирует общую роль симметрий и инвариантностей в causal representation learning; подчёркивает, что используемая инвариантность не обязательно является причинной.
- Zhou, Z. & Kocaoglu, M. (2026), *Towards Completeness in Causal Discovery from Soft Interventions with Known Targets*, ICML 2026, PMLR 306: https://proceedings.mlr.press/v306/zhou26s.html . Формальная работа о причинном обнаружении при soft interventions с известными целями и латентном смешении; рассматривает межсредовые инвариантности и интервенционные индикаторы.
- Pearl, J. (2009), *Causality: Models, Reasoning, and Inference*, 2nd ed. Cambridge University Press. Структурные причинные модели, do-оператор и контрфактические вопросы.
- Hernán, M. A. & Robins, J. M. (2020), *Causal Inference: What If*: https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/ . Методология целевых испытаний, confounding, временных зависимостей и причинного вывода по наблюдательным данным.

**Правило переноса в IThink:** ассоциация, предсказание, интервенционный эффект и контрфактическое утверждение — разные типы свидетельств. Инвариантность используется как ограничение на множество моделей, но не как самостоятельное доказательство причинности. Причинный вывод всегда ограничивается дизайном, популяцией, контекстом, диапазоном вмешательства и предпосылками.


## 13. Иерархическое обнаружение навыков и индукция программ из трасс
→ `33_REPEATED_SEQUENCE_DISCOVERY_AND_CHUNK_FORMATION` · `35_COMPOSITIONAL_SKILL_CONTRACT_VERIFICATION` · практический рецепт `38_HIERARCHICAL_SKILL_AND_PROGRAM_INDUCTION_FROM_TRACES`

- Harvey, D., Nangue Tasse, G., Rosman, B., Ingram, B. & James, S. (2026), *Unsupervised Hierarchical Skill Discovery*, ICML 2026, PMLR 306:40711–40737: https://proceedings.mlr.press/v306/harvey26a.html . Работа разделяет сегментацию неразмеченных траекторий и грамматическую индукцию иерархии. Включает оценку на Craftax и Minecraft. Результаты относятся к экспериментальной постановке авторов; наблюдательные сегменты сами по себе не раскрывают намерения или управляющие действия.
- Shao, J.-J. et al. (2026), *Lifting Traces to Logic: Programmatic Skill Induction with Neuro-Symbolic Learning for Long-Horizon Agentic Tasks*, ICML 2026, PMLR 306:110314–110337: https://proceedings.mlr.press/v306/shao26i.html . Извлечение модульных логических программ из interaction traces с явным control flow и динамическими variable bindings. Переносится как принцип отдельного восстановления условий/ветвлений, а не как доказательство корректности произвольной синтезированной программы.
- Diao, H. et al. (2026), *GATOC: Learning temporal abstraction with the option transition graph attention mechanism*, Expert Systems with Applications, 299, 130071. DOI: https://doi.org/10.1016/j.eswa.2025.130071 . Представляет переходы options графом, с отдельными модулями агрегации навыков и выбора завершения/следующего навыка; эксперименты проведены на робототехнических симуляционных задачах.

**Правило переноса в IThink:** разделять observation-only traces и interaction traces. Первые могут поддерживать сегментацию и обнаружение повторяемой структуры, но не восстанавливают сами по себе действия, цели или управляющую логику. Для логических программ нужны трассы взаимодействия и отдельная проверка условий. Иерархическая грамматика — кандидат модели, а не доказательство корректности, полезности или безопасности навыка. Синтезированный ProgramSkeleton по умолчанию не исполняется.


## 14. Диагностика программ по трассам, локальные постусловия и контрпримерное исправление
→ `35_COMPOSITIONAL_SKILL_CONTRACT_VERIFICATION` · `38_HIERARCHICAL_SKILL_AND_PROGRAM_INDUCTION_FROM_TRACES` · практический рецепт `39_TRACE_BASED_DIAGNOSIS_AND_COUNTEREXAMPLE_GUIDED_REPAIR`

- Le-Anh, M., Le, C. C. & Nguyen, T. N. (2026), *Enhancing Program Repair with Specification Guidance and Intermediate Behavioral Signals* (SpecTune), arXiv:2604.11770: https://arxiv.org/abs/2604.11770 . Предлагает локальные execution checkpoints и postconditions для диагностики расхождений внутри программы. Качество автоматически предложенных условий отдельно проверяется на passing и failing executions. На дату фиксации — препринт.
- *Spectrum-based fault diagnosis with partial traces*, Journal of Systems and Software 232 (2026), 112689. DOI: https://doi.org/10.1016/j.jss.2025.112689 . Методы Rec-Min, Rec-Max, Rec-Weighted используют реконструкцию пропусков трассы со статическим анализом для улучшения fault localization. Авторы сообщают оценку на 109 версиях 10 проектов Defects4J.
- Schirmer, S., Schitz, P., Dauer, J. C., Finkbeiner, B. & Sankaranarayanan, S. (2026), *Trace Repair for Temporal Behavior Trees*: https://cispa.de/en/research/publications/212913-trace-repair-for-temporal-behavior-trees . Incremental и landmark-based repair для трасс, ограниченных временными behavior trees; авторы сообщают о работе с трассами более 25 000 записей в своей экспериментальной постановке.
- Ferreira, M., Nicolet, V., Dodds, J. & Kroening, D. (2025), *Program Synthesis From Partial Traces*: https://arxiv.org/abs/2504.14480 . Синтезирует программы с вызовами функций и control flow из частичных трасс вызовов; использует оптимизирующие преобразования и syntax-guided synthesis для ограничения over-generalization.
- Orvalho, P., Janota, M. & Manquinho, V. (2025), *Counterexample Guided Program Repair Using Zero-Shot Learning and MaxSAT-Based Fault Localization*, AAAI 2025, pp. 649–657. DOI: https://doi.org/10.1609/aaai.v39i1.32046 . Комбинирует MaxSAT-based fault localization с CEGIS и контрпримерами; исследование включает 1 431 ошибочную учебную программу.
- *MENTOR: Fixing introductory programming assignments with formula-based fault localization and LLM-driven program repair*, Journal of Systems and Software 234 (2026), 112690. DOI: https://doi.org/10.1016/j.jss.2025.112690 . Комбинирует кластеризацию программ, выравнивание переменных, MaxSAT-based localization и итеративное уточнение ремонта.

**Правило переноса в IThink:** локальная диагностика, частичная реконструкция, синтез исправления и проверка контрпримером — разные этапы. Первая наблюдаемая дивергенция не обязательно является первопричиной. Реконструированные записи не становятся наблюдениями. Автоматически предложенные постусловия проверяются до использования. Исправление, прошедшее исходные трассы, не считается универсально правильным без независимого holdout и проверки контрпримеров.


## 15. Выбор познавательного действия, ожидаемая ценность информации и последовательный экспериментальный дизайн
→ `22_CURIOSITY_AND_EPISTEMIC_DRIVE` · `25_DUAL_CONTROL_HABIT_AND_GOAL` · практический рецепт `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION`

- Jagadeesan, P., Raman, K. & Tangirala, A. K. (2026), *A generalized Bayesian framework for maximizing information gain and model selection*, PLOS Complex Systems 3(1): e0000082. https://doi.org/10.1371/journal.pcsy.0000082 . Предлагает β-information gain для дискретных распределений и демонстрирует выбор измерительного метода, расписания выборок и моделей в задачах системной биологии (Hes1 и HIV-1 2-LTR). Это результаты конкретных постановок.
- Friston, K., Da Costa, L., Tschantz, A. et al. (2026), *Active inference and artificial reasoning*, Nature Communications 17, 10125. https://doi.org/10.1038/s41467-026-77209-5 . Рассматривает активный выбор наблюдений, информативных о структуре модели мира, через expected information gain и Bayesian model reduction; демонстрация — частично наблюдаемая дискретная задача. Не является доказательством возникновения AGI.
- Kriz, A., Berthon, A., Astorga, N. & van der Schaar, M. (2026), *Amortizing Sequential Experimental Design in Reasoning LLMs*, arXiv:2610.20832. https://arxiv.org/abs/2610.20832 . Исследует обучение LLM последовательному выбору информационных действий с reward на основе information gain; авторы сообщают результаты на Twenty Questions и перенос на Medi-Q. Результат ограничен исследованными задачами и моделью эксперимента.
- Doumbouya, M., Vidard, A. & Zahm, O. (2026), *Certified Bayesian optimal experimental design: from Expected Information Gain to Signal-to-Noise Ratio*, arXiv:2609.32282. https://arxiv.org/abs/2609.32282 . Выводит верхние и нижние границы EIG через SNR/Fisher/covariance quantities, включая incremental bounds для последовательного дизайна. Точность границ зависит от нелинейности и негауссовости.
- Overstall, A. M. (2022), *Properties of Fisher information gain for Bayesian design of experiments*, Journal of Statistical Planning and Inference 218, 138–146. https://doi.org/10.1016/j.jspi.2021.10.006 . Показывает, что Fisher information gain может вести к параметрической избыточности и неидентифицируемости в определённых классах моделей; один FIM-критерий не является универсальной мерой информационной ценности.
- Ryan, E. G., Drovandi, C. C., McGree, J. M. & Pettitt, A. N. (2016), *A Review of Modern Computational Algorithms for Bayesian Optimal Design*, International Statistical Review 84(1), 128–154. https://doi.org/10.1111/insr.12115 . Обзор вычислительных методов Bayesian optimal design.
- *Designing optimal behavioral experiments using machine learning* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC10805374/ . Описывает BOED как оптимизацию ожидаемой полезности дизайна; utility может быть направлена на model discrimination, parameter estimation или prediction.

**Правило переноса в IThink:** не смешивать novelty, surprise, expected information gain, learning progress и value of information для решения. Выбор познавательного действия учитывает гипотезы и модель исходов, цену, риск, безопасность, качество измерения, model discrepancy и будущие шаги. Высокий EIG сам по себе не доказывает полезность для целевого решения.
