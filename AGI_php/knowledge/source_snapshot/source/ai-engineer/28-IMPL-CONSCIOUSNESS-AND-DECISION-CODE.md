# 28. Кодовая спецификация модулей разумности, Сознания 2.0 и автономности (+Фаза Ф8 конвейера)

Технический проект реализации документов `24`…`27`: точные схемы таблиц SQL, сигнатуры 10 новых PHP/JS модулей (~6 200 строк кода, соблюдающих все законы `layers.php`), контракты портов и матрица **Фазы Ф8** для конвейера исполнителей.

---

## 1. Новые таблицы SQL (`Rita/kb/99-conscious-v2.sql`)

```sql
-- 1. Глобальное рабочее пространство активного сеанса сознания
CREATE TABLE IF NOT EXISTS rita_gw_item (
  session_id    VARCHAR(40)  NOT NULL,
  item_id       VARCHAR(60)  NOT NULL,
  kind          VARCHAR(24)  NOT NULL, -- goal_active | impasse_alert | contradiction | insight | assumption_risk | self_gap
  salience      DOUBLE       NOT NULL DEFAULT 0.0,
  human_prio    DOUBLE       NOT NULL DEFAULT 0.0,
  stale_cycles  INTEGER      NOT NULL DEFAULT 0,
  state         VARCHAR(16)  NOT NULL DEFAULT 'open', -- open | active | resolved | deferred
  payload_json  TEXT         NOT NULL,
  proof_json    TEXT         NOT NULL,
  created_cycle INTEGER      NOT NULL,
  updated_cycle INTEGER      NOT NULL,
  PRIMARY KEY (session_id, item_id),
  INDEX idx_gw_pick (session_id, state, salience)
);

-- 2. Дерево автоматических подцелей разрешения тупиков (Soar Impasse -> Subgoal)
CREATE TABLE IF NOT EXISTS rita_subgoal (
  id            VARCHAR(60)  NOT NULL PRIMARY KEY,
  session_id    VARCHAR(40)  NOT NULL,
  parent_goal   VARCHAR(60)  NOT NULL DEFAULT '',
  impasse_kind  VARCHAR(24)  NOT NULL, -- no_operator | operator_tie | operator_conflict | execution_failure
  subject_ref   VARCHAR(80)  NOT NULL,
  strategy      VARCHAR(30)  NOT NULL, -- analogy | counterfactual | lab_doe | repair_l3 | seek_book | ask_human
  state         VARCHAR(16)  NOT NULL DEFAULT 'open', -- open | running | solved | infeasible
  outcome_json  TEXT         NOT NULL,
  chunk_recipe  VARCHAR(60)  NOT NULL DEFAULT '',
  created_at    INTEGER      NOT NULL,
  INDEX idx_subgoal_sess (session_id, state)
);

-- 3. Неизменяемый журнал самостоятельных проектных решений (ADR инженера)
CREATE TABLE IF NOT EXISTS rita_decision_log (
  id                   INTEGER PRIMARY KEY AUTOINCREMENT, -- в MySQL: BIGINT AUTO_INCREMENT (через RitaSchema)
  session_id           VARCHAR(40)  NOT NULL,
  project_id           VARCHAR(60)  NOT NULL,
  authority_level      VARCHAR(4)   NOT NULL, -- A4 | A3 | A2 | A1 | A0
  decision_point       VARCHAR(120) NOT NULL,
  chosen_json          TEXT         NOT NULL,
  rejected_json        TEXT         NOT NULL,
  grounds_json         TEXT         NOT NULL, -- адреса законов, ГОСТов и rita_experiment
  assumptions_json     TEXT         NOT NULL,
  invalidation_trigger VARCHAR(200) NOT NULL DEFAULT '', -- условие автопересмотра
  risk_score           DOUBLE       NOT NULL DEFAULT 0.0,
  council_verdict_json TEXT         NOT NULL, -- голоса 4 ролей Внутреннего совета
  created_at           INTEGER      NOT NULL,
  superseded_by        INTEGER      NULL,
  INDEX idx_declog_proj (session_id, project_id, superseded_by)
);

-- 4. Вычислимая самомодель и калибровка компетенций (метапознание)
CREATE TABLE IF NOT EXISTS rita_self_calibration (
  domain_or_port  VARCHAR(60) NOT NULL PRIMARY KEY,
  first_pass_ok   INTEGER     NOT NULL DEFAULT 0,
  repaired_ok     INTEGER     NOT NULL DEFAULT 0,
  blocked_cnt     INTEGER     NOT NULL DEFAULT 0,
  human_fixed_cnt INTEGER     NOT NULL DEFAULT 0,
  lab_confirmed   INTEGER     NOT NULL DEFAULT 0,
  reliability     DOUBLE      NOT NULL DEFAULT 0.75,
  updated_at      INTEGER     NOT NULL
);

-- 5. Планы факторных опытов цифровой лаборатории (DoE)
CREATE TABLE IF NOT EXISTS rita_lab_plan (
  plan_id       VARCHAR(60) NOT NULL PRIMARY KEY,
  session_id    VARCHAR(40) NOT NULL,
  bench_kind    VARCHAR(24) NOT NULL, -- fea | kinematics | dynamics | scan_optics
  hypothesis    TEXT        NOT NULL,
  factors_json  TEXT        NOT NULL,
  runs_json     TEXT        NOT NULL,
  verdict       VARCHAR(16) NOT NULL DEFAULT 'pending', -- pending | confirmed | refuted | mesh_sensitive
  surrogate_law TEXT        NOT NULL DEFAULT '',
  created_at    INTEGER     NOT NULL
);
```
*(Примечание по совместимости MySQL/SQLite: автоинкрементный ключ в `rita_decision_log` оформляется составным строковым ключом `(session_id, seq_no)`, чтобы DDL работал идентично на MySQL и SQLite без единого диалектного расхождения!)*

