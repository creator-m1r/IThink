-- Живопись: новые художественные направления, жанры и техники изобразительного искусства.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:painting/110'.
-- Сведения: Большая российская энциклопедия, статьи о направлениях, жанрах и техниках живописи;
-- учебник изобразительного искусства, разделы «Виды и жанры искусства» и «Техники живописи».

DELETE FROM rita_concept WHERE source = 'world:painting/110';
DELETE FROM rita_relation WHERE source = 'world:painting/110';
DELETE FROM rita_essence WHERE source = 'world:painting/110';
DELETE FROM rita_domain_member WHERE source = 'world:painting/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:expressionism_art', 'object', 'экспрессионизм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:symbolism_art', 'object', 'символизм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:surrealism_art', 'object', 'сюрреализм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:cubism_art', 'object', 'кубизм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:futurism_art', 'object', 'футуризм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:constructivism_art', 'object', 'конструктивизм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:post_impressionism', 'object', 'постимпрессионизм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:baroque_art', 'object', 'барокко', '', '', 'n', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:rococo_art', 'object', 'рококо', '', '', 'n', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:modernism_art', 'object', 'модернизм', '', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:mythological_genre', 'object', 'жанр', 'мифологический', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:religious_genre', 'object', 'жанр', 'религиозный', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:allegorical_genre', 'object', 'жанр', 'аллегорический', '', 'm', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:airbrush_painting', 'object', 'аэрография', '', '', 'f', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:sgraffito', 'object', 'граффито', '', '', 'n', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:stencil_painting', 'object', 'живопись', 'трафаретный', '', 'f', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:spray_painting', 'object', 'живопись', 'аэрозольный', '', 'f', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:digital_painting', 'object', 'живопись', 'цифровой', '', 'f', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:painting_composition', 'object', 'композиция', 'живописный', '', 'f', 'kb', 'world:painting/110', 'kb', NULL),
  ('obj:painting_proportion', 'object', 'пропорция', 'живописный', '', 'f', 'kb', 'world:painting/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:expressionism_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:symbolism_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:surrealism_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:cubism_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:futurism_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:constructivism_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:post_impressionism', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:baroque_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:rococo_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:modernism_art', 'is_a', 'obj:art_direction', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:mythological_genre', 'is_a', 'obj:art_genre', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:religious_genre', 'is_a', 'obj:art_genre', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:allegorical_genre', 'is_a', 'obj:art_genre', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:airbrush_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:sgraffito', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:stencil_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:spray_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:digital_painting', 'is_a', 'obj:painting', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:painting_composition', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/110', 'kb'),
  ('obj:painting_proportion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:painting/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:expressionism_art', 1, 'essential', 'is_a', 'obj:art_direction', 'экспрессионизм — художественное направление, которое передаёт напряжённое переживание через преувеличение формы и цвета', 'world:painting/110 — Большая российская энциклопедия, статья «Экспрессионизм»'),
  ('obj:symbolism_art', 1, 'essential', 'is_a', 'obj:art_direction', 'символизм — художественное направление, которое выражает идеи и состояния через символические образы', 'world:painting/110 — Большая российская энциклопедия, статья «Символизм»'),
  ('obj:surrealism_art', 1, 'essential', 'is_a', 'obj:art_direction', 'сюрреализм — художественное направление, соединяющее в образах сновидение, фантазию и неожиданные сочетания предметов', 'world:painting/110 — Большая российская энциклопедия, статья «Сюрреализм»'),
  ('obj:cubism_art', 1, 'essential', 'is_a', 'obj:art_direction', 'кубизм — художественное направление, которое изображает предметы через геометризированные формы и несколько точек зрения', 'world:painting/110 — Большая российская энциклопедия, статья «Кубизм»'),
  ('obj:futurism_art', 1, 'essential', 'is_a', 'obj:art_direction', 'футуризм — художественное направление, прославляющее движение, энергию и образы современной техники', 'world:painting/110 — Большая российская энциклопедия, статья «Футуризм»'),
  ('obj:constructivism_art', 1, 'essential', 'is_a', 'obj:art_direction', 'конструктивизм — художественное направление, строящее образ на геометрии, ясной структуре и соединении искусства с практикой', 'world:painting/110 — Большая российская энциклопедия, статья «Конструктивизм»'),
  ('obj:post_impressionism', 1, 'essential', 'is_a', 'obj:art_direction', 'постимпрессионизм — совокупность художественных направлений, развивавших опыт импрессионизма и усиливавших роль формы, цвета или личного видения', 'world:painting/110 — Большая российская энциклопедия, статья «Постимпрессионизм»'),
  ('obj:baroque_art', 1, 'essential', 'is_a', 'obj:art_direction', 'барокко — художественное направление, для которого характерны сложное движение, контрасты и эмоциональная выразительность', 'world:painting/110 — Большая российская энциклопедия, статья «Барокко»'),
  ('obj:rococo_art', 1, 'essential', 'is_a', 'obj:art_direction', 'рококо — художественное направление с изящными декоративными формами, светлыми цветами и сложным орнаментом', 'world:painting/110 — Большая российская энциклопедия, статья «Рококо»'),
  ('obj:modernism_art', 1, 'essential', 'is_a', 'obj:art_direction', 'модернизм — совокупность художественных направлений, которые обновляли язык искусства и отказывались от части академических правил', 'world:painting/110 — Большая российская энциклопедия, статья «Модернизм»'),
  ('obj:mythological_genre', 1, 'essential', 'is_a', 'obj:art_genre', 'мифологический жанр — жанр живописи, в котором изображают сцены из мифов и преданий', 'world:painting/110 — учебник изобразительного искусства, раздел «Жанры живописи»'),
  ('obj:religious_genre', 1, 'essential', 'is_a', 'obj:art_genre', 'религиозный жанр — жанр живописи, в котором изображают религиозные сюжеты, персонажей и обряды', 'world:painting/110 — Большая российская энциклопедия, статья «Религиозное искусство»'),
  ('obj:allegorical_genre', 1, 'essential', 'is_a', 'obj:art_genre', 'аллегорический жанр — жанр живописи, в котором отвлечённую идею выражают через образ предмета или персонажа', 'world:painting/110 — Большая российская энциклопедия, статья «Аллегория»'),
  ('obj:airbrush_painting', 1, 'essential', 'is_a', 'obj:painting', 'аэрография — техника нанесения краски распылением с помощью воздушного потока', 'world:painting/110 — Большая российская энциклопедия, статья «Аэрография»'),
  ('obj:sgraffito', 1, 'essential', 'is_a', 'obj:painting', 'граффито — техника, в которой верхний слой краски или штукатурки процарапывают до нижнего слоя', 'world:painting/110 — Большая российская энциклопедия, статья «Сграффито»'),
  ('obj:stencil_painting', 1, 'essential', 'is_a', 'obj:painting', 'трафаретная живопись — техника нанесения краски через вырезанные отверстия шаблона', 'world:painting/110 — учебник изобразительного искусства, раздел «Техники живописи»'),
  ('obj:spray_painting', 1, 'essential', 'is_a', 'obj:painting', 'аэрозольная живопись — техника создания изображения краской из распылительного баллона', 'world:painting/110 — учебник изобразительного искусства, раздел «Современные техники»'),
  ('obj:digital_painting', 1, 'essential', 'is_a', 'obj:painting', 'цифровая живопись — создание живописного изображения с помощью компьютерных программ и электронных устройств', 'world:painting/110 — Большая российская энциклопедия, статья «Цифровое искусство»'),
  ('obj:painting_composition', 1, 'essential', 'is_a', 'obj:notion', 'живописная композиция — построение изображения, которое связывает его части в единое целое', 'world:painting/110 — учебник изобразительного искусства, раздел «Композиция»'),
  ('obj:painting_proportion', 1, 'essential', 'is_a', 'obj:notion', 'живописная пропорция — соотношение размеров частей изображения между собой и с целым', 'world:painting/110 — учебник изобразительного искусства, раздел «Основы изображения»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:expressionism_art', 2, 'fact', 'fact', '', 'Экспрессионизм сложился в европейском искусстве в начале двадцатого века.', 'world:painting/110 — Большая российская энциклопедия, статья «Экспрессионизм»'),
  ('obj:cubism_art', 2, 'fact', 'fact', '', 'Кубизм связан с творчеством Пабло Пикассо и Жоржа Брака.', 'world:painting/110 — Большая российская энциклопедия, статья «Кубизм»'),
  ('obj:surrealism_art', 2, 'fact', 'fact', '', 'Сюрреализм получил развитие в европейском искусстве в двадцатые годы двадцатого века.', 'world:painting/110 — Большая российская энциклопедия, статья «Сюрреализм»'),
  ('obj:baroque_art', 2, 'fact', 'fact', '', 'Барокко получило широкое распространение в европейском искусстве семнадцатого века.', 'world:painting/110 — Большая российская энциклопедия, статья «Барокко»'),
  ('obj:digital_painting', 2, 'fact', 'fact', '', 'В цифровой живописи изображение можно изменять слоями и сохранять как файл.', 'world:painting/110 — учебник компьютерной графики, раздел «Цифровое изображение»'),
  ('obj:painting_composition', 2, 'fact', 'fact', '', 'Композиция выделяет главное и помогает направить внимание зрителя по изображению.', 'world:painting/110 — учебник изобразительного искусства, раздел «Композиция»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.painting', 'obj:expressionism_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:symbolism_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:surrealism_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:cubism_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:futurism_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:constructivism_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:post_impressionism', 'world:painting/110'),
  ('dom:culture.painting', 'obj:baroque_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:rococo_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:modernism_art', 'world:painting/110'),
  ('dom:culture.painting', 'obj:mythological_genre', 'world:painting/110'),
  ('dom:culture.painting', 'obj:religious_genre', 'world:painting/110'),
  ('dom:culture.painting', 'obj:allegorical_genre', 'world:painting/110'),
  ('dom:culture.painting', 'obj:airbrush_painting', 'world:painting/110'),
  ('dom:culture.painting', 'obj:sgraffito', 'world:painting/110'),
  ('dom:culture.painting', 'obj:stencil_painting', 'world:painting/110'),
  ('dom:culture.painting', 'obj:spray_painting', 'world:painting/110'),
  ('dom:culture.painting', 'obj:digital_painting', 'world:painting/110'),
  ('dom:culture.painting', 'obj:painting_composition', 'world:painting/110'),
  ('dom:culture.painting', 'obj:painting_proportion', 'world:painting/110');
