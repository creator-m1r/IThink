# Научные якоря: от мозга и познания к переносимым алгоритмам

**Версия:** 0.5  
**Дата обновления:** 2026-12-15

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
- Ryan, E. G., Drovandi, C. C., McGree, J. M. & Pettitt, A. N. (2016), *A Review of Modern Computational Algorithms for Bayesian Optimal Design*, International Statistical Review 84(1), 128–154. https://doi.org/10.1111/insr.12107 . Обзор вычислительных методов Bayesian optimal design.
- *Designing optimal behavioral experiments using machine learning* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC10805374/ . Описывает BOED как оптимизацию ожидаемой полезности дизайна; utility может быть направлена на model discrimination, parameter estimation или prediction.

**Правило переноса в IThink:** не смешивать novelty, surprise, expected information gain, learning progress и value of information для решения. Выбор познавательного действия учитывает гипотезы и модель исходов, цену, риск, безопасность, качество измерения, model discrepancy и будущие шаги. Высокий EIG сам по себе не доказывает полезность для целевого решения.


## 16. Проверка границ знания, калибровка, conformal prediction и distribution shift
→ `34_VALIDATED_INVARIANT_PARAMETERIZATION_AND_SCHEMA_BINDING` · `36_DUAL_SIGNAL_EVENT_BOUNDARY_AND_MODEL_REVISION` · `39_TRACE_BASED_DIAGNOSIS_AND_COUNTEREXAMPLE_GUIDED_REPAIR` · `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION` · практический рецепт `41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES`

- Kwon, H. & Kim, D.-J. (2026), *Conformal selective prediction with cost aware deferral for safe clinical triage under distribution shift*, Scientific Reports 16, 10016. https://doi.org/10.1038/s41598-026-40637-w . Сочетает calibrated prediction, conformal prediction и deferral по ожидаемой стоимости в задаче клинического триажа; авторы сообщают risk–coverage результаты на временно разделённых ID/OOD тестах раннего выявления сепсиса. Результаты не переносятся автоматически на другие области.
- *Uncertainty quantification of surrogate models using conformal prediction* (2026), Machine Learning: Science and Technology. https://doi.org/10.1088/2632-2153/ae2e7b . Исследует conformal uncertainty для surrogate models и пространственно-временных выходов; validation конкретной downstream-задачи остаётся отдельной необходимостью.
- Nanopoulos, A. & Buza, K. (2025), *Conformal prediction for out-of-distribution time-series classification*, Applied Intelligence 55, 823. https://doi.org/10.1007/s10489-025-06708-7 . Изучает conformal prediction для OOD временных рядов с искажениями/пропусками.
- Lu, M. & Ishwaran, H. (2026), *General OOD detection via model-aware and subspace-aware variable priority*, Knowledge and Information Systems 68, 250. https://doi.org/10.1007/s10115-026-02872-5 . Предлагает tree-based OOD score для структурированных табличных задач с выбором релевантных переменных/подпространств.
- Paplhám, J., Waegeman, W., Hüllermeier, E. & Franc, V. (2026), *Evaluating Epistemic Uncertainty: Beyond OOD Detection and Active Learning*, arXiv:2607.14817. https://arxiv.org/abs/2607.14817 . Предлагает оценивать epistemic uncertainty по способности выявлять reducible error/regret, а не только через proxy OOD/active-learning задачи.
- Jürgens, M. et al. (2025), *A calibration test for evaluating set-based epistemic uncertainty representations*, Machine Learning 114, 202. https://doi.org/10.1007/s10994-025-06844-8 . Рассматривает калибровку set-based epistemic uncertainty representations.
- Sokol, A., Moniz, N. & Chawla, N. V. (2026), *Conformalized selective regression*. https://doi.org/10.1007/s44248-026-00113-2 . Исследует selective regression/reject option с conformalized оценкой.
- Moussa, M. (2026, online 5 December), *Auditing conformal prediction under distribution shift: a detectability boundary, exact label-budget design, and repair*, International Journal of Data Science and Analytics. https://doi.org/10.1007/s41060-026-01363-8 . Разделяет label-free overlap diagnostics и проверку coverage по целевым меткам; unlabeled target inputs сами по себе не позволяют диагностировать произвольное изменение P(Y|X) и подтвердить coverage.
- *Beyond uncertainty in modern active learning for trustworthy AI* (2026), Frontiers in Artificial Intelligence. https://doi.org/10.3389/frai.2026.1844765 . Критический обзор методов active learning, допущений, компромиссов и проблем переноса в реальные системы.

**Правило переноса в IThink:** не смешивать evidence coverage со статистическим prediction coverage, calibration с accuracy, epistemic uncertainty с aleatoric uncertainty. Conformal guarantees действуют при конкретных предположениях; OOD detection не доказывает неизменность P(Y|X). Знание должно иметь явную область применимости, неохваченные условия, контрпримеры, процедуру отказа и триггеры повторной проверки.


## 17. Continual learning, concept drift и версионированный пересмотр понятий
→ `14_COMPLEMENTARY_MEMORY_AND_LEARNING` · `26_EVENT_SEGMENTATION_AND_SITUATION_MODEL` · `34_VALIDATED_INVARIANT_PARAMETERIZATION_AND_SCHEMA_BINDING` · `36_DUAL_SIGNAL_EVENT_BOUNDARY_AND_MODEL_REVISION` · `39_TRACE_BASED_DIAGNOSIS_AND_COUNTEREXAMPLE_GUIDED_REPAIR` · `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION` · `41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES` · практический рецепт `42_VERSIONED_CONCEPT_AND_KNOWLEDGE_MODEL_REVISION`

- Yang, Q., Wang, L., Wicker, J. & Dobbie, G. (2026), *Continual learning: A systematic literature review*, Neural Networks 195, 108226. https://doi.org/10.1016/j.neunet.2025.108226 . Систематический обзор 189 peer-reviewed работ 2010–2025 годов; рассматривает таксономии continual learning, причины catastrophic forgetting и stability–plasticity trade-off.
- Yang, S. et al. (2026), *A survey of processing methods for different types of concept drift*, Data & Knowledge Engineering 161, 102525. https://doi.org/10.1016/j.datak.2025.102525 . Разделяет single/multiple/group drift, real/virtual drift, abrupt/gradual/recurrent/local drift.
- Cabrera Martin, N. et al. (2026), *Evolving Machine Learning in Non-Stationary Environments: A Unified Survey of Drift, Forgetting, and Adaptation*, Applied Artificial Intelligence 40(1), 2707047. https://doi.org/10.1080/08839514.2026.2707047 . Обзор 147 исследований data drift, concept drift, catastrophic forgetting и skewed learning; отмечает недостаток стандартизованных междоменных benchmark.
- Yang, L. et al. (2025), *Detecting and rationalizing concept drift: A feature-level approach for understanding cause–effect relationships in dynamic environments*, Expert Systems with Applications 260, 125365. https://doi.org/10.1016/j.eswa.2024.125365 . Feature-level drift explanation с NOTEARS; разделяет изменения причинных отношений, состава причинных признаков и силы связей. Сообщённые F1 результаты относятся к исследованным датасетам Stagger/Agrawal и не универсальны.
- Fathima, N. et al. (2025), *Adaptive memory replay for network intrusion detection: Tackling data drift and catastrophic forgetting*, Computer Networks 272, 111712. https://doi.org/10.1016/j.comnet.2025.111712 . Task-Aware Memory Replay отбирает прошлые примеры по релевантности текущей задаче; эксперименты проведены в области сетевого обнаружения вторжений.
- Tran, Q.-T., Le-Khac, N.-A. & Bertolotto, M. (2025/2026), *Concept drift detection in image data stream: a survey on current literature, limitations and future directions*, Artificial Intelligence Review 59, 33. https://doi.org/10.1007/s10462-025-11428-y . Обзор drift detection в потоках изображений и ограничений существующих методов.
- Lukats, D. et al. (2025), *A benchmark and survey of fully unsupervised concept drift detectors on real-world data streams*, International Journal of Data Science and Analytics 19, 1–31. https://doi.org/10.1007/s41060-024-00620-y . Обзор и benchmark unsupervised drift detectors на реальных потоках.
- Harrington, A. et al. (2026), *When Does Continual Learning Require Learning*, arXiv:2607.07847. https://arxiv.org/abs/2607.07847 . Preprint: разделяет доменные изменения, временной drift, обновление фактов и agentic state; сравнивает обновление контекста, параметров и внешней памяти.
- Yang, M., Fan, J. & Li, F. (2025), *Advances in continual learning: A comprehensive review*, Expert Systems with Applications 294, 128739. https://doi.org/10.1016/j.eswa.2025.128739 . Обзор категорий continual learning, benchmark datasets и метрик, преимущественно для visual tasks.

**Правило переноса в IThink:** сигнал изменения не равен доказанному concept drift; drift detection не равно причинному объяснению; адаптация не равна сохранению старого знания. Любой пересмотр локализуется, проверяется на старых и новых режимах, сохраняется как новая версия и получает отдельный AL-41 validity envelope.


## 18. Скрытые переменные, состояния, системная идентификация и причинные представления
→ `26_EVENT_SEGMENTATION_AND_SITUATION_MODEL` · `34_VALIDATED_INVARIANT_PARAMETERIZATION_AND_SCHEMA_BINDING` · `36_DUAL_SIGNAL_EVENT_BOUNDARY_AND_MODEL_REVISION` · `37_CAUSAL_HYPOTHESIS_TESTING_WITH_INTERVENTIONS` · `39_TRACE_BASED_DIAGNOSIS_AND_COUNTEREXAMPLE_GUIDED_REPAIR` · `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION` · `41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES` · `42_VERSIONED_CONCEPT_AND_KNOWLEDGE_MODEL_REVISION` · практический рецепт `43_HIDDEN_VARIABLE_AND_LATENT_STRUCTURE_DISCOVERY`

- Pillonetto, G., Chen, T. & Ljung, L. (2026), *A unified view of system identification in the learning era*, Nature Reviews Electrical Engineering. Published 10 November 2026. https://doi.org/10.1038/s44287-026-00345-z . Обзор классической идентификации и современных learning-подходов: конечные/шумные данные, сложность модели, предсказание, регуляризация, неопределённость и динамическая устойчивость.
- Hızlı, Ç., Yıldız, Ç., Bethge, M., John, S. T. & Marttinen, P. (2025), *Identifying latent state transitions in non-linear dynamical systems*, ICLR 2025. https://proceedings.iclr.cc/paper_files/paper/2025/hash/b192f601432dff4e6777d2d06d52cfa5-Abstract-Conference.html . Восстановление скрытых состояний и нелинейных переходов из высокоразмерных сенсорных данных; гарантии зависят от вариативности латентного шума и обратимости расширенной функции перехода.
- Varici, B., Acartürk, E., Shanmugam, K., Kumar, A. & Tajer, A. (2025), *Score-based Causal Representation Learning: Linear and General Transformations*, Journal of Machine Learning Research 26(112), 1–90. https://www.jmlr.org/papers/v26/24-0194.html . Теоретические условия идентифицируемости латентных причинных переменных/графа при неизвестном преобразовании наблюдений и специальных интервенционных средах.
- Li, X., Kaba, S.-O. & Ravanbakhsh, S. (2025), *On the Identifiability of Causal Abstractions*, AISTATS 2025, PMLR 258:3241–3249. https://proceedings.mlr.press/v258/li25g.html . Идентифицируемость причинных абстракций при вмешательствах в подмножества латентных переменных; формализует степень восстановления структуры.
- Kubik, A. B., Rapaport, A., Ivorra, B. & Ramos, Á. M. (2026), *About identifiability and observability for a class of dynamical systems*, Automatica 188, 112955. https://doi.org/10.1016/j.automatica.2026.112955 . Конструктивный анализ наблюдаемости и идентифицируемости нелинейных динамических систем.
- Sivaranjani, S. et al. (2026), *Control-oriented system identification: Classical, learning, and physics-informed approaches*, Annual Reviews in Control 62, 101067. https://doi.org/10.1016/j.arcontrol.2026.101067 . Обзор control-oriented моделей и ограничений data-driven подходов при проверке свойств, важных для управления.
- *Unsupervised state-learning for multivariate time series data: a survey and practical guidelines* (2026), Artificial Intelligence Review. https://doi.org/10.1007/s10462-026-11704-5 . Обзор скрытых состояний во временных рядах, probabilistic regime switching, clustering, segmentation, representation learning, пропусков и нерегулярной дискретизации.
- Lee, I., Jin, T. & Aragam, B. (2026), *Beyond identifiability: Learning causal representations with few environments and finite samples*, arXiv:2603.25796. https://arxiv.org/abs/2603.25796 . Preprint о конечновыборочных гарантиях восстановления причинных представлений при ограниченном числе сред.
- *Unifying Perspectives on Linear Hidden Causal Representation Learning: from Graphical Models to Statistical and Algebraic Foundations* (2026), Fundamental Research. https://doi.org/10.1016/j.fmre.2026.09.008 . Обзор линейного скрытого причинного представления и связи графовой структуры со статистической идентифицируемостью.
- Chen, X. et al. (2025), *Fine-grained multivariate time series anomaly detection via causal inference*, Knowledge-Based Systems. https://doi.org/10.1016/j.knosys.2025.114765 . Конкретный метод причинно-временного представления для обнаружения аномалий, не универсальная гарантия восстановления причин.

**Правило переноса в IThink:** observability (восстановимость состояния) и identifiability (однозначность структуры/параметров в заданном классе) — разные свойства. Латентная компонента не считается физической причиной без операционального определения и дополнительных свидетельств. При наблюдательной эквивалентности сохранять класс моделей, а не выбирать произвольную единственную структуру.


## 19. Обнаружение и композиция причинных механизмов
→ `33_REPEATED_SEQUENCE_DISCOVERY` · `35_COMPOSITIONAL_SKILL_CONTRACT_VERIFICATION` · `37_CAUSAL_HYPOTHESIS_TESTING_WITH_INTERVENTIONS` · `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION` · `41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES` · `42_VERSIONED_CONCEPT_AND_KNOWLEDGE_MODEL_REVISION` · `43_HIDDEN_VARIABLE_AND_LATENT_STRUCTURE_DISCOVERY` · практический рецепт `44_DISCOVERY_AND_COMPOSITION_OF_CAUSAL_MECHANISMS`

- Kramer, S., Cerrato, M., Brugger, J., Džeroski, S. & King, R. D. (2026), *Automated Scientific Discovery: From Equation Discovery to Autonomous Discovery Systems*, Machine Learning 115, 109. https://doi.org/10.1007/s10994-025-06955-2 . Рецензируемый обзор equation discovery, symbolic regression, интерпретируемых моделей и closed-loop scientific discovery; подчёркивает разрыв между автономностью поиска и представлением результата в формализме, доступном специалисту для проверки.
- Pruthi, P. & Jensen, D. (2025), *Compositional Models for Estimating Causal Effects*, Proceedings of the Fourth Conference on Causal Learning and Reasoning, PMLR 275:1365–1404. https://proceedings.mlr.press/v275/pruthi25a.html . Композиционный подход к оценке индивидуальных потенциальных исходов и причинных эффектов в структурированных системах с неоднородными компонентами; экспериментальные преимущества показаны в определённых evaluation environments.
- Brum, B. R., Lober, L., Previdelli, I. & Rodrigues, F. A. (2026), *Discovering equations from data: symbolic regression in dynamical systems*, Journal of Physics: Complexity 7, 012001. https://doi.org/10.1088/2632-072X/ae3eed . Сравнение пяти методов symbolic regression на девяти процессах; восстановление исходных форм уравнений зависит от конкретных задач и benchmark.
- Palakonda, V. et al. (2026), *A Comprehensive Survey on Symbolic Regression: State-of-the-Art Approaches, Key Applications, Benchmark Evaluations, and Future Research Directions*, Archives of Computational Methods in Engineering. https://doi.org/10.1007/s11831-026-10681-w . Обзор более 300 методов, включая deterministic, metaheuristic, neural-symbolic и hybrid подходы; отмечает search complexity, overfitting, high-dimensional scaling и интерпретируемость.
- Dharmakeerthi, K., Hur, Y. & Liang, T. (2026), *Learning When the Concept Shifts: Confounding, Invariance, and Dimension Reduction*, Journal of the American Statistical Association 121(554), 1000–1012. https://doi.org/10.1080/01621459.2026.2656457 . Исследует инвариантные представления и concept shift при ненаблюдаемом смешении в заданной линейной структурной причинной модели.
- Guimerà, R., Cohrs, K.-H., Pedreira, S., Sales-Pardo, M. & Camps-Valls, G. (2026), *Causal discovery from Bayesian symbolic regression*, arXiv:2611.12458. https://arxiv.org/abs/2611.12458 . Preprint: ансамбль правдоподобных символических механизмов и posterior inclusion frequencies; требует независимой проверки, не приравнивать к установленному консенсусу.
- Runge, J. et al. (2023), *Discovering causal relations and equations from data*, Physics Reports 1044, 1–68. https://doi.org/10.1016/j.physrep.2023.10.005 . Обзор причинного и уравнительного обнаружения, сочетания наблюдений, вмешательств, симуляций и предметного знания.
- Song, Z. et al. (2025), *Learning Invariant Causal Mechanism from Vision-Language Models*, ICML 2025, PMLR 267:56429–56464. https://proceedings.mlr.press/v267/song25i.html . Исследует инвариантные причинные факторы в CLIP-представлениях при заявленных условиях и доступных интервенционных данных; выводы не универсальны.

