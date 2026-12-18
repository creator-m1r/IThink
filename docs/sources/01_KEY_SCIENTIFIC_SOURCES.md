# Ключевые научные источники (курируемый список)

**Версия:** 2.4  
**Статус:** расширяется  
**Дата обновления:** 2026-12-16
**История:** 2.4 — добавлены источники по физически информированному моделированию, system identification, динамическим world models, законам сохранения, термодинамике и распространению неопределённости измерений (AL-AR04-140).
**История:** 2.3 — добавлены источники по 3D spatial cognition, scene representations, spatial scene graphs, реконструкции по неполным наблюдениям и формальному решению геометрических задач (AL-AR04-139).
**История:** 2.2 — добавлены источники по автоматическому выдвижению математических гипотез, формализации доказательств, proof assistants, метатеории, неполноте формальных систем и развитию понятий через контрпримеры (AL-AR04-138).\n**История:** 2.1 — добавлены источники по автоматизированному научному открытию, EXHYTE, генерации и проверке гипотез, активному экспериментальному дизайну, SINDy, символьному поиску уравнений, причинной идентификации, предрегистрации и воспроизводимости (AL-AR04-137).
**История:** 1.0 — добавлены источники по A*, admissible heuristics, абстрактной интерпретации, equality saturation/e-graphs, search-based program synthesis и pruning (AL-AR04-126).
**История:** 1.1 — добавлены источники по онлайн-обучению поисковых эвристик, algorithm selection, адаптивному выбору операторов, offline/online experience и калибровке эвристик (AL-AR04-127).
**История:** 1.2 — добавлены источники по rational metareasoning, value of computation, anytime algorithms, interruptibility и resource-bounded scheduling (AL-AR04-128).
**История:** 1.3 — добавлены источники по CRDT, сериализуемости конкурентных транзакций, детерминированным автоматам состояний и проверке ограничений при snapshot isolation (AL-AR04-129).
**История:** 2.0 — добавлены источники по размерностному анализу, физическому подобию, масштабированию, механистическим динамическим моделям, междисциплинарной проверке и воспроизводимости моделей (AL-AR04-136).\n**История:** 1.9 — добавлены источники по структурным причинным моделям, причинному обнаружению, системной динамике, обратным связям, причинной абстракции, композиционной ошибке и иерархическим причинным моделям (AL-AR04-135).\n**История:** 1.8 — добавлены источники по систематической композиционности, рекурсивным временным абстракциям, иерархическим options и композиционной абстракции в управлении (AL-AR04-134).\n**История:** 1.7 — добавлены источники по структурному сопоставлению, абстракции, аналогическому обобщению, абстрактной интерпретации, инвариантному предсказанию, переносу между доменами и Minimum Description Length (AL-AR04-133).\n**История:** 1.6 — добавлены источники по формированию понятий, прототипам и экземплярам, концептуальным пространствам, инкрементальной категоризации, FCA и научным аномалиям (AL-AR04-132).
**История:** 1.5 — добавлены источники по Truth Maintenance Systems, assumption-based TMS, AGM belief revision и паранепротиворечивой логике (AL-AR04-131).
**История:** 1.4 — добавлены W3C PROV-DM, PROV Constraints, PROV Primer, PROV-N и источники по воспроизводимости вычислительных экспериментов (AL-AR04-130).
**История:** 0.9 — добавлены источники по композиционному синтезу программ, compositional generalization, иерархическим программным политикам и assume-guarantee контрактам (AL-AR04-125).
**История:** 0.8 — добавлены источники по обнаружению научной новизны, последовательной фальсификации гипотез, open-world learning и автоматизированному исследованию (AL-AR04-124).\n**История:** 0.7 — добавлены источники по активному экспериментальному дизайну, выбору причинных вмешательств, проверке направления причинности и риску ошибочной модели (AL-AR04-123).
**История:** 0.5 — добавлены источники по композиции навыков и контрактной верификации (AL-AR04-121).\n0.6 — добавлены источники по скрытым смешивающим факторам, нелинейному причинному обнаружению, условной независимости, эквивалентности причинных графов и методам причинного поиска (AL-AR04-122).

Этот файл содержит научные источники и направления, используемые для обоснования отдельных компонентов IThink. Источник поддерживает только те утверждения, которые действительно исследовались; он не доказывает всю архитектуру IThink.

Подробный синтез переносимых идей см. в [03_LITERATURE_SYNTHESIS_AND_TRANSFERABLE_IDEAS.md](03_LITERATURE_SYNTHESIS_AND_TRANSFERABLE_IDEAS.md).

---

## 1. Ментальные модели и рассуждение

- Johnson-Laird, P. N. — теория ментальных моделей: рассуждение через модели возможностей, поиск контрпримеров, принцип истины и систематические ошибки.
- Kintsch, W.; Zwaan, R. — ситуационные модели текста и дискурса.

**Связь:** ситуационная модель, генерация и проверка гипотез, поиск альтернатив.

## 2. Рабочая память и когнитивная нагрузка

- Baddeley, A. D. & Hitch (1974) и последующие обновления, включая episodic buffer (2000).
- Cowan, N. — модели ёмкости и фокуса внимания.
- Sweller и последующие исследования Cognitive Load Theory.

**Связь:** выгрузка промежуточных результатов, ограничение активных элементов, временное объединение информации из разных источников.

## 3. Когнитивные архитектуры

- Anderson, J. R. et al. — ACT-R.
- CoALA и другие обзоры когнитивных архитектур и language agents.
- Newell & Simon — problem solving и символьная обработка.

**Связь:** модульность, цель → план → исполнение → мониторинг → коррекция.

## 4. Метапознание и контроль

- Flavell, J. H. — метапознание.
- Nelson, T. O. & Narens — мониторинг и контроль.
- Исследования calibration of confidence и feelings of knowing.

**Связь:** самомониторинг, возврат, уверенность, границы автономии.

## 5. Operationalization и методология

- Ericsson, K. A. & Simon, H. A. — Protocol Analysis.
- Cognitive Task Analysis и Critical Decision Method (Hoffman и др.).
- Исследования экспериментальной операционализации когнитивных функций.

**Связь:** буквальная исполняемость, протоколы испытаний двумя исполнителями, извлечение экспертного знания.

## 6. Ошибки, смещения и качество мышления

- Классические и современные работы по confirmation bias, myside bias, overconfidence.
- Исследования debiasing с осторожностью к переносу эффекта.
- Литература по scientific reasoning и critical thinking.

**Связь:** альтернативы, неизвестное, происхождение утверждений, антипаттерны.

## 7. Сегментация событий и эпизодическая память

- Zacks, J. M. & Swallow, K. M. (2007). Event Segmentation. Current Directions in Psychological Science. DOI: https://doi.org/10.1111/j.1467-8721.2007.00480.x
- Shin, Y. S. & DuBrow, S. (2021). Structuring Memory Through Inference-Based Event Segmentation. Topics in Cognitive Science. DOI: https://doi.org/10.1111/tops.12505
- Bailey, H. & Smith, M. E. (2024). Event perception and event memory in real-world experience. Nature Reviews Psychology 3, 754–766. DOI: https://doi.org/10.1038/s44159-024-00367-0
- DuBrow, S. (2024). Events and Boundaries. The Oxford Handbook of Human Memory. DOI: https://doi.org/10.1093/oxfordhb/9780190917982.013.18
- Nolden, S., Turan, G. & Güler, B. (2024). Prediction error and event segmentation in episodic memory. Neuroscience & Biobehavioral Reviews 157, 105533. DOI: https://doi.org/10.1016/j.neubiorev.2024.105533
- Güler, B. et al. (2024). Discrete memories of a continuous world: A working memory perspective on event segmentation. Current Research in Behavioral Sciences 6, 100145. DOI: https://doi.org/10.1016/j.crbeha.2023.100145
- Baror, S. et al. (2026). The role of context in continuity and segmentation. Nature Human Behaviour. DOI: https://doi.org/10.1038/s41562-026-02403-w
- Shim et al. (2026). Constructing events across perception, action, and thought. Trends in Neurosciences. DOI: https://doi.org/10.1016/j.tins.2026.10.002

**Связь:** сегментация потока на события, ситуационная модель, границы эпизодов, обновление памяти. Механизмы сегментации и причинные интерпретации остаются предметом исследования. Работа 2026 года предлагает расширить анализ от внешних сенсорных изменений к границам, возникающим в действиях, целях и внутреннем мышлении; это обзорная интегративная рамка, не окончательно установленный единый механизм.

## 8. Предсказательная обработка и активный вывод

- Hodson, R., Mehta, M. & Smith, R. (2024). The empirical status of predictive coding and active inference. Neuroscience & Biobehavioral Reviews 157, 105473. DOI: https://doi.org/10.1016/j.neubiorev.2023.105473

**Связь:** предсказание, ошибка предсказания, выбор действия и пересмотр модели. Обзор указывает на неоднородность эмпирической поддержки и необходимость сравнивать с альтернативными моделями. Predictive processing не объявляется универсальным доказанным механизмом.

## 9. Мультимодальная интеграция и причинное связывание

- Colonius, H. & Diederich, A. (2018). Formal models and quantitative measures of multisensory integration: a selective overview. European Journal of Neuroscience 51, 1161–1178. DOI: https://doi.org/10.1111/ejn.13813
- French, R. L. & DeAngelis, G. C. (2020). Multisensory neural processing: from cue integration to causal inference. Current Opinion in Physiology. DOI: https://doi.org/10.1016/j.cophys.2020.04.004
- Rohe, T., Ehlis, A.-C. & Noppeney, U. (2019). The neural dynamics of hierarchical Bayesian causal inference in multisensory perception. Nature Communications 10, 1907. DOI: https://doi.org/10.1038/s41467-019-09664-2
- Jones, S. A. & Noppeney, U. (2024). Multisensory Integration and Causal Inference in Typical and Atypical Populations. Advances in Experimental Medicine and Biology 1437, 59–76. DOI: https://doi.org/10.1007/978-981-99-7611-9_4
- Cheng, Y. et al. (2025). Computational models and neural mechanisms of causal inference in multisensory integration. Scientia Sinica Vitae 55, 1395–1408. DOI: https://doi.org/10.1360/SSV-2024-0160
- Zhu, H., Beierholm, U. & Shams, L. (2026). Analyzing multisensory integration: Do's and don'ts. Neuroscience & Biobehavioral Reviews. DOI: https://doi.org/10.1016/j.neubiorev.2026.107008

**Связь:** временная и пространственная совместимость, оценка надёжности каждого канала, причинная привязка, разделение независимых источников и проверка эффекта слияния. Сходство сигналов не доказывает общую причину; надёжность зависит от задачи.

## 10. Объектная корреспонденция и сохранение сущностей через окклюзию

- Richard, A. M., Luck, S. J. & Hollingworth, A. (2008). Establishing object correspondence across eye movements: Flexible use of spatiotemporal and surface feature information. Cognition 109, 66–88. DOI: https://doi.org/10.1016/j.cognition.2008.07.004
- Hollingworth, A. & Franconeri, S. L. (2009). Object correspondence across brief occlusion is established on the basis of both spatiotemporal and surface feature cues. Cognition 113, 150–166. DOI: https://doi.org/10.1016/j.cognition.2009.08.004
- Teichmann, L. et al. (2022). The nature of neural object representations during dynamic occlusion. https://pmc.ncbi.nlm.nih.gov/articles/PMC9247008/
- Representing dynamic stimulus information during occlusion (2017). PubMed PMID: 28687328. https://pubmed.ncbi.nlm.nih.gov/28687328/
- The maintenance and updating of representations of no longer visible objects and their parts (2017). PubMed PMID: 29157410. https://pubmed.ncbi.nlm.nih.gov/29157410/

**Связь:** соответствие объекта до и после саккады/окклюзии, совместное использование пространственно-временных и поверхностных признаков, неполнота представления во время отсутствия наблюдения, раздельное хранение измерения и прогноза. В исследованиях 2008–2009 показано, что вклад признаков зависит от задачи. Работа Teichmann et al. предупреждает, что разные характеристики объекта не обязательно сохраняются одинаково во время окклюзии. Перенос на робототехнику, текстовые сущности и другие модальности требует отдельной проверки.

## 11. Разложение задач, планирование и пошаговое мышление

- Newell & Simon — problem solving.
- Современные taxonomy of cognitive elements in reasoning.
- Исследования meta-reasoning, backtracking и verification.

**Связь:** декомпозиция, именованные примитивы операций, правила возврата.

## 12. Практические и образовательные применения

- Pencil-and-paper algorithmics.
- Cognitive Task Analysis и экспертное моделирование.
- Исследования обучения операциональному мышлению.

**Связь:** рабочие тетради, эталонные примеры, обучение и проверка исполняемости.

---

## Правила использования

1. Указывать конкретную идею, поддерживаемую источником.
2. Предпочитать обзоры, мета-анализы и первоисточники.
3. Отмечать ограничения и альтернативные интерпретации.
4. Не считать популярное изложение научным доказательством.
5. Не переносить результаты одной модальности или задачи на все остальные без проверки.
6. Каждому новому алгоритму назначать уровень уверенности по [00_EVIDENCE_LEVELS_AND_CONFIDENCE.md](00_EVIDENCE_LEVELS_AND_CONFIDENCE.md).
7. Отдельно фиксировать, подтверждает ли источник биологическое наблюдение, вычислительную модель, практическую процедуру или инженерную реализацию.

**См. также:**
[00_EVIDENCE_LEVELS_AND_CONFIDENCE.md](00_EVIDENCE_LEVELS_AND_CONFIDENCE.md)
[02_OPEN_QUESTIONS_AND_HYPOTHESES.md](02_OPEN_QUESTIONS_AND_HYPOTHESES.md)
[03_LITERATURE_SYNTHESIS_AND_TRANSFERABLE_IDEAS.md](03_LITERATURE_SYNTHESIS_AND_TRANSFERABLE_IDEAS.md)


## 11. Ассоциативное обучение и извлечение статистической структуры

- Conway, C. M. et al. (2026). *The what, how and where of statistical learning: a neurocognitive synthesis*. Nature Reviews Neuroscience. DOI: https://doi.org/10.1038/s41583-026-01100-x. Обзор выделяет prediction-based learning и chunking как разные процессы, взаимодействие которых зависит от задачи, входа и характеристик обучающегося.
- Kwon, M., Lee, S. W. & Lee, S.-H. (2023). *Hippocampal integration and separation processes with different temporal and spatial dynamics during learning for associative memory*. Human Brain Mapping 44, 3873–3884. DOI: https://doi.org/10.1002/hbm.26319. Эксперимент сообщает о различных временных динамиках интеграции и разделения представлений в исследованной парадигме ассоциативного обучения.
- *Associative updates for temporal contingencies* (2026). Journal of Mathematical Psychology 128, 102971. DOI: https://doi.org/10.1016/j.jmp.2026.102971. Формальная работа различает temporal contiguity и temporal contingency и показывает роль поправки на фоновую частоту; совместная встречаемость сама по себе не доказывает причинность.
- *Theta mediated dynamics of human hippocampal-neocortical learning systems in memory formation and retrieval* (2023). Nature Communications. DOI: https://doi.org/10.1038/s41467-023-44011-6. Исследование взаимодействия гиппокампальных и неокортикальных систем при формировании и извлечении памяти; результаты относятся к конкретной задаче и выборке.
- *How does the brain learn environmental structure? Ten core principles for understanding the neurocognitive mechanisms of statistical learning* (2020). Neuroscience & Biobehavioral Reviews 112, 279–299. DOI: https://doi.org/10.1016/j.neubiorev.2020.01.032. Обзор подчёркивает неоднородность механизмов статистического обучения и влияние внимания/условий.

**Связь:** выделение повторяющихся пар и последовательностей, различение смежности и зависимости, коррекция на базовые частоты, разделение эпизодической записи и кандидата обобщённой связи.

**Ограничения:** статистическая ассоциация не равна причинности; covariance, ΔP, условная вероятность, mutual information и PMI — разные меры. Возможность наблюдения, контекст, временное окно, происхождение и независимость эпизодов должны быть явными. Нейронные механизмы не переносятся в программный модуль как доказанная анатомическая копия.


## 12. Извлечение памяти по частичным ключам, pattern completion и открытый мир

- Liu, K. Y., Gould, R. L., Coulson, M. C., Ward, E. V. & Howard, R. J. (2016). *Tests of pattern separation and pattern completion in humans—A systematic review*. Hippocampus 26(6), 705–717. DOI: https://doi.org/10.1002/hipo.22561. Обзор 62 исследований; для проверки pattern completion авторы рекомендуют retrieval по частичным ключам и контролируемую деградацию сигналов; ни одна рассмотренная работа не выполнила все критерии оптимальной валидности.
- Theves, S., Grande, X., Düzel, E. & Doeller, C. F. (2024). *Pattern Completion and the Medial Temporal Lobe Memory System*. The Oxford Handbook of Human Memory, pp. 988–1016. DOI: https://doi.org/10.1093/oxfordhb/9780190917982.013.34. Обзор психологического понятия, вычислительных моделей и данных о pattern completion; подчёркивает открытые концептуальные вопросы.
- *Pattern Separation and Pattern Completion Within the Hippocampal Circuit During Naturalistic Stimuli* (2025), Human Brain Mapping. https://pmc.ncbi.nlm.nih.gov/articles/PMC11775762/. fMRI-анализ непрерывного естественного аудиовизуального материала; результаты относятся к конкретной выборке и парадигме.
- Yang, H., Lin, Z. & Zhang, M. (2022). *Rethinking Knowledge Graph Evaluation Under the Open-World Assumption*. NeurIPS 2022. https://papers.nips.cc/paper/2022/hash/378226e5df7eded3e401de5c9493143c-Abstract-Conference.html. Неизвестные триплеты в неполном графе нельзя автоматически считать ложными; это меняет требования к оценке link prediction.
- Lazareva, O. (2025). *Transitive inference and transitivity: Two sides of the same coin?* Journal of the Experimental Analysis of Behavior. DOI: https://doi.org/10.1002/jeab.70031. Обзор различает экспериментальные задачи транзитивного вывода и транзитивность как отношение; общность механизмов остаётся открытой.

**Связь:** retrieval по частичному ключу, контроль interference, различение неизвестного и ложного, проверка false completion, отделение извлечения воспоминания от транзитивного/аналогического вывода.

**Ограничения:** pattern completion не является чисто измеренным универсальным механизмом во всех человеческих задачах. IThink операционализирует проверяемое извлечение сохранённой записи, не заявляя нейронную эквивалентность.

## 13. Обнаружение последовательностей, chunking и статистическое обучение

- Aslin, R. N. & Saffran, J. R. (2025). *Statistical learning: A core mechanism in a developmental hierarchy*. Current Opinion in Behavioral Sciences 95, 103124. DOI: https://doi.org/10.1016/j.conb.2025.103124. Обзор статистического обучения как извлечения структурной информации из распределений повторяющихся входов; подчёркивается необходимость ограничений и совместного использования поведенческих, вычислительных и нейронных методов.
- Conway, C. M., Janacsek, K., Buffington, J. & Ullman, M. T. (2026). *The what, how and where of statistical learning: a neurocognitive synthesis*. Nature Reviews Neuroscience. DOI: https://doi.org/10.1038/s41583-026-01100-x. Различает prediction-based learning и chunking; относительный вклад зависит от задачи, входа и характеристик обучающегося.
- Conway, C. M. et al. (2025). *Addressing the theory crisis in statistical learning research*. npj Science of Learning 10, 68. DOI: https://doi.org/10.1038/s41539-025-00359-6. Обсуждает недостаток устойчивых феноменов для ограничения теорий, construct validity и проблемы установления причинности.
- Ding, N. (2025). *Sequence chunking through neural encoding of ordinal positions*. Trends in Cognitive Sciences 29(7), 641–654. DOI: https://doi.org/10.1016/j.tics.2025.01.014. Обзор роли порядковых позиций и сигналов, сопровождающих группировку последовательностей; нейронные данные не задают единственный программный алгоритм.
- Perruchet, P. (2019). *What Mechanisms Underlie Implicit Statistical Learning? Transitional Probabilities Versus Chunks in Language Learning*. Topics in Cognitive Science 11(3), 520–535. DOI: https://doi.org/10.1111/tops.12403. Рассматривает конкурирующие объяснения через переходные вероятности и выделение целостных chunks.
- Endress, A. D., Slone, L. K. & Johnson, S. P. (2020). *Statistical learning and memory*. Cognition 204, 104346. DOI: https://doi.org/10.1016/j.cognition.2020.104346. Обзор ограничений интерпретации результатов статистической сегментации и вопроса о сохранении выделенных единиц в памяти.
- *Chunking versus transitional probabilities: Differentiating between theories of statistical learning* (2023). Cognitive Science. DOI: https://doi.org/10.1111/cogs.13284. Сравнение предсказаний chunk-based и transitional-probability approaches.
- Tosatto, L., Fagot, J., Nemeth, D. & Rey, A. (2024). *Chunking as a function of sequence length*. Animal Cognition 28, 2. DOI: https://doi.org/10.1007/s10071-024-01835-z. Эксперименты на бабуинах; динамика размера chunks зависела от длины последовательности и практики, что нельзя автоматически обобщать на все домены.
- *Chunking as a rational solution to the speed–accuracy trade-off in a serial reaction time task* (2023). https://pmc.ncbi.nlm.nih.gov/articles/PMC10175304/. Модель и эксперименты связывают формирование chunks с компромиссом скорости и точности в конкретной задаче.

**Связь:** переменная длина фрагментов, альтернативные сегментации, границы, ordinal positions, контекст, композиция и независимая оценка полезности.

**Ограничения:** повторяемость, условная вероятность, chunk boundary и task utility — разные величины. Теоретические объяснения statistical learning конкурируют; нейронные корреляты не доказывают единственный механизм.


## 14. Инварианты, схемы, параметризация и перенос

- Bein, O. & Niv, Y. (2025). *Schemas, reinforcement learning and the medial prefrontal cortex*. Nature Reviews Neuroscience 26, 141–157. DOI: https://doi.org/10.1038/s41583-024-00893-z. Обзор рассматривает схемы как структурированное знание, обучение через prediction errors, иерархическое построение знания и абстрактное сокращение размерности; это синтез, а не доказательство одного универсального механизма.
- Webb, T. W., Frankland, S. M., Altabaa, A. et al. (2024). *The relational bottleneck as an inductive bias for efficient abstraction*. Trends in Cognitive Sciences 28(9), 829–843. DOI: https://doi.org/10.1016/j.tics.2024.04.001. Обзор relational bottleneck как inductive bias, фокусирующего представление на отношениях для формирования абстракций; не означает, что атрибуты или контекст всегда несущественны.
- Chen, Z. & Mo, L. (2004). *Schema induction in problem solving: A multidimensional analysis*. Journal of Experimental Psychology: Learning, Memory, and Cognition 30(3), 583–600. DOI: https://doi.org/10.1037/0278-7393.30.3.583. Эксперименты показывают, что вариативность примеров по отдельным измерениям связана с переносом по соответствующему измерению; более узкие наборы примеров могут вести к более фиксированным схемам.
- Bing, S., Hochsprung, T., Wahl, J., Ninad, U. & Runge, J. (2024). *Invariance & Causal Representation Learning: Prospects and Limitations*. Transactions on Machine Learning Research. https://openreview.net/forum?id=1p0C6s4BcM. Анализирует предпосылки и ограничения идентификации причинных представлений; инвариантность сама по себе недостаточна.
- Chen, Z., Zheng, Y., Lai, Z.-R., Guan, Q. & Lin, L. (2024). *Diagnosing and Rectifying Fake OOD Invariance: A Restructured Causal Approach*. AAAI 2024. DOI: https://doi.org/10.1609/aaai.v38i10.29028. Показывает проблему признаков, кажущихся инвариантными в обучающих средах, но не сохраняющих это свойство на unseen domains.
- Friedrich, J., Fischer, M. H. & Raab, M. (2024). *Invariant representations in abstract concept grounding – the physical world in grounded cognition*. Psychonomic Bulletin & Review 31, 2558–2580. DOI: https://doi.org/10.3758/s13423-024-02522-3. Обзор роли физических инвариантов в grounding абстрактных понятий.

**Связь:** выделение структурного каркаса, typed slots, parameter domains, зависимости, constraint-preserving binding, проверка на новых комбинациях и контекстах.

**Ограничения:** structural invariance не тождественна value invariance или causal invariance. Наблюдавшийся диапазон не равен допустимому; устойчивость в обучающих контекстах не доказывает перенос на неизвестные среды.


## 15. Временное назначение причинного вклада и отсроченное обучение

- Pignatelli, E., Ferret, J., Geist, M., Mesnard, T., van Hasselt, H. & Toni, L. (2024). *A Survey of Temporal Credit Assignment in Deep Reinforcement Learning*. Transactions on Machine Learning Research. https://arxiv.org/abs/2312.01072. Обзор задачи связывания действий с долгосрочными последствиями при задержанной и шумной обратной связи; рассматривает задержку, dilution, отсутствие влияния и протоколы оценки.
- Moran, R., Dayan, P. & Dolan, R. J. (2021). *Human subjects exploit a cognitive map for credit assignment*. Proceedings of the National Academy of Sciences, 118(4), e2016884118. https://doi.org/10.1073/pnas.2016884118. Экспериментальная работа о применении когнитивной карты для назначения вклада релевантным действиям.
- Shouval, H. Z. & Kirkwood, A. (2025). *Eligibility traces as a synaptic substrate for learning*. Current Opinion in Neurobiology, 102978. https://doi.org/10.1016/j.conb.2025.102978. Обзор синаптических следов допустимости как возможного механизма связи кратковременной активности с отсроченной обратной связью.
- Cone, I., Clopath, C. & Shouval, H. Z. (2024). *Learning to express reward prediction error-like dopaminergic activity requires plastic representations of time*. Nature Communications. https://doi.org/10.1038/s41467-024-50205-3. Исследование временных представлений в моделях ошибки предсказания; показывает необходимость учитывать ограничения фиксированных временных базисов.
- Maulhardt, S. R., Solway, A. & Charpentier, C. J. (2026). *Information uncertainty influences learning strategy from sequentially delayed rewards*. PLOS Computational Biology. https://doi.org/10.1371/journal.pcbi.1013879. Экспериментальная работа о влиянии неопределённости обратной связи на выбор между eligibility-based и tabular стратегиями назначения вклада.
- Starkweather, C. K., Babayan, B. M., Uchida, N. & Gershman, S. J. (2017). *Dopamine prediction errors reflect hidden-state inference across time*. Nature Neuroscience, 20, 581–589. https://doi.org/10.1038/nn.4520. Исследование связи сигналов ошибки предсказания с выводом о скрытых состояниях во времени.

**Ограничение переноса:** источники поддерживают отдельные экспериментальные и вычислительные механизмы. Они не подтверждают универсальность одной модели временного обучения и не доказывают биологическую эквивалентность алгоритмов IThink. Для каждого переноса необходимо указывать тип свидетельства, условия, ограничения и независимые проверки.


## 16. Неопределённость, локальная калибровка и эпистемический риск

