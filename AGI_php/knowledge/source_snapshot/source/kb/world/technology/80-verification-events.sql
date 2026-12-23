-- Техника: проверка родов и события, которые их различают. Здесь — место состояний вещества в области техники,
-- связи существующих понятий с родами (лёд, вода, нефть, ископаемое топливо), события поведения материалов
-- (газ сжимается и нагревается, налитая жидкость принимает форму сосуда, твёрдое тело сохраняет форму, металл
-- проводит ток, дерево мокнет и плавает, металл тонет). Это опора для вопросов «X — это Y?»: по связям видно, что с чем
-- совместимо, а что спутано. Метка строк — source = 'world:technology/80'.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Источники сведений: учебник физики, 7–8 класс, разделы
-- о строении вещества и давлении; учебник химии, 8 класс, состояния вещества; Большая российская энциклопедия,
-- статьи «Металлы», «Древесина», «Нефть», «Вода». Понятия уже заведены в Rita/kb: газ, жидкость, твёрдое тело —
-- в chemistry/20, материалы и ресурсы — в 60-materials-resources.sql.

DELETE FROM rita_relation WHERE source = 'world:technology/80';
DELETE FROM rita_domain_member WHERE source = 'world:technology/80';
DELETE FROM rita_event WHERE source = 'world:technology/80';
DELETE FROM rita_causal WHERE source = 'world:technology/80';

-- Состояния вещества — тоже предмет техники: с ними работают насосы, печи, прессы и холодильники.
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:gas', 'world:technology/80'),
  ('dom:technology', 'obj:liquid', 'world:technology/80'),
  ('dom:technology', 'obj:solid_body', 'world:technology/80');

-- Ссылки существующих понятий на роды-состояния: у понятия остаётся ближайший род, состояние — дополнительная роль.
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ice', 'is_a', 'obj:solid_body', NULL, 2, 'kb', 'world:technology/80', 'kb'),
  ('obj:water', 'is_a', 'obj:liquid', NULL, 2, 'kb', 'world:technology/80', 'kb'),
  ('obj:oil', 'is_a', 'obj:liquid', NULL, 4, 'kb', 'world:technology/80', 'kb'),
  ('obj:fossil_fuel', 'is_a', 'obj:fuel', NULL, 3, 'kb', 'world:technology/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:tech80_gas_compresses', 'obj:gas', 'sg', 'сжиматься/сжаться', '', 0, NULL, 'world:technology/80'),
  ('ev:tech80_gas_heats', 'obj:gas', 'sg', 'нагреваться/нагреться', '', 0, 'горячий', 'world:technology/80'),
  ('ev:tech80_liquid_poured', 'word:кто-то', 'sg', 'наливать/налить', 'жидкость:acc_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_liquid_takes_shape', 'obj:liquid', 'sg', 'принимать/принять', 'форма:acc_sg сосуд:gen_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_solid_keeps_shape', 'obj:solid_body', 'sg', 'сохранять/сохранить', 'форма:acc_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_metal_conducts_current', 'obj:metal', 'sg', 'проводить/провести', 'электричество:acc_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_metal_heats', 'obj:metal', 'sg', 'нагреваться/нагреться', '', 0, 'горячий', 'world:technology/80'),
  ('ev:tech80_water_on_wood', 'obj:water', 'sg', 'попадать/попасть', 'на дерево:acc_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_wood_wets', 'obj:wood', 'sg', 'мокнуть', '', 0, 'мокрый', 'world:technology/80'),
  ('ev:tech80_wood_in_water', 'obj:wood', 'sg', 'оказываться/оказаться', 'в вода:prep_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_wood_floats', 'obj:wood', 'sg', 'плавать', 'на вода:prep_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_metal_in_water', 'obj:metal', 'sg', 'оказываться/оказаться', 'в вода:prep_sg', 0, NULL, 'world:technology/80'),
  ('ev:tech80_metal_sinks', 'obj:metal', 'sg', 'тонуть', '', 0, NULL, 'world:technology/80');

-- Затвердевший в форме бетон сохраняет приданную ему форму: это тот же переход жидкости в твёрдое тело,
-- поэтому причина — твердение бетона (ev:mat_concrete_hardens из world:materials/30).
REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:tech80_gas_compresses', 'ev:tech80_gas_heats', 1, 'world:technology/80'),
  ('ev:tech80_liquid_poured', 'ev:tech80_liquid_takes_shape', 1, 'world:technology/80'),
  ('ev:mat_concrete_hardens', 'ev:tech80_solid_keeps_shape', 1, 'world:technology/80'),
  ('ev:tech80_metal_conducts_current', 'ev:tech80_metal_heats', 1, 'world:technology/80'),
  ('ev:tech80_water_on_wood', 'ev:tech80_wood_wets', 1, 'world:technology/80'),
  ('ev:tech80_wood_in_water', 'ev:tech80_wood_floats', 1, 'world:technology/80'),
  ('ev:tech80_metal_in_water', 'ev:tech80_metal_sinks', 1, 'world:technology/80');