**Правило переноса в IThink:** повторяемая зависимость — кандидат, символическая формула — модель, вмешательство — отдельное причинное свидетельство, воспроизведение в нескольких средах — ограниченное подтверждение инвариантности. Композиция механизмов требует самостоятельной проверки взаимодействий, обратных связей, интерфейсов и системного результата. Не смешивать её с композицией исполнимых навыков AL-AR04-121.


## 20. Разложение причинного вклада и атрибуция взаимодействующих механизмов
→ `37_CAUSAL_HYPOTHESIS_TESTING_WITH_INTERVENTIONS` · `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION` · `41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES` · `42_VERSIONED_CONCEPT_AND_KNOWLEDGE_MODEL_REVISION` · `43_HIDDEN_VARIABLE_AND_LATENT_STRUCTURE_DISCOVERY` · `44_DISCOVERY_AND_COMPOSITION_OF_CAUSAL_MECHANISMS` · практический рецепт `45_CAUSAL_CONTRIBUTION_DECOMPOSITION_AND_ATTRIBUTION`

- Gervais, Lefebvre & Moodie (2025), *Causal mediation analysis with two mediators: A comprehensive guide to estimating total and natural effects across various multiple mediators setups*, Psychological Methods. https://doi.org/10.1037/met0000781 . Методическое руководство по двум посредникам, в том числе причинно зависимым и независимым; оценки требуют конкретных определений и предпосылок.
- Abécassis et al. (2026), *Causal mediation analysis with one or multiple mediators: A comparative study*, Psychological Methods. https://doi.org/10.1037/met0000799 . Сравнение оценивателей на симуляциях и прикладном наборе; акцент на постановке валидной задачи и проверке идентификации.
- Kim & Thoemmes (2026), *A Systematic Literature Review of Causal Mediation Analysis in Social Psychology*, Collabra: Psychology 12(1), 171584. https://doi.org/10.1525/collabra.171584 . Систематический обзор выявляет распространённые ошибки практики: недостаточная работа с взаимодействиями, временным порядком и анализом чувствительности.
- Triantafyllou et al. (2025), *Counterfactual Effect Decomposition in Multi-Agent Sequential Decision Making*, ICML 2025, PMLR 267:60072–60098. https://proceedings.mlr.press/v267/triantafyllou25a.html . Разделяет влияние действия через последующие действия агентов и через динамику состояния; эмпирические результаты относятся к указанным симуляторам.
- Wang et al. (2026), *CausalCACTUS: A Causally Consistent and Context-Aware Framework for Counterfactual Explanations*, Machine Learning 115:233. https://doi.org/10.1007/s10994-026-07155-2 . Интегрирует причинную структуру и контекст в генерацию контрфактических объяснений; требует заданной/изученной SCM и не отменяет проверку её качества.
- Ng et al. (2025), *Causal SHAP: Feature Attribution with Dependency Awareness through Causal Discovery*, IJCNN 2025. https://doi.org/10.1109/IJCNN64981.2025.11228295 . Пример causal-aware feature attribution; не является основанием считать SHAP причинным по умолчанию.
- Bilodeau et al. (2024), *Impossibility Theorems for Feature Attribution*, PNAS 121(2), e2304406120. https://doi.org/10.1073/pnas.2304406120 . Формальные ограничения методов атрибуции и важность конкретной целевой задачи.
- Yang et al. (2025), *Causal Mediation Analysis for Integrating Exposure, Genomic, and Phenotype Data*, Annual Review of Statistics and Its Application 12:337–360. https://doi.org/10.1146/annurev-statistics-040622-031653 . Обзор mediation анализа для многомерных данных.

**Правило переноса в IThink:** сначала определить estimand и причинную структуру, затем проверить идентифицируемость, и только после этого оценивать эффекты и распределять их между путями. Предсказательная атрибуция, causal mediation и контрфактическое разложение — разные продукты анализа. Неидентифицируемый вклад и нераспределённый остаток должны сохраняться, а не заполняться искусственными процентами.


## 21. Проверка причинной инвариантности и переносимости механизмов между средами
→ `37_CAUSAL_HYPOTHESIS_TESTING_WITH_INTERVENTIONS` · `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION` · `41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES` · `42_VERSIONED_CONCEPT_AND_KNOWLEDGE_MODEL_REVISION` · `43_HIDDEN_VARIABLE_AND_LATENT_STRUCTURE_DISCOVERY` · `44_DISCOVERY_AND_COMPOSITION_OF_CAUSAL_MECHANISMS` · `45_CAUSAL_CONTRIBUTION_DECOMPOSITION_AND_ATTRIBUTION` · практический рецепт `46_CAUSAL_MECHANISM_INVARIANCE_AND_TRANSPORTABILITY`

- Peters, J., Bühlmann, P. & Meinshausen, N. (2016), *Causal inference by using invariant prediction: identification and confidence intervals*, Journal of the Royal Statistical Society: Series B 78(5), 947–1012. https://doi.org/10.1111/rssb.12167 . Метод invariant causal prediction при нескольких средах и конкретных предположениях; не универсальная гарантия.
- Nastl, V. Y. & Hardt, M. (2024), *Do causal predictors generalize better to new domains?*, NeurIPS 2024. https://papers.neurips.cc/paper_files/paper/2024/hash/3792ddbf94b68ff4369f510f7a3e1777-Abstract-Conference.html . Эмпирическая проверка 16 табличных задач не выявила ожидаемого преимущества causal-feature predictors по точности или снижению domain gap в исследованных данных.
- Yao, D. et al. (2025), *Unifying Causal Representation Learning with the Invariance Principle*, ICLR 2025. https://proceedings.iclr.cc/paper_files/paper/2025/hash/85381f4549b5ddf1d48e2e287d7d3d15-Abstract-Conference.html . Разделяет причинные предпосылки и симметрии/инвариантности данных, на которых фактически основаны многие методы представления.
- Xu, L. & Shao, Y. (2025), *ICRL: independent causality representation learning for domain generalization*, Scientific Reports 15, 11771. https://doi.org/10.1038/s41598-025-96357-0 . Конкретный метод и benchmark-эксперименты; не универсальное подтверждение переносимости.
- Dharmakeerthi, K., Hur, Y. & Liang, T. (2026), *Learning When the Concept Shifts: Confounding, Invariance, and Dimension Reduction*, Journal of the American Statistical Association 121(554), 1000–1012. https://doi.org/10.1080/01621459.2026.2656457 . Concept shift и инвариантные представления при ненаблюдаемом смешении в заданной линейной SCM.
- Zhou, Y. et al. (2026), *Is Spurious Correlation Removal Always Learnable?*, ICML 2026, PMLR 306:165154–165175. https://proceedings.mlr.press/v306/zhou26v.html . Вычислительные ограничения инвариантного обучения и роль разнообразия сред.
- Wang, X. et al. (2026), *Bridging Domain Invariance and Diversity: A Fine-Grained Risk Bound for Domain Generalization*, Journal of Machine Learning Research 27(137), 1–54. https://www.jmlr.org/papers/v27/25-0399.html . Теоретическое разделение invariant, spurious-invariant и domain-variant компонентов в конкретной постановке.
- Zhang, W. et al. (2026), *Generalizing across non-stationary series via learning dynamic causal factors*, Pattern Recognition, article 111928. https://doi.org/10.1016/j.patcog.2025.111928 . Временные и междоменовые сдвиги в нестационарных временных рядах.
- Jalaldoust, K., Bellot, A. & Bareinboim, E. (2025), *Partial Transportability for Domain Generalization*, arXiv:2503.23605. https://arxiv.org/abs/2503.23605 . Preprint о границах целевого риска при частичной транспортируемости; обозначать как препринт.
- *Necessary conditions for valid causal inference from observational data* (2025), Critical Reviews in Toxicology. https://doi.org/10.1080/10408444.2025.2611827 . Методологический обзор внешней валидности, transportability и selection diagrams.
- *Robust Predictive Modeling Under Unseen Data Distribution Shifts: A Methodological Commentary* (2026), Information Systems Research. https://doi.org/10.1287/isre.2022.0537 . Неопределённость и устойчивость прогнозирования при неизвестном сдвиге; прогнозная устойчивость не заменяет причинную идентификацию.

**Правило переноса в IThink:** инвариантность относится к конкретному механизму, переменным, диапазону, времени и набору сред. Отсутствие значимого различия не доказывает эквивалентность; causal predictors не гарантируют лучшего переноса; разнообразие сред и overlap должны оцениваться явно. Различать сдвиг распределений, измерений, отбора, шума и структурного механизма. При недостатке идентификации сохранять частичные границы, альтернативы или отказ от переноса.


## 22. Обнаружение обратных связей, циклических причинных зависимостей и динамических режимов
→ `26` · `33_REPEATED_SEQUENCE_DISCOVERY` · `36_EVENT_BOUNDARY_DETECTION` · `37_CAUSAL_HYPOTHESIS_TESTING_WITH_INTERVENTIONS` · `40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION` · `41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES` · `42_VERSIONED_CONCEPT_AND_KNOWLEDGE_MODEL_REVISION` · `43_HIDDEN_VARIABLE_AND_LATENT_STRUCTURE_DISCOVERY` · `44_DISCOVERY_AND_COMPOSITION_OF_CAUSAL_MECHANISMS` · `45_CAUSAL_CONTRIBUTION_DECOMPOSITION_AND_ATTRIBUTION` · `46_CAUSAL_MECHANISM_INVARIANCE_AND_TRANSPORTABILITY` · практический рецепт `47_FEEDBACK_LOOPS_CYCLIC_CAUSALITY_AND_DYNAMIC_REGIMES`

- Jin, W., Ni, Y., Spence, A. B., Rubin, L. H. & Xu, Y. (2025), *Directed Cyclic Graphs for Simultaneous Discovery of Time-Lagged and Instantaneous Causality from Longitudinal Data Using Instrumental Variables*, Journal of Machine Learning Research 26(22), 1–62. https://www.jmlr.org/papers/v26/23-0272.html . Совместное обнаружение лаговой и потенциально циклической мгновенной причинности; идентифицируемость опирается на дополнительные инструментальные сведения и предпосылки.
- Allione, M., Del Tatto, V. & Laio, A. (2025), *Linear Scaling Causal Discovery from High-Dimensional Time Series by Dynamical Community Detection*, Physical Review Letters 135, 047401. https://doi.org/10.1103/kd73-93cg . Динамические сообщества взаимно влияющих переменных и причинный граф сообществ; демонстрации на дискретных и непрерывных системах до 80 переменных.
- Nathaniel, J., Roesch, C., Buch, J. et al. (2025), *Deep Koopman operators for causal discovery*, Communications Physics 8, 513. https://doi.org/10.1038/s42005-025-02426-1 . Koopman/DMD-подход для нелинейной динамической причинной структуры; показан на модельных системах и ENSO, с ограничениями представления, гиперпараметров и данных.
- Maadi, S. R. & Cripps, S. (2026), *Bayesian Causal Discovery in Directed Cyclic Graphs with Closed-Form Lag Bayes Factors*, Proceedings of UAI 2026, PMLR 337:4205–4231. https://proceedings.mlr.press/v337/maadi26a.html . Байесовское обнаружение циклических contemporaneous графов в грубо дискретизированных longitudinal данных; модельно-зависимый подход к конкурирующим лагам.
- Pillonetto, G., Chen, T. & Ljung, L. (2026), *A unified view of system identification in the learning era*, Nature Reviews Electrical Engineering. https://doi.org/10.1038/s44287-026-00345-z . Обзор идентификации динамических систем по конечным и шумным данным, контроля сложности, неопределённости и длинных прогнозных горизонтов.
- Zhang, X. et al. (2026), *System identification for complex dynamical systems: a survey*, Complex Engineering Systems 6, 13. https://doi.org/10.20517/ces.2026.12 . Обзор нелинейных, сетевых, меняющихся и частично наблюдаемых систем, идентификации, estimation и control.
- Sivaranjani, S. et al. (2026), *Control-oriented system identification: Classical, learning, and physics-informed approaches*, Annual Reviews in Control 62, 101067. https://doi.org/10.1016/j.arcontrol.2026.101067 . Сравнивает классическую, обучаемую и physics-informed идентификацию с точки зрения пригодности моделей для управления.
- Paldino, G. M. & Bontempi, G. (2026), *Causal discovery in multivariate time series through mutual information featurization*, International Journal of Forecasting 42(4), 1357–1380. https://doi.org/10.1016/j.ijforecast.2026.05.001 . Альтернативный метод анализа нелинейных многомерных временных рядов через информационные признаки; не универсальное доказательство циклической причинности.
- Wang, L. et al. (2024), *A survey of causal discovery based on functional causal model*, Engineering Applications of Artificial Intelligence 133, 108258. https://doi.org/10.1016/j.engappai.2024.108258 . Обзор функциональных причинных моделей и классов causal discovery.

**Правило переноса в IThink:** циклические причинные графы и DAG — разные классы представления; лаговые и мгновенные рёбра нужно хранить отдельно. SCC выявляет циклы в заданном графе, но сама по себе не доказывает физическую обратную связь. Проверять общий драйвер, скрытые состояния, измерительные задержки, дискретизацию и замкнутое управление. Наличие цикла не доказывает устойчивость/неустойчивость; прогнозный fit не доказывает причинную структуру.


## 23. Причинные события, переключения режимов и критические переходы
Практический алгоритм: `docs/human-thought-algorithms/48_CAUSAL_EVENTS_REGIME_SWITCHES_AND_CRITICAL_TRANSITIONS.md`.

- Dakos, V. et al. (2024), *Tipping point detection and early warnings in climate, ecological, and human systems*, Earth System Dynamics 15, 1117–1135. https://doi.org/10.5194/esd-15-1117-2024 . Обзор реального применения ранних индикаторов и ограничений.
- Xu, R. et al. (2025), *Change-point detection with deep learning: A review*, Journal of Big Data 12, 154–176. https://doi.org/10.1007/s42524-025-4109-z . Обзор глубоких методов обнаружения точек изменения, интерпретируемости и переносимости.
- Gao, S. et al. (2025), *Causal Discovery-Driven Change Point Detection in Time Series*, AISTATS 2025, PMLR 258:3754–3762. https://proceedings.mlr.press/v258/gao25g.html . Причинно-структурный двухэтапный подход к обнаружению изменений компонентов временного ряда.
- Masuda, N., Aihara, K. & MacLaren, N. G. (2024), *Anticipating regime shifts by mixing early warning signals from different nodes*, Nature Communications 15, 1086. https://doi.org/10.1038/s41467-024-45476-9 . Комбинирование сигналов разных узлов сетевой системы.
- Clarke, J. et al. (2026), *Conditions for skilful spatial and temporal tipping point early warning signals*, Journal of Physics: Complexity 7, 025007. https://doi.org/10.1088/2632-072X/ae6217 . Условия применимости пространственных и временных ранних сигналов.
- Liu, Q.-Z. et al. (2026), *Early warning signals for tipping points in complex climate systems*, Advances in Climate Change Research. https://doi.org/10.1016/j.accre.2026.09.002 . Обзор CSD, нелинейных и data-driven методов и их практических ограничений.
- Fang, S. et al. (2026), *Tipping points and cascading transitions: methods, principles, and evidence*, National Science Review 13(20), nwag478. https://doi.org/10.1093/nsr/nwag478 . Обзор bifurcation-, noise- и rate-induced tipping и каскадных переходов.
- Li, J., Wang, J. & Yu, Y. (2026), *Change-Point Detection and Its Modern Applications*, Annual Review of Statistics and Its Application 13, 421–438. https://doi.org/10.1146/annurev-statistics-041124-044143 . Современный обзор статистического обнаружения точек изменения.
- Sanders, P. A. & Bastiaansen, R. (2026), *Early warning of critical transitions: Distinguishing tipping points from turing destabilizations*, Physica D. https://doi.org/10.1016/j.physd.2026.135300 . Различение tipping и pattern-forming instability по пространственно-временным данным.
- *Time irreversibility as an indicator of approaching tipping points in Earth subsystems* (2025), Communications Earth & Environment. https://doi.org/10.1038/s43247-025-03165-5 . Временная необратимость как альтернативный ранний индикатор; пока перенос требует независимой проверки.
- *Detecting and forecasting tipping points from sample variance alone* (2026), PNAS Nexus. https://academic.oup.com/pnasnexus/article/5/4/pgag126/8654731 . TIPMOC сравнивает линейный и степенной рост дисперсии в определённом классе bifurcation-моделей.
- *Artificial intelligence for detecting early warning signals of critical transitions: Challenges and opportunities* (2026), Discrete and Continuous Dynamical Systems—S. https://doi.org/10.3934/dcdsi.P260202 . Ограничения AI-предупреждений: мало меток, sim-to-real gap, интерпретируемость и оценка полезности решения.
- *Early warnings of critical transitions through vector autoregression: lessons from multiscale systems* (2026), Journal of Physics: Complexity. https://doi.org/10.1088/2632-072X/aec64f . VAR для многомасштабных систем и случаи, когда осцилляции скрывают классические CSD-сигналы.
- *Statistical warning indicators for the termination of oscillations in dynamical systems with slow periodic forcing* (2026), Journal of Physics: Complexity. https://doi.org/10.1088/2632-072X/aec651 . Предупреждающие признаки прекращения колебаний при медленном периодическом forcing.

