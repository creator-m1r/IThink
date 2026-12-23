-- Языкознание, задача 70: звуковые характеристики, лексические отношения,
-- члены предложения, типы предложений и методы изучения языка.
-- Метка строк — source = 'world:linguistics/170'. Договор: Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Гласные звуки», «Согласные звуки», «Интонация»,
-- «Лексема», «Многозначность», «Паронимы», «Подлежащее», «Сказуемое», «Определение», «Дополнение»,
-- «Обстоятельство», «Сложное предложение», «Языковая норма», «Орфоэпия», «Стилистика», «Корпусная лингвистика».

DELETE FROM rita_concept WHERE source = 'world:linguistics/170';
DELETE FROM rita_relation WHERE source = 'world:linguistics/170';
DELETE FROM rita_essence WHERE source = 'world:linguistics/170';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:intonation', 'object', 'интонация', '', '', 'f', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:lexeme', 'object', 'лексема', '', '', 'f', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:polysemy', 'object', 'многозначность', '', '', 'f', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:paronym', 'object', 'пароним', '', '', 'm', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:subject_term', 'object', 'подлежащее', '', '', 'n', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:predicate_term', 'object', 'сказуемое', '', '', 'n', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:attribute_term', 'object', 'определение', '', '', 'n', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:object_term', 'object', 'дополнение', '', '', 'n', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:compound_sentence', 'object', 'предложение', 'сложносочинённый', '', 'n', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:subordinate_clause', 'object', 'часть', 'придаточный', '', 'f', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:orthoepy', 'object', 'орфоэпия', '', '', 'f', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:stylistics', 'object', 'стилистика', '', '', 'f', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:corpus_linguistics', 'object', 'лингвистика', 'корпусный', '', 'f', 'kb', 'world:linguistics/170', 'kb', NULL),
  ('obj:comparative_linguistics', 'object', 'языкознание', 'сравнительно-исторический', '', 'n', 'kb', 'world:linguistics/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:intonation', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:lexeme', 'is_a', 'obj:word', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:polysemy', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:paronym', 'is_a', 'obj:word', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:subject_term', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:predicate_term', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:attribute_term', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:object_term', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:compound_sentence', 'is_a', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:subordinate_clause', 'is_a', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:orthoepy', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:stylistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:corpus_linguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:comparative_linguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:intonation', 'part_of', 'obj:speech', NULL, 2, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:subject_term', 'part_of', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:predicate_term', 'part_of', 'obj:sentence', NULL, 2, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:attribute_term', 'part_of', 'obj:sentence', NULL, 3, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:object_term', 'part_of', 'obj:sentence', NULL, 4, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:sentence_adverbial', 'part_of', 'obj:sentence', NULL, 5, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:complex_sentence', 'has_part', 'obj:subordinate_clause', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:orthoepy', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:stylistics', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/170', 'kb'),
  ('obj:word_formation', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:intonation', 1, 'essential', 'is_a', 'obj:feature', 'интонация — изменение высоты, силы и длительности звучания, которое оформляет высказывание и передаёт его смысловые оттенки', 'world:linguistics/170 — Большая российская энциклопедия, статья «Интонация»'),
  ('obj:lexeme', 1, 'essential', 'is_a', 'obj:word', 'лексема — абстрактная единица словаря, объединяющая все грамматические формы одного слова', 'world:linguistics/170 — Большая российская энциклопедия, статья «Лексема»'),
  ('obj:polysemy', 1, 'essential', 'is_a', 'obj:feature', 'многозначность — наличие у одного слова нескольких связанных между собой значений', 'world:linguistics/170 — Большая российская энциклопедия, статья «Многозначность»'),
  ('obj:paronym', 1, 'essential', 'is_a', 'obj:word', 'пароним — однокоренное или близкое по звучанию слово, отличающееся от другого слова значением', 'world:linguistics/170 — Большая российская энциклопедия, статья «Паронимы»'),
  ('obj:subject_term', 1, 'essential', 'is_a', 'obj:feature', 'подлежащее — главный член предложения, который называет предмет речи и обычно отвечает на вопросы кто? или что?', 'world:linguistics/170 — Большая российская энциклопедия, статья «Подлежащее»'),
  ('obj:predicate_term', 1, 'essential', 'is_a', 'obj:feature', 'сказуемое — главный член предложения, который сообщает о подлежащем действие, состояние или признак', 'world:linguistics/170 — Большая российская энциклопедия, статья «Сказуемое»'),
  ('obj:attribute_term', 1, 'essential', 'is_a', 'obj:feature', 'определение — второстепенный член предложения, который обозначает признак предмета', 'world:linguistics/170 — Большая российская энциклопедия, статья «Определение»'),
  ('obj:object_term', 1, 'essential', 'is_a', 'obj:feature', 'дополнение — второстепенный член предложения, который обозначает предмет действия или признака', 'world:linguistics/170 — Большая российская энциклопедия, статья «Дополнение»'),
  ('obj:compound_sentence', 1, 'essential', 'is_a', 'obj:sentence', 'сложносочинённое предложение — сложное предложение, части которого равноправны и соединены сочинительной связью', 'world:linguistics/170 — Большая российская энциклопедия, статья «Сложное предложение»'),
  ('obj:subordinate_clause', 1, 'essential', 'is_a', 'obj:sentence', 'придаточная часть — зависимая часть сложноподчинённого предложения, связанная с главной частью', 'world:linguistics/170 — Большая российская энциклопедия, статья «Сложное предложение»'),
  ('obj:orthoepy', 1, 'essential', 'is_a', 'obj:science', 'орфоэпия — раздел языкознания, изучающий нормы произношения звуков и сочетаний звуков', 'world:linguistics/170 — Большая российская энциклопедия, статья «Орфоэпия»'),
  ('obj:stylistics', 1, 'essential', 'is_a', 'obj:science', 'стилистика — раздел языкознания, изучающий выразительные средства языка и их употребление в разных условиях общения', 'world:linguistics/170 — Большая российская энциклопедия, статья «Стилистика»'),
  ('obj:corpus_linguistics', 1, 'essential', 'is_a', 'obj:science', 'корпусная лингвистика — направление языкознания, изучающее язык по большим электронным собраниям текстов', 'world:linguistics/170 — Большая российская энциклопедия, статья «Корпусная лингвистика»'),
  ('obj:comparative_linguistics', 1, 'essential', 'is_a', 'obj:science', 'сравнительно-историческое языкознание — направление, которое сопоставляет языки для изучения их родства и исторического развития', 'world:linguistics/170 — Большая российская энциклопедия, статья «Сравнительно-историческое языкознание»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:intonation', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:lexeme', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:polysemy', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:paronym', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:subject_term', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:predicate_term', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:attribute_term', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:object_term', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:compound_sentence', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:subordinate_clause', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:orthoepy', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:stylistics', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:corpus_linguistics', 'world:linguistics/170'),
  ('dom:science.linguistics', 'obj:comparative_linguistics', 'world:linguistics/170');
