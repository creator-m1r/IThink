-- Живопись: новые понятия о видах произведений, композиции и материалах.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/170'.
-- Сведения: Большая российская энциклопедия, статьи «Триптих», «Монументальная живопись», «Лак»;
-- учебник изобразительного искусства, разделы «Композиция», «Живописные материалы» и «Перспектива».

DELETE FROM rita_concept WHERE source = 'world:painting/170';
DELETE FROM rita_relation WHERE source = 'world:painting/170';
DELETE FROM rita_essence WHERE source = 'world:painting/170';
DELETE FROM rita_domain_member WHERE source = 'world:painting/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:triptych', 'object', 'триптих', '', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:diptych', 'object', 'диптих', '', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:polyptych', 'object', 'полиптих', '', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:mural_painting', 'object', 'живопись', 'монументальный', '', 'f', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:panel_painting', 'object', 'живопись', 'станковый', '', 'f', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:cartoon_art', 'object', 'картон', 'художественный', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:color_circle', 'object', 'круг', 'цветовой', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:local_color', 'object', 'цвет', 'локальный', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:tonal_relation', 'object', 'отношение', 'тональный', '', 'n', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:brushstroke_art', 'object', 'мазок', 'живописный', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:composition_scheme', 'object', 'схема', 'композиционный', '', 'f', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:foreground_art', 'object', 'план', 'передний', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:middle_ground_art', 'object', 'план', 'средний', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:background_art', 'object', 'план', 'задний', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:varnish_material', 'object', 'лак', 'художественный', '', 'm', 'kb', 'world:painting/170', 'kb', NULL),
  ('obj:canvas_stretcher', 'object', 'подрамник', '', '', 'm', 'kb', 'world:painting/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:triptych', 'is_a', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:diptych', 'is_a', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:polyptych', 'is_a', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:mural_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:panel_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:cartoon_art', 'is_a', 'obj:drawing_art', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:color_circle', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:local_color', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:tonal_relation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:brushstroke_art', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:composition_scheme', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:foreground_art', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:middle_ground_art', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:background_art', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:varnish_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:canvas_stretcher', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:triptych', 'has_part', 'obj:painting_work', 3, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:diptych', 'has_part', 'obj:painting_work', 2, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:polyptych', 'has_part', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:painting_format', NULL, 18, 'kb', 'world:painting/170', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:brushstroke_art', NULL, 19, 'kb', 'world:painting/170', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:composition_scheme', NULL, 20, 'kb', 'world:painting/170', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:foreground_art', NULL, 21, 'kb', 'world:painting/170', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:middle_ground_art', NULL, 22, 'kb', 'world:painting/170', 'kb'),
  ('obj:painting_work', 'has_quality', 'obj:background_art', NULL, 23, 'kb', 'world:painting/170', 'kb'),
  ('obj:canvas_stretcher', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:color_circle', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:brushstroke_art', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:varnish_material', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/170', 'kb'),
  ('obj:canvas_stretcher', 'used_for', 'act:work', NULL, 1, 'kb', 'world:painting/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:triptych', 1, 'essential', 'is_a', 'obj:painting_work', 'триптих — произведение живописи из трёх частей, связанных общей темой или композицией', 'world:painting/170 — Большая российская энциклопедия, статья «Триптих»'),
  ('obj:triptych', 2, 'fact', 'fact', '', 'Части триптиха могут быть соединены шарнирами или размещены рядом.', 'world:painting/170 — учебник изобразительного искусства, раздел «Виды произведений»'),
  ('obj:diptych', 1, 'essential', 'is_a', 'obj:painting_work', 'диптих — произведение живописи из двух частей, объединённых замыслом', 'world:painting/170 — Большая российская энциклопедия, статья «Диптих»'),
  ('obj:polyptych', 1, 'essential', 'is_a', 'obj:painting_work', 'полиптих — произведение живописи из нескольких частей, образующих единое целое', 'world:painting/170 — Большая российская энциклопедия, статья «Полиптих»'),
  ('obj:mural_painting', 1, 'essential', 'is_a', 'obj:painting', 'монументальная живопись — живопись, связанная с архитектурой и предназначенная для стен или других частей здания', 'world:painting/170 — Большая российская энциклопедия, статья «Монументальная живопись»'),
  ('obj:panel_painting', 1, 'essential', 'is_a', 'obj:painting', 'станковая живопись — живопись, создаваемая как самостоятельное произведение на отдельной основе', 'world:painting/170 — Большая российская энциклопедия, статья «Станковая живопись»'),
  ('obj:cartoon_art', 1, 'essential', 'is_a', 'obj:drawing_art', 'художественный картон — подготовительный рисунок в натуральную величину для будущей росписи или произведения', 'world:painting/170 — Большая российская энциклопедия, статья «Картон»'),
  ('obj:color_circle', 1, 'essential', 'is_a', 'obj:notion', 'цветовой круг — схема расположения цветов, показывающая их взаимное родство и противопоставление', 'world:painting/170 — учебник изобразительного искусства, раздел «Цвет»'),
  ('obj:local_color', 1, 'essential', 'is_a', 'obj:notion', 'локальный цвет — основной цвет предмета, воспринимаемый без учёта освещения и отражений', 'world:painting/170 — учебник живописи, раздел «Цвет в живописи»'),
  ('obj:tonal_relation', 1, 'essential', 'is_a', 'obj:notion', 'тональное отношение — соотношение светлоты и темноты участков изображения', 'world:painting/170 — учебник изобразительного искусства, раздел «Светотень»'),
  ('obj:brushstroke_art', 1, 'essential', 'is_a', 'obj:part_notion', 'живописный мазок — отдельный след кисти с краской на поверхности произведения', 'world:painting/170 — учебник живописи, раздел «Техника письма»'),
  ('obj:composition_scheme', 1, 'essential', 'is_a', 'obj:notion', 'композиционная схема — условный план размещения основных элементов произведения', 'world:painting/170 — учебник изобразительного искусства, раздел «Композиция»'),
  ('obj:foreground_art', 1, 'essential', 'is_a', 'obj:notion', 'передний план — ближайшая к зрителю часть пространства в изображении', 'world:painting/170 — учебник изобразительного искусства, раздел «Перспектива»'),
  ('obj:middle_ground_art', 1, 'essential', 'is_a', 'obj:notion', 'средний план — часть пространства между передним и задним планами изображения', 'world:painting/170 — учебник изобразительного искусства, раздел «Перспектива»'),
  ('obj:background_art', 1, 'essential', 'is_a', 'obj:notion', 'задний план — наиболее удалённая от зрителя часть пространства в изображении', 'world:painting/170 — учебник изобразительного искусства, раздел «Перспектива»'),
  ('obj:varnish_material', 1, 'essential', 'is_a', 'obj:material', 'художественный лак — прозрачный материал, которым покрывают высохший красочный слой для защиты и изменения блеска', 'world:painting/170 — Большая российская энциклопедия, статья «Лаки»'),
  ('obj:canvas_stretcher', 1, 'essential', 'is_a', 'obj:part_notion', 'подрамник — рамочная основа, на которую натягивают холст', 'world:painting/170 — учебник живописи, раздел «Основы живописи»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.painting', 'obj:triptych', 'world:painting/170'),
  ('dom:culture.painting', 'obj:diptych', 'world:painting/170'),
  ('dom:culture.painting', 'obj:polyptych', 'world:painting/170'),
  ('dom:culture.painting', 'obj:mural_painting', 'world:painting/170'),
  ('dom:culture.painting', 'obj:panel_painting', 'world:painting/170'),
  ('dom:culture.painting', 'obj:cartoon_art', 'world:painting/170'),
  ('dom:culture.painting', 'obj:color_circle', 'world:painting/170'),
  ('dom:culture.painting', 'obj:local_color', 'world:painting/170'),
  ('dom:culture.painting', 'obj:tonal_relation', 'world:painting/170'),
  ('dom:culture.painting', 'obj:brushstroke_art', 'world:painting/170'),
  ('dom:culture.painting', 'obj:composition_scheme', 'world:painting/170'),
  ('dom:culture.painting', 'obj:foreground_art', 'world:painting/170'),
  ('dom:culture.painting', 'obj:middle_ground_art', 'world:painting/170'),
  ('dom:culture.painting', 'obj:background_art', 'world:painting/170'),
  ('dom:culture.painting', 'obj:varnish_material', 'world:painting/170'),
  ('dom:culture.painting', 'obj:canvas_stretcher', 'world:painting/170');