**Правило переноса в IThink:** change point ≠ tipping point; изменение наблюдаемого распределения ≠ смена причинного механизма; variance/autocorrelation ≠ универсальное раннее предупреждение. Разделять measurement change, drift, external forcing, regime switch и критический переход. Для EWS обязательно оценивать false alarms, missed events, lead time и calibration; для каскадов проверять сетевые пути и общий драйвер.


## 24. Восстановление последовательностей состояний, событий и действий по наблюдаемым следам
Практический алгоритм: docs/human-thought-algorithms/49_RECONSTRUCTION_OF_STATE_EVENT_AND_ACTION_SEQUENCES.md.

- Brzychczy, E. et al. (2025), *Process mining on sensor data: a review of related works*. Knowledge and Information Systems 67, 4915–4948. https://doi.org/10.1007/s10115-024-02297-y . Обзор 36 работ; сенсорные потоки требуют предобработки, распознавания активности, абстрагирования событий и контекстуализации.
- Lepsien, A. et al. (2026), *Uncertainty in Process Mining: Survey and Conceptual Framework*. ACM Computing Surveys 58(16), Article 403. https://doi.org/10.1145/3839360 . Обзор 34 публикаций; неопределённость может быть в event log и в обработке, нужна явная модель источников и обработки неопределённости.
- Hoffman, G., Bhattacharjee, T. & Nikolaidis, S. (2024), *Inferring Human Intent and Predicting Human Action in Human–Robot Collaboration*. Annual Review of Control, Robotics, and Autonomous Systems 7, 73–95. https://doi.org/10.1146/annurev-control-071223-105834 . Обзор Bayesian/MDP и скрытых состояний для вывода намерений; ограничения области, краткосрочности и адаптации человека.
- Norouzifar, A., Dees, M. & van der Aalst, W. (2026), *Rule-guided process discovery*. Data & Knowledge Engineering 161, 102508. https://doi.org/10.1016/j.datak.2025.102508 . Объединение журналов и доменных правил для открытия модели процесса.
- García-Uribe, C. & López-Mellado, E. (2025), *Discovering discrete event processes through event clustering*. Information Sciences 718, 122366. https://doi.org/10.1016/j.ins.2025.122366 . Извлечение сетей процессов из трасс, включая невидимые (silent) переходы.
- Burattin, A. et al. (2026), *A framework for purpose-guided event logs generation*. Data & Knowledge Engineering, 102526. https://doi.org/10.1016/j.datak.2025.102526 . Генерация журналов под discovery, what-if и conformance checking; основа для контролируемых синтетических тестов.
- Genga, L. & Winter, K. (2025), *Artificial intelligence in conformance checking: state of the art and research agenda*. Process Science 2, 9. https://doi.org/10.1007/s44311-025-00015-7 . Обзор применения AI для проверки соответствия поведения модели журналам.
- *SMT Techniques for Data-Aware Process Mining* (2025). KI - Künstliche Intelligenz. https://doi.org/10.1007/s13218-025-00890-z . Логические ограничения и проверка соответствия для моделей процессов с данными.
- *Enhancing next activity prediction in process mining with Retrieval-Augmented Generation* (2025). Information Systems. https://www.sciencedirect.com/science/article/pii/S0306437925001280 . RAG-подход к предсказанию следующих активностей; авторы отмечают чувствительность к interleaving и concept drift.
- *A systematic review of synthetic event data generation: overview, challenges, and research directions* (2026). Process Science. https://link.springer.com/article/10.1007/s44311-026-00060-w . Систематический обзор 52 работ; синтетические журналы полезны для benchmark, но есть компромисс контролируемости и реализма.

**Правила переноса в IThink:** исходный журнал отделять от интерпретации; сенсорный сигнал не равен событию; временной порядок не равен причинности; неизвестный переход не равен доказанному silent transition; действие не доказывает намерение; альтернативные сегментации и модели сохраняются, пока наблюдения не различают их.


## 25. Выделение повторяющихся структур поведения и формирование обобщённых процедур
Практический алгоритм: docs/human-thought-algorithms/50_RECURRING_BEHAVIOR_PATTERNS_AND_GENERALIZED_PROCEDURES.md.

- Ouarem, O., Nouioua, F. & Fournier-Viger, P. (2024), *A survey of episode mining*. WIREs Data Mining and Knowledge Discovery 14(2), e1524. https://doi.org/10.1002/widm.1524 . Обзор задач и методов episode mining, включая частотные эпизоды и варианты их определения.
- Mavroudopoulos, I., Tsichlas, K. & Gounaris, A. (2025), *Sequential pattern detection: similarities and differences across various fields*. Data Mining and Knowledge Discovery 39, 38. https://doi.org/10.1007/s10618-025-01110-w . Унифицирует понятия поиска паттернов в CEP, SPM, string matching и process mining.
- Chen, Z. & Gan, W. (2024), *Towards episode rules with non-overlapping frequency and targeted mining*. Information Sciences 678, 121028. https://doi.org/10.1016/j.ins.2024.121028 . Неперекрывающаяся частота и anti-monotonicity; основание явно фиксировать правила подсчёта вхождений.
- Oulad-Naoui, S., Cherroun, H. & Ziadi, D. (2025), *Order, subset construction and sequential pattern mining*. Information Sciences 717, 122348. https://doi.org/10.1016/j.ins.2025.122348 . Формализация последовательного поиска паттернов через автоматы и конструкции подмножеств.
- Wu, Y. et al. (2025), *OER-Miner: One-Off Episode Rule Mining for Process Event Logs*. IEEE Transactions on Emerging Topics in Computing 13(4), 1497–1509. https://doi.org/10.1109/TETC.2025.3607892 . Поиск one-off episode rules; опубликованная оценка на девяти открытых логах и промышленном журнале.
- Cerna, D. M. & Kutsia, T. (2023), *Anti-unification and Generalization: A Survey*. IJCAI 2023, 6563–6573. https://doi.org/10.24963/ijcai.2023/736 . Обзор антиунификации как формальной операции обобщения структур и её применений.
- *Symbolic metaprogram search improves learning efficiency and explains rule learning in humans* (2024). Nature Communications 15, 6847. https://doi.org/10.1038/s41467-024-50966-x . Anti-unification используется для выравнивания общей структуры правил и построения обобщающих программ.
- Ferreira, M. et al. (2025), *Program Synthesis From Partial Traces*. PLDI 2025. https://doi.org/10.1145/3729316 . Синтез программ по частичным трассам; стоимость/сложность используется для ограничения переобобщения. Полный текст и артефакты требуют отдельного изучения перед реализацией.
- *A benchmarking study on process model forecasting: univariate vs. multivariate approaches* (2025). Process Science. https://doi.org/10.1007/s44311-025-00031-7 . Раздельные измерения fitness, precision, generalization и simplicity для процессных моделей.

**Правила переноса в IThink:** повторяемость создаёт кандидата паттерна, но не доказывает причинность или необходимость; поддержка считается по независимым экземплярам; gap/overlap/partial-order semantics задаётся явно; обобщение сохраняет контекст, варианты, отрицательные примеры и ограничения; антиунификация не гарантирует полезность результата; fitness, precision, generalization и simplicity измеряются раздельно.


## 26. Контекстный выбор процедур и безопасная маршрутизация
Практический алгоритм: docs/human-thought-algorithms/51_CONTEXTUAL_PROCEDURE_SELECTION_AND_SAFE_ROUTING.md.

- Lin, Y.-A., Lee, C.-T., Yang, C.-H., Liu, G.-T. & Sun, S.-H. (2024). *Hierarchical Programmatic Option Framework*. Advances in Neural Information Processing Systems 37. DOI: https://doi.org/10.52202/079017-4024 . Предлагает человекочитаемые программы как низкоуровневые options и высокоуровневый селектор для повторного использования программ на подзадачах. Публикация сообщает сравнение на экспериментальных задачах; перенос в IThink требует собственной проверки.
- Iglesias, C. de P., Villalobos Carballo, K. & Bertsimas, D. (2026). *Prescribe-then-Select: Adaptive Policy Selection for Contextual Stochastic Optimization*. Transactions on Machine Learning Research, January 2026. https://openreview.net/forum?id=lFEsAF2I7C . Библиотека допустимых политик и контекстная метаполитика; авторы сообщают результаты на newsvendor и shipment-planning benchmarks. Важный принцип: жёсткая допустимость отделяется от качества выбора.
- Sawarni, A., Jin, J., Whitehouse, J. & Syrgkanis, V. (2026). *Policy Learning with Abstention*. Proceedings of the 29th International Conference on Artificial Intelligence and Statistics, PMLR 300, 4465–4473. https://proceedings.mlr.press/v300/sawarni26a.html . Двухэтапная policy learning схема с abstention; авторы описывают regret guarantees при заданных предпосылках и связь с robust policy learning/safe policy improvement. Эти гарантии не переносятся на IThink без проверки условий.
- Bagaria, A., Abbatematteo, B., Gottesman, O., Corsaro, M., Rammohan, S. & Konidaris, G. (2023). *Effectively Learning Initiation Sets in Hierarchical Reinforcement Learning*. Advances in Neural Information Processing Systems 36. https://papers.nips.cc/paper/2023/hash/e8da56eb93676e8f60ed2b696e44e7dc-Abstract-Conference.html . Показывает взаимозависимость политики option и множества состояний, где её можно запускать; подчёркивает non-stationarity данных при обновлении навыка.
- Diao, H. et al. (2026). *GATOC: Learning temporal abstraction with the option transition graph attention mechanism*. Expert Systems with Applications 299, 130071. DOI: https://doi.org/10.1016/j.eswa.2025.130071 . Представляет историю переходов options как граф, использует агрегацию навыков и планирование завершения/вызова; статья сообщает эксперименты на робототехнических симуляциях и transfer tasks.

**Правила переноса в IThink:** библиотека процедур отделена от селектора; hard constraints, типы, контракты, полномочия и безопасность проверяются до ранжирования; UNKNOWN не считается TRUE; выбор по контексту не предполагает универсально лучшую процедуру; abstention и запрос информации являются полноценными результатами; initiation/termination conditions версионируются; исследовательские regret guarantees и результаты симуляций не считаются валидацией AL-51.


## 27. Независимая проверка выполнимости планов и поиск конфликтов
Практический алгоритм: docs/human-thought-algorithms/52_INDEPENDENT_PLAN_FEASIBILITY_AND_CONFLICT_VERIFICATION.md.

- Tao, X., Martínez-Ortega, J.-F., Lucas-Martínez, N. & San-Emeterio-de-la-Parte, M. (2026). *Multi-agent task and motion planning trends analysis: a survey*. Artificial Intelligence Review 59, 198. DOI: https://doi.org/10.1007/s10462-026-11588-5 . Систематический обзор 60 работ за 2021–2025 годы. Рассматривает интеграцию дискретного task planning с непрерывной motion feasibility, ограничения коммуникации и неопределённость исполнения. В разделе 2.1 описывает plan skeleton и constraint satisfaction, а также task-first, motion-first и interleaved стратегии. Это основание для проверки символического и непрерывного уровней; не валидация AL-52.
- Bercher, P., Sreedharan, S. & Vallati, M. (2025). *A Survey on Model Repair in AI Planning*. Proceedings of IJCAI 2025, Survey Track, 10371–10380. DOI: https://doi.org/10.24963/ijcai.2025/1152 . Различает acquisition моделей предметной области и repair неполных/ошибочных моделей планирования. В AL-52 используется для отдельной классификации дефектов плана и дефектов action model.
- Zhao, P. et al. (2025). *Probabilistic Contingent Planning Based on Hierarchical Task Network for High-Quality Plans*. Algorithms 18(4), 214. DOI: https://doi.org/10.3390/a18040214 . Предлагает probabilistic contingent HTN planner для частично наблюдаемых сред, с ветвями по возможным наблюдениям и оценкой стоимости; авторы сообщают эмпирическую оценку своего метода. AL-52 заимствует необходимость проверять покрытие contingencies, но не переносит без проверки их модель/эвристики.
- *A Survey of Optimization-Based Task and Motion Planning: From Classical to Learning Approaches* (2025). IEEE/ASME Transactions on Mechatronics 30(4), 2799–2825. DOI: https://doi.org/10.1109/TMECH.2024.3452509 . Обзор оптимизационных подходов к TAMP, включая символическое планирование, trajectory optimization, их взаимодействие, иерархические и распределённые схемы. Служит основанием для отдельной проверки параметров и траекторий.
- Bercher, P. (2022). *Hierarchical Planning and Reasoning about Partially Ordered Plans — From Theory to Practice*. Обзор HTN и POCL planning, включая составные/примитивные задачи и причинные связи. https://bercher.net/publications/2022/Bercher2022SurveyOfOwnWork.pdf . Поддерживает сохранение частичного порядка и проверку угроз причинным связям.

**Правила переноса в IThink:** проверка выполняется по зафиксированной версии плана и модели; символическая достижимость не доказывает непрерывную/физическую реализуемость; проверка относительно ошибочной модели не доказывает соответствие миру; solver timeout/unknown не трактуется как успех; все contingencies должны иметь наблюдаемые условия; отчёт AL-52 не является разрешением на исполнение.


## 28. Локализация причин невыполнимости планов и ограниченное исправление моделей
Практический алгоритм: `docs/human-thought-algorithms/53_LOCALIZATION_OF_PLAN_INFEASIBILITY_AND_CONSTRAINT_PRESERVING_REPAIR.md`.

- Bercher, P., Sreedharan, S. & Vallati, M. (2025). *A Survey on Model Repair in AI Planning*. Proceedings of IJCAI 2025, Survey Track, pp. 10371–10380. DOI: https://doi.org/10.24963/ijcai.2025/1152 . Различает получение модели предметной области с нуля и исправление неполных/ошибочных моделей планирования; систематизирует постановки repair и критерии оценки. Основание для разделения model acquisition и model repair, но не доказательство полноты алгоритма IThink.
- Welt, M., Lodemann, A., Olz, C., Bercher, P. & Glimm, B. (2025). *Calculating Optimal Corrections for Unsolvable Planning Problems*. ECAI 2025, Frontiers in Artificial Intelligence and Applications 413, pp. 4637–4644. DOI: https://doi.org/10.3233/FAIA251368 . Предлагает cardinality-minimal correction в конкретной формализации SAS+ для невыполнимых задач; использует hitting-set duality и сравнивает с перебором подмножеств на модифицированных задачах IPC 2016. Минимальность относится к заданному объекту/операции коррекции и не переносится как универсальная оптимальность.
- Bavandpour, N. K., Lauer, P., Lin, S. & Bercher, P. (2025). *Repairing Planning Domains Based on Lifted Test Plans*. ECAI 2025, Frontiers in Artificial Intelligence and Applications 413, pp. 4774–4781. DOI: https://doi.org/10.3233/FAIA251385 . Исследует domain repair по lifted test plans с частично неуточнёнными параметрами действий; авторы сообщают экспериментальные результаты на задачах статьи. Основание для сохранения частичной конкретизации и пространства допустимых подстановок.
- Liu, R., Li, R., Dong, Q., Wan, G., Jiang, M., Wang, Y. & Zeng, P. (2026). *Bridging the semantic gap: Trajectory-guided domain repair for reliable planning*. Robotics and Computer-Integrated Manufacturing 101, 103290. DOI: https://doi.org/10.1016/j.rcim.2026.103290 . Предлагает выбирать информативные траектории и локализовать различие между дефектом предусловия действия и отсутствующим эффектом предыдущего действия; статья сообщает эксперименты на 12 бенчмарках, промышленных симуляциях и физическом роботе. Результаты не являются проверкой IThink и не переносятся без воспроизведения.
- Cai, C.-H., Sun, J. & Dobbie, G. (2025). *The automation of design model repair*. Science of Computer Programming 245, 103313. DOI: https://doi.org/10.1016/j.scico.2025.103313 . Рассматривает model checking и операторы вставки/изменения/удаления для автоматизированного ремонта design models; служит дополнительным основанием для типизированных операторов изменения и проверки моделей.

