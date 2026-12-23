-- Материаловедение: связи понятий ветви — назначение материалов (used_for), происхождение (made_from), уточняющие
-- факты о неметаллах и строительных материалах, членство в области для общих понятий материалов. Сами понятия созданы
-- в 10-concepts.sql; здесь только связи и факты. Метка строк — source = 'world:materials/20'.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Источники сведений: Большая российская энциклопедия, статьи
-- «Бетон», «Кирпич», «Керамика», «Фанера», «Древесно-стружечная плита», «Резина», «Полиэтилен», «Нейлон», «Лак»,
-- «Краска»; ГОСТ 380-2005 (сталь Ст3), ГОСТ 19281-2014 (сталь 09Г2С), ГОСТ 5632-2014 (сталь 12Х18Н10Т),
-- ГОСТ 4543-2016 (сталь 40Х), ГОСТ 4784-2019 (сплавы АМг6 и Д16); ASM Handbook, том 1, Properties and Selection:
-- Irons, Steels, and High-Performance Alloys.

DELETE FROM rita_relation WHERE source = 'world:materials/20';
DELETE FROM rita_essence WHERE source = 'world:materials/20';
DELETE FROM rita_domain_member WHERE source = 'world:materials/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_st3', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:steel_st3', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:materials/20', 'kb'),
  ('obj:steel_09g2s', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:steel_09g2s', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:materials/20', 'kb'),
  ('obj:steel_12h18n10t', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:steel_40h', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:alloy_amg6', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:alloy_d16', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:brass', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:titanium', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:concrete', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:brick', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:ceramic', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:plywood', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:plywood', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:materials/20', 'kb'),
  ('obj:particleboard', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:rubber', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:composite', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:carbon_fiber', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:polyethylene', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:nylon', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:paint', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:varnish', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:powder_coat', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:stainless_steel', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:galvanized_steel', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:galvanized_steel', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:materials/20', 'kb'),
  ('obj:titanium', 'made_from', 'obj:ore', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:concrete', 'made_from', 'obj:substance', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:plywood', 'made_from', 'obj:wood', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:particleboard', 'made_from', 'obj:wood', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:rubber', 'made_from', 'obj:substance', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:polyethylene', 'made_from', 'obj:gas', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:nylon', 'made_from', 'obj:substance', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:paint', 'made_from', 'obj:substance', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:varnish', 'made_from', 'obj:solution', NULL, 1, 'kb', 'world:materials/20', 'kb'),
  ('obj:powder_coat', 'made_from', 'obj:substance', NULL, 1, 'kb', 'world:materials/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:concrete', 3, 'fact', 'fact', '', 'В состав бетона входят цемент, вода и заполнители, а прочность зависит от их соотношения и условий твердения.', 'world:materials/20'),
  ('obj:brick', 3, 'fact', 'fact', '', 'Кирпич бывает полнотелым и пустотелым; пустотелый легче и лучше сохраняет тепло.', 'world:materials/20'),
  ('obj:ceramic', 3, 'fact', 'fact', '', 'Керамика твёрдая и хрупкая, плохо проводит тепло и электричество.', 'world:materials/20'),
  ('obj:plywood', 3, 'fact', 'fact', '', 'Фанеру склеивают из нечётного числа слоёв шпона, чтобы лист не коробился.', 'world:materials/20'),
  ('obj:particleboard', 3, 'fact', 'fact', '', 'Древесно-стружечная плита боится влаги: при намокании она разбухает и теряет прочность.', 'world:materials/20'),
  ('obj:rubber', 3, 'fact', 'fact', '', 'Резина хорошо растягивается и возвращает форму, поэтому её применяют для шин и уплотнений.', 'world:materials/20'),
  ('obj:composite', 3, 'fact', 'fact', '', 'Свойства композита зависят от свойств компонентов, их количества и расположения.', 'world:materials/20'),
  ('obj:carbon_fiber', 3, 'fact', 'fact', '', 'Углепластик прочен вдоль волокон и слабее сопротивляется нагрузке поперёк них.', 'world:materials/20'),
  ('obj:polyethylene', 3, 'fact', 'fact', '', 'Полиэтилен стоек к воде и многим химикатам, но стареет под действием ультрафиолета.', 'world:materials/20'),
  ('obj:nylon', 3, 'fact', 'fact', '', 'Нейлоновое волокно обладает высокой прочностью и износостойкостью.', 'world:materials/20'),
  ('obj:paint', 3, 'fact', 'fact', '', 'Краска защищает поверхность от влаги и коррозии и придаёт ей цвет.', 'world:materials/20'),
  ('obj:varnish', 3, 'fact', 'fact', '', 'Лак наносят тонким слоем; он защищает поверхность, но сохраняет её рисунок.', 'world:materials/20'),
  ('obj:powder_coat', 3, 'fact', 'fact', '', 'Порошковую краску наносят на поверхность в виде сухого порошка, а затем отверждают нагревом.', 'world:materials/20'),
  ('obj:stainless_steel', 3, 'fact', 'fact', '', 'Нержавеющая сталь обычно содержит не менее 10,5 процента хрома.', 'world:materials/20'),
  ('obj:galvanized_steel', 3, 'fact', 'fact', '', 'Цинк защищает сталь даже на повреждённых участках, потому что разрушается раньше железа.', 'world:materials/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.materials', 'obj:material', 'world:materials/20'),
  ('dom:technology.materials', 'obj:wood', 'world:materials/20'),
  ('dom:technology.materials', 'obj:plastic', 'world:materials/20'),
  ('dom:technology.materials', 'obj:glass', 'world:materials/20'),
  ('dom:technology.materials', 'obj:metal', 'world:materials/20'),
  ('dom:technology.materials', 'obj:steel', 'world:materials/20'),
  ('dom:technology.materials', 'obj:alloy', 'world:materials/20'),
  ('dom:technology.materials', 'obj:iron', 'world:materials/20'),
  ('dom:technology.materials', 'obj:carbon', 'world:materials/20'),
  ('dom:technology.materials', 'obj:aluminium', 'world:materials/20'),
  ('dom:technology.materials', 'obj:copper', 'world:materials/20');
