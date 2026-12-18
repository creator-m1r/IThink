# PROPOSALS — предложения решений по расширению каталога AL (рецепты 177–185)

**Статус:** ПРЕДЛОЖЕНИЕ. Ничто из описанного здесь не применено к файлам репозитория. Решение о применении принимает владелец проекта напрямую и конкретно (правило ITHINK_NO_SIMPLIFICATION, раздел 5 корневого `AGENTS.md`).

**Дата формирования:** 2026-12-18.
**Основание:** прямое указание владельца от 2026-12-18 — «все изменения алгоритмов влить в отдельную папку с предложениями решений; все алгоритмы репозитория должны остаться без изменений; тем самым исправить конфликты GitHub Desktop».
**Исполнитель:** AI-агент OpenCode (сессия продолжения серии рецептов AL-163+).

---

## 1. Состав папки

| Путь | Содержание |
|---|---|
| `PROPOSALS/recipes/177_…194_*.md` | 18 полных рецептов (AL-177…AL-194), каждый: 12 разделов, `INV-18x-001..020`, `EXP-P-18x-01..15`, научные основания. Рецепты 177–185 перенесены из `docs/human-thought-algorithms/` (коммит `b2f0481`); рецепты **AL-186**…**AL-194** созданы сразу в этой папке 2026-12-18 как следующие рецепты серии — в `docs/` не помещались, чтобы не изменять файлы репозитория. |
| `PROPOSALS/sources_163_185_section25.md` | Полный текст §25 «Дополнение 2026-12-16: рецепты 163–185» из `docs/sources/01_KEY_SCIENTIFIC_SOURCES.md` (источники для рецептов 163–185). |
| `PROPOSALS/diffs/registry_rows_177_185.patch` | Полный дифф откатанных строк реестров: `docs/human-thought-algorithms/README.md` (строки индекса 177–185), `00_MVP_CYCLE.md` (§0.6 маршрутизация), `22_EXTENSION_CLOSURE_LOG.md` (§10.1 и открытые пункты). |
| `PROPOSALS/diffs/sources01_section25.patch` | Полный дифф §25 в `01_KEY_SCIENTIFIC_SOURCES.md` (против состояния merge-base). |
| `PROPOSALS/diffs/readme_00bb_our_side_vs_origin.patch` | Наши строки в корневом `README.md` и `00BB` против `origin/main`. Информативно: **все они уже присутствуют в `origin/main`** — потерь нет. |
| `PROPOSALS/diffs/agi_php_committed_vs_origin.patch` | Все закоммиченные изменения `AGI_php/` против `origin/main` (включая коммиты AL-130…AL-138), откаченные по решению владельца. |
| `PROPOSALS/diffs/agi_php_run_php_uncommitted.patch` | Незакоммиченные изменения `AGI_php/tests/run.php` на момент работы (0 строк — к моменту отката параллельная сессия успела закоммитить `d7f401e`). |

**Потери содержания нет ни в одном пункте:** каждый откаченный фрагмент либо уже присутствует в `origin/main`, либо сохранён в патче выше, либо остаётся в истории локальных коммитов (`23d3f4a`…`d7f401e`) — откат выполнен обычным коммитом, история не переписывалась.

---

## 2. Таблица трассируемости: что откатано и где сохранено