**Правила переноса в IThink:** сохранять исходную цель и snapshot плана; различать невыполнимость и UNKNOWN/timeout; отделять план от action model, world model, ограничений, данных и среды; не считать первую точку нарушения первопричиной; хранить конкурирующие гипотезы; применять hitting sets/MaxSAT/SMT только с указанием формализма и гарантий; минимальность считать только внутри разрешённого пространства изменений; не ослаблять hard constraints; каждый кандидат полностью перепроверять AL-52; solver success не является разрешением на исполнение. Все эксперименты AL-53-01–26 остаются планами и не заявляются выполненными.


## 29. Устойчивость выводов к композиции, порядку и группировке свидетельств
Практический алгоритм: `docs/human-thought-algorithms/54_EVIDENCE_COMPOSITION_ORDER_AND_GROUPING_ROBUSTNESS.md`.

- Roh, J. & Bae, K. (2026). *Diagnosing judgment flip risk of large language models in fact verification under conflicting evidence*. ETRI Journal 48(5), 838–851. DOI: https://doi.org/10.4218/etrij.2026-0242 . Опубликовано online 7 октября 2026 года. Flip-rate protocol для оценки изменения корректных baseline judgments при изменении доли, количества и порядка supporting/refuting passages; шесть моделей, FEVER и SciFact. Эффекты CoT, independent evidence judgment и stance-grouped presentation зависят от модели и домена; stance-grouped prompting показал наиболее последовательное снижение flip rate среди проверенных методов, но не устранил все уязвимости. Ограничения: два датасета, максимум шесть passages и конкретные условия построения/оценки свидетельств.
- Salhi, Y. (2026). *Splitting Meanings: A Unified View on Paraconsistency and Inconsistency Measurement*. Proceedings of IJCAI 2026, pp. 4035–4043. DOI: https://doi.org/10.24963/ijcai.2026/449 . Модульная логическая рамка для paraconsistent entailment и измерения противоречивости; контекстные маркеры и abnormality functions позволяют формально различать контексты и формы inconsistency. Не является готовой реализацией алгоритма IThink.
- Akasiadis, C. et al. (2025 online; 2026 issue). *Detecting and Fixing Inconsistencies in Large Knowledge Graphs*. The European Journal on Artificial Intelligence 39(2), 251–269. DOI: https://doi.org/10.1177/30504554251353512 . Модульное разбиение больших knowledge graphs и параллельная обработка для поиска/исправления несогласованностей; эмпирическая оценка на двух датасетах. Задача KG consistency не тождественна композиционной устойчивости ответа.
- Chhetri, T. R. et al. (2025). *Bridging the Scientific Knowledge Gap and Reproducibility: A Survey of Provenance, Assertion and Evidence Ontologies*. Companion Proceedings of WWW 2025, pp. 924–928. DOI: https://doi.org/10.1145/3701716.3715483 . Обзор 23 онтологий: 13 для assertions/evidence и 10 для provenance. Поддерживает явное разделение утверждений, свидетельств и происхождения.
- Nentidis, A. et al. (2025). *Dealing with Inconsistency for Reasoning over Knowledge Graphs: A Survey*. arXiv:2502.19023. https://arxiv.org/abs/2502.19023 . Препринт-обзор трёх направлений: обнаружение несогласованности, исправление и inconsistency-tolerant reasoning. Не выдавать за рецензируемую публикацию.

**Правила переноса в IThink:** измерять отдельно стабильность к порядку, составу, количеству, группировке и дубликатам; не переставлять временные/причинные/процедурные последовательности как семантически нейтральные; дубликаты не считать независимыми свидетельствами; при отсутствии эталона использовать Judgment Change Rate, а не ошибочный Flip Rate; стабильность не доказывает истинность; все преобразования и seed сохранять; не продвигать знание автоматически. Все EXP-54-01–24 являются планом, а не выполненными испытаниями.


## 30. Обнаружение динамической зависимости источников и частичной независимости свидетельств
Практический алгоритм: `docs/human-thought-algorithms/55_DYNAMIC_SOURCE_DEPENDENCE_AND_PARTIAL_INDEPENDENCE_DISCOVERY.md`.

- Zhang, H., Wang, S., Chen, L., Li, X., Gao, Q. & Sheng, Q. Z. (2026). *Reliable Truth Discovery for Dynamic and Dependent Sources*. IEEE Transactions on Knowledge and Data Engineering, 38(1), 546–561. DOI: https://doi.org/10.1109/TKDE.2025.3631376 . Модели Depen_Simple, Depen_Complex и Depen_Dynamic на основе HMM для простой, частичной и динамической зависимости источников; исследуются accuracy, coverage и dependence, эксперименты проведены на трёх реальных наборах данных. Поддерживает временное моделирование зависимости, но не делает HMM универсальным методом.
- Menotti, L. et al. (2025). *Provenance-driven nanopublications: representing source lineage and trust networks for multi-source assertions*. International Journal on Digital Libraries 26, Article 24. DOI: https://doi.org/10.1007/s00799-025-00431-x . PROV-K и расширенная модель nanopublications для происхождения многосоставных утверждений, supporting/conflicting evidence и trust relationships; авторы сообщают о 197,511 assertions и демонстрационном trust network более чем для 45,000 фактов. Источник обосновывает схему provenance, а не временную модель AL-55.
- Konstantinidis, I. (2026). *Echo chamber dynamics and influence aware evidence aggregation for epistemic integrity in knowledge based systems*. Discover Artificial Intelligence 6, Article 1628. DOI: https://doi.org/10.1007/s44163-026-02245-5 . Influence-Indexed Evidence Graph, effective independent evidence и bounded confidence propagation; четыре контролируемых синтетических сценария и полуреалистичный кейс 500 claims FEVER. Результаты по confidence inflation относятся к условиям данной статьи и не являются универсальной гарантией или независимой репликацией.
- Chhetri, T. R. et al. (2025). *Bridging the Scientific Knowledge Gap and Reproducibility: A Survey of Provenance, Assertion and Evidence Ontologies*. Companion Proceedings of WWW 2025, pp. 924–928. DOI: https://doi.org/10.1145/3701716.3715483 . Обзор 23 онтологий для assertions/evidence/provenance; поддерживает раздельное представление происхождения и содержания.
- *Static analysis by abstract interpretation against data leakage in machine learning* (2025). https://www.sciencedirect.com/science/article/pii/S0167642325000772 . Статический анализ происхождения данных и многошаговых преобразований для выявления train/test leakage. Полный текст в текущем аудите недоступен; библиографические сведения и методику следует дополнительно проверить перед более детальным использованием.

**Правила переноса в IThink:** temporal dependence — отдельное состояние, а не постоянный рейтинг источника; partial independence оценивается на уровне конкретных сообщений; accuracy, coverage и dependence остаются разными величинами; корреляция/сходство/временное предшествование не доказывают копирование; common cause всегда рассматривается как альтернатива; explicit lineage и inferred edges хранятся отдельно; HMM сравнивается с альтернативами; inferred dependence не меняет trust/confidence и постоянную память автоматически. Все EXP-55-01–20 являются планом, а не выполненными испытаниями.


## 31. Прослеживание и распространение неопределённости и ошибок через преобразования информации
Практический алгоритм: `docs/human-thought-algorithms/56_UNCERTAINTY_AND_ERROR_PROPAGATION_THROUGH_INFORMATION_TRANSFORMATIONS.md`.

- Joint Committee for Guides in Metrology (JCGM). *JCGM 100:2008 — Evaluation of measurement data: Guide to the expression of uncertainty in measurement (GUM).* DOI: https://doi.org/10.59161/JCGM100-2008E . Базовая измерительная модель, распространение неопределённости, чувствительность и ковариации.
- JCGM. *JCGM 101:2008 — Propagation of distributions using a Monte Carlo method.* DOI: https://doi.org/10.59161/JCGM101-2008 . Распространение совместного распределения входов через математическую модель методом Монте-Карло.
- JCGM. *JCGM 100:2008/Amd.1:2026 — Amendment 1: Nonlinearity in measurement models.* DOI: https://doi.org/10.59161/PPDI3267 . Официальный каталог BIPM включает поправку 2026 года по существенной нелинейности измерительных моделей. При такой нелинейности нельзя без проверки ограничиваться первым порядком.
- van Leeuwen, P. J., Chiu, J.-Y. C. & Yang, C.-K. K. (2025). *Uncertainty quantification for deep learning*. Environmental Data Science 4, e53. DOI: https://doi.org/10.1017/eds.2025.10027 . Рассматривает неопределённость входов, train/test data, весов и несовершенства ML-модели; включает реальное приложение к прогнозу cloud microphysics.
- Mezzi, E., Papotti, A., Massacci, F. & Tuma, K. (2025). *Risks of ignoring uncertainty propagation in AI-augmented security pipelines*. Risk Analysis 45(12), 4469–4489. DOI: https://doi.org/10.1111/risa.70059 . Формализует перенос неопределённости через составной AI-процесс и симулятор; авторы отмечают ограничения обобщения и необходимость испытаний на реальной системе.
- Kaparounakis, O. & Stanley-Marbell, P. (2026). *Digital methods to quantify sensor output uncertainty in real time*. Communications Engineering 5, Article 135. DOI: https://doi.org/10.1038/s44172-026-00679-4 . Динамическая оценка неопределённости сенсорных выходов с переносом неопределённости квантованных параметров калибровки.
- Jungmann, P., Poray, J. & Kumar, A. (2025). *Analytical Uncertainty Propagation in Neural Networks*. IEEE Transactions on Neural Networks and Learning Systems 36(2), 2495–2508. DOI: https://doi.org/10.1109/TNNLS.2023.3347156 . Аналитический перенос aleatoric uncertainty через neural networks; не закрывает автоматически все источники модельной неопределённости.
- Arronde Pérez, D. & Zangl, H. (2025). *Advanced signal processing using automated uncertainty propagation — An educational approach*. Measurement: Sensors 38, Supplement, 101322. DOI: https://doi.org/10.1016/j.measen.2024.101322 . Линейное приближение, Unscented Transform и Monte Carlo в signal processing и sensor/data fusion.
- Xia, H. et al. (2026). *Measurement uncertainty evaluation with small samples: A review and prospect*. Measurement, Article 119031. DOI: https://doi.org/10.1016/j.measurement.2025.119031 . Обзор ограничений оценки неопределённости при малых выборках.

**Правила переноса:** сохранять совместные распределения и ковариации; не предполагать независимость; разделять ошибку и неопределённость; при нелинейности проверять первый порядок; учитывать неопределённость данных, модели и преобразования раздельно; для семантических операций сохранять альтернативы и калибровочные ограничения; точечный выход не стирает неопределённость; отсутствие оценки маркировать UNKNOWN. Все EXP-56-01–20 — план, не выполненные испытания.


## 32. Обнаружение потерянной информации и проверяемое восстановление исходного представления
Практический алгоритм: `docs/human-thought-algorithms/57_LOST_INFORMATION_RECONSTRUCTION_AND_RECOVERABILITY.md`.

- Adcock, B. & Huang, Z. Y. (2025). *How many measurements are enough? Bayesian recovery in inverse problems with general distributions*. NeurIPS 2025. DOI: https://doi.org/10.52202/085713-3252 . Условия устойчивого Bayesian recovery и sample complexity, зависящая от сложности prior, forward operator и шума.
- Jacome, R. et al. (2025). *NPN: Non-Linear Projections of the Null-Space for Imaging Inverse Problems*. NeurIPS 2025. DOI: https://doi.org/10.52202/085713-3973 . Структура null-space как источник неразличимых компонент в undersampled imaging inverse problems.
- Gottschling, N. M. et al. (2026). *On the existence of optimal set-valued decoders and their accuracy bounds for ill-posed inverse problems*. European Journal of Applied Mathematics. DOI: https://doi.org/10.1017/S0956792526100527 . Формальная постановка single-valued/set-valued decoders и границы точности в зависимости от модели наблюдения, класса исходников и шума.
- Aldroubi, A. et al. (2026). *Dynamical Sampling: A Survey*. La Matematica 5, Article 37. DOI: https://doi.org/10.1007/s44007-026-00215-y . Пространственно-временная выборка для восстановления состояния, оператора эволюции и источников динамической системы.
- Bangerth, W. et al. (2026; online 2025). *Estimating and using information in inverse problems*. Inverse Problems and Imaging 24, 1–33. DOI: https://doi.org/10.3934/ipi.2026003 . Информационная плотность на основе posterior variance и адаптивное уточнение сетки в конкретной численной обратной задаче.
- Arai, I. & Itano, T. (2026). *Group-theoretic upper bounds on reconstructability in inverse problems*. Physical Review E 114, 034131. DOI: https://doi.org/10.1103/grfc-4yk9 . Верхние границы восстанавливаемых компонент из структуры представлений группы и оператора наблюдения.
- Jin, R. et al. (2025). *Unique reconstruction for discretized inverse problems: a random sketching approach via subsampling*. Inverse Problems 41, 045010. DOI: https://doi.org/10.1088/1361-6420/adc14e . Условия уникального восстановления дискретизированной обратной задачи через положительность Hessian и число наблюдений.
- Haltmeier, M. & Hwang, G. (2026). *Data-consistent learning of inverse problems*. Handbook of Numerical Analysis 27, 487–506. DOI: https://doi.org/10.1016/bs.hna.2026.03.002 . Data-consistent learning, регуляризация, ill-posedness и null-space networks.
- Lohmann, G. (2026). *Recoverability and Irreversible Information Loss in Physical Inference: Lessons From Quantum Measurement and Climate Reanalysis*. Annalen der Physik 538(4), e00556. DOI: https://doi.org/10.1002/andp.202500556 . Концептуальные принципы recoverability, coarse-graining и достаточности представлений; междисциплинарные переносы требуют самостоятельной проверки.

**Правила переноса в IThink:** сохранять множество допустимых прообразов; разделять существование, единственность, устойчивость и идентифицируемость целевой характеристики; prior/regularization не считать наблюдением; data consistency не считать доказательством оригинальности; null-space и неразличимые компоненты фиксировать явно; дополнительные измерения оценивать по реальному приросту различающей информации; невозможность восстановления маркировать как результат, а не скрывать генерацией. Все EXP-57-01–24 являются планом, не выполненными испытаниями.


## 33. Определение достаточного представления и минимально необходимого набора информации для класса задач
Практический алгоритм: `docs/human-thought-algorithms/58_TASK_SUFFICIENT_MINIMAL_INFORMATION_REPRESENTATION.md`.

