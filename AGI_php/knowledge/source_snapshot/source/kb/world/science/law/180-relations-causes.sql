-- Право: связи и причинные цепочки между источниками, процессом, договорами и защитой.
-- Новых понятий нет; используются понятия предыдущих задач ветви.
-- Метка строк — world:law/180. Источники: Большая российская энциклопедия,
-- Гражданский, Гражданский процессуальный и Уголовно-процессуальный кодексы Российской Федерации.

DELETE FROM rita_relation WHERE source = 'world:law/180';
DELETE FROM rita_event WHERE source = 'world:law/180';
DELETE FROM rita_causal WHERE source = 'world:law/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:legal_source', 'has_part', 'obj:legal_norm', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:legal_source', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:international_treaty', 'is_a', 'obj:legal_source', NULL, 2, 'kb', 'world:law/180', 'kb'),
  ('obj:humanitarian_law', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:constitutional_principle', 'has_part', 'obj:human_right', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:separation_powers', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:taxpayer', 'has_quality', 'obj:duty', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:consumer_right', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:employment_contract', 'has_part', 'obj:civil_obligation', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:criminal_intent', 'has_part', 'obj:crime', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:criminal_negligence', 'has_part', 'obj:crime', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:necessary_defense', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:legal_presumption', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:legal_aid', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:forensic_examination', 'has_part', 'obj:legal_evidence', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:investigation', 'has_part', 'obj:forensic_examination', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:prosecution', 'has_part', 'obj:accusation', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:indictment', 'part_of', 'obj:investigation', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:legal_defense', 'part_of', 'obj:legal_proceeding', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:property_right', 'part_of', 'obj:property', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:power_of_attorney', 'has_part', 'obj:legal_mandate', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:notarial_act', 'used_for', 'obj:legal_registration', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:conciliation_agreement', 'part_of', 'obj:legal_dispute', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:administrative_claim', 'part_of', 'obj:legal_dispute', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:legal_protection', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/180', 'kb'),
  ('obj:legal_audit', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:law180_claim_submitted', 'obj:administrative_claim', 'sg', 'представлять/представить', '', 0, NULL, 'world:law/180'),
  ('ev:law180_court_hears', 'obj:court', 'sg', 'рассматривать/рассмотреть', 'дело:acc_sg', 0, NULL, 'world:law/180'),
  ('ev:law180_examination_done', 'obj:forensic_examination', 'sg', 'проверять/проверить', 'документ:acc_sg', 0, NULL, 'world:law/180'),
  ('ev:law180_court_decides', 'obj:court', 'sg', 'выносить/вынести', 'решение:acc_sg', 0, NULL, 'world:law/180'),
  ('ev:law180_lease_concluded', 'obj:lease_contract', 'sg', 'заключать/заключить', 'сторона:ins_pl', 0, NULL, 'world:law/180'),
  ('ev:law180_obligation_arises', 'obj:civil_obligation', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:law/180'),
  ('ev:law180_contract_breached', 'obj:employment_contract', 'sg', 'нарушать/нарушить', 'сторона:ins_sg', 0, NULL, 'world:law/180'),
  ('ev:law180_legal_aid_given', 'obj:legal_aid', 'sg', 'оказывать/оказать', 'человек:dat_sg', 0, NULL, 'world:law/180'),
  ('ev:law180_crime_attempted', 'obj:attempt_crime', 'sg', 'совершать/совершить', '', 0, NULL, 'world:law/180'),
  ('ev:law180_defense_applied', 'obj:necessary_defense', 'sg', 'применять/применить', '', 0, NULL, 'world:law/180'),
  ('ev:law180_power_issued', 'obj:power_of_attorney', 'sg', 'выдавать/выдать', 'представитель:dat_sg', 0, NULL, 'world:law/180'),
  ('ev:law180_registration_done', 'obj:legal_registration', 'sg', 'представлять/представить', 'документ:acc_sg', 0, NULL, 'world:law/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:law180_claim_submitted', 'ev:law180_court_hears', 1, 'world:law/180'),
  ('ev:law180_court_hears', 'ev:law180_examination_done', 2, 'world:law/180'),
  ('ev:law180_examination_done', 'ev:law180_court_decides', 3, 'world:law/180'),
  ('ev:law180_lease_concluded', 'ev:law180_obligation_arises', 4, 'world:law/180'),
  ('ev:law180_obligation_arises', 'ev:law180_contract_breached', 5, 'world:law/180'),
  ('ev:law180_contract_breached', 'ev:law180_claim_submitted', 6, 'world:law/180'),
  ('ev:law180_crime_attempted', 'ev:law180_defense_applied', 7, 'world:law/180'),
  ('ev:law180_legal_aid_given', 'ev:law180_claim_submitted', 8, 'world:law/180'),
  ('ev:law180_power_issued', 'ev:law180_registration_done', 9, 'world:law/180'),
  ('ev:law180_registration_done', 'ev:law180_court_hears', 10, 'world:law/180'),
  ('ev:law180_court_decides', 'ev:law180_legal_aid_given', 11, 'world:law/180');
