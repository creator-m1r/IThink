# AL-AR04-319 — Scientific Hypothesis Generation, Experimental Design and Active Evidence Acquisition

**Статус:** L1 — архитектурная спецификация и проектные тестовые сценарии.  
**Версия:** 1.0  
**Область:** генерация научных гипотез, поиск пробелов знаний, предсказания, различение конкурирующих моделей, оптимальный экспериментальный дизайн, активное получение доказательств, воспроизводимость и управление исследовательским циклом.

## 1. Назначение

AL319 формализует цикл перехода от неизвестного или противоречивого состояния знаний к проверяемым гипотезам, различающим экспериментам и воспроизводимым свидетельствам. Модуль должен не просто предлагать возможные объяснения, а проектировать процесс, который способен показать, какая гипотеза выдерживает проверку, какая противоречит данным, а какая остаётся неразличимой при доступных измерениях.

Генерация гипотез, проверка гипотез и принятие знания — разные операции. AL319 формирует и исследует кандидатов; AL311 управляет epistemic status и belief revision; AL318 оценивает причинные последствия вмешательств; AL299 строит объяснения; AL300 контролирует качество рассуждения. AL319 не присваивает утверждению VERIFIED только потому, что его породила исследовательская процедура.

## 2. Основной исследовательский цикл

[
Q ightarrow G ightarrow H ightarrow P ightarrow D ightarrow E ightarrow A ightarrow R ightarrow V
]

где Q — исследовательский вопрос; G — карта пробелов знаний; H — конкурирующие гипотезы; P — выведенные предсказания; D — дизайн эксперимента; E — получение свидетельств; A — анализ; R — репликация/robustness; V — независимая оценка валидности.

Переходы не являются необратимой линейной лестницей. Новое свидетельство может вернуть исследование к уточнению вопроса, пересмотру модели, изменению измерительного метода или признанию неидентифицируемости. Все версии и причины переходов сохраняются.

## 3. Типизированная гипотеза

Минимальная гипотеза должна включать:
- устойчивый идентификатор и версию;
- формулировку и операциональную интерпретацию;
- целевую систему/популяцию и validity envelope;
- переменные, отношения и предполагаемый механизм либо явную отметку, что механизм пока неизвестен;
- исходные наблюдения и научные основания;
- предпосылки, вспомогательные гипотезы и ограничения;
- конкурирующие гипотезы;
- выводимые предсказания;
- условия, которые ослабят или опровергнут гипотезу;
- требуемые измерения и экспериментальные условия;
- текущий статус и историю изменений.

Гипотеза может быть полезной даже если впоследствии отвергнута. Её ценность как исследовательского кандидата не равна истинности.

## 4. Генерация гипотез и научная новизна

Кандидаты могут возникать из аномалий, противоречий, повторяющихся паттернов, причинных графов, механизмов, аналогий, математических ограничений, знаний из разных областей и результатов поиска по научной литературе. Машинное обнаружение паттерна — генератор вопроса, не подтверждение механизма.

Проверка новизны должна учитывать синонимы, разные уровни абстракции, эквивалентные формализации, предшествующие публикации, отрицательные результаты, correction/retraction notices и известные ограничения. Если полнота поиска неизвестна, корректный статус — NOVELTY_UNDETERMINED, а не NOVEL.

Конкурирующие объяснения сохраняются раздельно. Нельзя объединять логически несовместимые гипотезы в одну формулировку ради удобства или искусственного консенсуса.

## 5. Предсказания и фальсифицируемость

Предсказание должно выводиться из версии гипотезы, модели и набора предпосылок. Оно содержит измеряемую величину, направление/диапазон/распределение, условия, временной горизонт, измерительный канал и неопределённость. Если количественная вероятность не обоснована моделью, система не выдумывает числовую уверенность.

До confirmatory data access предсказание фиксируется в append-only PredictionLedger. Позднее изменение гипотезы создаёт новую версию; первоначальное предсказание не переписывается. Фальсифицирующее наблюдение может зависеть от вспомогательных предпосылок и качества измерения, поэтому система должна различать: гипотеза противоречит данным; тест невалиден; измерение неинформативно; результат не различает модели.

## 6. Экспериментальный дизайн

Дизайн начинается с определения исследовательской цели: оценить параметр, проверить механизм, различить модели, проверить прогноз, оценить причинный эффект, измерить переносимость или определить границы применимости. Эти цели требуют разных критериев качества.

Эксперимент задаёт единицу наблюдения и единицу рандомизации, population, eligibility, факторы, уровни, контрольные условия, исходы, измерительные каналы, калибровку, план выборки, повторности, блокирование, рандомизацию, ослепление, обработку пропусков, исключения, stopping rules и анализ.

Технические повторности измерения не становятся независимыми экспериментальными единицами. Повторное считывание одного объекта не заменяет независимую выборку объектов. При кластеризации, повторных измерениях, carryover, interference и batch effects дизайн должен учитывать зависимость наблюдений.

## 7. Оптимальный дизайн и ценность информации

Кандидатные дизайны сравниваются по ожидаемой информации, способности различить конкурирующие модели, точности целевой величины, идентифицируемости параметров, стоимости, времени, безопасности, доступности измерений и устойчивости к nuisance uncertainty.

В байесовском варианте expected information gain зависит от prior, likelihood, candidate design и выбранной величины интереса. Goal-oriented design может быть предпочтительнее оптимизации информации о параметрах, когда конечная цель — прогноз конкретного outcome. Информационная выгода не равна автоматически практической ценности: дорогой или рискованный эксперимент может быть неприемлем даже при высокой ожидаемой информации.

При ограниченных вычислительных ресурсах допустимы приближённые оценки, surrogate models, multifidelity и sequential design, но approximation error и область применимости должны быть явными.

## 8. Мощность, выборка и неопределённость

Планирование выборки учитывает ожидаемый эффект, дисперсию, структуру зависимости, потери, measurement error, множественные сравнения и неопределённость самих проектных параметров. Одна точечная оценка statistical power не является гарантией: неопределённость исходных эффектов и дисперсий должна анализироваться сценарно.

Нужно различать precision, power, probability of success, expected information, minimum detectable effect и decision-relevant precision. Нельзя подбирать размер выборки после просмотра исходов так, чтобы получить желаемое заключение.

