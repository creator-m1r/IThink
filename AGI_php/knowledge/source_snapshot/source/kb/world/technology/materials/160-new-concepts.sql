-- Материаловедение: виды сплавов и композитов, компоненты композита,
-- затвердевание и процессы формирования структуры, специальные материалы.
-- Метка строк — source = 'world:materials/160'.
-- Источники: Большая российская энциклопедия, статьи «Материаловедение»,
-- «Композиционные материалы», «Кристаллизация», «Прокатка» и «Жаростойкие материалы»;
-- учебник материаловедения для технических вузов.

DELETE FROM rita_concept WHERE source = 'world:materials/160';
DELETE FROM rita_relation WHERE source = 'world:materials/160';
DELETE FROM rita_essence WHERE source = 'world:materials/160';
DELETE FROM rita_domain_member WHERE source = 'world:materials/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ferrous_alloy', 'object', 'сплав', 'чёрный', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:nonferrous_alloy', 'object', 'сплав', 'цветной', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:matrix_material', 'object', 'материал', 'матричный', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:reinforcement_material', 'object', 'материал', 'армирующий', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:filler_material', 'object', 'наполнитель', '', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:binder_material', 'object', 'материал', 'связующий', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:metal_matrix_composite', 'object', 'композит', 'металломатричный', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:ceramic_matrix_composite', 'object', 'композит', 'керамикоматричный', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:polymer_matrix_composite', 'object', 'композит', 'полимерматричный', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:solidification', 'object', 'затвердевание', '', '', 'n', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:crystal_nucleation', 'object', 'зарождение', 'кристаллический', '', 'n', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:grain_growth', 'object', 'рост', '', 'зерно:gen_sg', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:hot_rolling', 'object', 'прокатка', 'горячий', '', 'f', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:cold_rolling', 'object', 'прокатка', 'холодный', '', 'f', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:heat_resistant_material', 'object', 'материал', 'жаростойкий', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:wear_resistant_material', 'object', 'материал', 'износостойкий', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:corrosion_resistant_material', 'object', 'материал', 'коррозионностойкий', '', 'm', 'kb', 'world:materials/160', 'kb', NULL),
  ('obj:material_selection', 'object', 'выбор', '', 'материал:gen_sg', 'm', 'kb', 'world:materials/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ferrous_alloy', 'is_a', 'obj:alloy', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:nonferrous_alloy', 'is_a', 'obj:alloy', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:matrix_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:reinforcement_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:filler_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:binder_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:metal_matrix_composite', 'is_a', 'obj:composite', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:ceramic_matrix_composite', 'is_a', 'obj:composite', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:polymer_matrix_composite', 'is_a', 'obj:composite', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:solidification', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:crystal_nucleation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:grain_growth', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:hot_rolling', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:cold_rolling', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:heat_resistant_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:wear_resistant_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:corrosion_resistant_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:material_selection', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:metal_matrix_composite', 'has_part', 'obj:matrix_material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:metal_matrix_composite', 'has_part', 'obj:reinforcement_material', NULL, 2, 'kb', 'world:materials/160', 'kb'),
  ('obj:ceramic_matrix_composite', 'has_part', 'obj:matrix_material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:ceramic_matrix_composite', 'has_part', 'obj:reinforcement_material', NULL, 2, 'kb', 'world:materials/160', 'kb'),
  ('obj:polymer_matrix_composite', 'has_part', 'obj:matrix_material', NULL, 1, 'kb', 'world:materials/160', 'kb'),
  ('obj:polymer_matrix_composite', 'has_part', 'obj:reinforcement_material', NULL, 2, 'kb', 'world:materials/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ferrous_alloy', 1, 'essential', 'is_a', 'obj:alloy', 'чёрный сплав — сплав, основой которого служит железо', 'world:materials/160'),
  ('obj:ferrous_alloy', 2, 'fact', 'fact', '', 'К чёрным сплавам относят стали и чугуны.', 'world:materials/160'),
  ('obj:nonferrous_alloy', 1, 'essential', 'is_a', 'obj:alloy', 'цветной сплав — сплав, в котором основой не служит железо', 'world:materials/160'),
  ('obj:nonferrous_alloy', 2, 'fact', 'fact', '', 'К цветным сплавам относят алюминиевые, медные и титановые сплавы.', 'world:materials/160'),
  ('obj:matrix_material', 1, 'essential', 'is_a', 'obj:material', 'матричный материал — непрерывная основа композиционного материала, в которой расположены другие компоненты', 'world:materials/160'),
  ('obj:reinforcement_material', 1, 'essential', 'is_a', 'obj:material', 'армирующий материал — компонент композита, повышающий его прочность или жёсткость', 'world:materials/160'),
  ('obj:filler_material', 1, 'essential', 'is_a', 'obj:material', 'наполнитель — компонент материала, добавляемый для изменения его состава или свойств', 'world:materials/160'),
  ('obj:binder_material', 1, 'essential', 'is_a', 'obj:material', 'связующий материал — компонент, соединяющий частицы или волокна в единую структуру материала', 'world:materials/160'),
  ('obj:metal_matrix_composite', 1, 'essential', 'is_a', 'obj:composite', 'металломатричный композит — композит с металлической матрицей и армирующим компонентом', 'world:materials/160'),
  ('obj:ceramic_matrix_composite', 1, 'essential', 'is_a', 'obj:composite', 'керамикоматричный композит — композит с керамической матрицей и армирующим компонентом', 'world:materials/160'),
  ('obj:polymer_matrix_composite', 1, 'essential', 'is_a', 'obj:composite', 'полимерматричный композит — композит с полимерной матрицей и армирующим компонентом', 'world:materials/160'),
  ('obj:solidification', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'затвердевание — переход материала из жидкого состояния в твёрдое', 'world:materials/160'),
  ('obj:solidification', 2, 'fact', 'fact', '', 'При затвердевании расплава формируется кристаллическая или аморфная структура материала.', 'world:materials/160'),
  ('obj:crystal_nucleation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'кристаллическое зарождение — появление устойчивых зародышей кристаллов при кристаллизации материала', 'world:materials/160'),
  ('obj:grain_growth', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'рост зерна — увеличение размера кристаллических зёрен материала при нагреве или выдержке', 'world:materials/160'),
  ('obj:hot_rolling', 1, 'essential', 'is_a', 'obj:processing', 'горячая прокатка — обработка металла валками при температуре выше температуры рекристаллизации', 'world:materials/160'),
  ('obj:cold_rolling', 1, 'essential', 'is_a', 'obj:processing', 'холодная прокатка — обработка металла валками без нагрева до температуры рекристаллизации', 'world:materials/160'),
  ('obj:heat_resistant_material', 1, 'essential', 'is_a', 'obj:material', 'жаростойкий материал — материал, сохраняющий сопротивление окислению и разрушению при высокой температуре', 'world:materials/160'),
  ('obj:wear_resistant_material', 1, 'essential', 'is_a', 'obj:material', 'износостойкий материал — материал, медленно разрушающийся при трении или другом изнашивающем воздействии', 'world:materials/160'),
  ('obj:corrosion_resistant_material', 1, 'essential', 'is_a', 'obj:material', 'коррозионностойкий материал — материал, устойчивый к разрушению под действием окружающей среды', 'world:materials/160'),
  ('obj:material_selection', 1, 'essential', 'is_a', 'obj:notion', 'выбор материала — определение материала для изделия по требованиям к свойствам, работе и изготовлению', 'world:materials/160');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.materials', 'obj:ferrous_alloy', 'world:materials/160'),
  ('dom:technology.materials', 'obj:nonferrous_alloy', 'world:materials/160'),
  ('dom:technology.materials', 'obj:matrix_material', 'world:materials/160'),
  ('dom:technology.materials', 'obj:reinforcement_material', 'world:materials/160'),
  ('dom:technology.materials', 'obj:filler_material', 'world:materials/160'),
  ('dom:technology.materials', 'obj:binder_material', 'world:materials/160'),
  ('dom:technology.materials', 'obj:metal_matrix_composite', 'world:materials/160'),
  ('dom:technology.materials', 'obj:ceramic_matrix_composite', 'world:materials/160'),
  ('dom:technology.materials', 'obj:polymer_matrix_composite', 'world:materials/160'),
  ('dom:technology.materials', 'obj:solidification', 'world:materials/160'),
  ('dom:technology.materials', 'obj:crystal_nucleation', 'world:materials/160'),
  ('dom:technology.materials', 'obj:grain_growth', 'world:materials/160'),
  ('dom:technology.materials', 'obj:hot_rolling', 'world:materials/160'),
  ('dom:technology.materials', 'obj:cold_rolling', 'world:materials/160'),
  ('dom:technology.materials', 'obj:heat_resistant_material', 'world:materials/160'),
  ('dom:technology.materials', 'obj:wear_resistant_material', 'world:materials/160'),
  ('dom:technology.materials', 'obj:corrosion_resistant_material', 'world:materials/160'),
  ('dom:technology.materials', 'obj:material_selection', 'world:materials/160');
