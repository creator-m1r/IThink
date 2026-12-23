-- Динамика изделия: жизненный цикл от изготовления до утилизации.
-- Численные параметры изделия не заданы: ресурс и расход передаются сценой.
-- Метка строк: source = 'world:dynamics/dtech/30'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dtech/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dtech/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dtech/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dtech/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dtech/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dtech/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dtech/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dtech/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:product_lifecycle', 'proc:product_manufacture', 'proc:product_use',
  'proc:product_depletion', 'proc:product_failure', 'proc:product_repair',
  'proc:product_disposal', 'proc:product_maintenance', 'proc:tire_wear',
  'proc:brake_pad_wear', 'proc:shoe_wear', 'proc:battery_depletion'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:product_depletion', 'proc:tire_wear', 'proc:brake_pad_wear',
  'proc:shoe_wear', 'proc:battery_depletion'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:product_depletion', 'proc:tire_wear', 'proc:brake_pad_wear',
  'proc:shoe_wear', 'proc:battery_depletion'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:product', 'object', 'изделие', '', '', 'n', 'kb', 'world:dynamics/dtech/30', 'kb', 'изделие — предмет, изготовленный человеком для определённого применения');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:product', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:dynamics/dtech/30', 'kb'),
  ('obj:tire', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dynamics/dtech/30', 'kb'),
  ('obj:brake_pad', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dynamics/dtech/30', 'kb'),
  ('obj:battery', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:dynamics/dtech/30', 'kb');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dtech30_depletion', 'убыль запаса', 'q = max(0, q - outflow*dt)', 'запас уменьшается на расход за время и не становится отрицательным; уравнение баланса величины', 'world:dynamics/dtech/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dtech30_depletion', 1, 'obj:quantity', 'q', '', 'world:dynamics/dtech/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:product_lifecycle', 'жизненный цикл изделия', 'life', 'изделие проходит изготовление, использование, износ, отказ, ремонт и утилизацию', 'world:dynamics/dtech/30'),
  ('proc:product_manufacture', 'изготовление изделия', 'life', 'материалы и детали превращаются в готовое изделие', 'world:dynamics/dtech/30'),
  ('proc:product_use', 'использование изделия', 'life', 'изделие выполняет назначение и подвергается рабочему воздействию', 'world:dynamics/dtech/30'),
  ('proc:product_depletion', 'износ изделия', 'load', 'ресурс изделия убывает при использовании до исчерпания', 'world:dynamics/dtech/30'),
  ('proc:product_failure', 'поломка изделия', 'failure', 'изделие теряет работоспособность после перехода порога износа', 'world:dynamics/dtech/30'),
  ('proc:product_repair', 'ремонт изделия', 'life', 'ремонт восстанавливает работоспособность изделия после поломки', 'world:dynamics/dtech/30'),
  ('proc:product_disposal', 'утилизация изделия', 'life', 'изделие выводится из использования и разделяется для переработки или удаления', 'world:dynamics/dtech/30'),
  ('proc:product_maintenance', 'техническое обслуживание изделия', 'life', 'обслуживание поддерживает работоспособность и предотвращает отказ', 'world:dynamics/dtech/30'),
  ('proc:tire_wear', 'износ шин', 'load', 'рабочий контакт шины с дорогой уменьшает её ресурс', 'world:dynamics/dtech/30'),
  ('proc:brake_pad_wear', 'износ тормозных колодок', 'load', 'трение при торможении уменьшает ресурс тормозной колодки', 'world:dynamics/dtech/30'),
  ('proc:shoe_wear', 'износ обуви', 'load', 'ходьба и контакт с поверхностью уменьшают ресурс обуви', 'world:dynamics/dtech/30'),
  ('proc:battery_depletion', 'разряд батарейки', 'load', 'отдача электрической энергии уменьшает запас батарейки', 'world:dynamics/dtech/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:product_lifecycle', 'object', 'obj:product', 'изделие'),
  ('proc:product_manufacture', 'agent', 'obj:machine', 'производственное оборудование'),
  ('proc:product_manufacture', 'object', 'obj:product', 'изделие'),
  ('proc:product_use', 'agent', 'obj:human', 'пользователь'),
  ('proc:product_use', 'object', 'obj:product', 'изделие'),
  ('proc:product_depletion', 'object', 'obj:product', 'изделие'),
  ('proc:product_failure', 'object', 'obj:product', 'изделие'),
  ('proc:product_repair', 'agent', 'obj:specialist', 'специалист'),
  ('proc:product_repair', 'object', 'obj:product', 'изделие'),
  ('proc:product_disposal', 'agent', 'obj:human', 'утилизатор'),
  ('proc:product_disposal', 'object', 'obj:product', 'изделие'),
  ('proc:product_maintenance', 'agent', 'obj:specialist', 'специалист'),
  ('proc:product_maintenance', 'object', 'obj:product', 'изделие'),
  ('proc:tire_wear', 'object', 'obj:tire', 'шина'),
  ('proc:brake_pad_wear', 'object', 'obj:brake_pad', 'тормозная колодка'),
  ('proc:shoe_wear', 'object', 'obj:shoe', 'обувь'),
  ('proc:battery_depletion', 'object', 'obj:battery', 'батарейка');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:product_depletion', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'ресурс изделия уменьшается на расход за шаг; уравнение баланса, источник: law:dtech30_depletion'),
  ('proc:tire_wear', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'ресурс шины уменьшается на расход за шаг; уравнение баланса, источник: law:dtech30_depletion'),
  ('proc:brake_pad_wear', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'ресурс тормозной колодки уменьшается на расход за шаг; уравнение баланса, источник: law:dtech30_depletion'),
  ('proc:shoe_wear', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'ресурс обуви уменьшается на расход за шаг; уравнение баланса, источник: law:dtech30_depletion'),
  ('proc:battery_depletion', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'заряд батарейки уменьшается на расход за шаг; уравнение баланса, источник: law:dtech30_depletion');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:product_depletion', 1, 'object.q <= 0', 'object', 'ресурс исчерпан', 'proc:product_failure', 1, 'ресурс изделия исчерпан: осталось {object.q}'),
  ('proc:tire_wear', 1, 'object.q <= 0', 'object', 'изношена', '', 1, 'шина изношена: ресурс {object.q}'),
  ('proc:brake_pad_wear', 1, 'object.q <= 0', 'object', 'изношена', '', 1, 'тормозная колодка изношена: ресурс {object.q}'),
  ('proc:shoe_wear', 1, 'object.q <= 0', 'object', 'изношена', '', 1, 'обувь изношена: ресурс {object.q}'),
  ('proc:battery_depletion', 1, 'object.q <= 0', 'object', 'разряжена', '', 1, 'батарейка разряжена: заряд {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:product_lifecycle', 'is_a', 'proc:a_lifecycle', 'изделие проходит последовательные стадии существования', 'world:dynamics/dtech/30'),
  ('proc:product_lifecycle', 'concept', 'obj:product', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_manufacture', 'is_a', 'proc:a_transformation', 'материалы и детали становятся изделием', 'world:dynamics/dtech/30'),
  ('proc:product_manufacture', 'part_of', 'proc:product_lifecycle', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_use', 'is_a', 'proc:a_interaction', 'пользователь взаимодействует с изделием', 'world:dynamics/dtech/30'),
  ('proc:product_use', 'part_of', 'proc:product_lifecycle', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_use', 'causes', 'proc:product_depletion', 'рабочее использование расходует ресурс', 'world:dynamics/dtech/30'),
  ('proc:product_depletion', 'is_a', 'proc:a_depletion', 'ресурс изделия убывает', 'world:dynamics/dtech/30'),
  ('proc:product_depletion', 'part_of', 'proc:product_lifecycle', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_depletion', 'causes', 'proc:product_failure', 'исчерпание ресурса переводит изделие за порог работоспособности', 'world:dynamics/dtech/30'),
  ('proc:product_depletion', 'law', 'law:dtech30_depletion', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_failure', 'is_a', 'proc:a_failure', 'порог износа приводит к потере целостности или работоспособности', 'world:dynamics/dtech/30'),
  ('proc:product_failure', 'part_of', 'proc:product_lifecycle', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_failure', 'enables', 'proc:product_repair', 'поломка создаёт необходимость ремонта', 'world:dynamics/dtech/30'),
  ('proc:product_repair', 'is_a', 'proc:a_transformation', 'неисправное изделие восстанавливается', 'world:dynamics/dtech/30'),
  ('proc:product_repair', 'part_of', 'proc:product_lifecycle', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_repair', 'causes', 'proc:product_disposal', 'после восстановленного использования изделие выводится из цикла и утилизируется', 'world:dynamics/dtech/30'),
  ('proc:product_disposal', 'is_a', 'proc:a_separation', 'изделие разделяется на материалы и части либо удаляется', 'world:dynamics/dtech/30'),
  ('proc:product_disposal', 'part_of', 'proc:product_lifecycle', NULL, 'world:dynamics/dtech/30'),
  ('proc:product_maintenance', 'is_a', 'proc:a_feedback', 'результат осмотра управляет поддержанием работоспособности', 'world:dynamics/dtech/30'),
  ('proc:product_maintenance', 'prevents', 'proc:product_depletion', 'обслуживание замедляет расход ресурса', 'world:dynamics/dtech/30'),
  ('proc:product_maintenance', 'prevents', 'proc:product_failure', 'обслуживание предупреждает отказ', 'world:dynamics/dtech/30'),
  ('proc:tire_wear', 'is_a', 'proc:product_depletion', 'износ шины — частный случай убыли ресурса изделия', 'world:dynamics/dtech/30'),
  ('proc:brake_pad_wear', 'is_a', 'proc:product_depletion', 'износ колодки — частный случай убыли ресурса изделия', 'world:dynamics/dtech/30'),
  ('proc:shoe_wear', 'is_a', 'proc:product_depletion', 'износ обуви — частный случай убыли ресурса изделия', 'world:dynamics/dtech/30'),
  ('proc:battery_depletion', 'is_a', 'proc:product_depletion', 'разряд батарейки — частный случай убыли ресурса изделия', 'world:dynamics/dtech/30'),
  ('proc:product_failure', 'opposite', 'proc:product_repair', 'ремонт восстанавливает состояние после поломки', 'world:dynamics/dtech/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:product_depletion', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dtech/30'),
  ('proc:tire_wear', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dtech/30'),
  ('proc:brake_pad_wear', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dtech/30'),
  ('proc:shoe_wear', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dtech/30'),
  ('proc:battery_depletion', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dtech/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:product', 'новый', 'изношенный', 'proc:product_depletion', 'ресурс изделия исчерпан до порога износа', 'self.q <= self.q_limit', 0, 'world:dynamics/dtech/30'),
  ('obj:product', 'изношенный', 'сломанный', 'proc:product_failure', 'износ перешёл порог работоспособности', 'self.q <= 0', 0, 'world:dynamics/dtech/30'),
  ('obj:product', 'сломанный', 'отремонтированный', 'proc:product_repair', 'специалист восстановил работоспособность изделия', '', 0, 'world:dynamics/dtech/30'),
  ('obj:product', 'отремонтированный', 'используемый', 'proc:product_use', 'отремонтированное изделие снова введено в работу', '', 1, 'world:dynamics/dtech/30'),
  ('obj:product', 'отремонтированный', 'утилизированный', 'proc:product_disposal', 'изделие выведено из использования для утилизации', '', 0, 'world:dynamics/dtech/30'),
  ('obj:tire', 'новая', 'изношенная', 'proc:tire_wear', 'ресурс шины исчерпан', 'self.q <= 0', 0, 'world:dynamics/dtech/30'),
  ('obj:brake_pad', 'новая', 'изношенная', 'proc:brake_pad_wear', 'ресурс тормозной колодки исчерпан', 'self.q <= 0', 0, 'world:dynamics/dtech/30'),
  ('obj:shoe', 'новая', 'изношенная', 'proc:shoe_wear', 'ресурс обуви исчерпан', 'self.q <= 0', 0, 'world:dynamics/dtech/30'),
  ('obj:battery', 'заряженная', 'разряженная', 'proc:battery_depletion', 'заряд батарейки исчерпан', 'self.q <= 0', 1, 'world:dynamics/dtech/30');

-- Суть изделия (руководитель, при слиянии D-295r: world-check — нет сути).
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:product', 1, 'essential', 'is_a', 'obj:artifact', 'изделие — предмет, изготовленный человеком для использования', 'world:dynamics/dtech/30');
