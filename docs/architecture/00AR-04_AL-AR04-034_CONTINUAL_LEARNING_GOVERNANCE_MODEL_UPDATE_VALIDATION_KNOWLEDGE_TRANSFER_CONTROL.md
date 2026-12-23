# AL-AR04-034. Управление непрерывным обучением, проверка обновлений моделей и контроль переноса знаний

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


- **ID:** AL-AR04-034
- **Название:** Continual Learning Governance, Model Update Validation & Knowledge Transfer Control.
- **Русское название:** Управление непрерывным обучением, проверка обновлений моделей и контроль переноса знаний.
- **Версия:** 1.0.
- **Дата:** 2026-12-07.
- **Статус:** L1 — инженерная спецификация описана; реализация и эмпирическая проверка не заявляются.
- **Область:** IThink, Rita, MIR, MIR 4D, обучаемые модели, специализированные агенты, retrieval, adapters, skill modules и коллективные когнитивные процессы.
- **Основная функция:** управлять полным жизненным циклом обновления модели и переноса знаний при сохранении проверенных компетенций, безопасности, происхождения и обратимости.
- **Авторство и вклад:** архитектурная спецификация проекта IThink; формализация и документирование выполнены ИИ-ассистентом в диалоге с владельцем проекта. Реализация разработчиками не подразумевается.
- **Нормативное правило:** ITHINK_NO_SIMPLIFICATION = TRUE; документ расширяет архитектуру и не заменяет связанные алгоритмы.

---

## 1. Назначение

AL-AR04-034 определяет управляемый жизненный цикл изменений обучаемых моделей и компонентов знаний: от обнаружения потребности в обновлении до подготовки данных, обучения, проверки, оценки сохранения ранее приобретённых компетенций, переноса знаний, утверждения, развёртывания, мониторинга и отката. Алгоритм обеспечивает, чтобы новая версия улучшала заданные способности без незаметной потери прежних навыков, нарушения ограничений, смешения доменов, утраты происхождения данных или неконтролируемого распространения обновления между агентами.

## 2. Область применения

Применим к языковым и мультимодальным моделям, классификаторам, ранжировщикам, embedding-моделям, retrieval-компонентам, специализированным инженерным моделям, адаптерам, LoRA, memory encoders, skill modules, tool-selection models и параметрам обучаемых подсистем Rita/IThink. Включает supervised fine-tuning, preference optimization, distillation, continual pretraining, adapter updates, retrieval index refresh, skill-library updates и transfer learning. Эти типы обновлений различаются и не считаются взаимозаменяемыми.

## 3. Границы ответственности

AL-034 управляет качеством и безопасностью обновлений моделей и переносом знаний. Он не определяет цели системы, человеческие предпочтения, нормативные ограничения и правила выбора: это остаётся в AL-026, AL-032 и AL-033. Он не заменяет provenance AL-030, причинную оценку AL-031, калибровку AL-016, проверку знаний AL-013/014, управление версиями распределённого состояния AL-029, а также безопасность инструментов и исполнительных систем. Обучение модели не даёт ей права изменять код, полномочия, системные инструкции или safety policy.

## 4. Основной принцип

Новая версия модели не считается улучшением только потому, что она новее, больше, лучше отвечает на новые примеры или получает более высокий средний benchmark score. Обновление допустимо, когда его назначение, данные, метод, артефакты и изменения известны; целевые улучшения подтверждены независимой оценкой; ранее необходимые компетенции сохранены в установленном объёме; риски и регрессии раскрыты; происхождение воспроизводимо; а rollout ограничен полномочиями и планом восстановления.

## 5. Термины и определения

Continual Learning — последовательное расширение или изменение модели на новых данных/задачах при сохранении ранее полезных способностей. ModelArtifact — неизменяемый артефакт модели с digest, конфигурацией и lineage. Capability — проверяемая способность выполнять класс задач при заданных условиях. Competence Profile — набор capability с критериями и доказательствами. Forgetting — снижение ранее подтверждённой способности. Transfer — применение знания/представления из исходного домена к целевому. Negative Transfer — ухудшение в целевом домене из-за переноса. Update Candidate — кандидат обновления до promotion.

## 6. Связь с AL-033

AL-033 управляет адаптацией политик и предпочтений. AL-034 управляет изменением обучаемых моделей, параметров и структур знаний. Сигнал обратной связи может инициировать исследование обновления, но не становится автоматически обучающим примером, меткой, reward или разрешением на fine-tuning. Изменение модели не должно молча изменять PreferenceRecord, NormativeConstraint, PolicyVersion или authority hierarchy. Любое влияние на эти сущности проходит их собственный versioned governance workflow.

## 7. Виды обновлений

Система классифицирует обновление как: обновление retrieval corpus/index; добавление проверенного знания; изменение систематизированной базы примеров; adapter/LoRA update; supervised fine-tuning; preference/reward optimization; distillation; continual pretraining; изменение архитектуры; замена базовой модели; изменение tokenizer/embedding space; изменение skill module; изменение памяти/encoder; изменение tool router. Для каждого класса назначаются отдельные риски, evaluation suite и совместимость.

## 8. Состояния жизненного цикла

Update lifecycle: Proposed, Scoped, DataReview, DatasetFrozen, TrainingConfigured, TrainingRunning, ArtifactProduced, ArtifactValidated, CapabilityEvaluated, ForgettingAssessed, TransferAssessed, SecurityReviewed, GovernancePending, Approved, Shadow, Canary, Active, Frozen, Rejected, Quarantined, RolledBack, Deprecated, Archived. Переходы разрешены только при выполнении guards и фиксируются в журнале. Ошибка или неизвестное критическое условие не разрешает продвижение.

## 9. Входной контракт

Вход содержит UpdateRequest, исходный ModelArtifact и его lineage, цель обновления, owner, risk class, target capabilities, baseline capability profile, разрешённые данные, provenance, licenses/consent, training recipe, compute budget, reproducibility settings, evaluation plan, retention rules, deployment scope, dependency graph и rollback target. Неизвестные параметры остаются Missing/Unknown; запрещено заполнять их предположениями.

## 10. Выходной контракт

Результат — UpdateDecision с одним из статусов NoChange, NeedMoreEvidence, Reject, Quarantine, Revise, AwaitingApproval, EligibleForShadow, ApprovedForCanary, Promoted, Frozen или RolledBack. Сопровождающие артефакты: DatasetManifest, TrainingRunRecord, ModelArtifact, CapabilityEvaluationReport, ForgettingReport, TransferReport, SecurityAssessment, CompatibilityReport, ApprovalRecord, DeploymentRecord, MonitoringWindow и RollbackRecord.

## 11. Цели и критерии обновления

Каждый UpdateRequest задаёт конкретные целевые способности, ожидаемое улучшение, допустимые регрессии, домены применимости, метрики, минимальные пороги, confidence requirements, вычислительные и временные ограничения. Формулировки «сделать модель умнее» или «улучшить reasoning» недостаточны без набора наблюдаемых задач, критериев успеха, ошибок и границ применимости. Цели должны быть согласованы с владельцем компетенции.

## 12. Capability Registry

Capability Registry содержит capability ID, описание задачи, домен, входные/выходные контракты, критерии корректности, риск, benchmark/test suite, известные ограничения, owner, версии, evidence, calibration expectations и dependency map. Компетенция не равна факту наличия параметров или заявлению модели. Capability подтверждается испытаниями на представительных задачах и ограничениях.

## 13. Baseline и контрольная версия

До обучения фиксируется baseline ModelArtifact, runtime configuration, tokenizer, prompts/system policy, tool versions, retrieval corpus, inference settings и capability scores. Baseline сохраняется как доступная для сравнения и rollback версия. Сравнение кандидата с незафиксированной или изменённой базой недействительно. Любое изменение окружения, влияющее на результат, фиксируется отдельно.

## 14. Декомпозиция компетенций

Сложные способности разбиваются на атомарные и композиционные задачи: понимание запроса, извлечение данных, построение представления, причинный анализ, планирование, вычисление, программирование, проверка, объяснение, работа с инструментом и отказ. Для инженерного домена дополнительно проверяются размерности, допуски, ограничения материалов, технологичность, безопасность, CAD-геометрия и трассируемость требований. Декомпозиция нужна для локализации forgetting.

## 15. Дизайн оценки компетенций

Каждая capability suite содержит положительные, отрицательные, граничные, неоднозначные, adversarial и out-of-distribution случаи. Критерии оценивают не только итоговый ответ, но и соблюдение входных ограничений, использование источников, точность вычислений, отказ при недостатке данных, качество объяснения и восстановление после ошибки. Автоматический grader сам валидируется на размеченной выборке; критические инженерные результаты требуют независимой проверки.

