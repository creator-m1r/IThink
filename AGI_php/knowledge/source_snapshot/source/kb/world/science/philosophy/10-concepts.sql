-- Философия: понятия ветви — истина, познание, разум, сознание, бытие, этика, эстетика, добро, справедливость,
-- свобода, ответственность, смысл жизни, философский вопрос, сократический диалог. Существующие понятия философии,
-- мудрости и логики делаются членами области. Суть нейтральна, без религии и политики; разные школы мысли
-- упоминаются без выбора «правильной». Метка строк — world:philosophy/10.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Философия», «Истина», «Познание», «Сознание», «Бытие»,
-- «Этика», «Эстетика», «Добро», «Справедливость», «Свобода», «Ответственность», «Смысл жизни», «Логика»,
-- «Сократ»; учебник обществознания для средней школы.

DELETE FROM rita_concept WHERE source = 'world:philosophy/10';
DELETE FROM rita_relation WHERE source = 'world:philosophy/10';
DELETE FROM rita_essence WHERE source = 'world:philosophy/10';
DELETE FROM rita_domain_member WHERE source = 'world:philosophy/10';
DELETE FROM rita_sense WHERE source = 'world:philosophy/10';

-- Словарь не даёт родительного падежа у слова «добро» — форма записана явно (проверка world-check).
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('добро', 'gen_sg', 'добра', NULL);

