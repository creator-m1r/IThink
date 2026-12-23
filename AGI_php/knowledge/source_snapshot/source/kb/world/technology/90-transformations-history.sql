-- Техника: превращения состояний вещества и групп материалов — история того, как одни вещи и вещества
-- становятся другими. Три цепи переходов: жидкость → твёрдое тело и обратно, газ ↔ жидкость, твёрдое тело →
-- жидкость → газ; природный материал → искусственный (руда → сталь, песок → стекло, глина → кирпич,
-- дерево → бумага, нефть → пластмасса); разрушение материалов и образование почвы (дерево гниёт, порода
-- разрушается). События связаны причинами и следствиями, часть опирается на уже записанные
-- события картины мира (ev:water_freezes, ev:water_evaporates, ev:fire_burns, ev:ore_smelted).
-- Плюс три шага истории техники после 1984 года (нанотрубки, графен, премия за графен).
-- Метка строк — source = 'world:technology/90'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Агрегатные состояния вещества», «Плавление»,
-- «Кристаллизация», «Испарение», «Конденсация», «Металлургия», «Стекло», «Керамика», «Бумага», «Пластмассы»,
-- «Выветривание», «Почва»; учебник физики, 8 класс, разделы о тепловых явлениях и агрегатных
-- состояниях; учебник химии, 8 класс, разделы о веществах и превращениях; Encyclopaedia Britannica, статьи
-- «Carbon nanotube», «Graphene»; Nobel Foundation, пресс-релиз о премии по физике 2010 года.

DELETE FROM rita_event WHERE source = 'world:technology/90';
DELETE FROM rita_causal WHERE source = 'world:technology/90';
DELETE FROM rita_history WHERE source = 'world:technology/90';
DELETE FROM rita_relation WHERE source = 'world:technology/90';
DELETE FROM rita_domain_member WHERE source = 'world:technology/90';

-- Связь групп: сталь — и металлический, и искусственный материал (первый род оставлен в 60-materials-resources.sql).
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel', 'is_a', 'obj:artificial_material', NULL, 3, 'kb', 'world:technology/90', 'kb');

-- Форма родительного падежа «песок → песка»: без неё речь скажет «из песока».
DELETE FROM rita_wordform_exception WHERE lemma = 'песок' AND gram = 'gen_sg';
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('песок', 'gen_sg', 'песка', 'беглая гласная');

-- Материалы и состояния вещества — предмет техники: с ними работают печи, холодильники, прессы и реакторы.
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:metal', 'world:technology/90'),
  ('dom:technology', 'obj:glass', 'world:technology/90'),
  ('dom:technology', 'obj:plastic', 'world:technology/90'),
  ('dom:technology', 'obj:paper', 'world:technology/90'),
  ('dom:technology', 'obj:brick', 'world:technology/90'),
  ('dom:technology', 'obj:sand', 'world:technology/90'),
  ('dom:technology', 'obj:clay', 'world:technology/90'),
  ('dom:technology', 'obj:rock', 'world:technology/90'),
  ('dom:technology', 'obj:soil', 'world:technology/90'),
  ('dom:technology', 'obj:coal', 'world:technology/90'),
  ('dom:technology', 'obj:natural_gas', 'world:technology/90');

-- События превращений: пара «настоящее/прошедшее совершенное», зависимые слова с формой, признак-состояние.
REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:tech90_cold_comes', 'word:холод', 'sg', 'наступать/наступить', '', 1, NULL, 'world:technology/90'),
  ('ev:tech90_liquid_cools', 'obj:liquid', 'sg', 'охлаждаться/охладиться', '', 0, 'холодный', 'world:technology/90'),
  ('ev:tech90_liquid_freezes', 'obj:liquid', 'sg', 'замерзать/замёрзнуть', '', 0, 'твёрдый', 'world:technology/90'),
  ('ev:tech90_solid_appears', 'obj:solid_body', 'sg', 'появляться/появиться', 'из жидкость:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_solid_heats', 'obj:solid_body', 'sg', 'нагреваться/нагреться', '', 0, 'горячий', 'world:technology/90'),
  ('ev:tech90_solid_melts', 'obj:solid_body', 'sg', 'плавиться/расплавиться', '', 0, 'жидкий', 'world:technology/90'),
  ('ev:tech90_liquid_forms', 'obj:liquid', 'sg', 'образовываться/образоваться', 'из твёрдый:gen_sg_n тело:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_gas_cools', 'obj:gas', 'sg', 'охлаждаться/охладиться', '', 0, 'холодный', 'world:technology/90'),
  ('ev:tech90_gas_liquefies', 'obj:gas', 'sg', 'превращаться/превратиться', 'в жидкость:acc_sg', 0, 'жидкий', 'world:technology/90'),
  ('ev:tech90_liquid_appears', 'obj:liquid', 'sg', 'появляться/появиться', 'из газ:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_liquid_evaporates', 'obj:liquid', 'sg', 'испаряться/испариться', '', 0, 'газообразный', 'world:technology/90'),
  ('ev:tech90_gas_appears', 'obj:gas', 'sg', 'появляться/появиться', 'из жидкость:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_steel_obtained', 'obj:steel', 'sg', 'получаться/получиться', 'из руда:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_wood_rots', 'obj:wood', 'sg', 'гнить/сгнить', '', 0, 'гнилой', 'world:technology/90'),
  ('ev:tech90_soil_forms', 'obj:soil', 'sg', 'образовываться/образоваться', 'из дерево:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_rock_weathers', 'obj:rock', 'sg', 'разрушаться/разрушиться', '', 0, 'рыхлый', 'world:technology/90'),
  ('ev:tech90_sand_appears', 'obj:sand', 'sg', 'появляться/появиться', 'из порода:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_sand_melts', 'obj:sand', 'sg', 'плавиться/расплавиться', '', 0, 'жидкий', 'world:technology/90'),
  ('ev:tech90_glass_appears', 'obj:glass', 'sg', 'появляться/появиться', 'из песок:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_clay_fired', 'word:кто-то', 'sg', 'обжигать/обжечь', 'глина:acc_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_brick_appears', 'obj:brick', 'sg', 'появляться/появиться', 'из глина:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_wood_processed', 'word:кто-то', 'sg', 'измельчать/измельчить', 'дерево:acc_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_paper_appears', 'obj:paper', 'sg', 'появляться/появиться', 'из дерево:gen_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_oil_refined', 'word:кто-то', 'sg', 'перерабатывать/переработать', 'нефть:acc_sg', 0, NULL, 'world:technology/90'),
  ('ev:tech90_plastic_appears', 'obj:plastic', 'sg', 'появляться/появиться', 'из нефть:gen_sg', 0, NULL, 'world:technology/90');