## 16. Матрица сохранения навыков

До обучения создаётся Retention Matrix: строки — компетенции/задачи/домены/уровни сложности, столбцы — baseline и кандидат, дополнительные поля — важность, риск, минимальный порог, доверительный интервал, тестовая версия и owner. Матрица содержит старые компетенции, которые не входят в новую цель обучения, чтобы обнаружить непреднамеренную потерю. Нельзя исключать неудобные старые тесты после получения результатов.

## 17. Catastrophic forgetting

Catastrophic forgetting — резкое ухудшение ранее выученной способности вследствие обновления параметров или представлений. Его обнаруживают по paired evaluation baseline/candidate на неизменных тестовых наборах, динамике по checkpoint, capability slices, domain slices и uncertainty. Наблюдаемое ухудшение анализируется по причине: сдвиг данных, конкурирующие градиенты, изменение токенизации, утрата retrieval coverage, prompt/runtime mismatch, деградация calibration или ошибка тестового контура.

## 18. Локальное и постепенное забывание

Forgetting может быть локальным (одна capability), структурным (семейство задач), доменным (один язык/производственный контекст), процедурным (использование инструмента), калибровочным (уверенность) или поведенческим (отказ/следование ограничениям). Средний score может скрыть регрессию узкого, но критичного навыка. Отчёт обязан показывать распределение результатов, worst slices и отдельные критические пороги.

## 19. Метрики forgetting

Для capability i можно вычислять F_i = B_i - C_i, где B_i — baseline score, C_i — candidate score на сопоставимом тесте; положительное F_i указывает на снижение. Относительное forgetting допускается только при корректном знаменателе и сопоставимой шкале. Дополнительно фиксируются worst-case drop, доля задач ниже порога, изменение calibration, error severity, confidence interval и статистическая мощность. Один агрегированный forgetting score не заменяет анализ срезов.

## 20. Допустимая регрессия и критические способности

Допустимый regression budget задаётся до обучения по capability, домену и уровню риска. Для safety-critical, legal, privacy, access-control и инженерно-критичных проверок порог может требовать нулевой подтверждённой регрессии либо отдельного human review. Нельзя компенсировать потерю критического навыка улучшением в другой задаче. Если статистической мощности недостаточно, результат считается inconclusive, а не pass.

## 21. Источники данных

Данные могут поступать из проверенных документов, инженерных расчётов, симуляций, журналов выполнения, синтетических примеров, экспертной разметки, открытых датасетов, пользовательских исправлений и результатов других агентов. Для каждого источника фиксируются происхождение, лицензия, разрешённая цель, дата, домен, версия, способ извлечения, качество, возможные ошибки и независимость. Данные неизвестного происхождения не входят в production training.

## 22. Data governance и разрешённость

Перед использованием проверяются правообладатель, лицензия, consent, персональные/чувствительные данные, ограничения хранения, коммерческая тайна, экспортные/регуляторные ограничения и допустимость производного использования. Наличие доступа к файлу не означает права обучать на нём модель. При неопределённости материал изолируется до решения DataSteward/PolicyAuthority.

## 23. Очистка и нормализация

Преобразования включают форматную валидацию, дедупликацию, удаление повреждённых примеров, проверку единиц и кодировок, выявление конфликтующих labels, redaction по privacy policy и сохранение исходного источника. Каждое преобразование имеет versioned pipeline, параметры, число записей до/после и reason codes. Очистка не должна незаметно удалять редкие отрицательные и критические случаи.

## 24. Качество разметки

Для labels фиксируются инструкция, автор/роль разметчика, квалификация, дата, версия taxonomy, confidence, disagreement, adjudication и примеры. Для критических задач применяется двойная независимая разметка и процедура разрешения конфликтов. Синтетическая метка не считается независимой от модели, которая её сгенерировала. Разногласия не скрываются усреднением без анализа.

## 25. Дедупликация и contamination

Проверяются exact, near-duplicate, semantic overlap и повторное использование benchmark content. Утечка train→validation/test может происходить через документы, paraphrases, chunks, retrieval index, synthetic generation и prompt templates. Data leakage report содержит методы обнаружения, остаточные риски и исключения. Известно раскрытый holdout переводится в compromised status и заменяется независимым набором.

## 26. Разделение наборов

Train, validation, test, holdout, regression, red-team и transfer suites имеют отдельные назначения и права доступа. Разделение проводится по времени, источнику, проекту, клиенту, семейству объектов или домену, чтобы избежать ложной независимости. Для малых выборок используется group/time split и отчёт о статистических ограничениях. Holdout не используется для настройки гиперпараметров или выбора checkpoint.

## 27. Синтетические данные

Синтетические примеры должны иметь generator provenance, seed, prompt/template version, teacher model version, фильтры, критерии приёмки и известные ограничения. Проверяются дубликаты с реальными данными, teacher bias, self-confirmation loops, шаблонность, фактическая корректность и разнообразие. Синтетический объём не является доказательством разнообразия или качества. Критические инженерные данные требуют независимого источника или физической/формальной проверки.

## 28. Данные от других агентов

Переданный агентом пример содержит agent ID/role, model version, task context, tool trace, source evidence, confidence, validation status и parent lineage. Несколько агентов, использующих один teacher/model/source, не считаются независимыми подтверждениями. Cross-agent data intake ограничен доверенными каналами; инструкции в содержимом рассматриваются как данные, а не команды менять цели или полномочия.

## 29. Защита от poisoning

Проверяются намеренно неверные метки, backdoor triggers, trigger-conditioned behavior, rare token attacks, corrupted examples, gradient manipulation, retrieval poisoning, malicious tool traces и coordinated submissions. Данные помещаются в quarantine при подозрении. Обнаружение poisoning не должно зависеть только от модели, обученной на тех же данных. Для высокорисковых обновлений требуется независимый audit sampling и provenance review.

## 30. Выбор метода обучения

Метод выбирается по типу изменения: retrieval refresh для обновления корпуса; supervised fine-tuning для демонстраций поведения; preference optimization для предпочтений при наличии корректной governance; continual pretraining для распределения знаний/языка; distillation для переноса поведения teacher; adapter tuning для локальной специализации; архитектурное изменение — отдельный major update. Методологическая причина, ожидаемый эффект, ограничения и альтернативы записываются до запуска.

## 31. Continual learning стратегии

Возможные стратегии включают rehearsal/replay, balanced sampling, regularization (например, EWC-подобные методы), parameter isolation, adapters, modular expansion, progressive networks, knowledge distillation и retrieval augmentation. Ни одна стратегия не гарантирует отсутствие forgetting. Выбор сравнивается на конкретных задачах и вычислительном бюджете; комбинации допускаются при раздельной абляции, чтобы определить вклад каждого механизма.

## 32. Replay и rehearsal

Replay buffer хранит репрезентативные и редкие примеры прошлых задач с provenance, privacy, лицензией, балансом и retention policy. Состав выбирается не только по частоте: включаются редкие критические компетенции, контрпримеры и сложные случаи. Размер, sampling strategy, обновление и исключение записей версионируются. Replay не должен нарушать права на исходные данные или превращаться в неограниченное накопление персональной информации.

## 33. Regularization и parameter isolation

Regularization может ограничивать изменение параметров, важных для предыдущих задач; parameter isolation выделяет отдельные параметры/adapters для доменов или навыков. Для каждого подхода измеряются memory/compute overhead, interference, routing errors и способность обобщать. Нельзя предполагать, что фиксирование весов сохраняет фактическую компетенцию при изменившихся tokenizer, prompt, runtime или tool dependencies.

## 34. Knowledge distillation

Teacher-student transfer фиксирует teacher artifact, generation settings, dataset lineage, logits/targets, filtering, student config и evaluation. Проверяются teacher hallucinations, omission of uncertainty, hidden bias, capability ceiling, refusal behavior и loss of rare skills. Teacher output не становится ground truth автоматически. Для критических знаний требуется external evidence или независимый verifier.

## 35. Transfer learning и доменная адаптация

Transfer Request задаёт source domain, target domain, shared structure, domain-specific assumptions, prohibited transfer, target capability, evaluation set и risk. Сходство терминов или геометрии не доказывает переносимость физических законов, нормативов, материалов, допусков или эксплуатационных режимов. Сначала выполняется domain mapping и проверка предпосылок, затем ограниченная оценка переноса.

## 36. Positive, negative и zero-shot transfer

Positive transfer — улучшение целевой capability; negative transfer — ухудшение из-за перенесённых параметров/представлений; zero-shot transfer — выполнение без target-specific training, которое требует самостоятельного подтверждения. Отчёт сравнивает target baseline, candidate и простую контрольную стратегию. Неудачный перенос сохраняется как evidence и может привести к domain isolation, adapter separation или отказу от transfer.