- Cuzzolin, F. (2025). *Uncertainty measures: A critical survey*. Information Fusion, 114, 102609. DOI: https://doi.org/10.1016/j.inffus.2024.102609. Критический обзор формальных подходов к неопределённости; подчёркивает, что классическая вероятность — не единственная формальная рамка. Не означает, что все альтернативы равноценны или подходят любой задаче.
- He, J. et al. (2026). *Survey of uncertainty estimation in LLMs — Sources, methods, applications, and challenges*. Information Fusion, 130, 104057. DOI: https://doi.org/10.1016/j.inffus.2025.104057. Обзор источников и методов оценки неопределённости LLM; отмечает семантические особенности текстового ввода и ограничения доступности сведений о тренировочных данных.
- Melo, S., Varoquaux, G. & le Morvan, M. (2026). *Epistemic Uncertainty Quantification To Improve Decisions From Black-Box Models*. ICLR 2026. https://openreview.net/forum?id=JfiwaTxhI8. Разделяет discrimination, proper scoring, calibration, grouping loss и excess decision risk; предлагает локальные оценки и показывает их применение для маршрутизации ответов LLM на экспертную проверку.
- Dayan, P. (2026). *Uncertainty for better and worse*. Current Opinion in Neurobiology, 99, 103227. DOI: https://doi.org/10.1016/j.conb.2026.103227. Обзор различий между риском и неоднозначностью, эпистемической и алеаторной, ожидаемой и неожиданной неопределённостью; рассматривает полезные и вредные последствия неопределённости для исследования и выбора.
- MacArthur, B. et al. (2025). *Personalized uncertainty quantification in artificial intelligence*. Nature Machine Intelligence, 7, 522–530. DOI: https://doi.org/10.1038/s42256-025-01024-8. Обсуждает персонализированную оценку неопределённости в решениях с последствиями для отдельных людей и вызовы мультимодальных, генеративных и fairness-sensitive систем.
- Qu, Z., Shi, L., So, B. C. L., Yin, J. & Kwok, S. C. (2023). *Uncertainty monitoring and information seeking in non-primate animals: Meta-analysis and systematic review*. Frontiers in Ethology, 2, 1246370. DOI: https://doi.org/10.3389/fetho.2023.1246370. Обзор 30 статей по 13 видам; pooled effects малы, гетерогенность очень высока. Авторы обсуждают альтернативные ассоциативные объяснения и ограничения переноса. Источник поддерживает осторожное операциональное сравнение, а не утверждение о человеческой интроспекции у животных.
- Gillis, H. M. & Trappenberg, T. (2026). *Uncertainty quantification for trustworthy deep learning: Methods and measures*. arXiv:2607.28248. https://arxiv.org/abs/2607.28248. Обзор-препринт, разделяющий метод построения predictive distribution и меру её суммаризации; рассматривает ансамбли, приближения Байеса, OOD detection, selective prediction и калибровку. До рецензирования трактовать как препринт.

**Связь:** AL-AR04-107 Algorithms 19–24: отдельная оценка качества confidence, локальная калибровка, групповые ошибки, маршрутизация по excess decision risk, источники неопределённости LLM, гарантии при сдвиге распределения, разделение метода и метрики.

**Ограничения:** точность классификации и AUC не доказывают калибровку; глобальная калибровка не гарантирует локальную; conformal coverage зависит от условий выборки; uncertainty score не является универсальной вероятностью. Результаты отдельных работ не подтверждают всю архитектуру IThink.


## 17. Внимание, селекция информации и когнитивная нагрузка (2025–2026)

- Theeuwes, J. (2025). *Attentional Capture and Control*. Annual Review of Psychology, 76, 251–273. DOI: https://doi.org/10.1146/annurev-psych-011624-025340. Обзор трёх источников контроля внимания: цели, стимульная значимость и история предыдущего отбора. Перенос: разделять каналы, не сводить селекцию к одной причине.
- Anderson, B. A. et al. (2025; volume 2026). *The Attention Habit II: How selection history shapes the strategic control of attention*. Psychonomic Bulletin & Review, 33, article 10. DOI: https://doi.org/10.3758/s13423-025-02790-7. Обзор влияния истории отбора на последующую приоритизацию.
- Le Pelley, M. E. (2026). *Prediction and Prioritisation: How Reward Learning Shapes Attentional Capture*. Quarterly Journal of Experimental Psychology. DOI: https://doi.org/10.1177/17470218261449808. Обзор влияния обучения на вознаграждении на захват внимания и различения эксплуатации и исследования.
- Geng, J. J., Shomstein, S., Wan, Q. & McEvoy, K. E. (2026). *Task-Irrelevant Information Reduces Attentional Uncertainty*. Annual Review of Vision Science, 12, 515–539. DOI: https://doi.org/10.1146/annurev-vision-102122-112153. Обзор данных о предсказательных сигналах вне непосредственных целевых признаков; не оправдывает сбор всей фоновой информации.
- Verschooren, S. et al. (2026). *Transition dynamics of external and internal attention across on-task and off-task states*. Nature Reviews Psychology, 5, 493–509. DOI: https://doi.org/10.1038/s44159-026-00578-7. Теоретическая перспектива с двумя независимыми осями: внешнее/внутреннее и по задаче/вне задачи.
- Lee, Y. & Engle, R. (2026). *Beyond Working Memory Capacity: Attention Control as the Underlying Mechanism of Cognitive Abilities*. Journal of Intelligence, 14(2), 22. DOI: https://doi.org/10.3390/jintelligence14020022. Обзор роли контроля внимания в объяснении когнитивных результатов; не доказывает тождество контроля внимания и рабочей памяти.
- Aydin, E. & Gorgulu, R. (2026). *Informational stress in cognitive systems: a review and conceptual synthesis*. Frontiers in Network Physiology. DOI: https://doi.org/10.3389/fnetp.2026.1913737. Нарративный концептуальный синтез; информационный спрос, оценка ситуации, регуляторный ответ и последствия должны измеряться отдельно. Не считать устоявшимся диагностическим конструктом.
- *Reducing cognitive demand fails to mitigate choice overload: Multimodal neural and gaze evidence for effort conservation* (2026). PubMed PMID: 42835092. https://pubmed.ncbi.nlm.nih.gov/42835092/. Эмпирическое исследование: снижение нагрузки ускоряло выбор, но не улучшало качество выбора при росте числа вариантов; вывод ограничен задачей и выборкой.
- Zhang, M. (2026). *An information-theoretic account of cognitive effort*. Published online 10 May 2026. DOI: https://doi.org/10.1080/09515089.2026.2671371. Теоретический подход к усилию через active inference и информационную стоимость; не считать эмпирическим консенсусом.
- *Why is cognitive effort experienced as costly?* (2025). Trends in Cognitive Sciences. DOI: https://doi.org/10.1016/j.tics.2025.10.012. Обзор конкурирующих объяснений субъективной стоимости когнитивного усилия и открытых вопросов.

**Связь:** AL-AR04-109 Algorithms 19–24 и EXP-109-15–20: раздельная проверка истории отбора, валидация вспомогательных предсказательных сигналов, двухосевая модель состояний внимания, разделение информационного спроса и стресс-ответа, различение контроля внимания и рабочей памяти, проверка сохранения усилий при облегчении выбора.

**Ограничения:** селекционная история не равна текущей цели; вспомогательный предсказательный сигнал должен быть проверен на независимых данных; внутреннее внимание не обязательно отвлечение; скорость выбора не равна качеству; информационный стресс остаётся исследовательским концептом, а не универсальным диагнозом.


## 18. Композиция навыков, временная абстракция и контрактная верификация (1999–2026)

- Sutton, R. S., Precup, D. & Singh, S. (1999). *Between MDPs and semi-MDPs: A framework for temporal abstraction in reinforcement learning*. Artificial Intelligence, 112(1–2), 181–211. DOI: https://doi.org/10.1016/S0004-3702(99)00052-1. Базовая формализация options как временно протяжённых политик с условиями запуска и завершения в semi-Markov framework. Не доказывает совместимость произвольных составных процедур.
- Pelletier, B., Lesire, C. & Godary-Dejean, K. (2025). *A formal framework for the specification and verification of robotic skills composition for autonomous behaviors*. Robotics and Autonomous Systems, 192, 105041. DOI: https://doi.org/10.1016/j.robot.2025.105041. Skill Petri nets, композиционные шаблоны, model checking и генерация контроллера; промышленный inspection use case.
- Luckcuck, M., Farrell, M., Ferrando, A., Cardoso, R. C., Dennis, L. A. & Fisher, M. (2026). *A compositional approach to verifying modular robotic systems*. Robotics and Autonomous Systems, 205, 105648. DOI: https://doi.org/10.1016/j.robot.2026.105648. Assume-guarantee контракты, вывод системных свойств и генерация runtime monitors; свойства ограничены формальной моделью и предположениями.
- Mayr, M. et al. (2025). *EzSkiROS: enhancing robot skill composition with embedded DSL for early error detection*. https://pmc.ncbi.nlm.nih.gov/articles/PMC11738934/. Типизированные параметры, предусловия, hold-conditions, постусловия и ранняя проверка в контексте SkiROS2; не универсальная проверка любого skill framework.
- Acs, M. & Zhong, X. (2026). *A scoping review of reinforcement learning methods for long horizon robotic manipulation*. Discover Robotics, 2, article 22. DOI: https://doi.org/10.1007/s44430-026-00037-1. Scoping review 130 исследований, архитектурные семейства, evaluation practices и пробелы воспроизводимости.
- Diao, H. et al. (2026). *GATOC: Learning temporal abstraction with the option transition graph attention mechanism*. Expert Systems with Applications, 299, 130071. DOI: https://doi.org/10.1016/j.eswa.2025.130071. Граф переходов options, агрегирование навыков и scheduling; перенос ограничен экспериментальными задачами статьи.
- Tanık, G. O. & Ertekin, Ş. (2024). *Hierarchical reinforcement Thompson composition*. Neural Computing and Applications, 36, 12317–12326. DOI: https://doi.org/10.1007/s00521-024-09732-9. Рекурсивная композиция control skills; не заменяет проверку контрактов и safety properties.

**Связь:** AL-AR04-121, EXP-121-01–08. Перенос в IThink: навыки рассматриваются как версионируемые процедуры с входами, выходами, предусловиями, hold-conditions, постусловиями, ограничениями, побочными эффектами и provenance; составная процедура допускается только после проверки связей и глобальных свойств.

**Ограничения:** временная абстракция, граф навыков, Petri nets, assume-guarantee и runtime monitors решают разные части задачи. Ни один источник не подтверждает полноту AL-121, отсутствие всех отказов или безопасность физического исполнения без предметной валидации.


## 13. Скрытые смешивающие факторы, причинное обнаружение и селекционное смещение

- Kaltenpoth, D. & Vreeken, J. (2023). *Causal Discovery with Hidden Confounders using the Algorithmic Markov Condition*. Proceedings of UAI, PMLR 216, 1016–1026. https://proceedings.mlr.press/v216/kaltenpoth23a.html. Работа предлагает алгоритмический подход к обнаружению скрытых смешивающих факторов с использованием Algorithmic Markov Condition и Minimum Description Length. Авторы показывают идентифицируемость в определённой sparse linear Gaussian постановке; это не универсальная гарантия для любых данных и классов моделей.

- Agrawal, R., Squires, C., Prasad, N. & Uhler, C. (2023). *The DeCAMFounder: nonlinear causal discovery in the presence of hidden variables*. Journal of the Royal Statistical Society: Series B 85(5), 1639–1658. https://doi.org/10.1093/jrsssb/qkad071. Работа рассматривает нелинейное причинное обнаружение при наличии неизмеренных переменных. Перенос в IThink поддерживает сохранение нелинейных кандидатных механизмов, но не доказывает возможность восстановления произвольной скрытой структуры.

- Spirtes, P. & Zhang, K. (2016). *Causal discovery and inference: concepts and recent methodological advances*. Applied Informatics 3, 3. https://pmc.ncbi.nlm.nih.gov/articles/PMC4841209/. Обзор охватывает причинные модели, условную независимость, структурные уравнения, манипуляции и предпосылки методов causal discovery. Поддерживает требование сохранять неопределённость направления и идентифицируемости.

- Zanga, A., Ozkirimli, E. & Stella, F. (2022). *A Survey on Causal Discovery: Theory and Practice*. International Journal of Approximate Reasoning 151, 101–129. https://doi.org/10.1016/j.ijar.2022.09.004. Систематизирует семейства методов причинного поиска, предпосылки и области применения. Используется как обзорный источник, а не как доказательство конкретной реализации IThink.

- Huber, M. (2024). *An introduction to causal discovery*. Swiss Journal of Economics and Statistics 160, 14. https://doi.org/10.1186/s41937-024-00131-4. Вводный обзор причинных графов, d-separation, faithfulness, Markov equivalence и критериев идентификации эффектов. Поддерживает различение поиска структуры и оценки заранее заданного вмешательства.

**Связь:** AL-AR04-100 (причинное рассуждение), AL-AR04-113 (World Model), AL-AR04-114/115 (измерительные каналы и мультимодальная привязка), 00T-A53–A61 (скрытые причинные структуры), AL-129 (конкурирующие гипотезы и различающие вмешательства), AL-AR04-122 (различение скрытой общей причины, измерительного артефакта и селекционного смещения).

**Ограничения переноса:** латентный узел — математическая гипотеза, а не автоматически обнаруженный объект; MDL и другие scores зависят от класса моделей и кодирования; условная независимость зависит от мощности и корректности теста; наблюдательно эквивалентные графы могут требовать вмешательств или дополнительных измерений; селекционный механизм нельзя считать нейтральным без проверки.


## 14. Активный экспериментальный дизайн, причинные вмешательства и ошибочность моделей

- He, Y.-B. & Geng, Z. (2008). *Active Learning of Causal Networks with Intervention Experiments and Optimal Designs*. Journal of Machine Learning Research 9, 2523–2547. https://www.jmlr.org/beta/papers/v9/he08a.html. Работа рассматривает активный выбор последовательных и пакетных вмешательств для различения причинных графов, остающихся эквивалентными по наблюдательным данным. Критерии выбора и гарантии относятся к формальным предпосылкам работы.
- Hauser, A. & Bühlmann, P. (2014). *Two optimal strategies for active learning of causal models from interventional data*. International Journal of Approximate Reasoning 55(4), 926–939. https://doi.org/10.1016/j.ijar.2013.11.007. Работа сравнивает стратегии выбора целей вмешательства и рассматривает идентифицируемость при интервенционных данных; стоимость, ограничения и ошибки оценки остаются существенными.
- Tigas, P. et al. (2022). *Interventions, Where and How? Experimental Design for Causal Models at Scale*. NeurIPS 2022. https://papers.neurips.cc/paper_files/paper/2022/hash/98a5c0470e57d518ade4e56c6ee0b363-Abstract-Conference.html. Предлагается экспериментальный дизайн для больших причинных моделей, учитывающий неопределённость структуры и параметров и выбор как цели, так и значения вмешательства. Это не универсальная гарантия для любых систем.
- Zhang, J. et al. (2023). *Active Learning for Optimal Intervention Design in Causal Models*. Nature Machine Intelligence 5, 1066–1075. https://doi.org/10.1038/s42256-023-00719-0. Причинно-ориентированное активное обучение использует обновление модели и функцию выбора вмешательства. Теоретические результаты привязаны к указанным авторами условиям и не переносятся автоматически на произвольные неизвестные графы.
- Wang, Y. et al. (2025). *Bayesian Active Learning for Bivariate Causal Discovery*. Proceedings of ICML 2025, PMLR 267, 63734–63754. https://proceedings.mlr.press/v267/wang25bp.html. Формулирует направление причинной связи как проверку конкурирующих гипотез и использует Bayes factor для оценки силы свидетельства; сила свидетельства зависит от корректности моделей и предпосылок.
- Callahan, J. & Catanach, T. (2026). *On the Misinformation in a Statistical Experiment*. Proceedings of AISTATS 2026, PMLR 300, 2287–2295. https://proceedings.mlr.press/v300/callahan26a.html. Анализирует, как misspecification модели данных или вывода может сделать классические критерии экспериментальной информативности ненадёжными и привести к усилению смещения и ложной уверенности. Для IThink это основание хранить риск модельной ошибки отдельно от ожидаемого информационного выигрыша.
- van den Akker, O. R. et al. (2024). *Preregistration in practice: A comparison of preregistered and non-preregistered studies in psychology*. Behavior Research Methods 56, 5424–5433. https://doi.org/10.3758/s13428-023-02277-0. Эмпирическое сравнение практик пререгистрации; результаты не поддерживают трактовку регистрации как гарантии отсутствия аналитических смещений. Предварительная фиксация плана повышает прозрачность, но не заменяет корректную модель, качество данных и независимую проверку.

**Связь:** AL-AR04-123 — различимость конкурирующих причинных моделей, активный выбор наблюдений и вмешательств, устойчивость экспериментального ранжирования, модельная ошибка, протоколирование до получения результата и обработка OUT_OF_MODEL.

**Ограничения:** ожидаемая информация, энтропия, Bayes factor и другие критерии не являются взаимозаменяемыми и не дают универсальной гарантии выбора. Их корректность зависит от модели, данных, априорных предположений, механизма измерения и области применимости. Ни один из перечисленных источников не доказывает, что реализация IThink уже работает или что экспериментальный выбор может выполняться без человеческих разрешений.


## 19. Обнаружение новизны, неизвестных механизмов и проверка кандидатов алгоритмов

- Bright-Thonney, S. et al. (2025). *AutoSciDACT: Automated Scientific Discovery through Contrastive Embedding and Hypothesis Testing*. NeurIPS 2025. https://proceedings.neurips.cc/paper_files/paper/2025/hash/7ffd1ef4fc66ae446e77af9be997f158-Abstract-Conference.html. Работа исследует обнаружение новизны в научных данных с использованием представлений и статистического двухвыборочного тестирования относительно референсного распределения. Переносимый принцип: аномальный сигнал должен быть сопоставлен с базовой линией и статистически проверен; выброс сам по себе не является научным открытием.
- Huang, K. et al. (2025). *Automated Hypothesis Validation with Agentic Sequential Falsifications*. Proceedings of ICML 2025, PMLR 267, 25372–25437. https://proceedings.mlr.press/v267/huang25n.html. POPPER преобразует свободно сформулированные гипотезы в проверяемые следствия и использует последовательные фальсифицирующие проверки с контролем ошибки первого рода при условиях метода. Переносимый принцип: генерируемая гипотеза должна иметь измеримые следствия и заранее определённые проверки.
- Agarwal, D. et al. (2025). *AutoDiscovery: Open-ended Scientific Discovery via Bayesian Surprise*. NeurIPS 2025. https://papers.neurips.cc/paper_files/paper/2025/hash/23b127521af7ca7a42f5cdb7507be4f2-Abstract-Conference.html. Исследуется открытый поиск гипотез с Bayesian surprise и поиском по вложенному пространству гипотез. Переносимый принцип: можно приоритизировать исследование по изменению состояния знания, но субъективная удивительность и surprise не являются доказательством истинности или значимости.
- Kim, G. et al. (2025). *Open-world continual learning: Unifying novelty detection and continual learning*. Artificial Intelligence 338, 104237. https://doi.org/10.1016/j.artint.2024.104237. Работа теоретически связывает обнаружение примеров вне известного распределения и инкрементальное обучение в формальных постановках open-world continual learning. Переносимый принцип: разделять распознавание известного, обнаружение неизвестного, его характеристику и последующее контролируемое включение в систему.
- Kejriwal, M. et al. (2024). *Challenges, evaluation and opportunities for open-world learning*. Nature Machine Intelligence 6, 580–588. https://doi.org/10.1038/s42256-024-00852-4. Обсуждаются обнаружение и характеристика структурно неожиданных изменений среды, адаптация и оценка систем открытого мира. Переносимый принцип: тестировать устойчивость к изменению контекста и оценивать поведение на неизвестных условиях.
- *Unifying AI-assisted scientific discovery around exploration, hypothesis generation, and testing*. Patterns (2026). https://pmc.ncbi.nlm.nih.gov/articles/PMC13674306/. Обзор организует AI-assisted discovery вокруг exploration, hypothesis generation и testing и отмечает важность перехода от генерации гипотез к исполнимой проверке, обратной связи, воспроизводимости и человеческому надзору.

**Связь:** AL-AR04-124 — приём неожиданного наблюдения, контроль артефактов, построение референса, обнаружение новизны, группировка повторяющихся структур, генерация механизмов, формализация AlgorithmCandidate, независимая проверка и governance-передача в Algorithm Candidate Registry.

**Ограничения:** методы обнаружения выбросов не устанавливают причинность; статистическая новизна зависит от reference distribution; surprise зависит от пространства гипотез и prior; open-world continual learning в перечисленных работах не равен универсальному алгоритму открытия знаний; генерация гипотез не заменяет экспериментальную проверку. Ни один источник не подтверждает реализацию AL-AR04-124 в IThink.


## 20. Композиционный синтез алгоритмов, программ и навыков

- Shi, K., Hong, J., Zaheer, M., Yin, P. & Sutton, C. (2022). *Compositional Generalization and Decomposition in Neural Program Synthesis*. DL4C Workshop at ICLR 2022. https://arxiv.org/abs/2204.03758. Исследует разложение задач и композиционное обобщение, включая комбинацию знакомых подпрограмм в ранее не встречавшихся конфигурациях и обобщение по длине. Авторы показывают, что такие формы обобщения остаются сложными. Переносимый принцип: тестировать новые комбинации отдельно от повторения обучающих последовательностей.
- Liu, G.-T., Hu, E.-P., Cheng, P.-J., Lee, H.-Y. & Sun, S.-H. (2023). *Hierarchical Programmatic Reinforcement Learning via Learning to Compose Programs*. ICML 2023, PMLR 202:21672–21697. https://proceedings.mlr.press/v202/liu23p.html. Предлагает иерархический способ синтеза программ, компонуя последовательность подпрограмм, и обсуждает ограничения поиска в распределении заранее заданных программ и оценивания вклада частей. Переносимый принцип: сохранять структуру составной программы и оценивать локальный вклад компонентов. Результаты ограничены исследованной постановкой и доменом Karel.
- Sutton, R. S., Precup, D. & Singh, S. (1999). *Between MDPs and semi-MDPs: A framework for temporal abstraction in reinforcement learning*. Artificial Intelligence 112(1–2), 181–211. DOI: https://doi.org/10.1016/S0004-3702(99)00052-1. Формализует options как временно протяжённые действия с условиями запуска, внутренней политикой и завершением. Переносимый принцип: композиция должна учитывать длительность, запуск и завершение навыка, а не только вызов функции.
- Bartocci, E., Ferrère, T., Henzinger, T. A., Nickovic, D. & Oliveira da Costa, A. (2025). *Information-flow interfaces*. Formal Methods in System Design 66, 3–48. DOI: https://doi.org/10.1007/s10703-024-00447-0. Рассматривает контрактные интерфейсы, предположения и гарантии компонентов, их композицию и системные свойства. Переносимый принцип: проверять, что гарантии одного компонента удовлетворяют предположениям другого; корректность зависит от адекватности формализации.
- Ghasemi, K., Sadraddini, S. & Belta, C. (2024). *Compositional synthesis for linear systems via convex optimization of assume-guarantee contracts*. Automatica 169, 111816. DOI: https://doi.org/10.1016/j.automatica.2024.111816. Исследует композиционный синтез контроллеров для связанных линейных подсистем через assume-guarantee контракты. Переносимый принцип: декомпозиция должна сохранять ограничения взаимодействий; перенос ограничен классом рассмотренных систем.
- Basile, D. & ter Beek, M. H. (2024). *Advancing orchestration synthesis for contract automata*. Journal of Logical and Algebraic Methods in Programming 141, 100998. DOI: https://doi.org/10.1016/j.jlamp.2024.100998. Рассматривает синтез согласованной композиции контрактов и уточнение несовместимых взаимодействий. Переносимый принцип: несовместимые запросы и гарантии должны выявляться и исправляться явно, а не скрываться порядком вызовов.
- Cao, Y. et al. (2022). *GALOIS: Boosting Deep Reinforcement Learning via Generalizable Logic Synthesis*. NeurIPS 2022. https://papers.nips.cc/paper_files/paper/2022/hash/7dd309df03d37643b96f5048b44da798-Abstract-Conference.html. Исследует синтез интерпретируемых программ с иерархической логикой и причинно-следственными условиями. Переносимый принцип: частичный программный sketch может ограничивать пространство синтеза, но сам sketch остаётся гипотезой до проверки.
- Zhou, A., Kumar, V., Finn, C. & Rajeswaran, A. (2024). *Policy Architectures for Compositional Generalization in Control*. Reinforcement Learning Journal 5, 2264–2283. https://rlj.cs.umass.edu/2024/papers/Paper327.html. Исследует архитектуры политик, использующие композиционную структуру целей и объектов в задачах управления. Переносимый принцип: структура задачи может быть важна для обобщения; результат зависит от выбранного представления и домена.

**Связь:** AL-AR04-125 — формализация задачи, декомпозиция по эффектам, поиск примитивов, построение графа, проверка типов и семантики, вывод композиционных контрактов, анализ ресурсов, контрпримеры и независимая оценка compositional generalization.

**Ограничения:** композиционное обобщение, иерархический RL, программный синтез и контрактная композиция — связанные, но не тождественные области. Успех в benchmark-задаче не доказывает перенос на произвольное мышление или реальные инженерные процессы. Контракты доказывают только формализованные свойства при соблюдении предпосылок. Эти источники не подтверждают реализацию AL-AR04-125.


## 21. Управление пространством поиска, доказуемое отсечение и повторное использование подструктур

- Hart, P. E., Nilsson, N. J. & Raphael, B. (1968). *A Formal Basis for the Heuristic Determination of Minimum Cost Paths*. IEEE Transactions on Systems Science and Cybernetics 4(2), 100–107. DOI: https://doi.org/10.1109/TSSC.1968.300136. Базовая формализация A* и условий, при которых admissible heuristic поддерживает оптимальность поиска минимальной стоимости. Переносимый принцип: отделять допустимую нижнюю границу от обычного прогноза стоимости.
- Korf, R. E. & Reid, M. (1998). *Complexity Analysis of Admissible Heuristic Search*. AAAI, 305–310. https://mlanthology.org/aaai/1998/korf1998aaai-complexity/. Анализирует вычислительную сложность admissible heuristic search, включая A*, IDA* и depth-first branch-and-bound. Переносимый принцип: измерять реальную сложность раскрытия узлов и влияние эвристики, а не считать сам факт наличия эвристики гарантией масштабируемости.
- Mell, S., Zdancewic, S. & Bastani, O. (2024). *Optimal Program Synthesis via Abstract Interpretation*. Proceedings of the ACM on Programming Languages 8(POPL), 457–481. DOI: https://doi.org/10.1145/3632858. Использует A* и абстрактную интерпретацию для построения допустимых границ и доказуемого отсечения подпространств программ в заданном DSL. Переносимый принцип: безопасное отсечение требует sound абстракции и доказанной границы; обычная эвристическая оценка не заменяет admissible bound.
- Willsey, M., Nandi, C., Wang, Y. R., Flatt, O., Tatlock, Z. & Panchekha, P. (2021). *egg: Fast and Extensible Equality Saturation*. Proceedings of the ACM on Programming Languages 5(POPL), Article 23. DOI: https://doi.org/10.1145/3434304. Описывает e-graphs, equality saturation, rebuilding и e-class analyses для компактного представления эквивалентных выражений и извлечения вариантов по cost model. Переносимый принцип: повторно использовать доказанные классы эквивалентности, не приравнивая совпадение тестовых результатов к семантическому равенству.
- Dimovski, A. S. (2026). *Imperative-program synthesis from assumptions and assertions by abstract analysis and SMT mutations*. Journal of Computer Languages 87, Article 101395. DOI: https://doi.org/10.1016/j.cola.2026.101395. Комбинирует структурное перечисление, абстрактный статический анализ и инкрементальные SAT/SMT-мутации для синтеза программ из предусловий, постусловий и шаблонов. Переносимый принцип: разделять поиск структуры, доказуемое статическое исключение заведомо невалидных кандидатов и детальный поиск оставшихся выражений. Bounded correctness не равна неограниченному доказательству.
- Saber, T. & Tao, N. (2025). *Review and Mapping of Search-Based Approaches for Program Synthesis*. Information 16(5), 401. DOI: https://doi.org/10.3390/info16050401. Обзор 67 публикаций по search-based program synthesis, классифицирующий представления пространства, намерения и методы поиска. Переносимый принцип: выбирать стратегию в соответствии со структурой задачи и формой пространства поиска, а не предполагать универсальность одного алгоритма.

**Связь:** AL-AR04-126 — пространство частичных композиций, sound pruning, admissible bounds, эвристическое ранжирование, эквивалентность состояний, memoization, resource budgets, anytime-поиск и аудит полноты.

**Ограничения:** A*, branch-and-bound и abstract interpretation дают гарантии только при выполнении формальных предпосылок. E-graphs требуют корректных rewrite rules и семантики. Beam search, обычный best-first и MCTS не гарантируют полноту автоматически. Эти публикации не подтверждают реализацию AL-AR04-126 в IThink.


## 22. Адаптивное обучение поисковых эвристик, algorithm selection и опыт поисковых процессов

