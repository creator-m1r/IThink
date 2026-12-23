-- Геология: дополнительные магматические и осадочные породы, процессы и структуры.
-- Источник: Большая российская энциклопедия, USGS и учебные материалы по геологии.

DELETE FROM rita_concept WHERE source = 'world:geology/500';
DELETE FROM rita_relation WHERE source = 'world:geology/500';
DELETE FROM rita_essence WHERE source = 'world:geology/500';
DELETE FROM rita_domain_member WHERE source = 'world:geology/500';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:geology/500';
DELETE FROM rita_lemma_cand WHERE source = 'world:geology/500';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ignimbrite', 'object', 'игнимбрит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:scoria', 'object', 'порода', 'шлаковый', 'породы:gen_sg', 'f', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:carbonatite', 'object', 'карбонатит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:komatiite', 'object', 'коматиит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:arkose', 'object', 'аркоз', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:graywacke', 'object', 'граувакка', '', 'породы:gen_sg', 'f', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:diatomite', 'object', 'диатомит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:cataclasite', 'object', 'катаклазит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:mylonite', 'object', 'милонит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:metasomatism', 'object', 'метасоматоз', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:hydrothermal_vent', 'object', 'источник', 'гидротермальный', 'источника:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:seafloor_spreading', 'object', 'спрединг', 'океанский', 'спрединга:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:transform_fault', 'object', 'разлом', 'трансформный', 'разлома:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:triple_junction', 'object', 'сочленение', 'тройное', 'сочленения:gen_sg', 'n', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:geologic_contact', 'object', 'контакт', 'геологический', 'контакта:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:tephrochronology', 'object', 'тефрохронология', '', 'тефрохронологии:gen_sg', 'f', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:soil_formation', 'object', 'почвообразование', '', 'почвообразования:gen_sg', 'n', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:geosyncline', 'object', 'геосинклиналь', '', 'геосинклинали:gen_sg', 'f', 'kb', 'world:geology/500', 'kb', NULL),
  ('obj:volcanic_plug', 'object', 'шток', 'вулканический', 'штока:gen_sg', 'm', 'kb', 'world:geology/500', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ignimbrite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:scoria', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:carbonatite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:komatiite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:arkose', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:graywacke', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:diatomite', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:cataclasite', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:mylonite', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:metasomatism', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:hydrothermal_vent', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:seafloor_spreading', 'is_a', 'obj:geologic_process', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:transform_fault', 'is_a', 'obj:fault', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:triple_junction', 'is_a', 'obj:plate_boundary', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:geologic_contact', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:tephrochronology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:soil_formation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:geosyncline', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/500', 'kb'),
  ('obj:volcanic_plug', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/500', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ignimbrite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Игнимбрит — магматическая порода, отложившаяся из горячего облака вулканического пепла.', 'world:geology/500'),
  ('obj:scoria', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Шлаковая порода — пористая вулканическая порода, образованная из вспененной лавы.', 'world:geology/500'),
  ('obj:carbonatite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Карбонатит — магматическая порода, состоящая преимущественно из карбонатных минералов.', 'world:geology/500'),
  ('obj:komatiite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Коматиит — магматическая порода, образовавшаяся из очень горячей магмы.', 'world:geology/500'),
  ('obj:arkose', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Аркоз — обломочная осадочная порода, богатая зёрнами полевого шпата.', 'world:geology/500'),
  ('obj:graywacke', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Граувакка — плохо отсортированная обломочная осадочная порода с глинистым цементом.', 'world:geology/500'),
  ('obj:diatomite', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Диатомит — осадочная порода из скоплений кремнистых панцирей диатомовых водорослей.', 'world:geology/500'),
  ('obj:cataclasite', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'Катаклазит — раздробленная тектоническая порода, сцементированная давлением.', 'world:geology/500'),
  ('obj:mylonite', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'Милонит — мелкозернистая метаморфическая порода, возникшая при сдвиговой деформации.', 'world:geology/500'),
  ('obj:metasomatism', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Метасоматоз — изменение состава породы при взаимодействии с проникающими растворами.', 'world:geology/500'),
  ('obj:hydrothermal_vent', 1, 'essential', 'is_a', 'obj:landform', 'Гидротермальный источник — выход нагретого подземного раствора на поверхность или дно водоёма.', 'world:geology/500'),
  ('obj:seafloor_spreading', 1, 'essential', 'is_a', 'obj:geologic_process', 'Океанский спрединг — раздвижение участков океанической коры от срединного хребта.', 'world:geology/500'),
  ('obj:transform_fault', 1, 'essential', 'is_a', 'obj:fault', 'Трансформный разлом — разлом, вдоль которого блоки земной коры смещаются горизонтально.', 'world:geology/500'),
  ('obj:triple_junction', 1, 'essential', 'is_a', 'obj:plate_boundary', 'Тройное сочленение — место встречи трёх границ литосферных плит.', 'world:geology/500'),
  ('obj:geologic_contact', 1, 'essential', 'is_a', 'obj:thing', 'Геологический контакт — граница между телами или слоями разных пород.', 'world:geology/500'),
  ('obj:tephrochronology', 1, 'essential', 'is_a', 'obj:science', 'Тефрохронология — метод датирования и сопоставления слоёв по вулканическому пеплу.', 'world:geology/500'),
  ('obj:soil_formation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Почвообразование — формирование почвы из исходной породы под действием среды и организмов.', 'world:geology/500'),
  ('obj:geosyncline', 1, 'essential', 'is_a', 'obj:landform', 'Геосинклиналь — крупная прогибающаяся область земной коры, накапливающая мощные осадки.', 'world:geology/500'),
  ('obj:volcanic_plug', 1, 'essential', 'is_a', 'obj:landform', 'Вулканический шток — застывшее магматическое тело, заполнившее жерло вулкана.', 'world:geology/500');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ignimbrite', 2, 'fact', 'fact', '', 'Игнимбрит образуется при извержении пирокластического потока.', 'world:geology/500'),
  ('obj:scoria', 2, 'fact', 'fact', '', 'Шлаковая порода содержит многочисленные пузырьки газа.', 'world:geology/500'),
  ('obj:carbonatite', 2, 'fact', 'fact', '', 'Карбонатиты встречаются главным образом в континентальных рифтовых областях.', 'world:geology/500'),
  ('obj:komatiite', 2, 'fact', 'fact', '', 'Коматииты особенно характерны для древних геологических эпох.', 'world:geology/500'),
  ('obj:arkose', 2, 'fact', 'fact', '', 'Аркоз обычно формируется при быстром разрушении гранитных пород.', 'world:geology/500'),
  ('obj:graywacke', 2, 'fact', 'fact', '', 'Граувакка часто откладывается подводными турбидитными потоками.', 'world:geology/500'),
  ('obj:diatomite', 2, 'fact', 'fact', '', 'Диатомит может накапливаться в озёрах и морях.', 'world:geology/500'),
  ('obj:cataclasite', 2, 'fact', 'fact', '', 'Катаклазит формируется в зонах хрупкого разломного разрушения.', 'world:geology/500'),
  ('obj:mylonite', 2, 'fact', 'fact', '', 'Милонит формируется в глубоких частях зон сдвига.', 'world:geology/500'),
  ('obj:metasomatism', 2, 'fact', 'fact', '', 'Метасоматоз переносит химические элементы между раствором и породой.', 'world:geology/500'),
  ('obj:hydrothermal_vent', 2, 'fact', 'fact', '', 'Гидротермальные источники выносят растворённые минералы.', 'world:geology/500'),
  ('obj:seafloor_spreading', 2, 'fact', 'fact', '', 'Океанский спрединг создаёт новую океаническую кору.', 'world:geology/500'),
  ('obj:transform_fault', 2, 'fact', 'fact', '', 'Трансформные разломы соединяют участки срединно-океанических хребтов.', 'world:geology/500'),
  ('obj:triple_junction', 2, 'fact', 'fact', '', 'Тройное сочленение может быть устойчивым или изменяться при движении плит.', 'world:geology/500'),
  ('obj:geologic_contact', 2, 'fact', 'fact', '', 'Геологический контакт отображают на геологических картах.', 'world:geology/500'),
  ('obj:tephrochronology', 2, 'fact', 'fact', '', 'Тефрохронология использует узнаваемые слои вулканического пепла как временные реперы.', 'world:geology/500'),
  ('obj:soil_formation', 2, 'fact', 'fact', '', 'Почвообразование зависит от климата, рельефа, организмов, исходной породы и времени.', 'world:geology/500'),
  ('obj:geosyncline', 2, 'fact', 'fact', '', 'В геосинклинали могут накапливаться мощные толщи осадочных пород.', 'world:geology/500'),
  ('obj:volcanic_plug', 2, 'fact', 'fact', '', 'Вулканический шток может сохраняться после разрушения окружающего вулкана.', 'world:geology/500');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:ignimbrite', 'world:geology/500'),
  ('dom:science.geology', 'obj:scoria', 'world:geology/500'),
  ('dom:science.geology', 'obj:carbonatite', 'world:geology/500'),
  ('dom:science.geology', 'obj:komatiite', 'world:geology/500'),
  ('dom:science.geology', 'obj:arkose', 'world:geology/500'),
  ('dom:science.geology', 'obj:graywacke', 'world:geology/500'),
  ('dom:science.geology', 'obj:diatomite', 'world:geology/500'),
  ('dom:science.geology', 'obj:cataclasite', 'world:geology/500'),
  ('dom:science.geology', 'obj:mylonite', 'world:geology/500'),
  ('dom:science.geology', 'obj:metasomatism', 'world:geology/500'),
  ('dom:science.geology', 'obj:hydrothermal_vent', 'world:geology/500'),
  ('dom:science.geology', 'obj:seafloor_spreading', 'world:geology/500'),
  ('dom:science.geology', 'obj:transform_fault', 'world:geology/500'),
  ('dom:science.geology', 'obj:triple_junction', 'world:geology/500'),
  ('dom:science.geology', 'obj:geologic_contact', 'world:geology/500'),
  ('dom:science.geology', 'obj:tephrochronology', 'world:geology/500'),
  ('dom:science.geology', 'obj:soil_formation', 'world:geology/500'),
  ('dom:science.geology', 'obj:geosyncline', 'world:geology/500'),
  ('dom:science.geology', 'obj:volcanic_plug', 'world:geology/500');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('карбонатит', 'nom_sg', 'карбонатит', 'world:geology/500'),
  ('катаклазит', 'nom_sg', 'катаклазит', 'world:geology/500'),
  ('игнимбрит', 'nom_sg', 'игнимбрит', 'world:geology/500'),
  ('коматиит', 'nom_sg', 'коматиит', 'world:geology/500'),
  ('милонит', 'nom_sg', 'милонит', 'world:geology/500'),
  ('спрединг', 'nom_sg', 'спрединг', 'world:geology/500');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('карбонатит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/500', 'kb'),
  ('катаклазит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/500', 'kb'),
  ('игнимбрит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/500', 'kb'),
  ('коматиит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/500', 'kb'),
  ('милонит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/500', 'kb'),
  ('спрединг', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/500', 'kb');
