# Research 24 — Associative Memory, Pattern Completion/Separation & Relational Access

**Дата фиксации:** 2026-12-22  
**Архитектурный пакет:** AL-AR04-325.  
**Назначение:** научные основания для ассоциативного доступа к частичным cues, различения перекрывающихся следов, построения relation neighborhoods и композиционных retrieval candidates.  
**Статус:** обзор эмпирических работ и вычислительных моделей. Алгоритмы IThink — инженерные гипотезы, а не доказанная биологическая реализация.

## 1. Evidence discipline

Каждую запись трактовать на уровне, который реально поддерживает источник:
- экспериментальное наблюдение;
- вычислительная модель;
- обзор/теоретическая интерпретация;
- инженерная гипотеза IThink;
- измеренный результат реализации IThink.

Pattern completion/separation — функциональные описания экспериментальных задач и моделей, не утверждение, что в мозге существуют два изолированных программных модуля. Associative retrieval в IThink — запрос к структурированным данным, а не воспроизведение нейронного состояния.

## 2. Основные источники

### R24-001. Episodic and associative memory from spatial scaffolds in the hippocampus

**Chandra, S., Sharma, S., Chaudhuri, R., Fiete, I. (2025).** *Episodic and associative memory from spatial scaffolds in the hippocampus*. Nature, 638, 739–751.  
DOI: https://doi.org/10.1038/s41586-024-08392-y  
PubMed: https://pubmed.ncbi.nlm.nih.gov/39814883/  
Open article: https://www.nature.com/articles/s41586-024-08392-y

**Содержание:** авторы представляют Vector-HaSH — вычислительную модель неокортикально-энтoринально-гиппокампальной сети, объединяющую ассоциативную, пространственную и эпизодическую память. Модель разделяет хранение содержания и динамику формирования устойчивых состояний; структурированный scaffold помогает кодировать последовательности и поддерживать постепенное ухудшение полноты извлечения при росте нагрузки вместо резкого memory cliff.

**Поддерживает:** исследование раздельного представления содержания и структурных переходов; важность контекста/структуры для ассоциативного и последовательного извлечения.

**Не доказывает:** единственную верную модель гиппокампа, универсальную реализацию всех видов человеческой памяти или необходимость пространственного кода в IThink.

**Инженерный перенос:** разделить content refs и context/relation scaffold; хранить snapshot и ограничения retrieval. Это аналогия на уровне архитектуры данных, а не копирование нейронной схемы.

### R24-002. Constructing future behavior in the hippocampal formation through composition and replay

**Bakermans, J. J. W., Warren, J., Whittington, J. C. R., Behrens, T. E. J. (2025).** *Constructing future behavior in the hippocampal formation through composition and replay*. Nature Neuroscience, 28, 1061–1072.  
DOI: https://doi.org/10.1038/s41593-025-01908-3  
PubMed: https://pubmed.ncbi.nlm.nih.gov/40065185/  
Open article: https://pmc.ncbi.nlm.nih.gov/articles/PMC12081289/

**Содержание:** работа объединяет моделирование и данные гиппокампальных записей; исследуется композиция повторно используемых building blocks и связывание их в новые конфигурации. Replay рассматривается как возможный способ формирования/консолидации композиционных представлений.

**Поддерживает:** раздельное хранение примитивов и их комбинаций; композиционный путь может быть полезен для переноса известных отношений в новую конфигурацию.

**Не доказывает:** истинность произвольной комбинации; универсальную zero-shot способность; что новая составная связь является наблюдавшимся фактом.

**Инженерный перенос:** AL-325 возвращает composed candidates с полным набором premises и маркировкой INFERRED; AL-179/180/243 выполняют последующий анализ.

### R24-003. Neurophysiological evidence of human hippocampal longitudinal differentiation in associative memory

**To, T. V., Wang, D. X., Wolfe, C. B., Lega, B. C. et al. (2025).** *Neurophysiological evidence of human hippocampal longitudinal differentiation in associative memory*. Nature Communications, 16, 6845.  
DOI: https://doi.org/10.1038/s41467-025-61464-z  
https://www.nature.com/articles/s41467-025-61464-z

**Содержание:** исследование intracranial EEG у 32 участников, выполнявших задачу ассоциативного распознавания; анализируются временные нейрофизиологические характеристики различения воспоминания, familiarity, novelty, pattern separation и pattern completion вдоль продольной оси гиппокампа.

**Поддерживает:** ассоциативное извлечение, различение похожих следов и восстановление по cue являются измеримыми, но многоаспектными процессами; качество cue и тип задачи имеют значение.

**Ограничения:** выборка и клинический контекст ограничивают обобщение; авторы обсуждают существующие модели и неоднородность результатов, а не утверждают окончательную единственную карту функций.

**Инженерный перенос:** не сводить completion/separation к одному scalar similarity; хранить cue quality, context and competing candidates.

### R24-004. Spiking representation learning for associative memories

**Ravichandran, N., Lansner, A., Herman, P. (2024).** *Spiking representation learning for associative memories*. Frontiers in Neuroscience, 18.  
DOI: https://doi.org/10.3389/fnins.2024.1439414  
https://www.frontiersin.org/journals/neuroscience/articles/10.3389/fnins.2024.1439414/full

