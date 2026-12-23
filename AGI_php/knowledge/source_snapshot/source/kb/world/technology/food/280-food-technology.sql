-- Новые понятия пищевой технологии: процессы и функциональные пищевые продукты.
-- Метка строк — source = 'world:food/280'.

DELETE FROM rita_concept WHERE source = 'world:food/280';
DELETE FROM rita_relation WHERE source = 'world:food/280';
DELETE FROM rita_essence WHERE source = 'world:food/280';
DELETE FROM rita_domain_member WHERE source = 'world:food/280';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:food_hurdle_technology', 'object', 'технология', 'пищевой барьерный', '', 'f', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_biopreservation', 'object', 'процесс', 'пищевой биоконсервационный', '', 'm', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_probiotic', 'object', 'продукт', 'пищевой пробиотический', '', 'm', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_prebiotic', 'object', 'продукт', 'пищевой пребиотический', '', 'm', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_nutraceutical', 'object', 'продукт', 'пищевой нутрицевтический', '', 'm', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_functional_food', 'object', 'продукт', 'функциональный пищевой', '', 'm', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_reformulation', 'object', 'процесс', 'пищевой реформуляционный', '', 'm', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_fortification', 'object', 'обогащение', 'пищевой', '', 'n', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_encapsulation', 'object', 'инкапсулирование', 'пищевой', '', 'n', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_microencapsulation', 'object', 'микрокапсулирование', 'пищевой', '', 'n', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_cryoconcentration', 'object', 'концентрирование', 'пищевой вымораживанием', '', 'n', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_membrane_distillation', 'object', 'дистилляция', 'мембранный пищевой', '', 'f', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_supercritical_extraction', 'object', 'экстракция', 'пищевой сверхкритический', '', 'f', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_cold_plasma', 'object', 'плазма', 'холодный пищевой', '', 'f', 'kb', 'world:food/280', 'kb', NULL),
  ('obj:food_nonthermal_processing', 'object', 'обработка', 'пищевой нетермический', '', 'f', 'kb', 'world:food/280', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_hurdle_technology', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_biopreservation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_probiotic', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_prebiotic', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_nutraceutical', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_functional_food', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_reformulation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_fortification', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_encapsulation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_microencapsulation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_cryoconcentration', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_membrane_distillation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_supercritical_extraction', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_cold_plasma', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_nonthermal_processing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:food/280', 'kb'),
  ('obj:food_hurdle_technology', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/280', 'kb'),
  ('obj:food_biopreservation', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/280', 'kb'),
  ('obj:food_encapsulation', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/280', 'kb'),
  ('obj:food_nonthermal_processing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/280', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_hurdle_technology', 1, 'essential', 'is_a', 'obj:process', 'пищевая барьерная технология — процесс совместного применения нескольких умеренных способов сохранения, которые препятствуют порче продукта', 'world:food/280'),
  ('obj:food_biopreservation', 1, 'essential', 'is_a', 'obj:process', 'пищевой биоконсервационный процесс — процесс сохранения продукта с помощью полезных микроорганизмов или веществ биологического происхождения', 'world:food/280'),
  ('obj:food_probiotic', 1, 'essential', 'is_a', 'obj:food', 'пищевой пробиотический продукт — продукт, содержащий полезный живой микроорганизм', 'world:food/280'),
  ('obj:food_prebiotic', 1, 'essential', 'is_a', 'obj:food', 'пищевой пребиотический продукт — продукт, содержащий вещество для избирательного питания полезных микроорганизмов', 'world:food/280'),
  ('obj:food_nutraceutical', 1, 'essential', 'is_a', 'obj:food', 'пищевой нутрицевтический продукт — продукт или его компонент с дополнительным физиологическим эффектом', 'world:food/280'),
  ('obj:food_functional_food', 1, 'essential', 'is_a', 'obj:food', 'функциональный пищевой продукт — пища, которая помимо питательной ценности содержит компоненты с дополнительным физиологическим эффектом', 'world:food/280'),
  ('obj:food_reformulation', 1, 'essential', 'is_a', 'obj:process', 'пищевой реформуляционный процесс — процесс изменения состава продукта для получения заданных свойств или снижения нежелательного компонента', 'world:food/280'),
  ('obj:food_fortification', 1, 'essential', 'is_a', 'obj:process', 'пищевое обогащение — процесс добавления в продукт витаминов, минералов или других полезных веществ', 'world:food/280'),
  ('obj:food_encapsulation', 1, 'essential', 'is_a', 'obj:process', 'пищевое инкапсулирование — процесс заключения вещества в оболочку для его защиты или управляемого высвобождения', 'world:food/280'),
  ('obj:food_microencapsulation', 1, 'essential', 'is_a', 'obj:process', 'пищевое микрокапсулирование — процесс заключения малых частиц или капель вещества в микроскопическую оболочку', 'world:food/280'),
  ('obj:food_cryoconcentration', 1, 'essential', 'is_a', 'obj:process', 'пищевое вымораживанием концентрирование — процесс удаления части воды из продукта в виде кристаллов льда', 'world:food/280'),
  ('obj:food_membrane_distillation', 1, 'essential', 'is_a', 'obj:process', 'мембранная пищевая дистилляция — процесс разделения жидкости, при котором пар проходит через пористую гидрофобную мембрану', 'world:food/280'),
  ('obj:food_supercritical_extraction', 1, 'essential', 'is_a', 'obj:process', 'пищевая сверхкритическая экстракция — процесс извлечения вещества из сырья сверхкритической текучей средой', 'world:food/280'),
  ('obj:food_cold_plasma', 1, 'essential', 'is_a', 'obj:process', 'холодная пищевая плазма — процесс обработки продукта неравновесной ионизированной средой с температурой, близкой к окружающей', 'world:food/280'),
  ('obj:food_nonthermal_processing', 1, 'essential', 'is_a', 'obj:process', 'пищевая нетермическая обработка — процесс сохранения или изменения продукта без существенного нагревания', 'world:food/280'),
  ('obj:food_hurdle_technology', 2, 'fact', 'fact', '', 'Технология пищевых барьеров сочетает несколько факторов, например кислотность, охлаждение и снижение активности воды.', 'world:food/280'),
  ('obj:food_biopreservation', 2, 'fact', 'fact', '', 'Пищевая биоконсервация может использовать молочнокислые микроорганизмы.', 'world:food/280'),
  ('obj:food_probiotic', 2, 'fact', 'fact', '', 'Пробиотики пищевые включают некоторые виды живых бактерий и дрожжей.', 'world:food/280'),
  ('obj:food_prebiotic', 2, 'fact', 'fact', '', 'Пребиотики пищевые служат субстратом для определённых микроорганизмов кишечника.', 'world:food/280'),
  ('obj:food_nutraceutical', 2, 'fact', 'fact', '', 'Нутрицевтики пищевые получают из пищевого сырья или его компонентов.', 'world:food/280'),
  ('obj:food_functional_food', 2, 'fact', 'fact', '', 'Функциональный пищевой продукт сохраняет свойства обычной пищи и содержит дополнительный полезный компонент.', 'world:food/280'),
  ('obj:food_reformulation', 2, 'fact', 'fact', '', 'Реформуляция пищевого продукта может уменьшать содержание сахара, соли или насыщенных жиров.', 'world:food/280'),
  ('obj:food_fortification', 2, 'fact', 'fact', '', 'Пищевое обогащение применяют для увеличения содержания выбранного питательного вещества.', 'world:food/280'),
  ('obj:food_encapsulation', 2, 'fact', 'fact', '', 'Пищевая оболочка при инкапсулировании может защищать чувствительное вещество от света, кислорода и влаги.', 'world:food/280'),
  ('obj:food_microencapsulation', 2, 'fact', 'fact', '', 'Микрокапсулирование помогает маскировать вкус вещества и регулировать его высвобождение.', 'world:food/280'),
  ('obj:food_cryoconcentration', 2, 'fact', 'fact', '', 'При пищевом концентрировании вымораживанием растворённые вещества остаются преимущественно в незамёрзшей жидкости.', 'world:food/280'),
  ('obj:food_membrane_distillation', 2, 'fact', 'fact', '', 'Мембранная дистилляция использует разность давления пара по сторонам мембраны.', 'world:food/280'),
  ('obj:food_supercritical_extraction', 2, 'fact', 'fact', '', 'Сверхкритическая экстракция позволяет извлекать компоненты сырья без обычного кипения растворителя.', 'world:food/280'),
  ('obj:food_cold_plasma', 2, 'fact', 'fact', '', 'Холодная плазма может снижать количество микроорганизмов на поверхности пищевого продукта.', 'world:food/280'),
  ('obj:food_nonthermal_processing', 2, 'fact', 'fact', '', 'Нетермическая обработка обычно лучше сохраняет чувствительные к нагреванию компоненты, чем сильный нагрев.', 'world:food/280');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_hurdle_technology', 'world:food/280'),
  ('dom:technology.food', 'obj:food_biopreservation', 'world:food/280'),
  ('dom:technology.food', 'obj:food_probiotic', 'world:food/280'),
  ('dom:technology.food', 'obj:food_prebiotic', 'world:food/280'),
  ('dom:technology.food', 'obj:food_nutraceutical', 'world:food/280'),
  ('dom:technology.food', 'obj:food_functional_food', 'world:food/280'),
  ('dom:technology.food', 'obj:food_reformulation', 'world:food/280'),
  ('dom:technology.food', 'obj:food_fortification', 'world:food/280'),
  ('dom:technology.food', 'obj:food_encapsulation', 'world:food/280'),
  ('dom:technology.food', 'obj:food_microencapsulation', 'world:food/280'),
  ('dom:technology.food', 'obj:food_cryoconcentration', 'world:food/280'),
  ('dom:technology.food', 'obj:food_membrane_distillation', 'world:food/280'),
  ('dom:technology.food', 'obj:food_supercritical_extraction', 'world:food/280'),
  ('dom:technology.food', 'obj:food_cold_plasma', 'world:food/280'),
  ('dom:technology.food', 'obj:food_nonthermal_processing', 'world:food/280');
