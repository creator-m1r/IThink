-- Анатомия и физиология: параметры частей тела и органов — площадь и толщина кожи, рост волос и ногтей, объём и
-- кислотность желудка, масса и частота сокращений сердца, объём крови, размер глаза, граница слуха, длина
-- позвоночника, число костей кисти и стопы, число рёбер, молочных зубов, шейных позвонков, долей лёгких, доля
-- скелетных мышц в массе тела. Значения округлены, условия указаны в заметке, у каждого параметра — источник.
-- Справочно (Rita/docs/23-SAFETY.md), без назначений. Понятия дорожки уже созданы другими файлами ветви
-- (world:anatomy/10, /20, /110): этот файл добавляет только параметры rita_measure и связи has_quality к величинам.
-- Метка строк — source = 'world:anatomy/150'; договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_measure WHERE source = 'world:anatomy/150';
DELETE FROM rita_relation WHERE source = 'world:anatomy/150';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:skin', 'surface_area', 'площадь поверхности кожи', 2, 1, 'м²', 'примерно у взрослого человека; от 1,5 до 2 квадратных метров', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 5.1'),
  ('obj:skin', 'thickness', 'толщина кожи', 2, 1, 'мм', 'примерно; на разных участках тела от 0,5 до 4 мм', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 5.1'),
  ('obj:hair', 'growth_rate', 'скорость роста волос', 1, 1, 'см/мес', 'примерно; около одного сантиметра в месяц', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 5.2'),
  ('obj:hair', 'count_head', 'число волос на голове', 100000, 1, 'шт', 'примерно у взрослого человека; у разных людей от 90 до 150 тысяч', 'kb', 'world:anatomy/150 — Большая российская энциклопедия, статья «Волосы»'),
  ('obj:fingernail', 'growth_rate', 'скорость роста ногтя', 1, 10, 'мм/сут', 'примерно; ногти на руках растут быстрее, чем на ногах', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 5.3'),
  ('obj:stomach', 'volume', 'объём желудка', 1, 1, 'л', 'примерно после приёма пищи; пустой желудок вмещает около 50 мл', 'kb', 'world:anatomy/150 — Большая российская энциклопедия, статья «Желудок»'),
  ('obj:stomach', 'acidity', 'кислотность желудка', 2, 1, 'pH', 'примерно; водородный показатель желудочного сока от 1,5 до 3,5', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 23.5'),
  ('obj:heart', 'mass', 'масса сердца', 300, 1, 'г', 'примерно у взрослого мужчины; у женщины около 250 г', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 19.1'),
  ('obj:heart', 'heart_rate_rest', 'частота сокращений сердца в покое', 70, 1, 'уд/мин', 'примерно у взрослого в покое; обычный диапазон 60–100', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 19.4'),
  ('obj:blood', 'volume', 'объём крови', 5, 1, 'л', 'примерно у взрослого человека; около 7 % массы тела', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 18.1'),
  ('obj:eye', 'diameter', 'диаметр глаза', 24, 1, 'мм', 'примерно у взрослого человека', 'kb', 'world:anatomy/150 — Большая российская энциклопедия, статья «Глаз»'),
  ('obj:ear', 'hearing_upper', 'верхняя граница слышимых частот', 20000, 1, 'Гц', 'примерно у молодого человека; с возрастом снижается', 'kb', 'world:anatomy/150 — Большая российская энциклопедия, статья «Ухо»'),
  ('obj:rib_bone', 'pair_count', 'число пар рёбер', 12, 1, 'пар', 'у человека обычно двенадцать пар рёбер', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 7.4'),
  ('obj:tooth', 'milk_count', 'число молочных зубов', 20, 1, 'шт', 'у ребёнка; постоянных зубов обычно тридцать два', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 23.3'),
  ('obj:hand_region', 'bone_count', 'число костей кисти', 27, 1, 'шт', 'включая кости запястья, пясти и пальцев', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 8.2'),
  ('obj:foot', 'bone_count', 'число костей стопы', 26, 1, 'шт', 'включая кости предплюсны, плюсны и пальцев', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 8.4'),
  ('obj:neck_body', 'cervical_vertebra_count', 'число шейных позвонков', 7, 1, 'шт', 'в шейном отделе позвоночника человека', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 7.3'),
  ('obj:muscle', 'mass_share', 'доля скелетных мышц в массе тела', 40, 1, '%', 'примерно у взрослого человека; по разным оценкам от 30 до 40 %', 'kb', 'world:anatomy/150 — Большая российская энциклопедия, статья «Мышцы»'),
  ('obj:lung', 'lobe_count', 'число долей лёгких', 5, 1, 'шт', 'в правом лёгком три доли, в левом две', 'kb', 'world:anatomy/150 — OpenStax, Anatomy and Physiology 2e, раздел 22.2'),
  ('obj:spine', 'length', 'длина позвоночника', 70, 1, 'см', 'примерно у взрослого мужчины; у женщины около 60 см', 'kb', 'world:anatomy/150 — Большая российская энциклопедия, статья «Позвоночник»');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:skin', 'has_quality', 'obj:area', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:skin', 'has_quality', 'obj:length', NULL, 2, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:hair', 'has_quality', 'obj:speed', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:fingernail', 'has_quality', 'obj:speed', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:stomach', 'has_quality', 'obj:volume', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:heart', 'has_quality', 'obj:mass', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:heart', 'has_quality', 'obj:frequency', NULL, 2, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:blood', 'has_quality', 'obj:volume', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:eye', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:ear', 'has_quality', 'obj:frequency', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:intestine', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:spine', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:lung', 'has_quality', 'obj:volume', NULL, 1, 'kb', 'world:anatomy/150', 'kb'),
  ('obj:muscle', 'has_quality', 'obj:mass', NULL, 1, 'kb', 'world:anatomy/150', 'kb');
