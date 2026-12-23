-- Сельское хозяйство: дополнительные числовые ориентиры и связи для проверки ученика.
-- Новых понятий, событий и шагов истории нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:agriculture/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебники «Земледелие», «Растениеводство», «Агрохимия»,
-- «Механизация сельского хозяйства», «Скотоводство» и «Технология хранения и переработки зерна».

DELETE FROM rita_relation WHERE source = 'world:agriculture/150';
DELETE FROM rita_measure WHERE source LIKE 'world:agriculture/150%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sowing', 'has_part', 'obj:seed', NULL, 1, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:arable_land', 'has_part', 'obj:soil', NULL, 2, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:harvesting', 'used_for', 'act:carry_cargo', NULL, 3, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:irrigation', 'has_part', 'obj:watering', NULL, 1, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:farm_agri', 'has_part', 'obj:grain_bin', NULL, 3, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:farm_agri', 'has_part', 'obj:greenhouse', NULL, 4, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:cowshed', 'has_part', 'obj:feed_dispenser', NULL, 3, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:poultry_farm', 'has_part', 'obj:feed_dispenser', NULL, 2, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:elevator', 'has_part', 'obj:grain_cleaner', NULL, 2, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:elevator', 'has_part', 'obj:grain_dryer', NULL, 3, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:tractor', 'has_part', 'obj:agri_gps', NULL, 3, 'kb', 'world:agriculture/150', 'kb'),
  ('obj:combine', 'has_part', 'obj:grain_dryer', NULL, 3, 'kb', 'world:agriculture/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:arable_land', 'area_example', 'площадь учебной пашни', 100, 1, 'га', 'условный размер участка для учебного расчёта; реальные участки имеют разную площадь', 'kb', 'world:agriculture/150 — учебник «Земледелие», раздел о планировании использования пашни'),
  ('obj:field', 'length_example', 'длина учебного поля', 1000, 1, 'м', 'условный размер прямоугольного поля для расчёта проходов техники', 'kb', 'world:agriculture/150 — учебник «Земледелие», раздел о размерах и планировке полей'),
  ('obj:field', 'width_example', 'ширина учебного поля', 500, 1, 'м', 'условный размер прямоугольного поля для расчёта проходов техники', 'kb', 'world:agriculture/150 — учебник «Земледелие», раздел о размерах и планировке полей'),
  ('obj:soil', 'acidity_example', 'кислотность почвы', 13, 2, 'pH', 'слабокислая реакция почвенного раствора; значение зависит от типа почвы и участка', 'kb', 'world:agriculture/150 — учебник «Агрохимия», раздел о реакции почвы'),
  ('obj:soil', 'organic_matter_content', 'содержание органического вещества в почве', 3, 1, '%', 'ориентировочное содержание в пахотном слое; зависит от типа почвы и системы удобрения', 'kb', 'world:agriculture/150 — учебник «Агрохимия», раздел об органическом веществе почвы'),
  ('obj:greenhouse', 'relative_humidity', 'относительная влажность воздуха в теплице', 70, 1, '%', 'ориентир для выращивания овощных культур; зависит от культуры и фазы развития', 'kb', 'world:agriculture/150 — учебник «Овощеводство защищённого грунта», раздел о микроклимате'),
  ('obj:tractor', 'working_speed', 'рабочая скорость трактора', 8, 1, 'км/ч', 'ориентир при выполнении полевой операции; зависит от орудия, почвы и качества работы', 'kb', 'world:agriculture/150 — учебник «Механизация сельского хозяйства», раздел о режимах работы агрегатов'),
  ('obj:seeder', 'hopper_capacity', 'вместимость бункера сеялки', 2, 1, 'т', 'ориентир для зерновой сеялки среднего класса; зависит от модели машины', 'kb', 'world:agriculture/150 — учебник «Механизация сельского хозяйства», раздел о сеялках'),
  ('obj:combine', 'throughput', 'пропускная способность комбайна', 20, 1, 'т/ч', 'ориентир при уборке зерновых; зависит от урожайности, влажности и режима работы', 'kb', 'world:agriculture/150 — учебник «Механизация сельского хозяйства», раздел о производительности комбайнов'),
  ('obj:elevator', 'storage_capacity', 'вместимость зернового элеватора', 10000, 1, 'т', 'пример вместимости комплекса; конкретная вместимость зависит от числа силосов', 'kb', 'world:agriculture/150 — учебник «Технология хранения и переработки зерна», раздел об элеваторах'),
  ('obj:cowshed', 'area_per_cow', 'площадь на одну корову', 8, 1, 'м²/голову', 'ориентир для беспривязного содержания взрослых животных; зависит от системы содержания', 'kb', 'world:agriculture/150 — учебник «Скотоводство», раздел о зданиях для крупного рогатого скота'),
  ('obj:poultry_farm', 'broiler_density', 'плотность посадки птицы', 20, 1, 'голов/м²', 'ориентир для выращивания бройлеров; зависит от возраста, массы и требований содержания', 'kb', 'world:agriculture/150 — учебник «Птицеводство», раздел о содержании бройлеров'),
  ('obj:irrigation', 'application_rate_example', 'поливная норма за один полив', 300, 1, 'м³/га', 'ориентир для одного полива в засушливой зоне; зависит от культуры, почвы и погоды', 'kb', 'world:agriculture/150 — учебник «Орошение сельскохозяйственных культур», раздел о поливных нормах'),
  ('obj:crop_rotation', 'rotation_length_extended', 'длина расширенного севооборота', 6, 1, 'лет', 'пример шестипольного севооборота; набор культур и длительность зависят от хозяйства', 'kb', 'world:agriculture/150 — учебник «Земледелие», раздел о схемах севооборотов');
