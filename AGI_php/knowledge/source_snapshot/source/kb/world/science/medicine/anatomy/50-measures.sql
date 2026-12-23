-- Анатомия и физиология: параметры тела — справочные числа о строении и работе организма. Значения округлены,
-- условия указаны в заметке, у каждого параметра — источник. Справочно (Rita/docs/23-SAFETY.md), без назначений.
-- Метка строк — source = 'world:anatomy/50'; договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: OpenStax, Anatomy and Physiology 2e; Большая российская энциклопедия, статьи «Кишечник», «Мышцы»,
-- «Ухо»; учебник анатомии и физиологии человека, раздел «Кровеносная система».

DELETE FROM rita_measure WHERE source LIKE 'world:anatomy/50%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:skeleton', 'bone_count_adult', 'число костей взрослого человека', 206, 1, 'шт', 'обычно; возможны индивидуальные различия', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 7.1'),
  ('obj:tooth', 'tooth_count_adult', 'число постоянных зубов взрослого', 32, 1, 'шт', 'обычно; включая зубы мудрости', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 23.3'),
  ('obj:intestine', 'length', 'длина кишечника', 7, 1, 'м', 'примерно; суммарная длина тонкой и толстой кишки взрослого человека', 'kb', 'world:anatomy/50 — Большая российская энциклопедия, статья «Кишечник»'),
  ('obj:brain', 'mass_adult', 'масса головного мозга взрослого', 1400, 1, 'г', 'примерно; масса индивидуальна', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 13.1'),
  ('obj:lung', 'total_capacity', 'общая ёмкость лёгких', 6, 1, 'л', 'примерно у взрослого мужчины; зависит от роста, пола и тренированности', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 22.3'),
  ('obj:lung', 'respiratory_rate_rest', 'частота дыхания в покое', 16, 1, 'вдох/мин', 'примерное значение для взрослого в покое; не граница нормы', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 22.3'),
  ('obj:vessel', 'total_length', 'суммарная длина кровеносных сосудов', 100000, 1, 'км', 'округлённо; по оценкам учебников анатомии для взрослого человека', 'kb', 'world:anatomy/50 — учебник анатомии и физиологии человека, раздел «Кровеносная система»'),
  ('obj:muscle', 'skeletal_count', 'ориентировочное число скелетных мышц', 600, 1, 'шт', 'часто приводимая оценка; число зависит от принятой классификации', 'kb', 'world:anatomy/50 — Большая российская энциклопедия, статья «Мышцы»'),
  ('obj:liver', 'mass', 'масса печени', 1500, 1, 'г', 'примерно у взрослого человека', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 23.5'),
  ('obj:kidney', 'mass', 'масса почки', 150, 1, 'г', 'примерно у взрослого человека', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 25.1'),
  ('obj:spine', 'vertebra_count', 'число позвонков', 33, 1, 'шт', 'у взрослого человека; часть крестцовых и копчиковых позвонков срастается', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 7.3'),
  ('obj:skull', 'bone_count', 'число костей черепа', 22, 1, 'шт', 'без слуховых косточек; восемь костей мозгового и четырнадцать лицевого отдела', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 7.2'),
  ('obj:ear', 'ossicle_count', 'число слуховых косточек в среднем ухе', 3, 1, 'шт', 'в каждом среднем ухе', 'kb', 'world:anatomy/50 — Большая российская энциклопедия, статья «Ухо»'),
  ('obj:alveolus', 'count', 'число альвеол в лёгких', 300, 1, 'млн', 'примерно; по разным оценкам от 300 до 500 миллионов', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 22.3'),
  ('obj:nephron', 'count', 'число нефронов в одной почке', 1, 1, 'млн', 'примерно; число индивидуально', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 25.1'),
  ('obj:heart', 'minute_volume', 'минутный объём сердца в покое', 5, 1, 'л/мин', 'примерно у взрослого в покое', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 19.4'),
  ('obj:capillary', 'diameter', 'диаметр капилляра', 8, 1, 'мкм', 'примерно; от 5 до 10 мкм', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 20.1'),
  ('obj:blood_cell', 'erythrocyte_diameter', 'диаметр эритроцита', 15, 2, 'мкм', 'примерно; типичное значение для взрослого человека', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 18.3'),
  ('obj:nerve', 'conduction_speed', 'наибольшая скорость проведения нервного импульса', 120, 1, 'м/с', 'для толстых миелинизированных волокон; у тонких волокон скорость меньше', 'kb', 'world:anatomy/50 — OpenStax, Anatomy and Physiology 2e, раздел 12.4');
