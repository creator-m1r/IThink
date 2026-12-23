-- Геология: дополнительные вулканические формы и осадочные структуры.
-- Источники: Encyclopaedia Britannica, USGS и учебные материалы по геологии.

DELETE FROM rita_concept WHERE source = 'world:geology/570';
DELETE FROM rita_relation WHERE source = 'world:geology/570';
DELETE FROM rita_essence WHERE source = 'world:geology/570';
DELETE FROM rita_domain_member WHERE source = 'world:geology/570';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:geology/570';
DELETE FROM rita_lemma_cand WHERE source = 'world:geology/570';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:maar', 'object', 'маар', '', 'вулкана:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:tuff_ring', 'object', 'кольцо', 'туфовое', 'сооружения:gen_sg', 'n', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:volcanic_neck', 'object', 'некк', '', 'тела:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:ichnofossil', 'object', 'окаменелость', 'следовая', 'окаменелости:gen_sg', 'f', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:graded_bedding', 'object', 'слоистость', 'градационная', 'слоистости:gen_sg', 'f', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:cross_bedding', 'object', 'слоистость', 'косая', 'слоистости:gen_sg', 'f', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:ripple_mark', 'object', 'рябь', 'волновая', 'поверхности:gen_sg', 'f', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:desiccation_crack', 'object', 'трещина', 'усадочная', 'поверхности:gen_sg', 'f', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:concretion', 'object', 'конкреция', '', 'образования:gen_sg', 'f', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:load_cast', 'object', 'отпечаток', 'нагрузочный', 'поверхности:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:volcanic_agglomerate', 'object', 'агломерат', 'вулканический', 'обломка:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:pyroclastic_flow', 'object', 'поток', 'пирокластический', 'потока:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:paleokarst', 'object', 'карст', 'ископаемый', 'карста:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:impactite', 'object', 'импактит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL),
  ('obj:tillite', 'object', 'тиллит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/570', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:maar', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:tuff_ring', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:volcanic_neck', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:ichnofossil', 'is_a', 'obj:fossil', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:graded_bedding', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:cross_bedding', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:ripple_mark', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:desiccation_crack', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:concretion', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:load_cast', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:volcanic_agglomerate', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:pyroclastic_flow', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:paleokarst', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:impactite', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:tillite', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/570', 'kb'),
  ('obj:maar', 'made_of', 'obj:volcanic_ash', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:volcanic_neck', 'made_of', 'obj:igneous_rock', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:ichnofossil', 'part_of', 'obj:sedimentary_rock', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:graded_bedding', 'part_of', 'obj:sedimentary_rock', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:cross_bedding', 'part_of', 'obj:sedimentary_rock', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:concretion', 'made_of', 'obj:mineral', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:paleokarst', 'part_of', 'obj:rock', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:maar', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:graded_bedding', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:cross_bedding', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/570', 'kb'),
  ('obj:ichnofossil', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/570', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:maar', 1, 'essential', 'is_a', 'obj:landform', 'Маар — вулканическая форма рельефа, представляющая собой широкий неглубокий кратер взрывного происхождения.', 'world:geology/570'),
  ('obj:tuff_ring', 1, 'essential', 'is_a', 'obj:landform', 'Туфовое кольцо — кольцевая вулканическая форма, сложенная рыхлыми и сцементированными пирокластическими отложениями.', 'world:geology/570'),
  ('obj:volcanic_neck', 1, 'essential', 'is_a', 'obj:landform', 'Некк — вулканическое тело, образовавшееся при застывании магмы в жерле вулкана и обнажившееся после разрушения конуса.', 'world:geology/570'),
  ('obj:ichnofossil', 1, 'essential', 'is_a', 'obj:fossil', 'Следовая окаменелость — окаменевший след жизнедеятельности древнего организма, а не его тело.', 'world:geology/570'),
  ('obj:graded_bedding', 1, 'essential', 'is_a', 'obj:thing', 'Градационная слоистость — осадочная структура, в которой размер зёрен постепенно изменяется от низа слоя к верху.', 'world:geology/570'),
  ('obj:cross_bedding', 1, 'essential', 'is_a', 'obj:thing', 'Косая слоистость — осадочная структура из наклонных относительно основного напластования слойков.', 'world:geology/570'),
  ('obj:ripple_mark', 1, 'essential', 'is_a', 'obj:thing', 'Волновая рябь — осадочная структура из небольших гребней и впадин на поверхности рыхлого осадка.', 'world:geology/570'),
  ('obj:desiccation_crack', 1, 'essential', 'is_a', 'obj:thing', 'Усадочная трещина — трещина в осадке, возникающая при его высыхании и уменьшении объёма.', 'world:geology/570'),
  ('obj:concretion', 1, 'essential', 'is_a', 'obj:rock', 'Конкреция — округлое минеральное образование, сформировавшееся внутри осадка или породы.', 'world:geology/570'),
  ('obj:load_cast', 1, 'essential', 'is_a', 'obj:thing', 'Нагрузочный отпечаток — округлое вдавливание нижнего слоя, возникшее из-за неравномерной нагрузки вышележащего осадка.', 'world:geology/570'),
  ('obj:volcanic_agglomerate', 1, 'essential', 'is_a', 'obj:rock', 'Вулканический агломерат — обломочная порода из крупных слабо окатанных вулканических фрагментов.', 'world:geology/570'),
  ('obj:pyroclastic_flow', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Пирокластический поток — быстро движущаяся смесь горячего газа, пепла и обломков вулканической породы.', 'world:geology/570'),
  ('obj:paleokarst', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Ископаемый карст — древняя карстовая система, сохранившаяся в геологической последовательности.', 'world:geology/570'),
  ('obj:impactite', 1, 'essential', 'is_a', 'obj:rock', 'Импактит — горная порода, изменённая или образованная при ударе крупного космического тела.', 'world:geology/570'),
  ('obj:tillite', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Тиллит — осадочная порода, образовавшаяся после уплотнения и цементации ледникового тилла.', 'world:geology/570'),
  ('obj:maar', 2, 'fact', 'fact', '', 'Маары часто окружены невысоким валом пирокластического материала.', 'world:geology/570'),
  ('obj:tuff_ring', 2, 'fact', 'fact', '', 'Туфовые кольца возникают при взаимодействии магмы с водой.', 'world:geology/570'),
  ('obj:volcanic_neck', 2, 'fact', 'fact', '', 'Некк может сохраняться как более устойчивая к выветриванию форма рельефа.', 'world:geology/570'),
  ('obj:ichnofossil', 2, 'fact', 'fact', '', 'Следовые окаменелости показывают поведение и условия жизни древних организмов.', 'world:geology/570'),
  ('obj:graded_bedding', 2, 'fact', 'fact', '', 'Градационная слоистость часто образуется при осаждении материала мутным подводным потоком.', 'world:geology/570'),
  ('obj:cross_bedding', 2, 'fact', 'fact', '', 'Косая слоистость может показывать направление древнего потока воды или ветра.', 'world:geology/570'),
  ('obj:ripple_mark', 2, 'fact', 'fact', '', 'Волновая рябь образуется под действием волнения воды или движения ветра.', 'world:geology/570'),
  ('obj:desiccation_crack', 2, 'fact', 'fact', '', 'Усадочные трещины часто заполняются осадком после высыхания поверхности.', 'world:geology/570'),
  ('obj:concretion', 2, 'fact', 'fact', '', 'Конкреции растут вокруг центра кристаллизации или другого ядра внутри осадка.', 'world:geology/570'),
  ('obj:load_cast', 2, 'fact', 'fact', '', 'Нагрузочные отпечатки развиваются на границе быстро отложившихся слоёв разной плотности.', 'world:geology/570'),
  ('obj:volcanic_agglomerate', 2, 'fact', 'fact', '', 'Вулканический агломерат обычно накапливается около жерла или кратера.', 'world:geology/570'),
  ('obj:pyroclastic_flow', 2, 'fact', 'fact', '', 'Пирокластический поток может распространяться по склонам вулкана с большой скоростью.', 'world:geology/570'),
  ('obj:paleokarst', 2, 'fact', 'fact', '', 'Ископаемый карст распознают по древним полостям, брекчиям и заполнениям каналов.', 'world:geology/570'),
  ('obj:impactite', 2, 'fact', 'fact', '', 'Импактиты могут содержать минералы и структуры, возникшие при очень высоком давлении.', 'world:geology/570'),
  ('obj:tillite', 2, 'fact', 'fact', '', 'Тиллиты сохраняют признаки ледникового переноса обломков разного размера.', 'world:geology/570');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:maar', 'world:geology/570'),
  ('dom:science.geology', 'obj:tuff_ring', 'world:geology/570'),
  ('dom:science.geology', 'obj:volcanic_neck', 'world:geology/570'),
  ('dom:science.geology', 'obj:ichnofossil', 'world:geology/570'),
  ('dom:science.geology', 'obj:graded_bedding', 'world:geology/570'),
  ('dom:science.geology', 'obj:cross_bedding', 'world:geology/570'),
  ('dom:science.geology', 'obj:ripple_mark', 'world:geology/570'),
  ('dom:science.geology', 'obj:desiccation_crack', 'world:geology/570'),
  ('dom:science.geology', 'obj:concretion', 'world:geology/570'),
  ('dom:science.geology', 'obj:load_cast', 'world:geology/570'),
  ('dom:science.geology', 'obj:volcanic_agglomerate', 'world:geology/570'),
  ('dom:science.geology', 'obj:pyroclastic_flow', 'world:geology/570'),
  ('dom:science.geology', 'obj:paleokarst', 'world:geology/570'),
  ('dom:science.geology', 'obj:impactite', 'world:geology/570'),
  ('dom:science.geology', 'obj:tillite', 'world:geology/570');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('некк', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/570', 'kb'),
  ('импактит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/570', 'kb');
