-- Психология: числа для проверки ученика и понятия психологического учебного ответа.
-- Метка строк — world:psychology/150. Источники: учебник общей психологии;
-- American Psychological Association, Dictionary of Psychology; Standards for
-- Educational and Psychological Testing, AERA, APA и NCME, 2014; Nelson Cowan,
-- «The magical number 4 in short-term memory», 2001; Ebbinghaus, «Memory» (1885).

DELETE FROM rita_concept WHERE source = 'world:psychology/150';
DELETE FROM rita_relation WHERE source = 'world:psychology/150';
DELETE FROM rita_essence WHERE source = 'world:psychology/150';
DELETE FROM rita_domain_member WHERE source = 'world:psychology/150';
DELETE FROM rita_measure WHERE source = 'world:psychology/150';




REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:working_memory', 'capacity_lower_bound', 'нижняя оценка объёма рабочей памяти', 3, 1, 'блок', 'оценка зависит от материала, группировки и условий задания', 'kb', 'world:psychology/150 — Nelson Cowan, «The magical number 4 in short-term memory», 2001'),
  ('obj:working_memory', 'capacity_upper_bound', 'верхняя оценка объёма рабочей памяти', 5, 1, 'блок', 'оценка смысловых блоков; индивидуальные различия и группировка меняют результат', 'kb', 'world:psychology/150 — Nelson Cowan, «The magical number 4 in short-term memory», 2001');