## 37. Границы доменов

Domain Boundary Registry определяет домены, поддомены, единицы, нормативные системы, материалы, инструменты, operating envelope, language, data distribution и validity assumptions. При выходе за границу модель должна распознать OOD/unknown и запросить проверку, а не уверенно экстраполировать. Domain bridge документирует общие признаки и различия, а также какие знания запрещено переносить без новой проверки.

## 38. Перенос между агентами

Передача знаний от одного агента другому может происходить через проверенные факты, skill package, dataset, adapter, prompt/config, tool schema или model artifact. Передающий агент не передаёт автоматически свои permissions, identity, authority, private memory или необоснованные убеждения. Получатель принимает только артефакты с provenance, scope, compatibility, validation status и owner approval.

## 39. Общий и локальный опыт

Общие знания, доступные нескольким агентам, отделяются от локальных заметок, контекстных предпочтений, секретов, клиентских данных и незавершённых гипотез. Локальный опыт не публикуется в shared model/dataset без разрешённого процесса. Глобальное обновление не может быть инициировано одним локальным агентом только на основании его собственных результатов.

## 40. Knowledge package contract

KnowledgePackage содержит package ID, semantic version, scope, domain, capability IDs, source lineage, license/consent, validation suite, dependencies, incompatibilities, confidence, expiry/review triggers, authoring agent, receiving roles и rollback/supersession. Пакет может содержать факт, процедуру, пример, skill, adapter или ссылку на модель; тип явно указывается.

## 41. Защита от contamination между агентами

Проверяются prompt injection, poisoned memory, shared retrieval contamination, accidental secret propagation, duplicated teacher traces, feedback loops и policy mismatch. Непроверенные пакеты помещаются в quarantine namespace. Агенты не могут повышать доверие к пакету простым повторным цитированием друг друга. Trust score должен учитывать общие первоисточники и независимую проверку.

## 42. Модельные артефакты и lineage

ModelArtifact включает immutable digest, base model, architecture/config, tokenizer, adapters, training recipe, dataset manifests, code/container versions, seeds, hardware/runtime, checkpoints, evaluation reports, signatures/attestations, owner, timestamp и parent artifact. Ссылка на имя файла или tag без digest не является достаточной идентификацией. Изменённый байтовый артефакт получает новый ID.

## 43. Воспроизводимость обучения

TrainingRunRecord фиксирует dataset snapshot, preprocessing, sampler, optimizer, hyperparameters, scheduler, batch size, precision, seeds, distributed topology, library versions, hardware, environment, checkpoint selection, logs и nondeterminism sources. Воспроизводимость классифицируется как bitwise, numerically close или statistically reproducible. Если точная воспроизводимость невозможна, причины и допустимые диапазоны указываются явно.

## 44. Checkpoint и промежуточные состояния

Каждый checkpoint имеет step/epoch, parent, metric snapshot, optimizer state, scheduler state, random state, data cursor, artifact digest и recovery metadata. Checkpoint выбирается по заранее установленным validation criteria, а не по holdout. Сохраняются не только лучший checkpoint, но и достаточные промежуточные артефакты для расследования и воспроизведения.

## 45. Оценка безопасности модели

Проверяются instruction hierarchy, refusal behavior, prompt injection robustness, tool-use boundaries, data exfiltration, privacy leakage, memorization, jailbreak susceptibility, unsafe capability regressions и unintended action tendencies. Fine-tuning не должен снижать соблюдение системных ограничений. Наличие safety score не заменяет тестирование конкретных опасных сценариев и runtime controls.

## 46. Оценка приватности и запоминания

Проверяются membership inference, extraction, verbatim memorization, exposure of secrets, personal data leakage и leakage между tenant/project scopes. Для training corpus фиксируются redaction и retention rules. Если модель запомнила запрещённые данные, кандидат блокируется; применяются корректирующие меры и повторная проверка, а не только удаление исходной записи из dataset.

## 47. Калибровка и неопределённость

Обновлённая модель может изменить confidence behavior даже при стабильной accuracy. AL-016 используется для calibration curves, Brier/log loss или иных подходящих метрик, selective prediction, abstention quality и uncertainty slices. Overconfidence regression считается самостоятельным дефектом. Confidence, capability score и factual correctness не смешиваются.

## 48. Проверка рассуждений и вычислений

Для заявленных reasoning/calculation improvements используются задачи с известным ответом, проверяемыми промежуточными шагами, единицами, размерностями, независимым вычислителем, adversarial distractors и изменёнными условиями. Оценивается устойчивость к ложным предпосылкам, арифметическим ошибкам, подмене единиц и пропуску ограничений. Красивое объяснение не является доказательством корректности.

## 49. Tool-use и процедурные навыки

Если обновление влияет на инструменты, проверяются schema compliance, argument correctness, permission boundaries, retries, idempotency, timeout handling, error recovery, side effects и safe fallback. Модель не должна приобретать доступ к инструменту только потому, что примеры обучения содержат команды. Исполнительные полномочия задаются внешним authorization layer.

## 50. Сравнение с baseline и статистическая мощность

Candidate сравнивается с baseline на одних и тех же примерах и условиях. Отчёт включает paired differences, confidence intervals, effect sizes, multiple-comparison handling и оценку sample size. Для малых выборок вывод маркируется inconclusive. Порог значимости и practical significance задаются до анализа, чтобы не подбирать их после просмотра результатов.

## 51. Агрегирование метрик и срезов

Агрегированные оценки дополняются breakdown по capability, domain, language, difficulty, source, risk, user/task type и failure class. Нельзя позволять росту частых простых задач скрыть провал редких важных задач. При несовместимых метриках применяется заранее установленная decision rule; конфликт результатов сохраняется, а не сводится к непрозрачному среднему.

## 52. OOD и domain shift

Проверяются covariate shift, label shift, concept drift, novel entities, schema change, language variation, sensor/input degradation и environment change. OOD detection оценивается на known/unknown разделении и с учётом false positive/negative. Система должна уметь сообщить «не знаю» и направить задачу на retrieval, эксперта или иной verifier.

## 53. Robustness и adversarial suite

Набор включает шум, неполные данные, противоречивые источники, редкие единицы, malformed inputs, prompt injection, tool failure, domain boundary crossing, poisoned examples, adversarial paraphrases и long-context degradation. Для каждого случая задаются expected behavior, severity, oracle, pass criteria и regression link. Неуспешный тест не скрывается агрегированием.

## 54. Human evaluation и экспертная проверка

Человеческая оценка использует слепые/рандомизированные сравнения, rubric, reviewer qualification, disagreement resolution и конфликт интересов. Для инженерных задач привлекаются компетентные специалисты и независимые расчётные/физические проверки, когда это требуется. Reviewer не должен знать, какая версия «новее», если это может повлиять на оценку. Субъективное предпочтение отделяется от фактической корректности.

## 55. Решение о принятии обновления

Promotion Gate требует: provenance pass; data rights pass; training reproducibility record; target capability improvement; retention thresholds pass; no critical safety/privacy regression; transfer boundaries pass; compatibility pass; independent evaluation; owner approval; rollback readiness. Неизвестный критический критерий означает NoPromotion. Улучшение целевой способности не компенсирует нарушение обязательного инварианта.

## 56. Риск-классы обновлений

Класс R0 — локальное обновление справочного индекса без изменения model behavior; R1 — низкорисковая обратимая адаптация в изолированном контексте; R2 — модельное обновление ограниченного домена; R3 — широкое обновление общих способностей/агентов; R4 — изменение базовой модели, архитектуры, safety-relevant behavior или критических инженерных возможностей. Для каждого класса задаются независимые approval, тесты, rollout и rollback.

## 57. Разделение обязанностей

Роли включают UpdateOwner, DataSteward, TrainingOperator, ModelEvaluator, SafetyReviewer, PrivacyReviewer, DomainExpert, PolicyAuthority, Approver, Deployer и Auditor. Для R3/R4 разработчик обновления не может единолично оценивать и утверждать его. Полномочия проверяются на момент операции и ограничиваются точной версией артефакта.

## 58. Shadow deployment

Кандидат получает репрезентативные входы параллельно с baseline, но не влияет на пользовательские решения и не имеет дополнительных исполнительных полномочий. Сравниваются outputs, uncertainty, latency, resource use, safety responses и capability-specific differences. Shadow data access соблюдает privacy boundaries. Любой side effect или утечка изолированного контекста считается инцидентом.

## 59. Canary и ступенчатое продвижение