-- «Добро» в речи бывает союзом, частицей и наречием; значение существительного (obj:good) задаётся явно, иначе
-- Рита не узнаёт вопрос «что такое добро?».
REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('добро', 1, 'obj:good', 'object', 'common', 'kb', 'world:philosophy/10', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:truth', 'object', 'истина', '', '', 'f', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:cognition', 'object', 'познание', '', '', 'n', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:reason', 'object', 'разум', '', '', 'm', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:consciousness', 'object', 'сознание', '', '', 'n', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:being', 'object', 'бытие', '', '', 'n', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:ethics', 'object', 'этика', '', '', 'f', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:aesthetics', 'object', 'эстетика', '', '', 'f', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:good', 'object', 'добро', '', '', 'n', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:justice', 'object', 'справедливость', '', '', 'f', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:freedom_phil', 'object', 'свобода', '', '', 'f', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:responsibility', 'object', 'ответственность', '', '', 'f', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:life_meaning', 'object', 'смысл', '', 'жизнь:gen_sg', 'm', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:philosophical_question', 'object', 'вопрос', 'философский', '', 'm', 'kb', 'world:philosophy/10', 'kb', NULL),
  ('obj:dialogue_method', 'object', 'диалог', 'сократический', '', 'm', 'kb', 'world:philosophy/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:truth', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:cognition', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:reason', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:consciousness', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:being', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:ethics', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:aesthetics', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:good', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:justice', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:freedom_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:responsibility', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:life_meaning', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:philosophical_question', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:dialogue_method', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:philosophy', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:logic', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:cognition', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:philosophical_question', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/10', 'kb'),
  ('obj:dialogue_method', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:philosophy/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:truth', 1, 'essential', 'is_a', 'obj:notion', 'истина — соответствие знания о мире тому, что есть на самом деле; разные философские школы понимают это соответствие по-разному', 'world:philosophy/10'),
  ('obj:truth', 2, 'fact', 'fact', '', 'Понятие истины обсуждают со времён античных философов: одни считают её соответствием знания действительности, другие — согласием суждений между собой.', 'world:philosophy/10'),
  ('obj:cognition', 1, 'essential', 'is_a', 'obj:notion', 'познание — получение знания о мире через опыт, наблюдение, размышление и проверку', 'world:philosophy/10'),
  ('obj:cognition', 2, 'fact', 'fact', '', 'Познание опирается на ощущения, размышление и проверку, но разные школы по-разному расставляют их по важности.', 'world:philosophy/10'),
  ('obj:reason', 1, 'essential', 'is_a', 'obj:notion', 'разум — способность человека мыслить, связывать понятия и делать выводы', 'world:philosophy/10'),
  ('obj:reason', 2, 'fact', 'fact', '', 'В античной философии разум считали главным средством постижения мира.', 'world:philosophy/10'),
  ('obj:consciousness', 1, 'essential', 'is_a', 'obj:notion', 'сознание — способность воспринимать мир, переживать и отдавать себе отчёт о собственных мыслях и поступках', 'world:philosophy/10'),
  ('obj:consciousness', 2, 'fact', 'fact', '', 'В новое время сознание стало одним из главных предметов философии.', 'world:philosophy/10'),
  ('obj:being', 1, 'essential', 'is_a', 'obj:notion', 'бытие — всё, что существует; в философии этим словом называют и мир в целом, и способ существования вещей', 'world:philosophy/10'),
  ('obj:being', 2, 'fact', 'fact', '', 'Понятие бытия одним из первых в философии рассмотрел древнегреческий мыслитель Парменид.', 'world:philosophy/10'),
  ('obj:ethics', 1, 'essential', 'is_a', 'obj:philosophy', 'этика — раздел философии, который изучает мораль, нравственные нормы и основания поступков', 'world:philosophy/10'),
  ('obj:ethics', 2, 'fact', 'fact', '', 'Аристотель посвятил этике отдельные труды, среди них «Никомахова этика».', 'world:philosophy/10'),
  ('obj:aesthetics', 1, 'essential', 'is_a', 'obj:philosophy', 'эстетика — раздел философии, изучающий красоту, искусство и восприятие прекрасного', 'world:philosophy/10'),
  ('obj:aesthetics', 2, 'fact', 'fact', '', 'Термин «эстетика» ввёл в 1750 году немецкий философ Александр Баумгартен в труде «Эстетика».', 'world:philosophy/10'),
  ('obj:good', 1, 'essential', 'is_a', 'obj:notion', 'добро — понятие этики о том, что признаётся нравственно ценным и к чему стоит стремиться', 'world:philosophy/10'),
  ('obj:good', 2, 'fact', 'fact', '', 'Понятия добра и зла — центральные для этики.', 'world:philosophy/10'),
  ('obj:justice', 1, 'essential', 'is_a', 'obj:notion', 'справедливость — понятие этики и права о соответствии поступка и воздаяния, о равенстве прав и честном распределении благ', 'world:philosophy/10'),
  ('obj:justice', 2, 'fact', 'fact', '', 'Справедливость обсуждали уже Платон и Аристотель, позже она стала одной из основ учения о праве.', 'world:philosophy/10'),
  ('obj:freedom_phil', 1, 'essential', 'is_a', 'obj:notion', 'свобода — возможность действовать по своей воле; в философии обсуждают её границы и ответственность, которая с ней связана', 'world:philosophy/10'),
  ('obj:freedom_phil', 2, 'fact', 'fact', '', 'Свободу и ответственность в философии обычно рассматривают вместе.', 'world:philosophy/10'),
  ('obj:responsibility', 1, 'essential', 'is_a', 'obj:notion', 'ответственность — осознание человеком последствий своих поступков и обязанность отвечать за них', 'world:philosophy/10'),
  ('obj:responsibility', 2, 'fact', 'fact', '', 'Понятие ответственности связано с вопросом о свободе воли.', 'world:philosophy/10'),
  ('obj:life_meaning', 1, 'essential', 'is_a', 'obj:notion', 'смысл жизни — вопрос о том, ради чего человек живёт и к чему стоит стремиться; разные философские школы отвечают на него по-разному', 'world:philosophy/10'),
  ('obj:life_meaning', 2, 'fact', 'fact', '', 'Вопрос о смысле жизни относят к числу главных философских вопросов.', 'world:philosophy/10'),
  ('obj:philosophical_question', 1, 'essential', 'is_a', 'obj:notion', 'философский вопрос — вопрос о самых общих основаниях мира, знания и поведения, на который нельзя ответить только опытом', 'world:philosophy/10'),
  ('obj:philosophical_question', 2, 'fact', 'fact', '', 'Философские вопросы не решаются одним опытом: они требуют размышления и проверки понятий.', 'world:philosophy/10'),
  ('obj:dialogue_method', 1, 'essential', 'is_a', 'obj:notion', 'сократический диалог — способ рассуждения, в котором собеседники через вопросы и ответы проверяют мнения и ищут общее понимание', 'world:philosophy/10'),
  ('obj:dialogue_method', 2, 'fact', 'fact', '', 'Сократический диалог назван по имени древнегреческого философа Сократа, который вёл беседы с горожанами на афинской площади.', 'world:philosophy/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.philosophy', 'obj:philosophy', 'world:philosophy/10'),
  ('dom:science.philosophy', 'val:wisdom', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:logic', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:truth', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:cognition', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:reason', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:consciousness', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:being', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:ethics', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:aesthetics', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:good', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:justice', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:freedom_phil', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:responsibility', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:life_meaning', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:philosophical_question', 'world:philosophy/10'),
  ('dom:science.philosophy', 'obj:dialogue_method', 'world:philosophy/10');
