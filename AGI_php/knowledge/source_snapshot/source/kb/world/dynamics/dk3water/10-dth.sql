-- Динамика рек: течение, сезонный подъём воды, паводок, меандрирование,
-- образование дельты и порогов, замерзание и ледоход.
-- Числа не закрепляются: начальные величины передаются сценой через --set.
-- Метка строк: world:dynamics/dk3water/10.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3water/10';
DELETE FROM rita_process_role WHERE process IN ('proc:seasonal_flood', 'proc:rain_flood', 'proc:meandering', 'proc:rapids_formation', 'proc:ice_drift');
DELETE FROM rita_process_rule WHERE process IN ('proc:seasonal_flood', 'proc:rain_flood', 'proc:meandering', 'proc:rapids_formation', 'proc:ice_drift');
DELETE FROM rita_process_trigger WHERE process IN ('proc:seasonal_flood', 'proc:rain_flood', 'proc:meandering', 'proc:rapids_formation', 'proc:ice_drift');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:meander', 'object', 'излучина', '', '', 'f', 'kb', 'world:dynamics/dk3water/10', 'kb', NULL),
  ('obj:rapids', 'object', 'порог', '', '', 'm', 'kb', 'world:dynamics/dk3water/10', 'kb', NULL),
  ('obj:delta', 'object', 'дельта', '', '', 'f', 'kb', 'world:dynamics/dk3water/10', 'kb', NULL),
  ('obj:ice_drift', 'object', 'ледоход', '', '', 'm', 'kb', 'world:dynamics/dk3water/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:meander', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:dynamics/dk3water/10', 'kb'),
  ('obj:rapids', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:dynamics/dk3water/10', 'kb'),
  ('obj:delta', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:dynamics/dk3water/10', 'kb'),
  ('obj:ice_drift', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:dynamics/dk3water/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:meander', 1, 'essential', 'is_a', 'obj:landform', 'излучина — плавный изгиб русла реки, сформированный боковым размывом и отложением наносов', 'world:dynamics/dk3water/10'),
  ('obj:rapids', 1, 'essential', 'is_a', 'obj:landform', 'порог — участок русла с резким уменьшением глубины и ускоренным течением воды', 'world:dynamics/dk3water/10'),
  ('obj:delta', 1, 'essential', 'is_a', 'obj:landform', 'дельта — низменная форма устья реки, сложенная наносами и разделённая рукавами', 'world:dynamics/dk3water/10'),
  ('obj:ice_drift', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'ледоход — движение льдин по реке во время разрушения ледяного покрова', 'world:dynamics/dk3water/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:meander', 'world:dynamics/dk3water/10'),
  ('dom:science.geography', 'obj:rapids', 'world:dynamics/dk3water/10'),
  ('dom:science.geography', 'obj:delta', 'world:dynamics/dk3water/10'),
  ('dom:science.geography', 'obj:ice_drift', 'world:dynamics/dk3water/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:seasonal_flood', 'половодье', 'motion', 'ежегодный и обычно продолжительный подъём уровня воды в реке в один и тот же сезон из-за сезонного питания', 'world:dynamics/dk3water/10'),
  ('proc:rain_flood', 'паводок', 'motion', 'быстрый кратковременный подъём уровня воды в реке после сильного притока, чаще всего дождевого', 'world:dynamics/dk3water/10'),
  ('proc:meandering', 'меандрирование', 'motion', 'изгиб русла постепенно смещается из-за размыва внешнего берега и отложения наносов у внутреннего берега', 'world:dynamics/dk3water/10'),
  ('proc:rapids_formation', 'образование порогов', 'motion', 'размыв и неодинаковая устойчивость русла создают участок с перепадом глубины и ускоренным течением', 'world:dynamics/dk3water/10'),
  ('proc:ice_drift', 'ледоход', 'motion', 'ледяной покров разрушается, а льдины перемещаются потоком воды', 'world:dynamics/dk3water/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:seasonal_flood', 'agent', 'obj:water', 'сезонный приток воды'), ('proc:seasonal_flood', 'object', 'obj:river', 'река'),
  ('proc:rain_flood', 'agent', 'obj:water', 'дождевой приток'), ('proc:rain_flood', 'object', 'obj:river', 'река'),
  ('proc:meandering', 'agent', 'obj:water', 'течение воды'), ('proc:meandering', 'object', 'obj:river', 'русло реки'),
  ('proc:rapids_formation', 'agent', 'obj:water', 'течение воды'), ('proc:rapids_formation', 'object', 'obj:river', 'русло реки'),
  ('proc:ice_drift', 'agent', 'obj:water', 'течение реки'), ('proc:ice_drift', 'object', 'obj:ice', 'льдины');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:seasonal_flood', 1, 'object.level', 'object.level + agent.inflow * dt', 'м', 'уровень реки меняется на приток за время; уравнение водного баланса, источник: учебник гидрологии'),
  ('proc:rain_flood', 1, 'object.level', 'object.level + agent.inflow * dt', 'м', 'быстрый приток повышает уровень; уравнение водного баланса, источник: учебник гидрологии'),
  ('proc:meandering', 1, 'object.curvature', 'object.curvature + agent.flow * dt', '1/м', 'изменение изгиба русла накапливается при боковом воздействии потока; источник: учебник геоморфологии'),
  ('proc:rapids_formation', 1, 'object.drop', 'object.drop + agent.flow * dt', 'м', 'перепад русла накапливается при неравномерном размыве; источник: учебник геоморфологии'),
  ('proc:ice_drift', 1, 'object.x', 'object.x + object.v * dt', 'м', 'положение льдины меняется на скорость за время; кинематическое определение скорости');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:seasonal_flood', 1, 'object.level > object.bankfull', 'object', 'вышла из русла', '', 1, 'половодье превысило отметку русла: уровень {object.level} м больше {object.bankfull} м'),
  ('proc:rain_flood', 1, 'object.level > object.bankfull', 'object', 'вышла из русла', '', 1, 'паводок превысил отметку русла: уровень {object.level} м больше {object.bankfull} м'),
  ('proc:meandering', 1, 'object.curvature > object.meander_limit', 'object', 'извилистое русло', '', 1, 'изгиб русла достиг порога: {object.curvature} 1/м больше {object.meander_limit} 1/м'),
  ('proc:rapids_formation', 1, 'object.drop > object.rapids_limit', 'object', 'порог образовался', '', 1, 'перепад русла достиг порога: {object.drop} м больше {object.rapids_limit} м'),
  ('proc:ice_drift', 1, 'object.x >= object.limit', 'object', 'прошла участок', '', 1, 'льдины прошли участок ледохода: {object.x} м');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:river_flow', 'is_a', 'proc:a_transfer', 'река переносит воду по руслу', 'world:dynamics/dk3water/10'),
  ('proc:river_flow', 'concept', 'obj:river', 'река является текущим водным телом', 'world:dynamics/dk3water/10'),
  ('proc:river_flow', 'law', 'law:gravity', 'перепад высот направляет поток от истока к устью', 'world:dynamics/dk3water/10'),
  ('proc:seasonal_flood', 'is_a', 'proc:a_accumulation', 'уровень воды накапливается при сезонном притоке', 'world:dynamics/dk3water/10'),
  ('proc:seasonal_flood', 'concept', 'obj:flood', 'половодье является видом подъёма воды и разлива', 'world:dynamics/dk3water/10'),
  ('proc:seasonal_flood', 'causes', 'proc:delta_formation', 'изменение водности влияет на перенос и отложение наносов', 'world:dynamics/dk3water/10'),
  ('proc:rain_flood', 'is_a', 'proc:a_accumulation', 'уровень воды быстро накапливается при кратком притоке', 'world:dynamics/dk3water/10'),
  ('proc:rain_flood', 'concept', 'obj:flood', 'паводок является видом разлива воды', 'world:dynamics/dk3water/10'),
  ('proc:rain_flood', 'causes', 'proc:water_erosion', 'резкий поток усиливает размыв', 'world:dynamics/dk3water/10'),
  ('proc:meandering', 'is_a', 'proc:a_change', 'форма русла меняется во времени', 'world:dynamics/dk3water/10'),
  ('proc:meandering', 'concept', 'obj:meander', 'излучина называет результат изгиба русла', 'world:dynamics/dk3water/10'),
  ('proc:meandering', 'causes', 'proc:sediment_deposition', 'ослабление потока у внутреннего берега создаёт отложение', 'world:dynamics/dk3water/10'),
  ('proc:rapids_formation', 'is_a', 'proc:a_accumulation', 'перепад русла накапливается при размыве', 'world:dynamics/dk3water/10'),
  ('proc:rapids_formation', 'concept', 'obj:rapids', 'порог называет участок ускоренного течения', 'world:dynamics/dk3water/10'),
  ('proc:rapids_formation', 'causes', 'proc:river_flow', 'перепад русла ускоряет течение на участке', 'world:dynamics/dk3water/10'),
  ('proc:ice_drift', 'is_a', 'proc:a_motion', 'льдины перемещаются по руслу', 'world:dynamics/dk3water/10'),
  ('proc:ice_drift', 'concept', 'obj:ice_drift', 'ледоход называет движение льдин', 'world:dynamics/dk3water/10'),
  ('proc:ice_drift', 'part_of', 'proc:river_flow', 'ледоход происходит в текущей реке', 'world:dynamics/dk3water/10'),
  ('proc:ice_drift', 'enables', 'proc:delta_formation', 'ледоход переносит обломки льда и наносы вниз по реке', 'world:dynamics/dk3water/10'),
  ('proc:crystallization', 'part_of', 'proc:river_flow', 'замерзание воды образует ледяной покров на текущей реке', 'world:dynamics/dk3water/10'),
  ('proc:melting', 'causes', 'proc:ice_drift', 'таяние и разрушение покрова создают условия для ледохода', 'world:dynamics/dk3water/10'),
  ('proc:melting', 'opposite', 'proc:crystallization', 'таяние противоположно замерзанию', 'world:dynamics/dk3water/10'),
  ('proc:crystallization', 'opposite', 'proc:melting', 'замерзание противоположно таянию', 'world:dynamics/dk3water/10'),
  ('proc:delta_formation', 'concept', 'obj:delta', 'дельта называет форму устья, создаваемую отложением наносов', 'world:dynamics/dk3water/10'),
  ('proc:delta_formation', 'enables', 'proc:ice_drift', 'разветвление устья изменяет путь движения льдин', 'world:dynamics/dk3water/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:seasonal_flood', 'proc:a_accumulation', 'object.q', 'object.level', 'world:dynamics/dk3water/10'),
  ('proc:seasonal_flood', 'proc:a_accumulation', 'object.inflow', 'agent.inflow', 'world:dynamics/dk3water/10'),
  ('proc:rain_flood', 'proc:a_accumulation', 'object.q', 'object.level', 'world:dynamics/dk3water/10'),
  ('proc:rain_flood', 'proc:a_accumulation', 'object.inflow', 'agent.inflow', 'world:dynamics/dk3water/10'),
  ('proc:meandering', 'proc:a_change', 'object.q', 'object.curvature', 'world:dynamics/dk3water/10'),
  ('proc:rapids_formation', 'proc:a_accumulation', 'object.q', 'object.drop', 'world:dynamics/dk3water/10'),
  ('proc:ice_drift', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3water/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:river', 'обычное состояние', 'половодье', 'proc:seasonal_flood', 'сезонный приток поднял уровень воды', 'self.level > self.normal_level', 1, 'world:dynamics/dk3water/10'),
  ('obj:river', 'обычное состояние', 'паводок', 'proc:rain_flood', 'кратковременный приток резко поднял уровень воды', 'self.level > self.normal_level', 1, 'world:dynamics/dk3water/10'),
  ('obj:river', 'половодье', 'обычное состояние', 'proc:seasonal_flood', 'сезонный приток уменьшился и уровень воды вернулся к обычному', 'self.level <= self.normal_level', 1, 'world:dynamics/dk3water/10'),
  ('obj:river', 'жидкая вода', 'ледяной покров', 'proc:crystallization', 'вода в русле замёрзла при охлаждении', 'self.T < self.T_crystal', 1, 'world:dynamics/dk3water/10'),
  ('obj:river', 'ледяной покров', 'открытая вода', 'proc:melting', 'ледяной покров растаял при нагревании', 'self.T > self.T_melt', 1, 'world:dynamics/dk3water/10'),
  ('obj:ice', 'покой', 'движение', 'proc:ice_drift', 'льдины начали перемещаться течением', 'self.v > 0', 1, 'world:dynamics/dk3water/10');

-- Испытания: один процесс, две среды, все числа являются входом сцены.
-- php Rita/tools/dynamics.php --process=proc:seasonal_flood --env=exec:earth_surface --roles=agent:obj:water,object:obj:river --set=agent.inflow:2,object.level:5,object.bankfull:10
-- php Rita/tools/dynamics.php --process=proc:seasonal_flood --env=exec:moon_surface --roles=agent:obj:water,object:obj:river --set=agent.inflow:2,object.level:5,object.bankfull:10
