-- Геология: дополнительные породы, формы рельефа и методы изучения.
-- Источник: Большая российская энциклопедия, USGS и учебные материалы по геологии.

DELETE FROM rita_concept WHERE source = 'world:geology/440';
DELETE FROM rita_relation WHERE source = 'world:geology/440';
DELETE FROM rita_essence WHERE source = 'world:geology/440';
DELETE FROM rita_domain_member WHERE source = 'world:geology/440';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:geology/440';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ophiolite', 'object', 'офиолит', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:pegmatite', 'object', 'пегматит', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:porphyry', 'object', 'порфир', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:turbidite', 'object', 'осадок', 'подводный', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:laterite', 'object', 'латерит', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:bauxite', 'object', 'боксит', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:kimberlite', 'object', 'кимберлит', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:stromatolite', 'object', 'строматолит', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:laccolith', 'object', 'лакколит', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:horst', 'object', 'горст', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:graben', 'object', 'грабен', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:yardang', 'object', 'ярданг', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:esker', 'object', 'оз', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:paleomagnetism', 'object', 'палеомагнетизм', '', '', 'm', 'kb', 'world:geology/440', 'kb', NULL),
  ('obj:mineralogy', 'object', 'минералогия', '', '', 'f', 'kb', 'world:geology/440', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ophiolite', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:pegmatite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:porphyry', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:turbidite', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:laterite', 'is_a', 'obj:soil', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:bauxite', 'is_a', 'obj:mineral', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:kimberlite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:stromatolite', 'is_a', 'obj:fossil', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:laccolith', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:horst', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:graben', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:yardang', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:esker', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:paleomagnetism', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/440', 'kb'),
  ('obj:mineralogy', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/440', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ophiolite', 1, 'essential', 'is_a', 'obj:rock', 'Офиолит — комплекс пород океанической коры и верхней мантии, оказавшийся на суше.', 'world:geology/440'),
  ('obj:pegmatite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Пегматит — магматическая порода с очень крупными кристаллами.', 'world:geology/440'),
  ('obj:porphyry', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Порфир — магматическая порода с крупными кристаллами в мелкозернистой массе.', 'world:geology/440'),
  ('obj:turbidite', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Подводный осадок — осадочная порода, отложенная подводным мутным потоком; такой осадок называют турбидитом.', 'world:geology/440'),
  ('obj:laterite', 1, 'essential', 'is_a', 'obj:soil', 'Латерит — почва или рыхлая порода, обогащённая железом и алюминием при выветривании во влажном климате.', 'world:geology/440'),
  ('obj:bauxite', 1, 'essential', 'is_a', 'obj:mineral', 'Боксит — алюминиевая руда, образованная главным образом гидроксидами алюминия.', 'world:geology/440'),
  ('obj:kimberlite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Кимберлит — магматическая порода, поднятая из больших глубин по вулканическому каналу.', 'world:geology/440'),
  ('obj:stromatolite', 1, 'essential', 'is_a', 'obj:fossil', 'Строматолит — слоистое образование, созданное жизнедеятельностью микроорганизмов.', 'world:geology/440'),
  ('obj:laccolith', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Лакколит — куполообразное магматическое тело, внедрившееся между слоями пород.', 'world:geology/440'),
  ('obj:horst', 1, 'essential', 'is_a', 'obj:landform', 'Горст — приподнятый блок земной коры между ограничивающими его разломами.', 'world:geology/440'),
  ('obj:graben', 1, 'essential', 'is_a', 'obj:landform', 'Грабен — опущенный блок земной коры между разломами.', 'world:geology/440'),
  ('obj:yardang', 1, 'essential', 'is_a', 'obj:landform', 'Ярданг — вытянутая форма рельефа, выработанная ветровой эрозией.', 'world:geology/440'),
  ('obj:esker', 1, 'essential', 'is_a', 'obj:landform', 'Оз — извилистый гребень песка и гравия, отложенный потоком талой воды внутри ледника.', 'world:geology/440'),
  ('obj:paleomagnetism', 1, 'essential', 'is_a', 'obj:science', 'Палеомагнетизм — изучение древнего магнитного поля Земли по намагниченности пород.', 'world:geology/440'),
  ('obj:mineralogy', 1, 'essential', 'is_a', 'obj:science', 'Минералогия — наука о минералах, их составе, строении, свойствах и происхождении.', 'world:geology/440'),
  ('obj:ophiolite', 2, 'fact', 'fact', '', 'Офиолитовые комплексы помогают изучать строение древней океанической коры.', 'world:geology/440'),
  ('obj:pegmatite', 2, 'fact', 'fact', '', 'В пегматитах встречаются крупные кристаллы кварца, полевого шпата и слюды.', 'world:geology/440'),
  ('obj:porphyry', 2, 'fact', 'fact', '', 'Порфировая структура возникает при неодинаковой скорости охлаждения магмы.', 'world:geology/440'),
  ('obj:turbidite', 2, 'fact', 'fact', '', 'Турбидиты часто образуют повторяющиеся слои на глубоководном дне.', 'world:geology/440'),
  ('obj:laterite', 2, 'fact', 'fact', '', 'Латерит формируется при длительном вымывании растворимых компонентов из почвы.', 'world:geology/440'),
  ('obj:bauxite', 2, 'fact', 'fact', '', 'Бокситы являются главным промышленным источником алюминия.', 'world:geology/440'),
  ('obj:kimberlite', 2, 'fact', 'fact', '', 'Кимберлитовые трубки иногда содержат алмазы, вынесенные с большой глубины.', 'world:geology/440'),
  ('obj:stromatolite', 2, 'fact', 'fact', '', 'Древнейшие строматолиты свидетельствуют о существовании микробной жизни в далёком прошлом.', 'world:geology/440'),
  ('obj:laccolith', 2, 'fact', 'fact', '', 'Лакколит изгибает вышележащие слои пород вверх.', 'world:geology/440'),
  ('obj:horst', 2, 'fact', 'fact', '', 'Горсты и грабены часто образуются в областях растяжения земной коры.', 'world:geology/440'),
  ('obj:graben', 2, 'fact', 'fact', '', 'Грабены могут заполняться осадками и образовывать протяжённые впадины.', 'world:geology/440'),
  ('obj:yardang', 2, 'fact', 'fact', '', 'Ярданги особенно характерны для сухих пустынных областей.', 'world:geology/440'),
  ('obj:esker', 2, 'fact', 'fact', '', 'После таяния ледника оз может сохраняться как гребень на поверхности суши.', 'world:geology/440'),
  ('obj:paleomagnetism', 2, 'fact', 'fact', '', 'Палеомагнитные данные подтверждают неоднократные смены полярности магнитного поля Земли.', 'world:geology/440'),
  ('obj:mineralogy', 2, 'fact', 'fact', '', 'Минералогия использует химический анализ и изучение кристаллического строения минералов.', 'world:geology/440');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:ophiolite', 'world:geology/440'),
  ('dom:science.geology', 'obj:pegmatite', 'world:geology/440'),
  ('dom:science.geology', 'obj:porphyry', 'world:geology/440'),
  ('dom:science.geology', 'obj:turbidite', 'world:geology/440'),
  ('dom:science.geology', 'obj:laterite', 'world:geology/440'),
  ('dom:science.geology', 'obj:bauxite', 'world:geology/440'),
  ('dom:science.geology', 'obj:kimberlite', 'world:geology/440'),
  ('dom:science.geology', 'obj:stromatolite', 'world:geology/440'),
  ('dom:science.geology', 'obj:laccolith', 'world:geology/440'),
  ('dom:science.geology', 'obj:horst', 'world:geology/440'),
  ('dom:science.geology', 'obj:graben', 'world:geology/440'),
  ('dom:science.geology', 'obj:yardang', 'world:geology/440'),
  ('dom:science.geology', 'obj:esker', 'world:geology/440'),
  ('dom:science.geology', 'obj:paleomagnetism', 'world:geology/440'),
  ('dom:science.geology', 'obj:mineralogy', 'world:geology/440');