- Sevetlidis, V. (2026). *Bayes-Sufficient Representations in Supervised Learning*. arXiv:2606.04045. https://arxiv.org/abs/2606.04045 . Препринт. Bayes-sufficiency определяется относительно распределения и функции потерь; Bayes quotient группирует входы с одинаковым оптимальным действием. Zero-one, squared, Brier и log loss требуют разных целевых статистик.
- Almudévar, A. & Ortega, A. (2026). *Rethinking Disentanglement under Dependent Factors of Variation*. Transactions on Machine Learning Research, February 2026. https://openreview.net/pdf?id=PgwkNC63CS . Minimality/sufficiency при зависимых факторах; ограничения метрик, предполагающих независимость; практические MI-оценки зависят от доступности ground-truth factors и дискретизации.
- Guo, T., Song, Z., Wu, H. & Li, Y. (2026). *Rate–Distortion Limits for Task-Oriented Compression with Side Information*. Entropy 28(6), 593. DOI: https://doi.org/10.3390/e28060593 . Rate–distortion limits для task-oriented/semantic compression с side information и специальными Markov/Gaussian сценариями; classification-oriented image compression.
- Machado de Freitas, J. & Geiger, B. C. (2025). *Trustworthy Representation Learning via Information Funnels and Bottlenecks*. Machine Learning 114, Article 267. DOI: https://doi.org/10.1007/s10994-025-06924-9 . Компромисс utility, invariance, privacy/fairness и reconstruction fidelity; CPFSI с side information и табличные эксперименты.
- Wang, X., Xu, S. & Guo, R. (2026). *The Cost of Compression: A Rate-Distortion Limit on Factual Hallucination*. Findings of ACL: IJCNLP-AACL 2026, 4579–4598. https://aclanthology.org/2026.findings-aacl.232.pdf . Нижняя граница factual error в модели конечной памяти; разделяет compression distortion по наблюдавшимся фактам и missing coverage по ненаблюдавшимся запросам. Выводы ограничены упрощённой моделью случайных несвязанных фактов.
- Almudévar, A. et al. (2025). *Aligning Multimodal Representations through an Information Bottleneck*. MERL Technical Report TR2025-109. https://www.merl.com/publications/docs/TR2025-109.pdf . Sufficiency относительно общего содержания между модальностями и minimality относительно nuisance variation.
- Yang, Y., Liu, L. & Liu, Z. (2026). *Task-Driven learned image compression with explainability preservation for image classification*. Pattern Recognition Letters 203, 22–27. DOI: https://doi.org/10.1016/j.patrec.2026.02.028 . Rate–Task–Explanation objective для компрессии изображений, классификации и сохранения объяснимости.
- *A Unified Information Bottleneck Framework for Multimodal Biomedical Machine Learning* (2026). https://pmc.ncbi.nlm.nih.gov/articles/PMC13114930/ . Multimodal sufficiency/minimality; перед переносом необходимо проверить библиографические метаданные и применимость к конкретным модальностям.

**Правила переноса в IThink:** достаточность задаётся относительно задачи, распределения, функции потерь и side information; сначала проверять достаточность, затем минимальность; decision sufficiency не путать с сохранением всего прогнозного распределения; зависимость факторов не игнорировать; отдельно измерять coverage loss и compression distortion; средняя метрика не скрывает критические группы; privacy/utility/fidelity образуют отдельный многокритериальный компромисс; неизвестные будущие задачи не считаются покрытыми; сохранять путь к более полному слою памяти там, где это допустимо. Все EXP-58-01–24 являются планом, не выполненными испытаниями.


## 34. Долгосрочное получение предпочтений и контекстных параметров с оценкой будущей полезности и временной проверкой
Практический алгоритм: `docs/human-thought-algorithms/59_LONGITUDINAL_PREFERENCE_ACQUISITION_AND_TEMPORAL_VALIDATION.md`.

- Wang, Y. et al. (2026). *Learning What to Ask for Tomorrow: Active Preference Acquisition for Long-Term Personalized Web Agents*. arXiv:2610.31107. https://arxiv.org/abs/2610.31107 . Препринт. Prospective Personalization Value учитывает ожидаемую совокупную полезность предпочтения на будущих задачах минус стоимость вопроса и риск раскрытия; ActiveWebPref, горизонт 20 задач, сравнение APA с current-task VOI. Результаты относятся к контролируемому benchmark.
- Aronsson, L., Rahbar, A. & Haghir Chehreghani, M. (2026). *A Survey on Active Feature Acquisition Strategies*. IJCAI 2026, 7740–7748. DOI 10.24963/ijcai.2026/860. https://ijcai.org/proceedings/2026/860 . Последовательный выбор получения признаков как POMDP; cost-aware, model-based, model-free и hybrid стратегии.
- Gebreegziabher, S. A. et al. (2026). *Stayin’ Aligned Over Time: Towards Longitudinal Human-LLM Alignment via Contextual Reflection and Privacy-Preserving Behavioral Data*. UIST 2026. DOI 10.1145/3830398.3830543. https://hcirxiv.org/2026.uist.68/ . In-situ preference capture, контекстное последующее осмысление, privacy-preserving traces и progressive user-controlled consent; двухнедельное proof-of-concept исследование с 8 участниками.
- Hwang, J. & Lee, H. (2025). *From knowledge tracing to preference tracing: Capturing dynamic user preferences for personalized recommendation*. Electronic Commerce Research and Applications, 101527. DOI 10.1016/j.elerap.2025.101527. https://www.sciencedirect.com/science/article/pii/S1567422325000523 . Компонентное отслеживание изменения предпочтений во времени в рекомендательных системах.
- Guo, Q. et al. (2026). *Towards Natural Personalization: Evaluating Long-Horizon Preference Following in Personalized User-LLM Interactions*. Findings of EMNLP 2026, 51070–51105. DOI 10.18653/2026.findings-emnlp.2378. https://aclanthology.org/2026.findings-emnlp.2378/ . RealPref: 100 синтетических профилей, 1300 предпочтений, четыре формы выражения; сообщается деградация preference following при длинном контексте и неявных предпочтениях.
- Xia, F., Zhang, S. & Wang, X. (2026). *When and How to Ask: Dynamic Preference Elicitation Strategies for Conversational Recommendation*. arXiv:2607.06765. https://arxiv.org/abs/2607.06765 . Препринт. Stage-aware elicitation: attribute-based вопросы на ранних этапах и item-based на более поздних в изученных recommender settings.
- Ziegfeld, L. et al. (2025). *The effect of preference elicitation methods on the user experience in conversational recommender systems*. Computer Speech & Language 89, 101696. DOI 10.1016/j.csl.2024.101696. https://www.sciencedirect.com/science/article/pii/S0885230824000792 . Сравнение способов elicitation и пользовательского опыта.
- Sonee, A. et al. (2025). *Privacy-Preserving Neural Processes for Probabilistic User Modeling*. UAI 2025, PMLR 286:3979–3998. https://proceedings.mlr.press/v286/sonee25a.html . Probabilistic user modeling с uncertainty quantification и differential privacy; privacy–utility trade-off.

**Правила переноса в IThink:** оценивать повторную пользу на будущих задачах отдельно от current-task VOI; учитывать стоимость вопроса, disclosure risk и cognitive burden; не спрашивать обо всех неизвестных параметрах; различать прямые заявления, поведенческие сигналы, ограничения и временные условия; проверять drift на сопоставимых контекстах; согласие на ответ не приравнивать к согласию на долговременное хранение; обеспечивать пропуск, отказ, исправление и отзыв; не выводить чувствительные свойства из косвенного поведения. EXP-59-01–24 не выполнялись.


## 35. Извлечение минимальных конфликтных наборов ограничений и построение пошагового доказательства несовместимости
Практический алгоритм: `docs/human-thought-algorithms/60_MINIMAL_CONFLICT_SET_EXTRACTION_AND_STEPWISE_EXPLANATION.md`.

- Nieuwenhuis, R., Oliveras, A. & Rodríguez-Carbonell, E. (2026). *WhyUnsat: A Practical Explanation Tool*. SAT 2026, LIPIcs, Article 39. DOI 10.4230/LIPIcs.SAT.2026.39. https://doi.org/10.4230/LIPIcs.SAT.2026.39 . Proof-based extraction and trimming of high-level unsatisfiable cores; anytime explanations, gradual reduction to minimality; SAT/LCG/SMT.
- Nguyen, M. A., Mai, T. & Lau, H. C. (2026). *The Voice of the Flow: A Graph-Based Approach for Step-Wise Explanations of Constraint Satisfaction Problems*. CP 2026, LIPIcs, Article 44. DOI 10.4230/LIPIcs.CP.2026.44. https://doi.org/10.4230/LIPIcs.CP.2026.44 . MDD/network-flow-based stepwise and nested explanations, evaluated on graph coloring and nurse rostering.
- Cabezas-Quinto, J. J. et al. (2025). *A Dataset and Experimental Evaluation of a Parallel Conflict Detection Solution for Model-Based Diagnosis*. Data 10(9), 139. DOI 10.3390/data10090139. https://doi.org/10.3390/data10090139 . Dataset, traces and benchmarks for parallel QuickXPlain and minimal conflict extraction.
- Gupta, D. et al. (2025). *Counterfactual Explanations for Unsatisfiable Producer/Consumer Problems*. ExCoS 2025, LIPIcs, Article 1. DOI 10.4230/LIPIcs.ExCoS.2025.1. https://doi.org/10.4230/LIPIcs.ExCoS.2025.1 . Minimal conflict diagnosis and counterfactual explanations of infeasible CSPs.
- *Shapley-Shubik Attribution from Minimal Subsets* (SAT 2026), LIPIcs, Article 33. DOI 10.4230/LIPIcs.SAT.2026.33. https://doi.org/10.4230/LIPIcs.SAT.2026.33 . Attribution from MUS/MCS sets and computational limits of repeated solver calls.
- Wang, M. (2026). *Preference revision and Bayesian updating*. Synthese 207, Article 244. DOI 10.1007/s11229-026-05628-4. https://doi.org/10.1007/s11229-026-05628-4 . Minimal-change preference revision with explicit reference anchors; conceptual boundary for preference conflicts, not SAT diagnosis.
- Bleukx, I. et al. (2025). *Exploiting Symmetries in MUS Computation*. AAAI 2025. https://hverhaeghe.bitbucket.io/pdf/2025/AAAI25-bleukx.pdf . Symmetry-aware MUS computation in explainable constraint solving.
- Bonlarron, A. et al. (2026). *Constraining Generative Models: A Survey from the Constraint Programming Perspective*. IJCAI 2026, Survey Track, 7777–7786. DOI 10.24963/ijcai.2026/864. https://doi.org/10.24963/ijcai.2026/864 . Constraint programming as an independent mechanism for enforcing explicit generation constraints.

**Правила переноса в IThink:** различать arbitrary unsat core, subset-minimal MUS и minimum-cardinality MUS; проверять удаление каждого элемента; отдельно вычислять MCS/MSS и не трактовать их как разрешение отменить требование; строить proof-linked stepwise explanation; проверять совместимость background theory; сохранять UNKNOWN, resource limits и partial enumeration; не путать логический конфликт с ценностным разногласием или физической первопричиной. EXP-60-01–24 не выполнялись.


## 36. Осознанный доступ и глобальная доступность информации
Практический алгоритм: `docs/human-thought-algorithms/61_CONSCIOUS_ACCESS_AND_GLOBAL_INFORMATION_AVAILABILITY.md`.

- Cogitate Consortium et al. (2025). *Adversarial testing of global neuronal workspace and integrated information theories of consciousness*. Nature 642, 133–142. https://www.nature.com/articles/s41586-025-08888-1 . Пререгистрированное сопоставление расходящихся предсказаний GNWT и IIT; не трактовать одну теорию как окончательно доказанную.
- Perera Molligoda Arachchige, A. S., Svet, A. & Svet, M. (2026). *Consciousness in the Brain: An Integrative Review of Contemporary Theories*. Brain Sciences 16(7), 745. https://doi.org/10.3390/brainsci16070745 . Сопоставление GNWT, IIT, RPT, predictive processing, DIT и Memory Theory; сохранять различие access consciousness и phenomenal consciousness.
- Dehaene, S. & Changeux, J.-P. (2011). *Experimental and theoretical approaches to conscious processing*. Neuron 70(2), 200–227. https://doi.org/10.1016/j.neuron.2011.03.018 . Теоретическая и экспериментальная рамка сознательного доступа.
- Lamme, V. A. F. (2006). *Towards a true neural stance on consciousness*. Trends in Cognitive Sciences 10(11), 494–501. https://doi.org/10.1016/j.tics.2006.09.001 . Рекуррентная обработка как отдельная теоретическая линия.

**Правила переноса:** отличать локальную обработку, устойчивый доступ и глобальную маршрутизацию; не отождествлять их с субъективным переживанием; сохранять альтернативные теории, конфликты, происхождение и неопределённость. EXP-61-01–08 не выполнялись.

## 37. Атрибуция действия и сравнение ожидаемого и фактического эффекта
Практический алгоритм: `docs/human-thought-algorithms/62_AGENCY_ATTRIBUTION_AND_ACTION_OUTCOME_COMPARISON.md`.

- Siegel, G. (2025). *The Perceptual Sense of Agency*. Review of Philosophy and Psychology 16, 1473–1499. https://doi.org/10.1007/s13164-025-00788-7 . Self-monitoring и сравнение предсказанного сенсорного следствия действия с фактической обратной связью.
- Zhao, K. et al. (2025). *Cognitive mechanisms underlying sense of agency: Meta-analytic reviews of behavioral and neuroimaging studies*. Psychological Bulletin 151(11), 1307–1335. https://doi.org/10.1037/bul0000497 . Метааналитический обзор механизмов агентности; не сводить агентность к одному сигналу.
- Wen, W., Chang, A. Y.-C. & Imamizu, H. (2024). *The sensitivity and criterion of sense of agency*. Trends in Cognitive Sciences 28(5), 397–399. https://doi.org/10.1016/j.tics.2024.03.002 . Разделять чувствительность и критерий субъективной атрибуции.
- Wen, W. & Imamizu, H. (2022). *The sense of agency in perception, behaviour and human–machine interactions*. Nature Reviews Psychology 1, 211–222. https://doi.org/10.1038/s44159-022-00030-6 . Обзор агентности в восприятии, поведении и взаимодействии человека с машиной.

**Правила переноса:** регистрировать прогноз до действия; отделять команду, подтверждение исполнения и эффект; сравнивать прогноз с наблюдением; проверять внешние причины; не присваивать системе эффект без достаточной причинной трассы. EXP-62-01–10 не выполнялись.

## 38. Метакогнитивная оценка и управление уверенностью
Практический алгоритм: `docs/human-thought-algorithms/63_METACOGNITIVE_EVALUATION_AND_CONFIDENCE_CONTROL.md`.

- Fleming, S. M. (2024). *Metacognition and Confidence: A Review and Synthesis*. Annual Review of Psychology 75, 241–268. https://doi.org/10.1146/annurev-psych-022423-032425 . Уверенность в собственном решении как вывод, зависящий от моделей мира и когнитивной системы; метакогнитивная оценка может расходиться с фактической производительностью.
- Fleming, S. M. (2026). *Towards an integrative neuroscience of metacognition*. Nature Reviews Neuroscience 27, 789–806. https://doi.org/10.1038/s41583-026-01081-x . Синтез данных человека и животных: локальные оценки неопределённости преобразуются в более глобальные self-beliefs и управление на нескольких временных масштабах.

**Правила переноса:** отдельно учитывать точность, калибровку, разрешающую способность, размер выборки, сдвиг домена и цену ошибки; неизвестную калибровку не маскировать числом; уверенность не приравнивать к истинности или полномочию. EXP-63-01–10 не выполнялись.

## 39. Субстратно-независимое когнитивное исполнение
Практический алгоритм: `docs/human-thought-algorithms/64_SUBSTRATE_INDEPENDENT_COGNITIVE_EXECUTION_AND_RESOURCE_ADAPTATION.md`.

**Инженерные основания:** существующие спецификации IThink 00AA (ресурсное управление), 00AB (ошибки и восстановление), 00BB (карта AGI-runtime), AL-AR04-073 (единое когнитивное состояние и runtime), AL-AR04-120/121 (типизированные контракты и композиция навыков). Это архитектурные основания проекта, а не научное доказательство полной переносимости.

**Правила переноса:** контракт алгоритма не зависит от backend-а; смена CPU/GPU/устройства не меняет семантику; недостаток ресурсов не разрешает удалять шаги; миграция сохраняет Cognitive Identity, Working State, provenance, альтернативы и незавершённые действия; совместимость подтверждается тестами на разных устройствах. EXP-64-01–12 не выполнялись.


## 40. Интеграция сознательного состояния и непрерывная модель ситуации
Практический алгоритм: `docs/human-thought-algorithms/65_INTEGRATED_CONSCIOUS_STATE_AND_CONTINUOUS_SITUATION_MODEL.md`.

