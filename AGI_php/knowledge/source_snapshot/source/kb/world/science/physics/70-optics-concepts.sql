-- Физика: свет и оптика — оптические приборы и явления, связи с понятием «свет». Очки, фотоаппарат, объектив,
-- дисперсия, луч света, источник света, проектор, светофильтр, перископ; связи уже существующих понятий оптики со
-- светом и дополнительные факты. Метка строк — source = 'world:physics/70'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 8 класс»; Большая российская энциклопедия, статьи «Линза», «Зеркало»,
-- «Дисперсия света», «Очки», «Фотоаппарат», «Перископ».

DELETE FROM rita_concept WHERE source = 'world:physics/70';
DELETE FROM rita_relation WHERE source = 'world:physics/70';
DELETE FROM rita_essence WHERE source = 'world:physics/70';
DELETE FROM rita_domain_member WHERE source = 'world:physics/70';
DELETE FROM rita_event WHERE source = 'world:physics/70';
DELETE FROM rita_causal WHERE source = 'world:physics/70';
DELETE FROM rita_wordform_exception WHERE lemma = 'очки' AND gram = 'gen_sg' AND form = 'очков';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:glasses', 'object', 'очки', '', '', NULL, 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:camera', 'object', 'фотоаппарат', '', '', 'm', 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:objective', 'object', 'объектив', '', '', 'm', 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:dispersion', 'object', 'дисперсия', '', '', 'f', 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:light_ray', 'object', 'луч', '', 'свет:gen_sg', 'm', 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:light_source', 'object', 'источник', '', 'свет:gen_sg', 'm', 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:projector', 'object', 'проектор', '', '', 'm', 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:light_filter', 'object', 'светофильтр', '', '', 'm', 'kb', 'world:physics/70', 'kb', NULL),
  ('obj:periscope', 'object', 'перископ', '', '', 'm', 'kb', 'world:physics/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:glasses', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:camera', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:objective', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:dispersion', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_ray', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_source', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:projector', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_filter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:periscope', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:glasses', 'has_part', 'obj:lens', 2, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:camera', 'has_part', 'obj:objective', 1, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:objective', 'has_part', 'obj:lens', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:projector', 'has_part', 'obj:lens', 1, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:periscope', 'has_part', 'obj:mirror', 2, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_filter', 'has_part', 'obj:glass', 1, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:glasses', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:glasses', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:physics/70', 'kb'),
  ('obj:camera', 'made_of', 'obj:plastic', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:camera', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:physics/70', 'kb'),
  ('obj:objective', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:projector', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_filter', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:periscope', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:glasses', 'used_for', 'act:see', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:glasses', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:physics/70', 'kb'),
  ('obj:camera', 'used_for', 'act:take_photos', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:camera', 'can', 'act:take_photos', NULL, 2, 'kb', 'world:physics/70', 'kb'),
  ('obj:objective', 'used_for', 'act:see', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_source', 'used_for', 'act:light', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_source', 'can', 'act:light', NULL, 2, 'kb', 'world:physics/70', 'kb'),
  ('obj:projector', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:projector', 'used_for', 'act:see', NULL, 2, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_filter', 'used_for', 'act:see', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:periscope', 'used_for', 'act:see', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:dispersion', 'has_quality', 'obj:frequency', NULL, 1, 'kb', 'world:physics/70', 'kb'),
  ('obj:light_ray', 'has_quality', 'obj:angle', NULL, 1, 'kb', 'world:physics/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:glasses', 1, 'essential', 'is_a', 'obj:device', 'очки — оптический прибор из линз и оправы, который надевают перед глазами, чтобы лучше видеть или защитить глаза', 'world:physics/70'),
  ('obj:glasses', 2, 'fact', 'fact', '', 'Очки с собирающими линзами помогают при дальнозоркости, а с рассеивающими — при близорукости.', 'world:physics/70'),
  ('obj:glasses', 3, 'fact', 'fact', '', 'Первые очки появились в Италии в конце тринадцатого века.', 'world:physics/70'),
  ('obj:camera', 1, 'essential', 'is_a', 'obj:device', 'фотоаппарат — оптический прибор, который строит объективом изображение предмета и сохраняет его на светочувствительном материале или в цифровой памяти', 'world:physics/70'),
  ('obj:camera', 2, 'fact', 'fact', '', 'В фотоаппарате объектив строит действительное уменьшенное изображение на светочувствительной поверхности.', 'world:physics/70'),
  ('obj:camera', 3, 'fact', 'fact', '', 'Цифровой фотоаппарат сохраняет изображение в виде файла в памяти.', 'world:physics/70'),
  ('obj:objective', 1, 'essential', 'is_a', 'obj:device', 'объектив — часть оптического прибора из одной или нескольких линз, которая строит изображение предмета', 'world:physics/70'),
  ('obj:objective', 2, 'fact', 'fact', '', 'Объектив микроскопа и телескопа состоит из нескольких линз, чтобы уменьшить искажения изображения.', 'world:physics/70'),
  ('obj:dispersion', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'дисперсия — зависимость показателя преломления вещества от частоты света, из-за которой белый свет разлагается в спектр', 'world:physics/70'),
  ('obj:dispersion', 2, 'fact', 'fact', '', 'Из-за дисперсии белый свет, проходя через призму, разлагается на цвета от красного до фиолетового.', 'world:physics/70'),
  ('obj:dispersion', 3, 'fact', 'fact', '', 'Радуга получается потому, что капли воды преломляют и разлагают солнечный свет.', 'world:physics/70'),
  ('obj:light_ray', 1, 'essential', 'is_a', 'obj:notion', 'луч света — линия, вдоль которой распространяется свет', 'world:physics/70'),
  ('obj:light_ray', 2, 'fact', 'fact', '', 'Световой луч удобно изображать прямой линией, показывающей направление распространения света.', 'world:physics/70'),
  ('obj:light_source', 1, 'essential', 'is_a', 'obj:thing', 'источник света — тело, которое испускает свет', 'world:physics/70'),
  ('obj:light_source', 2, 'fact', 'fact', '', 'Солнце, звёзды, лампа и пламя — примеры источников света.', 'world:physics/70'),
  ('obj:light_source', 3, 'fact', 'fact', '', 'Тела, которые сами не светятся, видны потому, что отражают свет от источников.', 'world:physics/70'),
  ('obj:projector', 1, 'essential', 'is_a', 'obj:device', 'проектор — оптический прибор, который проецирует изображение на экран', 'world:physics/70'),
  ('obj:projector', 2, 'fact', 'fact', '', 'Проектор формирует изображение и направляет его на экран; линза может увеличить изображение.', 'world:physics/70'),
  ('obj:light_filter', 1, 'essential', 'is_a', 'obj:device', 'светофильтр — оптическое устройство, которое избирательно пропускает свет и ослабляет или поглощает часть остального излучения', 'world:physics/70'),
  ('obj:light_filter', 2, 'fact', 'fact', '', 'Светофильтр применяют в фотографии и оптических приборах, чтобы выделить нужный цвет.', 'world:physics/70'),
  ('obj:periscope', 1, 'essential', 'is_a', 'obj:device', 'перископ — оптический прибор с зеркалами или призмами, который позволяет смотреть из укрытия', 'world:physics/70'),
  ('obj:periscope', 2, 'fact', 'fact', '', 'Перископ применяют в подводных лодках и танках, чтобы наблюдать за поверхностью из укрытия.', 'world:physics/70'),
  ('obj:lens', 3, 'fact', 'fact', '', 'Свет, проходя через линзу, меняет направление, поэтому линза собирает или рассеивает лучи.', 'world:physics/70'),
  ('obj:mirror', 3, 'fact', 'fact', '', 'Зеркало отражает свет по закону отражения, поэтому в нём видно изображение предмета.', 'world:physics/70'),
  ('obj:optical_prism', 3, 'fact', 'fact', '', 'Призма раскладывает белый свет в спектр, потому что свет разных цветов преломляется по-разному.', 'world:physics/70'),
  ('obj:refraction', 3, 'fact', 'fact', '', 'Преломление света объясняется разной скоростью света в разных прозрачных средах.', 'world:physics/70'),
  ('obj:reflection', 3, 'fact', 'fact', '', 'Благодаря отражению света мы видим предметы, которые сами не светятся.', 'world:physics/70'),
  ('obj:shadow', 3, 'fact', 'fact', '', 'Тень образуется потому, что свет распространяется прямолинейно и не огибает непрозрачное тело.', 'world:physics/70'),
  ('obj:spectrum', 3, 'fact', 'fact', '', 'Спектр получают, пропуская свет через призму или дифракционную решётку.', 'world:physics/70'),
  ('obj:magnifier', 3, 'fact', 'fact', '', 'Лупа собирает свет от мелкого предмета и даёт увеличенное мнимое изображение.', 'world:physics/70'),
  ('obj:microscope', 3, 'fact', 'fact', '', 'В микроскоп свет проходит через объектив и окуляр, поэтому изображение увеличивается дважды.', 'world:physics/70');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:light_source_emits_light', 'obj:light_source', 'sg', 'испускать', 'свет:acc_sg', 0, NULL, 'world:physics/70'),
  ('ev:lens_focuses_light', 'obj:lens', 'sg', 'собирать', 'свет:acc_sg', 0, NULL, 'world:physics/70'),
  ('ev:camera_makes_image', 'obj:camera', 'sg', 'получать', 'изображение:acc_sg', 0, NULL, 'world:physics/70'),
  ('ev:projector_shows_image', 'obj:projector', 'sg', 'пропускать', 'свет:acc_sg', 0, NULL, 'world:physics/70'),
  ('ev:mirror_reflects_light', 'obj:mirror', 'sg', 'отражать', 'свет:acc_sg', 0, NULL, 'world:physics/70'),
  ('ev:lens_refracts_light', 'obj:lens', 'sg', 'преломлять', 'свет:acc_sg', 0, NULL, 'world:physics/70'),
  ('ev:prism_splits_light', 'obj:optical_prism', 'sg', 'разлагать', 'свет:acc_sg', 0, NULL, 'world:physics/70'),
  ('ev:light_filter_absorbs', 'obj:light_filter', 'sg', 'поглощать', 'свет:acc_sg', 0, NULL, 'world:physics/70');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:light_source_emits_light', 'ev:light_spreads', 1, 'world:physics/70'),
  ('ev:light_spreads', 'ev:lens_focuses_light', 2, 'world:physics/70'),
  ('ev:lens_focuses_light', 'ev:camera_makes_image', 1, 'world:physics/70'),
  ('ev:lens_focuses_light', 'ev:projector_shows_image', 2, 'world:physics/70'),
  ('ev:light_hits_surface', 'ev:mirror_reflects_light', 1, 'world:physics/70'),
  ('ev:light_hits_surface', 'ev:lens_refracts_light', 2, 'world:physics/70'),
  ('ev:lens_refracts_light', 'ev:prism_splits_light', 1, 'world:physics/70'),
  ('ev:light_hits_surface', 'ev:light_filter_absorbs', 3, 'world:physics/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:glasses', 'world:physics/70'),
  ('dom:science.physics', 'obj:camera', 'world:physics/70'),
  ('dom:science.physics', 'obj:objective', 'world:physics/70'),
  ('dom:science.physics', 'obj:dispersion', 'world:physics/70'),
  ('dom:science.physics', 'obj:light_ray', 'world:physics/70'),
  ('dom:science.physics', 'obj:light_source', 'world:physics/70'),
  ('dom:science.physics', 'obj:projector', 'world:physics/70'),
  ('dom:science.physics', 'obj:light_filter', 'world:physics/70'),
  ('dom:science.physics', 'obj:periscope', 'world:physics/70');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('очки', 'gen_sg', 'очков', 'слово употребляется только во множественном числе: родительный падеж — очков');
