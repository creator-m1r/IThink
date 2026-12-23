-- Текстиль и одежда: инструменты, детали и операции шитья.
-- Метка строк — source = 'world:textile/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Швейная промышленность» и «Швейная машина»;
-- учебник «Технология обработки текстильных материалов».

DELETE FROM rita_concept WHERE source = 'world:textile/20';
DELETE FROM rita_relation WHERE source = 'world:textile/20';
DELETE FROM rita_essence WHERE source = 'world:textile/20';
DELETE FROM rita_domain_member WHERE source = 'world:textile/20';
DELETE FROM rita_sense WHERE source = 'world:textile/20';

-- У «ножниц» нет единственного числа: форма родительного падежа задаётся явно.
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('ножницы', 'gen_sg', 'ножниц', 'слово употребляется только во множественном числе');

-- «Качество» в значении «свойство» — слово языка: без значения Рита принимает родительный падеж
-- «качества» за опечатку в слове «ткачества» и не разбирает сочетание «контроль качества».
REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('качество', 1, 'obj:feature', 'object', 'common', 'kb', 'world:textile/20', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:needle', 'object', 'игла', '', '', 'f', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:thimble', 'object', 'напёрсток', '', '', 'm', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:atelier', 'object', 'ателье', '', '', 'n', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:scissors', 'object', 'ножницы', '', '', 'f', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:tailor', 'object', 'портной', '', '', 'm', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:cloth_cutter', 'object', 'закройщик', '', '', 'm', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:pattern_template', 'object', 'лекало', '', '', 'n', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:stitch', 'object', 'стежок', '', '', 'm', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:buttonhole', 'object', 'петля', 'пуговичный', '', 'f', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:bobbin', 'object', 'шпулька', '', '', 'f', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:presser_foot', 'object', 'лапка', 'прижимной', '', 'f', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:pin', 'object', 'булавка', '', '', 'f', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:measuring_tape', 'object', 'лента', 'мерный', '', 'f', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:basting', 'object', 'смётывание', '', '', 'n', 'kb', 'world:textile/20', 'kb', NULL),
  ('obj:cloth_cutting', 'object', 'раскрой', '', '', 'm', 'kb', 'world:textile/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:needle', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:thimble', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:atelier', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:scissors', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:tailor', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:cloth_cutter', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:pattern_template', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:stitch', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:buttonhole', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:bobbin', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:presser_foot', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:pin', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:measuring_tape', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:basting', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:cloth_cutting', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:sewing_machine', 'has_part', 'obj:needle', 1, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:sewing_machine', 'has_part', 'obj:bobbin', 1, 2, 'kb', 'world:textile/20', 'kb'),
  ('obj:sewing_machine', 'has_part', 'obj:presser_foot', 1, 3, 'kb', 'world:textile/20', 'kb'),
  ('obj:seam', 'has_part', 'obj:stitch', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:needle', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:thimble', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:scissors', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:pin', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:measuring_tape', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:pattern_template', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:atelier', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:basting', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/20', 'kb'),
  ('obj:cloth_cutting', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:needle', 1, 'essential', 'is_a', 'obj:tool', 'игла — тонкий заострённый инструмент с ушком для нити, которым прокалывают материал при шитье', 'world:textile/20'),
  ('obj:thimble', 1, 'essential', 'is_a', 'obj:tool', 'напёрсток — защитный колпачок на пальце, которым нажимают на иглу при ручном шитье', 'world:textile/20'),
  ('obj:atelier', 1, 'essential', 'is_a', 'obj:place', 'ателье — мастерская, где изготавливают, ремонтируют или подгоняют одежду', 'world:textile/20'),
  ('obj:scissors', 1, 'essential', 'is_a', 'obj:tool', 'ножницы — инструмент с двумя режущими лезвиями для разрезания материала', 'world:textile/20'),
  ('obj:tailor', 1, 'essential', 'is_a', 'obj:specialist', 'портной — специалист по изготовлению и ремонту одежды', 'world:textile/20'),
  ('obj:cloth_cutter', 1, 'essential', 'is_a', 'obj:specialist', 'закройщик — специалист, который размечает и вырезает детали изделия по выкройке', 'world:textile/20'),
  ('obj:pattern_template', 1, 'essential', 'is_a', 'obj:tool', 'лекало — шаблон детали изделия для разметки и проверки формы', 'world:textile/20'),
  ('obj:stitch', 1, 'essential', 'is_a', 'obj:part', 'стежок — один проход нити через материал между соседними проколами иглы', 'world:textile/20'),
  ('obj:buttonhole', 1, 'essential', 'is_a', 'obj:part', 'пуговичная петля — прорезь или петля на одежде, в которую входит пуговица', 'world:textile/20'),
  ('obj:bobbin', 1, 'essential', 'is_a', 'obj:part', 'шпулька — небольшая катушка для нити, устанавливаемая в челнок или шпульный колпачок швейной машины', 'world:textile/20'),
  ('obj:presser_foot', 1, 'essential', 'is_a', 'obj:part', 'прижимная лапка — деталь швейной машины, прижимающая материал к игольной пластине', 'world:textile/20'),
  ('obj:pin', 1, 'essential', 'is_a', 'obj:tool', 'булавка — тонкая металлическая игла с головкой, которой временно скрепляют детали и прикалывают выкройку к ткани', 'world:textile/20'),
  ('obj:measuring_tape', 1, 'essential', 'is_a', 'obj:tool', 'мерная лента — гибкий измерительный инструмент для определения размеров тела или материала', 'world:textile/20'),
  ('obj:basting', 1, 'essential', 'is_a', 'obj:activity', 'смётывание — временное соединение деталей редкими стежками перед окончательным шитьём', 'world:textile/20'),
  ('obj:cloth_cutting', 1, 'essential', 'is_a', 'obj:activity', 'раскрой — разметка и вырезание деталей изделия из материала', 'world:textile/20'),
  ('obj:needle', 2, 'fact', 'fact', '', 'При ручном шитье нить продевают в ушко иглы.', 'world:textile/20'),
  ('obj:sewing_machine', 2, 'fact', 'fact', '', 'Швейная машина образует строчку повторяющимися стежками.', 'world:textile/20'),
  ('obj:basting', 2, 'fact', 'fact', '', 'Смётывание облегчает примерку и последующее соединение деталей изделия.', 'world:textile/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:needle', 'world:textile/20'),
  ('dom:technology.textile', 'obj:thimble', 'world:textile/20'),
  ('dom:technology.textile', 'obj:atelier', 'world:textile/20'),
  ('dom:technology.textile', 'obj:scissors', 'world:textile/20'),
  ('dom:technology.textile', 'obj:tailor', 'world:textile/20'),
  ('dom:technology.textile', 'obj:cloth_cutter', 'world:textile/20'),
  ('dom:technology.textile', 'obj:pattern_template', 'world:textile/20'),
  ('dom:technology.textile', 'obj:stitch', 'world:textile/20'),
  ('dom:technology.textile', 'obj:buttonhole', 'world:textile/20'),
  ('dom:technology.textile', 'obj:bobbin', 'world:textile/20'),
  ('dom:technology.textile', 'obj:presser_foot', 'world:textile/20'),
  ('dom:technology.textile', 'obj:pin', 'world:textile/20'),
  ('dom:technology.textile', 'obj:measuring_tape', 'world:textile/20'),
  ('dom:technology.textile', 'obj:basting', 'world:textile/20'),
  ('dom:technology.textile', 'obj:cloth_cutting', 'world:textile/20');
