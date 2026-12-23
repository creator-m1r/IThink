-- Ремонт отказов, уровень 2 (RitaDesignRepair, f7-1-2, Rita/ai-engineer/07, §2).
-- Смена марки материала и типа стандартного узла (подшипника) в том же порту.
--
-- Смена марки идёт по оси дефицитного свойства: какому предельному состоянию отвечает отказ и какое свойство
-- материала его лечит (предел текучести, предел выносливости, твёрдость, стойкость к коррозии). Минимальный
-- относительный выигрыш свойства задан числом, чтобы «почти та же сталь» не считалась лечением.
--
-- Правило физики «сталь на сталь не лечит прогиб» выражено здесь же данными: отказу по прогибу отвечает модуль
-- упругости E, а у всех сталей он одинаков (2,00…2,05·10^11 Па), поэтому нужный выигрыш не достигается и смена
-- марки честно отказывается — десятки холостых итераций не делаются (ai-engineer/07 §2, критерий приёмки И6).
--
-- Тип подшипника меняется в том же посадочном порту: какому отказу какой вид стандартного узла отвечает и в каком
-- порядке их пробовать. Русские пояснения и числа — здесь, в PHP только порядок применения.
-- Схема совместима с MySQL и SQLite.

CREATE TABLE IF NOT EXISTS rita_repair_material (
  failure_kind VARCHAR(40) NOT NULL PRIMARY KEY,  -- deflection | stress | stress_mises | buckling | fatigue | corrosion | wear
  property     VARCHAR(24) NOT NULL,              -- столбец rita_eng_material: sigma_y_pa | sigma_endur | E_pa | hardness_hb | corr_group
  min_gain     DOUBLE      NOT NULL,              -- требуемый относительный выигрыш свойства, чтобы смена была принята
  why_ru       TEXT        NOT NULL,
  source       VARCHAR(80) NOT NULL
);

REPLACE INTO rita_repair_material (failure_kind, property, min_gain, why_ru, source) VALUES
  ('stress', 'sigma_y_pa', 0.10,
   'Не хватает прочности при жёстком габарите: предел текучести — ось дефицита, берётся марка с большим пределом (Ст3сп → 09Г2С, 40Х).',
   'ГОСТ 1050/19281/4543; ai-engineer/07 §2'),
  ('stress_mises', 'sigma_y_pa', 0.10,
   'Эквивалентное напряжение выше предела: ось дефицита — предел текучести марки.',
   'ГОСТ 1050/19281/4543; ai-engineer/07 §2'),
  ('buckling', 'sigma_y_pa', 0.10,
   'Запас устойчивости сжатого стержня растёт с пределом текучести: ось дефицита — предел текучести.',
   'СП 16.13330; ai-engineer/07 §2'),
  ('fatigue', 'sigma_endur', 0.10,
   'Не хватает выносливости цикла: ось дефицита — предел выносливости марки.',
   'ГОСТ 25.504; ai-engineer/07 §2'),
  ('deflection', 'E_pa', 0.05,
   'Прогиб обратен модулю упругости. У всех сталей модуль одинаков, поэтому сталь на сталь прогиб не лечит — смена марки запрещена, нужен размер или топология.',
   'физика упругости; ai-engineer/07 §2 (правило «сталь на сталь от прогиба»)'),
  ('corrosion', 'corr_group', 1.0,
   'Коррозия в среде: ось дефицита — группа стойкости материала (нержавеющая сталь вместо углеродистой).',
   'ГОСТ 5632; ai-engineer/07 §2'),
  ('wear', 'hardness_hb', 0.10,
   'Износ поверхности: ось дефицита — твёрдость марки.',
   'ГОСТ 4543; ai-engineer/07 §2');

CREATE INDEX IF NOT EXISTS idx_repair_material_pick
  ON rita_repair_material (failure_kind, property);

-- Порядок групп стойкости к коррозии: марка годится, если её ранг не ниже текущего.
CREATE TABLE IF NOT EXISTS rita_repair_corr (
  corr_group VARCHAR(16) NOT NULL PRIMARY KEY,
  rank_n     INTEGER     NOT NULL,
  why_ru     TEXT        NOT NULL,
  source     VARCHAR(80) NOT NULL
);

REPLACE INTO rita_repair_corr (corr_group, rank_n, why_ru, source) VALUES
  ('indoor',   0, 'Обычные условия внутри помещения.', 'ГОСТ 9.908; инженерная практика'),
  ('outdoor',  1, 'Наружная атмосфера и влага.', 'ГОСТ 9.908; инженерная практика'),
  ('heat',     2, 'Повышенная температура и газы.', 'ГОСТ 9.908; инженерная практика'),
  ('chemical', 3, 'Агрессивная химическая среда.', 'ГОСТ 9.908; инженерная практика');

-- Смена типа подшипника в том же посадочном порту: какому отказу какой вид узла отвечает и в каком порядке
-- их пробовать (шариковый радиальный не держит осевую/радиальную нагрузку в габарите → конический роликовый).
CREATE TABLE IF NOT EXISTS rita_repair_bearing (
  failure_kind VARCHAR(40) NOT NULL PRIMARY KEY,  -- bearing | bearing_static | bearing_axial | bearing_radial
  kind_order   VARCHAR(160) NOT NULL,             -- виды-кандидаты через запятую, в порядке предпочтения
  why_ru       TEXT        NOT NULL,
  source       VARCHAR(80) NOT NULL
);

REPLACE INTO rita_repair_bearing (failure_kind, kind_order, why_ru, source) VALUES
  ('bearing', 'bearing_taper,bearing_spherical,bearing_ball',
   'Не хватает ресурса в габарите: конический роликовый при том же посадочном диаметре несёт больше шарикового.',
   'ГОСТ 18855; ai-engineer/07 §2'),
  ('bearing_static', 'bearing_spherical,bearing_taper,bearing_ball',
   'Не хватает статической грузоподъёмности: самоустанавливающийся роликовый держит больше при том же габарите.',
   'ГОСТ 18855; ai-engineer/07 §2'),
  ('bearing_axial', 'bearing_taper,bearing_spherical',
   'Осевая нагрузка: конический роликовый воспринимает осевую силу в одном посадочном порту.',
   'ГОСТ 831/27365; ai-engineer/07 §2'),
  ('bearing_radial', 'bearing_taper,bearing_spherical,bearing_ball',
   'Радиальная перегрузка: роликовый вид несёт больше радиальной нагрузки при том же габарите.',
   'ГОСТ 18855; ai-engineer/07 §2');

CREATE INDEX IF NOT EXISTS idx_repair_bearing_pick
  ON rita_repair_bearing (failure_kind);
