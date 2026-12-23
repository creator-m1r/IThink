-- Детерминирование (Rita/ai-engineer/38 §0.5, f11-1-2, D-485m): формула из ответа модели или источника → выражение →
-- связывание обозначений с величинами задачи и проверенными константами → проверка размерности → расчёт → кандидат в
-- библиотеку методов. Порядок — Rita/brain/reasoning/RitaMethodDeterminize.php; здесь размерности, слова и константы.

-- Размерность основы единицы в основных величинах СИ (kg, m, s, A, K): «Н» = кг·м·с⁻².
CREATE TABLE IF NOT EXISTS rita_unit_dim (
  base  VARCHAR(20) NOT NULL PRIMARY KEY,
  dims  VARCHAR(60) NOT NULL,
  source VARCHAR(40) NOT NULL DEFAULT 'think-determinize'
);
DELETE FROM rita_unit_dim WHERE source = 'think-determinize';
REPLACE INTO rita_unit_dim (base, dims) VALUES
  ('м', 'm=1'), ('кг', 'kg=1'), ('с', 's=1'), ('А', 'A=1'), ('К', 'K=1'), ('°C', 'K=1'),
  ('м²', 'm=2'), ('м³', 'm=3'), ('м/с', 'm=1,s=-1'), ('м/с²', 'm=1,s=-2'), ('кг/м³', 'kg=1,m=-3'),
  ('Н', 'kg=1,m=1,s=-2'), ('Па', 'kg=1,m=-1,s=-2'), ('Дж', 'kg=1,m=2,s=-2'), ('Вт', 'kg=1,m=2,s=-3'),
  ('Н·м', 'kg=1,m=2,s=-2'), ('В', 'kg=1,m=2,s=-3,A=-1'), ('Ом', 'kg=1,m=2,s=-3,A=-2'), ('об/мин', 's=-1'), ('Гц', 's=-1'),
  ('рад/с', 's=-1'), ('Дж/(кг·°C)', 'm=2,s=-2,K=-1'), ('Н/м', 'kg=1,s=-2'), ('л', 'm=3');

-- Величина по слову описания: основа слова → единица-образец (её размерность — через rita_unit_dim) и единица показа.
CREATE TABLE IF NOT EXISTS rita_quantity_word (
  stem     VARCHAR(30) NOT NULL PRIMARY KEY,
  unit     VARCHAR(20) NOT NULL,
  shown    VARCHAR(20) NOT NULL DEFAULT '',
  factor   REAL        NOT NULL DEFAULT 1,
  source   VARCHAR(40) NOT NULL DEFAULT 'think-determinize'
);
DELETE FROM rita_quantity_word WHERE source = 'think-determinize';
REPLACE INTO rita_quantity_word (stem, unit, shown, factor) VALUES
  ('диаметр', 'м', 'мм', 1000), ('радиус', 'м', 'мм', 1000), ('толщин', 'м', 'мм', 1000), ('длин', 'м', 'мм', 1000),
  ('высот', 'м', 'м', 1), ('ширин', 'м', 'мм', 1000), ('прогиб', 'м', 'мм', 1000), ('напор', 'м', 'м', 1),
  ('крутящ', 'Н·м', 'Н·м', 1), ('момент', 'Н·м', 'Н·м', 1), ('мощн', 'Вт', 'кВт', 0.001),
  ('сил', 'Н', 'кН', 0.001), ('усили', 'Н', 'кН', 0.001), ('нагруз', 'Н', 'кН', 0.001),
  ('давлен', 'Па', 'МПа', 0.000001), ('напряжен', 'Па', 'МПа', 0.000001), ('модуль', 'Па', 'ГПа', 0.000000001),
  ('скорост', 'м/с', 'м/с', 1), ('частот', 'об/мин', 'об/мин', 1), ('врем', 'с', 'с', 1),
  ('масс', 'кг', 'кг', 1), ('плотност', 'кг/м³', 'кг/м³', 1), ('энерги', 'Дж', 'кДж', 0.001), ('теплот', 'Дж', 'кДж', 0.001),
  ('работ', 'Дж', 'кДж', 0.001), ('ток', 'А', 'А', 1), ('сопротивлен', 'Ом', 'Ом', 1), ('площад', 'м²', 'см²', 10000),
  ('объём', 'м³', 'л', 1000), ('расход', 'м³/с', 'м³/ч', 3600), ('подач', 'м³/с', 'м³/ч', 3600), ('температур', '°C', '°C', 1);

