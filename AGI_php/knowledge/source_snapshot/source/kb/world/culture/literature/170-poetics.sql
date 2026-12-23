-- Литература: следующий уровень поэтики — повествование, время и пространство,
-- композиционные ходы, тропы и звуковая организация текста.
-- Метка строк — source = 'world:literature/170'.

DELETE FROM rita_concept WHERE source = 'world:literature/170';
DELETE FROM rita_relation WHERE source = 'world:literature/170';
DELETE FROM rita_essence WHERE source = 'world:literature/170';
DELETE FROM rita_domain_member WHERE source = 'world:literature/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:literary_narration', 'object', 'повествование', 'литературный', '', 'n', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_time', 'object', 'время', 'литературный', '', 'n', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_retrospection', 'object', 'ретроспекция', '', '', 'f', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_foreshadowing', 'object', 'предвосхищение', '', '', 'n', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_portrait', 'object', 'портрет', 'литературный', '', 'm', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_landscape', 'object', 'пейзаж', 'литературный', '', 'm', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_symbol', 'object', 'символ', 'литературный', '', 'm', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_hyperbole', 'object', 'гипербола', '', '', 'f', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_litotes', 'object', 'литота', '', '', 'f', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_irony', 'object', 'ирония', 'литературный', '', 'f', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_oxymoron', 'object', 'оксюморон', '', '', 'm', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_alliteration', 'object', 'аллитерация', '', '', 'f', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_assonance', 'object', 'ассонанс', '', '', 'm', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_meter', 'object', 'размер', 'стихотворный', '', 'm', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_rhythm', 'object', 'ритм', 'стихотворный', '', 'm', 'kb', 'world:literature/170', 'kb', NULL),
  ('obj:literary_frame', 'object', 'рамка', 'композиционный', '', 'f', 'kb', 'world:literature/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_narration', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_narration', 'part_of', 'obj:literature', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_time', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_time', 'part_of', 'obj:literature', NULL, 2, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_retrospection', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_foreshadowing', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_portrait', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_landscape', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_symbol', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_hyperbole', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_litotes', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_irony', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_oxymoron', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_alliteration', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_assonance', 'is_a', 'obj:literary_device', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_meter', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_rhythm', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_frame', 'is_a', 'obj:literary_composition', NULL, 1, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_narration', 'used_for', 'act:read', NULL, 2, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_retrospection', 'used_for', 'act:write', NULL, 2, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_foreshadowing', 'used_for', 'act:write', NULL, 2, 'kb', 'world:literature/170', 'kb'),
  ('obj:literary_frame', 'part_of', 'obj:literary_composition', NULL, 2, 'kb', 'world:literature/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:literary_narration', 1, 'essential', 'is_a', 'obj:text', 'литературное повествование — изложение событий и состояний в произведении от имени рассказчика или повествователя', 'world:literature/170'),
  ('obj:literary_time', 1, 'essential', 'is_a', 'obj:notion', 'литературное время — изображённая в произведении последовательность и длительность событий', 'world:literature/170'),
  ('obj:literary_retrospection', 1, 'essential', 'is_a', 'obj:literary_device', 'ретроспекция — композиционный приём возвращения повествования к событиям прошлого', 'world:literature/170'),
  ('obj:literary_foreshadowing', 1, 'essential', 'is_a', 'obj:literary_device', 'предвосхищение — намёк на событие или результат, который произойдёт позднее', 'world:literature/170'),
  ('obj:literary_portrait', 1, 'essential', 'is_a', 'obj:literary_device', 'литературный портрет — описание внешности персонажа, помогающее раскрыть его образ', 'world:literature/170'),
  ('obj:literary_landscape', 1, 'essential', 'is_a', 'obj:literary_device', 'литературный пейзаж — описание природы в произведении, связанное с местом действия или состоянием героя', 'world:literature/170'),
  ('obj:literary_symbol', 1, 'essential', 'is_a', 'obj:literary_device', 'литературный символ — образ, который кроме прямого значения передаёт более общий смысл', 'world:literature/170'),
  ('obj:literary_hyperbole', 1, 'essential', 'is_a', 'obj:literary_device', 'гипербола — художественное преувеличение размера, силы или значения предмета', 'world:literature/170'),
  ('obj:literary_litotes', 1, 'essential', 'is_a', 'obj:literary_device', 'литота — художественное преуменьшение размера, силы или значения предмета', 'world:literature/170'),
  ('obj:literary_irony', 1, 'essential', 'is_a', 'obj:literary_device', 'литературная ирония — выражение, в котором подразумеваемый смысл отличается от буквального', 'world:literature/170'),
  ('obj:literary_oxymoron', 1, 'essential', 'is_a', 'obj:literary_device', 'оксюморон — сочетание слов с противоположными значениями, создающее новый образ', 'world:literature/170'),
  ('obj:literary_alliteration', 1, 'essential', 'is_a', 'obj:literary_device', 'аллитерация — повтор согласных звуков для усиления выразительности речи', 'world:literature/170'),
  ('obj:literary_assonance', 1, 'essential', 'is_a', 'obj:literary_device', 'ассонанс — повтор гласных звуков для усиления звучания стиха', 'world:literature/170'),
  ('obj:literary_meter', 1, 'essential', 'is_a', 'obj:notion', 'стихотворный размер — схема чередования ударных и безударных слогов в стихе', 'world:literature/170'),
  ('obj:literary_rhythm', 1, 'essential', 'is_a', 'obj:notion', 'стихотворный ритм — повторяющееся чередование ударных и безударных слогов в стихотворной речи', 'world:literature/170'),
  ('obj:literary_frame', 1, 'essential', 'is_a', 'obj:literary_composition', 'композиционная рамка — приём, при котором начало и конец произведения образуют смысловое обрамление действия', 'world:literature/170');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:literary_narration', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_time', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_retrospection', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_foreshadowing', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_portrait', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_landscape', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_symbol', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_hyperbole', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_litotes', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_irony', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_oxymoron', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_alliteration', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_assonance', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_meter', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_rhythm', 'world:literature/170'),
  ('dom:culture.literature', 'obj:literary_frame', 'world:literature/170');
