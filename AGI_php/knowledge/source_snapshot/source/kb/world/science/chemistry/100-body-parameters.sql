-- Химия: вещества в организме и питании, параметры (source = 'world:chemistry/100').
-- Органические и минеральные вещества в организме: клетчатка, минеральные вещества, вода, углеводы, белки, жиры,
-- витамины; события усвоения и причинные цепочки, связи с питанием. Параметры — энергетическая ценность питательных
-- веществ и содержание воды и минеральных веществ в теле.
-- Понятия задачи 1 (60-organic.sql) и чужие понятия картины мира здесь только используются и получают членство/связи.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Г. Е. Рудзитис, Ф. Г. Фельдман, «Химия. 9 класс»; учебник биологии, 8 класс, раздел «Питание и
-- пищеварение»; справочник по физиологии человека.

DELETE FROM rita_concept WHERE source = 'world:chemistry/100';
DELETE FROM rita_relation WHERE source = 'world:chemistry/100';
DELETE FROM rita_essence WHERE source = 'world:chemistry/100';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/100';
DELETE FROM rita_event WHERE source = 'world:chemistry/100';
DELETE FROM rita_causal WHERE source = 'world:chemistry/100';
DELETE FROM rita_measure WHERE source = 'world:chemistry/100';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mineral_substance', 'object', 'вещество', 'минеральный', '', 'n', 'kb', 'world:chemistry/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mineral_substance', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:salt', 'is_a', 'obj:mineral_substance', NULL, 2, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:bone', 'made_from', 'obj:mineral_substance', NULL, 2, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:muscle', 'made_from', 'obj:protein', NULL, 1, 'kb', 'world:chemistry/100', 'kb'),
  -- Вода — не деталь тела, а вещество его состава (made_from, qty — доля в процентах массы): неотъемлемая
  -- составляющая без своей формы и места, в отличие от органов (has_part). Пересмотр руководителя, D-159.
  ('obj:human', 'made_from', 'obj:water', 60, 1, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:human', 'made_from', 'obj:protein', NULL, 2, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:human', 'made_from', 'obj:fat', NULL, 3, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:human', 'made_from', 'obj:mineral_substance', 4, 4, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:water', 'used_for', 'act:live', NULL, 1, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:mineral_substance', 'used_for', 'act:live', NULL, 1, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:carbohydrate', 'used_for', 'act:live', NULL, 1, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:carbohydrate', 'used_for', 'act:move', NULL, 2, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:protein', 'used_for', 'act:live', NULL, 2, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:fat', 'used_for', 'act:keep_warm', NULL, 3, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:vitamin', 'used_for', 'act:live', NULL, 1, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:cellulose', 'used_for', 'act:live', NULL, 2, 'kb', 'world:chemistry/100', 'kb'),
  ('obj:salt', 'used_for', 'act:live', NULL, 1, 'kb', 'world:chemistry/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mineral_substance', 1, 'essential', 'is_a', 'obj:substance', 'минеральное вещество — неорганическое вещество, которое организм получает с пищей и использует для работы и построения тканей', 'world:chemistry/100'),
  ('obj:mineral_substance', 2, 'fact', 'fact', '', 'К минеральным веществам относят кальций, фосфор, калий, натрий, железо и цинк.', 'world:chemistry/100'),
  ('obj:water', 4, 'fact', 'fact', '', 'Вода составляет около шестидесяти процентов массы тела взрослого человека.', 'world:chemistry/100'),
  ('obj:salt', 3, 'fact', 'fact', '', 'Поваренная соль служит источником натрия и хлора, которые нужны организму для работы клеток.', 'world:chemistry/100'),
  ('obj:carbohydrate', 4, 'fact', 'fact', '', 'В пищеварительной системе углеводы расщепляются до глюкозы, которая служит источником энергии.', 'world:chemistry/100'),
  ('obj:glucose', 4, 'fact', 'fact', '', 'Глюкоза переносится кровью к клеткам, где окисляется и даёт энергию.', 'world:chemistry/100'),
  ('obj:starch', 4, 'fact', 'fact', '', 'Крахмал пищи расщепляется в пищеварительной системе до глюкозы.', 'world:chemistry/100'),
  ('obj:sugar', 4, 'fact', 'fact', '', 'Сахар пищи расщепляется до глюкозы и служит источником энергии.', 'world:chemistry/100'),
  ('obj:cellulose', 4, 'fact', 'fact', '', 'Клетчатка не переваривается организмом человека, но помогает продвижению пищи по кишечнику.', 'world:chemistry/100'),
  ('obj:protein', 4, 'fact', 'fact', '', 'Белки пищи расщепляются до аминокислот, из которых организм строит собственные белки.', 'world:chemistry/100'),
  ('obj:amino_acid', 4, 'fact', 'fact', '', 'Аминокислоты, полученные из белков пищи, служат материалом для построения мышц и других тканей.', 'world:chemistry/100'),
  ('obj:fat', 4, 'fact', 'fact', '', 'Жиры служат запасом энергии и участвуют в построении клеточных мембран.', 'world:chemistry/100'),
  ('obj:vitamin', 3, 'fact', 'fact', '', 'Некоторые витамины входят в состав коферментов и участвуют в обмене веществ.', 'world:chemistry/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:mineral_substance', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:water', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:salt', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:carbohydrate', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:sugar', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:starch', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:protein', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:fat', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:amino_acid', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:glucose', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:cellulose', 'world:chemistry/100'),
  ('dom:science.chemistry', 'obj:vitamin', 'world:chemistry/100');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:chem_carb_digests100', 'obj:carbohydrate', 'pl', 'расщепляться/расщепиться', 'в организме', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_glucose_forms100', 'obj:glucose', 'sg', 'образовываться/образоваться', 'при расщеплении углеводов', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_glucose_absorbed100', 'obj:glucose', 'sg', 'всасываться/всосаться', 'в кровь', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_glucose_oxidized100', 'obj:glucose', 'sg', 'окисляться/окислиться', 'в клетках', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_energy_released100', 'obj:energy', 'sg', 'выделяться/выделиться', 'при окислении глюкозы', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_body_gets_energy100', 'obj:organism', 'sg', 'получать/получить', 'энергию из углеводов', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_protein_digests100', 'obj:protein', 'sg', 'расщепляться/расщепиться', 'до аминокислот', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_amino_absorbed100', 'obj:amino_acid', 'pl', 'всасываться/всосаться', 'в кровь', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_muscle_builds100', 'obj:muscle', 'pl', 'строиться/построиться', 'из аминокислот', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_muscle_grows100', 'obj:muscle', 'pl', 'расти/вырасти', '', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_excess_energy_fat100', 'obj:energy', 'sg', 'превращаться/превратиться', 'в жир при избытке', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_fat_stores100', 'obj:fat', 'sg', 'откладываться/отложиться', 'в организме как запас', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_fat_oxidized100', 'obj:fat', 'sg', 'окисляться/окислиться', 'при недостатке углеводов', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_cellulose_passes100', 'obj:cellulose', 'sg', 'проходить/пройти', 'через кишечник', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_food_moves100', 'obj:food', 'sg', 'продвигаться/продвинуться', 'по кишечнику', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_body_water_dissolves100', 'obj:water', 'sg', 'растворять/растворить', 'вещества в организме', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_body_water_carries100', 'obj:water', 'sg', 'переносить/перенести', 'вещества по организму', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_mineral_absorbed100', 'obj:mineral_substance', 'pl', 'всасываться/всосаться', 'в кишечнике', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_mineral_bones100', 'obj:mineral_substance', 'pl', 'входить/войти', 'в состав костей', 0, NULL, 'world:chemistry/100'),
  ('ev:chem_vitamin_enzymes100', 'obj:vitamin', 'pl', 'входить/войти', 'в состав кофермент:gen_pl', 0, NULL, 'world:chemistry/100');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chem_carb_digests100', 'ev:chem_glucose_forms100', 1, 'world:chemistry/100'),
  ('ev:chem_glucose_forms100', 'ev:chem_glucose_absorbed100', 1, 'world:chemistry/100'),
  ('ev:chem_glucose_absorbed100', 'ev:chem_glucose_oxidized100', 1, 'world:chemistry/100'),
  ('ev:chem_glucose_oxidized100', 'ev:chem_energy_released100', 1, 'world:chemistry/100'),
  ('ev:chem_carb_digests100', 'ev:chem_body_gets_energy100', 2, 'world:chemistry/100'),
  ('ev:chem_body_gets_energy100', 'ev:body_energy', 4, 'world:chemistry/100'),
  ('ev:chem_protein_digests100', 'ev:chem_amino_absorbed100', 1, 'world:chemistry/100'),
  ('ev:chem_amino_absorbed100', 'ev:chem_muscle_builds100', 1, 'world:chemistry/100'),
  ('ev:chem_muscle_builds100', 'ev:chem_muscle_grows100', 1, 'world:chemistry/100'),
  ('ev:chem_excess_energy_fat100', 'ev:chem_fat_stores100', 1, 'world:chemistry/100'),
  ('ev:chem_fat_oxidized100', 'ev:chem_energy_released100', 2, 'world:chemistry/100'),
  ('ev:chem_cellulose_passes100', 'ev:chem_food_moves100', 1, 'world:chemistry/100'),
  ('ev:chem_body_water_dissolves100', 'ev:chem_body_water_carries100', 1, 'world:chemistry/100'),
  ('ev:chem_mineral_absorbed100', 'ev:chem_mineral_bones100', 1, 'world:chemistry/100'),
  ('ev:chem_vitamin_enzymes100', 'ev:enzymes_speed', 2, 'world:chemistry/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'share_in_body', 'содержание в организме', 60, 1, '%', 'у взрослого человека; зависит от возраста и телосложения', 'kb', 'world:chemistry/100 — учебник биологии, 8 класс, раздел «Питание и пищеварение»'),
  ('obj:mineral_substance', 'share_in_body', 'содержание в организме', 4, 1, '%', 'около четырёх процентов массы тела взрослого человека; главным образом в костях и тканях', 'kb', 'world:chemistry/100 — учебник биологии, 8 класс, раздел «Питание и пищеварение»'),
  ('obj:protein', 'energy_value', 'энергетическая ценность', 17, 1, 'кДж/г', 'усреднённое значение для белков пищи', 'kb', 'world:chemistry/100 — учебник биологии, 8 класс, раздел «Питание и пищеварение»'),
  ('obj:carbohydrate', 'energy_value', 'энергетическая ценность', 17, 1, 'кДж/г', 'усреднённое значение для усвояемых углеводов', 'kb', 'world:chemistry/100 — учебник биологии, 8 класс, раздел «Питание и пищеварение»'),
  ('obj:sugar', 'energy_value', 'энергетическая ценность', 17, 1, 'кДж/г', 'усреднённое значение для сахарозы', 'kb', 'world:chemistry/100 — учебник биологии, 8 класс, раздел «Питание и пищеварение»'),
  ('obj:starch', 'energy_value', 'энергетическая ценность', 17, 1, 'кДж/г', 'усреднённое значение для крахмала', 'kb', 'world:chemistry/100 — учебник биологии, 8 класс, раздел «Питание и пищеварение»'),
  ('obj:fat', 'energy_value', 'энергетическая ценность', 389, 10, 'кДж/г', 'усреднённое значение для жиров пищи', 'kb', 'world:chemistry/100 — учебник биологии, 8 класс, раздел «Питание и пищеварение»'),
  ('obj:ethanol', 'energy_value', 'энергетическая ценность', 297, 10, 'кДж/г', 'для чистого этанола', 'kb', 'world:chemistry/100 — справочник по физиологии человека, обмен веществ');
