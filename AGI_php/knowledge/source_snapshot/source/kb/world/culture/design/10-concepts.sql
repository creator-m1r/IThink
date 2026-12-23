-- Дизайн и стили: понятия ветви — дизайн и его области, стили искусства и дизайна, средства работы дизайнера.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:design/10'.
-- Исполнитель дорожки «Дизайн и стили», задача 1.
-- Понятия obj:classicism_art (классицизм, ветвь painting), obj:kitchen_ergonomics (эргономика, ветвь furniture)
-- и obj:sketch (эскиз, ветвь engineering) уже созданы — здесь они только члены области и ссылки.
-- Область dom:culture.design не заведена в каркасе Rita/kb/world/00-domains.sql; строка области здесь — чтобы
-- проверка ветви видела свою область (руководителю: перенести её в каркас).

DELETE FROM rita_domain WHERE source = 'world:design/10';
DELETE FROM rita_concept WHERE source = 'world:design/10';
DELETE FROM rita_relation WHERE source = 'world:design/10';
DELETE FROM rita_essence WHERE source = 'world:design/10';
DELETE FROM rita_domain_member WHERE source = 'world:design/10';

REPLACE INTO rita_domain (id, parent, n, path, class, concept, source) VALUES
  ('dom:culture.design', 'dom:culture', 5, 'culture/design', 'RitaDomain', 'obj:design', 'world:design/10');