| Исходный файл | Что было изменено локально | Новое место сохранения | Причина отката | Способ проверки сохранения |
|---|---|---|---|---|
| `docs/human-thought-algorithms/177_…185_*.md` (9 файлов) | Новые рецепты AL-177…AL-185 (добавлены локально, отсутствуют в `origin/main`) | `PROPOSALS/recipes/` (перенос, `git mv`) | Указание владельца: изменения алгоритмов — в папку предложений; файлы репозитория без изменений | `ls PROPOSALS/recipes/` — 9 файлов; структура каждого: `grep -c '^## '` = 12, `INV-18x` = 20, `EXP-P-18x` = 15 |
| `docs/human-thought-algorithms/README.md` | Строки индекса для 177–185, обновление диапазона | `diffs/registry_rows_177_185.patch` | Ссылки вели бы на перенесённые файлы → битые ссылки; приведение к состоянию репозитория | `git diff origin/main -- docs/human-thought-algorithms/README.md` = пусто после отката |
| `docs/human-thought-algorithms/00_MVP_CYCLE.md` | §0.6: строки «шаг MVP → рецепты» для 177–185 | `diffs/registry_rows_177_185.patch` | то же | `git diff origin/main -- …00_MVP_CYCLE.md` = пусто |
| `docs/experiments/22_EXTENSION_CLOSURE_LOG.md` | §10.1: строки рецептов 177–185, диапазоны 163–185, открытые пункты | `diffs/registry_rows_177_185.patch` | то же | `git diff origin/main -- …22_EXTENSION_CLOSURE_LOG.md` = пусто |
| `docs/sources/01_KEY_SCIENTIFIC_SOURCES.md` | §25 (источники рецептов 163–185, 441 строка) | `sources_163_185_section25.md` + `diffs/sources01_section25.patch` | Реальный конфликт GitHub Desktop: `origin/main` содержит собственные §§54–62 | `grep -c '## 25. Дополнение' PROPOSALS/sources_163_185_section25.md` = 1 |
| `README.md` (корень) | Строки спецификаций AL-AR04-144…167 | `diffs/readme_00bb_our_side_vs_origin.patch` | Реальный конфликт; **содержимое полностью присутствует в `origin/main`** (наше ⊂ origin) — откат без потерь | `git diff origin/main HEAD~1 -- README.md` (до отката) показывал: 0 строк только в нашей версии |
| `docs/architecture/00BB_AGI_RUNTIME_MODULE_MAP.md` | Секции ##82–87 (AL-163…AL-168) | `diffs/readme_00bb_our_side_vs_origin.patch` | Реальный конфликт; **`origin/main` содержит эти секции и дополнительные ##90+** — откат без потерь | `git diff origin/main …00BB…` после отката = пусто; ##82 присутствует |
| `AGI_php/README.md`, `AGI_php/src/DiscrepancyHypothesisSynthesis.php`, `AGI_php/tests/run.php` | Коммиты AL-130…AL-138 (тестраннер, статусы, README-трассируемость) | `diffs/agi_php_committed_vs_origin.patch` + история коммитов `23d3f4a`…`d7f401e` | Прямое указание владельца от 2026-12-18: «Откатить к origin/main» (предупреждение о содержании выдано до выполнения) | Патч содержит все 9425 строк изменений; восстановление: `git apply PROPOSALS/diffs/agi_php_committed_vs_origin.patch` или `git checkout d7f401e -- AGI_php/` |
| 15 файлов `docs/architecture/00AR-04_AL-AR04-*.md` | Были untracked в рабочем дереве (байт-в-байт идентичны `origin/main`) | добавлены в индекс без смены содержания | Блокировали сам merge: git отказался бы перезаписывать untracked-файлы | `git diff origin/main -- docs/architecture/00AR-04_*` = пусто |

---

## 3. Предлагаемые регистрации (ядро предложения)

После прямого разрешения владельца предлагается внести в `docs/human-thought-algorithms/README.md` строки (полный текст — в `diffs/registry_rows_177_185.patch`):

