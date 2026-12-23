-- Экология, задача 2: популяционные показатели, процессы экосистем и методы экологического исследования.
-- Метка строк — source = 'world:ecology/70'.
-- Источники: Большая российская энциклопедия, статьи «Популяция», «Эвтрофикация»,
-- «Биоиндикация», «Мониторинг окружающей среды», «Экологическая ниша»;
-- учебник биологии для 9 класса, разделы о популяциях, экосистемах и охране природы.

DELETE FROM rita_concept WHERE source = 'world:ecology/70';
DELETE FROM rita_relation WHERE source = 'world:ecology/70';
DELETE FROM rita_essence WHERE source = 'world:ecology/70';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ecological_population', 'object', 'популяция', 'экологический', '', 'f', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:population_density', 'object', 'плотность', 'популяционный', '', 'f', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:carrying_capacity', 'object', 'ёмкость', 'экологический', 'среда:gen_sg', 'f', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:species_richness', 'object', 'богатство', '', 'вид:gen_pl', 'n', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:keystone_species', 'object', 'вид', 'ключевой', '', 'm', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:habitat_fragmentation', 'object', 'фрагментация', '', 'местообитание:gen_sg', 'f', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:eutrophication', 'object', 'эвтрофикация', '', '', 'f', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:bioaccumulation', 'object', 'биоаккумулирование', '', '', 'n', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:ecological_monitoring', 'object', 'мониторинг', 'экологический', '', 'm', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:bioindication', 'object', 'биоиндикация', '', '', 'f', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:ecological_forecast', 'object', 'прогноз', 'экологический', '', 'm', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:ecological_restoration', 'object', 'восстановление', 'экологический', '', 'n', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:carbon_footprint', 'object', 'след', 'углеродный', '', 'm', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:environmental_impact', 'object', 'воздействие', 'антропогенный', '', 'n', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:ecological_model', 'object', 'модель', 'экологический', '', 'f', 'kb', 'world:ecology/70', 'kb', NULL),
  ('obj:ecological_indicator', 'object', 'показатель', 'экологический', '', 'm', 'kb', 'world:ecology/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecological_population', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:population_density', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:carrying_capacity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:species_richness', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:keystone_species', 'is_a', 'obj:species', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:habitat_fragmentation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:eutrophication', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:bioaccumulation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_monitoring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:bioindication', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_forecast', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_restoration', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:carbon_footprint', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:environmental_impact', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_model', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_indicator', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecosystem', 'has_part', 'obj:ecological_population', NULL, 3, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:population_density', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:carrying_capacity', NULL, 2, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_monitoring', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:bioindication', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_model', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_restoration', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_restoration', 'has_part', 'obj:reforestation', 1, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_monitoring', 'has_part', 'obj:ecological_indicator', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:ecological_indicator', 'part_of', 'obj:ecological_monitoring', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:environmental_impact', 'part_of', 'obj:ecology', NULL, 1, 'kb', 'world:ecology/70', 'kb'),
  ('obj:carbon_footprint', 'part_of', 'obj:environmental_impact', NULL, 1, 'kb', 'world:ecology/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ecological_population', 1, 'essential', 'is_a', 'obj:nat_community', 'экологическая популяция — совокупность особей одного вида, живущих на одной территории и свободно скрещивающихся между собой', 'world:ecology/70'),
  ('obj:ecological_population', 2, 'fact', 'fact', '', 'Популяция имеет численность, плотность, возрастной и половой состав.', 'world:ecology/70'),
  ('obj:population_density', 1, 'essential', 'is_a', 'obj:feature', 'популяционная плотность — число особей популяции, приходящееся на единицу площади или объёма', 'world:ecology/70'),
  ('obj:population_density', 2, 'fact', 'fact', '', 'Плотность популяции меняется из-за рождаемости, смертности и перемещений особей.', 'world:ecology/70'),
  ('obj:carrying_capacity', 1, 'essential', 'is_a', 'obj:feature', 'экологическая ёмкость среды — наибольшая численность популяции, которую среда может длительно поддерживать', 'world:ecology/70'),
  ('obj:carrying_capacity', 2, 'fact', 'fact', '', 'Ёмкость среды зависит от доступных пищи, воды, убежищ и других ресурсов.', 'world:ecology/70'),
  ('obj:species_richness', 1, 'essential', 'is_a', 'obj:feature', 'богатство видов — число видов, представленных в данном сообществе или на данной территории', 'world:ecology/70'),
  ('obj:species_richness', 2, 'fact', 'fact', '', 'Видовое богатство является одной из характеристик биоразнообразия.', 'world:ecology/70'),
  ('obj:keystone_species', 1, 'essential', 'is_a', 'obj:species', 'ключевой вид — вид, влияние которого на сообщество намного больше, чем можно ожидать по его численности', 'world:ecology/70'),
  ('obj:keystone_species', 2, 'fact', 'fact', '', 'Исчезновение ключевого вида может заметно изменить структуру сообщества.', 'world:ecology/70'),
  ('obj:habitat_fragmentation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'фрагментация местообитания — разделение прежде связного местообитания на изолированные участки', 'world:ecology/70'),
  ('obj:habitat_fragmentation', 2, 'fact', 'fact', '', 'Дороги и вырубки могут разделять местообитания и затруднять перемещение животных.', 'world:ecology/70'),
  ('obj:eutrophication', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'эвтрофикация — обогащение водоёма питательными веществами, вызывающее усиленный рост водорослей и растений', 'world:ecology/70'),
  ('obj:eutrophication', 2, 'fact', 'fact', '', 'Сильная эвтрофикация может уменьшать содержание кислорода в воде при разложении органических остатков.', 'world:ecology/70'),
  ('obj:bioaccumulation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'биоаккумулирование — накопление вещества в организме, когда его поступление превышает выведение', 'world:ecology/70'),
  ('obj:bioaccumulation', 2, 'fact', 'fact', '', 'Биоаккумулирование особенно возможно для стойких веществ, которые медленно выводятся из организма.', 'world:ecology/70'),
  ('obj:ecological_monitoring', 1, 'essential', 'is_a', 'obj:activity', 'экологический мониторинг — регулярные наблюдения за состоянием окружающей среды и изменениями живых систем', 'world:ecology/70'),
  ('obj:ecological_monitoring', 2, 'fact', 'fact', '', 'Мониторинг помогает обнаруживать загрязнение и оценивать последствия природных и человеческих воздействий.', 'world:ecology/70'),
  ('obj:bioindication', 1, 'essential', 'is_a', 'obj:activity', 'биоиндикация — оценка состояния среды по присутствию, численности или состоянию организмов-индикаторов', 'world:ecology/70'),
  ('obj:bioindication', 2, 'fact', 'fact', '', 'Лишайники используют как индикаторы загрязнения воздуха.', 'world:ecology/70'),
  ('obj:ecological_forecast', 1, 'essential', 'is_a', 'obj:notion', 'экологический прогноз — научно обоснованное предположение о будущих изменениях экосистемы или среды', 'world:ecology/70'),
  ('obj:ecological_forecast', 2, 'fact', 'fact', '', 'Для прогноза используют наблюдения, измерения и сведения о причинах изменений.', 'world:ecology/70'),
  ('obj:ecological_restoration', 1, 'essential', 'is_a', 'obj:activity', 'экологическое восстановление — возвращение нарушенной экосистеме её структуры и функций', 'world:ecology/70'),
  ('obj:ecological_restoration', 2, 'fact', 'fact', '', 'Восстановление может включать удаление загрязнения, восстановление водного режима и посадку местных растений.', 'world:ecology/70'),
  ('obj:carbon_footprint', 1, 'essential', 'is_a', 'obj:feature', 'углеродный след — совокупность выбросов парниковых газов, связанных с деятельностью человека или созданием продукта', 'world:ecology/70'),
  ('obj:carbon_footprint', 2, 'fact', 'fact', '', 'Углеродный след учитывает выбросы на разных этапах производства, использования и утилизации продукта.', 'world:ecology/70'),
  ('obj:environmental_impact', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'антропогенное воздействие — изменение природы, вызванное деятельностью человека', 'world:ecology/70'),
  ('obj:environmental_impact', 2, 'fact', 'fact', '', 'Антропогенное воздействие бывает прямым или опосредованным и может быть как кратковременным, так и длительным.', 'world:ecology/70'),
  ('obj:ecological_model', 1, 'essential', 'is_a', 'obj:notion', 'экологическая модель — упрощённое представление экосистемы, описывающее её элементы и связи между ними', 'world:ecology/70'),
  ('obj:ecological_model', 2, 'fact', 'fact', '', 'Модель помогает исследовать сценарии, которые трудно или невозможно проверить непосредственным опытом.', 'world:ecology/70'),
  ('obj:ecological_indicator', 1, 'essential', 'is_a', 'obj:feature', 'экологический показатель — измеряемый признак, по которому оценивают состояние среды или экосистемы', 'world:ecology/70'),
  ('obj:ecological_indicator', 2, 'fact', 'fact', '', 'К экологическим показателям относятся температура воды, содержание кислорода и видовое богатство.', 'world:ecology/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:ecological_population', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:population_density', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:carrying_capacity', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:species_richness', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:keystone_species', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:habitat_fragmentation', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:eutrophication', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:bioaccumulation', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:ecological_monitoring', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:bioindication', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:ecological_forecast', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:ecological_restoration', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:carbon_footprint', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:environmental_impact', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:ecological_model', 'world:ecology/70'),
  ('dom:science.biology.ecology', 'obj:ecological_indicator', 'world:ecology/70');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('след', 'gen_sg', 'следа', NULL);
