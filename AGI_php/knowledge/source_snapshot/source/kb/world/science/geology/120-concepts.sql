-- Геология: понятия о специалистах, геологических методах, структурах коры и процессах.
-- Метка строк — source = 'world:geology/120'. Источники: Большая российская энциклопедия,
-- статьи «Геологическая карта», «Геологический разрез», «Антиклиналь», «Синклиналь»,
-- «Месторождение», «Аллювиальный конус», «Батолит», «Дайка», «Метаморфизм» и «Орогенез»;
-- школьный учебник географии, разделы «Тектонические структуры» и «Горные породы».

DELETE FROM rita_concept WHERE source = 'world:geology/120';
DELETE FROM rita_relation WHERE source = 'world:geology/120';
DELETE FROM rita_essence WHERE source = 'world:geology/120';
DELETE FROM rita_domain_member WHERE source = 'world:geology/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:geologist', 'object', 'специалист', 'геологический', '', NULL, 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:geological_map', 'object', 'карта', 'геологический', '', 'f', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:geological_section', 'object', 'разрез', 'геологический', '', 'm', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:anticline', 'object', 'складка', 'антиклинальный', '', 'f', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:syncline', 'object', 'складка', 'синклинальный', '', 'f', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:ore_body', 'object', 'тело', 'рудный', '', 'n', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:alluvial_fan', 'object', 'конус', 'аллювиальный', '', 'm', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:drumlin', 'object', 'холм', 'ледниковый', '', 'm', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:volcanic_dome', 'object', 'купол', 'вулканический', '', 'm', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:dike', 'object', 'дайка', '', '', 'f', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:geothermal_gradient', 'object', 'градиент', 'геотермический', '', 'm', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:isostasy', 'object', 'изостазия', '', '', 'f', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:orogeny', 'object', 'орогенез', '', '', 'm', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:metamorphism', 'object', 'метаморфизм', '', '', 'm', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:petrography', 'object', 'петрография', '', '', 'f', 'kb', 'world:geology/120', 'kb', NULL),
  ('obj:geochronology', 'object', 'геохронология', '', '', 'f', 'kb', 'world:geology/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:geologist', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geological_map', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geological_section', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:anticline', 'is_a', 'obj:fold', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:syncline', 'is_a', 'obj:fold', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:ore_body', 'is_a', 'obj:mineral_resources', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:alluvial_fan', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:drumlin', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:volcanic_dome', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:dike', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geothermal_gradient', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:isostasy', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:orogeny', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:metamorphism', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:petrography', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geochronology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geologist', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geological_map', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/120', 'kb'),
  ('obj:geological_section', 'part_of', 'obj:geological_map', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geological_map', 'has_part', 'obj:geological_section', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:ore_body', 'has_part', 'obj:mineral', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:anticline', 'part_of', 'obj:earth_crust', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:syncline', 'part_of', 'obj:earth_crust', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:dike', 'part_of', 'obj:earth_crust', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:petrography', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/120', 'kb'),
  ('obj:geochronology', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:geologist', 1, 'essential', 'is_a', 'obj:specialist', 'геологический специалист — специалист, который изучает состав, строение и историю Земли', 'world:geology/120'),
  ('obj:geological_map', 1, 'essential', 'is_a', 'obj:thing', 'геологическая карта — карта, показывающая распространение горных пород и геологических структур на местности', 'world:geology/120'),
  ('obj:geological_section', 1, 'essential', 'is_a', 'obj:part_notion', 'геологический разрез — изображение строения земной коры в вертикальном сечении', 'world:geology/120'),
  ('obj:anticline', 1, 'essential', 'is_a', 'obj:fold', 'антиклинальная складка — изгиб слоёв горных пород выпуклостью вверх', 'world:geology/120'),
  ('obj:syncline', 1, 'essential', 'is_a', 'obj:fold', 'синклинальная складка — изгиб слоёв горных пород выпуклостью вниз', 'world:geology/120'),
  ('obj:ore_body', 1, 'essential', 'is_a', 'obj:mineral_resources', 'рудное тело — естественная часть месторождения с повышенным содержанием рудных минералов', 'world:geology/120'),
  ('obj:alluvial_fan', 1, 'essential', 'is_a', 'obj:landform', 'аллювиальный конус — веерообразная форма рельефа из наносов, отложенных потоком у выхода из ущелья', 'world:geology/120'),
  ('obj:drumlin', 1, 'essential', 'is_a', 'obj:landform', 'ледниковый холм — вытянутая холмообразная форма рельефа, созданная движением ледника', 'world:geology/120'),
  ('obj:volcanic_dome', 1, 'essential', 'is_a', 'obj:landform', 'вулканический купол — выпуклая форма, возникающая при выдавливании вязкой лавы из вулкана', 'world:geology/120'),
  ('obj:dike', 1, 'essential', 'is_a', 'obj:part_notion', 'дайка — плоское тело магматической породы, заполнившее трещину и пересекающее соседние слои', 'world:geology/120'),
  ('obj:geothermal_gradient', 1, 'essential', 'is_a', 'obj:physical_quantity', 'геотермический градиент — скорость повышения температуры горных пород с глубиной', 'world:geology/120'),
  ('obj:isostasy', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'изостазия — равновесие участков земной коры, при котором их высота зависит от плотности и толщины коры', 'world:geology/120'),
  ('obj:orogeny', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'орогенез — совокупность процессов образования и развития горных сооружений', 'world:geology/120'),
  ('obj:metamorphism', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'метаморфизм — изменение горной породы под действием температуры, давления и химически активных растворов', 'world:geology/120'),
  ('obj:petrography', 1, 'essential', 'is_a', 'obj:science', 'петрография — раздел геологии, изучающий состав, строение и происхождение горных пород', 'world:geology/120'),
  ('obj:geochronology', 1, 'essential', 'is_a', 'obj:science', 'геохронология — раздел геологии, определяющий возраст горных пород и последовательность геологических событий', 'world:geology/120'),
  ('obj:geological_map', 2, 'fact', 'fact', '', 'Геологические карты составляют по наблюдениям, бурению и изучению образцов горных пород.', 'world:geology/120'),
  ('obj:ore_body', 2, 'fact', 'fact', '', 'Рудное тело может иметь форму пласта, жилы или сложного массива.', 'world:geology/120'),
  ('obj:metamorphism', 2, 'fact', 'fact', '', 'При метаморфизме порода обычно остаётся твёрдой и не расплавляется полностью.', 'world:geology/120'),
  ('obj:geochronology', 2, 'fact', 'fact', '', 'Для геохронологии используют относительные признаки слоёв и радиометрические методы.', 'world:geology/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:geologist', 'world:geology/120'),
  ('dom:science.geology', 'obj:geological_map', 'world:geology/120'),
  ('dom:science.geology', 'obj:geological_section', 'world:geology/120'),
  ('dom:science.geology', 'obj:anticline', 'world:geology/120'),
  ('dom:science.geology', 'obj:syncline', 'world:geology/120'),
  ('dom:science.geology', 'obj:ore_body', 'world:geology/120'),
  ('dom:science.geology', 'obj:alluvial_fan', 'world:geology/120'),
  ('dom:science.geology', 'obj:drumlin', 'world:geology/120'),
  ('dom:science.geology', 'obj:volcanic_dome', 'world:geology/120'),
  ('dom:science.geology', 'obj:dike', 'world:geology/120'),
  ('dom:science.geology', 'obj:geothermal_gradient', 'world:geology/120'),
  ('dom:science.geology', 'obj:isostasy', 'world:geology/120'),
  ('dom:science.geology', 'obj:orogeny', 'world:geology/120'),
  ('dom:science.geology', 'obj:metamorphism', 'world:geology/120'),
  ('dom:science.geology', 'obj:petrography', 'world:geology/120'),
  ('dom:science.geology', 'obj:geochronology', 'world:geology/120');