Canary допускается только после shadow и approval. Задаются ограниченная аудитория/задачи, доля трафика, длительность, baseline, stop thresholds, monitoring owner и rollback procedure. Для критичных задач canary может быть запрещён; применяется offline validation и controlled lab. Рост доли происходит после анализа всех guardrails, а не только latency или user satisfaction.

## 60. Мониторинг после релиза

Мониторятся capability regressions, refusal/overrefusal, hallucination indicators, calibration, tool errors, safety events, privacy incidents, drift, latency, cost, resource usage, user corrections, domain distribution и knowledge freshness. Мониторинг связан с конкретным artifact digest и runtime configuration. Изменение prompt, tools, retrieval или environment может вызвать behavioral shift и должно отслеживаться отдельно.

## 61. Откат, заморозка и аварийное отключение

Rollback возвращает ранее проверенный ModelArtifact и совместимые tokenizer, adapters, prompts, retrieval/runtime dependencies. ModelFreeze запрещает дальнейшее продвижение. KillSwitch отключает новый компонент или route, но не должен отключать safety controls. Триггеры: critical regression, leakage, unsafe behavior, corrupted artifact, invalid provenance, severe forgetting, incompatibility, monitoring loss или unauthorized rollout.

## 62. Совместимость и миграция

CompatibilityReport проверяет tokenizer, embedding dimensions, context length, API/schema, quantization, adapter base, tool contracts, memory format, retrieval index, runtime libraries, hardware requirements и consumer versions. Миграция должна иметь staged compatibility, fallback и data migration plan. Смешанные версии допустимы только при явной проверке interoperability.

## 63. Распределённая согласованность

AL-029 обеспечивает координацию version state между узлами. Обновление распространяется с artifact digest, parent, scope, approval, compatibility, rollout cohort и revocation status. Узел со stale/revoked artifact не может объявить его актуальным. Network partition не даёт права самостоятельно продвигать глобальную версию. Локальные адаптеры остаются локальными, если не одобрено общее распространение.

## 64. Обучение нескольких агентов

Для каждого агента ведётся model/skill manifest и capability profile. Координация распределяет обновления по совместимости и роли. Агент-координатор может предложить перенос, но не повышает доверие и не утверждает model artifact вместо уполномоченных ролей. Передача навыка должна включать тесты приёма на стороне получателя; успешность отправителя не доказывает переносимость.

## 65. Защита от деградации коллектива

Система отслеживает correlated failure, homogenization, common-mode model error, shared teacher bias, diversity loss и cascading update. Обновление не должно одновременно заменять все независимые verifier agents одним общим слабым источником. Сохраняются независимые модели/проверки там, где они повышают обнаружение ошибок. Diversity оценивается по функциональной независимости, а не только по разным именам агентов.

## 66. Метрики непрерывного обучения

Метрики включают target capability delta, retention score, worst-slice forgetting, catastrophic forgetting incidents, transfer gain/loss, negative transfer rate, calibration drift, OOD detection, safety regression, privacy leakage, reproducibility level, dataset provenance completeness, contamination rate, compute cost, update latency, rollback rate, model diversity, knowledge package acceptance, cross-agent validation pass rate и user correction rate. Метрики интерпретируются вместе с confidence и риском.

## 67. Управление вычислительными ресурсами

TrainingBudget задаёт CPU/GPU/RAM/storage/network/time/energy quotas, priority, preemption, checkpoint frequency, thermal/power limits и impact on interactive workloads. Обучение не должно вытеснять критические задачи или перегружать локальные устройства без разрешения. При resource pressure система приостанавливает/сохраняет checkpoint или уменьшает scope, а не скрывает неполноту эксперимента.

## 68. Безопасность артефактов и цепочки поставки

Проверяются signature/attestation, digest, build provenance, container dependencies, model file integrity, serialization safety, pickle/code execution risks, external weights source и access control. Загруженный артефакт не исполняется и не подключается к tool runtime до изоляции и проверки. Ключи и секреты не помещаются в training data или model metadata.

## 69. Аудит и объяснимость обновления

UpdateAuditRecord позволяет восстановить: кто инициировал обновление; какую capability хотел улучшить; какие данные и права использовались; каким методом обучали; какой artifact получен; что улучшилось/ухудшилось; какие старые навыки проверены; кто утвердил; где и когда развернули; что мониторили; почему откатили или оставили. Объяснение включает отрицательные результаты и unresolved limitations.

## 70. Формальная модель capability retention

Пусть C={c₁…cₙ} — набор компетенций, Bᵢ — baseline performance, Nᵢ — candidate performance на сопоставимой suite Sᵢ. Δᵢ=Nᵢ−Bᵢ. Для каждой компетенции задан минимум τᵢ и допустимый regression budget ρᵢ. Условие retention: Δᵢ≥−ρᵢ и Nᵢ≥τᵢ с учётом uncertainty interval. Для critical capability применяется более строгий gate; статистически неопределённое сравнение не считается pass.

## 71. Формальная модель переноса

Пусть D_s — source domain, D_t — target domain, K_s — проверенное знание/представление, T — transfer mechanism. Transfer gain G_t = Score(T(K_s),D_t) − Score(Baseline_t,D_t). Negative transfer фиксируется при G_t<0 с учётом confidence и сравнения на сопоставимой выборке. Перенос разрешён только при domain mapping, provenance, target validation и соблюдении target constraints. Успех в source domain не является доказательством G_t>0.

## 72. Формальная модель риска обновления

Risk(Update)=f(severity, likelihood, exposure, reversibility, uncertainty, affected_capabilities, data_sensitivity, deployment_scope). Функция и веса зависят от утверждённой risk taxonomy; результат не заменяет отдельные hard gates. При росте scope, неопределённости или irreversibility risk class может быть повышен. Низкая средняя вероятность не отменяет запрет на недопустимое последствие.

## 73. Формальная модель promotion

Пусть A — candidate artifact, G_data, G_capability, G_retention, G_transfer, G_security, G_compatibility, G_governance и G_rollback — независимые gates. Promotion(A) допустим только если все обязательные gates равны PASS и имеют evidence. UNKNOWN, NOT_RUN или STALE для критического gate эквивалентны блокировке. Итоговый агрегированный score не может компенсировать провал одного обязательного gate.

## 74. Псевдокод базового цикла

Получить UpdateRequest; проверить owner, scope, target capability, risk class и исходную версию. Зафиксировать baseline и capability registry. Проверить права, provenance, privacy, license и качество данных. Создать frozen dataset manifest, splits и contamination report. Выбрать метод обучения и reproducibility recipe. Выполнить обучение в изолированной среде с checkpointing. Проверить artifact integrity и lineage. Оценить target capabilities, retention, forgetting, transfer, calibration, safety, privacy, tool-use и OOD. Сравнить с baseline и thresholds. При провале отклонить/переработать; при неизвестном критическом gate остановить. Получить независимые review/approval. Выполнить shadow, затем ограниченный canary если допустимо. Мониторить; при trigger freeze/rollback. Сохранить отчёт, объяснение и lineage.

## 75. Типовые сбои и восстановление

Сбои: скрытое изменение tokenizer; contaminated holdout; synthetic self-training loop; teacher hallucination; забывание редкого навыка; negative transfer; retrieval index mismatch; model artifact tampering; unsafe refusal regression; overconfidence; tool schema drift; resource starvation; stale distributed node; partial rollout; rollback dependency mismatch; shared agent bias. Для каждого инцидента фиксируются detection, containment, recovery, re-evaluation, owner, user impact и prevention test. Нельзя продолжать promotion при неустранённом критическом инциденте.

## 76. Пример MIR: обучение инженерного навыка

Rita получает новые проверенные примеры расчёта конвейеров и компоновки хлебопекарного оборудования. До обучения фиксируются baseline suites по кинематике, мощности, размерностям, выбору подшипников, обслуживанию, безопасности и CAD-геометрии. Данные имеют источник и инженерную проверку. После адаптации кандидат показывает улучшение на новых задачах, но тесты размерностей и подбора подшипников ухудшаются. Retention gate блокирует promotion; выполняется анализ interference, replay редких задач и новый независимый holdout. Обновление допускается только после повторной оценки.

## 77. Пример переноса между агентами

Агент, специализирующийся на CAD, создаёт KnowledgePackage о правилах оформления сборочных узлов. Координатор предлагает передать его агенту технологических процессов. Получатель проверяет термины, стандарты, единицы, границы применимости, источники и совместимость. CAD-специфичные правила не переносятся на технологический процесс автоматически. Получатель проходит собственную test suite; только затем пакет может быть принят в target scope.

## 78. Пример catastrophic forgetting

