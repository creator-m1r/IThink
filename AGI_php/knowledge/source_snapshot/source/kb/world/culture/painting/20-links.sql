-- Живопись: связи техники и материалов художника — из чего состоят краски, для чего служат инструменты,
-- из каких материалов сделаны кисти, мольберт и подрамник, чем различаются техники.
-- Новые понятия — пигмент, связующее вещество, льняное масло, растворитель, подрамник, мастихин, темпера, акрил, грунт.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/20'.
-- Исполнитель дорожки «Живопись», задача 2.

DELETE FROM rita_concept WHERE source = 'world:painting/20';
DELETE FROM rita_relation WHERE source = 'world:painting/20';
DELETE FROM rita_essence WHERE source = 'world:painting/20';
DELETE FROM rita_domain_member WHERE source = 'world:painting/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:pigment', 'object', 'пигмент', '', '', 'm', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:binder', 'object', 'вещество', 'связующий', '', 'n', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:linseed_oil', 'object', 'масло', 'льняной', '', 'n', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:solvent', 'object', 'растворитель', '', '', 'm', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:stretcher', 'object', 'подрамник', '', '', 'm', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:palette_knife', 'object', 'мастихин', '', '', 'm', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:tempera', 'object', 'темпера', '', '', 'f', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:acrylic', 'object', 'акрил', '', '', 'm', 'kb', 'world:painting/20', 'kb', NULL),
  ('obj:ground', 'object', 'грунт', '', '', 'm', 'kb', 'world:painting/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pigment', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:binder', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:linseed_oil', 'is_a', 'obj:vegetable_oil', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:solvent', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:stretcher', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:palette_knife', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:tempera', 'is_a', 'obj:paint', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:acrylic', 'is_a', 'obj:paint', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:ground', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:painting/20', 'kb'),

  ('obj:watercolor', 'made_from', 'obj:pigment', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:watercolor', 'made_from', 'obj:binder', NULL, 2, 'kb', 'world:painting/20', 'kb'),
  ('obj:watercolor', 'made_from', 'obj:water', NULL, 3, 'kb', 'world:painting/20', 'kb'),
  ('obj:gouache', 'made_from', 'obj:pigment', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:gouache', 'made_from', 'obj:binder', NULL, 2, 'kb', 'world:painting/20', 'kb'),
  ('obj:gouache', 'made_from', 'obj:water', NULL, 3, 'kb', 'world:painting/20', 'kb'),
  ('obj:oil_painting', 'made_from', 'obj:pigment', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:oil_painting', 'made_from', 'obj:linseed_oil', NULL, 2, 'kb', 'world:painting/20', 'kb'),
  ('obj:fresco', 'made_from', 'obj:pigment', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:tempera', 'made_from', 'obj:pigment', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:tempera', 'made_from', 'obj:binder', NULL, 2, 'kb', 'world:painting/20', 'kb'),
  ('obj:tempera', 'made_from', 'obj:water', NULL, 3, 'kb', 'world:painting/20', 'kb'),
  ('obj:acrylic', 'made_from', 'obj:pigment', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:acrylic', 'made_from', 'obj:binder', NULL, 2, 'kb', 'world:painting/20', 'kb'),
  ('obj:acrylic', 'made_from', 'obj:water', NULL, 3, 'kb', 'world:painting/20', 'kb'),
  ('obj:mosaic', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:mosaic', 'made_of', 'obj:ceramic', NULL, 2, 'kb', 'world:painting/20', 'kb'),

  ('obj:brush', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:brush', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:painting/20', 'kb'),
  ('obj:brush', 'has_part', 'obj:handle', 1, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:palette_knife', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:palette_knife', 'has_part', 'obj:handle', 1, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:stretcher', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:painting/20', 'kb'),

  ('obj:pigment', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:binder', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:solvent', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:ground', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:stretcher', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:brush', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:palette', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:palette_knife', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:easel', 'used_for', 'act:work', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:watercolor', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:gouache', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:oil_painting', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:fresco', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:mosaic', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:tempera', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb'),
  ('obj:acrylic', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pigment', 1, 'essential', 'is_a', 'obj:material', 'пигмент — мелкий порошок красящего вещества, который придаёт краске цвет', 'world:painting/20 — Большая российская энциклопедия, статья «Пигменты»'),
  ('obj:pigment', 2, 'fact', 'fact', '', 'Пигменты бывают минеральными и органическими; их смешивают со связующим, чтобы получить краску.', 'world:painting/20 — Большая российская энциклопедия, статья «Пигменты»'),
  ('obj:binder', 1, 'essential', 'is_a', 'obj:material', 'связующее вещество — компонент краски, который соединяет частицы пигмента и удерживает их на поверхности', 'world:painting/20 — Большая российская энциклопедия, статья «Связующее вещество»'),
  ('obj:binder', 2, 'fact', 'fact', '', 'Связующим для акварели служит клей растительного происхождения, для масляной живописи — растительное масло.', 'world:painting/20 — учебное пособие по живописи, раздел «Материалы живописи»'),
  ('obj:linseed_oil', 1, 'essential', 'is_a', 'obj:vegetable_oil', 'льняное масло — растительное масло из семян льна, которое служит связующим в масляной живописи', 'world:painting/20 — Большая российская энциклопедия, статья «Льняное масло»'),
  ('obj:linseed_oil', 2, 'fact', 'fact', '', 'При высыхании льняное масло образует прочную плёнку, которая закрепляет пигмент на основе.', 'world:painting/20 — учебное пособие по живописи, раздел «Масляные краски»'),
  ('obj:solvent', 1, 'essential', 'is_a', 'obj:material', 'растворитель — летучая жидкость, которая разжижает краску и растворяет связующее', 'world:painting/20 — Большая российская энциклопедия, статья «Растворители»'),
  ('obj:solvent', 2, 'fact', 'fact', '', 'Растворитель испаряется после нанесения краски и не остаётся в красочном слое.', 'world:painting/20 — учебное пособие по живописи, раздел «Материалы живописи»'),
  ('obj:stretcher', 1, 'essential', 'is_a', 'obj:part_notion', 'подрамник — деревянная рама, на которую натягивают холст', 'world:painting/20 — Большая российская энциклопедия, статья «Подрамник»'),
  ('obj:stretcher', 2, 'fact', 'fact', '', 'Холст натягивают на подрамник и закрепляют с обратной стороны.', 'world:painting/20 — учебное пособие по живописи, раздел «Основа для живописи»'),
  ('obj:palette_knife', 1, 'essential', 'is_a', 'obj:tool', 'мастихин — упругая стальная лопатка, которой наносят и смешивают краску на холсте', 'world:painting/20 — Большая российская энциклопедия, статья «Мастихин»'),
  ('obj:palette_knife', 2, 'fact', 'fact', '', 'Мастихином также счищают краску с палитры.', 'world:painting/20 — учебное пособие по живописи, раздел «Инструменты художника»'),
  ('obj:tempera', 1, 'essential', 'is_a', 'obj:paint', 'темпера — краска, в которой пигмент соединён с водорастворимым связующим, например яичным желтком', 'world:painting/20 — Большая российская энциклопедия, статья «Темпера»'),
  ('obj:tempera', 2, 'fact', 'fact', '', 'Темперой писали иконы и картины до распространения масляной живописи.', 'world:painting/20 — Большая российская энциклопедия, статья «Темпера»'),
  ('obj:acrylic', 1, 'essential', 'is_a', 'obj:paint', 'акрил — краска на основе акриловой смолы, которая после высыхания образует прочную плёнку', 'world:painting/20 — Большая российская энциклопедия, статья «Акриловые краски»'),
  ('obj:acrylic', 2, 'fact', 'fact', '', 'Акриловые краски разводят водой и быстро высыхают.', 'world:painting/20 — учебное пособие по живописи, раздел «Современные краски»'),
  ('obj:ground', 1, 'essential', 'is_a', 'obj:material', 'грунт — состав, которым покрывают основу, чтобы краска не впитывалась и держалась прочнее', 'world:painting/20 — Большая российская энциклопедия, статья «Грунт»'),
  ('obj:ground', 2, 'fact', 'fact', '', 'Грунт наносят на холст, дерево или картон перед живописью.', 'world:painting/20 — учебное пособие по живописи, раздел «Основа для живописи»'),
  ('obj:pigment', 3, 'fact', 'fact', '', 'Минеральные пигменты получают из природных минералов, а органические — из растений и животных.', 'world:painting/20 — Большая российская энциклопедия, статья «Пигменты»'),
  ('obj:gouache', 3, 'fact', 'fact', '', 'В гуашь добавляют белила, поэтому её слой непрозрачен.', 'world:painting/20 — учебное пособие по живописи, раздел «Гуашь»'),
  ('obj:brush', 3, 'fact', 'fact', '', 'Рабочая часть кисти — пучок волокон, закреплённый в металлической обойме на деревянной рукоятке.', 'world:painting/20 — учебное пособие по живописи, раздел «Инструменты художника»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.painting', 'obj:pigment', 'world:painting/20'),
  ('dom:culture.painting', 'obj:binder', 'world:painting/20'),
  ('dom:culture.painting', 'obj:linseed_oil', 'world:painting/20'),
  ('dom:culture.painting', 'obj:solvent', 'world:painting/20'),
  ('dom:culture.painting', 'obj:stretcher', 'world:painting/20'),
  ('dom:culture.painting', 'obj:palette_knife', 'world:painting/20'),
  ('dom:culture.painting', 'obj:tempera', 'world:painting/20'),
  ('dom:culture.painting', 'obj:acrylic', 'world:painting/20'),
  ('dom:culture.painting', 'obj:ground', 'world:painting/20');