## 9. Последовательные и адаптивные эксперименты

Адаптивный дизайн меняет распределение последующих наблюдений в ответ на предыдущие результаты. Это может повышать эффективность, но делает наивные estimators и стандартные интервалы некорректными в некоторых режимах. Поэтому заранее задаются правила адаптации, рандомизации, interim looks, alpha-spending либо Bayesian decision rules, stopping boundaries и процедуры анализа, валидные для выбранного адаптивного дизайна.

Exploration/exploitation trade-off нельзя сводить к одному reward: важно сохранять статистическую информативность, оценку эффектов и защиту участников/объектов. Adaptive allocation не должно незаметно лишать контрольную группу необходимых наблюдений или ухудшать безопасность.

## 10. Измерения, данные и воспроизводимость

Каждое измерение имеет operational definition, инструмент, единицы, калибровку, разрешение, точность, precision, traceability, временную метку, environmental conditions и uncertainty budget. Процессные вариации, sampling noise, sensor noise, calibration uncertainty, data-processing error и model discrepancy не объединяются в один неразличимый остаток.

Raw data неизменяемы и отделены от derived datasets. Для каждого преобразования сохраняются код/версия, параметры, автор/процесс, дата, исходный hash и результат. Исключения, missingness, invalid runs и protocol deviations фиксируются и анализируются, а не скрываются.

Воспроизводимость требует точного описания того, что повторяется: вычисление на тех же данных, повторный сбор, повторение протокола, независимая репликация, перенос в другую лабораторию/устройство/популяцию — разные уровни.

## 11. Негативные, нулевые и неожиданные результаты

Нулевой результат не автоматически доказывает отсутствие эффекта. Он может отражать недостаточную точность, слабый дизайн, плохое измерение, нарушение протокола, неверную модель, малый эффект или отсутствие эффекта в заданном scope. Аналогично статистически заметный результат не доказывает механизм и не гарантирует воспроизводимость.

Неожиданные результаты запускают диагностику: качество данных, прибор, калибровка, протокол, скрытые переменные, альтернативный механизм, model discrepancy, множественный поиск и publication/selection bias. Неудобные наблюдения не удаляются ради согласованности с гипотезой.

## 12. Процедуры AL319.01–AL319.50

### AL319.01 — Register research question and uncertainty

**Назначение:** Convert an unresolved question into a scoped research contract: domain, system/population, target phenomenon, decision relevance, known constraints, time horizon and explicit unknowns.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Convert an unresolved question into a scoped research contract: domain, system/population, target phenomenon, decision relevance, known constraints, time horizon and explicit unknowns.

### AL319.02 — Map the evidence landscape

**Назначение:** Retrieve relevant claims, observations, models, reviews, datasets, replications, corrections and retractions; preserve source provenance and retrieval coverage.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Retrieve relevant claims, observations, models, reviews, datasets, replications, corrections and retractions; preserve source provenance and retrieval coverage.

### AL319.03 — Identify knowledge gaps

**Назначение:** Compare the current evidence graph with the question contract; classify gaps as missing observation, missing mechanism, conflicting evidence, weak measurement, scope gap or formal non-identifiability.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Compare the current evidence graph with the question contract; classify gaps as missing observation, missing mechanism, conflicting evidence, weak measurement, scope gap or formal non-identifiability.

### AL319.04 — Generate candidate hypotheses

**Назначение:** Generate multiple explicit, mutually distinguishable candidate explanations from observations, theory, analogies and knowledge-graph patterns; label machine-generated proposals as candidates.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Generate multiple explicit, mutually distinguishable candidate explanations from observations, theory, analogies and knowledge-graph patterns; label machine-generated proposals as candidates.

### AL319.05 — Normalize hypothesis structure

**Назначение:** Represent each candidate as entities, variables, relations, mechanism, scope, boundary conditions, predicted observations and assumptions.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Represent each candidate as entities, variables, relations, mechanism, scope, boundary conditions, predicted observations and assumptions.

### AL319.06 — Check novelty and prior art

**Назначение:** Search the internal knowledge base and relevant literature for equivalent, overlapping, contradicted or previously rejected hypotheses; do not equate retrieval failure with novelty.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Search the internal knowledge base and relevant literature for equivalent, overlapping, contradicted or previously rejected hypotheses; do not equate retrieval failure with novelty.

### AL319.07 — Construct hypothesis families

**Назначение:** Group hypotheses by shared mechanisms, nested assumptions and alternative structures; preserve incompatible models rather than averaging them into one narrative.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Group hypotheses by shared mechanisms, nested assumptions and alternative structures; preserve incompatible models rather than averaging them into one narrative.

### AL319.08 — Derive testable predictions

**Назначение:** Derive observable consequences, expected direction/range, conditions, timing and measurement requirements from each hypothesis.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Derive observable consequences, expected direction/range, conditions, timing and measurement requirements from each hypothesis.

### AL319.09 — Specify falsification conditions

**Назначение:** Define observations or outcomes that would count against each hypothesis, including boundary cases and tests that distinguish it from alternatives.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Define observations or outcomes that would count against each hypothesis, including boundary cases and tests that distinguish it from alternatives.

### AL319.10 — Build a prediction ledger

**Назначение:** Freeze timestamped, versioned predictions before data acquisition; record probability/range only where a justified model supports it and preserve the original forecast.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Freeze timestamped, versioned predictions before data acquisition; record probability/range only where a justified model supports it and preserve the original forecast.

### AL319.11 — Separate exploratory and confirmatory tracks

**Назначение:** Mark discovery, exploration, model selection, pilot, confirmation and replication stages; prevent exploratory findings from being retroactively represented as preregistered.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Mark discovery, exploration, model selection, pilot, confirmation and replication stages; prevent exploratory findings from being retroactively represented as preregistered.

### AL319.12 — Register assumptions and auxiliary hypotheses

**Назначение:** List background theories, calibration assumptions, boundary conditions, instrument models, sample assumptions and dependencies needed for each prediction.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** List background theories, calibration assumptions, boundary conditions, instrument models, sample assumptions and dependencies needed for each prediction.

### AL319.13 — Construct discriminating experiment candidates

**Назначение:** Generate experiment designs whose predicted outcome distributions differ across competing hypotheses, not merely designs that are easy to run.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Generate experiment designs whose predicted outcome distributions differ across competing hypotheses, not merely designs that are easy to run.