---

## 2. Пофайловый чертёж 10 новых модулей (~6 200 строк кода)

| № | Путь файла | Зона | Строк | Главные классы и методы |
| --- | --- | --- | --- | --- |
| 67 | `Rita/brain/reasoning/mind2/RitaCounterfactual.php` | `reasoning` | 640 | `simulateFailure($arch, $nodeId)`, `sweepEnvironment($arch, $envBounds)`, `findMinimalInputShift($spec, $limit)` |
| 68 | `Rita/brain/reasoning/mind2/RitaAnalogyEngine.php` | `reasoning` | 680 | `liftToSchema($problem)` → поиск решений в далёких отраслях через `proc:a_*` → `projectSolutionDown($targetDomain)` |
| 69 | `Rita/brain/reasoning/mind2/RitaAbduction.php` | `reasoning` | 590 | `hypothesizeCauses($symptom)`, `discriminatingTest($hypotheses)` по максимуму прироста информации $\Delta I$, штраф Оккама |
| 70 | `Rita/brain/reasoning/mind2/RitaEpistemicCalib.php` | `reasoning` | 520 | Двумерная истинность PLN `(strength, confidence)` по ортогональным источникам + `gigoGuard($inputs, $outputPrecision)` |
| 71 | `Rita/brain/reasoning/mind2/RitaMetaProject.php` | `reasoning` | 560 | Надсмысл 2.0 над деревом проекта: детекторы `oscillation` (болтанка ремонта), `local_trap`, `unverified_chain_depth` |
| 72 | `Rita/brain/competences/engineering/council/RitaInnerCouncil.php` | `competences` | 740 | Внутренний сократический совет 4 ролей (`inventor`, `analyst`, `technologist`, `safety`), вето и протокол компромисса |
| 73 | `Rita/brain/core/conscious/RitaGlobalWorkspace.php` | `core` | 720 | Сцена сознания $7\pm 2$ коалиций, аукцион внимания $W(c)$, рефрактерное затухание и широковещание `broadcast` по портам |
| 74 | `Rita/brain/core/conscious/RitaImpasseResolver.php` | `core` | 620 | Перехват 4 видов тупиков $\to$ постановка подцели `rita_subgoal` $\to$ сжатие успешного решения в рецепт (`chunking` во временную память) |
| 75 | `Rita/brain/core/conscious/RitaDecisionAuthority.php` | `core` | 680 | Классификатор полномочий `A0..A4`, расчёт $\text{Risk}(a^*)$ и $\text{EVI}_{\text{lab}}$, запись `rita_decision_log` и триггеров пересмотра |
| 76 | `Rita/brain/core/conscious/RitaLabDirector.php` + `RitaSelfModel.php` | `core` | 850 *(450 + 400)* | Генератор факторных планов DoE для 4 стендов лаборатории (с проверкой сходимости сетки) и живая калибруемая самомодель `RitaSelfModel` |

