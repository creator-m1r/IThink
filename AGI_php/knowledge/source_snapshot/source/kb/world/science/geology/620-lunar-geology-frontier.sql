-- Геология Луны: формы рельефа, вещества и процессы, уточняющие картину лунной поверхности.
-- Источник: NASA Lunar Reconnaissance Orbiter, USGS Astrogeology и Encyclopaedia Britannica.

DELETE FROM rita_concept WHERE source = 'world:geology/620';
DELETE FROM rita_relation WHERE source = 'world:geology/620';
DELETE FROM rita_essence WHERE source = 'world:geology/620';
DELETE FROM rita_domain_member WHERE source = 'world:geology/620';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:geology/620';
DELETE FROM rita_lemma_cand WHERE source = 'world:geology/620';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:lunar_mare', 'object', 'море', 'лунный', 'поверхность:gen_sg', 'n', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_dome', 'object', 'купол', 'лунный', 'поверхность:gen_sg', 'm', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_pit', 'object', 'яма', 'лунный', 'поверхность:gen_sg', 'f', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_cold_trap', 'object', 'ловушка', 'лунный холодный', 'поверхность:gen_sg', 'f', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_hydrated_mineral', 'object', 'минерал', 'лунный гидратированный', 'вода:gen_sg', 'm', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_glass', 'object', 'стекло', 'лунный', 'расплав:gen_sg', 'n', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_spherule', 'object', 'сферула', 'лунный', 'стекло:gen_sg', 'f', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_tectonic_fault', 'object', 'разлом', 'лунный тектонический', 'поверхность:gen_sg', 'm', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_rupes', 'object', 'уступ', 'лунный', 'поверхность:gen_sg', 'm', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_melt_pool', 'object', 'линза', 'лунный расплавленный', 'порода:gen_sg', 'f', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_volcanic_vent', 'object', 'канал', 'лунный вулканический', 'магма:gen_sg', 'm', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_impact_glass', 'object', 'стекло', 'лунный ударный', 'метеорит:gen_sg', 'n', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_crustal_magnetism', 'object', 'магнетизм', 'лунный коровый', 'кора:gen_sg', 'm', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_horizon_glow', 'object', 'свечение', 'лунный горизонта', 'пыль:gen_sg', 'n', 'kb', 'world:geology/620', 'kb', NULL),
  ('obj:lunar_lobate_scarp', 'object', 'уступ', 'лунный лопастной', 'поверхность:gen_sg', 'm', 'kb', 'world:geology/620', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_mare', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_dome', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_pit', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_cold_trap', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_hydrated_mineral', 'is_a', 'obj:mineral', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_glass', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_spherule', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_tectonic_fault', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_rupes', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_melt_pool', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_volcanic_vent', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_impact_glass', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_crustal_magnetism', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_horizon_glow', 'is_a', 'obj:light', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_lobate_scarp', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_mare', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_dome', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_pit', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_cold_trap', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_hydrated_mineral', 'part_of', 'obj:regolith', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_impact_glass', 'made_of', 'obj:impact_melt', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_volcanic_vent', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/620', 'kb'),
  ('obj:lunar_lobate_scarp', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/620', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lunar_mare', 1, 'essential', 'is_a', 'obj:landform', 'Лунное море — тёмная равнина, образованная древними потоками базальтовой лавы.', 'world:geology/620'),
  ('obj:lunar_dome', 1, 'essential', 'is_a', 'obj:landform', 'Лунный купол — невысокое округлое возвышение, возникшее над подземным магматическим очагом.', 'world:geology/620'),
  ('obj:lunar_pit', 1, 'essential', 'is_a', 'obj:landform', 'Лунная яма — глубокая впадина или отверстие на поверхности Луны.', 'world:geology/620'),
  ('obj:lunar_cold_trap', 1, 'essential', 'is_a', 'obj:place', 'Лунная холодная ловушка — постоянно затенённый участок, где могут сохраняться летучие вещества.', 'world:geology/620'),
  ('obj:lunar_hydrated_mineral', 1, 'essential', 'is_a', 'obj:mineral', 'Лунный гидратированный минерал — минерал, содержащий воду или гидроксильные группы в своей структуре.', 'world:geology/620'),
  ('obj:lunar_glass', 1, 'essential', 'is_a', 'obj:material', 'Лунное стекло — стекловидное вещество, образованное быстрым охлаждением расплава.', 'world:geology/620'),
  ('obj:lunar_spherule', 1, 'essential', 'is_a', 'obj:material', 'Лунная сферула — округлая стеклянная частица, возникшая из расплава или испарённого вещества.', 'world:geology/620'),
  ('obj:lunar_tectonic_fault', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Лунный тектонический разлом — трещина, вдоль которой смещаются блоки лунной коры.', 'world:geology/620'),
  ('obj:lunar_rupes', 1, 'essential', 'is_a', 'obj:landform', 'Лунный уступ — крутой линейный склон, образующий ступень на поверхности Луны.', 'world:geology/620'),
  ('obj:lunar_melt_pool', 1, 'essential', 'is_a', 'obj:rock', 'Лунная линза расплава — локальное скопление расплавленной породы, застывшее после сильного удара.', 'world:geology/620'),
  ('obj:lunar_volcanic_vent', 1, 'essential', 'is_a', 'obj:part_notion', 'Лунный вулканический канал — проводящий путь, по которому магма поднималась к поверхности Луны.', 'world:geology/620'),
  ('obj:lunar_impact_glass', 1, 'essential', 'is_a', 'obj:material', 'Лунное ударное стекло — стекловидный материал, возникший при ударном плавлении пород.', 'world:geology/620'),
  ('obj:lunar_crustal_magnetism', 1, 'essential', 'is_a', 'obj:physical_quantity', 'Лунный коровый магнетизм — остаточное магнитное поле, связанное с участками лунной коры.', 'world:geology/620'),
  ('obj:lunar_horizon_glow', 1, 'essential', 'is_a', 'obj:light', 'Лунное свечение горизонта — слабое сияние над горизонтом, связанное с электрически поднятой пылью.', 'world:geology/620'),
  ('obj:lunar_lobate_scarp', 1, 'essential', 'is_a', 'obj:landform', 'Лунный лопастной уступ — извилистый обрыв, возникший при сокращении и охлаждении Луны.', 'world:geology/620'),
  ('obj:lunar_mare', 2, 'fact', 'fact', '', 'Лунные моря покрывают значительную часть видимой стороны Луны.', 'world:geology/620'),
  ('obj:lunar_dome', 2, 'fact', 'fact', '', 'Лунные купола обычно имеют пологие склоны и небольшую высоту.', 'world:geology/620'),
  ('obj:lunar_pit', 2, 'fact', 'fact', '', 'Некоторые лунные ямы связаны с обрушившимися лавовыми трубками.', 'world:geology/620'),
  ('obj:lunar_cold_trap', 2, 'fact', 'fact', '', 'В лунных холодных ловушках обнаружены признаки водяного льда.', 'world:geology/620'),
  ('obj:lunar_hydrated_mineral', 2, 'fact', 'fact', '', 'Гидратированные минералы помогают изучать взаимодействие лунного грунта с водой.', 'world:geology/620'),
  ('obj:lunar_glass', 2, 'fact', 'fact', '', 'Лунное стекло сохраняет сведения о составе древних расплавов.', 'world:geology/620'),
  ('obj:lunar_spherule', 2, 'fact', 'fact', '', 'Лунные сферулы встречаются в образцах реголита и ударных выбросах.', 'world:geology/620'),
  ('obj:lunar_tectonic_fault', 2, 'fact', 'fact', '', 'Лунные разломы могут быть связаны с мелкими лунотрясениями.', 'world:geology/620'),
  ('obj:lunar_rupes', 2, 'fact', 'fact', '', 'Лунные уступы образуются при разрыве и смещении коры.', 'world:geology/620'),
  ('obj:lunar_melt_pool', 2, 'fact', 'fact', '', 'Линзы ударного расплава могут застывать внутри крупных кратеров.', 'world:geology/620'),
  ('obj:lunar_volcanic_vent', 2, 'fact', 'fact', '', 'Вулканические каналы Луны связаны с древними излияниями базальтовой лавы.', 'world:geology/620'),
  ('obj:lunar_impact_glass', 2, 'fact', 'fact', '', 'Ударное стекло образуется при очень быстром охлаждении расплавленной породы.', 'world:geology/620'),
  ('obj:lunar_crustal_magnetism', 2, 'fact', 'fact', '', 'Участки корового магнетизма не образуют единого глобального поля Луны.', 'world:geology/620'),
  ('obj:lunar_horizon_glow', 2, 'fact', 'fact', '', 'Свечение горизонта наблюдали вблизи границы дня и ночи.', 'world:geology/620'),
  ('obj:lunar_lobate_scarp', 2, 'fact', 'fact', '', 'Лопастные уступы считают сравнительно молодыми формами лунного рельефа.', 'world:geology/620');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:lunar_mare', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_dome', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_pit', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_cold_trap', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_hydrated_mineral', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_glass', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_spherule', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_tectonic_fault', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_rupes', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_melt_pool', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_volcanic_vent', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_impact_glass', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_crustal_magnetism', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_horizon_glow', 'world:geology/620'),
  ('dom:science.geology', 'obj:lunar_lobate_scarp', 'world:geology/620');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('сферула', 'nom_sg', 'сферула', 'world:geology/620');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('сферула', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:geology/620', 'kb');

-- Уточнённые определения и параметры для вопросов, накопленных в предыдущих дорожках.
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:fossil', 1, 'essential', 'is_a', 'obj:thing', 'Окаменелость — сохранившийся в горной породе остаток или след древнего организма.', 'world:geology/620'),
  ('obj:lunar_surface', 1, 'essential', 'is_a', 'obj:thing', 'Лунная поверхность — наружный рельефный слой Луны, состоящий из коры и реголита.', 'world:geology/620'),
  ('obj:meteorite', 1, 'essential', 'is_a', 'obj:celestial_body', 'Метеорит — небесное тело, которое прошло через атмосферу и упало на поверхность Земли или другой планеты.', 'world:geology/620'),
  ('obj:impact_basin', 1, 'essential', 'is_a', 'obj:crater', 'Ударный бассейн — крупная круглая впадина на Луне, возникшая при столкновении с большим телом.', 'world:geology/620'),
  ('obj:anorthosite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Анортозит — светлая магматическая порода, почти полностью состоящая из плагиоклаза.', 'world:geology/620'),
  ('obj:mascon', 1, 'essential', 'is_a', 'obj:thing', 'Маскон — область лунной поверхности с избытком массы и повышенной гравитацией.', 'world:geology/620'),
  ('obj:space_weathering', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Космическое выветривание — изменение поверхности тела под действием космической среды.', 'world:geology/620'),
  ('obj:rayed_crater', 1, 'essential', 'is_a', 'obj:crater', 'Лучевой кратер — ударный кратер, окружённый светлыми радиальными полосами выбросов.', 'world:geology/620'),
  ('obj:weathering', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Выветривание — разрушение и изменение горных пород на поверхности Земли под действием воды, воздуха и перепадов температуры.', 'world:geology/620');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth_mantle', 'thickness', 'толщина земной мантии', 2900, 1, 'км', 'приблизительная величина от подошвы земной коры до границы с ядром', 'kb', 'world:geology/620 — Большая российская энциклопедия, статья «Мантия Земли»'),
  ('obj:continental_shelf', 'depth_max', 'максимальная глубина материкового шельфа', 200, 1, 'м', 'приблизительная граница перед материковым склоном', 'kb', 'world:geology/620 — Большая российская энциклопедия, статья «Материковый шельф»'),
  ('obj:magma', 'temperature', 'температура магмы', 1200, 1, '°C', 'приблизительная величина; зависит от состава магмы', 'kb', 'world:geology/620 — Большая российская энциклопедия, статья «Вулканизм»');
