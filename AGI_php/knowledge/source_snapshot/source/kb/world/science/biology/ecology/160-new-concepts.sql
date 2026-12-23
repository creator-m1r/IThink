-- Экология, раунд 23, задача 1: новые базовые понятия об изменении среды,
-- устойчивом использовании природы и охране экосистем.
-- Метка строк — source = 'world:ecology/160'.
-- Источники: Большая российская энциклопедия; учебник биологии для 9 класса;
-- IPCC, Sixth Assessment Report; Millennium Ecosystem Assessment.

DELETE FROM rita_concept WHERE source = 'world:ecology/160';
DELETE FROM rita_relation WHERE source = 'world:ecology/160';
DELETE FROM rita_essence WHERE source = 'world:ecology/160';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ecological_footprint', 'object', 'след', 'экологический', '', 'm', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:sustainable_development', 'object', 'развитие', 'устойчивый', '', 'n', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:climate_change', 'object', 'изменение', 'климатический', '', 'n', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:global_warming', 'object', 'потепление', 'глобальный', '', 'n', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:desertification', 'object', 'опустынивание', '', '', 'n', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:habitat_loss', 'object', 'утрата', '', 'местообитание:gen_sg', 'f', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:deforestation', 'object', 'вырубка', '', 'лес:gen_sg', 'f', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:overfishing', 'object', 'вылов', 'чрезмерный', '', 'm', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:water_stress', 'object', 'дефицит', 'водный', '', 'm', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:carbon_sink', 'object', 'поглотитель', 'углеродный', '', 'm', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:ecological_dead_zone', 'object', 'зона', 'мёртвый экологический', '', 'f', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:protected_area', 'object', 'территория', 'охраняемый', '', 'f', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:ecosystem_approach', 'object', 'подход', 'экосистемный', '', 'm', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:environmental_impact_assessment', 'object', 'оценка', '', 'воздействие:gen_sg окружающий:gen_sg среда:gen_sg', 'f', 'kb', 'world:ecology/160', 'kb', NULL),
  ('obj:conservation_biology', 'object', 'биология', '', 'охрана:gen_sg природа:gen_sg', 'f', 'kb', 'world:ecology/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecological_footprint', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:sustainable_development', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:climate_change', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:global_warming', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:desertification', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:habitat_loss', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:deforestation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:overfishing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:water_stress', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:carbon_sink', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:ecological_dead_zone', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:protected_area', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:ecosystem_approach', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:environmental_impact_assessment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/160', 'kb'),
  ('obj:conservation_biology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:ecology/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ecological_footprint', 1, 'essential', 'is_a', 'obj:feature', 'экологический след — показатель потребления человеком природных ресурсов и образования отходов в сравнении со способностью природы это восполнять и поглощать', 'world:ecology/160'),
  ('obj:ecological_footprint', 2, 'fact', 'fact', '', 'Экологический след учитывает использование биологически продуктивной площади суши и воды.', 'world:ecology/160'),
  ('obj:sustainable_development', 1, 'essential', 'is_a', 'obj:notion', 'устойчивое развитие — развитие, которое удовлетворяет потребности людей сегодня и сохраняет возможность удовлетворять потребности будущих поколений', 'world:ecology/160'),
  ('obj:sustainable_development', 2, 'fact', 'fact', '', 'Устойчивое развитие связывает экологические, социальные и экономические задачи.', 'world:ecology/160'),
  ('obj:climate_change', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'климатическое изменение — длительное изменение средних значений и режима климатических показателей на территории или на Земле', 'world:ecology/160'),
  ('obj:climate_change', 2, 'fact', 'fact', '', 'Климатические изменения могут иметь природные и антропогенные причины.', 'world:ecology/160'),
  ('obj:global_warming', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'глобальное потепление — долговременное повышение средней температуры поверхности Земли', 'world:ecology/160'),
  ('obj:global_warming', 2, 'fact', 'fact', '', 'Глобальное потепление является частью современных климатических изменений.', 'world:ecology/160'),
  ('obj:desertification', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'опустынивание — деградация земель в засушливых и полузасушливых районах, при которой они теряют продуктивность', 'world:ecology/160'),
  ('obj:desertification', 2, 'fact', 'fact', '', 'Опустынивание усиливается при засухах, эрозии почвы и нерациональном землепользовании.', 'world:ecology/160'),
  ('obj:habitat_loss', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'утрата местообитания — исчезновение или ухудшение участка среды, необходимого виду для жизни и размножения', 'world:ecology/160'),
  ('obj:habitat_loss', 2, 'fact', 'fact', '', 'Утрата местообитаний считается одной из главных угроз биоразнообразию.', 'world:ecology/160'),
  ('obj:deforestation', 1, 'essential', 'is_a', 'obj:activity', 'вырубка леса — удаление деревьев на лесной территории человеком', 'world:ecology/160'),
  ('obj:deforestation', 2, 'fact', 'fact', '', 'Вырубка леса может уменьшать местообитания и усиливать эрозию почвы.', 'world:ecology/160'),
  ('obj:overfishing', 1, 'essential', 'is_a', 'obj:activity', 'чрезмерный вылов — изъятие водных организмов быстрее, чем их популяции успевают восстановиться', 'world:ecology/160'),
  ('obj:overfishing', 2, 'fact', 'fact', '', 'Чрезмерный вылов может уменьшать численность промысловых видов и нарушать пищевые сети.', 'world:ecology/160'),
  ('obj:water_stress', 1, 'essential', 'is_a', 'obj:feature', 'водный дефицит — состояние, при котором потребность людей и экосистем в воде приближается к доступным запасам или превышает их', 'world:ecology/160'),
  ('obj:water_stress', 2, 'fact', 'fact', '', 'Водный дефицит зависит от количества воды, её качества и режима использования.', 'world:ecology/160'),
  ('obj:carbon_sink', 1, 'essential', 'is_a', 'obj:feature', 'углеродный поглотитель — природная система, которая поглощает углерода больше, чем выделяет за определённый период', 'world:ecology/160'),
  ('obj:carbon_sink', 2, 'fact', 'fact', '', 'Леса, почвы и океан могут быть углеродными поглотителями.', 'world:ecology/160'),
  ('obj:ecological_dead_zone', 1, 'essential', 'is_a', 'obj:place', 'мёртвая экологическая зона — участок водоёма с настолько малым содержанием кислорода, что большинство животных не может там жить', 'world:ecology/160'),
  ('obj:ecological_dead_zone', 2, 'fact', 'fact', '', 'Мёртвые зоны часто возникают после поступления избытка питательных веществ и бурного роста водорослей.', 'world:ecology/160'),
  ('obj:protected_area', 1, 'essential', 'is_a', 'obj:place', 'охраняемый территория — участок суши или воды, для которого установлены особые правила сохранения природы', 'world:ecology/160'),
  ('obj:protected_area', 2, 'fact', 'fact', '', 'Охраняемые территории сохраняют местообитания, виды и природные процессы.', 'world:ecology/160'),
  ('obj:ecosystem_approach', 1, 'essential', 'is_a', 'obj:notion', 'экосистемный подход — способ управления природой с учётом связей между организмами, средой и деятельностью человека', 'world:ecology/160'),
  ('obj:ecosystem_approach', 2, 'fact', 'fact', '', 'Экосистемный подход рассматривает сохранение природы вместе с устойчивым использованием её ресурсов.', 'world:ecology/160'),
  ('obj:environmental_impact_assessment', 1, 'essential', 'is_a', 'obj:activity', 'оценка воздействия окружающий среды — исследование возможных последствий планируемой деятельности для природы и здоровья людей', 'world:ecology/160'),
  ('obj:environmental_impact_assessment', 2, 'fact', 'fact', '', 'Оценка воздействия помогает заранее выявить экологические риски проекта.', 'world:ecology/160'),
  ('obj:conservation_biology', 1, 'essential', 'is_a', 'obj:science', 'биология охраны природы — научная область, изучающая сохранение видов, генетического разнообразия и экосистем', 'world:ecology/160'),
  ('obj:conservation_biology', 2, 'fact', 'fact', '', 'Биология охраны природы использует данные экологии, генетики и систематики.', 'world:ecology/160');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:ecological_footprint', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:sustainable_development', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:climate_change', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:global_warming', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:desertification', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:habitat_loss', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:deforestation', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:overfishing', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:water_stress', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:carbon_sink', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:ecological_dead_zone', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:protected_area', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:ecosystem_approach', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:environmental_impact_assessment', 'world:ecology/160'),
  ('dom:science.biology.ecology', 'obj:conservation_biology', 'world:ecology/160');
