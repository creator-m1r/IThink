-- Психология: продолжение истории области после 1967 года — когнитивная наука,
-- социальное научение, диагностические классификации и современная психология.
-- Метка строк — source = 'world:psychology/90'.
-- Сведения: American Psychological Association, DSM-III и DSM-5; учебники общей
-- психологии; Daniel Kahneman, «Thinking, Fast and Slow».

DELETE FROM rita_history WHERE source LIKE 'world:psychology/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.psychology', 14, 1974, '1974', 'В 1974 году Даниэль Канеман и Амос Тверски описали эвристики и систематические искажения человеческих суждений.', 'obj:cognitive_bias', 'world:psychology/90 — Daniel Kahneman и Amos Tversky, «Judgment under Uncertainty: Heuristics and Biases», Science'),
  ('dom:science.psychology', 15, 1977, '1977', 'В 1977 году Альберт Бандура изложил социально-когнитивную теорию в книге «Социальное научение».', 'obj:behavior', 'world:psychology/90 — Большая российская энциклопедия, статья «Бандура, Альберт»'),
  ('dom:science.psychology', 16, 1980, '1980', 'В 1980 году Американская психиатрическая ассоциация опубликовала третье издание руководства DSM с операциональными критериями психических расстройств.', 'obj:psychology', 'world:psychology/90 — American Psychiatric Association, «Diagnostic and Statistical Manual of Mental Disorders», 3rd edition'),
  ('dom:science.psychology', 17, 1983, '1983', 'В 1983 году Говард Гарднер представил теорию множественного интеллекта в книге «Структуры разума».', 'obj:thinking', 'world:psychology/90 — Howard Gardner, «Frames of Mind: The Theory of Multiple Intelligences»'),
  ('dom:science.psychology', 18, 1987, '1987', 'В 1987 году Американская психиатрическая ассоциация опубликовала пересмотренное третье издание руководства DSM.', 'obj:psychology', 'world:psychology/90 — American Psychiatric Association, «Diagnostic and Statistical Manual of Mental Disorders», 3rd revised edition'),
  ('dom:science.psychology', 19, 1994, '1994', 'В 1994 году Американская психиатрическая ассоциация опубликовала четвёртое издание руководства DSM.', 'obj:psychology', 'world:psychology/90 — American Psychiatric Association, «Diagnostic and Statistical Manual of Mental Disorders», 4th edition'),
  ('dom:science.psychology', 20, 2000, '2000', 'В 2000 году Мартин Селигман и Михай Чиксентмихайи обозначили положительную психологию как направление изучения благополучия и сильных сторон человека.', 'obj:psychology', 'world:psychology/90 — Martin Seligman и Mihaly Csikszentmihalyi, «Positive Psychology: An Introduction», American Psychologist'),
  ('dom:science.psychology', 21, 2013, '2013', 'В 2013 году Американская психиатрическая ассоциация опубликовала пятое издание руководства DSM.', 'obj:psychology', 'world:psychology/90 — American Psychiatric Association, «Diagnostic and Statistical Manual of Mental Disorders», 5th edition');
