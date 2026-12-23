-- Психология: психометрия, память и функции, поддерживающие обучение ученика.
-- Метка строк — world:psychology/100. Источники: учебник общей психологии;
-- American Psychological Association, Dictionary of Psychology; Nelson Cowan,
-- «The magical number 4 in short-term memory», 2001; Standards for Educational
-- and Psychological Testing, AERA, APA и NCME, 2014; Wechsler Adult Intelligence
-- Scale, техническое руководство; World Health Organization, «Adolescent health».

DELETE FROM rita_concept WHERE source = 'world:psychology/100';
DELETE FROM rita_relation WHERE source = 'world:psychology/100';
DELETE FROM rita_essence WHERE source = 'world:psychology/100';
DELETE FROM rita_domain_member WHERE source = 'world:psychology/100';
DELETE FROM rita_measure WHERE source = 'world:psychology/100';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:psychological_test', 'object', 'тест', 'психологический', '', 'm', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:questionnaire', 'object', 'опросник', '', '', 'm', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:psychometric_scale', 'object', 'шкала', 'психометрический', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:standardization', 'object', 'стандартизация', '', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:validity', 'object', 'валидность', '', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:control_group', 'object', 'группа', 'контрольный', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:executive_function', 'object', 'функция', 'исполнительный', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:working_memory', 'object', 'память', 'рабочий', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:long_term_memory', 'object', 'память', 'долговременный', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:episodic_memory', 'object', 'память', 'эпизодический', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:semantic_memory', 'object', 'память', 'семантический', '', 'f', 'kb', 'world:psychology/100', 'kb', NULL),
  ('obj:developmental_stage', 'object', 'этап', 'возрастной', '', 'm', 'kb', 'world:psychology/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:psychological_test', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:questionnaire', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:psychometric_scale', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:standardization', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:validity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:control_group', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:executive_function', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:working_memory', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:long_term_memory', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:episodic_memory', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:semantic_memory', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:developmental_stage', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:psychological_test', 'has_part', 'obj:questionnaire', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:psychological_test', 'has_part', 'obj:psychometric_scale', NULL, 2, 'kb', 'world:psychology/100', 'kb'),
  ('obj:psychological_test', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:questionnaire', 'has_part', 'obj:psychometric_scale', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:questionnaire', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:psychometric_scale', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:standardization', 'has_part', 'obj:control_group', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:standardization', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:validity', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:control_group', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:executive_function', 'has_part', 'obj:working_memory', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:executive_function', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:working_memory', 'has_part', 'obj:attention', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:working_memory', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:long_term_memory', 'has_part', 'obj:episodic_memory', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:long_term_memory', 'has_part', 'obj:semantic_memory', NULL, 2, 'kb', 'world:psychology/100', 'kb'),
  ('obj:long_term_memory', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:episodic_memory', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:semantic_memory', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/100', 'kb'),
  ('obj:developmental_stage', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:psychological_test', 1, 'essential', 'is_a', 'obj:activity', 'психологический тест — стандартизированная процедура, которая измеряет психологические свойства или особенности выполнения заданий', 'world:psychology/100'),
  ('obj:questionnaire', 1, 'essential', 'is_a', 'obj:activity', 'опросник — набор вопросов или утверждений, на которые человек отвечает для изучения его свойств, состояний или опыта', 'world:psychology/100'),
  ('obj:psychometric_scale', 1, 'essential', 'is_a', 'obj:notion', 'психометрическая шкала — правило, по которому ответы превращают в упорядоченные или числовые оценки психологического признака', 'world:psychology/100'),
  ('obj:standardization', 1, 'essential', 'is_a', 'obj:process', 'стандартизация — установление единых условий проведения и обработки психологического измерения', 'world:psychology/100'),
  ('obj:validity', 1, 'essential', 'is_a', 'prop:property', 'валидность — степень, в которой метод действительно измеряет заявленный психологический признак', 'world:psychology/100'),
  ('obj:control_group', 1, 'essential', 'is_a', 'obj:group_people', 'контрольная группа — группа участников, с которой сравнивают результаты другой группы в исследовании', 'world:psychology/100'),
  ('obj:executive_function', 1, 'essential', 'is_a', 'obj:activity', 'исполнительная функция — управление вниманием, памятью и действиями для достижения цели', 'world:psychology/100'),
  ('obj:working_memory', 1, 'essential', 'is_a', 'obj:activity', 'рабочая память — временное удержание и мысленное преобразование сведений во время выполнения задачи', 'world:psychology/100'),
  ('obj:long_term_memory', 1, 'essential', 'is_a', 'obj:activity', 'долговременная память — сохранение и воспроизведение сведений после длительного промежутка времени', 'world:psychology/100'),
  ('obj:episodic_memory', 1, 'essential', 'is_a', 'obj:activity', 'эпизодическая память — память о пережитых событиях, связанных с местом и временем', 'world:psychology/100'),
  ('obj:semantic_memory', 1, 'essential', 'is_a', 'obj:activity', 'семантическая память — память о значениях слов, понятиях и общих сведениях о мире', 'world:psychology/100'),
  ('obj:developmental_stage', 1, 'essential', 'is_a', 'obj:notion', 'возрастной этап — отрезок развития человека с характерными изменениями психики и деятельности', 'world:psychology/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.psychology', 'obj:psychological_test', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:questionnaire', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:psychometric_scale', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:standardization', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:validity', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:control_group', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:executive_function', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:working_memory', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:long_term_memory', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:episodic_memory', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:semantic_memory', 'world:psychology/100'),
  ('dom:science.psychology', 'obj:developmental_stage', 'world:psychology/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:psychological_test', 'iq_mean', 'среднее значение шкалы интеллекта', 100, 1, 'балл', 'нормированная шкала Векслера для взрослых; среднее значение в нормативной выборке', 'kb', 'world:psychology/100 — Wechsler Adult Intelligence Scale, техническое руководство'),
  ('obj:psychological_test', 'iq_standard_deviation', 'стандартное отклонение шкалы интеллекта', 15, 1, 'балл', 'нормированная шкала Векслера для взрослых; значение стандартного отклонения', 'kb', 'world:psychology/100 — Wechsler Adult Intelligence Scale, техническое руководство'),
  ('obj:questionnaire', 'likert_response_categories', 'число категорий ответа в типичной шкале Лайкерта', 5, 1, 'категория', 'часто применяемый вариант шкалы; конкретный опросник может иметь другое число категорий', 'kb', 'world:psychology/100 — учебник общей психологии, раздел «Опросники»'),
  ('obj:psychometric_scale', 'common_likert_categories', 'число категорий распространённой шкалы Лайкерта', 5, 1, 'категория', 'вариант от полного несогласия до полного согласия; шкалы бывают и другого размера', 'kb', 'world:psychology/100 — American Psychological Association, Dictionary of Psychology, «Likert scale»'),
  ('obj:working_memory', 'capacity_chunks', 'объём рабочей памяти', 4, 1, 'блок', 'примерная оценка одновременно удерживаемых смысловых блоков у взрослого человека', 'kb', 'world:psychology/100 — Nelson Cowan, «The magical number 4 in short-term memory», 2001'),
  ('obj:executive_function', 'core_components', 'число основных компонентов исполнительных функций', 3, 1, 'компонент', 'часто выделяют торможение, рабочую память и когнитивную гибкость; модели различаются', 'kb', 'world:psychology/100 — учебник общей психологии, раздел «Исполнительные функции»'),
  ('obj:developmental_stage', 'adolescence_start_age', 'нижняя граница подросткового возраста', 10, 1, 'год', 'граница подросткового возраста в рабочем определении Всемирной организации здравоохранения', 'kb', 'world:psychology/100 — World Health Organization, «Adolescent health»'),
  ('obj:developmental_stage', 'adolescence_end_age', 'верхняя граница подросткового возраста', 19, 1, 'год', 'граница подросткового возраста в рабочем определении Всемирной организации здравоохранения', 'kb', 'world:psychology/100 — World Health Organization, «Adolescent health»'),
  ('obj:long_term_memory', 'declarative_subsystems', 'число основных подсистем декларативной памяти', 2, 1, 'подсистема', 'эпизодическая и семантическая память', 'kb', 'world:psychology/100 — учебник общей психологии, раздел «Память»'),
  ('obj:sleep', 'cycles_per_night_typical', 'типичное число циклов сна за ночь', 5, 1, 'цикл', 'обычно за ночь проходит около четырёх-шести циклов сна', 'kb', 'world:psychology/100 — OpenStax, Anatomy and Physiology 2e, раздел о сне'),
  ('obj:sleep', 'non_rem_rem_stages', 'число крупных состояний цикла сна', 2, 1, 'состояние', 'медленный сон и быстрый сон; внутри медленного сна выделяют дополнительные стадии', 'kb', 'world:psychology/100 — OpenStax, Anatomy and Physiology 2e, раздел о сне'),
  ('obj:memory', 'working_memory_capacity_estimate', 'оценка объёма рабочей памяти', 4, 1, 'элемент', 'оценка смысловых блоков, удерживаемых одновременно; зависит от материала и группировки', 'kb', 'world:psychology/100 — Nelson Cowan, «The magical number 4 in short-term memory», 2001');