- Fink, M. (2007). *Online Learning of Search Heuristics*. Proceedings of AISTATS 2007, PMLR 2, 115–122. https://proceedings.mlr.press/v2/fink07a.html. Исследует онлайн-обучение взвешенной комбинации базовых эвристик на состояниях, расстояния до которых стали известны в ходе поиска. Переносимый принцип: опыт поиска может уточнять последующие оценки; гарантии зависят от формальных условий метода.
- Thayer, J. T., Dionne, A. & Ruml, W. (2011). *Learning Inadmissible Heuristics During Search*. Proceedings of ICAPS 2011. https://cdn.aaai.org/ojs/13474/13474-40-16992-1-2-20201228.pdf. Исследует онлайн-обучение направляющей эвристики, допускающей переоценку истинной стоимости. Переносимый принцип: направляющую оценку нужно отделять от admissible bound; ускорение может сопровождаться отказом от гарантии оптимальности.
- Xu, L., Hutter, F., Hoos, H. H. & Leyton-Brown, K. (2012). *SATzilla: Portfolio-based Algorithm Selection for SAT*. Journal of Artificial Intelligence Research 32, 565–606. https://www.jair.org/index.php/jair/article/view/10570. Рассматривает выбор SAT-решателя для конкретного экземпляра по признакам задачи и эмпирическим моделям сложности. Переносимый принцип: производительность зависит от структуры экземпляра; выбор стратегии можно строить как отдельную задачу.
- Tornede, A., Gehring, L., Tornede, T., Wever, M. & Hüllermeier, E. (2023). *Algorithm selection on a meta level*. Machine Learning 112, 1253–1286. https://doi.org/10.1007/s10994-022-06161-4. Формализует meta-algorithm selection и исследует объединение нескольких селекторов. Переносимый принцип: сам выбор алгоритма может быть предметом оценки; ансамбль не гарантирует универсального улучшения и имеет дополнительную стоимость.
- Pei, J., Liu, J. & Mei, Y. (2024). *Learning from Offline and Online Experiences: A Hybrid Adaptive Operator Selection Framework*. GECCO 2024, 1017–1025. DOI: https://doi.org/10.1145/3638529.3654062. Исследует адаптивный выбор операторов на основе offline- и online-опыта. Переносимый принцип: прошлые задачи и текущая задача несут разную информацию и должны объединяться с контролем релевантности.
- Núñez-Molina, C., Asai, M., Mesejo, P. & Fernández-Olivares, J. (2024). *On Using Admissible Bounds for Learning Forward Search Heuristics*. Proceedings of IJCAI 2024. https://ijcai.org/proceedings/2024/0747.pdf. Исследует использование admissible bounds при обучении поисковых эвристик и подчёркивает зависимость результата от целевой величины и функции потерь. Переносимый принцип: доказуемая граница должна сохраняться отдельно от обучаемого прогноза.
- Shimbo, M. & Ishida, T. (2003). *Controlling the learning process of real-time heuristic search*. Artificial Intelligence 146(1), 1–41. DOI: https://doi.org/10.1016/S0004-3702(03)00012-2. Рассматривает управление объёмом исследования и баланс краткосрочного решения и долгосрочного улучшения. Переносимый принцип: адаптация должна учитывать не только качество будущей политики, но и полезность текущего эпизода.

**Связь:** AL-AR04-127 — регистрация эпизодов, извлечение признаков, раздельное использование offline/online-опыта, обучение и калибровка эвристик, сравнение стратегий, обнаружение сдвига, проверка потери ветвей и governance обновлений.

**Ограничения:** источники рассматривают конкретные классы задач и формальные постановки. Они не доказывают универсальность описанного механизма, не подтверждают его реализацию в IThink и не дают основания утверждать, что система обладает сознанием или общим интеллектом.


## 23. Ограниченное метарассуждение, value of computation и anytime-исполнение

- Horvitz, E. J. (1990). *Computation and Action Under Bounded Resources*. https://www.microsoft.com/en-us/research/publication/computation-action-bounded-resources/. Формализует гибкие приближённые вычисления и decision-theoretic управление расходом ограниченных ресурсов. Переносимый принцип: сравнивать ожидаемую пользу дополнительного вычисления с задержкой и стоимостью.
- Conitzer, V. & Sandholm, T. (2003). *Definition and Complexity of Some Basic Metareasoning Problems*. IJCAI 2003, 1099–1105. https://ijcai.org/proceedings/2003/157. Анализирует вычислительную сложность распределения времени между алгоритмами и выбора мета-действий. Переносимый принцип: оптимальное распределение может быть само сложной задачей; контроллеру нужны ограниченные приближённые процедуры.
- Zilberstein, S. (1995). *Rationality and Intelligence*. Proceedings of IJCAI 1995. https://ijcai.org/proceedings/1995/123. Рассматривает metareasoning, anytime algorithms и управление вычислительными ресурсами. Переносимый принцип: качество результата зависит от выделенного времени; составная система должна сохранять interruptibility.
- Zilberstein, S. (1995). *Knowledge-Based Anytime Computation*. IJCAI 1995. https://ijcai.org/proceedings/1995/101. Различает interruptible и contract algorithms и описывает композицию anytime-вычислений. Переносимый принцип: прерываемость должна быть спроектирована и проверена на уровне композиции.
- Lieder, F. & Griffiths, T. L. (2017). *Strategy selection as rational metareasoning*. Psychological Review 124(6), 762–794. https://doi.org/10.1037/rev0000075. Развивает resource-rational подход к выбору вычислительных стратегий. Переносимый принцип: алгоритм и его вычислительная стоимость рассматриваются совместно.
- Russell, S. & Wefald, E. (1991). *Do the Right Thing: Studies in Limited Rationality*. MIT Press. https://mitpress.mit.edu/9780262680770/do-the-right-thing/. Классическая работа по ограниченной рациональности и ценности вычисления. Переносимый принцип: внутренние вычисления оцениваются через их влияние на последующие решения.
- *A Validated Ontology for Metareasoning in Intelligent Systems* (2022). Journal of Intelligence 10(4), 113. https://doi.org/10.3390/jintelligence10040113. Описывает сущности anytime-процессов, профилей производительности, предсказания качества, распределения времени и сохранения затрат. Переносимый принцип: метарассуждение нуждается в явной модели процессов и их профилей.
- *Metareasoning for Planning Under Uncertainty* (IJCAI 2015). https://ijcai.org/proceedings/2015/229. Исследует приближённое метарассуждение для планирования и value of computation. Переносимый принцип: полное оптимальное метарассуждение может быть непрактичным; необходимы измеряемые приближения.

**Связь:** AL-AR04-128 — регистрация процессов, измерение стоимости операций, бюджеты, оценка ценности вычисления, ограничение метаконтроля, планирование квантов, starvation prevention, anytime-результаты, прерывание, checkpoint/resume и адаптация к устройству.

**Ограничения:** источники не доказывают универсальность описанного планировщика, не подтверждают его реализацию в IThink и не дают основания утверждать наличие сознания или общего интеллекта. Переносимые идеи требуют отдельной реализации, тестирования и governance-проверки.


## 24. Согласование параллельных ветвей, сериализуемость и детерминированное слияние

- Shapiro, M., Preguiça, N., Baquero, C. & Zawirski, M. (2011). *A comprehensive study of Convergent and Commutative Replicated Data Types*. INRIA Research Report RR-7506. https://inria.hal.science/inria-00555588/document. Формализует условия сходимости state-based и operation-based CRDT. Переносимый принцип: автоматическое слияние требует конкретных алгебраических свойств состояния и операций, а не произвольного объединения записей.
- Lampson, B. W. (1996). *How to Build a Highly Available System Using Consensus*. WDAG 1996. https://www.microsoft.com/en-us/research/wp-content/uploads/1996/10/Acrobat.pdf. Объясняет replicated deterministic state machines и роль согласованного порядка входов. Переносимый принцип: одинаковый детерминированный переход при одинаковом порядке входов обеспечивает воспроизводимое состояние.
- Rosenkrantz, D. J., Stearns, R. E. & Lewis, P. M. II (1984). *Consistency and Serializability in Concurrent Database Systems*. SIAM Journal on Computing 13(3), 508–530. DOI: https://doi.org/10.1137/0213032. Рассматривает сериализацию и информационные зависимости чтений/записей. Переносимый принцип: согласованность конкурентного исполнения требует учитывать происхождение прочитанных и записанных значений.
- Hegner, S. J. (2017). *Constraint-Preserving Snapshot Isolation*. https://people.cs.umu.se/hegner/Publications/PDF/amai15.pdf. Анализирует ограничения snapshot isolation и случаи, когда конкурентные транзакции нарушают общие integrity constraints. Переносимый принцип: отсутствие прямого конфликта записи не гарантирует сохранение глобальных ограничений.
- Papadimitriou, C. H. (1979). *The Serializability of Concurrent Database Updates*. Journal of the ACM 26(4), 631–653. DOI: https://doi.org/10.1145/322154.322158. Исследует serializability concurrent updates и вычислительную сложность распознавания допустимых историй. Переносимый принцип: не всякий конкурентный порядок можно безопасно принять; необходима формальная модель конфликтов.

**Связь:** AL-AR04-129 — изоляция ветвей, snapshot versions, read/write sets, conflict graph, коммутативность типизированных операций, семантические инварианты, deterministic commit plan, атомарная публикация и сохранение конфликтных альтернатив.

**Ограничения:** источники относятся к базам данных и распределённым системам. Они не доказывают, что описанный протокол автоматически решает все семантические конфликты когнитивной модели. IThink должен отдельно реализовать, тестировать и валидировать типы данных, контракты операций и предметные инварианты.

## 25. Обнаружение сигнала, вероятностное обновление, устойчивость к ложной информации, удержание знаний и ослабление смещений

- Green, D. M. & Swets, J. A. (1966). *Signal Detection Theory and Psychophysics.* Wiley. Первоисточник разделения чувствительности (d′) и критерия (c), ROC-кривых. Переносимый принцип: способность различать сигнал и склонность к ложным срабатываниям — разные величины; их смешение делает оценку детектора неинтерпретируемой. Связь: рецепт 163.
- Swets, J. A. (1988). *Measuring the accuracy of diagnostic systems.* Science, 240(4857), 1285–1290. DOI: https://doi.org/10.1126/science.3287615 . Показывает, что ROC/AUC измеряет различение независимо от порога и распределения классов. Переносимый принцип: качество классификатора сообщается вместе с рабочим порогом и ценами ошибок. Связь: рецепт 163.
- Macmillan, N. A. & Creelman, C. D. (2005). *Detection Theory: A User's Guide.* 2nd ed., Lawrence Erlbaum. Методика оценки d′ и c, rating scales, meta-d′. Переносимый принцип: калибровка ответов измеряется отдельно от чувствительности. Связь: рецепт 163.
- Stanislaw, H. & Todorov, N. (1999). *Calculation of signal detection theory measures.* Behavior Research Methods, Instruments, & Computers, 31(1), 137–149. DOI: https://doi.org/10.3758/BF03200707 . Практические формулы перехода от частот к d′/c, обращение с нулевыми/единичными частотами. Переносимый принцип: вычисление чувствительности требует явных правил для граничных частот. Связь: рецепт 163.
- Tversky, A. & Kahneman, D. (1974). *Judgment under Uncertainty: Heuristics and Biases.* Science, 185(4157), 1124–1131. DOI: https://doi.org/10.1126/science.185.4157.1124 . Классические ошибки суждения: базовая частота, доступность, якорение. Переносимый принцип: обновление убеждений и оценка вероятностей нуждаются в защите от этих ошибок. Связь: рецепты 164, 167.
- Tversky, A. & Kahneman, D. (1983). *Extensional versus intuitive reasoning: the conjunction fallacy in probability judgment.* Psychological Review, 90(4), 293–315. DOI: https://doi.org/10.1037/0033-295X.90.4.293 . Конъюнкционная ошибка. Переносимый принцип: вероятность совместного события не усиливается свидетельствами по слагаемым. Связь: рецепт 164.
- Gigerenzer, G. & Hoffrage, U. (1995). *How to improve Bayesian reasoning without instruction: frequency formats.* Psychological Review, 102(4), 684–704. DOI: https://doi.org/10.1037/0033-295X.102.4.684 . Частотный формат улучшает обновление без инструктажа. Переносимый принцип: запись расчётной процедуры в частотах/odds повышает воспроизводимость. Связь: рецепт 164.
- Lewandowsky, S., Stritzke, W. G. K., Oberauer, K. & Morales, M. (2005). *Memory for fact, fiction, and misinformation: The Iraq War 2003.* Psychological Science, 16(3), 190–195. DOI: https://doi.org/10.1111/j.0956-7976.2005.01543.x . Ложная информация влияет на суждения после опровержения (continued influence). Переносимый принцип: исправление должно адресовать следствия, а не только источник. Связь: рецепт 165.
- Ecker, U. K. H., Lewandowsky, S., Cook, J., Schmid, P., Fazio, L. K., Brashier, N., Kendeou, P., Vraga, E. K. & Amazeen, M. A. (2022). *The psychological drivers of misinformation belief and its resistance to correction.* Nature Reviews Psychology, 1, 13–29. DOI: https://doi.org/10.1038/s44159-021-00006-y . Обзор механизмов устойчивости ложных утверждений. Переносимый принцип: устойчивость ложного содержания — многомерное явление, требующее отдельных мер. Связь: рецепт 165.
- Hasher, L., Goldstein, D. & Toppino, T. (1977). *Frequency and the conference of referential validity.* Journal of Verbal Learning and Verbal Behavior, 16(1), 107–112. DOI: https://doi.org/10.1016/S0022-5371(77)80029-6 . Первое подтверждение ирреального правдоподобия повторения. Переносимый принцип: частота повторения не является свидетельством истинности. Связь: рецепт 165.
- Pennycook, G., Cannon, T. D. & Rand, D. G. (2018). *Prior exposure increases perceived accuracy of fake news.* Journal of Experimental Psychology: General, 147(8), 1111–1126. DOI: https://doi.org/10.1037/xge0000465 . Предварительное повторное столкновение повышает оценку достоверности ложных заголовков. Переносимый принцип: знание правильного факта и устойчивость к ложному воздействию — разные измерения. Связь: рецепт 165.
- Roozenbeek, J. & van der Linden, S. (2020). *Fake news game confers psychological resistance against online misinformation.* Palgrave Communications, 6, 65. DOI: https://doi.org/10.1057/s41599-020-0494-4 . Игровая инокуляция повышает устойчивость в заданных условиях эксперимента. Переносимый принцип: предварительное знакомство с техниками манипуляции — измеряемое вмешательство с границами. Связь: рецепт 165.
- Roediger, H. L. & Karpicke, J. D. (2006). *Test-enhanced learning: Taking memory tests improves long-term retention.* Psychological Science, 17(3), 249–255. DOI: https://doi.org/10.1111/j.1467-9280.2006.01693.x . Эффект тестирования: извлечение удерживает лучше перечитывания. Переносимый принцип: закрепление знаний планируется через активное извлечение. Связь: рецепт 166.
- Rowland, C. A. (2014). *The effect of testing versus restudy on retention: A meta-analytic review of the testing effect.* Psychological Bulletin, 140(6), 1432–1463. DOI: https://doi.org/10.1037/a0037559 . Мета-анализ эффекта тестирования. Переносимый принцип: величина эффекта зависит от условий и лага теста; результат вне условий не обобщается. Связь: рецепт 166.
- Cepeda, N. J., Pashler, H., Vul, E., Wixted, J. T. & Rohrer, D. (2006). *Distributed practice in verbal recall tasks: A review and quantitative synthesis.* Psychological Bulletin, 132(3), 354–380. DOI: https://doi.org/10.1037/0033-295X.132.3.354 . Распределение практики улучшает удержание; оптимальный интервал зависит от задержки. Связь: рецепт 166.
- Dunlosky, J., Rawson, K. A., Marsh, E. J., Nathan, M. J. & Willingham, D. T. (2013). *Improving students' learning with effective learning techniques.* Psychological Science in the Public Interest, 14(1), 4–58. DOI: https://doi.org/10.1177/1529100612454419 . Сравнение десяти техник обучения: извлечение и распределение — наивысшая полезность. Связь: рецепт 166.
- Heuer, R. J. (1999). *Psychology of Intelligence Analysis.* CIA Center for the Study of Intelligence. Анализ конкурирующих гипотез (ACH), работа с подтверждающим смещением. Переносимый принцип: диагностичность свидетельства важнее числа подтверждений. Связь: рецепт 167.
- Klein, G. (1998). *Sources of Power: How People Make Decisions.* MIT Press. Распознаваемые решения (RPD), происхождение экспертной интуиции; описывает проспективный постмортем. Связь: рецепт 167; будущий кандидат — рецепт об экспертной интуиции.
- Klein, G. (2007). *Performing a project premortem.* Harvard Business Review, 85(9), 18–19. Рабочая процедура pre-mortem. Связь: рецепт 167.
- Lord, C. G., Lepper, M. R. & Preston, E. (1984). *Considering the opposite: A corrective strategy for social judgment.* Journal of Personality and Social Psychology, 47(6), 1231–1243. DOI: https://doi.org/10.1037/0022-3514.47.6.1231 . Рассмотрение противоположного снижает суждения при якорении в заданных условиях. Связь: рецепт 167.
- Fischhoff, B. (1982). *Debiasing.* In D. Kahneman, P. Slovic & A. Tversky (Eds.), Judgment under Uncertainty: Heuristics and Biases (pp. 422–444). Cambridge University Press. Систематический обзор мер ослабления смещений: меры частичны и контекстуальны. Связь: рецепт 167.
- Tetlock, P. E. (2005). *Expert Political Judgment: How Good Is It? How Can We Know?* Princeton University Press. Качество экспертных прогнозов, роль конкурирующих перспектив. Ограничение: область политических прогнозов. Связь: рецепт 167.

**Связь:** рецепты 163–167 (`docs/human-thought-algorithms/`), маршрут — `00_MVP_CYCLE.md` §Расширение 0.6.

**Ограничения:** источники относятся к психологии суждения и обучения, лабораторным и мета-аналитическим данным. Они не доказывают применимость этих процедур к автоматическим когнитивным системам IThink и не подтверждают реализацию рецептов. Часть библиографических метаданных, полученных через поиск без сверки с издательскими страницами, требует проверки; такие источники в этот раздел не внесены. Переносимые принципы требуют отдельной реализации, экспериментов и governance-проверки.

**Дополнение §25 (2026-12-16, статистическая гигиена — рецепт 168):**

- Simmons, J. P., Nelson, L. D. & Simonsohn, U. (2011). *False-Positive Psychology: Undisclosed Flexibility in Data Collection and Analysis Allows Presenting Anything as Significant.* Psychological Science, 22(11), 1359–1366. DOI: https://doi.org/10.1177/0956797611417632 . Исследовательские степени свободы порождают ложные находки; предложения: preregistration, раскрытие числа наблюдений. Связь: рецепт 168.
- Gelman, A. & Loken, E. (2013). *The Garden of Forking Paths.* Документ о неявных развилках аналитических путей; точный счёт труден, сильные утверждения требуют репликации. Связь: рецепт 168.
- Benjamini, Y. & Hochberg, Y. (1995). *Controlling the false discovery rate: a practical and powerful approach to multiple testing.* Journal of the Royal Statistical Society: Series B, 57(1), 289–300. DOI: https://doi.org/10.1111/j.2517-6161.1995.tb02031.x . Формализация FDR как основания поправки на множественность. Связь: рецепт 168.
- Ioannidis, J. P. A. (2005). *Why Most Published Research Findings Are False.* PLoS Medicine, 2(8), e124. DOI: https://doi.org/10.1371/journal.pmed.0020124 . Условия, при которых найденные «факты» ложны: мощность, число проверок, селективность. Связь: рецепт 168.
- Bland, J. M. & Altman, D. G. (1994). *Regression towards the mean.* BMJ, 308(6942), 1499. DOI: https://doi.org/10.1136/bmj.308.6942.1499 . Классическое объяснение регрессии к среднему и ложных интерпретаций. Связь: рецепт 168.
- Barnett, A. G., van der Pols, J. C. & Dobson, A. J. (2005). *Regression to the mean: what it is and how to deal with it.* International Journal of Epidemiology, 34(1), 215–220. DOI: https://doi.org/10.1093/ije/dyh299 . Условия идентифицируемости регрессии и способы учёта. Связь: рецепт 168.
- Open Science Collaboration (2015). *Estimating the reproducibility of psychological science.* Science, 349(6251), aac4716. DOI: https://doi.org/10.1126/science.aac4716 . Доля успешных репликаций существенно ниже доли исходных находок. Связь: рецепт 168.
- Kerr, N. L. (1998). *HARKing: Hypothesizing After the Results are Known.* Personality and Social Psychology Review, 2(3), 196–217. DOI: https://doi.org/10.1207/s15327957pspr0203_2 . Описание HARKing и его рисков для накопления знаний. Связь: рецепт 168.

## 26. Происхождение данных, трассировка исполнения и воспроизводимость решений

- W3C. *PROV-DM: The PROV Data Model*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-dm/. Нормативная модель сущностей, действий, агентов, derivation, attribution и provenance bundles. Используется как основа общей структуры происхождения, с доменными расширениями IThink.
- W3C. *Constraints of the PROV Data Model*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-constraints/. Определяет ограничения валидности PROV-описаний. Используется как ориентир для проверки временной и структурной согласованности provenance.
- W3C. *PROV Model Primer*. W3C Working Group Note, 30 April 2013. https://www.w3.org/TR/prov-primer/. Описывает практическое использование provenance для понимания происхождения данных, проверки соответствия процедурам и воспроизведения результатов.
- W3C. *PROV-N: The Provenance Notation*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-n/. Предоставляет нотацию для выражения provenance records; полезна как ориентир для человекочитаемого экспорта трасс.
- W3C. *Semantics of the PROV Data Model*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-sem/. Формализует семантические компоненты модели provenance и ограничения отношений.
- *A framework for supporting the reproducibility of computational experiments in multiple scientific domains*. Future Generation Computer Systems / ScienceDirect, 2025. https://www.sciencedirect.com/science/article/pii/S0167739X25002195. Обсуждает воспроизводимость вычислительных экспериментов, фиксацию окружения, зависимостей, входов, результатов и проверок. Используется как современный пример; перенос отдельных механизмов требует проверки применимости к лёгкому локальному runtime.

**Связь:** AL-AR04-130 — когнитивные трассы, типизированные события, provenance, causal graph, execution manifest, replay boundary, уровни воспроизводимости, аудит решений и trace-based explanation.

**Ограничения:** W3C PROV определяет модель происхождения, но не определяет истинность утверждений и не гарантирует точное воспроизведение вычисления. Публикация о вычислительных экспериментах рассматривает исследовательские workflow, а не всю архитектуру когнитивного runtime. В IThink требуется отдельная реализация, проверка и предметная валидация.


## 27. Эпистемическая самопроверка, truth maintenance и пересмотр знаний

- Doyle, J. (1979). *A Truth Maintenance System*. Artificial Intelligence, 12(3), 231–272. DOI: https://doi.org/10.1016/0004-3702(79)90008-0. Исследует представление причин убеждений, пересмотр допущений, dependency-directed backtracking и объяснение. Переносимый принцип: хранить основания и зависимости убеждений, а не только текущее значение.
- Doyle, J. (1979). *A Glimpse of Truth Maintenance*. IJCAI-79. https://ijcai.org/proceedings/1979/51. Краткое раннее изложение TMS и механизации пересмотра оснований. Переносимый принцип: основания убеждений должны быть объектами вычислительной системы.
- de Kleer, J. (1986). *An Assumption-Based TMS*. Artificial Intelligence, 28(2), 127–162. DOI: https://doi.org/10.1016/0004-3702(86)90080-9. Рассматривает наборы допущений, контекстное исследование и работу с противоречивой информацией. Переносимый принцип: альтернативные наборы допущений могут сохраняться параллельно.
- de Kleer, J. (1986). *Problem Solving with the ATMS*. Artificial Intelligence, 28(2), 197–224. DOI: https://doi.org/10.1016/0004-3702(86)90082-2. Рассматривает интерфейс assumption-based TMS с общей системой решения задач. Переносимый принцип: система поддержки оснований — компонент более широкого reasoning runtime, а не отдельный разум.
- Alchourrón, C. E., Gärdenfors, P. & Makinson, D. (1985). *On the Logic of Theory Change: Partial Meet Contraction and Revision Functions*. The Journal of Symbolic Logic, 50(2), 510–530. DOI: https://doi.org/10.2307/2274239. Основополагающая формальная работа по рациональным операциям изменения множеств убеждений. Переносимый принцип: добавление, сокращение и пересмотр знаний — разные операции с различными ограничениями.
- Fermé, E. & Hansson, S. O. (2011). *AGM 25 Years: Twenty-Five Years of Research in Belief Change*. Journal of Philosophical Logic, 40, 295–331. DOI: https://doi.org/10.1007/s10992-011-9171-9. Обзор развития AGM и последующих формальных моделей belief change. Переносимый принцип: выбор модели пересмотра требует явных аксиом и анализа ограничений.
- Stanford Encyclopedia of Philosophy. *Paraconsistent Logic*. https://plato.stanford.edu/entries/logic-paraconsistent/. Обзор неэксплозивных отношений логического следования и способов работы с противоречивой информацией. Переносимый принцип: конфликт локально не должен автоматически разрешать произвольные выводы.
- Stanford Encyclopedia of Philosophy. *Logic of Belief Revision*. https://plato.stanford.edu/entries/logic-belief-revision/. Обзор формальных подходов к изменению убеждений, включая AGM. Переносимый принцип: рациональный пересмотр требует явных условий и не сводится к простому перезаписыванию факта.

**Связь:** AL-AR04-131 — инвентаризация claims и evidence, поиск противоречий, различение временных/контекстных конфликтов, проверка источников и преобразований, аудит вывода и допущений, локализация ошибки, зависимые выводы, различающие эксперименты, управляемая ревизия, локальное containment противоречий и историческое восстановление знания.

**Ограничения:** TMS/ATMS описывают механизмы поддержки оснований и допущений, а не универсальный алгоритм истинности. AGM формализует определённые свойства пересмотра убеждений, но не выбирает автоматически достоверный источник. Паранепротиворечивая логика ограничивает последствия противоречий, но сама по себе не разрешает конфликт. Источники обосновывают отдельные проектные принципы, но не подтверждают реализацию, производительность или наличие сознания у IThink.


## 27. Формирование понятий, категоризация и концептуальные структуры