-- Обычные обозначения величин, если модель не пояснила символ: символ → единица-образец.
CREATE TABLE IF NOT EXISTS rita_symbol_hint (
  sym    VARCHAR(12) NOT NULL PRIMARY KEY,
  unit   VARCHAR(20) NOT NULL,
  source VARCHAR(40) NOT NULL DEFAULT 'think-determinize'
);
DELETE FROM rita_symbol_hint WHERE source = 'think-determinize';
REPLACE INTO rita_symbol_hint (sym, unit) VALUES
  ('T', 'Н·м'), ('M', 'Н·м'), ('Mk', 'Н·м'), ('P', 'Вт'), ('N', 'Вт'), ('F', 'Н'), ('n', 'об/мин'), ('Q', 'м³/с'),
  ('H', 'м'), ('U', 'В'), ('I', 'А'), ('R', 'Ом'), ('m', 'кг'), ('v', 'м/с'), ('p', 'Па'), ('t', 'с'),
  ('d', 'м'), ('D', 'м'), ('L', 'м'), ('l', 'м'), ('s', 'м'), ('h', 'м'), ('b', 'м'), ('A', 'м²'), ('V', 'м³'), ('E', 'Па');

-- Проверенные константы и допущения по умолчанию: символ(ы), слова описания, значение в СИ, единица показа, что это.
CREATE TABLE IF NOT EXISTS rita_method_const (
  id     VARCHAR(30)  NOT NULL PRIMARY KEY,
  syms   VARCHAR(80)  NOT NULL,
  words  VARCHAR(120) NOT NULL DEFAULT '',
  value  REAL         NOT NULL,
  unit   VARCHAR(20)  NOT NULL DEFAULT '',
  note_ru VARCHAR(200) NOT NULL,
  source VARCHAR(40)  NOT NULL DEFAULT 'think-determinize'
);
DELETE FROM rita_method_const WHERE source = 'think-determinize';
REPLACE INTO rita_method_const (id, syms, words, value, unit, note_ru) VALUES
  ('tau_steel', 'tau|tauk|taudop', 'касательн|кручен|срез', 25000000, 'МПа', 'допускаемое касательное напряжение (сталь 45, 20–30 МПа)'),
  ('sigma_steel', 'sigma|sigmadop|sigmap', 'растяж|допуска|допусти|напряжен', 120000000, 'МПа', 'допускаемое нормальное напряжение (сталь 45, 100–160 МПа)'),
  ('g', 'g', 'ускорен+свободн', 9.81, 'м/с²', 'ускорение свободного падения'),
  ('rho_water', 'rho', 'плотност', 1000, 'кг/м³', 'плотность воды'),
  ('c_water', 'c', 'теплоёмк|теплоемк', 4190, 'Дж/(кг·°C)', 'удельная теплоёмкость воды'),
  ('e_steel', 'E', 'упругост|модуль', 210000000000, 'ГПа', 'модуль упругости стали'),
  ('eta', 'eta', 'кпд|коэффициент полезного', 0.85, '', 'КПД (типичный для механического привода)'),
  ('k_safety', 'k|ks|n_t', 'запас', 1.5, '', 'коэффициент запаса прочности');

-- Обозначения из текста модели → имена выражения: греческие буквы, индексы.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'plan.determinize';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.determinize', 1, 10, 'greek', 'τ=tau|σ=sigma|ρ=rho|η=eta|ω=omega|φ=phi|μ=mu|α=alpha|β=beta|γ=gamma|λ=lambda|ε=eps|ν=nu|θ=theta|Δ=delta|δ=delta', 'греческие буквы → имена'),
  ('plan.determinize', 1, 20, 'where', 'где', 'слово, после которого модель поясняет обозначения'),
  ('plan.determinize', 1, 30, 'title', 'по формуле из предложения модели', 'название метода, собранного из предложения модели'),
  ('plan.determinize', 1, 40, 'repaired', 'показатель исправлен по размерности', 'пометка исправления формулы'),
  ('plan.determinize', 1, 50, 'dims_bad', 'размерность формулы не сходится с искомой величиной — формула отклонена', 'формула не прошла проверку единиц'),
  ('plan.determinize', 1, 60, 'units_ok', 'размерность проверена', 'пометка проверки единиц');
