-- Клетка и ткани: деление, рост, регенерация и старение клетки.
-- Источники: OpenStax Biology 2e, разделы «The Cell Cycle» и «Meiosis»;
-- Campbell Biology, разделы «Cellular Reproduction», «Animal Development» и «Aging».
-- Числовые параметры не заданы: для этой темы нет согласованной величины сцены.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2el/10';
DELETE FROM rita_process_role WHERE process IN (
  'proc:cell_division', 'proc:mitosis', 'proc:mitosis_prophase', 'proc:mitosis_metaphase',
  'proc:mitosis_anaphase', 'proc:mitosis_telophase', 'proc:cytokinesis', 'proc:meiosis',
  'proc:tissue_growth', 'proc:regeneration', 'proc:cell_senescence'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:cell_division', 'proc:mitosis', 'proc:mitosis_prophase', 'proc:mitosis_metaphase',
  'proc:mitosis_anaphase', 'proc:mitosis_telophase', 'proc:cytokinesis', 'proc:meiosis',
  'proc:tissue_growth', 'proc:regeneration', 'proc:cell_senescence'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:cell_division', 'proc:mitosis', 'proc:mitosis_prophase', 'proc:mitosis_metaphase',
  'proc:mitosis_anaphase', 'proc:mitosis_telophase', 'proc:cytokinesis', 'proc:meiosis',
  'proc:tissue_growth', 'proc:regeneration', 'proc:cell_senescence'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:cell_division', 'proc:mitosis', 'proc:meiosis', 'proc:tissue_growth',
  'proc:regeneration', 'proc:cell_senescence'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mitosis', 'object', 'митоз', '', '', 'm', 'kb', 'world:dynamics/dk2el/10', 'kb', NULL),
  ('obj:tissue_growth', 'object', 'рост', 'тканевой', '', 'm', 'kb', 'world:dynamics/dk2el/10', 'kb', NULL),
  ('obj:regeneration', 'object', 'регенерация', '', '', 'f', 'kb', 'world:dynamics/dk2el/10', 'kb', NULL),
  ('obj:cell_senescence', 'object', 'старение', 'клеточный', '', 'n', 'kb', 'world:dynamics/dk2el/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mitosis', 'is_a', 'obj:cell_division', NULL, 1, 'kb', 'world:dynamics/dk2el/10', 'kb'),
  ('obj:tissue_growth', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2el/10', 'kb'),
  ('obj:regeneration', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2el/10', 'kb'),
  ('obj:cell_senescence', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2el/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mitosis', 1, 'essential', 'is_a', 'obj:cell_division', 'митоз — деление ядра и клетки, при котором из одной исходной клетки обычно образуются две генетически сходные дочерние клетки', 'world:dynamics/dk2el/10'),
  ('obj:tissue_growth', 1, 'essential', 'is_a', 'obj:process', 'тканевой рост — увеличение ткани за счёт деления клеток, их роста и изменения их специализации', 'world:dynamics/dk2el/10'),
  ('obj:regeneration', 1, 'essential', 'is_a', 'obj:process', 'регенерация — восстановление утраченных или повреждённых клеток и тканей', 'world:dynamics/dk2el/10'),
  ('obj:cell_senescence', 1, 'essential', 'is_a', 'obj:process', 'клеточное старение — стойкое изменение клетки, при котором она утрачивает способность к делению и сохраняет метаболическую активность', 'world:dynamics/dk2el/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:cell_division', 'world:dynamics/dk2el/10'),
  ('dom:science.biology', 'obj:mitosis', 'world:dynamics/dk2el/10'),
  ('dom:science.biology', 'obj:meiosis', 'world:dynamics/dk2el/10'),
  ('dom:science.biology', 'obj:tissue_growth', 'world:dynamics/dk2el/10'),
  ('dom:science.biology', 'obj:regeneration', 'world:dynamics/dk2el/10'),
  ('dom:science.biology', 'obj:cell_senescence', 'world:dynamics/dk2el/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:cell_division', 'деление клетки', 'life', 'одна исходная клетка проходит подготовку и разделяется с образованием дочерних клеток', 'world:dynamics/dk2el/10'),
  ('proc:mitosis', 'митоз', 'life', 'ядро клетки делится через последовательные стадии, после чего цитоплазма разделяется между дочерними клетками', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_prophase', 'профаза митоза', 'life', 'хромосомы конденсируются, формируется веретено деления и разрушается ядерная оболочка', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_metaphase', 'метафаза митоза', 'life', 'хромосомы выстраиваются в области экватора клетки и прикрепляются к веретену деления', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_anaphase', 'анафаза митоза', 'life', 'сестринские хроматиды расходятся к противоположным полюсам клетки', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_telophase', 'телофаза митоза', 'life', 'у двух наборов хромосом формируются дочерние ядра', 'world:dynamics/dk2el/10'),
  ('proc:cytokinesis', 'цитокинез', 'life', 'цитоплазма разделяется и образуются две дочерние клетки', 'world:dynamics/dk2el/10'),
  ('proc:meiosis', 'мейоз', 'life', 'клетка проходит два последовательных деления после одной репликации ДНК и образует клетки с уменьшенным набором хромосом', 'world:dynamics/dk2el/10'),
  ('proc:tissue_growth', 'рост ткани', 'life', 'ткань увеличивается за счёт согласованных деления, роста и дифференцировки клеток', 'world:dynamics/dk2el/10'),
  ('proc:regeneration', 'регенерация', 'life', 'повреждённая или утраченная часть живой ткани восстанавливается за счёт клеточного обновления и организации ткани', 'world:dynamics/dk2el/10'),
  ('proc:cell_senescence', 'старение клетки', 'life', 'клетка после ограниченного числа делений или повреждения переходит в устойчивое состояние старения и прекращает делиться', 'world:dynamics/dk2el/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:cell_division', 'object', 'obj:cell', 'исходная клетка'),
  ('proc:mitosis', 'object', 'obj:cell', 'делящаяся клетка'),
  ('proc:mitosis_prophase', 'object', 'obj:cell', 'клетка в профазе'),
  ('proc:mitosis_metaphase', 'object', 'obj:cell', 'клетка в метафазе'),
  ('proc:mitosis_anaphase', 'object', 'obj:cell', 'клетка в анафазе'),
  ('proc:mitosis_telophase', 'object', 'obj:cell', 'клетка в телофазе'),
  ('proc:cytokinesis', 'object', 'obj:cell', 'клетка при цитокинезе'),
  ('proc:meiosis', 'object', 'obj:cell', 'клетка, проходящая мейоз'),
  ('proc:tissue_growth', 'object', 'obj:tissue', 'растущая ткань'),
  ('proc:regeneration', 'object', 'obj:tissue', 'повреждённая ткань'),
  ('proc:cell_senescence', 'object', 'obj:cell', 'стареющая клетка');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:cell_division', 'is_a', 'proc:a_separation', 'исходная клетка разделяется на дочерние клетки', 'world:dynamics/dk2el/10'),
  ('proc:cell_division', 'is_a', 'proc:a_lifecycle', 'деление является стадией жизненного цикла клетки', 'world:dynamics/dk2el/10'),
  ('proc:cell_division', 'concept', 'obj:cell_division', NULL, 'world:dynamics/dk2el/10'),
  ('proc:cell_division', 'enables', 'proc:tissue_growth', 'увеличение числа клеток может поддерживать рост ткани', 'world:dynamics/dk2el/10'),
  ('proc:mitosis', 'is_a', 'proc:cell_division', 'митоз — частный вид деления клетки', 'world:dynamics/dk2el/10'),
  ('proc:mitosis', 'concept', 'obj:mitosis', NULL, 'world:dynamics/dk2el/10'),
  ('proc:mitosis', 'part_of', 'proc:cell_division', 'митоз составляет один из вариантов клеточного деления', 'world:dynamics/dk2el/10'),
  ('proc:mitosis', 'causes', 'proc:cytokinesis', 'деление ядра завершается разделением цитоплазмы', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_prophase', 'is_a', 'proc:mitosis', NULL, 'world:dynamics/dk2el/10'),
  ('proc:mitosis_prophase', 'part_of', 'proc:mitosis', 'первая стадия митоза', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_prophase', 'causes', 'proc:mitosis_metaphase', 'подготовка хромосом приводит к их выстраиванию', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_metaphase', 'is_a', 'proc:mitosis', NULL, 'world:dynamics/dk2el/10'),
  ('proc:mitosis_metaphase', 'part_of', 'proc:mitosis', 'вторая стадия митоза', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_metaphase', 'causes', 'proc:mitosis_anaphase', 'прикрепление хромосом позволяет хроматидам разойтись', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_anaphase', 'is_a', 'proc:mitosis', NULL, 'world:dynamics/dk2el/10'),
  ('proc:mitosis_anaphase', 'part_of', 'proc:mitosis', 'третья стадия митоза', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_anaphase', 'causes', 'proc:mitosis_telophase', 'расхождение хроматид предшествует формированию ядер', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_telophase', 'is_a', 'proc:mitosis', NULL, 'world:dynamics/dk2el/10'),
  ('proc:mitosis_telophase', 'part_of', 'proc:mitosis', 'четвёртая стадия митоза', 'world:dynamics/dk2el/10'),
  ('proc:mitosis_telophase', 'causes', 'proc:cytokinesis', 'формирование ядер предшествует разделению цитоплазмы', 'world:dynamics/dk2el/10'),
  ('proc:cytokinesis', 'is_a', 'proc:cell_division', NULL, 'world:dynamics/dk2el/10'),
  ('proc:cytokinesis', 'part_of', 'proc:mitosis', 'завершающая стадия митотического деления', 'world:dynamics/dk2el/10'),
  ('proc:cytokinesis', 'causes', 'proc:tissue_growth', 'образовавшиеся клетки могут войти в состав растущей ткани', 'world:dynamics/dk2el/10'),
  ('proc:meiosis', 'is_a', 'proc:cell_division', 'мейоз — особый вид деления клетки', 'world:dynamics/dk2el/10'),
  ('proc:meiosis', 'is_a', 'proc:a_separation', 'мейоз разделяет хромосомные наборы между дочерними клетками', 'world:dynamics/dk2el/10'),
  ('proc:meiosis', 'concept', 'obj:meiosis', NULL, 'world:dynamics/dk2el/10'),
  ('proc:tissue_growth', 'is_a', 'proc:growth', 'рост ткани — частный случай роста живой системы', 'world:dynamics/dk2el/10'),
  ('proc:tissue_growth', 'is_a', 'proc:a_growth', 'ткань увеличивается за счёт прироста клеток', 'world:dynamics/dk2el/10'),
  ('proc:tissue_growth', 'concept', 'obj:tissue_growth', NULL, 'world:dynamics/dk2el/10'),
  ('proc:regeneration', 'is_a', 'proc:a_transformation', 'повреждённая ткань превращается в восстановленную', 'world:dynamics/dk2el/10'),
  ('proc:regeneration', 'concept', 'obj:regeneration', NULL, 'world:dynamics/dk2el/10'),
  ('proc:regeneration', 'enables', 'proc:tissue_growth', 'восстановление ткани включает последующий прирост клеток', 'world:dynamics/dk2el/10'),
  ('proc:cell_senescence', 'is_a', 'proc:a_decay', 'способность клетки к делению убывает', 'world:dynamics/dk2el/10'),
  ('proc:cell_senescence', 'is_a', 'proc:a_lifecycle', 'старение клетки является стадией её жизненного цикла', 'world:dynamics/dk2el/10'),
  ('proc:cell_senescence', 'concept', 'obj:cell_senescence', NULL, 'world:dynamics/dk2el/10'),
  ('proc:cell_senescence', 'prevents', 'proc:cell_division', 'стареющая клетка прекращает делиться', 'world:dynamics/dk2el/10'),
  ('proc:cell_senescence', 'prevents', 'proc:regeneration', 'накопление стареющих клеток может ограничивать восстановление ткани', 'world:dynamics/dk2el/10'),
  ('proc:growth', 'causes', 'proc:tissue_growth', 'общий рост может проявляться ростом ткани', 'world:dynamics/dk2el/10'),
  ('proc:aging', 'causes', 'proc:cell_senescence', 'старение организма включает старение его клеток', 'world:dynamics/dk2el/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:cell_division', 'proc:a_separation', 'object.q', 'object.q', 'world:dynamics/dk2el/10'),
  ('proc:mitosis', 'proc:a_separation', 'object.q', 'object.q', 'world:dynamics/dk2el/10'),
  ('proc:meiosis', 'proc:a_separation', 'object.q', 'object.q', 'world:dynamics/dk2el/10'),
  ('proc:tissue_growth', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dk2el/10'),
  ('proc:regeneration', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dk2el/10'),
  ('proc:cell_senescence', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/dk2el/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:cell', 'неделящаяся', 'делящаяся', 'proc:cell_division', 'клетка вошла в клеточный цикл и начала деление', '', 1, 'world:dynamics/dk2el/10'),
  ('obj:cell', 'делящаяся', 'дочерние клетки', 'proc:mitosis', 'митоз и цитокинез завершились', '', 0, 'world:dynamics/dk2el/10'),
  ('obj:cell', 'активная', 'стареющая', 'proc:cell_senescence', 'клетка приобрела устойчивое состояние старения и прекратила делиться', '', 0, 'world:dynamics/dk2el/10'),
  ('obj:tissue', 'повреждённая', 'восстановленная', 'proc:regeneration', 'повреждённые клетки и структура ткани восстановились', '', 0, 'world:dynamics/dk2el/10'),
  ('obj:tissue', 'развивающаяся', 'выросшая', 'proc:tissue_growth', 'ткань достигла следующей стадии развития', '', 0, 'world:dynamics/dk2el/10');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:cell_division', 'делиться'), ('proc:cell_division', 'разделиться'),
  ('proc:mitosis', 'делиться'), ('proc:mitosis', 'разделиться'),
  ('proc:meiosis', 'делиться'), ('proc:meiosis', 'разделиться'),
  ('proc:tissue_growth', 'расти'), ('proc:tissue_growth', 'вырасти'),
  ('proc:regeneration', 'восстанавливаться'), ('proc:regeneration', 'восстановиться'),
  ('proc:cell_senescence', 'стареть'), ('proc:cell_senescence', 'состариться');

-- Качественные процессы не считают длительность или число клеток без входных данных.
-- Запуски для проверки одинаковой качественной сцены на двух средах:
-- php Rita/tools/dynamics.php --process=proc:mitosis --env=exec:earth_surface --roles=object:obj:cell
-- php Rita/tools/dynamics.php --process=proc:mitosis --env=exec:moon_surface --roles=object:obj:cell