- Sloutsky, V. M. (2010). *From Perceptual Categories to Concepts: What Develops?* Cognitive Science, 34(7), 1244–1286. DOI: https://doi.org/10.1111/j.1551-6709.2010.01129.x. Рассматривает развитие категоризации от перцептивных группировок к абстрактным понятиям и различия в структуре категорий. Переносимый принцип: не все понятия формируются одним и тем же способом.
- Murphy, G. L. (2016). *Is there an exemplar theory of concepts?* Psychonomic Bulletin & Review, 23, 1035–1042. DOI: https://doi.org/10.3758/s13423-015-0834-3. Обсуждает ограничения сведения понятий к прототипам или наборам экземпляров. Переносимый принцип: exemplar-представление полезно, но не является универсальным описанием понятия.
- Smith, J. D. (2014). *Prototypes, Exemplars, and the Natural History of Categorization*. Journal of Experimental Psychology: General. https://pmc.ncbi.nlm.nih.gov/articles/PMC3947400/. Рассматривает условия, в которых прототипные и экземплярные процессы могут быть полезны при категоризации. Переносимый принцип: представление категории следует выбирать по задаче и структуре данных.
- Gärdenfors, P. (2000). *Conceptual Spaces: The Geometry of Thought*. MIT Press. https://mitpress.mit.edu/9780262572194/conceptual-spaces/. Развивает представление понятий через геометрические структуры качественных измерений. Переносимый принцип: similarity и прототипы можно формализовать геометрически при наличии содержательных измерений.
- Fisher, D. H. (1987). *Knowledge Acquisition Via Incremental Conceptual Clustering*. Machine Learning, 2, 139–172. DOI: https://doi.org/10.1023/A:1022852608280. Описывает COBWEB и инкрементальное концептуальное кластеризование с ориентацией на предсказание свойств новых наблюдений. Переносимый принцип: категории могут формироваться постепенно, но результат кластеризации требует семантической проверки.
- Ganter, B. & Wille, R. (1999; 2nd ed. 2024). *Formal Concept Analysis: Mathematical Foundations*. Springer. DOI: https://doi.org/10.1007/978-3-031-63422-2. Формализует концепты как структуры объектов и общих атрибутов и исследует концептуальные иерархии через решётки. Переносимый принцип: отношения объект—атрибут можно анализировать формально, сохраняя различие между математической структурой и интерпретацией.
- Ganter, B., Stumme, G. & Wille, R. (eds.) (2005). *Formal Concept Analysis: Foundations and Applications*. Springer, LNCS 3626. DOI: https://doi.org/10.1007/3-540-31881-1. Сборник исследований по основаниям и приложениям FCA, включая обработку знаний, лингвистику, поиск и программную инженерию.
- Stanford Encyclopedia of Philosophy. *Scientific Discovery*. https://plato.stanford.edu/entries/scientific-discovery/. Обзор роли аномалий, теоретических ожиданий и концептуальных изменений в научном открытии. Переносимый принцип: аномалия инициирует процесс исследования, но не доказывает новую теорию или категорию.
- Medin, D. L. & Schaffer, M. M. (1978). *Context Theory of Classification Learning*. Psychological Review, 85(3), 207–238. DOI: https://doi.org/10.1037/0033-295X.85.3.207. Первичная работа по контекстному представлению экземпляров в классификации. Переносимый принцип: контекст и конкретные примеры могут влиять на категоризацию; одного усреднённого прототипа может быть недостаточно.
- Rosch, E. (1978). *Principles of Categorization*. В: Rosch & Lloyd (eds.), Cognition and Categorization. Lawrence Erlbaum. https://psych.hanover.edu/classes/cognition/papers/rosch.category.pdf. Классическая работа о базовом уровне категоризации, прототипичности и структуре естественных категорий. Переносимый принцип: типичность и принадлежность — разные характеристики.

**Связь:** AL-AR04-132 — обнаружение необходимости нового понятия, сбор примеров, типизация признаков, поиск инвариантов, сопоставление с онтологией, различение понятия/подтипа/атрибута/отношения, интенсиональная и экстенсиональная структуры, прототипы и экземпляры, концептуальные пространства, FCA, инкрементальная категоризация, причинно-функциональное обоснование, контрпримеры, оценка полезности и governed integration.

**Ограничения:** когнитивные исследования категоризации не задают универсального инженерного алгоритма; COBWEB оптимизирует конкретную постановку концептуальной кластеризации; FCA строит формальную структуру из заданного контекста, но не подтверждает онтологическую истинность; conceptual spaces требуют осмысленных измерений; философия научного открытия описывает сложный процесс, а не детерминированную процедуру генерации истинных понятий. Источники поддерживают отдельные проектные идеи, но не доказывают реализацию, производительность или сознание IThink.

**Дополнение §25 (2026-12-16, экспертная интуиция и пороговый выбор — рецепты 169, 170):**

- Klein, G. (1998). *Sources of Power: How People Make Decisions.* MIT Press. Первоисточник recognition-primed decision (RPD): распознавание ситуации → первый вариант → проверка осуществимости. Переносимый принцип: экспертный выбор часто начинается с распознавания, а не сравнения альтернатив; распознавание требует проверки условий. Связь: рецепт 169.
- Kahneman, D. & Klein, G. (2009). *Conditions for intuitive expertise: A failure to disagree.* American Psychologist, 64(6), 515–526. DOI: https://doi.org/10.1037/a0016755 . Консенсус: интуиция достоверна при обратимой обратной связи и сильных ограничениях среды; вне их — нет. Переносимый принцип: вердикт «доверять интуиции» определяется объективными условиями, а не силой уверенности. Связь: рецепт 169.
- Ericsson, K. A., Krampe, R. Th. & Tesch-Römer, C. (1993). *The role of deliberate practice in the acquisition of expert performance.* Psychological Review, 100(3), 363–406. DOI: https://doi.org/10.1037/0033-295X.100.3.363 . Экспертиза требует структурированной практики с обратной связью. Переносимый принцип: опыт без обратной связи не равен экспертизе. Связь: рецепт 169.
- Ratcliff, R. & McKoon, G. (2008). *The diffusion decision model: Theory and data for two-choice decision tasks.* Neural Computation, 20(4), 873–922. DOI: https://doi.org/10.1162/neco.2008.12-06-420 . Классическая DDM: дрейф, границы, начальная точка, нетерпеливое время. Переносимый принцип: скорость и точность решения управляются порогом; «медленно и/или неточно» имеет три разных источника. Связь: рецепт 170.
- Ratcliff, R., Smith, P. L., Brown, S. D. & McKoon, G. (2016). *Diffusion decision model: Current issues and history.* Trends in Cognitive Sciences, 20(4), 260–281. DOI: https://doi.org/10.1016/j.tics.2016.01.007 . Обзор и предупреждения против наивного подбора параметров. Связь: рецепт 170.
- Heitz, R. P. (2014). *The speed-accuracy tradeoff: history, methodology, behavior, and practice.* Frontiers in Neuroscience, 8, 203. DOI: https://doi.org/10.3389/fnins.2014.00203 . Обзор компромисса скорость/точность. Связь: рецепт 170.
- Bogacz, R., Brown, E., Moehlis, J., Hu, P. & Holmes, P. (2006). *The physics of optimal decision making: A formal analysis of models of performance in two-alternative choice tasks.* Psychological Review, 113(4), 700–765. DOI: https://doi.org/10.1037/0033-295X.113.4.700 . Оптимальность порогов при заданных ценах и дрейфе. Связь: рецепт 170.
- Palmer, J., Huk, A. C. & Shadlen, M. N. (2005). *The speed-accuracy tradeoff in drift diffusion models.* Journal of Vision, 5(10), 7. DOI: https://doi.org/10.1167/5.10.7 . Количественная проверка кривой скорость-точность. Связь: рецепт 170.

**Дополнение §25 (2026-12-16, разгрузка и качество измерения — рецепты 171, 172):**

- Risko, E. F. & Gilbert, S. J. (2016). *Digital offloading: How smartphones and computers affect where and how we remember things.* Social Cognitive and Affective Neuroscience, 11(9), 1324–1333. DOI: https://doi.org/10.1093/scan/nsw054 . Обзор цифровой разгрузки: стратегии памяти при доступности внешнего хранения. Переносимый принцип: разгрузка — управляемая стратегия с издержками, требующая карты доступности. Связь: рецепт 171.
- Sparrow, B., Liu, J. & Wegner, D. M. (2011). *Google Effects on Memory: Cognitive Consequences of Having Information at Our Fingertips.* Science, 333(6043), 776–778. DOI: https://doi.org/10.1126/science.1207745 . При доступности информации запоминается расположение, а не содержание. Переносимый принцип: разгрузка без трансактивной карты теряет и содержание, и место. Связь: рецепт 171.
- Wegner, D. M. (1987). *Transactive Memory: A Contemporary Analysis of the Group Mind.* In B. Mullen & G. R. Goethals (Eds.), Theories of Group Behavior. Springer. Оригинальное описание трансактивной памяти: «кто знает что». Связь: рецепт 171.
- Hutchins, E. (1995). *Cognition in the Wild.* MIT Press. Распределённое познание: система «агент + инструменты + связи». Ограничение: человеческая практика, не автоматическая система. Связь: рецепт 171.
- Cronbach, L. J. & Meehl, P. E. (1955). *Construct validity in psychological tests.* Psychological Bulletin, 52(4), 281–302. DOI: https://doi.org/10.1037/h0040957 . Классика конструктной валидности. Переносимый принцип: валидность требует явного определения того, что измеряется. Связь: рецепт 172.
- Messick, S. (1995). *Validity of psychological assessment.* American Psychologist, 50(9), 741–749. DOI: https://doi.org/10.1037/0003-066X.50.9.741 . Валидность — интерпретация в области, а не свойство инструмента вообще. Связь: рецепт 172 (перечень запрещённых утверждений).
- Campbell, D. T. & Fiske, D. W. (1959). *Convergent and discriminant validation by the multitrait-multimethod matrix.* Psychological Bulletin, 56(2), 81–105. DOI: https://doi.org/10.1037/h0046016 . Матрица «признак × метод»: конвергентная и дискриминантная валидность раздельно. Связь: рецепт 172.
- Bland, J. M. & Altman, D. G. (1986). *Statistical methods for assessing agreement between two methods of clinical measurement.* The Lancet, 327(8476), 307–310. DOI: https://doi.org/10.1016/S0140-6736(86)90837-8 . Согласие методов: коррелированность ≠ согласие. Связь: рецепт 172 (inter-method оценки).

**Дополнение §25 (2026-12-16, поток и прослеживаемость — рецепты 173, 174):**

- Lavie, N., Hirst, A., de Fockert, J. W. & Viding, E. (2004). *The role of perceptual load in visual distractor interference.* Journal of Experimental Psychology: Human Perception and Performance, 30(6), 1019–1038. DOI: https://doi.org/10.1037/0096-1523.30.6.1019 . Перегрузка восприятия управляет просачиванием отвлечений. Переносимый принцип: нагрузка входа — управляемая величина. Связь: рецепт 173.
- Pashler, H. (1994). *Dual-task interference in simple tasks: Data and theory.* Psychological Bulletin, 116(2), 220–244. DOI: https://doi.org/10.1037/0033-2909.116.2.220 . Бутылочное горлышко внимания: мощность обработки ограничена. Связь: рецепт 173.
- Sweller, J. (1988). *Cognitive load during problem solving: Effects on learning.* Cognitive Science, 12(2), 257–285. DOI: https://doi.org/10.1016/S0364-0213(88)80023-3 . Теория когнитивной нагрузки: избыточная нагрузка ухудшает обработку. Связь: рецепт 173.
- Altmann, E. M. & Trafton, J. G. (2002). *Memory for intentions: An analysis of cue-interruption effects.* Memory, 10(5), 305–321. DOI: https://doi.org/10.1080/09658210143000369 . Прерывания: стоимость восстановления зависит от состояния прерванной цели. Связь: рецепт 173.
- Mark, G., Gudith, D. & Klocke, U. (2008). *The cost of interrupted work: More speed and stress.* Proceedings of SIGCHI '08. DOI: https://doi.org/10.1145/1357054.1357072 . Стоимость переключений измерима: быстрее, но с ошибками и стрессом. Связь: рецепт 173.
- JCGM (2012). *International Vocabulary of Metrology (VIM), 3rd ed.* JCGM 200:2012. Определение метрологической прослеживаемости: непрерывная цепочка сопоставлений с документированной неопределённостью к эталону. Переносимый принцип: число правомерно только с подтверждённым происхождением. Связь: рецепт 174.
- JCGM (2008). *Guide to the expression of uncertainty in measurement (GUM).* JCGM 100:2008. Оценка и объединение неопределённости по звеньям цепочки. Связь: рецепты 174 и 56.
- ISO/IEC 17025:2017. *General requirements for the competence of testing and calibration laboratories.* Требования к прослеживаемости, условиям и документированию. Связь: рецепт 174.
- Taylor, B. N. & Kuyatt, C. E. (1994). *Guidelines for Evaluating and Expressing the Uncertainty of NIST Measurement Results.* NIST Technical Note 1297. Методология неопределённости типов A и B. Связь: рецепт 174.

**Дополнение §25 (2026-12-16, информационная релевантность — рецепт 175):**

- Pirolli, P. & Card, S. (1999). *Information Foraging.* Psychological Review, 106(4), 643–675. DOI: https://doi.org/10.1037/0033-295X.106.4.643 . Теория информационной охоты: движение по информационному следу к релевантному. Переносимый принцип: поиск — движение по оцениваемым связям с балансом затрат. Связь: рецепт 175.
- Pirolli, P. (2007). *Information Foraging Theory.* Oxford University Press. Развёрнутая рамка: след, оценка, остановка. Связь: рецепт 175.
- Saracevic, T. (2007). *Relevance: A review of the literature and a framework for thinking on the notion in information science.* Journal of the Association for Information Science and Technology, 58(13), 2126–2144. DOI: https://doi.org/10.1002/asi.20712 . Многозначность релевантности: отношение задача–документ, слои оценки. Переносимый принцип: релевантность — отношение к задаче, не свойство документа и не достоверность. Связь: рецепт 175.
- Rocchio, J. J. (1971). *Relevance feedback in information retrieval.* In S. E. Salton (Ed.), The SMART Retrieval System. Prentice-Hall. Уточнение запроса по найденным релевантным/нерелевантным. Связь: рецепт 175.
- Cooper, W. S. (1968). *Expected search length.* American Documentation, 19(1), 30–41. Мера эффективности поиска по порядку находок; основание для исчерпанности запаса. Связь: рецепт 175.

## 28. Абстракция, структурное сопоставление, инварианты и перенос обобщений

- Gentner, D. (1983). *Structure-Mapping: A Theoretical Framework for Analogy*. Cognitive Science, 7(2), 155–170. DOI: https://doi.org/10.1207/s15516709cog0702_3. Первичная работа по структурному сопоставлению аналогов. Различает сопоставление отношений и простое сходство атрибутов; систематичность взаимосвязанных отношений влияет на предпочтение соответствия. Переносимый принцип: выравнивать роли и отношения, сохранять несоответствия и не приравнивать структурную аналогию к доказанному тождеству механизмов.
- Gentner, D. & Hoyos, C. (2017). *Analogy and Abstraction*. Topics in Cognitive Science, 9(3), 672–693. DOI: https://doi.org/10.1111/tops.12278. Обзор связи аналогического выравнивания, формирования абстракций и переноса. Отмечает зависимость обобщения от процессов сравнения и знаний, а также то, что максимизация разнообразия примеров не всегда оптимальна. Переносимый принцип: хранить историю сравнения и не использовать разнообразие как безусловную цель.
- Falkenhainer, B., Forbus, K. D. & Gentner, D. (1989). *The Structure-Mapping Engine: Algorithm and Examples*. Artificial Intelligence, 41(1), 1–63. DOI: https://doi.org/10.1016/0004-3702(89)90077-5. Описывает вычислительную модель структурного сопоставления и её алгоритмические аспекты. Переносимый принцип: разделять генерацию соответствий, глобальное согласование и оценку структуры.
- Mitchell, M. (2021). *Abstraction and Analogy-Making in Artificial Intelligence*. Annals of the New York Academy of Sciences, 1505(1), 79–101. DOI: https://doi.org/10.1111/nyas.14619. Обзор символических, нейросетевых и вероятностных подходов к абстракции и аналогии в ИИ. Переносимый принцип: оценивать абстракцию на переносе и challenge-задачах; наличие отдельного алгоритма не доказывает человеческий уровень способности.
- Cousot, P. & Cousot, R. (1977). *Abstract Interpretation: A Unified Lattice Model for Static Analysis of Programs by Construction or Approximation of Fixpoints*. Proceedings of POPL 1977. DOI: https://doi.org/10.1145/512950.512973. Формализует отношение конкретных и абстрактных доменов для анализа программ. Переносимый принцип: явно определять отображение, сохраняемые свойства, приближения и условия звуковости; формальные гарантии действуют только при выполнении предпосылок модели.
- Peters, J., Bühlmann, P. & Meinshausen, N. (2016). *Causal Inference by Using Invariant Prediction: Identification and Confidence Intervals*. Journal of the Royal Statistical Society: Series B, 78(5), 947–1012. DOI: https://doi.org/10.1111/rssb.12167. Исследует причинный вывод через инвариантность предсказательных отношений между средами. Переносимый принцип: проверять устойчивость на различных средах, но не превращать ограниченную эмпирическую устойчивость в универсальную гарантию.
- Ben-David, S. et al. (2010). *A Theory of Learning from Different Domains*. Machine Learning, 79, 151–175. DOI: https://doi.org/10.1007/s10994-009-5152-4. Формализует условия и ограничения переноса между доменами. Переносимый принцип: перенос зависит от различий распределений и согласованности задач; домен назначения требует отдельной оценки.
- Rissanen, J. (1978). *Modeling by Shortest Data Description*. Automatica, 14(5), 465–471. DOI: https://doi.org/10.1016/0005-1098(78)90005-5. Основополагающая работа по принципу минимальной длины описания. Переносимый принцип: компактность модели может служить критерием сравнения, но не является самостоятельным доказательством истинности или причинной адекватности.
- Tenenbaum, J. B. et al. (2011). *How to Grow a Mind: Statistics, Structure, and Abstraction*. Science, 331(6022), 1279–1285. DOI: https://doi.org/10.1126/science.1192788. Обсуждает сочетание статистического обучения, структурных представлений и абстракции в человеческом познании. Переносимый принцип: обобщение опирается на структуру и предпосылки, а не только на частотное повторение.
- Lake, B. M. et al. (2017). *Building Machines That Learn and Think Like People*. Behavioral and Brain Sciences, 40, e253. DOI: https://doi.org/10.1017/S0140525X16001837. Обсуждает композиционность, причинные модели, обучение через малое число примеров и перенос в системах, ориентированных на человеческие когнитивные способности. Переносимый принцип: проверять гибкость и перенос, а не только точность на знакомом распределении.

**Связь:** AL-AR04-133 — структурное выравнивание объектов и отношений, выделение общих подструктур, построение concrete-to-abstract mapping, генерация и проверка инвариантов, оценка гранулярности, обнаружение ложной аналогии, разделение корреляционных и причинных утверждений, генерация контрпримеров, проверка переноса, фиксация scope и управляемое принятие абстракций.

**Ограничения:** структура-мэппинг формализует сопоставление представлений, но не гарантирует семантическую истинность соответствий. Абстрактная интерпретация предоставляет формальные гарантии только при заданных доменах и доказанных свойствах отображений. Инвариантное предсказание требует условий идентификации и не превращает любую устойчивую ассоциацию в причинность. Domain adaptation не гарантирует перенос на произвольный домен. MDL-компактность не является критерием истины. Обзоры когнитивных исследований не доказывают, что архитектура IThink воспроизводит человеческое сознание или AGI.


## 29. Рекурсивное мышление, композиционность и иерархические модели

- Lake, B. M. & Baroni, M. (2023). *Human-like systematic generalization through a meta-learning neural network*. Nature, 623, 115–121. DOI: https://doi.org/10.1038/s41586-023-06668-3. Исследует систематическое обобщение через новые сочетания знакомых компонентов. Переносимый принцип: проверять новые комбинации отдельно от знакомых сочетаний; ограничения конкретной модели и экспериментальной задачи должны оставаться явными. Работа не доказывает, что любая композиционная архитектура получает человеческий уровень обобщения.
- Sutton, R. S., Precup, D. & Singh, S. (1999). *Between MDPs and semi-MDPs: A framework for temporal abstraction in reinforcement learning*. Artificial Intelligence, 112(1–2), 181–211. DOI: https://doi.org/10.1016/S0004-3702(99)00052-1. Формализует временно протяжённые действия (options) и связь между MDP и semi-MDP. Переносимый принцип: составная процедура может иметь условия запуска, внутреннюю политику и завершение; временная абстракция применима к соответствующим моделям последовательного принятия решений, но не ко всем типам знаний.
- Riemer, M., Liu, M. & Tesauro, G. (2018). *Learning Abstract Options*. Advances in Neural Information Processing Systems 31. URL: https://proceedings.neurips.cc/paper/2018/hash/cdf28f8b7d14ab02d12a2329d71e4079-Abstract.html. Исследует иерархическое построение временных абстракций на нескольких разрешениях. Переносимый принцип: внутренние политики, условия завершения и композиции более высокого уровня должны быть представлены явно; результаты ограничены постановкой RL.
- Machado, M. C., Barreto, A., Precup, D. & Bowling, M. (2023). *Temporal Abstraction in Reinforcement Learning with the Successor Representation*. Journal of Machine Learning Research, 24(80), 1–69. URL: https://jmlr.org/papers/v24/21-1213.html. Рассматривает обнаружение временных абстракций через successor representation и комбинации options. Переносимый принцип: представление состояния и набор временных абстракций могут уточняться взаимно; не предполагается автоматическая переносимость между доменами.
- Vilela, J. & Hill, R. (2022). *Hierarchical planning in a supervisory control context with compositional abstraction*. Discrete Event Dynamic Systems, 32, 89–113. DOI: https://doi.org/10.1007/s10626-021-00349-x. Исследует композиционную абстракцию и иерархическое планирование при формальных условиях эквивалентности. Переносимый принцип: композиционное упрощение должно сохранять свойства, важные для планирования, и требует проверки предпосылок модели.
- Hutsebaut-Buysse, M., Mets, K. & Latré, S. (2022). *Hierarchical Reinforcement Learning: A Survey and Open Research Challenges*. Machine Learning and Knowledge Extraction, 4(1), 172–221. DOI: https://doi.org/10.3390/make4010009. Обзор иерархического RL, state/time abstractions, options и открытых проблем автоматического обнаружения навыков. Переносимый принцип: абстракции могут повышать повторное использование и интерпретируемость, но выбор подходящих абстракций и их перенос остаются исследовательскими задачами.

**Связь:** AL-AR04-134 использует композиционность и систематическое обобщение для создания новых комбинаций известных компонентов; options и иерархические модели — для временных навыков; композиционную абстракцию — для построения уровней, сохраняющих выбранные свойства.

**Ограничения:** эксперименты по систематическому обобщению относятся к определённым моделям и наборам задач; options формализуют временно протяжённые действия в RL, а не универсальную семантику мышления; композиционная абстракция сохраняет свойства только при выполнении формальных предпосылок. Эти источники не доказывают, что описанный контур реализует человеческое сознание или AGI.



## 30. Многоуровневое причинное мышление, композиция механизмов и динамика сложных систем (AL-AR04-135)

- Pearl, J. (2009). *Causality: Models, Reasoning, and Inference* (2nd ed.). Cambridge University Press. Базовая формализация структурных причинных моделей, причинных графов, интервенций и контрфактуалов. Переносимый принцип: причинные утверждения требуют явной модели и предпосылок; оператор do() имеет точную семантику и не является синонимом условного наблюдения.
- Spirtes, P. & Zhang, K. (2016). *Causal discovery and inference: concepts and recent methodological advances*. Applied Informatics, 3, 3. DOI: https://doi.org/10.1186/s40535-016-0018-x. Обзор обнаружения причинной структуры, манипуляций, причинных моделей и предпосылок constraint-based подходов. Переносимый принцип: алгоритмы обнаружения структуры зависят от предпосылок и данных; результат нельзя считать безусловной причинной истиной.
- Richardson, G. P. (2024). *What is (quantitative) system dynamics modeling? Defining characteristics and the opportunities they create*. System Dynamics Review. DOI: https://doi.org/10.1002/sdr.1762. Описывает системную динамику через причинные обратные связи, накопления, задержки, уравнения и анализ динамики. Переносимый принцип: поведение сложной системы зависит от структуры обратных связей и задержек; статическая корреляционная картина не заменяет динамическую модель.
- *A system dynamics glossary* (System Dynamics Review). DOI: https://doi.org/10.1002/sdr.1641. Содержит терминологию причинных связей, полярности, задержек, диаграмм обратных связей и closed-loop thinking. Переносимый принцип: обозначения связей и петель должны иметь точные определения.
- Geiger, A. et al. (2025). *Causal Abstraction: A Theoretical Foundation for Mechanistic Interpretability*. Journal of Machine Learning Research, 26(83), 1–64. https://www.jmlr.org/beta/papers/v26/23-0058.html. Формализует причинную абстракцию для анализа механизмов нейросетей. Переносимый принцип: абстрактное представление нужно проверять на сохранение причинных отношений; результаты не дают универсальной гарантии для произвольных физических или когнитивных систем.
- Rischel, E. F. & Weichwald, S. (2021). *Compositional abstraction error and a category of causal models*. Proceedings of UAI, PMLR 161, 1013–1023. https://proceedings.mlr.press/v161/rischel21a.html. Исследует композиционность преобразований причинных моделей и накопление ошибок абстракции. Переносимый принцип: последовательные преобразования должны учитывать композиционную ошибку, а не только локальную корректность каждого шага.
- Weinstein, E. N. & Blei, D. M. (2026). *Hierarchical Causal Models*. Journal of Machine Learning Research, 27(37), 1–73. https://jmlr.org/beta/papers/v27/25-0899.html. Рассматривает причинный вывод при иерархически вложенных данных. Переносимый принцип: структура вложенности может быть важна для идентификации и анализа; результат ограничен определённым формализмом и задачами иерархических данных.
- *Mapping complex public health problems with causal loop diagrams* (International Journal of Epidemiology, 2024). https://academic.oup.com/ije/article/53/4/dyae091/7712215. Обсуждает петли обратной связи, их взаимодействие и многоуровневые временные масштабы в сложных системах. Переносимый принцип: обратные связи могут менять поведение системы во времени; качественная диаграмма сама по себе не определяет количественную динамику.
- *Necessary conditions for valid causal inference from observational data* (2025). DOI: https://doi.org/10.1080/10408444.2025.2611827. Сопоставляет DAG, потенциальные исходы, SCM, системную динамику и временные причинные модели. Переносимый принцип: формализмы взаимодополняют друг друга, но отвечают на разные вопросы и требуют разных предпосылок.

**Связь:** AL-AR04-135 собирает локальные причинные модели через типизированные интерфейсы; различает SCM/DAG и динамические модели с обратной связью; проверяет запасы, потоки, задержки, глобальные балансы, интервенции, контрфактуалы, межуровневую причинную абстракцию, распространение неопределённости, чувствительность, сценарные прогнозы, дрейф и транспортируемость. Использует 00AG, 00I, 00U, 00V, 00W, 00X и AL-AR04-113, 123, 128–134.

**Ограничения:** причинные графы и SCM не дают причинную идентификацию без предпосылок о структуре, вмешательствах, измерениях и скрытых факторах. Системная динамика описывает динамику заданной модели, но симуляция не подтверждает истинность её причинной структуры. Диаграммы обратных связей полезны для качественного анализа, однако без количественной модели не позволяют надёжно вывести конкретную траекторию, устойчивость или периодичность. Причинная абстракция в механистической интерпретируемости ИИ не доказывает, что аналогичные отображения автоматически корректны в биологии, физике, экономике или человеческом мышлении. Иерархические причинные модели решают определённый класс задач вложенных данных, а не универсальную задачу межуровневой причинности. Ни один источник не подтверждает, что IThink уже реализует эти способности.


## 31. Междисциплинарное физическое моделирование, размерностный анализ и структурные аналогии (AL-AR04-136)

- Buckingham, E. (1914). *On physically similar systems; illustrations of the use of dimensional equations*. Physical Review, 4, 345–376. DOI: https://doi.org/10.1103/PhysRev.4.345. Первичная работа по размерностным уравнениям и физическому подобию. Ограничение: размерностный анализ не выводит неизвестную функцию и не устанавливает механизм без дополнительных оснований.
- Barenblatt, G. I. (1996). *Scaling, Self-similarity, and Intermediate Asymptotics*. Cambridge University Press. https://doi.org/10.1017/CBO9781107050242. Развивает теорию масштабирования и подобия. Ограничение: применимость зависит от выбора переменных, режимов и предпосылок асимптотического описания.
- Segel, L. A. & Edelstein-Keshet, L. (2013). *A Primer on Mathematical Models in Biology*, Chapter 4: Introduction to nondimensionalization and scaling. SIAM. https://doi.org/10.1137/1.9781611972504.ch4. Показывает роль безразмерных переменных для проверки размерностей, сокращения числа параметров и анализа доминирующих величин. Ограничение: безразмерная запись не подтверждает биологический механизм.
- Prothero, J. (2002). Perspectives on dimensional analysis in scaling studies. *Perspectives in Biology and Medicine*, 45(2), 175–189. https://doi.org/10.1353/pbm.2002.0037. Критически рассматривает перенос методов масштабирования из физики и инженерии на биологические системы. Важное предостережение: универсальное масштабирование между разными видами организмов может быть необоснованным.
- Prokop, B. & Gelens, L. (2026). Data-driven discovery of dynamical models in biology. *Nature Reviews Physics*, 8, 561–578. https://doi.org/10.1038/s42254-026-00955-4. Обзор методов обнаружения динамических моделей биологических систем, включая регрессионные, сетевые и декомпозиционные подходы. Ограничение: найденная по данным структура требует механистической и экспериментальной проверки.
- *Mechanistic dynamic modelling of biological systems: The road ahead* (2025). Current Opinion in Systems Biology, 42, 100553. https://doi.org/10.1016/j.coisb.2025.100553. Обсуждает механистические динамические модели и проблемы идентифицируемости, оценки параметров, неопределённости и надёжности прогнозов.
- *From FAIR to CURE: Guidelines for Computational Models of Biological Systems*. PMC: https://pmc.ncbi.nlm.nih.gov/articles/PMC11875277/. Руководство по описанию, воспроизводимости и публикации вычислительных механистических моделей биологических систем.
- *Guidelines for mechanistic modeling and analysis in cardiovascular research*. PMC: https://pmc.ncbi.nlm.nih.gov/articles/PMC11442102/. Практические рекомендации по механистическому моделированию, физическим основаниям, единицам и экспериментальным данным в сердечно-сосудистых исследованиях.
- *Combining dimensional analysis with model based systems engineering*. Systems Engineering. https://doi.org/10.1002/sys.21646. Рассматривает соединение размерностного анализа с инженерным системным моделированием; подчёркивает зависимость результата от выбора переменных и неединственность набора безразмерных групп.
- *The Spectrum of Mechanism-Oriented Models and Methods for Explanations of Biological Phenomena*. PMC: https://pmc.ncbi.nlm.nih.gov/articles/PMC8277120/. Различает типы механистических объяснений и вычислительных моделей, подчёркивает необходимость описывать методологию и происхождение информации.
- *Simulation modelling for immunologists*. Nature Reviews Immunology. https://doi.org/10.1038/s41577-019-0235-3. Обсуждает механистические модели, моделирование и симуляцию биологических процессов.

