-- Динамика эмоций: стимул -> оценка -> эмоция -> действие и угасание.
-- Понятия эмоций принадлежат ветвям psychology и inner; этот файл добавляет только динамические связи.
-- Метка строк: world:dynamics/dk3mind/10.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3mind/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3mind/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3mind/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3mind/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:emotion_process', 'proc:emotion_stimulus', 'proc:emotion_evaluation',
  'proc:emotion_formation', 'proc:emotion_action', 'proc:emotion_decay'
);
DELETE FROM rita_process_rule WHERE process IN ('proc:emotion_formation', 'proc:emotion_decay');
DELETE FROM rita_process_trigger WHERE process IN ('proc:emotion_formation', 'proc:emotion_decay');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:emotion_process', 'эмоциональный процесс', 'social', 'динамика эмоции: событие или объект становится стимулом, человек оценивает его, возникает эмоция, а эмоция направляет действие', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_stimulus', 'воздействие стимула', 'social', 'событие, предмет или изменение среды привлекает психику и становится материалом эмоционального процесса', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_evaluation', 'эмоциональная оценка', 'social', 'человек соотносит стимул со своими потребностями, целями и представлениями о значимости', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'возникновение эмоции', 'social', 'оценка значимого стимула приводит к нарастанию переживания; конкретный вид зависит от смысла оценки', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_action', 'действие под влиянием эмоции', 'social', 'возникшее переживание направляет выбор или действие человека, но не определяет его однозначно', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_decay', 'угасание эмоции', 'social', 'сила переживания уменьшается со временем, если поддерживающий стимул или повторная оценка не продолжают его', 'world:dynamics/dk3mind/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:emotion_process', 'agent', 'obj:human', 'человек'),
  ('proc:emotion_process', 'object', 'obj:emotion', 'эмоция'),
  ('proc:emotion_process', 'medium', 'obj:activity', 'значимое событие или дело'),
  ('proc:emotion_stimulus', 'agent', 'obj:human', 'человек'),
  ('proc:emotion_stimulus', 'object', 'obj:activity', 'стимул'),
  ('proc:emotion_evaluation', 'agent', 'obj:human', 'оценивающий человек'),
  ('proc:emotion_evaluation', 'object', 'obj:evaluation', 'оценка'),
  ('proc:emotion_evaluation', 'medium', 'obj:activity', 'оцениваемый стимул'),
  ('proc:emotion_formation', 'agent', 'obj:human', 'переживающий человек'),
  ('proc:emotion_formation', 'object', 'obj:emotion', 'возникающая эмоция'),
  ('proc:emotion_formation', 'medium', 'obj:activity', 'стимул'),
  ('proc:emotion_formation', 'tool', 'obj:evaluation', 'оценка стимула'),
  ('proc:emotion_action', 'agent', 'obj:human', 'действующий человек'),
  ('proc:emotion_action', 'object', 'obj:activity', 'действие'),
  ('proc:emotion_action', 'medium', 'obj:emotion', 'направляющая эмоция'),
  ('proc:emotion_decay', 'agent', 'obj:human', 'переживающий человек'),
  ('proc:emotion_decay', 'object', 'obj:emotion', 'угасающая эмоция');

-- Интенсивность и скорость здесь не свойства мира с придуманными числами: сцена задаёт их явно.
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:emotion_formation', 1, 'object.q', 'object.q + medium.salience * tool.weight * dt', '', 'интенсивность переживания накапливается под действием значимости стимула и его оценки; количественные входы задаются сценой'),
  ('proc:emotion_decay', 1, 'object.q', 'max(0, object.q - object.rate * object.q * dt)', '', 'убыль пропорциональна оставшейся интенсивности; форма затухания — схема proc:a_decay');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:emotion_formation', 1, 'object.q >= object.q_limit', 'object', 'возникла', 'proc:emotion_action', 1, 'эмоция возникла: интенсивность достигла {object.q}'),
  ('proc:emotion_decay', 1, 'object.q <= object.q_limit', 'object', 'угасла', '', 1, 'эмоция угасла: интенсивность уменьшилась до {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:emotion_process', 'is_a', 'proc:a_interaction', 'эмоция возникает во взаимодействии человека с событием или предметом', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_stimulus', 'is_a', 'proc:a_change', 'стимул меняет состояние и направленность психики', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_evaluation', 'is_a', 'proc:a_transformation', 'воспринятое событие превращается в субъективно значимую оценку', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'is_a', 'proc:a_accumulation', 'эмоциональная интенсивность накапливается до возникновения переживания', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'is_a', 'proc:a_threshold', 'переживание считается возникшим после достижения заданного порога интенсивности', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_action', 'is_a', 'proc:a_transformation', 'переживание преобразуется в направленное действие или выбор', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_decay', 'is_a', 'proc:a_decay', 'интенсивность переживания убывает пропорционально оставшейся', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_decay', 'opposite', 'proc:emotion_formation', 'угасание направлено противоположно возникновению и нарастанию эмоции', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_stimulus', 'part_of', 'proc:emotion_process', 'стимул — первая стадия эмоционального процесса', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_evaluation', 'part_of', 'proc:emotion_process', 'оценка — стадия после восприятия стимула', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'part_of', 'proc:emotion_process', 'возникновение — стадия эмоционального процесса', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_action', 'part_of', 'proc:emotion_process', 'действие — стадия после переживания', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_stimulus', 'causes', 'proc:emotion_evaluation', 'стимул запускает его оценку', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_evaluation', 'causes', 'proc:emotion_formation', 'значимая оценка ведёт к возникновению эмоции', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'causes', 'proc:emotion_action', 'возникшая эмоция может направить действие', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_action', 'enables', 'proc:emotion_decay', 'завершение действия и изменение ситуации может дать эмоции угаснуть', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_process', 'concept', 'obj:emotion', 'процесс назван понятием эмоции', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'concept', 'obj:emotion', 'возникающее переживание относится к эмоции', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'concept', 'obj:fear', 'частный исход: страх', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'concept', 'obj:joy', 'частный исход: радость', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'concept', 'obj:anger', 'частный исход: гнев', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'concept', 'obj:sadness', 'частный исход: грусть', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_decay', 'concept', 'obj:emotion', 'угасает эмоция как переживание внутреннего мира', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'event', 'ev:feelings_appear', 'событие появления чувств', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'event', 'ev:fear_appears', 'пример появления страха', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'event', 'ev:joy_appears', 'пример появления радости', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'event', 'ev:sadness_appears', 'пример появления грусти', 'world:dynamics/dk3mind/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:emotion_formation', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'proc:a_accumulation', 'object.inflow', 'medium.salience', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_formation', 'proc:a_threshold', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_decay', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/dk3mind/10'),
  ('proc:emotion_decay', 'proc:a_decay', 'object.rate', 'object.rate', 'world:dynamics/dk3mind/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:emotion', 'не возникшая', 'возникшая', 'proc:emotion_formation', 'интенсивность переживания достигла порога возникновения', 'self.q >= self.q_limit', 1, 'world:dynamics/dk3mind/10'),
  ('obj:emotion', 'возникшая', 'угасшая', 'proc:emotion_decay', 'интенсивность переживания уменьшилась до порога угасания', 'self.q <= self.q_limit', 1, 'world:dynamics/dk3mind/10');
