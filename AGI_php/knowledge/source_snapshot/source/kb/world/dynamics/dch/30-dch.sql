-- Слои динамики: растворение, реакции в растворах, брожение и гниение.
-- Источники: учебник «Химия»; ИЮПАК Gold Book, статьи «dissolution»,
-- «neutralization» и «fermentation»; учебник биологии, раздел «Разложение
-- органических веществ». Численные скорости, пределы растворимости и
-- концентрации не заданы без конкретного вещества, температуры и источника.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_process_role WHERE process IN ('proc:dissolution', 'proc:saturation', 'proc:solution_crystallization', 'proc:neutralization', 'proc:soda_vinegar_reaction', 'proc:salt_formation', 'proc:carbon_dioxide_release', 'proc:fermentation', 'proc:ethanol_formation', 'proc:rotting');
DELETE FROM rita_process_rule WHERE process IN ('proc:dissolution', 'proc:saturation', 'proc:solution_crystallization', 'proc:neutralization', 'proc:soda_vinegar_reaction', 'proc:salt_formation', 'proc:carbon_dioxide_release', 'proc:fermentation', 'proc:ethanol_formation', 'proc:rotting');
DELETE FROM rita_process_trigger WHERE process IN ('proc:dissolution', 'proc:saturation', 'proc:solution_crystallization', 'proc:neutralization', 'proc:soda_vinegar_reaction', 'proc:salt_formation', 'proc:carbon_dioxide_release', 'proc:fermentation', 'proc:ethanol_formation', 'proc:rotting');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_process_verb WHERE process IN ('proc:dissolution', 'proc:saturation', 'proc:solution_crystallization', 'proc:neutralization', 'proc:soda_vinegar_reaction', 'proc:fermentation', 'proc:rotting');
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dch/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dch/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:dissolution', 'object', 'растворение', '', '', 'n', 'kb', 'world:dynamics/dch/30', 'kb', NULL),
  ('obj:saturation', 'object', 'насыщение', '', '', 'n', 'kb', 'world:dynamics/dch/30', 'kb', NULL),
  ('obj:neutralization', 'object', 'нейтрализация', '', '', 'f', 'kb', 'world:dynamics/dch/30', 'kb', NULL),
  ('obj:vinegar', 'object', 'уксус', '', '', 'm', 'kb', 'world:dynamics/dch/30', 'kb', NULL),
  ('obj:baking_soda', 'object', 'сода', '', '', 'f', 'kb', 'world:dynamics/dch/30', 'kb', NULL),
  ('obj:rotting', 'object', 'гниение', '', '', 'n', 'kb', 'world:dynamics/dch/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dissolution', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:dynamics/dch/30', 'kb'),
  ('obj:saturation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:dynamics/dch/30', 'kb'),
  ('obj:neutralization', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:dynamics/dch/30', 'kb'),
  ('obj:vinegar', 'is_a', 'obj:acid', NULL, 1, 'kb', 'world:dynamics/dch/30', 'kb'),
  ('obj:baking_soda', 'is_a', 'obj:salt', NULL, 1, 'kb', 'world:dynamics/dch/30', 'kb'),
  ('obj:rotting', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:dynamics/dch/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:dissolution', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'растворение — распределение одного вещества в растворителе с образованием однородного раствора', 'world:dynamics/dch/30'),
  ('obj:saturation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'насыщение — достижение раствором предельного содержания растворённого вещества при данных условиях', 'world:dynamics/dch/30'),
  ('obj:neutralization', 1, 'essential', 'is_a', 'obj:chemical_reaction', 'нейтрализация — химическая реакция кислоты с основанием или щёлочью с образованием соли и воды', 'world:dynamics/dch/30'),
  ('obj:vinegar', 1, 'essential', 'is_a', 'obj:acid', 'уксус — водный раствор уксусной кислоты, применяемый в быту и пищевой промышленности', 'world:dynamics/dch/30'),
  ('obj:baking_soda', 1, 'essential', 'is_a', 'obj:salt', 'сода — соль, которая реагирует с кислотой с выделением углекислого газа', 'world:dynamics/dch/30'),
  ('obj:rotting', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'гниение — микробное разложение органического вещества с образованием более простых продуктов', 'world:dynamics/dch/30');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dissolution', 'растворение вещества', 'solute + solvent -> solution', 'Растворение — распределение растворяемого вещества в растворителе с образованием однородного раствора; растворимость зависит от вещества, температуры и условий. Источник: ИЮПАК Gold Book, «dissolution»; учебник «Химия».', 'world:dynamics/dch/30'),
  ('law:neutralization', 'нейтрализация', 'acid + base -> salt + water', 'Нейтрализация кислоты основанием приводит к образованию соли и воды. Источник: ИЮПАК Gold Book, «neutralization»; учебник «Химия».', 'world:dynamics/dch/30'),
  ('law:fermentation', 'спиртовое брожение', 'sugar -> ethanol + carbon_dioxide', 'При спиртовом брожении дрожжи превращают сахар в этанол и углекислый газ. Источник: ИЮПАК Gold Book, «fermentation»; учебник «Химия».', 'world:dynamics/dch/30'),
  ('law:rotting', 'разложение органического вещества', 'organic_matter -> decomposition_products', 'Гниение — микробное разложение органического вещества с образованием более простых веществ; скорость зависит от условий среды и состава вещества. Источник: учебник биологии, раздел «Круговорот веществ».', 'world:dynamics/dch/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dissolution', 1, 'obj:substance', 'solute', '', 'world:dynamics/dch/30'),
  ('law:dissolution', 2, 'obj:water', 'solvent', '', 'world:dynamics/dch/30'),
  ('law:dissolution', 3, 'obj:solution', 'solution', '', 'world:dynamics/dch/30'),
  ('law:neutralization', 1, 'obj:acid', 'acid', '', 'world:dynamics/dch/30'),
  ('law:neutralization', 2, 'obj:alkali', 'base', '', 'world:dynamics/dch/30'),
  ('law:neutralization', 3, 'obj:salt', 'salt', '', 'world:dynamics/dch/30'),
  ('law:neutralization', 4, 'obj:water', 'water', '', 'world:dynamics/dch/30'),
  ('law:fermentation', 1, 'obj:sugar', 'sugar', '', 'world:dynamics/dch/30'),
  ('law:fermentation', 2, 'obj:ethanol', 'ethanol', '', 'world:dynamics/dch/30'),
  ('law:fermentation', 3, 'obj:carbon_dioxide', 'carbon_dioxide', '', 'world:dynamics/dch/30'),
  ('law:rotting', 1, 'obj:food', 'organic_matter', '', 'world:dynamics/dch/30'),
  ('law:rotting', 2, 'obj:substance', 'decomposition_products', '', 'world:dynamics/dch/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:dissolution', 'растворение', 'chemical', 'Растворяемое вещество распределяется в растворителе и образует однородный раствор.', 'world:dynamics/dch/30'),
  ('proc:saturation', 'насыщение раствора', 'chemical', 'Содержание растворённого вещества возрастает до предела растворимости при данных условиях.', 'world:dynamics/dch/30'),
  ('proc:solution_crystallization', 'кристаллизация из раствора', 'chemical', 'При уменьшении растворимости растворённое вещество выходит из раствора и образует кристаллы.', 'world:dynamics/dch/30'),
  ('proc:neutralization', 'нейтрализация кислоты щёлочью', 'chemical', 'Кислота и щёлочь реагируют в растворе; продуктами являются соль и вода.', 'world:dynamics/dch/30'),
  ('proc:soda_vinegar_reaction', 'реакция соды с уксусом', 'chemical', 'Уксусная кислота реагирует с содой с выделением углекислого газа, образованием соли и воды.', 'world:dynamics/dch/30'),
  ('proc:salt_formation', 'образование соли', 'chemical', 'Соль образуется как продукт реакции кислоты с основанием или щёлочью.', 'world:dynamics/dch/30'),
  ('proc:carbon_dioxide_release', 'выделение углекислого газа', 'chemical', 'Углекислый газ появляется как продукт реакции или брожения и выходит из раствора.', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'брожение', 'chemical', 'Дрожжи потребляют сахар и превращают его в этанол и углекислый газ.', 'world:dynamics/dch/30'),
  ('proc:ethanol_formation', 'образование этанола', 'chemical', 'Этанол образуется как продукт спиртового брожения сахара дрожжами.', 'world:dynamics/dch/30'),
  ('proc:rotting', 'гниение', 'chemical', 'Микроорганизмы разлагают органическое вещество; образуются более простые продукты разложения.', 'world:dynamics/dch/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:dissolution', 'object', 'obj:substance', 'растворяемое вещество'), ('proc:dissolution', 'medium', 'obj:water', 'растворитель'), ('proc:dissolution', 'product', 'obj:solution', 'раствор'),
  ('proc:saturation', 'object', 'obj:solution', 'раствор'), ('proc:saturation', 'medium', 'obj:water', 'растворитель'),
  ('proc:solution_crystallization', 'object', 'obj:solution', 'раствор'), ('proc:solution_crystallization', 'product', 'obj:crystal', 'кристаллы'),
  ('proc:neutralization', 'agent', 'obj:acid', 'кислота'), ('proc:neutralization', 'object', 'obj:alkali', 'щёлочь'), ('proc:neutralization', 'product', 'obj:salt', 'соль'), ('proc:neutralization', 'medium', 'obj:water', 'растворитель'),
  ('proc:soda_vinegar_reaction', 'agent', 'obj:vinegar', 'уксус'), ('proc:soda_vinegar_reaction', 'object', 'obj:baking_soda', 'сода'), ('proc:soda_vinegar_reaction', 'product', 'obj:salt', 'соль'), ('proc:soda_vinegar_reaction', 'gas', 'obj:carbon_dioxide', 'углекислый газ'),
  ('proc:salt_formation', 'agent', 'obj:acid', 'кислота'), ('proc:salt_formation', 'product', 'obj:salt', 'соль'),
  ('proc:carbon_dioxide_release', 'object', 'obj:carbon_dioxide', 'углекислый газ'),
  ('proc:fermentation', 'agent', 'obj:yeast', 'дрожжи'), ('proc:fermentation', 'object', 'obj:sugar', 'сахар'), ('proc:fermentation', 'product', 'obj:ethanol', 'этанол'), ('proc:fermentation', 'gas', 'obj:carbon_dioxide', 'углекислый газ'),
  ('proc:ethanol_formation', 'agent', 'obj:yeast', 'дрожжи'), ('proc:ethanol_formation', 'object', 'obj:ethanol', 'этанол'),
  ('proc:rotting', 'agent', 'obj:fungus', 'микроорганизмы'), ('proc:rotting', 'object', 'obj:food', 'органическое вещество');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:dissolution', 1, 'object.q', 'max(0, object.q - object.rate * dt)', '', 'растворяемый запас убывает со скоростью растворения; скорость задаётся сценой, без выдуманного числа'),
  ('proc:dissolution', 2, 'product.q', 'product.q + object.rate * dt', '', 'раствор получает столько растворённого вещества, сколько ушло из растворяемого запаса; баланс вещества'),
  ('proc:saturation', 1, 'object.q', 'min(object.q_limit, object.q + object.rate * dt)', '', 'содержание растворённого вещества растёт до предела растворимости; значение предела задаётся сценой'),
  ('proc:solution_crystallization', 1, 'object.q', 'max(0, object.q - object.rate * dt)', '', 'растворённое вещество убывает из раствора при кристаллизации; скорость задаётся сценой'),
  ('proc:solution_crystallization', 2, 'product.q', 'product.q + object.rate * dt', '', 'кристаллы получают вещество, вышедшее из раствора; баланс вещества'),
  ('proc:neutralization', 1, 'agent.q', 'max(0, agent.q - object.rate * dt)', '', 'кислота расходуется в реакции; скорость задаётся сценой'),
  ('proc:neutralization', 2, 'object.q', 'max(0, object.q - object.rate * dt)', '', 'щёлочь расходуется в реакции; скорость задаётся сценой'),
  ('proc:neutralization', 3, 'product.q', 'product.q + object.rate * dt', '', 'соль образуется из прореагировавших веществ; стехиометрическое соотношение задаётся сценой'),
  ('proc:soda_vinegar_reaction', 1, 'agent.q', 'max(0, agent.q - object.rate * dt)', '', 'уксусная кислота расходуется в реакции; скорость задаётся сценой'),
  ('proc:soda_vinegar_reaction', 2, 'object.q', 'max(0, object.q - object.rate * dt)', '', 'сода расходуется в реакции; скорость задаётся сценой'),
  ('proc:soda_vinegar_reaction', 3, 'product.q', 'product.q + object.rate * dt', '', 'соль образуется как продукт реакции; выход задаётся сценой'),
  ('proc:soda_vinegar_reaction', 4, 'gas.q', 'gas.q + object.rate * dt', '', 'углекислый газ выделяется как продукт реакции; выход задаётся сценой'),
  ('proc:fermentation', 1, 'object.q', 'max(0, object.q - object.rate * dt)', '', 'сахар расходуется дрожжами; скорость брожения задаётся сценой'),
  ('proc:fermentation', 2, 'product.q', 'product.q + object.rate * dt', '', 'этанол образуется как продукт превращения сахара; выход задаётся сценой'),
  ('proc:fermentation', 3, 'gas.q', 'gas.q + object.rate * dt', '', 'углекислый газ образуется как продукт превращения сахара; выход задаётся сценой'),
  ('proc:rotting', 1, 'object.q', 'max(0, object.q - object.rate * dt)', '', 'органическое вещество убывает при микробном разложении; скорость задаётся сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:dissolution', 1, 'object.q <= 0', 'object', 'растворилось', '', 1, 'растворяемое вещество растворилось полностью'),
  ('proc:saturation', 1, 'object.q >= object.q_limit', 'object', 'насыщен', '', 1, 'раствор достиг предела насыщения {object.q_limit}'),
  ('proc:solution_crystallization', 1, 'object.q <= 0', 'object', 'кристаллизовался', '', 1, 'растворённое вещество вышло в кристаллы'),
  ('proc:neutralization', 1, 'agent.q <= 0 or object.q <= 0', 'product', 'образовалась соль', '', 1, 'нейтрализация завершилась: один из реагентов израсходован'),
  ('proc:soda_vinegar_reaction', 1, 'agent.q <= 0 or object.q <= 0', 'product', 'реакция завершилась', '', 1, 'реакция соды с уксусом завершилась, выделился углекислый газ'),
  ('proc:fermentation', 1, 'object.q <= 0', 'object', 'сахар сброжен', '', 1, 'сахар израсходован: образовались этанол и углекислый газ'),
  ('proc:rotting', 1, 'object.q <= 0', 'object', 'разложилось', '', 1, 'органическое вещество разложилось');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:dissolution', 'is_a', 'proc:a_spread', 'вещество распространяется в растворителе', 'world:dynamics/dch/30'),
  ('proc:dissolution', 'is_a', 'proc:a_combination', 'растворяемое вещество и растворитель образуют раствор', 'world:dynamics/dch/30'),
  ('proc:dissolution', 'concept', 'obj:dissolution', 'понятие дерева растворение', 'world:dynamics/dch/30'),
  ('proc:dissolution', 'law', 'law:dissolution', 'растворение вещества в растворителе', 'world:dynamics/dch/30'),
  ('proc:dissolution', 'causes', 'proc:saturation', 'накопление растворённого вещества ведёт к насыщению', 'world:dynamics/dch/30'),
  ('proc:dissolution', 'opposite', 'proc:solution_crystallization', 'растворение и выход вещества в кристаллы направлены противоположно', 'world:dynamics/dch/30'),
  ('proc:saturation', 'is_a', 'proc:a_equilibrium', 'при насыщении устанавливается предел между раствором и нерастворённым веществом', 'world:dynamics/dch/30'),
  ('proc:saturation', 'concept', 'obj:saturation', 'понятие дерева насыщение', 'world:dynamics/dch/30'),
  ('proc:saturation', 'enables', 'proc:solution_crystallization', 'изменение условий насыщенного раствора может вызвать кристаллизацию', 'world:dynamics/dch/30'),
  ('proc:solution_crystallization', 'is_a', 'proc:a_separation', 'вещество отделяется от раствора в виде кристаллов', 'world:dynamics/dch/30'),
  ('proc:solution_crystallization', 'is_a', 'proc:a_phase', 'растворённое вещество переходит в твёрдое состояние', 'world:dynamics/dch/30'),
  ('proc:solution_crystallization', 'concept', 'obj:crystallization', 'понятие дерева кристаллизация', 'world:dynamics/dch/30'),
  ('proc:solution_crystallization', 'opposite', 'proc:dissolution', 'кристаллизация из раствора обратна растворению', 'world:dynamics/dch/30'),
  ('proc:neutralization', 'is_a', 'proc:a_transformation', 'реагенты превращаются в соль и воду', 'world:dynamics/dch/30'),
  ('proc:neutralization', 'is_a', 'proc:a_interaction', 'кислота и щёлочь взаимодействуют в растворе', 'world:dynamics/dch/30'),
  ('proc:neutralization', 'concept', 'obj:neutralization', 'понятие дерева нейтрализация', 'world:dynamics/dch/30'),
  ('proc:neutralization', 'law', 'law:neutralization', 'реакция кислоты с основанием', 'world:dynamics/dch/30'),
  ('proc:neutralization', 'causes', 'proc:salt_formation', 'продукт нейтрализации — соль', 'world:dynamics/dch/30'),
  ('proc:soda_vinegar_reaction', 'is_a', 'proc:neutralization', 'реакция уксусной кислоты с содой — частный случай реакции кислоты с основанием', 'world:dynamics/dch/30'),
  ('proc:soda_vinegar_reaction', 'causes', 'proc:carbon_dioxide_release', 'реакция соды с уксусом выделяет углекислый газ', 'world:dynamics/dch/30'),
  ('proc:salt_formation', 'is_a', 'proc:a_transformation', 'реагенты превращаются в соль', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'is_a', 'proc:a_transformation', 'сахар превращается в этанол и углекислый газ', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'is_a', 'proc:a_interaction', 'дрожжи действуют на сахар', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'concept', 'obj:fermentation', 'понятие дерева брожение', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'law', 'law:fermentation', 'превращение сахара дрожжами', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'part_of', 'proc:ethanol_formation', 'образование этанола — стадия брожения', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'part_of', 'proc:carbon_dioxide_release', 'выделение углекислого газа — стадия брожения', 'world:dynamics/dch/30'),
  ('proc:ethanol_formation', 'is_a', 'proc:a_transformation', 'сахар превращается в этанол', 'world:dynamics/dch/30'),
  ('proc:carbon_dioxide_release', 'is_a', 'proc:a_transfer', 'углекислый газ выходит из реакционной системы', 'world:dynamics/dch/30'),
  ('proc:rotting', 'is_a', 'proc:a_depletion', 'запас органического вещества убывает', 'world:dynamics/dch/30'),
  ('proc:rotting', 'is_a', 'proc:a_transformation', 'органическое вещество превращается в продукты разложения', 'world:dynamics/dch/30'),
  ('proc:rotting', 'concept', 'obj:rotting', 'понятие дерева гниение', 'world:dynamics/dch/30'),
  ('proc:rotting', 'law', 'law:rotting', 'микробное разложение органического вещества', 'world:dynamics/dch/30'),
  ('proc:rotting', 'causes', 'proc:carbon_dioxide_release', 'разложение может образовывать углекислый газ', 'world:dynamics/dch/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:dissolution', 'proc:a_spread', 'object.q', 'object.q', 'world:dynamics/dch/30'),
  ('proc:dissolution', 'proc:a_spread', 'object.flow', 'object.rate', 'world:dynamics/dch/30'),
  ('proc:saturation', 'proc:a_equilibrium', 'object.q', 'object.q', 'world:dynamics/dch/30'),
  ('proc:saturation', 'proc:a_equilibrium', 'object.q_eq', 'object.q_limit', 'world:dynamics/dch/30'),
  ('proc:solution_crystallization', 'proc:a_separation', 'object.q', 'object.q', 'world:dynamics/dch/30'),
  ('proc:neutralization', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dch/30'),
  ('proc:fermentation', 'proc:a_transformation', 'object.flow', 'object.rate', 'world:dynamics/dch/30'),
  ('proc:rotting', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dch/30'),
  ('proc:rotting', 'proc:a_depletion', 'object.outflow', 'object.rate', 'world:dynamics/dch/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:substance', 'твёрдое', 'растворённое', 'proc:dissolution', 'вещество распределилось в растворителе и образовало раствор', 'self.q <= 0', 1, 'world:dynamics/dch/30'),
  ('obj:solution', 'ненасыщенный', 'насыщенный', 'proc:saturation', 'содержание растворённого вещества достигло предела растворимости', 'self.q >= self.q_limit', 1, 'world:dynamics/dch/30'),
  ('obj:solution', 'раствор', 'кристаллы и раствор', 'proc:solution_crystallization', 'растворимость уменьшилась, и часть вещества вышла из раствора', 'self.q > 0', 1, 'world:dynamics/dch/30'),
  ('obj:acid', 'кислый раствор', 'нейтральный раствор', 'proc:neutralization', 'кислота прореагировала со щёлочью', 'self.q <= 0', 1, 'world:dynamics/dch/30'),
  ('obj:sugar', 'сахар', 'продукты брожения', 'proc:fermentation', 'дрожжи израсходовали сахар и образовали этанол и углекислый газ', 'self.q <= 0', 0, 'world:dynamics/dch/30'),
  ('obj:food', 'свежее', 'гнилое', 'proc:rotting', 'микроорганизмы разложили органическое вещество', 'self.q <= 0', 0, 'world:dynamics/dch/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:dissolution', 'растворяться'), ('proc:dissolution', 'растворить'),
  ('proc:saturation', 'насыщаться'), ('proc:saturation', 'насытиться'),
  ('proc:solution_crystallization', 'кристаллизоваться'), ('proc:solution_crystallization', 'кристаллизоваться'),
  ('proc:neutralization', 'нейтрализовать'), ('proc:neutralization', 'нейтрализоваться'),
  ('proc:soda_vinegar_reaction', 'реагировать'), ('proc:soda_vinegar_reaction', 'вспениваться'),
  ('proc:fermentation', 'бродить'), ('proc:fermentation', 'сбраживать'),
  ('proc:rotting', 'гнить'), ('proc:rotting', 'сгнить');
