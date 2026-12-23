-- Экология, раунд 18, задача 1: базовые понятия о факторах среды, популяциях,
-- потоках энергии и круговоротах веществ.
-- Метка строк — source = 'world:ecology/110'.
-- Источники: Большая российская энциклопедия, статьи «Абиотические факторы»,
-- «Биотические факторы», «Популяция», «Экологическая ниша», «Круговорот веществ»;
-- учебник биологии для 9 класса, разделы «Популяции» и «Экосистемы».

DELETE FROM rita_concept WHERE source = 'world:ecology/110';
DELETE FROM rita_relation WHERE source = 'world:ecology/110';
DELETE FROM rita_essence WHERE source = 'world:ecology/110';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:abiotic_factor', 'object', 'фактор', 'абиотический', '', 'm', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:biotic_factor', 'object', 'фактор', 'биотический', '', 'm', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:anthropogenic_factor', 'object', 'фактор', 'антропогенный', '', 'm', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:ecological_tolerance', 'object', 'толерантность', 'экологический', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:ecological_amplitude', 'object', 'амплитуда', 'экологический', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:population_growth', 'object', 'рост', 'популяционный', '', 'm', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:birth_rate', 'object', 'рождаемость', '', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:mortality_rate', 'object', 'смертность', '', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:population_age_structure', 'object', 'структура', 'возрастной', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:population_sex_structure', 'object', 'соотношение', '', 'пол:gen_pl', 'n', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:population_regulation', 'object', 'регуляция', 'популяционный', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:ecosystem_energy_flow', 'object', 'поток', 'энергетический', 'экосистема:gen_sg', 'm', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:ecological_pyramid', 'object', 'пирамида', 'экологический', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:biomass_pyramid', 'object', 'пирамида', '', 'биомасса:gen_sg', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:carbon_cycle', 'object', 'круговорот', 'углеродный', '', 'm', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:nitrogen_cycle', 'object', 'круговорот', 'азотный', '', 'm', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:mineralization', 'object', 'минерализация', '', '', 'f', 'kb', 'world:ecology/110', 'kb', NULL),
  ('obj:detritus', 'object', 'детрит', '', '', 'm', 'kb', 'world:ecology/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:abiotic_factor', 'is_a', 'obj:condition', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:biotic_factor', 'is_a', 'obj:condition', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:anthropogenic_factor', 'is_a', 'obj:condition', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_tolerance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_amplitude', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:population_growth', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:birth_rate', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:mortality_rate', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:population_age_structure', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:population_sex_structure', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:population_regulation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecosystem_energy_flow', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_pyramid', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:biomass_pyramid', 'is_a', 'obj:ecological_pyramid', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:carbon_cycle', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:nitrogen_cycle', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:mineralization', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:detritus', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:birth_rate', NULL, 1, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:mortality_rate', NULL, 2, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:population_age_structure', NULL, 3, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:population_sex_structure', NULL, 4, 'kb', 'world:ecology/110', 'kb'),
  ('obj:ecological_pyramid', 'has_part', 'obj:trophic_level', NULL, 1, 'kb', 'world:ecology/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:abiotic_factor', 1, 'essential', 'is_a', 'obj:condition', 'абиотический фактор — условие неживой природы, влияющее на организм или сообщество: температура, свет, вода и почва', 'world:ecology/110'),
  ('obj:biotic_factor', 1, 'essential', 'is_a', 'obj:condition', 'биотический фактор — воздействие живого организма или сообщества на другой организм или сообщество', 'world:ecology/110'),
  ('obj:anthropogenic_factor', 1, 'essential', 'is_a', 'obj:condition', 'антропогенный фактор — условие или воздействие, возникающее из деятельности человека и меняющее среду или живые системы', 'world:ecology/110'),
  ('obj:ecological_tolerance', 1, 'essential', 'is_a', 'obj:feature', 'экологическая толерантность — способность организма выдерживать определённые изменения условий среды', 'world:ecology/110'),
  ('obj:ecological_amplitude', 1, 'essential', 'is_a', 'obj:feature', 'экологическая амплитуда — диапазон значений фактора среды, в пределах которого может жить организм или вид', 'world:ecology/110'),
  ('obj:population_growth', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'популяционный рост — увеличение численности популяции за некоторый промежуток времени', 'world:ecology/110'),
  ('obj:birth_rate', 1, 'essential', 'is_a', 'obj:feature', 'рождаемость — число новых особей, появившихся в популяции за определённый промежуток времени', 'world:ecology/110'),
  ('obj:mortality_rate', 1, 'essential', 'is_a', 'obj:feature', 'смертность — число особей, погибших в популяции за определённый промежуток времени', 'world:ecology/110'),
  ('obj:population_age_structure', 1, 'essential', 'is_a', 'obj:feature', 'возрастная структура — распределение особей популяции по возрастным группам', 'world:ecology/110'),
  ('obj:population_sex_structure', 1, 'essential', 'is_a', 'obj:feature', 'соотношение полов — соотношение особей разного пола в популяции', 'world:ecology/110'),
  ('obj:population_regulation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'популяционная регуляция — изменение численности популяции под действием условий среды и взаимодействий организмов', 'world:ecology/110'),
  ('obj:ecosystem_energy_flow', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'энергетический поток экосистемы — передача энергии от источника через организмы разных трофических уровней', 'world:ecology/110'),
  ('obj:ecological_pyramid', 1, 'essential', 'is_a', 'obj:feature', 'экологическая пирамида — схема соотношения численности, биомассы или энергии на трофических уровнях', 'world:ecology/110'),
  ('obj:biomass_pyramid', 1, 'essential', 'is_a', 'obj:ecological_pyramid', 'пирамида биомассы — экологическая пирамида, показывающая массу живого вещества на разных трофических уровнях', 'world:ecology/110'),
  ('obj:carbon_cycle', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'углеродный круговорот — перемещение углерода между атмосферой, живыми организмами, почвой, водой и горными породами', 'world:ecology/110'),
  ('obj:nitrogen_cycle', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'азотный круговорот — перемещение азота между атмосферой, почвой, водой и живыми организмами', 'world:ecology/110'),
  ('obj:mineralization', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'минерализация — превращение органических веществ в неорганические соединения при разложении', 'world:ecology/110'),
  ('obj:detritus', 1, 'essential', 'is_a', 'obj:substance', 'детрит — мёртвое органическое вещество из остатков организмов и продуктов их жизнедеятельности', 'world:ecology/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:abiotic_factor', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:biotic_factor', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:anthropogenic_factor', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:ecological_tolerance', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:ecological_amplitude', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:population_growth', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:birth_rate', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:mortality_rate', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:population_age_structure', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:population_sex_structure', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:population_regulation', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:ecosystem_energy_flow', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:ecological_pyramid', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:biomass_pyramid', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:carbon_cycle', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:nitrogen_cycle', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:mineralization', 'world:ecology/110'),
  ('dom:science.biology.ecology', 'obj:detritus', 'world:ecology/110');