**Связь:** AL-AR04-136 использует AL-AR04-113, 123–125, 128–135. Он добавляет типизированные физические величины, размерностную однородность, безразмерные группы, балансы, многофизическую композицию, структурные аналогии, критерии подобия, идентифицируемость и независимую проверку.

**Ограничения:** размерностная согласованность необходима, но недостаточна для истинности модели. Buckingham Π не определяет неизвестную функциональную зависимость автоматически. Совпадение математических форм не доказывает тождество механизмов. Перенос масштабных закономерностей между биологическими видами и инженерными объектами требует дополнительных предпосылок. Data-driven discovery может предложить структуру, но не гарантирует причинную интерпретацию. AL-136 является проектной спецификацией IThink, а не доказательством существования универсального алгоритма вывода законов природы.


## 32. Научное открытие, генерация гипотез и экспериментальная проверка (AL-AR04-137)

- *Automated Scientific Discovery: From Equation Discovery to Autonomous Discovery Systems* (2025). Обзор автоматизированного научного открытия от обнаружения уравнений до автономных исследовательских систем. https://link.springer.com/article/10.1007/s10994-025-06955-2. Переносимый принцип: поиск, формирование гипотез и проверка — разные функции; текущие системы ещё не обеспечивают полного автономного создания интерпретируемых теорий.
- *Unifying AI-assisted scientific discovery around exploration, hypothesis generation, and testing (EXHYTE)* (2026). Обобщает этапы исследования, генерации гипотез и тестирования; выделяет узкое место перехода от идеи к исполняемой проверке и независимой обратной связи. https://www.sciencedirect.com/science/article/pii/S2666389926001698. Ограничение: обзорная рамка не доказывает автономность конкретной системы.
- *Automating the practice of science: Opportunities, challenges, and implications* (2025). Рассматривает автоматизацию научной практики и Bayesian optimal experimental design. https://pmc.ncbi.nlm.nih.gov/articles/PMC11804648/. Переносимый принцип: выбор информативного эксперимента зависит от качества исходной модели; активный дизайн следует сравнивать с простыми baseline и учитывать случаи ошибочной спецификации.
- Brunton, S. L., Proctor, J. L. & Kutz, J. N. (2016). *Discovering governing equations from data by sparse identification of nonlinear dynamical systems*. PNAS 113(15), 3932–3937. DOI: https://doi.org/10.1073/pnas.1517384113. Первичная работа по SINDy. Ограничение: разреженность предполагается относительно выбранного словаря; выбор координат, базиса, оценка производных и шум существенно влияют на результат.
- *Discovery of Physics From Data: Universal Laws and Discrepancies* (2020). https://www.frontiersin.org/journals/artificial-intelligence/articles/10.3389/frai.2020.00025/full. Обсуждает data-driven discovery, SINDy и влияние шума, выбора базиса и регуляризации. Ограничение: восстановленное уравнение не является автоматически универсальным законом.
- *Data-driven discovery of coordinates and governing equations* (2019). https://pmc.ncbi.nlm.nih.gov/articles/PMC6842598/. Показывает взаимосвязь выбора координат и обнаруживаемой динамики. Переносимый принцип: структура кандидата зависит от представления переменных.
- *Discovery of nonlinear dynamical systems using a Runge–Kutta inspired dictionary-based sparse regression approach* (2022). https://pmc.ncbi.nlm.nih.gov/articles/PMC9215218/. Рассматривает обнаружение динамических уравнений без прямого использования точечных оценок производных. Ограничение: устойчивость зависит от данных, интегратора, словаря и уровня шума.
- Wentz, J. & Doostan, A. (2023). *Derivative-based SINDy: Addressing the challenge of discovering governing equations from noisy data*. Computer Methods in Applied Mechanics and Engineering. DOI: https://doi.org/10.1016/j.cma.2023.116096. Обсуждает ограничения производных оценок при шумных данных и зависимость выбора метода от размерности, prior knowledge и цели.
- *Learning sparse nonlinear dynamics via mixed-integer optimization* (2022). https://link.springer.com/article/10.1007/s11071-022-08178-9. Рассматривает ограничения простого порогового отбора и способы учитывать структурные ограничения.
- Pearl, J. (2009). *Causality: Models, Reasoning, and Inference*, 2nd ed. Cambridge University Press. DOI: https://doi.org/10.1017/CBO9780511803161. Формальная база причинных моделей, вмешательств и контрфактуалов. Ограничение: идентификация зависит от структуры и предпосылок.
- Hernán, M. A. & Robins, J. M. (2020). *Causal Inference: What If*. Chapman & Hall/CRC. https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/. Причинные вопросы, estimands, вмешательства и анализ наблюдательных данных.
- Popper, K. R. (1959). *The Logic of Scientific Discovery*. Hutchinson. Методологическая роль фальсифицируемости. Ограничение: фальсифицируемость не является единственным критерием оценки научной теории и реальной исследовательской практики.
- Mayo, D. G. (2018). *Statistical Inference as Severe Testing: How to Get Beyond the Statistics Wars*. Cambridge University Press. DOI: https://doi.org/10.1017/9781107286184. Рассматривает строгость тестирования и способность процедуры выявить ошибку.
- Nosek, B. A. et al. (2018). *The preregistration revolution*. PNAS 115(11), 2600–2606. DOI: https://doi.org/10.1073/pnas.1708274114. Предрегистрация как способ раскрывать аналитические решения до получения результата; не гарантирует корректность самого дизайна.
- Munafò, M. R. et al. (2017). *A manifesto for reproducible science*. Nature Human Behaviour 1, 0021. DOI: https://doi.org/10.1038/s41562-016-0021. Поддерживает практики воспроизводимости, прозрачности и снижения систематических смещений.
- Wilkinson, M. D. et al. (2016). *The FAIR Guiding Principles for scientific data management and stewardship*. Scientific Data 3, 160018. DOI: https://doi.org/10.1038/sdata.2016.18. Принципы управляемости научных данных: findability, accessibility, interoperability, reusability.

**Связь:** AL-AR04-137 объединяет AL-AR04-123/124 (экспериментальный дизайн и научная новизна), AL-AR04-125 (композиция проверенных процедур), AL-AR04-128 (ресурсные бюджеты), AL-AR04-130/131 (provenance и пересмотр убеждений), AL-AR04-135/136 (причинные и физические модели). Он задаёт единый цикл от исследовательского вопроса до управляемого кандидата знания.

**Ограничения:** активный экспериментальный дизайн может ухудшаться при неверной модели; SINDy и символьная регрессия зависят от координат, словаря, шума и диапазона данных; причинное обнаружение требует явных предпосылок и часто не идентифицирует единственную структуру; предрегистрация снижает часть аналитической гибкости, но не устраняет bias; воспроизводимость вычисления не доказывает истинность теории. Ни один источник не подтверждает, что IThink уже реализует научное открытие или автономного исследователя.


## 33. Математическое мышление, формальные доказательства и открытие теорем (AL-AR04-138)

- Zhang, J. & Tan, S.-C. (2026). *Automated Conjecturing and Theorem Finding: A Survey*. Journal of Computer Science and Technology. DOI: https://doi.org/10.1007/s11390-026-6040-0. Обзор методов автоматического выдвижения гипотез и поиска теорем; разделяет символические и data-driven подходы. https://jcst.ict.ac.cn/article/doi/10.1007/s11390-026-6040-0. Ограничение: обзор методов не доказывает, что автоматическое conjecturing эквивалентно доказательству.
- Lean project. *Learn Lean*. Официальные учебные материалы Lean, включая функциональное программирование, формальное доказательство и математическую формализацию с Mathlib. https://lean-lang.org/learn/. Переносимый принцип: отделять генерацию доказательства от его формальной проверки и хранить точный контекст теории.
- Isabelle project. *Isabelle*. Официальный проект универсального proof assistant для выражения формул и доказательств в формальном исчислении. https://isabelle.in.tum.de/. Переносимый принцип: адаптеры к внешним proof assistants должны фиксировать версию, логику, теорию и границу доверия.
- Lakatos, I. (1976). *Proofs and Refutations: The Logic of Mathematical Discovery*. Cambridge University Press. https://www.cambridge.org/core/books/proofs-and-refutations/A11138AE31DB52797A6E4C3F1856E1CB. Методология развития математических понятий и теорем через гипотезы, доказательства, контрпримеры и уточнение скрытых лемм.
- Stanford Encyclopedia of Philosophy. *Imre Lakatos*. https://plato.stanford.edu/entries/lakatos/. Анализ метода proof/refutation и эволюции понятий. Ограничение: философско-методологическая модель не заменяет формальный checker.
- Stanford Encyclopedia of Philosophy. *Gödel’s Incompleteness Theorems* (обновление 2025). https://plato.stanford.edu/entries/goedel-incompleteness/. Условия теорем о неполноте, выводимости и ограничениях формальных теорий. Важно: неполнота относится к определённым классам достаточно сильных эффективных теорий; она не означает, что конкретная задача неразрешима только потому, что решатель не нашёл ответ.
- Stanford Encyclopedia of Philosophy. *Proof Theory*. https://plato.stanford.edu/entries/proof-theory/. Формальные доказательства, правила вывода и метатеоретические ограничения.
- OEIS Foundation. *The On-Line Encyclopedia of Integer Sequences*. https://oeis.org/. База целочисленных последовательностей как средство обнаружения известных закономерностей и кандидатов на соответствия. Ограничение: совпадение конечного префикса не доказывает равенство бесконечных последовательностей.

**Связь:** AL-AR04-138 предоставляет математические формальные контексты и доказательные операции для AL-AR04-132/133/134 (понятия, абстракции и композиция), AL-AR04-130/131 (provenance и аудит), AL-AR04-135/136 (математические структуры и физические модели), AL-AR04-137 (научное открытие), AL-AR04-125 (композиция проверенных процедур).

**Ограничения:** доказательство проверяется относительно конкретной теории и доверенных аксиом; формальная проверка не доказывает эмпирическую адекватность модели; конечный поиск не подтверждает универсальность за пределами полного конечного домена; таймаут не доказывает undecidability; отсутствие противоречий в тестах не доказывает непротиворечивость теории; теоремы Гёделя запрещают ожидать единой полной эффективной аксиоматизации достаточно сильной арифметики при соответствующих условиях.


## 34. Пространственное и геометрическое мышление, 3D-реконструкция и scene graphs (AL-AR04-139)

- Mascaro, R. & Chli, M. (2025). *Scene Representations for Robotic Spatial Perception*. Annual Review of Control, Robotics, and Autonomous Systems, 8, 351–377. DOI: https://doi.org/10.1146/annurev-control-040423-030709. Сравнивает метрические, метрически-семантические и метрически-семантически-топологические представления сцен. Ограничение: подходящий тип представления зависит от задачи.
- Xie, N. et al. (2025). *From 2D to 3D Cognition: A Brief Survey of General World Models*. https://arxiv.org/abs/2506.20134. Рассматривает 3D world representations, пространственное рассуждение и пространственное взаимодействие. Ограничение: генерация сцены не гарантирует соответствия физическим измерениям.
- Zha, J. et al. (2025). *How to Enable LLM with 3D Capacity? A Survey of Spatial Reasoning in LLM*. IJCAI 2025, 10817–10825. DOI: https://doi.org/10.24963/ijcai.2025/1200. Обзор 3D spatial understanding и интеграции языковых моделей с пространственными задачами.
- Deng, T. et al. (2025). *What Is The Best 3D Scene Representation for Robotics? From Geometric to Foundation Models*. https://arxiv.org/abs/2512.03422. Сравнивает point clouds, voxels, signed distance functions, scene graphs и нейронные представления. Ограничение: универсально лучшего представления нет; выбор зависит от операции и требований.
- Lee, Y. (2024). *Three-Dimensional Dense Reconstruction: A Review of Algorithms and Datasets*. Sensors 24(18), 5861. DOI: https://doi.org/10.3390/s24185861. Обзор классических и обучаемых методов плотной 3D-реконструкции; отмечает трудности динамических и сложных сцен.
- Wang, C. et al. (2024). *Deep learning-based 3D reconstruction from multiple images: A survey*. Neurocomputing 597, 128018. DOI: https://doi.org/10.1016/j.neucom.2024.128018. Многовидовая реконструкция, калиброванные камеры и SLAM.
- Zhao, Y. et al. (2025). *Towards Geometry Problem Solving in the Large Model Era: A Survey*. https://arxiv.org/abs/2506.02690. Обзор парсинга геометрических задач, диаграмм и методов рассуждения.
- *FormalGeo: Formal representation and solving for Euclidean plane geometry problems*. https://formalgeo.github.io/. Формальное представление конфигураций и проверяемое решение задач евклидовой геометрии.
- Shen, H. et al. (2026). *MechGeo: Autoformalizing and Proving Euclidean Geometry in Lean 4*. https://arxiv.org/abs/2608.02295. Автоформализация геометрии, контрпример-ориентированная диагностика и проверка proof candidates ядром Lean. Ограничение: экспериментальные результаты на конкретных benchmark не означают решение произвольных инженерных 3D-задач.
- Catalano, I. et al. (2026). *3-D Scene Graphs in Robotics: A Unified Representation Bridging Geometry, Semantics, and Action*. IEEE Transactions on Robotics. https://xplorestaging.ieee.org/document/11680567/. Рассматривает scene graph lifecycle и интеграцию геометрии, семантики и действий.

**Связь:** AL-AR04-139 связывает математические доказательства AL-AR04-138, научное исследование AL-AR04-137, физические модели AL-AR04-135/136 и иерархические представления AL-AR04-132/134. Он задаёт пространственный контракт для будущей интеграции с MIR 4D/MirEngine, не заявляя уже выполненную интеграцию.

**Ограничения:** неполные наблюдения могут не определять единственную реконструкцию; priors и симметрии — предположения, не измерения; геометрическая осуществимость не доказывает динамическую безопасность; формальное доказательство идеальной геометрии не гарантирует производственный допуск; точность зависит от сенсора, калибровки, frame и единиц.


## 35. Физическое мышление, динамические системы и физически информированные модели (AL-AR04-140)

- NASA Glenn Research Center. *Newton’s Laws of Motion*. https://www1.grc.nasa.gov/beginners-guide-to-aeronautics/newtons-laws-of-motion/. Импульс, сила, инерция и предпосылки частной записи F=ma.
- NASA Glenn Research Center. *Conservation of Energy*. https://www1.grc.nasa.gov/beginners-guide-to-aeronautics/conservation-of-energy/. Первый закон термодинамики, тепло, работа и изменение внутренней энергии.
- NASA. *Conservation of Mass*. https://www.nasa.gov/aeronautics/aeronautics-stem/bga/conservation-of-mass/. Потоки массы, контрольные объёмы и непрерывность.
- NIST. *Measurement Uncertainty*. https://www.nist.gov/itl/sed/topic-areas/measurement-uncertainty. Measurand, калибровка и вероятностная интерпретация неопределённости измерения.
- NIST Technical Note 1297. *Appendix A: Law of Propagation of Uncertainty*. https://www.nist.gov/pml/nist-technical-note-1297/nist-tn-1297-appendix-law-propagation-uncertainty. Линеаризованное распространение неопределённости, чувствительности и ковариации.
- Meng, C. et al. (2025). *When physics meets machine learning: a survey of physics-informed machine learning*. https://link.springer.com/article/10.1007/s44379-025-00016-0. Обзор способов интеграции физических знаний в data-driven модели.
- Sivaranjani, S. et al. (2026). *Control-oriented system identification: Classical, learning, and physics-informed approaches*. Annual Reviews in Control, 62, 101067. DOI: https://doi.org/10.1016/j.arcontrol.2026.101067. Связь идентификации, физических структур, свойств управления и ограничений.
- Pillonetto, G., Chen, T. & Ljung, L. (2026). *A unified view of system identification in the learning era*. Nature Reviews Electrical Engineering. https://www.nature.com/articles/s44287-026-00345-z. Идентификация по конечным и шумным данным, сложность модели и неопределённость.
- Zhang, X. et al. (2026). *System identification for complex dynamical systems: a survey*. Complex Engineering Systems, 6, 13. DOI: https://doi.org/10.20517/ces.2026.12. Идентификация нелинейных, сетевых, меняющихся и частично наблюдаемых систем.
- Fridkin, S. (2026). *Physics-Informed Digital Twins in Computational Engineering: a PRISMA-ScR Review of Physics-Informed Learning, Neural Operators, Uncertainty Quantification, Real-Time Updating, and Deployment Readiness*. Archives of Computational Methods in Engineering. DOI: https://doi.org/10.1007/s11831-026-10754-w. Обзор физически информированных цифровых двойников и требований к развёртыванию.
- Kirchner, S., Purschke, N. & Knoll, A. (2026). *A survey of world models for physical AI with uncertainty representation and control*. Discover Artificial Intelligence. DOI: https://doi.org/10.1007/s44163-026-02122-1. World models, неопределённость, планирование, накопление ошибки и sim-to-real.
- Yoshida, H. (1990). *Symplectic Integrators for Hamiltonian Systems: Basic Theory*. https://www.cambridge.org/core/services/aop-cambridge-core/content/view/A43D2E2B93A4A4FC8764AC276403C1D1/S0074180900091440a.pdf/symplectic-integrators-for-hamiltonian-systems-basic-theory.pdf. Структуросохраняющее интегрирование гамильтоновых систем.

**Связь:** AL-AR04-140 объединяет геометрию AL-AR04-139, математику AL-AR04-138, научное открытие AL-AR04-137, причинное моделирование AL-AR04-135 и физическое моделирование AL-AR04-136. Спецификация определяет архитектуру кандидатов моделей, проверок и экспериментов, а не утверждает готовую реализацию.

**Ограничения:** идентификация зависит от структуры модели, возбуждения, наблюдаемости и качества данных; физически информированное обучение не гарантирует жёсткого соблюдения закона; численная сходимость не доказывает адекватность модели; цифровой двойник требует связи с конкретным активом и актуальными данными; прогноз за областью проверки остаётся экстраполяцией.


## 36. Управление, планирование действий и обратная связь (AL-AR04-141)

- Åström, K. J. & Murray, R. M. *Feedback Systems: An Introduction for Scientists and Engineers*, 2nd ed. Princeton University Press, 2021. https://fbsbook.org/ и https://press.princeton.edu/books/hardcover/9780691193984/feedback-systems. Обратная связь, state-space, устойчивость, Lyapunov, наблюдаемость, оценивание, PID и робастность. Теория не доказывает свойства конкретной реализации.
- Rawlings, J. B., Mayne, D. Q. & Diehl, M. *Model Predictive Control: Theory, Computation, and Design*, 2nd ed. https://sites.chemengr.ucsb.edu/~jbraw/mpc/index.html. MPC, ограничения, численная оптимизация, оценивание состояния и варианты stochastic/economic MPC; решение оптимизатора не является автоматической гарантией безопасности.
- Mayne, D. Q., Rawlings, J. B., Rao, C. V. & Scokaert, P. O. M. (2000). *Constrained model predictive control: Stability and optimality*. Automatica 36(6), 789–814. https://doi.org/10.1016/S0005-1098(99)00214-9. Условия устойчивости и оптимальности constrained MPC.
- Littman, M. L. (2009). *A tutorial on partially observable Markov decision processes*. Journal of Mathematical Psychology 53(3), 119–125. https://doi.org/10.1016/j.jmp.2009.01.005. Частичная наблюдаемость, belief states и планирование.
- Kaelbling, L. P., Littman, M. L. & Cassandra, A. R. (1998). *Planning and acting in partially observable stochastic domains*. Artificial Intelligence 101(1–2), 99–134. https://doi.org/10.1016/S0004-3702(98)00023-X. Планирование при частичной наблюдаемости и вычислительные ограничения.
- Ames, A. D. et al. (2019). *Control Barrier Functions: Theory and Applications*. European Control Conference. https://arxiv.org/abs/1903.11199. Barrier functions и safety filtering; гарантии зависят от предпосылок модели и теорем.
- Khalil, H. K. *Nonlinear Systems*, 3rd ed. Prentice Hall, 2002. Анализ нелинейных систем и устойчивости; применение требует корректной математической модели.
- NIST. *Engineering Statistics Handbook — Process Modeling and Control*. https://www.itl.nist.gov/div898/handbook/pmc/pmc.htm. Статистические методы анализа процессов и управления качеством.
- ROS 2 Control documentation. https://control.ros.org/. Практические интерфейсы контроллеров, hardware components и lifecycle; документация не является сертификацией установки.

**Связь:** AL-AR04-141 использует динамические модели AL-AR04-140 и связывает их с планированием, контроллерами, обратной связью, авторизацией, диагностикой и верификацией результата. Спецификация L1 не заявляет реализацию или безопасность произвольного объекта.


## 37. Обучение через опыт, continual learning и корректировка модели мира (AL-AR04-142)

- Yang, Q., Wang, L., Wicker, J. & Dobbie, G. (2026). *Continual learning: A systematic literature review*. Neural Networks, 195, 108226. DOI: https://doi.org/10.1016/j.neunet.2025.108226. Систематический обзор работ 2010–2025; таксономия continual learning и проблемы catastrophic forgetting. https://pubmed.ncbi.nlm.nih.gov/41183437/
- Jiang, M., Fan, J. & Li, F. (2025). *Advances in continual learning: A comprehensive review*. Expert Systems with Applications, 294, 128739. DOI: https://doi.org/10.1016/j.eswa.2025.128739. Обзор paradigms, evaluation and benchmark challenges. https://www.sciencedirect.com/science/article/pii/S0957417425023577
- Park, H.-S. et al. (2025). *Survey on Replay-Based Continual Learning and Empirical Validation on Feasibility in Diverse Edge Devices Using a Representative Method*. Mathematics, 13(14), 2257. DOI: https://doi.org/10.3390/math13142257. Replay methods and resource constraints on edge devices.
- Li, S. et al. (2025). *Continual Learning With Knowledge Distillation: A Survey*. IEEE Transactions on Neural Networks and Learning Systems, 36(6), 9798–9818. DOI: https://doi.org/10.1109/TNNLS.2024.3476068. Distillation and retention trade-offs.
- Pillonetto, G., Chen, T. & Ljung, L. (2026). *A unified view of system identification in the learning era*. Nature Reviews Electrical Engineering. https://www.nature.com/articles/s44287-026-00345-z. Идентификация по конечным и шумным данным, контроль сложности, прогнозирование и неопределённость.
- Gama, J., Žliobaitė, I., Bifet, A., Pechenizkiy, M. & Bouchachia, A. (2014). *A survey on concept drift adaptation*. ACM Computing Surveys, 46(4), Article 44. DOI: https://doi.org/10.1145/2523813. Типы concept drift, обнаружение изменений и методология оценки.
- Sutton, R. S. & Barto, A. G. (2018). *Reinforcement Learning: An Introduction*, 2nd ed. MIT Press. https://mitpress.mit.edu/9780262039246/reinforcement-learning/. Prediction, value functions, temporal-difference learning and policy improvement; не гарантия безопасного обучения в реальном мире.
- Guo, C. et al. (2017). *On Calibration of Modern Neural Networks*. ICML 2017. https://proceedings.mlr.press/v70/guo17a.html. Калибровка вероятностных предсказаний.
- Brier, G. W. (1950). *Verification of forecasts expressed in terms of probability*. Monthly Weather Review, 78(1), 1–3. DOI: https://doi.org/10.1175/1520-0493(1950)078<0001:VOFEIT>2.0.CO;2. Proper scoring rule для вероятностных прогнозов.
- Kaelbling, L. P., Littman, M. L. & Cassandra, A. R. (1998). *Planning and acting in partially observable stochastic domains*. Artificial Intelligence, 101(1–2), 99–134. DOI: https://doi.org/10.1016/S0004-3702(98)00023-X. Belief-state reasoning and action under partial observability.
- Pearl, J. (2009). *Causality: Models, Reasoning, and Inference*, 2nd ed. Cambridge University Press. ISBN 9780521895606. Structural causal models, interventions and counterfactual reasoning.
- NIST/SEMATECH. *e-Handbook of Statistical Methods*. https://www.itl.nist.gov/div898/handbook/. Statistical process, model assessment and uncertainty references.
- ISO/IEC/IEEE 15288:2023, *Systems and software engineering — System life cycle processes*. Official catalogue: https://www.iso.org/standard/81702.html. Lifecycle and governance context; standard text is not reproduced.

**Связь:** AL-AR04-142 использует episode trace, uncertainty, causal inference, model identification and action feedback; она формирует governed knowledge candidates и не активирует их самостоятельно.


## 38. Операционная модель собственной системы, capability registry и runtime introspection (AL-AR04-143)

- Nelson, T. O. & Narens, L. (1990). *Metamemory: A theoretical framework and new findings*. The Psychology of Learning and Motivation, 26, 125–173. DOI: https://doi.org/10.1016/S0079-7421(08)60053-5. Различение мониторинга и контроля метапознания; источник функциональной аналогии, а не архитектуры программного runtime.
- Fleming, S. M. & Lau, H. (2014). *How to measure metacognition*. Frontiers in Human Neuroscience, 8, 443. https://doi.org/10.3389/fnhum.2014.00443. Методы измерения метакогнитивной эффективности и ограничения субъективных оценок уверенности.
- Steyvers, M. & Peters, M. A. K. (2025). *Metacognition and Uncertainty Communication in Humans and Large Language Models*. Current Directions in Psychological Science. https://doi.org/10.1177/09637214251391158. Обзор сходств и различий человеческой и LLM-метакогниции; подчёркивает необходимость разделять поведенческую аналогию и человеческую способность.
- OpenTelemetry. *Observability Primer*. https://opentelemetry.io/docs/concepts/observability-primer/. Логи, метрики, трассы и наблюдаемость программных систем; не является теорией сознания.
- OpenTelemetry. *Signals*. https://opentelemetry.io/docs/concepts/signals/. Типы телеметрии и способы представления наблюдений; полнота зависит от инструментирования.
- NIST. *AI Risk Management Framework (AI RMF 1.0)*. https://www.nist.gov/itl/ai-risk-management-framework. Управление, измерение и мониторинг рисков AI-систем; не подтверждает истинность самоотчёта.
- NIST. *AI RMF Playbook*. https://airc.nist.gov/AI_RMF_Knowledge_Base/Playbook. Практические вопросы mapping, measurement и management; применение требует адаптации.
- Sculley, D. et al. (2015). *Hidden Technical Debt in Machine Learning Systems*. NeurIPS. https://papers.nips.cc/paper/5656-hidden-technical-debt-in-machine-learning-systems. Зависимости, конфигурационный дрейф и эксплуатационные риски ML-систем.
- Amershi, S. et al. (2019). *Software Engineering for Machine Learning: A Case Study*. ICSE-SEIP. https://doi.org/10.1109/ICSE-SEIP.2019.00042. Практики инженерии и тестирования ML-систем; не доказывает корректность конкретной self-model.
- Saltzer, J. H. & Schroeder, M. D. (1975). *The Protection of Information in Computer Systems*. Proceedings of the IEEE, 63(9), 1278–1308. https://doi.org/10.1109/PROC.1975.9939. Принцип минимальных полномочий и защиты информации.
- Object Management Group. *Systems Modeling Language (SysML), Version 1.7*. https://www.omg.org/spec/SysML/1.7. Структурное моделирование систем, контрактов и трассируемости; не заменяет runtime evidence.
- ISO/IEC 25010:2023. *Systems and software engineering — Systems and software Quality Requirements and Evaluation (SQuaRE) — Product quality model*. https://www.iso.org/standard/78176.html. Модель качества программного продукта; конкретные характеристики выбираются по контексту.
- ISO/IEC/IEEE 15288:2023. *Systems and software engineering — System life cycle processes*. https://www.iso.org/standard/81702.html. Процессы жизненного цикла, конфигурационное управление и проверка системных решений.

