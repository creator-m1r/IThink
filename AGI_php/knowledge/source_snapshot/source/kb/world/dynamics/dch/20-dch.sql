-- Слои динамики: коррозия и окисление. Источники: учебник «Химия»;
-- Encyclopaedia Britannica, статьи «Corrosion» и «Patina»; Chemistry LibreTexts,
-- «Corrosion» и «Passivation». Численные скорости коррозии не заданы без образца,
-- площади, среды и источника: их значение передаётся сцене через --set.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_process_role WHERE process IN ('proc:corrosion', 'proc:iron_rusting', 'proc:copper_oxidation', 'proc:aluminium_oxidation', 'proc:painting_protection', 'proc:zinc_coating');
DELETE FROM rita_process_rule WHERE process IN ('proc:corrosion', 'proc:iron_rusting', 'proc:copper_oxidation', 'proc:aluminium_oxidation', 'proc:painting_protection', 'proc:zinc_coating');
DELETE FROM rita_process_trigger WHERE process IN ('proc:corrosion', 'proc:iron_rusting', 'proc:copper_oxidation', 'proc:aluminium_oxidation', 'proc:painting_protection', 'proc:zinc_coating');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_process_verb WHERE process IN ('proc:corrosion', 'proc:iron_rusting', 'proc:copper_oxidation', 'proc:aluminium_oxidation', 'proc:painting_protection', 'proc:zinc_coating');
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dch/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dch/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:zinc', 'object', 'цинк', '', '', 'm', 'kb', 'world:dynamics/dch/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:zinc', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:dynamics/dch/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:zinc', 1, 'essential', 'is_a', 'obj:metal', 'цинк — металл, которым покрывают железо и сталь для защиты от коррозии', 'world:dynamics/dch/20');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:metal_corrosion', 'химическое окисление металла', 'metal + oxygen + water -> corrosion_product',
   'Коррозия металла идёт при химическом или электрохимическом взаимодействии с окружающей средой; для ржавления железа нужны вода и кислород. Источник: Encyclopaedia Britannica, «Corrosion»; учебник «Химия», раздел «Коррозия металлов».',
   'world:dynamics/dch/20');
REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:metal_corrosion', 1, 'obj:metal', 'metal', '', 'world:dynamics/dch/20'),
  ('law:metal_corrosion', 2, 'obj:oxygen', 'oxygen', '', 'world:dynamics/dch/20'),
  ('law:metal_corrosion', 3, 'obj:water', 'water', '', 'world:dynamics/dch/20'),
  ('law:metal_corrosion', 4, 'obj:corrosion_product', 'corrosion_product', '', 'world:dynamics/dch/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:corrosion', 'коррозия', 'chemical', 'Металл постепенно разрушается при взаимодействии с окружающей средой; вода и кислород делают ржавление железа возможным.', 'world:dynamics/dch/20'),
  ('proc:iron_rusting', 'ржавление железа', 'chemical', 'Железо окисляется в присутствии воды и кислорода, образуя рыхлые продукты коррозии — ржавчину.', 'world:dynamics/dch/20'),
  ('proc:copper_oxidation', 'окисление меди', 'chemical', 'Медь взаимодействует с компонентами окружающей среды; на поверхности со временем образуется патина.', 'world:dynamics/dch/20'),
  ('proc:aluminium_oxidation', 'окисление алюминия', 'chemical', 'Алюминий быстро покрывается плотной оксидной плёнкой, которая ограничивает дальнейшее взаимодействие металла со средой.', 'world:dynamics/dch/20'),
  ('proc:painting_protection', 'защита окраской', 'chemical', 'Слой краски отделяет поверхность металла от воды и кислорода и поэтому препятствует коррозии, пока покрытие сохраняет целостность.', 'world:dynamics/dch/20'),
  ('proc:zinc_coating', 'защита цинкованием', 'chemical', 'Цинковое покрытие отделяет сталь от среды и защищает её от коррозии; цинк также может расходоваться как более активный металл.', 'world:dynamics/dch/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:corrosion', 'object', 'obj:metal', 'металл'),
  ('proc:corrosion', 'medium', 'obj:water', 'вода'),
  ('proc:corrosion', 'agent', 'obj:oxygen', 'кислород'),
  ('proc:iron_rusting', 'object', 'obj:iron', 'железо'),
  ('proc:iron_rusting', 'medium', 'obj:water', 'вода'),
  ('proc:iron_rusting', 'agent', 'obj:oxygen', 'кислород'),
  ('proc:copper_oxidation', 'object', 'obj:copper', 'медь'),
  ('proc:copper_oxidation', 'agent', 'obj:oxygen', 'кислород'),
  ('proc:aluminium_oxidation', 'object', 'obj:aluminium', 'алюминий'),
  ('proc:aluminium_oxidation', 'agent', 'obj:oxygen', 'кислород'),
  ('proc:painting_protection', 'object', 'obj:metal', 'металл'),
  ('proc:painting_protection', 'tool', 'obj:paint', 'краска'),
  ('proc:zinc_coating', 'object', 'obj:iron', 'железо'),
  ('proc:zinc_coating', 'tool', 'obj:zinc', 'цинк');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:corrosion', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'убыль запаса металла на отток за шаг; общая схема убыли proc:a_depletion, численный отток задаётся сценой и не выдумывается');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:corrosion', 1, 'object.q <= 0', 'object', 'разрушен коррозией', '', 1, 'запас металла исчерпан: коррозия завершила заданную сцену'),
  ('proc:corrosion', 2, 'agent.O2 <= 0', 'object', 'коррозия не идёт', '', 1, 'коррозия не начинается: в сцене нет доступного кислорода'),
  ('proc:iron_rusting', 1, 'agent.O2 <= 0', 'object', 'не ржавеет', '', 1, 'ржавление не идёт: нет кислорода'),
  ('proc:aluminium_oxidation', 1, 'agent.O2 <= 0', 'object', 'не окисляется', '', 1, 'окисление алюминия не идёт: нет кислорода');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:corrosion', 'is_a', 'proc:a_depletion', 'коррозия проявляется как убыль материала', 'world:dynamics/dch/20'),
  ('proc:corrosion', 'is_a', 'proc:a_transformation', 'металл превращается в продукты коррозии', 'world:dynamics/dch/20'),
  ('proc:corrosion', 'concept', 'obj:corrosion', 'понятие дерева коррозия', 'world:dynamics/dch/20'),
  ('proc:corrosion', 'law', 'law:metal_corrosion', 'окисление металла средой', 'world:dynamics/dch/20'),
  ('proc:corrosion', 'enables', 'proc:iron_rusting', 'вода и кислород в составе процесса делают ржавление возможным', 'world:dynamics/dch/20'),
  ('proc:iron_rusting', 'is_a', 'proc:corrosion', 'ржавление — частный случай коррозии железа', 'world:dynamics/dch/20'),
  ('proc:iron_rusting', 'is_a', 'proc:a_transformation', 'железо превращается в ржавчину', 'world:dynamics/dch/20'),
  ('proc:iron_rusting', 'concept', 'obj:rust', 'продукт ржавления', 'world:dynamics/dch/20'),
  ('proc:iron_rusting', 'causes', 'proc:corrosion', 'ржавление является проявлением разрушения железа', 'world:dynamics/dch/20'),
  ('proc:copper_oxidation', 'is_a', 'proc:a_transformation', 'медь превращается в поверхностные продукты окисления', 'world:dynamics/dch/20'),
  ('proc:copper_oxidation', 'concept', 'obj:oxidation', 'окисление меди', 'world:dynamics/dch/20'),
  ('proc:copper_oxidation', 'causes', 'proc:corrosion', 'окисление поверхности относится к коррозионным процессам', 'world:dynamics/dch/20'),
  ('proc:aluminium_oxidation', 'is_a', 'proc:a_transformation', 'образуется новое поверхностное соединение', 'world:dynamics/dch/20'),
  ('proc:aluminium_oxidation', 'concept', 'obj:oxidation', 'окисление алюминия', 'world:dynamics/dch/20'),
  ('proc:aluminium_oxidation', 'causes', 'proc:corrosion', 'окисление — начальная стадия взаимодействия металла со средой', 'world:dynamics/dch/20'),
  ('proc:aluminium_oxidation', 'prevents', 'proc:corrosion', 'плотная оксидная плёнка ограничивает дальнейшую коррозию', 'world:dynamics/dch/20'),
  ('proc:painting_protection', 'is_a', 'proc:a_change', 'покрытие меняет доступ среды к металлу', 'world:dynamics/dch/20'),
  ('proc:painting_protection', 'concept', 'obj:paint', 'краска как защитное покрытие', 'world:dynamics/dch/20'),
  ('proc:painting_protection', 'prevents', 'proc:corrosion', 'покрытие отделяет металл от воды и кислорода', 'world:dynamics/dch/20'),
  ('proc:zinc_coating', 'is_a', 'proc:a_change', 'цинкование меняет поверхность железа', 'world:dynamics/dch/20'),
  ('proc:zinc_coating', 'concept', 'obj:zinc', 'цинк как защитный металл', 'world:dynamics/dch/20'),
  ('proc:zinc_coating', 'prevents', 'proc:corrosion', 'цинковый слой препятствует контакту стали со средой', 'world:dynamics/dch/20'),
  ('proc:corrosion', 'opposite', 'proc:painting_protection', 'разрушение среды и защитное отделение направлены противоположно', 'world:dynamics/dch/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:corrosion', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dch/20'),
  ('proc:corrosion', 'proc:a_depletion', 'object.outflow', 'object.outflow', 'world:dynamics/dch/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:iron', 'блестящее', 'ржавое', 'proc:iron_rusting', 'на железо одновременно действуют вода и кислород', 'self.O2 > 0', 0, 'world:dynamics/dch/20'),
  ('obj:copper', 'блестящее', 'патинированное', 'proc:copper_oxidation', 'медь окисляется на воздухе и покрывается патиной', 'self.O2 > 0', 0, 'world:dynamics/dch/20'),
  ('obj:aluminium', 'блестящее', 'покрытое защитной плёнкой', 'proc:aluminium_oxidation', 'алюминий окисляется и покрывается плотной защитной плёнкой', 'self.O2 > 0', 0, 'world:dynamics/dch/20');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:corrosion', 'корродировать'), ('proc:corrosion', 'ржаветь'),
  ('proc:iron_rusting', 'ржаветь'), ('proc:iron_rusting', 'заржаветь'),
  ('proc:copper_oxidation', 'окисляться'), ('proc:copper_oxidation', 'окислиться'),
  ('proc:aluminium_oxidation', 'окисляться'), ('proc:aluminium_oxidation', 'окислиться');
