-- Медицина: причины в теле — события и причинные связи тела, движений, болезни и защиты (бег и сердце, работа
-- мышц, вирус и температура, прививка и иммунитет, мытьё рук и микробы, сон и силы, спорт, больница и медсестра).
-- Только справочно (Rita/docs/23-SAFETY.md): без доз, схем и назначений. Метка строк — source = 'world:medicine/30';
-- договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:medicine/30';
DELETE FROM rita_relation WHERE source = 'world:medicine/30';
DELETE FROM rita_essence WHERE source = 'world:medicine/30';
DELETE FROM rita_event WHERE source = 'world:medicine/30';
DELETE FROM rita_causal WHERE source = 'world:medicine/30';
DELETE FROM rita_measure WHERE source LIKE 'world:medicine/30%';
DELETE FROM rita_domain_member WHERE source = 'world:medicine/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:body_temperature', 'object', 'температура', '', 'тело:gen_sg', 'f', 'kb', 'world:medicine/30', 'kb', NULL),
  ('obj:hospital', 'object', 'больница', '', '', 'f', 'kb', 'world:medicine/30', 'kb', NULL),
  ('obj:nurse', 'object', 'медсестра', '', '', 'f', 'kb', 'world:medicine/30', 'kb', NULL),
  ('obj:sport', 'object', 'спорт', '', '', 'm', 'kb', 'world:medicine/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:body_temperature', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:medicine/30', 'kb'),
  ('obj:hospital', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:medicine/30', 'kb'),
  ('obj:nurse', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:medicine/30', 'kb'),
  ('obj:sport', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:medicine/30', 'kb'),
  ('obj:sport', 'used_for', 'act:move', NULL, 2, 'kb', 'world:medicine/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:body_temperature', 1, 'essential', 'has_quality', 'obj:human', 'температура тела — величина, характеризующая тепловое состояние организма', 'world:medicine/30'),
  ('obj:body_temperature', 2, 'fact', 'fact', '', 'Температура тела зависит от места измерения и времени суток.', 'world:medicine/30'),
  ('obj:hospital', 1, 'essential', 'has_quality', 'obj:human', 'больница — место, где врачи и медсёстры помогают больным, обследуют и лечат их', 'world:medicine/30'),
  ('obj:hospital', 2, 'fact', 'fact', '', 'В больнице работают врачи и медсёстры, а обследование и лечение назначает врач.', 'world:medicine/30'),
  ('obj:nurse', 1, 'essential', 'has_quality', 'obj:human', 'медсестра — специалист, который ухаживает за больными и помогает врачу', 'world:medicine/30'),
  ('obj:nurse', 2, 'fact', 'fact', '', 'Медсестра измеряет температуру и другие показатели состояния больного.', 'world:medicine/30'),
  ('obj:sport', 1, 'essential', 'has_quality', 'obj:human', 'спорт — деятельность, включающая тренировки и соревнования по установленным правилам', 'world:medicine/30'),
  ('obj:sport', 2, 'fact', 'fact', '', 'Регулярные физические нагрузки укрепляют мышцы и сердце.', 'world:medicine/30');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:body_needs_oxygen', 'obj:organism', 'sg', 'расходовать', 'больше кислород:gen_sg', 0, NULL, 'world:medicine/30'),
  ('ev:muscles_work', 'obj:muscle', 'pl', 'тренироваться', 'регулярно', 0, NULL, 'world:medicine/30'),
  ('ev:muscles_strong', 'obj:muscle', 'pl', 'укрепляться', '', 0, 'крепкий', 'world:medicine/30'),
  ('ev:virus_enters', 'obj:virus', 'sg', 'попадать/попасть', 'в организм:acc_sg', 0, NULL, 'world:medicine/30'),
  ('ev:virus_causes_illness', 'obj:virus', 'sg', 'вызывать/вызвать', 'болезнь:acc_sg', 0, NULL, 'world:medicine/30'),
  ('ev:temperature_rises', 'obj:body_temperature', 'sg', 'подниматься/подняться', '', 0, 'высокий', 'world:medicine/30'),
  ('ev:vaccination_done', 'word:кто-то', 'sg', 'делать/сделать', 'прививка:acc_sg', 0, NULL, 'world:medicine/30'),
  ('ev:immunity_forms', 'obj:immunity', 'sg', 'вырабатываться', '', 0, NULL, 'world:medicine/30'),
  ('ev:wash_hands', 'word:кто-то', 'sg', 'промывать/промыть', 'рука:acc_pl', 0, NULL, 'world:medicine/30'),
  ('ev:microbes_die', 'obj:microbe', 'pl', 'смываться', 'с рука:gen_pl', 0, NULL, 'world:medicine/30'),
  ('ev:sleep_enough', 'obj:human', 'sg', 'высыпаться', '', 0, 'бодрый', 'world:medicine/30'),
  ('ev:strength_restored', 'obj:vigor', 'pl', 'восстанавливаться', '', 0, NULL, 'world:medicine/30'),
  ('ev:human_goes_hospital', 'obj:human', 'sg', 'обращаться/обратиться', 'в больница:acc_sg', 0, NULL, 'world:medicine/30'),
  ('ev:nurse_measures_temp', 'obj:nurse', 'sg', 'измерять/измерить', 'температура:acc_sg тело:gen_sg', 0, NULL, 'world:medicine/30'),
  ('ev:sport_activity', 'obj:human', 'sg', 'заниматься/заняться', 'спорт:ins_sg', 0, NULL, 'world:medicine/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:human_runs', 'ev:body_needs_oxygen', 1, 'world:medicine/30'),
  ('ev:sport_activity', 'ev:muscles_work', 2, 'world:medicine/30'),
  ('ev:muscles_work', 'ev:muscles_strong', 1, 'world:medicine/30'),
  ('ev:virus_enters', 'ev:virus_causes_illness', 1, 'world:medicine/30'),
  ('ev:virus_causes_illness', 'ev:human_sick', 1, 'world:medicine/30'),
  ('ev:human_sick', 'ev:temperature_rises', 1, 'world:medicine/30'),
  ('ev:vaccination_done', 'ev:immunity_forms', 1, 'world:medicine/30'),
  ('ev:wash_hands', 'ev:microbes_die', 1, 'world:medicine/30'),
  ('ev:sleep_enough', 'ev:strength_restored', 1, 'world:medicine/30'),
  ('ev:human_sick', 'ev:human_goes_hospital', 1, 'world:medicine/30'),
  ('ev:human_goes_hospital', 'ev:doctor_treats', 1, 'world:medicine/30'),
  ('ev:human_goes_hospital', 'ev:nurse_measures_temp', 2, 'world:medicine/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.medicine', 'obj:body_temperature', 'world:medicine/30'),
  ('dom:science.medicine', 'obj:hospital', 'world:medicine/30'),
  ('dom:science.medicine', 'obj:nurse', 'world:medicine/30'),
  ('dom:science.medicine', 'obj:sport', 'world:medicine/30');