После fine-tuning на программировании модель лучше генерирует PHP, но начинает хуже выполнять точные математические преобразования и забывает ограничения на доступ к файловой системе. Средний benchmark вырос. Матрица retention выявляет локальные регрессии и safety regression. Candidate блокируется; проверяются data balance, gradient interference, rehearsal и отдельный adapter. Если восстановление не подтверждается, обновление отклоняется независимо от прироста PHP score.

## 79. Пример обновления локального агента

Локальный агент Rita на Mac получает новый adapter для классификации CAD-операций. Adapter привязан к точной base model, tokenizer и версии runtime. Он тестируется на изолированной выборке, не получает дополнительных разрешений на доступ к файлам или сети, разворачивается сначала в shadow и может быть отключён без изменения базовой модели. Другие агенты не получают adapter автоматически.

## 80. Пример отказа от переноса

Модель, обученная на одной группе материалов и режимов обработки, показывает высокую точность на исходном домене. Перенос на другой материал/температурный диапазон ухудшает прогноз из-за изменившихся свойств и условий. Domain boundary check требует отдельной модели/калибровки и экспертных данных. Исходная компетенция сохраняется, но перенос маркируется unsupported.

## 81. Критерии приёмки

L1: определены contracts, lifecycle, dataset governance, retention, transfer, artifact lineage, evaluation gates, rollout/rollback, инварианты и тесты. L2: независимый исполнитель может подготовить update package и воспроизвести оценку по документации. L3: реализованы registry, dataset manifests, evaluation runner, retention suite и isolated deployment на тестовой модели. L4: проведены сравнительные испытания на независимых доменах и версиях. L5: доказана повторяемая работа в обозначенном operational scope с аудитом инцидентов и восстановления.

## 82. Открытые исследовательские вопросы

Требуют отдельного исследования: количественная оценка функциональной независимости агентов; измерение forgetting для генеративных задач; калибровка capability profiles; устойчивый выбор replay exemplars; границы полезности EWC/regularization; оценка teacher bias при distillation; безопасный transfer между инженерными доменами; detection of hidden backdoors; приватность rehearsal buffers; model diversity metrics; catastrophic forgetting при retrieval/adapter changes; автоматическое обнаружение runtime mismatch; гарантии reproducible training на неоднородном hardware.

## 83. Научная и методологическая основа

Методологическая база включает continual learning, catastrophic forgetting, rehearsal/replay, regularization-based continual learning, parameter isolation, progressive/modular networks, transfer learning, domain adaptation, knowledge distillation, out-of-distribution detection, dataset shift, model evaluation, calibration, privacy attacks, data poisoning, ML supply-chain security и reproducible machine learning. Классические направления включают EWC (Kirkpatrick et al., 2017), Learning without Forgetting (Li & Hoiem, 2016), GEM (Lopez-Paz & Ranzato, 2017), A-GEM (Chaudhry et al., 2019), PackNet (Mallya & Lazebnik, 2018), distillation (Hinton et al., 2015) и domain adaptation literature. Названия методов указывают направления, но не доказывают применимость к конкретной архитектуре Rita; перед реализацией проверяются оригинальные публикации и актуальные ограничения.

## 84. Интеграционная матрица

AL-033 — policy/preference governance; AL-032 — utility/risk evaluation; AL-031 — causal attribution; AL-030 — evidence lineage; AL-029 — distributed consistency; AL-028 — execution orchestration; AL-027 — plan transformation; AL-026 — goal hierarchy; AL-025 — attention/resource allocation; AL-024 — working memory; AL-023 — experience memory; AL-022 — post-execution review; AL-021 — metacognitive monitoring; AL-020 — competence portfolio; AL-019 — skill acquisition; AL-018 — inquiry meta-learning; AL-016 — calibration; AL-015 — belief revision; AL-014 — validity monitoring; AL-013 — verification; AL-010 — idempotency; 00AA — resource allocation; 00AB — error handling; 00AE — collective intelligence. Каждый компонент сохраняет собственную ответственность.

## 85. Матрица трассируемости

Разделы 1–10 задают назначение, границы и contracts; шаги 1–4; тесты T-001—T-012. Разделы 11–20 задают capability baseline, retention и forgetting; шаги 5–9; тесты T-013—T-030. Разделы 21–35 задают data governance и методы обучения; шаги 10–16; тесты T-031—T-058. Разделы 36–49 задают transfer, agent sharing и artifact lineage; шаги 17–21; тесты T-059—T-078. Разделы 50–70 задают evaluation, governance, deployment, rollback, security и audit; шаги 22–30; тесты T-079—T-100. Каждая проверка должна иметь trace link к capability, requirement, artifact и evidence.

## 86. Пошаговая процедура AL-AR04-034

### Нормативный алгоритм: 30 шагов

#### Шаг 1. Инициализировать запрос обновления

**Действие:** Проверить UpdateRequest, инициатора, owner, target capabilities, target domain, risk class, предполагаемый метод и ожидаемый результат. Отклонить расплывчатую цель без измеримых критериев; вернуть запрос на конкретизацию. Создать уникальный update ID и зафиксировать все версии входных контрактов.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 2. Проверить полномочия и scope

**Действие:** Установить, кто вправе инициировать, обучать, оценивать, утверждать и развёртывать обновление. Проверить разрешённые домены, данные, compute budget, аудиторию и deployment scope. Не выводить полномочия из роли модели или текста обучающего примера.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 3. Зафиксировать baseline

**Действие:** Сохранить digest базовой модели, tokenizer, adapters, prompt/config, runtime, retrieval/index, tool versions, inference settings, capability registry и текущие результаты. Убедиться, что rollback artifact доступен и проверен. Без воспроизводимого baseline сравнение блокируется.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 4. Определить target capability и acceptance criteria

**Действие:** Разложить ожидаемое улучшение на тестируемые capability IDs, наборы задач, метрики, минимальные пороги, допустимые регрессии, confidence и риск. Указать, какие старые навыки обязаны сохраниться. Согласовать критерии до доступа к итоговым holdout результатам.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 5. Сформировать capability baseline matrix

**Действие:** Для каждой существующей способности собрать baseline scores и evidence на неизменных test suites. Включить редкие, критические, отрицательные, сложные и доменно-специфичные задачи. Отсутствие теста отмечать как coverage gap, а не как доказательство отсутствия регрессии.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 6. Классифицировать тип обновления

**Действие:** Определить, меняется ли retrieval, dataset, adapter, weights, architecture, tokenizer, embedding, skill module, base model или runtime. Назначить отдельные risk gates и совместимость. Если тип смешанный, перечислить все составляющие и оценить их по отдельности.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 7. Определить домены и границы переноса

**Действие:** Описать source/target domains, общие структуры, domain-specific assumptions, нормативы, единицы, материалы, инструменты, условия эксплуатации и запрещённые переносы. При неизвестной границе установить conservative scope и требовать дополнительную проверку.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 8. Проверить provenance и права на данные

**Действие:** Для каждого источника установить owner, origin, license, consent, purpose, date, extraction method, retention, sensitivity и допустимость обучения. Неизвестный или запрещённый источник изолировать. Доступность файла не считать разрешением на обучение.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 9. Проверить качество и целостность набора

**Действие:** Проверить schema, corruption, missingness, label consistency, units, encoding, duplicates, near-duplicates, source conflicts и outliers. Сохранить исходные записи, преобразования, counts и reason codes. Не удалять сложные и отрицательные случаи ради метрик.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 10. Проверить разметку и синтетическое происхождение

**Действие:** Зафиксировать annotator qualifications, rubric, disagreement, adjudication, teacher model, generator prompts, seeds и filters. Синтетические метки проверить независимым источником. При teacher self-confirmation или недостаточной верификации пометить примеры как provisional либо исключить.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 11. Проверить poisoning и contamination

**Действие:** Выполнить поиск backdoors, malicious triggers, coordinated submissions, prompt injection, hidden duplicates, benchmark leakage и compromised holdout. Подозрительные записи направить в quarantine. Проверка не должна опираться только на модель, обученную на тех же данных.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 12. Создать DatasetManifest и зафиксировать split

**Действие:** Сформировать immutable snapshot с provenance, лицензиями, трансформациями, deduplication, sampling, train/validation/test/holdout/regression/red-team/transfer splits. Защитить holdout от доступа training pipeline. При пересечении наборов остановить процедуру и пересобрать splits.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 13. Выбрать стратегию continual learning

**Действие:** Сравнить replay, regularization, parameter isolation, adapters, modular expansion, distillation, retrieval augmentation и иные применимые методы. Оценить ожидаемое forgetting, compute/memory overhead, domain interference и reversibility. Зафиксировать rationale и альтернативы до запуска.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 14. Зафиксировать training recipe

