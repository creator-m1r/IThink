# 10. Схемы новых таблиц SQL и JSON-контракты портов

Все схемы подчиняются закону платформы: **MySQL-first DDL, на 100 % совместимый с SQLite** (`CREATE TABLE IF NOT EXISTS`, `REPLACE INTO`, без `INSERT OR IGNORE`), латинские имена таблиц и полей, обязательное поле `source` для трассировки происхождения данных.

---

## 1. Новые таблицы базы знаний (`Rita/kb/99-eng-*.sql`)

### 1.1. Разбор инженерного ТЗ и сред (`99-eng-spec.sql`)
```sql
CREATE TABLE IF NOT EXISTS rita_spec_cue (
  id             VARCHAR(40)  NOT NULL PRIMARY KEY,
  slot_kind      VARCHAR(20)  NOT NULL, -- target | bound | env | criterion | duty
  pattern_lemmas VARCHAR(160) NOT NULL, -- варианты лемм через «|»
  concept        VARCHAR(60)  NOT NULL, -- obj:mass_flow, obj:lift_height, exec:outdoor...
  op             VARCHAR(8)   NOT NULL DEFAULT '==', -- <= | >= | == | in
  unit_default   VARCHAR(20)  NOT NULL DEFAULT '',
  source         VARCHAR(80)  NOT NULL,
  note_ru        TEXT
);

CREATE TABLE IF NOT EXISTS rita_env_requirement (
  env_id    VARCHAR(40) NOT NULL,
  req_code  VARCHAR(50) NOT NULL, -- ip_rating, corrosion_group, temp_min, temp_max
  op        VARCHAR(8)  NOT NULL,
  val_str   VARCHAR(60) NOT NULL,
  standard  VARCHAR(60) NOT NULL,
  why_ru    TEXT        NOT NULL,
  source    VARCHAR(80) NOT NULL,
  PRIMARY KEY (env_id, req_code)
);
```

### 1.2. Функциональный синтез и порты стыковки (`99-eng-synthesis.sql`)
```sql
CREATE TABLE IF NOT EXISTS rita_eng_func (
  id        VARCHAR(50) NOT NULL PRIMARY KEY,
  verb_act  VARCHAR(50) NOT NULL, -- act:move, act:seal, act:convert...
  flow_kind VARCHAR(16) NOT NULL, -- matter | energy | signal
  in_state  VARCHAR(40) NOT NULL,
  out_state VARCHAR(40) NOT NULL,
  title_ru  VARCHAR(120) NOT NULL,
  source    VARCHAR(80) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_principle (
  func_id         VARCHAR(50) NOT NULL,
  n               INTEGER     NOT NULL,
  law_or_proc     VARCHAR(60) NOT NULL, -- law:* или proc:*
  carrier_concept VARCHAR(60) NOT NULL, -- obj:lead_screw_nut, obj:belt_conveyor...
  applicability   VARCHAR(200) NOT NULL DEFAULT '', -- speed<=2;force<=50000
  efficiency_typ  DOUBLE      NOT NULL DEFAULT 0.85,
  pros_ru         TEXT        NOT NULL,
  cons_ru         TEXT        NOT NULL,
  source          VARCHAR(80) NOT NULL,
  PRIMARY KEY (func_id, n)
);

CREATE TABLE IF NOT EXISTS rita_eng_port (
  concept    VARCHAR(60) NOT NULL,
  port_name  VARCHAR(30) NOT NULL, -- in_shaft, out_flange, mount_base, fov_cone
  direction  VARCHAR(8)  NOT NULL, -- in | out | bi | mount
  port_kind  VARCHAR(24) NOT NULL, -- mech_rot | mech_lin | mech_mount | fluid | elec | optical
  interface  VARCHAR(80) NOT NULL DEFAULT '', -- key_shaft | flange_iso | foot_im1081
  params_csv VARCHAR(120) NOT NULL DEFAULT '', -- T,omega,d
  source     VARCHAR(80) NOT NULL,
  PRIMARY KEY (concept, port_name)
);

CREATE TABLE IF NOT EXISTS rita_repair_topology (
  id           VARCHAR(50)  NOT NULL PRIMARY KEY,
  failure_kind VARCHAR(40)  NOT NULL, -- deflection | buckling | torque | overheat | clash | wrench
  guard_cond   VARCHAR(160) NOT NULL DEFAULT '',
  op_code      VARCHAR(40)  NOT NULL, -- add_strut | split_stage | add_ribs | swap_socket_head | offset_axis
  params_json  TEXT         NOT NULL,
  why_ru       TEXT         NOT NULL,
  source       VARCHAR(80)  NOT NULL
);
```

