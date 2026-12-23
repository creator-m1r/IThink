-- Литература: дополнительные формы композиции, публикационного оформления и повествования.
-- Метка строк — source = 'world:literature/220'.
-- Сведения: учебник литературы для средней школы; Большая российская энциклопедия,
-- статьи «Композиция», «Хронотоп», «Верлибр», «Паратекст».

DELETE FROM rita_concept WHERE source = 'world:literature/220';
DELETE FROM rita_relation WHERE source = 'world:literature/220';
DELETE FROM rita_essence WHERE source = 'world:literature/220';
DELETE FROM rita_domain_member WHERE source = 'world:literature/220';
DELETE FROM rita_lemma_cand WHERE source = 'world:literature/220';

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('паратекст', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:literature/220', 'kb'),
  ('хронотоп', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:literature/220', 'kb');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:literary_prologue', 'object', 'пролог', '', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_epilogue', 'object', 'эпилог', '', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_climax', 'object', 'кульминация', '', '', 'f', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_denouement', 'object', 'развязка', '', '', 'f', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_paratext', 'object', 'паратекст', '', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_epigraph', 'object', 'эпиграф', '', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_preface', 'object', 'предисловие', '', '', 'n', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_afterword', 'object', 'послесловие', '', '', 'n', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_dedication', 'object', 'посвящение', '', '', 'n', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_annotation', 'object', 'аннотация', '', '', 'f', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_refrain', 'object', 'рефрен', '', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_free_verse', 'object', 'верлибр', '', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_stream_consciousness', 'object', 'поток', 'литературный', 'сознание:gen_sg', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_inner_monologue', 'object', 'монолог', 'внутренний литературный', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_unreliable_narrator', 'object', 'рассказчик', 'ненадёжный литературный', '', 'm', 'kb', 'world:literature/220', 'kb', NULL),
  ('obj:literary_chronotope', 'object', 'хронотоп', '', '', 'm', 'kb', 'world:literature/220', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_prologue', 'is_a', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_epilogue', 'is_a', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_climax', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_denouement', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_paratext', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_epigraph', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_preface', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_afterword', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_dedication', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_annotation', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_refrain', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_free_verse', 'is_a', 'obj:poetry', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_stream_consciousness', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_inner_monologue', 'is_a', 'obj:literary_dialogue', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_unreliable_narrator', 'is_a', 'obj:personage', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_chronotope', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_prologue', 'part_of', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_epilogue', 'part_of', 'obj:literary_composition', NULL, 2, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_climax', 'part_of', 'obj:plot', NULL, 4, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_denouement', 'part_of', 'obj:plot', NULL, 5, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_paratext', 'part_of', 'obj:literature', NULL, 10, 'kb', 'world:literature/220', 'kb'),
  ('obj:literary_chronotope', 'part_of', 'obj:literature', NULL, 11, 'kb', 'world:literature/220', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:literary_prologue', 1, 'essential', 'is_a', 'obj:literary_composition', 'пролог — вступительная часть произведения, предваряющая основное действие', 'world:literature/220'),
  ('obj:literary_epilogue', 1, 'essential', 'is_a', 'obj:literary_composition', 'эпилог — заключительная часть произведения, сообщающая о дальнейшей судьбе героев или итогах действия', 'world:literature/220'),
  ('obj:literary_climax', 1, 'essential', 'is_a', 'obj:part_notion', 'кульминация — высшая точка развития конфликта и напряжения в сюжете', 'world:literature/220'),
  ('obj:literary_denouement', 1, 'essential', 'is_a', 'obj:part_notion', 'развязка — часть сюжета, в которой разрешается основной конфликт произведения', 'world:literature/220'),
  ('obj:literary_paratext', 1, 'essential', 'is_a', 'obj:text', 'паратекст — элементы оформления и сопровождения произведения, связанные с его основным текстом', 'world:literature/220'),
  ('obj:literary_epigraph', 1, 'essential', 'is_a', 'obj:literary_device', 'эпиграф — короткая цитата или изречение перед произведением или его частью', 'world:literature/220'),
  ('obj:literary_preface', 1, 'essential', 'is_a', 'obj:text', 'предисловие — вступительный текст перед произведением, который объясняет его происхождение, замысел или особенности чтения', 'world:literature/220'),
  ('obj:literary_afterword', 1, 'essential', 'is_a', 'obj:text', 'послесловие — текст после произведения, содержащий комментарий, сведения об авторе или истории создания', 'world:literature/220'),
  ('obj:literary_dedication', 1, 'essential', 'is_a', 'obj:text', 'посвящение — надпись или часть произведения, указывающая, кому оно посвящено', 'world:literature/220'),
  ('obj:literary_annotation', 1, 'essential', 'is_a', 'obj:text', 'аннотация — краткое описание содержания и назначения произведения', 'world:literature/220'),
  ('obj:literary_refrain', 1, 'essential', 'is_a', 'obj:literary_device', 'рефрен — повторяющийся стих, строка или группа строк в произведении', 'world:literature/220'),
  ('obj:literary_free_verse', 1, 'essential', 'is_a', 'obj:poetry', 'верлибр — стихотворная форма без обязательной регулярной рифмы и метра', 'world:literature/220'),
  ('obj:literary_stream_consciousness', 1, 'essential', 'is_a', 'obj:literary_device', 'литературный поток сознания — приём передачи непрерывного движения мыслей, ощущений и воспоминаний героя', 'world:literature/220'),
  ('obj:literary_inner_monologue', 1, 'essential', 'is_a', 'obj:literary_dialogue', 'внутренний литературный монолог — переданная в тексте речь героя, обращённая к самому себе', 'world:literature/220'),
  ('obj:literary_unreliable_narrator', 1, 'essential', 'is_a', 'obj:personage', 'ненадёжный литературный рассказчик — повествователь, чьему сообщению читатель не может полностью доверять', 'world:literature/220'),
  ('obj:literary_chronotope', 1, 'essential', 'is_a', 'obj:notion', 'хронотоп — единство пространственных и временных отношений, изображённых в произведении', 'world:literature/220');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:literary_prologue', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_epilogue', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_climax', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_denouement', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_paratext', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_epigraph', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_preface', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_afterword', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_dedication', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_annotation', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_refrain', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_free_verse', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_stream_consciousness', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_inner_monologue', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_unreliable_narrator', 'world:literature/220'),
  ('dom:culture.literature', 'obj:literary_chronotope', 'world:literature/220');
