-- Дизайн: числовые правила набора, макета, экранного интерфейса и проверки решения.
-- Метка строк — source = 'world:design/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:design/100';
DELETE FROM rita_relation WHERE source = 'world:design/100';
DELETE FROM rita_essence WHERE source = 'world:design/100';
DELETE FROM rita_domain_member WHERE source = 'world:design/100';
DELETE FROM rita_measure WHERE source LIKE 'world:design/100%';

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru)
VALUES ('строка', 'gen_sg', 'строки', 'форма нужна для распознавания длины строки в вопросах о наборе');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:typographic_scale', 'object', 'шкала', 'типографический', '', 'f', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:line_length', 'object', 'длина', '', 'строка:gen_sg', 'f', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:line_spacing', 'object', 'интервал', 'межстрочный', '', 'm', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:layout_margin', 'object', 'отступ', 'макетный', '', 'm', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:print_bleed', 'object', 'выпуск', 'печатный', '', 'm', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:touch_target', 'object', 'область', 'сенсорный', 'касание:gen_sg', 'f', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:contrast_ratio_design', 'object', 'контрастность', '', '', 'f', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:pixel_density', 'object', 'плотность', '', 'пиксель:gen_pl', 'f', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:grid_column', 'object', 'колонка', 'модульный', '', 'f', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:color_temperature_design', 'object', 'температура', 'цветовой', '', 'f', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:font_weight_design', 'object', 'начертание', 'шрифтовой', '', 'n', 'kb', 'world:design/100', 'kb', NULL),
  ('obj:quiz_criterion_design', 'object', 'критерий', 'учебный дизайнерский', '', 'm', 'kb', 'world:design/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:typographic_scale', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:line_length', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:line_spacing', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:layout_margin', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:print_bleed', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:touch_target', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:contrast_ratio_design', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:pixel_density', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:grid_column', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:color_temperature_design', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:font_weight_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:quiz_criterion_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:typographic_scale', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:line_length', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:line_spacing', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:layout', 'has_part', 'obj:layout_margin', NULL, 3, 'kb', 'world:design/100', 'kb'),
  ('obj:layout', 'has_part', 'obj:print_bleed', NULL, 4, 'kb', 'world:design/100', 'kb'),
  ('obj:interface_design', 'has_part', 'obj:touch_target', NULL, 3, 'kb', 'world:design/100', 'kb'),
  ('obj:contrast_design', 'has_part', 'obj:contrast_ratio_design', NULL, 2, 'kb', 'world:design/100', 'kb'),
  ('obj:interface_design', 'has_part', 'obj:pixel_density', NULL, 4, 'kb', 'world:design/100', 'kb'),
  ('obj:grid_design', 'has_part', 'obj:grid_column', NULL, 3, 'kb', 'world:design/100', 'kb'),
  ('obj:color', 'has_part', 'obj:color_temperature_design', NULL, 2, 'kb', 'world:design/100', 'kb'),
  ('obj:font', 'has_part', 'obj:font_weight_design', NULL, 2, 'kb', 'world:design/100', 'kb'),
  ('obj:quiz_criterion_design', 'used_for', 'act:check', NULL, 1, 'kb', 'world:design/100', 'kb'),
  ('obj:design_testing', 'has_part', 'obj:quiz_criterion_design', NULL, 3, 'kb', 'world:design/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:typographic_scale', 1, 'essential', 'is_a', 'obj:notion', 'типографическая шкала — ряд размеров шрифта, связанных выбранным отношением для согласованного набора', 'world:design/100 — учебник типографики'),
  ('obj:line_length', 1, 'essential', 'is_a', 'obj:notion', 'длина строки — число знаков в одной строке набора', 'world:design/100 — Роберт Брингхёрст, «Основы стиля в типографике»'),
  ('obj:line_spacing', 1, 'essential', 'is_a', 'obj:notion', 'межстрочный интервал — расстояние между соседними строками набранного текста', 'world:design/100 — Роберт Брингхёрст, «Основы стиля в типографике»'),
  ('obj:layout_margin', 1, 'essential', 'is_a', 'obj:notion', 'макетный отступ — расстояние от края поля до размещённого в нём элемента', 'world:design/100 — учебник графического дизайна'),
  ('obj:print_bleed', 1, 'essential', 'is_a', 'obj:notion', 'печатный выпуск — продолжение изображения за линию обрезки листа', 'world:design/100 — справочник по допечатной подготовке'),
  ('obj:touch_target', 1, 'essential', 'is_a', 'obj:notion', 'сенсорная область касания — участок экрана, прикосновение к которому запускает действие интерфейса', 'world:design/100 — Apple Human Interface Guidelines, раздел «Buttons»'),
  ('obj:contrast_ratio_design', 1, 'essential', 'is_a', 'obj:feature', 'контрастность — числовое отношение светлоты переднего и заднего плана, по которому оценивают различимость текста', 'world:design/100 — W3C, WCAG 2.2, Success Criterion 1.4.3'),
  ('obj:pixel_density', 1, 'essential', 'is_a', 'obj:quantity', 'плотность пикселей — число пикселей на единицу длины экрана', 'world:design/100 — учебник цифровой графики'),
  ('obj:grid_column', 1, 'essential', 'is_a', 'obj:notion', 'модульная колонка — вертикальная часть сетки, по которой выравнивают элементы макета', 'world:design/100 — учебник графического дизайна'),
  ('obj:color_temperature_design', 1, 'essential', 'is_a', 'obj:quantity', 'цветовая температура — характеристика оттенка белого света, выраженная температурой в кельвинах', 'world:design/100 — справочник по освещению'),
  ('obj:font_weight_design', 1, 'essential', 'is_a', 'obj:notion', 'шрифтовое начертание — вариант рисунка шрифта, отличающийся толщиной или наклоном штрихов', 'world:design/100 — Большая российская энциклопедия, статья «Шрифт»'),
  ('obj:quiz_criterion_design', 1, 'essential', 'is_a', 'obj:notion', 'учебный дизайнерский критерий — признак, по которому ученик проверяет числовое правило или связь элементов в макете', 'world:design/100 — методика обучения проектированию');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:typographic_scale', 'common_ratio', 'отношение соседних ступеней типографической шкалы', 5, 4, 'раз', 'пример модульной шкалы: каждый следующий размер равен предыдущему, умноженному на 1,25', 'kb', 'world:design/100 — учебник типографики'),
  ('obj:line_length', 'recommended_characters', 'рекомендуемая длина строки', 60, 1, 'знак', 'ориентир для комфортного чтения сплошного текста; точный выбор зависит от шрифта и формата', 'kb', 'world:design/100 — Роберт Брингхёрст, «Основы стиля в типографике»'),
  ('obj:line_spacing', 'body_text_ratio', 'межстрочный интервал основного текста', 3, 2, 'раз', 'пример: расстояние между строками равно полутора размерам шрифта', 'kb', 'world:design/100 — Роберт Брингхёрст, «Основы стиля в типографике»'),
  ('obj:layout_margin', 'a4_left_margin', 'левый отступ листа А4 для текстового макета', 20, 1, 'мм', 'типичный запас для печатного макета; конкретное значение задаёт проект и способ переплёта', 'kb', 'world:design/100 — учебник графического дизайна'),
  ('obj:print_bleed', 'standard_bleed', 'типичный выпуск за обрез', 3, 1, 'мм', 'запас изображения за линию обрезки для распространённого листового печатного заказа', 'kb', 'world:design/100 — справочник по допечатной подготовке'),
  ('obj:touch_target', 'apple_minimum_side', 'минимальная сторона сенсорной области', 44, 1, 'px', 'рекомендация Apple для элементов управления на сенсорном экране', 'kb', 'world:design/100 — Apple Human Interface Guidelines, раздел «Buttons»'),
  ('obj:contrast_ratio_design', 'normal_text_minimum', 'минимальная контрастность обычного текста', 9, 2, 'раз', 'требование WCAG для обычного текста и фона: не менее 4,5 к 1', 'kb', 'world:design/100 — W3C, WCAG 2.2, Success Criterion 1.4.3'),
  ('obj:contrast_ratio_design', 'large_text_minimum', 'минимальная контрастность крупного текста', 3, 1, 'раз', 'требование WCAG для крупного текста и фона: не менее 3 к 1', 'kb', 'world:design/100 — W3C, WCAG 2.2, Success Criterion 1.4.3'),
  ('obj:pixel_density', 'css_reference_density', 'эталонная плотность пикселей CSS', 96, 1, 'dpi', 'эталонное значение CSS для физического дюйма; плотность реального экрана может отличаться', 'kb', 'world:design/100 — W3C, CSS Values and Units, раздел «Absolute lengths»'),
  ('obj:grid_column', 'common_web_columns', 'число колонок распространённой веб-сетки', 12, 1, 'колонка', 'двенадцатиколоночная сетка позволяет делить поле на половины, трети и четверти', 'kb', 'world:design/100 — учебник веб-дизайна'),
  ('obj:color_temperature_design', 'daylight_white_point', 'цветовая температура точки белого дневного света', 6500, 1, 'K', 'значение D65 применяют как стандартный белый в sRGB и цифровой графике', 'kb', 'world:design/100 — IEC 61966-2-1, цветовое пространство sRGB'),
  ('obj:font_weight_design', 'css_normal_weight', 'числовое значение обычного начертания CSS', 400, 1, '—', 'в шкале CSS значение 400 соответствует обычному начертанию шрифта', 'kb', 'world:design/100 — W3C, CSS Fonts, раздел «font-weight»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.design', 'obj:typographic_scale', 'world:design/100'),
  ('dom:culture.design', 'obj:line_length', 'world:design/100'),
  ('dom:culture.design', 'obj:line_spacing', 'world:design/100'),
  ('dom:culture.design', 'obj:layout_margin', 'world:design/100'),
  ('dom:culture.design', 'obj:print_bleed', 'world:design/100'),
  ('dom:culture.design', 'obj:touch_target', 'world:design/100'),
  ('dom:culture.design', 'obj:contrast_ratio_design', 'world:design/100'),
  ('dom:culture.design', 'obj:pixel_density', 'world:design/100'),
  ('dom:culture.design', 'obj:grid_column', 'world:design/100'),
  ('dom:culture.design', 'obj:color_temperature_design', 'world:design/100'),
  ('dom:culture.design', 'obj:font_weight_design', 'world:design/100'),
  ('dom:culture.design', 'obj:quiz_criterion_design', 'world:design/100');
