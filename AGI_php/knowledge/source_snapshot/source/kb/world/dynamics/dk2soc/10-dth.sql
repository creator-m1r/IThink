-- Динамика экономики: воспроизводственный цикл, распределение, обмен, потребление,
-- банковский вклад и кредит. Количественные ставки не заданы без отдельного источника.
-- Метка строк: world:dynamics/dk2soc/10.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2soc/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2soc/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2soc/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2soc/10';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2soc/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2soc/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2soc/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2soc/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:economic_cycle', 'proc:distribution', 'proc:consumption',
  'proc:banking', 'proc:credit_lending'
);
DELETE FROM rita_process_rule WHERE process IN ('proc:credit_lending');
DELETE FROM rita_process_trigger WHERE process IN ('proc:credit_lending');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:economic_distribution', 'object', 'распределение', 'экономическое', '', 'n', 'kb', 'world:dynamics/dk2soc/10', 'kb', 'экономическое распределение — направление произведённых благ и доходов между участниками хозяйственной деятельности'),
  ('obj:consumption', 'object', 'потребление', '', '', 'n', 'kb', 'world:dynamics/dk2soc/10', 'kb', 'потребление — использование товаров и услуг для удовлетворения потребностей');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economic_distribution', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk2soc/10', 'kb'),
  ('obj:economic_distribution', 'part_of', 'obj:economy', NULL, 1, 'kb', 'world:dynamics/dk2soc/10', 'kb'),
  ('obj:consumption', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk2soc/10', 'kb'),
  ('obj:consumption', 'part_of', 'obj:economy', NULL, 1, 'kb', 'world:dynamics/dk2soc/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:economic_distribution', 1, 'essential', 'is_a', 'obj:activity', 'экономическое распределение — направление произведённых благ и доходов между участниками хозяйственной деятельности', 'world:dynamics/dk2soc/10'),
  ('obj:consumption', 1, 'essential', 'is_a', 'obj:activity', 'потребление — использование товаров и услуг для удовлетворения потребностей', 'world:dynamics/dk2soc/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:economic_cycle', 'воспроизводственный цикл экономики', 'social', 'производство, распределение, обмен и потребление последовательно связаны и возобновляют хозяйственную деятельность', 'world:dynamics/dk2soc/10'),
  ('proc:distribution', 'распределение', 'social', 'произведённые блага и доходы направляются между участниками экономики', 'world:dynamics/dk2soc/10'),
  ('proc:consumption', 'потребление', 'social', 'люди и организации используют товары и услуги для удовлетворения потребностей', 'world:dynamics/dk2soc/10'),
  ('proc:banking', 'банковская деятельность', 'social', 'банк принимает вклады, проводит платежи и предоставляет кредитные средства', 'world:dynamics/dk2soc/10'),
  ('proc:credit_lending', 'кредитование', 'social', 'кредитор передаёт заёмщику деньги или имущество на условиях возврата по договору', 'world:dynamics/dk2soc/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:economic_cycle', 'object', 'obj:economy', 'экономика'),
  ('proc:distribution', 'agent', 'obj:enterprise', 'распределяющий участник'),
  ('proc:distribution', 'object', 'obj:goods', 'распределяемое благо'),
  ('proc:distribution', 'medium', 'obj:economy', 'экономика'),
  ('proc:consumption', 'agent', 'obj:consumer', 'потребитель'),
  ('proc:consumption', 'object', 'obj:goods', 'товар или услуга'),
  ('proc:consumption', 'medium', 'obj:economy', 'экономика'),
  ('proc:banking', 'agent', 'obj:bank', 'банк'),
  ('proc:banking', 'object', 'obj:money', 'денежные средства'),
  ('proc:banking', 'medium', 'obj:economy', 'экономика'),
  ('proc:credit_lending', 'agent', 'obj:bank', 'кредитор'),
  ('proc:credit_lending', 'object', 'obj:human', 'заёмщик'),
  ('proc:credit_lending', 'medium', 'obj:credit', 'кредит');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:economic_cycle', 'is_a', 'proc:a_cycle', 'стадии возвращаются к производству через спрос и потребление', 'world:dynamics/dk2soc/10'),
  ('proc:economic_cycle', 'concept', 'obj:economy', NULL, 'world:dynamics/dk2soc/10'),
  ('proc:distribution', 'is_a', 'proc:a_transfer', 'блага и доходы переходят между участниками', 'world:dynamics/dk2soc/10'),
  ('proc:distribution', 'concept', 'obj:economic_distribution', NULL, 'world:dynamics/dk2soc/10'),
  ('proc:distribution', 'part_of', 'proc:economic_cycle', 'вторая стадия цикла', 'world:dynamics/dk2soc/10'),
  ('proc:consumption', 'is_a', 'proc:a_depletion', 'запас благ уменьшается при использовании', 'world:dynamics/dk2soc/10'),
  ('proc:consumption', 'concept', 'obj:consumption', NULL, 'world:dynamics/dk2soc/10'),
  ('proc:consumption', 'part_of', 'proc:economic_cycle', 'четвёртая стадия цикла', 'world:dynamics/dk2soc/10'),
  ('proc:banking', 'is_a', 'proc:a_interaction', 'банк взаимодействует с вкладчиками и заёмщиками', 'world:dynamics/dk2soc/10'),
  ('proc:banking', 'concept', 'obj:bank', NULL, 'world:dynamics/dk2soc/10'),
  ('proc:banking', 'enables', 'proc:credit_lending', 'банковская деятельность создаёт условия для кредитования', 'world:dynamics/dk2soc/10'),
  ('proc:credit_lending', 'is_a', 'proc:a_transfer', 'средства переходят от кредитора к заёмщику с обязательством возврата', 'world:dynamics/dk2soc/10'),
  ('proc:credit_lending', 'concept', 'obj:credit', NULL, 'world:dynamics/dk2soc/10'),
  ('proc:credit_lending', 'part_of', 'proc:banking', 'кредитование — банковская операция', 'world:dynamics/dk2soc/10'),
  ('proc:production', 'part_of', 'proc:economic_cycle', 'первая стадия цикла', 'world:dynamics/dk2soc/10'),
  ('proc:production', 'causes', 'proc:distribution', 'произведённые блага становятся предметом распределения', 'world:dynamics/dk2soc/10'),
  ('proc:exchange', 'part_of', 'proc:economic_cycle', 'третья стадия цикла', 'world:dynamics/dk2soc/10'),
  ('proc:exchange', 'causes', 'proc:consumption', 'обмен делает блага доступными потребителю', 'world:dynamics/dk2soc/10'),
  ('proc:consumption', 'enables', 'proc:production', 'потребность в использованных благах поддерживает новое производство', 'world:dynamics/dk2soc/10'),
  ('proc:deposit_compounding', 'part_of', 'proc:banking', 'начисление по вкладу является банковской операцией', 'world:dynamics/dk2soc/10'),
  ('proc:deposit_compounding', 'causes', 'proc:credit_lending', 'средства вкладов могут формировать ресурс банковского кредитования', 'world:dynamics/dk2soc/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:goods', 'произведённые', 'распределённые', 'proc:distribution', 'благо направлено участнику экономики', '', 1, 'world:dynamics/dk2soc/10'),
  ('obj:goods', 'доступные', 'потреблённые', 'proc:consumption', 'товар или услуга использованы потребителем', '', 0, 'world:dynamics/dk2soc/10'),
  ('obj:credit', 'не выданный', 'выданный', 'proc:credit_lending', 'кредитор передал средства заёмщику по договору', '', 1, 'world:dynamics/dk2soc/10');
