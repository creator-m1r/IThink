-- История: связи и причины исторических изменений.
-- Метка строк — source = 'world:history/130'. Источники — Большая российская энциклопедия,
-- Encyclopaedia Britannica и учебник истории для основной школы.

DELETE FROM rita_concept WHERE source = 'world:history/130';
DELETE FROM rita_relation WHERE source = 'world:history/130';
DELETE FROM rita_essence WHERE source = 'world:history/130';
DELETE FROM rita_event WHERE source = 'world:history/130';
DELETE FROM rita_causal WHERE source = 'world:history/130';
DELETE FROM rita_domain_member WHERE source = 'world:history/130';
DELETE FROM rita_history WHERE source LIKE 'world:history/130%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:historical_alliance', 'object', 'союз', 'исторический', '', 'm', 'kb', 'world:history/130', 'kb', NULL),
  ('obj:historical_rebellion', 'object', 'восстание', 'исторический', '', 'n', 'kb', 'world:history/130', 'kb', NULL),
  ('obj:historical_reform', 'object', 'реформа', 'исторический', '', 'f', 'kb', 'world:history/130', 'kb', NULL),
  ('obj:historical_famine', 'object', 'голод', 'исторический', '', 'm', 'kb', 'world:history/130', 'kb', NULL),
  ('obj:historical_epidemic', 'object', 'эпидемия', 'исторический', '', 'f', 'kb', 'world:history/130', 'kb', NULL),
  ('obj:historical_literacy', 'object', 'грамотность', 'исторический', '', 'f', 'kb', 'world:history/130', 'kb', NULL),
  ('obj:historical_cultural_exchange', 'object', 'обмен', 'культурный исторический', '', 'm', 'kb', 'world:history/130', 'kb', NULL),
  ('obj:historical_collapse', 'object', 'распад', 'исторический', '', 'm', 'kb', 'world:history/130', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:historical_alliance', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_rebellion', 'is_a', 'obj:historical_event', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_reform', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_famine', 'is_a', 'obj:historical_event', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_epidemic', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_literacy', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_cultural_exchange', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_collapse', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_alliance', 'has_part', 'obj:treaty', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_cultural_exchange', 'has_part', 'obj:historical_trade_route', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_reform', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_literacy', 'used_for', 'act:read', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_cultural_exchange', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_famine', 'has_part', 'obj:population', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_epidemic', 'has_part', 'obj:population', NULL, 2, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_rebellion', 'has_part', 'obj:state', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_collapse', 'has_part', 'obj:historical_empire', NULL, 1, 'kb', 'world:history/130', 'kb'),
  ('obj:historical_alliance', 'has_part', 'obj:state', NULL, 2, 'kb', 'world:history/130', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:historical_alliance', 1, 'essential', 'is_a', 'obj:historical_process', 'исторический союз — соглашение государств или других групп о совместных действиях и взаимной поддержке', 'world:history/130 — Большая российская энциклопедия, статья «Союз»'),
  ('obj:historical_rebellion', 1, 'essential', 'is_a', 'obj:historical_event', 'историческое восстание — организованное выступление группы людей против существующей власти или порядка', 'world:history/130 — Большая российская энциклопедия, статья «Восстание»'),
  ('obj:historical_reform', 1, 'essential', 'is_a', 'obj:historical_process', 'историческая реформа — преобразование отдельных сторон общественной жизни без полного разрушения существующего порядка', 'world:history/130 — Большая российская энциклопедия, статья «Реформа»'),
  ('obj:historical_famine', 1, 'essential', 'is_a', 'obj:historical_event', 'исторический голод — длительная нехватка пищи, затронувшая значительную часть населения в прошлом', 'world:history/130 — Encyclopaedia Britannica, статья «famine»'),
  ('obj:historical_epidemic', 1, 'essential', 'is_a', 'obj:historical_process', 'историческая эпидемия — распространение инфекционной болезни среди людей на определённой территории и в определённое время', 'world:history/130 — Encyclopaedia Britannica, статья «epidemic»'),
  ('obj:historical_literacy', 1, 'essential', 'is_a', 'obj:historical_process', 'историческая грамотность — распространение умения читать и писать среди населения в определённый период', 'world:history/130 — Большая российская энциклопедия, статья «Грамотность»'),
  ('obj:historical_cultural_exchange', 1, 'essential', 'is_a', 'obj:historical_process', 'культурный исторический обмен — передача знаний, обычаев, языковых форм и технологий между обществами', 'world:history/130 — Encyclopaedia Britannica, статья «cultural diffusion»'),
  ('obj:historical_collapse', 1, 'essential', 'is_a', 'obj:historical_process', 'исторический распад — прекращение единства государства или другой сложной общественной системы', 'world:history/130 — Encyclopaedia Britannica, статья «state collapse»'),
  ('obj:historical_alliance', 2, 'fact', 'fact', '', 'Исторические союзы заключали для защиты, ведения войны или согласования политики.', 'world:history/130 — учебник истории, 6 класс'),
  ('obj:historical_rebellion', 2, 'fact', 'fact', '', 'Причинами восстаний могли быть налоги, неравенство, внешнее давление и борьба за власть.', 'world:history/130 — учебник истории, 6 класс'),
  ('obj:historical_reform', 2, 'fact', 'fact', '', 'Реформа может изменить законы, управление, образование или хозяйство.', 'world:history/130 — Большая российская энциклопедия, статья «Реформа»'),
  ('obj:historical_famine', 2, 'fact', 'fact', '', 'Голод в прошлом часто усиливался из-за неурожая, войны, нарушения торговли или неравного распределения запасов.', 'world:history/130 — Encyclopaedia Britannica, статья «famine»'),
  ('obj:historical_epidemic', 2, 'fact', 'fact', '', 'Эпидемии влияли на численность населения, хозяйство и общественные отношения.', 'world:history/130 — Encyclopaedia Britannica, статья «epidemic»'),
  ('obj:historical_literacy', 2, 'fact', 'fact', '', 'Распространение грамотности облегчало ведение записей, передачу знаний и участие людей в общественной жизни.', 'world:history/130 — Большая российская энциклопедия, статья «Грамотность»'),
  ('obj:historical_cultural_exchange', 2, 'fact', 'fact', '', 'Культурный обмен ускорялся вдоль торговых путей, в городах и местах переселения людей.', 'world:history/130 — Encyclopaedia Britannica, статья «cultural diffusion»'),
  ('obj:historical_collapse', 2, 'fact', 'fact', '', 'Распад государства может быть связан с внутренними конфликтами, внешним завоеванием, экономическим кризисом или ослаблением управления.', 'world:history/130 — Encyclopaedia Britannica, статья «state collapse»');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:alliance_forms_130', 'obj:historical_alliance', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:history/130'),
  ('ev:rebellion_begins_130', 'obj:historical_rebellion', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/130'),
  ('ev:reform_begins_130', 'obj:historical_reform', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/130'),
  ('ev:famine_begins_130', 'obj:historical_famine', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/130'),
  ('ev:epidemic_spreads_130', 'obj:historical_epidemic', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/130'),
  ('ev:literacy_spreads_130', 'obj:historical_literacy', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/130'),
  ('ev:cultural_exchange_spreads_130', 'obj:historical_cultural_exchange', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/130'),
  ('ev:state_collapses_130', 'obj:historical_collapse', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/130'),
  ('ev:population_moves_130', 'obj:population', 'sg', 'перемещаться/переместиться', '', 0, NULL, 'world:history/130'),
  ('ev:trade_route_connects_130', 'obj:historical_trade_route', 'sg', 'соединять', 'город:acc_pl', 0, NULL, 'world:history/130'),
  ('ev:industrialization_grows_130', 'obj:industrialization', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:history/130'),
  ('ev:urbanization_grows_130', 'obj:urbanization', 'sg', 'расти', '', 0, NULL, 'world:history/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:trade_route_connects_130', 'ev:cultural_exchange_spreads_130', 1, 'world:history/130'),
  ('ev:population_moves_130', 'ev:cultural_exchange_spreads_130', 2, 'world:history/130'),
  ('ev:cultural_exchange_spreads_130', 'ev:literacy_spreads_130', 3, 'world:history/130'),
  ('ev:literacy_spreads_130', 'ev:knowledge_spreads_ancient', 4, 'world:history/130'),
  ('ev:industrialization_grows_130', 'ev:urbanization_grows_130', 5, 'world:history/130'),
  ('ev:urbanization_grows_130', 'ev:reform_begins_130', 6, 'world:history/130'),
  ('ev:famine_begins_130', 'ev:population_moves_130', 7, 'world:history/130'),
  ('ev:state_collapses_130', 'ev:famine_begins_130', 8, 'world:history/130'),
  ('ev:epidemic_spreads_130', 'ev:population_moves_130', 9, 'world:history/130'),
  ('ev:rebellion_begins_130', 'ev:alliance_forms_130', 10, 'world:history/130'),
  ('ev:alliance_forms_130', 'ev:reform_begins_130', 11, 'world:history/130'),
  ('ev:rebellion_begins_130', 'ev:state_collapses_130', 12, 'world:history/130'),
  ('ev:state_collapses_130', 'ev:population_moves_130', 13, 'world:history/130'),
  ('ev:reform_begins_130', 'ev:literacy_spreads_130', 14, 'world:history/130'),
  ('ev:printing_appears', 'ev:literacy_spreads_130', 15, 'world:history/130'),
  ('ev:agriculture_begins', 'ev:settlements_grow', 16, 'world:history/130'),
  ('ev:settlements_grow', 'ev:trade_route_connects_130', 17, 'world:history/130'),
  ('ev:state_collapses_130', 'ev:alliance_forms_130', 18, 'world:history/130');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:historical_alliance', 'world:history/130'),
  ('dom:science.history', 'obj:historical_rebellion', 'world:history/130'),
  ('dom:science.history', 'obj:historical_reform', 'world:history/130'),
  ('dom:science.history', 'obj:historical_famine', 'world:history/130'),
  ('dom:science.history', 'obj:historical_epidemic', 'world:history/130'),
  ('dom:science.history', 'obj:historical_literacy', 'world:history/130'),
  ('dom:science.history', 'obj:historical_cultural_exchange', 'world:history/130'),
  ('dom:science.history', 'obj:historical_collapse', 'world:history/130');