### AL319.14 — Define experimental unit and population

**Назначение:** Specify unit of randomization/measurement, sampling frame, eligibility, clustering, repeated measures and target population or system.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Specify unit of randomization/measurement, sampling frame, eligibility, clustering, repeated measures and target population or system.

### AL319.15 — Select factors and treatment levels

**Назначение:** Identify controllable factors, levels, combinations, nuisance variables and prohibited ranges; distinguish manipulated factors from observed covariates.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Identify controllable factors, levels, combinations, nuisance variables and prohibited ranges; distinguish manipulated factors from observed covariates.

### AL319.16 — Select outcomes and measurement channels

**Назначение:** Define primary, secondary and safety outcomes, operational definitions, measurement instruments, units, calibration and detection limits.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Define primary, secondary and safety outcomes, operational definitions, measurement instruments, units, calibration and detection limits.

### AL319.17 — Design controls and baselines

**Назначение:** Select negative, positive, sham, reference, blank, baseline or comparator conditions appropriate to the mechanism and domain.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Select negative, positive, sham, reference, blank, baseline or comparator conditions appropriate to the mechanism and domain.

### AL319.18 — Choose randomization and allocation

**Назначение:** Specify randomization unit, allocation procedure, blocking, stratification, concealment and seed/procedure provenance when randomization is valid and ethical.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Specify randomization unit, allocation procedure, blocking, stratification, concealment and seed/procedure provenance when randomization is valid and ethical.

### AL319.19 — Plan blinding and observer control

**Назначение:** Specify participant, operator, assessor and analyst blinding where feasible; document unavoidable unblinding and bias mitigation.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Specify participant, operator, assessor and analyst blinding where feasible; document unavoidable unblinding and bias mitigation.

### AL319.20 — Determine replication and sample structure

**Назначение:** Plan independent experimental units, repeated observations, technical replicates, biological/physical replicates and nested dependencies without pseudoreplication.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Plan independent experimental units, repeated observations, technical replicates, biological/physical replicates and nested dependencies without pseudoreplication.

### AL319.21 — Assess sample size and information adequacy

**Назначение:** Estimate precision, detectable effects, expected information and resource requirements under uncertainty; avoid treating a single power number as a guarantee.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Estimate precision, detectable effects, expected information and resource requirements under uncertainty; avoid treating a single power number as a guarantee.

### AL319.22 — Evaluate measurement validity

**Назначение:** Assess construct validity, calibration, resolution, accuracy, precision, drift, repeatability, reproducibility, traceability and measurement-system uncertainty.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Assess construct validity, calibration, resolution, accuracy, precision, drift, repeatability, reproducibility, traceability and measurement-system uncertainty.

### AL319.23 — Design pilot experiments

**Назначение:** Use limited pilots to test feasibility, instrument operation, protocol clarity, variance structure, safety and data pipeline; do not treat pilot effect estimates as definitive confirmation.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Use limited pilots to test feasibility, instrument operation, protocol clarity, variance structure, safety and data pipeline; do not treat pilot effect estimates as definitive confirmation.

### AL319.24 — Select optimal experimental design

**Назначение:** Compare candidate designs using expected information gain, goal-oriented information, model discrimination, parameter identifiability, prediction relevance and cost.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Compare candidate designs using expected information gain, goal-oriented information, model discrimination, parameter identifiability, prediction relevance and cost.

### AL319.25 — Quantify expected information gain

**Назначение:** Calculate or approximate expected reduction in uncertainty under explicit prior, likelihood, candidate design and utility of information; expose approximation error.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Calculate or approximate expected reduction in uncertainty under explicit prior, likelihood, candidate design and utility of information; expose approximation error.

### AL319.26 — Design for model discrimination

**Назначение:** Choose conditions maximizing separation of predicted outcome distributions among competing models; test robustness to nuisance parameters and prior choices.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Choose conditions maximizing separation of predicted outcome distributions among competing models; test robustness to nuisance parameters and prior choices.

### AL319.27 — Account for nuisance parameters

**Назначение:** Represent uncertain calibration, environmental, batch, operator and instrument parameters; prevent nuisance uncertainty from being silently fixed.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Represent uncertain calibration, environmental, batch, operator and instrument parameters; prevent nuisance uncertainty from being silently fixed.

### AL319.28 — Model experimental noise

**Назначение:** Separate process variability, sampling variability, instrument noise, environmental disturbance, model discrepancy and data-processing error.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Separate process variability, sampling variability, instrument noise, environmental disturbance, model discrepancy and data-processing error.

### AL319.29 — Plan confounder control and causal validity

**Назначение:** Specify randomization, blocking, matching, adjustment or design restrictions; identify interference, carryover, contamination and time trends.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Specify randomization, blocking, matching, adjustment or design restrictions; identify interference, carryover, contamination and time trends.

### AL319.30 — Plan sequential and adaptive experiments

**Назначение:** Define allowed interim looks, adaptation rules, alpha/error control or Bayesian decision criteria, stopping boundaries and inference valid under adaptation.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Define allowed interim looks, adaptation rules, alpha/error control or Bayesian decision criteria, stopping boundaries and inference valid under adaptation.

### AL319.31 — Set stopping and continuation rules

**Назначение:** Predefine benefit, futility, harm, precision, information and operational stopping conditions; define who may authorize deviations.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Predefine benefit, futility, harm, precision, information and operational stopping conditions; define who may authorize deviations.

### AL319.32 — Plan safety, ethics and reversibility

**Назначение:** Assess hazards, permissions, human/animal/environmental protections, containment, reversibility, emergency stop and independent review before execution.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Assess hazards, permissions, human/animal/environmental protections, containment, reversibility, emergency stop and independent review before execution.

### AL319.33 — Create preregistration and analysis plan

**Назначение:** Freeze hypotheses, primary outcomes, estimands, exclusion rules, sample plan, model families, stopping rules and analysis code/version before confirmatory observation.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Freeze hypotheses, primary outcomes, estimands, exclusion rules, sample plan, model families, stopping rules and analysis code/version before confirmatory observation.

### AL319.34 — Define data quality and exclusion rules

