-- Живопись: новые понятия о содержании картины, жанрах, средствах изображения и техниках.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/60'.
-- Сведения: Большая российская энциклопедия, статьи «Живопись», «Пленэр», «Светотень», «Перспектива»;
-- учебник изобразительного искусства, разделы «Композиция» и «Техники живописи».

DELETE FROM rita_concept WHERE source = 'world:painting/60';
DELETE FROM rita_relation WHERE source = 'world:painting/60';
DELETE FROM rita_essence WHERE source = 'world:painting/60';
DELETE FROM rita_domain_member WHERE source = 'world:painting/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:painting_theme', 'object', 'тема', '', 'живопись:gen_sg', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:painting_motif', 'object', 'мотив', '', 'живопись:gen_sg', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:painting_subject', 'object', 'сюжет', '', 'живопись:gen_sg', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:painting_format', 'object', 'формат', '', 'картина:gen_sg', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:painting_study', 'object', 'этюд', 'живописный', '', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:plein_air', 'object', 'пленэр', '', '', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:underpainting', 'object', 'подмалёвок', '', '', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:glaze_painting', 'object', 'лессировка', '', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:dry_brush', 'object', 'кисть', 'сухой', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:brushstroke', 'object', 'мазок', '', '', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:chiaroscuro', 'object', 'светотень', '', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:linear_perspective', 'object', 'перспектива', 'линейный', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:aerial_perspective', 'object', 'перспектива', 'воздушный', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:marine_genre', 'object', 'жанр', 'морской', '', 'm', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:decorative_painting', 'object', 'живопись', 'декоративный', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:monumental_painting', 'object', 'живопись', 'монументальный', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:icon_painting', 'object', 'живопись', 'иконописный', '', 'f', 'kb', 'world:painting/60', 'kb', NULL),
  ('obj:encaustic', 'object', 'энкаустика', '', '', 'f', 'kb', 'world:painting/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:painting_theme', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:painting_motif', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:painting_subject', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:painting_format', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:painting_study', 'is_a', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:plein_air', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:underpainting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:glaze_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:dry_brush', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:brushstroke', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:chiaroscuro', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:linear_perspective', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:aerial_perspective', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:marine_genre', 'is_a', 'obj:art_genre', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:decorative_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:monumental_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:icon_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb'),
  ('obj:encaustic', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:painting_theme', 1, 'essential', 'is_a', 'obj:notion', 'тема живописи — круг явлений и мыслей, который раскрывает произведение', 'world:painting/60 — Большая российская энциклопедия, статья «Тема»'),
  ('obj:painting_theme', 2, 'fact', 'fact', '', 'Тема картины может быть связана с природой, человеком, историческим событием или повседневной жизнью.', 'world:painting/60 — учебник изобразительного искусства'),
  ('obj:painting_motif', 1, 'essential', 'is_a', 'obj:notion', 'мотив живописи — повторяющийся образ или элемент, который помогает раскрыть тему произведения', 'world:painting/60 — учебник изобразительного искусства'),
  ('obj:painting_subject', 1, 'essential', 'is_a', 'obj:notion', 'сюжет живописи — событие или действие, изображённое в произведении', 'world:painting/60 — Большая российская энциклопедия, статья «Сюжет»'),
  ('obj:painting_format', 1, 'essential', 'is_a', 'obj:notion', 'формат картины — соотношение размеров и ориентация произведения на плоскости', 'world:painting/60 — учебник изобразительного искусства'),
  ('obj:painting_study', 1, 'essential', 'is_a', 'obj:painting_work', 'живописный этюд — произведение живописи, выполненное с натуры для изучения предмета, состояния или мотива', 'world:painting/60 — Большая российская энциклопедия, статья «Этюд»'),
  ('obj:painting_study', 2, 'fact', 'fact', '', 'Этюд часто служит подготовительным материалом для большой картины.', 'world:painting/60 — учебник изобразительного искусства'),
  ('obj:plein_air', 1, 'essential', 'is_a', 'obj:painting', 'пленэр — живопись на открытом воздухе, при естественном освещении', 'world:painting/60 — Большая российская энциклопедия, статья «Пленэр»'),
  ('obj:plein_air', 2, 'fact', 'fact', '', 'Работа на пленэре помогает художнику наблюдать изменения естественного света и цвета.', 'world:painting/60 — учебник живописи'),
  ('obj:underpainting', 1, 'essential', 'is_a', 'obj:painting', 'подмалёвок — первоначальный слой живописи, в котором намечают основные отношения тона и цвета', 'world:painting/60 — учебник живописи'),
  ('obj:glaze_painting', 1, 'essential', 'is_a', 'obj:painting', 'лессировка — техника живописи, в которой прозрачные слои краски наносят поверх высохшего слоя', 'world:painting/60 — учебник живописи'),
  ('obj:dry_brush', 1, 'essential', 'is_a', 'obj:painting', 'сухая кисть — техника нанесения небольшого количества краски почти сухой кистью по поверхности', 'world:painting/60 — учебник живописи'),
  ('obj:brushstroke', 1, 'essential', 'is_a', 'obj:notion', 'мазок — отдельный след кисти или другого инструмента на красочном слое', 'world:painting/60 — учебник живописи'),
  ('obj:brushstroke', 2, 'fact', 'fact', '', 'Форма, направление и плотность мазков влияют на фактуру живописной поверхности.', 'world:painting/60 — учебник живописи'),
  ('obj:chiaroscuro', 1, 'essential', 'is_a', 'obj:notion', 'светотень — распределение света и тени на изображаемых предметах и в картине', 'world:painting/60 — Большая российская энциклопедия, статья «Светотень»'),
  ('obj:linear_perspective', 1, 'essential', 'is_a', 'obj:notion', 'линейная перспектива — способ изображать пространство, при котором параллельные линии направляются к точкам схода', 'world:painting/60 — Большая российская энциклопедия, статья «Перспектива»'),
  ('obj:aerial_perspective', 1, 'essential', 'is_a', 'obj:notion', 'воздушная перспектива — способ передавать глубину пространства изменением цвета, контраста и чёткости предметов', 'world:painting/60 — Большая российская энциклопедия, статья «Перспектива»'),
  ('obj:marine_genre', 1, 'essential', 'is_a', 'obj:art_genre', 'морской жанр — жанр живописи, в котором изображают море и связанные с ним сцены', 'world:painting/60 — Большая российская энциклопедия, статья «Маринистика»'),
  ('obj:decorative_painting', 1, 'essential', 'is_a', 'obj:painting', 'декоративная живопись — живопись, в которой изображение служит художественному оформлению предмета или пространства', 'world:painting/60 — Большая российская энциклопедия, статья «Декоративное искусство»'),
  ('obj:monumental_painting', 1, 'essential', 'is_a', 'obj:painting', 'монументальная живопись — живопись, связанная с архитектурой и рассчитанная на значительное пространство', 'world:painting/60 — Большая российская энциклопедия, статья «Монументальное искусство»'),
  ('obj:icon_painting', 1, 'essential', 'is_a', 'obj:painting', 'иконописная живопись — живопись, создающая изображения святых и религиозных сцен по установленной традиции', 'world:painting/60 — Большая российская энциклопедия, статья «Иконопись»'),
  ('obj:encaustic', 1, 'essential', 'is_a', 'obj:painting', 'энкаустика — живопись красками, в которых связующим служит воск', 'world:painting/60 — Большая российская энциклопедия, статья «Энкаустика»'),
  ('obj:encaustic', 2, 'fact', 'fact', '', 'В энкаустике краску наносят в расплавленном или размягчённом состоянии и затем закрепляют нагреванием.', 'world:painting/60 — Большая российская энциклопедия, статья «Энкаустика»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.painting', 'obj:painting_theme', 'world:painting/60'),
  ('dom:culture.painting', 'obj:painting_motif', 'world:painting/60'),
  ('dom:culture.painting', 'obj:painting_subject', 'world:painting/60'),
  ('dom:culture.painting', 'obj:painting_format', 'world:painting/60'),
  ('dom:culture.painting', 'obj:painting_study', 'world:painting/60'),
  ('dom:culture.painting', 'obj:plein_air', 'world:painting/60'),
  ('dom:culture.painting', 'obj:underpainting', 'world:painting/60'),
  ('dom:culture.painting', 'obj:glaze_painting', 'world:painting/60'),
  ('dom:culture.painting', 'obj:dry_brush', 'world:painting/60'),
  ('dom:culture.painting', 'obj:brushstroke', 'world:painting/60'),
  ('dom:culture.painting', 'obj:chiaroscuro', 'world:painting/60'),
  ('dom:culture.painting', 'obj:linear_perspective', 'world:painting/60'),
  ('dom:culture.painting', 'obj:aerial_perspective', 'world:painting/60'),
  ('dom:culture.painting', 'obj:marine_genre', 'world:painting/60'),
  ('dom:culture.painting', 'obj:decorative_painting', 'world:painting/60'),
  ('dom:culture.painting', 'obj:monumental_painting', 'world:painting/60'),
  ('dom:culture.painting', 'obj:icon_painting', 'world:painting/60'),
  ('dom:culture.painting', 'obj:encaustic', 'world:painting/60');
