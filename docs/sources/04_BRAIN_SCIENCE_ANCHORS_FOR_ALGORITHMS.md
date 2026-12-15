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