**Назначение:** Predefine missingness, sensor faults, protocol deviations, outliers, exclusions, censoring, invalid runs and adjudication procedures.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Predefine missingness, sensor faults, protocol deviations, outliers, exclusions, censoring, invalid runs and adjudication procedures.

### AL319.35 — Establish data lineage and chain of custody

**Назначение:** Record raw-data identity, timestamps, instrument, operator, calibration, environment, protocol, transformations, access, storage and integrity checks.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Record raw-data identity, timestamps, instrument, operator, calibration, environment, protocol, transformations, access, storage and integrity checks.

### AL319.36 — Execute authorized experiment protocol

**Назначение:** Coordinate only within explicitly granted scope; distinguish protocol design from permission; record actual deviations and never infer authorization from a recommendation.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Coordinate only within explicitly granted scope; distinguish protocol design from permission; record actual deviations and never infer authorization from a recommendation.

### AL319.37 — Monitor protocol fidelity and deviations

**Назначение:** Track planned versus actual conditions, treatment dose, sequence, timing, instrument state, operator actions, contamination and deviations.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Track planned versus actual conditions, treatment dose, sequence, timing, instrument state, operator actions, contamination and deviations.

### AL319.38 — Analyze observations against frozen predictions

**Назначение:** Apply the preregistered analysis, report all primary outcomes and deviations, and compare results with predictions without rewriting the prediction ledger.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Apply the preregistered analysis, report all primary outcomes and deviations, and compare results with predictions without rewriting the prediction ledger.

### AL319.39 — Evaluate evidence against each hypothesis

**Назначение:** Classify evidence as supports, contradicts, qualifies, does not address or cannot evaluate; account for likelihood, design quality and dependence.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Classify evidence as supports, contradicts, qualifies, does not address or cannot evaluate; account for likelihood, design quality and dependence.

### AL319.40 — Compare competing models

**Назначение:** Compare predictive adequacy, calibration, parsimony, mechanism constraints, out-of-sample performance and sensitivity; do not reduce all criteria to one score.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Compare predictive adequacy, calibration, parsimony, mechanism constraints, out-of-sample performance and sensitivity; do not reduce all criteria to one score.

### AL319.41 — Diagnose unexpected and negative results

**Назначение:** Investigate failed predictions, null findings, anomalies, instrument faults, protocol deviations, model discrepancy and publication/selection effects without discarding inconvenient data.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Investigate failed predictions, null findings, anomalies, instrument faults, protocol deviations, model discrepancy and publication/selection effects without discarding inconvenient data.

### AL319.42 — Update hypothesis status

**Назначение:** Move candidates through proposed, testable, under-test, supported-in-scope, contradicted-in-scope, unresolved, superseded or withdrawn states with evidence and version history.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Move candidates through proposed, testable, under-test, supported-in-scope, contradicted-in-scope, unresolved, superseded or withdrawn states with evidence and version history.

### AL319.43 — Replicate with independent design or source

**Назначение:** Plan direct, conceptual, instrument, laboratory, dataset or methodologically independent replication; describe which dimensions are and are not independent.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Plan direct, conceptual, instrument, laboratory, dataset or methodologically independent replication; describe which dimensions are and are not independent.

### AL319.44 — Perform robustness and sensitivity analysis

**Назначение:** Vary reasonable preprocessing, model assumptions, nuisance parameters, priors, exclusion decisions and environmental conditions; disclose specification dependence.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Vary reasonable preprocessing, model assumptions, nuisance parameters, priors, exclusion decisions and environmental conditions; disclose specification dependence.

### AL319.45 — Assess generalization and domain boundaries

**Назначение:** Test whether findings transfer across populations, devices, materials, environments, scales and operating regimes; preserve validity envelopes and unsupported regions.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Test whether findings transfer across populations, devices, materials, environments, scales and operating regimes; preserve validity envelopes and unsupported regions.

### AL319.46 — Acquire evidence actively

**Назначение:** Select the next observation, data source, sensor placement or experiment by expected decision-relevant information, feasibility, cost, risk and current uncertainty.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Select the next observation, data source, sensor placement or experiment by expected decision-relevant information, feasibility, cost, risk and current uncertainty.

### AL319.47 — Manage research portfolio and resource budget

**Назначение:** Allocate CPU, memory, laboratory time, materials, instrument availability and human review across competing questions; reserve resources for replication and falsification.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Allocate CPU, memory, laboratory time, materials, instrument availability and human review across competing questions; reserve resources for replication and falsification.

### AL319.48 — Preserve negative and inconclusive evidence

**Назначение:** Store null, failed, ambiguous and non-reproducible outcomes with equal lineage and visibility; distinguish absence of evidence from evidence of absence.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Store null, failed, ambiguous and non-reproducible outcomes with equal lineage and visibility; distinguish absence of evidence from evidence of absence.

### AL319.49 — Produce scientific evidence dossier

**Назначение:** Assemble research question, hypothesis versions, prior art, predictions, protocols, raw-data lineage, analysis, deviations, replications, limitations and reviewer decisions.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Assemble research question, hypothesis versions, prior art, predictions, protocols, raw-data lineage, analysis, deviations, replications, limitations and reviewer decisions.

### AL319.50 — Explain findings and propose next tests

**Назначение:** Produce a bounded explanation, list unresolved alternatives and propose the next most discriminating experiment with expected information and cost rationale.  
**Вход:** research question, evidence snapshot, hypothesis/model candidates, domain constraints, available measurement channels, resource and safety envelope.  
**Алгоритм:** (1) validate research scope and unknown; (2) retrieve evidence and map its coverage; (3) generate or normalize candidate hypotheses; (4) derive distinct predictions and falsification conditions; (5) freeze prediction and analysis versions before confirmatory data access; (6) generate candidate designs and compare information/discrimination/cost/risk; (7) validate measurement, sampling, controls, randomization and protocol; (8) obtain required review and authorization before execution; (9) analyze all registered outcomes and deviations; (10) preserve negative/inconclusive results, replication needs and provenance; (11) update candidate status through independent review.  
**Результат:** versioned hypothesis and prediction set, experiment design, evidence acquisition plan, analysis/replication record or explicit NOT_TESTABLE/NOT_EVALUABLE outcome.  
**Ошибки:** SCOPE_UNDEFINED, EVIDENCE_COVERAGE_UNKNOWN, NOVELTY_UNDETERMINED, PREDICTION_NOT_DERIVABLE, NON_DISCRIMINATING_DESIGN, MEASUREMENT_INVALID, SAMPLE_STRUCTURE_INVALID, ADAPTIVE_INFERENCE_UNSAFE, AUTHORIZATION_REQUIRED, RESOURCE_LIMIT_EXCEEDED.  
**Критерий завершения:** hypothesis and experiment are auditable, predictions are frozen where required, and no design recommendation is mistaken for execution permission.

