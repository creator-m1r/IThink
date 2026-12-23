-- Педагогика: дополнительные числа для проверки учебного результата и его анализа.
-- Новых понятий нет: используются предметные понятия предыдущих задач.
-- Метка строк — source = 'world:pedagogy/200'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: OECD PISA 2022; IEA TIMSS 2019 и PIRLS 2021; OECD PIAAC;
-- Совет Европы, «Common European Framework of Reference for Languages»;
-- B. S. Bloom, «Taxonomy of Educational Objectives»; R. M. Gagné, «The Conditions of Learning»;
-- L. D. Fink, «Creating Significant Learning Experiences»; D. P. Ausubel, «Educational Psychology».

DELETE FROM rita_relation WHERE source = 'world:pedagogy/200';
DELETE FROM rita_measure WHERE source = 'world:pedagogy/200';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:diagnostic_tool', 'has_part', 'obj:assessment_task', NULL, 1, 'kb', 'world:pedagogy/200', 'kb'),
  ('obj:learning_log', 'has_part', 'obj:assessment_result', NULL, 1, 'kb', 'world:pedagogy/200', 'kb'),
  ('obj:answer_key', 'has_part', 'obj:success_criterion', NULL, 1, 'kb', 'world:pedagogy/200', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:assessment_result', 'pisa_proficiency_levels', 'число уровней достижения в шкале PISA', 6, 1, 'уровень', 'шкала PISA описывает шесть уровней достижения; границы и описание уровней зависят от предметной области', 'kb', 'world:pedagogy/200 — OECD, «PISA 2022 Results», 2023'),
  ('obj:assessment_scale', 'timss_benchmarks', 'число международных ориентиров достижений TIMSS', 4, 1, 'уровень', 'TIMSS использует четыре ориентира: низкий, средний, высокий и продвинутый', 'kb', 'world:pedagogy/200 — IEA, «TIMSS 2019 International Results in Mathematics and Science», 2020'),
  ('obj:diagnostic_tool', 'pirls_benchmarks', 'число международных ориентиров достижений PIRLS', 4, 1, 'уровень', 'PIRLS использует четыре ориентира читательской грамотности: низкий, средний, высокий и продвинутый', 'kb', 'world:pedagogy/200 — IEA, «PIRLS 2021 International Results in Reading», 2023'),
  ('obj:learning_result', 'cefr_levels', 'число уровней владения языком в общеевропейской шкале', 6, 1, 'уровень', 'шесть уровней обозначаются от A1 до C2; шкала описывает владение языком, а не общую способность к обучению', 'kb', 'world:pedagogy/200 — Совет Европы, «Common European Framework of Reference for Languages», 2020'),
  ('obj:learning', 'piaac_proficiency_levels', 'число уровней владения навыком в исследовании PIAAC', 6, 1, 'уровень', 'шесть уровней применяются в шкалах грамотности, математической грамотности и решения задач в технологически насыщенной среде', 'kb', 'world:pedagogy/200 — OECD, «The Survey of Adult Skills: Reader’s Companion», 2019'),
  ('obj:learning_goal', 'bloom_original_cognitive_levels', 'число уровней исходной когнитивной таксономии Блума', 6, 1, 'уровень', 'исходная классификация включает знание, понимание, применение, анализ, синтез и оценивание', 'kb', 'world:pedagogy/200 — B. S. Bloom и соавторы, «Taxonomy of Educational Objectives», 1956'),
  ('obj:learning_goal', 'fink_significant_learning_dimensions', 'число измерений значимого обучения Финка', 6, 1, 'измерение', 'модель включает базовые знания и умения, применение, интеграцию, человеческое измерение, заботу и умение учиться', 'kb', 'world:pedagogy/200 — L. D. Fink, «Creating Significant Learning Experiences», 2013'),
  ('obj:lesson', 'gagne_instructional_events', 'число событий обучения в модели Ганье', 9, 1, 'событие', 'модель перечисляет привлечение внимания, сообщение цели, актуализацию, представление материала, руководство, практику, обратную связь, оценивание и перенос', 'kb', 'world:pedagogy/200 — R. M. Gagné, «The Conditions of Learning», 1985'),
  ('obj:lesson', 'ausubel_advance_organizer_types', 'число основных типов предварительного организатора по Аусубелю', 2, 1, 'тип', 'выделяют сравнительный и объяснительный предварительные организаторы; классификация описывает способы связать новое содержание с прежним знанием', 'kb', 'world:pedagogy/200 — D. P. Ausubel, «Educational Psychology: A Cognitive View», 1968'),
  ('obj:assessment_result', 'naep_achievement_levels', 'число уровней достижений в шкале NAEP', 4, 1, 'уровень', 'шкала NAEP использует уровни ниже базового, базовый, достаточный и продвинутый', 'kb', 'world:pedagogy/200 — National Assessment Governing Board, «Achievement Levels»'),
  ('obj:assessment_result', 'kirkpatrick_levels', 'число уровней оценки обучения Киркпатрика', 4, 1, 'уровень', 'модель рассматривает реакцию, обучение, поведение и результат; уровни не являются обязательной последовательностью проверки', 'kb', 'world:pedagogy/200 — D. L. Kirkpatrick, «Techniques for Evaluating Training Programs», 1959'),
  ('obj:assessment_scale', 'udl_guideline_principles', 'число принципов универсального дизайна обучения', 3, 1, 'принцип', 'принципы связаны с вовлечением, представлением материала и действием или выражением; число критериев конкретной шкалы может отличаться', 'kb', 'world:pedagogy/200 — CAST, «Universal Design for Learning Guidelines»'),
  ('obj:learning', 'kolb_experiential_learning_stages', 'число стадий цикла обучения на опыте Колба', 4, 1, 'стадия', 'цикл включает конкретный опыт, рефлексивное наблюдение, абстрактную концептуализацию и активное экспериментирование', 'kb', 'world:pedagogy/200 — D. A. Kolb, «Experiential Learning», 1984'),
  ('obj:mastery_level', 'solo_taxonomy_levels', 'число уровней таксономии SOLO', 5, 1, 'уровень', 'таксономия включает предструктурный, одноструктурный, многоструктурный, реляционный и расширенный абстрактный уровни', 'kb', 'world:pedagogy/200 — J. B. Biggs, K. F. Collis, «Evaluating the Quality of Learning», 1982');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:diagnostic_tool', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:assessment_task', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:learning_log', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:assessment_result', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:answer_key', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:success_criterion', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:assessment_scale', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:learning_result', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:learning', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:learning_goal', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:lesson', 'world:pedagogy/200'),
  ('dom:science.pedagogy', 'obj:mastery_level', 'world:pedagogy/200');
