-- Быт: безопасность в жизни — правила безопасности как понятия и их связи.
-- Род «правило безопасности» и четырнадцать правил-советов (работа с инструментом, вода, зимний водоём, плита, огонь,
-- электричество, дорога, лекарства, солнце, окно, незнакомец, поход, спорт, кухня), суть каждого — спокойный совет.
-- Членство в области dom:everyday. Метка строк — source = 'world:everyday/120'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Основы безопасности жизнедеятельности», 8 класс; правила пожарной и электробезопасности;
-- правила безопасности на воде и на льду; Большая российская энциклопедия.

DELETE FROM rita_concept WHERE source = 'world:everyday/120';
DELETE FROM rita_relation WHERE source = 'world:everyday/120';
DELETE FROM rita_essence WHERE source = 'world:everyday/120';
DELETE FROM rita_domain_member WHERE source = 'world:everyday/120';
DELETE FROM rita_wordform_exception WHERE lemma = 'огонь' AND gram = 'ins_sg';

-- У слова «огонь» основа косвенных падежей «огн-», поэтому творительный падеж — «огнём», а не «огонем».
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('огонь', 'ins_sg', 'огнём', 'мягкая основа косвенных падежей «огн-»');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:safety_rule', 'object', 'правило', '', 'безопасность:gen_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_tools', 'object', 'правило', '', 'безопасность:gen_sg при работа:prep_sg с инструмент:ins_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_water', 'object', 'правило', '', 'безопасность:gen_sg на вода:prep_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_ice', 'object', 'правило', '', 'безопасность:gen_sg на зимний:prep_sg_m водоём:prep_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_stove', 'object', 'правило', '', 'безопасность:gen_sg у плита:gen_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_fire', 'object', 'правило', '', 'безопасность:gen_sg с огонь:ins_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_electricity', 'object', 'правило', '', 'безопасность:gen_sg с электричество:ins_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_road', 'object', 'правило', '', 'безопасность:gen_sg на дорога:prep_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_medicine', 'object', 'правило', '', 'безопасность:gen_sg с лекарство:ins_pl', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_sun', 'object', 'правило', '', 'безопасность:gen_sg на солнце:prep_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_window', 'object', 'правило', '', 'безопасность:gen_sg с окно:ins_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_stranger', 'object', 'правило', '', 'безопасность:gen_sg с незнакомец:ins_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_hike', 'object', 'правило', '', 'безопасность:gen_sg в поход:prep_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_sport', 'object', 'правило', '', 'безопасность:gen_sg при занятие:prep_pl спорт:ins_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL),
  ('obj:rule_kitchen', 'object', 'правило', '', 'безопасность:gen_sg на кухня:prep_sg', 'n', 'kb', 'world:everyday/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:safety_rule', 'is_a', 'obj:knowledge', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:safety_rule', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_tools', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_tools', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_water', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_water', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_ice', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_ice', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_stove', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_stove', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_fire', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_fire', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_electricity', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_electricity', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_road', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_road', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_medicine', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_medicine', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_sun', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_sun', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_window', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_window', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_stranger', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_stranger', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_hike', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_hike', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_sport', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_sport', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_kitchen', 'is_a', 'obj:safety_rule', NULL, 1, 'kb', 'world:everyday/120', 'kb'),
  ('obj:rule_kitchen', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/120', 'kb'),
  ('obj:traffic_rules', 'is_a', 'obj:safety_rule', NULL, 2, 'kb', 'world:everyday/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:safety_rule', 1, 'essential', 'is_a', 'obj:knowledge', 'правило безопасности — короткое указание, которое помогает заранее убрать опасность и действовать спокойно', 'world:everyday/120'),
  ('obj:safety_rule', 2, 'fact', 'fact', '', 'Правило безопасности называет опасность, учит её избегать и подсказывает, как поступить, если беда всё-таки случилась.', 'world:everyday/120 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:rule_tools', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности при работе с инструментом — держи рабочее место свободным, пользуйся исправным инструментом по назначению и направляй острые кромки от себя', 'world:everyday/120'),
  ('obj:rule_water', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности на воде — купайся в разрешённых местах, не заплывай за буйки и следи за младшими', 'world:everyday/120'),
  ('obj:rule_ice', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности на зимнем водоёме — выходи на лёд только там, где толщину и прочность проверили взрослые, и держись подальше от промоин', 'world:everyday/120'),
  ('obj:rule_stove', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности у плиты — поворачивай ручки кастрюль внутрь, не оставляй готовку без присмотра и бери горячее прихваткой', 'world:everyday/120'),
  ('obj:rule_fire', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности с огнём — сохраняй спокойствие, вызывай пожарную охрану и выходи к ближайшему эвакуационному выходу, не пользуясь лифтом', 'world:everyday/120'),
  ('obj:rule_electricity', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности с электричеством — не трогай провода и розетки мокрыми руками, не перегружай сеть и выключай прибор перед ремонтом', 'world:everyday/120'),
  ('obj:rule_road', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности на дороге — переходи дорогу по пешеходному переходу, дожидайся зелёного сигнала светофора и убеждайся, что водитель тебя видит', 'world:everyday/120'),
  ('obj:rule_medicine', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности с лекарствами — храни их в закрытом месте, принимай только по назначению врача и проверяй срок годности', 'world:everyday/120'),
  ('obj:rule_sun', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности на солнце — носи головной убор, пей воду и прячься в тень в полуденную жару', 'world:everyday/120'),
  ('obj:rule_window', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности с окном — не опирайся на москитную сетку, ставь на створку блокиратор и не оставляй детей у открытого окна без присмотра', 'world:everyday/120'),
  ('obj:rule_stranger', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности с незнакомцем — не садись в чужую машину, не уходи с незнакомым человеком и расскажи о разговоре близким', 'world:everyday/120'),
  ('obj:rule_hike', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности в походе — сообщай близким маршрут, бери воду, тёплую одежду и аптечку и не сворачивай с тропы', 'world:everyday/120'),
  ('obj:rule_sport', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности при занятиях спортом — разминайся перед нагрузкой, подбирай обувь по погоде и пей воду в жару', 'world:everyday/120'),
  ('obj:rule_kitchen', 1, 'essential', 'is_a', 'obj:safety_rule', 'правило безопасности на кухне — мой руки перед едой, держи нож остриём от себя и убирай горячую посуду на устойчивую подставку', 'world:everyday/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday', 'obj:safety_rule', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_tools', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_water', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_ice', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_stove', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_fire', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_electricity', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_road', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_medicine', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_sun', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_window', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_stranger', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_hike', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_sport', 'world:everyday/120'),
  ('dom:everyday', 'obj:rule_kitchen', 'world:everyday/120');