**Специфические условия:** Produce a bounded explanation, list unresolved alternatives and propose the next most discriminating experiment with expected information and cost rationale.

## 13. Архитектурные инварианты INV319-01–INV319-55

- **INV319-01:** Every research task has an explicit scope, target phenomenon and unresolved question.
- **INV319-02:** Evidence retrieval records coverage and does not infer novelty from search failure.
- **INV319-03:** Machine-generated hypotheses remain candidates until evaluated.
- **INV319-04:** Multiple competing hypotheses are preserved when evidence does not distinguish them.
- **INV319-05:** Every hypothesis has explicit variables, relations, mechanism or descriptive status, scope and assumptions.
- **INV319-06:** Novelty claims require prior-art search and remain qualified by search coverage.
- **INV319-07:** Predictions are derived from stated assumptions and model versions.
- **INV319-08:** Predictions are frozen before confirmatory outcomes are inspected.
- **INV319-09:** Exploratory and confirmatory analyses remain distinguishable in all records.
- **INV319-10:** Falsification conditions are stated before result interpretation.
- **INV319-11:** Absence of falsification is not proof of truth.
- **INV319-12:** An experiment is selected for its ability to distinguish hypotheses or answer a defined research question.
- **INV319-13:** Expected information gain is conditional on prior, likelihood, model and design assumptions.
- **INV319-14:** Information gain about a parameter is not automatically information gain about a decision-relevant outcome.
- **INV319-15:** Approximate information calculations disclose estimator and numerical error.
- **INV319-16:** Experimental units and sampling units are not conflated.
- **INV319-17:** Technical replicates are not counted as independent experimental units.
- **INV319-18:** Control conditions have explicit causal or measurement rationale.
- **INV319-19:** Randomization is not claimed unless allocation was actually randomized.
- **INV319-20:** Blinding limitations and deviations are documented.
- **INV319-21:** Sample-size planning represents uncertainty in effect size and variance.
- **INV319-22:** Power calculations are not treated as guarantees of successful inference.
- **INV319-23:** Measurement validity and calibration are prerequisites for interpreting instrument output.
- **INV319-24:** Pilot studies are not silently promoted to confirmatory evidence.
- **INV319-25:** Nuisance parameters and environmental conditions are represented explicitly.
- **INV319-26:** Noise, measurement error and model discrepancy remain distinct.
- **INV319-27:** Sequential adaptation uses inference procedures valid for the adaptation design.
- **INV319-28:** Interim analysis and stopping rules are predeclared for confirmatory experiments.
- **INV319-29:** Safety and ethics approval precede any experiment requiring them.
- **INV319-30:** Designing an experiment does not authorize its execution.
- **INV319-31:** Preregistration is versioned and immutable after confirmatory data access.
- **INV319-32:** Exclusion and missing-data rules are explicit and auditable.
- **INV319-33:** Raw observations are preserved separately from transformed datasets.
- **INV319-34:** Protocol deviations are never silently erased.
- **INV319-35:** Analysis reports include all registered primary outcomes and disclose deviations.
- **INV319-36:** Evidence classification distinguishes support, contradiction, qualification and non-evaluation.
- **INV319-37:** Model comparison is not collapsed into unsupported universal ranking.
- **INV319-38:** Negative results remain retrievable and cannot be deleted because they disfavor a hypothesis.
- **INV319-39:** Replication independence accounts for shared samples, instruments, laboratories, operators and analysis pipelines.
- **INV319-40:** Robustness checks disclose the range of tested specifications.
- **INV319-41:** Generalization is bounded by tested populations and operating conditions.
- **INV319-42:** Active evidence acquisition respects cost, safety, permissions and resource limits.
- **INV319-43:** Resource allocation cannot remove required replication or safety review.
- **INV319-44:** Evidence provenance survives hypothesis revision and model replacement.
- **INV319-45:** Contradictory evidence is preserved and represented explicitly.
- **INV319-46:** Research status does not automatically alter accepted knowledge in AL311.
- **INV319-47:** Scientific conclusions do not authorize external or physical actions.
- **INV319-48:** Human review is required for high-risk, irreversible or regulated experiments.
- **INV319-49:** Model-generated explanations are not treated as observations.
- **INV319-50:** Uncertainty and inconclusive outcomes remain explicit.
- **INV319-51:** Research portfolios preserve abandoned and superseded hypotheses with reasons.
- **INV319-52:** CPU-first execution must preserve deterministic provenance and reproducibility where feasible.
- **INV319-53:** Scientific source claims are checked for corrections, retractions and version changes.
- **INV319-54:** Experiment results do not retroactively change the frozen prediction record.
- **INV319-55:** Only independently reviewed evidence may advance a hypothesis to validated-in-scope status.

## 14. Проектные тестовые сценарии T319-01–T319-52

