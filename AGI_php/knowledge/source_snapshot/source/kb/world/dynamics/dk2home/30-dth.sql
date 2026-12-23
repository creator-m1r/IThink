-- Слои динамики: уход за вещами, продуктами и срезанными цветами.
-- Численные скорости, запасы и пороги задаются сценой; общих чисел без условий нет.
-- Метка строк: source = 'world:dynamics/dk2home/30'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2home/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2home/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2home/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2home/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2home/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2home/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2home/30';
DELETE FROM rita_process_role WHERE process IN (
  'proc:bleaching', 'proc:textile_dyeing', 'proc:cut_flower_wilting'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:bleaching', 'proc:textile_dyeing', 'proc:cut_flower_wilting'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:bleaching', 'proc:textile_dyeing', 'proc:cut_flower_wilting'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:bleaching', 'proc:textile_dyeing', 'proc:cut_flower_wilting'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:bleach', 'object', 'отбеливатель', '', '', 'm', 'kb', 'world:dynamics/dk2home/30', 'kb', 'отбеливатель — вещество, применяемое для удаления или осветления окраски материала'),
  ('obj:dye', 'object', 'краситель', '', '', 'm', 'kb', 'world:dynamics/dk2home/30', 'kb', 'краситель — вещество, придающее материалу цвет'),
  ('obj:textile_dyeing', 'object', 'окрашивание', '', 'ткань:gen_sg', 'n', 'kb', 'world:dynamics/dk2home/30', 'kb', 'окрашивание ткани — переход красителя в материал и изменение его цвета'),
  ('obj:cut_flower_wilting', 'object', 'увядание', '', 'срезанный:gen_sg_m цветок:gen_sg', 'n', 'kb', 'world:dynamics/dk2home/30', 'kb', 'увядание срезанного цветка — потеря цветком воды и упругости после отделения от растения');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bleach', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:dynamics/dk2home/30', 'kb'),
  ('obj:dye', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:dynamics/dk2home/30', 'kb'),
  ('obj:textile_dyeing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk2home/30', 'kb'),
  ('obj:cut_flower_wilting', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk2home/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:bleach', 1, 'essential', 'is_a', 'obj:substance', 'отбеливатель — вещество, применяемое для удаления или осветления окраски материала', 'world:dynamics/dk2home/30'),
  ('obj:dye', 1, 'essential', 'is_a', 'obj:substance', 'краситель — вещество, придающее материалу цвет', 'world:dynamics/dk2home/30'),
  ('obj:textile_dyeing', 1, 'essential', 'is_a', 'obj:activity', 'окрашивание ткани — переход красителя в материал и изменение его цвета', 'world:dynamics/dk2home/30'),
  ('obj:cut_flower_wilting', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'увядание срезанного цветка — потеря цветком воды и упругости после отделения от растения', 'world:dynamics/dk2home/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:bleaching', 'отбеливание ткани', 'chemical', 'отбеливатель осветляет окраску ткани; степень осветления зависит от вещества, материала и условий', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'окрашивание ткани', 'chemical', 'краситель переходит в ткань и увеличивает условную интенсивность её окраски', 'world:dynamics/dk2home/30'),
  ('proc:cut_flower_wilting', 'увядание срезанного цветка', 'life', 'срезанный цветок теряет воду, тургор и упругость; скорость зависит от условий хранения', 'world:dynamics/dk2home/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:bleaching', 'agent', 'obj:bleach', 'отбеливатель'),
  ('proc:bleaching', 'object', 'obj:clothing', 'ткань'),
  ('proc:textile_dyeing', 'agent', 'obj:dye', 'краситель'),
  ('proc:textile_dyeing', 'object', 'obj:fabric', 'ткань'),
  ('proc:cut_flower_wilting', 'object', 'obj:flower', 'срезанный цветок'),
  ('proc:cut_flower_wilting', 'medium', 'obj:air', 'воздух');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:bleaching', 1, 'object.color', 'max(0, object.color - agent.rate * dt)', '', 'условная интенсивность окраски убывает на скорость осветления; скорость задаётся сценой, без выдуманного числа'),
  ('proc:textile_dyeing', 1, 'object.color', 'min(object.color_limit, object.color + agent.rate * dt)', '', 'условная интенсивность окраски растёт до заданного предела; скорость и предел задаются сценой'),
  ('proc:cut_flower_wilting', 1, 'object.water', 'max(0, object.water - object.rate * dt)', '', 'запас воды в срезанном цветке убывает; скорость зависит от условий и задаётся сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:bleaching', 1, 'object.color <= 0', 'object', 'отбеленное', '', 1, 'окраска ткани удалена: условная интенсивность цвета стала {object.color}'),
  ('proc:textile_dyeing', 1, 'object.color >= object.color_limit', 'object', 'окрашенное', '', 1, 'ткань достигла заданной интенсивности цвета {object.color}'),
  ('proc:cut_flower_wilting', 1, 'object.water <= 0', 'object', 'увядший', '', 1, 'срезанный цветок увял: запас воды стал {object.water}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:bleaching', 'is_a', 'proc:a_depletion', 'интенсивность окраски убывает', 'world:dynamics/dk2home/30'),
  ('proc:bleaching', 'is_a', 'proc:a_transformation', 'окрашенная ткань превращается в осветлённую', 'world:dynamics/dk2home/30'),
  ('proc:bleaching', 'concept', 'obj:bleaching', 'понятие дерева отбеливание', 'world:dynamics/dk2home/30'),
  ('proc:bleaching', 'law', 'law:dtech20_balance', 'запас окраски меняется на разность притока и оттока', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'is_a', 'proc:a_accumulation', 'интенсивность окраски накапливается до предела', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'is_a', 'proc:a_threshold', 'интенсивность окраски переходит заданный предел', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'is_a', 'proc:a_transformation', 'ткань получает новый цвет', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'concept', 'obj:textile_dyeing', 'понятие дерева окрашивание ткани', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'law', 'law:dtech20_balance', 'содержание красителя накапливается по уравнению баланса', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'opposite', 'proc:bleaching', 'окрашивание увеличивает, а отбеливание уменьшает интенсивность окраски', 'world:dynamics/dk2home/30'),
  ('proc:cut_flower_wilting', 'is_a', 'proc:a_depletion', 'запас воды цветка убывает', 'world:dynamics/dk2home/30'),
  ('proc:cut_flower_wilting', 'is_a', 'proc:a_lifecycle', 'увядание является поздней стадией жизненного цикла цветка', 'world:dynamics/dk2home/30'),
  ('proc:cut_flower_wilting', 'concept', 'obj:cut_flower_wilting', 'понятие дерева увядание срезанного цветка', 'world:dynamics/dk2home/30'),
  ('proc:cut_flower_wilting', 'law', 'law:dtech20_balance', 'запас воды меняется по уравнению баланса', 'world:dynamics/dk2home/30'),
  ('proc:painting_protection', 'prevents', 'proc:iron_rusting', 'защитная окраска препятствует ржавлению железа', 'world:dynamics/dk2home/30'),
  ('proc:refrigeration', 'prevents', 'proc:rotting', 'холодильник замедляет гниение продуктов', 'world:dynamics/dk2home/30'),
  ('proc:rotting', 'opposite', 'proc:refrigeration', 'гниение и охлаждение хранения имеют противоположное направление изменения сохранности пищи', 'world:dynamics/dk2home/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:bleaching', 'proc:a_depletion', 'object.q', 'object.color', 'world:dynamics/dk2home/30'),
  ('proc:bleaching', 'proc:a_depletion', 'object.outflow', 'agent.rate', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'proc:a_accumulation', 'object.q', 'object.color', 'world:dynamics/dk2home/30'),
  ('proc:textile_dyeing', 'proc:a_accumulation', 'object.inflow', 'agent.rate', 'world:dynamics/dk2home/30'),
  ('proc:cut_flower_wilting', 'proc:a_depletion', 'object.q', 'object.water', 'world:dynamics/dk2home/30'),
  ('proc:cut_flower_wilting', 'proc:a_depletion', 'object.outflow', 'object.rate', 'world:dynamics/dk2home/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:clothing', 'окрашенное', 'отбеленное', 'proc:bleaching', 'условная интенсивность окраски стала нулевой', 'self.color <= 0', 0, 'world:dynamics/dk2home/30'),
  ('obj:fabric', 'неокрашенная', 'окрашенная', 'proc:textile_dyeing', 'условная интенсивность цвета достигла заданного предела', 'self.color >= self.color_limit', 1, 'world:dynamics/dk2home/30'),
  ('obj:flower', 'свежий', 'увядший', 'proc:cut_flower_wilting', 'запас воды срезанного цветка стал нулевым', 'self.water <= 0', 0, 'world:dynamics/dk2home/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:bleaching', 'отбеливать'), ('proc:bleaching', 'отбелить'),
  ('proc:textile_dyeing', 'красить'), ('proc:textile_dyeing', 'окрасить'),
  ('proc:cut_flower_wilting', 'увядать'), ('proc:cut_flower_wilting', 'увянуть');

-- Существующие владельцы процессов остаются в dtech и dch; здесь только связи темы.
-- php Rita/tools/dynamics.php --process=proc:bleaching --env=exec:earth_surface --roles=agent:obj:bleach,object:obj:clothing --set=object.color:1,agent.rate:0.2
-- php Rita/tools/dynamics.php --process=proc:bleaching --env=exec:moon_surface --roles=agent:obj:bleach,object:obj:clothing --set=object.color:1,agent.rate:0.2
-- php Rita/tools/dynamics.php --process=proc:textile_dyeing --env=exec:earth_surface --roles=agent:obj:dye,object:obj:fabric --set=object.color:0,agent.rate:0.2,object.color_limit:1
-- php Rita/tools/dynamics.php --process=proc:textile_dyeing --env=exec:moon_surface --roles=agent:obj:dye,object:obj:fabric --set=object.color:0,agent.rate:0.2,object.color_limit:1
-- php Rita/tools/dynamics.php --process=proc:cut_flower_wilting --env=exec:earth_surface --roles=object:obj:flower,medium:obj:air --set=object.water:1,object.rate:0.2
-- php Rita/tools/dynamics.php --process=proc:cut_flower_wilting --env=exec:moon_surface --roles=object:obj:flower,medium:obj:air --set=object.water:1,object.rate:0.2
