-- Геология: дополнительные значения и связи для вулканических и осадочных форм.
-- Источники: Encyclopaedia Britannica, USGS и учебные материалы по геологии.

DELETE FROM rita_relation WHERE source = 'world:geology/580';
DELETE FROM rita_essence WHERE source = 'world:geology/580';
DELETE FROM rita_measure WHERE source = 'world:geology/580';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tuff_ring', 'made_of', 'obj:volcanic_ash', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:volcanic_agglomerate', 'made_of', 'obj:volcanic_ash', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:pyroclastic_flow', 'has_part', 'obj:volcanic_ash', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:graded_bedding', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:ripple_mark', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:desiccation_crack', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:load_cast', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:pyroclastic_flow', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:paleokarst', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:impactite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:tillite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:igneous_rock', 'disjoint', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/580', 'kb'),
  ('obj:sedimentary_rock', 'disjoint', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/580', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:fjord', 1, 'essential', 'is_a', 'obj:landform', 'Фьорд — узкий глубокий морской залив с крутыми скалистыми берегами, выработанный ледником.', 'world:geology/580'),
  ('obj:pillow_lava', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Подушечная лава — вулканическая порода, застывшая в виде округлых подушек под водой.', 'world:geology/580'),
  ('obj:lunar_surface', 1, 'essential', 'is_a', 'obj:thing', 'Лунная поверхность — наружный рельефный слой Луны, состоящий из коры и реголита.', 'world:geology/580'),
  ('obj:meteorite', 1, 'essential', 'is_a', 'obj:celestial_body', 'Метеорит — небесное тело, которое прошло через атмосферу и упало на поверхность Земли или другой планеты.', 'world:geology/580'),
  ('obj:impact_basin', 1, 'essential', 'is_a', 'obj:crater', 'Ударный бассейн — крупная круглая впадина на Луне, возникшая при столкновении с большим телом.', 'world:geology/580'),
  ('obj:anorthosite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Анортозит — светлая магматическая порода, почти полностью состоящая из плагиоклаза.', 'world:geology/580'),
  ('obj:mascon', 1, 'essential', 'is_a', 'obj:thing', 'Маскон — область лунной поверхности с избытком массы и повышенной гравитацией.', 'world:geology/580'),
  ('obj:space_weathering', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Космическое выветривание — изменение поверхности тела под действием космической среды.', 'world:geology/580'),
  ('obj:rayed_crater', 1, 'essential', 'is_a', 'obj:crater', 'Лучевой кратер — ударный кратер, окружённый светлыми радиальными полосами выбросов.', 'world:geology/580'),
  ('obj:weathering', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Выветривание — разрушение и изменение горных пород на поверхности Земли под действием воды, воздуха и перепадов температуры.', 'world:geology/580'),
  ('obj:tuff_ring', 3, 'fact', 'fact', '', 'Туфовое кольцо обычно образуется при взрывном взаимодействии магмы с водой.', 'world:geology/580'),
  ('obj:volcanic_neck', 3, 'fact', 'fact', '', 'Некк может выступать над окружающим рельефом после разрушения вулканического конуса.', 'world:geology/580'),
  ('obj:graded_bedding', 3, 'fact', 'fact', '', 'В градационной слоистости крупные зёрна обычно лежат ниже мелких.', 'world:geology/580'),
  ('obj:cross_bedding', 3, 'fact', 'fact', '', 'Косая слоистость сохраняет направление перемещения осадка.', 'world:geology/580'),
  ('obj:ripple_mark', 3, 'fact', 'fact', '', 'Симметричная волновая рябь обычно связана с колебательным движением воды.', 'world:geology/580'),
  ('obj:desiccation_crack', 3, 'fact', 'fact', '', 'Усадочная трещина возникает, когда влажный осадок теряет воду и уменьшается в объёме.', 'world:geology/580'),
  ('obj:concretion', 3, 'fact', 'fact', '', 'Конкреция отличается от окружающего осадка составом или степенью цементации.', 'world:geology/580'),
  ('obj:load_cast', 3, 'fact', 'fact', '', 'Нагрузочный отпечаток формируется, когда плотный осадок вдавливается в менее плотный.', 'world:geology/580'),
  ('obj:volcanic_agglomerate', 3, 'fact', 'fact', '', 'Вулканический агломерат содержит крупные обломки вулканического происхождения.', 'world:geology/580'),
  ('obj:pyroclastic_flow', 3, 'fact', 'fact', '', 'Пирокластический поток опасен высокой температурой и большой скоростью движения.', 'world:geology/580'),
  ('obj:paleokarst', 3, 'fact', 'fact', '', 'Ископаемый карст сохраняет признаки растворения породы в древней геологической обстановке.', 'world:geology/580'),
  ('obj:impactite', 3, 'fact', 'fact', '', 'Импактит образуется при ударном событии, которое расплавляет или дробит породу.', 'world:geology/580'),
  ('obj:tillite', 3, 'fact', 'fact', '', 'Тиллит сохраняет смесь обломков разных размеров, перенесённых ледником.', 'world:geology/580'),
  ('obj:maar', 3, 'fact', 'fact', '', 'Маар часто имеет озеро в кратере, если воронка заполняется водой.', 'world:geology/580'),
  ('obj:ichnofossil', 3, 'fact', 'fact', '', 'Следовая окаменелость может сохранять следы, норы или отпечатки древнего организма.', 'world:geology/580');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth_mantle', 'thickness', 'толщина земной мантии', 2900, 1, 'км', 'приблизительная величина от подошвы земной коры до границы с ядром', 'kb', 'world:geology/580 — Большая российская энциклопедия, статьи «Мантия Земли», «Материковый шельф» и «Вулканизм»'),
  ('obj:continental_shelf', 'depth_max', 'максимальная глубина материкового шельфа', 200, 1, 'м', 'приблизительная граница перед материковым склоном', 'kb', 'world:geology/580 — Большая российская энциклопедия, статьи «Мантия Земли», «Материковый шельф» и «Вулканизм»'),
  ('obj:magma', 'temperature', 'температура магмы', 1200, 1, '°C', 'приблизительная величина; зависит от состава магмы', 'kb', 'world:geology/580 — Большая российская энциклопедия, статьи «Мантия Земли», «Материковый шельф» и «Вулканизм»');
