-- Языкознание, задача 580: виды, методы и явления языка.
-- Метка строк — source = 'world:linguistics/580'.

DELETE FROM rita_concept WHERE source = 'world:linguistics/580';
DELETE FROM rita_relation WHERE source = 'world:linguistics/580';
DELETE FROM rita_essence WHERE source = 'world:linguistics/580';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/580';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:language_change_linguistic', 'object', 'изменение', 'языковое', '', 'n', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:language_contact_zone_linguistic', 'object', 'зона', 'языкового контактная', '', 'f', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:linguistic_area_linguistic', 'object', 'область', 'языковая', '', 'f', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:language_documentation_method_linguistic', 'object', 'документирование', 'языковое', '', 'n', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:language_planning_linguistic', 'object', 'планирование', 'языковое', '', 'n', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:terminology_linguistic', 'object', 'терминология', 'отраслевая', '', 'f', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:dictionary_linguistic', 'object', 'словарь', 'лингвистический', '', 'm', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:personal_name_linguistic', 'object', 'имя', 'личное', '', 'n', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:place_name_linguistic', 'object', 'название', 'географическое', '', 'n', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:phonological_process_linguistic', 'object', 'процесс', 'фонологический', '', 'm', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:semantic_change_linguistic', 'object', 'изменение', 'семантическое', '', 'n', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:discourse_linguistic', 'object', 'дискурс', 'языковой', '', 'm', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:conversation_linguistic', 'object', 'разговор', 'устный', '', 'm', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:language_attitude_linguistic', 'object', 'отношение', 'языковое', '', 'n', 'kb', 'world:linguistics/580', 'kb', NULL),
  ('obj:language_shift_linguistic', 'object', 'сдвиг', 'языковой', '', 'm', 'kb', 'world:linguistics/580', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language_change_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:language_contact_zone_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:linguistic_area_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:language_documentation_method_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:language_planning_linguistic', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:terminology_linguistic', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:dictionary_linguistic', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:personal_name_linguistic', 'is_a', 'obj:name', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:place_name_linguistic', 'is_a', 'obj:name', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:phonological_process_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:semantic_change_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:discourse_linguistic', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:conversation_linguistic', 'is_a', 'obj:communication', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:language_attitude_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:language_shift_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:linguistic_area_linguistic', 'has_part', 'obj:language', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:language_documentation_method_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:dictionary_linguistic', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:terminology_linguistic', 'has_part', 'obj:word', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:discourse_linguistic', 'has_part', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/580', 'kb'),
  ('obj:conversation_linguistic', 'has_part', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/580', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:language_change_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'языковое изменение — историческое изменение языковой системы или её употребления.', 'world:linguistics/580'),
  ('obj:language_contact_zone_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'контактная зона языкового — область длительного взаимодействия носителей разных языков.', 'world:linguistics/580'),
  ('obj:linguistic_area_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'языковая область — территория, где языки приобрели сходные черты из-за контактов.', 'world:linguistics/580'),
  ('obj:language_documentation_method_linguistic', 1, 'essential', 'is_a', 'obj:method', 'языковое документирование — метод систематической записи и описания языка.', 'world:linguistics/580'),
  ('obj:language_planning_linguistic', 1, 'essential', 'is_a', 'obj:activity', 'языковое планирование — деятельность по целенаправленному изменению статуса и употребления языка.', 'world:linguistics/580'),
  ('obj:terminology_linguistic', 1, 'essential', 'is_a', 'obj:science', 'отраслевая терминология — совокупность терминов определённой области знания.', 'world:linguistics/580'),
  ('obj:dictionary_linguistic', 1, 'essential', 'is_a', 'obj:text', 'лингвистический словарь — справочное издание, описывающее слова и их языковые свойства.', 'world:linguistics/580'),
  ('obj:personal_name_linguistic', 1, 'essential', 'is_a', 'obj:name', 'личное имя — собственное имя человека.', 'world:linguistics/580'),
  ('obj:place_name_linguistic', 1, 'essential', 'is_a', 'obj:name', 'географическое название — собственное имя географического объекта.', 'world:linguistics/580'),
  ('obj:phonological_process_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'фонологический процесс — закономерное изменение звуков в определённых позициях языка.', 'world:linguistics/580'),
  ('obj:semantic_change_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'семантическое изменение — изменение значения языковой единицы в ходе её употребления.', 'world:linguistics/580'),
  ('obj:discourse_linguistic', 1, 'essential', 'is_a', 'obj:text', 'языковой дискурс — связная речь, рассматриваемая вместе с условиями её создания и понимания.', 'world:linguistics/580'),
  ('obj:conversation_linguistic', 1, 'essential', 'is_a', 'obj:communication', 'устный разговор — непосредственное речевое общение двух или нескольких участников.', 'world:linguistics/580'),
  ('obj:language_attitude_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'языковое отношение — оценка и эмоциональная установка человека или группы по отношению к языку.', 'world:linguistics/580'),
  ('obj:language_shift_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'языковой сдвиг — постепенная замена одного языка другим в общении сообщества.', 'world:linguistics/580');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:language_change_linguistic', 2, 'fact', 'fact', '', 'Языковое изменение происходит постепенно и может затрагивать звуки, формы, значения и словарь.', 'world:linguistics/580'),
  ('obj:language_contact_zone_linguistic', 2, 'fact', 'fact', '', 'В контактной зоне языки могут обмениваться словами и грамматическими чертами.', 'world:linguistics/580'),
  ('obj:linguistic_area_linguistic', 2, 'fact', 'fact', '', 'Языковая область объединяет языки по общим чертам, а не обязательно по происхождению.', 'world:linguistics/580'),
  ('obj:language_documentation_method_linguistic', 2, 'fact', 'fact', '', 'Языковое документирование включает записи речи, расшифровки и описание языковых данных.', 'world:linguistics/580'),
  ('obj:language_planning_linguistic', 2, 'fact', 'fact', '', 'Языковое планирование может устанавливать нормы письма и терминологии.', 'world:linguistics/580'),
  ('obj:terminology_linguistic', 2, 'fact', 'fact', '', 'Отраслевая терминология помогает точно называть специальные понятия.', 'world:linguistics/580'),
  ('obj:dictionary_linguistic', 2, 'fact', 'fact', '', 'Лингвистический словарь может содержать толкования, грамматические сведения и примеры употребления.', 'world:linguistics/580'),
  ('obj:personal_name_linguistic', 2, 'fact', 'fact', '', 'Личное имя отличает человека внутри сообщества и может иметь несколько языковых форм.', 'world:linguistics/580'),
  ('obj:place_name_linguistic', 2, 'fact', 'fact', '', 'Географические названия сохраняют сведения об истории и языках местности.', 'world:linguistics/580'),
  ('obj:phonological_process_linguistic', 2, 'fact', 'fact', '', 'Фонологический процесс может зависеть от соседних звуков и положения в слове.', 'world:linguistics/580'),
  ('obj:semantic_change_linguistic', 2, 'fact', 'fact', '', 'Семантическое изменение может расширять или сужать значение слова.', 'world:linguistics/580'),
  ('obj:discourse_linguistic', 2, 'fact', 'fact', '', 'Языковой дискурс включает последовательность высказываний и контекст общения.', 'world:linguistics/580'),
  ('obj:conversation_linguistic', 2, 'fact', 'fact', '', 'Устный разговор обычно включает чередование реплик участников.', 'world:linguistics/580'),
  ('obj:language_attitude_linguistic', 2, 'fact', 'fact', '', 'Языковое отношение влияет на выбор языка и его вариантов в общении.', 'world:linguistics/580'),
  ('obj:language_shift_linguistic', 2, 'fact', 'fact', '', 'Языковой сдвиг часто сопровождается сокращением передачи прежнего языка детям.', 'world:linguistics/580');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language_change_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:language_contact_zone_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:linguistic_area_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:language_documentation_method_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:language_planning_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:terminology_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:dictionary_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:personal_name_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:place_name_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:phonological_process_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:semantic_change_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:discourse_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:conversation_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:language_attitude_linguistic', 'world:linguistics/580'),
  ('dom:science.linguistics', 'obj:language_shift_linguistic', 'world:linguistics/580');