**Связь:** AL-AR04-143 определяет операционную модель самого IThink: фактическую идентичность runtime, inventory компонентов, доказанность возможностей, ограничения, телеметрию, свежесть свидетельств, конфликты источников, версионирование и governance self-model. Она использует AL-105, AL-113, AL-128, AL-130, AL-131 и AL-142, не заменяя их.

**Ограничения:** наблюдаемость зависит от доступных интерфейсов, инструментирования и полномочий; self-model может быть устаревшей или неполной; декларация/загрузка/тест/эксплуатационная готовность — разные статусы; успешный self-report не доказывает сознание или доступ к скрытым внутренним состояниям.


## 39. Причинная модель собственных вычислений, program slicing и provenance (AL-AR04-144)

- Pearl, J. (2010). *Causal Inference*. Proceedings of Workshop on Causality: Objectives and Assessment at NIPS 2008, PMLR 6:39–58. https://proceedings.mlr.press/v6/pearl10a.html. Structural Causal Models, интервенции, контрфактуалы и прямые/косвенные эффекты.
- Pearl, J. (2010). *An Introduction to Causal Inference*. The International Journal of Biostatistics, 6(2), Article 7. https://doi.org/10.2202/1557-4679.1203. Формулировка причинных вопросов, assumptions и контрфактуальный анализ.
- Pearl, J. (2018). *The Seven Tools of Causal Inference, with Reflections on Machine Learning*. Communications of the ACM, 62(3). https://ftp.cs.ucla.edu/pub/stat_ser/r481.pdf. Различение ассоциации, интервенции и контрфактуалов.
- Weiser, M. (1984). *Program Slicing*. IEEE Transactions on Software Engineering, SE-10(4), 352–357. https://doi.org/10.1109/TSE.1984.5010248. Анализ потоков данных/управления и программные срезы.
- Xu, B., Qian, J., Zhang, X., Wu, Z. & Chen, L. (2005). *A Brief Survey of Program Slicing*. ACM SIGSOFT Software Engineering Notes, 30(2). https://doi.org/10.1145/1050849.1050865. Классификация статического и динамического slicing.
- Buneman, P., Khanna, S. & Tan, W.-C. (2001). *Why and Where: A Characterization of Data Provenance*. ICDT 2001, LNCS 1973, 316–330. https://doi.org/10.1007/3-540-44503-X_20. Различение why-provenance и where-provenance.
- Buneman, P., Khanna, S. & Tan, W.-C. (2000). *Data Provenance: Some Basic Issues*. FST TCS 2000, LNCS 1974, 87–93. https://doi.org/10.1007/3-540-44450-5_6. Происхождение данных и история их перемещения.
- OpenTelemetry. *Distributed Tracing*. https://opentelemetry.io/docs/concepts/signals/traces/. Распределённые трассы, spans и контекст операций.
- OpenTelemetry. *Context Propagation*. https://opentelemetry.io/docs/concepts/context-propagation/. Передача trace context между процессами/сервисами; не доказывает причинную семантику.
- Hernán, M. A. & Robins, J. M. (2020). *Causal Inference: What If*. Chapman & Hall/CRC. https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/. Причинные вопросы, интервенции и допущения.
- Halpern, J. Y. (2016). *Actual Causality*. MIT Press. https://mitpress.mit.edu/9780262527813/actual-causality/. Формальные определения actual causality и атрибуция причин.
- ISO/IEC/IEEE 15288:2023. *Systems and software engineering — System life cycle processes*. https://www.iso.org/standard/81702.html. Конфигурационное управление, verification/validation и жизненный цикл.

**Связь:** AL-AR04-144 задаёт причинную модель вычислительных эпизодов IThink, provenance значений, data/control dependencies, decision records, статические/динамические срезы, интервенции, контрфактуалы, replay и локализацию расхождений. Она использует AL-130, AL-131, AL-134/135, AL-137, AL-142 и AL-143.

**Ограничения:** временной порядок, provenance и корреляция не доказывают причинность; контрфактуал требует модели и явных предпосылок; program slice не равен причинному объяснению; внешние black-box вычисления остаются ограниченными наблюдаемыми интерфейсами. Спецификация требует независимой валидации.


## 40. Причинная диагностика программных отказов, fault localization и управляемый ремонт (AL-AR04-145)

- Wong, W. E., Gao, R., Li, Y., Abreu, R. & Wotawa, F. (2016). *A Survey on Software Fault Localization*. IEEE Transactions on Software Engineering. https://doi.org/10.1109/TSE.2016.2521368. Обзор fault localization; помогает отделить локализацию подозрительных элементов от доказательства причины.
- Abreu, R., Zoeteweij, P. & van Gemund, A. J. C. (2009). *A Practical Evaluation of Spectrum-Based Fault Localization*. Journal of Systems and Software, 82(11), 1780–1792. https://doi.org/10.1016/j.jss.2009.06.035. Эмпирическая оценка SFL, его эффективности и зависимости от тестовых спектров.
- Jones, J. A., Harrold, M. J. & Stasko, J. (2002). *Visualization of Test Information to Assist Fault Localization*. Proceedings of ICSE. https://doi.org/10.1145/581339.581397. Основа метода Tarantula и визуализации спектров.
- Zeller, A. (2002). *Isolating Cause-Effect Chains from Computer Programs*. Proceedings of SIGSOFT FSE. https://doi.org/10.1145/587051.587053. Подход к выделению цепочек причина–следствие в программном исполнении.
- Zeller, A. (2002). *Simplifying and Isolating Failure-Inducing Input*. IEEE Transactions on Software Engineering, 28(2), 183–200. https://doi.org/10.1109/32.988498. Delta debugging и минимизация входов, сохраняющих отказ.
- Monperrus, M. (2018). *Automatic Software Repair: A Survey*. IEEE Transactions on Software Engineering, 44(1), 1–17. https://doi.org/10.1109/TSE.2017.2758033. Методы автоматического ремонта программ и ограничения проверки patch.
- Benton, S., Li, X., Lou, Y. & Zhang, L. (2021). *On the Effectiveness of Unified Debugging: An Extensive Study on 16 Program Repair Systems*. ASE 2020. https://doi.org/10.1145/3324884.3416566. Эмпирический анализ связи fault localization и automated repair.
- Halpern, J. Y. (2016). *Actual Causality*. MIT Press. https://mitpress.mit.edu/9780262527813/actual-causality/. Формальная атрибуция фактических причин с учётом контекста и альтернатив.
- Mothilal, R. K., Mahajan, D., Tan, C. & Sharma, A. (2021). *Towards Unifying Feature Attribution and Counterfactual Explanations: Different Means to the Same End*. AIES. https://www.microsoft.com/en-us/research/publication/towards-unifying-feature-attribution-and-counterfactual-explanations-different-means-to-the-same-end/. Сопоставление feature attribution и counterfactual explanations; объясняет, почему важность признака не эквивалентна причинной необходимости/достаточности.
- NASA Goddard Space Flight Center. *GSFC-HDBK-8700: Anomaly Investigation Handbook* (2025 edition). https://standards.nasa.gov/system/files/tmp/GSFC-HDBK-8700_Admn%20Ext_Sept.%202025.pdf. Практика расследования аномалий, причинных цепочек и contributing factors; перенос на программный runtime требует адаптации.
- NASA. *Root Cause Analysis Tool (RCAT)*. https://software.nasa.gov/software/LEW-19737-1. Документирование аномалий, причинных деревьев и корректирующих действий.
- NASA NPR 8715.3B, Appendix B. https://nodis3.gsfc.nasa.gov/displayCA.cfm?Internal_ID=N_PR_8715_003B_&page_name=AppendixB. Термины FMEA, fault tree и системной безопасности.

**Связь:** AL-AR04-145 описывает фиксацию отказа, поиск first divergence, разделение точки обнаружения и возникновения, fault-domain classification, конкурирующие гипотезы, SBFL, fault tree, причинный вклад, различающие интервенции, delta debugging, генерацию и проверку repair candidates, regression/collateral risk, approval gate, rollback и post-repair monitoring. Использует AL-130, AL-131, AL-137, AL-142, AL-143 и AL-144.

**Ограничения:** SBFL ранжирует статистически подозрительные элементы и не доказывает причинность; delta debugging минимизирует относительно предиката/пространства поиска, но не гарантирует глобальный минимум; успешные тесты не доказывают отсутствие регрессий; causal attribution зависит от модели и предпосылок; NASA safety guidance не переносится автоматически на программные системы. AL-145 остаётся L1 до реализации, benchmark и независимой проверки.


## 41. Оценка неопределённости, калибровка прогнозов, conformal prediction и выбор экспериментов (AL-AR04-146)

- Guo, C., Pleiss, G., Sun, Y. & Weinberger, K. Q. (2017). *On Calibration of Modern Neural Networks*. ICML. https://proceedings.mlr.press/v70/guo17a.html. Эмпирическая проблема некалиброванной уверенности нейросетей; temperature scaling как post-hoc метод, не универсальная гарантия.
- Kull, M., Silva Filho, T. M. & Flach, P. (2019). *Beyond temperature scaling: Obtaining well-calibrated multiclass probabilities with Dirichlet calibration*. NeurIPS. https://arxiv.org/abs/1910.12656. Многоклассовая калибровка и ограничения простого масштабирования.
- Van Calster, B. et al. (2019). *Calibration: the Achilles heel of predictive analytics*. BMC Medicine. https://doi.org/10.1186/s12916-019-1466-7. Калибровка как необходимое свойство предиктивных моделей и связь с практической полезностью.
- Gneiting, T. & Raftery, A. E. (2007). *Strictly Proper Scoring Rules, Prediction, and Estimation*. JASA. https://doi.org/10.1198/016214506000001437. Теория proper scoring rules для оценки вероятностных прогнозов.
- Brier, G. W. (1950). *Verification of forecasts expressed in terms of probability*. Monthly Weather Review. https://doi.org/10.1175/1520-0493(1950)078%3C0001:VOFEIT%3E2.0.CO;2. Исходная постановка Brier score.
- Shafer, G. & Vovk, V. (2008). *A Tutorial on Conformal Prediction*. JMLR. https://jmlr.org/papers/v9/shafer08a.html. Конформальные предсказания и конечновыборочное покрытие при exchangeability.
- Angelopoulos, A. N. & Bates, S. (2023). *Conformal Prediction: A Gentle Introduction*. Foundations and Trends in Machine Learning. https://doi.org/10.1561/2200000101. Современное вводное изложение conformal prediction.
- Romano, Y., Patterson, E. & Candès, E. J. (2019). *Conformalized Quantile Regression*. NeurIPS. https://arxiv.org/abs/1905.03222. Конформальная адаптация квантильной регрессии.
- Gibbs, I. & Candès, E. (2021). *Adaptive Conformal Inference Under Distribution Shift*. NeurIPS. https://arxiv.org/abs/2106.00170. Адаптивное покрытие при изменении распределения.
- Tibshirani, R. J., Barber, R. F., Candès, E. J. & Ramdas, A. (2019). *Conformal Prediction Under Covariate Shift*. NeurIPS. https://arxiv.org/abs/1904.06019. Взвешенные conformal методы при covariate shift.
- Kaiser, T. & Herzog, P. (2025). *A Tutorial on Distribution-Free Uncertainty Quantification Using Conformal Prediction*. Advances in Methods and Practices in Psychological Science. https://doi.org/10.1177/25152459251380452. Практические гарантии и ограничения, включая exchangeability, полезность ширины интервала и сдвиг данных.
- Vovk, V., Gammerman, A. & Shafer, G. (2005). *Algorithmic Learning in a Random World*. Springer. https://doi.org/10.1007/b106715. Фундаментальная монография по conformal prediction.
- Geifman, Y. & El-Yaniv, R. (2017). *Selective Classification for Deep Neural Networks*. NeurIPS. https://arxiv.org/abs/1705.08500. Компромисс selective risk и coverage, формализация воздержания.
- El-Yaniv, R. & Wiener, Y. (2010). *On the foundations of noise-free selective classification*. JMLR. https://www.jmlr.org/papers/v11/el-yaniv10a.html. Теоретические основания selective classification.
- Hüllermeier, E. & Waegeman, W. (2021). *Aleatoric and epistemic uncertainty in machine learning: an introduction to concepts and methods*. Machine Learning. https://doi.org/10.1007/s10994-021-05946-3. Различение источников неопределённости и методологические ограничения.
- Kendall, A. & Gal, Y. (2017). *What Uncertainties Do We Need in Bayesian Deep Learning for Computer Vision?* NeurIPS. https://arxiv.org/abs/1703.04977. Разложение неопределённости в прикладной модели; перенос ограничен постановкой задачи.
- Lakshminarayanan, B., Pritzel, A. & Blundell, C. (2017). *Simple and Scalable Predictive Uncertainty Estimation using Deep Ensembles*. NeurIPS. https://arxiv.org/abs/1612.01474. Ensemble-based оценка предиктивной неопределённости и её вычислительная стоимость.
- Ovadia, Y. et al. (2019). *Can You Trust Your Model's Uncertainty? Evaluating Predictive Uncertainty Under Dataset Shift*. NeurIPS. https://arxiv.org/abs/1906.02530. Проверка uncertainty estimates при dataset shift.
- Guo, Y. et al. (2024). *Conformal Prediction for Natural Language Processing: A Survey*. TACL, 12, 1497–1516. https://doi.org/10.1162/tacl_a_00715. Применения conformal prediction к NLP и ограничения калибровки языковых систем.
- Lindley, D. V. (1956). *On a Measure of the Information Provided by an Experiment*. Annals of Mathematical Statistics. https://doi.org/10.1214/aoms/1177728069. Формализация информационной ценности эксперимента.
- Chaloner, K. & Verdinelli, I. (1995). *Bayesian Experimental Design: A Review*. Statistical Science. https://doi.org/10.1214/ss/1177009939. Обзор Bayesian experimental design и критериев выбора эксперимента.
- Settles, B. (2009). *Active Learning Literature Survey*. University of Wisconsin–Madison. https://minds.wisconsin.edu/handle/1793/60660. Обзор активного обучения и стратегий выбора следующего наблюдения.
- Stocker, M. et al. (2025). *A Gentle Introduction to Conformal Time Series Forecasting*. arXiv. https://arxiv.org/abs/2511.13608. Ограничения exchangeability для временных рядов и адаптивные conformal методы.

**Связь:** AL-146 нормализует утверждения, строит многомерный uncertainty vector, оценивает полноту и зависимость свидетельств, выбирает применимый метод, проверяет калибровку, использует proper scoring rules и conformal prediction там, где допустимы предпосылки, обнаруживает drift, поддерживает abstention и выбирает информационные действия по ожидаемой ценности. Связи: AL-130, AL-131, AL-137, AL-142, AL-143, AL-144, AL-145.

**Ограничения:** калибровка не доказывает истинность единичного утверждения; ECE зависит от binning; conformal coverage требует exchangeability либо явно обоснованного расширения и не гарантирует узкий интервал; ensemble agreement не исключает общую ошибку; EIG требует prior/likelihood и может быть вычислительно дорог; высокая информационная ценность не отменяет безопасность и полномочия. AL-146 остаётся L1 до реализации, benchmark и независимой проверки.


## 42. Модель мира при неполной наблюдаемости, belief states, фильтрация и активное восприятие (AL-AR04-147)

- Kurniawati, H. (2022). *Partially Observable Markov Decision Processes and Robotics*. Annual Review of Control, Robotics, and Autonomous Systems, 5, 253–277. https://doi.org/10.1146/annurev-control-042920-092451. Обзор POMDP, робототехнических задач, сложности точных решений и sampling-based приближений.
- Lauri, M., Hsu, D. & Pajarinen, J. (2023). *Partially Observable Markov Decision Processes in Robotics: A Survey*. IEEE Transactions on Robotics, 39(1), 21–40. https://doi.org/10.1109/TRO.2022.3200138. Формальные модели и практические особенности POMDP для навигации, поиска, отслеживания, манипуляции и взаимодействия.
- Monahan, G. E. (1982). *State of the Art—A Survey of Partially Observable Markov Decision Processes: Theory, Models, and Algorithms*. Management Science, 28(1), 1–16. https://doi.org/10.1287/mnsc.28.1.1. Фундаментальный обзор моделей и алгоритмов частично наблюдаемых процессов.
- Kaelbling, L. P., Littman, M. L. & Cassandra, A. R. (1998). *Planning and Acting in Partially Observable Stochastic Domains*. Artificial Intelligence, 101(1–2), 99–134. https://doi.org/10.1016/S0004-3702(98)00023-X. Классическая постановка POMDP и планирование в частично наблюдаемых стохастических доменах.
- Cassandra, A. R., Kaelbling, L. P. & Littman, M. L. (1994). *Acting Optimally in Partially Observable Stochastic Domains*. AAAI. https://www.aaai.org/Papers/AAAI/1994/AAAI94-011.pdf. Ранний алгоритмический подход к выбору действий в POMDP.
- Smith, L. & Simmons, R. (2004). *Heuristic Search Value Iteration for POMDPs*. UAI. https://www.cs.cmu.edu/~maxim/files/hsvi.pdf. Эвристический поиск по пространству belief states.
- Pineau, J., Gordon, G. & Thrun, S. (2006). *Anytime Point-Based Approximations for Large POMDPs*. Journal of Artificial Intelligence Research, 27, 335–380. https://doi.org/10.1613/jair.2078. Приближённое решение больших POMDP с постепенным улучшением результата.
- Kurniawati, H., Hsu, D. & Lee, W. S. (2008). *SARSOP: Efficient Point-Based POMDP Planning by Approximating Optimally Reachable Belief Spaces*. Robotics: Science and Systems. https://doi.org/10.15607/RSS.2008.IV.009. Point-based поиск по достижимой области belief space.
- Thrun, S., Burgard, W. & Fox, D. (2005). *Probabilistic Robotics*. MIT Press. https://mitpress.mit.edu/9780262201629/probabilistic-robotics/. Вероятностное оценивание состояния, локализация и построение карт.
- Andrade-Cetto, J. & Sanfeliu, A. (2004). *The effects of partial observability in SLAM*. IEEE ICRA. https://doi.org/10.1109/ROBOT.2004.1307182. Ненаблюдаемые направления состояния и влияние частичной наблюдаемости на реконструкцию.
- Andrade-Cetto, J. & Sanfeliu, A. (2005). *The effects of partial observability when building fully correlated maps*. IEEE Transactions on Robotics, 21(4), 771–777. https://doi.org/10.1109/TRO.2004.842342. Анализ наблюдаемости и ошибок при построении карт.
- *A Primer on Partially Observable Markov Decision Processes (POMDPs)* (2021). Methods in Ecology and Evolution, 12, 2058–2072. https://doi.org/10.1111/2041-210X.13692. Доступное изложение последовательного выбора действий при неполных наблюдениях.
- *A Survey on Autonomous Environmental Monitoring Approaches: Towards Unifying Active Sensing and Reinforcement Learning* (2024). Frontiers in Robotics and AI. https://doi.org/10.3389/frobt.2024.1336612. Активное наблюдение, belief state и выбор точек сбора информации.
- He, S., Tao, Y., Spasojevic, I., Kumar, V. & Chaudhari, P. (2024). *An Active Perception Game for Robust Information Gathering*. arXiv:2404.00769. https://arxiv.org/abs/2404.00769. Ошибка прогнозирования information gain и необходимость оценивать фактическую полезность активного восприятия.
- Sutton, R. S. & Barto, A. G. (2018). *Reinforcement Learning: An Introduction* (2nd ed.). MIT Press. http://incompleteideas.net/book/the-book-2nd.html. Последовательные решения, модели среды и ограничения reward-based постановок.
- Pearl, J. (1988). *Probabilistic Reasoning in Intelligent Systems*. Morgan Kaufmann. https://doi.org/10.1016/C2009-0-27609-4. Вероятностные графические модели; причинные выводы требуют дополнительных предпосылок.
- Dempster, A. P., Laird, N. M. & Rubin, D. B. (1977). *Maximum Likelihood from Incomplete Data via the EM Algorithm*. Journal of the Royal Statistical Society: Series B, 39(1), 1–38. https://doi.org/10.1111/j.2517-6161.1977.tb01600.x. Оценивание параметров при неполных данных; EM не устраняет неидентифицируемость.
- Rubin, D. B. (1976). *Inference and Missing Data*. Biometrika, 63(3), 581–592. https://doi.org/10.1093/biomet/63.3.581. Механизмы пропусков и предпосылки анализа missing data.
- Little, R. J. A. & Rubin, D. B. (2019). *Statistical Analysis with Missing Data* (3rd ed.). Wiley. https://doi.org/10.1002/9781119482260. Методология работы с неполными наблюдениями.
- Jazwinski, A. H. (1970). *Stochastic Processes and Filtering Theory*. Academic Press. Основы фильтрации динамических систем.
- Kalman, R. E. (1960). *A New Approach to Linear Filtering and Prediction Problems*. Journal of Basic Engineering, 82(1), 35–45. https://doi.org/10.1115/1.3662552. Линейная фильтрация и прогноз при определённых модельных предпосылках.
- Simon, D. (2006). *Optimal State Estimation: Kalman, H Infinity, and Nonlinear Approaches*. Wiley. https://doi.org/10.1002/0470045345. Сопоставление методов оценивания состояния.

**Связь:** AL-147 задаёт world state schema, observation provenance, open-world belief representation, finite-set/constraint/probabilistic updates, prediction/correction, missing and delayed observation handling, observability and aliasing analysis, active sensing, bounded planning, replay and governed revision. Связи: AL-130, AL-131, AL-137, AL-140, AL-141, AL-142, AL-143, AL-144, AL-145, AL-146.

**Ограничения:** POMDP требует заданных state/action/observation spaces, transition and observation models; Bayesian belief зависит от prior и likelihood; Markov sufficiency действует только относительно корректной модели; ненаблюдаемость может быть принципиальной; точные решения могут быть вычислительно дорогими; information gain не заменяет decision value и safety. AL-147 остаётся L1 до реализации, benchmark и независимой проверки.


## 43. Иерархическая модель мира, композиция объектов и межуровневые представления (AL-AR04-148)

- U.S. Department of Defense (2026). *Systems Engineering Guidebook*. https://www.cto.mil/wp-content/uploads/2026/09/SE-Guidebook-2026.pdf. Функциональная и физическая архитектуры, allocation функций, интерфейсы, итеративная декомпозиция и управление архитектурными baseline. Применяется как инженерный источник, не как универсальная онтология.
- Schiewer, R., Subramoney, A. & Wiskott, L. (2024). *Exploring the limits of hierarchical world models in reinforcement learning*. Scientific Reports, 14, 26856. https://doi.org/10.1038/s41598-024-76719-w. Иерархические world models, временная абстракция, subgoals и проблемы выбора уровней.
- Hutsebaut-Buysse, M., Mets, K. & Latré, S. (2022). *Hierarchical Reinforcement Learning: A Survey and Open Research Challenges*. Machine Learning and Knowledge Extraction, 4(1), 172–221. https://doi.org/10.3390/make4010009. Обзор state/temporal abstraction, options, goal-conditioned hierarchies и ограничений автоматического обнаружения.
- Sutton, R. S., Precup, D. & Singh, S. (1999). *Between MDPs and semi-MDPs: A framework for temporal abstraction in reinforcement learning*. Artificial Intelligence, 112(1–2), 181–211. https://doi.org/10.1016/S0004-3702(99)00052-1. Options framework и временная абстракция; не является теорией структурной декомпозиции объектов.
- Dietterich, T. G. (2000). *Hierarchical Reinforcement Learning with the MAXQ Value Function Decomposition*. Journal of Artificial Intelligence Research, 13, 227–303. https://doi.org/10.1613/jair.639. Иерархическое разложение задач и value functions.
- Pateria, S., Subagdja, B., Tan, A.-H. & Quek, C. (2021). *Hierarchical Reinforcement Learning: A Comprehensive Survey*. ACM Computing Surveys, 54(5), Article 100. https://doi.org/10.1145/3453160. Широкий обзор методов иерархического RL и открытых проблем.
- ISO/IEC/IEEE 42010:2022. *Software, systems and enterprise — Architecture description*. https://www.iso.org/standard/74393.html. Архитектурные описания, stakeholders, concerns, viewpoints и views.
- ISO/IEC/IEEE 15288:2023. *Systems and software engineering — System life cycle processes*. https://www.iso.org/standard/81702.html. Жизненный цикл системной инженерии и процессы управления системой.
- Object Management Group. *Systems Modeling Language (SysML)*. https://www.omg.org/spec/SysML/. Формальные средства моделирования требований, структуры, поведения и параметров инженерных систем.
- NASA. *Systems Engineering Handbook*. https://www.nasa.gov/reference/systems-engineering-handbook/. Практики системной декомпозиции, архитектуры, interfaces, verification and validation.
- Haramati, D., Jonnalagadda, C. S., Bagaria, A. & Konidaris, G. (2026). *Hierarchical Reinforcement Learning with Temporally-extended Latent Action World Models*. arXiv:2612.20272. https://arxiv.org/abs/2612.20272. Свежая preprint-работа о многошаговых абстрактных действиях и длинногоризонтном планировании; не трактуется как независимо подтверждённый универсальный метод.
- Wibault, C. et al. (2026). *Q-Shaped Options for Hierarchical Reinforcement Learning*. arXiv:2610.12135. https://arxiv.org/abs/2610.12135. Препринт о согласовании action abstraction и state abstraction; источник актуального направления, не установленный стандарт.

**Связь:** AL-148 задаёт типизированный граф мира, границы систем, структурные/функциональные/временные/причинные viewpoints, cross-level mappings, композицию и проверку сохранения инвариантов. Связанные документы: AL-130, AL-132–137, AL-139–148.

**Ограничения:** иерархия зависит от задачи и viewpoint; системы могут иметь перекрывающиеся структуры; temporal abstraction не равна structural decomposition; MBSE-модель не гарантирует соответствие реальности; абстракции могут терять decision-relevant distinctions; автоматическое обнаружение модулей остаётся неоднозначным. AL-148 — L1 до реализации, benchmark и независимой проверки.


## 44. Временная модель мира, события и непрерывность идентичности сущностей (AL-AR04-149)

