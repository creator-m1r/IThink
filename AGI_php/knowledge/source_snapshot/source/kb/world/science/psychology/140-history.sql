-- Психология: новые шаги истории области после 2013 года.
-- Новых понятий и связей нет; метка строк — source = 'world:psychology/140'.
-- Источники: Open Science Collaboration, «Estimating the reproducibility of psychological science», Science;
-- Society for Improvement of Psychological Science; Всемирная организация здравоохранения, МКБ-11;
-- American Psychological Association, материалы о телепсихологии, пандемии COVID-19
-- и социальных сетях.

DELETE FROM rita_history WHERE source LIKE 'world:psychology/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.psychology', 22, 2015, '2015', 'В 2015 году проект Open Science Collaboration опубликовал проверку воспроизводимости результатов ста психологических исследований.', NULL, 'world:psychology/140 — Open Science Collaboration, «Estimating the reproducibility of psychological science», Science'),
  ('dom:science.psychology', 23, 2017, '2017', 'В 2017 году была создана международная сеть Psychological Science Accelerator для многолабораторных исследований в психологии.', NULL, 'world:psychology/140 — Psychological Science Accelerator, официальный обзор проекта'),
  ('dom:science.psychology', 24, 2018, '2018', 'В 2018 году участники психологического научного сообщества учредили Society for the Improvement of Psychological Science для развития открытых и воспроизводимых методов.', NULL, 'world:psychology/140 — Society for Improvement of Psychological Science, история организации'),
  ('dom:science.psychology', 25, 2019, '2019', 'В 2019 году Всемирная ассамблея здравоохранения приняла одиннадцатый пересмотр Международной классификации болезней, включивший раздел о психических, поведенческих и нейроразвитийных расстройствах.', NULL, 'world:psychology/140 — Всемирная организация здравоохранения, International Classification of Diseases 11th Revision'),
  ('dom:science.psychology', 26, 2020, '2020', 'В 2020 году пандемия COVID-19 ускорила применение дистанционных психологических услуг и исследование психологических последствий чрезвычайных ситуаций.', NULL, 'world:psychology/140 — American Psychological Association, материалы о telepsychology и COVID-19'),
  ('dom:science.psychology', 27, 2021, '2021', 'В 2021 году Всемирная организация здравоохранения выпустила руководство по укреплению психического здоровья детей и подростков.', NULL, 'world:psychology/140 — Всемирная организация здравоохранения, «Guidance on community mental health services»'),
  ('dom:science.psychology', 28, 2022, '2022', 'В 2022 году одиннадцатый пересмотр Международной классификации болезней вступил в действие и стал использоваться государствами-участниками Всемирной организации здравоохранения.', NULL, 'world:psychology/140 — Всемирная организация здравоохранения, International Classification of Diseases 11th Revision'),
  ('dom:science.psychology', 29, 2023, '2023', 'В 2023 году Американская психологическая ассоциация опубликовала консультативное заключение о влиянии социальных сетей на психическое здоровье подростков.', NULL, 'world:psychology/140 — American Psychological Association, «Health Advisory on Social Media Use in Adolescence»');