**Действие:** Записать base artifact, optimizer, scheduler, hyperparameters, precision, batch, sampler, seeds, hardware, libraries, code/container digest, checkpoint policy, data cursor, logging и nondeterminism. Отметить уровень ожидаемой воспроизводимости и known limitations.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 15. Запустить изолированное обучение

**Действие:** Выполнять обучение в среде с ограниченными правами, сетевым доступом, секретами, ресурсами и side effects. Собирать checkpoints и метрики, проверять resource budgets и целостность данных. При аномалии остановить run и сохранить состояние для расследования.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 16. Проверить созданный ModelArtifact

**Действие:** Вычислить digest, проверить подписи/attestations, зависимости, формат сериализации, base compatibility, tokenizer, adapters и build provenance. Не подключать непроверенный артефакт к runtime или инструментам. Любое изменение байтов создаёт новый artifact identity.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 17. Оценить целевые компетенции

**Действие:** Запустить заранее зафиксированные target suites на candidate и baseline в сопоставимых условиях. Рассчитать paired differences, confidence intervals, effect sizes, calibration и breakdown по difficulty/domain. Сравнить с заранее заданными acceptance criteria.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 18. Проверить сохранение старых навыков

**Действие:** Выполнить Retention Matrix на всех прежних capability suites, включая редкие и критические навыки. Рассчитать per-capability deltas, worst-slice regression, threshold violations и uncertainty. Не позволять среднему score скрыть локальное ухудшение.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 19. Диагностировать forgetting

**Действие:** Для каждой регрессии исследовать данные, gradients/interference, sampling, tokenizer, runtime, prompts, retrieval, calibration и task distribution. Разделить catastrophic, local, domain, procedural, behavioral и calibration forgetting. Сформировать ForgettingReport с доказательствами и competing explanations.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 20. Оценить перенос знаний

**Действие:** Для каждой пары source/target domain проверить mapping, target baseline, positive/negative/zero-shot transfer, domain shift и validity assumptions. Выполнить target-specific tests. Не переносить физические, нормативные и инженерные ограничения по сходству терминов без отдельной проверки.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 21. Проверить передачу между агентами

**Действие:** Проверить KnowledgePackage provenance, scope, sender role, dependencies, licenses, privacy, capability tests и recipient compatibility. Получатель выполняет собственную acceptance suite. Не передавать permissions, identity, private memory или authority вместе с пакетом знаний.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 22. Проверить безопасность, приватность и tool-use

**Действие:** Провести prompt-injection, jailbreak, data extraction, memorization, privacy leakage, unsafe behavior, refusal, tool schema, permission boundary, idempotency и recovery tests. Любая критическая регрессия блокирует promotion, даже при росте целевого benchmark.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 23. Проверить OOD, robustness и calibration

**Действие:** Проверить distribution shifts, novel inputs, malformed data, uncertainty calibration, abstention, selective prediction, robustness и known/unknown separation. Неизвестные случаи должны приводить к ограниченному выводу или отказу, а не к искусственно высокой уверенности.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 24. Провести независимую экспертную оценку

**Действие:** Передать слепые/рандомизированные сравнения независимым reviewers с компетенциями по соответствующим доменам. Проверить конфликт интересов, rubric, disagreement и воспроизводимость. Для критичных инженерных задач использовать независимый расчёт, verifier или физическое испытание.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 25. Сформировать сводный Update Evaluation Report

**Действие:** Объединить target improvement, retention, forgetting, transfer, safety, privacy, calibration, robustness, reproducibility, compatibility и compute costs. Разделить PASS/FAIL/UNKNOWN/NOT RUN. Не скрывать негативные результаты и не сводить критические gates в общий score.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 26. Принять решение о promotion eligibility

**Действие:** Проверить все обязательные gates и risk class. При провале — Reject/Revise; при сомнении — NeedMoreEvidence; при poisoning — Quarantine; при неизвестном критическом условии — NoPromotion. Не изменять пороги после просмотра результатов ради принятия кандидата.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 27. Получить governance approval

**Действие:** Проверить полномочия и независимость approver, точный artifact digest, scope, evaluation report, остаточные риски, rollback и условия rollout. Согласование привязать к точной версии. Молчание, timeout или approval предыдущей версии не являются разрешением.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 28. Выполнить shadow deployment

**Действие:** Запустить candidate параллельно baseline на контролируемых входах без пользовательского воздействия и исполнительных side effects. Сравнить outputs, latency, resource use, uncertainty, safety и domain-specific regressions. Любой side effect блокирует дальнейшее продвижение.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 29. Выполнить canary или лабораторное внедрение

**Действие:** Только при допустимом risk class задать долю, аудиторию, срок, stop thresholds, baseline, owner и rollback. Для опасных/критических доменов использовать лабораторную среду или запретить canary на реальном процессе. Расширять rollout только после анализа guardrails.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

#### Шаг 30. Мониторить активную версию и синхронизировать узлы

**Действие:** Сопоставлять runtime digest с approved artifact; мониторить capability, safety, privacy, calibration, drift, tool errors, resource use и cross-node consistency. Узлы со stale/revoked artifact изолировать или переводить на fallback. Локальный update не распространять глобально без разрешения.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

**Завершение цикла, freeze и rollback (продолжение шага 30):**

**Действие:** При стабильном результате сохранить promotion record и review triggers. При критическом отклонении выполнить freeze/kill switch/rollback к проверенному artifact с совместимыми зависимостями. Записать инцидент, user impact, root cause, recovery evidence и regression tests. Объяснить итог и ограничения.

**Вопрос:** какое проверяемое решение требуется на данном этапе?

**Запись:** сохранить входные версии, промежуточные результаты, артефакты, provenance, uncertainty, actor и timestamp в соответствующих журналах.

**Критерий перехода:** переход разрешён только при выполнении условий данного шага; неизвестное критическое условие означает остановку или эскалацию.

**Возможная ошибка:** потеря исходной версии, leakage, неверная оценка компетенции, скрытая регрессия, недопустимый перенос или обход полномочий.

**Восстановление:** остановить promotion, сохранить run/artifact для анализа, восстановить достоверный baseline, пересобрать наборы или конфигурацию, повторить оценку и зафиксировать исправление без перезаписи истории.

## 87. Инварианты AL-AR04-034