- Allen, J. F. (1983). *Maintaining Knowledge about Temporal Intervals*. Communications of the ACM, 26(11), 832–843. DOI: https://doi.org/10.1145/182.358434. Полный текст: https://cse.unl.edu/~choueiry/Documents/Allen-CACM1983.pdf. Интервальные отношения, неполная датировка и распространение временных ограничений.
- Lamport, L. (1978). *Time, Clocks, and the Ordering of Events in a Distributed System*. Communications of the ACM, 21(7), 558–565. DOI: https://doi.org/10.1145/359545.359563. https://lamport.org/pubs/time-clocks.pdf. Частичный причинный порядок, logical clocks и различение concurrent events.
- Kowalski, R. & Sergot, M. (1986). *A Logic-based Calculus of Events*. New Generation Computing, 4, 67–95. DOI: https://doi.org/10.1007/BF03037383. Формализация событий, эффектов и persistence; выводы зависят от предпосылок модели.
- Snodgrass, R. T. (1999). *Developing Time-Oriented Database Applications in SQL*. Morgan Kaufmann. https://www2.cs.arizona.edu/~rts/tdbbook.pdf. Временные базы данных, valid time и transaction time.
- Jensen, C. S. & Snodgrass, R. T. (1999). *Temporal Data Management*. IEEE Transactions on Knowledge and Data Engineering, 11(1), 36–44. DOI: https://doi.org/10.1109/69.755612. Модели и управление временными данными.
- Fidge, C. J. (1988). *Timestamps in Message-Passing Systems That Preserve the Partial Ordering*. Australian Computer Science Communications, 10(1), 56–66. https://scholar.google.com/scholar?q=Fidge+Timestamps+in+Message-Passing+Systems+That+Preserve+the+Partial+Ordering. Векторные временные метки и частичный порядок.
- Mattern, F. (1989). *Virtual Time and Global States of Distributed Systems*. In: Parallel and Distributed Algorithms, 215–226. https://scholar.google.com/scholar?q=Mattern+Virtual+Time+and+Global+States+of+Distributed+Systems. Логическое время и согласованные глобальные состояния.
- Chandy, K. M. & Lamport, L. (1985). *Distributed Snapshots: Determining Global States of Distributed Systems*. ACM Transactions on Computer Systems, 3(1), 63–75. DOI: https://doi.org/10.1145/214451.214456. Согласованные снимки состояния распределённой системы.
- Allen, J. F. (1984). *Towards a General Theory of Action and Time*. Artificial Intelligence, 23(2), 123–154. DOI: https://doi.org/10.1016/0004-3702(84)90008-0. Формальное представление действия и времени.
- Galton, A. (2000). *The Logic of Aspect*. Oxford University Press. https://global.oup.com/academic/product/the-logic-of-aspect-9780198237732. Временная структура процессов и событий.
- Hu, Y. et al. (2026). *Memory Matters More: Event-Centric Memory as a Logic Map for Agent Searching and Reasoning*. Findings of ACL 2026. https://aclanthology.org/2026.findings-acl.1123/. Event graph для структурированного поиска и рассуждения по длинной истории.
- Xu, B. et al. (2026). *StructMem: Structured Memory for Long-Horizon Behavior in LLMs*. ACL 2026, Short Papers. https://aclanthology.org/2026.acl-short.12/. Иерархическая память с привязкой событий и межсобытийными связями.
- Tan, X. et al. (2026). *MemoTime: Memory-Augmented Temporal Knowledge Graph Enhanced Large Language Model Reasoning*. WWW 2026, 4220–4231. DOI: https://doi.org/10.1145/3774904.3792581. Temporal knowledge graph и многосущностное временное рассуждение.
- Aldawsari, M. (2026). *TempReasoner: Neural temporal graph networks for event timeline construction*. Scientific Reports, 16, 4985. https://www.nature.com/articles/s41598-026-35385-w. Построение временных линий из разреженных событий; эмпирический метод, не универсальная гарантия.
- Jedlicki, J. B., Dieudonné, T. & Yang, H. (2026). *OCC4M: Object-Centric 4D Memory for Spatiotemporal Reasoning in Long-Horizon Manipulation*. arXiv:2609.28798. https://arxiv.org/abs/2609.28798. Препринт об устойчивой объектной памяти и пространственно-временной идентичности.
- Sen, S. et al. (2026). *Chronos: Temporal-Aware Conversational Agents with Structured Event Retrieval for Long-Term Memory*. arXiv:2603.16862. https://arxiv.org/abs/2603.16862. Препринт о временном извлечении событий из долгой истории диалогов.
- Kenneweg, S. et al. (2026). *TRAVELER: A Benchmark for Evaluating Temporal Reasoning Across Vague, Implicit and Explicit References*. SN Computer Science. https://link.springer.com/article/10.1007/s42979-026-04973-y. Benchmark для временных ссылок разной степени явности.

**Связь:** AL-149 добавляет временные оси, интервальные ограничения, частичный причинный порядок, bitemporal assertions, lifecycle/identity transitions, альтернативные реконструкции и воспроизводимый temporal replay. Связанные документы: AL-130, AL-131, AL-137, AL-140, AL-142, AL-143, AL-144, AL-145, AL-146, AL-147, AL-148.

**Ограничения:** временная близость не доказывает причинность; частичный порядок не упорядочивает все пары событий; clock synchronization ограничена; identity criteria зависят от домена; неполная регистрация не позволяет делать закрытомировые выводы; результаты новых event-centric memory исследований требуют независимого воспроизведения. AL-149 остаётся L1 до реализации, benchmark и независимой проверки.


## 45. Предиктивная сегментация событий и эпизодическая модель (AL-AR04-150)

- Zacks, J. M. & Swallow, K. M. (2007). *Event Segmentation*. Current Directions in Psychological Science, 16(2), 80–84. DOI: https://doi.org/10.1111/j.1467-8721.2007.00480.x. Event segmentation как часть восприятия и её связь с памятью и обучением.
- Kurby, C. A. & Zacks, J. M. (2008). *Segmentation in the perception and memory of events*. Trends in Cognitive Sciences, 12(2), 72–79. DOI: https://doi.org/10.1016/j.tics.2007.11.004. Иерархическая сегментация на нескольких временных масштабах.
- Radvansky, G. A. & Zacks, J. M. (2017). *Event Boundaries in Memory and Cognition*. Current Opinion in Behavioral Sciences, 17, 133–140. DOI: https://doi.org/10.1016/j.cobeha.2017.08.006. Event boundaries, рабочая и долговременная память, обновление event models.
- Zacks, J. M., Speer, N. K., Swallow, K. M., Braver, T. S. & Reynolds, J. R. (2007). *Event perception: A mind-brain perspective*. Psychological Bulletin, 133(2), 273–293. DOI: https://doi.org/10.1037/0033-2909.133.2.273. Теоретический и нейрокогнитивный обзор event perception; не устанавливает прямое соответствие между мозгом и программными модулями.
- Tan, X. et al. (2026). *MemoTime: Memory-Augmented Temporal Knowledge Graph Enhanced Large Language Model Reasoning*. Proceedings of The Web Conference 2026, 4220–4231. DOI: https://doi.org/10.1145/3774904.3792581. Временное извлечение и reasoning на temporal knowledge graph; результаты ограничены опубликованными benchmark.
- Kenneweg, S. et al. (2026). *TRAVELER: A Benchmark for Evaluating Temporal Reasoning Across Vague, Implicit and Explicit References*. SN Computer Science. https://link.springer.com/article/10.1007/s42979-026-04973-y. Benchmark для явных, неявных и расплывчатых временных ссылок.

**Связь:** AL-150 использует AL149-08 как входной детектор границ и развивает контекстную оценку границы, иерархическую сегментацию, EventModel transition, context carryover, episode assembly, reconstruction, episodic indexing и evaluation. Связанные документы: AL-130, AL-131, AL-141–149.

**Ограничения:** границы событий зависят от масштаба и задачи; prediction error не доказывает смену события; event segmentation не является прямой копией нейронного механизма; benchmark не доказывает AGI; AL-150 остаётся L1 до реализации, независимого oracle и проверки на данных нескольких доменов.


## 46. Структурная аналогия и междоменный перенос (AL-AR04-163)

- Gentner, D. (1983). *Structure-Mapping: A Theoretical Framework for Analogy*. Cognitive Science, 7(2), 155–170. DOI: https://doi.org/10.1207/s15516709cog0702_3. Реляционное сопоставление и систематичность аналогии.
- Gentner, D. (1991). *Systematicity as a Selection Constraint in Analogical Mapping*. Cognitive Science, 15(1), 89–132. DOI: https://doi.org/10.1016/0364-0213(91)80014-V. Экспериментальная проверка роли систематичности.
- Lee, H. S. & Holyoak, K. J. (2007). *Causal Models Guide Analogical Inference*. https://escholarship.org/uc/item/7714650n. Роль причинных моделей при аналогическом выводе.
- Combs, K., Lu, H. & Bihl, T. J. (2023). *Transfer Learning and Analogical Inference: A Critical Comparison of Algorithms, Methods, and Applications*. Algorithms, 16(3), 146. DOI: https://doi.org/10.3390/a16030146. Различия и взаимодополнение статистического transfer learning и аналогического вывода.
- Klenk, M. & Forbus, K. (2009). *Domain Transfer via Cross-Domain Analogy*. Cognitive Systems Research, 10(3), 240–250. DOI: https://doi.org/10.1016/j.cogsys.2008.09.005. Экспериментальный перенос доменных теорий через аналогии решённых задач.
- Solar-Lezama, A. et al. (2017). *Program Synthesis: Challenges and Opportunities*. https://pmc.ncbi.nlm.nih.gov/articles/PMC5597726/. CEGIS, синтез по неполным спецификациям и ограничения доказательных гарантий.

**Связь:** AL-163 специализирует процесс analogical retrieval → structural alignment → causal mapping → target inference → independent target validation. AL-149 задаёт общие правила переносимости; AL-160 проверяет принципы; AL-161 синтезирует алгоритмы; AL-162 планирует доказательные проверки.

**Ограничения:** лексическое сходство не доказывает общность структуры; структурное соответствие не доказывает причинность; transfer learning и analogical inference не тождественны; перенос должен иметь target-specific preconditions, независимые тесты и анализ negative transfer. AL-163 остаётся L1.


## 47. Восстановление скрытых состояний и наблюдаемостно-осведомлённое оценивание (AL-AR04-164)

- Villaverde, A. F. (2019). *Observability and Structural Identifiability of Nonlinear Biological Systems*. Complexity. DOI: https://doi.org/10.1155/2019/8497093. Структурная наблюдаемость, идентифицируемость параметров и нелинейные модели.
- Overlöper, P. J., Coelho, C. & Niggemann, O. (2026). *Unsupervised state-learning for multivariate time series data: a survey and practical guidelines*. Artificial Intelligence Review. DOI: https://doi.org/10.1007/s10462-026-11704-5. Латентные состояния, вероятностные модели, нерегулярные ряды, пропуски, temporal validation и калибровка.
- Pillonetto, G., Chen, T. & Ljung, L. (2026). *A unified view of system identification in the learning era*. Nature Reviews Electrical Engineering. https://www.nature.com/articles/s44287-026-00345-z. Идентификация динамических систем, model complexity, неопределённость и переносимые представления.
- *Benchmarking tools for a priori identifiability analysis* (2023). Bioinformatics, 39(2), btad065. DOI: https://doi.org/10.1093/bioinformatics/btad065. Сравнение 13 инструментов на 25 вариантах 21 модели.
- *Bridging systems theory and data science: A unifying review of dynamic latent variable analytics and process monitoring* (2020). Annual Reviews in Control, 50, 29–48. DOI: https://doi.org/10.1016/j.arcontrol.2020.09.004. Dynamic latent variables, state-space и многомерные динамические данные.
- Zhang, K. (2023). *A survey on observability of Boolean control networks*. Control Theory and Technology, 21, 115–147. DOI: https://doi.org/10.1007/s11768-022-00122-x. Наблюдаемость частично наблюдаемых дискретных/булевых динамических систем.
- Haber, A., Molnar, F. & Motter, A. E. (2018). *State observation and sensor selection for nonlinear networks*. IEEE Transactions on Control of Network Systems, 5(2), 694–708. https://pmc.ncbi.nlm.nih.gov/articles/PMC6178986/. Восстановление состояний нелинейных сетей и выбор каналов наблюдения.

**Связь:** AL-164 специализирует state estimation при partial observability; потребляет модели и latent candidates AL-089/090/131, использует границы каналов AL-105 и передаёт оценки AL-136. Не заменяет causal discovery, hypothesis synthesis или experiment planning.

**Ограничения:** structural observability не гарантирует practical estimability; structural identifiability не гарантирует точность при конечных шумных данных; latent embedding не обязательно имеет физический смысл; smoothing не равен online filtering. AL-164 остаётся L1.


## 48. Автономность причинных механизмов и инвариантность между средами (AL-AR04-165)

- Janzing, D. & Schölkopf, B. (2010). *Causal Inference Using the Algorithmic Markov Condition*. IEEE Transactions on Information Theory, 56(10), 5168–5194. DOI: https://doi.org/10.1109/TIT.2010.2060095. Алгоритмический взгляд на причинные модели и независимость причинных механизмов.
- Peters, J., Bühlmann, P. & Meinshausen, N. (2016). *Causal inference by using invariant prediction: identification and confidence intervals*. JRSS B, 78(5), 947–1012. DOI: https://doi.org/10.1111/rssb.12167. Инвариантное предсказание между средами и условия идентификации.
- Peters, J., Janzing, D. & Schölkopf, B. (2017). *Elements of Causal Inference: Foundations and Learning Algorithms*. MIT Press. https://mitpress.mit.edu/9780262037310/elements-of-causal-inference/. SCM, causal discovery и ICM.
- Besserve, M., Shajarisales, N., Schölkopf, B. & Janzing, D. (2018). *Group Invariance Principles for Causal Generative Models*. AISTATS, PMLR 84, 557–565. https://proceedings.mlr.press/v84/besserve18a.html. Групповые преобразования и инвариантность причинных генеративных механизмов.
- *Perturbation graphs, invariant causal prediction and causal relations in psychology* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC11701423/. Perturbation graphs и проверка инвариантных причинных отношений.
- Cornelissen, J. P. & Werner, M. (2025). *What Are Mechanisms? Ways of Conceptualizing and Studying Causal Mechanisms*. Organizational Research Methods. DOI: https://doi.org/10.1177/10944281251318727. Контекстуальные, конститутивные и интервенционистские подходы к механизмам.
- *Comparison of strategies for scalable causal discovery of latent variable models from mixed data* (2018). https://pmc.ncbi.nlm.nih.gov/articles/PMC6096780/. FCI/PAG и причинное открытие при скрытых переменных.
- Huber, M. (2024). *An introduction to causal discovery*. Swiss Journal of Economics and Statistics, 160, 14. DOI: https://doi.org/10.1186/s41937-024-00131-4. Предпосылки причинного открытия и эквивалентные структуры.

**Связь:** AL-165 получает causal graph/SCM от AL-155/136 и исследует механизмную декомпозицию, автономность, invariance и локальные mechanism shifts; передаёт ограниченные результаты в AL-155/156/136.

**Ограничения:** ICM — принцип и проверяемая гипотеза, а не универсальная аксиома; стабильность условного предсказания не доказывает полный граф; неотвержение инвариантности не доказывает её; causal sufficiency и отсутствие off-target effects не предполагаются автоматически. AL-165 остаётся L1.

## 49. Многошкальная временная причинность и идентификация с учётом дискретизации (AL-AR04-166)

- Runge, J. et al. (2023). *Causal inference for time series*. Nature Reviews Earth & Environment, 4, 487–505. https://doi.org/10.1038/s43017-023-00431-y. Обзор причинного вывода для временных рядов, временной структуры, условных зависимостей, лагов и ограничений наблюдательных данных.
- Assaad, C. K., Devijver, E. & Gaussier, E. (2023). *Survey and Evaluation of Causal Discovery Methods for Time Series*. IJCAI 2023, 6839–6844. https://doi.org/10.24963/ijcai.2023/766. Систематизация классов методов обнаружения причинных связей во временных рядах и их предпосылок.
- Shojaie, A. & Fox, E. B. (2022). *Granger Causality: A Review and Recent Advances*. Annual Review of Statistics and Its Application, 9, 289–319. https://doi.org/10.1146/annurev-statistics-040120-010930. Развитие Granger-подходов для многомерных, нелинейных, негауссовских и смешанных по частоте рядов.
- Runge, J. et al. (2022). *Data-driven causal analysis of observational biological time series*. eLife, 11:e72518. https://doi.org/10.7554/eLife.72518. Примеры ограничений временной причинности при скрытых общих причинах, детерминированной динамике, шуме, subsampling и temporal aggregation.
- Pillonetto, G., Chen, T. & Ljung, L. (2026). *A unified view of system identification in the learning era*. Nature Reviews Electrical Engineering. https://www.nature.com/articles/s44287-026-00345-z. Системная идентификация, конечные и шумные данные, сложность моделей и неопределённость динамических прогнозов.
- Zhang, X. et al. (2026). *System identification for complex dynamical systems: a survey*. Complex Engineering Systems, 6, 13. https://doi.org/10.20517/ces.2026.12. Обзор идентификации нелинейных, сетевых, меняющихся и частично наблюдаемых динамических систем.

**Ограничения переноса:** источники обосновывают необходимость временного аудита, но не гарантируют причинную идентификацию по любому временному ряду. Granger-предсказуемость не эквивалентна интервенционному эффекту; более высокая частота выборки не устраняет автоматически скрытые причины, measurement bias или неверную модель. AL-166 остаётся L1.

## 50. Многоуровневая причинность, coarse-graining и causal emergence (AL-AR04-167)

- Hoel, E. P., Albantakis, L. & Tononi, G. (2013). *Quantifying causal emergence shows that macro can beat micro*. PNAS, 110(49), 19790–19795. https://doi.org/10.1073/pnas.1314922110. Формальное сравнение причинной эффективности на разных пространственно-временных масштабах.
- Yuan, B. et al. (2024). *Emergence and Causality in Complex Systems: A Survey of Causal Emergence and Related Quantitative Studies*. Entropy, 26(2), 108. https://doi.org/10.3390/e26020108. Обзор количественных подходов, effective information и обнаружения причинной эмерджентности.
- Pigozzi, F., Goldstein, A. & Levin, M. (2025). *Associative conditioning in gene regulatory network models increases integrative causal emergence*. Communications Biology, 8, 1027. https://doi.org/10.1038/s42003-025-08411-2. Предметное исследование причинной эмерджентности в моделях регуляторных сетей.
- Zhang, J., Tao, R., Leong, K. H., Yang, M. & Yuan, B. (2025). *Dynamical reversibility and a new theory of causal emergence based on SVD*. npj Complexity, 2, 3. https://doi.org/10.1038/s44260-025-00028-0. Альтернативный подход к динамической обратимости и причинной эмерджентности.
- Hoel, E. (2025/2026). *Quantifying emergent complexity*. Patterns. https://doi.org/10.1016/j.patter.2025.101472. Многоуровневое распределение причинного влияния.
- Cawiding, O. R., Song, Y. M. & Kim, J. K. (2026). *A reframed landscape of causal emergence*. https://pmc.ncbi.nlm.nih.gov/articles/PMC12827734/. Обсуждение CE 2.0, scale paths и ограничения выбора только одного масштаба.
- Rosas, F. E. et al. (2020). *Reconciling emergences: An information-theoretic approach to identify causal emergence in multivariate data*. PLOS Computational Biology. https://pmc.ncbi.nlm.nih.gov/articles/PMC7833221/. Формализация causal emergence, downward causation и causal decoupling.
- Hoel, E. et al. (2020). *Emergence of informative higher scales in biological systems: a computational toolkit for optimal prediction and control*. Communications Biology. https://pmc.ncbi.nlm.nih.gov/articles/PMC7518458/. Поиск информативных масштабов для моделирования биологических систем.
- Dewhurst, J. (2021). *Causal emergence from effective information: Neither causal nor emergent?* Thought, 10, 158–168. https://doi.org/10.1002/tht3.489. Критика интерпретации effective information и различия причинного эффекта и объяснения.

**Ограничения:** результаты causal emergence зависят от модели, границ, coarse-graining и интервенционного распределения. Ни один показатель не доказывает онтологическую автономию макросущности, сознание или AGI. Критические работы включены как обязательные альтернативные интерпретации.


## 51. Причинно-композиционный перенос, аналогия и синтез процедур (AL-AR04-168)

- Elmoznino, E., Jiralerspong, T., Bengio, Y. & Lajoie, G. (2025). *Towards a Formal Theory of Representational Compositionality*. ICML 2025, Proceedings of Machine Learning Research 267, 15266–15295. https://proceedings.mlr.press/v267/elmoznino25a.html. Формальное определение композиционности представлений; композиционное описание должно сохранять выразительность и представлять целое как функцию частей. Не доказывает причинную корректность произвольной композиции.
- Kong, L. et al. (2026). *Learning by Analogy: A Causal Framework for Composition Generalization*. CVPR 2026. https://openaccess.thecvf.com/content/CVPR2026/papers/Kong_Learning_by_Analogy_A_Causal_Framework_for_Compositional_Generalization_CVPR_2026_paper.pdf. Причинно-модульное разложение концептов и рекомбинация компонентов для compositional generalization; результаты и допущения конкретной модели не переносятся автоматически на человеческое мышление или IThink.
- *An algorithmic account for how humans efficiently learn, transfer, and compose hierarchically structured decision policies* (2025). https://pmc.ncbi.nlm.nih.gov/articles/PMC12052257/. Исследование с 1,026 участниками и более чем миллионом выборов; рассматривает иерархические политики, перенос, рекомбинацию, метаобучение, байесовский вывод и рабочую память. Поддерживает исследовательскую постановку, но не устанавливает единственный механизм человеческого обучения.
- Kitzelmann, E. & Schmid, U. (2006). *Inductive Synthesis of Functional Programs: An Explanation Based Generalization Approach*. Journal of Machine Learning Research, 7, 429–454. https://jmlr.org/papers/volume7/kitzelmann06a/kitzelmann06a.pdf. Синтез функциональных программ из input/output примеров через объясняющие трассы и обобщение регулярностей; область гарантий ограничена формализмом и условиями метода.
- Siklóssy, L. & Sykas, D. A. (1975). *Automatic Program Synthesis from Example Problems*. IJCAI 1975, 268–272. https://ijcai.org/proceedings/1975/41. Синтез процедур из примеров и трасс решения; историческое основание для перехода от trace к повторно используемым подпрограммам.
- *Hippocampal replays under the scrutiny of reinforcement learning models* (2018). Journal of Neurophysiology. https://pubmed.ncbi.nlm.nih.gov/30303758/. Обзор форм forward/backward replay и их возможных вычислительных объяснений в RL. Нейробиологические replay и программный replay IThink — разные уровни описания.
- Mitchell, M. (2026). *On Evaluating Abstraction and Analogy in Humans and Machines*. Current Directions in Psychological Science, 35(3), 140–147. https://doi.org/10.1177/09637214261433528. Обзор оценивания абстракции и аналогии; подчёркивает необходимость проверять устойчивость к вариациям задач, прозрачность и способ решения, а не только точность.
- Kong, L. et al. (2025, preprint posted Dec 11). *Learning by Analogy: A Causal Framework for Composition Generalization*. arXiv:2512.10669. https://arxiv.org/abs/2512.10669. Ранняя версия работы; для библиографического приоритета использовать опубликованную версию CVPR 2026 выше.

**Ограничения переноса:** AL-168 не считает композиционность доказательством причинной истинности; структурную аналогию — гарантией доменного переноса; программный replay — нейробиологическим эквивалентом; а конечную успешную выборку — доказательством универсальности. Все новые композиции требуют собственных holdout-тестов, негативных примеров, контракта применимости и независимой репликации.


## 52. Реконструкция опыта, replay и извлечение процедур (AL-AR04-169)

- Spens, E. & Burgess, N. (2024). *A generative model of memory construction and consolidation*. Nature Human Behaviour, 8, 526–543. https://doi.org/10.1038/s41562-023-01799-z. https://www.nature.com/articles/s41562-023-01799-z. Вычислительная модель реконструкции эпизодов, в которой hippocampal replay обучает генеративные модели; полезна для проектирования раздельных следов эпизода и схемных ожиданий. Модель не доказывает единственный механизм человеческой памяти.
- Neves, D. E., Ishitani, L. & Patrocínio Júnior, Z. K. G. (2025). *Advances and challenges in learning from experience replay*. Artificial Intelligence Review, 58, 54. https://doi.org/10.1007/s10462-024-11062-0. https://link.springer.com/article/10.1007/s10462-024-11062-0. Обзор стратегий experience replay, управления буфером, отбора и ограничений эффективности; мотивирует отдельную политику приоритизации и сохранения редких эпизодов.
- Antonov, G. & Dayan, P. (2025). *Exploring replay*. Nature Communications, 16, 1657. https://doi.org/10.1038/s41467-025-56731-y. https://www.nature.com/articles/s41467-025-56731-y. Рассматривает offline replay/preplay и исследовательские решения при неопределённости среды; выводы ограничены исследуемыми моделями и постановками.
- Sutton, R. S. (1990). *Integrated Architectures for Learning, Planning, and Reacting Based on Approximating Dynamic Programming*. ICML 1990, 216–224. https://mlanthology.org/icml/1990/sutton1990icml-integrated/. Архитектура Dyna объединяет взаимодействие со средой, обучение модели и планирование на ней.
- Sutton, R. S. (1991). *Planning by Incremental Dynamic Programming*. ICML 1991, 353–357. https://mlanthology.org/icml/1991/sutton1991icml-planning/. Основания incremental planning и обновления модели/оценки; не гарантирует корректность неполной или ошибочной модели мира.
- Boyle, A. (2025). *Experience Replay Algorithms and the Function of Episodic Memory*. In: *Space, Time, and Memory*, Oxford University Press, pp. 248–265. https://doi.org/10.1093/oso/9780192882547.003.0011. Рассматривает алгоритмы replay как идеализированные модели некоторых функций эпизодической памяти; биологические и искусственные системы не отождествляются.
- *Memory engram stability and flexibility* (2024). Molecular Psychiatry. https://www.nature.com/articles/s41386-024-01979-z. Обзор обновления памяти, reconsolidation, забывания, schema learning, memory-linking и representational drift; для IThink полезен принцип раздельного хранения исходного эпизода и пересматриваемой производной интерпретации.
- *Post-learning replay of hippocampal-striatal activity is biased by reward-prediction signals* (2025). Nature Communications. https://www.nature.com/articles/s41467-025-65354-2. Исследует связь replay с reward-prediction error в конкретной экспериментальной постановке; не устанавливает универсальный приоритет replay.

**Ограничения:** replay не превращает симуляцию в наблюдение; реконструкция не гарантирует исторической точности; повторяемость действий не доказывает общего причинного механизма; replay priority не равна доказательной силе; биологическая память не тождественна программной реализации. AL-169 требует immutable source records, provenance, явных epistemic statuses, независимых holdout-тестов и раздельной маркировки факта/гипотезы/симуляции.


## 53. Самостоятельное формирование понятий и открытие структур знаний (AL-AR04-170)

- Minda, J. P., Roark, C. L., Kalra, P. et al. (2024). *Single and multiple systems in categorization and category learning*. Nature Reviews Psychology, 3, 536–551. https://doi.org/10.1038/s44159-024-00336-7. Обзор сопоставляет rule-based и similarity-based объяснения, модели единой и множественных систем; спор между подходами остаётся открытым. Основание поддерживать конкурирующие механизмы категоризации, а не объявлять один универсальным.
- Stein, A., Naik, A., Wu, Y., Naik, M. & Wong, E. (2024). *Towards Compositionality in Concept Learning*. ICML 2024, PMLR 235, 46530–46555. https://proceedings.mlr.press/v235/stein24b.html. Исследование показывает, что unsupervised concept extraction может давать некомпозиционные представления, и предлагает отдельные критерии композиционности. Композиционность не доказывает причинную истинность понятия.
- Zhao, B., Lucas, C. G. & Bramley, N. R. (2024). *A model of conceptual bootstrapping in human cognition*. Nature Human Behaviour, 8, 125–136. https://doi.org/10.1038/s41562-023-01719-1. Вычислительная модель повторного использования и композиционного обобщения ранее полученных концептуальных элементов; не является доказательством полного механизма человеческого мышления.
- Corral, D. & Carpenter, S. K. (2024). *Acquiring complex concepts through classification versus observation*. Cognitive Research: Principles and Implications, 9, 81. https://doi.org/10.1186/s41235-024-00608-z. Шесть экспериментов исследуют обучение сложным понятиям через классификацию или наблюдение и роль объясняющей обратной связи.
- *Flexible Conceptual Representations* (2024). Cognitive Science, 48(6), e13475. https://doi.org/10.1111/cogs.13475. Обзор гибких, контекстно-зависимых понятийных представлений и проблемы согласования изменчивости со стабильными определениями.
- Rajendran, G., Buchholz, S., Aragam, B., Schölkopf, B. & Ravikumar, P. (2024). *From Causal to Concept-Based Representation Learning*. NeurIPS 2024. https://proceedings.neurips.cc/paper_files/paper/2024/hash/b76a9959151d377ddd2c77a275a97475-Abstract-Conference.html. Формальные условия восстановления интерпретируемых концептов в латентных представлениях; не гарантирует обнаружение истинных генеративных факторов во всех задачах.
- Guo, D. et al. (2024). *Concept-cognitive learning survey: Mining and fusing knowledge from data*. Information Fusion, 109, 102426. https://doi.org/10.1016/j.inffus.2024.102426. Обзор концептуального обучения и объединения знаний, методологических направлений и открытых проблем.
- *Categories, Concepts, and Conceptual Development* (2020). https://pmc.ncbi.nlm.nih.gov/articles/PMC7410261/. Обзор путей формирования понятий из взаимодействия с миром и из языка, а также организации понятий в сети и иерархии.
- Schank, R. C., Collins, G. C. & Hunter, L. E. (1986). *Transcending inductive category formation in learning*. Behavioral and Brain Sciences, 9(4), 639–651. https://doi.org/10.1017/S0140525X00051578. Критика сведения образования категорий к поиску необходимых и достаточных признаков без учёта функции, объяснения и прагматической задачи; используется как критическая позиция, а не единственная теория.

