-- Литература: устройство текста и люди — приёмы речи, роды литературы, части сюжета и книги.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:literature/20'.
-- Исполнитель дорожки «Литература», задача 2 (связи).
-- Уже есть и здесь только упоминаются: obj:stanza, obj:chapter (world:culture/20), obj:author (world:society/70),
-- obj:library (world:society/10), obj:literature, obj:poetry, obj:novel, obj:fairy_tale (world:culture/10),
-- а также понятия задачи 1 (world:literature/10): рифма, стих, сюжет, литературный герой, писатель, поэт.

DELETE FROM rita_concept WHERE source = 'world:literature/20';
DELETE FROM rita_relation WHERE source = 'world:literature/20';
DELETE FROM rita_essence WHERE source = 'world:literature/20';
DELETE FROM rita_domain_member WHERE source = 'world:literature/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:literary_device', 'object', 'приём', 'литературный', '', 'm', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:epigraph', 'object', 'эпиграф', '', '', 'm', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:metaphor', 'object', 'метафора', '', '', 'f', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:simile', 'object', 'сравнение', '', '', 'n', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:epithet', 'object', 'эпитет', '', '', 'm', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:personification', 'object', 'олицетворение', '', '', 'n', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:allegory', 'object', 'аллегория', '', '', 'f', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:prose', 'object', 'проза', '', '', 'f', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:lyric', 'object', 'лирика', '', '', 'f', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:epic', 'object', 'эпос', '', '', 'm', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:narrator', 'object', 'рассказчик', '', '', 'm', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:climax', 'object', 'кульминация', '', '', 'f', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:denouement', 'object', 'развязка', '', '', 'f', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:prologue', 'object', 'пролог', '', '', 'm', 'kb', 'world:literature/20', 'kb', NULL),
  ('obj:epilogue', 'object', 'эпилог', '', '', 'm', 'kb', 'world:literature/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_device', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:literary_device', 'part_of', 'obj:literature', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:epigraph', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:epigraph', 'part_of', 'obj:book', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:metaphor', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:metaphor', 'used_for', 'act:write', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:simile', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:simile', 'used_for', 'act:write', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:epithet', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:epithet', 'used_for', 'act:write', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:personification', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:personification', 'used_for', 'act:write', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:allegory', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:allegory', 'used_for', 'act:write', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:prose', 'is_a', 'obj:literature', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:prose', 'used_for', 'act:read', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:prose', 'disjoint', 'obj:poetry', NULL, 3, 'kb', 'world:literature/20', 'kb'),
  ('obj:lyric', 'is_a', 'obj:literature', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:lyric', 'used_for', 'act:read', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:lyric', 'disjoint', 'obj:epic', NULL, 3, 'kb', 'world:literature/20', 'kb'),
  ('obj:lyric', 'disjoint', 'obj:drama', NULL, 4, 'kb', 'world:literature/20', 'kb'),
  ('obj:epic', 'is_a', 'obj:literature', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:epic', 'used_for', 'act:read', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:epic', 'disjoint', 'obj:drama', NULL, 3, 'kb', 'world:literature/20', 'kb'),
  ('obj:narrator', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:narrator', 'part_of', 'obj:literature', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:climax', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:climax', 'part_of', 'obj:plot', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:denouement', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:denouement', 'part_of', 'obj:plot', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:prologue', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:prologue', 'part_of', 'obj:book', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:epilogue', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:epilogue', 'part_of', 'obj:book', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:stanza', 'has_part', 'obj:verse_line', NULL, 3, 'kb', 'world:literature/20', 'kb'),
  ('obj:poem', 'has_part', 'obj:epigraph', NULL, 5, 'kb', 'world:literature/20', 'kb'),
  ('obj:story', 'has_part', 'obj:epigraph', NULL, 3, 'kb', 'world:literature/20', 'kb'),
  ('obj:novel', 'has_part', 'obj:epigraph', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:novel', 'has_part', 'obj:prologue', NULL, 3, 'kb', 'world:literature/20', 'kb'),
  ('obj:novel', 'has_part', 'obj:epilogue', NULL, 4, 'kb', 'world:literature/20', 'kb'),
  ('obj:plot', 'has_part', 'obj:climax', NULL, 2, 'kb', 'world:literature/20', 'kb'),
  ('obj:plot', 'has_part', 'obj:denouement', NULL, 3, 'kb', 'world:literature/20', 'kb'),
  ('obj:literary_hero', 'part_of', 'obj:literature', NULL, 1, 'kb', 'world:literature/20', 'kb'),
  ('obj:writer', 'part_of', 'obj:literature', NULL, 3, 'kb', 'world:literature/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:literary_device', 1, 'essential', 'is_a', 'obj:notion', 'литературный приём — способ организации речи, который помогает автору создать образ и выразить мысль', 'world:literature/20'),
  ('obj:epigraph', 1, 'essential', 'is_a', 'obj:text', 'эпиграф — короткий текст или цитата, которые автор ставит перед произведением или его частью', 'world:literature/20'),
  ('obj:metaphor', 1, 'essential', 'is_a', 'obj:literary_device', 'метафора — слово или выражение, употреблённое в переносном значении на основе сходства предметов', 'world:literature/20'),
  ('obj:simile', 1, 'essential', 'is_a', 'obj:literary_device', 'сравнение — приём, при котором один предмет поясняют через его сходство с другим', 'world:literature/20'),
  ('obj:epithet', 1, 'essential', 'is_a', 'obj:literary_device', 'эпитет — образное определение, которое ярко называет признак предмета', 'world:literature/20'),
  ('obj:personification', 1, 'essential', 'is_a', 'obj:literary_device', 'олицетворение — приём, при котором неживому предмету или явлению приписывают свойства живого существа', 'world:literature/20'),
  ('obj:allegory', 1, 'essential', 'is_a', 'obj:literary_device', 'аллегория — иносказание, в котором отвлечённая мысль выражена через конкретный образ', 'world:literature/20'),
  ('obj:prose', 1, 'essential', 'is_a', 'obj:literature', 'проза — литература, речь которой обычно не делится на стихотворные строки и не подчинена стихотворному ритму', 'world:literature/20'),
  ('obj:lyric', 1, 'essential', 'is_a', 'obj:literature', 'лирика — род литературы, в котором на первом месте чувства и переживания лирического героя', 'world:literature/20'),
  ('obj:epic', 1, 'essential', 'is_a', 'obj:literature', 'эпос — род литературы, в котором повествователь рассказывает о событиях и героях', 'world:literature/20'),
  ('obj:narrator', 1, 'essential', 'is_a', 'obj:notion', 'рассказчик — лицо, от имени которого ведётся повествование в литературном произведении', 'world:literature/20'),
  ('obj:climax', 1, 'essential', 'is_a', 'obj:part_notion', 'кульминация — часть сюжета, в которой конфликт достигает наибольшей остроты', 'world:literature/20'),
  ('obj:denouement', 1, 'essential', 'is_a', 'obj:part_notion', 'развязка — часть сюжета, в которой конфликт разрешается и действие завершается', 'world:literature/20'),
  ('obj:prologue', 1, 'essential', 'is_a', 'obj:part_notion', 'пролог — вступительная часть литературного произведения, которая предваряет основное действие', 'world:literature/20'),
  ('obj:epilogue', 1, 'essential', 'is_a', 'obj:part_notion', 'эпилог — заключительная часть литературного произведения, которая сообщает о дальнейшей судьбе героев', 'world:literature/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:literary_device', 'world:literature/20'),
  ('dom:culture.literature', 'obj:epigraph', 'world:literature/20'),
  ('dom:culture.literature', 'obj:metaphor', 'world:literature/20'),
  ('dom:culture.literature', 'obj:simile', 'world:literature/20'),
  ('dom:culture.literature', 'obj:epithet', 'world:literature/20'),
  ('dom:culture.literature', 'obj:personification', 'world:literature/20'),
  ('dom:culture.literature', 'obj:allegory', 'world:literature/20'),
  ('dom:culture.literature', 'obj:prose', 'world:literature/20'),
  ('dom:culture.literature', 'obj:lyric', 'world:literature/20'),
  ('dom:culture.literature', 'obj:epic', 'world:literature/20'),
  ('dom:culture.literature', 'obj:narrator', 'world:literature/20'),
  ('dom:culture.literature', 'obj:climax', 'world:literature/20'),
  ('dom:culture.literature', 'obj:denouement', 'world:literature/20'),
  ('dom:culture.literature', 'obj:prologue', 'world:literature/20'),
  ('dom:culture.literature', 'obj:epilogue', 'world:literature/20');