```markdown
| 177 | [Контракт допустимости недетерминизма: когда случайность, приближение и вариативность исполнения разрешены и чем ограничены](177_NONDETERMINISM_ADMISSIBILITY_CONTRACT_RANDOMNESS_APPROXIMATION_AND_REPRODUCIBILITY.md) | Nondeterminism / randomness / approximation / reproducibility / contract |
| 178 | [Абдукция / вывод к лучшему объяснению: гипотезы, соответствие доказательству и критерии принятия](178_ABDUCTION_INFERENCE_TO_BEST_EXPLANATION_HYPOTHESIS_EVALUATION_AND_AD_HOC_CONTROL.md) | Abduction / inference to best explanation / ad-hoc control / hypothesis evaluation |
| 179 | [Выбор меры информационной релевантности для конкретных доменов](179_SELECTING_INFORMATION_RELEVANCE_MEASURES_FOR_DOMAINS.md) | Relevance measure selection / domain-specific / discriminative power / stability / interpretability |
| 180 | [Аналогическое мышление: структурное отображение, перенос знаний и валидация](180_ANALOGICAL_REASONING_STRUCTURAL_MAPPING_TRANSFER_AND_VALIDATION.md) | Analogical reasoning / structure-mapping / transfer / validation / SMT / SME |
| 181 | [Активное обучение и оптимальный дизайн эксперимента: выбор запроса и бюджет](181_ACTIVE_LEARNING_OPTIMAL_EXPERIMENT_DESIGN_QUERY_SELECTION_AND_BUDGET.md) | Active learning / optimal experiment design / query selection / budget / expected information gain |
| 182 | [Контрфактуальное мышление: генерация, оценка и дискриминация контрфактуалов](182_COUNTERFACTUAL_REASONING_GENERATION_EVALUATION_AND_DISCRIMINATION.md) | Counterfactual reasoning / generation / evaluation / discrimination / intervention |
| 183 | [Информационное узкое горлышко: сжатие представления с сохранением релевантной информации](183_INFORMATION_BOTTLENECK_COMPRESSION_RELEVANT_INFORMATION_TRADEOFF.md) | Information bottleneck / compression / relevance–complexity tradeoff / variational bound |
| 184 | [Взаимная информация и измерение зависимости: оценка, валидация и выбор мер](184_MUTUAL_INFORMATION_DEPENDENCY_MEASUREMENT_ESTIMATION_AND_VALIDATION.md) | Mutual information / dependency measurement / estimation / validation / feature redundancy |
| 185 | [Программный синтез и грамматическая индукция из примеров](185_PROGRAM_SYNTHESIS_GRAMMAR_INDUCTION_FROM_EXAMPLES.md) | Program synthesis / grammar induction / MDL / coverage / DSL generation |
| 186 | [Калибровка доверия и управление опорой на автоматизацию: appropriate reliance, trust repair](186_TRUST_CALIBRATION_APPROPRIATE_RELIANCE_AND_TRUST_REPAIR.md) | Trust calibration / appropriate reliance / automation bias / disuse / trust repair |
| 187 | [Обнаружение причинной структуры: constraint-based и score-based поиск DAG из данных](187_CAUSAL_STRUCTURE_DISCOVERY_CONSTRAINT_AND_SCORE_BASED_DAG_LEARNING.md) | Causal discovery / PC / GES / FCI / Markov equivalence / CPDAG / faithfulness |
| 188 | [Проклятие размерности: диагностика и управление высокоразмерными представлениями](188_CURSE_OF_DIMENSIONALITY_HIGH_DIMENSIONAL_DIAGNOSTICS_AND_MITIGATION.md) | Curse of dimensionality / distance concentration / hubness / random projection / intrinsic dimension |
| 189 | [Калибровка вероятностных прогнозов и квантификация неопределённости](189_PROBABILITY_CALIBRATION_AND_UNCERTAINTY_QUANTIFICATION.md) | Probability calibration / reliability diagram / ECE / Brier / proper scoring rules / Platt / isotonic / temperature scaling |
| 190 | [Решать сейчас или собирать информацию: EVPI/EVSI и preposterior-анализ](190_VALUE_OF_INFORMATION_ACT_NOW_VS_GATHER_INFO_EVPI_EVSI.md) | Value of information / EVPI / EVSI / preposterior analysis / stopping rule / information budget |
| 191 | [Стратегическое взаимодействие и теория игр: равновесия, стимулы, mechanism fix](191_STRATEGIC_INTERACTION_GAME_THEORY_EQUILIBRIUM_AND_MECHANISM_FIX.md) | Game theory / Nash equilibrium / minimax / subgame-perfect equilibrium / incentives / mechanism design |
| 192 | [Оценка причинных эффектов из наблюдательных данных: backdoor, matching, IPW, g-формула, чувствительность](192_CAUSAL_EFFECT_ESTIMATION_FROM_OBSERVATIONAL_DATA_IDENTIFICATION_MATCHING_IPW_SENSITIVITY.md) | Causal effect estimation / backdoor criterion / propensity score / IPW / g-computation / doubly robust / E-value |
| 193 | [Последовательное обнаружение изменений: CUSUM/Page-Hinkley/ADWIN/BOCPD, калибровка тревог и передача на диагностику](193_SEQUENTIAL_CHANGE_DETECTION_STREAMING_DETECTORS_ALARM_CALIBRATION_AND_HANDOFF.md) | Sequential change detection / CUSUM / Page-Hinkley / ADWIN / DDM / BOCPD / ARL0 / false alarm / drift detection |
| 194 | [Очередь и планирование задач: Little's law, дисциплины обслуживания, допуск и дедлайны](194_QUEUEING_AND_TASK_SCHEDULING_LOAD_ANALYSIS_DELAY_DISCIPLINES_ADMISSION_AND_DEADLINES.md) | Queueing theory / Little's law / utilization / FCFS / SJF / round-robin / priority inheritance / EDF / RM / admission control / tail latency |
```