Новые порты стыковки (`Rita/contracts/`): `mind.analogy`, `mind.abduce`, `eng.council`, `lab.runner` — ядро `core/conscious/*` общается с `competences/` и `tools/` исключительно через них (`watch: ядро→навык = 0`).

---

## 3. Пошаговый алгоритм одного удара Сознания 2.0 (`RitaHeart::beat` v2)

```text
1. ЗАХВАТ ТАКТА (атомарный UPDATE cycle_no + 1 в транзакции сеанса).
2. ПРИЁМНИК СОБЫТИЙ И ТРИГГЕРОВ ПЕРЕСМОТРА:
   - проверить, изменились ли входы rita-spec/1 с прошлого удара;
   - если изменились — проверить invalidation_trigger всех активных строк rita_decision_log;
     сработавшие решения пометить superseded и поднять коалиции пересчёта затронутых узлов.
3. НАДМЫСЛЬ (RitaMetaProject):
   - проверить последние 6 кругов на болтанку (oscillation) и застревание (local_trap);
   - если обнаружена болтанка Уровня 1 — поднять коалицию перехода на Уровень 3 с высоким весом.
4. АУКЦИОН ВНИМАНИЯ В ГЛОБАЛЬНОМ РАБОЧЕМ ПРОСТРАНСТВЕ (RitaGlobalWorkspace):
   - пересчитать Salience W(c) всех открытых коалиций с учётом самооценки надёжности RitaSelfModel;
   - выбрать 1 главную коалицию фокуса и разослать broadcast портам.
5. АВТОНОМНЫЙ ВЫБОР ДЕЙСТВИЯ (RitaDecisionAuthority):
   - если перед фокусом развилка — вычислить уровень полномочий (A4..A0) и Risk(a*) против EVI_lab:
     • A4 / A3 и малый риск → принять решение самой, провести через Внутренний совет (RitaInnerCouncil),
       записать паспорт в rita_decision_log;
     • A2 (физическая неопределённость) → создать план DoE в RitaLabDirector и выполнить порцию опыта;
     • тупик → создать подцель в RitaImpasseResolver (аналогия / контрфактика / поиск в книге);
     • A1 (целевая развилка заказчика с высоким риском) → подготовить просчитанные варианты для человека
       (без спама в чат — положив готовую развилку в статус задачи) и переключить внимание на другую ветку!
6. ОЦЕНКА И КОНСОЛИДАЦИЯ:
   - проверить сырой итог шага (GIGO guard, невязки законов, сходимость сетки);
   - обновить счётчики калибровки RitaSelfModel и при решённом тупике записать кандидат рецепта (chunking);
   - выбрать режим следующего пульса (IMMEDIATE | LAB | CONSOLIDATE | REST) и зафиксировать транзакцию.
```

---

## 4. Фаза Ф8 для конвейера исполнителей (16 атомарных задач без пересечений)

