-- Динамика рынка, обмена, взаимодействия и общественного решения.
-- Источник строк: world:dynamics/dsoc/30. Числа для сцен задаются явно через --set.

DELETE FROM rita_process WHERE source = 'world:dynamics/dsoc/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dsoc/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dsoc/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dsoc/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dsoc/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:market_equilibrium', 'proc:inflation', 'proc:trade_exchange',
  'proc:competition', 'proc:cooperation', 'proc:conflict',
  'proc:conflict_resolution', 'proc:law_adoption', 'proc:law_proposal',
  'proc:law_discussion', 'proc:law_vote', 'proc:law_enactment'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:market_equilibrium', 'proc:inflation', 'proc:trade_exchange'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:market_equilibrium', 'proc:inflation', 'proc:trade_exchange'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:market_equilibrium', 'proc:inflation', 'proc:trade_exchange',
  'proc:competition', 'proc:cooperation', 'proc:conflict',
  'proc:conflict_resolution', 'proc:law_adoption', 'proc:law_proposal',
  'proc:law_discussion', 'proc:law_vote', 'proc:law_enactment'
);

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:market_equilibrium', 'рыночное равновесие', 'demand = supply', 'равновесие рынка — состояние, при котором объём спроса равен объёму предложения; учебник обществознания, 8 класс', 'world:dynamics/dsoc/30'),
  ('law:inflation_purchasing_power', 'покупательная способность при инфляции', 'q(t+dt) = q(t) - rate*q(t)*dt', 'при росте общего уровня цен покупательная способность денег снижается; учебник обществознания, 8 класс', 'world:dynamics/dsoc/30'),
  ('law:exchange_conservation', 'сохранение при обмене', 'source.q = source.q - flow*dt; target.q = target.q + flow*dt', 'при передаче количество у источника уменьшается на переданное, а у приёмника увеличивается на то же количество; закон сохранения', 'world:dynamics/dsoc/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:market_equilibrium', 'рыночное равновесие', 'social', 'спрос и предложение изменяют цену, пока объём спроса не сравняется с объёмом предложения', 'world:dynamics/dsoc/30'),
  ('proc:inflation', 'инфляция', 'social', 'общий уровень цен растёт, поэтому покупательная способность денег уменьшается', 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'торговля и обмен', 'social', 'продавец передаёт товар покупателю, а покупатель передаёт продавцу деньги или другой эквивалент', 'world:dynamics/dsoc/30'),
  ('proc:competition', 'конкуренция', 'social', 'участники стремятся получить один ограниченный результат и сравнивают свои предложения или действия', 'world:dynamics/dsoc/30'),
  ('proc:cooperation', 'сотрудничество', 'social', 'участники согласуют действия и объединяют усилия для общего результата', 'world:dynamics/dsoc/30'),
  ('proc:conflict', 'конфликт', 'social', 'стороны сталкиваются из-за несовместимых интересов, целей или ожиданий', 'world:dynamics/dsoc/30'),
  ('proc:conflict_resolution', 'разрешение конфликта', 'social', 'стороны изменяют отношения или условия взаимодействия, чтобы прекратить противостояние', 'world:dynamics/dsoc/30'),
  ('proc:law_adoption', 'принятие закона', 'social', 'общественное правило проходит стадии предложения, обсуждения, принятия и вступления в действие', 'world:dynamics/dsoc/30'),
  ('proc:law_proposal', 'предложение законопроекта', 'social', 'подготовленный проект закона вносится на рассмотрение', 'world:dynamics/dsoc/30'),
  ('proc:law_discussion', 'обсуждение законопроекта', 'social', 'содержание проекта закона рассматривается и уточняется', 'world:dynamics/dsoc/30'),
  ('proc:law_vote', 'принятие законопроекта', 'social', 'законопроект принимается установленным порядком', 'world:dynamics/dsoc/30'),
  ('proc:law_enactment', 'вступление закона в действие', 'social', 'принятый закон начинает действовать как обязательное правило', 'world:dynamics/dsoc/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:market_equilibrium', 'object', 'obj:market', 'рынок'),
  ('proc:market_equilibrium', 'demand', 'obj:demand', 'спрос'),
  ('proc:market_equilibrium', 'supply', 'obj:supply', 'предложение'),
  ('proc:market_equilibrium', 'price', 'obj:price', 'цена'),
  ('proc:inflation', 'object', 'obj:money', 'деньги'),
  ('proc:inflation', 'medium', 'obj:market', 'рынок'),
  ('proc:trade_exchange', 'agent', 'obj:producer', 'продавец'),
  ('proc:trade_exchange', 'object', 'obj:buyer', 'покупатель'),
  ('proc:trade_exchange', 'medium', 'obj:goods', 'товар'),
  ('proc:trade_exchange', 'tool', 'obj:money', 'деньги'),
  ('proc:competition', 'agent', 'obj:producer', 'первый производитель'),
  ('proc:competition', 'object', 'obj:producer', 'другой производитель'),
  ('proc:competition', 'medium', 'obj:market', 'рынок'),
  ('proc:cooperation', 'agent', 'obj:human', 'первый участник'),
  ('proc:cooperation', 'object', 'obj:human', 'другой участник'),
  ('proc:cooperation', 'medium', 'obj:society', 'общество'),
  ('proc:conflict', 'agent', 'obj:human', 'первая сторона'),
  ('proc:conflict', 'object', 'obj:human', 'вторая сторона'),
  ('proc:conflict', 'medium', 'obj:society', 'общество'),
  ('proc:conflict_resolution', 'agent', 'obj:human', 'первая сторона'),
  ('proc:conflict_resolution', 'object', 'obj:human', 'вторая сторона'),
  ('proc:conflict_resolution', 'medium', 'obj:contract', 'соглашение'),
  ('proc:law_adoption', 'agent', 'obj:state', 'орган власти'),
  ('proc:law_adoption', 'object', 'obj:bill', 'проект закона'),
  ('proc:law_adoption', 'medium', 'obj:society', 'общество'),
  ('proc:law_proposal', 'agent', 'obj:state', 'орган власти'), ('proc:law_proposal', 'object', 'obj:bill', 'проект закона'),
  ('proc:law_discussion', 'agent', 'obj:state', 'орган власти'), ('proc:law_discussion', 'object', 'obj:bill', 'проект закона'),
  ('proc:law_vote', 'agent', 'obj:state', 'орган власти'), ('proc:law_vote', 'object', 'obj:bill', 'проект закона'),
  ('proc:law_enactment', 'agent', 'obj:state', 'орган власти'), ('proc:law_enactment', 'object', 'obj:law', 'закон');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:market_equilibrium', 1, 'demand.q', 'demand.base - demand.sensitivity * price.q', '', 'спрос зависит от цены; модель спроса, учебник обществознания, 8 класс'),
  ('proc:market_equilibrium', 2, 'supply.q', 'supply.base + supply.sensitivity * price.q', '', 'предложение зависит от цены; модель предложения, учебник обществознания, 8 класс'),
  ('proc:market_equilibrium', 3, 'object.gap', 'demand.q - supply.q', '', 'разница между спросом и предложением'),
  ('proc:market_equilibrium', 4, 'price.q', 'max(0, price.q + object.rate * object.gap * dt)', '', 'цена изменяется в сторону уменьшения разницы между спросом и предложением; модель рыночного равновесия'),
  ('proc:inflation', 1, 'object.q', 'max(0, object.q - object.rate * object.q * dt)', '', 'покупательная способность убывает пропорционально оставшейся величине; закон инфляции из rita_law'),
  ('proc:trade_exchange', 1, 'agent.q', 'agent.q - medium.flow * dt', '', 'переданный товар уходит от продавца; закон сохранения при обмене'),
  ('proc:trade_exchange', 2, 'object.q', 'object.q + medium.flow * dt', '', 'переданный товар приходит к покупателю; закон сохранения при обмене');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:market_equilibrium', 1, 'abs(object.gap) <= object.tolerance', 'object', 'равновесие', '', 1, 'рынок достиг равновесия: спрос {demand.q} равен предложению {supply.q} с допустимой разницей {object.tolerance}'),
  ('proc:inflation', 1, 'object.q <= object.q_limit', 'object', 'покупательная способность снизилась', '', 1, 'покупательная способность уменьшилась до {object.q}'),
  ('proc:trade_exchange', 1, 'agent.q <= 0', 'agent', 'товар передан', '', 1, 'обмен завершён: запас продавца исчерпан');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:market_equilibrium', 'is_a', 'proc:a_equilibrium', 'рынок приходит к равенству спроса и предложения', 'world:dynamics/dsoc/30'),
  ('proc:market_equilibrium', 'is_a', 'proc:a_feedback', 'изменение цены меняет спрос и предложение, а их разница меняет цену', 'world:dynamics/dsoc/30'),
  ('proc:market_equilibrium', 'concept', 'obj:market', NULL, 'world:dynamics/dsoc/30'),
  ('proc:market_equilibrium', 'event', 'ev:demand_grows', 'изменение спроса участвует в движении рынка', 'world:dynamics/dsoc/30'),
  ('proc:market_equilibrium', 'event', 'ev:price_rises', 'изменение цены является следствием избытка спроса', 'world:dynamics/dsoc/30'),
  ('proc:market_equilibrium', 'event', 'ev:supply_grows', 'рост цены может увеличить предложение', 'world:dynamics/dsoc/30'),
  ('proc:market_equilibrium', 'law', 'law:market_equilibrium', NULL, 'world:dynamics/dsoc/30'),
  ('proc:inflation', 'is_a', 'proc:a_decay', 'покупательная способность затухает', 'world:dynamics/dsoc/30'),
  ('proc:inflation', 'concept', 'obj:inflation', NULL, 'world:dynamics/dsoc/30'),
  ('proc:inflation', 'causes', 'proc:trade_exchange', 'изменение покупательной способности влияет на обмен', 'world:dynamics/dsoc/30'),
  ('proc:inflation', 'law', 'law:inflation_purchasing_power', NULL, 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'is_a', 'proc:a_transfer', 'товар и деньги переходят между сторонами', 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'concept', 'obj:trade', NULL, 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'concept', 'obj:exchange', NULL, 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'event', 'ev:human_exchanges_goods', NULL, 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'event', 'ev:human_gets_goods', NULL, 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'law', 'law:exchange_conservation', NULL, 'world:dynamics/dsoc/30'),
  ('proc:competition', 'is_a', 'proc:a_interaction', 'участники взаимодействуют, добиваясь несовместимых результатов', 'world:dynamics/dsoc/30'),
  ('proc:competition', 'concept', 'obj:competition', NULL, 'world:dynamics/dsoc/30'),
  ('proc:competition', 'prevents', 'proc:cooperation', 'конкуренция препятствует совместному действию в той же цели', 'world:dynamics/dsoc/30'),
  ('proc:cooperation', 'is_a', 'proc:a_interaction', 'участники согласуют взаимные действия', 'world:dynamics/dsoc/30'),
  ('proc:cooperation', 'enables', 'proc:trade_exchange', 'согласование действий делает обмен возможным', 'world:dynamics/dsoc/30'),
  ('proc:cooperation', 'opposite', 'proc:competition', 'сотрудничество противоположно соперничеству за один результат', 'world:dynamics/dsoc/30'),
  ('proc:conflict', 'is_a', 'proc:a_interaction', 'конфликт является взаимодействием сторон с несовместимыми целями', 'world:dynamics/dsoc/30'),
  ('proc:conflict', 'concept', 'obj:conflict', NULL, 'world:dynamics/dsoc/30'),
  ('proc:conflict', 'event', 'ev:psy_conflict_escalates', 'эскалация конфликта — событие конфликта', 'world:dynamics/dsoc/30'),
  ('proc:conflict', 'causes', 'proc:conflict_resolution', 'противостояние требует разрешения', 'world:dynamics/dsoc/30'),
  ('proc:conflict_resolution', 'is_a', 'proc:a_interaction', 'разрешение меняет взаимодействие сторон', 'world:dynamics/dsoc/30'),
  ('proc:conflict_resolution', 'concept', 'obj:conflict', 'процесс относится к конфликту', 'world:dynamics/dsoc/30'),
  ('proc:conflict_resolution', 'opposite', 'proc:conflict', 'разрешение прекращает конфликт', 'world:dynamics/dsoc/30'),
  ('proc:law_adoption', 'is_a', 'proc:a_transformation', 'проект становится действующим законом', 'world:dynamics/dsoc/30'),
  ('proc:law_adoption', 'concept', 'obj:law', NULL, 'world:dynamics/dsoc/30'),
  ('proc:law_adoption', 'enables', 'proc:conflict_resolution', 'обязательное правило может закрепить разрешение конфликта', 'world:dynamics/dsoc/30'),
  ('proc:law_adoption', 'enables', 'proc:cooperation', 'общее правило создаёт условия для согласованных действий', 'world:dynamics/dsoc/30'),
  ('proc:law_proposal', 'is_a', 'proc:a_transformation', 'формирование проекта меняет правило из замысла в текст', 'world:dynamics/dsoc/30'),
  ('proc:law_proposal', 'part_of', 'proc:law_adoption', 'предложение — первая стадия принятия закона', 'world:dynamics/dsoc/30'),
  ('proc:law_discussion', 'is_a', 'proc:a_interaction', 'обсуждение — взаимодействие участников', 'world:dynamics/dsoc/30'),
  ('proc:law_discussion', 'part_of', 'proc:law_adoption', 'обсуждение — стадия принятия закона', 'world:dynamics/dsoc/30'),
  ('proc:law_vote', 'is_a', 'proc:a_interaction', 'голосование координирует решение участников', 'world:dynamics/dsoc/30'),
  ('proc:law_vote', 'part_of', 'proc:law_adoption', 'принятие — стадия принятия закона', 'world:dynamics/dsoc/30'),
  ('proc:law_enactment', 'is_a', 'proc:a_transformation', 'правило становится действующим законом', 'world:dynamics/dsoc/30'),
  ('proc:law_enactment', 'part_of', 'proc:law_adoption', 'вступление в действие — заключительная стадия принятия закона', 'world:dynamics/dsoc/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:market_equilibrium', 'proc:a_equilibrium', 'object.q_eq', 'object.gap', 'world:dynamics/dsoc/30'),
  ('proc:market_equilibrium', 'proc:a_equilibrium', 'object.rate', 'object.rate', 'world:dynamics/dsoc/30'),
  ('proc:inflation', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/dsoc/30'),
  ('proc:inflation', 'proc:a_decay', 'object.rate', 'object.rate', 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'proc:a_transfer', 'agent.q', 'agent.q', 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dsoc/30'),
  ('proc:trade_exchange', 'proc:a_transfer', 'object.flow', 'medium.flow', 'world:dynamics/dsoc/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:market', 'неравновесный', 'равновесный', 'proc:market_equilibrium', 'спрос и предложение сравнялись с допустимой разницей', 'abs(self.demand - self.supply) <= self.tolerance', 1, 'world:dynamics/dsoc/30'),
  ('obj:money', 'сохраняющий покупательную способность', 'теряющий покупательную способность', 'proc:inflation', 'общий уровень цен растёт', 'self.q <= self.q_limit', 1, 'world:dynamics/dsoc/30'),
  ('obj:goods', 'у продавца', 'у покупателя', 'proc:trade_exchange', 'товар передан в обмене', 'self.q <= 0', 1, 'world:dynamics/dsoc/30'),
  ('obj:conflict', 'неразрешённый', 'разрешённый', 'proc:conflict_resolution', 'стороны договорились или приняли обязательное решение', '', 1, 'world:dynamics/dsoc/30'),
  ('obj:bill', 'проект', 'закон', 'proc:law_adoption', 'проект прошёл обсуждение и принят установленным порядком', '', 0, 'world:dynamics/dsoc/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:market_equilibrium', 'уравновешиваться'), ('proc:market_equilibrium', 'сравниваться'),
  ('proc:inflation', 'обесцениваться'), ('proc:inflation', 'дорожать'),
  ('proc:trade_exchange', 'обмениваться'), ('proc:trade_exchange', 'торговать'),
  ('proc:competition', 'конкурировать'), ('proc:competition', 'соревноваться'),
  ('proc:cooperation', 'сотрудничать'), ('proc:cooperation', 'объединяться'),
  ('proc:conflict', 'конфликтовать'), ('proc:conflict', 'спорить'),
  ('proc:conflict_resolution', 'разрешать'), ('proc:conflict_resolution', 'договариваться'),
  ('proc:law_adoption', 'принимать'), ('proc:law_adoption', 'утверждать'),
  ('proc:law_proposal', 'предлагать'), ('proc:law_discussion', 'обсуждать'),
  ('proc:law_vote', 'голосовать'), ('proc:law_enactment', 'вступать');
