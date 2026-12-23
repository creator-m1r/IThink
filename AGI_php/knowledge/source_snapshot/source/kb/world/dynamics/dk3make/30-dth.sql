-- Новые технологии изготовления: послойная печать, лазерное резание,
-- литьё пластмасс под давлением и контроль качества по допуску.
-- Численные режимы процесса не заданы: сцены получают их через --set.
-- Метка строк: source = 'world:dynamics/dk3make/30'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3make/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3make/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:additive_printing', 'proc:laser_cutting', 'proc:injection_molding', 'proc:quality_control'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:additive_printing', 'proc:laser_cutting', 'proc:injection_molding', 'proc:quality_control'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:additive_printing', 'proc:laser_cutting', 'proc:injection_molding', 'proc:quality_control'
);
DELETE FROM rita_param_sym WHERE sym IN ('layer_rate', 'fill_rate', 'deviation', 'nominal', 'tolerance');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:additive_manufacturing', 'object', 'производство', 'аддитивный', '', 'n', 'kb', 'world:dynamics/dk3make/30', 'kb', 'аддитивное производство — изготовление изделия последовательным добавлением материала слоями'),
  ('obj:injection_molding', 'object', 'литьё', 'пластмассовый под давлением', '', 'n', 'kb', 'world:dynamics/dk3make/30', 'kb', 'литьё пластмасс под давлением — формование изделия впрыском расплава пластмассы в форму и его охлаждением');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:additive_manufacturing', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:dynamics/dk3make/30', 'kb'),
  ('obj:injection_molding', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:dynamics/dk3make/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:additive_manufacturing', 1, 'essential', 'is_a', 'obj:processing', 'аддитивное производство — изготовление изделия последовательным добавлением материала слоями', 'world:dynamics/dk3make/30 — ASTM International, комитет F42 по аддитивным технологиям'),
  ('obj:injection_molding', 1, 'essential', 'is_a', 'obj:processing', 'литьё пластмасс под давлением — формование изделия впрыском расплава пластмассы в форму и его охлаждением', 'world:dynamics/dk3make/30 — учебник технологии переработки пластмасс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.engineering', 'obj:additive_manufacturing', 'world:dynamics/dk3make/30'),
  ('dom:technology.engineering', 'obj:injection_molding', 'world:dynamics/dk3make/30');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:quality_tolerance', 'проверка допуска', 'deviation <= tolerance', 'изделие соответствует допуску, если абсолютное отклонение измеренного размера от номинального не превышает допуск; источник: ГОСТ 25346-2013 «Основные нормы взаимозаменяемости»', 'world:dynamics/dk3make/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:quality_tolerance', 1, 'obj:tolerance', 'tolerance', '', 'world:dynamics/dk3make/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:additive_printing', 'послойная трёхмерная печать', 'load', 'изделие формируется последовательным накоплением слоёв материала по цифровой модели', 'world:dynamics/dk3make/30'),
  ('proc:laser_cutting', 'лазерное резание', 'load', 'сфокусированное лазерное излучение отделяет часть материала по заданной траектории', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'литьё пластмасс под давлением', 'thermal', 'расплав пластмассы впрыскивается в форму, заполняет её и после охлаждения образует изделие', 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'контроль качества изделия', 'load', 'измеренный размер изделия сравнивается с номинальным размером и допуском', 'world:dynamics/dk3make/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:additive_printing', 'agent', 'obj:specialist', 'оператор печати'),
  ('proc:additive_printing', 'object', 'obj:workpiece', 'изделие'),
  ('proc:additive_printing', 'tool', 'obj:device', 'трёхмерный принтер'),
  ('proc:additive_printing', 'medium', 'obj:material', 'материал слоя'),
  ('proc:laser_cutting', 'agent', 'obj:specialist', 'оператор лазерной установки'),
  ('proc:laser_cutting', 'object', 'obj:workpiece', 'заготовка'),
  ('proc:laser_cutting', 'tool', 'obj:device', 'лазерная установка'),
  ('proc:injection_molding', 'agent', 'obj:specialist', 'оператор литья'),
  ('proc:injection_molding', 'object', 'obj:workpiece', 'формируемое изделие'),
  ('proc:injection_molding', 'tool', 'obj:device', 'форма'),
  ('proc:injection_molding', 'medium', 'obj:plastic', 'расплав пластмассы'),
  ('proc:quality_control', 'agent', 'obj:specialist', 'контролёр'),
  ('proc:quality_control', 'object', 'obj:workpiece', 'проверяемое изделие'),
  ('proc:quality_control', 'tool', 'obj:measuring_tool', 'измерительный инструмент');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:additive_printing', 1, 'object.q', 'object.q + (object.inflow - object.outflow) * dt', '', 'накопленный объём материала меняется на разность притока и оттока; уравнение баланса, источник: закон сохранения массы'),
  ('proc:injection_molding', 1, 'object.q', 'object.q + (object.inflow - object.outflow) * dt', '', 'заполненность формы меняется на разность впрыснутого и вытекшего материала; уравнение баланса, источник: закон сохранения массы'),
  ('proc:quality_control', 1, 'object.deviation', 'abs(object.measured - object.nominal)', '', 'абсолютное отклонение измеренного размера от номинального; источник: ГОСТ 25346-2013 «Основные нормы взаимозаменяемости»');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:additive_printing', 1, 'object.q >= object.q_limit', 'object', 'напечатано', '', 1, 'изделие напечатано: накоплено {object.q}, задано {object.q_limit}'),
  ('proc:injection_molding', 1, 'object.q >= object.q_limit', 'object', 'отформовано', '', 1, 'форма заполнена: накоплено {object.q}, задано {object.q_limit}'),
  ('proc:quality_control', 1, 'object.deviation <= object.tolerance', 'object', 'годное', '', 1, 'изделие годное: отклонение {object.deviation} не больше допуска {object.tolerance}'),
  ('proc:quality_control', 2, 'object.deviation > object.tolerance', 'object', 'брак', '', 1, 'изделие не соответствует: отклонение {object.deviation} больше допуска {object.tolerance}');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('layer_rate', 'layer_rate', 'скорость добавления материала', 'м³/с', 1),
  ('fill_rate', 'fill_rate', 'скорость заполнения формы', 'м³/с', 1),
  ('deviation', 'deviation', 'отклонение размера', 'мм', 1),
  ('nominal', 'nominal_size', 'номинальный размер', 'мм', 1),
  ('tolerance', 'tolerance', 'допуск размера', 'мм', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:additive_printing', 'is_a', 'proc:a_accumulation', 'печать накапливает материал послойно', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'is_a', 'proc:a_threshold', 'печать завершается достижением заданного объёма', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'is_a', 'proc:a_transformation', 'материал превращается в изделие заданной формы', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'part_of', 'proc:manufacturing', 'послойная печать является операцией изготовления', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'concept', 'obj:additive_manufacturing', NULL, 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'law', 'law:mass_conservation', 'материал сохраняется при накоплении слоёв', 'world:dynamics/dk3make/30'),
  ('proc:laser_cutting', 'is_a', 'proc:cutting', 'лазерное резание является частным видом резания', 'world:dynamics/dk3make/30'),
  ('proc:laser_cutting', 'part_of', 'proc:manufacturing', 'лазерное резание является операцией изготовления', 'world:dynamics/dk3make/30'),
  ('proc:laser_cutting', 'concept', 'obj:laser_cutting', NULL, 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'is_a', 'proc:a_accumulation', 'расплав накапливается в объёме формы', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'is_a', 'proc:a_threshold', 'литьё завершается достижением заданного объёма формы', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'is_a', 'proc:a_transformation', 'расплав превращается в изделие после охлаждения', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'part_of', 'proc:manufacturing', 'литьё пластмасс является операцией изготовления', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'concept', 'obj:injection_molding', NULL, 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'law', 'law:mass_conservation', 'баланс материала при заполнении формы', 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'is_a', 'proc:a_threshold', 'результат проходит порог допуска', 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'part_of', 'proc:manufacturing', 'контроль качества является стадией изготовления', 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'concept', 'obj:quality_control', NULL, 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'law', 'law:quality_tolerance', 'соответствие определяется сравнением отклонения с допуском', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'enables', 'proc:quality_control', 'напечатанное изделие передают на контроль', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'enables', 'proc:quality_control', 'отформованное изделие передают на контроль', 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'prevents', 'proc:product_failure', 'контроль выявляет недопустимое отклонение до эксплуатации изделия', 'world:dynamics/dk3make/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:additive_printing', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'proc:a_accumulation', 'object.outflow', 'object.outflow', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'proc:a_threshold', 'object.q', 'object.q', 'world:dynamics/dk3make/30'),
  ('proc:additive_printing', 'proc:a_threshold', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'proc:a_accumulation', 'object.outflow', 'object.outflow', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'proc:a_threshold', 'object.q', 'object.q', 'world:dynamics/dk3make/30'),
  ('proc:injection_molding', 'proc:a_threshold', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'proc:a_threshold', 'object.q', 'object.deviation', 'world:dynamics/dk3make/30'),
  ('proc:quality_control', 'proc:a_threshold', 'object.q_limit', 'object.tolerance', 'world:dynamics/dk3make/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:workpiece', 'заготовка', 'напечатано', 'proc:additive_printing', 'накоплено заданное количество материала слоями', 'self.q >= self.q_limit', 0, 'world:dynamics/dk3make/30'),
  ('obj:workpiece', 'заготовка', 'отформовано', 'proc:injection_molding', 'форма заполнена заданным количеством расплава', 'self.q >= self.q_limit', 0, 'world:dynamics/dk3make/30'),
  ('obj:workpiece', 'изготовлено', 'годное', 'proc:quality_control', 'отклонение размера не превышает допуска', 'self.deviation <= self.tolerance', 0, 'world:dynamics/dk3make/30'),
  ('obj:workpiece', 'изготовлено', 'брак', 'proc:quality_control', 'отклонение размера превышает допуск', 'self.deviation > self.tolerance', 0, 'world:dynamics/dk3make/30');

-- Сцены: значения здесь только входы испытания, не параметры картины мира.
-- php Rita/tools/dynamics.php --process=proc:additive_printing --env=exec:earth_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:device,medium:obj:material --set=object.q:0,object.inflow:2,object.outflow:0,object.q_limit:5
-- php Rita/tools/dynamics.php --process=proc:additive_printing --env=exec:moon_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:device,medium:obj:material --set=object.q:0,object.inflow:2,object.outflow:0,object.q_limit:5
-- php Rita/tools/dynamics.php --process=proc:laser_cutting --env=exec:earth_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:device
-- php Rita/tools/dynamics.php --process=proc:laser_cutting --env=exec:moon_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:device
-- php Rita/tools/dynamics.php --process=proc:injection_molding --env=exec:earth_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:device,medium:obj:plastic --set=object.q:0,object.inflow:3,object.outflow:0,object.q_limit:6
-- php Rita/tools/dynamics.php --process=proc:injection_molding --env=exec:moon_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:device,medium:obj:plastic --set=object.q:0,object.inflow:3,object.outflow:0,object.q_limit:6
-- php Rita/tools/dynamics.php --process=proc:quality_control --env=exec:earth_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:measuring_tool --set=object.measured:100,object.nominal:100,object.tolerance:1
-- php Rita/tools/dynamics.php --process=proc:quality_control --env=exec:moon_surface --roles=agent:obj:specialist,object:obj:workpiece,tool:obj:measuring_tool --set=object.measured:102,object.nominal:100,object.tolerance:1
