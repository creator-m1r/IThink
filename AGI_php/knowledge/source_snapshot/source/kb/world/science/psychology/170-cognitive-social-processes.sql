-- Психология: дополнительные когнитивные, мотивационные и социальные процессы.
-- Метка строк — world:psychology/170. Источники: Большая российская энциклопедия,
-- статьи «Атрибуция», «Мышление», «Обучение», «Социальная психология»;
-- American Psychological Association, Dictionary of Psychology; учебник общей психологии.

DELETE FROM rita_concept WHERE source = 'world:psychology/170';
DELETE FROM rita_relation WHERE source = 'world:psychology/170';
DELETE FROM rita_essence WHERE source = 'world:psychology/170';
DELETE FROM rita_domain_member WHERE source = 'world:psychology/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:attribution', 'object', 'атрибуция', '', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:internal_attribution', 'object', 'атрибуция', 'внутренний', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:external_attribution', 'object', 'атрибуция', 'внешний', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:rumination', 'object', 'переживание', '', '', 'n', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:cognitive_load', 'object', 'нагрузка', 'когнитивный', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:mental_set', 'object', 'установка', 'мысленный', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:insight', 'object', 'инсайт', '', '', 'm', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:observational_learning', 'object', 'обучение', 'наблюдательный', '', 'n', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:imitation', 'object', 'подражание', '', '', 'n', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:social_facilitation', 'object', 'облегчение', 'социальный', '', 'n', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:bystander_effect', 'object', 'эффект', '', 'свидетеля:gen_sg', 'm', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:diffusion_responsibility', 'object', 'диффузия', '', 'ответственность:gen_sg', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:attachment_style', 'object', 'стиль', '', 'привязанность:gen_sg', 'm', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:coping', 'object', 'преодоление', 'психологический', '', 'n', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:arousal', 'object', 'активация', '', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:emotion_expression', 'object', 'выражение', 'эмоциональный', '', 'n', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:decision_heuristic', 'object', 'эвристика', 'решающий', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL),
  ('obj:procrastination', 'object', 'прокрастинация', '', '', 'f', 'kb', 'world:psychology/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:attribution', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:internal_attribution', 'is_a', 'obj:attribution', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:external_attribution', 'is_a', 'obj:attribution', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:rumination', 'is_a', 'obj:mental_process', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:cognitive_load', 'is_a', 'obj:psychological_state', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:mental_set', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:insight', 'is_a', 'obj:mental_process', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:observational_learning', 'is_a', 'obj:mental_process', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:imitation', 'is_a', 'obj:behavior', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:social_facilitation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:bystander_effect', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:diffusion_responsibility', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:attachment_style', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:coping', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:arousal', 'is_a', 'obj:psychological_state', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:emotion_expression', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:decision_heuristic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:procrastination', 'is_a', 'obj:behavior', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:observational_learning', 'has_part', 'obj:imitation', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:coping', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:observational_learning', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:decision_heuristic', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:psychology/170', 'kb'),
  ('obj:emotion_expression', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:psychology/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:attribution', 1, 'essential', 'is_a', 'obj:notion', 'атрибуция — объяснение человеком причин собственного поведения или поведения другого человека', 'world:psychology/170'),
  ('obj:attribution', 2, 'fact', 'fact', '', 'Атрибуция может быть направлена на причины, связанные с человеком, или на обстоятельства ситуации.', 'world:psychology/170'),
  ('obj:internal_attribution', 1, 'essential', 'is_a', 'obj:attribution', 'внутренняя атрибуция — объяснение поведения свойствами, намерениями или усилиями человека', 'world:psychology/170'),
  ('obj:external_attribution', 1, 'essential', 'is_a', 'obj:attribution', 'внешняя атрибуция — объяснение поведения обстоятельствами ситуации или воздействием среды', 'world:psychology/170'),
  ('obj:rumination', 1, 'essential', 'is_a', 'obj:mental_process', 'переживание — повторяющееся сосредоточение на неприятных мыслях и переживаниях без перехода к решению задачи', 'world:psychology/170'),
  ('obj:rumination', 2, 'fact', 'fact', '', 'Руминация поддерживает внимание на причине или последствиях трудного события.', 'world:psychology/170'),
  ('obj:cognitive_load', 1, 'essential', 'is_a', 'obj:psychological_state', 'когнитивная нагрузка — объём умственных ресурсов, занятых обработкой сведений при выполнении задачи', 'world:psychology/170'),
  ('obj:cognitive_load', 2, 'fact', 'fact', '', 'Когнитивная нагрузка зависит от сложности материала, способа его предъявления и опыта человека.', 'world:psychology/170'),
  ('obj:mental_set', 1, 'essential', 'is_a', 'prop:property', 'мысленная установка — привычный способ воспринимать задачу и искать её решение', 'world:psychology/170'),
  ('obj:insight', 1, 'essential', 'is_a', 'obj:mental_process', 'инсайт — внезапное понимание способа решения задачи или связи между её элементами', 'world:psychology/170'),
  ('obj:insight', 2, 'fact', 'fact', '', 'Инсайт часто переживается как резкое появление ясного решения после периода поиска.', 'world:psychology/170'),
  ('obj:observational_learning', 1, 'essential', 'is_a', 'obj:mental_process', 'наблюдательное обучение — приобретение знаний или способов поведения через наблюдение за действиями другого человека', 'world:psychology/170'),
  ('obj:observational_learning', 2, 'fact', 'fact', '', 'Наблюдательное обучение не требует непосредственного выполнения действия в момент наблюдения.', 'world:psychology/170'),
  ('obj:imitation', 1, 'essential', 'is_a', 'obj:behavior', 'подражание — воспроизведение человеком действий или способов поведения другого человека', 'world:psychology/170'),
  ('obj:social_facilitation', 1, 'essential', 'is_a', 'obj:process', 'социальное облегчение — изменение выполнения действия из-за присутствия других людей', 'world:psychology/170'),
  ('obj:bystander_effect', 1, 'essential', 'is_a', 'obj:notion', 'эффект свидетеля — снижение вероятности индивидуальной помощи при наличии других наблюдателей', 'world:psychology/170'),
  ('obj:diffusion_responsibility', 1, 'essential', 'is_a', 'obj:process', 'диффузия ответственности — распределение чувства личной ответственности между участниками группы', 'world:psychology/170'),
  ('obj:attachment_style', 1, 'essential', 'is_a', 'obj:notion', 'стиль привязанности — относительно устойчивый способ строить близкие отношения и реагировать на разлуку', 'world:psychology/170'),
  ('obj:coping', 1, 'essential', 'is_a', 'obj:activity', 'психологическое преодоление — сознательные и поведенческие способы справляться с требованиями трудной ситуации', 'world:psychology/170'),
  ('obj:coping', 2, 'fact', 'fact', '', 'Совладание может быть направлено на изменение ситуации, регулирование переживаний или поиск поддержки.', 'world:psychology/170'),
  ('obj:arousal', 1, 'essential', 'is_a', 'obj:psychological_state', 'активация — уровень общей готовности психики и организма реагировать на значимый стимул', 'world:psychology/170'),
  ('obj:emotion_expression', 1, 'essential', 'is_a', 'obj:activity', 'эмоциональное выражение — проявление переживания в мимике, голосе, жестах или словах', 'world:psychology/170'),
  ('obj:decision_heuristic', 1, 'essential', 'is_a', 'obj:notion', 'решающая эвристика — упрощённое правило, которое помогает быстро выбрать вариант при ограниченных сведениях', 'world:psychology/170'),
  ('obj:decision_heuristic', 2, 'fact', 'fact', '', 'Эвристика экономит умственные усилия, но иногда приводит к систематической ошибке.', 'world:psychology/170'),
  ('obj:procrastination', 1, 'essential', 'is_a', 'obj:behavior', 'прокрастинация — откладывание намеренного действия несмотря на понимание его важности', 'world:psychology/170'),
  ('obj:procrastination', 2, 'fact', 'fact', '', 'Прокрастинация часто связана с трудностью начать действие, оценкой задачи и переживаемыми эмоциями.', 'world:psychology/170');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.psychology', 'obj:attribution', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:internal_attribution', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:external_attribution', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:rumination', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:cognitive_load', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:mental_set', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:insight', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:observational_learning', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:imitation', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:social_facilitation', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:bystander_effect', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:diffusion_responsibility', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:attachment_style', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:coping', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:arousal', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:emotion_expression', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:decision_heuristic', 'world:psychology/170'),
  ('dom:science.psychology', 'obj:procrastination', 'world:psychology/170');