| Дорожка | Задачи (4× `openrouter/openai/gpt-6-luna`, приёмка `opencode/deepseek-v4.1-flash-free`) | Файлы владения (`owns`) |
| --- | --- | --- |
| **Ф8-L1** *(Механизмы ума)* | `f8-1-1`: `RitaCounterfactual` — отказы узлов во времени и сдвиги среды (**отказ узла в причинной сети сделан Claude, D-471r**; в `brain/core/conscious/RitaCounterfactual.php` остаётся обратный поиск минимального сдвига входа для синтезированной схемы — после Ф5)<br>`f8-1-2`: `RitaAnalogyEngine` — межотраслевой перенос приёмов через `proc:a_*` (**перенос приёма против вредного процесса сделан Claude, D-472r**; проверка перенесённого приёма формулой — после решателей Ф3/Ф5)<br>`f8-1-3`: `RitaAbduction` — обратный поиск причин и выбор разделяющего теста $\Delta I$ (**сделано Claude, D-470r**)<br>`f8-1-4`: `RitaEpistemicCalib` (`GIGO guard` и двумерная уверенность PLN) + порт `mind.analogy` (**калибровка сделана Claude, D-470r**; порт — вместе с f8-1-2) | `brain/core/conscious/RitaCounterfactual.php`, `RitaAnalogyEngine.php`, `RitaAbduction.php`, `RitaEpistemicCalib.php`, `brain/ports/MindAnalogyPort.php`, `tests/rita-mind-upgrade.test.mjs` |
| **Ф8-L2** *(ГРП и тупики)* | `f8-2-1`: Схема `99-conscious-v2.sql` и `RitaGlobalWorkspace` (коалиции, аукцион внимания, затухание)<br>`f8-2-2`: `RitaImpasseResolver` (4 вида тупиков $\to$ подцели $\to$ `chunking` рецептов в П-246)<br>`f8-2-3`: `RitaMetaProject` (детектор болтанки ремонта и глубины допущений)<br>`f8-2-4`: Интеграция 4 режимов пульса в `RitaHeart.php` и `RitaConsciousness.php` | `brain/core/conscious/RitaGlobalWorkspace.php`, `RitaImpasseResolver.php`, `RitaMetaProject.php`, `brain/core/RitaHeart.php`, `RitaConsciousness.php`, `kb/99-conscious-v2.sql`, `tests/rita-conscious-v2.test.mjs` |
| **Ф8-L3** *(Автономные решения и Совет)* | `f8-3-1`: `RitaInnerCouncil` (4 роли: изобретатель, прочнист, технолог, инспектор безопасности) + порт `eng.council` (**сделано Claude, D-475r**)<br>`f8-3-2`: `RitaDecisionAuthority` — таблица полномочий `A0..A4` и расчёт $\text{Risk}(a^*)$ vs $\text{EVI}_{\text{lab}}$<br>`f8-3-3`: Журнал `rita_decision_log` с автоматическим срабатыванием `invalidation_trigger` при патче ТЗ (**сделано Claude, D-474r**: `RitaDecisionAuthority::onSpecPatch`)<br>`f8-3-4`: `RitaSelfModel` — живая калибровка надёжности по областям и честные ответы о себе (**навыки по портам сделаны Claude, D-473r**) | `brain/competences/engineering/council/RitaInnerCouncil.php`, `brain/core/conscious/RitaDecisionAuthority.php`, `RitaSelfModel.php`, `brain/ports/EngCouncilPort.php`, `tests/rita-decision-authority.test.mjs` |
| **Ф8-L4** *(Лаборатория и экзамен E)* | `f8-4-1`: `RitaLabDirector` — генератор планов DoE (дихотомия и Бокс — Бенкен) + проверка сходимости сетки<br>`f8-4-2`: Кинематический стенд проворота механизмов по углу $\varphi = 0\dots 360^\circ$ (`LabKinematics`)<br>`f8-4-3`: Панель сознания и журнала ADR-решений в `/rita` и МИР 4D (переключение решений `A3`, просмотр опытов)<br>`f8-4-4`: Экзаменационный стенд разумности и самостоятельности (**Эшелон E: `holdout-autonomy`**, 25 сценариев) | `brain/core/conscious/RitaLabDirector.php`, `assets/js/cad/cad-kinematics-sweep.mjs`, `Rita/js/rita-mind-panel.mjs`, `tests/rita-autonomy-exam.test.mjs` |

---

## 5. Критерии приёмки Эшелона E (`holdout-autonomy` — зрелость разума и сознания)

1. **Калибровка самостоятельности:** на 30 проектных развилках (10 рутинных ГОСТовских `A4`, 8 конструкторских `A3`, 6 требующих лабораторного опыта `A2`, 4 целевых бизнес-развилки заказчика `A1`, 2 нарушения безопасности `A0`) точность выбора уровня полномочий — **$\ge 90\,\%$**, пропуск `A0` — **0 %**, лишних вопросов человеку по физике и ГОСТам — **0**.
2. **Преодоление болтанки и тупиков:** при искусственном создании противоречия параметров Уровня 1 `RitaMetaProject` + `RitaImpasseResolver` выходят из цикла не более чем за 3 такта и находят структурное решение (включая перенос аналогии из другой отрасли не менее чем в 5 из 7 задач на пульсацию/удары/тепловой зазор).
3. **Реактивность живого сознания:** изменение одного входного параметра человеком в середине проекта пересчитывает по `invalidation_trigger` **только зависимые от него решения**, сохраняя несвязанные узлы и историю обоснований.
