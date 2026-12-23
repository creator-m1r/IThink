-- Право: связи правовых понятий и причинные цепочки правовых событий.
-- Метка строк — world:law/30. Понятия созданы в задачах 1–2 или принадлежат другим ветвям.
-- Источник: Большая российская энциклопедия, статьи «Договор», «Правонарушение»,
-- «Юридическая ответственность», «Суд»; учебник обществознания для средней школы.

DELETE FROM rita_relation WHERE source = 'world:law/30';
DELETE FROM rita_event WHERE source = 'world:law/30';
DELETE FROM rita_causal WHERE source = 'world:law/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:law', 'has_part', 'obj:human_right', NULL, 3, 'kb', 'world:law/30', 'kb'),
  ('obj:law', 'has_part', 'obj:duty', NULL, 4, 'kb', 'world:law/30', 'kb'),
  ('obj:law', 'has_part', 'obj:offense', NULL, 5, 'kb', 'world:law/30', 'kb'),
  ('obj:law', 'has_part', 'obj:punishment', NULL, 6, 'kb', 'world:law/30', 'kb'),
  ('obj:state', 'has_part', 'obj:court', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:state', 'has_part', 'obj:citizen', NULL, 2, 'kb', 'world:law/30', 'kb'),
  ('obj:state', 'has_part', 'obj:passport', NULL, 3, 'kb', 'world:law/30', 'kb'),
  ('obj:judge', 'can', 'act:reason', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:lawyer', 'can', 'act:help_people', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:prosecutor', 'can', 'act:reason', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:citizen', 'has_part', 'obj:passport', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:citizen', 'has_quality', 'obj:human_right', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:citizen', 'has_quality', 'obj:duty', NULL, 2, 'kb', 'world:law/30', 'kb'),
  ('obj:contract', 'has_part', 'obj:duty', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:contract', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:law/30', 'kb'),
  ('obj:contract', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/30', 'kb'),
  ('obj:claim', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/30', 'kb'),
  ('obj:verdict', 'used_for', 'act:reason', NULL, 3, 'kb', 'world:law/30', 'kb'),
  ('obj:legal_proceeding', 'has_part', 'obj:appeal', NULL, 5, 'kb', 'world:law/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:law_contract_signed30', 'obj:contract', 'sg', 'заключать/заключить', 'сторона:ins_pl', 0, NULL, 'world:law/30'),
  ('ev:law_duty_arises30', 'obj:duty', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:law/30'),
  ('ev:law_contract_breached30', 'obj:contract', 'sg', 'нарушать/нарушить', 'сторона:ins_sg', 0, NULL, 'world:law/30'),
  ('ev:law_claim_filed30', 'obj:plaintiff', 'sg', 'обращаться/обратиться', 'в суд:acc_sg', 0, NULL, 'world:law/30'),
  ('ev:law_court_hears30', 'obj:court', 'sg', 'рассматривать/рассмотреть', 'дело:acc_sg', 0, NULL, 'world:law/30'),
  ('ev:law_court_decides30', 'obj:court', 'sg', 'выносить/вынести', 'решение:acc_sg', 0, NULL, 'world:law/30'),
  ('ev:law_offense_committed30', 'obj:offense', 'sg', 'совершать/совершить', '', 0, NULL, 'world:law/30'),
  ('ev:law_responsibility_arises30', 'obj:legal_responsibility', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:law/30'),
  ('ev:law_punishment_imposed30', 'obj:punishment', 'sg', 'назначать/назначить', 'нарушитель:dat_sg', 0, NULL, 'world:law/30'),
  ('ev:law_fine_paid30', 'obj:fine', 'sg', 'платить/заплатить', '', 0, NULL, 'world:law/30'),
  ('ev:law_passport_issued30', 'obj:passport', 'sg', 'выдавать/выдать', 'гражданин:dat_sg', 0, NULL, 'world:law/30'),
  ('ev:law_identity_confirmed30', 'obj:passport', 'sg', 'удостоверять/удостоверить', 'личность:acc_sg', 0, NULL, 'world:law/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:law_contract_signed30', 'ev:law_duty_arises30', 1, 'world:law/30'),
  ('ev:law_duty_arises30', 'ev:law_contract_breached30', 2, 'world:law/30'),
  ('ev:law_contract_breached30', 'ev:law_claim_filed30', 3, 'world:law/30'),
  ('ev:law_claim_filed30', 'ev:law_court_hears30', 4, 'world:law/30'),
  ('ev:law_court_hears30', 'ev:law_court_decides30', 5, 'world:law/30'),
  ('ev:law_offense_committed30', 'ev:law_responsibility_arises30', 1, 'world:law/30'),
  ('ev:law_responsibility_arises30', 'ev:law_punishment_imposed30', 2, 'world:law/30'),
  ('ev:law_punishment_imposed30', 'ev:law_fine_paid30', 3, 'world:law/30'),
  ('ev:law_court_decides30', 'ev:law_punishment_imposed30', 6, 'world:law/30'),
  ('ev:law_passport_issued30', 'ev:law_identity_confirmed30', 1, 'world:law/30');
