-- Психология: дополнительные числа и связи, полезные для проверки понимания ученика.
-- Новых понятий, событий и шагов истории нет. Метка строк — world:psychology/200.
-- Источники: George A. Miller, «The Magical Number Seven, Plus or Minus Two»,
-- 1956; Nelson Cowan, «The magical number 4 in short-term memory», 2001;
-- MedlinePlus, Sleep and Your Health; American Academy of Sleep Medicine,
-- рекомендации о сне детей, 2016; OpenStax, Anatomy and Physiology 2e;
-- Wechsler Adult Intelligence Scale, техническое руководство.

DELETE FROM rita_relation WHERE source = 'world:psychology/200';
DELETE FROM rita_measure WHERE source = 'world:psychology/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:awareness', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/200', 'kb'),
  ('obj:psychological_state', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/200', 'kb'),
  ('obj:individual_difference', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/200', 'kb'),
  ('obj:developmental_psychology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/200', 'kb'),
  ('obj:social_psychology', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/200', 'kb'),
  ('obj:clinical_psychology', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:psychology/200', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:memory', 'short_term_capacity_lower', 'нижняя оценка объёма кратковременной памяти', 5, 1, 'элемент', 'приближённая нижняя граница диапазона пять–девять элементов; зависит от материала и группировки', 'kb', 'world:psychology/200 — George A. Miller, «The Magical Number Seven, Plus or Minus Two», Psychological Review, 1956'),
  ('obj:memory', 'short_term_capacity_upper', 'верхняя оценка объёма кратковременной памяти', 9, 1, 'элемент', 'приближённая верхняя граница диапазона пять–девять элементов; зависит от материала и группировки', 'kb', 'world:psychology/200 — George A. Miller, «The Magical Number Seven, Plus or Minus Two», Psychological Review, 1956'),
  ('obj:attention', 'capacity_lower', 'нижняя оценка объёма внимания', 3, 1, 'объект', 'приближённая оценка одновременно удерживаемых объектов; индивидуальные различия возможны', 'kb', 'world:psychology/200 — Nelson Cowan, «The magical number 4 in short-term memory», 2001'),
  ('obj:attention', 'capacity_upper', 'верхняя оценка объёма внимания', 5, 1, 'объект', 'приближённая оценка одновременно удерживаемых объектов; зависит от материала и условий задания', 'kb', 'world:psychology/200 — Nelson Cowan, «The magical number 4 in short-term memory», 2001'),
  ('obj:sleep', 'adult_duration_lower', 'нижняя граница обычной потребности взрослого во сне', 7, 1, 'ч', 'ориентир за сутки для взрослого человека; индивидуальная потребность различается', 'kb', 'world:psychology/200 — MedlinePlus, Sleep and Your Health'),
  ('obj:sleep', 'adult_duration_upper', 'верхняя граница обычной потребности взрослого во сне', 9, 1, 'ч', 'ориентир за сутки для взрослого человека; индивидуальная потребность различается', 'kb', 'world:psychology/200 — MedlinePlus, Sleep and Your Health'),
  ('obj:child', 'schoolchild_sleep_lower', 'нижняя граница потребности школьника во сне', 9, 1, 'ч', 'ориентир за сутки для детей шести–тринадцати лет', 'kb', 'world:psychology/200 — American Academy of Sleep Medicine, рекомендации о сне детей, 2016'),
  ('obj:child', 'schoolchild_sleep_upper', 'верхняя граница потребности школьника во сне', 11, 1, 'ч', 'ориентир за сутки для детей шести–тринадцати лет', 'kb', 'world:psychology/200 — American Academy of Sleep Medicine, рекомендации о сне детей, 2016'),
  ('obj:sleep', 'cycles_per_night_lower', 'нижняя оценка числа циклов сна за ночь', 4, 1, 'цикл', 'обычный диапазон составляет примерно четыре–шесть циклов за ночь', 'kb', 'world:psychology/200 — OpenStax, Anatomy and Physiology 2e, раздел о сне'),
  ('obj:sleep', 'cycles_per_night_upper', 'верхняя оценка числа циклов сна за ночь', 6, 1, 'цикл', 'обычный диапазон составляет примерно четыре–шесть циклов за ночь', 'kb', 'world:psychology/200 — OpenStax, Anatomy and Physiology 2e, раздел о сне'),
  ('obj:brain', 'mass', 'масса мозга взрослого человека', 1400, 1, 'г', 'приближённая масса; зависит от индивидуальных особенностей', 'kb', 'world:psychology/200 — OpenStax, Anatomy and Physiology 2e, раздел о мозге'),
  ('obj:brain', 'body_mass_share', 'доля массы мозга в массе тела', 2, 100, '%', 'приближённая доля у взрослого человека', 'kb', 'world:psychology/200 — OpenStax, Anatomy and Physiology 2e, раздел о мозге');
