-- Динамика льдов и пещер: движение ледника, образование айсберга,
-- оттаивание многолетней мерзлоты, карстовое образование пещеры и рост сталактита.
-- Численные величины задаются сценой через --set; постоянные числа без источника не записываются.
-- Метка строк: world:dynamics/dk3water/30.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3water/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3water/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3water/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3water/30';
DELETE FROM rita_process_role WHERE process IN (
  'proc:glacier_motion', 'proc:iceberg_formation', 'proc:permafrost_thaw',
  'proc:karst_cave_formation', 'proc:stalactite_accumulation'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:glacier_motion', 'proc:iceberg_formation', 'proc:permafrost_thaw',
  'proc:karst_cave_formation', 'proc:stalactite_accumulation'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:glacier_motion', 'proc:iceberg_formation', 'proc:permafrost_thaw',
  'proc:karst_cave_formation', 'proc:stalactite_accumulation'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:glacier_motion', 'движение ледника', 'motion', 'масса льда медленно перемещается по земной поверхности под действием силы тяжести', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'образование айсберга', 'motion', 'край ледника откалывается и образует отдельную плавучую массу льда', 'world:dynamics/dk3water/30'),
  ('proc:permafrost_thaw', 'оттаивание многолетней мерзлоты', 'phase', 'грунт многолетней мерзлоты оттаивает при поступлении теплоты', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'образование карстовой пещеры', 'chemical', 'вода растворяет растворимую горную породу и увеличивает подземную полость', 'world:dynamics/dk3water/30'),
  ('proc:stalactite_accumulation', 'рост сталактита', 'chemical', 'растворённое вещество осаждается из капающей воды на потолке пещеры', 'world:dynamics/dk3water/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:glacier_motion', 'object', 'obj:glacier', 'ледник'),
  ('proc:iceberg_formation', 'agent', 'obj:glacier', 'ледник'), ('proc:iceberg_formation', 'object', 'obj:iceberg', 'айсберг'),
  ('proc:permafrost_thaw', 'agent', 'obj:heat', 'теплота'), ('proc:permafrost_thaw', 'object', 'obj:permafrost', 'многолетняя мерзлота'),
  ('proc:karst_cave_formation', 'agent', 'obj:water', 'подземная вода'), ('proc:karst_cave_formation', 'object', 'obj:cave', 'пещера'), ('proc:karst_cave_formation', 'medium', 'obj:rock', 'растворимая порода'),
  ('proc:stalactite_accumulation', 'agent', 'obj:water', 'вода с каплями'), ('proc:stalactite_accumulation', 'object', 'obj:stalactite', 'сталактит'), ('proc:stalactite_accumulation', 'medium', 'obj:cave', 'пещера');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:glacier_motion', 1, 'object.x', 'object.x + object.v * dt', 'м', 'путь равен скорости, умноженной на время; кинематическое определение скорости, источник: учебник физики'),
  ('proc:iceberg_formation', 1, 'object.volume', 'object.volume + agent.inflow * dt', 'м³', 'объём отколовшейся льдяной массы накапливается; баланс массы, источник: учебник географии о ледниковом стоке'),
  ('proc:permafrost_thaw', 1, 'object.q', 'max(0, object.q - agent.rate * dt)', 'кг', 'запас мёрзлого грунта убывает при поступлении теплоты; баланс вещества, источник: учебник геокриологии'),
  ('proc:karst_cave_formation', 1, 'object.volume', 'object.volume + agent.inflow * dt', 'м³', 'объём полости увеличивается на растворённое вещество; баланс массы, источник: учебник геоморфологии о карсте'),
  ('proc:stalactite_accumulation', 1, 'object.length', 'object.length + agent.rate * dt', 'м', 'размер образования увеличивается на осаждённое вещество; схема накопления, источник: учебник геоморфологии о карстовых образованиях');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:glacier_motion', 1, 'object.x >= object.limit', 'object', 'достиг конечного участка', '', 1, 'ледник прошёл {object.x} м и достиг участка {object.limit} м'),
  ('proc:iceberg_formation', 1, 'object.volume >= object.limit', 'object', 'образовался', '', 1, 'от ледника откололась масса объёмом {object.volume} м³ и образовался айсберг'),
  ('proc:permafrost_thaw', 1, 'object.q <= 0', 'object', 'оттаяла', '', 1, 'запас мёрзлого грунта исчерпан: {object.q} кг'),
  ('proc:karst_cave_formation', 1, 'object.volume >= object.limit', 'object', 'сформировалась', '', 1, 'подземная полость достигла объёма {object.volume} м³'),
  ('proc:stalactite_accumulation', 1, 'object.length >= object.limit', 'object', 'вырос', '', 1, 'сталактит достиг длины {object.length} м');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:glacier_motion', 'is_a', 'proc:a_motion', 'ледник изменяет положение в пространстве', 'world:dynamics/dk3water/30'),
  ('proc:glacier_motion', 'is_a', 'proc:a_accumulation', 'пройденное расстояние накапливается со временем', 'world:dynamics/dk3water/30'),
  ('proc:glacier_motion', 'concept', 'obj:glacier', 'движение ледника связано с понятием ледника', 'world:dynamics/dk3water/30'),
  ('proc:glacier_motion', 'law', 'law:gravity', 'движение ледника определяется действием тяжести на склоне', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'is_a', 'proc:a_separation', 'ледниковый массив отделяется от целого', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'is_a', 'proc:a_accumulation', 'объём отделившейся ледяной массы накапливается до образования айсберга', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'is_a', 'proc:a_transformation', 'отделившаяся масса становится айсбергом', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'concept', 'obj:iceberg', 'результат процесса называется айсбергом', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'causes', 'proc:glacier_motion', 'откалывание меняет массу и движение ледника', 'world:dynamics/dk3water/30'),
  ('proc:permafrost_thaw', 'is_a', 'proc:a_depletion', 'запас мёрзлого грунта убывает', 'world:dynamics/dk3water/30'),
  ('proc:permafrost_thaw', 'is_a', 'proc:a_phase', 'лёд в грунте переходит в жидкое состояние', 'world:dynamics/dk3water/30'),
  ('proc:permafrost_thaw', 'concept', 'obj:permafrost', 'процесс изменяет состояние многолетней мерзлоты', 'world:dynamics/dk3water/30'),
  ('proc:permafrost_thaw', 'opposite', 'proc:crystallization', 'оттаивание противоположно замерзанию содержащейся воды', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'is_a', 'proc:a_accumulation', 'объём подземной полости увеличивается', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'is_a', 'proc:a_transformation', 'растворение породы преобразует рельеф', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'concept', 'obj:karst', 'карст называет совокупность процессов растворения', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'concept', 'obj:cave', 'пещера является результатом увеличения полости', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'causes', 'proc:stalactite_accumulation', 'образовавшаяся пещера создаёт место для роста сталактитов', 'world:dynamics/dk3water/30'),
  ('proc:stalactite_accumulation', 'is_a', 'proc:a_accumulation', 'длина сталактита увеличивается при притоке вещества', 'world:dynamics/dk3water/30'),
  ('proc:stalactite_accumulation', 'concept', 'obj:stalactite', 'сталактит является накопленным минеральным образованием', 'world:dynamics/dk3water/30'),
  ('proc:stalactite_accumulation', 'part_of', 'proc:karst_cave_formation', 'сталактит растёт внутри карстовой пещеры', 'world:dynamics/dk3water/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:glacier_motion', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'proc:a_accumulation', 'object.q', 'object.volume', 'world:dynamics/dk3water/30'),
  ('proc:iceberg_formation', 'proc:a_accumulation', 'object.inflow', 'agent.inflow', 'world:dynamics/dk3water/30'),
  ('proc:permafrost_thaw', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'proc:a_accumulation', 'object.q', 'object.volume', 'world:dynamics/dk3water/30'),
  ('proc:karst_cave_formation', 'proc:a_accumulation', 'object.inflow', 'agent.inflow', 'world:dynamics/dk3water/30'),
  ('proc:stalactite_accumulation', 'proc:a_accumulation', 'object.q', 'object.length', 'world:dynamics/dk3water/30'),
  ('proc:stalactite_accumulation', 'proc:a_accumulation', 'object.inflow', 'agent.rate', 'world:dynamics/dk3water/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:glacier', 'покой', 'движение', 'proc:glacier_motion', 'ледник начал перемещаться по склону', 'self.v > 0', 1, 'world:dynamics/dk3water/30'),
  ('obj:iceberg', 'не образован', 'образовался', 'proc:iceberg_formation', 'от ледника отделилась масса льда', 'self.volume >= self.limit', 0, 'world:dynamics/dk3water/30'),
  ('obj:permafrost', 'мёрзлая', 'оттаявшая', 'proc:permafrost_thaw', 'запас мёрзлого грунта исчерпан теплотой', 'self.q <= 0', 1, 'world:dynamics/dk3water/30'),
  ('obj:cave', 'не сформирована', 'сформирована', 'proc:karst_cave_formation', 'растворение увеличило подземную полость до порога', 'self.volume >= self.limit', 0, 'world:dynamics/dk3water/30'),
  ('obj:stalactite', 'малый', 'выросший', 'proc:stalactite_accumulation', 'осаждение вещества увеличило сталактит до порога', 'self.length >= self.limit', 1, 'world:dynamics/dk3water/30');

-- Испытания на обеих средах; числа являются входом сцены, а не постоянными знаниями.
-- php Rita/tools/dynamics.php --process=proc:glacier_motion --env=exec:earth_surface --roles=object:obj:glacier --set=object.x:0,object.v:2,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:glacier_motion --env=exec:moon_surface --roles=object:obj:glacier --set=object.x:0,object.v:2,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:iceberg_formation --env=exec:earth_surface --roles=agent:obj:glacier,object:obj:iceberg --set=object.volume:0,agent.inflow:3,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:iceberg_formation --env=exec:moon_surface --roles=agent:obj:glacier,object:obj:iceberg --set=object.volume:0,agent.inflow:3,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:permafrost_thaw --env=exec:earth_surface --roles=agent:obj:heat,object:obj:permafrost --set=object.q:10,agent.rate:3
-- php Rita/tools/dynamics.php --process=proc:permafrost_thaw --env=exec:moon_surface --roles=agent:obj:heat,object:obj:permafrost --set=object.q:10,agent.rate:3
-- php Rita/tools/dynamics.php --process=proc:karst_cave_formation --env=exec:earth_surface --roles=agent:obj:water,object:obj:cave,medium:obj:rock --set=object.volume:0,agent.inflow:2,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:karst_cave_formation --env=exec:moon_surface --roles=agent:obj:water,object:obj:cave,medium:obj:rock --set=object.volume:0,agent.inflow:2,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:stalactite_accumulation --env=exec:earth_surface --roles=agent:obj:water,object:obj:stalactite,medium:obj:cave --set=object.length:0,agent.rate:2,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:stalactite_accumulation --env=exec:moon_surface --roles=agent:obj:water,object:obj:stalactite,medium:obj:cave --set=object.length:0,agent.rate:2,object.limit:10