- Cogitate Consortium et al. (2025). *Adversarial testing of global neuronal workspace and integrated information theories of consciousness*. Nature 642, 133–142. https://www.nature.com/articles/s41586-025-08888-1 . Предварительно зарегистрированное сравнение расходящихся предсказаний; не считать исход доказательством полного объяснения сознания.
- Perera Molligoda Arachchige et al. (2026). *Consciousness in the Brain: An Integrative Review of Contemporary Theories*. Brain Sciences 16(7), 745. https://doi.org/10.3390/brainsci16070745 . Сопоставление GNWT, IIT, RPT, predictive processing и других подходов; различать phenomenal и access consciousness.
- Fleming, S. M. (2026). *Towards an integrative neuroscience of metacognition*. Nature Reviews Neuroscience 27, 789–806. https://doi.org/10.1038/s41583-026-01081-x . Локальные оценки неопределённости и глобальные self-beliefs.
- Mudrik et al. (2025). *Unpacking the complexities of consciousness: Theories and reflections*. Neuroscience & Biobehavioral Reviews 170, 106053. https://doi.org/10.1016/j.neubiorev.2025.106053 . Обсуждение разногласий по предмету объяснения и тестируемости теорий.

**Правила переноса:** единая версионируемая рабочая модель не означает безграничную рабочую память; доступность не равна истинности; функциональная интеграция не доказывает феноменальный опыт. EXP-65-01–10 не выполнялись.

## 41. Генеративная модель мира и контрфактическая симуляция
Практический алгоритм: `docs/human-thought-algorithms/66_GENERATIVE_WORLD_MODEL_AND_COUNTERFACTUAL_SCENARIO_SIMULATION.md`.

- Gerstenberg, T. (2024). *Counterfactual simulation in causal cognition*. Trends in Cognitive Sciences 28(10), 924–936. https://doi.org/10.1016/j.tics.2024.04.012 . Генеративная модель, вмешательство в модель и симуляция последствий.
- Ramadan, M. et al. (2025). *Computational basis of hierarchical and counterfactual information processing*. Nature Human Behaviour 9, 1913–1927. https://www.nature.com/articles/s41562-025-02232-3 . Экспериментальная работа о вычислительных ограничениях иерархической и контрфактической обработки.
- Rappe, S. & Werning, M. (2026). *The role of episodic memory in causal reasoning with counterfactuals*. Philosophical Psychology. https://doi.org/10.1080/09515089.2025.2498738 . Эпизодические следы и конструирование единичных контрфактуалов.
- Schacter, D. L. & Thakral, P. (2024). *Constructive Memory and Conscious Experience*. Journal of Cognitive Neuroscience 36(8), 1567–1577. https://doi.org/10.1162/jocn_a_02201 . Рекомбинация эпизодических деталей поддерживает симуляцию новых будущих событий, но может порождать ошибки памяти.
- Teghil, A., Wiener, M. & Boccia, M. (2026). *Cortical Gradients Support Mental Time Travel into the Past and Future*. Neuropsychology Review 36, 25–42. https://doi.org/10.1007/s11065-025-09662-w . Метаанализ перекрытий и различий сетей, участвующих в воспоминании и моделировании будущего.

**Правила переноса:** сохранять baseline и явное вмешательство; не путать симуляцию с наблюдением; отделять память реальных эпизодов от сценарных следов; проверять причинные предпосылки. EXP-66-01–12 не выполнялись.

## 42. Самостоятельное порождение вопросов и исследовательской повестки
Практический алгоритм: `docs/human-thought-algorithms/67_SELF_GENERATED_QUESTIONS_AND_RESEARCH_AGENDA.md`.

- Ten, A., Oudeyer, P.-Y., Sakaki, M. & Murayama, K. (2025). *The Curious U: Integrating Theories Linking Knowledge and Information-Seeking Behavior*. Open Mind 9, 1763–1785. https://doi.org/10.1162/OPMI.a.41 . Неполное знание и learning progress в информационном поиске.
- *Curiosity and the dynamics of optimal exploration* (2024). Trends in Cognitive Sciences 28(5), 441–453. https://doi.org/10.1016/j.tics.2024.02.001 . Информационная ценность, неопределённость, прогресс обучения и баланс с другими потребностями.
- Schumacher et al. (2025). *How do intellectually curious and interested people learn and attain knowledge?* European Journal of Personality. https://doi.org/10.1177/08902070241309124 . Два пререгистрированных исследования информационного поиска, включая концептуальную репликацию.

**Правила переноса:** вопрос имеет происхождение и проверяемую ценность; curiosity не равна максимизации неожиданности; исследовательский backlog ограничен; автономное исследование не меняет полномочия. EXP-67-01–12 не выполнялись.

## 43. Проверка гипотез и экспериментальный цикл обучения
Практический алгоритм: `docs/human-thought-algorithms/68_HYPOTHESIS_TESTING_AND_EXPERIMENTAL_LEARNING_LOOP.md`.

- Cogitate Consortium et al. (2025). *Adversarial testing of global neuronal workspace and integrated information theories of consciousness*. Nature 642, 133–142. https://www.nature.com/articles/s41586-025-08888-1 . Пример пререгистрированного сравнения конкурирующих гипотез и заранее определённых предсказаний.
- Gerstenberg, T. (2024). *Counterfactual simulation in causal cognition*. Trends in Cognitive Sciences 28(10), 924–936. https://doi.org/10.1016/j.tics.2024.04.012 . Генеративная модель и проверка последствий вмешательства.
- Ten et al. (2025). *The Curious U*. Open Mind 9, 1763–1785. https://doi.org/10.1162/OPMI.a.41 . Информационный поиск и learning progress.
- Fleming, S. M. (2026). *Towards an integrative neuroscience of metacognition*. Nature Reviews Neuroscience 27, 789–806. https://doi.org/10.1038/s41583-026-01081-x . Метакогнитивная оценка и контроль.

**Правила переноса:** прогноз фиксируется до исхода; независимая проверка и holdout отделяются от разработки; изменение модели версионируется и откатывается; код не переписывается автоматически. EXP-68-01–12 не выполнялись.


## 44. Непрерывность когнитивной идентичности и состояния во времени
Практический алгоритм: `docs/human-thought-algorithms/69_COGNITIVE_IDENTITY_AND_TEMPORAL_CONTINUITY.md`.

- Sedikides, C., Hong, E. K. & Wildschut, T. (2023). *Self-Continuity*. Annual Review of Psychology 74, 333–361. https://doi.org/10.1146/annurev-psych-032420-032236 . Психологические формы связи прошлого, настоящего и будущего «я».
- Wardell, V. & Palombo, D. J. (2024). *Stability and malleability of emotional autobiographical memories*. Nature Reviews Psychology 3, 393–406. https://doi.org/10.1038/s44159-024-00312-1 . Автобиографические воспоминания пластичны и могут реконструироваться.
- Schacter, D. L. & Thakral, P. P. (2024). *Constructive Memory and Conscious Experience*. Journal of Cognitive Neuroscience 36(8), 1567–1577. https://doi.org/10.1162/jocn_a_02201 . Конструктивная память и моделирование возможного будущего.
- Davis, O. M., Tippett, L. J. & Addis, D. R. (2026). *Towards a comprehensive understanding of the processes underlying phenomenological continuity*. Philosophical Transactions of the Royal Society B 381:20250162. https://doi.org/10.1098/rstb.2025.0162 . Обзор процессов непрерывности за пределами эпизодической памяти.

**Правила переноса:** операционная преемственность идентификатора не доказывает феноменальное сознание; не сводить непрерывность к одному архиву; реконструкции и симуляции отделять от фактов; разрывы не заполнять вымыслом. EXP-69-01–12 не выполнялись.

## 45. Внутренний диалог и согласование когнитивных позиций
Практический алгоритм: `docs/human-thought-algorithms/70_INTERNAL_DIALOGUE_AND_PERSPECTIVE_COORDINATION.md`.

- *The multifaceted nature of inner speech: Phenomenology, neural correlates, and implications for aphasia and psychopathology* (2025). PubMed PMID 40611622. https://pubmed.ncbi.nlm.nih.gov/40611622/ . Обзор монологических, диалогических, вызываемых и спонтанных форм внутренней речи.
- Liang, T. et al. (2024). *Encouraging Divergent Thinking in Large Language Models through Multi-Agent Debate*. EMNLP 2024. https://aclanthology.org/2024.emnlp-main.992/ . Дебаты могут поддерживать дивергентный поиск, но зависят от механизма и качества судьи.
- *“Tipping the Balance”: Human Intervention in Large Language Model Multi-Agent Debate* (2024). https://doi.org/10.1002/pra2.1034 . Роль механизма человеческого участия и ограниченность синтетического воспроизведения участников.
- Hermans, H. J. M. (2025). *Dialogical Self Theory: Playing with Positions Seriously*. https://doi.org/10.1080/10720537.2025.2554100 . Теоретическая рамка диалогических позиций и её ограничения.

**Правила переноса:** позиции являются процедурами одной Cognitive Identity, а не отдельными внутренними субъектами; повтор аргумента не создаёт независимое свидетельство; разногласие может остаться нерешённым. EXP-70-01–12 не выполнялись.

## 46. Иерархическое абстрагирование и формирование понятий
Практический алгоритм: `docs/human-thought-algorithms/71_HIERARCHICAL_ABSTRACTION_AND_CONCEPT_FORMATION.md`.

- Riveland, R., Pouget, A. & Driscoll, L. (2026). *The compositionality continuum as a principle for studying the neural basis of intelligence*. Nature Neuroscience 29, 2067–2080. https://doi.org/10.1038/s41593-026-02382-1 . Композиционность рассматривается как спектр механизмов и форм представления.
- Li, J.-J. & Collins, A. G. E. (2025). *An algorithmic account for how humans efficiently learn, transfer, and compose hierarchically structured decision policies*. Cognition 254, 105967. https://doi.org/10.1016/j.cognition.2024.105967 . Иерархические политики, обучение, перенос и рекомбинация.
- Corral, D. & Jones, M. (2026). *Encouraging unitary and compositional representations for relational concept learning*. Cognition 266, 106303. https://doi.org/10.1016/j.cognition.2025.106303 . Экспериментальное сравнение унитарных и композиционных представлений.
- Wetzel, M. & Kurtz, K. J. (2025). *Featural relations in concept learning and generalization*. Cognition 261, 106147. https://doi.org/10.1016/j.cognition.2025.106147 . Роль отношений между признаками в обучении понятий.
- Li, J. & Deng, S. W. (2025). *Common and distinct neural substrates of rule- and similarity-based category learning*. Cognition 261, 106143. https://pubmed.ncbi.nlm.nih.gov/40239456/ . Различия rule-based и similarity-based категоризации.

**Правила переноса:** понятие зависит от задачи; IS-A не смешивать со сходством и частью; unitary и compositional представления проверять, а не выбирать заранее; границы обобщения подтверждать holdout и контрпримерами. EXP-71-01–12 не выполнялись.

## 47. Открытие, синтез и проверка новых алгоритмов
Практический алгоритм: `docs/human-thought-algorithms/72_DISCOVERY_SYNTHESIS_AND_VALIDATION_OF_NEW_ALGORITHMS.md`.

- Kramer, S. et al. (2026). *Automated Scientific Discovery: From Equation Discovery to Autonomous Discovery Systems*. Machine Learning 115, article 109. https://doi.org/10.1007/s10994-025-06955-2 . Обзор автоматизированного научного открытия и замкнутых циклов.
- *A multi-agent system for automating scientific discovery* (2026). Nature 655, 497–505. https://www.nature.com/articles/s41586-026-10652-y . Демонстрация автоматизации отдельных стадий гипотез, экспериментов и анализа; не основание для автономного изменения IThink.
- Ferreira, M., Nicolet, V., Dodds, J. & Kroening, D. (2025). *Program Synthesis From Partial Traces*. arXiv:2504.14480. https://arxiv.org/abs/2504.14480 . Preprint о синтезе программ из частичных трасс; предварительный статус сохраняется.
- Liu, J. et al. (2025). *Iterative program synthesis with code knowledge*. Information Sciences 712, 122156. https://doi.org/10.1016/j.ins.2025.122156 . Итеративное уточнение пространства компонентного синтеза.
- Kobayashi, N. et al. (2025). *Towards neural-network-guided program synthesis and verification*. Formal Methods in System Design 67, 222–254. https://doi.org/10.1007/s10703-024-00468-9 . Синтез и проверка программ/инвариантов.

**Правила переноса:** трассы не доказывают универсальность; holdout отделяется до синтеза; сохраняются альтернативные программы и контрпримеры; новый алгоритм не допускается автоматически; AL-AR04 ID назначается только после catalog gate. EXP-72-01–12 не выполнялись.


## 48. Обнаружение функциональных пробелов и проверка композиции алгоритмов
Рецепты: 73–76.

- Kramer, S. et al. (2026). *Automated Scientific Discovery: From Equation Discovery to Autonomous Discovery Systems*. Machine Learning 115, article 109. https://doi.org/10.1007/s10994-025-06955-2. Обзор перехода от открытия закономерностей к замкнутым циклам научного поиска и интерпретируемости.
- *Unifying AI-assisted scientific discovery around exploration, hypothesis generation, and testing* (Patterns, 2026). https://pmc.ncbi.nlm.nih.gov/articles/PMC13674306/. Процессный обзор показывает, что этапы retrieval/knowledge assembly и генерации идей развиваются быстрее, чем переход от гипотезы к исполнимой проверке, обратная связь и воспроизводимость.
- Guitton, F. et al. (2024). *Honest Computing: achieving demonstrable data lineage and provenance for driving data and process-sensitive policies*. Data & Policy. https://doi.org/10.1017/dap.2024.54. Происхождение данных и аудируемость процессов.
- Gregori, L. et al. (2025). *An LLM-guided platform for multi-granular collection and management of data provenance*. Journal of Big Data 12, 187. https://doi.org/10.1186/s40537-025-01209-3. Многоуровневый сбор и запрос происхождения преобразований данных.
- *Semi-automated data provenance tracking for transparent data production and linkage to enhance auditing and quality assurance in Trusted Research Environments* (2025). https://pmc.ncbi.nlm.nih.gov/articles/PMC11931605/. Пример provenance для контроля качества и аудита связки данных.
- *A multi-agent system for automating scientific discovery* (2026). Nature 655, 497–505. https://www.nature.com/articles/s41586-026-10652-y. Пример итеративной гипотезы, эксперимента, анализа и пересмотра в конкретной области; не свидетельство универсальной автономии.
- *An open agentic AI co-scientist for clinical and biomedical discovery* (2026). Nature Medicine. https://www.nature.com/articles/s41591-026-04808-6. Пример прозрачного, отслеживаемого workflow в ограниченных biomedical кейсах.

**Перенос в IThink:** 73 обнаруживает доказуемый разрыв, 74 проверяет контракты перехода, 75 сохраняет происхождение и регистрирует информационные потери, 76 выбирает контролируемый способ исправления и проверяет регрессию. Эти документы — инженерные спецификации; они не являются экспериментальным доказательством полноты каталога. EXP-73–76 не выполнялись.


## 49. Самомониторинг вычислений, обнаружение циклов, ресурсный метаконтроль и критерии завершения

Рецепты: 77–80.

- Hansen, E. A. & Zilberstein, S. (1996). *Monitoring the Progress of Anytime Problem-Solving*. AAAI. https://mlanthology.org/aaai/1996/hansen1996aaai-monitoring/ . Мониторинг качества текущего решения, вероятности дальнейшего улучшения и цены самого мониторинга.
- Hansen, E. A. & Zilberstein, S. (2001). *Monitoring and control of anytime algorithms: A dynamic programming approach*. Artificial Intelligence 126, 139–157. https://doi.org/10.1016/S0004-3702(00)00068-0 . Последовательный, не-myopic контроль продолжения и остановки при неопределённости.
- Svegliato, J., Wray, K. H. & Zilberstein, S. (2018). *Meta-Level Control of Anytime Algorithms with Online Performance Prediction*. IJCAI, 1499–1505. https://www.ijcai.org/proceedings/2018/208 . Онлайн-оценка профиля алгоритма и stopping conditions.
- Russell, S. & Wefald, E. (1991). *Principles of metareasoning*. Artificial Intelligence 49, 361–395. https://doi.org/10.1016/0004-3702(91)90015-C . Ценность вычисления зависит от того, может ли его результат изменить внешнее действие.
- Horvitz, E. (1990). *Computation and Action Under Bounded Resources*. https://www.microsoft.com/en-us/research/publication/computation-action-bounded-resources/ . Распределение ограниченных вычислительных ресурсов.
- Conitzer, V. & Sandholm, T. (2003). *Definition and Complexity of Some Basic Metareasoning Problems*. IJCAI, 1099–1105. https://ijcai.org/proceedings/2003/157 . Сложность распределения вычислительного времени между задачами.
- Taleb, R., Hallé, S. & Khoury, R. (2023). *Uncertainty in runtime verification: A survey*. Computer Science Review 50, 100594. https://doi.org/10.1016/j.cosrev.2023.100594 . Неполные и неточные трассы ограничивают достоверность runtime verdict.
- Leucker, M. et al. (2020). *Runtime verification of real-time event streams under non-synchronized arrival*. Software Quality Journal 28, 745–787. https://doi.org/10.1007/s11219-019-09493-y . Асинхронность и задержки событий.
- Havelund, K. & Peled, D. (2023). *Monitorability for Runtime Verification*. https://www.havelund.com/Publications/rv-2023-tutorial.pdf . Не каждое свойство допускает окончательный verdict по конечному префиксу.
- *Stopping criteria for statistical testing* (2000). Information and Software Technology 42(12), 851–857. https://doi.org/10.1016/S0950-5849(00)00110-5 . Сочетание критериев остановки тестирования.
- Chen, Y. T. et al. (2021). *Revisiting the relationship between fault detection, test adequacy criteria, and test set size*. ASE, 237–249. https://doi.org/10.1145/3324884.3416667 . Связь тестовой адекватности и обнаружения дефектов.
- *Assessing and generating test sets in terms of behavioural adequacy* (2015). Software Testing, Verification and Reliability. https://doi.org/10.1002/stvr.1575 . Структурное покрытие не гарантирует полноту поведенческих сценариев.