### 1.3. Выверенные справочники материалов, профилей и стандартных изделий (`99-eng-standards.sql`)
```sql
CREATE TABLE IF NOT EXISTS rita_eng_material (
  id          VARCHAR(40)  NOT NULL PRIMARY KEY, -- mat:st3sp, mat:40x_imp, mat:12x18n10t
  name_ru     VARCHAR(80)  NOT NULL,
  category    VARCHAR(24)  NOT NULL, -- carbon_steel | alloy_steel | stainless | cast_iron | alu | polymer
  standard    VARCHAR(60)  NOT NULL, -- ГОСТ 380-2005, ГОСТ 4543-2016...
  rho         DOUBLE       NOT NULL, -- кг/м³
  E_pa        DOUBLE       NOT NULL, -- Па
  nu          DOUBLE       NOT NULL, -- коэфф. Пуассона
  sigma_y_pa  DOUBLE       NOT NULL, -- предел текучести до 20 мм, Па
  sigma_u_pa  DOUBLE       NOT NULL, -- временное сопротивление, Па
  sigma_endur DOUBLE       NOT NULL, -- предел выносливости σ_-1, Па
  alpha_k     DOUBLE       NOT NULL, -- 1/К
  lambda_wm   DOUBLE       NOT NULL, -- Вт/(м·К)
  weldable    INTEGER      NOT NULL DEFAULT 1, -- 0 нет, 1 без ограничений, 2 с подогревом
  corr_group  VARCHAR(16)  NOT NULL DEFAULT 'indoor',
  cost_rel    DOUBLE       NOT NULL DEFAULT 1.0,
  verified    INTEGER      NOT NULL DEFAULT 0,
  source      VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_profile (
  id        VARCHAR(50)  NOT NULL PRIMARY KEY, -- prof:sq_60x60x4, prof:ch_12P
  kind      VARCHAR(24)  NOT NULL, -- tube_rect | tube_round | channel | ibeam | angle | sheet
  standard  VARCHAR(60)  NOT NULL,
  label_ru  VARCHAR(80)  NOT NULL, -- Труба 60×60×4 ГОСТ 30245-2012
  h_mm      DOUBLE       NOT NULL,
  b_mm      DOUBLE       NOT NULL,
  s_mm      DOUBLE       NOT NULL,
  area_mm2  DOUBLE       NOT NULL,
  Iy_mm4    DOUBLE       NOT NULL,
  Iz_mm4    DOUBLE       NOT NULL,
  Wy_mm3    DOUBLE       NOT NULL,
  Wz_mm3    DOUBLE       NOT NULL,
  J_mm4     DOUBLE       NOT NULL,
  mass_kg_m DOUBLE       NOT NULL,
  verified  INTEGER      NOT NULL DEFAULT 0,
  source    VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_std_part (
  id          VARCHAR(60)  NOT NULL PRIMARY KEY, -- std:bolt_m12x40_88, std:brg_6208, std:motor_air100s4
  kind        VARCHAR(24)  NOT NULL, -- bolt | nut | washer | key | bearing_ball | bearing_taper | seal | motor
  standard    VARCHAR(60)  NOT NULL,
  designation VARCHAR(120) NOT NULL, -- Болт М12-6g×40.88 ГОСТ 7798-70
  key_size_mm DOUBLE       NOT NULL, -- главный посадочный размер (d резьбы / d вала / высота оси)
  dims_json   TEXT         NOT NULL, -- {"d":12,"L":40,"S":18,"k":7.5,"D_wrench":28} или {"d":40,"D":80,"B":18,"C":30700,"C0":19000}
  mass_kg     DOUBLE       NOT NULL,
  verified    INTEGER      NOT NULL DEFAULT 0,
  source      VARCHAR(120) NOT NULL
);
```

---

## 2. Новые контрактные порты мозга (`Rita/brain/ports/*Port.php` + `Rita/contracts/*.json`)

По закону архитектуры ядро `core/` никогда не вызывает `competences/engineering/*` напрямую (и 11 старых связей `ядро → навык` из `layers-baseline.json` также переводятся на порты, снижая архитектурный долг до `0`!).

| Имя порта | Контракт `Rita/contracts/<имя>.json` | Класс порта в `brain/ports/` | Вход `call(array $in)` | Выход |
| --- | --- | --- | --- | --- |
| `eng.spec` | `eng-spec.json` (v1) | `EngSpecPort.php` | `{text, session_spec?}` | `{spec: rita-spec/1, conflicts: [], questions: [], explained: []}` |
| `eng.synth` | `eng-synth.json` (v1) | `EngSynthPort.php` | `{spec, parents?, alphas?, budget}` | `{ready: bool, missing: [], candidates: list<rita-arch-cand/1>}` |
| `solver.frame` | `solver-frame.json` (v1) | `FrameSolverPort.php` | `{nodes, elements, supports, loads}` | `{ok, mechanism_dof?, displacements, reactions, stresses, buckling, freq1_hz}` |
| `solver.shaft` | `solver-shaft.json` (v1) | `ShaftSolverPort.php` | `{segments, bearings, gears_loads, rpm, hours, mat}` | `{ok, reactions, safety_fatigue, bearing_L10h, deflection_mm}` |
| `solver.flow` | `solver-flow.json` (v1) | `FlowThermalPort.php` | `{network, fluid, ambient_K}` | `{ok, pressures_pa, flow_m3s, temps_K, npsh_margin_m}` |
| `solver.tol` | `solver-tol.json` (v1) | `TolerancePort.php` | `{chain_links, target_gap_min, target_gap_max, mode}` | `{ok, fits: [], gap_min, gap_max, prob_reject}` |
| `eng.repair` | `eng-repair.json` (v1) | `EngRepairPort.php` | `{candidate, violations, history}` | `{level: 1|2|3|0, patched_candidate?, proof_infeasible?}` |
| `eng.eskd` | `eng-eskd.json` (v1) | `EngEskdPort.php` | `{spec, candidate, solver_results, bom_items}` | `{calc_note_md, bom_rows, drawing_plan}` |

После добавления каждого порта обязательно выполняется `php Rita/tools/ports.php --lock` и `php Rita/tools/ports.php --check`.
