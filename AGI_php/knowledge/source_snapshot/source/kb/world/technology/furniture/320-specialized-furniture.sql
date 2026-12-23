-- Специализированные виды мебели, детали и методы мебельного проектирования.
-- Метка строк — source = 'world:furniture/320'. Источники: Большая российская энциклопедия,
-- статьи «Мебель» и «Деревообработка»; учебник «Технология», разделы о мебели и её проектировании.

DELETE FROM rita_concept WHERE source = 'world:furniture/320';
DELETE FROM rita_relation WHERE source = 'world:furniture/320';
DELETE FROM rita_essence WHERE source = 'world:furniture/320';
DELETE FROM rita_domain_member WHERE source = 'world:furniture/320';
DELETE FROM rita_lemma_cand WHERE source = 'world:furniture/320';

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('двухъярусный', 'ADJ', 'adj_full', NULL, NULL, 'confirmed', 'world:furniture/320', 'kb');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:folding_table', 'object', 'стол', 'складной', '', 'm', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:folding_chair', 'object', 'стул', 'складной', '', 'm', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:bunk_bed', 'object', 'кровать', 'двухъярусный', '', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:rocking_chair', 'object', 'кресло', 'качалка', '', 'n', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:bar_stool', 'object', 'стул', 'барный', '', 'm', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:sofa_bed', 'object', 'диван', 'раскладной', '', 'm', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:corner_sofa', 'object', 'диван', 'угловой', '', 'm', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:armrest', 'object', 'подлокотник', '', '', 'm', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:crossbar', 'object', 'перекладина', '', '', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:drawer_handle', 'object', 'ручка', 'ящичный', '', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:table_support', 'object', 'опора', '', 'стол:gen_sg', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:furniture_finish', 'object', 'отделка', 'мебельный', '', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:furniture_design', 'object', 'проектирование', 'мебельный', '', 'n', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:cutting_map', 'object', 'карта', '', 'раскрой:gen_sg', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:assembly_drawing', 'object', 'чертёж', 'сборочный', '', 'm', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:backrest', 'object', 'спинка', '', '', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:seat_pad', 'object', 'подушка', '', 'сиденье:gen_sg', 'f', 'kb', 'world:furniture/320', 'kb', NULL),
  ('obj:leg_glide', 'object', 'опора', 'скользящий', '', 'f', 'kb', 'world:furniture/320', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:folding_table', 'is_a', 'obj:table', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:folding_chair', 'is_a', 'obj:chair', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:bunk_bed', 'is_a', 'obj:bed', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:rocking_chair', 'is_a', 'obj:armchair', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:bar_stool', 'is_a', 'obj:stool', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:sofa_bed', 'is_a', 'obj:upholstered_furniture', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:corner_sofa', 'is_a', 'obj:upholstered_furniture', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:armrest', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:crossbar', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:drawer_handle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:table_support', 'is_a', 'obj:support', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:furniture_finish', 'is_a', 'obj:technological_process', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:furniture_design', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:cutting_map', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:assembly_drawing', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:backrest', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:seat_pad', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:leg_glide', 'is_a', 'obj:support', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:folding_table', 'has_part', 'obj:table_support', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:folding_table', 'used_for', 'act:work', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:folding_chair', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:bunk_bed', 'has_part', 'obj:bed_base', 2, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:rocking_chair', 'has_part', 'obj:armrest', 2, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:sofa_bed', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:corner_sofa', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:drawer', 'has_part', 'obj:drawer_handle', 1, 5, 'kb', 'world:furniture/320', 'kb'),
  ('obj:furniture_frame', 'has_part', 'obj:crossbar', NULL, 2, 'kb', 'world:furniture/320', 'kb'),
  ('obj:table_support', 'part_of', 'obj:folding_table', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:armrest', 'part_of', 'obj:rocking_chair', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:drawer_handle', 'part_of', 'obj:drawer', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:crossbar', 'part_of', 'obj:furniture_frame', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:furniture_finish', 'used_for', 'act:process', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:furniture_design', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:cutting_map', 'used_for', 'act:cut', NULL, 1, 'kb', 'world:furniture/320', 'kb'),
  ('obj:assembly_drawing', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:furniture/320', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:folding_table', 1, 'essential', 'is_a', 'obj:table', 'складной стол — стол с шарнирными или разъёмными частями, который можно уменьшить для хранения', 'world:furniture/320 — учебник «Технология», раздел «Мебель»'),
  ('obj:folding_chair', 1, 'essential', 'is_a', 'obj:chair', 'складной стул — стул с подвижными соединениями, который складывают для хранения и перевозки', 'world:furniture/320 — Большая российская энциклопедия, статья «Мебель»'),
  ('obj:bunk_bed', 1, 'essential', 'is_a', 'obj:bed', 'двухъярусная кровать — кровать с двумя спальными местами, расположенными одно над другим', 'world:furniture/320 — учебник «Технология», раздел «Мебель»'),
  ('obj:rocking_chair', 1, 'essential', 'is_a', 'obj:armchair', 'кресло-качалка — кресло с опорами, позволяющими плавно раскачиваться', 'world:furniture/320 — Большая российская энциклопедия, статья «Мебель»'),
  ('obj:bar_stool', 1, 'essential', 'is_a', 'obj:stool', 'барный стул — высокий стул для сидения у стойки', 'world:furniture/320 — справочник конструктора мебели'),
  ('obj:sofa_bed', 1, 'essential', 'is_a', 'obj:upholstered_furniture', 'раскладной диван — мягкая мебель, которую преобразуют из места для сидения в место для сна', 'world:furniture/320 — Большая российская энциклопедия, статья «Мебель»'),
  ('obj:corner_sofa', 1, 'essential', 'is_a', 'obj:upholstered_furniture', 'угловой диван — диван, части которого образуют угол и дают места для нескольких человек', 'world:furniture/320 — справочник конструктора мебели'),
  ('obj:armrest', 1, 'essential', 'is_a', 'obj:part', 'подлокотник — деталь кресла или дивана, на которую опираются рукой', 'world:furniture/320 — Большая российская энциклопедия, статья «Мебель»'),
  ('obj:crossbar', 1, 'essential', 'is_a', 'obj:part', 'перекладина — поперечная деталь каркаса, соединяющая или поддерживающая другие детали', 'world:furniture/320 — учебник «Технология», раздел «Соединение деталей»'),
  ('obj:drawer_handle', 1, 'essential', 'is_a', 'obj:part', 'ящичная ручка — деталь, за которую тянут фасад выдвижного ящика', 'world:furniture/320 — справочник мебельной фурнитуры'),
  ('obj:table_support', 1, 'essential', 'is_a', 'obj:support', 'опора стола — деталь, которая поддерживает столешницу и передаёт нагрузку на пол', 'world:furniture/320 — учебник «Технология», раздел «Мебель»'),
  ('obj:furniture_finish', 1, 'essential', 'is_a', 'obj:technological_process', 'мебельная отделка — обработка поверхности мебели для защиты и получения заданного внешнего вида', 'world:furniture/320 — учебник «Технология деревообработки»'),
  ('obj:furniture_design', 1, 'essential', 'is_a', 'obj:activity', 'мебельное проектирование — разработка конструкции, размеров и внешнего вида изделия', 'world:furniture/320 — учебник «Технология», раздел «Проектирование изделий»'),
  ('obj:cutting_map', 1, 'essential', 'is_a', 'obj:notion', 'карта раскроя — схема размещения деталей на листовом материале перед распилом', 'world:furniture/320 — учебник «Технология деревообработки»'),
  ('obj:assembly_drawing', 1, 'essential', 'is_a', 'obj:notion', 'сборочный чертёж — чертёж, показывающий взаимное положение деталей изделия и порядок их соединения', 'world:furniture/320 — учебник «Технология», раздел «Сборка изделий»'),
  ('obj:backrest', 1, 'essential', 'is_a', 'obj:part', 'спинка — деталь стула или кресла, которая поддерживает спину сидящего человека', 'world:furniture/320 — Большая российская энциклопедия, статья «Мебель»'),
  ('obj:seat_pad', 1, 'essential', 'is_a', 'obj:part', 'подушка сиденья — мягкая деталь, которую кладут на сиденье для повышения удобства', 'world:furniture/320 — справочник конструктора мебели'),
  ('obj:leg_glide', 1, 'essential', 'is_a', 'obj:support', 'скользящая опора — небольшая деталь на конце ножки, которая уменьшает трение при перемещении мебели', 'world:furniture/320 — справочник мебельной фурнитуры');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.furniture', 'obj:folding_table', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:folding_chair', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:bunk_bed', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:rocking_chair', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:bar_stool', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:sofa_bed', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:corner_sofa', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:armrest', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:crossbar', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:drawer_handle', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:table_support', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:furniture_finish', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:furniture_design', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:cutting_map', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:assembly_drawing', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:backrest', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:seat_pad', 'world:furniture/320'),
  ('dom:technology.furniture', 'obj:leg_glide', 'world:furniture/320');
