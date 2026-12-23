-- Динамика травм и восстановления: перелом, сращение кости, ожог, остановка
-- кровотечения и реабилитация. Числа конкретной сцены задаются входом.
-- Источники качественных стадий: OpenStax Anatomy and Physiology 2e,
-- разделы 6.3 (bone formation and repair), 20.3 (hemostasis), 5.3 (wound healing);
-- U.S. National Library of Medicine, Rehabilitation.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3med/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3med/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3med/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3med/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3med/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3med/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3med/30';
DELETE FROM rita_param_sym WHERE sym IN ('load', 'strength', 'damage', 'repair', 'repair_limit', 'heat', 'heat_limit', 'bleeding', 'clot_limit', 'mobility', 'mobility_limit');
DELETE FROM rita_process_role WHERE process IN (
  'proc:bone_fracture', 'proc:bone_union', 'proc:burn_injury',
  'proc:burn_healing', 'proc:hemostasis', 'proc:rehabilitation',
  'proc:rehab_immobilization', 'proc:rehab_mobility', 'proc:rehab_strengthening'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:bone_fracture', 'proc:bone_union', 'proc:burn_injury',
  'proc:burn_healing', 'proc:hemostasis', 'proc:rehabilitation'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:bone_fracture', 'proc:bone_union', 'proc:burn_injury',
  'proc:burn_healing', 'proc:hemostasis', 'proc:rehabilitation'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:rehabilitation', 'object', 'реабилитация', '', '', 'f', 'kb', 'world:dynamics/dk3med/30', 'kb', 'реабилитация — комплекс действий для восстановления функций и самостоятельности после травмы или болезни');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:rehabilitation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3med/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:rehabilitation', 1, 'essential', 'is_a', 'obj:process', 'реабилитация — комплекс действий для восстановления функций и самостоятельности после травмы или болезни', 'world:dynamics/dk3med/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:bone_fracture', 'перелом кости', 'failure', 'нагрузка нарушает целостность кости, когда превышает заданный предел прочности', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'сращение кости', 'life', 'после перелома костная ткань проходит последовательные стадии восстановления и вновь соединяет фрагменты', 'world:dynamics/dk3med/30'),
  ('proc:burn_injury', 'ожог', 'failure', 'тепловое воздействие повреждает кожу или более глубокие ткани при превышении заданного порога воздействия', 'world:dynamics/dk3med/30'),
  ('proc:burn_healing', 'заживление ожога', 'life', 'повреждённая ожогом кожа восстанавливается через воспалительную, пролиферативную и ремоделирующую стадии', 'world:dynamics/dk3med/30'),
  ('proc:hemostasis', 'остановка кровотечения', 'life', 'сосудистая реакция, тромбоцитарная пробка и свёртывание крови уменьшают кровотечение; переход происходит при достижении порога образования сгустка', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'реабилитация', 'life', 'функция после травмы восстанавливается по стадиям: защита и иммобилизация, возвращение подвижности, восстановление силы и навыка', 'world:dynamics/dk3med/30'),
  ('proc:rehab_immobilization', 'иммобилизация', 'life', 'стадия реабилитации с защитой повреждённой области и ограничением нагрузки', 'world:dynamics/dk3med/30'),
  ('proc:rehab_mobility', 'восстановление подвижности', 'life', 'стадия реабилитации с постепенным возвращением доступного объёма движения', 'world:dynamics/dk3med/30'),
  ('proc:rehab_strengthening', 'восстановление силы', 'life', 'стадия реабилитации с постепенным возвращением силы и функции', 'world:dynamics/dk3med/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:bone_fracture', 'agent', 'obj:force', 'нагрузка'), ('proc:bone_fracture', 'object', 'obj:bone', 'кость'),
  ('proc:bone_union', 'agent', 'obj:organism', 'организм'), ('proc:bone_union', 'object', 'obj:bone', 'кость'),
  ('proc:burn_injury', 'agent', 'obj:heat', 'тепловое воздействие'), ('proc:burn_injury', 'object', 'obj:skin', 'кожа'),
  ('proc:burn_healing', 'agent', 'obj:organism', 'организм'), ('proc:burn_healing', 'object', 'obj:skin', 'обожжённая кожа'),
  ('proc:hemostasis', 'agent', 'obj:platelet', 'тромбоциты'), ('proc:hemostasis', 'object', 'obj:bleeding', 'кровотечение'), ('proc:hemostasis', 'medium', 'obj:blood', 'кровь'),
  ('proc:rehabilitation', 'agent', 'obj:organism', 'организм'), ('proc:rehabilitation', 'object', 'obj:injury', 'последствия травмы'),
  ('proc:rehab_immobilization', 'agent', 'obj:organism', 'организм'), ('proc:rehab_immobilization', 'object', 'obj:injury', 'повреждённая область'),
  ('proc:rehab_mobility', 'agent', 'obj:organism', 'организм'), ('proc:rehab_mobility', 'object', 'obj:injury', 'повреждённая область'),
  ('proc:rehab_strengthening', 'agent', 'obj:organism', 'организм'), ('proc:rehab_strengthening', 'object', 'obj:injury', 'последствия травмы');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:bone_fracture', 1, 'object.damage', 'agent.load', 'Н', 'нагрузка передаётся кости; переход через предел прочности, OpenStax Anatomy and Physiology 2e, раздел 6.3'),
  ('proc:bone_union', 1, 'object.repair', 'min(object.repair_limit, object.repair + agent.rate * dt)', '', 'степень восстановления растёт по стадиям до заданного предела; стадии ремонта кости, OpenStax Anatomy and Physiology 2e, раздел 6.3'),
  ('proc:burn_injury', 1, 'object.damage', 'agent.heat', '', 'тепловое воздействие задаёт повреждение ткани; глубина зависит от интенсивности и длительности воздействия, OpenStax Anatomy and Physiology 2e, раздел 5.3'),
  ('proc:burn_healing', 1, 'object.repair', 'min(object.repair_limit, object.repair + agent.rate * dt)', '', 'восстановление ткани нарастает до заданного предела; заживление раны, OpenStax Anatomy and Physiology 2e, раздел 5.3'),
  ('proc:hemostasis', 1, 'object.bleeding', 'max(0, object.bleeding - agent.rate * dt)', '', 'тромбоцитарная пробка и коагуляция уменьшают кровотечение; гемостаз, OpenStax Anatomy and Physiology 2e, раздел 20.3'),
  ('proc:rehabilitation', 1, 'object.mobility', 'min(object.mobility_limit, object.mobility + agent.rate * dt)', '', 'функциональная подвижность постепенно возвращается в реабилитации; U.S. National Library of Medicine, Rehabilitation');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:bone_fracture', 1, 'object.damage > object.strength', 'object', 'перелом', 'proc:bone_union', 1, 'кость сломалась: нагрузка {object.damage} Н больше предела {object.strength} Н'),
  ('proc:bone_union', 1, 'object.repair >= object.repair_limit', 'object', 'сросшаяся', '', 1, 'кость срослась: восстановление достигло {object.repair}'),
  ('proc:burn_injury', 1, 'object.damage >= object.heat_limit', 'object', 'обожжённая', 'proc:burn_healing', 1, 'кожа получила ожог: воздействие {object.damage} достигло порога {object.heat_limit}'),
  ('proc:burn_healing', 1, 'object.repair >= object.repair_limit', 'object', 'зажившая', '', 1, 'ожог зажил: восстановление достигло {object.repair}'),
  ('proc:hemostasis', 1, 'object.bleeding <= object.clot_limit', 'object', 'кровотечение остановлено', '', 1, 'кровотечение остановлено: остаток {object.bleeding} достиг порога {object.clot_limit}'),
  ('proc:rehabilitation', 1, 'object.mobility >= object.mobility_limit', 'object', 'функция восстановлена', '', 1, 'функция восстановлена: подвижность достигла {object.mobility}');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('load', 'load', 'нагрузка', 'Н', 1), ('strength', 'strength', 'предел прочности', 'Н', 1),
  ('damage', 'damage', 'повреждение', '', 1), ('repair', 'repair', 'степень восстановления', '', 1),
  ('repair_limit', 'repair_limit', 'предел восстановления', '', 1), ('heat', 'heat_exposure', 'тепловое воздействие', '', 1),
  ('heat_limit', 'heat_damage_limit', 'порог ожога', '', 1), ('bleeding', 'bleeding_level', 'уровень кровотечения', '', 1),
  ('clot_limit', 'clot_threshold', 'порог остановки кровотечения', '', 1), ('mobility', 'mobility', 'подвижность', '', 1),
  ('mobility_limit', 'mobility_limit', 'цель подвижности', '', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:bone_fracture', 'is_a', 'proc:a_failure', 'нагрузка пересекает предел прочности кости', 'world:dynamics/dk3med/30'),
  ('proc:bone_fracture', 'is_a', 'proc:a_threshold', 'перелом возникает после перехода порога', 'world:dynamics/dk3med/30'),
  ('proc:bone_fracture', 'concept', 'obj:bone_fracture', 'существующее понятие перелома кости', 'world:dynamics/dk3med/30'),
  ('proc:bone_fracture', 'causes', 'proc:bone_union', 'перелом запускает восстановление кости', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'is_a', 'proc:a_growth', 'восстановительная ткань накапливается до предела', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'is_a', 'proc:a_threshold', 'сращение завершается при достижении предела восстановления', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'is_a', 'proc:a_transformation', 'повреждённая кость переходит в сросшееся состояние', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'concept', 'obj:healing', 'сращение является восстановлением ткани', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'part_of', 'proc:wound_healing', 'сращение кости является специализированным восстановлением после повреждения', 'world:dynamics/dk3med/30'),
  ('proc:burn_injury', 'is_a', 'proc:a_failure', 'тепловое воздействие превышает порог ткани', 'world:dynamics/dk3med/30'),
  ('proc:burn_injury', 'concept', 'obj:burn', 'существующее понятие ожога', 'world:dynamics/dk3med/30'),
  ('proc:burn_injury', 'causes', 'proc:burn_healing', 'ожог запускает восстановление кожи', 'world:dynamics/dk3med/30'),
  ('proc:burn_healing', 'is_a', 'proc:a_growth', 'восстановление ткани накапливается', 'world:dynamics/dk3med/30'),
  ('proc:burn_healing', 'is_a', 'proc:a_threshold', 'заживление завершается при достижении предела восстановления', 'world:dynamics/dk3med/30'),
  ('proc:burn_healing', 'concept', 'obj:healing', 'заживление ожога является заживлением ткани', 'world:dynamics/dk3med/30'),
  ('proc:burn_healing', 'part_of', 'proc:wound_healing', 'ожог заживает как частный случай восстановления раны', 'world:dynamics/dk3med/30'),
  ('proc:hemostasis', 'is_a', 'proc:a_threshold', 'свёртывание достигает порога, после которого кровотечение прекращается', 'world:dynamics/dk3med/30'),
  ('proc:hemostasis', 'is_a', 'proc:a_depletion', 'уровень кровотечения убывает', 'world:dynamics/dk3med/30'),
  ('proc:hemostasis', 'concept', 'obj:bleeding', 'процесс прекращения существующего кровотечения', 'world:dynamics/dk3med/30'),
  ('proc:hemostasis', 'enables', 'proc:wound_healing', 'остановка кровопотери позволяет ране перейти к восстановлению', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'is_a', 'proc:a_lifecycle', 'реабилитация проходит последовательные стадии', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'is_a', 'proc:a_growth', 'функциональная подвижность нарастает до цели', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'is_a', 'proc:a_threshold', 'реабилитация завершается при достижении цели функции', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'concept', 'obj:rehabilitation', 'реабилитация как восстановление функции', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'part_of', 'proc:recovery', 'реабилитация является частью возвращения организма к здоровью', 'world:dynamics/dk3med/30'),
  ('proc:rehab_immobilization', 'part_of', 'proc:rehabilitation', 'первая стадия: защита и иммобилизация', 'world:dynamics/dk3med/30'),
  ('proc:rehab_immobilization', 'is_a', 'proc:a_change', 'состояние повреждённой области меняется при защите', 'world:dynamics/dk3med/30'),
  ('proc:rehab_mobility', 'part_of', 'proc:rehabilitation', 'вторая стадия: возвращение подвижности', 'world:dynamics/dk3med/30'),
  ('proc:rehab_mobility', 'is_a', 'proc:a_growth', 'доступный объём движения увеличивается', 'world:dynamics/dk3med/30'),
  ('proc:rehab_strengthening', 'part_of', 'proc:rehabilitation', 'третья стадия: возвращение силы и навыка', 'world:dynamics/dk3med/30'),
  ('proc:rehab_strengthening', 'is_a', 'proc:a_growth', 'сила и функция увеличиваются', 'world:dynamics/dk3med/30'),
  ('proc:rehab_immobilization', 'causes', 'proc:rehab_mobility', 'защищённая область переходит к работе над подвижностью', 'world:dynamics/dk3med/30'),
  ('proc:rehab_mobility', 'causes', 'proc:rehab_strengthening', 'возвращённая подвижность позволяет укреплять функцию', 'world:dynamics/dk3med/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:bone_fracture', 'proc:a_failure', 'object.q', 'object.damage', 'world:dynamics/dk3med/30'),
  ('proc:bone_fracture', 'proc:a_failure', 'object.q_limit', 'object.strength', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'proc:a_growth', 'object.q', 'object.repair', 'world:dynamics/dk3med/30'),
  ('proc:bone_union', 'proc:a_growth', 'object.q_limit', 'object.repair_limit', 'world:dynamics/dk3med/30'),
  ('proc:burn_injury', 'proc:a_threshold', 'object.q', 'object.damage', 'world:dynamics/dk3med/30'),
  ('proc:burn_injury', 'proc:a_threshold', 'object.q_limit', 'object.heat_limit', 'world:dynamics/dk3med/30'),
  ('proc:burn_healing', 'proc:a_growth', 'object.q', 'object.repair', 'world:dynamics/dk3med/30'),
  ('proc:burn_healing', 'proc:a_growth', 'object.q_limit', 'object.repair_limit', 'world:dynamics/dk3med/30'),
  ('proc:hemostasis', 'proc:a_depletion', 'object.q', 'object.bleeding', 'world:dynamics/dk3med/30'),
  ('proc:hemostasis', 'proc:a_depletion', 'object.outflow', 'agent.rate', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'proc:a_growth', 'object.q', 'object.mobility', 'world:dynamics/dk3med/30'),
  ('proc:rehabilitation', 'proc:a_growth', 'object.q_limit', 'object.mobility_limit', 'world:dynamics/dk3med/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:bone', 'целая', 'сломанная', 'proc:bone_fracture', 'нагрузка превысила предел прочности кости', 'self.damage > self.strength', 0, 'world:dynamics/dk3med/30'),
  ('obj:bone', 'сломанная', 'сросшаяся', 'proc:bone_union', 'степень восстановления достигла заданного предела', 'self.repair >= self.repair_limit', 0, 'world:dynamics/dk3med/30'),
  ('obj:skin', 'неповреждённая', 'обожжённая', 'proc:burn_injury', 'тепловое воздействие достигло порога ожога', 'self.damage >= self.heat_limit', 0, 'world:dynamics/dk3med/30'),
  ('obj:skin', 'обожжённая', 'зажившая', 'proc:burn_healing', 'восстановление достигло заданного предела', 'self.repair >= self.repair_limit', 0, 'world:dynamics/dk3med/30'),
  ('obj:bleeding', 'идёт', 'остановлено', 'proc:hemostasis', 'уровень кровотечения снизился до порога сгустка', 'self.bleeding <= self.clot_limit', 0, 'world:dynamics/dk3med/30'),
  ('obj:injury', 'ограниченная функция', 'восстановленная функция', 'proc:rehabilitation', 'подвижность достигла цели реабилитации', 'self.mobility >= self.mobility_limit', 1, 'world:dynamics/dk3med/30');

-- Числа ниже являются входами испытания, а не выдуманными параметрами мира.
-- php Rita/tools/dynamics.php --process=proc:bone_fracture --env=exec:earth_surface --roles=agent:obj:force,object:obj:bone --set=agent.load:12,object.strength:10
-- php Rita/tools/dynamics.php --process=proc:bone_fracture --env=exec:moon_surface --roles=agent:obj:force,object:obj:bone --set=agent.load:12,object.strength:10
-- php Rita/tools/dynamics.php --process=proc:burn_injury --env=exec:earth_surface --roles=agent:obj:heat,object:obj:skin --set=agent.heat:12,object.heat_limit:10
-- php Rita/tools/dynamics.php --process=proc:burn_injury --env=exec:moon_surface --roles=agent:obj:heat,object:obj:skin --set=agent.heat:12,object.heat_limit:10
-- php Rita/tools/dynamics.php --process=proc:hemostasis --env=exec:earth_surface --roles=agent:obj:platelet,object:obj:bleeding,medium:obj:blood --set=object.bleeding:1,agent.rate:0.25,object.clot_limit:0
-- php Rita/tools/dynamics.php --process=proc:hemostasis --env=exec:moon_surface --roles=agent:obj:platelet,object:obj:bleeding,medium:obj:blood --set=object.bleeding:1,agent.rate:0.25,object.clot_limit:0
-- php Rita/tools/dynamics.php --process=proc:rehabilitation --env=exec:earth_surface --roles=agent:obj:organism,object:obj:injury --set=object.mobility:0,agent.rate:0.25,object.mobility_limit:1
-- php Rita/tools/dynamics.php --process=proc:rehabilitation --env=exec:moon_surface --roles=agent:obj:organism,object:obj:injury --set=object.mobility:0,agent.rate:0.25,object.mobility_limit:1

-- Не хватило в картине мира: численных пределов прочности кости, порога ожога,
-- скорости восстановления, скорости свёртывания и цели реабилитации. Они заданы
-- только входами испытаний; среда влияет на сцену лишь при наличии её величины.
