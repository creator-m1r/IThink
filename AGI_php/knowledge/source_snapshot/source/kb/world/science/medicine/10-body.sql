-- Медицина: тело человека — кровь, сосуды, лёгкие, желудок, кости, скелет, мышцы, кожа, нервы, почки, печень,
-- кишечник. Справочно (Rita/docs/23-SAFETY.md), без назначений. Метка строк — source = 'world:medicine/10';
-- договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:medicine/10';
DELETE FROM rita_relation WHERE source = 'world:medicine/10';
DELETE FROM rita_essence WHERE source = 'world:medicine/10';
DELETE FROM rita_domain_member WHERE source = 'world:medicine/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:body_part', 'object', 'часть', '', 'тело:gen_sg', 'f', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:blood', 'object', 'кровь', '', '', 'f', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:vessel', 'object', 'сосуд', '', '', 'm', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:lung', 'object', 'лёгкое', '', '', 'n', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:stomach', 'object', 'желудок', '', '', 'm', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:bone', 'object', 'кость', '', '', 'f', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:skeleton', 'object', 'скелет', '', '', 'm', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:muscle', 'object', 'мышца', '', '', 'f', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:skin', 'object', 'кожа', '', '', 'f', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:nerve', 'object', 'нерв', '', '', 'm', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:kidney', 'object', 'почка', '', '', 'f', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:liver', 'object', 'печень', '', '', 'f', 'kb', 'world:medicine/10', 'kb', NULL),
  ('obj:intestine', 'object', 'кишечник', '', '', 'm', 'kb', 'world:medicine/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:body_part', 'is_a', 'obj:living_unit', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:blood', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:blood', 'is_a', 'obj:tissue', NULL, 2, 'kb', 'world:medicine/10', 'kb'),
  ('obj:vessel', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:lung', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:stomach', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:bone', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:skeleton', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:muscle', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:skin', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:nerve', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:kidney', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:liver', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:intestine', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:blood', NULL, 1, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:vessel', NULL, 2, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:lung', 2, 3, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:stomach', 1, 4, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:bone', NULL, 5, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:skeleton', 1, 6, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:muscle', NULL, 7, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:skin', 1, 8, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:nerve', NULL, 9, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:kidney', 2, 10, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:liver', 1, 11, 'kb', 'world:medicine/10', 'kb'),
  ('obj:human', 'has_part', 'obj:intestine', 1, 12, 'kb', 'world:medicine/10', 'kb'),
  ('obj:skeleton', 'has_part', 'obj:bone', NULL, 1, 'kb', 'world:medicine/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:body_part', 1, 'essential', 'has_quality', 'obj:human', 'часть тела — составная часть организма, например орган или конечность', 'world:medicine/10'),
  ('obj:blood', 1, 'essential', 'has_quality', 'obj:human', 'кровь — жидкая ткань организма: она переносит кислород, питательные вещества, тепло и защитные клетки', 'world:medicine/10'),
  ('obj:blood', 2, 'fact', 'fact', '', 'Кровь состоит из плазмы и форменных элементов.', 'world:medicine/10'),
  ('obj:blood', 3, 'fact', 'fact', '', 'Красный цвет крови придаёт гемоглобин — вещество, которое переносит кислород.', 'world:medicine/10'),
  ('obj:vessel', 1, 'essential', 'has_quality', 'obj:human', 'сосуд — трубчатое образование, по которому движется кровь или лимфа', 'world:medicine/10'),
  ('obj:vessel', 2, 'fact', 'fact', '', 'Кровеносные капилляры имеют стенку с одним слоем эндотелиальных клеток.', 'world:medicine/10'),
  ('obj:lung', 1, 'essential', 'has_quality', 'obj:human', 'лёгкое — орган дыхания: в нём кровь получает кислород из воздуха и отдаёт углекислый газ', 'world:medicine/10'),
  ('obj:lung', 2, 'fact', 'fact', '', 'Газообмен происходит в лёгочных альвеолах.', 'world:medicine/10'),
  ('obj:stomach', 1, 'essential', 'has_quality', 'obj:human', 'желудок — орган пищеварения: в нём пища перемешивается и частично переваривается', 'world:medicine/10'),
  ('obj:stomach', 2, 'fact', 'fact', '', 'Желудочный сок участвует в переваривании пищи.', 'world:medicine/10'),
  ('obj:bone', 1, 'essential', 'has_quality', 'obj:human', 'кость — орган скелета, состоящий из нескольких тканей, включая костную ткань', 'world:medicine/10'),
  ('obj:bone', 2, 'fact', 'fact', '', 'Кость состоит из нескольких тканей и способна восстанавливаться после перелома.', 'world:medicine/10'),
  ('obj:skeleton', 1, 'essential', 'has_part', 'obj:bone', 'скелет — совокупность костей и их соединений, которая поддерживает тело человека и защищает внутренние органы', 'world:medicine/10'),
  ('obj:skeleton', 2, 'fact', 'fact', '', 'Некоторые кости скелета срастаются в процессе развития человека.', 'world:medicine/10'),
  ('obj:muscle', 1, 'essential', 'has_quality', 'obj:human', 'мышца — орган, который сокращается и приводит в движение части тела или содержимое внутренних органов', 'world:medicine/10'),
  ('obj:muscle', 2, 'fact', 'fact', '', 'Мышцы работают и тогда, когда человек стоит или дышит.', 'world:medicine/10'),
  ('obj:skin', 1, 'essential', 'has_quality', 'obj:human', 'кожа — наружный покров тела: она защищает от повреждений и микробов и участвует в теплообмене', 'world:medicine/10'),
  ('obj:skin', 2, 'fact', 'fact', '', 'Кожа содержит рецепторы, воспринимающие прикосновение и другие раздражения.', 'world:medicine/10'),
  ('obj:nerve', 1, 'essential', 'has_quality', 'obj:human', 'нерв — пучок нервных волокон, проводящих сигналы между центральной нервной системой и органами', 'world:medicine/10'),
  ('obj:nerve', 2, 'fact', 'fact', '', 'Нервы могут содержать чувствительные и двигательные волокна.', 'world:medicine/10'),
  ('obj:kidney', 1, 'essential', 'has_quality', 'obj:human', 'почка — орган, который очищает кровь и образует мочу', 'world:medicine/10'),
  ('obj:kidney', 2, 'fact', 'fact', '', 'Почки участвуют в поддержании водного и солевого баланса организма.', 'world:medicine/10'),
  ('obj:liver', 1, 'essential', 'has_quality', 'obj:human', 'печень — орган, который обезвреживает вредные вещества и участвует в пищеварении', 'world:medicine/10'),
  ('obj:liver', 2, 'fact', 'fact', '', 'Печень вырабатывает желчь, которая участвует в пищеварении.', 'world:medicine/10'),
  ('obj:intestine', 1, 'essential', 'has_quality', 'obj:human', 'кишечник — часть пищеварительной системы, где продолжается переваривание пищи и всасываются вещества', 'world:medicine/10'),
  ('obj:intestine', 2, 'fact', 'fact', '', 'Кишечник состоит из тонкой и толстой кишки.', 'world:medicine/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.medicine', 'obj:body_part', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:blood', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:vessel', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:lung', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:stomach', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:bone', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:skeleton', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:muscle', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:skin', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:nerve', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:kidney', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:liver', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:intestine', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:heart', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:brain', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:eye', 'world:medicine/10'),
  ('dom:science.medicine', 'obj:hand', 'world:medicine/10');