**Ограничения:** модели категоризации относятся к разным задачам и предпосылкам; ни один источник не устанавливает универсальный механизм формирования всех понятий. Статистическая группа не обязательно является естественной категорией; интерпретируемый концепт не обязательно является истинным генеративным фактором; композиционность не гарантирует причинную корректность. AL-170 остаётся L1.

## 25. Дополнение 2026-12-16: рецепты 163–184

**163. Signal Detection (d′/c, ROC):**
- Green, D. M. & Swets, J. A. (1966). *Signal Detection Theory and Psychophysics*. Wiley.
- Swets, J. A. (1988). *Measuring the accuracy of diagnostic systems*. Science 240, 1285–1293. DOI: https://doi.org/10.1126/science.3287615
- Macmillan, N. A. & Creelman, C. D. (2005). *Detection Theory: A User's Guide*, 2nd ed. Lawrence Erlbaum.
- Stanislaw, H. & Todorov, N. (1999). *Calculation of signal detection theory measures*. Behavior Research Methods, Instruments, & Computers 31(1), 137–149. DOI: https://doi.org/10.3758/BF03207704

**164. Bayesian Belief Updating (prior, LR, dependence):**
- Tversky, A. & Kahneman, D. (1974). *Judgment under Uncertainty: Heuristics and Biases*. Science 185, 1124–1131. DOI: https://doi.org/10.1126/science.185.4157.1124
- Tversky, A. & Kahneman, D. (1983). *Extensional versus intuitive reasoning: The conjunction fallacy*. Psychological Review 90, 293–315. DOI: https://doi.org/10.1037/0033-295X.90.4.293
- Gigerenzer, G. & Hoffrage, U. (1995). *How to improve Bayesian reasoning without instruction: Frequency formats*. Psychological Review 102, 684–704. DOI: https://doi.org/10.1037/0033-295X.102.4.684
- Edwards, W. (1968). *Conservatism in human information processing*. In B. Kleinmuntz (Ed.), Formal Representation of Human Judgment. Wiley.
- Jaynes, E. T. (2003). *Probability Theory: The Logic of Science*. Cambridge University Press.

**165. Misinformation Resistance (continued influence, illusory truth, inoculation):**
- Lewandowsky, S., Ecker, U. K. H., Seifert, C. M., Schwarz, N. & Cook, J. (2012). *Misinformation and its correction: Continued influence and successful debiasing*. Psychological Science in the Public Interest 13(3), 106–131. DOI: https://doi.org/10.1177/1529100612451018
- Ecker, U. K. H., Lewandowsky, S., Cook, J. et al. (2022). *The psychological drivers of misinformation belief and its resistance to correction*. Nature Reviews Psychology 1, 13–29. DOI: https://doi.org/10.1038/s44159-021-00006-y
- Hasher, L., Goldstein, D. & Toppino, T. (1977). *Frequency and the conference of referential validity*. Journal of Verbal Learning and Verbal Behavior 16, 107–112. DOI: https://doi.org/10.1016/S0022-5371(77)80012-1
- Pennycook, G., Cannon, T. D. & Rand, D. G. (2018). *Prior exposure increases perceived accuracy of fake news*. Journal of Experimental Psychology: General 147(12), 1865–1880. DOI: https://doi.org/10.1037/xge0000465
- Roozenbeek, J. & van der Linden, S. (2020). *Prebunking interventions based on the psychological mechanism of inoculation*. Journal of Experimental Psychology: Applied 26(3), 511–527. DOI: https://doi.org/10.1037/xap0000257

**166. Retention Planning (testing effect, spacing, interleaving):**
- Roediger, H. L. III & Karpicke, J. D. (2006). *Test-enhanced learning: Taking memory tests improves long-term retention*. Psychological Science 17(3), 249–255. DOI: https://doi.org/10.1111/j.1467-9280.2006.01693.x
- Rowland, C. A. (2014). *The effect of testing versus restudy on retention: A meta-analytic review of the testing effect*. Psychological Bulletin 140(6), 1432–1463. DOI: https://doi.org/10.1037/a0037559
- Cepeda, N. J., Pashler, H., Vul, E., Wixted, J. T. & Rohrer, D. (2006). *Distributed practice in verbal recall tasks: A review and quantitative synthesis*. Psychological Bulletin 132(3), 354–380. DOI: https://doi.org/10.1037/0033-2909.132.3.354
- Dunlosky, J., Rawson, K. A., Marsh, E. J., Nathan, M. J. & Willingham, D. T. (2013). *Improving students' learning with effective learning techniques*. Psychological Science in the Public Interest 14(1), 4–58. DOI: https://doi.org/10.1177/1529100612453266

**167. Debiasing Protocols (consider-the-opposite, pre-mortem, red team, ACH):**
- Heuer, R. J. Jr. (1999). *Psychology of Intelligence Analysis*. Center for the Study of Intelligence, CIA.
- Klein, G. (1998). *Sources of Power: How People Make Decisions*. MIT Press.
- Klein, G. (2007). *The Power of Intuition*. Doubleday.
- Lord, C. G., Ross, L. & Lepper, M. R. (1984). *Biased assimilation and attitude polarization: The effects of prior theories on subsequently considered evidence*. Journal of Personality and Social Psychology 47, 2098–2109. DOI: https://doi.org/10.1037/0022-3514.47.10.2098
- Fischhoff, B. (1982). *Debiasing*. In D. Kahneman, P. Slovic & A. Tversky (Eds.), Judgment under Uncertainty. Cambridge University Press.
- Tetlock, P. E. (2005). *Expert Political Judgment: How Good Is It? How Can We Know?* Princeton University Press.

**168. Statistical Hygiene (multiple comparisons, p-hacking, HARKing, regression to mean):**
- Simmons, J. P., Nelson, L. D. & Simonsohn, U. (2011). *False-Positive Psychology: Undisclosed Flexibility in Data Collection and Analysis Allows Presenting Anything as Significant*. Psychological Science 22(11), 1359–1366. DOI: https://doi.org/10.1177/0956797611417632
- Gelman, A. & Loken, E. (2013). *The garden of forking paths: Why multiple comparisons can be a problem, even when there is no "fishing expedition" or "p-hacking" and the research hypothesis was posited a priori*. https://doi.org/10.2139/ssrn.2381284
- Benjamini, Y. & Hochberg, Y. (1995). *Controlling the false discovery rate: a practical and powerful approach to multiple testing*. Journal of the Royal Statistical Society Series B 57, 289–300. DOI: https://doi.org/10.1111/j.2517-6161.1995.tb02031.x
- Ioannidis, J. P. A. (2005). *Why most published research findings are false*. PLoS Medicine 2(8), e124. DOI: https://doi.org/10.1371/journal.pmed.0020124
- Bland, J. M. & Altman, D. G. (1994). *Statistics Notes: Regression towards the mean*. BMJ 308, 1499. DOI: https://doi.org/10.1136/bmj.308.6942.1499
- Barnett, A. G., van der Pols, J. C. & Dobson, A. J. (2005). *Regression to the mean: what it is and how to deal with it*. International Journal of Epidemiology 34, 215–220. DOI: https://doi.org/10.1093/ije/dyh299
- Open Science Collaboration (2015). *Estimating the reproducibility of psychological science*. Science 349(6251), aac4716. DOI: https://doi.org/10.1126/science.aac4716
- Kerr, N. L. (1998). *HARKing: Hypothesizing After the Results Are Known*. Personality and Social Psychology Review 2, 196–217. DOI: https://doi.org/10.1207/s15327957pspr0203_4

**169. Expert Intuition / RPD (Klein, Kahneman):**
- Klein, G. (1998). *Sources of Power: How People Make Decisions*. MIT Press.
- Klein, G., Calderwood, R. & Clinton-Cirocco, A. (1986). *Rapid decision making in emergency situations*. Human Factors 28(1), 47–59.
- Kahneman, D. & Klein, G. (2009). *Conditions for intuitive expertise: A failure to disagree*. American Psychologist 64(6), 515–526. DOI: https://doi.org/10.1037/a0016755
- Tversky, A. & Kahneman, D. (1974). *Judgment under Uncertainty: Heuristics and Biases*. Science 185, 1124–1131. DOI: https://doi.org/10.1126/science.185.4157.1124
- Ericsson, K. A., Krampe, R. Th. & Tesch-Römer, C. (1993). *The role of deliberate practice in the acquisition of expert performance*. Psychological Review 100(3), 363–406. DOI: https://doi.org/10.1037/0033-295X.100.3.363
- Fischhoff, B. (1982). *Debiasing*. In Kahneman, Slovic & Tversky (Eds.), Judgment under Uncertainty. Cambridge University Press.

**170. Threshold Decision / Drift-Diffusion (Ratcliff, McKoon, Bogacz):**
- Ratcliff, R. & McKoon, G. (2008). *The diffusion decision model: Theory and data for two-choice decision tasks*. Neural Computation 20(4), 873–922. DOI: https://doi.org/10.1162/neco.2008.12-06-420
- Ratcliff, R., Smith, P. L., Brown, S. D. & McKoon, G. (2016). *Diffusion decision model: Current issues and history*. Trends in Cognitive Sciences 20(4), 260–281. DOI: https://doi.org/10.1016/j.tics.2016.01.007
- Heitz, R. P. (2014). *The speed-accuracy tradeoff: history, methodology, behavior, and practice*. Frontiers in Neuroscience 8, 203. DOI: https://doi.org/10.3389/fnins.2014.00203
- Bogacz, R., Brown, E., Moehlis, J., Hu, P. & Holmes, P. (2006). *The physics of optimal decision making*. Psychological Review 113(4), 700–765. DOI: https://doi.org/10.1037/0033-295X.113.4.700
- Palmer, J., Huk, A. C. & Shadlen, M. N. (2005). *The speed-accuracy tradeoff in drift diffusion models*. Journal of Vision 5(10), 7. DOI: https://doi.org/10.1167/5.10.7

**171. Cognitive Offloading / Transactive Memory (Risko, Gilbert, Sparrow, Wegner):**
- Risko, E. F. & Gilbert, S. J. (2016). *Digital offloading: How smartphones and computers affect where and how we remember things*. Social Cognitive and Affective Neuroscience 11(9), 1324–1333. DOI: https://doi.org/10.1093/scan/nsw054
- Sparrow, B., Liu, J. & Wegner, D. M. (2011). *Google Effects on Memory: Cognitive Consequences of Having Information at Our Fingertips*. Science 333(6043), 776–778. DOI: https://doi.org/10.1126/science.1207745
- Wegner, D. M. (1987). *Transactive Memory: A Contemporary Analysis of the Group Mind*. In B. Mullen & G. R. Goethals (Eds.), Theories of Group Behavior. Springer.
- Hutchins, E. (1995). *Cognition in the Wild*. MIT Press.
- Riskо, E. F. & Gilbert, S. J. (2019). *Future directions in digital offloading research*. Memory & Cognition 47, 828–839. DOI: https://doi.org/10.3758/s13421-018-0885-6

**172. Reliability vs Validity (Cronbach, Messick, Campbell, Bland):**
- Cronbach, L. J. & Meehl, P. E. (1955). *Construct validity in psychological tests*. Psychological Bulletin 52(4), 281–302. DOI: https://doi.org/10.1037/h0040957
- Messick, S. (1995). *Validity of psychological assessment*. American Psychologist 50(9), 741–749. DOI: https://doi.org/10.1037/0003-066X.50.9.741
- Campbell, D. T. & Fiske, D. W. (1959). *Convergent and discriminant validation by the multitrait-multimethod matrix*. Psychological Bulletin 56(2), 81–105. DOI: https://doi.org/10.1037/h0046016
- Nunnally, J. C. & Bernstein, I. H. (1994). *Psychometric Theory*, 3rd ed. McGraw-Hill.
- Bland, J. M. & Altman, D. G. (1986). *Statistical methods for assessing agreement between two methods of clinical measurement*. The Lancet 327(8476), 307–310. DOI: https://doi.org/10.1016/S0140-6736(86)90837-8
- Simmons, J. P., Nelson, L. D. & Simonsohn, U. (2011). *False-Positive Psychology*. Psychological Science 22(11), 1359–1366. DOI: https://doi.org/10.1177/0956797611417632

**173. Backpressure / Throttling (Lavie, Pashler, Sweller, Altmann, Mark):**
- Lavie, N., Hirst, A., de Fockert, J. W. & Viding, E. (2004). *The role of perceptual load in visual distractor interference*. Journal of Experimental Psychology: Human Perception and Performance 30(6), 1019–1038. DOI: https://doi.org/10.1037/0096-1523.30.6.1019
- Pashler, H. (1994). *Dual-task interference in simple tasks: Data and theory*. Psychological Bulletin 116(2), 220–244. DOI: https://doi.org/10.1037/0033-2909.116.2.220
- Sweller, J. (1988). *Cognitive load during problem solving: Effects on learning*. Cognitive Science 12(2), 257–285. DOI: https://doi.org/10.1016/S0364-0213(88)80023-3
- Altmann, E. M. & Trafton, J. G. (2002). *Memory for intentions: An analysis of cue-interruption effects*. Memory 10(5), 305–321. DOI: https://doi.org/10.1080/09658210143000369
- Trafton, J. G., Altmann, E. M., Brock, D. P. & Mintz, F. E. (2003). *Proactive plans and their activation after an interruption*. Proceedings of the 25th Annual Conference of the Cognitive Science Society.
- Mark, G., Gudith, D. & Klocke, U. (2008). *The cost of interrupted work: More speed and stress*. Proceedings of SIGCHI '08. DOI: https://doi.org/10.1145/1357054.1357072

**174. Metrological Traceability (VIM, GUM, ISO/IEC 17025):**
- JCGM (2012). *International Vocabulary of Metrology (VIM), 3rd ed.* JCGM 200:2012.
- JCGM (2008). *Evaluation of measurement data — Guide to the expression of uncertainty in measurement (GUM), 1st ed.* JCGM 100:2008.
- ILAC-G19 (2013). *Guidelines for an International Language for Reporting Calibration Certificates*.
- ISO/IEC 17025:2017. *General requirements for the competence of testing and calibration laboratories*.
- Taylor, B. N. & Kuyatt, C. E. (1994). *Guidelines for Evaluating and Expressing the Uncertainty of NIST Measurement Results*. NIST Technical Note 1297.

**175. Information Relevance / Information Foraging (Pirolli, Card, Saracevic, Rocchio):**
- Pirolli, P. & Card, S. (1999). *Information Foraging*. Psychological Review 106(4), 643–675. DOI: https://doi.org/10.1037/0033-295X.106.4.643
- Pirolli, P. (2007). *Information Foraging Theory: Adaptive Interaction with Information*. Oxford University Press.
- Saracevic, T. (2007). *Relevance: A review of the literature and a framework for thinking on the notion in information science*. Journal of the Association for Information Science and Technology 58(13), 2126–2144. DOI: https://doi.org/10.1002/asi.20712
- Rocchio, J. J. (1971). *Relevance feedback in information retrieval*. In S. E. Salton (Ed.), The SMART Retrieval System. Prentice-Hall.
- Cooper, W. S. (1968). *Expected search length: A single measure of retrieval effectiveness based on the weak ordering of retrieval procedures*. American Documentation 19(1), 30–41.

**176. Declarative → Procedural Translation (Anderson, Collins, Salomon, Dreyfus):**
- Anderson, J. R. & Lebiere, C. (1998). *The Atomic Components of Thought*. Lawrence Erlbaum.
- Anderson, J. R., Corbett, A. T., Koedinger, K. R. & Pelletier, R. (1995). *Cognitive tutors: Lessons learned*. Journal of the Learning Sciences 4(2), 167–207. DOI: https://doi.org/10.1207/s15327809jls0402_3
- Collins, A., Brown, J. S. & Newman, S. E. (1989). *Cognitive apprenticeship: Teaching the crafts of reading, writing, and mathematics*. In L. B. Resnick (Ed.), Knowing, Learning, and Instruction. Hillsdale, NJ.
- Salomon, G. & Perkins, D. N. (1989). *Rocky roads to transfer*. Educational Researcher 18(7), 22–28. DOI: https://doi.org/10.3102/0013189X018007022
- Barnett, S. M. & Ceci, S. J. (2002). *When and where do we apply what we learn?* Psychological Bulletin 128(4), 612–637. DOI: https://doi.org/10.1037/0033-2909.128.4.612
- Dreyfus, H. L. & Dreyfus, S. E. (1986). *Mind over Machine*. Free Press.

**177. Nondeterminism Admissibility Contract (Motwani, Raghavan, Zilberstein, Simon, Kaelbling, Cormen):**
- Motwani, R. & Raghavan, P. (1995). *Randomized Algorithms*. Cambridge University Press.
- Zilberstein, S. (1996). *Using anytime algorithms*. Intelligent Systems 11(5), 73–75.
- Simon, H. A. (1957). *Models of Man: Social and Rational*. Wiley.
- Kaelbling, L. P., Littman, M. L. & Cassandra, A. R. (1996). *Planning and acting in partially observable stochastic domains*. Artificial Intelligence 101(1–2), 99–134. DOI: https://doi.org/10.1016/0004-3702(96)00040-2
- Cormen, T. H., Leiserson, C. E., Rivest, R. L. & Stein, C. (2009). *Introduction to Algorithms*, 3rd ed. MIT Press.

**178. Абдукция / вывод к лучшему объяснению (Peirce, Harman, Lipton, Thagard):**
- Peirce, C. S. (1878). *Illustrations of the Logic of Science.* Popular Science Monthly. DOI: 10.1111/1743-2909.12034. Первоисточник абдукции как вывода к гипотезе: от факта к вероятной причине. Связь: рецепт 178.
- Harman, G. H. (1965). *The inference to the best explanation.* The Philosophical Review 74(1), 88–95. DOI: 10.2307/2183458. Классическая формулировка IBE: объяснение как критерий выбора гипотезы. Связь: рецепт 178.
- Lipton, P. (2004). *Inference to the Best Explanation*, 2nd ed. Routledge. Развёрнутая теория: простота, охват, предсказательная сила и плодотворность объяснения. Связь: рецепт 178.
- Thagard, P. (1978). *The best explanation: Criteria for theory choice.* Journal of Philosophy 75(2), 76–92. DOI: 10.2307/2024767. Критерии выбора теории: простота, охват, соответствие, плодотворность. Связь: рецепт 178.

**179. Выбор меры информационной релевантности для конкретных доменов (Pirolli & Card, Saracevic, Robertson & Zaragoza, Joachims, Forman, Manning):**
- Pirolli, P. & Card, S. (1999). *Information Foraging*. Psychological Review 106(4), 643–675. DOI: https://doi.org/10.1037/0033-295X.106.4.643. Фундамент концепции information scent. Связь: рецепт 179.
- Saracevic, T. (2007). *Relevance: A review of the literature and a framework for thinking on the notion in information science*. Journal of the Association for Information Science and Technology 58(13), 2126–2144. DOI: 10.1002/asi.20712. Обзор определений релевантности. Связь: рецепт 179.
- Robertson, S. & Zaragoza, H. (2009). *The Probabilistic Relevance Framework: BM25 and beyond.* Foundations and Trends in Information Retrieval 3(4), 273–379. DOI: 10.1561/1500000014. Модели precision/recall, AUC, NDCG. Связь: рецепт 179.
- Joachims, T. (2002). *Optimizing Search Engines Using Click‑Through Data.* Proceedings of the 8th ACM SIGKDD International Conference on Knowledge Discovery and Data Mining. DOI: 10.1145/580332.580359. Оптимизация мер через click‑through. Связь: рецепт 179.
- Forman, G. (2005). *Bountiful Bias: The Bias–Variance Tradeoff in Classification.* — метрики discriminative power. Связь: рецепт 179.
- Manning, C. D., Raghavan, P. & Schütze, H. (2008). *Introduction to Information Retrieval.* Cambridge University Press. DOI: 10.1017/CBO9780511809071. Введение в метрики поиска и релевантности. Связь: рецепт 179.

**180. Аналогическое мышление / структурное отображение (Gentner, Forbus, Kokinov, Manning):**
- Gentner, D. (1983). *Structure-mapping: A theoretical framework for analogy.* Cognitive Science 7(2), 155–170. DOI: 10.1207/s15516709cog0702_3. Фундаментальная работа SMT. Связь: рецепт 180.
- Forbus, K. D., Gentner, D. & Law, K. (1995). *MAC/FAC: A model of similarity-based retrieval and mapping.* Cognitive Science 19(2), 141–205. DOI: 10.1207/s15516709cog1902_1. Two-stage retrieval + mapping. Связь: рецепт 180.
- Kokinov, B. & French, R. M. (2003). *Computational models of analogy-making.* In The Analogical Mind. MIT Press. Обзор моделей: Copycat, Tabletop. Связь: рецепт 180.
- Manning, C. D., Raghavan, P. & Schütze, H. (2008). *Introduction to Information Retrieval.* Cambridge University Press. DOI: 10.1017/CBO9780511809071. Graph kernels, embedding-based similarity для аналогий. Связь: рецепт 180.

**181. Активное обучение и оптимальный дизайн эксперимента: выбор запроса и бюджет (Cohn et al. 1996, MacKay 1992, Lindley 1956, Chaloner & Verdinelli 1995, Russo & Van Roy 2014):**
- Cohn, D., Ghahramani, Z. & Jordan, M. I. (1996). *Active learning with statistical models.* Journal of Artificial Intelligence Research 4, 129–145. DOI: 10.1613/jair.381. — expected information gain и оптимальный дизайн экспериментов. Связь: рецепт 181.
- MacKay, D. J. C. (1992). *Information-based objective functions for active data selection.* Neural Computation 4(4), 590–604. DOI: 10.1162/neco.1992.4.4.590. — информационные критерии выбора данных (энтропия, дисперсия). Связь: рецепт 181.
- Lindley, D. V. (1956). *On a measure of the information provided by an experiment.* Annals of Mathematical Statistics 27(4), 986–1005. DOI: 10.1214/aoms/1177728069. — ожидаемая информация от эксперимента (expected utility). Связь: рецепт 181.
- Chaloner, K. & Verdinelli, I. (1995). *Bayesian experimental design: A review.* Statistical Science 10(3), 273–304. DOI: 10.1214/ss/1177009939. — байесовский дизайн экспериментов, оптимальные критерии. Связь: рецепт 181.
- Russo, D. & Van Roy, B. (2014). *Learning to optimize via information-directed sampling.* Operations Research 62(2), 264–283. DOI: 10.1287/opre.2013.1240. — information ratio, баланс explore/exploit. Связь: рецепт 181.

**182. Недетерминизм допустимость контракт (Motwani, Raghavan, Zilberstein, Simon, Kaelbling, Cormen):**
- Motwani, R. & Raghavan, P. (1995). *Randomized Algorithms.* Cambridge University Press.
- Zilberstein, S. (1996). *Using anytime algorithms.* Intelligent Systems 11(5), 73–75.
- Simon, H. A. (1957). *Models of Man: Social and Rational.* Wiley.
- Kaelbling, L. P., Littman, M. L. & Cassandra, A. R. (1996). *Planning and acting in partially observable stochastic domains.* Artificial Intelligence 101(1–2), 99–134. DOI: 10.1016/0004-3702(96)00040-2
- Cormen, T. H., Leiserson, C. E., Rivest, R. L. & Stein, C. (2009). *Introduction to Algorithms*, 3rd ed. MIT Press.

**183. Информационный бутылочное горлышко: сжатие с сохранением релевантной информации (Tishby, Pereira, Bialek, Slonim, Cover, Thomas, Alemi):**
- Tishby, N., Pereira, F. C. & Bialek, W. (1999/2000). *The information bottleneck method.* arXiv:physics/0004057. — фундаментальная работа IB: компромисс между сжатием I(X;T) и релевантностью I(T;Y). Связь: рецепт 183.
- Slonim, N. & Tishby, N. (2000). *Agglomerative information bottleneck.* Proceedings of NIPS. — алгоритм агломеративного IB для дискретных данных. Связь: рецепт 183.
- Cover, T. M. & Thomas, J. A. (2006). *Elements of Information Theory*, 2nd ed. Wiley. — основы информации, энтропии, взаимной информации. Связь: рецепт 183.
- Shannon, C. E. (1948). *A mathematical theory of communication.* Bell System Technical Journal 27, 379–423. DOI: 10.1002/j.1538-7305.1948.tb01338.x. — фундамент теории информации. Связь: рецепт 183.
- Alemi, A. A., Fischer, I., Dillon, J. V. & Murphy, K. (2016). *Deep variational information bottleneck.* arXiv:1612.00410. — вариационный IB для глубоких моделей. Связь: рецепт 183.

**184. Взаимная информация и измерение зависимости (Cover & Thomas, Shannon, Kraskov, Belghazi, Peng):**  
- Cover, T. M. & Thomas, J. A. (2006). *Elements of Information Theory*, 2nd ed. Wiley. — фундамент: MI, энтропия, условная MI, свойства. Связь: рецепт 184.
- Shannon, C. E. (1948). *A mathematical theory of communication.* Bell System Technical Journal 27, 379–423. DOI: 10.1002/j.1538-7305.1948.tb01338.x. — первоисточник теории информации. Связь: рецепт 184.
- Kraskov, A., Stögbauer, H. & Grassberger, P. (2004). *Estimating mutual information.* Physical Review E 69(6), 066138. DOI: 10.1103/PhysRevE.69.066138. — k-NN оценщик MI для непрерывных переменных. Связь: рецепт 184.
- Belghazi, M. I., Baratin, A., Rajeswar, S., Ozair, S., Bengio, Y., Courville, A. & Hjelm, R. D. (2018). *MINE: Mutual Information Neural Estimation.* arXiv:1801.04062. — нейросетевой оценщик MI. Связь: рецепт 184.
- Peng, H., Long, F. & Ding, C. (2005). *Feature selection based on mutual information criteria of max-dependency, max-relevance, and min-redundancy.* IEEE Transactions on Pattern Analysis and Machine Intelligence 27(8), 1226–1238. DOI: 10.1109/TPAMI.2005.159. — mRMR/JMI для отбора признаков. Связь: рецепт 184.

**185. Программный синтез и грамматическая индукция из примеров (Goldsmith, Mitchell, Muggleton, Balog, Rimini):**
- Goldsmith, D. (2001). *Statistical methods for language learning.* — обзор индукции грамматик на основе статистики. Связь: рецепт 185.
- Mitchell, T. (1997). *Machine Learning.* McGraw-Hill. — глава про программный синтез и версионное пространство (version space). Связь: рецепт 185.
- Muggleton, S. (1995). *Inductive Logic Programming.* New Generation Computing 13(3–4), 245–280. — ILP и индукция логических грамматик. Связь: рецепт 185.
- Balog, M., Jamnik, M. & Lewis, M. (2017). *DeepCoder: Learning to solve program synthesis tasks.* arXiv:1701.07491. — нейросетевой синтез программ из примеров. Связь: рецепт 185.
- Rimini, M. & Venable, K. (2016). *Getting Started With Domain Specific Languages.* Manning Publications. — DSL, грамматические индукции и их применение в доменах. Связь: рецепт 185.
