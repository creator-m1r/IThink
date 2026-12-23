-- Общество и экономика: события хозяйственной жизни и их причины — спрос, предложение и цена,
-- труд и заработная плата, обмен и торговля, налоги и общие нужды, урожай и цена хлеба.
-- Метка строк — source = 'world:society/30'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: обществознание, 8 класс; Большая российская энциклопедия (статьи «Рынок», «Цена»,
-- «Спрос и предложение», «Заработная плата», «Налог»). Связи нейтральны, без политики и оценок
-- государств (Rita/docs/23-SAFETY.md).
-- Понятия уже заведены в 10-concepts.sql, здесь только события и причинные связи.

DELETE FROM rita_event WHERE source = 'world:society/30';
DELETE FROM rita_causal WHERE source = 'world:society/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:demand_grows', 'obj:demand', 'sg', 'расти', '', 0, 'высокий', 'world:society/30'),
  ('ev:demand_falls', 'obj:demand', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:society/30'),
  ('ev:price_rises', 'obj:price', 'sg', 'расти', '', 0, 'высокий', 'world:society/30'),
  ('ev:price_falls', 'obj:price', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:society/30'),
  ('ev:supply_grows', 'obj:supply', 'sg', 'расти', '', 0, 'высокий', 'world:society/30'),
  ('ev:supply_falls', 'obj:supply', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:society/30'),
  ('ev:human_exchanges_goods', 'obj:human', 'pl', 'обмениваться', 'товар:ins_pl', 0, NULL, 'world:society/30'),
  ('ev:human_gets_goods', 'obj:human', 'sg', 'получать/получить', 'товар:acc_sg', 0, NULL, 'world:society/30'),
  ('ev:human_gets_wage', 'obj:human', 'sg', 'получать/получить', 'зарплата:acc_sg', 0, NULL, 'world:society/30'),
  ('ev:family_budget_planned', 'obj:family', 'sg', 'составлять/составить', 'бюджет:acc_sg', 0, NULL, 'world:society/30'),
  ('ev:human_pays_tax', 'obj:human', 'sg', 'платить/заплатить', 'налог:acc_sg', 0, NULL, 'world:society/30'),
  ('ev:state_gets_money', 'obj:state', 'sg', 'получать/получить', 'деньги:acc_pl', 0, NULL, 'world:society/30'),
  ('ev:school_works', 'obj:school', 'sg', 'работать', '', 0, NULL, 'world:society/30'),
  ('ev:human_learns_at_school', 'obj:human', 'sg', 'учиться', 'в школа:prep_sg', 0, NULL, 'world:society/30'),
  ('ev:farmer_sows', 'word:крестьянин', 'sg', 'сеять/посеять', 'зерно:acc_sg', 0, NULL, 'world:society/30'),
  ('ev:harvest_big', 'word:урожай', 'sg', 'расти', '', 0, 'большой', 'world:society/30'),
  ('ev:bread_cheapens', 'obj:bread', 'sg', 'дешеветь/подешеветь', '', 0, 'дешёвый', 'world:society/30'),
  ('ev:enterprise_makes_goods', 'obj:enterprise', 'sg', 'производить/произвести', 'товар:acc_pl', 0, NULL, 'world:society/30'),
  ('ev:shop_sells', 'obj:shop', 'sg', 'продавать/продать', 'товар:acc_pl', 0, NULL, 'world:society/30'),
  ('ev:enterprise_gets_profit', 'obj:enterprise', 'sg', 'получать/получить', 'прибыль:acc_sg', 0, NULL, 'world:society/30'),
  ('ev:bank_keeps_money', 'obj:bank', 'sg', 'хранить', 'деньги:acc_pl', 0, NULL, 'world:society/30'),
  ('ev:enterprise_gets_credit', 'obj:enterprise', 'sg', 'получать/получить', 'кредит:acc_sg', 0, NULL, 'world:society/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:demand_grows', 'ev:price_rises', 1, 'world:society/30'),
  ('ev:demand_falls', 'ev:price_falls', 1, 'world:society/30'),
  ('ev:price_rises', 'ev:supply_grows', 1, 'world:society/30'),
  ('ev:supply_grows', 'ev:price_falls', 1, 'world:society/30'),
  ('ev:price_rises', 'ev:enterprise_makes_goods', 2, 'world:society/30'),
  ('ev:enterprise_makes_goods', 'ev:supply_grows', 2, 'world:society/30'),
  ('ev:price_falls', 'ev:supply_falls', 1, 'world:society/30'),
  ('ev:human_exchanges_goods', 'ev:human_gets_goods', 1, 'world:society/30'),
  ('ev:human_works', 'ev:human_gets_wage', 1, 'world:society/30'),
  ('ev:human_gets_wage', 'ev:human_buys_food', 1, 'world:society/30'),
  ('ev:human_gets_wage', 'ev:family_budget_planned', 2, 'world:society/30'),
  ('ev:family_budget_planned', 'ev:human_pays_tax', 1, 'world:society/30'),
  ('ev:human_pays_tax', 'ev:state_gets_money', 1, 'world:society/30'),
  ('ev:state_gets_money', 'ev:school_works', 1, 'world:society/30'),
  ('ev:school_works', 'ev:human_learns_at_school', 1, 'world:society/30'),
  ('ev:human_learns_at_school', 'ev:human_learns_new', 1, 'world:society/30'),
   ('ev:shop_sells', 'ev:human_gets_goods', 2, 'world:society/30'),
  ('ev:shop_sells', 'ev:enterprise_gets_profit', 1, 'world:society/30'),
  ('ev:enterprise_gets_profit', 'ev:enterprise_makes_goods', 1, 'world:society/30'),
  ('ev:bank_keeps_money', 'ev:enterprise_gets_credit', 1, 'world:society/30'),
  ('ev:enterprise_gets_credit', 'ev:enterprise_makes_goods', 2, 'world:society/30'),
  ('ev:farmer_sows', 'ev:harvest_big', 1, 'world:society/30'),
  ('ev:harvest_big', 'ev:bread_cheapens', 1, 'world:society/30'),
  ('ev:bread_cheapens', 'ev:human_buys_food', 2, 'world:society/30');