-- Словарь не даёт родительного падежа у слов «барокко» и «модерн» (несклоняемое имя и омонимия с прилагательным) —
-- формы записаны явно (требование проверки world-check).
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('барокко', 'gen_sg', 'барокко', 'слово не склоняется: родительный падеж — барокко'),
  ('модерн', 'gen_sg', 'модерна', 'слово «модерн» в значении стиля склоняется как существительное: родительный падеж — модерна');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:design', 'object', 'дизайн', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:industrial_design', 'object', 'дизайн', 'промышленный', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:graphic_design', 'object', 'дизайн', 'графический', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:interior_design', 'object', 'дизайн', '', 'интерьер:gen_sg', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:art_style', 'object', 'стиль', 'художественный', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:minimalism', 'object', 'минимализм', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:modern_style', 'object', 'модерн', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:constructivism', 'object', 'конструктивизм', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:baroque', 'object', 'барокко', '', '', 'n', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:hi_tech', 'object', 'хай-тек', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:composition', 'object', 'композиция', '', '', 'f', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:color', 'object', 'цвет', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:form_design', 'object', 'форма', '', 'в дизайн:prep_sg', 'f', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:logo', 'object', 'логотип', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL),
  ('obj:font', 'object', 'шрифт', '', '', 'm', 'kb', 'world:design/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:design', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:design', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:industrial_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:industrial_design', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:design/10', 'kb'),
  ('obj:graphic_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:graphic_design', 'has_part', 'obj:logo', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:graphic_design', 'has_part', 'obj:font', NULL, 2, 'kb', 'world:design/10', 'kb'),
  ('obj:interior_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:composition', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:color', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:form_design', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:art_style', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:minimalism', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:modern_style', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:constructivism', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:baroque', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:hi_tech', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:composition', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:color', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:form_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:logo', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:font', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:design/10', 'kb'),
  ('obj:font', 'used_for', 'act:read', NULL, 1, 'kb', 'world:design/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:design', 1, 'essential', 'is_a', 'obj:activity', 'дизайн — художественное проектирование предметов и среды, в котором соединяют пользу, удобство и красоту', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:design', 2, 'fact', 'fact', '', 'Дизайн сложился как самостоятельное занятие в начале двадцатого века.', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:design', 3, 'fact', 'fact', '', 'К областям дизайна относят промышленный, графический дизайн и дизайн интерьера.', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:industrial_design', 1, 'essential', 'is_a', 'obj:design', 'промышленный дизайн — область дизайна, которая проектирует серийные изделия, их форму и удобство', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:industrial_design', 2, 'fact', 'fact', '', 'Промышленный дизайн оформился в первой половине двадцатого века, когда массовое производство потребовало проектировать серийные изделия.', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:graphic_design', 1, 'essential', 'is_a', 'obj:design', 'графический дизайн — область дизайна, которая создаёт знаки, шрифты, плакаты, упаковку и оформление изданий', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:graphic_design', 2, 'fact', 'fact', '', 'В графическом дизайне работают со шрифтом, цветом и композицией.', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:interior_design', 1, 'essential', 'is_a', 'obj:design', 'дизайн интерьера — область дизайна, которая проектирует внутреннее пространство помещения: мебель, свет и отделку', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:interior_design', 2, 'fact', 'fact', '', 'Дизайн интерьера учитывает удобство, безопасность и освещение помещения.', 'world:design/10 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:art_style', 1, 'essential', 'is_a', 'obj:notion', 'художественный стиль — устойчивая общность приёмов и форм в искусстве и дизайне определённой эпохи', 'world:design/10 — Большая российская энциклопедия, статья «Стиль»'),
  ('obj:art_style', 2, 'fact', 'fact', '', 'Признаки стиля видны в форме, цвете, украшении и построении произведения.', 'world:design/10 — Большая российская энциклопедия, статья «Стиль»'),
  ('obj:minimalism', 1, 'essential', 'is_a', 'obj:art_style', 'минимализм — художественный стиль, который отказывается от лишних деталей и украшений, оставляя простую форму и чистый цвет', 'world:design/10 — Большая российская энциклопедия, статья «Минимализм»'),
  ('obj:minimalism', 2, 'fact', 'fact', '', 'Минимализм получил распространение во второй половине двадцатого века в искусстве, архитектуре и дизайне.', 'world:design/10 — Большая российская энциклопедия, статья «Минимализм»'),
  ('obj:modern_style', 1, 'essential', 'is_a', 'obj:art_style', 'модерн — художественный стиль рубежа девятнадцатого и двадцатого веков с плавными линиями и природными мотивами', 'world:design/10 — Большая российская энциклопедия, статья «Модерн»'),
  ('obj:modern_style', 2, 'fact', 'fact', '', 'Для модерна характерны изогнутые линии и растительные орнаменты.', 'world:design/10 — Большая российская энциклопедия, статья «Модерн»'),
  ('obj:constructivism', 1, 'essential', 'is_a', 'obj:art_style', 'конструктивизм — художественный стиль первой половины двадцатого века, в котором форму строят из простых геометрических объёмов', 'world:design/10 — Большая российская энциклопедия, статья «Конструктивизм»'),
  ('obj:constructivism', 2, 'fact', 'fact', '', 'Конструктивизм сложился в советском искусстве и архитектуре в двадцатые годы двадцатого века.', 'world:design/10 — Большая российская энциклопедия, статья «Конструктивизм»'),
  ('obj:baroque', 1, 'essential', 'is_a', 'obj:art_style', 'барокко — художественный стиль семнадцатого и первой половины восемнадцатого века с пышными формами, контрастами и движением', 'world:design/10 — Большая российская энциклопедия, статья «Барокко»'),
  ('obj:baroque', 2, 'fact', 'fact', '', 'Барокко возникло в Италии в конце шестнадцатого века.', 'world:design/10 — Большая российская энциклопедия, статья «Барокко»'),
  ('obj:hi_tech', 1, 'essential', 'is_a', 'obj:art_style', 'хай-тек — стиль в архитектуре и дизайне второй половины двадцатого века, который подчёркивает современные материалы и конструкции', 'world:design/10 — Большая российская энциклопедия, статья «Хай-тек»'),
  ('obj:hi_tech', 2, 'fact', 'fact', '', 'Для хай-тека характерны металл, стекло и открытые технические элементы.', 'world:design/10 — Большая российская энциклопедия, статья «Хай-тек»'),
  ('obj:composition', 1, 'essential', 'is_a', 'obj:notion', 'композиция — построение произведения, при котором его части связывают в единое целое', 'world:design/10 — Большая российская энциклопедия, статья «Композиция»'),
  ('obj:composition', 2, 'fact', 'fact', '', 'В дизайне композиция задаёт порядок, равновесие и подчинение частей главному.', 'world:design/10 — учебник изобразительного искусства'),
  ('obj:color', 1, 'essential', 'is_a', 'obj:feature', 'цвет — свойство света, которое человек воспринимает и различает по оттенку, светлоте и насыщенности', 'world:design/10 — Большая российская энциклопедия, статья «Цвет»'),
  ('obj:color', 2, 'fact', 'fact', '', 'Цвет в дизайне используют, чтобы выделить главное и передать настроение.', 'world:design/10 — учебник изобразительного искусства'),
  ('obj:form_design', 1, 'essential', 'is_a', 'obj:notion', 'форма в дизайне — внешнее очертание и объём предмета, которые проектируют вместе с его назначением', 'world:design/10 — Большая российская энциклопедия, статья «Форма»'),
  ('obj:form_design', 2, 'fact', 'fact', '', 'Форма изделия связана с его назначением, материалом и способом изготовления.', 'world:design/10 — учебник технологии'),
  ('obj:logo', 1, 'essential', 'is_a', 'obj:sign', 'логотип — графический знак или надпись, которые обозначают организацию, товар или услугу', 'world:design/10 — Большая российская энциклопедия, статья «Логотип»'),
  ('obj:logo', 2, 'fact', 'fact', '', 'Логотип как знак организации или товара получил широкое распространение в девятнадцатом и двадцатом веках.', 'world:design/10 — учебник графического дизайна'),
  ('obj:font', 1, 'essential', 'is_a', 'obj:sign', 'шрифт — набор знаков одного рисунка, которым набирают текст', 'world:design/10 — Большая российская энциклопедия, статья «Шрифт»'),
  ('obj:font', 2, 'fact', 'fact', '', 'Шрифты различаются рисунком, наклоном и толщиной штрихов.', 'world:design/10 — Большая российская энциклопедия, статья «Шрифт»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.design', 'obj:design', 'world:design/10'),
  ('dom:culture.design', 'obj:industrial_design', 'world:design/10'),
  ('dom:culture.design', 'obj:graphic_design', 'world:design/10'),
  ('dom:culture.design', 'obj:interior_design', 'world:design/10'),
  ('dom:culture.design', 'obj:art_style', 'world:design/10'),
  ('dom:culture.design', 'obj:minimalism', 'world:design/10'),
  ('dom:culture.design', 'obj:modern_style', 'world:design/10'),
  ('dom:culture.design', 'obj:constructivism', 'world:design/10'),
  ('dom:culture.design', 'obj:baroque', 'world:design/10'),
  ('dom:culture.design', 'obj:hi_tech', 'world:design/10'),
  ('dom:culture.design', 'obj:composition', 'world:design/10'),
  ('dom:culture.design', 'obj:color', 'world:design/10'),
  ('dom:culture.design', 'obj:form_design', 'world:design/10'),
  ('dom:culture.design', 'obj:logo', 'world:design/10'),
  ('dom:culture.design', 'obj:font', 'world:design/10'),
  ('dom:culture.design', 'obj:classicism_art', 'world:design/10'),
  ('dom:culture.design', 'obj:kitchen_ergonomics', 'world:design/10'),
  ('dom:culture.design', 'obj:sketch', 'world:design/10');