### T319-01 — Research request without target phenomenon is returned for clarification.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Research request without target phenomenon is returned for clarification. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-02 — Literature search with low coverage cannot label hypothesis novel.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Literature search with low coverage cannot label hypothesis novel. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-03 — Two incompatible hypotheses remain separate candidates.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Two incompatible hypotheses remain separate candidates. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-04 — Candidate with no operational variables is marked not yet testable.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Candidate with no operational variables is marked not yet testable. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-05 — Prediction cannot be generated without traceable assumptions.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Prediction cannot be generated without traceable assumptions. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-06 — Changing prediction after outcome access creates a new exploratory version.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Changing prediction after outcome access creates a new exploratory version. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-07 — Exploratory result cannot be labelled preregistered confirmation.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Exploratory result cannot be labelled preregistered confirmation. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-08 — Falsification condition is required for testable status.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Falsification condition is required for testable status. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-09 — Experiment whose outcome distributions are identical across models is not discriminating.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Experiment whose outcome distributions are identical across models is not discriminating. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-10 — Prior-art hit links an equivalent earlier hypothesis.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Prior-art hit links an equivalent earlier hypothesis. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-11 — Evidence graph gap is classified as missing measurement versus conflicting evidence.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Evidence graph gap is classified as missing measurement versus conflicting evidence. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-12 — Knowledge-graph link prediction is labelled candidate generation, not discovery proof.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Knowledge-graph link prediction is labelled candidate generation, not discovery proof. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-13 — Experimental unit and sampling unit mismatch is detected.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Experimental unit and sampling unit mismatch is detected. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-14 — Technical replicates do not inflate independent sample count.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Technical replicates do not inflate independent sample count. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-15 — Control condition without rationale is flagged.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Control condition without rationale is flagged. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-16 — Randomization claim without allocation record is rejected.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Randomization claim without allocation record is rejected. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-17 — Blinding failure is captured as protocol deviation.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Blinding failure is captured as protocol deviation. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-18 — Power calculation with uncertain effect-size input returns sensitivity range.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Power calculation with uncertain effect-size input returns sensitivity range. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-19 — Measurement calibration outside validity period blocks confirmatory interpretation.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Measurement calibration outside validity period blocks confirmatory interpretation. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-20 — Pilot result is kept separate from confirmatory result.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Pilot result is kept separate from confirmatory result. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-21 — Expected information gain calculation records prior and likelihood assumptions.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Expected information gain calculation records prior and likelihood assumptions. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-22 — Goal-oriented information criterion selects outcome-relevant design over parameter-only design where appropriate.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Goal-oriented information criterion selects outcome-relevant design over parameter-only design where appropriate. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-23 — Nuisance uncertainty materially changes design ranking and is reported.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Nuisance uncertainty materially changes design ranking and is reported. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-24 — Model discrimination test distinguishes candidate mechanisms under selected condition.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Model discrimination test distinguishes candidate mechanisms under selected condition. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-25 — Sensor noise and process variability are reported separately.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Sensor noise and process variability are reported separately. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-26 — Adaptive sampling uses valid sequential inference procedure.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Adaptive sampling uses valid sequential inference procedure. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-27 — Unregistered interim look triggers analysis-plan deviation.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Unregistered interim look triggers analysis-plan deviation. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-28 — Stopping boundary crossing creates authorized stop recommendation, not automatic external action.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Stopping boundary crossing creates authorized stop recommendation, not automatic external action. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-29 — Safety review absence blocks execution readiness.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Safety review absence blocks execution readiness. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-30 — Preregistration timestamp precedes confirmatory data access.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Preregistration timestamp precedes confirmatory data access. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-31 — Outlier exclusion not in plan is disclosed and sensitivity-tested.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Outlier exclusion not in plan is disclosed and sensitivity-tested. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-32 — Raw data hash remains unchanged after preprocessing.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Raw data hash remains unchanged after preprocessing. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-33 — Protocol deviation remains in immutable experiment log.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Protocol deviation remains in immutable experiment log. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-34 — All registered primary outcomes appear in final analysis dossier.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** All registered primary outcomes appear in final analysis dossier. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-35 — Null result is classified without equating it to no effect.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Null result is classified without equating it to no effect. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-36 — Competing models receive separate evidence updates.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Competing models receive separate evidence updates. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-37 — Unexpected result triggers anomaly diagnosis rather than automatic data deletion.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Unexpected result triggers anomaly diagnosis rather than automatic data deletion. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-38 — Replication using same cohort is not described as fully independent.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Replication using same cohort is not described as fully independent. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-39 — Alternative preprocessing changes conclusion and robustness report captures it.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Alternative preprocessing changes conclusion and robustness report captures it. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-40 — Target device outside tested operating envelope is marked unsupported.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Target device outside tested operating envelope is marked unsupported. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-41 — Evidence acquisition proposal exceeds budget and is reprioritized transparently.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Evidence acquisition proposal exceeds budget and is reprioritized transparently. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-42 — Research portfolio reserves resources for independent replication.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Research portfolio reserves resources for independent replication. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-43 — Superseded hypothesis retains lineage and reason for supersession.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Superseded hypothesis retains lineage and reason for supersession. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-44 — Correction or retraction of cited source propagates review alert to dependent hypotheses.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Correction or retraction of cited source propagates review alert to dependent hypotheses. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-45 — Contradictory observations remain queryable after belief revision.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Contradictory observations remain queryable after belief revision. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-46 — AL311 accepted claim is not overwritten by an unreviewed AL319 candidate.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** AL311 accepted claim is not overwritten by an unreviewed AL319 candidate. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-47 — Experiment plan does not create authorization grant.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Experiment plan does not create authorization grant. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-48 — High-risk intervention requires human and domain safety review.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** High-risk intervention requires human and domain safety review. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-49 — Generated explanation is traced to data and model rather than treated as evidence.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Generated explanation is traced to data and model rather than treated as evidence. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-50 — Unknown and inconclusive statuses survive reporting and export.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Unknown and inconclusive statuses survive reporting and export. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-51 — Reproduction package contains protocol, code/version, data lineage and environment.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Reproduction package contains protocol, code/version, data lineage and environment. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T319-52 — Final hypothesis promotion requires independent evidence review.

**Подготовка:** зафиксировать исследовательский вопрос, evidence snapshot, версии гипотез и моделей, design candidate, protocol, analysis plan, resource/safety constraints и provenance.  
**Действие:** выполнить применимые проектные процедуры на синтетических, архивных или специально разрешённых данных; сохранить prediction ledger, design rationale, diagnostics и audit trail.  
**Ожидаемый результат:** Final hypothesis promotion requires independent evidence review. Результат включает границы валидности и статус независимой проверки.  
**Негативный контроль:** изменить prior, nuisance parameter, sampling structure, measurement uncertainty или протокол; система должна показать зависимость вывода и не переписать исходную регистрацию.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

## 15. Проектные типы данных

Определено 128 типов данных в 6 семействах.

### 15.1. Research Questions, Knowledge Gaps and Hypotheses

