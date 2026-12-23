-- Живые процессы: регуляция, болезнь, иммунитет, заживление, старение и смерть.
-- Качественная модель: числовые параметры не добавлены без проверенного источника и
-- согласованной модели сцены; переходы описаны стадиями, причинами и состояниями.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dbio/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dbio/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dbio/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dbio/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dbio/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dbio/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dbio/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dbio/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:thermoregulation', 'proc:homeostasis', 'proc:infection', 'proc:incubation',
  'proc:disease_course', 'proc:immune_response', 'proc:wound_healing',
  'proc:recovery', 'proc:aging', 'proc:death'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:thermoregulation', 'proc:homeostasis', 'proc:infection', 'proc:incubation',
  'proc:disease_course', 'proc:immune_response', 'proc:wound_healing',
  'proc:recovery', 'proc:aging', 'proc:death'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:thermoregulation', 'proc:homeostasis', 'proc:infection', 'proc:incubation',
  'proc:disease_course', 'proc:immune_response', 'proc:wound_healing',
  'proc:recovery', 'proc:aging', 'proc:death'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:thermoregulation', 'object', 'терморегуляция', '', '', 'f', 'kb', 'world:dynamics/dbio/30', 'kb', NULL),
  ('obj:homeostasis', 'object', 'гомеостаз', '', '', 'm', 'kb', 'world:dynamics/dbio/30', 'kb', NULL),
  ('obj:infection', 'object', 'заражение', '', '', 'n', 'kb', 'world:dynamics/dbio/30', 'kb', NULL),
  ('obj:incubation', 'object', 'инкубация', '', '', 'f', 'kb', 'world:dynamics/dbio/30', 'kb', NULL),
  ('obj:healing', 'object', 'заживление', '', '', 'n', 'kb', 'world:dynamics/dbio/30', 'kb', NULL),
  ('obj:recovery', 'object', 'выздоровление', '', '', 'n', 'kb', 'world:dynamics/dbio/30', 'kb', NULL),
  ('obj:aging', 'object', 'старение', '', '', 'n', 'kb', 'world:dynamics/dbio/30', 'kb', NULL),
  ('obj:death', 'object', 'смерть', '', '', 'f', 'kb', 'world:dynamics/dbio/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:thermoregulation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb'),
  ('obj:homeostasis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb'),
  ('obj:infection', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb'),
  ('obj:incubation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb'),
  ('obj:healing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb'),
  ('obj:recovery', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb'),
  ('obj:aging', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb'),
  ('obj:death', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:thermoregulation', 1, 'essential', 'is_a', 'obj:process', 'терморегуляция — поддержание теплового состояния организма с помощью регулирующих реакций', 'world:dynamics/dbio/30'),
  ('obj:homeostasis', 1, 'essential', 'is_a', 'obj:process', 'гомеостаз — поддержание относительно устойчивого внутреннего состояния организма', 'world:dynamics/dbio/30'),
  ('obj:infection', 1, 'essential', 'is_a', 'obj:process', 'заражение — попадание возбудителя болезни в организм и начало его взаимодействия с организмом', 'world:dynamics/dbio/30'),
  ('obj:incubation', 1, 'essential', 'is_a', 'obj:process', 'инкубация — период от заражения до появления признаков инфекционной болезни', 'world:dynamics/dbio/30'),
  ('obj:healing', 1, 'essential', 'is_a', 'obj:process', 'заживление — восстановление повреждённых тканей после раны', 'world:dynamics/dbio/30'),
  ('obj:recovery', 1, 'essential', 'is_a', 'obj:process', 'выздоровление — возвращение организма к состоянию здоровья после болезни', 'world:dynamics/dbio/30'),
  ('obj:aging', 1, 'essential', 'is_a', 'obj:process', 'старение — постепенное возрастное изменение организма в течение жизни', 'world:dynamics/dbio/30'),
  ('obj:death', 1, 'essential', 'is_a', 'obj:process', 'смерть — прекращение жизнедеятельности организма', 'world:dynamics/dbio/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:thermoregulation', 'терморегуляция', 'life', 'организм уравновешивает изменения теплового состояния регулирующими реакциями', 'world:dynamics/dbio/30'),
  ('proc:homeostasis', 'гомеостаз', 'life', 'организм поддерживает относительно устойчивое внутреннее состояние', 'world:dynamics/dbio/30'),
  ('proc:infection', 'заражение', 'life', 'возбудитель попадает в организм и начинает взаимодействовать с ним', 'world:dynamics/dbio/30'),
  ('proc:incubation', 'инкубация', 'life', 'после заражения проходит период до появления признаков болезни', 'world:dynamics/dbio/30'),
  ('proc:disease_course', 'течение болезни', 'life', 'болезнь изменяет состояние организма и может завершиться выздоровлением или смертью', 'world:dynamics/dbio/30'),
  ('proc:immune_response', 'иммунный ответ', 'life', 'иммунная система распознаёт чужеродное и противодействует ему', 'world:dynamics/dbio/30'),
  ('proc:wound_healing', 'заживление раны', 'life', 'повреждённые ткани постепенно восстанавливаются после раны', 'world:dynamics/dbio/30'),
  ('proc:recovery', 'выздоровление', 'life', 'организм возвращается от болезненного состояния к здоровью', 'world:dynamics/dbio/30'),
  ('proc:aging', 'старение', 'life', 'организм проходит возрастные изменения после зрелости', 'world:dynamics/dbio/30'),
  ('proc:death', 'смерть', 'life', 'жизнедеятельность организма прекращается', 'world:dynamics/dbio/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:thermoregulation', 'agent', 'obj:organism', 'организм'), ('proc:thermoregulation', 'object', 'obj:body_temperature', 'температура тела'),
  ('proc:homeostasis', 'agent', 'obj:organism', 'организм'), ('proc:homeostasis', 'object', 'obj:organism', 'внутреннее состояние организма'),
  ('proc:infection', 'agent', 'obj:virus', 'возбудитель'), ('proc:infection', 'object', 'obj:organism', 'организм'),
  ('proc:incubation', 'object', 'obj:organism', 'заражённый организм'),
  ('proc:disease_course', 'object', 'obj:organism', 'больной организм'),
  ('proc:immune_response', 'agent', 'obj:organism', 'организм'), ('proc:immune_response', 'object', 'obj:immune_reaction', 'иммунная реакция'), ('proc:immune_response', 'tool', 'obj:immune_cell', 'иммунная клетка'),
  ('proc:wound_healing', 'agent', 'obj:organism', 'организм'), ('proc:wound_healing', 'object', 'obj:wound', 'рана'),
  ('proc:recovery', 'object', 'obj:organism', 'организм'),
  ('proc:aging', 'object', 'obj:organism', 'организм'),
  ('proc:death', 'object', 'obj:organism', 'организм');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:thermoregulation', 'is_a', 'proc:a_feedback', 'отклонение теплового состояния вызывает уравновешивающую реакцию', 'world:dynamics/dbio/30'),
  ('proc:thermoregulation', 'concept', 'obj:thermoregulation', NULL, 'world:dynamics/dbio/30'),
  ('proc:thermoregulation', 'part_of', 'proc:homeostasis', NULL, 'world:dynamics/dbio/30'),
  ('proc:homeostasis', 'is_a', 'proc:a_equilibrium', NULL, 'world:dynamics/dbio/30'),
  ('proc:homeostasis', 'is_a', 'proc:a_feedback', 'регуляция возвращает внутренние величины к устойчивому состоянию', 'world:dynamics/dbio/30'),
  ('proc:homeostasis', 'concept', 'obj:homeostasis', NULL, 'world:dynamics/dbio/30'),
  ('proc:infection', 'is_a', 'proc:a_transformation', 'состояние организма изменяется после попадания возбудителя', 'world:dynamics/dbio/30'),
  ('proc:infection', 'concept', 'obj:infection', NULL, 'world:dynamics/dbio/30'),
  ('proc:infection', 'causes', 'proc:incubation', NULL, 'world:dynamics/dbio/30'),
  ('proc:incubation', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dbio/30'),
  ('proc:incubation', 'concept', 'obj:incubation', NULL, 'world:dynamics/dbio/30'),
  ('proc:incubation', 'causes', 'proc:disease_course', NULL, 'world:dynamics/dbio/30'),
  ('proc:disease_course', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dbio/30'),
  ('proc:disease_course', 'part_of', 'proc:infection', 'болезненное состояние следует за заражением', 'world:dynamics/dbio/30'),
  ('proc:disease_course', 'causes', 'proc:recovery', 'один из возможных исходов болезни', 'world:dynamics/dbio/30'),
  ('proc:disease_course', 'causes', 'proc:death', 'один из возможных исходов тяжёлой болезни', 'world:dynamics/dbio/30'),
  ('proc:immune_response', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dbio/30'),
  ('proc:immune_response', 'prevents', 'proc:disease_course', 'иммунный ответ может препятствовать развитию болезни', 'world:dynamics/dbio/30'),
  ('proc:wound_healing', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dbio/30'),
  ('proc:wound_healing', 'concept', 'obj:healing', NULL, 'world:dynamics/dbio/30'),
  ('proc:wound_healing', 'enables', 'proc:recovery', NULL, 'world:dynamics/dbio/30'),
  ('proc:recovery', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dbio/30'),
  ('proc:recovery', 'concept', 'obj:recovery', NULL, 'world:dynamics/dbio/30'),
  ('proc:recovery', 'opposite', 'proc:disease_course', NULL, 'world:dynamics/dbio/30'),
  ('proc:aging', 'is_a', 'proc:a_lifecycle', NULL, 'world:dynamics/dbio/30'),
  ('proc:aging', 'concept', 'obj:aging', NULL, 'world:dynamics/dbio/30'),
  ('proc:aging', 'causes', 'proc:death', 'старение относится к жизненному циклу и может предшествовать смерти', 'world:dynamics/dbio/30'),
  ('proc:death', 'is_a', 'proc:a_change', 'прекращение жизнедеятельности — необратимое изменение состояния', 'world:dynamics/dbio/30'),
  ('proc:death', 'concept', 'obj:death', NULL, 'world:dynamics/dbio/30');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:incubation', 'part_of', 'proc:disease_course', NULL, 'world:dynamics/dbio/30'),
  ('proc:immune_response', 'part_of', 'proc:homeostasis', 'защита поддерживает устойчивость организма', 'world:dynamics/dbio/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:organism', 'здоровый', 'больной', 'proc:disease_course', 'болезнь нарушила нормальную жизнедеятельность организма', '', 1, 'world:dynamics/dbio/30'),
  ('obj:organism', 'больной', 'выздоровевший', 'proc:recovery', 'болезненный процесс завершился и состояние организма восстановилось', '', 0, 'world:dynamics/dbio/30'),
  ('obj:organism', 'больной', 'умерший', 'proc:death', 'жизнедеятельность организма прекратилась', '', 0, 'world:dynamics/dbio/30'),
  ('obj:organism', 'повреждённый', 'заживший', 'proc:wound_healing', 'повреждённые ткани восстановились', '', 0, 'world:dynamics/dbio/30'),
  ('obj:organism', 'зрелый', 'стареющий', 'proc:aging', 'организм перешёл к возрастным изменениям после зрелости', '', 0, 'world:dynamics/dbio/30');