**Перенос в IThink:** 77 измеряет изменение состояния задачи; 78 отличает полезные итерации от повторов без продвижения; 79 выбирает вычисления по ожидаемому влиянию на решение с учётом бюджета и резервов; 80 проверяет завершение по контракту и доказательствам. VOC, cycle fingerprints, Completion Contract и их композиция — инженерные конструкции IThink, а не эмпирически подтверждённая когнитивная модель. Все EXP-77–80 являются планами до фактического запуска.


## 50. Обработка ошибок, извлечение уроков, retrieval опыта и проверка обобщения

Рецепты: 81–84.

- Narciss, S. & Alemdag, E. (2025). *Learning from errors and failure in educational contexts: New insights and future directions for research and practice*. British Journal of Educational Psychology 95(1), 197–218. https://doi.org/10.1111/bjep.12716 . Синтез 11 исследований; обсуждаются контекст, индивидуальные факторы, процессы анализа ошибок, обратная связь и методологические ограничения. Область — образовательные контексты.
- Nguyen, T.-D., Tian, H., Le, B., Thongtanunam, P. & McIntosh, S. (2025). *A Systematic Survey on Debugging Techniques for Machine Learning Systems*. arXiv:2503.03158. https://arxiv.org/abs/2503.03158 . Систематическая карта fault types и методов диагностики/исправления ML pipeline; авторы указывают значительный разрыв между реальными проблемами и исследованными методами. Preprint.
- Neves, D. E., Ishitani, L. & do Patrocínio Júnior, Z. K. G. (2025). *Advances and challenges in learning from experience replay*. Artificial Intelligence Review 58, 54. https://doi.org/10.1007/s10462-024-11062-0 . Обзор методов повторного использования опыта в reinforcement learning, включая стратегии выборки, ограничения replay buffer и открытые проблемы.
- Dapaah, E. C. & Grabowski, J. (2026). *From diagnosis to repair: A model-driven framework for root cause analysis of machine learning pipelines*. Innovations in Systems and Software Engineering 22, 17. https://doi.org/10.1007/s11334-026-00642-8 . Структурные дескрипторы и интерпретируемая диагностика data/configuration interactions на Decision Trees и MLP; ограниченная область эксперимента, не универсальная причинная диагностика.
- Johnson-Laird, P. N. (2024). *Mistakes in Thinking about Cognitive Science and How to Reduce Them*. eNeuro 11(10). https://doi.org/10.1523/ENEURO.0380-24.2024 . Разбор конкретных ошибок рассуждения и использование явных моделей альтернатив; не подтверждает таксономию IThink.
- McClelland, J. L., McNaughton, B. L. & O'Reilly, R. C. (1995). *Why there are complementary learning systems in the hippocampus and neocortex: Insights from the successes and failures of connectionist models of learning and memory*. Psychological Review 102(3), 419–457. https://doi.org/10.1037/0033-295X.102.3.419 . Теоретическая основа комплементарности быстрого эпизодического сохранения и медленной структурной интеграции.

**Перенос в IThink:**
- 81 нормализует эпизод и отделяет наблюдаемую точку расхождения от гипотезы первопричины;
- 82 строит опровержимый Lesson Candidate из нескольких эпизодов, учитывая зависимость источников, успешные случаи и контрпримеры;
- 83 извлекает релевантные прошлые случаи, разделяя сходство симптома, совместимость механизма и контекста;
- 84 проверяет applicability envelope, negative transfer, holdout и регрессию до допуска урока.

Эмпирические результаты источников относятся к конкретным дисциплинам и экспериментальным постановкам. ErrorEpisode, Lesson Candidate, Retrieval Report и Applicability Envelope — инженерные конструкции IThink; они не являются подтверждёнными универсальными механизмами мозга или готовой AGI-способностью. EXP-81–84 не выполнялись.


## 51. Калибровка прогнозов последствий, диагностика model error и контрфактическая оценка

Рецепты: 85–88.

- Boyer, C. B., Dahabreh, I. J. & Steingrimsson, J. A. (2025). *Estimating and Evaluating Counterfactual Prediction Models*. Statistics in Medicine 44(23–24), e70287. https://doi.org/10.1002/sim.70287 . Различает построение контрфактической модели прогноза и независимую оценку её качества; рассматривает loss, discrimination и calibration под интервенциями. Потенциальные исходы не наблюдаются одновременно для всех режимов, поэтому требуются условия идентификации.
- Keogh, R. H. & Van Geloven, N. (2024). *Prediction Under Interventions: Evaluation of Counterfactual Performance Using Longitudinal Observational Data*. Epidemiology 35(3), 329–339. https://doi.org/10.1097/EDE.0000000000001713 . Предлагает оценку качества прогноза при продлённых стратегиях вмешательства с artificial censoring и inverse probability weighting; область применимости зависит от предпосылок метода.
- Howerton, E. & Lessler, J. (2026). *Assessing model error in counterfactual worlds*. Journal of the Royal Society Interface 23(242). https://doi.org/10.1098/rsif.2025.1176 . Разделяет расхождение реального сценария с заданным и ошибку калибровки модели; обсуждает три подхода к оценке ошибок контрфактических сценариев и ограничения, продемонстрированные в симуляционном исследовании.
- Langener, A. M. & Jacobson, N. C. (2026). *Just in Time or Just a Guess? Addressing Challenges in Validating Prediction Models Based on Longitudinal Data*. Advances in Methods and Practices in Psychological Science 9(2). https://doi.org/10.1177/25152459261418960 . Показывает, что валидация должна соответствовать цели применения и временной/внутрииндивидуальной структуре прогноза; групповые метрики могут не отражать качество прогноза изменений внутри единицы.
- Zhong, S. et al. (2025). *Trajectory self-correction and uncertainty estimation for enhanced model-based policy optimization*. Expert Systems with Applications, article 126993. https://doi.org/10.1016/j.eswa.2025.126993 . Исследует коррекцию траекторий и оценку неопределённости в model-based RL; результаты ограничены постановкой и экспериментами авторов.
- Xiao, C. et al. (2019). *Learning to Combat Compounding-Error in Model-Based Reinforcement Learning*. https://arxiv.org/abs/1910.09320 . Рассматривает накопление ошибок модели при планировании на длинном горизонте и state-dependent planning horizon. Preprint/конференционная исследовательская работа.

**Перенос в IThink:**
- 85 фиксирует прогноз до действия, связывает его с исполнением и наблюдаемым исходом, а калибровку вычисляет только на сопоставимых наборах эпизодов;
- 86 отделяет scenario deviation, execution deviation, observation error, parameter drift и structural misspecification, сохраняя конкурирующие причины;
- 87 проверяет estimand, consistency, positivity, exchangeability, selection/missingness и идентифицируемость до численного контрфактического вывода;
- 88 вводит управляемый процесс ревизии модели, независимый holdout, shadow evaluation, regression, approval и rollback.

Эмпирические результаты источников не доказывают универсальную причинную архитектуру или AGI. Forecast Record, Residual Profile, Applicability Envelope и Model Revision Proposal — инженерные конструкции IThink. EXP-85–88 не выполнялись.


## 52. Скрытые причинные факторы, эквивалентность структур, дизайн различающих экспериментов и последовательный вывод

Рецепты: 89–92.

- Huber, M. (2024). *An introduction to causal discovery*. Swiss Journal of Economics and Statistics 160, 14. https://doi.org/10.1186/s41937-024-00131-4. Обзор causal discovery, предпосылок, наблюдательных и интервенционных данных. Поддерживает необходимость явно задавать модельные предпосылки, но не гарантирует универсальное восстановление причинной структуры.
- Ng, I. et al. (2024). *Score-Based Causal Discovery of Latent Variable Causal Models*. ICML 2024, PMLR 235, 37531–37552. https://proceedings.mlr.press/v235/ng24a.html. Предлагает score-based методы для латентных причинных моделей с теоретическими гарантиями в условиях авторской постановки.
- Varici, B. et al. (2025). *Score-based Causal Representation Learning: Linear and General Transformations*. JMLR 26(112), 1–90. https://jmlr.org/beta/papers/v26/24-0194.html. Анализирует идентифицируемость и achievability при заданных классах преобразований и интервенций.
- Bing, S. et al. (2024). *Identifying Linearly-Mixed Causal Representations from Multi-Node Interventions*. PMLR 236, 843–867. https://proceedings.mlr.press/v236/bing24a.html. Показывает роль coverage/diversity вмешательств в конкретной модели латентного причинного представления.
- Carey, R., Ansanelli, M. M., Wolfe, E. & Evans, R. J. (2026). *Distinguishability of causal structures under latent confounding and selection*. Journal of Causal Inference 14(1), 20250067. https://doi.org/10.1515/jci-2025-0067. Формализует случаи, когда структуры с latent confounding и selection остаются неразличимыми даже при произвольных вмешательствах на наблюдаемых переменных.
- Elahi, M. Q. et al. (2024). *Adaptive Online Experimental Design for Causal Discovery*. ICML 2024, PMLR 235, 12385–12408. https://proceedings.mlr.press/v235/elahi24a.html. Последовательный выбор вмешательств по истории наблюдений и stopping condition в заданной модели.
- Wang, Y. et al. (2025). *Bayesian Active Learning for Bivariate Causal Discovery*. ICML 2025, PMLR 267, 63734–63754. https://proceedings.mlr.press/v267/wang25bp.html. Формулирует выбор вмешательства как проверку конкурирующих гипотез о причинном направлении.
- Akbari, S., Etesami, J. & Kiyavash, N. (2025). *Optimal Experiment Design for Causal Effect Identification*. JMLR 26(28), 1–56. https://www.jmlr.org/beta/papers/v26/22-1516.html. Исследует стоимость выбора набора вмешательств для идентификации эффекта; задача вычислительно сложна.
- Ailer, E. et al. (2024). *Targeted Sequential Indirect Experiment Design*. NeurIPS 2024. https://proceedings.neurips.cc/paper_files/paper/2024/hash/dcc337bb2a4d25afefd9ab800721debb-Abstract.html. Последовательный дизайн косвенных экспериментов при конфаундинге и частичной идентифицируемости.
- Cook, T., Mishler, A. & Ramdas, A. (2024). *Semiparametric Efficient Inference in Adaptive Experiments*. CLeaR 2024, PMLR 236, 1033–1064. https://proceedings.mlr.press/v236/cook24a.html. Разрабатывает inference и confidence sequences для адаптивных экспериментов с time-uniform error control.
- Cheng, C. & Huan, X. (2025; preprint). *Optimal stopping for sequential Bayesian experimental design*. arXiv:2509.21734. https://arxiv.org/abs/2509.21734. Рассматривает совместный выбор следующего измерения и остановки; предварительная работа, результаты зависят от постановки.
- Ribeiro, A. H. & Heider, D. (2025; preprint). *dcFCI: Robust Causal Discovery Under Latent Confounding, Unfaithfulness, and Mixed Data*. arXiv:2505.06542. https://arxiv.org/abs/2505.06542. Предварительное исследование; сохранять статус preprint.

**Перенос в IThink:**
- 89 использует residual structure как сигнал поиска пропущенного фактора, но сначала проверяет измерительные артефакты, модельную спецификацию, режимы, селекцию и зависимость источников;
- 90 сохраняет equivalence classes, partial orientation и assumption sensitivity вместо произвольного выбора единственного графа;
- 91 выбирает различающее наблюдение/измерение/вмешательство по Target Query, ожидаемой различимости, стоимости и hard safety/authority gates;
- 92 связывает adaptive design с подходящей sequential inference method, корректными repeated looks и отдельными причинами остановки.

**Научная граница:** результаты идентифицируемости действуют только при предпосылках конкретных моделей и интервенционных дизайнов. Наличие residual не доказывает скрытую переменную; неразличимость может сохраняться даже после доступных вмешательств; рост выборки не устраняет структурную неидентифицируемость; статистический stopping rule не превращает вывод в универсальную причинную истину. Документы 89–92 — инженерные процедурные конструкции IThink, не валидированные целиком научными публикациями. EXP-89–92 не выполнялись.


## 53. Измерительная сопоставимость, диагностика межсредовых сдвигов, неоднородность эффектов и transportability

Рецепты: 93–96.

- Bulbulia, J. A. (2024). *Methods in causal inference. Part 3: measurement error and external validity threats*. Evolutionary Human Sciences. https://doi.org/10.1017/ehs.2024.33. Причинные диаграммы для measurement error и selection restriction; сравнения между популяциями требуют явных предпосылок измерения и отбора.
- *Rethinking measurement invariance causally* (2025). Current Research in Ecological and Social Psychology 9, 100241. https://doi.org/10.1016/j.cresp.2025.100241. Предлагает причинную перспективу measurement invariance; нарушение инвариантности может быть содержательно важным, а стандартные тесты опираются на предпосылки.
- Millsap, R. E. (2011). *Statistical Approaches to Measurement Invariance*. Routledge. Методологическая основа configural/metric/scalar measurement invariance.
- Putnick, D. L. & Bornstein, M. H. (2016). Measurement invariance conventions and reporting. *Developmental Review* 41, 71–90. https://doi.org/10.1016/j.dr.2016.06.004.
- Subbaswamy, A. & Saria, S. (2020). *From development to deployment: dataset shift, causality, and shift-stable models in health AI*. Biostatistics 21(2), 345–352. https://doi.org/10.1093/biostatistics/kxz041. Связывает dataset shift, причинную структуру и устойчивость моделей в конкретной прикладной области.
- Dharmakeerthi, K., Hur, Y. & Liang, T. (2026). *Learning When the Concept Shifts: Confounding, Invariance, and Dimension Reduction*. Journal of the American Statistical Association 121(554), 1000–1012. https://doi.org/10.1080/01621459.2026.2656457. Результаты зависят от линейной структурной модели, exogenous representations и предпосылок авторов.
- Lipkovich, I., Svensson, D., Ratitch, B. & Dmitrienko, A. (2024). *Modern approaches for evaluating treatment effect heterogeneity from clinical trials and observational data*. Statistics in Medicine 43(22), 4388–4436. https://doi.org/10.1002/sim.10167. Обзор principled methods оценки HTE и subgroup identification.
- von Hippel, P. T. & Schuetze, B. A. (2025). *How Not to Fool Ourselves About Heterogeneity of Treatment Effects*. Advances in Methods and Practices in Psychological Science. https://doi.org/10.1177/25152459241304347. Обсуждает ложные, нереплицируемые и завышенные HTE findings; выделяет power, shrinkage, multiplicity, interaction estimation и sensitivity.
- Spicer, A. B., Cavalcanti, A. B. & Zampieri, F. G. (2024). *Subgroup analyses and heterogeneity of treatment effects in randomized trials: a primer for the clinician*. Current Opinion in Critical Care 30(5), 427–438. https://doi.org/10.1097/MCC.0000000000001186.
- Manke-Reimers, F., Brugger, V., Bärnighausen, T. & Kohler, S. (2025). *When, why and how are estimated effects transported between populations? A scoping review of studies applying transportability methods*. European Journal of Epidemiology 40, 255–273. https://doi.org/10.1007/s10654-025-01217-w. Scoping review применения методов transportability.
- Webster-Clark, M. et al. (2025). *Transporting: What Is It and How Do You Do It?* Current Epidemiology Reports 12, 19. https://doi.org/10.1007/s40471-025-00374-6. Tutorial/review по различию generalizability/transportability, условиям, adjustment sets и estimator choices.
- *Systematic review of applied transportability and generalizability analyses: A landscape analysis* (2025). Annals of Epidemiology 104, 61–70. https://doi.org/10.1016/j.annepidem.2025.03.001.
- Pearl, J. & Bareinboim, E. (2014). *External validity: From do-calculus to transportability across populations*. Statistical Science 29(4), 579–595. https://doi.org/10.1214/14-STS486.

