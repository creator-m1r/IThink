-- Психология: числовые параметры психики — объём кратковременной памяти и внимания, время простой реакции,
-- потребность в сне взрослого и школьника, строение сна, число типов темперамента и базовых эмоций, доля энергии
-- мозга. Значения — точной дробью с единицей, условием и источником. Метка строк — world:psychology/50.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Джордж Миллер, «The Magical Number Seven, Plus or Minus Two», Psychological Review, 1956;
-- Ллойд и Маргарет Петерсон, «Short-Term Retention of Individual Verbal Items», 1959; Герман Эббингауз, «О памяти»,
-- 1885; Нельсон Коуэн, «The magical number 4 in short-term memory», 2001; Пол Экман, «Психология эмоций»;
-- Большая российская энциклопедия, статьи «Темперамент», «Сон», «Эмоции», «Внимание», «Память»; учебник физиологии
-- человека; MedlinePlus, Sleep and Your Health; American Academy of Sleep Medicine, рекомендации о сне детей, 2016;
-- OpenStax, Anatomy and Physiology 2e, разделы о мозге и сне.

DELETE FROM rita_measure WHERE source = 'world:psychology/50';
DELETE FROM rita_domain_member WHERE source = 'world:psychology/50';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:memory', 'short_term_capacity', 'объём кратковременной памяти', 7, 1, 'шт', 'около семи элементов, от пяти до девяти по оценке Джорджа Миллера; зависит от вида материала', 'kb', 'world:psychology/50 — George A. Miller, «The Magical Number Seven, Plus or Minus Two», Psychological Review, 1956'),
  ('obj:memory', 'retention_without_repetition', 'время удержания сведений без повторения', 18, 1, 'с', 'примерно; без повторения и без опоры на смысл сведения быстро забываются', 'kb', 'world:psychology/50 — Lloyd R. Peterson и Margaret J. Peterson, «Short-Term Retention of Individual Verbal Items», 1959'),
  ('obj:memory', 'retention_after_day', 'доля сведений, сохраняющихся через сутки', 33, 100, '%', 'по опытам Германа Эббингауза с бессмысленными слогами; для осмысленного материала доля выше', 'kb', 'world:psychology/50 — Hermann Ebbinghaus, «Über das Gedächtnis», 1885'),
  ('obj:attention', 'capacity', 'объём внимания', 4, 1, 'шт', 'около четырёх объектов одновременно по оценке Нельсона Коуэна; точное число индивидуально', 'kb', 'world:psychology/50 — Nelson Cowan, «The magical number 4 in short-term memory», 2001'),
  ('obj:human', 'simple_reaction_time', 'время простой зрительной реакции', 250, 1, 'мс', 'примерно у взрослого человека на световой сигнал; зависит от вида сигнала и состояния человека', 'kb', 'world:psychology/50 — учебник физиологии человека, раздел о сенсомоторных реакциях'),
  ('obj:sleep', 'adult_duration', 'потребность во сне взрослого', 8, 1, 'ч', 'примерно за сутки; потребность индивидуальна и обычно лежит между семью и девятью часами', 'kb', 'world:psychology/50 — MedlinePlus, Sleep and Your Health'),
  ('obj:child', 'schoolchild_sleep_duration', 'потребность во сне школьника', 10, 1, 'ч', 'примерно за сутки для детей от шести до тринадцати лет; обычный промежуток — от девяти до одиннадцати часов', 'kb', 'world:psychology/50 — American Academy of Sleep Medicine, рекомендации о сне детей, 2016'),
  ('obj:sleep', 'cycle_duration', 'продолжительность одного цикла сна', 90, 1, 'мин', 'примерно; за ночь проходит от четырёх до шести циклов', 'kb', 'world:psychology/50 — OpenStax, Anatomy and Physiology 2e, раздел о сне'),
  ('obj:sleep', 'rem_share', 'доля быстрого сна за ночь', 20, 100, '%', 'примерно; быстрый сон сопровождается сновидениями и сменяет медленный сон в каждом цикле', 'kb', 'world:psychology/50 — OpenStax, Anatomy and Physiology 2e, раздел о сне'),
  ('obj:temperament', 'type_count', 'число типов темперамента', 4, 1, 'шт', 'сангвиник, холерик, флегматик и меланхолик — деление восходит к Гиппократу и Галену', 'kb', 'world:psychology/50 — Большая российская энциклопедия, статья «Темперамент»'),
  ('obj:emotion', 'basic_count', 'число базовых эмоций', 6, 1, 'шт', 'радость, печаль, страх, гнев, удивление и отвращение по описанию Пола Экмана', 'kb', 'world:psychology/50 — Пол Экман, «Психология эмоций», раздел о базовых эмоциях'),
  ('obj:brain', 'energy_share', 'доля энергии тела, которую расходует мозг', 20, 100, '%', 'примерно в состоянии покоя, при массе около двух процентов массы тела', 'kb', 'world:psychology/50 — OpenStax, Anatomy and Physiology 2e, раздел о мозге');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.psychology', 'obj:memory', 'world:psychology/50'),
  ('dom:science.psychology', 'obj:sleep', 'world:psychology/50');
