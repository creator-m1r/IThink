-- Динамика тела: ходьба, бег, прыжок и подъём тяжести.
-- Источники правил: OpenStax, Anatomy and Physiology 2e, разделы о сердечно-сосудистой,
-- дыхательной и энергетической системах; школьный учебник биологии, раздел «Обмен веществ».
-- Универсальные скорости расхода энергии, роста пульса и дыхания не заданы: их значения
-- зависят от человека и интенсивности и передаются сцене через --set.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2body/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2body/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2body/10';
DELETE FROM rita_measure WHERE source LIKE 'world:dynamics/dk2body/10%';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2body/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2body/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2body/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2body/10';

DELETE FROM rita_param_sym WHERE sym IN (
  'energy', 'energy_rate', 'pulse', 'pulse_rate', 'breath', 'breath_rate',
  'v', 'x', 'x_limit', 'z', 'vz', 'm', 'h', 'h_limit', 'F', 'work'
);
DELETE FROM rita_process_role WHERE process IN (
  'proc:physical_exercise', 'proc:walking', 'proc:running', 'proc:jumping', 'proc:lifting'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:walking', 'proc:running', 'proc:jumping', 'proc:lifting'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:walking', 'proc:running', 'proc:jumping', 'proc:lifting'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:walking', 'object', 'ходьба', '', '', 'f', 'kb', 'world:dynamics/dk2body/10', 'kb', 'ходьба — перемещение человека шагом с расходом энергии'),
  ('obj:running', 'object', 'бег', '', '', 'm', 'kb', 'world:dynamics/dk2body/10', 'kb', 'бег — быстрое перемещение человека с фазой полёта шага'),
  ('obj:jumping', 'object', 'прыжок', '', '', 'm', 'kb', 'world:dynamics/dk2body/10', 'kb', 'прыжок — движение тела вверх и вниз после отталкивания'),
  ('obj:lifting', 'object', 'подъём', '', '', 'm', 'kb', 'world:dynamics/dk2body/10', 'kb', 'подъём тяжести — перемещение нагрузки вверх силой человека');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:walking', 'is_a', 'obj:physical_activity', NULL, 1, 'kb', 'world:dynamics/dk2body/10', 'kb'),
  ('obj:running', 'is_a', 'obj:physical_activity', NULL, 1, 'kb', 'world:dynamics/dk2body/10', 'kb'),
  ('obj:jumping', 'is_a', 'obj:physical_activity', NULL, 1, 'kb', 'world:dynamics/dk2body/10', 'kb'),
  ('obj:lifting', 'is_a', 'obj:physical_activity', NULL, 1, 'kb', 'world:dynamics/dk2body/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:walking', 1, 'essential', 'is_a', 'obj:physical_activity', 'ходьба — физическая активность, при которой человек перемещается шагом', 'world:dynamics/dk2body/10'),
  ('obj:running', 1, 'essential', 'is_a', 'obj:physical_activity', 'бег — физическая активность, при которой человек быстро перемещается', 'world:dynamics/dk2body/10'),
  ('obj:jumping', 1, 'essential', 'is_a', 'obj:physical_activity', 'прыжок — физическая активность с подъёмом тела над опорой', 'world:dynamics/dk2body/10'),
  ('obj:lifting', 1, 'essential', 'is_a', 'obj:physical_activity', 'подъём тяжести — физическая активность с перемещением нагрузки вверх', 'world:dynamics/dk2body/10');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('energy', 'energy_reserve', 'запас энергии', 'Дж', 1),
  ('energy_rate', 'energy_expenditure_rate', 'скорость расхода энергии', 'Дж/с', 1),
  ('pulse', 'pulse_rate', 'частота пульса', '1/с', 1),
  ('pulse_rate', 'pulse_change_rate', 'скорость изменения пульса', '1/с²', 1),
  ('breath', 'breathing_rate', 'частота дыхания', '1/с', 1),
  ('breath_rate', 'breathing_change_rate', 'скорость изменения дыхания', '1/с²', 1),
  ('v', 'speed', 'скорость', 'м/с', 1),
  ('x', 'position', 'положение', 'м', 1),
  ('x_limit', 'target_distance', 'целевая дистанция', 'м', 1),
  ('z', 'height', 'высота', 'м', 1),
  ('vz', 'vertical_speed', 'вертикальная скорость', 'м/с', 1),
  ('m', 'mass', 'масса', 'кг', 1),
  ('h', 'lift_height', 'высота подъёма', 'м', 1),
  ('h_limit', 'target_lift_height', 'целевая высота подъёма', 'м', 1),
  ('F', 'weight_force', 'сила тяжести нагрузки', 'Н', 1),
  ('work', 'mechanical_work', 'механическая работа', 'Дж', 1);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:physical_exercise', 'физическая активность', 'life', 'мышечная работа человека вызывает движение или перемещение нагрузки, расход энергии и физиологический ответ сердечно-сосудистой и дыхательной систем', 'world:dynamics/dk2body/10'),
  ('proc:walking', 'ходьба', 'motion', 'человек перемещается с заданной скоростью; расход энергии, пульс и дыхание меняются во времени', 'world:dynamics/dk2body/10'),
  ('proc:running', 'бег', 'motion', 'человек быстро перемещается с заданной скоростью; физиологическая нагрузка задаётся сценой', 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'прыжок', 'motion', 'тело получает вертикальную скорость, затем замедляется тяжестью среды и возвращается к опоре', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'подъём тяжести', 'load', 'человек перемещает нагрузку вверх; механическая работа определяется силой тяжести и высотой подъёма', 'world:dynamics/dk2body/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:physical_exercise', 'agent', 'obj:human', 'человек'),
  ('proc:physical_exercise', 'object', 'obj:physical_activity', 'физическая активность'),
  ('proc:walking', 'agent', 'obj:human', 'идущий человек'),
  ('proc:walking', 'object', 'obj:body', 'тело человека'),
  ('proc:walking', 'medium', 'obj:surface', 'опора'),
  ('proc:running', 'agent', 'obj:human', 'бегущий человек'),
  ('proc:running', 'object', 'obj:body', 'тело человека'),
  ('proc:running', 'medium', 'obj:surface', 'опора'),
  ('proc:jumping', 'agent', 'obj:human', 'прыгающий человек'),
  ('proc:jumping', 'object', 'obj:body', 'тело человека'),
  ('proc:jumping', 'medium', 'obj:surface', 'опора'),
  ('proc:lifting', 'agent', 'obj:human', 'поднимающий человек'),
  ('proc:lifting', 'object', 'obj:load', 'поднимаемая тяжесть'),
  ('proc:lifting', 'medium', 'obj:surface', 'опора');

-- Баланс энергии и физиологический ответ: коэффициенты задаются сценой.
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:walking', 1, 'agent.energy', 'max(0, agent.energy - agent.energy_rate * dt)', 'Дж', 'запас энергии уменьшается на расход; физиология мышечной работы, OpenStax Anatomy and Physiology 2e, раздел «Metabolism and Nutrition»'),
  ('proc:walking', 2, 'agent.pulse', 'agent.pulse + agent.pulse_rate * dt', '1/с', 'при физической нагрузке пульс возрастает; OpenStax Anatomy and Physiology 2e, раздел «Exercise and Cardiovascular Health»'),
  ('proc:walking', 3, 'agent.breath', 'agent.breath + agent.breath_rate * dt', '1/с', 'при физической нагрузке дыхание усиливается; OpenStax Anatomy and Physiology 2e, раздел «The Respiratory System and Exercise»'),
  ('proc:walking', 4, 'object.x', 'object.x + object.v * dt', 'м', 'положение меняется на скорость за время; определение скорости, учебник физики'),
  ('proc:running', 1, 'agent.energy', 'max(0, agent.energy - agent.energy_rate * dt)', 'Дж', 'запас энергии уменьшается на расход; OpenStax Anatomy and Physiology 2e, раздел «Metabolism and Nutrition»'),
  ('proc:running', 2, 'agent.pulse', 'agent.pulse + agent.pulse_rate * dt', '1/с', 'при физической нагрузке пульс возрастает; OpenStax Anatomy and Physiology 2e, раздел «Exercise and Cardiovascular Health»'),
  ('proc:running', 3, 'agent.breath', 'agent.breath + agent.breath_rate * dt', '1/с', 'при физической нагрузке дыхание усиливается; OpenStax Anatomy and Physiology 2e, раздел «The Respiratory System and Exercise»'),
  ('proc:running', 4, 'object.x', 'object.x + object.v * dt', 'м', 'положение меняется на скорость за время; определение скорости, учебник физики'),
  ('proc:jumping', 1, 'agent.energy', 'max(0, agent.energy - agent.energy_rate * dt)', 'Дж', 'запас энергии уменьшается на расход; OpenStax Anatomy and Physiology 2e, раздел «Metabolism and Nutrition»'),
  ('proc:jumping', 2, 'agent.pulse', 'agent.pulse + agent.pulse_rate * dt', '1/с', 'при физической нагрузке пульс возрастает; OpenStax Anatomy and Physiology 2e, раздел «Exercise and Cardiovascular Health»'),
  ('proc:jumping', 3, 'agent.breath', 'agent.breath + agent.breath_rate * dt', '1/с', 'при физической нагрузке дыхание усиливается; OpenStax Anatomy and Physiology 2e, раздел «The Respiratory System and Exercise»'),
  ('proc:jumping', 4, 'object.vz', 'object.vz - exec.g * dt', 'м/с', 'вертикальная скорость уменьшается под действием силы тяжести F = m·g; law:gravity'),
  ('proc:jumping', 5, 'object.z', 'object.z + object.vz * dt', 'м', 'высота меняется на вертикальную скорость за время; law:speed'),
  ('proc:lifting', 1, 'agent.energy', 'max(0, agent.energy - agent.energy_rate * dt)', 'Дж', 'запас энергии уменьшается на расход; OpenStax Anatomy and Physiology 2e, раздел «Metabolism and Nutrition»'),
  ('proc:lifting', 2, 'agent.pulse', 'agent.pulse + agent.pulse_rate * dt', '1/с', 'при физической нагрузке пульс возрастает; OpenStax Anatomy and Physiology 2e, раздел «Exercise and Cardiovascular Health»'),
  ('proc:lifting', 3, 'agent.breath', 'agent.breath + agent.breath_rate * dt', '1/с', 'при физической нагрузке дыхание усиливается; OpenStax Anatomy and Physiology 2e, раздел «The Respiratory System and Exercise»'),
  ('proc:lifting', 4, 'object.F', 'object.m * exec.g', 'Н', 'сила тяжести равна массе, умноженной на ускорение свободного падения; law:gravity'),
  ('proc:lifting', 5, 'object.h', 'object.h + object.v * dt', 'м', 'высота нагрузки меняется на скорость подъёма за время; law:speed'),
  ('proc:lifting', 6, 'object.work', 'object.work + object.F * object.v * dt', 'Дж', 'механическая работа силы на пути; law:work');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:walking', 1, 'object.x >= object.x_limit', 'object', 'дистанция пройдена', '', 1, 'ходьба завершена: пройдено {object.x} м'),
  ('proc:walking', 2, 'agent.energy <= 0', 'agent', 'истощён', 'proc:rest', 1, 'человек прекратил ходьбу: запас энергии исчерпан'),
  ('proc:running', 1, 'object.x >= object.x_limit', 'object', 'дистанция пройдена', '', 1, 'бег завершён: пройдено {object.x} м'),
  ('proc:running', 2, 'agent.energy <= 0', 'agent', 'истощён', 'proc:rest', 1, 'человек прекратил бег: запас энергии исчерпан'),
  ('proc:jumping', 1, 'object.z <= 0', 'object', 'вернулся на опору', '', 1, 'прыжок завершён: тело вернулось к опоре'),
  ('proc:jumping', 2, 'agent.energy <= 0', 'agent', 'истощён', 'proc:rest', 1, 'человек прекратил прыжок: запас энергии исчерпан'),
  ('proc:lifting', 1, 'object.h >= object.h_limit', 'object', 'поднята', '', 1, 'подъём завершён: нагрузка поднята на {object.h} м; работа {object.work} Дж'),
  ('proc:lifting', 2, 'agent.energy <= 0', 'agent', 'истощён', 'proc:rest', 1, 'человек прекратил подъём: запас энергии исчерпан');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:physical_exercise', 'is_a', 'proc:a_change', 'физическая активность изменяет положение и физиологические величины', 'world:dynamics/dk2body/10'),
  ('proc:physical_exercise', 'concept', 'obj:physical_activity', NULL, 'world:dynamics/dk2body/10'),
  ('proc:walking', 'is_a', 'proc:a_motion', 'ходьба изменяет положение тела', 'world:dynamics/dk2body/10'),
  ('proc:walking', 'is_a', 'proc:a_depletion', 'ходьба уменьшает запас энергии', 'world:dynamics/dk2body/10'),
  ('proc:walking', 'is_a', 'proc:a_threshold', 'ходьба завершается при достижении целевой дистанции', 'world:dynamics/dk2body/10'),
  ('proc:walking', 'part_of', 'proc:physical_exercise', NULL, 'world:dynamics/dk2body/10'),
  ('proc:walking', 'concept', 'obj:walking', NULL, 'world:dynamics/dk2body/10'),
  ('proc:walking', 'law', 'law:speed', 'положение меняется на скорость за время', 'world:dynamics/dk2body/10'),
  ('proc:walking', 'causes', 'proc:fatigue', 'расход энергии при ходьбе может вызвать утомление', 'world:dynamics/dk2body/10'),
  ('proc:running', 'is_a', 'proc:a_motion', 'бег изменяет положение тела', 'world:dynamics/dk2body/10'),
  ('proc:running', 'is_a', 'proc:a_depletion', 'бег уменьшает запас энергии', 'world:dynamics/dk2body/10'),
  ('proc:running', 'is_a', 'proc:a_threshold', 'бег завершается при достижении целевой дистанции', 'world:dynamics/dk2body/10'),
  ('proc:running', 'part_of', 'proc:physical_exercise', NULL, 'world:dynamics/dk2body/10'),
  ('proc:running', 'concept', 'obj:running', NULL, 'world:dynamics/dk2body/10'),
  ('proc:running', 'law', 'law:speed', 'положение меняется на скорость за время', 'world:dynamics/dk2body/10'),
  ('proc:running', 'causes', 'proc:fatigue', 'расход энергии при беге может вызвать утомление', 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'is_a', 'proc:a_motion', 'прыжок изменяет высоту тела', 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'is_a', 'proc:a_depletion', 'прыжок уменьшает запас энергии', 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'part_of', 'proc:physical_exercise', NULL, 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'concept', 'obj:jumping', NULL, 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'law', 'law:gravity', 'движение вверх замедляется силой тяжести', 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'causes', 'proc:fatigue', 'расход энергии при прыжке может вызвать утомление', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'is_a', 'proc:a_motion', 'подъём изменяет высоту нагрузки', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'is_a', 'proc:a_transfer', 'энергия человека передаётся нагрузке как механическая работа', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'is_a', 'proc:a_depletion', 'подъём уменьшает запас энергии', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'is_a', 'proc:a_threshold', 'подъём завершается при достижении целевой высоты', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'part_of', 'proc:physical_exercise', NULL, 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'concept', 'obj:lifting', NULL, 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'law', 'law:gravity', 'сила тяжести нагрузки зависит от среды', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'law', 'law:work', 'работа равна силе, умноженной на путь', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'causes', 'proc:fatigue', 'расход энергии при подъёме может вызвать утомление', 'world:dynamics/dk2body/10'),
  ('proc:rest', 'opposite', 'proc:fatigue', 'отдых восстанавливает запас после утомления', 'world:dynamics/dk2body/10'),
  ('proc:fatigue', 'opposite', 'proc:rest', 'утомление противоположно восстановлению отдыхом', 'world:dynamics/dk2body/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:walking', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk2body/10'),
  ('proc:walking', 'proc:a_depletion', 'object.q', 'agent.energy', 'world:dynamics/dk2body/10'),
  ('proc:running', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk2body/10'),
  ('proc:running', 'proc:a_depletion', 'object.q', 'agent.energy', 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'proc:a_motion', 'object.x', 'object.z', 'world:dynamics/dk2body/10'),
  ('proc:jumping', 'proc:a_depletion', 'object.q', 'agent.energy', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'proc:a_transfer', 'object.flow', 'object.work', 'world:dynamics/dk2body/10'),
  ('proc:lifting', 'proc:a_depletion', 'object.q', 'agent.energy', 'world:dynamics/dk2body/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:human', 'покоящийся', 'идущий', 'proc:walking', 'человек начал ходьбу', '', 1, 'world:dynamics/dk2body/10'),
  ('obj:human', 'покоящийся', 'бегущий', 'proc:running', 'человек начал бег', '', 1, 'world:dynamics/dk2body/10'),
  ('obj:human', 'покоящийся', 'прыгающий', 'proc:jumping', 'человек оттолкнулся от опоры', '', 1, 'world:dynamics/dk2body/10'),
  ('obj:human', 'покоящийся', 'поднимающий', 'proc:lifting', 'человек начал поднимать нагрузку', '', 1, 'world:dynamics/dk2body/10'),
  ('obj:human', 'нагруженный', 'утомлённый', 'proc:fatigue', 'запас энергии уменьшился до порога', 'self.energy <= self.energy_limit', 1, 'world:dynamics/dk2body/10'),
  ('obj:human', 'утомлённый', 'восстановленный', 'proc:rest', 'запас энергии восстановился отдыхом', 'self.energy >= self.energy_limit', 1, 'world:dynamics/dk2body/10');