- **ResearchQuestion:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ResearchScope:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TargetPhenomenon:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **KnowledgeGap:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **GapType:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PriorArtQuery:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SearchCoverage:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SearchResult:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HypothesisCandidate:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HypothesisFamily:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HypothesisVersion:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HypothesisRelation:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MechanismProposal:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **VariableDefinition:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OperationalVariable:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConstructDefinition:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **BoundaryCondition:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AssumptionRecord:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AuxiliaryHypothesis:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **NoveltyAssessment:** типизированная сущность семейства «Research Questions, Knowledge Gaps and Hypotheses» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 15.2. Predictions, Models and Scientific Reasoning

- **PredictionRecord:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PredictionVersion:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PredictionLedger:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PredictionTarget:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PredictedDistribution:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PredictedRange:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **FalsificationCriterion:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DiscriminatingPrediction:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelCandidate:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelFamily:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelAssumption:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelDependency:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelDiscrepancy:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelComparison:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HypothesisStatus:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HypothesisTransition:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EvidenceExpectation:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **Counterexample:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CandidateExplanation:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TheoryReference:** типизированная сущность семейства «Predictions, Models and Scientific Reasoning» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 15.3. Experimental Design and Measurement

- **ExperimentDesign:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExperimentCandidate:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExperimentalUnit:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SamplingUnit:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RandomizationUnit:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **FactorDefinition:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **FactorLevel:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TreatmentCondition:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ControlCondition:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **BaselineCondition:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OutcomeDefinition:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PrimaryOutcome:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SecondaryOutcome:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SafetyOutcome:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MeasurementChannel:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InstrumentDefinition:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CalibrationRecord:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MeasurementUncertainty:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **NoiseModel:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **NuisanceParameter:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReplicationStructure:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SamplePlan:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SampleSizeAnalysis:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PowerSensitivity:** типизированная сущность семейства «Experimental Design and Measurement» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 15.4. Protocol, Execution and Data Integrity

- **ProtocolVersion:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreregistrationRecord:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AnalysisPlan:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AnalysisPlanDeviation:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **BlindingPlan:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AllocationPlan:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RandomizationRecord:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PilotRecord:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExecutionAuthorization:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExperimentRun:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RunDeviation:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ProtocolFidelity:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SafetyReview:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EthicsReview:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **StopRule:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ChainOfCustody:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RawDataRecord:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DataHash:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DataTransformation:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DatasetVersion:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MissingnessRecord:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExclusionRecord:** типизированная сущность семейства «Protocol, Execution and Data Integrity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 15.5. Information Acquisition, Analysis and Validation

- **InformationGainEstimate:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExpectedInformationValue:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **GoalOrientedDesign:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelDiscriminationScore:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DesignUtility:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DesignCost:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ResourceBudget:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ActiveAcquisitionPlan:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SensorPlacementPlan:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SequentialDesign:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterimAnalysis:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SequentialInferenceRule:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **StoppingDecision:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EvidenceAssessment:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EvidenceClassification:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RobustnessAnalysis:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SensitivityAnalysis:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReplicationPlan:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReplicationRecord:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **IndependenceAssessment:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **GeneralizationEnvelope:** типизированная сущность семейства «Information Acquisition, Analysis and Validation» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 15.6. Governance, Provenance and Research Lifecycle

- **ResearchPortfolio:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ResearchPriority:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReviewDecision:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReviewerIdentity:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EvidenceDossier:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ResearchLineage:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SourceVersion:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CorrectionNotice:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RetractionNotice:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **NegativeResultRecord:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InconclusiveResultRecord:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PublicationBiasRisk:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HypothesisPromotionRecord:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **KnowledgeTransferProposal:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DomainValidationRecord:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReproducibilityPackage:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExperimentAuditRecord:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HumanApprovalRecord:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SafetyCase:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ResearchCheckpoint:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ResearchStatus:** типизированная сущность семейства «Governance, Provenance and Research Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

## 16. Научные и методологические основания

1. Huan, X., Jagalur, J. & Marzouk, Y. (2024). *Optimal experimental design: Formulations and computations*. Acta Numerica. Систематический обзор классических и современных формулировок optimal experimental design, вычислительных методов и задач получения информативных данных для моделей. https://doi.org/10.1017/S0962492924000063
2. Ludwig, J. & Mullainathan, S. (2024). *Machine Learning as a Tool for Hypothesis Generation*. The Quarterly Journal of Economics 139(2), 751–827. DOI: 10.1093/qje/qjad055. Предлагает систематический способ использовать ML для генерации интерпретируемых гипотез из высокоразмерных данных; подчёркивает самостоятельную роль этапа hypothesis generation, но не делает паттерны ML доказательством причинного механизма. https://doi.org/10.1093/qje/qjad055
3. Simchi-Levi, D. & Wang, C. (2024 online; 2025 issue). *Multi-armed Bandit Experimental Design: Online Decision-Making and Adaptive Inference*. Management Science 71(6), 4828–4846. DOI: 10.1287/mnsc.2023.00492. Формализует trade-off между эффективностью адаптивного сбора и статистической мощностью оценки treatment effects; полезно для разделения allocation policy и корректного inference. https://doi.org/10.1287/mnsc.2023.00492
4. Pek, J., Pitt, M. A. & Wegener, D. T. (2024). *Uncertainty limits the use of power analysis*. Journal of Experimental Psychology: General 153(4), 1139–1151. DOI: 10.1037/xge0001273. Показывает, что неопределённость оценок effect size и population effect может делать точечные power/sample-size расчёты вводящими в заблуждение. https://doi.org/10.1037/xge0001273
5. Bartuska, A., Espath, L. & Tempone, R. (2025). *Laplace-based strategies for Bayesian optimal experimental design with nuisance uncertainty*. Statistics and Computing 35, 12. DOI: 10.1007/s11222-024-10544-z. Исследует вычисление Bayesian expected information gain при наличии nuisance uncertainty; поддерживает явное моделирование неопределённых параметров, не являющихся непосредственной целью исследования. https://doi.org/10.1007/s11222-024-10544-z
6. Dong, J. et al. (2025). *Variational Bayesian optimal experimental design with normalizing flows*. Computer Methods in Applied Mechanics and Engineering. DOI: 10.1016/j.cma.2024.117457. Рассматривает вариационные приближения expected information gain при вычислительно дорогих likelihood/model evaluations; приближение требует контроля качества и ошибок. https://doi.org/10.1016/j.cma.2024.117457
7. d’Aquin, M. (2025). *On the role of knowledge graphs in AI-based scientific discovery*. Journal of Web Semantics 84, 100854. DOI: 10.1016/j.websem.2024.100854. Анализирует роль knowledge graphs в AI-assisted scientific discovery; поддерживает структурированное связывание сущностей и знаний, но не отменяет ручную проверку и научную валидацию гипотез. https://doi.org/10.1016/j.websem.2024.100854
8. Simkus, A., Coolen-Maturi, T., Coolen, F. P. & Bendtsen, C. (2025). *Statistical Perspectives on Reproducibility: Definitions and Challenges*. Journal of Statistical Theory and Practice 19, 40. DOI: 10.1007/s42519-025-00459-x. Разграничивает типы воспроизводимости и связывает проблемы воспроизводимости с публикационным смещением, документацией и статистическими методами. https://doi.org/10.1007/s42519-025-00459-x
9. Bate, S. T., Stanford, S. C. & Page, L. (2025). *A three-stage strategy for conducting an experimental investigation: A recommendation to improve the reproducibility of reported conclusions*. Journal of Psychopharmacology 39(4). DOI: 10.1177/02698811251319453. Разделяет pilot, hypothesis-generating и hypothesis-confirming stages, подчёркивая разные цели и дизайн каждого этапа. https://doi.org/10.1177/02698811251319453
10. Akujuobi, U. et al. (2024). *Link prediction for hypothesis generation: an active curriculum learning infused temporal graph-based approach*. Artificial Intelligence Review 57, 244. DOI: 10.1007/s10462-024-10885-1. Рассматривает генерацию candidate hypotheses через temporal knowledge graphs и link prediction; предсказание связи остаётся гипотезой для дальнейшей проверки. https://doi.org/10.1007/s10462-024-10885-1
11. Zhong, S. et al. (2025). *Goal-Oriented Bayesian Optimal Experimental Design for Nonlinear Models Using Markov Chain Monte Carlo*. SIAM Journal on Scientific Computing. DOI: 10.1137/24M1649344. Показывает отличие информации о параметрах от информации о конечных quantities of interest и формализует goal-oriented design. https://doi.org/10.1137/24M1649344
12. Coffman, L. C. & Dreber, A. (2025). *Running replicable experiments*. Handbook of Experimental Methodology. DOI: 10.1016/bs.hbem.2025.09.010. Рассматривает пилотирование, preregistration, pre-analysis plans, sample planning, replication packages и проведение репликаций. https://doi.org/10.1016/bs.hbem.2025.09.010

