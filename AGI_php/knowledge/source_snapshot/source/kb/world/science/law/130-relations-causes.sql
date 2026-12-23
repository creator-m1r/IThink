-- Право: связи между юридическими понятиями и причинные цепочки их применения.
-- Метка строк — world:law/130. Новых понятий нет; используются данные предыдущих задач ветви.
-- Источники: Большая российская энциклопедия, статьи «Правовое отношение», «Правоприменение», «Юридический факт».

DELETE FROM rita_relation WHERE source = 'world:law/130';
DELETE FROM rita_event WHERE source = 'world:law/130';
DELETE FROM rita_causal WHERE source = 'world:law/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:legal_subject', 'has_quality', 'obj:legal_personality', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_subject', 'has_quality', 'obj:capacity_to_act', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_subject', 'has_quality', 'obj:legal_status', NULL, 3, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_status', 'has_part', 'obj:human_right', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_status', 'has_part', 'obj:duty', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_regulation', 'has_part', 'obj:legal_norm', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_regulation', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_action', 'has_quality', 'obj:legal_consequence', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_event', 'has_quality', 'obj:legal_consequence', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_dispute', 'has_part', 'obj:plaintiff', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_dispute', 'has_part', 'obj:defendant', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_dispute', 'has_part', 'obj:legal_evidence', NULL, 3, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_dispute', 'part_of', 'obj:legal_proceeding', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:claim_statement', 'part_of', 'obj:legal_dispute', NULL, 1, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_complaint', 'part_of', 'obj:legal_proceeding', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_representative', 'part_of', 'obj:legal_proceeding', NULL, 3, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_proceeding', 'has_part', 'obj:court_order', NULL, 6, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_proceeding', 'has_part', 'obj:legal_deadline', NULL, 7, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_act', 'has_part', 'obj:legal_sanction', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_precedent', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_custom', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_analogy', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_gap', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:law_enforcement', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_expertise', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_consultation', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:law/130', 'kb'),
  ('obj:legal_registration', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:law130_action_consequence', 'obj:legal_action', 'sg', 'изменять/изменить', '', 0, NULL, 'world:law/130'),
  ('ev:law130_gap_arises', 'obj:legal_gap', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:law/130'),
  ('ev:law130_analogy_applied', 'obj:legal_analogy', 'sg', 'применять/применить', '', 0, NULL, 'world:law/130'),
  ('ev:law130_norm_applied', 'obj:legal_norm', 'sg', 'применять/применить', '', 0, NULL, 'world:law/130'),
  ('ev:law130_relation_changes', 'obj:legal_relation', 'sg', 'изменять/изменить', '', 0, NULL, 'world:law/130'),
  ('ev:law130_claim_filed', 'obj:claim_statement', 'sg', 'представлять/представить', '', 0, NULL, 'world:law/130'),
  ('ev:law130_court_hears', 'obj:court', 'sg', 'рассматривать/рассмотреть', 'дело:acc_sg', 0, NULL, 'world:law/130'),
  ('ev:law130_evidence_presented', 'obj:legal_evidence', 'sg', 'представлять/представить', '', 0, NULL, 'world:law/130'),
  ('ev:law130_court_order_issued', 'obj:court', 'sg', 'выносить/вынести', 'приказ:acc_sg', 0, NULL, 'world:law/130'),
  ('ev:law130_complaint_filed', 'obj:legal_complaint', 'sg', 'представлять/представить', '', 0, NULL, 'world:law/130'),
  ('ev:law130_expertise_done', 'obj:legal_expertise', 'sg', 'проверять/проверить', 'документ:acc_sg', 0, NULL, 'world:law/130'),
  ('ev:law130_status_changes', 'obj:legal_status', 'sg', 'изменять/изменить', '', 0, NULL, 'world:law/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:law130_action_consequence', 'ev:law130_status_changes', 1, 'world:law/130'),
  ('ev:law130_gap_arises', 'ev:law130_analogy_applied', 2, 'world:law/130'),
  ('ev:law130_analogy_applied', 'ev:law130_norm_applied', 3, 'world:law/130'),
  ('ev:law130_norm_applied', 'ev:law130_relation_changes', 4, 'world:law/130'),
  ('ev:law130_relation_changes', 'ev:law130_status_changes', 5, 'world:law/130'),
  ('ev:law130_claim_filed', 'ev:law130_court_hears', 6, 'world:law/130'),
  ('ev:law130_evidence_presented', 'ev:law130_court_hears', 7, 'world:law/130'),
  ('ev:law130_court_hears', 'ev:law130_court_order_issued', 8, 'world:law/130'),
  ('ev:law130_complaint_filed', 'ev:law130_expertise_done', 9, 'world:law/130'),
  ('ev:law130_expertise_done', 'ev:law130_court_order_issued', 10, 'world:law/130'),
  ('ev:law130_court_order_issued', 'ev:law130_status_changes', 11, 'world:law/130');
