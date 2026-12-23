-- Живопись: понятия визуального языка, жанров, материалов и техник.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/70'.
-- Сведения: Большая российская энциклопедия, статьи «Гризайль», «Сфумато», «Колорит», «Пастель»;
-- учебник живописи, разделы «Основы изображения» и «Техники живописи».

DELETE FROM rita_concept WHERE source = 'world:painting/70';
DELETE FROM rita_relation WHERE source = 'world:painting/70';
DELETE FROM rita_essence WHERE source = 'world:painting/70';
DELETE FROM rita_domain_member WHERE source = 'world:painting/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:grisaille', 'object', 'гризайль', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:sfumato', 'object', 'сфумато', '', '', 'n', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:alla_prima', 'object', 'живопись', 'односеансный', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:coloristic', 'object', 'колорит', '', '', 'm', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:tonal_structure', 'object', 'строй', 'тональный', 'картина:gen_sg', 'm', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:painting_texture', 'object', 'фактура', 'живописный', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:painting_silhouette', 'object', 'силуэт', 'изобразительный', '', 'm', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:veduta', 'object', 'ведута', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:caricature', 'object', 'карикатура', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:monotype', 'object', 'монотипия', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:pastel', 'object', 'пастель', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:sepia', 'object', 'сепия', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:stained_glass_painting', 'object', 'роспись', 'витражный', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:painting_cartoon', 'object', 'картина', 'сатирический', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:painting_nude', 'object', 'ню', '', '', 'n', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:painting_study_head', 'object', 'штудия', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:painting_priming', 'object', 'проклейка', '', '', 'f', 'kb', 'world:painting/70', 'kb', NULL),
  ('obj:painting_layer', 'object', 'слой', 'красочный', '', 'm', 'kb', 'world:painting/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:grisaille', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:sfumato', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:alla_prima', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:coloristic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:tonal_structure', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_texture', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_silhouette', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:veduta', 'is_a', 'obj:art_genre', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:caricature', 'is_a', 'obj:art_genre', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:monotype', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:pastel', 'is_a', 'obj:paint', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:sepia', 'is_a', 'obj:paint', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:stained_glass_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_cartoon', 'is_a', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_nude', 'is_a', 'obj:art_genre', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_study_head', 'is_a', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_priming', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_layer', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_layer', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:coloristic', NULL, 2, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:painting_format', NULL, 3, 'kb', 'world:painting/70', 'kb'),
  ('obj:grisaille', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:sfumato', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:pastel', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:monotype', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_priming', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/70', 'kb'),
  ('obj:painting_layer', 'part_of', 'obj:painting_work', NULL, 1, 'kb', 'world:painting/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:grisaille', 1, 'essential', 'is_a', 'obj:painting', 'гризайль — живопись, выполненная оттенками одного цвета, обычно серого или коричневого', 'world:painting/70 — Большая российская энциклопедия, статья «Гризайль»'),
  ('obj:sfumato', 1, 'essential', 'is_a', 'obj:painting', 'сфумато — живописный приём с мягкими переходами между светом, тенью и цветом без резких контуров', 'world:painting/70 — Большая российская энциклопедия, статья «Сфумато»'),
  ('obj:alla_prima', 1, 'essential', 'is_a', 'obj:painting', 'односеансная живопись — техника, при которой картину пишут за один сеанс по сырому или свежему слою краски', 'world:painting/70 — учебник живописи'),
  ('obj:coloristic', 1, 'essential', 'is_a', 'obj:notion', 'колорит — согласованное сочетание цветов в произведении живописи', 'world:painting/70 — Большая российская энциклопедия, статья «Колорит»'),
  ('obj:tonal_structure', 1, 'essential', 'is_a', 'obj:notion', 'тональный строй картины — соотношение светлых и тёмных участков, организующее изображение', 'world:painting/70 — учебник изобразительного искусства'),
  ('obj:painting_texture', 1, 'essential', 'is_a', 'obj:notion', 'живописная фактура — вид и характер поверхности красочного слоя', 'world:painting/70 — учебник живописи'),
  ('obj:painting_silhouette', 1, 'essential', 'is_a', 'obj:notion', 'изобразительный силуэт — плоское очертание предмета, передающее его внешний контур', 'world:painting/70 — учебник изобразительного искусства'),
  ('obj:veduta', 1, 'essential', 'is_a', 'obj:art_genre', 'ведута — жанр живописи с точным изображением городского вида или архитектурного пространства', 'world:painting/70 — Большая российская энциклопедия, статья «Ведута»'),
  ('obj:caricature', 1, 'essential', 'is_a', 'obj:art_genre', 'карикатура — сатирическое изображение человека или явления с намеренным преувеличением характерных черт', 'world:painting/70 — Большая российская энциклопедия, статья «Карикатура»'),
  ('obj:monotype', 1, 'essential', 'is_a', 'obj:painting', 'монотипия — техника получения единственного оттиска изображения с гладкой печатной поверхности', 'world:painting/70 — Большая российская энциклопедия, статья «Монотипия»'),
  ('obj:pastel', 1, 'essential', 'is_a', 'obj:paint', 'пастель — краска в виде цветных сухих палочек из пигмента и связующего', 'world:painting/70 — Большая российская энциклопедия, статья «Пастель»'),
  ('obj:sepia', 1, 'essential', 'is_a', 'obj:paint', 'сепия — коричневая краска или материал для изображения в коричневой гамме', 'world:painting/70 — Большая российская энциклопедия, статья «Сепия»'),
  ('obj:stained_glass_painting', 1, 'essential', 'is_a', 'obj:painting', 'витражная роспись — живопись специальными красками по поверхности стекла', 'world:painting/70 — учебник декоративного искусства'),
  ('obj:painting_cartoon', 1, 'essential', 'is_a', 'obj:painting_work', 'сатирическая картина — произведение живописи, в котором действительность изображена с комическим преувеличением', 'world:painting/70 — Большая российская энциклопедия, статья «Карикатура»'),
  ('obj:painting_nude', 1, 'essential', 'is_a', 'obj:art_genre', 'ню — жанр изобразительного искусства, посвящённый изображению обнажённого человеческого тела', 'world:painting/70 — Большая российская энциклопедия, статья «Ню»'),
  ('obj:painting_study_head', 1, 'essential', 'is_a', 'obj:painting_work', 'штудия — учебное произведение, в котором художник подробно изучает отдельную часть или форму предмета', 'world:painting/70 — учебник живописи'),
  ('obj:painting_priming', 1, 'essential', 'is_a', 'obj:material', 'проклейка — слой клеевого состава, которым изолируют основу перед нанесением грунта', 'world:painting/70 — учебник живописи'),
  ('obj:painting_layer', 1, 'essential', 'is_a', 'obj:part_notion', 'красочный слой — слой краски на основе произведения живописи', 'world:painting/70 — учебник живописи');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.painting', 'obj:grisaille', 'world:painting/70'),
  ('dom:culture.painting', 'obj:sfumato', 'world:painting/70'),
  ('dom:culture.painting', 'obj:alla_prima', 'world:painting/70'),
  ('dom:culture.painting', 'obj:coloristic', 'world:painting/70'),
  ('dom:culture.painting', 'obj:tonal_structure', 'world:painting/70'),
  ('dom:culture.painting', 'obj:painting_texture', 'world:painting/70'),
  ('dom:culture.painting', 'obj:painting_silhouette', 'world:painting/70'),
  ('dom:culture.painting', 'obj:veduta', 'world:painting/70'),
  ('dom:culture.painting', 'obj:caricature', 'world:painting/70'),
  ('dom:culture.painting', 'obj:monotype', 'world:painting/70'),
  ('dom:culture.painting', 'obj:pastel', 'world:painting/70'),
  ('dom:culture.painting', 'obj:sepia', 'world:painting/70'),
  ('dom:culture.painting', 'obj:stained_glass_painting', 'world:painting/70'),
  ('dom:culture.painting', 'obj:painting_cartoon', 'world:painting/70'),
  ('dom:culture.painting', 'obj:painting_nude', 'world:painting/70'),
  ('dom:culture.painting', 'obj:painting_study_head', 'world:painting/70'),
  ('dom:culture.painting', 'obj:painting_priming', 'world:painting/70'),
  ('dom:culture.painting', 'obj:painting_layer', 'world:painting/70');