Помимо индекса, предложение включает (всё в `diffs/registry_rows_177_185.patch`):
1. `00_MVP_CYCLE.md` — раздел «Расширение 0.6» со строками маршрутной таблицы для 177–185 (шаги 5/6/7 MVP).
2. `22_EXTENSION_CLOSURE_LOG.md` — §10.1 со строками 177–185 и открытыми пунктами (внешние ссылки 106–129, N-06, EXP-программы).
3. `docs/sources/01_KEY_SCIENTIFIC_SOURCES.md` — §25 (полный текст: `sources_163_185_section25.md`), при условии повторного согласования с секциями `origin/main` §§54–62.
4. Перенос рецептов 177–194 обратно в `docs/human-thought-algorithms/` (обратный `git mv` для 177–185, перенос для 186–194).

---

## 4. Процедура применения (пошагово, только по прямому разрешению владельца)

1. Убедиться, что разрешение относится именно к перечисленным файлам и элементам (корневой `AGENTS.md`, раздел 5).
2. Перенести `PROPOSALS/recipes/*.md` обратно в `docs/human-thought-algorithms/` (`git mv`).
3. Внести строки §3 в `README.md` (каталог), §0.6 в `00_MVP_CYCLE.md`, §10.1 в `22_EXTENSION_CLOSURE_LOG.md` — строго из патча, аддитивно, без замены существующих строк.
4. Согласовать §25 с текущей структурой `01_KEY_SCIENTIFIC_SOURCES.md` (наличие §§54–62 `origin/main`): вставить §25 как дополнение, не заменяя чужие секции.
5. Проверить сохранение содержания поэлементно: `grep`-счётчики (12 разделов / 20 INV / 15 EXP), сверка строк индекса с патчем.
6. Выполнить `python3 tools/validate.py` — ожидается 0 ошибок.
7. Зафиксировать результат коммитом только с отдельного разрешения; push только с отдельного разрешения.

---

## 5. Проверки, выполненные при формировании папки

