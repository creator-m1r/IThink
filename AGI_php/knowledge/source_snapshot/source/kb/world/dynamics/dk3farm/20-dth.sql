-- Динамика животноводства: выращивание телят, кормление, выпас,
-- надой молока и стрижка овец. Процессы качественные: нормы кормления,
-- привеса, надоя, площади выпаса и выхода шерсти зависят от породы,
-- возраста, корма и технологии и без отдельного источника не записываются.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3farm/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3farm/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3farm/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3farm/20';
DELETE FROM rita_process_role WHERE process IN (
  'proc:livestock_farming', 'proc:calf_rearing', 'proc:livestock_feeding',
  'proc:livestock_grazing', 'proc:cow_milking', 'proc:sheep_shearing'
);
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3farm/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3farm/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3farm/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:calf_rearing', 'object', 'выращивание', '', 'телёнок:gen_pl', 'n', 'kb', 'world:dynamics/dk3farm/20', 'kb', NULL),
  ('obj:livestock_feeding', 'object', 'кормление', '', 'скот:gen_sg', 'n', 'kb', 'world:dynamics/dk3farm/20', 'kb', NULL),
  ('obj:livestock_grazing', 'object', 'выпас', '', 'скот:gen_sg', 'm', 'kb', 'world:dynamics/dk3farm/20', 'kb', NULL),
  ('obj:sheep_shearing', 'object', 'стрижка', '', 'овца:gen_pl', 'f', 'kb', 'world:dynamics/dk3farm/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calf_rearing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk3farm/20', 'kb'),
  ('obj:livestock_feeding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk3farm/20', 'kb'),
  ('obj:livestock_grazing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk3farm/20', 'kb'),
  ('obj:sheep_shearing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk3farm/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:calf_rearing', 1, 'essential', 'is_a', 'obj:activity', 'выращивание телят — уход и питание телят до перехода к самостоятельному питанию', 'world:dynamics/dk3farm/20'),
  ('obj:livestock_feeding', 1, 'essential', 'is_a', 'obj:activity', 'кормление скота — выдача и получение корма сельскохозяйственными животными', 'world:dynamics/dk3farm/20'),
  ('obj:livestock_grazing', 1, 'essential', 'is_a', 'obj:activity', 'выпас скота — получение травяного корма животными на пастбище', 'world:dynamics/dk3farm/20'),
  ('obj:sheep_shearing', 1, 'essential', 'is_a', 'obj:activity', 'стрижка овец — отделение шерстного покрова овцы для получения шерсти', 'world:dynamics/dk3farm/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:livestock_farming', 'животноводство', 'life', 'управляемая последовательность содержания, кормления, выращивания и получения продукции от сельскохозяйственных животных', 'world:dynamics/dk3farm/20'),
  ('proc:calf_rearing', 'выращивание телят', 'life', 'телёнок получает уход и питание, развивается и переходит к самостоятельному питанию', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_feeding', 'кормление скота', 'life', 'сельскохозяйственное животное получает корм и усваивает вещества, необходимые для жизнедеятельности и роста', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_grazing', 'выпас скота', 'life', 'травоядные сельскохозяйственные животные получают корм, поедая траву на пастбище', 'world:dynamics/dk3farm/20'),
  ('proc:cow_milking', 'надой молока', 'life', 'от коровы получают молоко ручной или машинной дойкой', 'world:dynamics/dk3farm/20'),
  ('proc:sheep_shearing', 'стрижка овец', 'life', 'шерстный покров овцы отделяют от животного и получают шерсть', 'world:dynamics/dk3farm/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:livestock_farming', 'object', 'obj:livestock_farming', 'животноводство'),
  ('proc:livestock_farming', 'medium', 'obj:pasture', 'пастбище'),
  ('proc:calf_rearing', 'agent', 'obj:farmer', 'фермер'),
  ('proc:calf_rearing', 'object', 'obj:calf', 'телёнок'),
  ('proc:calf_rearing', 'medium', 'obj:cowshed', 'коровник'),
  ('proc:livestock_feeding', 'agent', 'obj:farmer', 'фермер'),
  ('proc:livestock_feeding', 'object', 'obj:animal', 'сельскохозяйственное животное'),
  ('proc:livestock_feeding', 'tool', 'obj:fodder', 'корм'),
  ('proc:livestock_grazing', 'agent', 'obj:animal', 'животное'),
  ('proc:livestock_grazing', 'object', 'obj:grass', 'трава'),
  ('proc:livestock_grazing', 'medium', 'obj:pasture', 'пастбище'),
  ('proc:cow_milking', 'agent', 'obj:farmer', 'дояр или фермер'),
  ('proc:cow_milking', 'object', 'obj:cow', 'корова'),
  ('proc:cow_milking', 'tool', 'obj:milking_machine', 'доильная машина'),
  ('proc:cow_milking', 'medium', 'obj:milk', 'молоко'),
  ('proc:sheep_shearing', 'agent', 'obj:farmer', 'фермер'),
  ('proc:sheep_shearing', 'object', 'obj:sheep', 'овца'),
  ('proc:sheep_shearing', 'tool', 'obj:tool', 'инструмент для стрижки'),
  ('proc:sheep_shearing', 'medium', 'obj:wool', 'шерсть');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:livestock_farming', 'is_a', 'proc:a_lifecycle', 'содержание животных проходит через повторяющиеся стадии ухода и получения продукции', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_farming', 'concept', 'obj:livestock_farming', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:calf_rearing', 'is_a', 'proc:a_growth', 'телёнок развивается и увеличивает организм за счёт питания и ухода', 'world:dynamics/dk3farm/20'),
  ('proc:calf_rearing', 'concept', 'obj:calf_rearing', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:calf_rearing', 'part_of', 'proc:livestock_farming', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:calf_rearing', 'enables', 'proc:growth', 'питание и уход создают условия для роста телёнка', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_feeding', 'is_a', 'proc:a_transfer', 'вещества корма переходят к животному', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_feeding', 'concept', 'obj:livestock_feeding', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:livestock_feeding', 'part_of', 'proc:livestock_farming', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:livestock_feeding', 'enables', 'proc:calf_rearing', 'корм поддерживает выращивание телят', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_feeding', 'enables', 'proc:cow_milking', 'кормление поддерживает продуктивность коровы', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_grazing', 'is_a', 'proc:a_transfer', 'трава переносит питательные вещества животному через поедание', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_grazing', 'concept', 'obj:livestock_grazing', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:livestock_grazing', 'part_of', 'proc:livestock_farming', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:livestock_grazing', 'enables', 'proc:livestock_feeding', 'выпас является способом кормления травоядного скота', 'world:dynamics/dk3farm/20'),
  ('proc:cow_milking', 'is_a', 'proc:a_separation', 'молоко отделяется от организма коровы', 'world:dynamics/dk3farm/20'),
  ('proc:cow_milking', 'concept', 'obj:milking', 'существующее понятие дойки обозначает получение молока', 'world:dynamics/dk3farm/20'),
  ('proc:cow_milking', 'part_of', 'proc:livestock_farming', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:cow_milking', 'enables', 'proc:milk_souring', 'полученное молоко может перейти к последующим процессам хранения и переработки', 'world:dynamics/dk3farm/20'),
  ('proc:sheep_shearing', 'is_a', 'proc:a_separation', 'шерсть отделяется от покрова овцы', 'world:dynamics/dk3farm/20'),
  ('proc:sheep_shearing', 'concept', 'obj:sheep_shearing', NULL, 'world:dynamics/dk3farm/20'),
  ('proc:sheep_shearing', 'part_of', 'proc:livestock_farming', NULL, 'world:dynamics/dk3farm/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:livestock_farming', 'proc:a_lifecycle', 'object.q', 'medium.q', 'world:dynamics/dk3farm/20'),
  ('proc:calf_rearing', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_feeding', 'proc:a_transfer', 'object.q', 'tool.q', 'world:dynamics/dk3farm/20'),
  ('proc:livestock_grazing', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dk3farm/20'),
  ('proc:cow_milking', 'proc:a_separation', 'object.q', 'medium.q', 'world:dynamics/dk3farm/20'),
  ('proc:sheep_shearing', 'proc:a_separation', 'object.q', 'medium.q', 'world:dynamics/dk3farm/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:calf', 'нуждающийся в молоке', 'получающий самостоятельный корм', 'proc:calf_rearing', 'телёнок вырос и может переходить от молока к траве и другому корму', '', 0, 'world:dynamics/dk3farm/20'),
  ('obj:animal', 'голодный', 'накормленный', 'proc:livestock_feeding', 'животное получило корм и усвоило его вещества', '', 1, 'world:dynamics/dk3farm/20'),
  ('obj:animal', 'в стойле', 'на пастбище', 'proc:livestock_grazing', 'животное выведено на пастбище и получает доступ к траве', '', 1, 'world:dynamics/dk3farm/20'),
  ('obj:cow', 'без надоя', 'подоенная', 'proc:cow_milking', 'молоко получено от коровы дойкой', '', 1, 'world:dynamics/dk3farm/20'),
  ('obj:sheep', 'с шерстным покровом', 'стриженая', 'proc:sheep_shearing', 'шерстный покров отделён от овцы инструментом для стрижки', '', 1, 'world:dynamics/dk3farm/20');

-- Численные сцены не запускаются: в этом наборе нет правил с величинами.
-- Не хватило источников согласованных норм кормления, привеса телят,
-- продуктивности коров, выхода шерсти и вместимости пастбища.