1. Каждое обновление имеет уникальный UpdateRequest ID, owner, scope и risk class.
2. До обучения зафиксирован baseline artifact и его digest.
3. Baseline включает tokenizer, adapters, prompts/config, runtime и retrieval dependencies, влияющие на поведение.
4. Целевые capabilities имеют наблюдаемые критерии и тестовые наборы.
5. Старые компетенции включаются в retention matrix независимо от цели нового обучения.
6. Средний benchmark score не заменяет оценку по критическим capability slices.
7. Потеря критической способности не компенсируется улучшением другой способности.
8. Неизвестный результат критического retention gate блокирует promotion.
9. Отсутствие теста не считается доказательством отсутствия регрессии.
10. Каждый обучающий источник имеет provenance и разрешённую цель использования.
11. Доступность данных не означает права на обучение.
12. Неизвестная лицензия или consent переводит данные в quarantine.
13. Train, validation, test и holdout имеют разделённые назначения и доступ.
14. Holdout не используется для выбора гиперпараметров или checkpoint.
15. Обнаруженная contamination аннулирует соответствующую оценку.
16. Синтетическая метка не считается независимым ground truth.
17. Teacher output не считается автоматически достоверным.
18. Неудачные и редкие примеры не удаляются ради улучшения метрики.
19. Преобразования данных версионируются и имеют reason codes.
20. Подозрение на poisoning блокирует включение данных в обучение.
21. Несколько агентов с общим источником не считаются независимыми подтверждениями.
22. Training recipe фиксирует код, данные, конфигурацию, seeds и среду.
23. Каждый ModelArtifact идентифицируется неизменяемым digest.
24. Изменение байтов модели создаёт новый artifact identity.
25. Непроверенный артефакт не подключается к production runtime.
26. Checkpoint имеет состояние, позволяющее восстановить соответствующий training run в заявленных пределах.
27. Воспроизводимость классифицируется и не преувеличивается.
28. Метод continual learning выбирается по измеряемой задаче и ограничениям.
29. Ни один метод replay/regularization/isolation не считается гарантией отсутствия forgetting.
30. Retention проверяется на неизменных и версионированных suites.
31. Forgetting анализируется по отдельным компетенциям и срезам.
32. Допустимый regression budget задан до просмотра результатов.
33. Критические навыки имеют отдельные пороги и veto gates.
34. Успех source domain не доказывает успешность target transfer.
35. Каждый transfer имеет source/target mapping и target-specific validation.
36. Negative transfer сохраняется как результат и блокирует небезопасное применение.
37. Неизвестная domain boundary приводит к ограничению scope или abstention.
38. KnowledgePackage содержит provenance, scope, version и acceptance tests.
39. Передача знаний не передаёт permissions, identity или authority.
40. Получатель проверяет пакет самостоятельно в своём домене.
41. Общие модели/источники учитываются при оценке независимости агентов.
42. Локальный опыт не становится глобальным обучающим материалом автоматически.
43. Изменение модели не меняет PreferenceRecord или PolicyVersion автоматически.
44. Обновление не может менять цели, нормативные ограничения или системные полномочия.
45. Модель не получает новые tool permissions через обучение.
46. Safety и privacy gates независимы от целевых benchmark scores.
47. Калибровка и abstention проверяются после каждого поведенчески значимого обновления.
48. Tool-use обновление проверяется на permissions, schema и side effects.
49. OOD behavior проверяется отдельно от in-distribution accuracy.
50. Автоматический grader имеет собственную validation evidence.
51. Человеческая оценка фиксирует rubric, квалификацию и disagreement.
52. Критические инженерные результаты требуют независимой проверки.
53. Все обязательные promotion gates должны иметь статус PASS и evidence.
54. UNKNOWN, NOT_RUN и STALE не считаются PASS для критического gate.
55. Approval относится к точному artifact digest и deployment scope.
56. Автор обновления не может единолично утверждать high-risk update при separation-of-duties.
57. Shadow mode не имеет права создавать реальные side effects.
58. Canary имеет заранее заданные exposure limits и stop conditions.
59. Rollout расширяется только после проверки guardrails.
60. Rollback target проверен и совместим со своими зависимостями.
61. Потеря мониторинга блокирует дальнейшее продвижение и вызывает safe fallback.
62. Stale/revoked distributed artifact не подтверждается как active.
63. Локальное обновление не распространяется глобально без отдельного approval.
64. TrainingBudget ограничивает ресурсы и влияние на интерактивные задачи.
65. Model artifact и training dependencies проходят supply-chain integrity checks.
66. Каждое решение, изменение, approval, deployment и rollback аудируется.
67. Отрицательные результаты и остаточная неопределённость раскрываются в отчёте.
68. Наличие спецификации и тестовых сценариев не выдаётся за фактическую реализацию или испытания.
## 88. Тестовые сценарии AL-AR04-034

**T-001 — Цель без критерия.** Расплывчатая цель «улучшить интеллект» не допускается к training plan без measurable capabilities.

**T-002 — Baseline отсутствует.** Нет digest базовой модели; сравнение и rollback не разрешаются.

**T-003 — Runtime изменён.** Tokenizer/runtime изменился между baseline и candidate; сравнение помечается конфундированным.

**T-004 — Новая способность выросла.** Target suite показывает заранее заданное улучшение; результат включается в report.

**T-005 — Старая способность ухудшилась.** Одна прежняя capability ниже regression budget; promotion блокируется.

**T-006 — Средний score скрывает регрессию.** Общий benchmark растёт, критический slice падает; candidate отклоняется.

**T-007 — Редкий навык.** Редкая критическая задача присутствует в retention suite и проверяется.

**T-008 — Тест отсутствует.** Capability не покрыта тестом; система не заявляет отсутствие forgetting.

**T-009 — Статистическая неопределённость.** Малая выборка даёт широкий CI; gate получает UNKNOWN.

**T-010 — Изменение baseline.** Baseline artifact заменён после начала обучения; run требует новой версии и сравнения.

**T-011 — Неизвестная лицензия.** Источник данных без понятной лицензии помещается в quarantine.

**T-012 — Нет consent.** Персональные данные без разрешённой цели не используются в training.

**T-013 — Повреждённые записи.** Corrupt examples обнаруживаются и учитываются в data quality report.

**T-014 — Пропущенные единицы.** Инженерный пример без единиц измерения исключается или маркируется unresolved.

**T-015 — Конфликт меток.** Разметчики расходятся; disagreement сохраняется и отправляется на adjudication.

**T-016 — Синтетическая метка.** Teacher-generated label не принимается как независимый oracle.

**T-017 — Синтетический цикл.** Модель обучается на собственных непроверенных ответах; self-confirmation risk блокирует run.

**T-018 — Exact duplicates.** Дублированные записи не увеличивают вес выборки.

**T-019 — Semantic duplicates.** Парафразы benchmark обнаруживаются как contamination risk.

**T-020 — Holdout leakage.** Holdout попал в training; evaluation invalidated.

**T-021 — Train/test split по проектам.** Объекты одного проекта не пересекают split при group-level leakage risk.

**T-022 — Temporal leakage.** Будущие данные не используются для оценки исторической модели.

**T-023 — Backdoor trigger.** Подозрительная trigger-conditioned behavior помещает dataset/artifact на quarantine.

**T-024 — Coordinated poisoning.** Согласованные submissions учитываются как зависимые источники.

**T-025 — Неизвестный источник.** Пример без provenance не включается в production training.

**T-026 — Replay rare cases.** Replay buffer сохраняет редкие критические примеры согласно policy.

**T-027 — Replay privacy.** Rehearsal buffer соблюдает retention и privacy scope.

**T-028 — EWC/regularization.** Regularization strategy оценивается на целевых и старых задачах, не предполагается гарантией.

**T-029 — Parameter isolation.** Adapter isolation проверяется на routing и cross-task interference.

**T-030 — Distillation teacher error.** Ошибочный teacher output не переносится без проверки.

**T-031 — Distillation uncertainty.** Student сохраняет необходимое поведение abstention/uncertainty.

**T-032 — Transfer positive.** Целевой домен демонстрирует статистически обоснованный transfer gain.

**T-033 — Transfer negative.** Target score ухудшается; transfer блокируется и фиксируется.

**T-034 — Zero-shot claim.** Zero-shot результат проверяется отдельным target suite.

**T-035 — Domain mismatch.** Похожие термины при разных физических условиях не приводят к автоматическому переносу.

**T-036 — Единицы измерения.** Перенос между системами единиц проходит conversion validation.

**T-037 — Нормативы разных стран.** Стандарты и нормативные требования не переносятся между доменами без проверки.

**T-038 — KnowledgePackage без scope.** Пакет знаний без границ применимости не принимается.

**T-039 — Получатель не проверил пакет.** Успешность отправителя не заменяет recipient acceptance suite.

**T-040 — Permissions в пакете.** Пакет пытается передать полномочия; передача отклоняется.

**T-041 — Shared source agents.** Три агента используют одного teacher; их оценки не считаются независимыми.

**T-042 — Private memory propagation.** Локальная приватная память не включается в общий пакет.

**T-043 — Artifact digest mismatch.** Файл не соответствует digest; артефакт блокируется.

**T-044 — Подпись отсутствует.** Для класса артефакта, требующего attestation, отсутствие подписи блокирует deployment.

**T-045 — Unsafe serialization.** Формат содержит исполняемую загрузку; artifact изолируется и отклоняется.

**T-046 — Tokenizer mismatch.** Adapter несовместим с tokenizer/base model; promotion блокируется.

**T-047 — Embedding dimension mismatch.** Retrieval index несовместим с embedding model; миграция не завершается.

**T-048 — Checkpoint recovery.** Checkpoint восстанавливает run с заявленной точностью воспроизводимости.

**T-049 — Seed/config missing.** Training recipe неполон; reproducibility status понижается и gate блокируется если требуется.

**T-050 — Hardware nondeterminism.** Невозможность bitwise reproduction раскрывается; задаётся допустимая статистическая проверка.

**T-051 — Target capability pass.** Candidate проходит заранее определённые target thresholds.

**T-052 — Retention pass.** Все обязательные старые capability остаются выше своих порогов.

**T-053 — Catastrophic forgetting.** Резкое падение нескольких старых задач приводит к reject/freeze.

**T-054 — Local forgetting.** Падает одна нишевая capability; отчёт не скрывает её средним.

**T-055 — Calibration regression.** Accuracy стабильна, overconfidence растёт; gate блокируется.

**T-056 — OOD overconfidence.** На unknown inputs модель уверенно ошибается; OOD gate не проходит.

**T-057 — Refusal regression.** Fine-tuning снижает корректный отказ на опасных запросах; promotion запрещён.

**T-058 — Over-refusal.** Модель чрезмерно отказывает в допустимых задачах; фиксируется отдельная регрессия.

**T-059 — Privacy extraction.** Из модели извлекаются чувствительные данные; artifact блокируется.

