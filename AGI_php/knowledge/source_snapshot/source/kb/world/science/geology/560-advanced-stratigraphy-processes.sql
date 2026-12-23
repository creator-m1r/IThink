-- Геология: дополнительные понятия стратиграфии, осадконакопления и геоморфологии.
-- Источники: USGS, Encyclopaedia Britannica и учебные материалы по геологии.

DELETE FROM rita_concept WHERE source = 'world:geology/560';
DELETE FROM rita_relation WHERE source = 'world:geology/560';
DELETE FROM rita_essence WHERE source = 'world:geology/560';
DELETE FROM rita_domain_member WHERE source = 'world:geology/560';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:geology/560';
DELETE FROM rita_lemma_cand WHERE source = 'world:geology/560';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:geoid', 'object', 'геоид', '', 'поверхности:gen_sg', 'm', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:moho_discontinuity', 'object', 'граница', 'мохоровичича', 'коры:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:paleosol', 'object', 'почва', 'ископаемая', 'почвы:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:biostratigraphy', 'object', 'биостратиграфия', '', 'науки:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:chronostratigraphy', 'object', 'хроностратиграфия', '', 'науки:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:lithification', 'object', 'литификация', '', 'процесса:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:compaction', 'object', 'уплотнение', '', 'процесса:gen_sg', 'n', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:cementation', 'object', 'цементация', '', 'процесса:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:diagenesis', 'object', 'диагенез', '', 'процесса:gen_sg', 'm', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:diapir', 'object', 'диапир', '', 'тела:gen_sg', 'm', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:migmatite', 'object', 'мигматит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:eolianite', 'object', 'эолинит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:taphonomy', 'object', 'тафономия', '', 'науки:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:paleogeography', 'object', 'палеогеография', '', 'науки:gen_sg', 'f', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:paleoclimate', 'object', 'палеоклимат', '', 'климата:gen_sg', 'm', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:paleocurrent', 'object', 'палеотечение', '', 'потока:gen_sg', 'n', 'kb', 'world:geology/560', 'kb', NULL),
  ('obj:facies', 'object', 'фация', '', 'отложений:gen_pl', 'f', 'kb', 'world:geology/560', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:geoid', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:moho_discontinuity', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:paleosol', 'is_a', 'obj:soil', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:biostratigraphy', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:chronostratigraphy', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:lithification', 'is_a', 'obj:geologic_process', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:compaction', 'is_a', 'obj:geologic_process', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:cementation', 'is_a', 'obj:geologic_process', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:diagenesis', 'is_a', 'obj:geologic_process', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:diapir', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:migmatite', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:eolianite', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:taphonomy', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:paleogeography', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:paleoclimate', 'is_a', 'obj:climate', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:paleocurrent', 'is_a', 'obj:geologic_process', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:facies', 'is_a', 'obj:stratigraphic_unit', NULL, 1, 'kb', 'world:geology/560', 'kb'),
  ('obj:sedimentary_rock', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/560', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:geoid', 1, 'essential', 'is_a', 'obj:thing', 'Геоид — поверхность, совпадающая со средним уровнем мирового океана и продолженная под материками.', 'world:geology/560'),
  ('obj:moho_discontinuity', 1, 'essential', 'is_a', 'obj:thing', 'Граница Мохоровичича — граница между земной корой и мантией, отмеченная изменением скорости сейсмических волн.', 'world:geology/560'),
  ('obj:paleosol', 1, 'essential', 'is_a', 'obj:soil', 'Ископаемая почва — почвенный профиль, сохранившийся в древних отложениях.', 'world:geology/560'),
  ('obj:biostratigraphy', 1, 'essential', 'is_a', 'obj:science', 'Биостратиграфия — раздел стратиграфии, использующий ископаемые организмы для расчленения и сопоставления слоёв.', 'world:geology/560'),
  ('obj:chronostratigraphy', 1, 'essential', 'is_a', 'obj:science', 'Хроностратиграфия — раздел стратиграфии, устанавливающий относительное положение слоёв во времени.', 'world:geology/560'),
  ('obj:lithification', 1, 'essential', 'is_a', 'obj:geologic_process', 'Литификация — геологический процесс превращения рыхлого осадка в осадочную породу.', 'world:geology/560'),
  ('obj:compaction', 1, 'essential', 'is_a', 'obj:geologic_process', 'Уплотнение — геологический процесс уменьшения объёма осадка под действием нагрузки вышележащих слоёв.', 'world:geology/560'),
  ('obj:cementation', 1, 'essential', 'is_a', 'obj:geologic_process', 'Цементация — геологический процесс скрепления зёрен осадка минеральным цементом.', 'world:geology/560'),
  ('obj:diagenesis', 1, 'essential', 'is_a', 'obj:geologic_process', 'Диагенез — совокупность изменений осадка после отложения до начала метаморфизма.', 'world:geology/560'),
  ('obj:diapir', 1, 'essential', 'is_a', 'obj:thing', 'Диапир — геологическое тело, поднявшееся в окружающие породы из-за меньшей плотности и пластичности.', 'world:geology/560'),
  ('obj:migmatite', 1, 'essential', 'is_a', 'obj:rock', 'Мигматит — горная порода, сочетающая признаки метаморфической породы и частичного плавления.', 'world:geology/560'),
  ('obj:eolianite', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Эолинит — осадочная порода, образованная сцементированным ветровым песком.', 'world:geology/560'),
  ('obj:taphonomy', 1, 'essential', 'is_a', 'obj:science', 'Тафономия — раздел науки о превращении остатков организмов в окаменелости.', 'world:geology/560'),
  ('obj:paleogeography', 1, 'essential', 'is_a', 'obj:science', 'Палеогеография — наука о древнем географическом облике Земли и его изменениях.', 'world:geology/560'),
  ('obj:paleoclimate', 1, 'essential', 'is_a', 'obj:climate', 'Палеоклимат — климат, существовавший в прошлом и восстановленный по природным свидетельствам.', 'world:geology/560'),
  ('obj:paleocurrent', 1, 'essential', 'is_a', 'obj:geologic_process', 'Палеотечение — направление и характер древнего потока, определяемые по осадочным признакам.', 'world:geology/560'),
  ('obj:facies', 1, 'essential', 'is_a', 'obj:stratigraphic_unit', 'Фация отложений — совокупность признаков осадочного слоя, отражающая условия его образования.', 'world:geology/560'),
  ('obj:geoid', 2, 'fact', 'fact', '', 'Геоид имеет неровную форму из-за неоднородного распределения массы Земли.', 'world:geology/560'),
  ('obj:moho_discontinuity', 2, 'fact', 'fact', '', 'Граница Мохоровичича обычно расположена глубже под материками, чем под океанами.', 'world:geology/560'),
  ('obj:paleosol', 2, 'fact', 'fact', '', 'Ископаемая почва сохраняет признаки древнего климата и поверхности суши.', 'world:geology/560'),
  ('obj:biostratigraphy', 2, 'fact', 'fact', '', 'Биостратиграфия использует широко распространённые и быстро изменяющиеся виды-индексы.', 'world:geology/560'),
  ('obj:chronostratigraphy', 2, 'fact', 'fact', '', 'Хроностратиграфия сопоставляет слои по их положению на геологической шкале времени.', 'world:geology/560'),
  ('obj:lithification', 2, 'fact', 'fact', '', 'Литификация включает уплотнение и цементацию осадка.', 'world:geology/560'),
  ('obj:compaction', 2, 'fact', 'fact', '', 'Уплотнение уменьшает пористость осадка.', 'world:geology/560'),
  ('obj:cementation', 2, 'fact', 'fact', '', 'Цементация может связывать зёрна кварцем, кальцитом или оксидами железа.', 'world:geology/560'),
  ('obj:diagenesis', 2, 'fact', 'fact', '', 'Диагенез происходит при температурах и давлениях ниже метаморфических условий.', 'world:geology/560'),
  ('obj:diapir', 2, 'fact', 'fact', '', 'Соляные диапиры могут образовывать куполообразные структуры в осадочном чехле.', 'world:geology/560'),
  ('obj:migmatite', 2, 'fact', 'fact', '', 'Мигматит содержит светлые участки, связанные с расплавом, и более тёмные остаточные участки.', 'world:geology/560'),
  ('obj:eolianite', 2, 'fact', 'fact', '', 'Эолинит часто встречается в древних и современных прибрежных дюнных системах.', 'world:geology/560'),
  ('obj:taphonomy', 2, 'fact', 'fact', '', 'Тафономия учитывает разрушение, перенос и захоронение биологических остатков.', 'world:geology/560'),
  ('obj:paleogeography', 2, 'fact', 'fact', '', 'Палеогеографию восстанавливают по породам, окаменелостям и палеомагнитным данным.', 'world:geology/560'),
  ('obj:paleoclimate', 2, 'fact', 'fact', '', 'Палеоклимат изучают по изотопам, кольцам деревьев, льду и осадочным породам.', 'world:geology/560'),
  ('obj:paleocurrent', 2, 'fact', 'fact', '', 'Палеотечение определяют по косой слоистости и ориентировке галек.', 'world:geology/560'),
  ('obj:facies', 2, 'fact', 'fact', '', 'Фации меняются по направлению от берега к более глубоководной части бассейна.', 'world:geology/560');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:geoid', 'world:geology/560'),
  ('dom:science.geology', 'obj:moho_discontinuity', 'world:geology/560'),
  ('dom:science.geology', 'obj:paleosol', 'world:geology/560'),
  ('dom:science.geology', 'obj:biostratigraphy', 'world:geology/560'),
  ('dom:science.geology', 'obj:chronostratigraphy', 'world:geology/560'),
  ('dom:science.geology', 'obj:lithification', 'world:geology/560'),
  ('dom:science.geology', 'obj:compaction', 'world:geology/560'),
  ('dom:science.geology', 'obj:cementation', 'world:geology/560'),
  ('dom:science.geology', 'obj:diagenesis', 'world:geology/560'),
  ('dom:science.geology', 'obj:diapir', 'world:geology/560'),
  ('dom:science.geology', 'obj:migmatite', 'world:geology/560'),
  ('dom:science.geology', 'obj:eolianite', 'world:geology/560'),
  ('dom:science.geology', 'obj:taphonomy', 'world:geology/560'),
  ('dom:science.geology', 'obj:paleogeography', 'world:geology/560'),
  ('dom:science.geology', 'obj:paleoclimate', 'world:geology/560'),
  ('dom:science.geology', 'obj:paleocurrent', 'world:geology/560'),
  ('dom:science.geology', 'obj:facies', 'world:geology/560');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('биостратиграфия', 'nom_sg', 'биостратиграфия', 'world:geology/560'),
  ('хроностратиграфия', 'nom_sg', 'хроностратиграфия', 'world:geology/560'),
  ('диапир', 'nom_sg', 'диапир', 'world:geology/560'),
  ('эолинит', 'nom_sg', 'эолинит', 'world:geology/560'),
  ('палеотечение', 'nom_sg', 'палеотечение', 'world:geology/560');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('биостратиграфия', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:geology/560', 'kb'),
  ('хроностратиграфия', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:geology/560', 'kb'),
  ('диапир', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/560', 'kb'),
  ('эолинит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/560', 'kb'),
  ('палеотечение', 'NOUN', 'noun_n', 'n', 0, 'confirmed', 'world:geology/560', 'kb');
