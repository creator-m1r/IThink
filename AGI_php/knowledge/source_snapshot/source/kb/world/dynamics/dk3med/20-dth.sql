-- Болезни и защита: размножение возбудителя, вакцинация, аллергия и воспаление.
-- Заражение и иммунный ответ принадлежат dbio/30; здесь добавлены только их связи.
-- Численные параметры размножения задаются сценой, а не выдумываются как свойства вируса.
-- Источники: OpenStax Biology 2e, разделы «Viruses» и «The Immune System»;
-- World Health Organization, Vaccines and immunization: What is vaccination?

DELETE FROM rita_law WHERE source = 'world:dynamics/dk3med/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3med/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3med/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3med/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3med/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3med/20';

DELETE FROM rita_process_role WHERE process IN ('proc:pathogen_replication', 'proc:allergy', 'proc:inflammation');
DELETE FROM rita_process_rule WHERE process IN ('proc:pathogen_replication');
DELETE FROM rita_process_trigger WHERE process IN ('proc:pathogen_replication');
DELETE FROM rita_param_sym WHERE sym IN ('pathogen_q', 'pathogen_rate', 'pathogen_q_limit');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:pathogen_growth', 'рост популяции возбудителя', 'dN/dt = r*N',
   'при постоянном удельном темпе размножения прирост популяции пропорционален её численности; источник: OpenStax Biology 2e, раздел «Population Growth» и раздел «Viruses»',
   'world:dynamics/dk3med/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:pathogen_growth', 1, 'obj:virus', 'N', '', 'world:dynamics/dk3med/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES ('proc:pathogen_replication', 'размножение возбудителя', 'life',
   'численность возбудителя увеличивается внутри подходящей живой клетки; процесс ограничивается заданным в сцене пределом',
   'world:dynamics/dk3med/20'),
  ('proc:allergy', 'аллергическая реакция', 'life',
   'иммунная система чрезмерно реагирует на обычно безвредное вещество',
   'world:dynamics/dk3med/20'),
  ('proc:inflammation', 'воспаление', 'life',
   'защитная реакция ткани на повреждение или инфекцию сопровождается изменениями в очаге реакции',
   'world:dynamics/dk3med/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES ('proc:pathogen_replication', 'agent', 'obj:virus', 'возбудитель'),
  ('proc:pathogen_replication', 'object', 'obj:virus', 'популяция возбудителя'),
  ('proc:pathogen_replication', 'medium', 'obj:cell', 'живая клетка'),
  ('proc:allergy', 'agent', 'obj:organism', 'организм'),
  ('proc:allergy', 'object', 'obj:immune_reaction', 'иммунная реакция'),
  ('proc:allergy', 'tool', 'obj:immune_cell', 'иммунная клетка'),
  ('proc:inflammation', 'agent', 'obj:organism', 'организм'),
  ('proc:inflammation', 'object', 'obj:immune_reaction', 'иммунная реакция'),
  ('proc:inflammation', 'tool', 'obj:immune_cell', 'иммунная клетка');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES ('proc:pathogen_replication', 1, 'object.q', 'object.q + object.rate * object.q * dt', '',
   'прирост популяции возбудителя пропорционален достигнутой численности; экспоненциальная модель роста dN/dt = r*N, источник: OpenStax Biology 2e, раздел «Population Growth»');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES ('proc:pathogen_replication', 1, 'object.q >= object.q_limit', 'object', 'размножившийся', 'proc:immune_response', 1,
   'численность возбудителя достигла заданного порога: {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:infection', 'causes', 'proc:pathogen_replication', 'после попадания в организм возбудитель может размножаться в подходящей клетке', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'is_a', 'proc:a_growth', 'численность возбудителя растёт пропорционально достигнутой численности', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'is_a', 'proc:a_threshold', 'размножение завершается при достижении заданного порога численности', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'concept', 'obj:virus', 'вирус назван возбудителем, который размножается в живой клетке', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'law', 'law:pathogen_growth', 'размножение описывается законом роста популяции', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'causes', 'proc:immune_response', 'увеличение количества возбудителя запускает защитное распознавание организма', 'world:dynamics/dk3med/20'),
  ('proc:immune_response', 'is_a', 'proc:a_feedback', 'результат защиты влияет на дальнейшее течение инфекции', 'world:dynamics/dk3med/20'),
  ('proc:immune_response', 'prevents', 'proc:pathogen_replication', 'иммунная защита может ограничивать размножение возбудителя', 'world:dynamics/dk3med/20'),
  ('proc:vaccination', 'is_a', 'proc:a_transformation', 'состояние иммунной защиты организма изменяется после введения вакцины', 'world:dynamics/dk3med/20'),
  ('proc:vaccination', 'concept', 'obj:vaccination', 'вакцинация названа процессом профилактической защиты', 'world:dynamics/dk3med/20'),
  ('proc:vaccination', 'prevents', 'proc:infection', 'заранее созданная иммунная защита снижает риск соответствующей инфекции', 'world:dynamics/dk3med/20'),
  ('proc:allergy', 'is_a', 'proc:a_interaction', 'иммунная система взаимодействует с веществом, которое воспринимается как чужеродное', 'world:dynamics/dk3med/20'),
  ('proc:allergy', 'concept', 'obj:disease', 'аллергическая реакция относится к болезненным состояниям организма', 'world:dynamics/dk3med/20'),
  ('proc:inflammation', 'is_a', 'proc:a_interaction', 'защитная реакция организма взаимодействует с очагом повреждения или инфекции', 'world:dynamics/dk3med/20'),
  ('proc:inflammation', 'concept', 'obj:immune_reaction', 'воспаление связано с иммунной реакцией ткани', 'world:dynamics/dk3med/20'),
  ('proc:infection', 'causes', 'proc:inflammation', 'инфекция может вызывать воспалительную защитную реакцию', 'world:dynamics/dk3med/20'),
  ('proc:immune_response', 'causes', 'proc:inflammation', 'иммунный ответ может сопровождаться воспалением', 'world:dynamics/dk3med/20'),
  ('proc:allergy', 'causes', 'proc:inflammation', 'аллергическая иммунная реакция может вызвать воспаление', 'world:dynamics/dk3med/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:pathogen_replication', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'proc:a_growth', 'object.rate', 'object.rate', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'proc:a_growth', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'proc:a_threshold', 'object.q', 'object.q', 'world:dynamics/dk3med/20'),
  ('proc:pathogen_replication', 'proc:a_threshold', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3med/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:virus', 'неразмножающийся', 'размножающийся', 'proc:pathogen_replication', 'численность возбудителя достигла заданного порога', 'self.q >= self.q_limit', 0, 'world:dynamics/dk3med/20'),
  ('obj:organism', 'восприимчивый', 'защищённый', 'proc:vaccination', 'после вакцинации сформировалась направленная иммунная защита', '', 0, 'world:dynamics/dk3med/20'),
  ('obj:organism', 'здоровый', 'воспалённый', 'proc:inflammation', 'защитная реакция возникла в ответ на повреждение или инфекцию', '', 1, 'world:dynamics/dk3med/20'),
  ('obj:organism', 'здоровый', 'аллергический', 'proc:allergy', 'иммунная система чрезмерно реагирует на обычно безвредное вещество', '', 1, 'world:dynamics/dk3med/20');

-- Сцены: числа являются входами испытания, не параметрами мира.
-- php Rita/tools/dynamics.php --process=proc:pathogen_replication --env=exec:earth_surface --roles=agent:obj:virus,object:obj:virus,medium:obj:cell --set=object.q:1,object.rate:1,object.q_limit:4
-- php Rita/tools/dynamics.php --process=proc:pathogen_replication --env=exec:moon_surface --roles=agent:obj:virus,object:obj:virus,medium:obj:cell --set=object.q:1,object.rate:1,object.q_limit:4