1. `python3 tools/validate.py` — **0 ошибок, 7 предупреждений** (предупреждения — прежний раскрытый долг 00AP, не связан с этой работой).
2. `git merge-tree --write-tree HEAD origin/main` до отката — 6 конфликтов (корневой `README.md`, `00BB`, `01_KEY_SCIENTIFIC_SOURCES.md`, 3 файла `AGI_php/`); после коммита с откатом конфликтов не ожидается (все откаченные файлы совпадают с `origin/main`).
3. Идентичность 15 untracked-файлов `00AR-04_*` с `origin/main` проверена попарно (`diff` байт-в-байт — идентичны).
4. Относительных ссылок внутри рецептов 177–185 нет (проверено grep-ом) — перенос не создаёт битых ссылок; валидатор сканирует только `docs/**`, папка `PROPOSALS/` внерадиуса сканирования.
5. Единственные документы со ссылками/упоминаниями на 177–185 — `human-thought-algorithms/README.md` и `22_EXTENSION_CLOSURE_LOG.md` — откачены к `origin/main`.
6. Рецепт AL-186 (`PROPOSALS/recipes/186_TRUST_CALIBRATION_APPROPRIATE_RELIANCE_AND_TRUST_REPAIR.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-186-001..020` — 20 уникальных; `EXP-P-186-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений.
7. Рецепт AL-187 (`PROPOSALS/recipes/187_CAUSAL_STRUCTURE_DISCOVERY_CONSTRAINT_AND_SCORE_BASED_DAG_LEARNING.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-187-001..020` — 20 уникальных; `EXP-P-187-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений. Соседи-причинники проверены по файлам: AL-37, AL-44, AL-55, AL-86–90, AL-123 (разграничение зафиксировано в §2 рецепта).
8. Рецепт AL-188 (`PROPOSALS/recipes/188_CURSE_OF_DIMENSIONALITY_HIGH_DIMENSIONAL_DIAGNOSTICS_AND_MITIGATION.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-188-001..020` — 20 уникальных; `EXP-P-188-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений. Соседи проверены по файлам: AL-183, AL-184, AL-43, AL-57, AL-58, AL-89, AL-172 (разграничение зафиксировано в §2 рецепта); выделенного рецепта про размерности в `docs/human-thought-algorithms/` не обнаружено (grep: dimension/kNN/PCA/manifold).
9. Рецепт AL-189 (`PROPOSALS/recipes/189_PROBABILITY_CALIBRATION_AND_UNCERTAINTY_QUANTIFICATION.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-189-001..020` — 20 уникальных; `EXP-P-189-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений. Соседи проверены по файлам: AL-163, AL-164, AL-172, AL-174, AL-63, AL-186, AL-168, AL-129, AL-86 (разграничение зафиксировано в §2 рецепта); выделенного рецепта про вероятностную калибровку в `docs/human-thought-algorithms/` не обнаружено (grep: uncertain/calibrat/probab/forecast).
10. Рецепт AL-190 (`PROPOSALS/recipes/190_VALUE_OF_INFORMATION_ACT_NOW_VS_GATHER_INFO_EVPI_EVSI.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-190-001..020` — 20 уникальных; `EXP-P-190-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений. Соседи проверены по файлам: AL-40, AL-91, AL-170, AL-181, AL-97, AL-25, AL-164, AL-189 (разграничение зафиксировано в §2 рецепта); прямой аналог «act-now vs gather-info» в `docs/human-thought-algorithms/` не обнаружен — AL-40 и AL-91 охватывают выбор действия/наблюдения, но не границу «стоит ли собирать информацию для решения».
11. Рецепт AL-191 (`PROPOSALS/recipes/191_STRATEGIC_INTERACTION_GAME_THEORY_EQUILIBRIUM_AND_MECHANISM_FIX.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-191-001..020` — 20 уникальных; `EXP-P-191-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений; опечатки («帕areto», «равновессия») исправлены, нестандартных CJK-символов нет (perl-проверка). Соседи проверены по файлам: AL-98 (неопределённость природы), AL-100 (делегирование), AL-167 (красная команда), AL-169, AL-170, AL-177, AL-52, AL-97 (разграничение в §2); рецептов теории игр в `docs/human-thought-algorithms/` НЕ обнаружено (grep: Nash/теория игр/equilibrium/стратегическое взаимодействие) — пробел подтверждён.
12. Рецепт AL-192 (`PROPOSALS/recipes/192_CAUSAL_EFFECT_ESTIMATION_FROM_OBSERVATIONAL_DATA_IDENTIFICATION_MATCHING_IPW_SENSITIVITY.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-192-001..020` — 20 уникальных; `EXP-P-192-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений; опечатки со смешением скриптов («strатификация», «неidentифицируемого») исправлены, perl-проверка на смешение латиницы/кириллицы и CJK — чисто. Соседи проверены по файлам: AL-123 (estimand), AL-87 (ворота + строка выбора метода), AL-187 (граф), AL-90, AL-96 (перенос), AL-37 (вмешательство), AL-168, AL-172 (разграничение в §2); backdoor встречается только в `docs/experiments/48_*` и архитектуре — полноценного рецепта оценки эффектов в `docs/human-thought-algorithms/` НЕТ, пробел подтверждён.
13. Рецепт AL-193 (`PROPOSALS/recipes/193_SEQUENTIAL_CHANGE_DETECTION_STREAMING_DETECTORS_ALARM_CALIBRATION_AND_HANDOFF.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-193-001..020` — 20 уникальных; `EXP-P-193-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений; perl-проверка на смешение латиницы/кириллицы и CJK — чисто. Соседи проверены по файлам: AL-94 (диагностика типа сдвига после тревоги), AL-48 (события режимов), AL-129 (обучение на ошибках), AL-108, AL-86, AL-170, AL-41, AL-189 (разграничение в §2); sequential-детекторы (CUSUM/Page-Hinkley/ADWIN) найдены только в архитектурных спеках `AL-AR04-217`/`AL-AR04-095` — в рецептом пространстве операционного контура «детектор → калибровка → тревога → передача» НЕТ, пробел подтверждён; перекрёстная ссылка на 217/095 зафиксирована в шапке рецепта.
14. Рецепт AL-194 (`PROPOSALS/recipes/194_QUEUEING_AND_TASK_SCHEDULING_LOAD_ANALYSIS_DELAY_DISCIPLINES_ADMISSION_AND_DEADLINES.md`, добавлен 2026-12-18): `grep -c '^## '` = 12; `INV-194-001..020` — 20 уникальных; `EXP-P-194-01..15` — 15 уникальных; относительных ссылок наружу нет; `python3 tools/validate.py` после добавления — 0 ошибок, 7 предупреждений; дефекты первого набора (CJK «有限», литеральные `\n` в §11, сломанный источник с «?») найдены и исправлены, повторные grep/perl-проверки чисты. Соседи проверены по файлам: AL-173 (backpressure — что ограничить), AL-110 (координация потоков), AL-79 (бюджет рассуждений), AL-64 (переносимость), AL-27 (приоритеты/нужды), AL-170 (порог свидетельств) (разграничение в §2); анализ очередей (Little's law, M/M/1, дисциплины) в рецептом пространстве НЕТ — механика планировщика только в спеках `AL-AR04-076`/`AL-AR04-046` (перекрёстная ссылка в шапке), пробел подтверждён.

---

## 6. Открытые вопросы и остатки

1. **N-06** — регистрация рецептов 163–194 в `00BB` по-прежнему требует решения владельца/архитектора runtime (не выполнялась и в этой работе).
2. **`stash@{0}: autostash`** — остался от прежнего `git pull` (создан 2026-12-15); не тронут, не применён, не удалён. Требуется решение владельца: просмотреть (`git stash show -p stash@{0}`), применить или удалить.
3. **EXP-программы 163–194 не исполнялись**; рецепты остаются уровня L1 (проектные планы), как и было зафиксировано в `22_EXTENSION_CLOSURE_LOG.md`.
4. **Параллельная AGI_php-сессия** продолжает коммитить (`d7f401e`, AL-138) в те же ветки — откат её трёх файлов выполнен по прямому решению владельца; при следующем pull возможны повторные расхождения, если сессия снова правит эти файлы.
5. Номера **195+** для следующих рецептов серии свободны (проверяются grep-ом по `docs/`, `PROPOSALS/` и `origin/main` непосредственно перед записью; номера 186–194 проверены 2026-12-18 и заняты этими рецептами, но см. вопрос 7 о коллизии сокращений — он относится и к ним: `AL-AR04-186…194` заняты архитектурными спецификациями).
6. **AL-186…AL-194** (созданы 2026-12-18): структура каждого проверена — 12 разделов, `INV-18x-001..020`, `EXP-P-18x-01..15`; валидация репозитория после добавлений — 0 ошибок, 7 предупреждений. Ожидают решения владельца о регистрации вместе с остальными предложениями.
7. **Коллизия сокращений AL-186…AL-194 (запрос на маршрутизацию, 2026-12-18).** По разделу 10 `AGENTS.md` выполнена обязательная проверка: `skills/REGISTRY.md` и весь репозиторий прочитаны. Факты: архитектурные спецификации `00AR-04` занимают номера 144–238, при этом `AL-AR04-186` = Recursive Self-Improvement Sandbox, `AL-AR04-187` = Executable Recursive Cognitive Cycle Runtime, `AL-AR04-188` = Machine Learning Methods as Explicit Algorithmic Rules, `AL-AR04-189` = Associative Learning, `AL-AR04-190` = Predictive Learning / world models, `AL-AR04-191` = Intentional Error Generation, `AL-AR04-192` = Multi-Tree Exploratory Reasoning, `AL-AR04-193` = Causal Model Families / Evidence Adjudication, `AL-AR04-194` = Systematic Compositional Generalization / Unseen Combinations, и сокращения «AL-186…194» используются в архитектурных документах. Рецептная серия `AL-NNN` (001–194) в `skills/REGISTRY.md` как домен **не зарегистрирована**; двойное использование 163–176 уже существовало в `origin/main` до этой работы (N-06). Согласно §10, при пересечении с существующей архитектурой агент останавливается и передаёт запрос на маршрутизацию, а не создаёт дубликат. Решение владельца от 2026-12-18: вносить все необходимые изменения **внутри `PROPOSALS/`, рабочие папки (`skills/`, `docs/`, `AGENTS.md`) не трогать**; AL-186 оставить до решения. Следствие: все девять рецептов существуют пока только как предложения; регистрация каталога, `00BB` и реестра возможна только после решения владельца о разделении пространств ID (варианты: правило в `skills/REGISTRY.md` о раздельных пространствах `AL-NNN`-рецепты / `AL-AR04-NNN`-спецификации; резерв 187–238 за спецификациями; новый префикс для рецептов; приостановка серии).
