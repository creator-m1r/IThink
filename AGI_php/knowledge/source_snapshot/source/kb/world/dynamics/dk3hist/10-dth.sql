-- История: жизненный цикл государства на примерах Древнего Египта, Рима и Византии.
-- Качественные процессы: стадии и общеизвестные причины без выдуманных чисел.
-- Метка строк: world:dynamics/dk3hist/10.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3hist/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3hist/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3hist/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3hist/10';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3hist/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3hist/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3hist/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3hist/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:state_lifecycle', 'proc:state_formation',
  'proc:state_flourishing', 'proc:state_decline'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:state_lifecycle', 'proc:state_formation',
  'proc:state_flourishing', 'proc:state_decline'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:state_lifecycle', 'object', 'цикл', 'жизненный государственный', '', 'm', 'kb', 'world:dynamics/dk3hist/10', 'kb', NULL),
  ('obj:state_formation', 'object', 'возникновение', '', 'государство:gen_sg', 'n', 'kb', 'world:dynamics/dk3hist/10', 'kb', NULL),
  ('obj:state_flourishing', 'object', 'расцвет', '', 'государство:gen_sg', 'm', 'kb', 'world:dynamics/dk3hist/10', 'kb', NULL),
  ('obj:state_decline', 'object', 'упадок', '', 'государство:gen_sg', 'm', 'kb', 'world:dynamics/dk3hist/10', 'kb', NULL),
  ('obj:byzantium', 'object', 'цивилизация', 'византийская', '', 'f', 'kb', 'world:dynamics/dk3hist/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:state_lifecycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3hist/10', 'kb'),
  ('obj:state_formation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3hist/10', 'kb'),
  ('obj:state_flourishing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3hist/10', 'kb'),
  ('obj:state_decline', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3hist/10', 'kb'),
  ('obj:byzantium', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:dynamics/dk3hist/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:state_lifecycle', 1, 'essential', 'is_a', 'obj:process', 'жизненный государственный цикл — последовательность возникновения, расцвета и упадка государства', 'world:dynamics/dk3hist/10 — учебник истории для основной школы'),
  ('obj:state_formation', 1, 'essential', 'is_a', 'obj:process', 'возникновение государства — объединение населения под публичной властью на определённой территории', 'world:dynamics/dk3hist/10 — Большая российская энциклопедия, статья «Государство»'),
  ('obj:state_flourishing', 1, 'essential', 'is_a', 'obj:process', 'расцвет государства — период укрепления управления, хозяйства, культуры и влияния государства', 'world:dynamics/dk3hist/10 — учебник истории для основной школы'),
  ('obj:state_decline', 1, 'essential', 'is_a', 'obj:process', 'упадок государства — ослабление управления, хозяйства, общественных связей или внешнего положения государства', 'world:dynamics/dk3hist/10 — учебник истории для основной школы'),
  ('obj:byzantium', 1, 'essential', 'is_a', 'obj:civilization', 'византийская цивилизация — восточная римская государственная и культурная традиция со столицей в Константинополе', 'world:dynamics/dk3hist/10 — Encyclopaedia Britannica, статья «Byzantine Empire»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:state_lifecycle', 'world:dynamics/dk3hist/10'),
  ('dom:science.history', 'obj:state_formation', 'world:dynamics/dk3hist/10'),
  ('dom:science.history', 'obj:state_flourishing', 'world:dynamics/dk3hist/10'),
  ('dom:science.history', 'obj:state_decline', 'world:dynamics/dk3hist/10'),
  ('dom:science.history', 'obj:byzantium', 'world:dynamics/dk3hist/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:state_lifecycle', 'жизненный цикл государства', 'social', 'государство проходит связанные стадии возникновения, расцвета и упадка; конкретная длительность и последовательность событий различаются по истории', 'world:dynamics/dk3hist/10'),
  ('proc:state_formation', 'возникновение государства', 'social', 'население объединяется под публичной властью на территории; управление, правила и сбор ресурсов становятся устойчивыми', 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'расцвет государства', 'social', 'государство укрепляет управление, хозяйство, культуру, торговлю и влияние при относительной внутренней устойчивости', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'упадок государства', 'social', 'ослабление управления и хозяйства сочетается с внутренними конфликтами или внешним давлением и уменьшает способность государства сохранять единство', 'world:dynamics/dk3hist/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:state_lifecycle', 'object', 'obj:state', 'государство'),
  ('proc:state_lifecycle', 'medium', 'obj:society', 'общество'),
  ('proc:state_formation', 'agent', 'obj:society', 'объединяющееся население'),
  ('proc:state_formation', 'object', 'obj:state', 'возникающее государство'),
  ('proc:state_formation', 'medium', 'obj:territory', 'территория'),
  ('proc:state_flourishing', 'agent', 'obj:government', 'органы управления'),
  ('proc:state_flourishing', 'object', 'obj:state', 'государство'),
  ('proc:state_flourishing', 'medium', 'obj:society', 'общество'),
  ('proc:state_decline', 'agent', 'obj:government', 'ослабевающие органы управления'),
  ('proc:state_decline', 'object', 'obj:state', 'ослабевающее государство'),
  ('proc:state_decline', 'medium', 'obj:society', 'общество');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:state_lifecycle', 'is_a', 'proc:a_lifecycle', 'государство проходит последовательные исторические стадии', 'world:dynamics/dk3hist/10'),
  ('proc:state_lifecycle', 'concept', 'obj:state_lifecycle', NULL, 'world:dynamics/dk3hist/10'),
  ('proc:state_formation', 'is_a', 'proc:state_lifecycle', 'возникновение — начальная стадия жизненного цикла государства', 'world:dynamics/dk3hist/10'),
  ('proc:state_formation', 'is_a', 'proc:a_combination', 'население объединяется в устойчивую политическую организацию', 'world:dynamics/dk3hist/10'),
  ('proc:state_formation', 'part_of', 'proc:state_lifecycle', 'начальная стадия', 'world:dynamics/dk3hist/10'),
  ('proc:state_formation', 'concept', 'obj:state_formation', NULL, 'world:dynamics/dk3hist/10'),
  ('proc:state_formation', 'enables', 'proc:taxation', 'устойчивое государство создаёт условия для сбора обязательных платежей', 'world:dynamics/dk3hist/10'),
  ('proc:state_formation', 'enables', 'proc:law_adoption', 'публичная власть создаёт условия для принятия обязательных правил', 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'is_a', 'proc:state_lifecycle', 'расцвет — зрелая стадия жизненного цикла государства', 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'is_a', 'proc:a_growth', 'в период расцвета расширяются возможности государства и общества', 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'part_of', 'proc:state_lifecycle', 'зрелая стадия', 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'concept', 'obj:state_flourishing', NULL, 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'enables', 'proc:trade_exchange', 'устойчивость и развитое управление поддерживают торговый обмен', 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'enables', 'proc:cooperation', 'устойчивые правила создают условия для сотрудничества', 'world:dynamics/dk3hist/10'),
  ('proc:state_flourishing', 'opposite', 'proc:state_decline', 'укрепление государства направлено противоположно его ослаблению', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'is_a', 'proc:state_lifecycle', 'упадок — поздняя стадия жизненного цикла государства', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'is_a', 'proc:a_decay', 'способность государства поддерживать единство и управление убывает', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'part_of', 'proc:state_lifecycle', 'поздняя стадия', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'concept', 'obj:state_decline', NULL, 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'causes', 'proc:organization_decline', 'ослабление государства уменьшает способность его организаций поддерживать общую деятельность', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'causes', 'proc:conflict', 'ослабление власти может усиливать столкновение внутренних интересов', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'prevents', 'proc:cooperation', 'ослабление общих правил затрудняет согласованные действия', 'world:dynamics/dk3hist/10'),
  ('proc:state_decline', 'opposite', 'proc:state_flourishing', 'ослабление государства направлено противоположно его укреплению', 'world:dynamics/dk3hist/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:ancient_egypt', 'не возникшее', 'возникшее', 'proc:state_formation', 'население долины Нила объединилось под устойчивой публичной властью', '', 0, 'world:dynamics/dk3hist/10'),
  ('obj:ancient_egypt', 'возникшее', 'расцветшее', 'proc:state_flourishing', 'управление, земледелие, строительство и культура достигли устойчивого развития', '', 1, 'world:dynamics/dk3hist/10'),
  ('obj:ancient_egypt', 'расцветшее', 'ослабевшее', 'proc:state_decline', 'внутренние трудности и внешнее давление ослабили единство государства', '', 1, 'world:dynamics/dk3hist/10'),
  ('obj:ancient_rome', 'не возникшее', 'возникшее', 'proc:state_formation', 'римская политическая общность установила устойчивую публичную власть', '', 0, 'world:dynamics/dk3hist/10'),
  ('obj:ancient_rome', 'возникшее', 'расцветшее', 'proc:state_flourishing', 'управление, хозяйство, дороги, торговля и культура достигли широкого развития', '', 1, 'world:dynamics/dk3hist/10'),
  ('obj:ancient_rome', 'расцветшее', 'ослабевшее', 'proc:state_decline', 'внутренние конфликты, трудности управления и внешнее давление ослабили государство', '', 1, 'world:dynamics/dk3hist/10'),
  ('obj:byzantium', 'не возникшее', 'возникшее', 'proc:state_formation', 'восточная римская государственная традиция сохранила устойчивую публичную власть', '', 0, 'world:dynamics/dk3hist/10'),
  ('obj:byzantium', 'возникшее', 'расцветшее', 'proc:state_flourishing', 'управление, торговля, городская жизнь и культура достигли высокого развития', '', 1, 'world:dynamics/dk3hist/10'),
  ('obj:byzantium', 'расцветшее', 'ослабевшее', 'proc:state_decline', 'внутренние трудности и внешнее давление уменьшили территории и возможности государства', '', 1, 'world:dynamics/dk3hist/10');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:state_lifecycle', 'развиваться'), ('proc:state_lifecycle', 'проходить'),
  ('proc:state_formation', 'возникать'), ('proc:state_formation', 'образовываться'),
  ('proc:state_flourishing', 'расцветать'), ('proc:state_flourishing', 'укрепляться'),
  ('proc:state_decline', 'ослабевать'), ('proc:state_decline', 'приходить в упадок');
