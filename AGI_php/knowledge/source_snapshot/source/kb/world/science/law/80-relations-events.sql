-- Право: дополнительные связи понятий и причинные цепочки правовых событий.
-- Метка строк — world:law/80. Новые понятия не создаются: используются понятия задач 10–70.
-- Источники: Большая российская энциклопедия, статьи «Правовая норма», «Правоотношение»,
-- «Юридический факт», «Медиация», «Юрисдикция»; учебник обществознания для средней школы.

DELETE FROM rita_relation WHERE source = 'world:law/80';
DELETE FROM rita_event WHERE source = 'world:law/80';
DELETE FROM rita_causal WHERE source = 'world:law/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:legal_system', 'has_part', 'obj:legal_principle', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_system', 'has_part', 'obj:legislation', NULL, 3, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_system', 'has_part', 'obj:legal_procedure', NULL, 4, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_system', 'has_part', 'obj:jurisdiction', NULL, 5, 'kb', 'world:law/80', 'kb'),
  ('obj:legislation', 'has_part', 'obj:legal_act', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_act', 'has_part', 'obj:legal_norm', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:branch_law', 'has_part', 'obj:legal_norm', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_relation', 'has_part', 'obj:human_right', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_relation', 'has_part', 'obj:duty', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_fact', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_capacity', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:notary', 'can', 'act:reason', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:mediation', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:jurisdiction', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:presumption_innocence', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_procedure', 'has_part', 'obj:legal_relation', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:administrative_offense', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:administrative_penalty', 'has_part', 'obj:fine', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:civil_responsibility', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:criminal_responsibility', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:public_law', 'has_part', 'obj:constitutional_law', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:public_law', 'has_part', 'obj:administrative_law', NULL, 2, 'kb', 'world:law/80', 'kb'),
  ('obj:private_law', 'has_part', 'obj:civil_law', NULL, 1, 'kb', 'world:law/80', 'kb'),
  ('obj:legal_interpretation', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:law80_act_published', 'obj:legal_act', 'sg', 'публиковать/опубликовать', '', 0, NULL, 'world:law/80'),
  ('ev:law80_norm_applies', 'obj:legal_norm', 'sg', 'применять/применить', '', 0, NULL, 'world:law/80'),
  ('ev:law80_right_exercised', 'obj:human_right', 'sg', 'осуществлять/осуществить', '', 0, NULL, 'world:law/80'),
  ('ev:law80_duty_fulfilled', 'obj:duty', 'sg', 'исполнять/исполнить', '', 0, NULL, 'world:law/80'),
  ('ev:law80_relation_forms', 'obj:legal_relation', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:law/80'),
  ('ev:law80_fact_changes_relation', 'obj:legal_fact', 'sg', 'изменять/изменить', '', 0, NULL, 'world:law/80'),
  ('ev:law80_notary_certifies', 'obj:notary', 'sg', 'удостоверять/удостоверить', '', 0, NULL, 'world:law/80'),
  ('ev:law80_mediation_starts', 'obj:mediation', 'sg', 'начинать/начать', '', 0, NULL, 'world:law/80'),
  ('ev:law80_parties_agree', 'obj:contract_party', 'pl', 'соглашаться/согласиться', '', 0, NULL, 'world:law/80'),
  ('ev:law80_evidence_presented', 'obj:legal_evidence', 'sg', 'представлять/представить', '', 0, NULL, 'world:law/80'),
  ('ev:law80_presumption_applies', 'obj:presumption_innocence', 'sg', 'действовать', '', 0, NULL, 'world:law/80'),
  ('ev:law80_penalty_imposed', 'obj:administrative_penalty', 'sg', 'назначать/назначить', '', 0, NULL, 'world:law/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:law80_act_published', 'ev:law80_norm_applies', 1, 'world:law/80'),
  ('ev:law80_norm_applies', 'ev:law80_relation_forms', 2, 'world:law/80'),
  ('ev:law80_relation_forms', 'ev:law80_right_exercised', 3, 'world:law/80'),
  ('ev:law80_relation_forms', 'ev:law80_duty_fulfilled', 4, 'world:law/80'),
  ('ev:law80_fact_changes_relation', 'ev:law80_relation_forms', 5, 'world:law/80'),
  ('ev:law80_parties_agree', 'ev:law80_mediation_starts', 1, 'world:law/80'),
  ('ev:law80_mediation_starts', 'ev:law80_relation_forms', 6, 'world:law/80'),
  ('ev:law80_notary_certifies', 'ev:law80_relation_forms', 7, 'world:law/80'),
  ('ev:law80_evidence_presented', 'ev:law80_presumption_applies', 1, 'world:law/80'),
  ('ev:law80_presumption_applies', 'ev:law80_penalty_imposed', 2, 'world:law/80'),
  ('ev:law80_relation_forms', 'ev:law80_fact_changes_relation', 8, 'world:law/80'),
  ('ev:law80_duty_fulfilled', 'ev:law80_fact_changes_relation', 9, 'world:law/80'),
  ('ev:law80_penalty_imposed', 'ev:law80_duty_fulfilled', 10, 'world:law/80'),
  ('ev:law80_right_exercised', 'ev:law80_duty_fulfilled', 11, 'world:law/80'),
  ('ev:law80_act_published', 'ev:law80_presumption_applies', 3, 'world:law/80'),
  ('ev:law80_notary_certifies', 'ev:law80_parties_agree', 2, 'world:law/80'),
  ('ev:law80_evidence_presented', 'ev:law80_fact_changes_relation', 10, 'world:law/80'),
  ('ev:law80_mediation_starts', 'ev:law80_parties_agree', 3, 'world:law/80');