**Содержание:** вычислительная SNN-модель обучает распределённые представления и ассоциативные связи; авторы исследуют pattern completion, distortion resistance, prototype extraction и interference. В статье прямо обсуждаются трудности масштабирования SNN и обработки реальных высокоразмерных коррелированных данных.

**Поддерживает:** представление, извлечение и устойчивость к искажениям следует рассматривать совместно; перекрывающиеся паттерны могут создавать interference/spurious memories.

**Не доказывает:** что SNN обязательна для IThink; что искусственная сеть воспроизводит мозг; что результаты на конкретных экспериментальных задачах автоматически переносятся на сложные тексты/знания.

**Инженерный перенос:** сравнивать sparse/typed retrieval с простыми exact/semantic baselines; проверять interference и false completion отдельно.

### R24-005. Sparsity and memory constraints interact with training sequence to bias learning of associative maps

**Noh, S. M., Zhou, D., Cooper, K. W., Guo, S., Dinh, E. T., Bornstein, A. M. (2026).** *Sparsity and memory constraints interact with training sequence to bias learning of associative maps*. Neuropsychologia, 225, 109396.  
DOI: https://doi.org/10.1016/j.neuropsychologia.2026.109396  
PubMed: https://pubmed.ncbi.nlm.nih.gov/41672404/  
PMC: https://pmc.ncbi.nlm.nih.gov/articles/PMC13099143/

**Содержание:** вычислительная работа рассматривает, как ёмкость памяти, разреженность кодирования и последовательность предъявления совместно влияют на интеграцию/разделение ассоциативных карт. Результаты моделирования показывают, что влияние blocked/interleaved sequence меняется в зависимости от capacity и sparsity.

**Поддерживает:** нет универсального правила «интегрировать похожее» или «всегда разделять»; решение зависит от взаимодействия нескольких факторов.

**Ограничения:** выводы относятся к описанным вычислительным задачам и моделям; не являются универсальным эмпирическим законом человеческой памяти.

**Инженерный перенос:** AL-325 использует контекст, качество cues, overlap, capacity/resource pressure и provenance как отдельные признаки; пороги требуют калибровки.

### R24-006. Relational and lexical similarity in analogical reasoning and recognition memory

**Ichien, N. et al. (2023).** *Relational and lexical similarity in analogical reasoning and recognition memory: Behavioral evidence and computational evaluation*. Cognitive Psychology, 143, 101550.  
DOI: https://doi.org/10.1016/j.cogpsych.2023.101550

**Содержание:** исследование показывает, что relational similarity может влиять на recognition memory и приводить к relational luring — ложному ощущению, что ранее встречалась новая пара, если она реализует знакомое отношение.

**Поддерживает:** знакомая структура отношения может вызывать ложное узнавание; нужно отдельно оценивать relation match и exact episodic match.

**Инженерный перенос:** relation similarity не должна подменять идентичность конкретного эпизода; collision/false-completion тесты обязательны.

## 3. Синтез переносимых принципов

| Научная линия | Инженерный принцип | Защита |
|---|---|---|
| Pattern completion | Поиск по частичному cue | Только ссылки на существующие traces |
| Pattern separation | Раздельное хранение похожих следов | Context/episode/source disambiguation |
| Relational binding | Типизированные роли и связи | Направленность и schema validation |
| Associative inference | Bounded multi-hop paths | Не объявлять composed path direct fact |
| Composition/replay | Повторное использование building blocks | Каждый новый мост — inferred candidate |
| Sparse/distributed coding | Контроль interference и hub bias | Несколько baselines, no opaque single score |
| Memory capacity and sequence | Интеграция/разделение зависят от условий | Не фиксировать универсальные thresholds |
| Relational luring | Отдельная проверка структурного сходства | Не путать relation match с exact recall |

## 4. Что намеренно не входит в AL-325

- извлечение новых фактов и отношений из текста — AL-243;
- обучение категорий и понятий — AL-179;
- структурное аналогическое отображение и научный перенос — AL-180;
- реконструкция и иерархическая консолидация — AL-245;
- replay последовательностей — AL-324;
- прогнозы и контрфактическая симуляция — AL-247;
- admission в canonical knowledge — владельческие процедуры AL-243/245 и evidence governance.

## 5. Открытые исследовательские вопросы

1. Какие типы cue лучше всего поддерживают устойчивое извлечение без ложных completion?
2. Как измерять interference в смешанной symbolic/semantic памяти?
3. Каковы условия, при которых multi-hop relation retrieval повышает полезность, а не false-positive rate?
4. Как оценивать независимость нескольких путей, разделяющих premises?
5. Как изменять retrieval policy при росте memory capacity и плотности графа?
6. Как обнаруживать relational luring в реальных доменных корпусах?
7. Как отделить relation match от episode identity при недостатке контекста?
8. Какой размер neighborhood оптимален для ограниченной RAM/CPU?

## 6. Требования к инженерной проверке

- Использовать synthetic fixtures с контролируемой ground truth.
- Разделять train/calibration/holdout по source lineage, времени и доменам.
- Сравнивать exact lookup, single-hop, semantic retrieval и bounded typed graph traversal.
- Включать false friends, role swaps, context swaps, duplicate lineage, high-degree hubs, cycles, missing cues и non-transitive relation types.
- Считать false completion, episode collision, false transitivity и evidence inflation отдельными ошибками.
- Измерять latency, peak RAM, CPU, I/O и качество объяснения.
- Публиковать отрицательные результаты и диапазон применимости.