**Перенос в IThink:**
- 93 превращает measurement invariance в явный gate сравнения: construct, indicators, calibration, partial invariance и запрещённые выводы;
- 94 локализует межсредовые различия по measurement, selection, policy, distribution, conditional и dynamic mechanisms, не смешивая наблюдаемую разницу с причинным объяснением;
- 95 оценивает heterogeneity на заранее определённой шкале и защищается от множественных разрезов, winner's curse, слабой мощности и нерепликабельности;
- 96 оценивает target-specific causal estimand при selection diagram, sufficient adjustment set, overlap и sensitivity analysis.

**Научная граница:** измерительная инвариантность не доказывает причинную эквивалентность; shift taxonomy зависит от factorization и assumptions; subgroup findings подвержены multiplicity и overestimation; transportability требует условий для source validity, selection, effect modification и positivity. Ни один estimator не исправляет произвольную неидентифицируемость. Спецификации 93–96 — инженерные процедуры IThink, не валидированные целиком публикациями. EXP-93–96 не выполнялись.


## 54. Многокритериальные решения, робастный выбор, обратимость и human-AI delegation (97–100)

Рецепты: 97–100.

- Borgonovo, E., Jose, V. R. R., Knowlton, M., Shachter, R., Siebert, J. U. & Ulu, C. (2026). *Fifty years of decision analysis in operational research: A review*. European Journal of Operational Research 329(2), 355–377. https://doi.org/10.1016/j.ejor.2025.05.023. Обзор value-focused thinking, influence diagrams, uncertainty elicitation, sensitivity analysis и value of information. Основание для структуры анализа, но не источник универсальных предпочтений.
- Keeney, R. L. & Raiffa, H. (1993). *Decisions with Multiple Objectives: Preferences and Value Tradeoffs*. Cambridge University Press. Основа многокритериальных value tradeoffs.
- Belton, V. & Stewart, T. J. (2002). *Multiple Criteria Decision Analysis: An Integrated Approach*. Springer. MCDA, dominance, Pareto analysis и sensitivity.
- Kuhn, D., Shafiee, S. & Wiesemann, W. (2025). *Distributionally robust optimization*. Acta Numerica 34, 579–804. https://doi.org/10.1017/S0962492924000084. Обзор ambiguity sets и оптимизации при неопределённом распределении; результат зависит от построения ambiguity set.
- Delage, E. & Ye, Y. (2010). *Distributionally robust optimization under moment uncertainty with application to data-driven problems*. Operations Research 58(3), 595–612. https://doi.org/10.1287/opre.1090.0741.
- Wiesemann, W., Kuhn, D. & Sim, M. (2014). *Distributionally robust convex optimization*. Operations Research 62(6), 1358–1376. https://doi.org/10.1287/opre.2014.1314.
- Dixit, A. K. & Pindyck, R. S. (1994). *Investment Under Uncertainty*. Princeton University Press. Real options and irreversible commitment.
- Trigeorgis, L. (1996). *Real Options: Managerial Flexibility and Strategy in Resource Allocation*. MIT Press.
- Agarwal, N., Moehring, A. & Wolitzky, A. (2026). *Designing Human-AI Collaboration: A Sufficient-Statistic Approach*. Working paper, 20 January 2026. https://economics.mit.edu/sites/default/files/inline-files/AI_Design__Sufficient_Statistics%20Jan%2020%202026.pdf. Онлайн-эксперимент по fact-checking: селективная автоматизация уверенных случаев и передача неопределённых человеку была предпочтительна в изученной постановке; вывод не универсален.
- Jabbour, S. et al. (2025). *On the Limits of Selective AI Prediction: A Case Study in Clinical Decision Making*. arXiv:2508.07617. https://arxiv.org/abs/2508.07617. Исследование с клиницистами показывает, что abstention может изменить не только ошибки AI, но и ошибки/пропуски человеческих решений.
- *Human at the Center: A Framework for Human-Driven AI Development* (2025). https://doi.org/10.1002/aaai.70043. Концептуальная рамка human-driven AI, selective prediction и deferral.
- Wolczynski, N., Liel, Y., Saar-Tsechansky, M. & Zalmanson, L. (2026). *The Differential Effects of AI Abstention on Advice Acceptance*. arXiv:2610.27258. https://arxiv.org/abs/2610.27258. Предварительное исследование различий в реакции пользователей на abstention; требует независимой репликации.

**Перенос в IThink:**
- 97 формирует прозрачный многокритериальный tradeoff record без скрытых весов и без компенсации hard constraints;
- 98 проверяет решение относительно множества допустимых моделей и распределений, ограничивая robustness конкретным ambiguity set;
- 99 сравнивает staged commitment, wait, rollback и immediate commitment с учётом цены необратимости и задержки;
- 100 выбирает режим автономии, поддержки, передачи и отказа, измеряя последствия для всей системы человек–ИИ.

**Научная граница:** MCDA не создаёт объективных предпочтений; Pareto optimality не равна универсальному благу; DRO зависит от ambiguity set и loss; real-options valuation зависит от предпосылок о времени и обратимости; human-AI outcomes зависят от интерфейса, компетенции, контекста и поведения человека. Ни одна публикация не подтверждает IThink целиком. EXP-97–100 не выполнялись.


## 55. Незапланированные последствия действий и вмешательств (101)

Рецепт 101 формирует Unplanned Consequence Register (UCR): обнаруживает эффекты вне зарегистрированного forecast coverage, оценивает качество сигнала и покрытие наблюдения, учитывает распределение последствий по затронутым сторонам и передаёт причинные гипотезы в специализированные процедуры идентификации.

Научные основания:

- Glickman, M. & Sharot, T. (2025). *How human–AI feedback loops alter human perceptual, emotional and social judgements*. Nature Human Behaviour 9, 345–359. https://doi.org/10.1038/s41562-024-02077-2. Экспериментальная серия (N=1,401) обнаружила усиление смещений в изученных задачах взаимодействия человека и AI; перенос ограничен условиями эксперимента.
- Tahamtan, I. & McDonald, L. (2024). *Negative consequences of information gatekeeping through algorithmic technologies*. Journal of the Association for Information Science and Technology 76(1), 262–288. https://doi.org/10.1002/asi.24955. Review 229 работ, классифицирующий многоуровневые негативные последствия алгоритмического gatekeeping.
- de Abreu Nunes, L. et al. (2024). *Statistical methods leveraging the hierarchical structure of adverse events for signal detection in clinical trials*. BMC Medical Research Methodology 24, 253. https://doi.org/10.1186/s12874-024-02369-1. Scoping review методов сигнал-детекции для иерархических и незапланированных adverse events.
- *Planning for the Unexpected and Unintended Effects of mHealth Interventions: Systematic Review* (2025). Journal of Medical Internet Research. https://www.jmir.org/2025//e68909/. Систематический обзор 15 публикаций, 26 типов эффектов на индивидуальном, межличностном и организационном/общественном уровнях.
- Perc, M. (2026). *Unintended consequences of well-intended interventions*. PNAS 123(2), e2533905122. https://doi.org/10.1073/pnas.2533905122. Концептуальное обсуждение нелинейности, адаптации и feedback в сложных системах.
- Bauer, K. & Gill, A. (2024). *Mirror, Mirror on the Wall: Algorithmic Assessments, Transparency, and Self-Fulfilling Prophecies*. Information Systems Research 35(1), 226–248. https://doi.org/10.1287/isre.2023.1217. Эксперимент о поведенческих последствиях раскрытия алгоритмических оценок.

**Научная граница:** эти источники показывают, что эффекты вмешательств могут проявляться за пределами основной метрики, распространяться между уровнями системы и изменять поведение участников. Они не дают универсального списка всех побочных эффектов и не доказывают причинность в отдельном случае. Алгоритм 101 обязан сохранять causal status UNKNOWN/NOT_IDENTIFIED, учитывать coverage, множественный поиск, селекцию и независимость источников. EXP-101-01–12 не выполнены.


## 56. Согласованность локальных показателей с системными целями (102)

Алгоритм 102 проверяет, можно ли обоснованно перейти от локальных KPI и результатов подсистем к утверждению о достижении целей системы. Основные исследовательские темы: proxy mismatch, перенос затрат/риска между узлами, локальная оптимизация при ухудшении общего результата, контекстная зависимость управленческих стимулов и различие между локальной проверкой и глобальным доказательством.

Научные источники:

- Moore, D. (2026). *Admissibility defines structural limits on optimisation in artificial intelligence*. Discover Artificial Intelligence 6, 1267. https://doi.org/10.1007/s44163-026-02252-6. Концептуально-формальная работа о сохранении значимых различий в наблюдениях, локальной согласованности, глобальной сборке и warrant debt.
- Haxhiu, E. & Marc, M. (2026). *Unintended consequences of management control systems: a systematic review and conceptual framework*. Journal of Management Control. https://doi.org/10.1007/s00187-026-00422-2. Систематический обзор 95 исследований dysfunctional outcomes управленческого контроля.
- Zhao, J. et al. (2026). *Global profits, local decisions: Why global cooperation falters in multi-level games*. Expert Systems with Applications 297, 129450. https://doi.org/10.1016/j.eswa.2025.129450. Теоретико-вычислительная модель взаимодействия парного, локального и глобального уровней.
- Rodríguez-González, S. et al. (2026). *Reconciling system-wide fairness and agent-level efficiency in decentralized resource allocation via bilevel programming*. Socio-Economic Planning Sciences, 102621. https://doi.org/10.1016/j.seps.2026.102621. Bilevel-модель локальной эффективности и системной fairness.
- Neth, S. (2026). *Against Proxy Optimization*. Philosophy and Phenomenological Research 113(2), 274–284. https://doi.org/10.1111/phpr.70138. Теоретический анализ условий, при которых оптимизация proxy ухудшает более широкий целевой результат.

**Научная граница:** работы относятся к разным доменам и уровням доказательности: формально-концептуальная статья, систематический обзор, игровые и bilevel модели, философский анализ. Они мотивируют отдельную проверку proxy gap, потоков, стимулов, границ и aggregation rules, но не подтверждают универсальность алгоритма 102. EXP-102-01–12 не выполнены.


## 57. Диагностика противоречий и локализация эпистемического источника несогласованности (103)

Алгоритм 103 исследует конфликты между утверждениями, измерениями, источниками, правилами и моделями. Научные якоря:
- Casini & Straccia (2026), *Belief change based on knowledge measures*, Journal of Logic and Computation 36(2), exag007. https://doi.org/10.1093/logcom/exag007 — contraction, revision, update, belief merging и количественная формализация belief change.
- Coniglio, Figallo & Testa (2026), *Paraconsistent Belief Revision: A Replacement-Enriched LFI for Epistemic Entrenchment*, Studia Logica. https://doi.org/10.1007/s11225-026-10237-w — формальные основы пересмотра противоречивых, но нетривиальных эпистемических состояний.
- Akasiadis et al. (2025), *Detecting and Fixing Inconsistencies in Large Knowledge Graphs*, The European Journal on Artificial Intelligence 39(2). https://doi.org/10.1177/30504554251353512 — модульная локализация несогласованностей в больших knowledge graphs, оценка на двух наборах данных.
- Trpin & Justin (2025), *Coherence as a constraint on scientific inquiry*, Synthese 206, 200. https://doi.org/10.1007/s11229-025-05281-3 — контекстные условия пользы и вреда coherence-based evidence filtering.
- Song, Zou & Wang (2026), *Addressing inconsistency confusion: Temporal causal inference via fuzzy knowledge-data link consistency mining for root cause tracing*, Expert Systems with Applications 301, 130515. https://doi.org/10.1016/j.eswa.2025.130515 — несовпадение prior causal knowledge и data-driven temporal inference в конкретной задаче root-cause tracing.

**Граница переноса:** формальная логика, knowledge graph repair, вычислительные модели coherence и temporal causal inference имеют разные типы доказательств и области применения. Они обосновывают раздельную регистрацию утверждений, контекста, provenance, формализации и альтернатив; не доказывают универсальность 103. EXP-103-01–12 не выполнены.


## 58. Аудит ненаблюдения и обоснованного вывода об отсутствии (104)

Научные якоря:
- Razniewski, Arnaout, Ghosh & Suchanek (2024), *Completeness, Recall, and Negation in Open-world Knowledge Bases: A Survey*, ACM Computing Surveys 56(6), Article 150. https://doi.org/10.1145/3639563 — полнота баз знаний, recall и отрицательные утверждения при open-world assumptions.
- Wang, Vaze & Han (2025; online 2024), *Dissecting Out-of-Distribution Detection and Open-Set Recognition: A Critical Analysis of Methods and Benchmarks*, International Journal of Computer Vision 133, 1326–1351. https://doi.org/10.1007/s11263-024-02222-4 — benchmark-зависимость и ограничения OOD/OSR методов.
- Li et al. (2025), *Out-of-Distribution Detection Methods Answer the Wrong Questions*. https://arxiv.org/abs/2507.01831 — критика использования uncertainty/feature proxies как универсальных индикаторов OOD.
- Gan et al. (2026), *From closed sets to dynamic worlds: A comprehensive survey of open world object detection*, Neurocomputing 698, 134248. https://doi.org/10.1016/j.neucom.2026.134248 — unknown discovery и ограничения closed-set recognition в динамических визуальных средах.
- Yu et al. (2024), *A Survey on Evaluation of Out-of-Distribution Generalization*. https://arxiv.org/abs/2403.01874 — оценка области OOD generalization и безопасных/рискованных регионов.
- Литература по measurement data с пределами обнаружения: https://pmc.ncbi.nlm.nih.gov/articles/PMC1253661/ — цензурированные измерения нельзя автоматически приравнивать к нулю или обычным пропускам.

**Граница переноса:** источники относятся к knowledge bases, OOD/OSR, визуальному распознаванию и измерительным данным; они обосновывают раздельное хранение non-observation, detection capability, missingness, censoring и bounded negative evidence. Они не доказывают полноту 104 и не подтверждают runtime IThink. EXP-104-01–12 не выполнены.


## 59. Карта информационной достижимости и границ наблюдаемости (105)

Научные якоря:
- *Functional Observability, Structural Functional Observability, and Optimal Sensor Placement* (IEEE Transactions on Automatic Control, 2025). https://doi.org/10.1109/TAC.2024.3462558 — функциональная observability/detectability, структурная характеристика и sensor placement; задача минимального размещения в рассмотренных постановках NP-hard.
- Cheng, R. et al. (2025). *Minimal Sensor Placement for Generic State and Unknown Input Observability*. IEEE Transactions on Control of Network Systems 12(2), 1427–1439. https://doi.org/10.1109/TCNS.2025.3525838 — структурная наблюдаемость состояния и неизвестных входов, ограничения и сложность sensor placement.
- Yamada, K. et al. (2023). *Study on Efficient Sensor Node Selection for Observability Gramian Optimization*. IFAC-PapersOnLine 56(2). https://doi.org/10.1016/j.ifacol.2023.10.035 — сравнение SDP relaxation и greedy selection на линейных динамических системах.
- Mansfield, D. M. & Montazeri, A. M. (2024). *A survey on autonomous environmental monitoring approaches: towards unifying active sensing and reinforcement learning*. Frontiers in Robotics and AI 11. https://doi.org/10.3389/frobt.2024.1336612 — обзор active sensing и автономного мониторинга.
- *An evidential approach to SLAM, path planning, and active exploration* (Information Sciences, 2016). https://www.sciencedirect.com/science/article/pii/S0888613X16300044 — evidential maps, различение пропущенных и конфликтующих измерений, активное исследование.
- Ghnatios, C. (2026). *Artificial Intelligence and Model Order Reduction for Optimal Sensor Placement: A Critical Review of Methods*. Sensors 26(22), 7309. https://doi.org/10.3390/s26227309 — task-conditioned sensor placement, влияние представления, шума, ограничений и независимой физической проверки.

**Граница переноса:** источники относятся к теории управления, размещению датчиков, робототехнике и мониторингу среды. Они подтверждают необходимость различать observability, detectability, identifiability, физическое покрытие и практическую измеримость. Они не подтверждают универсальность алгоритма 105 и не доказывают runtime IThink. EXP-105-01–12 не выполнены.
