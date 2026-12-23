-- Анатомия и физиология: числовые ориентиры для проверки ученика и дополнительные связи органов.
-- Значения справочные, округлённые и не являются медицинскими нормами или назначениями.
-- Метка строк — source = 'world:anatomy/200'. Источники: OpenStax, Anatomy and Physiology 2e;
-- Большая российская энциклопедия, статьи «Кровь», «Сердце», «Желудок», «Кишечник», «Почка».

DELETE FROM rita_measure WHERE source LIKE 'world:anatomy/200%';
DELETE FROM rita_relation WHERE source = 'world:anatomy/200';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:human', 'body_temperature', 'температура тела', 37, 1, '°C', 'примерное значение у здорового взрослого при измерении в покое; зависит от способа измерения и времени суток', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 26.1'),
  ('obj:human', 'body_water_share', 'доля воды в массе тела', 60, 1, '%', 'примерно у взрослого человека; доля зависит от возраста, пола и состава тела', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 26.1'),
  ('obj:human', 'adult_height', 'рост взрослого человека', 170, 1, 'см', 'условный средний ориентир; рост сильно различается между людьми и популяциями', 'kb', 'world:anatomy/200 — Большая российская энциклопедия, статья «Рост»'),
  ('obj:heart', 'stroke_volume', 'ударный объём сердца', 70, 1, 'мл', 'примерно у взрослого человека в покое; объём меняется при нагрузке', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 19.4'),
  ('obj:heart', 'cardiac_cycle', 'длительность сердечного цикла', 4, 5, 'с', 'примерно при частоте около 75 сокращений в минуту у взрослого в покое', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 19.4'),
  ('obj:blood', 'ph', 'водородный показатель крови', 74, 10, 'pH', 'примерно у артериальной крови человека; показатель поддерживается узким диапазоном', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 26.4'),
  ('obj:lung', 'tidal_volume', 'дыхательный объём', 500, 1, 'мл', 'примерно у взрослого человека при спокойном вдохе', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 22.3'),
  ('obj:lung', 'vital_capacity', 'жизненная ёмкость лёгких', 4, 1, 'л', 'приближённое значение у взрослого; зависит от роста, пола и тренированности', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 22.3'),
  ('obj:stomach', 'length', 'длина желудка', 25, 1, 'см', 'примерно у взрослого человека в растянутом состоянии', 'kb', 'world:anatomy/200 — Большая российская энциклопедия, статья «Желудок»'),
  ('obj:intestine', 'small_intestine_length', 'длина тонкой кишки', 6, 1, 'м', 'примерно у взрослого человека; длина зависит от состояния и способа измерения', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 23.2'),
  ('obj:kidney', 'count', 'число почек', 2, 1, 'шт', 'обычно у человека', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 25.1'),
  ('obj:brain', 'neuron_count', 'число нейронов в головном мозге', 86, 1, 'млрд', 'приближённая оценка для взрослого человеческого мозга', 'kb', 'world:anatomy/200 — Большая российская энциклопедия, статья «Мозг»'),
  ('obj:skin', 'cell_turnover', 'срок обновления наружного слоя кожи', 28, 1, 'сут', 'приближённое значение; скорость обновления меняется с возрастом и на разных участках тела', 'kb', 'world:anatomy/200 — OpenStax, Anatomy and Physiology 2e, раздел 5.1'),
  ('obj:tooth', 'enamel_hardness', 'твёрдость зубной эмали', 5, 1, 'по шкале Мооса', 'приближённая сравнительная оценка для минеральной эмали', 'kb', 'world:anatomy/200 — Большая российская энциклопедия, статья «Зубы»');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:immune_system', 'has_part', 'obj:lymphocyte', NULL, 6, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:lymphocyte', 'part_of', 'obj:immune_system', NULL, 1, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:immune_system', 'has_part', 'obj:spleen', 1, 7, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:spleen', 'part_of', 'obj:immune_system', NULL, 1, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:immune_system', 'has_part', 'obj:lymph_node', NULL, 8, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:lymph_node', 'part_of', 'obj:immune_system', NULL, 1, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:nervous_system', 'has_part', 'obj:spinal_cord', 1, 6, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:spinal_cord', 'part_of', 'obj:nervous_system', NULL, 1, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:nervous_system', 'has_part', 'obj:cerebellum', 1, 7, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:cerebellum', 'part_of', 'obj:nervous_system', NULL, 1, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:digestive_system', 'has_part', 'obj:pancreas', 1, 18, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:pancreas', 'part_of', 'obj:digestive_system', NULL, 1, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:digestive_system', 'has_part', 'obj:gallbladder', 1, 19, 'kb', 'world:anatomy/200', 'kb'),
  ('obj:gallbladder', 'part_of', 'obj:digestive_system', NULL, 1, 'kb', 'world:anatomy/200', 'kb');
