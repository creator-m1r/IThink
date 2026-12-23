-- Музыка: понятия следующего уровня — выразительность, организация исполнения и музыкальная инфраструктура.
-- Метка строк — source = 'world:music/370'.
-- Источники сведений: Большая российская энциклопедия, статьи «Музыкальная артикуляция», «Оркестровка»,
-- «Концертмейстер», «Звукорежиссёр», «Музыкальный фестиваль» и «Музыкальная критика».

DELETE FROM rita_concept WHERE source = 'world:music/370';
DELETE FROM rita_relation WHERE source = 'world:music/370';
DELETE FROM rita_essence WHERE source = 'world:music/370';
DELETE FROM rita_domain_member WHERE source = 'world:music/370';

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('легато', 'gen_sg', 'легато', NULL),
  ('стаккато', 'gen_sg', 'стаккато', NULL),
  ('вибрато', 'gen_sg', 'вибрато', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:musical_pitch', 'object', 'высота', 'звуковой', '', 'f', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:musical_register', 'object', 'регистр', 'музыкальный', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:musical_articulation', 'object', 'артикуляция', 'музыкальный', '', 'f', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:legato', 'object', 'легато', '', '', 'n', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:staccato', 'object', 'стаккато', '', '', 'n', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:vibrato', 'object', 'вибрато', '', '', 'n', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:orchestration', 'object', 'оркестровка', '', '', 'f', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:music_arrangement', 'object', 'аранжировка', 'музыкальный', '', 'f', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:concertmaster', 'object', 'концертмейстер', '', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:sound_engineer', 'object', 'звукорежиссёр', '', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:concert_hall', 'object', 'зал', 'концертный', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:music_festival', 'object', 'фестиваль', 'музыкальный', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:music_school', 'object', 'школа', 'музыкальный', '', 'f', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:music_repertoire', 'object', 'репертуар', '', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:music_critic', 'object', 'критик', 'музыкальный', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:music_producer', 'object', 'продюсер', 'музыкальный', '', 'm', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:recording_session', 'object', 'сессия', 'звукозаписывающий', '', 'f', 'kb', 'world:music/370', 'kb', NULL),
  ('obj:music_program', 'object', 'программа', 'концертный', '', 'f', 'kb', 'world:music/370', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:musical_pitch', 'is_a', 'obj:music_element', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:musical_register', 'is_a', 'obj:music_element', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:musical_articulation', 'is_a', 'obj:music_element', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:legato', 'is_a', 'obj:musical_articulation', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:staccato', 'is_a', 'obj:musical_articulation', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:vibrato', 'is_a', 'obj:music_element', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:orchestration', 'is_a', 'obj:music_element', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_arrangement', 'is_a', 'obj:music_work', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:concertmaster', 'is_a', 'obj:musician', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:sound_engineer', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:concert_hall', 'is_a', 'obj:premises', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_festival', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_school', 'is_a', 'obj:premises', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_repertoire', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_critic', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_producer', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:recording_session', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_program', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:orchestration', 'used_for', 'act:write', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_arrangement', 'used_for', 'act:write', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:concert_hall', 'used_for', 'act:see', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_school', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:music_program', 'part_of', 'obj:musical_performance', NULL, 1, 'kb', 'world:music/370', 'kb'),
  ('obj:recording_session', 'used_for', 'act:play_music', NULL, 1, 'kb', 'world:music/370', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:musical_pitch', 1, 'essential', 'is_a', 'obj:music_element', 'звуковая высота — музыкальный элемент, который показывает, насколько звук высок или низок', 'world:music/370'),
  ('obj:musical_pitch', 2, 'fact', 'fact', '', 'Звуковую высоту связывают с частотой колебаний звука.', 'world:music/370'),
  ('obj:musical_register', 1, 'essential', 'is_a', 'obj:music_element', 'музыкальный регистр — часть звукового диапазона, объединяющая звуки близкой высоты', 'world:music/370'),
  ('obj:musical_register', 2, 'fact', 'fact', '', 'В музыке различают низкий, средний и высокий регистры.', 'world:music/370'),
  ('obj:musical_articulation', 1, 'essential', 'is_a', 'obj:music_element', 'музыкальная артикуляция — способ соединения или отделения звуков при исполнении', 'world:music/370'),
  ('obj:musical_articulation', 2, 'fact', 'fact', '', 'Артикуляция помогает передать характер музыкальной фразы.', 'world:music/370'),
  ('obj:legato', 1, 'essential', 'is_a', 'obj:musical_articulation', 'легато — связное исполнение звуков без заметных промежутков между ними', 'world:music/370'),
  ('obj:legato', 2, 'fact', 'fact', '', 'Легато обозначают дугой или словом в нотной записи.', 'world:music/370'),
  ('obj:staccato', 1, 'essential', 'is_a', 'obj:musical_articulation', 'стаккато — отрывистое исполнение звуков с короткими промежутками между ними', 'world:music/370'),
  ('obj:staccato', 2, 'fact', 'fact', '', 'Стаккато обозначают точкой над или под нотой.', 'world:music/370'),
  ('obj:vibrato', 1, 'essential', 'is_a', 'obj:music_element', 'вибрато — периодическое изменение высоты или силы звука при исполнении', 'world:music/370'),
  ('obj:vibrato', 2, 'fact', 'fact', '', 'Вибрато применяют в вокале и игре на музыкальных инструментах.', 'world:music/370'),
  ('obj:orchestration', 1, 'essential', 'is_a', 'obj:music_element', 'оркестровка — распределение музыкального материала между инструментами оркестра', 'world:music/370'),
  ('obj:orchestration', 2, 'fact', 'fact', '', 'Оркестровка учитывает диапазон и тембр каждого инструмента.', 'world:music/370'),
  ('obj:music_arrangement', 1, 'essential', 'is_a', 'obj:music_work', 'музыкальная аранжировка — переработка произведения для другого состава исполнителей', 'world:music/370'),
  ('obj:music_arrangement', 2, 'fact', 'fact', '', 'Аранжировка может изменить тембр, фактуру и сопровождение произведения.', 'world:music/370'),
  ('obj:concertmaster', 1, 'essential', 'is_a', 'obj:musician', 'концертмейстер — ведущий музыкант оркестровой группы, который помогает согласовать её исполнение', 'world:music/370'),
  ('obj:concertmaster', 2, 'fact', 'fact', '', 'В симфоническом оркестре концертмейстером струнной группы обычно бывает первый скрипач.', 'world:music/370'),
  ('obj:sound_engineer', 1, 'essential', 'is_a', 'obj:specialist', 'звукорежиссёр — специалист, который записывает, смешивает и обрабатывает звуковой материал', 'world:music/370'),
  ('obj:sound_engineer', 2, 'fact', 'fact', '', 'Звукорежиссёр работает с микрофонами и аппаратурой студии.', 'world:music/370'),
  ('obj:concert_hall', 1, 'essential', 'is_a', 'obj:premises', 'концертный зал — помещение, предназначенное для выступлений музыкантов перед слушателями', 'world:music/370'),
  ('obj:concert_hall', 2, 'fact', 'fact', '', 'Акустика концертного зала влияет на восприятие звучания.', 'world:music/370'),
  ('obj:music_festival', 1, 'essential', 'is_a', 'obj:activity', 'музыкальный фестиваль — ряд музыкальных выступлений, объединённых общей программой и временем проведения', 'world:music/370'),
  ('obj:music_festival', 2, 'fact', 'fact', '', 'Фестиваль может включать концерты разных исполнителей и коллективов.', 'world:music/370'),
  ('obj:music_school', 1, 'essential', 'is_a', 'obj:premises', 'музыкальная школа — учреждение, где обучают исполнению, пению и основам музыки', 'world:music/370'),
  ('obj:music_school', 2, 'fact', 'fact', '', 'В музыкальной школе ученики занимаются индивидуально и в ансамблях.', 'world:music/370'),
  ('obj:music_repertoire', 1, 'essential', 'is_a', 'obj:notion', 'репертуар — совокупность произведений, которые исполнитель или коллектив готовит и исполняет', 'world:music/370'),
  ('obj:music_repertoire', 2, 'fact', 'fact', '', 'Репертуар исполнителя зависит от его состава, мастерства и художественных задач.', 'world:music/370'),
  ('obj:music_critic', 1, 'essential', 'is_a', 'obj:specialist', 'музыкальный критик — специалист, который анализирует и оценивает музыкальные произведения и исполнения', 'world:music/370'),
  ('obj:music_critic', 2, 'fact', 'fact', '', 'Музыкальный критик описывает произведение, исполнение и их место в музыкальной культуре.', 'world:music/370'),
  ('obj:music_producer', 1, 'essential', 'is_a', 'obj:specialist', 'музыкальный продюсер — специалист, который организует создание и выпуск музыкального проекта', 'world:music/370'),
  ('obj:music_producer', 2, 'fact', 'fact', '', 'Музыкальный продюсер координирует работу исполнителей и технических специалистов.', 'world:music/370'),
  ('obj:recording_session', 1, 'essential', 'is_a', 'obj:activity', 'звукозаписывающая сессия — организованный сеанс записи музыкального исполнения', 'world:music/370'),
  ('obj:recording_session', 2, 'fact', 'fact', '', 'Во время звукозаписывающей сессии исполнители повторяют партии для получения записи.', 'world:music/370'),
  ('obj:music_program', 1, 'essential', 'is_a', 'obj:document', 'концертная программа — перечень произведений, подготовленных для одного выступления', 'world:music/370'),
  ('obj:music_program', 2, 'fact', 'fact', '', 'Концертная программа сообщает слушателю порядок и названия произведений.', 'world:music/370');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.music', 'obj:musical_pitch', 'world:music/370'),
  ('dom:culture.music', 'obj:musical_register', 'world:music/370'),
  ('dom:culture.music', 'obj:musical_articulation', 'world:music/370'),
  ('dom:culture.music', 'obj:legato', 'world:music/370'),
  ('dom:culture.music', 'obj:staccato', 'world:music/370'),
  ('dom:culture.music', 'obj:vibrato', 'world:music/370'),
  ('dom:culture.music', 'obj:orchestration', 'world:music/370'),
  ('dom:culture.music', 'obj:music_arrangement', 'world:music/370'),
  ('dom:culture.music', 'obj:concertmaster', 'world:music/370'),
  ('dom:culture.music', 'obj:sound_engineer', 'world:music/370'),
  ('dom:culture.music', 'obj:concert_hall', 'world:music/370'),
  ('dom:culture.music', 'obj:music_festival', 'world:music/370'),
  ('dom:culture.music', 'obj:music_school', 'world:music/370'),
  ('dom:culture.music', 'obj:music_repertoire', 'world:music/370'),
  ('dom:culture.music', 'obj:music_critic', 'world:music/370'),
  ('dom:culture.music', 'obj:music_producer', 'world:music/370'),
  ('dom:culture.music', 'obj:recording_session', 'world:music/370'),
  ('dom:culture.music', 'obj:music_program', 'world:music/370');