### 16.1 Ограничения научного переноса

- ML и knowledge graph методы могут генерировать кандидаты и обнаруживать паттерны, но не превращают статистическую структуру в причинное объяснение.
- Expected information gain зависит от prior, likelihood, design space, model adequacy и выбранной цели; результат не является объективной универсальной мерой ценности эксперимента.
- Surrogate models и вариационные приближения требуют проверки ошибки, особенно в редких режимах и около границ допустимой области.
- Adaptive experiments меняют механизм отбора данных; inference должен учитывать эту адаптацию.
- Power analysis не устраняет неопределённость проектных параметров и не гарантирует воспроизводимый результат.
- Pilot, exploratory, confirmatory и replication stages имеют разные доказательные функции.
- Научные источники обосновывают проектные требования, но не доказывают реализацию AL319 или способность IThink самостоятельно проводить валидную науку.

## 17. Интеграции

- AL311 предоставляет claims, evidence, contradictions, provenance, source status и belief revision; AL319 возвращает hypothesis candidates и evidence assessments, не переписывая accepted knowledge напрямую.
- AL312–314 обеспечивают retrieval, consolidation и transfer; найденная аналогия или link prediction становится candidate, а не подтверждённым законом.
- AL299 формирует объяснения; AL300 отслеживает качество рассуждения и неопределённость; AL301–304 дают world models, dynamics, mechanisms и simulation context.
- AL318 задаёт causal estimands и последствия вмешательств; AL319 выбирает исследования, способные различить causal models и проверить предпосылки.
- AL315 предоставляет формальную математику и proof checking; AL316 — resource-aware optimization; AL317 — decision utility/risk; их результаты могут ограничивать design, но не заменяют научное свидетельство.
- AL310 регистрирует outcome feedback; экспериментальные observations поступают с provenance и не становятся автоматически независимой репликацией.
- AL306/307 обеспечивают integrity, recovery, lineage и reproducible checkpoints.

## 18. Governance и безопасность

Проектирование эксперимента не означает разрешение на выполнение. Перед реальным экспериментом необходимы соответствующие полномочия, safety/ethics review, проверка оборудования и среды, квалификация оператора, containment, stop rules, emergency response и rollback/compensation plan. В медицинских, биологических, химических, промышленных и иных высокорисковых областях требуется отдельный предметный протокол и уполномоченный надзор.

AL319 не может самостоятельно запускать физические воздействия, менять параметры промышленного оборудования, проводить эксперименты над людьми/животными, расходовать средства или публиковать утверждения от имени исследователя без соответствующего разрешения. В случае неполной информации или риска необратимого ущерба корректный результат — abstention/escalation.

## 19. План зрелости

- **L1:** настоящая спецификация, процедуры, инварианты, проектные тесты, типы данных и научные основания.
- **L2:** canonical hypothesis/prediction registry, source coverage map, experiment protocol schema и immutable preregistration ledger.
- **L3:** candidate design generator, measurement/quality registry, deterministic analysis pipeline и provenance capture.
- **L4:** expected-information/discrimination engine, adaptive design with valid inference, reproducibility and replication management.
- **L5:** independently validated research-support system with domain safety governance and audited experimental workflows.

Переход уровня требует реализации, code review, выполненных тестов, benchmark, независимой научной проверки, domain-specific safety approval и rollback plan. Текущий документ не заявляет runtime implementation или выполненные тесты.

## 20. Сводная инвентаризация

- Процедуры: 50 (AL319.01–AL319.50).
- Архитектурные инварианты: 55 (INV319-01–INV319-55).
- Проектные тестовые сценарии: 52 (T319-01–T319-52).
- Проектные типы данных: 128 в 6 семействах.
- Статус L1; runtime, выполнение тестов, экспериментальная валидация и независимая репликация IThink не заявляются.
