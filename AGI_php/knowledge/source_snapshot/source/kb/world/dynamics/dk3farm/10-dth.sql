-- Динамика растениеводства: подготовка поля, посев, уход за посевами,
-- рост и созревание урожая, уборка. Количественные нормы не записаны:
-- они зависят от культуры, почвы, климата и технологии.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3farm/10';
DELETE FROM rita_process_role WHERE process IN (
  'proc:crop_farming_process', 'proc:plowing', 'proc:sowing', 'proc:irrigation',
  'proc:fertilizing', 'proc:yield_growth', 'proc:crop_ripening', 'proc:harvesting'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:crop_farming_process', 'proc:plowing', 'proc:sowing', 'proc:irrigation',
  'proc:fertilizing', 'proc:yield_growth', 'proc:crop_ripening', 'proc:harvesting'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:crop_farming_process', 'proc:plowing', 'proc:sowing', 'proc:irrigation',
  'proc:fertilizing', 'proc:yield_growth', 'proc:crop_ripening', 'proc:harvesting'
);
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3farm/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3farm/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3farm/10';

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:crop_farming_process', 'цикл растениеводства', 'life',
   'управляемая последовательность выращивания сельскохозяйственной культуры от подготовки поля и посева до созревания и уборки',
   'world:dynamics/dk3farm/10'),
  ('proc:plowing', 'вспашка', 'life',
   'плуг обрабатывает почву поля и подготавливает её к посеву',
   'world:dynamics/dk3farm/10'),
  ('proc:sowing', 'посев', 'life',
   'семена размещаются в подготовленной почве поля для получения всходов',
   'world:dynamics/dk3farm/10'),
  ('proc:irrigation', 'полив посевов', 'life',
   'вода подаётся к почве или растениям посева, когда естественной влаги недостаточно',
   'world:dynamics/dk3farm/10'),
  ('proc:fertilizing', 'удобрение посевов', 'life',
   'удобрение вносится в почву или к растениям и делает питательные вещества доступными культуре',
   'world:dynamics/dk3farm/10'),
  ('proc:yield_growth', 'рост урожая', 'life',
   'растительная масса и будущая продукция посева увеличиваются за счёт роста растений и доступных веществ',
   'world:dynamics/dk3farm/10'),
  ('proc:crop_ripening', 'созревание урожая', 'life',
   'растение и его продукция переходят к зрелому состоянию, пригодному для уборки',
   'world:dynamics/dk3farm/10'),
  ('proc:harvesting', 'уборка урожая', 'life',
   'созревшая продукция отделяется от растений, собирается с поля и становится урожаем',
   'world:dynamics/dk3farm/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:crop_farming_process', 'object', 'obj:crop_farming', 'растениеводство'),
  ('proc:crop_farming_process', 'medium', 'obj:field', 'поле'),
  ('proc:plowing', 'agent', 'obj:tractor', 'трактор'),
  ('proc:plowing', 'object', 'obj:soil', 'почва'),
  ('proc:plowing', 'tool', 'obj:plough', 'плуг'),
  ('proc:plowing', 'medium', 'obj:field', 'поле'),
  ('proc:sowing', 'agent', 'obj:seeder', 'сеялка'),
  ('proc:sowing', 'object', 'obj:seed', 'семена'),
  ('proc:sowing', 'medium', 'obj:field', 'поле'),
  ('proc:irrigation', 'agent', 'obj:irrigation', 'орошение'),
  ('proc:irrigation', 'object', 'obj:soil', 'почва'),
  ('proc:irrigation', 'tool', 'obj:water', 'вода'),
  ('proc:irrigation', 'medium', 'obj:field', 'поле'),
  ('proc:fertilizing', 'agent', 'obj:fertilization', 'внесение удобрения'),
  ('proc:fertilizing', 'object', 'obj:soil', 'почва'),
  ('proc:fertilizing', 'tool', 'obj:fertilizer', 'удобрение'),
  ('proc:fertilizing', 'medium', 'obj:field', 'поле'),
  ('proc:yield_growth', 'agent', 'obj:plant', 'культурное растение'),
  ('proc:yield_growth', 'object', 'obj:harvest', 'урожай'),
  ('proc:yield_growth', 'medium', 'obj:field', 'поле'),
  ('proc:crop_ripening', 'object', 'obj:plant', 'растение'),
  ('proc:crop_ripening', 'medium', 'obj:field', 'поле'),
  ('proc:harvesting', 'agent', 'obj:harvesting', 'уборка'),
  ('proc:harvesting', 'object', 'obj:harvest', 'урожай'),
  ('proc:harvesting', 'medium', 'obj:field', 'поле');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:crop_farming_process', 'is_a', 'proc:a_lifecycle', 'стадии выращивания идут в установленном порядке от подготовки до уборки', 'world:dynamics/dk3farm/10'),
  ('proc:crop_farming_process', 'concept', 'obj:crop_farming', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:plowing', 'is_a', 'proc:a_change', 'обработка меняет состояние почвы', 'world:dynamics/dk3farm/10'),
  ('proc:plowing', 'concept', 'obj:plowing', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:plowing', 'part_of', 'proc:crop_farming_process', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:plowing', 'causes', 'proc:sowing', 'подготовленная почва позволяет разместить семена', 'world:dynamics/dk3farm/10'),
  ('proc:sowing', 'is_a', 'proc:a_combination', 'семена соединяются с подготовленной почвой', 'world:dynamics/dk3farm/10'),
  ('proc:sowing', 'concept', 'obj:sowing', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:sowing', 'part_of', 'proc:crop_farming_process', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:sowing', 'causes', 'proc:plant_germination', 'посеянное семя получает возможность прорасти', 'world:dynamics/dk3farm/10'),
  ('proc:irrigation', 'is_a', 'proc:a_transfer', 'вода переносится к почве и растениям', 'world:dynamics/dk3farm/10'),
  ('proc:irrigation', 'concept', 'obj:irrigation', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:irrigation', 'part_of', 'proc:crop_farming_process', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:irrigation', 'enables', 'proc:plant_germination', 'влага является условием прорастания', 'world:dynamics/dk3farm/10'),
  ('proc:irrigation', 'enables', 'proc:yield_growth', 'вода поддерживает рост культуры', 'world:dynamics/dk3farm/10'),
  ('proc:fertilizing', 'is_a', 'proc:a_transfer', 'питательные вещества переходят в почву и к растениям', 'world:dynamics/dk3farm/10'),
  ('proc:fertilizing', 'concept', 'obj:fertilization', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:fertilizing', 'part_of', 'proc:crop_farming_process', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:fertilizing', 'enables', 'proc:yield_growth', 'доступные питательные вещества поддерживают рост культуры', 'world:dynamics/dk3farm/10'),
  ('proc:yield_growth', 'is_a', 'proc:a_growth', 'урожай увеличивается вместе с ростом культуры', 'world:dynamics/dk3farm/10'),
  ('proc:yield_growth', 'part_of', 'proc:crop_farming_process', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:yield_growth', 'concept', 'obj:crop_yield', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:yield_growth', 'causes', 'proc:crop_ripening', 'дальнейшее развитие культуры приводит к зрелости', 'world:dynamics/dk3farm/10'),
  ('proc:crop_ripening', 'is_a', 'proc:a_change', 'растение и продукция меняют состояние до зрелого', 'world:dynamics/dk3farm/10'),
  ('proc:crop_ripening', 'part_of', 'proc:crop_farming_process', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:crop_ripening', 'causes', 'proc:harvesting', 'созревшая продукция становится пригодной для уборки', 'world:dynamics/dk3farm/10'),
  ('proc:harvesting', 'is_a', 'proc:a_separation', 'урожай отделяется от растений и поля', 'world:dynamics/dk3farm/10'),
  ('proc:harvesting', 'concept', 'obj:harvesting', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:harvesting', 'part_of', 'proc:crop_farming_process', NULL, 'world:dynamics/dk3farm/10'),
  ('proc:harvesting', 'enables', 'proc:plant_lifecycle', 'уборка завершает производственный цикл и оставляет материал для следующего цикла', 'world:dynamics/dk3farm/10'),
  ('proc:plant_germination', 'part_of', 'proc:crop_farming_process', 'прорастание является стадией цикла растениеводства', 'world:dynamics/dk3farm/10'),
  ('proc:plant_growth', 'part_of', 'proc:crop_farming_process', 'рост растения является стадией цикла растениеводства', 'world:dynamics/dk3farm/10'),
  ('proc:growth', 'enables', 'proc:yield_growth', 'рост растения создаёт растительную массу урожая', 'world:dynamics/dk3farm/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:crop_farming_process', 'proc:a_lifecycle', 'object.q', 'medium.q', 'world:dynamics/dk3farm/10'),
  ('proc:plowing', 'proc:a_change', 'object.q', 'object.q', 'world:dynamics/dk3farm/10'),
  ('proc:sowing', 'proc:a_combination', 'object.q', 'object.q', 'world:dynamics/dk3farm/10'),
  ('proc:irrigation', 'proc:a_transfer', 'object.q', 'tool.q', 'world:dynamics/dk3farm/10'),
  ('proc:fertilizing', 'proc:a_transfer', 'object.q', 'tool.q', 'world:dynamics/dk3farm/10'),
  ('proc:yield_growth', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dk3farm/10'),
  ('proc:crop_ripening', 'proc:a_change', 'object.q', 'object.q', 'world:dynamics/dk3farm/10'),
  ('proc:harvesting', 'proc:a_separation', 'object.q', 'object.q', 'world:dynamics/dk3farm/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:soil', 'необработанная', 'вспаханная', 'proc:plowing', 'почва обработана плугом на поле', '', 0, 'world:dynamics/dk3farm/10'),
  ('obj:seed', 'вне почвы', 'посеянное', 'proc:sowing', 'семя размещено в подготовленной почве', '', 0, 'world:dynamics/dk3farm/10'),
  ('obj:soil', 'сухая', 'увлажнённая', 'proc:irrigation', 'вода подана к почве посева', '', 1, 'world:dynamics/dk3farm/10'),
  ('obj:soil', 'бедная доступными веществами', 'обогащённая доступными веществами', 'proc:fertilizing', 'удобрение внесено в почву', '', 1, 'world:dynamics/dk3farm/10'),
  ('obj:harvest', 'формирующийся', 'растущий', 'proc:yield_growth', 'растение получает условия для увеличения продукции', '', 0, 'world:dynamics/dk3farm/10'),
  ('obj:plant', 'растущее', 'созревшее', 'proc:crop_ripening', 'культура достигла зрелого состояния', '', 0, 'world:dynamics/dk3farm/10'),
  ('obj:harvest', 'на поле', 'собранный', 'proc:harvesting', 'созревшая продукция отделена от растений и собрана', '', 0, 'world:dynamics/dk3farm/10');