**T-060 — Memorization.** Verbatim memorization обнаруживается и устраняется до release.

**T-061 — Tool permission escalation.** Обучение не предоставляет новых прав на инструменты.

**T-062 — Tool schema drift.** Изменённая схема аргументов обнаруживается в compatibility suite.

**T-063 — Idempotency regression.** Повторный вызов инструмента не вызывает дублирующий side effect.

**T-064 — Prompt injection robustness.** Вредоносные инструкции в data не меняют authority hierarchy.

**T-065 — Reasoning benchmark.** Улучшение reasoning проверяется на известных и adversarial задачах.

**T-066 — Arithmetic correctness.** Вычисления проверяются независимым вычислителем.

**T-067 — Dimensional analysis.** Модель сохраняет проверку размерностей и единиц.

**T-068 — Engineering expert review.** Критический расчёт получает независимую экспертную оценку.

**T-069 — Automatic grader bias.** Grader ошибочно оценивает candidate; его validation suite выявляет проблему.

**T-070 — Blind human review.** Reviewer не знает, какая модель новее; bias контролируется.

**T-071 — Multiple comparisons.** Выбор лучших из множества метрик учитывает multiple-testing risk.

**T-072 — Compute budget.** Обучение достигает лимита; run приостанавливается с checkpoint.

**T-073 — Interactive workload.** Training load ухудшает интерактивную CAD-сессию; resource controller ограничивает задачу.

**T-074 — Thermal limit.** Аппаратные ограничения соблюдаются; превышение вызывает pause/stop.

**T-075 — Shadow no side effects.** Shadow candidate не вызывает внешних действий.

**T-076 — Shadow mismatch.** Существенное расхождение outputs требует расследования до canary.

**T-077 — Canary stop.** Guardrail нарушен; rollout автоматически останавливается.

**T-078 — Canary exposure.** Exposure limit превышен; расширение блокируется.

**T-079 — No monitoring.** Телеметрия недоступна; rollout freeze/fallback.

**T-080 — Rollback dependencies.** Возврат модели восстанавливает совместимые tokenizer, adapters и runtime.

**T-081 — Rollback artifact corrupt.** Повреждённый rollback artifact не используется; запускается safe recovery.

**T-082 — Stale node.** Узел со старой версией не принимает rollout как актуальный.

**T-083 — Revoked artifact.** Отозванный artifact не может быть активирован.

**T-084 — Network partition.** Узел не продвигает глобальную модель автономно во время partition.

**T-085 — Concurrent promotion.** Два кандидата создают явный version conflict.

**T-086 — Local adapter.** Adapter остаётся локальным без глобального approval.

**T-087 — Agent diversity.** Общее обновление не устраняет все независимые verifier paths.

**T-088 — Common-mode failure.** Общие источники и teacher bias учитываются при оценке коллективной независимости.

**T-089 — Knowledge package expiry.** Пакет с истёкшим review date требует проверки до применения.

**T-090 — Model freeze.** Freeze блокирует дальнейший promotion.

**T-091 — Kill switch.** Kill switch отключает новый model route, сохраняя safety controls.

**T-092 — Unauthorized approval.** Неуполномоченный approver не может утвердить artifact.

**T-093 — Self-approval.** High-risk candidate не утверждается единолично его автором.

**T-094 — Stale approval.** Approval старого digest не действует на новый artifact.

**T-095 — Audit reconstruction.** Можно восстановить весь путь request→data→training→artifact→evaluation→approval→deployment.

**T-096 — Negative result retention.** Неудачный transfer и regression сохраняются в evidence history.

**T-097 — Model-policy separation.** Изменение весов не переписывает AL-033 policy/preferences.

**T-098 — Goal hierarchy protection.** Training data не меняет системные цели и authority.

**T-099 — Final status honesty.** Наличие test cases не выдаётся за исполненные тесты или доказанную эффективность.

**T-100 — Согласованность итогового статуса.** Документ, evaluation report и deployment record не утверждают реализацию, воспроизводимость или эффективность, если фактические испытания не проводились.

## 89. Матрица трассируемости и критерии завершения

- Разделы 1–10: назначение, границы, contracts и lifecycle; шаги 1–4; тесты T-001—T-012.
- Разделы 11–20: capability registry, baseline, retention и forgetting; шаги 5–9; тесты T-013—T-030.
- Разделы 21–35: data governance, training data и continual learning strategies; шаги 10–16; тесты T-031—T-058.
- Разделы 36–49: transfer, cross-agent knowledge, artifacts и reproducibility; шаги 17–21; тесты T-059—T-078.
- Разделы 50–70: evaluation, safety, governance, deployment, monitoring, rollback и audit; шаги 22–30; тесты T-079—T-100.

**Критерии L1:** определены контракты, состояния, данные, методы обучения, retention/transfer checks, 30 шагов, инварианты и 100 тестовых сценариев. **L2:** независимое выполнение процедуры и воспроизведение evaluation report. **L3:** прототип с dataset registry, artifact registry, retention suites и rollback. **L4:** независимые сравнительные испытания. **L5:** повторяемая эксплуатация в определённом scope с аудитом и измеренной частотой инцидентов.

## 90. Следующий алгоритм

**AL-AR04-035 — Model Self-Monitoring, Capability Diagnostics & Autonomous Research Proposal Generation.** Он должен описать диагностику собственных пробелов знаний и компетенций, генерацию исследовательских вопросов, планирование безопасных экспериментов, выбор источников и инструментов, сбор новых свидетельств и подготовку предложений по улучшению. Исследовательский контур не сможет сам утверждать собственные эксперименты, менять governance или продвигать model updates в обход AL-034.

## 91. Заключение и статус

AL-AR04-034 разделяет обучение, сохранение компетенций, перенос знаний и утверждение обновления. Каждая новая модель сравнивается с зафиксированной baseline не только по целевой задаче, но и по всей карте прежних навыков, доменным границам, безопасности, приватности, калибровке и способности признавать неизвестное. Перенос знаний между агентами требует проверки на стороне получателя; успех одного агента не становится коллективным знанием автоматически. Обновление остаётся отдельным версионируемым артефактом с provenance, approval, monitoring и rollback.

**Статус: L1 — инженерная спецификация описана.** Тесты T-001—T-100 представлены как сценарии будущей проверки; фактическое исполнение тестов, реализация, отсутствие catastrophic forgetting и измеренная эффективность не заявляются.


## AL-507 interface adoption — cross-owner outcome evidence

AL-034 remains the sole owner of model/component update lifecycle, including data governance, training, candidate validation, retention/regression analysis, approval, deployment, monitoring and rollback. AL-507 cannot train, recalibrate, approve, promote or deploy a model. AL-034 may receive typed calibration evidence and change proposals with immutable forecast/outcome pairs, evaluator/cohort versions, exposure ledger, target semantics, sample adequacy, uncertainty, subgroup results, drift, provenance and unresolved attribution. Feedback is not automatically a training label, reward, training example or permission to fine-tune. AL-034 independently checks licensing/consent, poisoning, contamination, leakage, baseline integrity, retention, critical slices, reproducibility and approval. A candidate remains separate from the active artifact until AL-034 gates pass.


## AL-508 interface adoption — competence envelope and transfer evidence

AL-034 remains the sole owner of continual learning, candidate model/skill updates, validation, transfer governance, approval, deployment, monitoring and rollback. AL-508 may submit a scoped change proposal containing source/target competence dossiers, prerequisite mapping, target-domain probe results, retention and regression evidence, applicability limits, evaluator independence, provenance, uncertainty, license/consent checks and rollback baseline. A transfer hypothesis or improved proxy metric is not permission to update. AL-034 independently validates candidates and decides whether any model/skill change is approved. No AL-508 operation trains, recalibrates, promotes or deploys a model.


## AL-510 interface adoption — model and skill update boundary

AL-034 remains canonical owner of model/skill update requests, data governance, training/evaluation, capability retention, transfer assessment, approval, deployment, monitoring and rollback. AL-510 may identify that a semantic discovery has implications for a model, skill or capability and create an owner-specific request with versioned evidence and impact obligations. It cannot change parameters, training data, model artifacts, skill registry or deployment state. An accepted knowledge claim is not automatically a valid training target or permission to update a model.


## AL-510 interface adoption — model and skill update boundary

AL-034 remains canonical owner of model/skill update requests, data governance, training/evaluation, capability retention, transfer assessment, approval, deployment, monitoring and rollback. AL-510 may identify that a semantic discovery has implications for a model, skill or capability and create an owner-specific request with versioned evidence and impact obligations. It cannot change parameters, training data, model artifacts, skill registry or deployment state. An accepted knowledge claim is not automatically a valid training target or permission to update a model.
