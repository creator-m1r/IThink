-- Основные методы обработки пищевого сырья и продукта.
-- Метка строк — source = 'world:food/460'.

DELETE FROM rita_concept WHERE source = 'world:food/460';
DELETE FROM rita_relation WHERE source = 'world:food/460';
DELETE FROM rita_essence WHERE source = 'world:food/460';
DELETE FROM rita_domain_member WHERE source = 'world:food/460';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:food_frying', 'object', 'жарка', 'пищевая', '', 'f', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_thawing', 'object', 'размораживание', 'пищевое', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_gelation', 'object', 'гелеобразование', 'пищевое', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_foaming', 'object', 'пенообразование', 'пищевое', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_freeze_drying', 'object', 'сушка', 'сублимационная пищевая', '', 'f', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_forming', 'object', 'формование', 'пищевое', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_deboning', 'object', 'обвалка', 'пищевая', '', 'f', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_trimming', 'object', 'зачистка', 'пищевая', '', 'f', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_brining', 'object', 'засолка', 'пищевая', '', 'f', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_clarification', 'object', 'осветление', 'пищевой', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_thickening', 'object', 'сгущение', 'пищевой', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_maceration', 'object', 'настаивание', 'пищевой', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_dispersion', 'object', 'диспергирование', 'пищевое', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_pressing', 'object', 'прессование', 'пищевое', '', 'n', 'kb', 'world:food/460', 'kb', NULL),
  ('obj:food_extraction', 'object', 'экстрагирование', 'пищевое', '', 'n', 'kb', 'world:food/460', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_frying', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_thawing', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_gelation', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_foaming', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_freeze_drying', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_forming', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_deboning', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_trimming', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_brining', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_clarification', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_thickening', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_maceration', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_dispersion', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_pressing', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb'),
  ('obj:food_extraction', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/460', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_frying', 1, 'essential', 'is_a', 'obj:food_process', 'пищевая жарка — пищевой процесс нагревания продукта в горячем жире или на нагретой поверхности', 'world:food/460'),
  ('obj:food_frying', 2, 'fact', 'fact', '', 'При жарке поверхность продукта обычно нагревается сильнее его внутренних слоёв.', 'world:food/460'),
  ('obj:food_thawing', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое размораживание — пищевой процесс перевода замороженного продукта в незамороженное состояние', 'world:food/460'),
  ('obj:food_thawing', 2, 'fact', 'fact', '', 'При размораживании кристаллы льда превращаются в жидкую воду.', 'world:food/460'),
  ('obj:food_gelation', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое гелеобразование — пищевой процесс формирования пространственной структуры, удерживающей жидкость в пищевой системе', 'world:food/460'),
  ('obj:food_gelation', 2, 'fact', 'fact', '', 'Гелеобразование изменяет текучесть и механическую прочность пищевой системы.', 'world:food/460'),
  ('obj:food_foaming', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое пенообразование — пищевой процесс диспергирования газа в жидкой или полужидкой пищевой среде', 'world:food/460'),
  ('obj:food_foaming', 2, 'fact', 'fact', '', 'Устойчивость пищевой пены зависит от состава межфазной плёнки.', 'world:food/460'),
  ('obj:food_freeze_drying', 1, 'essential', 'is_a', 'obj:food_process', 'сублимационная пищевая сушка — пищевой процесс удаления льда из замороженного продукта переходом в пар', 'world:food/460'),
  ('obj:food_freeze_drying', 2, 'fact', 'fact', '', 'При сублимационной сушке продукт сначала замораживают, а затем удаляют лёд при пониженном давлении.', 'world:food/460'),
  ('obj:food_forming', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое формование — пищевой процесс придания продукту заданной геометрической формы', 'world:food/460'),
  ('obj:food_forming', 2, 'fact', 'fact', '', 'Формование может выполняться прессованием, резанием или продавливанием.', 'world:food/460'),
  ('obj:food_deboning', 1, 'essential', 'is_a', 'obj:food_process', 'пищевая обвалка — пищевой процесс отделения мяса или рыбы от костей', 'world:food/460'),
  ('obj:food_deboning', 2, 'fact', 'fact', '', 'Обвалка изменяет соотношение съедобной части и костей в сырье.', 'world:food/460'),
  ('obj:food_trimming', 1, 'essential', 'is_a', 'obj:food_process', 'пищевая зачистка — пищевой процесс удаления с сырья нежелательных частей, поверхностных загрязнений или излишков ткани', 'world:food/460'),
  ('obj:food_trimming', 2, 'fact', 'fact', '', 'Зачистка подготавливает сырьё к последующей переработке или упаковке.', 'world:food/460'),
  ('obj:food_brining', 1, 'essential', 'is_a', 'obj:food_process', 'пищевая засолка — пищевой процесс введения соли в продукт для изменения его вкуса и сохранности', 'world:food/460'),
  ('obj:food_brining', 2, 'fact', 'fact', '', 'Соль при засолке снижает доступность воды для части микроорганизмов.', 'world:food/460'),
  ('obj:food_clarification', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое осветление — пищевой процесс удаления взвешенных частиц и помутнения из жидкого продукта', 'world:food/460'),
  ('obj:food_clarification', 2, 'fact', 'fact', '', 'Осветление уменьшает мутность жидкого пищевого продукта.', 'world:food/460'),
  ('obj:food_thickening', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое сгущение — пищевой процесс увеличения доли сухих веществ в продукте главным образом удалением части воды', 'world:food/460'),
  ('obj:food_thickening', 2, 'fact', 'fact', '', 'Сгущение повышает вязкость многих жидких пищевых продуктов.', 'world:food/460'),
  ('obj:food_maceration', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое настаивание — пищевой процесс выдерживания сырья в жидкости для перехода растворимых веществ в жидкую фазу', 'world:food/460'),
  ('obj:food_maceration', 2, 'fact', 'fact', '', 'При настаивании растворимые компоненты сырья переходят в окружающую жидкость.', 'world:food/460'),
  ('obj:food_dispersion', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое диспергирование — пищевой процесс распределения одного вещества в другом в виде мелких частиц или капель', 'world:food/460'),
  ('obj:food_dispersion', 2, 'fact', 'fact', '', 'Диспергирование увеличивает площадь контакта распределённой фазы со средой.', 'world:food/460'),
  ('obj:food_pressing', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое прессование — пищевой процесс уплотнения или отделения жидкой фазы из продукта давлением', 'world:food/460'),
  ('obj:food_pressing', 2, 'fact', 'fact', '', 'При прессовании давление может отделять сок от растительного сырья.', 'world:food/460'),
  ('obj:food_extraction', 1, 'essential', 'is_a', 'obj:food_process', 'пищевое экстрагирование — пищевой процесс извлечения растворимых компонентов из сырья подходящей жидкостью', 'world:food/460'),
  ('obj:food_extraction', 2, 'fact', 'fact', '', 'Результат экстрагирования зависит от свойств сырья, растворителя и времени контакта.', 'world:food/460');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_frying', 'world:food/460'),
  ('dom:technology.food', 'obj:food_thawing', 'world:food/460'),
  ('dom:technology.food', 'obj:food_gelation', 'world:food/460'),
  ('dom:technology.food', 'obj:food_foaming', 'world:food/460'),
  ('dom:technology.food', 'obj:food_freeze_drying', 'world:food/460'),
  ('dom:technology.food', 'obj:food_forming', 'world:food/460'),
  ('dom:technology.food', 'obj:food_deboning', 'world:food/460'),
  ('dom:technology.food', 'obj:food_trimming', 'world:food/460'),
  ('dom:technology.food', 'obj:food_brining', 'world:food/460'),
  ('dom:technology.food', 'obj:food_clarification', 'world:food/460'),
  ('dom:technology.food', 'obj:food_thickening', 'world:food/460'),
  ('dom:technology.food', 'obj:food_maceration', 'world:food/460'),
  ('dom:technology.food', 'obj:food_dispersion', 'world:food/460'),
  ('dom:technology.food', 'obj:food_pressing', 'world:food/460'),
  ('dom:technology.food', 'obj:food_extraction', 'world:food/460');