-- Причины и следствия: переход от состояния к состоянию и от группы к группе.
REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:tech90_cold_comes', 'ev:tech90_liquid_cools', 1, 'world:technology/90'),
  ('ev:tech90_liquid_cools', 'ev:tech90_liquid_freezes', 1, 'world:technology/90'),
  ('ev:tech90_liquid_freezes', 'ev:tech90_solid_appears', 1, 'world:technology/90'),
  ('ev:water_freezes', 'ev:tech90_solid_appears', 2, 'world:technology/90'),
  ('ev:fire_burns', 'ev:tech90_solid_heats', 1, 'world:technology/90'),
  ('ev:tech90_solid_heats', 'ev:tech90_solid_melts', 1, 'world:technology/90'),
  ('ev:tech90_solid_melts', 'ev:tech90_liquid_forms', 1, 'world:technology/90'),
  ('ev:tech90_cold_comes', 'ev:tech90_gas_cools', 1, 'world:technology/90'),
  ('ev:tech90_gas_cools', 'ev:tech90_gas_liquefies', 1, 'world:technology/90'),
  ('ev:tech80_gas_compresses', 'ev:tech90_gas_liquefies', 2, 'world:technology/90'),
  ('ev:tech90_gas_liquefies', 'ev:tech90_liquid_appears', 1, 'world:technology/90'),
  ('ev:fire_burns', 'ev:tech90_liquid_evaporates', 1, 'world:technology/90'),
  ('ev:water_evaporates', 'ev:tech90_liquid_evaporates', 2, 'world:technology/90'),
  ('ev:tech90_liquid_evaporates', 'ev:tech90_gas_appears', 1, 'world:technology/90'),
  ('ev:ore_smelted', 'ev:tech90_steel_obtained', 1, 'world:technology/90'),
  ('ev:tech80_wood_wets', 'ev:tech90_wood_rots', 1, 'world:technology/90'),
  ('ev:tech90_wood_rots', 'ev:tech90_soil_forms', 1, 'world:technology/90'),
  ('ev:water_freezes', 'ev:tech90_rock_weathers', 2, 'world:technology/90'),
  ('ev:tech90_rock_weathers', 'ev:tech90_sand_appears', 1, 'world:technology/90'),
  ('ev:fire_burns', 'ev:tech90_sand_melts', 1, 'world:technology/90'),
  ('ev:tech90_sand_melts', 'ev:tech90_glass_appears', 1, 'world:technology/90'),
  ('ev:fire_burns', 'ev:tech90_clay_fired', 1, 'world:technology/90'),
  ('ev:tech90_clay_fired', 'ev:tech90_brick_appears', 1, 'world:technology/90'),
  ('ev:tech90_wood_processed', 'ev:tech90_paper_appears', 1, 'world:technology/90'),
  ('ev:tech90_oil_refined', 'ev:tech90_plastic_appears', 1, 'world:technology/90');

-- История техники после 1984 года: углеродные наноматериалы.
REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology', 14, 1991, '1991', 'В 1991 году Сумио Иидзима наблюдал углеродные нанотрубки в электронном микроскопе.', 'obj:carbon', 'world:technology/90 — Encyclopaedia Britannica, статья «Carbon nanotube»'),
  ('dom:technology', 15, 2004, '2004', 'В 2004 году Андрей Гейм и Константин Новосёлов получили графен — слой углерода толщиной в один атом.', 'obj:carbon', 'world:technology/90 — Nobel Foundation, пресс-релиз о премии по физике 2010 года'),
  ('dom:technology', 16, 2010, '2010', 'В 2010 году Андрею Гейму и Константину Новосёлову присуждена Нобелевская премия по физике за исследования графена.', NULL, 'world:technology/90 — Nobel Foundation, пресс-релиз о премии по физике 2010 года');
