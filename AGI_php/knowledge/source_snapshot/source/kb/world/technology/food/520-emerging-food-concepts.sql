-- Новые понятия пищевой технологии.
-- Метка строк — world:food/520.

DELETE FROM rita_concept WHERE source = 'world:food/520';
DELETE FROM rita_relation WHERE source = 'world:food/520';
DELETE FROM rita_essence WHERE source = 'world:food/520';
DELETE FROM rita_domain_member WHERE source = 'world:food/520';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:food_active_packaging', 'object', 'упаковка', 'активный пищевой', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_smart_packaging', 'object', 'упаковка', 'умный пищевой', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_edible_coating', 'object', 'покрытие', 'съедобный пищевой', '', 'n', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_nanotechnology', 'object', 'технология', 'нанопищевой', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_3d_printing', 'object', 'печать', 'трёхмерный пищевой', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_upcycling', 'object', 'переработка', 'пищевой вторичный', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_life_cycle_assessment', 'object', 'оценка', 'пищевой жизненный цикловой', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_carbon_footprint', 'object', 'след', 'углеродный пищевой', '', 'm', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_water_footprint', 'object', 'след', 'водный пищевой', '', 'm', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_predictive_microbiology', 'object', 'микробиология', 'прогностический пищевой', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_fermentation_control', 'object', 'управление', 'пищевой ферментационный', '', 'n', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_rehydration', 'object', 'восстановление', 'пищевой влажностный', '', 'n', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_osmotic_dehydration', 'object', 'обезвоживание', 'пищевой осмотический', '', 'n', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_pulsed_vacuum_drying', 'object', 'сушка', 'пищевой импульсный вакуумный', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_spray_freeze_drying', 'object', 'сушка', 'пищевой распылительный замораживающий', '', 'f', 'kb', 'world:food/520', 'kb', NULL),
  ('obj:food_electrospinning', 'object', 'формирование', 'пищевой волокнистый', '', 'n', 'kb', 'world:food/520', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_active_packaging', 'is_a', 'obj:food_package', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_smart_packaging', 'is_a', 'obj:food_package', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_edible_coating', 'is_a', 'obj:food_package', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_nanotechnology', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_3d_printing', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_upcycling', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_life_cycle_assessment', 'is_a', 'obj:food_quality', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_carbon_footprint', 'is_a', 'obj:food_quality', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_water_footprint', 'is_a', 'obj:food_quality', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_predictive_microbiology', 'is_a', 'obj:food_microbiology', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_fermentation_control', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_rehydration', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_osmotic_dehydration', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_pulsed_vacuum_drying', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_spray_freeze_drying', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb'),
  ('obj:food_electrospinning', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_active_packaging', 1, 'essential', 'is_a', 'obj:food_package', 'активная пищевая упаковка — упаковка, которая взаимодействует с продуктом или средой для поддержания его качества', 'world:food/520'),
  ('obj:food_smart_packaging', 1, 'essential', 'is_a', 'obj:food_package', 'умная пищевая упаковка — упаковка, которая сообщает об изменении состояния продукта или среды', 'world:food/520'),
  ('obj:food_edible_coating', 1, 'essential', 'is_a', 'obj:food_package', 'съедобное пищевое покрытие — упаковка, образующая на продукте тонкий съедобный защитный слой', 'world:food/520'),
  ('obj:food_nanotechnology', 1, 'essential', 'is_a', 'obj:food_process', 'нанопищевая технология — процесс применения материалов и структур наномасштаба в пищевом производстве', 'world:food/520'),
  ('obj:food_3d_printing', 1, 'essential', 'is_a', 'obj:food_process', 'трёхмерная пищевая печать — процесс послойного формирования пищевого изделия по цифровой модели', 'world:food/520'),
  ('obj:food_upcycling', 1, 'essential', 'is_a', 'obj:food_process', 'пищевая вторичная переработка — процесс превращения побочных продуктов или пищевых остатков в полезный продукт', 'world:food/520'),
  ('obj:food_life_cycle_assessment', 1, 'essential', 'is_a', 'obj:food_quality', 'пищевая жизненная цикловая оценка — оценка воздействия пищевого продукта на окружающую среду на всех этапах его жизненного цикла', 'world:food/520'),
  ('obj:food_carbon_footprint', 1, 'essential', 'is_a', 'obj:food_quality', 'углеродный пищевой след — величина совокупных выбросов парниковых газов, связанных с пищевым продуктом', 'world:food/520'),
  ('obj:food_water_footprint', 1, 'essential', 'is_a', 'obj:food_quality', 'водный пищевой след — величина объёма пресной воды, связанного с пищевым продуктом', 'world:food/520'),
  ('obj:food_predictive_microbiology', 1, 'essential', 'is_a', 'obj:food_microbiology', 'прогностическая пищевая микробиология — микробиология, описывающая математическими моделями рост микроорганизмов в пищевых продуктах', 'world:food/520'),
  ('obj:food_fermentation_control', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое ферментационное управление — управление условиями процесса, в котором микроорганизмы изменяют пищевое сырьё', 'world:food/520'),
  ('obj:food_rehydration', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое влажностное восстановление — процесс возвращения воды высушенному продукту перед употреблением или дальнейшей обработкой', 'world:food/520'),
  ('obj:food_osmotic_dehydration', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое осмотическое обезвоживание — процесс удаления воды из пищевого сырья в растворе с более высокой концентрацией растворённых веществ', 'world:food/520'),
  ('obj:food_pulsed_vacuum_drying', 1, 'essential', 'is_a', 'obj:food_process', 'пищевая импульсная вакуумная сушка — процесс удаления воды из продукта повторяющимися циклами вакуумирования', 'world:food/520'),
  ('obj:food_spray_freeze_drying', 1, 'essential', 'is_a', 'obj:food_process', 'пищевая распылительная замораживающая сушка — процесс распыления продукта с последующим замораживанием и удалением льда', 'world:food/520'),
  ('obj:food_electrospinning', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое волокнистое формирование — процесс формирования тонких волокон из пищевого раствора или расплава электрическим полем', 'world:food/520'),
  ('obj:food_active_packaging', 2, 'fact', 'fact', '', 'Активная упаковка может поглощать кислород или выделять вещество, сохраняющее качество продукта.', 'world:food/520'),
  ('obj:food_smart_packaging', 2, 'fact', 'fact', '', 'Умная упаковка может содержать индикатор времени и температуры или индикатор свежести.', 'world:food/520'),
  ('obj:food_edible_coating', 2, 'fact', 'fact', '', 'Съедобное покрытие может уменьшать потерю влаги и замедлять окисление поверхности продукта.', 'world:food/520'),
  ('obj:food_nanotechnology', 2, 'fact', 'fact', '', 'Пищевую нанотехнологию применяют для создания структурированных ингредиентов и упаковочных материалов.', 'world:food/520'),
  ('obj:food_3d_printing', 2, 'fact', 'fact', '', 'Трёхмерная пищевая печать позволяет формировать изделия сложной геометрии из пригодной для печати пищевой массы.', 'world:food/520'),
  ('obj:food_upcycling', 2, 'fact', 'fact', '', 'Вторичная пищевая переработка снижает потери сырья, если побочный продукт безопасен и пригоден для нового назначения.', 'world:food/520'),
  ('obj:food_life_cycle_assessment', 2, 'fact', 'fact', '', 'Пищевая оценка жизненного цикла учитывает сырьё, производство, транспортирование, хранение и утилизацию.', 'world:food/520'),
  ('obj:food_carbon_footprint', 2, 'fact', 'fact', '', 'Углеродный пищевой след включает выбросы, возникающие при производстве, перевозке и хранении продукта.', 'world:food/520'),
  ('obj:food_water_footprint', 2, 'fact', 'fact', '', 'Водный пищевой след учитывает прямое и косвенное потребление воды в цепи производства продукта.', 'world:food/520'),
  ('obj:food_predictive_microbiology', 2, 'fact', 'fact', '', 'Прогностическая пищевая микробиология использует модели для оценки роста микроорганизмов при заданных условиях.', 'world:food/520'),
  ('obj:food_fermentation_control', 2, 'fact', 'fact', '', 'Управление пищевой ферментацией изменяет температуру, кислотность или состав среды для направленного протекания процесса.', 'world:food/520'),
  ('obj:food_rehydration', 2, 'fact', 'fact', '', 'Восстановление пищевого продукта возвращает высушенному продукту часть первоначальной воды.', 'world:food/520'),
  ('obj:food_osmotic_dehydration', 2, 'fact', 'fact', '', 'Осмотическое пищевое обезвоживание одновременно уменьшает содержание воды и способствует проникновению растворённых веществ.', 'world:food/520'),
  ('obj:food_pulsed_vacuum_drying', 2, 'fact', 'fact', '', 'Импульсная вакуумная пищевая сушка снижает температуру кипения воды внутри продукта.', 'world:food/520'),
  ('obj:food_spray_freeze_drying', 2, 'fact', 'fact', '', 'Распылительная замораживающая пищевая сушка образует замороженные частицы перед удалением льда.', 'world:food/520'),
  ('obj:food_electrospinning', 2, 'fact', 'fact', '', 'Пищевое электроформование может создавать волокнистые оболочки для доставки пищевых компонентов.', 'world:food/520');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_active_packaging', 'world:food/520'),
  ('dom:technology.food', 'obj:food_smart_packaging', 'world:food/520'),
  ('dom:technology.food', 'obj:food_edible_coating', 'world:food/520'),
  ('dom:technology.food', 'obj:food_nanotechnology', 'world:food/520'),
  ('dom:technology.food', 'obj:food_3d_printing', 'world:food/520'),
  ('dom:technology.food', 'obj:food_upcycling', 'world:food/520'),
  ('dom:technology.food', 'obj:food_life_cycle_assessment', 'world:food/520'),
  ('dom:technology.food', 'obj:food_carbon_footprint', 'world:food/520'),
  ('dom:technology.food', 'obj:food_water_footprint', 'world:food/520'),
  ('dom:technology.food', 'obj:food_predictive_microbiology', 'world:food/520'),
  ('dom:technology.food', 'obj:food_fermentation_control', 'world:food/520'),
  ('dom:technology.food', 'obj:food_rehydration', 'world:food/520'),
  ('dom:technology.food', 'obj:food_osmotic_dehydration', 'world:food/520'),
  ('dom:technology.food', 'obj:food_pulsed_vacuum_drying', 'world:food/520'),
  ('dom:technology.food', 'obj:food_spray_freeze_drying', 'world:food/520'),
  ('dom:technology.food', 'obj:food_electrospinning', 'world:food/520');
