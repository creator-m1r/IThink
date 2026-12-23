-- Инженерное проектирование: события и причины слабых мест конструкции — перегрузка, потеря запаса прочности,
-- прогиб балки, работа ребра жёсткости, концентрация напряжений у острого угла, скругление, отсутствие шайбы,
-- коррозия и усталость металла, потеря устойчивости тонкой стенки, ошибка расчёта. События прочности техники —
-- в Rita/kb/world/technology/40-strength.sql: на них ссылаются причины этого файла.
-- Метка строк — source = 'world:engineering/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебники «Сопротивление материалов» и «Детали машин», Большая российская энциклопедия, статьи
-- «Сопротивление материалов», «Концентрация напряжений», «Усталость металлов».

DELETE FROM rita_event WHERE source = 'world:engineering/30';
DELETE FROM rita_causal WHERE source = 'world:engineering/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:load_exceeds_limit', 'obj:load', 'sg', 'превышать/превысить', 'допустимый:acc_sg_m предел:acc_sg', 0, NULL, 'world:engineering/30'),
  ('ev:safety_margin_falls', 'obj:safety_margin', 'sg', 'снижаться/снизиться', '', 0, NULL, 'world:engineering/30'),
  ('ev:beam_bends', 'obj:beam', 'sg', 'прогибаться/прогнуться', '', 0, NULL, 'world:engineering/30'),
  ('ev:stiffener_fitted', 'word:кто-то', 'sg', 'ставить/поставить', 'ребро:acc_sg жёсткость:gen_sg на балка:acc_sg', 0, NULL, 'world:engineering/30'),
  ('ev:beam_stiffens', 'obj:beam', 'sg', 'становиться/стать', 'жёсткий:ins_sg_f', 0, 'жёсткий', 'world:engineering/30'),
  ('ev:deflection_decreases', 'word:прогиб', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:engineering/30'),
  ('ev:sharp_corner_concentration', 'obj:stress_concentration', 'sg', 'возникать/возникнуть', 'у острый:gen_sg_m угол:gen_sg', 0, NULL, 'world:engineering/30'),
  ('ev:fillet_reduces_stress', 'obj:fillet', 'sg', 'снижать/снизить', 'концентрация:acc_sg напряжение:gen_pl', 0, NULL, 'world:engineering/30'),
  ('ev:stress_falls', 'obj:stress_mech', 'sg', 'снижаться/снизиться', '', 0, NULL, 'world:engineering/30'),
  ('ev:washer_missing', 'word:шайба', 'sg', 'отсутствовать', '', 0, NULL, 'world:engineering/30'),
  ('ev:joint_loosens', 'obj:joint', 'sg', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:engineering/30'),
  ('ev:joint_breaks', 'obj:joint', 'sg', 'разрушаться/разрушиться', '', 0, NULL, 'world:engineering/30'),
  ('ev:corrosion_thins_wall', 'word:коррозия', 'sg', 'уменьшать/уменьшить', 'толщина:acc_sg стенка:gen_sg', 0, NULL, 'world:engineering/30'),
  ('ev:metal_fatigues', 'obj:metal_fatigue', 'sg', 'накапливаться/накопиться', '', 0, NULL, 'world:engineering/30'),
  ('ev:crack_grows', 'word:трещина', 'sg', 'расти', '', 0, NULL, 'world:engineering/30'),
  ('ev:load_compresses_wall', 'obj:load', 'sg', 'сжимать/сжать', 'стенка:acc_sg', 0, NULL, 'world:engineering/30'),
  ('ev:thin_wall_buckles', 'word:стенка', 'sg', 'выпучиваться/выпучиться', '', 0, 'выпуклый', 'world:engineering/30'),
  ('ev:calculation_error', 'obj:calculation', 'sg', 'содержать', 'ошибка:acc_sg', 0, NULL, 'world:engineering/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:load_exceeds_limit', 'ev:safety_margin_falls', 1, 'world:engineering/30'),
  ('ev:load_exceeds_limit', 'ev:beam_bends', 2, 'world:engineering/30'),
  ('ev:safety_margin_falls', 'ev:part_breaks', 1, 'world:engineering/30'),
  ('ev:beam_bends', 'ev:part_breaks', 2, 'world:engineering/30'),
  ('ev:calculation_error', 'ev:safety_margin_falls', 3, 'world:engineering/30'),
  ('ev:stiffener_fitted', 'ev:beam_stiffens', 1, 'world:engineering/30'),
  ('ev:beam_stiffens', 'ev:deflection_decreases', 1, 'world:engineering/30'),
  ('ev:sharp_corner_concentration', 'ev:crack_appears', 1, 'world:engineering/30'),
  ('ev:fillet_reduces_stress', 'ev:stress_falls', 1, 'world:engineering/30'),
  ('ev:washer_missing', 'ev:joint_loosens', 1, 'world:engineering/30'),
  ('ev:joint_loosens', 'ev:joint_breaks', 1, 'world:engineering/30'),
  ('ev:corrosion_thins_wall', 'ev:part_weakens', 1, 'world:engineering/30'),
  ('ev:repeated_load', 'ev:metal_fatigues', 1, 'world:engineering/30'),
  ('ev:metal_fatigues', 'ev:crack_appears', 2, 'world:engineering/30'),
  ('ev:crack_appears', 'ev:crack_grows', 1, 'world:engineering/30'),
  ('ev:crack_grows', 'ev:part_breaks', 3, 'world:engineering/30'),
  ('ev:load_compresses_wall', 'ev:thin_wall_buckles', 1, 'world:engineering/30'),
  ('ev:thin_wall_buckles', 'ev:part_weakens', 2, 'world:engineering/30');
